@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Payment methods'))
@section('breadcrumb', __('Payment methods'))

@section('content')
    @php($fieldClasses = 'mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10')
    <main class="mx-auto max-w-7xl space-y-7">
        <header class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-violet-950 to-violet-800 p-6 text-white shadow-xl shadow-violet-950/10 sm:p-8">
            <div class="pointer-events-none absolute -end-16 -top-24 size-72 rounded-full bg-violet-400/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-3xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-violet-100">
                        <span class="size-1.5 rounded-full bg-emerald-300" aria-hidden="true"></span>
                        {{ __('Checkout settings') }}
                    </p>
                    <h1 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">{{ __('Payment methods') }}</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-violet-100/85">{{ __('Manage checkout payment options, customer instructions, proof requirements, and display order. Deactivate methods to preserve historical order records.') }}</p>
                </div>
                <a class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-black text-violet-800 shadow-lg transition hover:-translate-y-0.5 hover:bg-violet-50" href="#edit-add-payment-method">
                    <span class="text-lg leading-none" aria-hidden="true">+</span> {{ __('Add payment method') }}
                </a>
            </div>
        </header>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Configured methods') }}">
            @foreach ([
                ['label' => __('Configured methods'), 'value' => $paymentMethods->count(), 'icon' => '#', 'color' => 'text-violet-700', 'surface' => 'bg-violet-50'],
                ['label' => __('Active'), 'value' => $paymentMethods->where('is_active', true)->count(), 'icon' => '●', 'color' => 'text-emerald-700', 'surface' => 'bg-emerald-50'],
                ['label' => __('Inactive'), 'value' => $paymentMethods->where('is_active', false)->count(), 'icon' => '○', 'color' => 'text-slate-500', 'surface' => 'bg-slate-100'],
                ['label' => __('Require payment proof'), 'value' => $paymentMethods->where('requires_proof', true)->count(), 'icon' => '✓', 'color' => 'text-amber-700', 'surface' => 'bg-amber-50'],
            ] as $stat)
                <article class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <span @class(['grid size-11 shrink-0 place-items-center rounded-xl text-lg', $stat['surface'], $stat['color']]) aria-hidden="true">{{ $stat['icon'] }}</span>
                    <span class="min-w-0">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">{{ $stat['label'] }}</span>
                        <span class="mt-1 block text-2xl font-black text-slate-950">{{ $stat['value'] }}</span>
                    </span>
                </article>
            @endforeach
        </section>

        <section id="edit-add-payment-method" class="scroll-mt-24">
            <details @if ($errors->any() && old('payment_method_id') === null) open @endif class="group overflow-hidden rounded-2xl border border-violet-200 bg-white shadow-sm shadow-violet-900/5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 bg-violet-50/70 px-5 py-4 marker:hidden transition hover:bg-violet-50 sm:px-7">
                    <span>
                        <span class="block font-black text-slate-950">{{ __('Add payment method') }}</span>
                    </span>
                    <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-violet-700 text-xl font-bold text-white transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <form class="grid gap-5 border-t border-slate-100 p-5 sm:p-7" method="POST" action="{{ route('admin.payment-methods.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold text-slate-700">
                            {{ __('Method code') }}
                            <input class="{{ $fieldClasses }}" name="code" value="{{ old('code') }}" placeholder="mobile_wallet" pattern="[a-z][a-z0-9_-]*" maxlength="50" required>
                            <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('Use lowercase letters, numbers, underscores, or hyphens. The code cannot be changed after creation.') }}</span>
                            @error('code')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                        </label>
                        <label class="text-sm font-bold text-slate-700">
                            {{ __('Payment number') }}
                            <input class="{{ $fieldClasses }}" name="payment_number" value="{{ old('payment_number') }}" maxlength="50">
                            @error('payment_number')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                        </label>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-3">
                        @foreach (['en' => __('English'), 'bn' => __('Bangla'), 'ar' => __('Arabic')] as $locale => $localeName)
                            <fieldset class="grid content-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                                <legend class="px-2 text-sm font-black text-slate-800">{{ $localeName }}</legend>
                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('Name') }}
                                    <input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="name[{{ $locale }}]" value="{{ old('name.'.$locale) }}" maxlength="100" required>
                                    @error('name.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                </label>
                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('Customer instructions') }}
                                    <textarea dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="description[{{ $locale }}]" rows="4" maxlength="500" required>{{ old('description.'.$locale) }}</textarea>
                                    @error('description.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                </label>
                            </fieldset>
                        @endforeach
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold text-slate-700">
                            {{ __('QR image') }}
                            <input class="mt-2 block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm outline-none transition file:mr-3 file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:font-bold file:text-violet-800 focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="qr_image" type="file" accept="image/jpeg,image/png,image/webp">
                            <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('JPG, PNG, or WEBP. Maximum file size: 5 MB.') }}</span>
                            @error('qr_image')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                        </label>
                        <label class="text-sm font-bold text-slate-700">
                            {{ __('Display order') }}
                            <input class="{{ $fieldClasses }}" name="sort_order" type="number" min="0" max="65535" value="{{ old('sort_order', 100) }}" required>
                            @error('sort_order')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                        </label>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-sm font-semibold text-slate-700">
                            <input type="hidden" name="requires_proof" value="0">
                            <input class="size-4 rounded border-slate-300 text-violet-700 focus:ring-violet-500" type="checkbox" name="requires_proof" value="1" @checked(old('requires_proof'))>
                            {{ __('Require payment proof') }}
                        </label>
                        <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-sm font-semibold text-slate-700">
                            <input type="hidden" name="is_active" value="0">
                            <input class="size-4 rounded border-slate-300 text-violet-700 focus:ring-violet-500" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                            {{ __('Active at checkout') }}
                        </label>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-4">
                        <button class="inline-flex items-center gap-2 rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-violet-700/15 transition hover:-translate-y-0.5 hover:bg-violet-800" type="submit"><span aria-hidden="true">+</span> {{ __('Add payment method') }}</button>
                    </div>
                </form>
            </details>
        </section>

        <section class="space-y-4">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-950">{{ __('Configured methods') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Payment codes remain stable so past orders keep their original method.') }}</p>
                </div>
                <span class="w-fit rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-600">{{ $paymentMethods->count() }} {{ __('Configured methods') }}</span>
            </div>

            <div class="grid gap-3">
                @forelse ($paymentMethods as $paymentMethod)
                    @php($fieldPrefix = 'payment_methods.'.$paymentMethod->id)
                    <section id="edit-payment-method-{{ $paymentMethod->id }}" class="scroll-mt-24">
                        <details @if ((string) old('payment_method_id') === (string) $paymentMethod->id) open @endif class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-violet-200 hover:shadow-md">
                            <summary class="flex cursor-pointer list-none items-center gap-4 p-4 marker:hidden sm:p-5">
                                @if ($paymentMethod->qrImageUrl())
                                    <img class="size-14 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1.5" src="{{ $paymentMethod->qrImageUrl() }}" alt="{{ __('QR code for :method', ['method' => $paymentMethod->localizedName()]) }}">
                                @else
                                    <span class="grid size-14 shrink-0 place-items-center rounded-xl bg-violet-50 text-sm font-black text-violet-700" aria-hidden="true">{{ strtoupper(substr($paymentMethod->code, 0, 2)) }}</span>
                                @endif
                                <span class="min-w-0 flex-1">
                                    <span class="flex flex-wrap items-center gap-2">
                                        <span class="truncate font-black text-slate-950">{{ $paymentMethod->localizedName() }}</span>
                                        <span class="rounded-full px-2.5 py-1 text-[11px] font-black {{ $paymentMethod->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $paymentMethod->is_active ? __('Active') : __('Inactive') }}</span>
                                        @if ($paymentMethod->requires_proof)
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800">{{ __('Require payment proof') }}</span>
                                        @endif
                                    </span>
                                    <span class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold text-slate-500">
                                        <span>{{ __('Code') }}: <code class="rounded bg-slate-100 px-1.5 py-0.5 text-slate-700">{{ $paymentMethod->code }}</code></span>
                                        <span>{{ __('Payment number') }}: {{ $paymentMethod->payment_number ?: '—' }}</span>
                                        <span>{{ __('Display order') }}: {{ $paymentMethod->sort_order }}</span>
                                    </span>
                                </span>
                                <span class="hidden shrink-0 rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition group-open:border-violet-200 group-open:bg-violet-50 group-open:text-violet-800 sm:inline-flex">{{ __('Edit') }}</span>
                                <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-slate-100 font-bold text-slate-600 transition group-open:rotate-180 group-open:bg-violet-100 group-open:text-violet-800 sm:hidden" aria-hidden="true">⌄</span>
                            </summary>

                            <form class="grid gap-5 border-t border-slate-100 bg-slate-50/40 p-4 sm:p-6" method="POST" action="{{ route('admin.payment-methods.update', $paymentMethod) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="payment_method_id" value="{{ $paymentMethod->id }}">

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <label class="text-sm font-bold text-slate-700">
                                        {{ __('Payment number') }}
                                        <input class="{{ $fieldClasses }}" name="payment_methods[{{ $paymentMethod->id }}][payment_number]" value="{{ old($fieldPrefix.'.payment_number', $paymentMethod->payment_number) }}" maxlength="50">
                                        @error($fieldPrefix.'.payment_number')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                    </label>
                                    <label class="text-sm font-bold text-slate-700">
                                        {{ __('Display order') }}
                                        <input class="{{ $fieldClasses }}" name="payment_methods[{{ $paymentMethod->id }}][sort_order]" type="number" min="0" max="65535" value="{{ old($fieldPrefix.'.sort_order', $paymentMethod->sort_order) }}" required>
                                        @error($fieldPrefix.'.sort_order')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                    </label>
                                </div>

                                <div class="grid gap-4 lg:grid-cols-3">
                                    @foreach (['en' => __('English'), 'bn' => __('Bangla'), 'ar' => __('Arabic')] as $locale => $localeName)
                                        <fieldset class="grid content-start gap-3 rounded-2xl border border-slate-200 bg-white p-4">
                                            <legend class="px-2 text-sm font-black text-slate-800">{{ $localeName }}</legend>
                                            <label class="text-sm font-semibold text-slate-700">
                                                {{ __('Name') }}
                                                <input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="payment_methods[{{ $paymentMethod->id }}][name][{{ $locale }}]" value="{{ old($fieldPrefix.'.name.'.$locale, $paymentMethod->name[$locale] ?? '') }}" maxlength="100" required>
                                                @error($fieldPrefix.'.name.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                            </label>
                                            <label class="text-sm font-semibold text-slate-700">
                                                {{ __('Customer instructions') }}
                                                <textarea dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="payment_methods[{{ $paymentMethod->id }}][description][{{ $locale }}]" rows="4" maxlength="500" required>{{ old($fieldPrefix.'.description.'.$locale, $paymentMethod->description[$locale] ?? '') }}</textarea>
                                                @error($fieldPrefix.'.description.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                            </label>
                                        </fieldset>
                                    @endforeach
                                </div>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div class="space-y-3">
                                        @if ($paymentMethod->qrImageUrl())
                                            <img class="max-h-48 rounded-xl border border-slate-200 bg-white p-2 object-contain" src="{{ $paymentMethod->qrImageUrl() }}" alt="{{ __('QR code for :method', ['method' => $paymentMethod->localizedName()]) }}">
                                            <label class="inline-flex items-center gap-2 rounded-xl border border-rose-100 bg-rose-50 px-3.5 py-3 text-sm font-semibold text-rose-700">
                                                <input type="hidden" name="payment_methods[{{ $paymentMethod->id }}][remove_qr_image]" value="0">
                                                <input class="size-4 rounded border-rose-300 text-rose-700 focus:ring-rose-500" type="checkbox" name="payment_methods[{{ $paymentMethod->id }}][remove_qr_image]" value="1">
                                                {{ __('Remove QR image') }}
                                            </label>
                                        @endif
                                        <label class="block text-sm font-bold text-slate-700">
                                            {{ __('Replace QR image') }}
                                            <input class="mt-2 block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm outline-none transition file:mr-3 file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:font-bold file:text-violet-800 focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="payment_methods[{{ $paymentMethod->id }}][qr_image]" type="file" accept="image/jpeg,image/png,image/webp">
                                            <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('JPG, PNG, or WEBP. Maximum file size: 5 MB.') }}</span>
                                            @error($fieldPrefix.'.qr_image')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                        </label>
                                    </div>
                                    <div class="flex flex-col gap-3">
                                        <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm font-semibold text-slate-700">
                                            <input type="hidden" name="payment_methods[{{ $paymentMethod->id }}][requires_proof]" value="0">
                                            <input class="size-4 rounded border-slate-300 text-violet-700 focus:ring-violet-500" type="checkbox" name="payment_methods[{{ $paymentMethod->id }}][requires_proof]" value="1" @checked(old($fieldPrefix.'.requires_proof', $paymentMethod->requires_proof))>
                                            {{ __('Require payment proof') }}
                                        </label>
                                        <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm font-semibold text-slate-700">
                                            <input type="hidden" name="payment_methods[{{ $paymentMethod->id }}][is_active]" value="0">
                                            <input class="size-4 rounded border-slate-300 text-violet-700 focus:ring-violet-500" type="checkbox" name="payment_methods[{{ $paymentMethod->id }}][is_active]" value="1" @checked(old($fieldPrefix.'.is_active', $paymentMethod->is_active))>
                                            {{ __('Active at checkout') }}
                                        </label>
                                        @error($fieldPrefix.'.is_active')<span class="text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end">
                                    <button class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-100" type="button" data-close-details>{{ __('Cancel') }}</button>
                                    <button class="rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-violet-700/15 transition hover:-translate-y-0.5 hover:bg-violet-800" type="submit">{{ __('Save changes') }}</button>
                                </div>
                            </form>
                        </details>
                    </section>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-violet-50 text-2xl font-bold text-violet-700" aria-hidden="true">+</span>
                        <h3 class="mt-4 font-black text-slate-900">{{ __('No payment methods are configured.') }}</h3>
                        <a class="mt-5 inline-flex rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-800" href="#edit-add-payment-method">{{ __('Add payment method') }}</a>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
@endsection
