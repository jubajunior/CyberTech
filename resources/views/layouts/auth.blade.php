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
    <body class="min-h-screen overflow-x-hidden bg-slate-950 font-sans text-slate-900 antialiased">
        <main class="relative grid min-h-screen lg:grid-cols-[minmax(0,1.05fr)_minmax(420px,0.95fr)]">
            <section class="auth-visual relative hidden overflow-hidden bg-slate-950 px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="auth-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
                <div class="auth-orb auth-orb-one absolute -end-24 -top-28 size-96 rounded-full bg-violet-500/30 blur-3xl" aria-hidden="true"></div>
                <div class="auth-orb auth-orb-two absolute -bottom-40 -start-32 size-[32rem] rounded-full bg-cyan-400/20 blur-3xl" aria-hidden="true"></div>
                <a class="relative z-10 inline-flex items-center" href="{{ route('home') }}" aria-label="{{ __('CyberTech home') }}">
                    <x-brand-logo class="h-7 w-auto" :light="true" />
                </a>
                <div class="relative z-10 max-w-xl">
                    <p class="auth-kicker mb-5 inline-flex rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-cyan-200 backdrop-blur">{{ __('আপনার টেক, এক জায়গায়') }}</p>
                    <h1 class="auth-title text-5xl font-black leading-[1.05] tracking-tight xl:text-6xl">{{ __('স্মার্ট টেকের') }}<br><span class="bg-gradient-to-r from-violet-300 via-fuchsia-300 to-cyan-300 bg-clip-text text-transparent">{{ __('স্মার্ট ঠিকানা।') }}</span></h1>
                    <p class="auth-copy mt-6 max-w-md text-lg leading-8 text-slate-300">{{ __('অরিজিনাল গ্যাজেট, ডিজিটাল সার্ভিস এবং আপনার কেনাকাটার সহজ অভিজ্ঞতা।') }}</p>
                    <div class="auth-trust mt-9 grid max-w-lg grid-cols-2 gap-3 text-sm text-slate-200">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                            <span class="mb-2 grid size-9 place-items-center rounded-xl bg-emerald-400/15 text-emerald-300">✓</span>
                            <strong class="block text-sm">{{ __('১০০% বিশ্বস্ত') }}</strong>
                            <span class="mt-1 block text-xs text-slate-400">{{ __('নিরাপদ ক্রয় ও অর্ডার') }}</span>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                            <span class="mb-2 grid size-9 place-items-center rounded-xl bg-violet-400/15 text-violet-300">↗</span>
                            <strong class="block text-sm">{{ __('দ্রুত সাপোর্ট') }}</strong>
                            <span class="mt-1 block text-xs text-slate-400">{{ __('প্রয়োজনের সময় পাশে') }}</span>
                        </div>
                    </div>
                </div>
                <p class="auth-footer relative z-10 text-xs text-slate-500">{{ __('© :year CyberTech · টেকনোলজি, আপনার মতো করে।', ['year' => now()->year]) }}</p>
            </section>

            <section class="auth-panel relative flex min-h-screen items-center justify-center overflow-hidden bg-white px-5 py-8 sm:px-8 lg:px-12">
                <div class="auth-panel-glow absolute -end-24 -top-28 size-80 rounded-full bg-violet-200/50 blur-3xl" aria-hidden="true"></div>
                <div class="absolute start-5 top-5 z-20 lg:start-8 lg:top-7">
                    <a class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white/90 px-3 py-2 text-xs font-bold text-slate-600 shadow-sm backdrop-blur transition hover:border-violet-300 hover:text-violet-700 lg:hidden" href="{{ route('home') }}">
                        <span aria-hidden="true">←</span> {{ __('হোম') }}
                    </a>
                </div>
                <div class="absolute end-5 top-5 z-20 sm:end-8 lg:end-8 lg:top-7">
                    <x-language-switcher />
                </div>
                <div class="auth-card relative z-10 w-full max-w-md">
                    <a class="mb-7 inline-flex items-center lg:hidden" href="{{ route('home') }}" aria-label="{{ __('CyberTech home') }}">
                        <x-brand-logo class="h-6 w-auto" />
                    </a>
                    @yield('content')
                </div>
            </section>
        </main>
    </body>
</html>
