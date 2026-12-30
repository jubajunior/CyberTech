@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('About page'))
@section('breadcrumb', __('About page'))

@section('content')
    <main class="mx-auto max-w-7xl space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Site content') }}</p>
                <h1 class="mt-1 text-2xl font-black text-slate-950">{{ __('About page') }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">{{ __('Edit the public About page in English, Bengali, and Arabic. Your changes appear immediately on the storefront.') }}</p>
            </div>
            <a class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-violet-200 hover:text-violet-700" href="{{ route('about') }}" target="_blank" rel="noopener">{{ __('Preview page') }} ↗</a>
        </div>

        <form method="POST" action="{{ route('admin.about.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-5 xl:grid-cols-3">
                @foreach ($locales as $locale => $localeName)
                    <fieldset class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <legend class="px-2 text-sm font-black text-violet-700">{{ $localeName }} <span class="font-medium text-slate-400">({{ strtoupper($locale) }})</span></legend>

                        @foreach ($fields as $field => $definition)
                            @php
                                $name = "translations[{$field}][{$locale}]";
                                $value = old("translations.{$field}.{$locale}", $settings->aboutText($field, $locale));
                            @endphp
                            <label class="block text-sm font-bold text-slate-700">
                                {{ __($definition['label']) }}
                                @if ($definition['type'] === 'textarea')
                                    <textarea dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 min-h-28 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 font-normal leading-6 text-slate-800 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100" name="{{ $name }}" rows="4" maxlength="{{ $definition['max'] }}" required>{{ $value }}</textarea>
                                @else
                                    <input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 font-normal text-slate-800 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-100" name="{{ $name }}" value="{{ $value }}" maxlength="{{ $definition['max'] }}" required>
                                @endif
                                @error("translations.{$field}.{$locale}")
                                    <span class="mt-1 block text-xs font-semibold text-rose-600">{{ $message }}</span>
                                @enderror
                            </label>
                        @endforeach
                    </fieldset>
                @endforeach
            </div>

            <div class="sticky bottom-4 flex justify-end">
                <button class="rounded-xl bg-violet-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-violet-950/20 transition hover:bg-violet-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700" type="submit">{{ __('Save About page') }}</button>
            </div>
        </form>
    </main>
@endsection
