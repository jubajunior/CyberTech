@php
    $currentRoute = request()->route()?->getName();
    $returnRoute = in_array($currentRoute, config('locales.return_routes'), true)
        ? $currentRoute
        : 'home';
@endphp

<form class="shrink-0" method="POST" action="{{ route('language.update') }}" aria-label="{{ __('Language') }}">
    @csrf
    <input type="hidden" name="return_route" value="{{ $returnRoute }}">
    <label class="sr-only" for="site-language">{{ __('Language') }}</label>
    <div class="flex items-center gap-1 rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
        <svg class="ms-1.5 size-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M3 12h18M12 3c2.5 2.5 3.8 5.5 3.8 9S14.5 18.5 12 21c-2.5-2.5-3.8-5.5-3.8-9S9.5 5.5 12 3Z"/>
        </svg>
        <select class="max-w-24 cursor-pointer rounded-lg border-0 bg-transparent py-1.5 pe-2 ps-1 text-xs font-bold text-slate-700 outline-none focus:ring-2 focus:ring-cyan-500/30" id="site-language" name="locale" aria-label="{{ __('Language') }}" onchange="this.form.submit()">
            @foreach (config('locales.supported') as $locale => $label)
                <option value="{{ $locale }}" @selected(app()->getLocale() === $locale)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <noscript>
        <button class="mt-1 w-full rounded-lg bg-cyan-600 px-2 py-1 text-xs font-bold text-white" type="submit">{{ __('Apply') }}</button>
    </noscript>
</form>
