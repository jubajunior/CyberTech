@extends('support.page')
@section('title', __('FAQ'))
@section('meta_description', __('Frequently asked questions about CyberTech orders, delivery and returns.'))
@section('page_title', __('Frequently asked questions'))
@section('content')
    <div class="faq-hero relative isolate overflow-hidden rounded-[2rem] p-6 text-white shadow-2xl shadow-violet-900/20 sm:p-9">
        <div class="faq-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
        <div class="faq-orb faq-orb-one" aria-hidden="true"></div>
        <div class="faq-orb faq-orb-two" aria-hidden="true"></div>
        <div class="faq-orb faq-orb-three" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-3xl text-center">
            <div class="faq-kicker mx-auto inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.18em] text-violet-100 backdrop-blur">
                <span class="size-2 rounded-full bg-cyan-300 shadow-[0_0_16px_rgba(103,232,249,.9)]"></span>
                {{ __('CyberTech help center') }}
            </div>
            <h1 class="mt-5 text-3xl font-black leading-tight sm:text-5xl">{{ __('How can we help?') }}</h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-violet-100 sm:text-base">{{ __('Find quick answers about orders, payment, delivery and customer support.') }}</p>
            <div class="mt-7 flex items-center rounded-2xl border border-white/30 bg-white p-2 shadow-[0_20px_60px_-20px_rgba(15,23,42,.55)]">
                <label class="flex min-w-0 flex-1 items-center gap-3 px-3">
                    <svg class="size-5 shrink-0 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/>
                    </svg>
                    <span class="sr-only">{{ __('Search frequently asked questions') }}</span>
                    <input class="min-w-0 flex-1 bg-transparent py-2 text-sm text-slate-950 outline-none placeholder:text-slate-400" type="search" placeholder="{{ __('Search questions') }}" data-faq-search>
                </label>
                <button class="hidden size-10 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-violet-700" type="button" aria-label="{{ __('Clear search') }}" data-faq-clear>
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="mt-10 flex items-end justify-between gap-4 px-1">
        <div>
            <h2 class="text-2xl font-black text-slate-950">{{ __('Frequently asked questions') }}</h2>
        </div>
    </div>

    <div class="mt-6 grid gap-4" data-faq-list>
        @forelse ($faqs as $faq)
            <details class="faq-item group reveal rounded-2xl border border-slate-200/90 bg-white shadow-[0_10px_35px_-24px_rgba(15,23,42,.35)]" style="--reveal-delay: {{ min($loop->index * 70, 420) }}ms" data-faq-item data-faq-question="{{ strtolower(__($faq->question)) }}" data-faq-answer="{{ strtolower(__($faq->answer)) }}">
                <summary class="flex cursor-pointer list-none items-center gap-4 px-5 py-5 font-black text-slate-950 marker:hidden sm:px-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-fuchsia-50 text-violet-700 transition duration-300 group-open:rotate-3 group-open:border-violet-600 group-open:bg-violet-700 group-open:text-white group-open:shadow-lg group-open:shadow-violet-500/20">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 0 1 4.8.8c0 1.7-2.4 2.1-2.4 3.7"/><path d="M12 17h.01"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ __($faq->question) }}</span>
                    <span class="faq-chevron grid size-9 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition duration-300 group-open:rotate-180 group-open:bg-violet-100 group-open:text-violet-700">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </span>
                </summary>
                <div class="faq-answer border-t border-slate-100 px-5 py-6 sm:px-6 sm:ps-[5.25rem]">
                    <p class="text-sm leading-7 text-slate-600 sm:text-base">{{ __($faq->answer) }}</p>
                </div>
            </details>
        @empty
            <div class="rounded-3xl border border-dashed border-violet-200 bg-violet-50/50 p-8 text-center">
                <p class="font-bold text-violet-900">{{ __('No frequently asked questions available yet.') }}</p>
            </div>
        @endforelse
    </div>

    <div class="faq-empty mt-6 hidden rounded-3xl border border-dashed border-violet-200 bg-violet-50/70 p-8 text-center" data-faq-empty>
        <div class="mx-auto grid size-12 place-items-center rounded-2xl bg-white text-violet-600 shadow-sm">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/>
            </svg>
        </div>
        <p class="mt-4 font-black text-slate-900">{{ __('No matching questions found.') }}</p>
        <p class="mt-1 text-sm text-slate-500">{{ __('Try a different search term.') }}</p>
    </div>

    <div class="faq-support mt-8 flex flex-col items-center justify-between gap-4 rounded-3xl border border-violet-100 bg-gradient-to-r from-violet-50 via-white to-cyan-50 p-5 text-center sm:flex-row sm:text-start">
        <div>
            <p class="font-black text-slate-950">{{ __('Still need help?') }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ __('Our support team is ready to assist you.') }}</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-lg shadow-slate-900/10 transition hover:-translate-y-0.5 hover:bg-violet-700" href="{{ route('contact') }}">
            {{ __('Contact support') }}
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
        </a>
    </div>
@endsection
