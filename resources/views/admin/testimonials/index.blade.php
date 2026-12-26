@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Testimonials'))
@section('breadcrumb', __('Testimonials'))

@section('content')
    <main class="mx-auto max-w-6xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Store content') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Testimonials') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Add, edit, reorder, hide, or remove customer and partner testimonials shown on the homepage.') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.testimonials.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <div>
                <h2 class="text-lg font-black text-slate-950">{{ __('Add testimonial') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Active testimonials appear in the homepage carousel.') }}</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-bold text-slate-700">{{ __('Name') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="name" value="{{ old('name') }}" maxlength="120" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="title" value="{{ old('title') }}" maxlength="120" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Organization') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="organization" value="{{ old('organization') }}" maxlength="120" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Photo URL') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="image_url" type="url" value="{{ old('image_url') }}" placeholder="https://example.com/photo.jpg" maxlength="2048" required></label>
                <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Testimonial') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="quote" rows="4" maxlength="5000" required>{{ old('quote') }}</textarea></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ old('sort_order', $testimonials->count()) }}" required></label>
            </div>
            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('Show on homepage') }}</label>
            <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Add testimonial') }}</button>
        </form>

        <section class="space-y-4" aria-label="{{ __('Manage testimonials') }}">
            @forelse ($testimonials as $testimonial)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5 flex items-center gap-3">
                        <img class="size-12 shrink-0 rounded-full object-cover" src="{{ $testimonial->image_url }}" alt="">
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-black text-slate-950">{{ $testimonial->name }}</h2>
                            <p class="text-sm text-slate-500">{{ $testimonial->title }} · {{ $testimonial->organization }}</p>
                        </div>
                        <span @class([
                            'rounded-full px-3 py-1 text-xs font-bold',
                            'bg-emerald-50 text-emerald-700' => $testimonial->is_active,
                            'bg-slate-100 text-slate-500' => ! $testimonial->is_active,
                        ])>{{ $testimonial->is_active ? __('Visible') : __('Hidden') }}</span>
                    </div>
                    <blockquote class="mb-5 border-s-2 border-violet-200 ps-4 text-sm leading-6 text-slate-600">{{ $testimonial->quote }}</blockquote>

                    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" class="grid gap-4 border-t border-slate-100 pt-5">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-bold text-slate-700">{{ __('Name') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="name" value="{{ $testimonial->name }}" maxlength="120" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="title" value="{{ $testimonial->title }}" maxlength="120" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Organization') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="organization" value="{{ $testimonial->organization }}" maxlength="120" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Photo URL') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="image_url" type="url" value="{{ $testimonial->image_url }}" maxlength="2048" required></label>
                            <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Testimonial') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="quote" rows="3" maxlength="5000" required>{{ $testimonial->quote }}</textarea></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $testimonial->sort_order }}" required></label>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($testimonial->is_active)> {{ __('Show on homepage') }}</label>
                            <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Save changes') }}</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="mt-3 border-t border-slate-100 pt-3" onsubmit="return confirm(@js(__('Delete this testimonial?')))">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-bold text-rose-600 hover:text-rose-700" type="submit">{{ __('Delete testimonial') }}</button>
                    </form>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-slate-500">{{ __('No testimonials yet. Add one above to display it on the homepage.') }}</p>
            @endforelse
        </section>
    </main>
@endsection
