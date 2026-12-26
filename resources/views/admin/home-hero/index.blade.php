@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Homepage hero'))
@section('breadcrumb', __('Homepage hero'))

@section('content')
    <main class="mx-auto max-w-6xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Homepage content') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Hero section') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Manage the homepage banner, photo, offer badge, buttons, and stats. All text can be edited in English, Bengali, and Arabic.') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.home-hero.update') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            @method('PUT')
            <div>
                <h2 class="text-lg font-black text-slate-950">{{ __('Banner content') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('This banner is shown on the desktop homepage. Enter each text field in all three languages.') }}</p>
            </div>
            <div class="grid gap-4 xl:grid-cols-3">
                @foreach ($locales as $locale => $localeName)
                    <fieldset class="grid content-start gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <legend class="px-2 text-sm font-black text-violet-700">{{ $localeName }} <span class="text-xs font-medium text-slate-400">({{ strtoupper($locale) }})</span></legend>
                        <label class="text-sm font-bold text-slate-700">{{ __('Eyebrow / badge') }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="translations[eyebrow][{{ $locale }}]" value="{{ old('translations.eyebrow.'.$locale, $hero->translated('eyebrow', $locale)) }}" maxlength="120" required></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Main heading') }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="translations[heading][{{ $locale }}]" value="{{ old('translations.heading.'.$locale, $hero->translated('heading', $locale)) }}" maxlength="180" required></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Highlighted heading') }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="translations[highlighted_heading][{{ $locale }}]" value="{{ old('translations.highlighted_heading.'.$locale, $hero->translated('highlighted_heading', $locale)) }}" maxlength="120" required></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Description') }}<textarea dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="translations[description][{{ $locale }}]" rows="3" maxlength="1000" required>{{ old('translations.description.'.$locale, $hero->translated('description', $locale)) }}</textarea></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Image description for accessibility') }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="translations[image_alt][{{ $locale }}]" value="{{ old('translations.image_alt.'.$locale, $hero->translated('image_alt', $locale)) }}" maxlength="180" required></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Offer badge label') }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="translations[offer_label][{{ $locale }}]" value="{{ old('translations.offer_label.'.$locale, $hero->translated('offer_label', $locale)) }}" maxlength="120"></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Offer badge text') }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="translations[offer_text][{{ $locale }}]" value="{{ old('translations.offer_text.'.$locale, $hero->translated('offer_text', $locale)) }}" maxlength="80"></label>
                    </fieldset>
                @endforeach
            </div>
            <label class="text-sm font-bold text-slate-700">{{ __('Hero image URL') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="image_url" type="url" value="{{ $hero->image_url }}" maxlength="2048" required></label>
            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($hero->is_active)> {{ __('Show hero section on homepage') }}</label>
            <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Save banner') }}</button>
        </form>

        <section class="grid gap-6 xl:grid-cols-2" aria-label="{{ __('Manage hero buttons and stats') }}">
            <div class="space-y-4">
                <form method="POST" action="{{ route('admin.home-hero.actions.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    @csrf
                    <div>
                        <h2 class="text-lg font-black text-slate-950">{{ __('Add hero button') }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Links accept site paths, page anchors, or HTTP(S) URLs.') }}</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ($locales as $locale => $localeName)
                            <label class="text-sm font-bold text-slate-700">{{ __('Button label') }} · {{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="translations[label][{{ $locale }}]" maxlength="80" required></label>
                        @endforeach
                    </div>
                    <label class="text-sm font-bold text-slate-700">{{ __('Link') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="href" placeholder="/products or #offers" maxlength="2048" required></label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold text-slate-700">{{ __('Style') }}<select class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="style"><option value="primary">{{ __('Primary') }}</option><option value="secondary">{{ __('Secondary') }}</option></select></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $actions->count() }}" required></label>
                    </div>
                    <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" checked> {{ __('Show on homepage') }}</label>
                    <button class="justify-self-end rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" type="submit">{{ __('Add button') }}</button>
                </form>

                @forelse ($actions as $action)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <form method="POST" action="{{ route('admin.home-hero.actions.update', $action) }}" class="grid gap-4">
                            @csrf
                            @method('PUT')
                            <h3 class="font-black text-slate-950">{{ $action->translated('label') }}</h3>
                            <div class="grid gap-3 sm:grid-cols-3">
                                @foreach ($locales as $locale => $localeName)
                                    <label class="text-sm font-bold text-slate-700">{{ __('Button label') }} · {{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="translations[label][{{ $locale }}]" value="{{ old('translations.label.'.$locale, $action->translated('label', $locale)) }}" maxlength="80" required></label>
                                @endforeach
                            </div>
                            <label class="text-sm font-bold text-slate-700">{{ __('Link') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="href" value="{{ $action->href }}" maxlength="2048" required></label>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="text-sm font-bold text-slate-700">{{ __('Style') }}<select class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="style"><option value="primary" @selected($action->style === 'primary')>{{ __('Primary') }}</option><option value="secondary" @selected($action->style === 'secondary')>{{ __('Secondary') }}</option></select></label>
                                <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $action->sort_order }}" required></label>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($action->is_active)> {{ __('Show on homepage') }}</label>
                                <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" type="submit">{{ __('Save button') }}</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.home-hero.actions.destroy', $action) }}" class="mt-3 border-t border-slate-100 pt-3" onsubmit="return confirm(@js(__('Delete this hero button?')))">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm font-bold text-rose-600" type="submit">{{ __('Delete button') }}</button>
                        </form>
                    </article>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-5 text-center text-sm text-slate-500">{{ __('No hero buttons. Add one above.') }}</p>
                @endforelse
            </div>

            <div class="space-y-4">
                <form method="POST" action="{{ route('admin.home-hero.metrics.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    @csrf
                    <div>
                        <h2 class="text-lg font-black text-slate-950">{{ __('Add hero stat') }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Stats appear below the banner buttons.') }}</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($locales as $locale => $localeName)
                            <label class="text-sm font-bold text-slate-700">{{ __('Value') }} · {{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="translations[value][{{ $locale }}]" maxlength="40" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Label') }} · {{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="translations[label][{{ $locale }}]" maxlength="80" required></label>
                        @endforeach
                        <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $metrics->count() }}" required></label>
                    </div>
                    <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" checked> {{ __('Show on homepage') }}</label>
                    <button class="justify-self-end rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" type="submit">{{ __('Add stat') }}</button>
                </form>

                @forelse ($metrics as $metric)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <form method="POST" action="{{ route('admin.home-hero.metrics.update', $metric) }}" class="grid gap-4">
                            @csrf
                            @method('PUT')
                            <h3 class="font-black text-slate-950">{{ $metric->translated('value') }} · {{ $metric->translated('label') }}</h3>
                            <div class="grid gap-4 sm:grid-cols-3">
                                @foreach ($locales as $locale => $localeName)
                                    <div class="grid gap-3">
                                        <label class="text-sm font-bold text-slate-700">{{ __('Value') }} · {{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="translations[value][{{ $locale }}]" value="{{ old('translations.value.'.$locale, $metric->translated('value', $locale)) }}" maxlength="40" required></label>
                                        <label class="text-sm font-bold text-slate-700">{{ __('Label') }} · {{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="translations[label][{{ $locale }}]" value="{{ old('translations.label.'.$locale, $metric->translated('label', $locale)) }}" maxlength="80" required></label>
                                    </div>
                                @endforeach
                                <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $metric->sort_order }}" required></label>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($metric->is_active)> {{ __('Show on homepage') }}</label>
                                <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" type="submit">{{ __('Save stat') }}</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.home-hero.metrics.destroy', $metric) }}" class="mt-3 border-t border-slate-100 pt-3" onsubmit="return confirm(@js(__('Delete this hero stat?')))">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm font-bold text-rose-600" type="submit">{{ __('Delete stat') }}</button>
                        </form>
                    </article>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-5 text-center text-sm text-slate-500">{{ __('No hero stats. Add one above.') }}</p>
                @endforelse
            </div>
        </section>
    </main>
@endsection
