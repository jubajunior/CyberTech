@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Payment methods'))
@section('breadcrumb', __('Payment methods'))

@section('content')
    <main class="mx-auto max-w-7xl space-y-8 p-5 sm:p-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Checkout settings') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Payment methods') }}</h1>
            <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-500">{{ __('Manage checkout payment options, customer instructions, proof requirements, and display order. Deactivate methods to preserve historical order records.') }}</p>
        </header>

        <section class="rounded-2xl border border-violet-100 bg-violet-50/70 p-5">
            <h2 class="text-lg font-black text-slate-900">{{ __('Add payment method') }}</h2>
            <form class="mt-5 grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6" method="POST" action="{{ route('admin.payment-methods.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold text-slate-700">
                        {{ __('Method code') }}
                        <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="code" value="{{ old('code') }}" placeholder="mobile_wallet" pattern="[a-z][a-z0-9_-]*" maxlength="50" required>
                        <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('Use lowercase letters, numbers, underscores, or hyphens. The code cannot be changed after creation.') }}</span>
                        @error('code')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                    </label>
                    <label class="text-sm font-bold text-slate-700">
                        {{ __('Payment number') }}
                        <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="payment_number" value="{{ old('payment_number') }}" maxlength="50">
                        @error('payment_number')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                    </label>
                </div>

                <div class="grid gap-4 lg:grid-cols-3">
                    @foreach (['en' => __('English'), 'bn' => __('Bangla'), 'ar' => __('Arabic')] as $locale => $localeName)
                        <fieldset class="grid content-start gap-3 rounded-xl border border-slate-200 p-4">
                            <legend class="px-1 text-sm font-black text-slate-800">{{ $localeName }}</legend>
                            <label class="text-sm font-semibold text-slate-700">
                                {{ __('Name') }}
                                <input class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5" name="name[{{ $locale }}]" value="{{ old('name.'.$locale) }}" maxlength="100" required>
                                @error('name.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                            </label>
                            <label class="text-sm font-semibold text-slate-700">
                                {{ __('Customer instructions') }}
                                <textarea class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5" name="description[{{ $locale }}]" rows="4" maxlength="500" required>{{ old('description.'.$locale) }}</textarea>
                                @error('description.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                            </label>
                        </fieldset>
                    @endforeach
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold text-slate-700">
                        {{ __('QR image') }}
                        <input class="mt-2 block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:font-bold file:text-violet-800" name="qr_image" type="file" accept="image/jpeg,image/png,image/webp">
                        <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('JPG, PNG, or WEBP. Maximum file size: 5 MB.') }}</span>
                        @error('qr_image')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                    </label>
                    <label class="text-sm font-bold text-slate-700">
                        {{ __('Display order') }}
                        <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" max="65535" value="{{ old('sort_order', 100) }}" required>
                        @error('sort_order')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                    </label>
                </div>

                <div class="flex flex-wrap gap-5">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                        <input type="hidden" name="requires_proof" value="0">
                        <input class="rounded border-slate-300 text-violet-700" type="checkbox" name="requires_proof" value="1" @checked(old('requires_proof'))>
                        {{ __('Require payment proof') }}
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                        <input type="hidden" name="is_active" value="0">
                        <input class="rounded border-slate-300 text-violet-700" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        {{ __('Active at checkout') }}
                    </label>
                </div>

                <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Add payment method') }}</button>
            </form>
        </section>

        <section class="space-y-5">
            <div>
                <h2 class="text-xl font-black text-slate-950">{{ __('Configured methods') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Payment codes remain stable so past orders keep their original method.') }}</p>
            </div>

            @forelse ($paymentMethods as $paymentMethod)
                @php($fieldPrefix = 'payment_methods.'.$paymentMethod->id)
                <form class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" method="POST" action="{{ route('admin.payment-methods.update', $paymentMethod) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">{{ $paymentMethod->localizedName() }}</h3>
                            <p class="mt-1 text-xs font-semibold text-slate-400">{{ __('Code') }}: <code class="rounded bg-slate-100 px-1.5 py-0.5 text-slate-700">{{ $paymentMethod->code }}</code></p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $paymentMethod->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $paymentMethod->is_active ? __('Active') : __('Inactive') }}</span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold text-slate-700">
                            {{ __('Payment number') }}
                            <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="payment_methods[{{ $paymentMethod->id }}][payment_number]" value="{{ old($fieldPrefix.'.payment_number', $paymentMethod->payment_number) }}" maxlength="50">
                            @error($fieldPrefix.'.payment_number')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                        </label>
                        <label class="text-sm font-bold text-slate-700">
                            {{ __('Display order') }}
                            <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="payment_methods[{{ $paymentMethod->id }}][sort_order]" type="number" min="0" max="65535" value="{{ old($fieldPrefix.'.sort_order', $paymentMethod->sort_order) }}" required>
                            @error($fieldPrefix.'.sort_order')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                        </label>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-3">
                        @foreach (['en' => __('English'), 'bn' => __('Bangla'), 'ar' => __('Arabic')] as $locale => $localeName)
                            <fieldset class="grid content-start gap-3 rounded-xl border border-slate-200 p-4">
                                <legend class="px-1 text-sm font-black text-slate-800">{{ $localeName }}</legend>
                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('Name') }}
                                    <input class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5" name="payment_methods[{{ $paymentMethod->id }}][name][{{ $locale }}]" value="{{ old($fieldPrefix.'.name.'.$locale, $paymentMethod->name[$locale] ?? '') }}" maxlength="100" required>
                                    @error($fieldPrefix.'.name.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                </label>
                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('Customer instructions') }}
                                    <textarea class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5" name="payment_methods[{{ $paymentMethod->id }}][description][{{ $locale }}]" rows="4" maxlength="500" required>{{ old($fieldPrefix.'.description.'.$locale, $paymentMethod->description[$locale] ?? '') }}</textarea>
                                    @error($fieldPrefix.'.description.'.$locale)<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                                </label>
                            </fieldset>
                        @endforeach
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="space-y-3">
                            @if ($paymentMethod->qrImageUrl())
                                <img class="max-h-48 rounded-xl border border-slate-200 bg-white p-2 object-contain" src="{{ $paymentMethod->qrImageUrl() }}" alt="{{ __('QR code for :method', ['method' => $paymentMethod->localizedName()]) }}">
                                <label class="inline-flex items-center gap-2 text-sm font-semibold text-rose-700">
                                    <input type="hidden" name="payment_methods[{{ $paymentMethod->id }}][remove_qr_image]" value="0">
                                    <input class="rounded border-slate-300 text-rose-700" type="checkbox" name="payment_methods[{{ $paymentMethod->id }}][remove_qr_image]" value="1">
                                    {{ __('Remove QR image') }}
                                </label>
                            @endif
                            <label class="block text-sm font-bold text-slate-700">
                                {{ __('Replace QR image') }}
                                <input class="mt-2 block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:font-bold file:text-violet-800" name="payment_methods[{{ $paymentMethod->id }}][qr_image]" type="file" accept="image/jpeg,image/png,image/webp">
                                <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('JPG, PNG, or WEBP. Maximum file size: 5 MB.') }}</span>
                                @error($fieldPrefix.'.qr_image')<span class="mt-1 block text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                            </label>
                        </div>
                        <div class="flex flex-col gap-4">
                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <input type="hidden" name="payment_methods[{{ $paymentMethod->id }}][requires_proof]" value="0">
                                <input class="rounded border-slate-300 text-violet-700" type="checkbox" name="payment_methods[{{ $paymentMethod->id }}][requires_proof]" value="1" @checked(old($fieldPrefix.'.requires_proof', $paymentMethod->requires_proof))>
                                {{ __('Require payment proof') }}
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <input type="hidden" name="payment_methods[{{ $paymentMethod->id }}][is_active]" value="0">
                                <input class="rounded border-slate-300 text-violet-700" type="checkbox" name="payment_methods[{{ $paymentMethod->id }}][is_active]" value="1" @checked(old($fieldPrefix.'.is_active', $paymentMethod->is_active))>
                                {{ __('Active at checkout') }}
                            </label>
                            @error($fieldPrefix.'.is_active')<span class="text-xs font-bold text-rose-700">{{ $message }}</span>@enderror
                            <button class="mt-auto self-end rounded-xl bg-slate-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Save changes') }}</button>
                        </div>
                    </div>
                </form>
            @empty
                <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">{{ __('No payment methods are configured.') }}</p>
            @endforelse
        </section>
    </main>
@endsection
