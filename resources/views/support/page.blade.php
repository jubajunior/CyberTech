<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', __('CyberTech customer information and support.'))">
    <title>@yield('title') · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main @class([
        'mx-auto px-4 py-12',
        'max-w-7xl' => request()->routeIs('faq', 'about'),
        'max-w-4xl' => ! request()->routeIs('faq', 'about'),
    ])>
        <article @class([
            'rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10',
            'max-w-7xl mx-auto border-0 bg-transparent p-0 shadow-none' => request()->routeIs('about'),
            'max-w-5xl mx-auto border-0 bg-transparent p-0 shadow-none' => request()->routeIs('faq'),
        ])>
            @unless (request()->routeIs('faq', 'about'))
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-violet-700">CyberTech</p>
                <h1 class="mt-2  font-black sm:text-4xl">@yield('page_title')</h1>
            @endunless
            <div @class([
                'mt-8 leading-7 text-slate-600',
                'space-y-6' => ! request()->routeIs('faq', 'about'),
            ])>
                @yield('content')
            </div>
        </article>
    </main>
</body>
</html>
