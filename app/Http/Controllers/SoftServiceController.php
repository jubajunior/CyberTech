<?php

namespace App\Http\Controllers;

use App\Models\SoftService;
use App\Models\SoftServiceMedia;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class SoftServiceController extends Controller
{
    private const MAX_MEDIA = 10;

    public function catalog(): View
    {
        $services = SoftService::with('media')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('digital-services.index', ['services' => $services]);
    }

    public function show(SoftService $softService): View
    {
        abort_unless($softService->is_active, 404);
        $softService->load('media');

        return view('digital-services.show', ['service' => $softService]);
    }

    public function index(): View
    {
        return view('admin.soft-services.index', [
            'services' => SoftService::with(['requirements', 'media'])->orderBy('sort_order')->orderBy('id')->get(),
            'locales' => config('locales.supported'),
            'editingService' => null,
        ]);
    }

    public function edit(SoftService $softService): View
    {
        return view('admin.soft-services.index', [
            'services' => collect([$softService->load(['requirements', 'media'])]),
            'locales' => config('locales.supported'),
            'editingService' => $softService,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeTranslations($request);
        $this->normalizeMediaLinks($request);
        $validated = $request->validate([
            ...$this->rules(),
            'banner_image' => ['prohibited'],
            'media' => ['prohibited'],
            'media_files' => ['prohibited'],
            'media_links' => ['nullable', 'string', 'max:21000'],
            'media_urls' => ['nullable', 'array', 'max:'.self::MAX_MEDIA],
            'media_urls.*' => $this->mediaUrlRules(),
        ]);

        $mediaUrls = $validated['media_urls'] ?? [];

        $validated['is_active'] = $request->boolean('is_active');
        $requirements = $validated['requirements'] ?? [];
        unset($validated['banner_image'], $validated['media'], $validated['media_links'], $validated['media_urls'], $validated['remove_banner_image'], $validated['requirements']);
        $validated['slug'] = $this->uniqueSlug($validated['title']);

        DB::transaction(function () use ($validated, $requirements, $mediaUrls): void {
            $service = SoftService::create($validated);
            $this->syncRequirements($service, $requirements);
            $this->attachMediaUrls($service, $mediaUrls);
        });

        return redirect()->route('admin.soft-services.index')->with('status', __('Service created.'));
    }

    public function update(Request $request, SoftService $softService): RedirectResponse
    {
        $this->normalizeTranslations($request);
        $this->normalizeMediaLinks($request);
        $validated = $request->validate([
            ...$this->rules(),
            'banner_image' => ['prohibited'],
            'media' => ['prohibited'],
            'media_files' => ['prohibited'],
            'media_links' => ['nullable', 'string', 'max:21000'],
            'media_urls' => ['nullable', 'array', 'max:'.self::MAX_MEDIA],
            'media_urls.*' => $this->mediaUrlRules(),
            'remove_media_ids' => ['nullable', 'array', 'max:'.self::MAX_MEDIA],
            'remove_media_ids.*' => ['required', 'integer', 'distinct', 'exists:soft_service_media,id'],
        ]);

        $mediaUrls = $validated['media_urls'] ?? [];
        $removeIds = $validated['remove_media_ids'] ?? [];
        $removeBannerImage = $request->boolean('remove_banner_image');
        $validated['is_active'] = $request->boolean('is_active');
        $requirements = $validated['requirements'] ?? [];
        unset($validated['banner_image'], $validated['media'], $validated['media_links'], $validated['media_urls'], $validated['remove_media_ids'], $validated['remove_banner_image'], $validated['requirements']);
        $validated['slug'] = $this->uniqueSlug($validated['title'], $softService->id);

        $removedPaths = [];
        $previousBannerImagePath = DB::transaction(function () use ($softService, $validated, $requirements, $removeIds, $mediaUrls, $removeBannerImage, &$removedPaths): ?string {
            $service = SoftService::query()->lockForUpdate()->findOrFail($softService->id);
            $mediaToRemove = $service->media()->whereKey($removeIds)->get();
            if ($mediaToRemove->count() !== count($removeIds)) {
                throw ValidationException::withMessages([
                    'remove_media_ids' => __('One or more selected media links do not belong to this service.'),
                ]);
            }

            $remainingMediaCount = $service->media()->count() - $mediaToRemove->count();
            if ($remainingMediaCount + count($mediaUrls) > self::MAX_MEDIA) {
                throw ValidationException::withMessages([
                    'media_links' => __('A service can contain no more than :count media items in total.', ['count' => self::MAX_MEDIA]),
                ]);
            }

            $previousBannerImagePath = $service->banner_image_path;
            if ($removeBannerImage) {
                $validated['banner_image_path'] = null;
            }

            $removedPaths = $mediaToRemove->pluck('file_path')->filter()->values()->all();
            $service->update($validated);
            $this->syncRequirements($service, $requirements);
            $service->media()->whereKey($mediaToRemove->modelKeys())->delete();
            $this->attachMediaUrls($service, $mediaUrls);

            return $previousBannerImagePath;
        });

        if ($previousBannerImagePath !== null && $removeBannerImage) {
            $this->deleteStoredBanner($previousBannerImagePath);
        }
        $this->deleteStoredMediaFiles($removedPaths);

        return redirect()->route('admin.soft-services.index')->with('status', __('Service updated.'));
    }

    public function destroy(SoftService $softService): RedirectResponse
    {
        $bannerImagePath = $softService->banner_image_path;
        $mediaPaths = $softService->media()->whereNotNull('file_path')->pluck('file_path')->all();
        DB::transaction(fn () => $softService->delete());
        $this->deleteStoredMediaFiles($mediaPaths);
        $this->deleteStoredBanner($bannerImagePath);

        return redirect()->route('admin.soft-services.index')->with('status', __('Service deleted.'));
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['nullable'],
            'description' => ['required', 'string', 'max:2000'],
            'image_url' => ['nullable', 'url:https', 'max:2048'],
            'remove_banner_image' => ['nullable', 'boolean'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'requirements' => ['nullable', 'array', 'max:20'],
            'requirements.*.label' => ['required', 'string', 'max:120'],
            'requirements.*.field_type' => ['required', 'in:text,textarea,url,email,phone,file'],
            'requirements.*.is_required' => ['nullable', 'boolean'],
            'requirements.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ];

        $locales = array_keys(config('locales.supported'));
        $rules['translations'] = ['required', 'array:title,description'];

        foreach (['title' => 120, 'description' => 2000] as $field => $maxLength) {
            $rules["translations.{$field}"] = ['required', 'array:'.implode(',', $locales)];

            foreach ($locales as $locale) {
                $rules["translations.{$field}.{$locale}"] = ['required', 'string', "max:{$maxLength}"];
            }
        }

        return $rules;
    }

    private function normalizeTranslations(Request $request): void
    {
        $locales = array_keys(config('locales.supported'));
        $translations = $request->input('translations');

        if ($translations === null) {
            $title = $request->input('title');
            $description = $request->input('description');

            if (is_string($title) && is_string($description)) {
                $request->merge([
                    'translations' => [
                        'title' => array_fill_keys($locales, $title),
                        'description' => array_fill_keys($locales, $description),
                    ],
                ]);
            }

            return;
        }

        if (! is_array($translations)) {
            return;
        }

        $title = data_get($translations, 'title.bn');
        $description = data_get($translations, 'description.bn');
        $canonicalFields = [];

        if (is_string($title)) {
            $canonicalFields['title'] = $title;
        }

        if (is_string($description)) {
            $canonicalFields['description'] = $description;
        }

        $request->merge($canonicalFields);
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
                if (! is_string($value) || SoftServiceMedia::mediaTypeForUrl($value) === null) {
                    $fail(__('Use a secure YouTube or Google Photos link.'));
                }
            },
        ];
    }

    private function deleteStoredBanner(?string $path): void
    {
        if ($path !== null && ! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Unable to remove the soft service banner image.');
        }
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredMediaFiles(array $paths): void
    {
        if ($paths !== [] && ! Storage::disk('public')->delete($paths)) {
            throw new RuntimeException('Unable to remove one or more uploaded soft service media files.');
        }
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

    /**
     * @param  array<int, string>  $mediaUrls
     */
    private function attachMediaUrls(SoftService $service, array $mediaUrls): void
    {
        $sortOrder = $service->media()->max('sort_order');
        $sortOrder = $sortOrder === null ? 0 : (int) $sortOrder + 1;

        foreach ($mediaUrls as $index => $mediaUrl) {
            $mediaType = SoftServiceMedia::mediaTypeForUrl($mediaUrl);
            if ($mediaType === null) {
                throw new RuntimeException('A validated soft service media URL could not be classified.');
            }

            $service->media()->create([
                'media_url' => $mediaUrl,
                'media_type' => $mediaType,
                'sort_order' => $sortOrder + $index,
            ]);
        }
    }

    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'digital-service';
        $slug = $baseSlug;
        $suffix = 2;

        while (SoftService::where('slug', $slug)->when($exceptId, fn ($query) => $query->whereKeyNot($exceptId))->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function syncRequirements(SoftService $service, array $requirements): void
    {
        $service->requirements()->delete();

        foreach (array_values($requirements) as $index => $requirement) {
            $service->requirements()->create([
                'label' => $requirement['label'],
                'field_type' => $requirement['field_type'],
                'is_required' => (bool) ($requirement['is_required'] ?? false),
                'sort_order' => $requirement['sort_order'] ?? $index,
            ]);
        }
    }
}
