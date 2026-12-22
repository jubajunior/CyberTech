<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'CyberTech customer information and support.')">
    <title>@yield('title') · CyberTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <x-store-navigation />
    <main class="mx-auto max-w-4xl px-4 py-12">
        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-violet-700">CyberTech</p>
            <h1 class="mt-2 text-3xl font-black sm:text-4xl">@yield('page_title')</h1>
            <div class="mt-8 space-y-6 leading-7 text-slate-600">
                @yield('content')
            </div>
        </article>
    </main>
</body>
</html>
