<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
    <script>
        (function () {
            var t = localStorage.getItem('kpi_theme');
            var sys = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (t === 'dark' || (!t && sys)) document.documentElement.classList.add('dark');
        })();
    </script>
</head>
<body class="min-h-screen font-sans antialiased bg-slate-950 text-slate-900 dark:text-slate-100 flex flex-col">

    {{-- Animated background --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950"></div>
        {{-- Floating orbs --}}
        <div class="absolute top-0 -left-32 w-96 h-96 rounded-full
                    bg-gradient-to-br from-blue-600/20 to-teal-600/20 blur-3xl
                    animate-[pulse_8s_ease-in-out_infinite]"></div>
        <div class="absolute bottom-0 -right-32 w-96 h-96 rounded-full
                    bg-gradient-to-tl from-violet-600/15 to-blue-600/15 blur-3xl
                    animate-[pulse_10s_ease-in-out_2s_infinite]"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full
                    bg-gradient-to-br from-teal-600/10 to-blue-600/10 blur-3xl
                    animate-[pulse_12s_ease-in-out_4s_infinite]"></div>
    </div>

    {{-- Dark mode toggle (top right) --}}
    <div class="absolute top-4 right-4 z-10">
        <button onclick="toggleTheme()"
                title="Toggle dark mode"
                class="w-10 h-10 flex items-center justify-center rounded-xl
                       bg-white/10 hover:bg-white/20 text-white/70 hover:text-white
                       backdrop-blur-sm border border-white/10 transition-all duration-200">
            <i class="fas fa-moon text-sm dark:hidden"></i>
            <i class="fas fa-sun text-sm hidden dark:block text-amber-400"></i>
        </button>
    </div>

    {{-- Main content --}}
    <div class="flex-1 flex flex-col items-center justify-center px-4 py-12 sm:py-16">

        {{-- Brand mark --}}
        <div class="mb-8 flex flex-col items-center gap-3">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-teal-500 flex items-center justify-center shadow-2xl shadow-blue-500/30">
                <i class="fas fa-chart-line text-white text-2xl"></i>
            </div>
            <div class="text-center">
                <h1 class="text-2xl font-bold text-white tracking-tight">{{ config('app.name') }}</h1>
                <p class="text-sm text-slate-400 mt-0.5">{{ __('Performance tracking platform') }}</p>
            </div>
        </div>

        {{-- Auth card --}}
        <div class="w-full max-w-sm">
            <div class="bg-white/5 dark:bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10 shadow-2xl p-8">
                @yield('content')
            </div>
        </div>

        {{-- Footer --}}
        <p class="mt-8 text-xs text-slate-600">
            {{ __('KPI measurement by Winners & Liba Digitas') }} &copy; {{ date('Y') }}
        </p>
    </div>

    <script>
        function toggleTheme() {
            var html = document.documentElement;
            var isDark = html.classList.toggle('dark');
            localStorage.setItem('kpi_theme', isDark ? 'dark' : 'light');
        }
    </script>
</body>
</html>
