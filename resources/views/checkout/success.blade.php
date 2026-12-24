<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Order confirmed') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto grid min-h-[calc(100vh-150px)] w-full max-w-lg place-items-center p-4">
        <div class="w-full rounded-3xl bg-white p-8 text-center shadow-xl">
        <div class="mx-auto grid size-16 place-items-center rounded-full bg-emerald-100 text-3xl text-emerald-700">✓</div>
        <h1 class="mt-5 text-3xl font-black">{{ __('Order confirmed') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('Thank you, :name. Your order :number has been placed.', ['name' => $order->customer_name, 'number' => $order->number]) }}</p>
        <p class="mt-4 text-xl font-black">৳{{ number_format((float) $order->total, 2) }}</p>
        <p class="mt-2 text-sm text-slate-500">{{ __('Payment: :method · :status', ['method' => $order->paymentMethodLabel(), 'status' => __(ucfirst($order->payment_status))]) }}</p>
        <a class="mt-6 inline-flex rounded-xl bg-violet-700 px-5 py-3 font-bold text-white" href="{{ route('products.index') }}">{{ __('Continue shopping') }}</a>
        </div>
    </main>
</body>
</html>
