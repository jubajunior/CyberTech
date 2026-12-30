<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('Product updates and customer news from CyberTech.') }}">
    <title>{{ __('News') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="pb-32 md:pb-0">
        <header class="hero-mesh relative isolate overflow-hidden bg-slate-950 px-4 py-14 text-white sm:px-6 sm:py-20 lg:px-8">
            <div class="hero-ambient hero-ambient-one" aria-hidden="true"></div>
            <div class="hero-ambient hero-ambient-two" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-10 lg:grid-cols-[1.2fr_0.8fr] lg:gap-16">
                <div class="reveal">
                    <p class="inline-flex items-center gap-2 rounded-full border border-cyan-200/20 bg-white/5 px-4 py-2 text-xs font-black uppercase tracking-[0.16em] text-cyan-100 backdrop-blur">
                        <span class="size-2 rounded-full bg-cyan-300 motion-safe:animate-pulse" aria-hidden="true"></span>
                        {{ __('The CyberTech community') }}
                    </p>
                    <h1 class="mt-5 max-w-3xl text-4xl font-black tracking-tight sm:text-5xl lg:text-6xl">{{ __('News from our community') }}</h1>
                    <p class="mt-5 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">{{ __('Real customer moments, product updates, and ideas worth sharing, all in one place.') }}</p>
                    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center">
                        <a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-black text-violet-800 shadow-lg shadow-black/20 transition duration-300 hover:-translate-y-0.5 hover:bg-cyan-50 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white motion-reduce:transition-none motion-reduce:hover:transform-none" href="#news-grid">
                            {{ __('Explore the news') }}
                            <span aria-hidden="true">↓</span>
                        </a>
                        <p class="max-w-sm text-xs leading-5 text-slate-400">{{ __('Swipe through post media or select a title to read the full story.') }}</p>
                    </div>
                </div>

                <aside class="reveal rounded-3xl border border-white/10 bg-white/[0.06] p-5 shadow-2xl shadow-violet-950/30 backdrop-blur-xl sm:p-7" aria-label="{{ __('News overview') }}">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-cyan-200">{{ __('Fresh from CyberTech') }}</p>
                    <p class="mt-3 text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('Stories worth sharing') }}</p>
                    <p class="mt-3 text-sm leading-6 text-slate-300">{{ __('Discover how customers use their products and what is new across CyberTech.') }}</p>
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                            <p class="text-2xl font-black text-white">{{ $stories->total() }}</p>
                            <p class="mt-1 text-xs font-bold leading-5 text-slate-400">{{ __('Published posts') }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                            <p class="text-2xl font-black text-white">↔</p>
                            <p class="mt-1 text-xs font-bold leading-5 text-slate-400">{{ __('Swipe-friendly media') }}</p>
                        </div>
                    </div>
                </aside>
            </div>
        </header>

        <section id="news-grid" class="mx-auto max-w-7xl scroll-mt-8 px-4 py-10 sm:px-6 sm:py-14 lg:px-8" aria-label="{{ __('News posts') }}">
            @if ($stories->isNotEmpty())
                <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-700">{{ __('The latest') }}</p>
                        <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">{{ __('Customer moments & updates') }}</h2>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full border border-violet-100 bg-white px-4 py-2 text-sm font-bold text-slate-600 shadow-sm">
                        <span class="size-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        {{ __(':count posts', ['count' => $stories->total()]) }}
                    </span>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($stories as $story)
                        <article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-500 hover:-translate-y-1 hover:border-violet-200 hover:shadow-2xl hover:shadow-violet-950/10 motion-reduce:transition-none motion-reduce:hover:transform-none">
                            <div class="relative aspect-video touch-pan-y overflow-hidden bg-gradient-to-br from-violet-100 via-white to-cyan-100" data-story-carousel role="region" aria-roledescription="{{ __('carousel') }}" aria-label="{{ __('Media for :title', ['title' => $story->title]) }}" tabindex="0">
                                @forelse ($story->media as $media)
                                    <a class="absolute inset-0 @if ($loop->first) block @else hidden @endif" data-story-slide @if (! $loop->first) hidden @endif role="group" aria-roledescription="{{ __('slide') }}" aria-label="{{ __('Slide :current of :total', ['current' => $loop->iteration, 'total' => $story->media->count()]) }}" href="{{ route('customer-stories.show', $story) }}">
                                        @if ($media->youtubeThumbnailUrl())
                                            <img class="size-full object-cover transition duration-700 group-hover:scale-[1.04] motion-reduce:transition-none" src="{{ $media->youtubeThumbnailUrl() }}" alt="{{ $story->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                        @elseif ($media->isGooglePhotosImage())
                                            <img class="size-full object-cover transition duration-700 group-hover:scale-[1.04] motion-reduce:transition-none" src="{{ $media->media_url }}" alt="{{ $media->alt_text ?: $story->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                        @elseif ($media->isGooglePhotosLink())
                                            <span class="grid size-full place-items-center bg-gradient-to-br from-amber-100 to-violet-100 text-center text-xs font-black text-violet-900">{{ __('Google Photos link') }}</span>
                                        @elseif ($media->media_type === 'video' && $media->file_path)
                                            <video class="size-full object-cover transition duration-700 group-hover:scale-[1.04] motion-reduce:transition-none" src="{{ asset('storage/'.$media->file_path) }}" muted preload="none"></video>
                                        @elseif ($media->file_path)
                                            <img class="size-full object-cover transition duration-700 group-hover:scale-[1.04] motion-reduce:transition-none" src="{{ asset('storage/'.$media->file_path) }}" alt="{{ $media->alt_text ?: $story->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                        @else
                                            <span class="grid size-full place-items-center bg-slate-100 text-center text-xs font-black text-slate-500">{{ __('Media link') }}</span>
                                        @endif
                                    </a>
                                @empty
                                    <a class="absolute inset-0 grid place-items-center text-5xl font-black text-violet-700" data-story-slide href="{{ route('customer-stories.show', $story) }}">{{ mb_substr($story->title, 0, 1) }}</a>
                                @endforelse
                                @if ($story->media->count() > 1)
                                    <button class="absolute start-3 top-1/2 z-20 grid size-10 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-xl font-black text-white shadow-lg backdrop-blur transition duration-200 hover:scale-105 hover:bg-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none motion-reduce:hover:transform-none" type="button" data-story-prev aria-label="{{ __('Previous media') }}">‹</button>
                                    <button class="absolute end-3 top-1/2 z-20 grid size-10 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-xl font-black text-white shadow-lg backdrop-blur transition duration-200 hover:scale-105 hover:bg-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none motion-reduce:hover:transform-none" type="button" data-story-next aria-label="{{ __('Next media') }}">›</button>
                                    <span class="absolute bottom-3 start-3 z-10 rounded-full border border-white/30 bg-slate-950/70 px-3 py-1.5 text-xs font-bold text-white backdrop-blur" data-story-slide-counter aria-live="polite" aria-atomic="true">1 / {{ $story->media->count() }}</span>
                                @endif
                                @if ($story->media->isNotEmpty())
                                    <span class="absolute bottom-3 end-3 z-10 rounded-full border border-white/30 bg-slate-950/75 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">{{ __(':count photos/videos', ['count' => $story->media->count()]) }}</span>
                                @endif
                                <span class="absolute start-3 top-3 z-10 rounded-full border border-white/60 bg-white/95 px-3 py-1.5 text-[10px] font-black uppercase tracking-wide text-violet-800 shadow-sm">{{ __('News update') }}</span>
                            </div>
                            <div class="p-5 sm:p-6">
                                <a class="group/title flex min-h-12 items-center justify-between gap-4 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet-700" href="{{ route('customer-stories.show', $story) }}">
                                    <h2 class="line-clamp-2 text-lg font-black leading-snug text-slate-950 transition-colors group-hover/title:text-violet-700">{{ $story->title }}</h2>
                                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-violet-50 text-lg font-black text-violet-700 transition duration-300 group-hover/title:translate-x-1 group-hover/title:bg-violet-700 group-hover/title:text-white motion-reduce:transition-none motion-reduce:group-hover/title:transform-none" aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-8">{{ $stories->links('customer-stories.pagination') }}</div>
            @else
                <div class="reveal rounded-3xl border border-dashed border-violet-200 bg-white px-6 py-16 text-center shadow-sm">
                    <span class="mx-auto grid size-16 place-items-center rounded-2xl bg-gradient-to-br from-violet-100 to-cyan-100 text-2xl text-violet-700" aria-hidden="true">▣</span>
                    <h2 class="mt-4 text-xl font-black text-slate-950">{{ __('News is coming soon') }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Check back soon for product updates and customer news.') }}</p>
                </div>
            @endif
        </section>
    </main>
    <x-flash-toast />
</body>
</html>
