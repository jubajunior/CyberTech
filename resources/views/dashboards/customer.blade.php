@extends('layouts.dashboard', ['area' => 'customer'])

@section('title', __('কাস্টমার ড্যাশবোর্ড'))
@section('breadcrumb', __('ওভারভিউ'))

@section('content')
    <section class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="mb-2 text-sm font-semibold text-blue-600">{{ __('শুভ দিন, :name 👋', ['name' => auth()->user()->name]) }}</p>
            <h1 class="text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">{{ __('আপনার টেক কর্নার') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('অর্ডার, পছন্দ আর আপনার জন্য বাছাই করা টেক—সব এক জায়গায়।') }}</p>
        </div>
        <a class="hidden items-center justify-center gap-2 self-start rounded-xl bg-slate-950 px-4 py-3 text-sm font-bold text-white transition hover:bg-blue-700 sm:inline-flex sm:self-auto" href="{{ route('products.index') }}">
            {{ __('নতুন গ্যাজেট দেখুন') }} <span aria-hidden="true">→</span>
        </a>
    </section>

    <section class="relative mb-7 overflow-hidden rounded-3xl bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 p-5 text-white shadow-xl shadow-blue-900/10 sm:p-8 lg:p-10">
        <div class="absolute -end-10 -top-20 size-64 rounded-full border-[34px] border-white/10"></div>
        <div class="absolute -bottom-28 end-36 size-64 rounded-full bg-cyan-300/20 blur-2xl"></div>
        <div class="relative max-w-xl">
            <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-bold">{{ __('এই সপ্তাহের স্মার্ট ডিল') }}</span>
            <h2 class="mt-4 max-w-lg text-xl font-black leading-tight sm:mt-5 sm:text-3xl">{{ __('আপনার পরের আপগ্রেড') }}<br class="hidden sm:block"> {{ __('শুরু হোক এখান থেকেই।') }}</h2>
            <p class="mt-3 max-w-md text-sm leading-6 text-blue-100">{{ __('প্রিমিয়াম অ্যাক্সেসরিজে পাচ্ছেন আকর্ষণীয় অফার—আপনার পছন্দের ডিভাইসের জন্য।') }}</p>
            <a class="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-bold text-blue-700 shadow-lg transition hover:bg-blue-50" href="#recommendations">{{ __('ডিলগুলো দেখুন') }} <span aria-hidden="true">↗</span></a>
        </div>
        <div class="absolute bottom-4 end-8 hidden text-[100px] opacity-20 sm:block" aria-hidden="true">🎧</div>
    </section>

    <section class="mb-9 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4">
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="mb-4 flex items-center justify-between">
                <span class="grid size-10 place-items-center rounded-xl bg-blue-50 text-lg text-blue-600">▤</span>
                <span class="text-xs font-semibold text-emerald-600">{{ __('+১ এই মাসে') }}</span>
            </div>
            <p class="text-2xl font-black tracking-tight">{{ $totalOrderCount }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ __('মোট অর্ডার') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="mb-4 flex items-center justify-between">
                <span class="grid size-10 place-items-center rounded-xl bg-amber-50 text-lg text-amber-600">◷</span>
                <span class="text-xs font-semibold text-blue-600">{{ __('আপডেটেড') }}</span>
            </div>
            <p class="text-2xl font-black tracking-tight">{{ $inProgressCount }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ __('চলমান অর্ডার') }}</p>
        </article>
        <article class="col-span-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:col-span-1 sm:p-5">
            <div class="mb-4 flex items-center justify-between">
                <span class="grid size-10 place-items-center rounded-xl bg-rose-50 text-lg text-rose-600">♡</span>
                <span class="text-xs font-semibold text-slate-400">{{ __('আপনার তালিকা') }}</span>
            </div>
            <p class="text-2xl font-black tracking-tight">{{ $wishlistCount }}</p>
            <p class="mt-1 text-xs font-medium text-slate-500 sm:text-sm">{{ __('উইশলিস্ট') }}</p>
        </article>
    </section>

    <section class="mb-10" id="orders">
        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-blue-600">{{ __('Order tracking') }}</p>
                <h2 class="mt-1 text-xl font-black tracking-tight text-slate-950">{{ __('সাম্প্রতিক অর্ডার') }}</h2>
            </div>
            <a class="text-xs font-bold text-blue-700" href="{{ route('orders.index') }}">{{ __('View all orders') }} →</a>
        </div>
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @if (count($orders) === 0)
                <div class="p-8 text-center">
                    <p class="font-bold text-slate-700">{{ __('No orders yet.') }}</p>
                    <a class="mt-3 inline-flex rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white" href="{{ route('products.index') }}">{{ __('Start shopping') }}</a>
                </div>
            @endif
            @foreach ($orders as $order)
                <a class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-b-0 hover:bg-slate-50 sm:flex-row sm:items-center sm:gap-5 sm:px-5" href="{{ route('orders.track', $order['id']) }}">
                    <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-slate-100 text-2xl">{{ $loop->first ? '💻' : '🖱️' }}</div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-bold text-slate-900">{{ $order['product'] }}</h3>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $order['statusClass'] }}">{{ $order['status'] }}</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $order['details'] }} · {{ $order['number'] }}</p>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-sm sm:block sm:text-end">
                        <span class="font-black text-slate-900">{{ $order['amount'] }}</span>
                        <span class="text-xs text-slate-400 sm:mt-1 sm:block">{{ $order['date'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section id="recommendations">
        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-blue-600">{{ __('Picked for you') }}</p>
                <h2 class="mt-1 text-xl font-black tracking-tight text-slate-950">{{ __('আপনার পছন্দ হতে পারে') }}</h2>
            </div>
            <span class="text-xs text-slate-400">{{ __('জনপ্রিয় গ্যাজেট') }}</span>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-4">
            @foreach ($recommendations as $product)
                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <a class="relative block aspect-[1.25] overflow-hidden bg-slate-100" href="{{ route('products.show', $product['slug']) }}">
                        @if ($product['image'])
                            <img class="size-full object-cover transition duration-500 group-hover:scale-105" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                        @else
                            <div class="grid size-full place-items-center text-sm text-slate-400">{{ __('No image') }}</div>
                        @endif
                        <span class="absolute start-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-slate-600 shadow-sm">{{ $product['badge'] }}</span>
                    </a>
                    <div class="p-3.5 sm:p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $product['category'] }}</p>
                        <h3 class="mt-1 truncate text-sm font-bold text-slate-900">{{ $product['name'] }}</h3>
                        <div class="mt-3 flex items-center justify-between gap-2">
                            <span class="text-sm font-black text-slate-950">{{ $product['price'] }}</span>
                            <form method="POST" action="{{ route('wishlist.toggle', $product['slug']) }}">@csrf<button class="grid size-8 place-items-center rounded-full border border-slate-200 text-slate-500 hover:border-rose-200 hover:text-rose-600" type="submit" aria-label="{{ __('Add :product to your wishlist', ['product' => $product['name']]) }}">♡</button></form>
                        </div>
                        <a class="mt-3 block rounded-xl bg-slate-950 px-3 py-2.5 text-center text-xs font-bold text-white hover:bg-blue-700" href="{{ route('products.show', $product['slug']) }}">{{ __('View product') }}</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
