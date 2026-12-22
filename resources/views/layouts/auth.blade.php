<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#111827">
        <title>@yield('title') · CyberTech</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <x-store-navigation />
        <main class="grid min-h-[calc(100vh-144px)] lg:grid-cols-2">
            <section class="relative hidden overflow-hidden bg-slate-950 px-12 py-14 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">
                <div class="absolute -end-36 -top-32 size-[30rem] rounded-full bg-blue-500/20 blur-3xl"></div>
                <a class="relative inline-flex items-center" href="{{ route('login') }}">
                    <x-brand-logo class="h-7 w-auto" :light="true" />
                </a>
                <div class="relative max-w-lg">
                    <p class="mb-5 text-sm font-bold uppercase tracking-[0.24em] text-blue-300">{{ __('আপনার টেক, এক জায়গায়') }}</p>
                    <h1 class="text-5xl font-black leading-tight tracking-tight">{{ __('স্মার্ট টেকের') }}<br>{{ __('স্মার্ট ঠিকানা।') }}</h1>
                    <p class="mt-6 max-w-md text-lg leading-8 text-slate-300">{{ __('অরিজিনাল গ্যাজেট, বিশ্বস্ত সার্ভিস এবং আপনার কেনাকাটার সহজ অভিজ্ঞতা।') }}</p>
                    <div class="mt-10 flex flex-wrap gap-3 text-sm text-slate-200">
                        <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2">{{ __('✓ ১০০% অরিজিনাল') }}</span>
                        <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2">{{ __('✓ দ্রুত ডেলিভারি') }}</span>
                    </div>
                </div>
                <p class="relative text-sm text-slate-500">{{ __('© :year CyberTech · টেকনোলজি, আপনার মতো করে।', ['year' => now()->year]) }}</p>
            </section>

            <section class="relative flex items-center justify-center px-5 py-10 sm:px-8">
                <div class="absolute end-5 top-5 sm:end-8">
                    <x-language-switcher />
                </div>
                <div class="w-full max-w-md">
                    <a class="mb-10 inline-flex items-center lg:hidden" href="{{ route('login') }}">
                        <x-brand-logo class="h-6 w-auto" />
                    </a>
                    @yield('content')
                </div>
            </section>
        </main>
    </body>
</html>
