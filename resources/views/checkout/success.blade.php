<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Order confirmed') }} · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="order-confirmation-page min-h-screen bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="order-confirmation-shell mx-auto max-w-5xl px-4 pt-8 pb-32 sm:px-6 sm:pt-12 sm:pb-32 md:pb-12 lg:px-8">
        <header class="order-print-brand" data-print-brand>
            <img src="{{ asset('img/cybertech-01.png') }}" alt="CyberTech">
            <span>{{ __('Order confirmed') }}</span>
        </header>
        <section class="order-confirmation-hero relative isolate overflow-hidden rounded-[2rem] border border-emerald-100 p-6 text-center shadow-2xl shadow-emerald-950/10 sm:p-10">
            <span class="order-confirmation-orb order-confirmation-orb-one" aria-hidden="true"></span>
            <span class="order-confirmation-orb order-confirmation-orb-two" aria-hidden="true"></span>
            <div class="relative z-10 mx-auto max-w-2xl">
                <div class="order-confirmation-check mx-auto grid size-20 place-items-center rounded-full bg-gradient-to-br from-emerald-400 to-teal-600 text-white shadow-xl shadow-emerald-700/25" aria-hidden="true">
                    <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                </div>
                <p class="mt-6 inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-3 py-1.5 text-xs font-black uppercase tracking-[0.16em] text-emerald-800 shadow-sm">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    {{ __('Order confirmed') }}
                </p>
                <h1 class="mt-4  font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Order confirmed') }}</h1>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">{{ __('Thank you, :name. Your order :number has been placed.', ['name' => $order->customer_name, 'number' => $order->number]) }}</p>
                <div class="order-reference-card mx-auto mt-6 flex max-w-md flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/90 bg-white/85 p-3 text-start shadow-lg shadow-emerald-950/5 backdrop-blur sm:p-4">
                    <div class="min-w-0">
                        <p class="text-[10px] font-black uppercase tracking-[0.16em] text-slate-500">{{ __('Order number') }}</p>
                        <p class="mt-1 break-all font-mono text-lg font-black tracking-wide text-violet-950" data-order-number>{{ $order->number }}</p>
                    </div>
                    <button class="order-copy-button inline-flex shrink-0 items-center gap-2 rounded-xl border border-violet-200 bg-violet-50 px-3 py-2.5 text-xs font-black text-violet-800 transition hover:border-violet-300 hover:bg-violet-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600" type="button" data-order-copy data-order-number="{{ $order->number }}" data-copy-success="{{ __('Order number copied.') }}" data-copy-error="{{ __('Unable to copy the order number.') }}">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg>
                        {{ __('Copy order number') }}
                    </button>
                </div>
            </div>
        </section>

        <div class="order-confirmation-grid mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1.3fr)_minmax(280px,0.7fr)]">
            <section class="order-confirmation-card rounded-3xl border border-violet-100 bg-white p-5 shadow-lg shadow-violet-950/5 sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.16em] text-violet-600">{{ __('Order details') }}</p>
                        <h2 class="mt-1 text-xl font-black text-slate-950">{{ __('Order items') }}</h2>
                    </div>
                    <span class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-black text-violet-800">{{ __(':count items', ['count' => $order->items->sum('quantity')]) }}</span>
                </div>

                <div class="order-confirmation-items mt-5 divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <article class="order-confirmation-item flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-violet-100 via-fuchsia-50 to-cyan-100 text-violet-800">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20.5 8H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <h3 class="line-clamp-2 text-sm font-bold text-slate-800">{{ $item->product_name }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $item->quantity }} × ৳{{ number_format((float) $item->unit_price, 2) }}</p>
                                    @if ($item->requirements->isNotEmpty())
                                        <div class="mt-2 space-y-1">
                                            @foreach ($item->requirements as $requirement)
                                                <p class="text-xs text-slate-500">
                                                    <strong>{{ $requirement->label }}:</strong>
                                                    @if ($requirement->file_path)
                                                        <a class="font-bold text-violet-700 underline" href="{{ route('order-requirements.download', ['order' => $order, 'requirement' => $requirement]) }}">{{ $requirement->value }}</a>
                                                    @else
                                                        {{ $requirement->value }}
                                                    @endif
                                                </p>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <strong class="shrink-0 text-sm font-black text-violet-950">৳{{ number_format((float) $item->subtotal, 2) }}</strong>
                        </article>
                    @endforeach
                </div>

                <dl class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-sm">
                    <div class="flex justify-between gap-3 text-slate-600">
                        <dt>{{ __('Subtotal') }}</dt>
                        <dd class="font-bold text-slate-900">৳{{ number_format((float) $order->subtotal, 2) }}</dd>
                    </div>
                    @if ((float) $order->discount > 0)
                        <div class="flex justify-between gap-3 text-emerald-700">
                            <dt>{{ __('Discount') }} @if ($order->coupon_code)<span class="text-xs">({{ $order->coupon_code }})</span>@endif</dt>
                            <dd class="font-bold">−৳{{ number_format((float) $order->discount, 2) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between gap-3 text-slate-600">
                        <dt>{{ __('Shipping') }}</dt>
                        <dd class="font-bold text-slate-900">৳{{ number_format((float) $order->shipping, 2) }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 border-t border-slate-100 pt-3 text-base">
                        <dt class="font-black text-slate-950">{{ __('Total') }}</dt>
                        <dd class="font-black text-violet-900">৳{{ number_format((float) $order->total, 2) }}</dd>
                    </div>
                </dl>
            </section>

            <aside class="space-y-5">
                <section class="order-confirmation-card rounded-3xl border border-cyan-100 bg-gradient-to-br from-white via-cyan-50/60 to-violet-50/70 p-5 shadow-lg shadow-cyan-950/5 sm:p-6">
                    <h2 class="text-lg font-black text-slate-950">{{ __('Order status') }}</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="rounded-full bg-violet-100 px-3 py-1.5 text-xs font-black text-violet-900">{{ __('Order status') }}: {{ __(ucfirst($order->status)) }}</span>
                    </div>
                    <p class="mt-4 text-xs leading-5 text-slate-600">{{ __('Payment: :method · :status', ['method' => $order->paymentMethodLabel(), 'status' => __(ucfirst($order->payment_status))]) }}</p>
                    @if ($order->payment_proof_count > 0 || $order->payment_proof_path)
                        <p class="mt-3 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-bold leading-5 text-emerald-800">{{ __('Payment screenshot received. It will be verified before your order is processed.') }}</p>
                    @endif
                </section>

                <section class="order-confirmation-card rounded-3xl border border-amber-100 bg-gradient-to-br from-white via-amber-50/60 to-rose-50/50 p-5 shadow-lg shadow-amber-950/5 sm:p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-md shadow-orange-700/15">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <h2 class="text-lg font-black text-slate-950">{{ __('Delivery address') }}</h2>
                    </div>
                    <p class="mt-4 text-sm font-bold text-slate-800">{{ $order->customer_name }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $order->customer_phone }}</p>
                    <p class="mt-3 text-sm leading-6 text-slate-700">{{ $order->shipping_address }}</p>
                </section>
            </aside>
        </div>

        <div class="order-confirmation-actions mt-6 flex flex-col-reverse justify-center gap-3 sm:flex-row">
            <button class="inline-flex items-center justify-center gap-2 rounded-xl border border-cyan-200 bg-white px-5 py-3 font-bold text-cyan-800 shadow-sm transition hover:-translate-y-0.5 hover:border-cyan-300 hover:bg-cyan-50 disabled:cursor-wait disabled:opacity-60" type="button" data-order-download data-download-success="{{ __('Order image downloaded.') }}" data-download-error="{{ __('Unable to download the order image.') }}">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 15v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4"/></svg>
                <span data-order-download-label data-pending-label="{{ __('Preparing image...') }}">{{ __('Download image') }}</span>
            </button>
            <button class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 font-bold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-300 hover:text-violet-800" type="button" data-order-print>
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                {{ __('Print confirmation') }}
            </button>
            @auth
                @if (auth()->user()->role === \App\Enums\UserRole::Customer && (int) auth()->id() === (int) $order->user_id)
                    <a class="inline-flex items-center justify-center gap-2 rounded-xl border border-violet-200 bg-white px-5 py-3 font-bold text-violet-800 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-300 hover:bg-violet-50" href="{{ route('orders.track', $order) }}">
                        {{ __('Track order') }} <span aria-hidden="true">→</span>
                    </a>
                @endif
            @endauth
            <a class="order-continue-button inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 font-black text-white shadow-lg shadow-violet-700/20 transition hover:-translate-y-0.5" href="{{ route('products.index') }}">
                {{ __('Continue shopping') }} <span aria-hidden="true">→</span>
            </a>
        </div>
    </main>
</body>
</html>
