@extends('support.page')
@section('title', __('FAQ'))
@section('meta_description', __('Frequently asked questions about CyberTech orders, delivery and returns.'))
@section('page_title', __('Frequently asked questions'))
@section('content')
    <div class="faq-hero relative overflow-hidden rounded-3xl bg-violet-700 p-6 text-white sm:p-8">
        <div class="faq-orb faq-orb-one" aria-hidden="true"></div>
        <div class="faq-orb faq-orb-two" aria-hidden="true"></div>
        <div class="relative">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-200">{{ __('Help center') }}</p>
            <h2 class="mt-2 text-2xl font-black sm:text-3xl">{{ __('How can we help?') }}</h2>
            <p class="mt-3 max-w-xl text-sm leading-6 text-violet-100">{{ __('Find quick answers about orders, payment, delivery and customer support.') }}</p>
            <label class="mt-5 flex items-center gap-3 rounded-2xl bg-white p-3 text-slate-950 shadow-xl">
                <svg class="size-5 shrink-0 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/>
                </svg>
                <span class="sr-only">{{ __('Search frequently asked questions') }}</span>
                <input class="min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-slate-400" type="search" placeholder="{{ __('Search questions') }}" data-faq-search>
            </label>
        </div>
    </div>

    <div class="mt-8 flex items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-violet-700">{{ __('Questions') }}</p>
            <h2 class="mt-1 text-xl font-black text-slate-950">{{ __('Frequently asked questions') }}</h2>
        </div>
        <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700" data-faq-count>{{ $faqs->count() }}</span>
    </div>

    <div class="mt-5 space-y-3" data-faq-list>
        @forelse ($faqs as $faq)
            <details class="faq-item group rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-violet-300" data-faq-item data-faq-question="{{ strtolower(__($faq->question)) }}" data-faq-answer="{{ strtolower(__($faq->answer)) }}">
                <summary class="flex cursor-pointer list-none items-center gap-4 px-5 py-4 font-black text-slate-950 marker:hidden">
                    <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-700 transition group-open:bg-violet-700 group-open:text-white">?</span>
                    <span class="min-w-0 flex-1">{{ __($faq->question) }}</span>
                    <svg class="size-5 shrink-0 text-slate-400 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>
                <div class="faq-answer border-t border-slate-100 px-5 py-5 text-sm leading-7 text-slate-600">
                    {{ __($faq->answer) }}
                </div>
            </details>
        @empty
            <p class="rounded-2xl bg-slate-50 p-6 text-slate-500">{{ __('No frequently asked questions available yet.') }}</p>
        @endforelse
    </div>

    <p class="mt-5 hidden rounded-2xl bg-slate-50 p-5 text-center text-sm text-slate-500" data-faq-empty>{{ __('No matching questions found.') }}</p>
@endsection
