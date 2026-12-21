<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LanguageController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(array_keys(config('locales.supported')))],
            'return_route' => ['required', Rule::in(config('locales.return_routes'))],
        ]);

        $request->session()->put('locale', $validated['locale']);

        return redirect()->route($validated['return_route']);
    }
}
