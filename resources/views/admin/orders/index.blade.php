@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Orders'))
@section('breadcrumb', __('Orders'))

@section('content')
    <main class="space-y-6 p-5 sm:p-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Store management') }}</p>
                    <h1 class="mt-1  font-black text-slate-950">{{ __('Orders') }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Manage customer details, order items, payments, shipping, and retained order records.') }}</p>
                </div>
                <a class="rounded-xl border border-violet-200 px-4 py-2.5 text-sm font-bold text-violet-700 hover:bg-violet-50" href="{{ route('admin.orders.export', $filters) }}">{{ __('Export filtered CSV') }}</a>
            </div>

            <details class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm" @if ($errors->any() && ! old('_order_id')) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 font-bold text-slate-900">
                    <span>{{ __('Create a manual order') }}</span>
                    <span class="rounded-lg bg-violet-100 px-3 py-1 text-violet-700">+</span>
                </summary>
                <div class="border-t border-slate-100 p-5">
                    @include('admin.orders.form', ['order' => null])
                </div>
            </details>

            <form class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 xl:grid-cols-[minmax(14rem,2fr)_1fr_1fr_1fr_auto_auto]" method="GET" action="{{ route('admin.orders.index') }}">
                <label class="sr-only" for="order-search">{{ __('Search orders') }}</label>
                <input class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" id="order-search" name="search" value="{{ $filters['search'] }}" placeholder="{{ __('Order, customer, phone or tracking') }}">
                <select class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" name="status" aria-label="{{ __('Order status') }}">
                    <option value="">{{ __('All order statuses') }}</option>
                    @foreach ($orderStatuses as $status)
                        <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ __(ucfirst($status)) }}</option>
                    @endforeach
                </select>
                <select class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" name="payment_status" aria-label="{{ __('Payment status') }}">
                    <option value="">{{ __('All payment statuses') }}</option>
                    @foreach ($paymentStatuses as $status)
                        <option value="{{ $status }}" @selected($filters['payment_status'] === $status)>{{ __(ucfirst($status)) }}</option>
                    @endforeach
                </select>
                <select class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm" name="archive" aria-label="{{ __('Archive status') }}">
                    <option value="active" @selected($filters['archive'] === 'active')>{{ __('Active orders') }}</option>
                    <option value="archived" @selected($filters['archive'] === 'archived')>{{ __('Archived orders') }}</option>
                    <option value="all" @selected($filters['archive'] === 'all')>{{ __('All orders') }}</option>
                </select>
                <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white" type="submit">{{ __('Filter') }}</button>
                <a class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-bold text-slate-600" href="{{ route('admin.orders.index') }}">{{ __('Reset') }}</a>
            </form>

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white xl:overflow-x-auto">
                <table class="block w-full text-left text-sm xl:table">
                    <thead class="hidden bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500 xl:table-header-group">
                        <tr>
                            <th class="p-4">{{ __('Order') }}</th>
                            <th class="p-4">{{ __('Customer') }}</th>
                            <th class="p-4">{{ __('Items') }}</th>
                            <th class="p-4">{{ __('Total') }}</th>
                            <th class="p-4">{{ __('Status') }}</th>
                            <th class="p-4">{{ __('Payment') }}</th>
                            <th class="p-4">{{ __('Shipment') }}</th>
                            <th class="p-4">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    @forelse ($orders as $order)
                        <tbody class="mb-4 block overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm last:mb-0 xl:mb-0 xl:table-row-group xl:overflow-visible xl:rounded-none xl:border-0 xl:bg-transparent xl:shadow-none">
                            <tr class="grid grid-cols-2 align-top transition-colors duration-300 xl:table-row xl:border-t xl:border-slate-100" data-order-summary="{{ $order->id }}">
                                <td class="col-span-2 block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Order') }}</span>
                                    <span class="font-black text-slate-900" data-order-summary-number>{{ $order->number }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ $order->created_at->format('M d, Y · h:i A') }}</span>
                                    @if ($order->archived_at)
                                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">{{ __('Archived') }}</span>
                                    @endif
                                </td>
                                <td class="col-span-2 block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Customer') }}</span>
                                    <span class="block font-bold" data-order-summary-name>{{ $order->customer_name }}</span>
                                    <span class="block text-xs text-slate-500" data-order-summary-phone>{{ $order->customer_phone }}</span>
                                    @if ($order->customer_email)
                                        <span class="block text-xs text-slate-500" data-order-summary-email>{{ $order->customer_email }}</span>
                                    @else
                                        <span class="hidden text-xs text-slate-500" data-order-summary-email></span>
                                    @endif
                                </td>
                                <td class="block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Items') }}</span>
                                    <span data-order-summary-item-count>{{ $order->items->count() }}</span>
                                    <span
                                        class="mt-1 block text-xs text-slate-500 @if ($order->allItems->count() === $order->items->count()) hidden @endif"
                                        data-order-summary-retained
                                        data-retained-template="{{ __(':count retained item(s)', ['count' => '__COUNT__']) }}"
                                    >{{ $order->allItems->count() > $order->items->count() ? __(':count retained item(s)', ['count' => $order->allItems->count() - $order->items->count()]) : '' }}</span>
                                </td>
                                <td class="block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4 xl:whitespace-nowrap">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Total') }}</span>
                                    <span class="font-black">৳<span data-order-summary-total>{{ number_format((float) $order->total, 2) }}</span></span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ __('Subtotal') }} ৳<span data-order-summary-subtotal>{{ number_format((float) $order->subtotal, 2) }}</span></span>
                                </td>
                                <td class="block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Status') }}</span>
                                    <span data-order-summary-status>{{ __(ucfirst($order->status)) }}</span>
                                </td>
                                <td class="block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Payment') }}</span>
                                    <span class="block" data-order-summary-payment-status>{{ __($order->payment_status ? ucfirst($order->payment_status) : 'Pending') }}</span>
                                    <span class="mt-1 block text-xs text-slate-500" data-order-summary-payment-method>{{ $order->paymentMethodLabel() }}</span>
                                </td>
                                <td class="block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Shipment') }}</span>
                                    <span class="block" data-order-summary-shipment-status>{{ __(ucwords(str_replace('_', ' ', $order->shipment_status))) }}</span>
                                    <span class="mt-1 block text-xs text-slate-500" data-order-summary-courier>{{ $order->courier ?: __('No courier') }}</span>
                                    @if ($order->tracking_number)
                                        <span class="block text-xs text-slate-500" data-order-summary-tracking>{{ $order->tracking_number }}</span>
                                    @else
                                        <span class="hidden text-xs text-slate-500" data-order-summary-tracking></span>
                                    @endif
                                </td>
                                <td class="block border-b border-slate-100 p-3 xl:table-cell xl:border-0 xl:p-4">
                                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 xl:hidden">{{ __('Actions') }}</span>
                                    @if ($order->archived_at)
                                        <form method="POST" action="{{ route('admin.orders.restore', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-100" type="submit">{{ __('Restore') }}</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.orders.archive', $order) }}" onsubmit="return confirm(@js(__('Archive this order? The order and its items will be kept.')))">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-800 hover:bg-amber-100" type="submit">{{ __('Archive') }}</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            <tr class="block border-t border-slate-100 bg-slate-50/60 xl:table-row">
                                <td class="block p-3 xl:table-cell xl:p-4" colspan="8">
                                    <details class="rounded-xl border border-slate-200 bg-white transition-shadow duration-300 open:shadow-md" data-order-editor @if ($errors->any() && (string) old('_order_id') === (string) $order->id) open @endif>
                                        <summary
                                            class="cursor-pointer px-4 py-3 text-sm font-bold text-violet-700 transition hover:bg-violet-50"
                                            data-order-editor-title
                                            data-title-template="{{ __('Edit order :number', ['number' => '__ORDER_NUMBER__']) }}"
                                        >{{ __('Edit order :number', ['number' => $order->number]) }}</summary>
                                        <div class="space-y-5 border-t border-slate-100 p-4 sm:p-6">
                                            @include('admin.orders.form', ['order' => $order])

                                            @php
                                                $digitalItems = $order->items->whereNotNull('soft_service_id');
                                            @endphp
                                            @if ($digitalItems->isNotEmpty())
                                                <details class="rounded-xl border border-violet-200 bg-violet-50/50 p-4" open>
                                                    <summary class="cursor-pointer text-sm font-black text-violet-900">{{ __('Digital service requirements') }}</summary>
                                                    <div class="mt-3 space-y-3">
                                                        @foreach ($digitalItems as $digitalItem)
                                                            <div class="rounded-xl border border-violet-100 bg-white p-3">
                                                                <p class="text-sm font-black text-slate-950">{{ $digitalItem->product_name }}</p>
                                                                @if ($digitalItem->requirements->isNotEmpty())
                                                                    <dl class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
                                                                        @foreach ($digitalItem->requirements as $requirement)
                                                                            <div>
                                                                                <dt class="text-xs font-bold text-slate-500">{{ $requirement->label }}</dt>
                                                                                <dd class="mt-1 break-words text-slate-800">
                                                                                    @if ($requirement->file_path)
                                                                                        <a class="font-bold text-violet-700 underline" href="{{ route('order-requirements.download', ['order' => $order, 'requirement' => $requirement]) }}">{{ $requirement->value }}</a>
                                                                                    @else
                                                                                        {{ $requirement->value }}
                                                                                    @endif
                                                                                </dd>
                                                                            </div>
                                                                        @endforeach
                                                                    </dl>
                                                                @else
                                                                    <p class="mt-2 text-xs text-slate-500">{{ __('No requirement values were submitted.') }}</p>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </details>
                                            @endif

                                            @php
                                                $removedItems = $order->allItems->whereNotNull('removed_at');
                                            @endphp
                                            @if ($removedItems->isNotEmpty())
                                                <details class="rounded-xl border border-amber-200 bg-amber-50/50 p-4">
                                                    <summary class="cursor-pointer text-sm font-bold text-amber-900">{{ __('Preserved removed items') }}</summary>
                                                    <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                                        @foreach ($removedItems as $removedItem)
                                                            <li>{{ $removedItem->product_name }} · {{ $removedItem->quantity }} × ৳{{ number_format((float) $removedItem->unit_price, 2) }} · {{ $removedItem->removed_at->format('M d, Y h:i A') }}</li>
                                                        @endforeach
                                                    </ul>
                                                </details>
                                            @endif
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tbody class="block xl:table-row-group">
                            <tr class="block xl:table-row"><td class="block p-6 text-slate-500 xl:table-cell" colspan="8">{{ __('No orders match these filters.') }}</td></tr>
                        </tbody>
                    @endforelse
                </table>
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        </div>
    </main>
@endsection
