@extends('layouts.auth')

@section('title', __('অ্যাকাউন্ট তৈরি'))

@section('content')
    <div class="mb-8">
        <p class="mb-3 text-sm font-bold text-blue-600">{{ __('CyberTech পরিবারে যোগ দিন') }}</p>
        <h2 class="text-3xl font-black tracking-tight text-slate-950">{{ __('নতুন অ্যাকাউন্ট তৈরি করুন') }}</h2>
        <p class="mt-3 text-slate-500">{{ __('আপনার পছন্দের টেক খুঁজে পেতে শুরু করুন।') }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form class="space-y-5" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="name">{{ __('আপনার নাম') }}</label>
            <input class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus placeholder="{{ __('পুরো নাম') }}">
            @error('name')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">{{ __('ইমেইল অ্যাড্রেস') }}</label>
            <input class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required placeholder="{{ __('আপনার ইমেইল') }}">
            @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">{{ __('পাসওয়ার্ড') }}</label>
            <input class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" id="password" name="password" type="password" autocomplete="new-password" required minlength="8" placeholder="{{ __('কমপক্ষে ৮ অক্ষর') }}">
            @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="password_confirmation">{{ __('পাসওয়ার্ড নিশ্চিত করুন') }}</label>
            <input class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8" placeholder="{{ __('পাসওয়ার্ড আবার লিখুন') }}">
        </div>
        <button class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20" type="submit">{{ __('অ্যাকাউন্ট তৈরি করুন') }} <span aria-hidden="true">→</span></button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">{{ __('আগে থেকেই অ্যাকাউন্ট আছে?') }} <a class="font-bold text-blue-600 hover:text-blue-700" href="{{ route('login') }}">{{ __('লগ ইন করুন') }}</a></p>
@endsection
