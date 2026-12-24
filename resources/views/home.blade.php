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
        <x-store-navigation />

        <main class="md:hidden pb-28" data-mobile-home>
            @php
                $heroImage = $featuredProducts[0]['image'] ?? 'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?auto=format&fit=crop&w=900&q=90';
            @endphp

            <section class="px-4 pt-4">
                <div class="relative overflow-hidden rounded-[2.25rem] border border-violet-200 bg-violet-100 p-5 shadow-[0_18px_42px_-34px_rgba(76,29,149,.45)]">
                    <div class="absolute -end-16 -top-20 size-52 rounded-full bg-white/55"></div>
                    <div class="relative max-w-[62%]">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('New collection') }}</p>
                        <h1 class="mt-3 text-3xl font-black leading-tight text-slate-950">{{ __('Your next tech, at your door.') }}</h1>
                        <a class="mt-5 inline-flex rounded-xl bg-violet-700 px-4 py-3 text-sm font-bold text-white shadow-sm" href="#mobile-featured">{{ __('Shop now') }}</a>
                    </div>
                    <img class="absolute -end-14 bottom-[-1.5rem] h-52 w-52 rounded-full object-cover ring-8 ring-white/40" src="{{ $heroImage }}" alt="{{ __('Premium laptop setup') }}">
                </div>
            </section>

            <section class="px-4 pt-7" id="mobile-categories">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('Browse') }}</p>
                        <h2 class="mt-1 text-xl font-black text-slate-950">{{ __('Categories') }}</h2>
                    </div>
                    <a class="text-xs font-bold text-violet-700" href="{{ route('products.index') }}">{{ __('View all') }} →</a>
                </div>
                <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                    @foreach ($categories as $category)
                        <a class="shrink-0 rounded-2xl border border-violet-200 bg-white px-3 py-3 text-center shadow-[0_10px_24px_-20px_rgba(76,29,149,.55)]" href="{{ route('categories.show', $category['slug']) }}">
                            <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-violet-50 text-violet-700">
                                <x-home-icon :name="$category['icon']" class="size-6" />
                            </span>
                            <span class="mt-2 block max-w-20 truncate text-xs font-bold text-slate-800">{{ __($category['name']) }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="px-4 pt-7" id="mobile-featured">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('Popular') }}</p>
                        <h2 class="mt-1 text-xl font-black text-slate-950">{{ __('Popular items') }}</h2>
                    </div>
                    <a class="text-xs font-bold text-violet-700" href="{{ route('products.index') }}">{{ __('View all') }} →</a>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    @foreach ($featuredProducts as $product)
                        <article class="overflow-hidden rounded-[1.6rem] border border-violet-200 bg-white shadow-[0_12px_30px_-24px_rgba(76,29,149,.55)]">
                            <a class="relative block aspect-square overflow-hidden bg-slate-100" href="{{ route('products.show', $product['slug']) }}">
                                <img class="size-full object-cover" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                                <span class="absolute start-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-black text-violet-700 shadow-sm">{{ __($product['badge']) }}</span>
                            </a>
                            <div class="p-3">
                                <p class="truncate text-sm font-black text-slate-900">{{ $product['name'] }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ __($product['category']) }}</p>
                                <div class="mt-3 flex items-center justify-between gap-2">
                                    <strong class="text-sm text-slate-950">{{ $product['price'] }}</strong>
                                    <form method="POST" action="{{ route('cart.store', $product['slug']) }}">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button class="grid size-9 place-items-center rounded-xl bg-violet-700 text-lg text-white" type="submit" aria-label="{{ __('Add :product to cart', ['product' => $product['name']]) }}">+</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            @if ($newArrivals->isNotEmpty())
                <section class="px-4 pb-8 pt-7">
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('Fresh') }}</p>
                            <h2 class="mt-1 text-xl font-black text-slate-950">{{ __('New arrivals') }}</h2>
                        </div>
                        <a class="text-xs font-bold text-violet-700" href="{{ route('products.index') }}">{{ __('View all') }} →</a>
                    </div>
                    <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                        @foreach ($newArrivals as $product)
                            <article class="w-56 shrink-0 overflow-hidden rounded-[1.6rem] border border-violet-200 bg-white shadow-[0_12px_30px_-24px_rgba(76,29,149,.55)]">
                                <a class="block" href="{{ route('products.show', $product) }}">
                                    @if ($product->image_url)
                                        <img class="h-36 w-full object-cover" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                    @else
                                        <div class="grid h-36 place-items-center bg-slate-100 text-sm text-slate-400">{{ __('No image') }}</div>
                                    @endif
                                </a>
                                <div class="p-3">
                                    <p class="truncate text-sm font-black">{{ $product->name }}</p>
                                    <div class="mt-2 flex items-center justify-between gap-2">
                                        <strong>৳{{ number_format((float) $product->price, 2) }}</strong>
                                        <form method="POST" action="{{ route('cart.store', $product) }}">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button class="grid size-9 place-items-center rounded-xl bg-violet-700 text-lg text-white" type="submit" aria-label="{{ __('Add :product to cart', ['product' => $product->name]) }}">+</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <x-collaboration-section :mobile="true" />
            <x-testimonial-section :mobile="true" />
        </main>

        <main class="hidden md:block">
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
                            <img class="relative mx-auto max-h-[430px] w-full rounded-[2rem] object-cover shadow-[0_35px_90px_-35px_rgba(139,92,246,0.65)] ring-1 ring-white/10" src="https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?auto=format&fit=crop&w=1200&q=90" alt="{{ __('Premium laptop setup') }}">
                            <div class="absolute -start-3 bottom-8 rounded-2xl border border-white/15 bg-slate-950/85 px-4 py-3 shadow-xl backdrop-blur">
                                <p class="text-xs text-[rgb(203,213,225)]">{{ __('আজকের ডিল') }}</p>
                                <p class="mt-1 font-black text-[rgb(144,255,190)]">-20% OFF</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="border-b border-slate-200 bg-[#f8fafc]" id="categories">
                <div class="mx-auto grid max-w-7xl grid-cols-2 gap-px bg-slate-200 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($categories as $index => $category)
                        <a class="reveal group bg-white px-3 py-4 text-center transition hover:bg-violet-50 sm:px-4 sm:py-5" style="transition-delay: {{ $index * 45 }}ms" href="{{ route('categories.show', $category['slug']) }}">
                            <span class="mx-auto grid size-11 place-items-center rounded-xl bg-slate-100 text-slate-700 transition duration-300 group-hover:-translate-y-1 group-hover:rotate-3 group-hover:bg-violet-100 group-hover:text-violet-700 sm:size-12">
                                <x-home-icon :name="$category['icon']" class="size-6" />
                            </span>
                            <span class="mt-2 block text-xs font-bold leading-tight transition group-hover:text-violet-700 sm:text-sm">{{ __($category['name']) }}</span>
                            <span class="mt-0.5 block text-[10px] text-slate-400 sm:text-xs">{{ $category['count'] }}</span>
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
                    @foreach ($featuredProducts as $index => $product)
                        <article class="reveal product-card group overflow-hidden rounded-2xl border border-slate-200 bg-white" style="transition-delay: {{ ($index % 3) * 90 }}ms">
                            <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                                <a href="{{ route('products.show', $product['slug']) }}" aria-label="{{ $product['name'] }}">
                                    <img class="size-full object-cover transition duration-500 group-hover:scale-105" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                                </a>
                                <span class="absolute start-3 top-3 rounded-lg bg-white/95 px-3 py-1.5 text-xs font-bold text-slate-800 shadow-sm">{{ __($product['badge']) }}</span>
                            </div>
                            <div class="p-5">
                                <p class="text-xs font-bold uppercase tracking-[0.14em] text-violet-700">{{ __($product['category']) }}</p>
                                <h3 class="mt-2 text-lg font-bold tracking-tight"><a class="hover:text-violet-700" href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a></h3>
                                <div class="mt-4 flex items-center justify-between gap-3">
                                    <div>
                                        <span class="text-lg font-black">{{ $product['price'] }}</span>
                                        @if ($product['old'])
                                            <span class="ms-2 text-sm text-slate-400 line-through">{{ $product['old'] }}</span>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('cart.store', $product['slug']) }}">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-950 text-white transition hover:rotate-90 hover:bg-violet-700" type="submit" aria-label="{{ $product['name'] }} {{ __('কার্টে যোগ করুন') }}">+</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            @if ($newArrivals->isNotEmpty())
                <section class="border-y border-slate-200 bg-white">
                    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
                        <div class="reveal flex items-end justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('নতুন এসেছে') }}</p>
                                <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ __('নতুন অ্যারাইভাল') }}</h2>
                            </div>
                            <a class="text-sm font-bold text-slate-700 hover:text-violet-700" href="{{ route('products.index') }}">{{ __('সব প্রোডাক্ট') }} →</a>
                        </div>
                        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($newArrivals as $index => $product)
                                <article class="reveal group overflow-hidden rounded-2xl border border-slate-200 bg-white" style="transition-delay: {{ $index * 70 }}ms">
                                    <a class="block" href="{{ route('products.show', $product) }}">
                                        @if ($product->image_url)
                                            <img class="h-48 w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                        @else
                                            <div class="grid h-48 place-items-center bg-slate-100 text-sm text-slate-400">{{ __('No image') }}</div>
                                        @endif
                                    </a>
                                    <div class="p-4">
                                        <p class="text-xs font-bold text-violet-700">{{ $product->category?->name }}</p>
                                        <h3 class="mt-1 truncate font-bold"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                                        <div class="mt-3 flex items-center justify-between gap-3">
                                            <strong>৳{{ number_format((float) $product->price, 2) }}</strong>
                                            <form method="POST" action="{{ route('cart.store', $product) }}">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button class="grid size-9 place-items-center rounded-lg bg-slate-950 text-white hover:bg-violet-700" type="submit" aria-label="{{ __('Add :product to cart', ['product' => $product->name]) }}">+</button>
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            <section class="bg-gradient-to-r from-indigo-800 via-violet-700 to-fuchsia-700" id="offers">
                <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
                    <div class="reveal text-white">
                        <p class="text-sm font-bold uppercase tracking-[0.14em] text-violet-100">{{ __('সাপ্তাহিক ডিল') }}</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.025em] sm:text-4xl">{{ __('গেমিং সেটআপে ২০% পর্যন্ত সাশ্রয়') }}</h2>
                        <p class="mt-4 max-w-lg leading-7 text-violet-50">{{ __('মাউস, কিবোর্ড ও হেডসেট—চয়ন করুন স্টাইলিশ গেমিং পারফরম্যান্স। অফার সীমিত সময়ের জন্য।') }}</p>
                        <a class="mt-7 inline-flex rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-800 shadow-lg transition hover:-translate-y-1" href="#featured">{{ __('ডিল দেখুন') }} →</a>
                    </div>
                    <img class="reveal reveal-delay-2 max-h-72 w-full rounded-2xl object-cover shadow-[0_30px_60px_-25px_rgba(8,47,73,0.7)]" src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1000&q=85" alt="{{ __('Gaming setup') }}">
                </div>
            </section>

            <x-collaboration-section />
            <x-testimonial-section />

            <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-slate-200/60"><span class="grid size-12 place-items-center rounded-xl bg-violet-50 text-violet-700"><x-home-icon name="truck" /></span><h3 class="mt-4 font-bold">{{ __('দ্রুত ডেলিভারি') }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ __('সারা বাংলাদেশের নির্ধারিত এলাকায় দ্রুত ডেলিভারি।') }}</p></div>
                    <div class="reveal reveal-delay-1 rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-slate-200/60"><span class="grid size-12 place-items-center rounded-xl bg-violet-50 text-violet-700"><x-home-icon name="shield" /></span><h3 class="mt-4 font-bold">{{ __('নিরাপদ কেনাকাটা') }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ __('নিরাপদ পেমেন্ট ও যাচাই করা পণ্য।') }}</p></div>
                    <div class="reveal reveal-delay-2 rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-slate-200/60"><span class="grid size-12 place-items-center rounded-xl bg-violet-50 text-violet-700"><x-home-icon name="headset" /></span><h3 class="mt-4 font-bold">{{ __('সাপোর্ট') }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ __('কেনার আগে বা পরে সহায়তার জন্য আমাদের টিম।') }}</p></div>
                </div>
            </section>
        </main>

        <footer class="hidden bg-slate-950 text-slate-300 md:block" id="footer">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-5 lg:px-8">
                <div><img src="/img/cybertech-01.png" alt="CyberTech" class="h-8 brightness-0 invert"><p class="mt-4 text-sm leading-6 text-slate-400">{{ __('আধুনিক টেক প্রোডাক্টের বিশ্বস্ত অনলাইন দোকান।') }}</p></div>
                <div><h3 class="font-bold text-white">{{ __('শপ') }}</h3><div class="mt-4 grid gap-3 text-sm"><a href="#featured">{{ __('Laptop') }}</a><a href="#featured">{{ __('Smartphone') }}</a><a href="#featured">{{ __('Gaming') }}</a></div></div>
                <div><h3 class="font-bold text-white">{{ __('সহায়তা') }}</h3><div class="mt-4 grid gap-3 text-sm"><a href="{{ route('shipping-policy') }}">{{ __('ডেলিভারি') }}</a><a href="{{ route('return-refund') }}">{{ __('রিটার্ন') }}</a><a href="{{ route('contact') }}">{{ __('যোগাযোগ') }}</a><a href="{{ route('faq') }}">{{ __('FAQ') }}</a></div></div>
                <div><h3 class="font-bold text-white">{{ __('Legal') }}</h3><div class="mt-4 grid gap-3 text-sm"><a href="{{ route('privacy') }}">{{ __('Privacy') }}</a><a href="{{ route('terms') }}">{{ __('Terms') }}</a><a href="{{ route('about') }}">{{ __('About') }}</a></div></div>
                <div><h3 class="font-bold text-white">{{ __('নিউজলেটার') }}</h3><p class="mt-4 text-sm text-slate-300">{{ __('নতুন পণ্য ও অফার সম্পর্কে জানুন।') }}</p>
                    @if (session('newsletter_status'))<p class="mt-3 text-xs font-bold text-emerald-300">{{ session('newsletter_status') }}</p>@endif
                    <form class="mt-4 flex gap-2" action="{{ route('newsletter.store') }}" method="POST">
                        @csrf
                        <input class="min-w-0 flex-1 rounded-lg border border-slate-600 bg-slate-900 px-3 py-2 text-sm" type="email" name="email" placeholder="{{ __('Email') }}" required>
                        <button class="rounded-lg bg-violet-500 px-3 py-2 text-sm font-bold text-white" type="submit">{{ __('যোগ') }}</button>
                    </form>
                </div>
            </div>
            <div class="border-t border-slate-800"><p class="mx-auto max-w-7xl px-4 py-5 text-xs text-slate-500 sm:px-6 lg:px-8">© {{ now()->year }} CyberTech</p></div>
        </footer>
    </body>
</html>
