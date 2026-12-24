@extends('support.page')
@section('title', __('Contact'))
@section('meta_description', __('Contact CyberTech customer support.'))
@section('page_title', __('Contact support'))
@section('content')
    <p>{{ __('For order, delivery, payment or product questions, contact the support team using the channels below.') }}</p>
    <div class="grid gap-3 sm:grid-cols-2">
        @if ($supportEmail)
            <a class="rounded-2xl bg-slate-50 p-4 transition hover:-translate-y-0.5 hover:bg-violet-50" href="mailto:{{ $supportEmail }}">
                <p class="text-xs font-bold text-slate-500">{{ __('Email') }}</p>
                <p class="mt-1 font-bold text-slate-950">{{ $supportEmail }}</p>
            </a>
        @endif
        <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs font-bold text-slate-500">{{ __('Support hours') }}</p><p class="mt-1 font-bold text-slate-950">{{ __('Saturday–Thursday, 10:00–18:00') }}</p></div>
        @if ($whatsappUrl)
            <a class="flex items-center gap-3 rounded-2xl bg-emerald-50 p-4 transition hover:-translate-y-0.5 hover:bg-emerald-100" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                <span class="grid size-10 place-items-center rounded-xl bg-emerald-600 text-sm font-black text-white">WA</span>
                <span><span class="block text-xs font-bold text-emerald-700">{{ __('WhatsApp') }}</span><span class="mt-1 block font-bold text-slate-950">{{ __('Chat on WhatsApp') }}</span></span>
            </a>
        @endif
        @if ($telegramUrl)
            <a class="flex items-center gap-3 rounded-2xl bg-sky-50 p-4 transition hover:-translate-y-0.5 hover:bg-sky-100" href="{{ $telegramUrl }}" target="_blank" rel="noopener noreferrer">
                <span class="grid size-10 place-items-center rounded-xl bg-sky-600 text-sm font-black text-white">TG</span>
                <span><span class="block text-xs font-bold text-sky-700">{{ __('Telegram') }}</span><span class="mt-1 block font-bold text-slate-950">{{ __('Chat on Telegram') }}</span></span>
            </a>
        @endif
    </div>
    @if (session('status'))<p class="rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>@endif
    @if ($errors->any())<p class="rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</p>@endif
    <form method="POST" action="{{ route('contact.submit') }}" class="grid gap-4 rounded-2xl border border-slate-200 p-5">
        @csrf
        <label class="text-sm font-bold text-slate-950">{{ __('Name') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="name" value="{{ old('name') }}" required></label>
        <label class="text-sm font-bold text-slate-950">{{ __('Email') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="email" type="email" value="{{ old('email') }}" required></label>
        <label class="text-sm font-bold text-slate-950">{{ __('Message') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="message" rows="5" required>{{ old('message') }}</textarea></label>
        <button class="rounded-xl bg-violet-700 px-4 py-3 font-bold text-white" type="submit">{{ __('Send request') }}</button>
    </form>
@endsection
