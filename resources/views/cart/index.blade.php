<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Cart') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto max-w-6xl px-4 py-10">
        <!-- <h1 class=" font-black">{{ __('Your cart') }}</h1> -->
        @if ($cart === [])
            <div class="mt-8 rounded-2xl bg-white p-8 text-center"><p class="text-slate-500">{{ __('Your cart is empty.') }}</p><a class="mt-5 inline-flex rounded-xl bg-violet-700 px-5 py-3 font-bold text-white" href="{{ route('products.index') }}">{{ __('Browse products') }}</a></div>
        @else
            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
                <div class="space-y-3">
                    @foreach ($cart as $item)
                        @php($serviceTitle = $item['service']?->translated('title'))
                        <article class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-4">
                            @if ($item['product'])
                                <div class="aspect-video w-32 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                    @if ($item['product']->image_url)
                                        <img class="size-full object-cover" src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}">
                                    @else
                                        <div class="grid size-full place-items-center text-xs text-slate-400">{{ __('No image') }}</div>
                                    @endif
                                </div>
                            @else
                                <div class="aspect-video w-32 shrink-0 overflow-hidden rounded-xl bg-violet-100">
                                    @php($serviceMedia = $item['service']->media->first())
                                    @if ($serviceMedia?->youtubeThumbnailUrl())
                                        <img class="size-full object-cover" src="{{ $serviceMedia->youtubeThumbnailUrl() }}" alt="{{ $serviceTitle }}">
                                    @elseif ($serviceMedia?->imageUrl())
                                        <img class="size-full object-cover" src="{{ $serviceMedia->imageUrl() }}" alt="{{ $serviceTitle }}">
                                    @elseif ($serviceMedia?->isGooglePhotosLink())
                                        <a class="grid size-full place-items-center text-center text-[10px] font-bold text-violet-800" href="{{ $serviceMedia->media_url }}" target="_blank" rel="noopener noreferrer">{{ __('Google Photos link') }} ↗</a>
                                    @elseif ($item['service']->bannerImageUrl())
                                        <img class="size-full object-cover" src="{{ $item['service']->bannerImageUrl() }}" alt="{{ $serviceTitle }}">
                                    @else
                                        <div class="grid size-full place-items-center text-lg font-black text-violet-700">{{ mb_substr($serviceTitle, 0, 1) }}</div>
                                    @endif
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                @if ($item['product'])
                                    <h2 class="font-bold">{{ $item['product']->name }}</h2>
                                    <p class="mt-1 text-sm text-slate-500">{{ __('৳:price each', ['price' => number_format((float) $item['product']->price, 2)]) }}</p>
                                    <form class="mt-3 flex items-center gap-2" method="POST" action="{{ route('cart.update', $item['product']) }}">
                                        @csrf @method('PUT')
                                        <label class="text-sm" for="quantity-{{ $item['product']->id }}">{{ __('Qty') }}</label>
                                        <input id="quantity-{{ $item['product']->id }}" class="w-20 rounded-lg border border-slate-300 px-2 py-1" name="quantity" type="number" min="1" max="{{ $item['product']->stock }}" value="{{ $item['quantity'] }}">
                                        <button class="text-sm font-bold text-violet-700" type="submit">{{ __('Update') }}</button>
                                    </form>
                                @else
                                    <p class="text-xs font-black uppercase tracking-wide text-violet-600">{{ __('Digital service') }}</p>
                                    <h2 class="mt-1 font-bold">{{ $serviceTitle }}</h2>
                                    <p class="mt-1 text-sm text-slate-500">{{ __('Advance payment required') }}</p>
                                    @php($serviceRequirements = session('service_requirements.'.$item['service']->id, []))
                                    @if ($item['service']->requirements->isNotEmpty())
                                        <div class="mt-2 space-y-1">
                                            @foreach ($item['service']->requirements as $requirement)
                                                @if ($requirement->field_type === 'file')
                                                    <p class="text-xs text-slate-500"><strong>{{ $requirement->label }}:</strong> {{ __('Upload during checkout') }}</p>
                                                @elseif (isset($serviceRequirements[$requirement->id]))
                                                    <p class="text-xs text-slate-500"><strong>{{ $requirement->label }}:</strong> {{ $serviceRequirements[$requirement->id] }}</p>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </div>
                            <div class="flex flex-col items-end justify-between">
                                <strong>৳{{ number_format($item['subtotal'], 2) }}</strong>
                                @if ($item['product'])
                                    <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">@csrf @method('DELETE')<button class="text-sm font-bold text-rose-600" type="submit">{{ __('Remove') }}</button></form>
                                @else
                                    <form method="POST" action="{{ route('digital-services.cart.destroy', $item['service']) }}">@csrf @method('DELETE')<button class="text-sm font-bold text-rose-600" type="submit">{{ __('Remove') }}</button></form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 class="font-black">{{ __('Order summary') }}</h2>
                    <div class="mt-4 flex justify-between text-sm"><span>{{ __('Subtotal') }}</span><strong>৳{{ number_format(array_sum(array_column($cart, 'subtotal')), 2) }}</strong></div>
                    <p class="mt-3 text-xs text-slate-500">{{ __('Shipping is calculated at checkout.') }}</p>
                    <form class="mt-4 flex gap-2" method="POST" action="{{ route('coupon.apply') }}">@csrf<input class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm" name="code" value="{{ session('coupon_code') }}" placeholder="{{ __('Coupon code') }}"><button class="rounded-lg bg-slate-950 px-3 py-2 text-sm font-bold text-white" type="submit">{{ __('Apply') }}</button></form>
                    @if ($errors->has('code'))<p class="mt-2 text-xs text-rose-600">{{ $errors->first('code') }}</p>@endif
                    <a class="mt-5 block rounded-xl bg-violet-700 px-4 py-3 text-center font-bold text-white" href="{{ route('checkout.create') }}">{{ __('Proceed to checkout') }}</a>
                </aside>
            </div>
        @endif
    </main>
</body>
</html>
