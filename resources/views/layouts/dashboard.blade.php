@php
    $area = $area ?? 'customer';
    $isAdmin = $area === 'admin';
    $brandName = $isAdmin ? __('Admin Console') : __('আমার CyberTech');
    $navigation = $isAdmin
        ? [
            ['label' => __('ওভারভিউ'), 'icon' => '◫', 'href' => route('super-admin.dashboard').'#overview'],
            ['label' => __('Orders'), 'icon' => '↗', 'href' => route('admin.orders.index')],
            ['label' => __('Payment methods'), 'icon' => '৳', 'href' => route('admin.payment-methods.index')],
            ['label' => __('ইনভেন্টরি'), 'icon' => '▦', 'href' => route('super-admin.dashboard').'#inventory'],
            ['label' => __('Categories'), 'icon' => '▧', 'href' => route('admin.categories.index')],
            ['label' => __('Products'), 'icon' => '▣', 'href' => route('admin.products.index')],
            ['label' => __('রিপোর্ট'), 'icon' => '▥', 'href' => route('admin.reports.index')],
            ['label' => __('Collaborators'), 'icon' => '✧', 'href' => route('admin.collaborators.index')],
            ['label' => __('Digital services'), 'icon' => '◇', 'href' => route('admin.soft-services.index')],
            ['label' => __('Coupons'), 'icon' => '%', 'href' => route('admin.coupons.index')],
            ['label' => __('FAQ'), 'icon' => '?', 'href' => route('admin.faqs.index')],
            ['label' => __('Homepage hero'), 'icon' => '✦', 'href' => route('admin.home-hero.index')],
            ['label' => __('Newsletter'), 'icon' => '@', 'href' => route('admin.newsletters.index')],
            ['label' => __('Reviews'), 'icon' => '★', 'href' => route('admin.reviews.index')],
            ['label' => __('Settings'), 'icon' => '⚙', 'href' => route('admin.settings.edit')],
            ['label' => __('About page'), 'icon' => 'ⓘ', 'href' => route('admin.about.edit')],
            ['label' => __('Support'), 'icon' => '?', 'href' => route('admin.support.index')],
            ['label' => __('Testimonials'), 'icon' => '❝', 'href' => route('admin.testimonials.index')],
            ['label' => __('News'), 'icon' => '▣', 'href' => route('admin.customer-stories.index')],
            ['label' => __('My profile'), 'icon' => '◉', 'href' => route('profile.edit')],
        ]
        : [
            ['label' => __('ওভারভিউ'), 'icon' => '◫', 'href' => '#overview'],
            ['label' => __('আমার অর্ডার'), 'icon' => '▤', 'href' => '#orders'],
            ['label' => __('Order tracking'), 'icon' => '⌖', 'href' => route('orders.index')],
            ['label' => __('আপনার জন্য'), 'icon' => '♡', 'href' => '#recommendations'],
            ['label' => __('My profile'), 'icon' => '◉', 'href' => route('profile.edit')],
        ];
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f8fafc">
        <title>@yield('title') · CyberTech</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body data-dashboard-area="{{ $area }}" class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <x-mobile-store-navigation
            :compact="true"
            :dashboard-navigation="$navigation"
            :dashboard-admin="$isAdmin"
        />
        <x-flash-toast />

        <aside data-desktop-sidebar class="fixed inset-y-0 start-0 z-30 hidden w-64 flex-col border-e border-slate-200 bg-white transition-[width] duration-300 lg:flex">
            <a class="flex h-20 items-center border-b border-slate-100 px-7" data-sidebar-expanded href="{{ route($isAdmin ? 'super-admin.dashboard' : 'customer.dashboard') }}">
                <span class="min-w-0">
                    <x-brand-logo class="block h-6 w-auto max-w-full" />
                    <span class="mt-1 block text-[11px] font-medium text-slate-400">{{ $brandName }}</span>
                </span>
            </a>
            <a class="hidden h-20 items-center justify-center border-b border-slate-100" data-sidebar-collapsed href="{{ route($isAdmin ? 'super-admin.dashboard' : 'customer.dashboard') }}" aria-label="{{ $brandName }}">
                <span class="grid size-10 place-items-center rounded-xl bg-violet-100 text-sm font-black text-violet-700">C</span>
            </a>

            <div class="min-h-0 flex-1 overflow-y-auto px-5 pt-7" data-sidebar-content>
                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">{{ __('মেনু') }}</p>
                @if ($isAdmin)
                    <a class="mb-3 flex items-center gap-3 rounded-xl border border-violet-100 bg-violet-50 px-3 py-3 text-sm font-semibold text-violet-700 transition hover:bg-violet-100" data-sidebar-expanded href="{{ route('home') }}" target="_blank" rel="noopener">
                        <span class="grid size-7 place-items-center rounded-lg bg-white text-base">↗</span>
                        {{ __('View website') }}
                    </a>
                    <a class="mb-3 hidden items-center justify-center rounded-xl border border-violet-100 bg-violet-50 py-3 text-violet-700" data-sidebar-collapsed href="{{ route('home') }}" target="_blank" rel="noopener" title="{{ __('View website') }}" aria-label="{{ __('View website') }}">
                        <span class="grid size-8 place-items-center rounded-lg bg-white text-base">↗</span>
                    </a>
                @endif
                @if (! $isAdmin)
                    <div data-sidebar-expanded class="mx-5 mb-4 rounded-2xl bg-gradient-to-br from-blue-600 to-violet-700 p-4 text-white">
                        <p class="text-xs font-bold text-blue-100">{{ __('Ready to explore?') }}</p>
                        <p class="mt-1 text-sm font-black">{{ __('Find your next upgrade') }}</p>
                        <a class="mt-3 inline-flex rounded-lg bg-white px-3 py-2 text-xs font-bold text-blue-700" href="{{ route('products.index') }}">{{ __('Shop now') }} →</a>
                    </div>
                    <a class="mb-3 flex items-center gap-3 rounded-xl border border-blue-100 bg-blue-50 px-3 py-3 text-sm font-semibold text-blue-700 transition hover:bg-blue-100" data-sidebar-expanded href="{{ route('home') }}" target="_blank" rel="noopener">
                        <span class="grid size-7 place-items-center rounded-lg bg-white text-base">↗</span>
                        {{ __('Visit website') }}
                    </a>
                    <a class="mb-3 hidden items-center justify-center rounded-xl border border-blue-100 bg-blue-50 py-3 text-blue-700" data-sidebar-collapsed href="{{ route('home') }}" target="_blank" rel="noopener" title="{{ __('Visit website') }}" aria-label="{{ __('Visit website') }}">
                        <span class="grid size-8 place-items-center rounded-lg bg-white text-base">↗</span>
                    </a>
                    <a class="mb-3 flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700" data-sidebar-expanded href="{{ route('products.index') }}">
                        <span class="grid size-7 place-items-center rounded-lg bg-slate-100 text-base">⌕</span>
                        {{ __('Browse products') }}
                    </a>
                    <a class="mb-3 hidden items-center justify-center rounded-xl border border-slate-200 py-3 text-slate-600 hover:bg-violet-50 hover:text-violet-700" data-sidebar-collapsed href="{{ route('products.index') }}" title="{{ __('Browse products') }}" aria-label="{{ __('Browse products') }}">
                        <span class="grid size-8 place-items-center rounded-lg bg-slate-100 text-base">⌕</span>
                    </a>
                @endif
                <nav class="space-y-1">
                    @foreach ($navigation as $item)
                        <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-900" data-sidebar-expanded href="{{ $item['href'] }}">
                            <span class="grid size-7 place-items-center rounded-lg bg-slate-100 text-base">{{ $item['icon'] }}</span>
                            {{ $item['label'] }}
                        </a>
                        <a class="hidden items-center justify-center rounded-xl px-2 py-3 text-slate-500 transition hover:bg-slate-50 hover:text-slate-900" data-sidebar-collapsed href="{{ $item['href'] }}" title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}">
                            <span class="grid size-8 place-items-center rounded-lg bg-slate-100 text-base">{{ $item['icon'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-auto border-t border-slate-100 p-5" data-sidebar-expanded>
                <div class="mb-4 flex items-center gap-3 px-2">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full {{ $isAdmin ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700' }} text-sm font-bold">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="block truncate text-xs text-slate-400">{{ $isAdmin ? __('সুপার অ্যাডমিন') : __('Customer') }}</span>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" type="submit">
                        <span class="grid size-7 place-items-center rounded-lg bg-slate-100">↗</span>
                        {{ __('লগ আউট') }}
                    </button>
                </form>
            </div>
            <div class="mt-auto hidden border-t border-slate-100 p-3" data-sidebar-collapsed>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="grid size-10 w-full place-items-center rounded-xl text-slate-500 hover:bg-rose-50 hover:text-rose-600" aria-label="{{ __('লগ আউট') }}" type="submit">↗</button>
                </form>
            </div>
        </aside>

        <div data-dashboard-content class="min-h-screen transition-[padding] duration-300 lg:ps-64">
            <header class="hidden sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl lg:block" id="account">
                <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-7 lg:h-20 lg:px-10">
                    <button data-sidebar-toggle class="hidden size-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 lg:grid" type="button" aria-label="{{ __('Collapse sidebar') }}" aria-expanded="true">
                        <svg data-sidebar-toggle-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <a class="flex items-center lg:hidden" href="{{ route($isAdmin ? 'super-admin.dashboard' : 'customer.dashboard') }}">
                        <x-brand-logo class="h-5 w-auto max-w-[8rem]" />
                    </a>
                    <div class="hidden min-w-0 items-center gap-2 text-sm text-slate-400 lg:flex">
                        <span>{{ $isAdmin ? __('Admin Console') : __('আমার অ্যাকাউন্ট') }}</span>
                        <span>/</span>
                        <span class="font-semibold text-slate-700">@yield('breadcrumb')</span>
                    </div>
                    <div class="ms-auto flex items-center gap-2 sm:gap-4">
                        @if ($isAdmin)
                            <a class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-violet-300 hover:text-violet-700 sm:inline-flex" href="{{ route('home') }}" target="_blank" rel="noopener">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.8 3.8 5.8 3.8 9S14.5 18.2 12 21c-2.5-2.8-3.8-5.8-3.8-9S9.5 5.8 12 3Z"/></svg>
                                {{ __('Website') }}
                            </a>
                        @else
                            <a class="hidden items-center gap-2 rounded-xl bg-slate-950 px-3.5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-blue-700 sm:inline-flex" href="{{ route('home') }}" target="_blank" rel="noopener">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.8 3.8 5.8 3.8 9S14.5 18.2 12 21c-2.5-2.8-3.8-5.8-3.8-9S9.5 5.8 12 3Z"/></svg>
                                {{ __('Visit website') }}
                            </a>
                        @endif
                        <x-language-switcher />
                        <span class="hidden text-end sm:block">
                            <span class="block text-sm font-bold text-slate-800">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-400">{{ $isAdmin ? __('সুপার অ্যাডমিন') : __('কাস্টমার অ্যাকাউন্ট') }}</span>
                        </span>
                        <span class="grid size-9 place-items-center rounded-full {{ $isAdmin ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700' }} text-sm font-bold sm:hidden">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <form class="lg:hidden" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="grid size-9 place-items-center rounded-xl border border-slate-200 text-slate-500" aria-label="{{ __('লগ আউট') }}" type="submit">↗</button>
                        </form>
                        <details class="relative lg:hidden" data-mobile-admin-menu>
                            <summary class="grid size-9 cursor-pointer list-none place-items-center rounded-xl border border-slate-200 bg-white text-slate-700 marker:hidden" aria-label="{{ __('Open menu') }}">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </summary>
                            <div class="absolute end-0 top-11 w-[min(18rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                                <div class="border-b border-slate-100 p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('মেনু') }}</p>
                                </div>
                                <nav class="max-h-[70vh] overflow-y-auto p-2">
                                    @foreach ($navigation as $item)
                                        <a data-mobile-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-950" href="{{ $item['href'] }}">
                                            <span class="grid size-8 place-items-center rounded-lg bg-slate-100 text-sm">{{ $item['icon'] }}</span>
                                            {{ $item['label'] }}
                                        </a>
                                    @endforeach
                                    @if ($isAdmin)
                                        <a data-mobile-menu-link class="mt-1 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-violet-700 hover:bg-violet-50" href="{{ route('home') }}" target="_blank" rel="noopener">
                                            <span class="grid size-8 place-items-center rounded-lg bg-violet-50 text-sm">↗</span>
                                            {{ __('Website') }}
                                        </a>
                                    @endif
                                    @if (! $isAdmin)
                                        <a data-mobile-menu-link class="mt-1 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-blue-700 hover:bg-blue-50" href="{{ route('home') }}" target="_blank" rel="noopener">
                                            <span class="grid size-8 place-items-center rounded-lg bg-blue-50 text-sm">↗</span>
                                            {{ __('Visit website') }}
                                        </a>
                                        <a data-mobile-menu-link class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-950" href="{{ route('products.index') }}">
                                            <span class="grid size-8 place-items-center rounded-lg bg-slate-100 text-sm">⌕</span>
                                            {{ __('Browse products') }}
                                        </a>
                                    @endif
                                </nav>
                            </div>
                        </details>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1500px] px-4 pb-28 pt-7 sm:px-7 sm:pt-9 lg:px-10 lg:pb-12">
                @yield('content')
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
