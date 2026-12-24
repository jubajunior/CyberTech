@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Reports'))
@section('breadcrumb', __('Reports'))

@section('content')
    <main class="p-5 sm:p-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('Analytics') }}</p>
                    <h1 class="mt-1 text-3xl font-black">{{ __('Reports') }}</h1>
                </div>
                <form class="flex flex-wrap items-end gap-2" method="GET">
                    <label class="text-xs font-bold text-slate-500">{{ __('Start') }}<input class="mt-1 block rounded-lg border border-slate-300 px-3 py-2" name="start" type="date" value="{{ $start }}"></label>
                    <label class="text-xs font-bold text-slate-500">{{ __('End') }}<input class="mt-1 block rounded-lg border border-slate-300 px-3 py-2" name="end" type="date" value="{{ $end }}"></label>
                    <button class="rounded-lg bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" type="submit">{{ __('Apply') }}</button>
                </form>
            </div>

            <section class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <article class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-bold text-slate-500">{{ __('Revenue') }}</p><p class="mt-2 text-2xl font-black">৳{{ number_format($revenue, 2) }}</p></article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-bold text-slate-500">{{ __('Orders') }}</p><p class="mt-2 text-2xl font-black">{{ $orderCount }}</p></article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-bold text-slate-500">{{ __('Paid orders') }}</p><p class="mt-2 text-2xl font-black">{{ $paidCount }}</p></article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-bold text-slate-500">{{ __('Cancelled') }}</p><p class="mt-2 text-2xl font-black">{{ $cancelledCount }}</p></article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-bold text-slate-500">{{ __('Customers') }}</p><p class="mt-2 text-2xl font-black">{{ $customerCount }}</p></article>
            </section>

            <section class="mt-6 grid gap-6 lg:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 class="font-black">{{ __('Order status') }}</h2>
                    <div class="mt-4 space-y-3">
                        @foreach ($statusCounts as $status => $count)
                            <div class="flex items-center justify-between gap-3 text-sm"><span class="capitalize text-slate-600">{{ __(ucwords(str_replace('_', ' ', $status))) }}</span><strong>{{ $count }}</strong></div>
                        @endforeach
                        @if (empty($statusCounts))<p class="text-sm text-slate-500">{{ __('No orders in this period.') }}</p>@endif
                    </div>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 class="font-black">{{ __('Payment status') }}</h2>
                    <div class="mt-4 space-y-3">
                        @foreach ($paymentCounts as $status => $count)
                            <div class="flex items-center justify-between gap-3 text-sm"><span class="capitalize text-slate-600">{{ __(ucwords(str_replace('_', ' ', $status))) }}</span><strong>{{ $count }}</strong></div>
                        @endforeach
                        @if (empty($paymentCounts))<p class="text-sm text-slate-500">{{ __('No orders in this period.') }}</p>@endif
                    </div>
                </article>
            </section>

            <section class="mt-6 grid gap-6 lg:grid-cols-2">
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <h2 class="border-b border-slate-100 p-5 font-black">{{ __('Top products') }}</h2>
                    <div class="divide-y divide-slate-100">
                        @forelse ($topProducts as $product)
                            <div class="flex items-center justify-between gap-3 p-4 text-sm"><div><p class="font-bold">{{ $product->product_name }}</p><p class="text-xs text-slate-500">{{ __(':count units', ['count' => $product->units]) }}</p></div><strong>৳{{ number_format((float) $product->sales, 2) }}</strong></div>
                        @empty
                            <p class="p-5 text-sm text-slate-500">{{ __('No sales in this period.') }}</p>
        @endforelse
                    </div>
                </article>
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <h2 class="border-b border-slate-100 p-5 font-black">{{ __('Low stock') }}</h2>
                    <div class="divide-y divide-slate-100">
                        @forelse ($lowStock as $product)
                            <div class="flex items-center justify-between gap-3 p-4 text-sm"><div><p class="font-bold">{{ $product->name }}</p><p class="text-xs text-slate-500">{{ $product->sku ?: __('No SKU') }}</p></div><strong class="{{ $product->stock < 5 ? 'text-rose-600' : 'text-amber-600' }}">{{ __(':count left', ['count' => $product->stock]) }}</strong></div>
                        @empty
                            <p class="p-5 text-sm text-slate-500">{{ __('No low-stock products.') }}</p>
                        @endforelse
                    </div>
                </article>
            </section>

            <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="font-black">{{ __('Daily revenue') }}</h2>
                <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse ($dailyRevenue as $period => $amount)
                        <div class="rounded-xl bg-slate-50 p-3 text-sm"><p class="text-slate-500">{{ $period }}</p><p class="mt-1 font-black">৳{{ number_format((float) $amount, 2) }}</p></div>
                    @empty
                        <p class="text-sm text-slate-500">{{ __('No revenue in this period.') }}</p>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
@endsection
