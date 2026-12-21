<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = array_keys(config('locales.supported'));
        $defaultLocale = config('app.locale');
        $locale = $request->session()->get('locale', $defaultLocale);

        if (! in_array($defaultLocale, $supportedLocales, true)) {
            $defaultLocale = 'en';
        }

        if (! is_string($locale) || ! in_array($locale, $supportedLocales, true)) {
            $locale = $defaultLocale;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
