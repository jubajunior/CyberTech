<?php

namespace App\Http\Controllers;

use App\Models\HomeHeroMetric;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeHeroMetricController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $validated['value'] = $validated['translations']['value']['bn'];
        $validated['label'] = $validated['translations']['label']['bn'];

        HomeHeroMetric::create($validated);

        return redirect()->route('admin.home-hero.index')->with('status', 'Hero metric created.');
    }

    public function update(Request $request, HomeHeroMetric $metric): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $validated['value'] = $validated['translations']['value']['bn'];
        $validated['label'] = $validated['translations']['label']['bn'];

        $metric->update($validated);

        return redirect()->route('admin.home-hero.index')->with('status', 'Hero metric updated.');
    }

    public function destroy(HomeHeroMetric $metric): RedirectResponse
    {
        $metric->delete();

        return redirect()->route('admin.home-hero.index')->with('status', 'Hero metric deleted.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        $locales = array_keys(config('locales.supported'));
        $rules = [
            'translations' => ['required', 'array:value,label'],
            'translations.value' => ['required', 'array:'.implode(',', $locales)],
            'translations.label' => ['required', 'array:'.implode(',', $locales)],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];

        foreach ($locales as $locale) {
            $rules["translations.value.{$locale}"] = ['required', 'string', 'max:40'];
            $rules["translations.label.{$locale}"] = ['required', 'string', 'max:80'];
        }

        return $rules;
    }
}
