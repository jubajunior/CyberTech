<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Wishlist') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-black">{{ __('Wishlist') }}</h1>
        @if (session('status'))<p class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>@endif
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($items as $item)
                @if ($item->product)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        @if ($item->product->image_url)<img class="h-52 w-full object-cover" src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">@else<div class="grid h-52 place-items-center bg-slate-100 text-slate-400">{{ __('No image') }}</div>@endif
                        <div class="p-4">
                            <a class="font-bold" href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a>
                            <p class="mt-2 font-black">৳{{ number_format((float) $item->product->price, 2) }}</p>
                            <form class="mt-4" method="POST" action="{{ route('wishlist.destroy', $item) }}">@csrf @method('DELETE')<button class="text-sm font-bold text-rose-600" type="submit">{{ __('Remove') }}</button></form>
                        </div>
                    </article>
                @endif
            @empty
                <p class="text-slate-500">{{ __('Your wishlist is empty.') }}</p>
            @endforelse
        </div>
    </main>
</body>
</html>
