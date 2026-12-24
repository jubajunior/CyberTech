<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ Str::limit(strip_tags($product->short_description ?: $product->description ?: $product->name), 160) }}">
    <title>{{ $product->name }} · CyberTech</title>
    <link rel="canonical" href="{{ route('products.show', $product) }}">
    @php
        $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => $product->short_description ?: $product->description,
        'sku' => $product->sku,
        'image' => $product->image_url ? [$product->image_url] : [],
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'BDT',
            'price' => (float) $product->price,
            'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'url' => route('products.show', $product),
        ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto max-w-6xl px-4 py-10">
        <div class="grid gap-8 rounded-3xl bg-white p-5 md:grid-cols-2 md:p-8">
            @if ($product->image_url)<img class="max-h-[520px] w-full rounded-2xl object-cover" src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<div class="grid min-h-80 place-items-center rounded-2xl bg-slate-100 text-slate-400">{{ __('No image') }}</div>@endif
            <div>
                <p class="text-sm font-bold text-violet-700">{{ __($product->category->name) }}</p>
                <h1 class="mt-2 text-3xl font-black">{{ $product->name }}</h1>
                @if ($product->sku)<p class="mt-2 text-xs text-slate-500">SKU: {{ $product->sku }}</p>@endif
                <p class="mt-5 text-3xl font-black">৳{{ number_format((float) $product->price, 2) }}</p>
                @if ($product->compare_at_price)<p class="text-sm text-slate-400 line-through">৳{{ number_format((float) $product->compare_at_price, 2) }}</p>@endif
                <p class="mt-5 leading-7 text-slate-600">{{ $product->short_description ?: $product->description }}</p>
                <p class="mt-5 text-sm font-bold {{ $product->stock > 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ $product->stock > 0 ? __('In stock: :count', ['count' => $product->stock]) : __('Out of stock') }}</p>
                <form class="mt-6 flex gap-3" method="POST" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <input class="w-24 rounded-xl border border-slate-300 px-3 py-3" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1">
                    <button class="rounded-xl bg-violet-700 px-5 py-3 font-bold text-white" type="submit" @disabled($product->stock < 1)>{{ __('Order / Add to cart') }}</button>
                    <button class="rounded-xl border border-violet-700 px-5 py-3 font-bold text-violet-700" type="submit" formaction="{{ route('checkout.buy-now', $product) }}" @disabled($product->stock < 1)>{{ __('Buy now') }}</button>
                </form>
                @auth
                    <form class="mt-3" method="POST" action="{{ route('wishlist.toggle', $product) }}">
                        @csrf
                        <button class="rounded-xl border border-violet-300 px-5 py-3 font-bold text-violet-700" type="submit">{{ __('♡ Toggle wishlist') }}</button>
                    </form>
                @else
                    <a class="mt-3 inline-flex rounded-xl border border-violet-300 px-5 py-3 font-bold text-violet-700" href="{{ route('login') }}">{{ __('Sign in to use wishlist') }}</a>
                @endauth
            </div>
        </div>
        <section class="mt-10 rounded-3xl bg-white p-5 md:p-8">
            <div class="flex items-end justify-between gap-4">
                <div><p class="text-sm font-bold text-violet-700">{{ __('Reviews') }}</p><h2 class="mt-1 text-2xl font-black">{{ number_format((float) ($averageRating ?? 0), 1) }} / 5</h2></div>
                <p class="text-sm text-slate-500">{{ __(':count approved reviews', ['count' => $reviews->count()]) }}</p>
            </div>
            @if (session('status'))<p class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>@endif
            @if ($reviews->isNotEmpty())
                <div class="mt-6 space-y-3">
                    @foreach ($reviews as $review)
                        <article class="rounded-2xl border border-slate-200 p-4">
                            <div class="flex items-center justify-between gap-3"><strong>{{ $review->user->name }}</strong><span class="text-amber-500">{{ str_repeat('★', $review->rating) }}</span></div>
                            @if ($review->title)<h3 class="mt-2 font-bold">{{ $review->title }}</h3>@endif
                            @if ($review->body)<p class="mt-1 text-sm leading-6 text-slate-600">{{ $review->body }}</p>@endif
                        </article>
                    @endforeach
                </div>
            @endif
            @auth
                @if ($canReview)
                    <form class="mt-6 grid gap-3 rounded-2xl bg-slate-50 p-5 sm:grid-cols-2" method="POST" action="{{ route('products.reviews.store', $product) }}">
                        @csrf
                        <label class="text-sm font-bold">{{ __('Rating') }}<select class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2" name="rating" required><option value="">{{ __('Choose') }}</option>@for ($rating = 5; $rating >= 1; $rating--)<option value="{{ $rating }}" @selected($userReview?->rating === $rating)>{{ __(':count stars', ['count' => $rating]) }}</option>@endfor</select></label>
                        <label class="text-sm font-bold">{{ __('Title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2" name="title" maxlength="120" value="{{ $userReview?->title }}" placeholder="{{ __('Review title') }}"></label>
                        <label class="text-sm font-bold sm:col-span-2">{{ __('Review') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2" name="body" maxlength="2000" rows="4" placeholder="{{ __('Share your experience') }}">{{ $userReview?->body }}</textarea></label>
                        <button class="rounded-xl bg-violet-700 px-4 py-2.5 font-bold text-white sm:col-span-2" type="submit">{{ __('Submit review') }}</button>
                    </form>
                @else
                    <p class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">{{ __('Reviews are available only after you purchase this product and the order is delivered.') }}</p>
                @endif
            @else
                <p class="mt-6 rounded-xl bg-slate-100 p-4 text-sm text-slate-600">{{ __('Sign in to review a purchased product after delivery.') }}</p>
            @endauth
        </section>
        @if ($related->isNotEmpty())
            <h2 class="mt-10 text-2xl font-black">{{ __('Related products') }}</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)<a class="rounded-2xl border border-slate-200 bg-white p-4" href="{{ route('products.show', $item) }}"><p class="font-bold">{{ $item->name }}</p><p class="mt-2 font-black">৳{{ number_format((float) $item->price, 2) }}</p></a>@endforeach
            </div>
        @endif
    </main>
</body>
</html>
