@extends('support.page')
@section('title', 'Contact')
@section('meta_description', 'Contact CyberTech customer support.')
@section('page_title', 'Contact support')
@section('content')
    <p>For order, delivery, payment or product questions, contact the support team using the channels below.</p>
    <div class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs font-bold text-slate-500">Email</p><p class="mt-1 font-bold text-slate-950">support@cybertech.example</p></div>
        <div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs font-bold text-slate-500">Support hours</p><p class="mt-1 font-bold text-slate-950">Saturday–Thursday, 10:00–18:00</p></div>
    </div>
    @if (session('status'))<p class="rounded-xl bg-emerald-50 p-3 text-sm font-bold text-emerald-700">{{ session('status') }}</p>@endif
    @if ($errors->any())<p class="rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</p>@endif
    <form method="POST" action="{{ route('contact.submit') }}" class="grid gap-4 rounded-2xl border border-slate-200 p-5">
        @csrf
        <label class="text-sm font-bold text-slate-950">Name<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="name" value="{{ old('name') }}" required></label>
        <label class="text-sm font-bold text-slate-950">Email<input class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="email" type="email" value="{{ old('email') }}" required></label>
        <label class="text-sm font-bold text-slate-950">Message<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-2.5" name="message" rows="5" required>{{ old('message') }}</textarea></label>
        <button class="rounded-xl bg-violet-700 px-4 py-3 font-bold text-white" type="submit">Send request</button>
    </form>
@endsection
