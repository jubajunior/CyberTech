<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ Str::limit(strip_tags($story->body), 160) }}">
    <title>{{ $story->title }} · {{ __('News') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="bg-gradient-to-b from-violet-50/70 via-slate-50 to-slate-50 px-4 py-8 sm:px-6 sm:py-12">
        <div class="mx-auto max-w-6xl">
            <a class="reveal inline-flex min-h-11 items-center gap-2 rounded-xl border border-violet-100 bg-white px-4 py-2 text-sm font-bold text-violet-800 shadow-sm transition duration-200 hover:-translate-x-1 hover:border-violet-300 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet-700 motion-reduce:transition-none motion-reduce:hover:transform-none" href="{{ route('customer-stories.index') }}"><span aria-hidden="true">←</span> {{ __('All news') }}</a>

            <article class="reveal mt-5 overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl shadow-violet-950/5">
                <header class="hero-mesh relative isolate overflow-hidden bg-slate-950 px-5 py-8 text-white sm:px-9 sm:py-10">
                    <div class="hero-ambient hero-ambient-one" aria-hidden="true"></div>
                    <div class="relative">
                        <p class="inline-flex items-center gap-2 rounded-full border border-cyan-200/20 bg-white/5 px-3 py-1.5 text-xs font-black uppercase tracking-[0.16em] text-cyan-200 backdrop-blur">
                            <span class="size-1.5 rounded-full bg-cyan-300" aria-hidden="true"></span>
                            {{ $story->product_name ?: __('News update') }}
                        </p>
                        <h1 class="mt-4 max-w-4xl text-3xl font-black tracking-tight sm:text-4xl lg:text-5xl">{{ $story->title }}</h1>
                        <p class="mt-4 text-sm text-slate-300">
                            <time datetime="{{ $story->created_at->toDateString() }}">{{ $story->created_at->format('M d, Y') }}</time>
                        </p>
                    </div>
                </header>

                <div class="p-5 sm:p-9">
                    @if ($story->media->count() > 1)
                        <p class="mb-3 flex items-center gap-2 text-xs font-semibold text-slate-500">
                            <span class="grid size-7 place-items-center rounded-lg bg-violet-50 text-violet-700" aria-hidden="true">↔</span>
                            {{ __('Use the arrows or swipe to browse :count items.', ['count' => $story->media->count()]) }}
                        </p>
                    @endif
                    <div class="relative touch-pan-y rounded-2xl" data-story-carousel role="region" aria-roledescription="{{ __('carousel') }}" aria-label="{{ __('Media for :title', ['title' => $story->title]) }}" tabindex="0">
                    @forelse ($story->media as $media)
                        <figure class="overflow-hidden rounded-2xl border border-slate-100 bg-slate-50 shadow-sm @if (! $loop->first) hidden @endif" data-story-slide @if (! $loop->first) hidden @endif role="group" aria-roledescription="{{ __('slide') }}" aria-label="{{ __('Slide :current of :total', ['current' => $loop->iteration, 'total' => $story->media->count()]) }}">
                            @if ($media->youtubeEmbedUrl())
                                <iframe class="aspect-video w-full bg-slate-950" src="{{ $media->youtubeEmbedUrl() }}" title="{{ $story->title }} · YouTube" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            @elseif ($media->isGooglePhotosImage())
                                <img class="max-h-[70vh] w-full object-contain" src="{{ $media->media_url }}" alt="{{ $media->alt_text ?: $story->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            @elseif ($media->isGooglePhotosLink())
                                <a class="grid min-h-64 place-items-center gap-3 bg-gradient-to-br from-amber-50 via-white to-violet-50 p-8 text-center transition hover:from-amber-100 hover:to-violet-100" href="{{ $media->media_url }}" target="_blank" rel="noopener noreferrer">
                                    <span class="grid size-16 place-items-center rounded-2xl bg-white text-3xl text-violet-700 shadow-sm" aria-hidden="true">▧</span>
                                    <span>
                                        <span class="block text-lg font-black text-slate-900">{{ __('Google Photos album') }}</span>
                                        <span class="mt-1 block text-sm font-bold text-violet-700">{{ __('Open shared photos') }} ↗</span>
                                    </span>
                                </a>
                            @elseif ($media->media_type === 'video' && $media->file_path)
                                <video class="max-h-[70vh] w-full bg-slate-950 object-contain" controls playsinline preload="metadata">
                                    <source src="{{ asset('storage/'.$media->file_path) }}">
                                    {{ __('Your browser does not support video playback.') }}
                                </video>
                            @elseif ($media->file_path)
                                <img class="max-h-[70vh] w-full object-contain" src="{{ asset('storage/'.$media->file_path) }}" alt="{{ $media->alt_text ?: $story->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            @endif
                            @if ($media->alt_text)
                                <figcaption class="px-4 py-2 text-xs text-slate-500">{{ $media->alt_text }}</figcaption>
                            @endif
                        </figure>
                    @empty
                        <div class="grid min-h-64 place-items-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center" data-story-slide>
                            <p class="text-sm font-semibold text-slate-500">{{ __('No shared photos or videos have been added to this demo story yet.') }}</p>
                        </div>
                    @endforelse
                    @if ($story->media->count() > 1)
                        <button class="absolute start-3 top-1/2 z-20 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-2xl font-black text-white shadow-lg backdrop-blur transition duration-200 hover:scale-105 hover:bg-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700 motion-reduce:transition-none motion-reduce:hover:transform-none" type="button" data-story-prev aria-label="{{ __('Previous media') }}">‹</button>
                        <button class="absolute end-3 top-1/2 z-20 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-2xl font-black text-white shadow-lg backdrop-blur transition duration-200 hover:scale-105 hover:bg-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700 motion-reduce:transition-none motion-reduce:hover:transform-none" type="button" data-story-next aria-label="{{ __('Next media') }}">›</button>
                        <span class="absolute bottom-4 start-1/2 z-10 -translate-x-1/2 rounded-full bg-slate-950/75 px-3 py-1.5 text-xs font-bold text-white" data-story-slide-counter aria-live="polite" aria-atomic="true">1 / {{ $story->media->count() }}</span>
                    @endif
                    </div>

                    <section class="mx-auto mt-8 max-w-3xl border-t border-slate-100 pt-7 sm:mt-10 sm:pt-9">
                        <p class="text-xs font-black uppercase tracking-[0.16em] text-violet-600">{{ __('The story') }}</p>
                        <div class="mt-3 whitespace-pre-line text-base leading-8 text-slate-700 sm:text-lg">{{ $story->body }}</div>
                        <div class="mt-7 flex flex-wrap gap-3">
                            @if ($story->product_url)
                                <a class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700 motion-reduce:transition-none motion-reduce:hover:transform-none" href="{{ $story->product_url }}" target="_blank" rel="noopener noreferrer">{{ __('View product') }} <span aria-hidden="true">↗</span></a>
                            @endif
                            <a class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-violet-700 px-5 py-3 text-sm font-black text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-violet-800 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet-700 motion-reduce:transition-none motion-reduce:hover:transform-none" href="{{ route('products.index') }}">{{ __('Explore products') }} <span aria-hidden="true">→</span></a>
                        </div>
                    </section>
                </div>
            </article>
        </div>
    </main>
    <x-flash-toast />
</body>
</html>
