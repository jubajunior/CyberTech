@extends('layouts.auth')

@section('title', __('লগ ইন'))

@section('content')
    <div class="mb-8">
        <p class="mb-3 text-sm font-bold text-blue-600">{{ __('আবার স্বাগতম') }}</p>
        <h2 class="text-3xl font-black tracking-tight text-slate-950">{{ __('আপনার অ্যাকাউন্টে লগ ইন করুন') }}</h2>
        <p class="mt-3 text-slate-500">{{ __('আপনার অর্ডার ও প্রোফাইল দেখতে লগ ইন করুন।') }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form class="space-y-5" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">{{ __('ইমেইল অ্যাড্রেস') }}</label>
            <input class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="{{ __('আপনার ইমেইল') }}">
            @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">{{ __('পাসওয়ার্ড') }}</label>
            <input class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" id="password" name="password" type="password" autocomplete="current-password" required placeholder="{{ __('আপনার পাসওয়ার্ড') }}">
            @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input class="size-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" type="checkbox" name="remember" value="1">
            {{ __('আমাকে মনে রাখুন') }}
        </label>
        <button class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20" type="submit">{{ __('লগ ইন করুন') }} <span aria-hidden="true">→</span></button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">{{ __('নতুন এখানে?') }} <a class="font-bold text-blue-600 hover:text-blue-700" href="{{ route('register') }}">{{ __('অ্যাকাউন্ট তৈরি করুন') }}</a></p>
    <p class="mt-8 rounded-xl bg-slate-100 px-4 py-3 text-xs leading-5 text-slate-500">{{ __('Super admin অ্যাকাউন্ট সাধারণ রেজিস্ট্রেশন থেকে তৈরি করা যায় না। অ্যাডমিন অ্যাকাউন্ট সার্ভার থেকে তৈরি করুন।') }}</p>
@endsection
