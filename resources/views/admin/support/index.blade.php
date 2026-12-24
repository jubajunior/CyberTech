@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Support'))
@section('breadcrumb', __('Support'))

@section('content')
    <main class="p-5 sm:p-8">
        <h1 class="text-2xl font-black">{{ __('Support requests') }}</h1>
        <div class="mt-6 space-y-3">
            @forelse ($requests as $request)
                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><p class="font-black">{{ $request->name }}</p><p class="text-sm text-slate-500">{{ $request->email }}</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ __(ucfirst($request->status)) }}</span></div>
                    <p class="mt-4 whitespace-pre-wrap text-sm leading-6 text-slate-600">{{ $request->message }}</p>
                    <p class="mt-3 text-xs text-slate-400">{{ $request->created_at->format('M d, Y H:i') }}</p>
                </article>
            @empty
                <p class="rounded-2xl bg-white p-6 text-slate-500">{{ __('No support requests yet.') }}</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $requests->links() }}</div>
    </main>
@endsection
