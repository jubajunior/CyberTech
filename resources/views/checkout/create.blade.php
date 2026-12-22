<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-3xl font-black">Checkout</h1>
        @if ($errors->any())<p class="mt-4 rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
            @csrf
            <div class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 sm:grid-cols-2">
                <label class="text-sm font-bold">Full name<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required></label>
                <label class="text-sm font-bold">Email<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="customer_email" type="email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" required></label>
                <label class="text-sm font-bold">Phone<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="customer_phone" value="{{ old('customer_phone') }}" required></label>
                <label class="text-sm font-bold">Payment method<select class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="payment_method"><option value="cod">Cash on delivery</option></select></label>
                <label class="text-sm font-bold sm:col-span-2">Shipping address<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="shipping_address" rows="4" required>{{ old('shipping_address') }}</textarea></label>
            </div>
            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="font-black">Order summary</h2>
                @foreach ($cart as $item)<div class="mt-3 flex justify-between gap-3 text-sm"><span>{{ $item['quantity'] }}× {{ $item['product']->name }}</span><strong>৳{{ number_format($item['subtotal'], 2) }}</strong></div>@endforeach
                @php($subtotal = array_sum(array_column($cart, 'subtotal')))
                <form class="mt-4 flex gap-2" method="POST" action="{{ route('coupon.apply') }}">@csrf<input class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm" name="code" value="{{ old('code', session('coupon_code')) }}" placeholder="Coupon code"><button class="rounded-lg bg-slate-950 px-3 py-2 text-sm font-bold text-white" type="submit">Apply</button></form>
                @if ($errors->has('code'))<p class="mt-2 text-xs text-rose-600">{{ $errors->first('code') }}</p>@endif
                @if ($coupon)<form class="mt-2" method="POST" action="{{ route('coupon.remove') }}">@csrf @method('DELETE')<button class="text-xs font-bold text-violet-700" type="submit">Remove {{ $coupon->code }}</button></form>@endif
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm"><div class="flex justify-between"><span>Subtotal</span><strong>৳{{ number_format($subtotal, 2) }}</strong></div>@if ($discount > 0)<div class="mt-2 flex justify-between text-emerald-700"><span>Discount</span><strong>-৳{{ number_format($discount, 2) }}</strong></div>@endif<div class="mt-2 flex justify-between"><span>Shipping</span><strong>৳100.00</strong></div><div class="mt-3 flex justify-between text-lg"><strong>Total</strong><strong>৳{{ number_format(max(0, $subtotal - $discount) + 100, 2) }}</strong></div></div>
                <button class="mt-5 w-full rounded-xl bg-violet-700 px-4 py-3 font-bold text-white" type="submit">Place order</button>
            </aside>
        </form>
    </main>
</body>
</html>
