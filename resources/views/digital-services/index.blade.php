<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Digital services') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f8fc] font-sans text-slate-900 antialiased">
    <x-store-navigation />

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-700">{{ __('Digital services') }}</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Digital services') }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">{{ __('Explore our digital services and choose the option that fits your needs.') }}</p>
            </div>
            <a class="rounded-xl border border-violet-200 bg-white px-4 py-2.5 text-sm font-bold text-violet-700 transition hover:bg-violet-50" href="{{ route('home') }}">
                {{ __('Back to home') }}
            </a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($services as $service)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg">
                    @php($bannerImageUrl = $service->bannerImageUrl())
                    @php($serviceTitle = $service->translated('title'))
                    @if ($service->media->isNotEmpty())
                        <a class="relative block aspect-video overflow-hidden bg-violet-50" href="{{ route('digital-services.show', $service) }}" aria-label="{{ __('View service') }}: {{ $serviceTitle }}">
                            @php($media = $service->media->first())
                            @if ($media->youtubeThumbnailUrl())
                                <img class="size-full object-cover transition duration-500 group-hover:scale-105" src="{{ $media->youtubeThumbnailUrl() }}" alt="{{ $serviceTitle }}" loading="lazy">
                            @elseif ($media->imageUrl())
                                <img class="size-full object-cover transition duration-500 group-hover:scale-105" src="{{ $media->imageUrl() }}" alt="{{ $serviceTitle }}" loading="lazy">
                            @else
                                <div class="grid size-full place-items-center bg-gradient-to-br from-violet-100 to-cyan-100 text-5xl font-black text-violet-700">{{ mb_substr($serviceTitle, 0, 1) }}</div>
                            @endif
                            <span class="absolute start-3 top-3 rounded-full border border-white/70 bg-violet-700 px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.12em] text-white shadow-md">{{ __('Digital service') }}</span>
                        </a>
                    @elseif ($bannerImageUrl)
                        <a class="relative block aspect-video overflow-hidden bg-violet-50" href="{{ route('digital-services.show', $service) }}" aria-label="{{ __('View service') }}: {{ $serviceTitle }}">
                            <img class="size-full object-cover transition duration-500 group-hover:scale-105" src="{{ $bannerImageUrl }}" alt="{{ $serviceTitle }}" loading="lazy">
                            <span class="absolute start-3 top-3 rounded-full border border-white/70 bg-violet-700 px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.12em] text-white shadow-md">{{ __('Digital service') }}</span>
                        </a>
                    @else
                        <a class="relative grid aspect-video place-items-center overflow-hidden bg-[linear-gradient(135deg,#ede9fe,#ffffff,#cffafe)]" href="{{ route('digital-services.show', $service) }}" aria-label="{{ __('View service') }}: {{ $serviceTitle }}">
                            <span class="absolute start-3 top-3 rounded-full border border-white/70 bg-violet-700 px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.12em] text-white shadow-md">{{ __('Digital service') }}</span>
                            <span class="grid size-16 place-items-center rounded-2xl border border-white/80 bg-white/80 text-2xl font-black text-violet-700 shadow-lg">{{ mb_substr($serviceTitle, 0, 1) }}</span>
                        </a>
                    @endif

                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-lg font-black text-slate-950">
                            <a class="transition hover:text-violet-700" href="{{ route('digital-services.show', $service) }}">{{ $serviceTitle }}</a>
                        </h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">{{ $service->translated('description') }}</p>
                        <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
                            <strong class="text-sm text-slate-950">
                                @if ($service->price !== null)
                                    ৳{{ number_format((float) $service->price, 0) }}
                                @else
                                    {{ __('Contact for pricing') }}
                                @endif
                            </strong>
                            <a class="shrink-0 rounded-xl bg-violet-700 px-3 py-2 text-xs font-bold text-white transition hover:bg-violet-800" href="{{ route('digital-services.show', $service) }}">{{ __('View service') }}</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-violet-200 bg-white p-10 text-center">
                    <p class="font-black text-slate-700">{{ __('No digital services are available right now.') }}</p>
                    <a class="mt-4 inline-flex rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" href="{{ route('contact') }}">{{ __('Contact us') }}</a>
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>
