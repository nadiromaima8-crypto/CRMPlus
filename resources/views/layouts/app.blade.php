<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="{{ auth()->user()->theme ?? 'system' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — CRMPlus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.initChartsWhenReady = (callback) => {
            if (window.Chart) {
                callback();
            } else {
                document.addEventListener('charts:ready', callback, { once: true });
            }
        };
    </script>
</head>
<body class="min-h-screen bg-background">
    @include('partials.sidebar')
    @include('partials.navbar')

    <main class="layout-main min-h-screen">
        <div class="p-4">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>

    @include('partials.delete-modal')
    @stack('scripts')
</body>
</html>
