<?php

namespace App\Http\Controllers;

use App\Models\HomeHero;
use App\Models\HomeHeroAction;
use App\Models\HomeHeroMetric;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeHeroController extends Controller
{
    public function index(): View
    {
        return view('admin.home-hero.index', [
            'hero' => HomeHero::current(),
            'actions' => HomeHeroAction::orderBy('sort_order')->orderBy('id')->get(),
            'metrics' => HomeHeroMetric::orderBy('sort_order')->orderBy('id')->get(),
            'locales' => config('locales.supported'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $translationLimits = [
            'eyebrow' => 120,
            'heading' => 180,
            'highlighted_heading' => 120,
            'description' => 1000,
            'image_alt' => 180,
            'offer_label' => 120,
            'offer_text' => 80,
        ];
        $optionalTranslations = ['offer_label', 'offer_text'];
        $locales = array_keys(config('locales.supported'));
        $rules = [
            'translations' => ['required', 'array:'.implode(',', array_keys($translationLimits))],
            'image_url' => ['required', 'url:http,https', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];

        foreach ($translationLimits as $field => $limit) {
            $rules["translations.{$field}"] = ['required', 'array:'.implode(',', $locales)];

            foreach ($locales as $locale) {
                $rules["translations.{$field}.{$locale}"] = [
                    in_array($field, $optionalTranslations, true) ? 'nullable' : 'required',
                    'string',
                    "max:{$limit}",
                ];
            }
        }

        $validated = $request->validate($rules);
        $validated['is_active'] = $request->boolean('is_active');
        $translations = $validated['translations'];

        foreach ($optionalTranslations as $field) {
            foreach ($locales as $locale) {
                $translations[$field][$locale] ??= '';
            }
        }

        $validated['translations'] = $translations;

        foreach (array_keys($translationLimits) as $field) {
            $validated[$field] = $translations[$field]['bn'];
        }

        HomeHero::current()->update($validated);

        return redirect()->route('admin.home-hero.index')->with('status', 'Homepage hero updated.');
    }
}
