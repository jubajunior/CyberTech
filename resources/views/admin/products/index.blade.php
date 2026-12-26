@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Products'))

@section('content')
    <section class="space-y-6" id="overview">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Catalog') }}</p>
                <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-950">{{ __('Products') }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ __('Manage inventory, pricing, visibility and featured products.') }}</p>
            </div>
            <a href="#add-product" class="inline-flex items-center justify-center rounded-xl bg-violet-700 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-700/15 transition hover:-translate-y-0.5 hover:bg-violet-800">
                <span class="me-2 text-lg leading-none">+</span> {{ __('Add product') }}
            </a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Total products') }}</p>
                <p class="mt-3 text-3xl font-black text-slate-950">{{ $stats['total'] }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Active') }}</p>
                <p class="mt-3 text-3xl font-black text-emerald-600">{{ $stats['active'] }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Low stock') }}</p>
                <p class="mt-3 text-3xl font-black text-amber-600">{{ $stats['low_stock'] }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Inventory value') }}</p>
                <p class="mt-3 text-2xl font-black text-slate-950">৳{{ number_format((float) $stats['inventory_value'], 0) }}</p>
            </article>
        </div>

        <details id="add-product" @if ($errors->any()) open @endif class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 font-black text-slate-900 marker:hidden">
                <span>{{ __('Add a new product') }}</span>
                <span class="text-violet-700">+</span>
            </summary>
            <form method="POST" action="{{ route('admin.products.store') }}" class="grid gap-4 border-t border-slate-100 p-5 md:grid-cols-2">
                @csrf
                <label class="text-xs font-bold text-slate-600">{{ __('Category') }}
                    <select class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="category_id" required>
                        <option value="">{{ __('Select category') }}</option>
                        @foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-xs font-bold text-slate-600">{{ __('Product name') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="name" value="{{ old('name') }}" required></label>
                <label class="text-xs font-bold text-slate-600">{{ __('Slug') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="slug" value="{{ old('slug') }}" placeholder="{{ __('Generated from name') }}"></label>
                <label class="text-xs font-bold text-slate-600">{{ __('SKU') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="sku" value="{{ old('sku') }}"></label>
                <label class="text-xs font-bold text-slate-600">{{ __('Price') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" required></label>
                <label class="text-xs font-bold text-slate-600">{{ __('Compare-at price') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="compare_at_price" type="number" step="0.01" min="0" value="{{ old('compare_at_price') }}"></label>
                <label class="text-xs font-bold text-slate-600">{{ __('Stock') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required></label>
                <label class="text-xs font-bold text-slate-600">{{ __('Image URL') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="image_url" type="url" value="{{ old('image_url') }}"></label>
                <label class="text-xs font-bold text-slate-600 md:col-span-2">{{ __('Short description') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="short_description" rows="2">{{ old('short_description') }}</textarea></label>
                <label class="text-xs font-bold text-slate-600 md:col-span-2">{{ __('Description') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5 font-normal" name="description" rows="4">{{ old('description') }}</textarea></label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1'))> {{ __('Active') }}</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))> {{ __('Featured') }}</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="requires_advance_payment" value="1" @checked(old('requires_advance_payment'))> {{ __('Requires advance payment') }}</label>
                <div class="flex items-center justify-end gap-2 md:col-span-2">
                    <button type="button" data-close-details class="rounded-xl border border-slate-300 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50">{{ __('Cancel') }}</button>
                    <button class="rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white" type="submit" data-submit-label="{{ __('Create product') }}">{{ __('Create product') }}</button>
                </div>
            </form>
        </details>

        <form method="GET" action="{{ route('admin.products.index') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 lg:grid-cols-[minmax(220px,1fr)_180px_150px_180px_auto]">
                <label class="sr-only" for="product-search">{{ __('Search') }}</label>
                <input id="product-search" class="rounded-xl border border-slate-300 px-3 py-2.5" name="search" value="{{ request('search') }}" placeholder="{{ __('Search name or SKU') }}">
                <select class="rounded-xl border border-slate-300 px-3 py-2.5" name="category" aria-label="{{ __('Category') }}">
                    <option value="">{{ __('All categories') }}</option>
                    @foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach
                </select>
                <select class="rounded-xl border border-slate-300 px-3 py-2.5" name="status" aria-label="{{ __('Status') }}">
                    <option value="">{{ __('All statuses') }}</option>
                    <option value="active" @selected(request('status') === 'active')>{{ __('Active') }}</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>{{ __('Inactive') }}</option>
                </select>
                <select class="rounded-xl border border-slate-300 px-3 py-2.5" name="sort" aria-label="{{ __('Sort') }}">
                    <option value="">{{ __('Newest') }}</option>
                    <option value="stock_low" @selected(request('sort') === 'stock_low')>{{ __('Stock: low to high') }}</option>
                    <option value="stock_high" @selected(request('sort') === 'stock_high')>{{ __('Stock: high to low') }}</option>
                    <option value="price_low" @selected(request('sort') === 'price_low')>{{ __('Price: low to high') }}</option>
                    <option value="price_high" @selected(request('sort') === 'price_high')>{{ __('Price: high to low') }}</option>
                </select>
                <button class="rounded-xl bg-slate-950 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-violet-700" type="submit">{{ __('Filter') }}</button>
            </div>
            @if (request()->hasAny(['search', 'category', 'status', 'sort']))
                <div class="mt-3 flex items-center justify-between gap-3">
                    <span class="text-xs font-semibold text-slate-500">{{ $products->total() === 1 ? __(':count product matches these filters', ['count' => $products->total()]) : __(':count products match these filters', ['count' => $products->total()]) }}</span>
                    <a class="inline-flex text-xs font-bold text-violet-700" href="{{ route('admin.products.index') }}">{{ __('Clear filters') }}</a>
                </div>
            @endif
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="hidden grid-cols-[minmax(280px,1.6fr)_140px_130px_130px_170px] gap-4 border-b border-slate-100 bg-slate-50 px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 lg:grid">
                <span>{{ __('Product') }}</span><span>{{ __('Price') }}</span><span>{{ __('Stock') }}</span><span>{{ __('Status') }}</span><span class="text-end">{{ __('Actions') }}</span>
            </div>
            @forelse ($products as $product)
                <article class="grid gap-4 border-b border-slate-100 px-5 py-5 last:border-b-0 lg:grid-cols-[minmax(280px,1.6fr)_140px_130px_130px_170px] lg:items-center">
                    <div class="flex min-w-0 items-center gap-3">
                        @if ($product->image_url)
                            <img class="size-16 shrink-0 rounded-xl object-cover ring-1 ring-slate-200" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        @else
                            <div class="grid size-16 shrink-0 place-items-center rounded-xl bg-slate-100 text-xs text-slate-400">{{ __('No image') }}</div>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-950">{{ $product->name }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $product->category->name }} · SKU: {{ $product->sku ?: '—' }}</p>
                            @if ($product->is_featured)<span class="mt-2 inline-flex rounded-full bg-violet-50 px-2 py-1 text-[10px] font-bold text-violet-700">{{ __('Featured') }}</span>@endif
                            @if ($product->requires_advance_payment)<span class="mt-2 inline-flex rounded-full bg-amber-50 px-2 py-1 text-[10px] font-bold text-amber-800">{{ __('Requires advance payment') }}</span>@endif
                        </div>
                    </div>
                    <div>
                        <p class="font-black text-slate-950">৳{{ number_format((float) $product->price, 2) }}</p>
                        @if ($product->compare_at_price)<p class="mt-1 text-xs text-slate-400 line-through">৳{{ number_format((float) $product->compare_at_price, 2) }}</p>@endif
                    </div>
                    <div>
                        <span class="inline-flex rounded-lg px-2.5 py-1.5 text-xs font-bold {{ $product->stock < 10 ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600' }}">{{ __(':count in stock', ['count' => $product->stock]) }}</span>
                    </div>
                    <div>
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $product->is_active ? __('Active') : __('Inactive') }}</span>
                    </div>
                    <div class="flex flex-wrap justify-start gap-2 lg:justify-end">
                        <form method="POST" action="{{ route('admin.products.status', $product) }}">@csrf @method('PATCH')<button class="rounded-lg border border-slate-200 px-2.5 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50" type="submit">{{ $product->is_active ? __('Deactivate') : __('Activate') }}</button></form>
                        <form method="POST" action="{{ route('admin.products.featured', $product) }}">@csrf @method('PATCH')<button class="rounded-lg border border-slate-200 px-2.5 py-2 text-xs font-bold text-violet-700 hover:bg-violet-50" type="submit">{{ $product->is_featured ? __('Unfeature') : __('Feature') }}</button></form>
                        <details class="relative">
                            <summary class="grid size-9 cursor-pointer place-items-center rounded-lg border border-slate-200 text-slate-600" aria-label="{{ __('More actions') }}">•••</summary>
                            <div class="absolute end-0 z-10 mt-2 w-44 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                                <a class="block rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50" href="#edit-{{ $product->id }}">{{ __('Edit product') }}</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm(@js(__('Delete product?')))">@csrf @method('DELETE')<button class="w-full rounded-lg px-3 py-2 text-start text-sm font-bold text-rose-600 hover:bg-rose-50" type="submit">{{ __('Delete') }}</button></form>
                            </div>
                        </details>
                    </div>
                    <div id="edit-{{ $product->id }}" class="lg:col-span-5">
                        <details class="rounded-xl border border-slate-200" data-edit-details>
                    <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-violet-700">{{ __('Edit product details') }} <span class="ms-1 text-xs font-normal text-slate-400" data-edit-state></span></summary>
                            <form method="POST" action="{{ route('admin.products.update', $product) }}" class="grid gap-3 border-t border-slate-100 p-4 sm:grid-cols-2 lg:grid-cols-3">
                                @csrf @method('PUT')
                                <select class="rounded-xl border border-slate-300 px-3 py-2" name="category_id" required>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected($product->category_id === $category->id)>{{ $category->name }}</option>@endforeach</select>
                                <input class="rounded-xl border border-slate-300 px-3 py-2" name="name" value="{{ $product->name }}" required>
                                <input class="rounded-xl border border-slate-300 px-3 py-2" name="slug" value="{{ $product->slug }}">
                                <input class="rounded-xl border border-slate-300 px-3 py-2" name="sku" value="{{ $product->sku }}">
                                <input class="rounded-xl border border-slate-300 px-3 py-2" name="price" type="number" step="0.01" min="0" value="{{ $product->price }}" required>
                                <input class="rounded-xl border border-slate-300 px-3 py-2" name="compare_at_price" type="number" step="0.01" min="0" value="{{ $product->compare_at_price }}">
                                <input class="rounded-xl border border-slate-300 px-3 py-2" name="stock" type="number" min="0" value="{{ $product->stock }}" required>
                                <input class="rounded-xl border border-slate-300 px-3 py-2" name="image_url" type="url" value="{{ $product->image_url }}">
                                <textarea class="rounded-xl border border-slate-300 px-3 py-2 sm:col-span-2 lg:col-span-3" name="short_description" rows="2">{{ $product->short_description }}</textarea>
                                <textarea class="rounded-xl border border-slate-300 px-3 py-2 sm:col-span-2 lg:col-span-3" name="description" rows="4">{{ $product->description }}</textarea>
                                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($product->is_active)> {{ __('Active') }}</label>
                                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured)> {{ __('Featured') }}</label>
                                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="requires_advance_payment" value="1" @checked($product->requires_advance_payment)> {{ __('Requires advance payment') }}</label>
                                <div class="flex items-center justify-end gap-2 sm:col-span-2 lg:col-span-3">
                                    <button type="button" data-close-edit class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-50">{{ __('Cancel') }}</button>
                                    <button class="rounded-xl bg-violet-700 px-4 py-2 text-sm font-bold text-white" type="submit" data-submit-label="{{ __('Save changes') }}">{{ __('Save changes') }}</button>
                                </div>
                            </form>
                        </details>
                    </div>
                </article>
            @empty
                <div class="p-10 text-center">
                    <p class="font-bold text-slate-700">{{ __('No products found') }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Try changing filters or add a new product.') }}</p>
                </div>
            @endforelse
        </div>
        <div class="mt-2">{{ $products->links() }}</div>
    </section>
@endsection
