<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class LanguageController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(array_keys(config('locales.supported')))],
            'return_route' => [
                'required',
                'string',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value) || ! Route::has($value)) {
                        $fail(__('The selected return route is invalid.'));
                    }
                },
            ],
            'return_url' => [
                'nullable',
                'url',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $host = is_string($value) ? parse_url($value, PHP_URL_HOST) : null;

                    if (! is_string($host) || strcasecmp($host, $request->getHost()) !== 0) {
                        $fail(__('The selected return URL is invalid.'));
                    }
                },
            ],
        ]);

        $request->session()->put('locale', $validated['locale']);

        if (! empty($validated['return_url'])) {
            return redirect()->to($validated['return_url']);
        }

        return redirect()->route($validated['return_route']);
    }
}
