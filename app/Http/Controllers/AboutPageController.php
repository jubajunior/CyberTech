<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    public function show(): View
    {
        return view('support.about', [
            'settings' => SiteSetting::current(),
        ]);
    }

    public function edit(): View
    {
        return view('admin.about-page.edit', [
            'settings' => SiteSetting::current(),
            'fields' => SiteSetting::ABOUT_PAGE_FIELDS,
            'locales' => config('locales.supported'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = SiteSetting::ABOUT_PAGE_FIELDS;
        $locales = array_keys(config('locales.supported'));
        $rules = [
            'translations' => ['required', 'array:'.implode(',', array_keys($fields))],
        ];

        foreach ($fields as $field => $definition) {
            $rules["translations.{$field}"] = ['required', 'array:'.implode(',', $locales)];

            foreach ($locales as $locale) {
                $rules["translations.{$field}.{$locale}"] = [
                    'required',
                    'string',
                    "max:{$definition['max']}",
                ];
            }
        }

        $validated = $request->validate($rules);

        SiteSetting::current()->update([
            'about_page' => $validated['translations'],
        ]);

        return redirect()->route('admin.about.edit')->with('status', 'About page updated.');
    }
}
