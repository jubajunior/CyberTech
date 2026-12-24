@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Orders'))
@section('breadcrumb', __('Orders'))

@section('content')
    <main class="p-5 sm:p-8">
        <div class="mx-auto max-w-7xl">
            <h1 class="text-2xl font-black">{{ __('Orders') }}</h1>
            @if (session('status'))<p class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>@endif
            <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">{{ __('Order') }}</th><th class="p-4">{{ __('Customer') }}</th><th class="p-4">{{ __('Items') }}</th><th class="p-4">{{ __('Total') }}</th><th class="p-4">{{ __('Status') }}</th><th class="p-4">{{ __('Payment') }}</th><th class="p-4">{{ __('Shipment') }}</th><th class="p-4">{{ __('Date') }}</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr class="border-t border-slate-100">
                                <td class="p-4 font-bold">{{ $order->number }}</td>
                                <td class="p-4"><span class="block font-bold">{{ $order->customer_name }}</span><span class="text-xs text-slate-500">{{ $order->customer_phone }}</span></td>
                                <td class="p-4">{{ $order->items->count() }}</td>
                                <td class="p-4 font-bold">৳{{ number_format((float) $order->total, 2) }}</td>
                                <td class="p-4">
                                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">@csrf @method('PATCH')
                                        <select class="rounded-lg border border-slate-300 px-2 py-1.5" name="status" onchange="this.form.submit()">
                                            @foreach (['pending','processing','shipped','delivered','cancelled'] as $status)<option value="{{ $status }}" @selected($order->status === $status)>{{ __(ucfirst($status)) }}</option>@endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="p-4">
                                    <div class="text-xs text-slate-500">{{ $order->paymentMethodLabel() }}</div>
                                    <form method="POST" action="{{ route('admin.orders.payment-status', $order) }}">@csrf @method('PATCH')
                                        <select class="mt-1 rounded-lg border border-slate-300 px-2 py-1.5" name="payment_status" onchange="this.form.submit()">
                                            @foreach (['pending','paid','failed','refunded'] as $status)<option value="{{ $status }}" @selected($order->payment_status === $status)>{{ __(ucfirst($status)) }}</option>@endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="p-4">
                                    <form class="grid min-w-48 gap-2" method="POST" action="{{ route('admin.orders.shipment', $order) }}">@csrf @method('PATCH')
                                        <input class="rounded-lg border border-slate-300 px-2 py-1.5" name="courier" value="{{ $order->courier }}" placeholder="{{ __('Courier') }}">
                                        <input class="rounded-lg border border-slate-300 px-2 py-1.5" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="{{ __('Tracking number') }}">
                                        <select class="rounded-lg border border-slate-300 px-2 py-1.5" name="shipment_status">
                                            @foreach (['not_shipped','picked_up','in_transit','out_for_delivery','delivered','returned'] as $status)<option value="{{ $status }}" @selected($order->shipment_status === $status)>{{ __(ucwords(str_replace('_', ' ', $status))) }}</option>@endforeach
                                        </select>
                                        <button class="rounded-lg bg-violet-700 px-2 py-1.5 text-xs font-bold text-white" type="submit">{{ __('Save shipment') }}</button>
                                    </form>
                                </td>
                                <td class="p-4 text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-6 text-slate-500" colspan="8">{{ __('No orders yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        </div>
    </main>
@endsection
