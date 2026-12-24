<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Products') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto max-w-7xl px-4 py-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="text-sm font-bold text-violet-700">{{ isset($activeCategory) ? __('Category') : __('Shop') }}</p><h1 class="mt-1 text-3xl font-black">{{ isset($activeCategory) ? __($activeCategory->name) : __('Products') }}</h1></div>
            <form class="flex gap-2">
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="search" value="{{ request('search') }}" placeholder="{{ __('Search products') }}">
                <select class="rounded-xl border border-slate-300 px-3 py-2" name="category">
                    <option value="">{{ __('All categories') }}</option>
                    @foreach ($categories as $category)<option value="{{ $category->slug }}" @selected((isset($activeCategory) && $activeCategory->id === $category->id) || request('category') === $category->slug)>{{ $category->name }}</option>@endforeach
                </select>
                <button class="rounded-xl bg-violet-700 px-4 py-2 font-bold text-white" type="submit">{{ __('Apply') }}</button>
            </form>
        </div>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($products as $product)
                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <a class="block" href="{{ route('products.show', $product) }}">
                    @if ($product->image_url)<img class="h-52 w-full object-cover transition duration-300 group-hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<div class="grid h-52 place-items-center bg-slate-100 text-slate-400">{{ __('No image') }}</div>@endif
                    <div class="p-4">
                        <p class="text-xs font-bold text-violet-700">{{ __($product->category->name) }}</p>
                        <h2 class="mt-1 font-bold">{{ $product->name }}</h2>
                        <p class="mt-3 text-lg font-black">৳{{ number_format((float) $product->price, 2) }}</p>
                    </div>
                    </a>
                    <form class="px-4 pb-4" method="POST" action="{{ route('cart.store', $product) }}">@csrf<input name="quantity" type="hidden" value="1"><button class="w-full rounded-xl bg-violet-700 px-3 py-2 text-sm font-bold text-white" type="submit" @disabled($product->stock < 1)>{{ __('Order / Add to cart') }}</button></form>
                </article>
            @empty
                <p class="text-slate-500">{{ __('No products found.') }}</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    </main>
</body>
</html>
