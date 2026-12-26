<?php

namespace App\Http\Controllers;

use App\Models\HomeHeroAction;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeHeroActionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $validated['label'] = $validated['translations']['label']['bn'];

        HomeHeroAction::create($validated);

        return redirect()->route('admin.home-hero.index')->with('status', 'Hero button created.');
    }

    public function update(Request $request, HomeHeroAction $action): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $validated['label'] = $validated['translations']['label']['bn'];

        $action->update($validated);

        return redirect()->route('admin.home-hero.index')->with('status', 'Hero button updated.');
    }

    public function destroy(HomeHeroAction $action): RedirectResponse
    {
        $action->delete();

        return redirect()->route('admin.home-hero.index')->with('status', 'Hero button deleted.');
    }

    /**
     * @return array<string, array<int, string|Closure>>
     */
    private function rules(): array
    {
        $locales = array_keys(config('locales.supported'));
        $rules = [
            'translations' => ['required', 'array:label'],
            'translations.label' => ['required', 'array:'.implode(',', $locales)],
            'href' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $isRelativePath = is_string($value)
                        && Str::startsWith($value, '/')
                        && ! Str::startsWith($value, '//')
                        && ! str_contains($value, '\\')
                        && ! preg_match('/[\x00-\x20\x7f]/', $value);
                    $isFragment = is_string($value)
                        && preg_match('/^#[A-Za-z][A-Za-z0-9_-]*$/D', $value) === 1;
                    $isHttpUrl = is_string($value) && Str::isUrl($value, ['http', 'https']);

                    if (! $isRelativePath && ! $isFragment && ! $isHttpUrl) {
                        $fail('The button link must be a site path, page anchor, or HTTP(S) URL.');
                    }
                },
            ],
            'style' => ['required', 'in:primary,secondary'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];

        foreach ($locales as $locale) {
            $rules["translations.label.{$locale}"] = ['required', 'string', 'max:80'];
        }

        return $rules;
    }
}
