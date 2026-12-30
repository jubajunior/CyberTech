@extends('layouts.auth')

@section('title', __('অ্যাকাউন্ট তৈরি'))

@section('content')
    <div class="mb-6" data-auth-heading>
        <p class="mb-3 inline-flex items-center gap-2 text-sm font-black text-violet-700"><span class="size-2 rounded-full bg-fuchsia-500 shadow-[0_0_0_5px_rgba(217,70,239,.10)]"></span>{{ __('CyberTech পরিবারে যোগ দিন') }}</p>
        <h2 class="text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('নতুন অ্যাকাউন্ট তৈরি করুন') }}</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500">{{ __('তৈরি করুন আপনার ব্যক্তিগত শপিং ও সার্ভিস প্রোফাইল।') }}</p>
    </div>

    <form class="auth-form space-y-4" method="POST" action="{{ route('register.store') }}" data-auth-form>
        @csrf
        <div class="auth-field" data-auth-field>
            <label class="mb-2 text-sm font-bold text-slate-700" for="name">{{ __('আপনার নাম') }}</label>
            <input class="auth-input w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus placeholder="{{ __('পুরো নাম') }}">
            @error('name')<p class="mt-2 text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="auth-field" data-auth-field>
            <label class="mb-2 text-sm font-bold text-slate-700" for="email">{{ __('ইমেইল অ্যাড্রেস') }}</label>
            <input class="auth-input w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required placeholder="{{ __('আপনার ইমেইল') }}">
            @error('email')<p class="mt-2 text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="auth-field" data-auth-field>
            <label class="mb-2 text-sm font-bold text-slate-700" for="password">{{ __('পাসওয়ার্ড') }}</label>
            <div class="relative">
                <input class="auth-input w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 pe-12 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" id="password" name="password" type="password" autocomplete="new-password" required minlength="8" placeholder="{{ __('কমপক্ষে ৮ অক্ষর') }}" data-password-input data-password-strength>
                <button class="absolute end-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-xl text-slate-400 transition hover:bg-violet-50 hover:text-violet-700" type="button" data-password-toggle aria-label="{{ __('পাসওয়ার্ড দেখান') }}" aria-pressed="false">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                </button>
            </div>
            <div class="mt-2 grid grid-cols-4 gap-1.5" data-password-meter aria-live="polite">
                <span class="h-1 rounded-full bg-slate-200 transition"></span><span class="h-1 rounded-full bg-slate-200 transition"></span><span class="h-1 rounded-full bg-slate-200 transition"></span><span class="h-1 rounded-full bg-slate-200 transition"></span>
            </div>
            @error('password')<p class="mt-2 text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="auth-field" data-auth-field>
            <label class="mb-2 text-sm font-bold text-slate-700" for="password_confirmation">{{ __('পাসওয়ার্ড নিশ্চিত করুন') }}</label>
            <input class="auth-input w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:ring-4 focus:ring-violet-500/10" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8" placeholder="{{ __('পাসওয়ার্ড আবার লিখুন') }}" data-password-confirm>
            <p class="mt-2 hidden text-xs font-bold" data-password-match></p>
        </div>
        <button class="auth-submit group relative w-full overflow-hidden rounded-2xl bg-gradient-to-r from-violet-700 via-fuchsia-600 to-violet-700 bg-[length:200%_100%] px-5 py-4 font-black text-white shadow-xl shadow-violet-700/20 transition hover:-translate-y-0.5 hover:shadow-violet-700/30 focus:outline-none focus:ring-4 focus:ring-violet-500/20" type="submit" data-auth-submit>
            <span class="relative z-10 flex items-center justify-center gap-2" data-auth-submit-label>{{ __('অ্যাকাউন্ট তৈরি করুন') }} <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">→</span></span>
            <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full" aria-hidden="true"></span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">{{ __('আগে থেকেই অ্যাকাউন্ট আছে?') }} <a class="font-bold text-blue-600 hover:text-blue-700" href="{{ route('login') }}">{{ __('লগ ইন করুন') }}</a></p>
@endsection
