@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Categories'))

@section('content')
    <main class="p-5 sm:p-8" id="overview">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-2xl font-black">{{ __('Categories') }}</h1>
            @if (session('status'))
                <p class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 md:grid-cols-[1fr_1fr_2fr_auto_auto]">
                @csrf
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="name" placeholder="{{ __('Name') }}" value="{{ old('name') }}" required>
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="slug" placeholder="{{ __('Slug (optional)') }}" value="{{ old('slug') }}">
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="description" placeholder="{{ __('Description') }}" value="{{ old('description') }}">
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}" required>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> {{ __('Active') }}</label>
                <button class="rounded-xl bg-violet-700 px-4 py-2 text-sm font-bold text-white md:col-span-5" type="submit">{{ __('Add category') }}</button>
            </form>

            @if ($errors->any())
                <div class="mt-4 rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif

            <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">{{ __('Name') }}</th><th class="p-4">{{ __('Slug') }}</th><th class="p-4">{{ __('Products') }}</th><th class="p-4">{{ __('Status') }}</th><th class="p-4">{{ __('Actions') }}</th></tr></thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr class="border-t border-slate-100">
                                <td class="p-4 font-bold">{{ $category->name }}</td>
                                <td class="p-4 text-slate-500">{{ $category->slug }}</td>
                                <td class="p-4">{{ $category->products_count }}</td>
                                <td class="p-4">{{ $category->is_active ? __('Active') : __('Inactive') }}</td>
                                <td class="p-4">
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm(@js(__('Delete category and its products?')))">
                                        @csrf @method('DELETE')
                                        <button class="font-bold text-rose-600" type="submit">{{ __('Delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-6 text-slate-500" colspan="5">{{ __('No categories yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
