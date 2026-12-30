@extends('layouts.dashboard', ['area' => 'customer'])
@section('title', __('Track order'))
@section('breadcrumb', $order->number)

@section('content')
    <main class="p-5 sm:p-8">
        <div class="mx-auto max-w-4xl">
            <a class="text-sm font-bold text-violet-700" href="{{ route('orders.index') }}">{{ __('← Back to orders') }}</a>
            <h1 class="mt-4 text-2xl font-black">{{ $order->number }}</h1>
            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                @php($steps = ['pending','processing','shipped','delivered'])
                @php($current = array_search($order->status, $steps))
                <div class="grid grid-cols-4 gap-2">
                    @foreach ($steps as $index => $step)
                        <div class="text-center">
                            <div class="mx-auto grid size-8 place-items-center rounded-full {{ $current !== false && $index <= $current ? 'bg-violet-700 text-white' : 'bg-slate-100 text-slate-400' }}">{{ $index + 1 }}</div>
                            <p class="mt-2 text-xs font-bold {{ $current !== false && $index <= $current ? 'text-violet-700' : 'text-slate-400' }}">{{ __(ucfirst($step)) }}</p>
                        </div>
                    @endforeach
                </div>
                @if ($order->status === 'cancelled')<p class="mt-5 rounded-xl bg-rose-50 p-3 text-center text-sm font-bold text-rose-700">{{ __('This order was cancelled.') }}</p>@endif
                @if ($order->courier || $order->tracking_number)
                    <div class="mt-5 grid gap-2 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-3">
                        <div><span class="text-slate-500">{{ __('Courier') }}</span><p class="font-bold">{{ $order->courier ?: __('Not assigned') }}</p></div>
                        <div><span class="text-slate-500">{{ __('Tracking') }}</span><p class="font-bold">{{ $order->tracking_number ?: __('Pending') }}</p></div>
                        <div><span class="text-slate-500">{{ __('Shipment') }}</span><p class="font-bold">{{ __(ucwords(str_replace('_', ' ', $order->shipment_status))) }}</p></div>
                    </div>
                @endif
            </div>
            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="font-black">{{ __('Items') }}</h2>
                <div class="mt-4 divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <div class="flex justify-between gap-4 py-3 text-sm">
                            <div>
                                <span>{{ $item->quantity }}× {{ $item->product_name }}</span>
                                @foreach ($item->requirements as $requirement)
                                    <p class="mt-1 text-xs text-slate-500">
                                        <strong>{{ $requirement->label }}:</strong>
                                        @if ($requirement->file_path)
                                            <a class="font-bold text-violet-700 underline" href="{{ route('order-requirements.download', ['order' => $order, 'requirement' => $requirement]) }}">{{ $requirement->value }}</a>
                                        @else
                                            {{ $requirement->value }}
                                        @endif
                                    </p>
                                @endforeach
                            </div>
                            <strong>৳{{ number_format((float) $item->subtotal, 2) }}</strong>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 border-t border-slate-100 pt-4 flex justify-between"><strong>{{ __('Total') }}</strong><strong>৳{{ number_format((float) $order->total, 2) }}</strong></div>
                <div class="mt-3 flex justify-between text-sm"><span>{{ __('Payment (:method)', ['method' => $order->paymentMethodLabel()]) }}</span><strong class="{{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">{{ __(ucfirst($order->payment_status)) }}</strong></div>
            </div>
        </div>
    </main>
@endsection
