<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Products') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f8fc] font-sans text-slate-900">
    <x-store-navigation />
    <main class="md:hidden pb-28" data-mobile-products>
        <section class="px-4 pt-5">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-700">{{ isset($activeCategory) ? __('Category') : __('Shop') }}</p>
                    <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950">{{ isset($activeCategory) ? __($activeCategory->name) : __('Products') }}</h1>
                </div>
                <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700">{{ $products->total() }}</span>
            </div>

        </section>

        <section class="px-4 pt-6">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('Browse') }}</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">{{ __('Categories') }}</h2>
                </div>
                @if (isset($activeCategory))
                    <a class="text-xs font-bold text-violet-700" href="{{ route('products.index') }}">{{ __('View all') }}</a>
                @endif
            </div>
            <div class="mt-3 flex gap-2 overflow-x-auto pb-2">
                <a @class([
                    'shrink-0 rounded-full border px-4 py-2 text-xs font-bold transition',
                    'border-violet-700 bg-violet-700 text-white' => ! isset($activeCategory),
                    'border-violet-200 bg-white text-slate-600' => isset($activeCategory),
                ]) href="{{ route('products.index') }}">{{ __('All categories') }}</a>
                @foreach ($categories as $category)
                    <a @class([
                        'shrink-0 rounded-full border px-4 py-2 text-xs font-bold transition',
                        'border-violet-700 bg-violet-700 text-white' => isset($activeCategory) && $activeCategory->id === $category->id,
                        'border-violet-200 bg-white text-slate-600' => ! isset($activeCategory) || $activeCategory->id !== $category->id,
                    ]) href="{{ route('categories.show', $category) }}">{{ __($category->name) }}</a>
                @endforeach
            </div>
        </section>

        <section class="px-4 pt-6">
            <div class="mb-4 flex items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('Explore') }}</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">{{ __('Products') }}</h2>
                </div>
                <span class="text-xs font-semibold text-slate-400">{{ __(':count items', ['count' => $products->total()]) }}</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                @forelse ($products as $product)
                    <article class="group overflow-hidden rounded-[1.6rem] border border-violet-200 bg-white shadow-[0_12px_30px_-24px_rgba(76,29,149,.55)]">
                        <a class="relative block aspect-video overflow-hidden bg-slate-100" href="{{ route('products.show', $product) }}">
                            @if ($product->image_url)
                                <img class="size-full object-cover transition duration-500 group-hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            @else
                                <div class="grid size-full place-items-center text-sm text-slate-400">{{ __('No image') }}</div>
                            @endif
                            @if ($product->stock < 10)
                                <span class="absolute start-3 top-3 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-black text-amber-700">{{ __('Limited stock') }}</span>
                            @endif
                        </a>
                        <div class="p-3">
                            <p class="truncate text-[10px] font-bold uppercase tracking-wider text-violet-700">{{ __($product->category->name) }}</p>
                            <h2 class="mt-1 line-clamp-2 min-h-10 text-sm font-black leading-5 text-slate-950"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h2>
                            <div class="mt-3 flex items-center justify-between gap-2">
                                <strong class="text-sm text-slate-950">৳{{ number_format((float) $product->price, 2) }}</strong>
                                <form method="POST" action="{{ route('cart.store', $product) }}">
                                    @csrf
                                    <input name="quantity" type="hidden" value="1">
                                    <button class="grid size-9 place-items-center rounded-xl bg-violet-700 text-lg text-white shadow-sm transition active:scale-95" type="submit" @disabled($product->stock < 1) aria-label="{{ __('Add :product to cart', ['product' => $product->name]) }}">+</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-2 rounded-3xl border border-violet-200 bg-white p-8 text-center">
                        <p class="font-black text-slate-700">{{ __('No products found.') }}</p>
                        <a class="mt-4 inline-flex rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" href="{{ route('products.index') }}">{{ __('View all') }}</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        </section>
    </main>

    <main class="hidden md:block mx-auto max-w-7xl px-4 py-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="text-sm font-bold text-violet-700">{{ isset($activeCategory) ? __('Category') : __('Shop') }}</p><h1 class="mt-1  font-black">{{ isset($activeCategory) ? __($activeCategory->name) : __('Products') }}</h1></div>
            <form class="flex gap-2">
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
                    <div class="aspect-video overflow-hidden bg-slate-100">
                        @if ($product->image_url)
                            <img class="size-full object-cover transition duration-300 group-hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        @else
                            <div class="grid size-full place-items-center text-slate-400">{{ __('No image') }}</div>
                        @endif
                    </div>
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
