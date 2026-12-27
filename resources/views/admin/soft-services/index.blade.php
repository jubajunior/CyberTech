@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Soft services'))
@section('breadcrumb', __('Soft services'))

@section('content')
    <main class="mx-auto max-w-6xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Store content') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Soft services') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Manage the sample digital services shown on the homepage.') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.soft-services.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <div>
                <h2 class="text-lg font-black text-slate-950">{{ __('Add service') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Active services are shown in the homepage section.') }}</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-bold text-slate-700">{{ __('Service title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="title" value="{{ old('title') }}" maxlength="120" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Price (BDT, optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="price" type="number" min="0" max="99999999" step="0.01" value="{{ old('price') }}"></label>
                <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Service description') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="description" rows="3" maxlength="2000" required>{{ old('description') }}</textarea></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ old('sort_order', $services->count()) }}" required></label>
            </div>
            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('Show on homepage') }}</label>
            <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Add service') }}</button>
        </form>

        <section class="space-y-4" aria-label="{{ __('Manage soft services') }}">
            @forelse ($services as $service)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5 flex flex-wrap items-center gap-3">
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-black text-slate-950">{{ $service->title }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $service->price !== null ? '৳'.number_format((float) $service->price, 2) : __('Contact for pricing') }} · {{ __('Sort order') }}: {{ $service->sort_order }}</p>
                        </div>
                        <span @class([
                            'rounded-full px-3 py-1 text-xs font-bold',
                            'bg-emerald-50 text-emerald-700' => $service->is_active,
                            'bg-slate-100 text-slate-500' => ! $service->is_active,
                        ])>{{ $service->is_active ? __('Visible') : __('Hidden') }}</span>
                    </div>
                    <p class="mb-5 text-sm leading-6 text-slate-600">{{ $service->description }}</p>

                    <form method="POST" action="{{ route('admin.soft-services.update', $service) }}" class="grid gap-4 border-t border-slate-100 pt-5">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-bold text-slate-700">{{ __('Service title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="title" value="{{ $service->title }}" maxlength="120" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Price (BDT, optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="price" type="number" min="0" max="99999999" step="0.01" value="{{ $service->price }}"></label>
                            <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Service description') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="description" rows="3" maxlength="2000" required>{{ $service->description }}</textarea></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $service->sort_order }}" required></label>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($service->is_active)> {{ __('Show on homepage') }}</label>
                            <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Save changes') }}</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.soft-services.destroy', $service) }}" class="mt-3 border-t border-slate-100 pt-3" onsubmit="return confirm(@js(__('Delete this service?')))">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-bold text-rose-600 hover:text-rose-700" type="submit">{{ __('Delete service') }}</button>
                    </form>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-slate-500">{{ __('No services yet. Add one above to display it on the homepage.') }}</p>
            @endforelse
        </section>
    </main>
@endsection
