<?php

namespace App\Http\Controllers;

use App\Models\CustomerStory;
use App\Models\CustomerStoryMedia;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class AdminCustomerStoryController extends Controller
{
    private const MAX_MEDIA = 10;

    public function index(): View
    {
        return view('admin.customer-stories.index', [
            'stories' => CustomerStory::query()
                ->with('media')
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeMediaLinks($request);
        $validated = $request->validate([
            ...$this->storyRules(),
            'media' => ['prohibited'],
            'media_links' => ['required', 'string', 'max:21000'],
            'media_urls' => ['required', 'array', 'min:1', 'max:'.self::MAX_MEDIA],
            'media_urls.*' => $this->mediaUrlRules(),
        ]);

        $mediaUrls = $validated['media_urls'];
        unset($validated['media_links'], $validated['media_urls']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['slug'] = $this->uniqueSlug($validated['title']);

        DB::transaction(function () use ($validated, $mediaUrls): void {
            $story = CustomerStory::create($validated);
            $this->attachMediaUrls($story, $mediaUrls);
        });

        return redirect()->route('admin.customer-stories.index')->with('status', __('Customer story published.'));
    }

    public function update(Request $request, CustomerStory $customerStory): RedirectResponse
    {
        $this->normalizeMediaLinks($request);
        $validated = $request->validate([
            ...$this->storyRules(),
            'media' => ['prohibited'],
            'media_links' => ['nullable', 'string', 'max:21000'],
            'media_urls' => ['nullable', 'array', 'max:'.self::MAX_MEDIA],
            'media_urls.*' => $this->mediaUrlRules(),
            'remove_media_ids' => ['nullable', 'array', 'max:'.self::MAX_MEDIA],
            'remove_media_ids.*' => ['required', 'integer', 'distinct', 'exists:customer_story_media,id'],
        ]);

        $mediaUrls = $validated['media_urls'] ?? [];
        $removeIds = $validated['remove_media_ids'] ?? [];
        unset($validated['media_links'], $validated['media_urls'], $validated['remove_media_ids']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['slug'] = $this->uniqueSlug($validated['title'], $customerStory->id);

        $mediaToRemove = $customerStory->media()->whereKey($removeIds)->get();
        if ($mediaToRemove->count() !== count($removeIds)) {
            throw ValidationException::withMessages([
                'remove_media_ids' => __('One or more selected files do not belong to this post.'),
            ]);
        }

        $remainingMediaCount = $customerStory->media()->count() - $mediaToRemove->count();
        if ($remainingMediaCount + count($mediaUrls) > self::MAX_MEDIA) {
            throw ValidationException::withMessages([
                'media_links' => __('A post can contain no more than :count YouTube or Google Photos links.', ['count' => self::MAX_MEDIA]),
            ]);
        }
        if ($remainingMediaCount + count($mediaUrls) < 1) {
            throw ValidationException::withMessages([
                'media_links' => __('Keep at least one YouTube or Google Photos link on the post.'),
            ]);
        }

        $removedPaths = $mediaToRemove->pluck('file_path')->filter()->values()->all();

        DB::transaction(function () use ($customerStory, $validated, $mediaToRemove, $mediaUrls): void {
            $customerStory->update($validated);
            $customerStory->media()->whereKey($mediaToRemove->modelKeys())->delete();
            $this->attachMediaUrls($customerStory, $mediaUrls);
        });

        $this->deleteStoredFiles($removedPaths);

        return redirect()->route('admin.customer-stories.index')->with('status', __('Customer story updated.'));
    }

    public function destroy(CustomerStory $customerStory): RedirectResponse
    {
        $filePaths = $customerStory->media()->whereNotNull('file_path')->pluck('file_path')->all();

        DB::transaction(fn () => $customerStory->delete());
        $this->deleteStoredFiles($filePaths);

        return redirect()->route('admin.customer-stories.index')->with('status', __('Customer story deleted.'));
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function storyRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'product_name' => ['nullable', 'string', 'max:180'],
            'product_url' => ['nullable', 'url:http,https', 'max:2048'],
            'body' => ['required', 'string', 'max:20000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<int, Closure|string>
     */
    private function mediaUrlRules(): array
    {
        return [
            'required',
            'string',
            'url:https',
            'max:2048',
            function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value) || CustomerStoryMedia::mediaTypeForUrl($value) === null) {
                    $fail(__('Use a secure YouTube or Google Photos link.'));
                }
            },
        ];
    }

    private function normalizeMediaLinks(Request $request): void
    {
        $submittedLinks = $request->input('media_links');
        if (! is_string($submittedLinks)) {
            $request->merge(['media_urls' => []]);

            return;
        }

        $lines = preg_split('/\R/u', $submittedLinks, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $mediaUrls = array_values(array_filter(
            array_map('trim', $lines),
            fn (string $url): bool => $url !== '',
        ));

        $request->merge(['media_urls' => $mediaUrls]);
    }

    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'customer-story';
        $slug = $baseSlug;
        $suffix = 2;

        while (CustomerStory::query()
            ->where('slug', $slug)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @param  array<int, string>  $mediaUrls
     */
    private function attachMediaUrls(CustomerStory $story, array $mediaUrls): void
    {
        $sortOrder = $story->media()->count();

        foreach ($mediaUrls as $index => $mediaUrl) {
            $mediaType = CustomerStoryMedia::mediaTypeForUrl($mediaUrl);
            if ($mediaType === null) {
                throw new RuntimeException('A validated customer story media URL could not be classified.');
            }

            $story->media()->create([
                'file_path' => null,
                'media_url' => $mediaUrl,
                'media_type' => $mediaType,
                'alt_text' => $story->title,
                'sort_order' => $sortOrder + $index,
            ]);
        }
    }

    /**
     * @param  array<int, string>  $filePaths
     */
    private function deleteStoredFiles(array $filePaths): void
    {
        if ($filePaths !== [] && ! Storage::disk('public')->delete($filePaths)) {
            throw new RuntimeException('Unable to remove one or more customer story media files.');
        }
    }
}
