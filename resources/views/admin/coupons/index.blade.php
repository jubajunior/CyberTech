@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Coupons'))
@section('breadcrumb', __('Coupons'))

@section('content')
    <main class="p-5 sm:p-8">
        <div class="mx-auto max-w-7xl">
            <h1 class="text-2xl font-black">{{ __('Coupons & campaigns') }}</h1>
            @if (session('status'))<p class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>@endif
            <form method="POST" action="{{ route('admin.coupons.store') }}" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 md:grid-cols-3">
                @csrf
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="code" placeholder="{{ __('Code') }}" required>
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="name" placeholder="{{ __('Campaign name') }}" required>
                <select class="rounded-xl border border-slate-300 px-3 py-2" name="type"><option value="percentage">{{ __('Percentage') }}</option><option value="fixed">{{ __('Fixed amount') }}</option></select>
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="value" type="number" step="0.01" min="0" placeholder="{{ __('Value') }}" required>
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="minimum_order" type="number" step="0.01" min="0" placeholder="{{ __('Minimum order') }}">
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="maximum_discount" type="number" step="0.01" min="0" placeholder="{{ __('Maximum discount') }}">
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="usage_limit" type="number" min="1" placeholder="{{ __('Usage limit') }}">
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="starts_at" type="datetime-local">
                <input class="rounded-xl border border-slate-300 px-3 py-2" name="expires_at" type="datetime-local">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> {{ __('Active') }}</label>
                <button class="rounded-xl bg-violet-700 px-4 py-2 text-sm font-bold text-white md:col-span-3" type="submit">{{ __('Create coupon') }}</button>
            </form>
            @if ($errors->any())<p class="mt-4 rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</p>@endif
            <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
                <table class="w-full min-w-[800px] text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">{{ __('Code') }}</th><th class="p-4">{{ __('Campaign') }}</th><th class="p-4">{{ __('Value') }}</th><th class="p-4">{{ __('Usage') }}</th><th class="p-4">{{ __('Status') }}</th><th class="p-4">{{ __('Actions') }}</th></tr></thead>
                    <tbody>
                        @forelse ($coupons as $coupon)
                            <tr class="border-t border-slate-100">
                                <td class="p-4 font-black">{{ $coupon->code }}</td><td class="p-4">{{ $coupon->name }}</td>
                                <td class="p-4">{{ $coupon->type === 'percentage' ? $coupon->value.'%' : '৳'.$coupon->value }}</td>
                                <td class="p-4">{{ $coupon->used_count }}{{ $coupon->usage_limit ? ' / '.$coupon->usage_limit : '' }}</td>
                                <td class="p-4">{{ $coupon->is_active ? __('Active') : __('Inactive') }}</td>
                                <td class="p-4"><form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}">@csrf @method('DELETE')<button class="font-bold text-rose-600" type="submit">{{ __('Delete') }}</button></form></td>
                            </tr>
                        @empty
                            <tr><td class="p-6 text-slate-500" colspan="6">{{ __('No coupons yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $coupons->links() }}</div>
        </div>
    </main>
@endsection
