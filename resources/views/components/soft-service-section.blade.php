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
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-700">{{ __('Digital services') }}</p>
                    <h2 @class([
                        'font-black text-slate-950',
                        'mt-1 text-xl' => $mobile,
                        'mt-2 text-3xl tracking-tight sm:text-4xl' => ! $mobile,
                    ])>{{ __('Soft services') }}</h2>
                    <p @class([
                        'hidden' => $mobile,
                        'mt-3 max-w-2xl text-sm leading-6 text-slate-500' => ! $mobile,
                    ])>{{ __('Explore our sample services and contact us for details.') }}</p>
                </div>
                @if ($mobile)
                    <a class="shrink-0 text-xs font-bold text-violet-700" href="{{ route('contact') }}">{{ __('Contact us') }} →</a>
                @endif
            </div>

            <div @class([
                'mt-4 grid grid-cols-2 gap-3' => $mobile,
                'mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4' => ! $mobile,
            ])>
                @foreach ($services as $service)
                    <article @class([
                        'overflow-hidden rounded-[1.6rem] border border-violet-200 bg-white shadow-[0_12px_30px_-24px_rgba(76,29,149,.55)]' => $mobile,
                        'flex flex-col rounded-2xl border border-slate-200 bg-slate-50 p-4 transition hover:-translate-y-1 hover:border-violet-200 hover:bg-white hover:shadow-lg' => ! $mobile,
                    ]) data-soft-service-card>
                        <div @class(['p-3' => $mobile, 'flex flex-1 flex-col' => ! $mobile])>
                            <div class="flex items-start justify-between gap-2">
                                <span @class([
                                    'grid shrink-0 place-items-center rounded-xl bg-violet-50 font-black text-violet-700',
                                    'size-10 text-base' => $mobile,
                                    'size-11 text-lg' => ! $mobile,
                                ])>
                                    {{ mb_substr($service->title, 0, 1) }}
                                </span>
                                <span class="rounded-full bg-amber-50 px-2 py-1 text-[9px] font-bold text-amber-700">{{ __('Demo service') }}</span>
                            </div>
                            <h3 @class([
                                'font-black',
                                'mt-3 line-clamp-2 min-h-10 text-sm text-slate-900' => $mobile,
                                'mt-4 text-base text-slate-950' => ! $mobile,
                            ])>{{ $service->title }}</h3>
                            <p @class([
                                'flex-1 text-slate-600',
                                'mt-1 line-clamp-3 min-h-[3.75rem] text-xs leading-5' => $mobile,
                                'mt-2 text-sm leading-6' => ! $mobile,
                            ])>{{ $service->description }}</p>
                            <div @class([
                                'mt-3 flex items-center justify-between gap-2 border-t border-violet-100 pt-3' => $mobile,
                                'mt-5 flex items-center justify-between gap-3 border-t border-slate-200 pt-4' => ! $mobile,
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
                                    <a class="grid size-9 shrink-0 place-items-center rounded-xl bg-violet-700 text-lg text-white" href="{{ route('contact') }}" aria-label="{{ __('Contact us') }}: {{ $service->title }}">↗</a>
                                @else
                                    <a class="shrink-0 rounded-xl bg-violet-700 px-3 py-2 text-xs font-bold text-white transition hover:bg-violet-800" href="{{ route('contact') }}">{{ __('Contact us') }}</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
