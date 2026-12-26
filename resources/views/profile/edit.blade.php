@extends('layouts.dashboard', ['area' => $area])
@section('title', __('My profile'))
@section('breadcrumb', __('My profile'))

@section('content')
    @php
        $selectedDivision = old('division', $user->division);
        $selectedDistrict = old('district', $user->district);
        $selectedAreaName = old('area_name', $user->area_name);
        $selectedDistricts = $locationOptions[$selectedDivision]['districts'] ?? [];
        $selectedUpazilas = $selectedDistricts[$selectedDistrict]['upazilas'] ?? [];
        $labelKey = app()->getLocale() === 'bn' ? 'label_bn' : 'label';
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Account') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Profile settings') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Manage your account details and password.') }}</p>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5">
                <h2 class="text-lg font-black text-slate-900">{{ __('Personal information') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Update your name and email address.') }}</p>
            </div>
            <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('Name') }}
                    <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="name" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" maxlength="255" required>
                    @error('name')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('Email') }}
                    <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" maxlength="255" required>
                    @error('email')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <div class="sm:col-span-2">
                    <button class="rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-violet-800" type="submit">{{ __('Update') }}</button>
                </div>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5">
                <h2 class="text-lg font-black text-slate-900">{{ __('Delivery address') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('This saved address will prefill checkout.') }}</p>
            </div>
            <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('profile.address.update') }}" data-profile-address>
                @csrf
                @method('PUT')
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('Mobile number') }}
                    <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="phone" value="{{ old('phone', $user->phone) }}" inputmode="tel" autocomplete="tel" maxlength="30" required>
                    @error('phone')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('Division') }}
                    <select class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="division" data-location-division required>
                        <option value="" disabled @selected(! $selectedDivision)>{{ __('Select division') }}</option>
                        @foreach ($locationOptions as $divisionKey => $division)
                            <option value="{{ $divisionKey }}" @selected($selectedDivision === $divisionKey)>{{ $division[$labelKey] }}</option>
                        @endforeach
                    </select>
                    @error('division')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('District') }}
                    <select class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5 disabled:bg-slate-100 disabled:text-slate-400" name="district" data-location-district data-placeholder="{{ __('Select district') }}" data-selected="{{ $selectedDistrict }}" @disabled(! $selectedDivision) required>
                        <option value="" disabled @selected(! $selectedDistrict)>{{ __('Select district') }}</option>
                        @foreach ($selectedDistricts as $districtKey => $district)
                            <option value="{{ $districtKey }}" @selected($selectedDistrict === $districtKey)>{{ $district[$labelKey] }}</option>
                        @endforeach
                    </select>
                    @error('district')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('Upazila / Area') }}
                    <select class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5 disabled:bg-slate-100 disabled:text-slate-400" name="area_name" data-location-area-name data-placeholder="{{ __('Select upazila or area') }}" data-selected="{{ $selectedAreaName }}" @disabled(! $selectedDistrict) required>
                        <option value="" disabled @selected(! $selectedAreaName)>{{ __('Select upazila or area') }}</option>
                        @foreach ($selectedUpazilas as $upazila)
                            <option value="{{ $upazila }}" @selected($selectedAreaName === $upazila)>{{ $upazila }}</option>
                        @endforeach
                    </select>
                    @error('area_name')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                    {{ __('House / Street address') }}
                    <textarea class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="house_street" rows="3" maxlength="255" autocomplete="street-address" required>{{ old('house_street', $user->house_street) }}</textarea>
                    @error('house_street')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <div class="sm:col-span-2">
                    <button class="rounded-xl bg-violet-700 px-5 py-2.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-violet-800" type="submit">{{ __('Save address') }}</button>
                </div>
            </form>
            <script type="application/json" data-profile-location-options>@json($locationOptions)</script>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5">
                <h2 class="text-lg font-black text-slate-900">{{ __('Password and security') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Change your password to keep your account secure.') }}</p>
            </div>
            <form class="grid gap-5 sm:grid-cols-2" method="POST" action="{{ route('profile.password.update') }}">
                @csrf
                @method('PUT')
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('Current password') }}
                    <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="current_password" type="password" autocomplete="current-password" required>
                    @error('current_password')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('New password') }}
                    <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="password" type="password" autocomplete="new-password" minlength="8" required>
                    @error('password')
                        <span class="mt-1 block text-xs font-medium text-rose-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    {{ __('Confirm new password') }}
                    <input class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                </label>
                <div class="sm:col-span-2">
                    <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-slate-700" type="submit">{{ __('Update password') }}</button>
                </div>
            </form>
        </section>
    </div>
@endsection
