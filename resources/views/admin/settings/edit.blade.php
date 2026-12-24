@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('Settings'))
@section('breadcrumb', __('Settings'))

@section('content')
    <main class="mx-auto max-w-3xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Site settings') }}</p>
            <h1 class="mt-1 text-3xl font-black text-slate-950">{{ __('Contact links') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Update WhatsApp and Telegram links shown on the contact page.') }}</p>
        </div>

        @if (session('status'))
            <p class="rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            @method('PUT')

            <label class="text-sm font-bold text-slate-700">
                {{ __('WhatsApp number') }}
                <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" placeholder="+8801700000000" inputmode="tel">
                <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('Country code with digits only, for example +8801700000000.') }}</span>
            </label>

            <label class="text-sm font-bold text-slate-700">
                {{ __('Telegram username') }}
                <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="telegram_username" value="{{ old('telegram_username', $settings->telegram_username) }}" placeholder="@cybertech">
                <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('Use a username like @cybertech or a t.me link.') }}</span>
            </label>

            <label class="text-sm font-bold text-slate-700">
                {{ __('Support email') }}
                <input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="support_email" type="email" value="{{ old('support_email', $settings->support_email) }}" placeholder="support@cybertech.example">
                <span class="mt-1 block text-xs font-normal text-slate-400">{{ __('Email address shown on the contact page.') }}</span>
            </label>

            @if ($errors->any())
                <p class="rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</p>
            @endif

            <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white" type="submit">{{ __('Save settings') }}</button>
        </form>
    </main>
@endsection
