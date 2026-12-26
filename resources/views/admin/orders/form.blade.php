@php
    $itemRows = old('items');

    if (is_array($itemRows)) {
        $itemRows = collect($itemRows)
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values()
            ->all();
    }

    if (! is_array($itemRows) || $itemRows === []) {
        $itemRows = $order?->items->map(fn (\App\Models\OrderItem $item): array => [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'product_name' => $item->product_name,
            'unit_price' => $item->unit_price,
            'quantity' => $item->quantity,
        ])->all() ?? [[
            'product_id' => '',
            'product_name' => '',
            'unit_price' => '0.00',
            'quantity' => 1,
        ]];
    }

    $formAction = $order ? route('admin.orders.update', $order) : route('admin.orders.store');
@endphp

<form class="grid gap-5" method="POST" action="{{ $formAction }}" data-order-form>
    @csrf
    @if ($order)
        @method('PUT')
        <input type="hidden" name="_order_id" value="{{ $order->id }}">
        <div class="grid gap-3 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-2 xl:grid-cols-4">
            <p><span class="text-slate-500">{{ __('Order created') }}:</span> <strong>{{ $order->created_at->format('M d, Y h:i A') }}</strong></p>
            <p><span class="text-slate-500">{{ __('Paid at') }}:</span> <strong>{{ $order->paid_at?->format('M d, Y h:i A') ?? __('Not recorded') }}</strong></p>
            <p><span class="text-slate-500">{{ __('First shipped at') }}:</span> <strong>{{ $order->shipped_at?->format('M d, Y h:i A') ?? __('Not recorded') }}</strong></p>
            <p><span class="text-slate-500">{{ __('Coupon code') }}:</span> <strong>{{ $order->coupon_code ?: __('None') }}</strong></p>
            @if ($order->payment_proof_count > 0 || $order->payment_proof_path)
                <div class="space-y-3 rounded-xl border border-violet-100 bg-violet-50/50 p-4 sm:col-span-2">
                    <p class="font-bold text-slate-700">{{ __('Payment screenshot') }}</p>
                    <details class="rounded-lg border border-slate-200 bg-white">
                        <summary class="cursor-pointer px-3 py-2 text-sm font-bold text-violet-700">{{ __('Preview payment screenshot') }}</summary>
                        <a class="block border-t border-slate-100 p-3" href="{{ route('admin.orders.payment-proof.preview', $order) }}" target="_blank" rel="noopener">
                            <img class="max-h-96 w-full rounded-lg bg-slate-50 object-contain" src="{{ route('admin.orders.payment-proof.preview', $order) }}" alt="{{ __('Payment screenshot for order :number', ['number' => $order->number]) }}" loading="lazy">
                        </a>
                    </details>
                    <a class="inline-flex rounded-lg bg-violet-700 px-3 py-2 text-sm font-bold text-white transition hover:bg-violet-800" href="{{ route('admin.orders.payment-proof', $order) }}">{{ __('Download payment screenshot') }}</a>
                </div>
            @endif
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Order number') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="number" value="{{ old('number', $order?->number) }}" placeholder="{{ __('Generated automatically if blank') }}" @required($order)>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Customer name') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="customer_name" value="{{ old('customer_name', $order?->customer_name) }}" required maxlength="100">
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Email') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="customer_email" type="email" value="{{ old('customer_email', $order?->customer_email) }}">
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Phone') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="customer_phone" value="{{ old('customer_phone', $order?->customer_phone) }}" required maxlength="30">
        </label>
        <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
            {{ __('Shipping address') }}
            <textarea class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="shipping_address" rows="2" required maxlength="1000">{{ old('shipping_address', $order?->shipping_address) }}</textarea>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Division') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="division" value="{{ old('division', $order?->division) }}" maxlength="100">
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('District') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="district" value="{{ old('district', $order?->district) }}" maxlength="100">
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Area') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="area_name" value="{{ old('area_name', $order?->area_name) }}" maxlength="100">
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('House / street') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="house_street" value="{{ old('house_street', $order?->house_street) }}" maxlength="255">
        </label>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Order status') }}
            <select class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="status" required>
                @foreach ($orderStatuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $order?->status ?? 'pending') === $status)>{{ __(ucfirst($status)) }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Payment method') }}
            <select class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="payment_method" required>
                @foreach ($paymentMethods->filter(fn ($method) => $method->is_active || $method->code === $order?->payment_method) as $method)
                    <option value="{{ $method->code }}" @selected(old('payment_method', $order?->payment_method ?? 'cod') === $method->code)>{{ $method->localizedName() }}{{ $method->is_active ? '' : ' ('.__('Inactive').')' }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Payment status') }}
            <select class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="payment_status" required>
                @foreach ($paymentStatuses as $status)
                    <option value="{{ $status }}" @selected(old('payment_status', $order?->payment_status ?? 'pending') === $status)>{{ __(ucfirst($status)) }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Shipment status') }}
            <select class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="shipment_status" required>
                @foreach ($shipmentStatuses as $status)
                    <option value="{{ $status }}" @selected(old('shipment_status', $order?->shipment_status ?? 'not_shipped') === $status)>{{ __(ucwords(str_replace('_', ' ', $status))) }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Shipping charge') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="shipping" type="number" min="0" step="0.01" value="{{ old('shipping', $order?->shipping ?? '100.00') }}" required>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Discount') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="discount" type="number" min="0" step="0.01" value="{{ old('discount', $order?->discount ?? '0.00') }}" required>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Courier') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="courier" value="{{ old('courier', $order?->courier) }}" maxlength="100">
        </label>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('Tracking number') }}
            <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="tracking_number" value="{{ old('tracking_number', $order?->tracking_number) }}" maxlength="150">
        </label>
    </div>

    <section class="space-y-3 rounded-2xl border border-slate-200 p-4" data-order-items>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h3 class="font-bold text-slate-900">{{ __('Order items') }}</h3>
            <button class="rounded-xl border border-violet-200 px-3 py-2 text-sm font-bold text-violet-700 hover:bg-violet-50" type="button" data-add-order-item>{{ __('Add item') }}</button>
        </div>
        <div class="grid gap-3" data-order-item-list>
            @foreach ($itemRows as $index => $item)
                <div class="grid gap-3 rounded-xl bg-slate-50 p-3 transition-all duration-200 sm:grid-cols-2 xl:grid-cols-[1.1fr_1.2fr_0.8fr_0.9fr_0.8fr_auto]" data-order-item-row>
                    @if (! empty($item['id']))
                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item['id'] }}" data-item-field="id">
                    @endif
                    <label class="text-xs font-bold text-slate-600">
                        {{ __('Product link') }}
                        <select class="mt-1 w-full rounded-lg border border-slate-300 px-2 py-2 font-normal" name="items[{{ $index }}][product_id]" data-item-field="product_id" data-product-select>
                            <option value="">{{ __('Custom / unlinked item') }}</option>
                            @foreach ($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    data-product-name="{{ $product->name }}"
                                    data-product-price="{{ $product->price }}"
                                    @selected((string) ($item['product_id'] ?? '') === (string) $product->id)
                                >{{ $product->name }}{{ $product->is_active ? '' : ' · '.__('Inactive') }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-xs font-bold text-slate-600">
                        {{ __('Item name snapshot') }}
                        <input class="mt-1 w-full rounded-lg border border-slate-300 px-2 py-2 font-normal" name="items[{{ $index }}][product_name]" value="{{ $item['product_name'] ?? '' }}" data-item-field="product_name" required maxlength="255">
                    </label>
                    <label class="text-xs font-bold text-slate-600">
                        {{ __('Unit price') }}
                        <input class="mt-1 w-full rounded-lg border border-slate-300 px-2 py-2 font-normal" name="items[{{ $index }}][unit_price]" type="number" min="0" step="0.01" value="{{ $item['unit_price'] ?? '0.00' }}" data-item-field="unit_price" required>
                    </label>
                    <label class="text-xs font-bold text-slate-600">
                        {{ __('Quantity') }}
                        <span class="mt-1 flex rounded-lg border border-slate-300 bg-white">
                            <button class="px-3 text-slate-600 hover:bg-slate-100" type="button" data-order-quantity="-1" aria-label="{{ __('Decrease quantity') }}">−</button>
                            <input class="min-w-0 w-full border-x border-slate-300 px-2 py-2 text-center font-normal" name="items[{{ $index }}][quantity]" type="number" min="1" max="9999" value="{{ $item['quantity'] ?? 1 }}" data-item-field="quantity" required>
                            <button class="px-3 text-slate-600 hover:bg-slate-100" type="button" data-order-quantity="1" aria-label="{{ __('Increase quantity') }}">+</button>
                        </span>
                    </label>
                    <p class="self-end pb-2 text-xs font-bold text-slate-600">{{ __('Line total') }} <output class="mt-1 block text-sm text-slate-950" data-item-subtotal>৳0.00</output></p>
                    <button class="self-end rounded-lg px-3 py-2 text-sm font-bold text-rose-700 hover:bg-rose-50" type="button" data-remove-order-item>{{ __('Remove item') }}</button>
                </div>
            @endforeach
        </div>
        <template data-order-item-template>
            <div class="grid gap-3 rounded-xl bg-slate-50 p-3 transition-all duration-200 sm:grid-cols-2 xl:grid-cols-[1.1fr_1.2fr_0.8fr_0.9fr_0.8fr_auto]" data-order-item-row>
                <label class="text-xs font-bold text-slate-600">
                    {{ __('Product link') }}
                    <select class="mt-1 w-full rounded-lg border border-slate-300 px-2 py-2 font-normal" name="items[__INDEX__][product_id]" data-item-field="product_id" data-product-select>
                        <option value="">{{ __('Custom / unlinked item') }}</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-price="{{ $product->price }}">{{ $product->name }}{{ $product->is_active ? '' : ' · '.__('Inactive') }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-bold text-slate-600">
                    {{ __('Item name snapshot') }}
                    <input class="mt-1 w-full rounded-lg border border-slate-300 px-2 py-2 font-normal" name="items[__INDEX__][product_name]" data-item-field="product_name" required maxlength="255">
                </label>
                <label class="text-xs font-bold text-slate-600">
                    {{ __('Unit price') }}
                    <input class="mt-1 w-full rounded-lg border border-slate-300 px-2 py-2 font-normal" name="items[__INDEX__][unit_price]" type="number" min="0" step="0.01" value="0.00" data-item-field="unit_price" required>
                </label>
                <label class="text-xs font-bold text-slate-600">
                    {{ __('Quantity') }}
                    <span class="mt-1 flex rounded-lg border border-slate-300 bg-white">
                        <button class="px-3 text-slate-600 hover:bg-slate-100" type="button" data-order-quantity="-1" aria-label="{{ __('Decrease quantity') }}">−</button>
                        <input class="min-w-0 w-full border-x border-slate-300 px-2 py-2 text-center font-normal" name="items[__INDEX__][quantity]" type="number" min="1" max="9999" value="1" data-item-field="quantity" required>
                        <button class="px-3 text-slate-600 hover:bg-slate-100" type="button" data-order-quantity="1" aria-label="{{ __('Increase quantity') }}">+</button>
                    </span>
                </label>
                <p class="self-end pb-2 text-xs font-bold text-slate-600">{{ __('Line total') }} <output class="mt-1 block text-sm text-slate-950" data-item-subtotal>৳0.00</output></p>
                <button class="self-end rounded-lg px-3 py-2 text-sm font-bold text-rose-700 hover:bg-rose-50" type="button" data-remove-order-item>{{ __('Remove item') }}</button>
            </div>
        </template>
        <p class="text-xs text-slate-500">{{ __('Order subtotal and total are calculated from the item snapshots, shipping charge, and discount.') }}</p>
        <div class="grid gap-2 border-t border-slate-200 pt-3 text-sm sm:grid-cols-2" aria-live="polite">
            <p class="text-slate-600">{{ __('Calculated subtotal') }}: <strong data-order-subtotal-preview>৳0.00</strong></p>
            <p class="text-slate-900">{{ __('Calculated total') }}: <strong data-order-total-preview>৳0.00</strong></p>
        </div>
    </section>

    <div class="flex flex-wrap items-center justify-end gap-3">
        @if ($order)
            <p class="me-auto text-xs font-semibold text-slate-500">{{ __('Changes are saved when you select Save now.') }}</p>
        @endif
        @if ($order)
            <a class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700" href="{{ route('admin.orders.index', request()->query()) }}">{{ __('Cancel') }}</a>
        @endif
        <button class="rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-violet-800" type="submit">{{ $order ? __('Save now') : __('Create order') }}</button>
    </div>
</form>
