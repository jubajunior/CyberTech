@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Reviews'))
@section('breadcrumb', __('Reviews'))

@section('content')
    <main class="p-5 sm:p-8">
        <h1 class="text-2xl font-black">{{ __('Product reviews') }}</h1>
        @if (session('status'))<p class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>@endif
        <div class="mt-6 space-y-3">
            @forelse ($reviews as $review)
                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div><p class="font-black">{{ $review->product->name }}</p><p class="text-xs text-slate-500">{{ $review->user->name }} · {{ $review->rating }}/5</p></div>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $review->is_approved ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $review->is_approved ? __('Approved') : __('Pending') }}</span>
                    </div>
                    @if ($review->title)<h2 class="mt-3 font-bold">{{ $review->title }}</h2>@endif
                    @if ($review->body)<p class="mt-1 text-sm text-slate-600">{{ $review->body }}</p>@endif
                    <div class="mt-4 flex gap-3">
                        @unless ($review->is_approved)<form method="POST" action="{{ route('admin.reviews.approve', $review) }}">@csrf @method('PATCH')<button class="font-bold text-emerald-700" type="submit">{{ __('Approve') }}</button></form>@endunless
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">@csrf @method('DELETE')<button class="font-bold text-rose-600" type="submit">{{ __('Delete') }}</button></form>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl bg-white p-6 text-slate-500">{{ __('No reviews yet.') }}</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $reviews->links() }}</div>
    </main>
@endsection
