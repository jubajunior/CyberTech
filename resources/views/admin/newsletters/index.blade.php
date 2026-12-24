@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Newsletter subscribers'))
@section('breadcrumb', __('Newsletter'))

@section('content')
    <main class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Email marketing') }}</p>
                <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Newsletter subscribers') }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ __('Subscribers collected from the website footer.') }}</p>
            </div>
            <a class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" href="{{ route('admin.newsletters.export') }}">{{ __('Export CSV') }}</a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <p class="text-sm font-bold text-slate-700">{{ __(':count subscribers', ['count' => $subscribers->total()]) }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400">
                        <tr><th class="px-5 py-3">{{ __('Email') }}</th><th class="px-5 py-3">{{ __('Status') }}</th><th class="px-5 py-3">{{ __('Subscribed') }}</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($subscribers as $subscriber)
                            <tr>
                                <td class="px-5 py-4 font-bold text-slate-800">{{ $subscriber->email }}</td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $subscriber->unsubscribed_at ? 'bg-slate-100 text-slate-500' : 'bg-emerald-50 text-emerald-700' }}">{{ $subscriber->unsubscribed_at ? __('Unsubscribed') : __('Active') }}</span></td>
                                <td class="px-5 py-4 text-slate-500">{{ $subscriber->subscribed_at?->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-5 py-8 text-center text-slate-500" colspan="3">{{ __('No newsletter subscribers yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div>{{ $subscribers->links() }}</div>
    </main>
@endsection
