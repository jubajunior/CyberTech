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
        <h1 class=" font-black">{{ __('Wishlist') }}</h1>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($items as $item)
                @if ($item->product)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        <div class="aspect-video overflow-hidden bg-slate-100">
                            @if ($item->product->image_url)
                                <img class="size-full object-cover" src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                            @else
                                <div class="grid size-full place-items-center text-slate-400">{{ __('No image') }}</div>
                            @endif
                        </div>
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
