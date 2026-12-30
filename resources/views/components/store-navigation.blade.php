<header {{ $attributes->merge(['class' => 'hidden md:block sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 shadow-[0_12px_40px_-30px_rgba(15,23,42,0.75)] backdrop-blur-xl']) }}>
    <div class="h-0.5 origin-left bg-gradient-to-r from-violet-600 via-fuchsia-500 to-cyan-400" data-scroll-progress></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-18 items-center gap-3 sm:gap-4">
            <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ __('CyberTech home') }}">
                <img src="/img/cybertech-01.png" alt="CyberTech" class="h-9 w-auto">
            </a>
            <form class="relative hidden min-w-0 flex-1 md:block" action="{{ route('products.index') }}" method="GET" data-product-search data-suggestions-url="{{ route('products.suggestions') }}" data-searching-text="{{ __('Searching…') }}" data-no-results-text="{{ __('No matching products.') }}" data-error-text="{{ __('Unable to load suggestions.') }}">
                <label class="sr-only" for="store-search">{{ __('Search products') }}</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute start-4 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
                    <input id="store-search" name="search" type="search" value="{{ request('search') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pe-12 ps-11 text-sm outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" placeholder="{{ __('Search products') }}" autocomplete="off" data-search-input aria-expanded="false" aria-controls="store-search-suggestions">
                    <button class="absolute end-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-xl bg-violet-600 text-white" type="submit" aria-label="{{ __('Search') }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
                    </button>
                </div>
                <div id="store-search-suggestions" class="absolute inset-x-0 top-full z-50 mt-2 hidden overflow-hidden rounded-2xl border border-violet-200 bg-white p-2 shadow-2xl" data-search-suggestions role="listbox"></div>
            </form>
            <div class="ms-auto flex items-center gap-2">
                <x-language-switcher />
                <a class="relative grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-700 transition hover:border-violet-300 hover:text-violet-700" href="{{ route('cart.index') }}" aria-label="{{ __('Cart') }}">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20.5 8H6"/></svg>
                    @php
                        $cartCount = collect(session('cart', []))->sum(
                            fn ($quantity) => is_numeric($quantity) ? (int) $quantity : 0
                        );
                    @endphp
                    @if ($cartCount > 0)<span class="absolute -end-1 -top-1 grid min-h-5 min-w-5 place-items-center rounded-full bg-violet-600 px-1 text-[10px] font-bold text-white">{{ $cartCount }}</span>@endif
                </a>
                @guest
                    <a class="hidden rounded-xl px-3 py-2.5 text-sm font-bold text-slate-700 transition hover:text-violet-700 sm:inline-flex" href="{{ route('login') }}">{{ __('লগ ইন') }}</a>
                    <a class="hidden rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-700 sm:inline-flex" href="{{ route('register') }}">{{ __('রেজিস্ট্রেশন') }}</a>
                @else
                    <a class="hidden rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-700 sm:inline-flex" href="{{ route(auth()->user()->role->dashboardRouteName()) }}">{{ __('ড্যাশবোর্ড') }}</a>
                @endguest
            </div>
        </div>
        <nav class="flex h-12 items-center gap-1 overflow-x-auto border-t border-slate-100 text-sm font-semibold text-slate-600" aria-label="{{ __('Primary navigation') }}">
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('home') }}">{{ __('হোম') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('digital-services.index') }}">{{ __('Digital services') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('products.index') }}">{{ __('পণ্য') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('home') }}#categories">{{ __('ক্যাটাগরি') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('home') }}#featured">{{ __('ফিচার্ড') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('home') }}#offers">{{ __('ডিলস') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('customer-stories.index') }}">{{ __('News') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('faq') }}">{{ __('FAQ') }}</a>
            <a class="rounded-lg px-3 py-2.5 whitespace-nowrap transition hover:bg-violet-50 hover:text-violet-700" href="{{ route('contact') }}">{{ __('সাপোর্ট') }}</a>
        </nav>
        <form class="relative mb-3 md:hidden" action="{{ route('products.index') }}" method="GET" data-product-search data-suggestions-url="{{ route('products.suggestions') }}" data-searching-text="{{ __('Searching…') }}" data-no-results-text="{{ __('No matching products.') }}" data-error-text="{{ __('Unable to load suggestions.') }}">
            <label class="sr-only" for="store-mobile-search">{{ __('Search products') }}</label>
            <input id="store-mobile-search" name="search" type="search" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 px-3 text-sm outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" placeholder="{{ __('Search products') }}" autocomplete="off" data-search-input aria-expanded="false" aria-controls="store-mobile-search-suggestions">
            <div id="store-mobile-search-suggestions" class="absolute inset-x-0 top-full z-50 mt-2 hidden overflow-hidden rounded-2xl border border-violet-200 bg-white p-2 shadow-2xl" data-search-suggestions role="listbox"></div>
        </form>
    </div>
</header>

<x-mobile-store-navigation />
<x-flash-toast />
