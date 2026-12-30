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
    @php
        $hasDiscount = $product->compare_at_price && (float) $product->compare_at_price > (float) $product->price;
        $discountPercentage = $hasDiscount
            ? (int) round(((float) $product->compare_at_price - (float) $product->price) / (float) $product->compare_at_price * 100)
            : 0;
        $savings = $hasDiscount ? (float) $product->compare_at_price - (float) $product->price : 0;
    @endphp
    <main class="mx-auto max-w-7xl px-4 pt-8 pb-28 sm:px-6 sm:pt-12 md:pb-12 lg:px-8">
        <nav class="mb-5 text-sm text-slate-500" aria-label="{{ __('Breadcrumb') }}">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="transition hover:text-violet-700" href="{{ route('home') }}">{{ __('Home') }}</a></li>
                <li aria-hidden="true">/</li>
                <li><a class="transition hover:text-violet-700" href="{{ route('products.index') }}">{{ __('Products') }}</a></li>
                @if ($product->category)
                    <li aria-hidden="true">/</li>
                    <li><a class="transition hover:text-violet-700" href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a></li>
                @endif
            </ol>
        </nav>

        <section class="product-showcase relative isolate overflow-hidden rounded-[2rem] p-4 shadow-2xl shadow-violet-950/10 sm:p-7 lg:p-10">
            <span class="product-showcase-orb product-showcase-orb-one" aria-hidden="true"></span>
            <span class="product-showcase-orb product-showcase-orb-two" aria-hidden="true"></span>
            <div class="relative z-10 grid items-center gap-7 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
                <div class="product-image-panel relative isolate overflow-hidden rounded-[1.6rem] border border-white/80 p-3 shadow-xl shadow-violet-950/10 sm:p-5">
                    <span class="product-image-spark product-image-spark-one" aria-hidden="true"></span>
                    <span class="product-image-spark product-image-spark-two" aria-hidden="true"></span>
                    <div class="absolute start-5 top-5 z-10 flex flex-wrap gap-2 sm:start-7 sm:top-7">
                        @if ($product->is_featured)
                            <span class="rounded-full bg-gradient-to-r from-fuchsia-600 to-violet-600 px-3 py-1.5 text-xs font-black text-white shadow-lg shadow-fuchsia-900/20">{{ __('Featured') }}</span>
                        @endif
                        @if ($hasDiscount)
                            <span class="rounded-full bg-amber-300 px-3 py-1.5 text-xs font-black text-amber-950 shadow-lg shadow-amber-900/10">{{ __('Save :percent%', ['percent' => $discountPercentage]) }}</span>
                        @endif
                    </div>
                    @if ($product->image_url)
                        <button
                            class="product-image-button group relative z-0 grid aspect-video w-full place-items-center overflow-hidden rounded-[1.25rem] bg-white/70 p-3 sm:p-5"
                            type="button"
                            data-product-image-open
                            data-image-url="{{ $product->image_url }}"
                            data-image-alt="{{ $product->name }}"
                            aria-label="{{ __('Open product image') }}"
                        >
                            <img class="product-detail-image size-full rounded-2xl object-contain drop-shadow-2xl transition duration-500 group-hover:scale-[1.04]" src="{{ $product->image_url }}" alt="{{ $product->name }}" fetchpriority="high">
                            <span class="absolute bottom-4 end-4 rounded-full bg-slate-950/75 px-3 py-1.5 text-xs font-bold text-white opacity-0 backdrop-blur transition group-hover:opacity-100 group-focus-visible:opacity-100">{{ __('Tap to zoom') }} ⤢</span>
                        </button>
                    @else
                        <div class="grid aspect-video w-full place-items-center rounded-[1.25rem] bg-white/70 text-slate-400">{{ __('No image') }}</div>
                    @endif
                    <div class="absolute bottom-5 start-5 z-10 rounded-2xl border border-white/80 bg-white/85 px-4 py-2.5 shadow-lg backdrop-blur sm:bottom-7 sm:start-7">
                        <p class="text-[10px] font-black uppercase tracking-[0.16em] text-violet-600">{{ __('Availability') }}</p>
                        <p class="mt-0.5 flex items-center gap-2 text-sm font-bold {{ $product->stock > 0 ? 'text-emerald-800' : 'text-rose-700' }}">
                            <span class="size-2 rounded-full {{ $product->stock > 0 ? 'animate-pulse bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $product->stock > 0 ? __('In stock: :count', ['count' => $product->stock]) : __('Out of stock') }}
                        </p>
                    </div>
                </div>

                <div class="product-detail-copy py-2 sm:px-2 lg:py-6">
                    @if ($product->category)
                        <a class="inline-flex items-center gap-2 rounded-full border border-violet-200 bg-white/70 px-3 py-1.5 text-xs font-black uppercase tracking-[0.14em] text-violet-800 shadow-sm transition hover:-translate-y-0.5 hover:bg-white" href="{{ route('categories.show', $product->category) }}">
                            <span class="size-2 rounded-full bg-gradient-to-r from-fuchsia-500 to-cyan-500"></span>
                            {{ __($product->category->name) }}
                        </a>
                    @endif
                    <h1 class="mt-4 text-2xl font-black leading-tight tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">{{ $product->name }}</h1>
                    @if ($product->sku)
                        <p class="mt-3 text-xs font-semibold tracking-wide text-slate-500">SKU: {{ $product->sku }}</p>
                    @endif

                    <a class="mt-4 inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-sm font-bold text-amber-800 transition hover:bg-amber-100" href="#reviews" aria-label="{{ __('Reviews') }}">
                        <span class="tracking-[0.12em] text-amber-500" aria-hidden="true">{{ str_repeat('★', (int) round((float) ($averageRating ?? 0))) }}{{ str_repeat('☆', 5 - (int) round((float) ($averageRating ?? 0))) }}</span>
                        <span>{{ number_format((float) ($averageRating ?? 0), 1) }}</span>
                        <span class="text-amber-700/70">· {{ $reviews->count() }} {{ __('Reviews') }}</span>
                    </a>

                    <div class="mt-6 flex flex-wrap items-end gap-x-4 gap-y-2 rounded-2xl border border-white/80 bg-white/70 p-4 shadow-sm backdrop-blur sm:p-5">
                        <p class="text-4xl font-black tracking-tight text-violet-950 sm:text-5xl">৳{{ number_format((float) $product->price, 2) }}</p>
                        @if ($hasDiscount)
                            <div class="pb-1">
                                <p class="text-sm font-semibold text-slate-400 line-through">৳{{ number_format((float) $product->compare_at_price, 2) }}</p>
                                <p class="text-xs font-black text-emerald-700">{{ __('You save') }} ৳{{ number_format($savings, 2) }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($product->short_description || $product->description)
                        <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600">{{ $product->short_description ?: Str::limit($product->description, 220) }}</p>
                    @endif

                    <div class="mt-6 flex flex-wrap gap-2 text-xs font-semibold text-slate-600">
                        @if ($product->description)
                            <a class="rounded-full border border-violet-200 bg-white/65 px-3 py-2 transition hover:border-violet-400 hover:text-violet-800" href="#details">{{ __('Product details') }} ↓</a>
                        @endif
                        <a class="rounded-full border border-cyan-200 bg-white/65 px-3 py-2 transition hover:border-cyan-400 hover:text-cyan-800" href="#reviews">{{ __('Reviews') }} ↓</a>
                    </div>

                    <form id="product-purchase-form" class="mt-7 grid gap-3 sm:grid-cols-[auto_minmax(0,1fr)] lg:grid-cols-[auto_1fr_1fr]" method="POST" action="{{ route('cart.store', $product) }}">
                        @csrf
                        <div class="product-quantity-control flex h-12 items-center overflow-hidden rounded-xl border border-violet-200 bg-white shadow-sm" data-product-quantity-control>
                            <button class="grid h-full w-11 place-items-center text-lg font-bold text-violet-800 transition hover:bg-violet-50 disabled:opacity-40" type="button" data-product-quantity-step="-1" aria-label="{{ __('Decrease quantity') }}" @disabled($product->stock < 1)>−</button>
                            <input class="h-full w-12 border-x border-violet-100 bg-transparent text-center font-bold text-slate-900 outline-none" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1" data-product-quantity-input aria-label="{{ __('Quantity') }}" required @disabled($product->stock < 1)>
                            <button class="grid h-full w-11 place-items-center text-lg font-bold text-violet-800 transition hover:bg-violet-50 disabled:opacity-40" type="button" data-product-quantity-step="1" aria-label="{{ __('Increase quantity') }}" @disabled($product->stock < 1)>+</button>
                        </div>
                        <button class="product-cart-button flex min-h-12 items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-black text-white shadow-lg transition duration-300 hover:-translate-y-0.5 hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-50" type="submit" @disabled($product->stock < 1)>
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20.5 8H6"/></svg>
                            {{ __('Order / Add to cart') }}
                        </button>
                        <button class="flex min-h-12 items-center justify-center gap-2 rounded-xl border border-violet-300 bg-white/80 px-4 py-3 text-sm font-black text-violet-800 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-fuchsia-300 hover:bg-fuchsia-50 disabled:cursor-not-allowed disabled:opacity-50 sm:col-span-2 lg:col-span-1" type="submit" formaction="{{ route('checkout.buy-now', $product) }}" @disabled($product->stock < 1)>
                            {{ __('Buy now') }} <span aria-hidden="true">→</span>
                        </button>
                    </form>

                    <div class="mt-3 flex flex-wrap gap-2">
                        @auth
                            <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                                @csrf
                                <button class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-white/75 px-4 py-2.5 text-sm font-bold text-rose-700 transition hover:-translate-y-0.5 hover:bg-rose-50" type="submit"><span aria-hidden="true">♡</span>{{ __('♡ Toggle wishlist') }}</button>
                            </form>
                        @else
                            <a class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-white/75 px-4 py-2.5 text-sm font-bold text-rose-700 transition hover:-translate-y-0.5 hover:bg-rose-50" href="{{ route('login') }}"><span aria-hidden="true">♡</span>{{ __('Sign in to use wishlist') }}</a>
                        @endauth
                        <button
                            class="inline-flex items-center gap-2 rounded-xl border border-cyan-200 bg-white/75 px-4 py-2.5 text-sm font-bold text-cyan-800 transition hover:-translate-y-0.5 hover:bg-cyan-50"
                            type="button"
                            data-product-share
                            data-share-title="{{ $product->name }}"
                            data-share-text="{{ $product->short_description ?: $product->name }}"
                            data-share-url="{{ route('products.show', $product) }}"
                            data-share-success="{{ __('Product link copied to clipboard.') }}"
                            data-share-error="{{ __('Unable to share this product right now.') }}"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 10.7 6.8-4.4m-6.8 7 6.8 4.4"/></svg>
                            {{ __('Share product') }}
                        </button>
                    </div>
                </div>
            </div>
        </section>

        @if ($product->image_url)
            <dialog class="product-image-dialog" data-product-image-dialog aria-label="{{ __('Product image preview') }}">
                <div class="relative aspect-video w-[min(90vw,64rem)] overflow-hidden rounded-2xl bg-slate-950/80">
                    <button class="absolute end-3 top-3 z-10 grid size-10 place-items-center rounded-full bg-white text-xl font-black text-slate-900 shadow-xl transition hover:rotate-90 hover:bg-rose-50 hover:text-rose-700" type="button" data-product-image-close aria-label="{{ __('Close image preview') }}">×</button>
                    <img class="size-full object-contain shadow-2xl" src="{{ $product->image_url }}" alt="{{ $product->name }}" data-product-dialog-image>
                </div>
            </dialog>
        @endif

        @if ($product->description)
            <section class="mt-8 rounded-3xl border border-violet-100 bg-white p-5 shadow-sm reveal sm:p-8" id="details">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-600">{{ __('Explore the details') }}</p>
                <h2 class="mt-2 text-2xl font-black text-slate-950">{{ __('Product details') }}</h2>
                <p class="mt-4 max-w-4xl whitespace-pre-line leading-7 text-slate-600">{{ $product->description }}</p>
            </section>
        @endif

        <section class="mt-8 rounded-3xl border border-amber-100 bg-gradient-to-br from-white via-amber-50/60 to-fuchsia-50/60 p-5 shadow-sm reveal sm:p-8" id="reviews">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-amber-700">{{ __('Reviews') }}</p>
                    <h2 class="mt-2  font-black text-slate-950">{{ number_format((float) ($averageRating ?? 0), 1) }} <span class="text-lg text-slate-400">/ 5</span></h2>
                    <p class="mt-1 text-sm text-slate-600">{{ __(':count approved reviews', ['count' => $reviews->count()]) }}</p>
                </div>
                <div class="rounded-2xl bg-white/80 px-4 py-3 text-2xl tracking-[0.14em] text-amber-400 shadow-sm" aria-label="{{ number_format((float) ($averageRating ?? 0), 1) }} / 5">{{ str_repeat('★', (int) round((float) ($averageRating ?? 0))) }}{{ str_repeat('☆', 5 - (int) round((float) ($averageRating ?? 0))) }}</div>
            </div>
            @if ($reviews->isNotEmpty())
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    @foreach ($reviews as $review)
                        <article class="product-review-card rounded-2xl border border-white bg-white/90 p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-violet-600 to-fuchsia-500 font-black text-white">{{ mb_substr($review->user->name, 0, 1) }}</span>
                                    <strong class="truncate text-slate-900">{{ $review->user->name }}</strong>
                                </div>
                                <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-black tracking-wider text-amber-600">{{ str_repeat('★', $review->rating) }}</span>
                            </div>
                            @if ($review->title)<h3 class="mt-4 font-black text-slate-900">{{ $review->title }}</h3>@endif
                            @if ($review->body)<p class="mt-2 text-sm leading-6 text-slate-600">{{ $review->body }}</p>@endif
                        </article>
                    @endforeach
                </div>
            @endif
            @auth
                @if ($canReview)
                    <form class="mt-6 grid gap-4 rounded-2xl border border-violet-100 bg-white/80 p-5 sm:grid-cols-2" method="POST" action="{{ route('products.reviews.store', $product) }}">
                        @csrf
                        <label class="text-sm font-bold">{{ __('Rating') }}<select class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="rating" required><option value="">{{ __('Choose') }}</option>@for ($rating = 5; $rating >= 1; $rating--)<option value="{{ $rating }}" @selected($userReview?->rating === $rating)>{{ __(':count stars', ['count' => $rating]) }}</option>@endfor</select></label>
                        <label class="text-sm font-bold">{{ __('Title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="title" maxlength="120" value="{{ $userReview?->title }}" placeholder="{{ __('Review title') }}"></label>
                        <label class="text-sm font-bold sm:col-span-2">{{ __('Review') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="body" maxlength="2000" rows="4" placeholder="{{ __('Share your experience') }}">{{ $userReview?->body }}</textarea></label>
                        <button class="rounded-xl bg-gradient-to-r from-violet-700 to-fuchsia-600 px-4 py-3 font-black text-white shadow-lg shadow-violet-700/20 transition hover:-translate-y-0.5 sm:col-span-2" type="submit">{{ __('Submit review') }}</button>
                    </form>
                @else
                    <p class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">{{ __('Reviews are available only after you purchase this product and the order is delivered.') }}</p>
                @endif
            @else
                <p class="mt-6 rounded-xl border border-slate-200 bg-white/75 p-4 text-sm text-slate-600">{{ __('Sign in to review a purchased product after delivery.') }}</p>
            @endauth
        </section>

        @if ($related->isNotEmpty())
            <section class="mt-10 reveal">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-cyan-700">{{ __('You may also like') }}</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950 ">{{ __('Related products') }}</h2>
                    </div>
                    <a class="text-sm font-bold text-violet-700 transition hover:text-fuchsia-700" href="{{ route('products.index', $product->category ? ['category' => $product->category->slug] : []) }}">{{ __('Browse all products') }} →</a>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <a class="product-card group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" href="{{ route('products.show', $item) }}">
                            <div class="grid aspect-video place-items-center overflow-hidden bg-gradient-to-br from-violet-50 via-white to-cyan-50 p-5">
                                @if ($item->image_url)
                                    <img class="size-full object-contain transition duration-500 group-hover:scale-105" src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
                                @else
                                    <span class="text-sm font-semibold text-slate-400">{{ __('No image') }}</span>
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="line-clamp-2 min-h-10 font-bold text-slate-900">{{ $item->name }}</p>
                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <span class="font-black text-violet-800">৳{{ number_format((float) $item->price, 2) }}</span>
                                    <span class="grid size-8 place-items-center rounded-full bg-violet-50 text-violet-700 transition group-hover:bg-violet-700 group-hover:text-white" aria-hidden="true">→</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</body>
</html>
