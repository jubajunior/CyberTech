@extends('support.page')
@section('title', $settings->aboutText('title'))
@section('meta_description', $settings->aboutText('intro'))
@section('content')
    <div class="space-y-16 sm:space-y-20">
        <section class="relative isolate overflow-hidden rounded-[2rem] bg-slate-950 px-6 py-10 text-white shadow-2xl shadow-violet-950/15 sm:px-10 sm:py-14 lg:px-14 lg:py-16">
            <div class="absolute -end-24 -top-32 -z-10 size-96 rounded-full bg-violet-600/30 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-40 start-1/3 -z-10 size-96 rounded-full bg-cyan-400/15 blur-3xl" aria-hidden="true"></div>
            <div class="grid items-center gap-10 lg:grid-cols-[1.1fr_.9fr]">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-cyan-200/20 bg-white/5 px-4 py-2 text-xs font-black uppercase tracking-[0.18em] text-cyan-200">
                        <span class="size-2 rounded-full bg-cyan-300 shadow-[0_0_16px_rgba(103,232,249,.9)]" aria-hidden="true"></span>
                        {{ $settings->aboutText('eyebrow') }}
                    </p>
                    <h1 class="mt-6 text-4xl font-black leading-tight tracking-tight sm:text-5xl lg:text-6xl">{{ $settings->aboutText('title') }}</h1>
                    <p class="mt-6 max-w-xl text-base leading-8 text-slate-300 sm:text-lg">{{ $settings->aboutText('intro') }}</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a class="inline-flex items-center gap-2 rounded-xl bg-violet-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-violet-950/30 transition hover:-translate-y-0.5 hover:bg-violet-400" href="{{ route('products.index') }}">
                            {{ __('Browse products') }} <span aria-hidden="true">→</span>
                        </a>
                        <a class="inline-flex items-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10" href="{{ route('contact') }}">{{ __('Contact us') }}</a>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-md">
                    <div class="absolute -inset-5 rounded-[2rem] bg-gradient-to-br from-violet-500/30 via-cyan-400/10 to-transparent blur-2xl" aria-hidden="true"></div>
                    <div class="relative overflow-hidden rounded-[1.75rem] border border-white/10 bg-white/[0.06] p-5 shadow-2xl backdrop-blur sm:p-7">
                        <div class="flex items-center justify-between border-b border-white/10 pb-4">
                            <span class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">{{ __('Our approach') }}</span>
                            <span class="flex gap-1.5" aria-hidden="true"><i class="size-2 rounded-full bg-rose-400"></i><i class="size-2 rounded-full bg-amber-300"></i><i class="size-2 rounded-full bg-emerald-300"></i></span>
                        </div>
                        <div class="grid gap-3 pt-4">
                            @foreach ([
                                ['icon' => 'digital-service', 'field' => 'value_1_title', 'tone' => 'text-cyan-200 bg-cyan-300/10'],
                                ['icon' => 'shield', 'field' => 'value_2_title', 'tone' => 'text-violet-200 bg-violet-300/10'],
                                ['icon' => 'headset', 'field' => 'value_3_title', 'tone' => 'text-emerald-200 bg-emerald-300/10'],
                            ] as $highlight)
                                <div class="flex items-center gap-4 rounded-2xl border border-white/5 bg-slate-950/40 p-4">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-xl {{ $highlight['tone'] }}">
                                        <x-home-icon :name="$highlight['icon']" class="size-5" />
                                    </span>
                                    <span class="font-bold text-white">{{ $settings->aboutText($highlight['field']) }}</span>
                                    <span class="ms-auto text-cyan-200" aria-hidden="true">✓</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-5 flex items-center gap-3 rounded-2xl bg-gradient-to-r from-violet-500/20 to-cyan-400/10 p-4">
                            <span class="grid size-10 place-items-center rounded-full bg-white/10 text-cyan-100" aria-hidden="true">✦</span>
                            <p class="text-sm font-semibold text-slate-200">{{ $settings->aboutText('story_title') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="story" class="grid items-stretch gap-6 lg:grid-cols-[1.15fr_.85fr]">
            <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-700">{{ $settings->aboutText('eyebrow') }}</p>
                <h2 class="mt-3 text-2xl font-black leading-tight text-slate-950 sm:text-3xl">{{ $settings->aboutText('story_title') }}</h2>
                <p class="mt-5 whitespace-pre-line text-base leading-8 text-slate-600">{{ $settings->aboutText('story') }}</p>
            </article>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1">
                <article class="rounded-[1.75rem] bg-gradient-to-br from-violet-700 to-indigo-900 p-6 text-white shadow-lg shadow-violet-950/10 sm:p-8">
                    <span class="grid size-12 place-items-center rounded-2xl bg-white/15 text-violet-100"><x-home-icon name="digital-service" class="size-6" /></span>
                    <h3 class="mt-5 text-xl font-black">{{ $settings->aboutText('mission_title') }}</h3>
                    <p class="mt-3 leading-7 text-violet-100">{{ $settings->aboutText('mission') }}</p>
                </article>
                <article class="rounded-[1.75rem] border border-cyan-100 bg-gradient-to-br from-cyan-50 to-white p-6 shadow-sm sm:p-8">
                    <span class="grid size-12 place-items-center rounded-2xl bg-cyan-100 text-cyan-800"><x-home-icon name="shield" class="size-6" /></span>
                    <h3 class="mt-5 text-xl font-black text-slate-950">{{ $settings->aboutText('vision_title') }}</h3>
                    <p class="mt-3 leading-7 text-slate-600">{{ $settings->aboutText('vision') }}</p>
                </article>
            </div>
        </section>

        <section>
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-700">{{ __('The CyberTech difference') }}</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ $settings->aboutText('values_title') }}</h2>
            </div>
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['number' => '01', 'icon' => 'laptop', 'title' => 'value_1_title', 'text' => 'value_1_text', 'tone' => 'bg-violet-100 text-violet-700'],
                    ['number' => '02', 'icon' => 'digital-service', 'title' => 'value_2_title', 'text' => 'value_2_text', 'tone' => 'bg-cyan-100 text-cyan-800'],
                    ['number' => '03', 'icon' => 'headset', 'title' => 'value_3_title', 'text' => 'value_3_text', 'tone' => 'bg-emerald-100 text-emerald-700'],
                ] as $value)
                    <article class="group rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-violet-950/5">
                        <div class="flex items-center justify-between">
                            <span class="grid size-12 place-items-center rounded-2xl {{ $value['tone'] }}"><x-home-icon :name="$value['icon']" class="size-6" /></span>
                            <span class="text-sm font-black tracking-[0.16em] text-slate-300">{{ $value['number'] }}</span>
                        </div>
                        <h3 class="mt-5 text-xl font-black text-slate-950">{{ $settings->aboutText($value['title']) }}</h3>
                        <p class="mt-3 leading-7 text-slate-600">{{ $settings->aboutText($value['text']) }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="flex flex-col items-start justify-between gap-5 rounded-[1.75rem] border border-violet-100 bg-violet-50 p-6 sm:flex-row sm:items-center sm:p-8">
            <div>
                <h2 class="text-xl font-black text-slate-950">{{ __('Find the right tech for you') }}</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">{{ __('Explore our curated products or get in touch with our team.') }}</p>
            </div>
            <a class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-700" href="{{ route('products.index') }}">{{ __('Explore the store') }} <span aria-hidden="true">↗</span></a>
        </section>
    </div>
@endsection
