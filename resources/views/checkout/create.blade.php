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
    <main class="mx-auto max-w-6xl px-4 py-8 sm:py-12">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Secure checkout') }}</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">{{ __('Checkout') }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ __('Guest checkout') }} · {{ __('No account required. Enter your delivery details below.') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold" aria-live="polite">
                <span class="grid size-7 place-items-center rounded-full bg-violet-700 text-white" data-checkout-step="1">1</span>
                <span class="text-violet-700">{{ __('Contact details') }}</span>
                <span class="h-px w-6 bg-slate-300"></span>
                <span class="grid size-7 place-items-center rounded-full bg-slate-200 text-slate-500" data-checkout-step="2">2</span>
                <span class="text-slate-500">{{ __('Delivery address') }}</span>
                <span class="h-px w-6 bg-slate-300"></span>
                <span class="grid size-7 place-items-center rounded-full bg-slate-200 text-slate-500" data-checkout-step="3">3</span>
                <span class="text-slate-500">{{ __('Payment') }}</span>
                <span class="w-full text-xs font-semibold text-slate-400 sm:w-auto" data-checkout-status data-ready-text="{{ __('Ready to place order') }}" data-pending-text="{{ __('Complete required details') }}">{{ __('Complete required details') }}</span>
            </div>
        </div>

        @if ($errors->any())
            <p class="mb-5 rounded-xl bg-rose-50 p-4 text-sm font-semibold text-rose-700">{{ $errors->first() }}</p>
        @endif

        <form id="coupon-form" method="POST" action="{{ route('coupon.apply') }}" class="hidden" data-coupon-form>
            @csrf
        </form>
        <form id="remove-coupon-form" method="POST" action="{{ route('coupon.remove') }}" class="hidden" data-coupon-remove-form>
            @csrf
            @method('DELETE')
        </form>

        @php
            $selectedDivision = old('division');
            $selectedDistrict = old('district');
            $selectedAreaName = old('area_name');
            $labelKey = app()->getLocale() === 'bn' ? 'label_bn' : 'label';
        @endphp

        <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]" data-checkout-location>
            @csrf
            <div class="space-y-5">
                <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition sm:p-7" data-checkout-section="contact">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-violet-50 text-violet-700">1</span>
                        <div>
                            <h2 class="text-lg font-black">{{ __('Contact details') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('We will use these details for order updates.') }}</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold">
                            {{ __('Full name') }}
                            <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" autocomplete="name" required>
                        </label>
                        <label class="text-sm font-bold">
                            {{ __('Mobile number') }}
                            <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="customer_phone" value="{{ old('customer_phone') }}" inputmode="tel" autocomplete="tel" placeholder="01700000000" required>
                        </label>
                    </div>
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition sm:p-7" data-checkout-section="address">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-violet-50 text-violet-700">2</span>
                        <div>
                            <h2 class="text-lg font-black">{{ __('Delivery address') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('Choose your division, district and delivery area.') }}</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold">
                            {{ __('Division') }}
                            <select class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="division" data-location-division required>
                                <option value="" disabled @selected(! $selectedDivision)>{{ __('Select division') }}</option>
                                @foreach ($locationOptions as $divisionKey => $division)
                                    <option value="{{ $divisionKey }}" @selected($selectedDivision === $divisionKey)>{{ $division[$labelKey] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-sm font-bold">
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
                        <label class="text-sm font-bold">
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
                        <label class="text-sm font-bold sm:col-span-2">
                            {{ __('House / Street address') }}
                            <textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10" name="house_street" rows="3" placeholder="{{ __('House number, building and street name') }}" required>{{ old('house_street') }}</textarea>
                        </label>
                    </div>
                </section>

                <fieldset class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    <legend class="sr-only">{{ __('Payment category') }}</legend>
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-violet-50 text-violet-700">3</span>
                        <div>
                            <h2 class="text-lg font-black">{{ __('Payment category') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('Select how you want to pay.') }}</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="payment_method" value="cod" checked required>
                            <span class="flex items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition peer-checked:border-violet-600 peer-checked:bg-violet-50">
                                <span class="grid size-11 place-items-center rounded-xl bg-violet-700 text-lg text-white">৳</span>
                                <span>
                                    <span class="block font-black">{{ __('Cash on delivery') }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ __('Pay when your order arrives.') }}</span>
                                </span>
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="payment_method" value="bangla_qr" required>
                            <span class="flex items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition peer-checked:border-violet-600 peer-checked:bg-violet-50">
                                <span class="grid size-11 place-items-center rounded-xl bg-slate-950 text-sm font-black text-white">QR</span>
                                <span>
                                    <span class="block font-black">{{ __('Bangla QR') }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ __('Pay by scanning a Bangla QR code.') }}</span>
                                </span>
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="payment_method" value="bank" required>
                            <span class="flex items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition peer-checked:border-violet-600 peer-checked:bg-violet-50">
                                <span class="grid size-11 place-items-center rounded-xl bg-blue-700 text-lg font-black text-white">B</span>
                                <span>
                                    <span class="block font-black">{{ __('Bank') }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ __('Pay through a bank transfer.') }}</span>
                                </span>
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="payment_method" value="bkash" required>
                            <span class="flex items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition peer-checked:border-violet-600 peer-checked:bg-violet-50">
                                <span class="grid size-11 place-items-center rounded-xl bg-pink-600 text-sm font-black text-white">bK</span>
                                <span>
                                    <span class="block font-black">{{ __('bKash') }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ __('Pay securely with bKash.') }}</span>
                                </span>
                            </span>
                        </label>
                        <label class="cursor-pointer sm:col-span-2">
                            <input class="peer sr-only" type="radio" name="payment_method" value="nagad" required>
                            <span class="flex items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition peer-checked:border-violet-600 peer-checked:bg-violet-50">
                                <span class="grid size-11 place-items-center rounded-xl bg-orange-600 text-sm font-black text-white">N</span>
                                <span>
                                    <span class="block font-black">{{ __('Nagad') }}</span>
                                    <span class="mt-1 block text-xs text-slate-500">{{ __('Pay securely with Nagad.') }}</span>
                                </span>
                            </span>
                        </label>
                    </div>
                </fieldset>
            </div>

            <aside class="h-fit rounded-3xl border border-slate-200 bg-white p-5 shadow-sm lg:sticky lg:top-28 sm:p-6">
                <h2 class="text-lg font-black">{{ __('Order summary') }}</h2>
                <div class="mt-5 space-y-3">
                    @foreach ($cart as $item)
                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-slate-600">{{ $item['quantity'] }}× {{ $item['product']->name }}</span>
                            <strong>৳{{ number_format($item['subtotal'], 2) }}</strong>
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
                    <div class="mt-2 flex justify-between"><span>{{ __('Shipping') }}</span><strong>৳100.00</strong></div>
                    <div class="mt-4 flex justify-between border-t border-slate-100 pt-4 text-lg"><strong>{{ __('Total') }}</strong><strong data-coupon-total>৳{{ number_format(max(0, $subtotal - $discount) + 100, 2) }}</strong></div>
                </div>

                <div class="mt-5 rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Delivery address') }}</p>
                    <p class="mt-2 text-sm font-semibold text-slate-700" data-address-preview></p>
                    <p class="mt-2 text-xs text-slate-400" data-address-preview-empty>{{ __('Your address preview will appear here.') }}</p>
                </div>

                <div class="mt-5 flex gap-2">
                    <input class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3 py-2.5 text-sm" name="code" form="coupon-form" value="{{ old('code', session('coupon_code')) }}" placeholder="{{ __('Coupon code') }}" data-coupon-code>
                    <button class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white" type="submit" form="coupon-form" data-coupon-apply data-applied-text="{{ __('Coupon applied.') }}">{{ __('Apply') }}</button>
                </div>
                <p class="mt-2 text-xs text-rose-600" data-coupon-error @hidden(! $errors->has('code'))>{{ $errors->first('code') }}</p>
                <p class="mt-2 text-xs font-bold text-emerald-700" data-coupon-status @hidden(! session('status'))>{{ session('status') }}</p>
                <button class="mt-3 text-xs font-bold text-violet-700" type="submit" form="remove-coupon-form" data-coupon-remove data-removed-text="{{ __('Coupon removed.') }}" data-remove-label="{{ __('Remove :code', ['code' => '__CODE__']) }}" @hidden(! $coupon)>{{ $coupon ? __('Remove :code', ['code' => $coupon->code]) : '' }}</button>

                <button class="mt-6 w-full rounded-xl bg-violet-700 px-5 py-3.5 font-black text-white shadow-lg shadow-violet-700/20 transition hover:-translate-y-0.5 hover:bg-violet-800" type="submit" data-place-order data-submit-label="{{ __('Place order') }}">{{ __('Place order') }}</button>
                <p class="mt-3 text-center text-xs text-slate-400">{{ __('By placing your order, you confirm your delivery details.') }}</p>
            </aside>
        </form>
    </main>

    <script type="application/json" data-location-options>@json($locationOptions)</script>
</body>
</html>
