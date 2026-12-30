@extends('layouts.auth')

@section('title', __('লগ ইন'))

@section('content')
    <div class="mb-7" data-auth-heading>
        <p class="mb-3 inline-flex items-center gap-2 text-sm font-black text-violet-700"><span class="size-2 rounded-full bg-emerald-500 shadow-[0_0_0_5px_rgba(16,185,129,.10)]"></span>{{ __('আবার স্বাগতম') }}</p>
        <h2 class="text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('আপনার অ্যাকাউন্টে লগ ইন করুন') }}</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500">{{ __('আপনার অর্ডার, প্রোফাইল এবং ডিজিটাল সার্ভিস দেখতে লগ ইন করুন।') }}</p>
    </div>

    <form class="auth-form space-y-5" method="POST" action="{{ route('login.store') }}" data-auth-form>
        @csrf
        <div class="auth-field" data-auth-field>
            <label class="mb-2 flex items-center gap-2 text-sm font-bold text-slate-700" for="email">
                <svg class="size-4 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                {{ __('ইমেইল অ্যাড্রেস') }}
            </label>
            <div class="relative">
                <input class="auth-input w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="{{ __('আপনার ইমেইল') }}">
            </div>
            @error('email')<p class="mt-2 text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="auth-field" data-auth-field>
            <label class="mb-2 flex items-center gap-2 text-sm font-bold text-slate-700" for="password">
                <svg class="size-4 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                {{ __('পাসওয়ার্ড') }}
            </label>
            <div class="relative">
                <input class="auth-input w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 pe-12 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" id="password" name="password" type="password" autocomplete="current-password" required placeholder="{{ __('আপনার পাসওয়ার্ড') }}" data-password-input>
                <button class="absolute end-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-xl text-slate-400 transition hover:bg-violet-50 hover:text-violet-700" type="button" data-password-toggle aria-label="{{ __('পাসওয়ার্ড দেখান') }}" aria-pressed="false">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                </button>
            </div>
            @error('password')<p class="mt-2 text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2.5 text-sm text-slate-600">
            <input class="size-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500" type="checkbox" name="remember" value="1">
            {{ __('আমাকে মনে রাখুন') }}
        </label>
        <button class="auth-submit group relative w-full overflow-hidden rounded-2xl bg-gradient-to-r from-violet-700 via-fuchsia-600 to-violet-700 bg-[length:200%_100%] px-5 py-4 font-black text-white shadow-xl shadow-violet-700/20 transition hover:-translate-y-0.5 hover:shadow-violet-700/30 focus:outline-none focus:ring-4 focus:ring-violet-500/20" type="submit" data-auth-submit>
            <span class="relative z-10 flex items-center justify-center gap-2" data-auth-submit-label>{{ __('লগ ইন করুন') }} <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">→</span></span>
            <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full" aria-hidden="true"></span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">{{ __('নতুন এখানে?') }} <a class="font-bold text-blue-600 hover:text-blue-700" href="{{ route('register') }}">{{ __('অ্যাকাউন্ট তৈরি করুন') }}</a></p>
    <p class="mt-8 rounded-xl bg-slate-100 px-4 py-3 text-xs leading-5 text-slate-500">{{ __('Super admin অ্যাকাউন্ট সাধারণ রেজিস্ট্রেশন থেকে তৈরি করা যায় না। অ্যাডমিন অ্যাকাউন্ট সার্ভার থেকে তৈরি করুন।') }}</p>
@endsection
