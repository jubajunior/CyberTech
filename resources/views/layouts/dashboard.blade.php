@php
    $area = $area ?? 'customer';
    $isAdmin = $area === 'admin';
    $brandName = $isAdmin ? __('Admin Console') : __('আমার CyberTech');
    $navigation = $isAdmin
        ? [
            ['label' => __('ওভারভিউ'), 'icon' => '◫', 'href' => '#overview'],
            ['label' => __('অর্ডার'), 'icon' => '▤', 'href' => '#orders'],
            ['label' => __('ইনভেন্টরি'), 'icon' => '▦', 'href' => '#inventory'],
            ['label' => __('রিপোর্ট'), 'icon' => '▥', 'href' => '#reports'],
        ]
        : [
            ['label' => __('ওভারভিউ'), 'icon' => '◫', 'href' => '#overview'],
            ['label' => __('আমার অর্ডার'), 'icon' => '▤', 'href' => '#orders'],
            ['label' => __('আপনার জন্য'), 'icon' => '♡', 'href' => '#recommendations'],
            ['label' => __('অ্যাকাউন্ট'), 'icon' => '◉', 'href' => '#account'],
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
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <aside class="fixed inset-y-0 start-0 z-30 hidden w-64 flex-col border-e border-slate-200 bg-white lg:flex">
            <a class="flex h-20 items-center border-b border-slate-100 px-7" href="{{ route($isAdmin ? 'super-admin.dashboard' : 'customer.dashboard') }}">
                <span class="min-w-0">
                    <x-brand-logo class="block h-6 w-auto max-w-full" />
                    <span class="mt-1 block text-[11px] font-medium text-slate-400">{{ $brandName }}</span>
                </span>
            </a>

            <div class="px-5 pt-7">
                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">{{ __('মেনু') }}</p>
                <nav class="space-y-1">
                    @foreach ($navigation as $item)
                        <a class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-900" href="{{ $item['href'] }}">
                            <span class="grid size-7 place-items-center rounded-lg bg-slate-100 text-base">{{ $item['icon'] }}</span>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-auto border-t border-slate-100 p-5">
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
        </aside>

        <div class="min-h-screen lg:ps-64">
            <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl" id="account">
                <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-7 lg:h-20 lg:px-10">
                    <a class="flex items-center lg:hidden" href="{{ route($isAdmin ? 'super-admin.dashboard' : 'customer.dashboard') }}">
                        <x-brand-logo class="h-5 w-auto max-w-[8rem]" />
                    </a>
                    <div class="hidden min-w-0 items-center gap-2 text-sm text-slate-400 lg:flex">
                        <span>{{ $isAdmin ? __('Admin Console') : __('আমার অ্যাকাউন্ট') }}</span>
                        <span>/</span>
                        <span class="font-semibold text-slate-700">@yield('breadcrumb')</span>
                    </div>
                    <div class="ms-auto flex items-center gap-2 sm:gap-4">
                        <x-language-switcher />
                        <span class="hidden rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-[11px] font-bold text-slate-500 sm:inline-flex">{{ __('ডেমো ড্যাশবোর্ড') }}</span>
                        <span class="hidden text-end sm:block">
                            <span class="block text-sm font-bold text-slate-800">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-400">{{ $isAdmin ? __('সুপার অ্যাডমিন') : __('কাস্টমার অ্যাকাউন্ট') }}</span>
                        </span>
                        <span class="grid size-9 place-items-center rounded-full {{ $isAdmin ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700' }} text-sm font-bold sm:hidden">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <form class="lg:hidden" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="grid size-9 place-items-center rounded-xl border border-slate-200 text-slate-500" aria-label="{{ __('লগ আউট') }}" type="submit">↗</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1500px] px-4 pb-28 pt-7 sm:px-7 sm:pt-9 lg:px-10 lg:pb-12">
                @yield('content')
            </main>
        </div>

        <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 px-2 pb-[max(env(safe-area-inset-bottom),0.5rem)] pt-2 backdrop-blur-xl lg:hidden" aria-label="{{ __('প্রধান নেভিগেশন') }}">
            <div class="mx-auto flex max-w-lg items-center justify-around">
                @foreach (array_slice($navigation, 0, 4) as $item)
                    <a class="flex min-w-16 flex-col items-center gap-1 rounded-xl px-2 py-1 text-[10px] font-semibold text-slate-500 transition hover:text-slate-900" href="{{ $item['href'] }}">
                        <span class="grid size-7 place-items-center rounded-lg bg-slate-100 text-base">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </body>
</html>
