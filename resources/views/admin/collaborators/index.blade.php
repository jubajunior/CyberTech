@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Collaborators'))
@section('breadcrumb', __('Collaborators'))

@section('content')
    <main class="mx-auto max-w-6xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Store content') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Collaborators') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Add, update, reorder, or remove the partners displayed on the homepage.') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.collaborators.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <div>
                <h2 class="text-lg font-black text-slate-950">{{ __('Add collaborator') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('New active collaborators appear on the homepage.') }}</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-bold text-slate-700">{{ __('Name') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="name" value="{{ old('name') }}" maxlength="120" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Category') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="category" value="{{ old('category') }}" maxlength="100" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Initials') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="mark" value="{{ old('mark') }}" maxlength="8" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Logo URL (optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="logo_url" type="url" value="{{ old('logo_url') }}" placeholder="https://example.com/logo.png" maxlength="2048"></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Badge color') }}
                    <select class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="color" required>
                        @foreach ($colors as $value => $color)
                            <option value="{{ $value }}" @selected(old('color', 'violet') === $value)>{{ __($color['label']) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ old('sort_order', $collaborators->count()) }}" required></label>
            </div>
            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('Show on homepage') }}</label>
            <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Add collaborator') }}</button>
        </form>

        <section class="space-y-4" aria-label="{{ __('Manage collaborators') }}">
            @forelse ($collaborators as $collaborator)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5 flex items-center gap-3">
                        @if ($collaborator->logo_url)
                            <img class="size-12 rounded-xl border border-slate-100 bg-white object-contain p-1" src="{{ $collaborator->logo_url }}" alt="">
                        @else
                            <span class="grid size-12 place-items-center rounded-xl text-sm font-black text-white {{ $collaborator->color_class }}">{{ $collaborator->mark }}</span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-black text-slate-950">{{ $collaborator->name }}</h2>
                            <p class="text-sm text-slate-500">{{ $collaborator->category }}</p>
                        </div>
                        <span @class([
                            'rounded-full px-3 py-1 text-xs font-bold',
                            'bg-emerald-50 text-emerald-700' => $collaborator->is_active,
                            'bg-slate-100 text-slate-500' => ! $collaborator->is_active,
                        ])>{{ $collaborator->is_active ? __('Visible') : __('Hidden') }}</span>
                    </div>

                    <form method="POST" action="{{ route('admin.collaborators.update', $collaborator) }}" class="grid gap-4 border-t border-slate-100 pt-5">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-bold text-slate-700">{{ __('Name') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="name" value="{{ $collaborator->name }}" maxlength="120" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Category') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="category" value="{{ $collaborator->category }}" maxlength="100" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Initials') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="mark" value="{{ $collaborator->mark }}" maxlength="8" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Logo URL (optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="logo_url" type="url" value="{{ $collaborator->logo_url }}" placeholder="https://example.com/logo.png" maxlength="2048"></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Badge color') }}
                                <select class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3" name="color" required>
                                    @foreach ($colors as $value => $color)
                                        <option value="{{ $value }}" @selected($collaborator->color === $value)>{{ __($color['label']) }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $collaborator->sort_order }}" required></label>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($collaborator->is_active)> {{ __('Show on homepage') }}</label>
                            <div class="flex gap-3">
                                <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Save changes') }}</button>
                            </div>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.collaborators.destroy', $collaborator) }}" class="mt-3 border-t border-slate-100 pt-3" onsubmit="return confirm(@js(__('Delete this collaborator?')))">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-bold text-rose-600 hover:text-rose-700" type="submit">{{ __('Delete collaborator') }}</button>
                    </form>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-slate-500">{{ __('No collaborators yet. Add one above to display it on the homepage.') }}</p>
            @endforelse
        </section>
    </main>
@endsection
