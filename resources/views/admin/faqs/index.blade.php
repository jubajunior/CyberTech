@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('FAQ'))
@section('breadcrumb', __('FAQ'))

@section('content')
    <main class="mx-auto max-w-6xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('FAQ management') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Frequently asked questions') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Add, update or remove questions shown on the public FAQ page.') }}</p>
        </div>

        @if (session('status'))
            <p class="rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.faqs.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <label class="text-sm font-bold text-slate-700">{{ __('Question') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="question" value="{{ old('question') }}" required></label>
            <label class="text-sm font-bold text-slate-700">{{ __('Answer') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="answer" rows="4" required>{{ old('answer') }}</textarea></label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}" required></label>
                <label class="flex items-center gap-2 self-end text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('Active') }}</label>
            </div>
            @if ($errors->any())
                <p class="rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</p>
            @endif
            <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white" type="submit">{{ __('Add FAQ') }}</button>
        </form>

        <div class="space-y-4">
            @forelse ($faqs as $faq)
                <details class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <summary class="cursor-pointer font-black text-slate-950">{{ $faq->question }}</summary>
                    <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="mt-5 grid gap-4 border-t border-slate-100 pt-5">
                        @csrf
                        @method('PUT')
                        <label class="text-sm font-bold text-slate-700">{{ __('Question') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="question" value="{{ $faq->question }}" required></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Answer') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="answer" rows="4" required>{{ $faq->answer }}</textarea></label>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $faq->sort_order }}" required></label>
                            <label class="flex items-center gap-2 self-end text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($faq->is_active)> {{ __('Active') }}</label>
                        </div>
                        <div class="flex justify-end gap-3">
                            <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white" type="submit">{{ __('Save FAQ') }}</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="mt-3" onsubmit="return confirm(@js(__('Delete this FAQ?')))">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-bold text-rose-600" type="submit">{{ __('Delete') }}</button>
                    </form>
                </details>
            @empty
                <p class="rounded-2xl bg-white p-6 text-slate-500">{{ __('No FAQs yet.') }}</p>
            @endforelse
        </div>
    </main>
@endsection
