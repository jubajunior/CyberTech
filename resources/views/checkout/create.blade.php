<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Checkout') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="checkout-page-shell mx-auto max-w-7xl px-4 pt-8 pb-32 sm:px-6 sm:pt-12 sm:pb-32 md:pb-12 lg:px-8">
        <header class="checkout-hero relative isolate mb-6 overflow-hidden rounded-[2rem] border border-violet-100 p-5 shadow-xl shadow-violet-950/5 sm:p-8 lg:p-10">
            <span class="checkout-hero-orb checkout-hero-orb-one" aria-hidden="true"></span>
            <span class="checkout-hero-orb checkout-hero-orb-two" aria-hidden="true"></span>
            <div class="relative z-10 grid items-center gap-7 xl:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] xl:gap-10">
                <div>
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/80 bg-white/80 px-3 py-1.5 text-xs font-black uppercase tracking-[0.16em] text-violet-800 shadow-sm backdrop-blur">
                        <svg class="size-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 3 19 6v5c0 4.5-2.8 7.7-7 10-4.2-2.3-7-5.5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                        {{ __('Secure checkout') }}
                    </p>
                    <h1 class="mt-4  font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Checkout') }}</h1>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">{{ __('Guest checkout') }} · {{ __('No account required. Enter your delivery details below.') }}</p>
                </div>

                <div class="checkout-stepper rounded-2xl border border-white/80 bg-white/75 p-4 shadow-lg shadow-violet-950/5 backdrop-blur sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">{{ __('Checkout progress') }}</p>
                        <span class="checkout-progress-status text-xs font-bold text-amber-700" data-checkout-status data-ready-text="{{ __('Ready to place order') }}" data-pending-text="{{ __('Complete required details') }}" aria-live="polite">{{ __('Complete required details') }}</span>
                    </div>
                    <div class="relative mt-5 px-2">
                        <div class="checkout-progress-track absolute inset-x-7 top-4 h-1 rounded-full bg-slate-200" role="progressbar" aria-label="{{ __('Checkout progress') }}" aria-valuemin="0" aria-valuemax="3" aria-valuenow="0" data-checkout-progress>
                            <span class="checkout-progress-fill block h-full rounded-full" data-checkout-progress-bar></span>
                        </div>
                        <div class="relative grid grid-cols-3 gap-1">
                            <div class="checkout-step-node" data-checkout-step-node="1">
                                <span class="checkout-step-number" data-checkout-step="1">1</span>
                                <span class="checkout-step-label">{{ __('Contact details') }}</span>
                            </div>
                            <div class="checkout-step-node" data-checkout-step-node="2">
                                <span class="checkout-step-number" data-checkout-step="2">2</span>
                                <span class="checkout-step-label">{{ __('Delivery address') }}</span>
                            </div>
                            <div class="checkout-step-node" data-checkout-step-node="3">
                                <span class="checkout-step-number" data-checkout-step="3">3</span>
                                <span class="checkout-step-label">{{ __('Payment') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <form id="coupon-form" method="POST" action="{{ route('coupon.apply') }}" class="hidden" data-coupon-form>
            @csrf
        </form>
        <form id="remove-coupon-form" method="POST" action="{{ route('coupon.remove') }}" class="hidden" data-coupon-remove-form>
            @csrf
            @method('DELETE')
        </form>

        @php
            $selectedDivision = old('division', auth()->user()?->division);
            $selectedDistrict = old('district', auth()->user()?->district);
            $selectedAreaName = old('area_name', auth()->user()?->area_name);
            $labelKey = app()->getLocale() === 'bn' ? 'label_bn' : 'label';
        @endphp

        <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]" data-checkout-location>
            @csrf
            <div class="space-y-5">
                <section class="checkout-panel checkout-panel-contact rounded-3xl border border-violet-100 bg-white p-5 shadow-sm sm:p-7" data-checkout-section="contact">
                    <div class="flex items-center gap-3">
                        <span class="checkout-section-icon grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-sm font-black text-white shadow-lg shadow-violet-700/20">1</span>
                        <div>
                            <h2 class="text-lg font-black">{{ __('Contact details') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('We will use these details for order updates.') }}</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-bold">
                            {{ __('Full name') }}
                            <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" autocomplete="name" required>
                        </label>
                        <label class="block text-sm font-bold">
                            {{ __('Mobile number') }}
                            <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone ?? '') }}" inputmode="tel" autocomplete="tel" placeholder="01700000000" required>
                        </label>
                    </div>
                </section>

                @if ($requiresPhysicalDelivery)
                <section class="checkout-panel checkout-panel-address rounded-3xl border border-cyan-100 bg-white p-5 shadow-sm sm:p-7" data-checkout-section="address">
                    <div class="flex items-center gap-3">
                        <span class="checkout-section-icon grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-cyan-600 to-blue-600 text-sm font-black text-white shadow-lg shadow-cyan-700/20">2</span>
                        <div>
                            <h2 class="text-lg font-black">{{ __('Delivery address') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('Choose your division, district and delivery area.') }}</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-bold">
                            {{ __('Division') }}
                            <select class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="division" data-location-division required>
                                <option value="" disabled @selected(! $selectedDivision)>{{ __('Select division') }}</option>
                                @foreach ($locationOptions as $divisionKey => $division)
                                    <option value="{{ $divisionKey }}" @selected($selectedDivision === $divisionKey)>{{ $division[$labelKey] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-sm font-bold">
                            {{ __('District') }}
                            <select class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 disabled:bg-slate-100 disabled:text-slate-400" name="district" data-location-district data-placeholder="{{ __('Select district') }}" data-selected="{{ $selectedDistrict }}" @disabled(! $selectedDivision) required>
                                <option value="" disabled @selected(! $selectedDistrict)>{{ __('Select district') }}</option>
                                @if ($selectedDivision && isset($locationOptions[$selectedDivision]))
                                    @foreach ($locationOptions[$selectedDivision]['districts'] as $districtKey => $district)
                                        <option value="{{ $districtKey }}" @selected($selectedDistrict === $districtKey)>{{ $district[$labelKey] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </label>
                        <label class="block text-sm font-bold">
                            {{ __('Upazila / Area') }}
                            <select class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 disabled:bg-slate-100 disabled:text-slate-400" name="area_name" data-location-area-name data-placeholder="{{ __('Select upazila or area') }}" data-selected="{{ $selectedAreaName }}" @disabled(! $selectedDistrict) required>
                                <option value="" disabled @selected(! $selectedAreaName)>{{ __('Select upazila or area') }}</option>
                                @if ($selectedDistrict && isset($locationOptions[$selectedDivision]['districts'][$selectedDistrict]))
                                    @foreach ($locationOptions[$selectedDivision]['districts'][$selectedDistrict]['upazilas'] as $upazila)
                                        <option value="{{ $upazila }}" @selected($selectedAreaName === $upazila)>{{ $upazila }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </label>
                        <label class="block text-sm font-bold sm:col-span-2">
                            {{ __('House / Street address') }}
                            <textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="house_street" rows="3" placeholder="{{ __('House number, building and street name') }}" required>{{ old('house_street', auth()->user()?->house_street) }}</textarea>
                        </label>
                    </div>
                </section>
                @endif

                @php($digitalServices = collect($cart)->pluck('service')->filter())
                @if ($digitalServices->isNotEmpty())
                    <section class="rounded-3xl border border-violet-100 bg-white p-5 shadow-sm sm:p-7" data-checkout-section="requirements">
                        <div class="flex items-center gap-3">
                            <span class="grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-sm font-black text-white">2</span>
                            <div>
                                <h2 class="text-lg font-black">{{ __('Digital service requirements') }}</h2>
                                <p class="text-xs text-slate-500">{{ __('Provide the information needed to complete your digital services.') }}</p>
                            </div>
                        </div>
                        <div class="mt-5 space-y-5">
                            @foreach ($digitalServices as $service)
                                @if ($service->requirements->isNotEmpty())
                                    <fieldset class="rounded-2xl border border-slate-200 p-4">
                                        <legend class="px-2 text-sm font-black text-slate-950">{{ $service->translated('title') }}</legend>
                                        <div class="grid gap-4 sm:grid-cols-2">
                                            @foreach ($service->requirements as $requirement)
                                                @php($savedRequirements = session('service_requirements.'.$service->id, []))
                                                @php($savedValue = $savedRequirements[$requirement->id] ?? null)
                                                <label class="block text-sm font-bold text-slate-700">
                                                    {{ $requirement->label }}
                                                    @if ($requirement->is_required)<span class="text-rose-600">*</span>@endif
                                                    @if ($requirement->field_type === 'file')
                                                        <input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-3 file:me-3 file:rounded-lg file:border-0 file:bg-violet-100 file:px-3 file:py-2 file:text-xs file:font-bold file:text-violet-700" name="requirements[{{ $service->id }}][{{ $requirement->id }}]" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.odt,.ods,.odp" @required($requirement->is_required)>
                                                        <span class="mt-1 block text-xs font-medium text-slate-500">{{ __('Images, PDF, and Office documents; maximum size 10 MB.') }}</span>
                                                    @elseif ($requirement->field_type === 'textarea')
                                                        <textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-3" name="requirements[{{ $service->id }}][{{ $requirement->id }}]" rows="4" maxlength="2000" @required($requirement->is_required)>{{ old('requirements.'.$service->id.'.'.$requirement->id, $savedValue) }}</textarea>
                                                    @else
                                                        <input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-3" name="requirements[{{ $service->id }}][{{ $requirement->id }}]" type="{{ $requirement->field_type === 'phone' ? 'tel' : $requirement->field_type }}" value="{{ old('requirements.'.$service->id.'.'.$requirement->id, $savedValue) }}" maxlength="2000" @required($requirement->is_required)>
                                                    @endif
                                                </label>
                                                @error('requirements.'.$service->id.'.'.$requirement->id)<p class="text-xs font-bold text-rose-600">{{ $message }}</p>@enderror
                                            @endforeach
                                        </div>
                                    </fieldset>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endif

                <fieldset class="checkout-panel checkout-panel-payment rounded-3xl border border-amber-100 bg-white p-4 shadow-sm sm:p-5" data-checkout-section="payment">
                    <legend class="sr-only">{{ __('Payment category') }}</legend>
                    <div class="flex items-center gap-3">
                        <span class="checkout-section-icon grid size-10 place-items-center rounded-xl bg-gradient-to-br from-amber-500 to-rose-500 text-sm font-black text-white shadow-lg shadow-rose-700/15">3</span>
                        <div>
                            <h2 class="text-lg font-black">{{ __('Payment category') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('Select how you want to pay.') }}</p>
                        </div>
                    </div>
                    @php($selectedPaymentMethod = $paymentMethods->firstWhere('code', old('payment_method')) ?? $paymentMethods->first())
                    @if ($requiresAdvancePayment)
                        <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2.5 text-xs font-semibold leading-5 text-amber-900" role="status">{{ __('Cash on delivery is unavailable because your cart contains an item that requires advance payment.') }}</p>
                    @endif
                    <div class="mt-4 grid grid-cols-2 gap-2.5">
                        @foreach ($paymentMethods as $paymentMethod)
                            <label class="checkout-payment-choice min-w-0 cursor-pointer">
                                <input class="peer sr-only" type="radio" name="payment_method" value="{{ $paymentMethod->code }}" data-payment-label="{{ $paymentMethod->localizedName() }}" data-payment-requires-proof="{{ $paymentMethod->requires_proof ? 'true' : 'false' }}" aria-controls="payment-details-panel" @checked($selectedPaymentMethod?->code === $paymentMethod->code) required>
                                <span class="flex min-h-[4.25rem] min-w-0 items-center gap-2.5 rounded-xl border-2 border-slate-200 bg-white p-2.5 transition peer-checked:border-violet-600 peer-checked:bg-violet-50 peer-focus-visible:ring-4 peer-focus-visible:ring-violet-200">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-violet-700 to-fuchsia-600 text-xs font-black text-white">{{ mb_strtoupper(mb_substr($paymentMethod->localizedName(), 0, 2)) }}</span>
                                    <span class="min-w-0 pe-4">
                                        <span class="block break-words text-xs font-black leading-4 sm:text-sm">{{ $paymentMethod->localizedName() }}</span>
                                        <span class="mt-1 block text-[10px] leading-4 text-slate-500">{{ __('Select to view details') }}</span>
                                    </span>
                                </span>
                                <span class="checkout-payment-check" aria-hidden="true">✓</span>
                            </label>
                        @endforeach
                    </div>
                    @if ($paymentMethods->isEmpty())
                        <p class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs font-semibold leading-5 text-rose-800" role="alert">{{ __('No payment methods are currently available for this cart. Please contact support before placing your order.') }}</p>
                    @endif
                    <div id="payment-details-panel" class="mt-4 grid gap-4 rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-lime-50 p-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] sm:p-4" data-payment-details-panel role="region" aria-labelledby="payment-details-heading" aria-live="polite" hidden>
                        <h3 id="payment-details-heading" class="flex items-center gap-2 text-sm font-black text-emerald-950 sm:col-span-2">
                            <span class="grid size-7 place-items-center rounded-lg bg-emerald-100 text-emerald-800" aria-hidden="true">i</span>
                            {{ __('Payment details') }}
                        </h3>
                        <div class="space-y-5">
                            @foreach ($paymentMethods as $paymentMethod)
                                <div class="space-y-3" data-payment-details-method="{{ $paymentMethod->code }}" hidden>
                                    <h3 class="font-black text-emerald-950">{{ $paymentMethod->localizedName() }}</h3>
                                    <p class="text-sm leading-6 text-slate-600">{{ $paymentMethod->localizedDescription() }}</p>
                                    @if ($paymentMethod->qrImageUrl())
                                        <img class="mx-auto max-h-[34rem] w-full rounded-2xl border border-emerald-100 bg-white object-contain p-2 shadow-sm" src="{{ $paymentMethod->qrImageUrl() }}" alt="{{ __('QR code for :method', ['method' => $paymentMethod->localizedName()]) }}">
                                    @endif
                                    @if ($paymentMethod->payment_number)
                                        <div class="rounded-2xl border border-emerald-200 bg-white p-4" data-payment-number-card>
                                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('Payment number') }}</p>
                                            <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                                                <strong class="text-xl text-slate-950">{{ $paymentMethod->payment_number }}</strong>
                                                <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-800" type="button" data-copy-payment-number="{{ $paymentMethod->payment_number }}" data-copy-success-text="{{ __('Number copied.') }}" data-copy-failure-text="{{ __('Unable to copy the number. Please copy it manually.') }}">{{ __('Copy number') }}</button>
                                            </div>
                                            <p class="mt-2 text-sm font-semibold text-emerald-700" data-copy-payment-feedback role="status" aria-live="polite"></p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="space-y-3" data-payment-proof-container hidden>
                            <label class="block text-sm font-bold text-slate-800" for="payment-proof">
                                {{ __('Upload payment screenshot') }}
                                <input class="mt-2 block w-full rounded-xl border border-emerald-200 bg-white p-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-100 file:px-3 file:py-2 file:font-bold file:text-emerald-900" id="payment-proof" name="payment_proof" type="file" accept="image/jpeg,image/png,image/webp" data-payment-proof disabled>
                            </label>
                            <p class="text-xs leading-5 text-slate-500">{{ __('JPG, PNG, or WEBP. Maximum file size: 5 MB.') }}</p>
                            @error('payment_proof')
                                <p class="text-sm font-bold text-rose-700">{{ $message }}</p>
                            @enderror
                            <img class="hidden max-h-64 w-full rounded-2xl border border-slate-200 bg-white object-contain p-2" src="" alt="{{ __('Preview of selected screenshot') }}" data-payment-proof-preview hidden>
                        </div>
                    </div>
                </fieldset>
            </div>

            @php($itemCount = array_sum(array_column($cart, 'quantity')))
            <aside class="checkout-summary h-fit rounded-3xl border border-white bg-white/90 p-5 shadow-xl shadow-violet-950/10 backdrop-blur lg:sticky lg:top-28 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-violet-600 to-cyan-500 text-white shadow-lg shadow-violet-700/20">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20.5 8H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/></svg>
                        </span>
                        <h2 class="text-lg font-black">{{ __('Order summary') }}</h2>
                    </div>
                    <span class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-black text-violet-800">{{ $itemCount }} {{ __('Products') }}</span>
                </div>
                <div class="mt-5 space-y-3">
                    @foreach ($cart as $item)
                        @php($serviceTitle = $item['service']?->translated('title'))
                        <div class="checkout-summary-item flex items-center gap-3 rounded-2xl border border-slate-100 bg-white/80 p-3" data-checkout-summary-item>
                            <div class="grid aspect-video w-20 shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-violet-50 via-white to-cyan-50">
                                @php($serviceMedia = $item['service']?->media->first())
                                @if ($item['product'] && $item['product']->image_url)
                                    <img class="size-full object-contain p-1" src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" loading="lazy">
                                @elseif ($serviceMedia?->youtubeThumbnailUrl())
                                    <img class="size-full object-cover" src="{{ $serviceMedia->youtubeThumbnailUrl() }}" alt="{{ $serviceTitle }}" loading="lazy">
                                @elseif ($serviceMedia?->imageUrl())
                                    <img class="size-full object-cover" src="{{ $serviceMedia->imageUrl() }}" alt="{{ $serviceTitle }}" loading="lazy">
                                @elseif ($serviceMedia?->isGooglePhotosLink())
                                    <a class="grid size-full place-items-center text-center text-[10px] font-bold text-violet-800" href="{{ $serviceMedia->media_url }}" target="_blank" rel="noopener noreferrer">{{ __('Google Photos link') }} ↗</a>
                                @elseif ($item['service'] && $item['service']->bannerImageUrl())
                                    <img class="size-full object-cover" src="{{ $item['service']->bannerImageUrl() }}" alt="{{ $serviceTitle }}" loading="lazy">
                                @else
                                    <svg class="size-6 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                @if ($item['product'])
                                    <p class="line-clamp-2 text-sm font-bold text-slate-800">{{ $item['product']->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $item['quantity'] }} × ৳{{ number_format((float) $item['product']->price, 2) }}</p>
                                @else
                                    <p class="line-clamp-2 text-sm font-bold text-slate-800">{{ $serviceTitle }}</p>
                                    <p class="mt-1 text-xs text-violet-600">{{ __('Digital service') }}</p>
                                @endif
                            </div>
                            <strong class="shrink-0 text-sm text-violet-900">৳{{ number_format($item['subtotal'], 2) }}</strong>
                        </div>
                    @endforeach
                </div>
                @php($subtotal = array_sum(array_column($cart, 'subtotal')))
                <div class="mt-5 border-t border-slate-100 pt-5 text-sm">
                    <div class="flex justify-between"><span>{{ __('Subtotal') }}</span><strong>৳{{ number_format($subtotal, 2) }}</strong></div>
                    <div class="mt-2 flex justify-between text-emerald-700" data-coupon-discount-row @hidden($discount <= 0)>
                        <span>{{ __('Discount') }}</span>
                        <strong data-coupon-discount>-৳{{ number_format($discount, 2) }}</strong>
                    </div>
                    @php($checkoutShipping = $requiresPhysicalDelivery ? 100 : 0)
                    <div class="mt-2 flex justify-between"><span>{{ __('Shipping') }}</span><strong>৳{{ number_format($checkoutShipping, 2) }}</strong></div>
                    <div class="mt-4 flex justify-between border-t border-slate-100 pt-4 text-lg"><strong>{{ __('Total') }}</strong><strong data-coupon-total>৳{{ number_format(max(0, $subtotal - $discount) + $checkoutShipping, 2) }}</strong></div>
                </div>

                @if ($requiresPhysicalDelivery)
                <div class="checkout-address-preview mt-5 rounded-2xl border border-cyan-100 bg-gradient-to-br from-cyan-50/80 to-violet-50/80 p-4">
                    <p class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-cyan-800">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        {{ __('Delivery address') }}
                    </p>
                    <p class="mt-2 text-sm font-semibold leading-6 text-slate-700" data-address-preview></p>
                    <p class="mt-2 text-xs leading-5 text-slate-500" data-address-preview-empty>{{ __('Your address preview will appear here.') }}</p>
                </div>
                @else
                <div class="mt-5 rounded-2xl border border-violet-100 bg-violet-50/70 p-4 text-xs leading-5 text-violet-800">
                    {{ __('No delivery address is required for a digital-only order.') }}
                </div>
                @endif

                <div class="mt-3 flex items-center justify-between gap-3 rounded-xl border border-violet-100 bg-violet-50/70 px-4 py-3 text-xs">
                    <span class="font-bold text-slate-500">{{ __('Payment method') }}</span>
                    <strong class="text-right text-violet-900" data-selected-payment>{{ $selectedPaymentMethod?->localizedName() ?? __('No payment methods available') }}</strong>
                </div>

                <div class="checkout-coupon-row mt-5 flex gap-2 rounded-2xl border border-dashed border-violet-200 bg-violet-50/60 p-2">
                    <input class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3 py-2.5 text-sm" name="code" form="coupon-form" value="{{ old('code', session('coupon_code')) }}" placeholder="{{ __('Coupon code') }}" data-coupon-code>
                    <button class="checkout-coupon-button rounded-xl px-4 py-2.5 text-sm font-bold text-white" type="submit" form="coupon-form" data-coupon-apply data-applied-text="{{ __('Coupon applied.') }}">{{ __('Apply') }}</button>
                </div>
                <button class="mt-3 rounded-lg px-2 py-1 text-xs font-bold text-violet-700 transition hover:bg-violet-50 hover:text-fuchsia-700" type="submit" form="remove-coupon-form" data-coupon-remove data-removed-text="{{ __('Coupon removed.') }}" data-remove-label="{{ __('Remove :code', ['code' => '__CODE__']) }}" @hidden(! $coupon)>{{ $coupon ? __('Remove :code', ['code' => $coupon->code]) : '' }}</button>

                <button class="checkout-place-order mt-6 flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3.5 font-black text-white shadow-lg shadow-violet-700/20 transition hover:-translate-y-0.5 disabled:cursor-not-allowed disabled:opacity-50" type="submit" data-place-order @disabled($paymentMethods->isEmpty())>
                    <span data-place-order-label>{{ __('Place order') }}</span>
                    <span class="hidden items-center gap-2" data-place-order-pending>
                        <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        {{ __('Placing your order...') }}
                    </span>
                </button>
                <p class="mt-3 text-center text-xs leading-5 text-slate-500">{{ __('By placing your order, you confirm your delivery details.') }}</p>
            </aside>
        </form>
    </main>

    <script type="application/json" data-location-options>@json($locationOptions)</script>
</body>
</html>
