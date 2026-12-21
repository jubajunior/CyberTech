@php
    $currentRoute = request()->route()?->getName();
    $returnRoute = in_array($currentRoute, config('locales.return_routes'), true)
        ? $currentRoute
        : 'login';
@endphp

<form class="shrink-0" method="POST" action="{{ route('language.update') }}">
    @csrf
    <input type="hidden" name="return_route" value="{{ $returnRoute }}">
    <label class="sr-only" for="site-language">{{ __('Language') }}</label>
    <select class="rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs font-semibold text-slate-600 shadow-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" id="site-language" name="locale" aria-label="{{ __('Language') }}" onchange="this.form.submit()">
        @foreach (config('locales.supported') as $locale => $label)
            <option value="{{ $locale }}" @selected(app()->getLocale() === $locale)>{{ $label }}</option>
        @endforeach
    </select>
    <noscript>
        <button class="mt-1 rounded-lg bg-blue-600 px-2 py-1 text-xs font-bold text-white" type="submit">{{ __('Apply') }}</button>
    </noscript>
</form>
