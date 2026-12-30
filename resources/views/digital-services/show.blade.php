<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $service->translated('title') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:py-14">
        <a class="text-sm font-bold text-violet-700" href="{{ route('home') }}#soft-services">{{ __('← Back to digital services') }}</a>

        <div class="mt-5 grid gap-8 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-[minmax(0,1fr)_360px] sm:p-8">
            <div>
                @php($serviceTitle = $service->translated('title'))
                @if ($service->media->isNotEmpty())
                    @if ($service->media->count() > 1)
                        <p class="mb-3 text-xs font-semibold text-slate-500">{{ __('Use the arrows or swipe to browse :count items.', ['count' => $service->media->count()]) }}</p>
                    @endif
                    <div class="relative aspect-video touch-pan-y overflow-hidden rounded-2xl bg-slate-950" data-story-carousel role="region" aria-roledescription="{{ __('carousel') }}" aria-label="{{ __('Media for :title', ['title' => $serviceTitle]) }}" tabindex="0">
                        @foreach ($service->media as $media)
                            <figure class="absolute inset-0 overflow-hidden @if (! $loop->first) hidden @endif" data-story-slide @if (! $loop->first) hidden @endif role="group" aria-roledescription="{{ __('slide') }}" aria-label="{{ __('Slide :current of :total', ['current' => $loop->iteration, 'total' => $service->media->count()]) }}">
                                @if ($media->youtubeEmbedUrl())
                                    <iframe class="size-full aspect-video bg-slate-950" src="{{ $media->youtubeEmbedUrl() }}" title="{{ $serviceTitle }} · YouTube" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                @elseif ($media->imageUrl())
                                    <img class="size-full object-contain" src="{{ $media->imageUrl() }}" alt="{{ $serviceTitle }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                @else
                                    <a class="grid size-full place-items-center gap-3 bg-gradient-to-br from-amber-50 via-white to-violet-50 p-8 text-center transition hover:from-amber-100 hover:to-violet-100" href="{{ $media->media_url }}" target="_blank" rel="noopener noreferrer">
                                        <span class="grid size-16 place-items-center rounded-2xl bg-white text-3xl text-violet-700 shadow-sm" aria-hidden="true">▧</span>
                                        <span>
                                            <span class="block text-lg font-black text-slate-900">{{ __('Google Photos album') }}</span>
                                            <span class="mt-1 block text-sm font-bold text-violet-700">{{ __('Open shared photos') }} ↗</span>
                                        </span>
                                    </a>
                                @endif
                            </figure>
                        @endforeach
                        @if ($service->media->count() > 1)
                            <button class="absolute start-3 top-1/2 z-20 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-2xl font-black text-white shadow-lg backdrop-blur transition hover:bg-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" type="button" data-story-prev aria-label="{{ __('Previous media') }}">‹</button>
                            <button class="absolute end-3 top-1/2 z-20 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-2xl font-black text-white shadow-lg backdrop-blur transition hover:bg-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" type="button" data-story-next aria-label="{{ __('Next media') }}">›</button>
                            <span class="absolute bottom-3 start-1/2 z-10 -translate-x-1/2 rounded-full bg-slate-950/75 px-3 py-1.5 text-xs font-bold text-white" data-story-slide-counter aria-live="polite" aria-atomic="true">1 / {{ $service->media->count() }}</span>
                        @endif
                    </div>
                @elseif ($service->bannerImageUrl())
                    <img class="aspect-video w-full rounded-2xl object-cover" src="{{ $service->bannerImageUrl() }}" alt="{{ $serviceTitle }}">
                @else
                    <div class="grid aspect-video w-full place-items-center rounded-2xl bg-gradient-to-br from-violet-100 to-cyan-100 text-7xl font-black text-violet-700">{{ mb_substr($serviceTitle, 0, 1) }}</div>
                @endif
                <p class="mt-4 text-xs font-black uppercase tracking-[0.16em] text-violet-600">{{ __('Digital service') }}</p>
                <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $serviceTitle }}</h1>
                <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $service->translated('description') }}</p>
            </div>

            <aside class="h-fit rounded-2xl border border-violet-100 bg-violet-50/50 p-5">
                <p class="text-sm font-bold text-slate-500">{{ __('Service price') }}</p>
                <strong class="mt-1 block text-3xl font-black text-slate-950">
                    @if ($service->price !== null)
                        ৳{{ number_format((float) $service->price, 2) }}
                    @else
                        {{ __('Contact for pricing') }}
                    @endif
                </strong>
                <p class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-bold leading-5 text-amber-900">{{ __('Advance payment is required for digital services.') }}</p>

                <form class="mt-5 space-y-4" method="POST" action="{{ route('digital-services.cart.store', $service) }}">
                    @csrf
                    <button class="w-full rounded-xl bg-violet-700 px-5 py-3 text-sm font-black text-white transition hover:bg-violet-800" type="submit">{{ __('Add service to cart') }}</button>
                </form>
            </aside>
        </div>
    </main>
</body>
</html>
