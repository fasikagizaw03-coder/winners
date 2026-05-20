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
        /* Apply theme before first paint to prevent flash */
        (function () {
            var t = localStorage.getItem('kpi_theme');
            var sys = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (t === 'dark' || (!t && sys)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans antialiased min-h-screen">

    {{-- Mobile sidebar backdrop --}}
    <div id="sidebar-backdrop"
         class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm hidden lg:hidden transition-opacity duration-300"
         onclick="closeSidebar()"></div>

    {{-- ═══ SIDEBAR ═══ --}}
    <aside id="sidebar"
           class="fixed top-0 left-0 h-full w-64 bg-slate-900 dark:bg-slate-950/95 border-r border-white/5 z-30
                  flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">

        {{-- Brand --}}
        <div class="flex items-center justify-between h-16 px-4 shrink-0 border-b border-white/5">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-blue-500 to-teal-500 flex items-center justify-center shrink-0 shadow-lg shadow-blue-500/30">
                    <i class="fas fa-chart-line text-white text-xs"></i>
                </div>
                <span class="font-bold text-white text-base tracking-tight truncate">{{ config('app.name') }}</span>
            </a>
            <button onclick="closeSidebar()"
                    class="lg:hidden w-8 h-8 flex items-center justify-center text-slate-400 hover:text-white rounded-lg hover:bg-white/8 transition-colors shrink-0">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-3 px-2.5 space-y-0.5" id="sidebar-nav">
            @php $u = auth()->user(); @endphp

            @if($u->isSuperAdmin())
                <p class="px-3 pt-1 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ __('Administration') }}</p>
                <a href="{{ route('super.companies.index') }}"
                   class="sidebar-link {{ request()->routeIs('super.companies.*','super.company-admins.*') ? 'active' : '' }}">
                    <i class="fas fa-building fa-fw"></i> {{ __('Companies') }}
                </a>
            @endif

            @if($u->isCompanyAdmin())
                <p class="px-3 pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ __('Company') }}</p>
                <a href="{{ route('company.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-gauge-high fa-fw"></i> {{ __('Dashboard') }}
                </a>
                <a href="{{ route('company.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('company.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users fa-fw"></i> {{ __('Team users') }}
                </a>
                <p class="px-3 pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ __('Settings') }}</p>
                <a href="{{ route('company.settings') }}"
                   class="sidebar-link {{ request()->routeIs('company.settings') ? 'active' : '' }}">
                    <i class="fas fa-cog fa-fw"></i> {{ __('Overview') }}
                </a>
                <a href="{{ route('company.kpi-sections.index') }}"
                   class="sidebar-link {{ request()->routeIs('company.kpi-sections.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group fa-fw"></i> {{ __('Section groups') }}
                </a>
                <a href="{{ route('company.kpi-definitions.index') }}"
                   class="sidebar-link {{ request()->routeIs('company.kpi-definitions.*') ? 'active' : '' }}">
                    <i class="fas fa-list-check fa-fw"></i> {{ __('KPI definitions') }}
                </a>
                <p class="px-3 pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ __('Reports') }}</p>
                <a href="{{ route('company.reports.users') }}"
                   class="sidebar-link {{ request()->routeIs('company.reports.users*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar fa-fw"></i> {{ __('By user') }}
                </a>
                <a href="{{ route('company.reports.kpis') }}"
                   class="sidebar-link {{ request()->routeIs('company.reports.kpis*') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie fa-fw"></i> {{ __('By KPI') }}
                </a>
            @endif

            @if($u->canEnterKpi())
                <p class="px-3 pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ __('My KPIs') }}</p>
                <a href="{{ route('kpi.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('kpi.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-house fa-fw"></i> {{ __('Dashboard') }}
                </a>
                <a href="{{ route('kpi.week') }}"
                   class="sidebar-link {{ request()->routeIs('kpi.week') ? 'active' : '' }}">
                    <i class="fas fa-table-cells fa-fw"></i> {{ __('Week entry') }}
                </a>
                <a href="{{ route('kpi.analytics') }}"
                   class="sidebar-link {{ request()->routeIs('kpi.analytics') ? 'active' : '' }}">
                    <i class="fas fa-chart-area fa-fw"></i> {{ __('Analytics') }}
                </a>
            @endif
        </nav>

        {{-- Bottom user section --}}
        <div class="p-2.5 border-t border-white/5 shrink-0">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/8 transition-colors group">
                <img src="{{ $u->adminlte_image() }}" alt="{{ $u->name }}"
                     class="w-8 h-8 rounded-full object-cover ring-2 ring-white/10 shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ $u->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $u->role->label() }}</p>
                </div>
                <i class="fas fa-chevron-right text-slate-600 text-xs group-hover:text-slate-400 transition-colors shrink-0"></i>
            </a>
        </div>
    </aside>

    {{-- ═══ MAIN AREA ═══ --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">

        {{-- ─── Top Navbar ─── --}}
        <header class="sticky top-0 z-10 h-16 flex items-center gap-3 px-4 sm:px-6
                       bg-white/80 dark:bg-slate-900/80 backdrop-blur-md
                       border-b border-slate-200/80 dark:border-slate-700/50 shrink-0">

            {{-- Hamburger --}}
            <button onclick="openSidebar()"
                    class="lg:hidden -ml-1 w-9 h-9 flex items-center justify-center text-slate-500 dark:text-slate-400
                           hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800
                           rounded-xl transition-colors">
                <i class="fas fa-bars text-lg"></i>
            </button>

            {{-- Page title (mobile) --}}
            <span class="flex-1 text-sm font-semibold text-slate-700 dark:text-slate-200 truncate lg:hidden">
                @yield('nav_title', config('app.name'))
            </span>
            <div class="hidden lg:block flex-1"></div>

            {{-- Right controls --}}
            <div class="flex items-center gap-1.5">

                {{-- Dark mode toggle --}}
                <button id="theme-toggle" onclick="toggleTheme()"
                        title="Toggle dark mode"
                        class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 dark:text-amber-400
                               hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <i class="fas fa-moon text-base dark:hidden"></i>
                    <i class="fas fa-sun text-base hidden dark:block"></i>
                </button>

                {{-- User dropdown --}}
                <div class="relative" id="user-menu-wrap">
                    <button id="user-menu-btn"
                            onclick="toggleUserMenu()"
                            class="flex items-center gap-2 pl-1.5 pr-2.5 py-1.5 rounded-xl
                                   hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <img src="{{ $u->adminlte_image() }}" alt="{{ $u->name }}"
                             class="w-7 h-7 rounded-full object-cover ring-2 ring-slate-200 dark:ring-slate-700">
                        <span class="hidden sm:block text-sm font-semibold text-slate-700 dark:text-slate-200 max-w-32 truncate">
                            {{ $u->name }}
                        </span>
                        <i class="fas fa-chevron-down text-xs text-slate-400"></i>
                    </button>

                    {{-- Dropdown --}}
                    <div id="user-menu"
                         class="dropdown-menu hidden animate-in fade-in zoom-in-95 duration-150">
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $u->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-300
                                  hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <i class="fas fa-user-circle fa-fw text-slate-400"></i> {{ __('Profile') }}
                        </a>
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-sm
                                           text-red-600 dark:text-red-400
                                           hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fas fa-right-from-bracket fa-fw"></i> {{ __('Sign out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- ─── Page Content ─── --}}
        <main class="flex-1 p-4 sm:p-6 max-w-screen-2xl w-full mx-auto">
            @yield('content_header')
            @yield('content')
        </main>

        {{-- ─── Footer ─── --}}
        <footer class="py-4 px-6 text-center text-xs text-slate-400 dark:text-slate-600
                       border-t border-slate-200 dark:border-slate-800 shrink-0">
            {{ __('KPI measurement by Winners & Liba Digitas') }} &copy; {{ date('Y') }}
        </footer>
    </div>

    @stack('js')

    <script>
        // ── Theme ──────────────────────────────────────────────────
        function toggleTheme() {
            var html = document.documentElement;
            var isDark = html.classList.toggle('dark');
            localStorage.setItem('kpi_theme', isDark ? 'dark' : 'light');
        }

        // ── Sidebar ────────────────────────────────────────────────
        function openSidebar() {
            document.getElementById('sidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // ── User dropdown ──────────────────────────────────────────
        function toggleUserMenu() {
            document.getElementById('user-menu').classList.toggle('hidden');
        }
        document.addEventListener('click', function (e) {
            var wrap = document.getElementById('user-menu-wrap');
            if (wrap && !wrap.contains(e.target)) {
                var menu = document.getElementById('user-menu');
                if (menu) menu.classList.add('hidden');
            }
        });

        // ── Close sidebar on resize to desktop ─────────────────────
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) closeSidebar();
        });
    </script>
</body>
</html>
