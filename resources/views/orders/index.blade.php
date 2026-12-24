@extends('layouts.dashboard', ['area' => 'customer'])
@section('title', __('Orders'))
@section('breadcrumb', __('Order tracking'))

@section('content')
    <main class="p-5 sm:p-8">
        <h1 class="text-2xl font-black">{{ __('My orders') }}</h1>
        <div class="mt-6 space-y-3">
            @forelse ($orders as $order)
                <a class="block rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-violet-300" href="{{ route('orders.track', $order) }}">
                    <div class="flex items-start justify-between gap-4">
                        <div><p class="font-black">{{ $order->number }}</p><p class="mt-1 text-sm text-slate-500">{{ $order->created_at->format('M d, Y') }}</p></div>
                        <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700">{{ __(ucfirst($order->status)) }}</span>
                    </div>
                    <div class="mt-4 flex justify-between text-sm"><span>{{ __(':count items', ['count' => $order->items->count()]) }}</span><strong>৳{{ number_format((float) $order->total, 2) }}</strong></div>
                </a>
            @empty
                <p class="rounded-2xl bg-white p-6 text-slate-500">{{ __('No orders yet.') }}</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </main>
@endsection
