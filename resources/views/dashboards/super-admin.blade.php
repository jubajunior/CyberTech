@extends('layouts.dashboard', ['area' => 'admin'])

@section('title', __('সুপার অ্যাডমিন'))
@section('breadcrumb', __('ওভারভিউ'))

@section('content')
    <section class="mb-8 scroll-mt-24 flex flex-col justify-between gap-5 sm:flex-row sm:items-end" id="overview">
        <div>
            <p class="mb-2 text-sm font-semibold text-violet-600">{{ __('সিস্টেম সংক্ষিপ্তসার · ২১ ডিসেম্বর, ২০২৬') }}</p>
            <h1 class="text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">{{ __('স্টোর ওভারভিউ') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('CyberTech স্টোরের সামগ্রিক পারফরম্যান্স এক নজরে দেখুন।') }}</p>
        </div>
        <a class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-violet-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-600/20 transition hover:bg-violet-700 sm:self-auto" href="{{ route('admin.reports.index') }}">
            {{ __('রিপোর্ট') }}
        </a>
    </section>

    <section class="mb-7 grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-4" aria-label="{{ __('স্টোর মেট্রিকস') }}">
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <span class="grid size-10 place-items-center rounded-xl bg-violet-50 text-lg text-violet-600">৳</span>
                <span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">{{ __('↗ ১২.৮%') }}</span>
            </div>
            <p class="mt-4 text-xl font-black tracking-tight text-slate-950 sm:text-2xl">৳{{ number_format($totalSales, 2) }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ __('মোট বিক্রি') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <span class="grid size-10 place-items-center rounded-xl bg-blue-50 text-lg text-blue-600">▤</span>
                <span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">{{ __('↗ ৮.২%') }}</span>
            </div>
            <p class="mt-4 text-xl font-black tracking-tight text-slate-950 sm:text-2xl">{{ $totalOrders }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ __('মোট অর্ডার') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <span class="grid size-10 place-items-center rounded-xl bg-cyan-50 text-lg text-cyan-600">♙</span>
                <span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">{{ __('↗ ৫.৪%') }}</span>
            </div>
            <p class="mt-4 text-xl font-black tracking-tight text-slate-950 sm:text-2xl">{{ $customerCount }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ __('কাস্টমার') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <span class="grid size-10 place-items-center rounded-xl bg-amber-50 text-lg text-amber-600">◷</span>
                <span class="rounded-full bg-amber-50 px-2 py-1 text-[10px] font-bold text-amber-700">{{ __('মনোযোগ দিন') }}</span>
            </div>
            <p class="mt-4 text-xl font-black tracking-tight text-slate-950 sm:text-2xl">{{ $pendingOrders }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ __('পেন্ডিং অর্ডার') }}</p>
        </article>
    </section>

    <section class="mb-7 scroll-mt-24 grid gap-4 xl:grid-cols-[1.65fr_1fr]" id="reports">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.15em] text-violet-600">{{ __('Revenue overview') }}</p>
                    <h2 class="mt-1 text-lg font-black tracking-tight text-slate-950">{{ __('বিক্রির চিত্র') }}</h2>
                </div>
                <form method="GET">
                    <select name="period" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 outline-none focus:border-violet-500" aria-label="{{ __('সময়সীমা নির্বাচন') }}">
                        <option value="week" @selected($period === 'week')>{{ __('এই সপ্তাহ') }}</option>
                        <option value="month" @selected($period === 'month')>{{ __('এই মাস') }}</option>
                    </select>
                </form>
            </div>
            <div class="mb-4 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-950">৳{{ number_format($chartWeekTotal, 2) }}</span>
                <span class="text-xs font-semibold text-slate-500">{{ $period === 'month' ? __('Last 30 days') : __('Last 7 days') }}</span>
            </div>
            <div class="overflow-hidden">
                <svg class="h-52 w-full sm:h-60" viewBox="0 0 720 230" role="img" aria-label="{{ __('Sales trend from Monday to Sunday') }}">
                    <defs>
                        <linearGradient id="salesFill" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="#8b5cf6" stop-opacity=".2"/>
                            <stop offset="100%" stop-color="#8b5cf6" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <polygon points="{{ $chartPolygon }}" fill="url(#salesFill)"/>
                    <polyline points="{{ $chartPoints }}" fill="none" stroke="#7c3aed" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
                    <path d="M40 200 H680 M40 150 H680 M40 100 H680 M40 50 H680" stroke="#e2e8f0" stroke-dasharray="4 7"/>
                    <g fill="#94a3b8" font-family="inherit" font-size="11">
                        @foreach ($chartLabels as $label)
                            <text x="{{ $label['x'] }}" y="225" text-anchor="middle">{{ $label['label'] }}</text>
                        @endforeach
                    </g>
                </svg>
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-violet-600">{{ __('Store health') }}</p>
                <h2 class="mt-1 text-lg font-black tracking-tight text-slate-950">{{ __('স্টোরের অবস্থা') }}</h2>
            </div>
            <div class="space-y-5">
                <div>
                    <div class="mb-2 flex justify-between text-sm"><span class="font-semibold text-slate-600">{{ __('অর্ডার পূরণ') }}</span><span class="font-bold text-slate-900">{{ $orderFulfillment }}%</span></div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-violet-500" style="width: {{ $orderFulfillment }}%"></div></div>
                </div>
                <div>
                    <div class="mb-2 flex justify-between text-sm"><span class="font-semibold text-slate-600">{{ __('পেমেন্ট সম্পন্ন') }}</span><span class="font-bold text-slate-900">{{ $paymentCompletion }}%</span></div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-blue-500" style="width: {{ $paymentCompletion }}%"></div></div>
                </div>
                <div>
                    <div class="mb-2 flex justify-between text-sm"><span class="font-semibold text-slate-600">{{ __('কাস্টমার সন্তুষ্টি') }}</span><span class="font-bold text-slate-900">{{ $customerSatisfaction }}%</span></div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-emerald-500" style="width: {{ $customerSatisfaction }}%"></div></div>
                </div>
            </div>
            <div class="mt-7 rounded-xl border border-amber-100 bg-amber-50 p-4">
                <div class="flex items-start gap-3">
                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-amber-100 text-amber-700">!</span>
                    <div>
                        <p class="text-sm font-bold text-amber-900">{{ __('ইনভেন্টরি সতর্কতা') }}</p>
                        <p class="mt-1 text-xs leading-5 text-amber-800">{{ $lowStockCount }}{{ __('টি পণ্যের স্টক ১০টির নিচে। রিস্টক বিবেচনা করুন।') }}</p>
                        <a class="mt-2 inline-flex text-xs font-bold text-amber-900 underline underline-offset-2" href="#inventory">{{ __('ইনভেন্টরি দেখুন') }}</a>
                    </div>
                </div>
            </div>
        </article>
    </section>

    <section class="grid scroll-mt-24 gap-4 xl:grid-cols-[1.65fr_1fr]" id="orders">
        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 p-5 sm:px-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.15em] text-violet-600">{{ __('Live operations') }}</p>
                    <h2 class="mt-1 text-lg font-black tracking-tight text-slate-950">{{ __('সাম্প্রতিক অর্ডার') }}</h2>
                </div>
                <a class="text-xs font-bold text-violet-700 hover:text-violet-900" href="{{ route('admin.orders.index') }}">{{ __('View all') }} →</a>
            </div>
            <div class="overflow-x-auto">
                @if (count($recentOrders) === 0)
                    <p class="p-6 text-sm text-slate-500">{{ __('No orders yet.') }}</p>
                @endif
                <div class="divide-y divide-slate-100 sm:hidden">
                    @foreach ($recentOrders as $order)
                        <article class="space-y-3 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $order['number'] }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $order['product'] }}</p>
                                </div>
                                <span class="shrink-0 text-sm font-black text-slate-900">{{ $order['amount'] }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="truncate text-xs font-medium text-slate-600">{{ $order['customer'] }}</span>
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $order['statusClass'] }}">{{ $order['status'] }}</span>
                            </div>
                            <p class="text-[11px] text-slate-400">{{ $order['date'] }}</p>
                            <a class="inline-flex text-xs font-bold text-violet-700" href="{{ route('admin.orders.index') }}">{{ __('Manage order') }} →</a>
                        </article>
                    @endforeach
                </div>
                <table class="hidden w-full min-w-[680px] text-start text-sm sm:table">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <tr><th class="px-5 py-3">{{ __('অর্ডার') }}</th><th class="px-5 py-3">{{ __('কাস্টমার') }}</th><th class="px-5 py-3">{{ __('স্ট্যাটাস') }}</th><th class="px-5 py-3">{{ __('তারিখ') }}</th><th class="px-5 py-3 text-end">{{ __('মোট') }}</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentOrders as $order)
                            <tr class="text-slate-600">
                                <td class="px-5 py-4"><a class="block font-bold text-slate-900 hover:text-violet-700" href="{{ route('admin.orders.index') }}">{{ $order['number'] }}</a><span class="mt-1 block text-xs text-slate-400">{{ $order['product'] }}</span></td>
                                <td class="px-5 py-4 font-medium">{{ $order['customer'] }}</td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $order['statusClass'] }}">{{ $order['status'] }}</span></td>
                                <td class="px-5 py-4 text-xs text-slate-400">{{ $order['date'] }}</td>
                                <td class="px-5 py-4 text-end font-bold text-slate-900">{{ $order['amount'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <article class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" id="inventory">
            <div class="mb-5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.15em] text-violet-600">{{ __('Stock monitor') }}</p>
                    <h2 class="mt-1 text-lg font-black tracking-tight text-slate-950">{{ __('কম স্টকের পণ্য') }}</h2>
                </div>
                <span class="grid size-9 place-items-center rounded-xl bg-rose-50 text-sm font-black text-rose-600">{{ count($inventory) }}</span>
            </div>
            <div class="space-y-4">
                @foreach ($inventory as $product)
                    <div class="flex items-center gap-3">
                        <span class="size-2.5 shrink-0 rounded-full {{ $product['tone'] }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-800">{{ $product['name'] }}</p>
                            <p class="mt-0.5 text-[10px] text-slate-400">SKU: {{ $product['sku'] }}</p>
                        </div>
                        <span class="shrink-0 rounded-lg bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700">{{ __(':count left', ['count' => $product['stock']]) }}</span>
                    </div>
                @endforeach
            </div>
            @if (count($inventory) === 0)
                <p class="text-sm text-slate-500">{{ __('No low-stock products.') }}</p>
            @endif
            <a class="mt-6 block w-full rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-bold text-slate-600 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700" href="{{ route('admin.products.index') }}">{{ __('ইনভেন্টরি ম্যানেজ করুন') }} <span aria-hidden="true">→</span></a>
        </article>
    </section>
@endsection
