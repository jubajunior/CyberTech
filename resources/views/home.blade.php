<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0f172a">
        <title>CyberTech · {{ __('টেক শপ') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f7f8fc] font-sans text-[#111827] antialiased">
        @php
            $categories = [
                ['name' => 'Laptop', 'icon' => 'laptop', 'count' => '৪২টি পণ্য'],
                ['name' => 'Smartphone', 'icon' => 'phone', 'count' => '৬৮টি পণ্য'],
                ['name' => 'Gaming', 'icon' => 'gaming', 'count' => '৩১টি পণ্য'],
                ['name' => 'Audio', 'icon' => 'audio', 'count' => '৫৪টি পণ্য'],
                ['name' => 'Accessories', 'icon' => 'keyboard', 'count' => '৯৩টি পণ্য'],
                ['name' => 'Smart Home', 'icon' => 'home', 'count' => '২৭টি পণ্য'],
            ];

            $products = [
                ['name' => 'CyberBook Pro 14', 'category' => 'Laptop', 'price' => '৳১,১৮,০০০', 'old' => '৳১,৩২,০০০', 'badge' => '১০% ছাড়', 'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=85'],
                ['name' => 'Nova Pixel 5G', 'category' => 'Smartphone', 'price' => '৳৬৮,৫০০', 'old' => '', 'badge' => 'নতুন', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=85'],
                ['name' => 'Pulse Wireless ANC', 'category' => 'Audio', 'price' => '৳১২,৯০০', 'old' => '৳১৫,৫০০', 'badge' => 'বেস্টসেলার', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=85'],
                ['name' => 'Vector Gaming Mouse', 'category' => 'Accessories', 'price' => '৳৪,৮৫০', 'old' => '', 'badge' => 'হট', 'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=800&q=85'],
                ['name' => 'PlayStation 5 Demo', 'category' => 'Gaming', 'price' => '৳৭৫,০০০', 'old' => '', 'badge' => 'স্টক সীমিত', 'image' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?auto=format&fit=crop&w=800&q=85'],
                ['name' => 'Smart Watch Air', 'category' => 'Smart Home', 'price' => '৳১৮,৯০০', 'old' => '৳২১,০০০', 'badge' => 'নতুন', 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=85'],
            ];
        @endphp

        <div class="bg-[#07111f] text-slate-300">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-2 text-xs sm:px-6 lg:px-8">
                <p class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-emerald-400"></span>{{ __('অরিজিনাল প্রোডাক্ট • ওয়ারেন্টি • নিরাপদ পেমেন্ট') }}</p>
                <p class="hidden sm:block">{{ __('ডেমো ই-কমার্স স্টোর') }}</p>
            </div>
        </div>

        <header class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 shadow-[0_12px_40px_-30px_rgba(15,23,42,0.75)] backdrop-blur-xl">
            <div class="h-0.5 overflow-hidden bg-transparent">
                <div class="h-full origin-left bg-gradient-to-r from-violet-600 via-fuchsia-500 to-cyan-400" data-scroll-progress></div>
            </div>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-18 items-center gap-4">
                    <a href="{{ route('home') }}" class="group shrink-0 rounded-lg" aria-label="CyberTech home">
                        <img src="/img/cybertech-01.png" alt="CyberTech" class="h-9 w-auto transition duration-300 group-hover:scale-[1.03]">
                    </a>
                    <form class="hidden flex-1 md:block" action="{{ route('home') }}" method="GET">
                        <label class="sr-only" for="search">{{ __('পণ্য খুঁজুন') }}</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute start-4 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
                            <input id="search" name="search" type="search" class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 py-3 pe-12 ps-11 text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" placeholder="{{ __('ল্যাপটপ, ফোন, গেমিং gear খুঁজুন') }}">
                            <button class="absolute end-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-xl bg-violet-600 text-white shadow-md shadow-violet-600/20 transition hover:bg-violet-700" type="submit" aria-label="{{ __('খুঁজুন') }}">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
                            </button>
                        </div>
                    </form>
                    <nav class="ms-auto flex items-center gap-2">
                        <x-language-switcher />
                        @auth
                            <a class="hidden rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold sm:inline-flex" href="{{ route(auth()->user()->role->dashboardRouteName()) }}">{{ __('ড্যাশবোর্ড') }}</a>
                        @else
                            <a class="hidden rounded-xl px-3 py-2.5 text-sm font-bold text-slate-700 transition hover:text-violet-700 sm:inline-flex" href="{{ route('login') }}">{{ __('লগ ইন') }}</a>
                            <a class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-violet-700" href="{{ route('register') }}">{{ __('রেজিস্ট্রেশন') }}</a>
                        @endauth
                    </nav>
                </div>
                <div class="border-t border-slate-100">
                    <nav class="flex h-12 items-center gap-2 overflow-x-auto text-sm font-semibold text-slate-600" aria-label="{{ __('প্রধান নেভিগেশন') }}">
                        <a class="nav-link active whitespace-nowrap rounded-lg px-3 text-violet-700" data-nav-link href="{{ route('home') }}">{{ __('হোম') }}</a>
                        <a class="nav-link whitespace-nowrap rounded-lg px-3 transition hover:bg-violet-50 hover:text-violet-700" data-nav-link href="#categories">{{ __('ক্যাটাগরি') }}</a>
                        <a class="nav-link whitespace-nowrap rounded-lg px-3 transition hover:bg-violet-50 hover:text-violet-700" data-nav-link href="#featured">{{ __('ফিচার্ড') }}</a>
                        <a class="nav-link whitespace-nowrap rounded-lg px-3 transition hover:bg-violet-50 hover:text-violet-700" data-nav-link href="#offers">{{ __('ডিলস') }}</a>
                        <a class="nav-link whitespace-nowrap rounded-lg px-3 transition hover:bg-violet-50 hover:text-violet-700" data-nav-link href="#footer">{{ __('কন্টাক্ট') }}</a>
                    </nav>
                </div>
                <form class="mb-3 md:hidden" action="{{ route('home') }}" method="GET">
                    <label class="sr-only" for="mobile-search">{{ __('পণ্য খুঁজুন') }}</label>
                    <div class="relative">
                        <input id="mobile-search" name="search" type="search" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pe-11 ps-3 text-sm outline-none transition focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" placeholder="{{ __('পণ্য খুঁজুন') }}">
                        <button class="absolute end-1.5 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg bg-violet-600 text-white" type="submit" aria-label="{{ __('খুঁজুন') }}">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
                        </button>
                    </div>
                </form>
            </div>
        </header>

        <main>
            <section class="hero-mesh overflow-hidden bg-[rgb(7,17,31)] text-white">
                <div class="hero-ambient hero-ambient-one" aria-hidden="true"></div>
                <div class="hero-ambient hero-ambient-two" aria-hidden="true"></div>
                <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-14 sm:px-6 md:py-18 lg:grid-cols-[1.05fr_.95fr] lg:px-8 lg:py-24">
                    <div class="reveal relative z-10">
                        <span class="rgb-pulse inline-flex items-center gap-2 rounded-full border border-[rgb(57,226,255)]/35 bg-[rgb(7,17,31)]/75 px-4 py-2 text-xs font-bold text-[rgb(165,243,252)]"><span class="size-2 animate-pulse rounded-full bg-[rgb(57,226,255)]"></span>{{ __('নতুন কালেকশন ২০২৬') }}</span>
                        <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.04] tracking-[-0.035em] sm:text-5xl lg:text-[4.25rem]">{{ __('আপনার পরের টেক') }} <span class="rgb-text">{{ __('এখানেই।') }}</span></h1>
                        <p class="mt-6 max-w-xl text-base leading-7 text-[rgb(226,232,240)] sm:text-lg">{{ __('ল্যাপটপ, স্মার্টফোন ও গেমিং gear-এর বিশ্বস্ত নির্বাচনে পছন্দ করুন দারুণ অফার।') }}</p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a class="rgb-spectrum group inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-bold text-white transition hover:-translate-y-1 hover:brightness-110" href="#featured">{{ __('কেনাকাটা শুরু করুন') }} <span class="transition group-hover:translate-x-1" aria-hidden="true">→</span></a>
                            <a class="rounded-xl border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-bold backdrop-blur transition hover:-translate-y-0.5 hover:bg-white/10" href="#offers">{{ __('আজকের অফার') }}</a>
                        </div>
                        <div class="mt-9 grid max-w-lg grid-cols-3 gap-3 border-t border-white/10 pt-5">
                            <div><strong class="block text-xl text-[rgb(255,255,255)]">315+</strong><span class="text-xs text-[rgb(203,213,225)]">{{ __('পণ্য') }}</span></div>
                            <div><strong class="block text-xl text-[rgb(255,255,255)]">4.9★</strong><span class="text-xs text-[rgb(203,213,225)]">{{ __('কাস্টমার রেটিং') }}</span></div>
                            <div><strong class="block text-xl text-[rgb(255,255,255)]">24/7</strong><span class="text-xs text-[rgb(203,213,225)]">{{ __('সাপোর্ট') }}</span></div>
                        </div>
                    </div>
                    <div class="reveal reveal-delay-2 relative">
                        <div class="hero-glow absolute inset-12 rounded-full bg-[rgba(124,58,237,0.32)] blur-3xl"></div>
                        <div class="hero-orbit relative" data-hero-orbit>
                            <div class="rgb-edge absolute -inset-3 rounded-[2.25rem]"></div>
                            <img class="relative mx-auto max-h-[430px] w-full rounded-[2rem] object-cover shadow-[0_35px_90px_-35px_rgba(139,92,246,0.65)] ring-1 ring-white/10" src="https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?auto=format&fit=crop&w=1200&q=90" alt="Premium laptop setup">
                            <div class="absolute -start-3 bottom-8 rounded-2xl border border-white/15 bg-slate-950/85 px-4 py-3 shadow-xl backdrop-blur">
                                <p class="text-xs text-[rgb(203,213,225)]">{{ __('আজকের ডিল') }}</p>
                                <p class="mt-1 font-black text-[rgb(144,255,190)]">-20% OFF</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="border-b border-slate-200 bg-[#f8fafc]" id="categories">
                <div class="mx-auto grid max-w-7xl grid-cols-2 gap-px bg-slate-200 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($categories as $index => $category)
                        <a class="reveal group bg-white px-4 py-7 text-center transition hover:bg-violet-50" style="transition-delay: {{ $index * 45 }}ms" href="#featured">
                            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-slate-100 text-slate-700 transition duration-300 group-hover:-translate-y-2 group-hover:rotate-3 group-hover:bg-violet-100 group-hover:text-violet-700">
                                <x-home-icon :name="$category['icon']" class="size-7" />
                            </span>
                            <span class="mt-3 block text-sm font-bold transition group-hover:text-violet-700">{{ __($category['name']) }}</span>
                            <span class="mt-1 block text-xs text-slate-400">{{ __($category['count']) }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20" id="featured">
                <div class="reveal flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('জনপ্রিয় পণ্য') }}</p>
                        <h2 class="mt-2 text-3xl font-extrabold tracking-[-0.025em] sm:text-4xl">{{ __('ফিচার্ড প্রোডাক্ট') }}</h2>
                    </div>
                    <a class="group shrink-0 text-sm font-bold text-slate-700 hover:text-violet-700" href="#featured">{{ __('সব দেখুন') }} <span class="inline-block transition group-hover:translate-x-1">→</span></a>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $index => $product)
                        <article class="reveal product-card group overflow-hidden rounded-2xl border border-slate-200 bg-white" style="transition-delay: {{ ($index % 3) * 90 }}ms">
                            <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                                <img class="size-full object-cover transition duration-500 group-hover:scale-105" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                                <span class="absolute start-3 top-3 rounded-lg bg-white/95 px-3 py-1.5 text-xs font-bold text-slate-800 shadow-sm">{{ __($product['badge']) }}</span>
                            </div>
                            <div class="p-5">
                                <p class="text-xs font-bold uppercase tracking-[0.14em] text-violet-700">{{ __($product['category']) }}</p>
                                <h3 class="mt-2 text-lg font-bold tracking-tight">{{ $product['name'] }}</h3>
                                <div class="mt-4 flex items-center justify-between gap-3">
                                    <div>
                                        <span class="text-lg font-black">{{ __($product['price']) }}</span>
                                        @if ($product['old'])
                                            <span class="ms-2 text-sm text-slate-400 line-through">{{ __($product['old']) }}</span>
                                        @endif
                                    </div>
                                    <button class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-950 text-white transition hover:rotate-90 hover:bg-violet-700" type="button" aria-label="{{ $product['name'] }} {{ __('কার্টে যোগ করুন') }}">+</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="bg-gradient-to-r from-indigo-800 via-violet-700 to-fuchsia-700" id="offers">
                <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
                    <div class="reveal text-white">
                        <p class="text-sm font-bold uppercase tracking-[0.14em] text-violet-100">{{ __('সাপ্তাহিক ডিল') }}</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.025em] sm:text-4xl">{{ __('গেমিং সেটআপে ২০% পর্যন্ত সাশ্রয়') }}</h2>
                        <p class="mt-4 max-w-lg leading-7 text-violet-50">{{ __('মাউস, কিবোর্ড ও হেডসেট—চয়ন করুন স্টাইলিশ গেমিং পারফরম্যান্স। অফার সীমিত সময়ের জন্য।') }}</p>
                        <a class="mt-7 inline-flex rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-800 shadow-lg transition hover:-translate-y-1" href="#featured">{{ __('ডিল দেখুন') }} →</a>
                    </div>
                    <img class="reveal reveal-delay-2 max-h-72 w-full rounded-2xl object-cover shadow-[0_30px_60px_-25px_rgba(8,47,73,0.7)]" src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1000&q=85" alt="Gaming setup">
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-slate-200/60"><span class="grid size-12 place-items-center rounded-xl bg-violet-50 text-violet-700"><x-home-icon name="truck" /></span><h3 class="mt-4 font-bold">{{ __('দ্রুত ডেলিভারি') }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ __('সারা বাংলাদেশের নির্ধারিত এলাকায় দ্রুত ডেলিভারি।') }}</p></div>
                    <div class="reveal reveal-delay-1 rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-slate-200/60"><span class="grid size-12 place-items-center rounded-xl bg-violet-50 text-violet-700"><x-home-icon name="shield" /></span><h3 class="mt-4 font-bold">{{ __('নিরাপদ কেনাকাটা') }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ __('নিরাপদ পেমেন্ট ও যাচাই করা ডেমো পণ্য।') }}</p></div>
                    <div class="reveal reveal-delay-2 rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-slate-200/60"><span class="grid size-12 place-items-center rounded-xl bg-violet-50 text-violet-700"><x-home-icon name="headset" /></span><h3 class="mt-4 font-bold">{{ __('সাপোর্ট') }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ __('কেনার আগে বা পরে সহায়তার জন্য আমাদের টিম।') }}</p></div>
                </div>
            </section>
        </main>

        <footer class="bg-slate-950 text-slate-300" id="footer">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-4 lg:px-8">
                <div><img src="/img/cybertech-01.png" alt="CyberTech" class="h-8 brightness-0 invert"><p class="mt-4 text-sm leading-6 text-slate-400">{{ __('আধুনিক টেক প্রোডাক্টের বিশ্বস্ত ডেমো দোকান।') }}</p></div>
                <div><h3 class="font-bold text-white">{{ __('শপ') }}</h3><div class="mt-4 grid gap-3 text-sm"><a href="#featured">Laptop</a><a href="#featured">Smartphone</a><a href="#featured">Gaming</a></div></div>
                <div><h3 class="font-bold text-white">{{ __('সহায়তা') }}</h3><div class="mt-4 grid gap-3 text-sm"><a href="#footer">{{ __('ডেলিভারি') }}</a><a href="#footer">{{ __('রিটার্ন') }}</a><a href="#footer">{{ __('যোগাযোগ') }}</a></div></div>
                <div><h3 class="font-bold text-white">{{ __('নিউজলেটার') }}</h3><p class="mt-4 text-sm text-slate-300">{{ __('নতুন পণ্য ও অফার সম্পর্কে জানুন।') }}</p><form class="mt-4 flex gap-2"><input class="min-w-0 flex-1 rounded-lg border border-slate-600 bg-slate-900 px-3 py-2 text-sm" type="email" placeholder="Email"><button class="rounded-lg bg-violet-500 px-3 py-2 text-sm font-bold text-white" type="button">{{ __('যোগ') }}</button></form></div>
            </div>
            <div class="border-t border-slate-800"><p class="mx-auto max-w-7xl px-4 py-5 text-xs text-slate-500 sm:px-6 lg:px-8">© {{ now()->year }} CyberTech · {{ __('ডেমো ওয়েবসাইট') }}</p></div>
        </footer>
    </body>
</html>
