@props(['mobile' => false])

@php
    $partners = [
        ['name' => 'Northstar Labs', 'mark' => 'N', 'tone' => 'bg-violet-700', 'category' => 'Technology'],
        ['name' => 'Apex Digital', 'mark' => 'A', 'tone' => 'bg-indigo-600', 'category' => 'Digital'],
        ['name' => 'Nova Commerce', 'mark' => 'N', 'tone' => 'bg-fuchsia-600', 'category' => 'Commerce'],
        ['name' => 'Vertex Solutions', 'mark' => 'V', 'tone' => 'bg-blue-600', 'category' => 'Solutions'],
        ['name' => 'BrightPath', 'mark' => 'B', 'tone' => 'bg-amber-500', 'category' => 'Education'],
        ['name' => 'Skyline Tech', 'mark' => 'S', 'tone' => 'bg-cyan-600', 'category' => 'Cloud'],
        ['name' => 'GreenLeaf', 'mark' => 'G', 'tone' => 'bg-emerald-600', 'category' => 'Sustainability'],
        ['name' => 'Orbit Systems', 'mark' => 'O', 'tone' => 'bg-rose-600', 'category' => 'Systems'],
        ['name' => 'Quantum Works', 'mark' => 'Q', 'tone' => 'bg-slate-800', 'category' => 'Innovation'],
        ['name' => 'Pulse Studio', 'mark' => 'P', 'tone' => 'bg-orange-600', 'category' => 'Creative'],
    ];
@endphp

<section @class([
    'mx-auto max-w-7xl',
    'px-4 pb-8 pt-7 md:hidden' => $mobile,
    'px-4 py-14 sm:px-6 lg:px-8 lg:py-20' => ! $mobile,
])>
    <div @class([
        'collaboration-showcase relative overflow-hidden border border-violet-300/60 shadow-[0_26px_80px_-40px_rgba(76,29,149,.75)]',
        'rounded-[2rem] p-5' => $mobile,
        'rounded-[2.5rem] p-7 sm:p-10' => ! $mobile,
    ]) data-collaboration-showcase>
        <div class="collaboration-glow collaboration-glow-one" aria-hidden="true"></div>
        <div class="collaboration-glow collaboration-glow-two" aria-hidden="true"></div>

        <div class="relative z-10">
            <div @class([
                'flex items-center gap-5',
                'flex-col text-center' => $mobile,
                'sm:items-end sm:justify-between sm:gap-8' => ! $mobile,
            ])>
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-violet-100 backdrop-blur">
                        <span class="size-1.5 animate-pulse rounded-full bg-cyan-300"></span>
                        {{ __('Collaboration') }}
                    </div>
                    <h2 @class([
                        'mt-4 font-black tracking-tight text-white',
                        'text-2xl' => $mobile,
                        'text-3xl sm:text-4xl' => ! $mobile,
                    ])>{{ __('Trusted partners & collaborators') }}</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-violet-100/80">{{ __('We collaborate with innovative companies to create better experiences.') }}</p>
                </div>

            </div>

            <div class="collaboration-marquee mt-7" data-partner-marquee>
                <div class="collaboration-marquee-track" data-partner-marquee-track>
                    <div class="collaboration-marquee-group">
                        @foreach ($partners as $partner)
                            <button @class([
                                'collaboration-logo-card group flex shrink-0 items-center rounded-2xl border border-white/15 bg-white/10 text-white backdrop-blur transition',
                                'gap-3 px-3 py-3' => $mobile,
                                'gap-4 px-5 py-4' => ! $mobile,
                            ]) type="button" data-partner-card data-partner-name="{{ $partner['name'] }}" data-partner-mark="{{ $partner['mark'] }}" data-partner-category="{{ $partner['category'] }}" data-partner-tone="{{ $partner['tone'] }}">
                                <span @class([
                                    'grid shrink-0 place-items-center rounded-xl text-sm font-black text-white shadow-lg',
                                    $partner['tone'],
                                    'size-10' => $mobile,
                                    'size-12' => ! $mobile,
                                ])>{{ $partner['mark'] }}</span>
                                <span class="min-w-0">
                                    <span @class([
                                        'block whitespace-nowrap font-black',
                                        'text-xs' => $mobile,
                                        'text-sm' => ! $mobile,
                                    ])>{{ $partner['name'] }}</span>
                                    <span class="mt-1 block text-[10px] font-semibold text-violet-200/70">{{ __('Demo partner') }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                    <div class="collaboration-marquee-group" aria-hidden="true">
                        @foreach ($partners as $partner)
                            <button @class([
                                'collaboration-logo-card flex shrink-0 items-center rounded-2xl border border-white/15 bg-white/10 text-white backdrop-blur',
                                'gap-3 px-3 py-3' => $mobile,
                                'gap-4 px-5 py-4' => ! $mobile,
                            ]) type="button" tabindex="-1" aria-hidden="true" data-partner-card data-partner-name="{{ $partner['name'] }}" data-partner-mark="{{ $partner['mark'] }}" data-partner-category="{{ $partner['category'] }}" data-partner-tone="{{ $partner['tone'] }}">
                                <span @class([
                                    'grid shrink-0 place-items-center rounded-xl text-sm font-black text-white shadow-lg',
                                    $partner['tone'],
                                    'size-10' => $mobile,
                                    'size-12' => ! $mobile,
                                ])>{{ $partner['mark'] }}</span>
                                <span class="min-w-0">
                                    <span @class([
                                        'block whitespace-nowrap font-black',
                                        'text-xs' => $mobile,
                                        'text-sm' => ! $mobile,
                                    ])>{{ $partner['name'] }}</span>
                                    <span class="mt-1 block text-[10px] font-semibold text-violet-200/70">{{ __('Demo partner') }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
