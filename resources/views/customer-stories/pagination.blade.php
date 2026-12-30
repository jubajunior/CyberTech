@if ($paginator->hasPages())
    <nav class="rounded-2xl border border-violet-100 bg-white p-4 shadow-lg shadow-violet-950/5 sm:flex sm:items-center sm:justify-between sm:gap-6 sm:px-5" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <p class="mb-4 text-center text-sm text-slate-500 sm:mb-0 sm:text-start">
            {{ __('Showing') }}
            <span class="font-black text-slate-800">{{ $paginator->firstItem() }}</span>
            {{ __('to') }}
            <span class="font-black text-slate-800">{{ $paginator->lastItem() }}</span>
            {{ __('of') }}
            <span class="font-black text-violet-700">{{ $paginator->total() }}</span>
            {{ __('results') }}
        </p>

        <div class="flex items-center justify-between gap-2 sm:justify-end">
            @if ($paginator->onFirstPage())
                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-300" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                    <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </span>
            @else
                <a class="group inline-flex min-h-10 shrink-0 items-center gap-1.5 rounded-xl border border-violet-100 bg-white px-3 text-sm font-bold text-violet-700 transition hover:-translate-y-0.5 hover:border-violet-300 hover:bg-violet-50 hover:shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700 motion-reduce:transition-none motion-reduce:hover:transform-none" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}">
                    <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    <span class="hidden sm:inline">{{ __('Previous') }}</span>
                </a>
            @endif

            <div class="flex flex-wrap items-center justify-center gap-1">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="grid size-9 place-items-center text-sm font-bold text-slate-400" aria-disabled="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="grid size-9 place-items-center rounded-xl bg-gradient-to-br from-violet-700 to-indigo-600 text-sm font-black text-white shadow-md shadow-violet-700/20" aria-current="page" aria-label="{{ __('Current page :page', ['page' => $page]) }}">{{ $page }}</span>
                            @else
                                <a class="grid size-9 place-items-center rounded-xl text-sm font-bold text-slate-600 transition hover:bg-violet-50 hover:text-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700" href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a class="group inline-flex min-h-10 shrink-0 items-center gap-1.5 rounded-xl bg-violet-700 px-3 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-violet-800 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700 motion-reduce:transition-none motion-reduce:hover:transform-none" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}">
                    <span class="hidden sm:inline">{{ __('Next') }}</span>
                    <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            @else
                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-300" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                    <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
