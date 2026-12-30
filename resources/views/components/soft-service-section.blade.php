@props(['services', 'mobile' => false])

@if ($services->isNotEmpty())
    <section @class([
        'mx-auto max-w-7xl',
        'px-4 pb-8 pt-7 md:hidden' => $mobile,
        'px-4 py-14 sm:px-6 lg:px-8 lg:py-20' => ! $mobile,
    ]) id="{{ $mobile ? 'mobile-soft-services' : 'soft-services' }}">
        <div data-soft-service-section>
            <div @class([
                'flex items-end justify-between gap-3' => $mobile,
                'flex items-center gap-5 sm:items-end sm:justify-between sm:gap-8' => ! $mobile,
            ])>
                <div>
                    <h2 @class([
                        'font-black text-slate-950',
                        'mt-1 text-xl' => $mobile,
                        'tracking-tight sm:text-4xl' => ! $mobile,
                    ])>{{ __('Digital services') }}</h2>
                </div>
                @if ($mobile)
                    <a class="shrink-0 text-xs font-bold text-violet-700" href="{{ route('digital-services.index') }}">{{ __('View all') }} →</a>
                @else
                    <a class="shrink-0 rounded-xl border border-violet-200 bg-white px-4 py-2.5 text-sm font-bold text-violet-700 transition hover:border-violet-300 hover:bg-violet-50" href="{{ route('digital-services.index') }}">{{ __('View all services') }} →</a>
                @endif
            </div>

            <div @class([
                'mt-4 grid grid-cols-2 gap-3' => $mobile,
                'mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4' => ! $mobile,
            ])>
                @foreach ($services as $service)
                    <article @class([
                        'group overflow-hidden rounded-[1.6rem] border border-violet-200 bg-white shadow-[0_12px_30px_-24px_rgba(76,29,149,.55)]' => $mobile,
                        'group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 transition hover:-translate-y-1 hover:border-violet-200 hover:bg-white hover:shadow-lg' => ! $mobile,
                    ]) data-soft-service-card>
                        @php($bannerImageUrl = $service->bannerImageUrl())
                        @php($serviceTitle = $service->translated('title'))
                        @if ($service->media->isNotEmpty())
                            <div class="relative aspect-video touch-pan-y overflow-hidden bg-gradient-to-br from-violet-100 via-white to-cyan-100" data-story-carousel role="region" aria-roledescription="{{ __('carousel') }}" aria-label="{{ __('Media for :title', ['title' => $serviceTitle]) }}" tabindex="0">
                                <span class="absolute start-3 top-3 z-30 rounded-full border border-white/70 bg-violet-700 px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.12em] text-white shadow-md backdrop-blur">{{ __('Digital service') }}</span>
                                @foreach ($service->media as $media)
                                    <a class="absolute inset-0 @if ($loop->first) block @else hidden @endif" data-story-slide @if (! $loop->first) hidden @endif role="group" aria-roledescription="{{ __('slide') }}" aria-label="{{ __('Slide :current of :total', ['current' => $loop->iteration, 'total' => $service->media->count()]) }}" href="{{ route('digital-services.show', $service) }}">
                                        @if ($media->youtubeThumbnailUrl())
                                            <img class="size-full object-cover transition duration-700 group-hover:scale-[1.04] motion-reduce:transition-none" src="{{ $media->youtubeThumbnailUrl() }}" alt="{{ $serviceTitle }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                        @elseif ($media->imageUrl())
                                            <img class="size-full object-cover transition duration-700 group-hover:scale-[1.04] motion-reduce:transition-none" src="{{ $media->imageUrl() }}" alt="{{ $serviceTitle }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                        @else
                                            <span class="grid size-full place-items-center bg-gradient-to-br from-amber-100 to-violet-100 text-center text-xs font-black text-violet-900">{{ __('Google Photos link') }}</span>
                                        @endif
                                    </a>
                                @endforeach
                                @if ($service->media->count() > 1)
                                    <button class="absolute start-2 top-1/2 z-20 grid size-8 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-lg font-black text-white shadow-lg backdrop-blur" type="button" data-story-prev aria-label="{{ __('Previous media') }}">‹</button>
                                    <button class="absolute end-2 top-1/2 z-20 grid size-8 -translate-y-1/2 place-items-center rounded-full border border-white/40 bg-slate-950/80 text-lg font-black text-white shadow-lg backdrop-blur" type="button" data-story-next aria-label="{{ __('Next media') }}">›</button>
                                    <span class="absolute bottom-2 start-2 z-10 rounded-full border border-white/30 bg-slate-950/70 px-2 py-1 text-[10px] font-bold text-white backdrop-blur" data-story-slide-counter aria-live="polite" aria-atomic="true">1 / {{ $service->media->count() }}</span>
                                @endif
                            </div>
                        @elseif ($bannerImageUrl)
                            <a class="relative block aspect-video overflow-hidden bg-violet-50" href="{{ route('digital-services.show', $service) }}" aria-label="{{ __('View service') }}: {{ $serviceTitle }}">
                                <img class="size-full object-cover transition duration-300 hover:scale-105" src="{{ $bannerImageUrl }}" alt="{{ $serviceTitle }}" loading="lazy">
                                <span class="absolute start-3 top-3 rounded-full border border-white/70 bg-violet-700 px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.12em] text-white shadow-md backdrop-blur">{{ __('Digital service') }}</span>
                            </a>
                        @else
                            <a class="relative grid aspect-video place-items-center overflow-hidden bg-[linear-gradient(135deg,#ede9fe,#ffffff,#cffafe)]" href="{{ route('digital-services.show', $service) }}" aria-label="{{ __('View service') }}: {{ $serviceTitle }}">
                                <div class="absolute -end-8 -top-10 size-28 rounded-full bg-violet-300/35"></div>
                                <div class="absolute -bottom-12 -start-8 size-32 rounded-full bg-cyan-300/35"></div>
                                <span class="absolute start-3 top-3 rounded-full border border-white/70 bg-violet-700 px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.12em] text-white shadow-md backdrop-blur">{{ __('Digital service') }}</span>
                                <span class="relative grid size-16 place-items-center rounded-2xl border border-white/80 bg-white/80 text-2xl font-black text-violet-700 shadow-lg backdrop-blur">{{ mb_substr($serviceTitle, 0, 1) }}</span>
                            </a>
                        @endif
                        <div @class(['p-3' => $mobile, 'flex flex-1 flex-col p-4' => ! $mobile])>
                            <h3 @class([
                                'font-black',
                                'line-clamp-2 min-h-10 text-sm text-slate-900' => $mobile,
                                'text-base text-slate-950' => ! $mobile,
                            ])>{{ $serviceTitle }}</h3>
                            <div @class([
                                'mt-3 flex items-center justify-between gap-2 border-t border-violet-100 pt-3' => $mobile,
                                'mt-auto flex items-center justify-between gap-3 border-t border-slate-200 pt-4' => ! $mobile,
                            ])>
                                <strong @class([
                                    'min-w-0 font-black text-slate-950',
                                    'text-xs' => $mobile,
                                    'text-sm' => ! $mobile,
                                ])>
                                    @if ($service->price !== null)
                                        ৳{{ number_format((float) $service->price, 0) }}
                                    @else
                                        {{ __('Contact for pricing') }}
                                    @endif
                                </strong>
                                @if ($mobile)
                                    <a class="grid size-9 shrink-0 place-items-center rounded-xl bg-violet-700 text-lg text-white" href="{{ route('digital-services.show', $service) }}" aria-label="{{ __('View') }}: {{ $serviceTitle }}">↗</a>
                                @else
                                    <a class="shrink-0 rounded-xl bg-violet-700 px-3 py-2 text-xs font-bold text-white transition hover:bg-violet-800" href="{{ route('digital-services.show', $service) }}">{{ __('View service') }}</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
