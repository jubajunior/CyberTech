@props([
    'compact' => false,
    'dashboardNavigation' => [],
    'dashboardAdmin' => false,
])

@php
    $cartCount = collect(session('cart', []))->sum(
        fn ($quantity) => is_numeric($quantity) ? (int) $quantity : 0
    );
    $accountRoute = auth()->check()
        ? auth()->user()->role->dashboardRouteName()
        : 'login';
@endphp

    <div @class([
        'md:hidden' => ! $compact,
        'lg:hidden' => $compact,
    ]) data-mobile-store-navigation data-mobile-dashboard-navigation="{{ $compact ? 'true' : 'false' }}">
        <header class="sticky top-0 z-[60] border-b border-violet-200/70 bg-gradient-to-b from-white/98 to-violet-50/90 px-4 pb-3 pt-4 shadow-[0_14px_35px_-28px_rgba(76,29,149,.55)]">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-violet-600 via-fuchsia-500 to-cyan-400" aria-hidden="true"></div>
            <div class="flex items-center justify-between gap-3">
                @if ($compact && $dashboardAdmin)
                    <a class="flex min-w-0 items-center gap-3" href="{{ route('super-admin.dashboard') }}" aria-label="{{ __('Super Admin dashboard') }}">
                        <x-brand-logo class="h-8 w-auto shrink-0" />
                        <span class="min-w-0 border-s border-violet-200 ps-3">
                            <span class="block truncate text-sm font-black text-slate-900">{{ __('Admin Console') }}</span>
                            <span class="block truncate text-[11px] font-medium text-slate-500">{{ __('Super Admin Dashboard') }}</span>
                        </span>
                    </a>
                @else
                    <a class="shrink-0" href="{{ route('home') }}" aria-label="{{ __('CyberTech home') }}">
                        <x-brand-logo class="h-8 w-auto" />
                    </a>
                @endif
                <div class="flex items-center gap-2">
                    <details class="group" data-mobile-store-menu data-open-label="{{ __('Open navigation menu') }}" data-close-label="{{ __('Close navigation menu') }}">
                        <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-xl border border-violet-200 bg-white text-violet-700 shadow-sm transition hover:bg-violet-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600 marker:hidden" aria-label="{{ __('Open navigation menu') }}" aria-expanded="false" aria-controls="mobile-store-drawer">
                            <svg class="size-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <svg class="hidden size-5 group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="m18 6-12 12M6 6l12 12"/>
                            </svg>
                        </summary>
                        <div class="pointer-events-none fixed inset-0 z-[60] bg-slate-950/50 opacity-0 backdrop-blur-sm transition-opacity duration-300 group-open:pointer-events-auto group-open:opacity-100 motion-reduce:transition-none" data-mobile-menu-backdrop aria-hidden="true"></div>
                        <aside id="mobile-store-drawer" class="fixed inset-y-0 end-0 z-[61] flex w-[min(23rem,88vw)] translate-x-full flex-col border-slate-200 bg-white shadow-2xl transition-transform duration-300 ease-out group-open:translate-x-0 rtl:-translate-x-full motion-reduce:transition-none" data-mobile-menu-drawer role="dialog" aria-modal="true" aria-labelledby="mobile-store-drawer-title" aria-hidden="true" inert>
                            <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-violet-50 via-white to-cyan-50 px-5 pb-5 pt-[max(1.25rem,env(safe-area-inset-top))]">
                                <a class="flex min-w-0 items-center gap-3" href="{{ $compact && $dashboardAdmin ? route('super-admin.dashboard') : route('home') }}" aria-label="{{ $compact && $dashboardAdmin ? __('Super Admin dashboard') : __('CyberTech home') }}">
                                    <x-brand-logo class="h-8 w-auto shrink-0" />
                                    @if ($compact && $dashboardAdmin)
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-black text-slate-900">{{ __('Admin Console') }}</span>
                                            <span class="block truncate text-xs text-slate-500">{{ auth()->user()->name }}</span>
                                        </span>
                                    @endif
                                </a>
                                <h2 id="mobile-store-drawer-title" class="sr-only">{{ __('Navigation') }}</h2>
                                <button class="grid size-10 shrink-0 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-violet-300 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600" type="button" aria-label="{{ __('Close navigation menu') }}" data-mobile-menu-close>
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="m18 6-12 12M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                                <span class="text-sm font-bold text-slate-600">{{ __('Language') }}</span>
                                <x-language-switcher />
                            </div>
                            <nav class="min-h-0 flex-1 overflow-y-auto p-4 pb-[max(1rem,env(safe-area-inset-bottom))]" aria-label="{{ __('Mobile navigation menu') }}">
                                @if ($compact && $dashboardAdmin)
                                    <div class="mb-3 border-b border-slate-100 pb-3">
                                        <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-violet-700">{{ __('Admin menu') }}</p>
                                        <div class="grid gap-1.5">
                                            @foreach ($dashboardNavigation as $item)
                                                @php
                                                    $isCurrentAdminLink = request()->routeIs('super-admin.dashboard')
                                                        ? str_ends_with($item['href'], '#overview')
                                                        : (! str_contains($item['href'], '#') && request()->url() === $item['href']);
                                                @endphp
                                                <a data-mobile-store-menu-link data-mobile-dashboard-menu-link @class([
                                                    'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold transition',
                                                    'bg-violet-50 text-violet-800' => $isCurrentAdminLink,
                                                    'text-slate-700 hover:bg-violet-50 hover:text-violet-700' => ! $isCurrentAdminLink,
                                                ]) href="{{ $item['href'] }}">
                                                    <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-white text-violet-700 shadow-sm">{{ $item['icon'] }}</span>
                                                    {{ $item['label'] }}
                                                </a>
                                            @endforeach
                                            <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-violet-700 transition hover:bg-violet-50 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('home') }}" target="_blank" rel="noopener">
                                                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-violet-50">↗</span>
                                                {{ __('View website') }}
                                            </a>
                                        </div>
                                    </div>
                                @elseif (! $compact || ! $dashboardAdmin)
                                    <div class="grid gap-1.5">
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('home') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">⌂</span>
                                        {{ __('Home') }}
                                    </a>
                                                                        <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('digital-services.index') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">◇</span>
                                        {{ __('Digital services') }}
                                    </a>
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('products.index') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">▦</span>
                                        {{ __('Products') }}
                                    </a>

                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('customer-stories.index') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">▣</span>
                                        {{ __('News') }}
                                    </a>
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('cart.index') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">▱</span>
                                        {{ __('Cart') }}
                                    </a>
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ auth()->check() ? route('orders.index') : route('login') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">▤</span>
                                        {{ __('Orders') }}
                                    </a>
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route($accountRoute) }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">◉</span>
                                        {{ __('Account') }}
                                    </a>
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('faq') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">?</span>
                                        {{ __('FAQ') }}
                                    </a>
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('contact') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">@</span>
                                        {{ __('Contact') }}
                                    </a>
                                    <a data-mobile-store-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-600" href="{{ route('about') }}">
                                        <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-violet-700">i</span>
                                        {{ __('About') }}
                                    </a>
                                    </div>
                                @endif
                                @auth
                                    <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 pt-2">
                                        @csrf
                                        <button class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-rose-600 hover:bg-rose-50" type="submit">
                                            <span class="grid size-8 place-items-center rounded-lg bg-rose-50">↗</span>
                                            {{ __('লগ আউট') }}
                                        </button>
                                    </form>
                                @endauth
                            </nav>
                        </aside>
                    </details>
                </div>
            </div>

            @if (! ($compact && $dashboardAdmin))
            <form class="relative mt-3 flex items-center gap-2 rounded-2xl border border-violet-200/80 bg-white/95 p-2 shadow-[0_10px_24px_-18px_rgba(76,29,149,.65)] ring-1 ring-violet-100/50" action="{{ route('products.index') }}" method="GET" data-product-search data-suggestions-url="{{ route('products.suggestions') }}" data-searching-text="{{ __('Searching…') }}" data-no-results-text="{{ __('No matching products.') }}" data-error-text="{{ __('Unable to load suggestions.') }}">
                <svg class="ms-1 size-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/>
                </svg>
                <label class="sr-only" for="mobile-store-search">{{ __('Search products') }}</label>
                <input id="mobile-store-search" class="min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-slate-400" name="search" type="search" placeholder="{{ __('Search products') }}" autocomplete="off" data-search-input aria-expanded="false" aria-controls="mobile-store-search-suggestions">
                <button class="grid size-9 shrink-0 place-items-center rounded-xl bg-violet-700 text-white" type="submit" aria-label="{{ __('Search') }}">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
                <div id="mobile-store-search-suggestions" class="absolute inset-x-0 top-full z-50 mt-2 hidden overflow-hidden rounded-2xl border border-violet-200 bg-white p-2 shadow-2xl" data-search-suggestions role="listbox"></div>
            </form>
        </header>

        <nav class="fixed inset-x-3 bottom-[max(.75rem,env(safe-area-inset-bottom))] z-50 mx-auto max-w-md overflow-hidden rounded-[1.75rem] border border-violet-200/80 bg-white/95 px-2 pb-[max(.45rem,env(safe-area-inset-bottom))] pt-2 shadow-[0_18px_55px_-24px_rgba(76,29,149,.65)] backdrop-blur-xl" aria-label="{{ __('Mobile navigation') }}" data-mobile-nav>
            <div class="absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-violet-600 via-fuchsia-500 to-cyan-400" aria-hidden="true"></div>
            <div class="grid grid-cols-5 gap-1">
                <a @class(['flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[10px] font-bold', 'text-violet-700' => request()->routeIs('home'), 'text-slate-500' => ! request()->routeIs('home')]) href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                    <span @class(['grid size-8 place-items-center rounded-full', 'bg-violet-50' => request()->routeIs('home'), 'bg-transparent' => ! request()->routeIs('home')])><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 10v10h13V10M9.5 20v-6h5v6"/></svg></span>
                    <span>{{ __('Home') }}</span>
                </a>
                <a @class(['flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[10px] font-bold', 'text-violet-700' => request()->routeIs('products.*') || request()->routeIs('categories.*'), 'text-slate-500' => ! (request()->routeIs('products.*') || request()->routeIs('categories.*'))]) href="{{ route('products.index') }}" @if(request()->routeIs('products.*') || request()->routeIs('categories.*')) aria-current="page" @endif>
                    <span @class(['grid size-8 place-items-center rounded-full', 'bg-violet-50' => request()->routeIs('products.*') || request()->routeIs('categories.*'), 'bg-transparent' => ! (request()->routeIs('products.*') || request()->routeIs('categories.*'))])><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg></span>
                    <span>{{ __('Categories') }}</span>
                </a>
                <a @class(['flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[10px] font-bold', 'text-violet-700' => request()->routeIs('cart.*'), 'text-slate-500' => ! request()->routeIs('cart.*')]) href="{{ route('cart.index') }}" @if(request()->routeIs('cart.*')) aria-current="page" @endif>
                    <span @class(['relative grid size-8 place-items-center rounded-full', 'bg-violet-50' => request()->routeIs('cart.*'), 'bg-transparent' => ! request()->routeIs('cart.*')])>
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20.5 8H6"/></svg>
                        @if ($cartCount > 0)<span class="absolute -end-3 -top-2 grid size-4 place-items-center rounded-full bg-violet-600 text-[8px] text-white">{{ $cartCount }}</span>@endif
                    </span>
                    <span>{{ __('Cart') }}</span>
                </a>
                <a @class(['flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[10px] font-bold', 'text-violet-700' => request()->routeIs('orders.*'), 'text-slate-500' => ! request()->routeIs('orders.*')]) href="{{ auth()->check() ? route('orders.index') : route('login') }}" @if(request()->routeIs('orders.*')) aria-current="page" @endif>
                    <span @class(['grid size-8 place-items-center rounded-full', 'bg-violet-50' => request()->routeIs('orders.*'), 'bg-transparent' => ! request()->routeIs('orders.*')])><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 2h9l4 4v16H6z"/><path d="M14 2v5h5M9 12h6M9 16h6"/></svg></span>
                    <span>{{ __('Orders') }}</span>
                </a>
                <a @class(['flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[10px] font-bold', 'text-violet-700' => request()->routeIs($accountRoute), 'text-slate-500' => ! request()->routeIs($accountRoute)]) href="{{ route($accountRoute) }}" @if(request()->routeIs($accountRoute)) aria-current="page" @endif>
                    <span @class(['grid size-8 place-items-center rounded-full', 'bg-violet-50' => request()->routeIs($accountRoute), 'bg-transparent' => ! request()->routeIs($accountRoute)])><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/></svg></span>
                    <span>{{ __('Account') }}</span>
                </a>
            </div>
        </nav>
            @endif
    </div>
