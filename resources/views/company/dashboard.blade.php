@extends('layouts.app')

@section('title', __('Company Dashboard'))
@section('nav_title', __('Dashboard'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $company->name }}</h1>
            <p class="page-subtitle">{{ __('Performance overview and team activity') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-blue-100 dark:bg-blue-900/30">
                <i class="fas fa-users text-blue-600 dark:text-blue-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $userCount }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ __('Team + admins') }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-teal-100 dark:bg-teal-900/30">
                <i class="fas fa-user-check text-teal-600 dark:text-teal-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $activeUsers }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ __('Active (7d)') }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-violet-100 dark:bg-violet-900/30">
                <i class="fas fa-table-cells text-violet-600 dark:text-violet-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($entryCount) }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ __('KPI entries (7d)') }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-orange-100 dark:bg-orange-900/30">
                <i class="fas fa-chart-line text-orange-600 dark:text-orange-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($totalVolume, 0) }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ __('Volume sum (30d)') }}</p>
            </div>
        </div>
    </div>

    {{-- Team performance --}}
    @if($userCount > 0)
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-users text-slate-400"></i> {{ __('Team performance') }}
                </h2>
                <span class="text-xs text-slate-400 dark:text-slate-500">{{ __('Last 14 days') }}</span>
            </div>
            <div class="card-body">
                <p class="text-xs text-slate-400 dark:text-slate-500 mb-5">
                    {{ __('Rankings use the sum of actual daily KPI values. "Active days" counts how many different days a member logged at least one value in the last 14 days.') }}
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Top performers --}}
                    <div>
                        <h3 class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <i class="fas fa-trophy"></i> {{ __('Strongest volume (7d)') }}
                        </h3>
                        @if($teamTop->isEmpty())
                            <p class="text-sm text-slate-400">{{ __('No data in the last 7 days yet.') }}</p>
                        @else
                            <ol class="space-y-2.5">
                                @foreach($teamTop as $row)
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $row['user']->name }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">
                                                {{ number_format($row['volume_7d'], 1) }} · {{ $row['active_days_14'] }}/14 {{ __('days') }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>

                    {{-- Needs support --}}
                    <div>
                        <h3 class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <i class="fas fa-hand-holding-heart"></i> {{ __('More support needed') }}
                        </h3>
                        @if($teamAtRisk->isEmpty() || $teamAtRisk->count() < 2)
                            <p class="text-sm text-slate-400">{{ __('Need at least two team members to compare.') }}</p>
                        @else
                            <ol class="space-y-2.5">
                                @foreach($teamAtRisk as $row)
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $row['user']->name }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">
                                                {{ number_format($row['volume_7d'], 1) }} · {{ $row['active_days_14'] }}/14 {{ __('days') }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>

                    {{-- Bar chart --}}
                    <div>
                        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <i class="fas fa-chart-bar"></i> {{ __('Volume this week (top)') }}
                        </h3>
                        @if(count($teamBar) === 0)
                            <p class="text-sm text-slate-400">{{ __('No entries in the last 7 days.') }}</p>
                        @else
                            <div class="relative h-44">
                                <canvas id="coTeamBar"></canvas>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Charts row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <div class="chart-card lg:col-span-2">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-blue-500"></i> {{ __('Entry activity (14 days)') }}
                </h2>
            </div>
            <div class="p-5 h-64 relative">
                <canvas id="coActivityLine"></canvas>
            </div>
        </div>
        <div class="chart-card">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-trophy text-amber-500"></i> {{ __('KPI volume (30d)') }}
                </h2>
            </div>
            <div class="p-5 flex items-center justify-center" style="min-height: 256px;">
                @if(count($kpiBars))
                    <canvas id="coKpiBar" class="max-h-56"></canvas>
                @else
                    <p class="text-sm text-slate-400 text-center">{{ __('No KPI data in the last 30 days.') }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick links --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-rocket text-blue-500"></i> {{ __('Quick links') }}
            </h2>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <a href="{{ route('company.users.index') }}"
               class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                <div class="w-9 h-9 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center shrink-0">
                    <i class="fas fa-users text-blue-600 dark:text-blue-400 text-sm"></i>
                </div>
                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">
                    {{ __('Manage team users') }}
                </span>
                <i class="fas fa-chevron-right text-slate-300 dark:text-slate-600 text-xs ml-auto"></i>
            </a>
            <a href="{{ route('company.settings') }}"
               class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-cog text-slate-500 dark:text-slate-400 text-sm"></i>
                </div>
                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">
                    {{ __('Settings — KPI management') }}
                </span>
                <i class="fas fa-chevron-right text-slate-300 dark:text-slate-600 text-xs ml-auto"></i>
            </a>
            <a href="{{ route('company.reports.users') }}"
               class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center shrink-0">
                    <i class="fas fa-chart-bar text-emerald-600 dark:text-emerald-400 text-sm"></i>
                </div>
                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">
                    {{ __('Reports — by user') }}
                </span>
                <i class="fas fa-chevron-right text-slate-300 dark:text-slate-600 text-xs ml-auto"></i>
            </a>
            <a href="{{ route('company.reports.kpis') }}"
               class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center shrink-0">
                    <i class="fas fa-chart-pie text-amber-600 dark:text-amber-400 text-sm"></i>
                </div>
                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">
                    {{ __('Reports — by KPI') }}
                </span>
                <i class="fas fa-chevron-right text-slate-300 dark:text-slate-600 text-xs ml-auto"></i>
            </a>
            <a href="{{ route('kpi.dashboard') }}"
               class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                <div class="w-9 h-9 rounded-xl bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center shrink-0">
                    <i class="fas fa-chart-area text-violet-600 dark:text-violet-400 text-sm"></i>
                </div>
                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">
                    {{ __('My KPI dashboard') }}
                </span>
                <i class="fas fa-chevron-right text-slate-300 dark:text-slate-600 text-xs ml-auto"></i>
            </a>
        </div>
    </div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var isDark = document.documentElement.classList.contains('dark');
    var gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    var tickColor = isDark ? '#94a3b8' : '#64748b';

    const activityLabels = @json($activityLabels);
    const activityData = @json($activityData);
    const kpiBar = @json($kpiBars);
    const teamBar = @json($teamBar);

    const ctxTeam = document.getElementById('coTeamBar');
    if (ctxTeam && teamBar && teamBar.length) {
        new Chart(ctxTeam, {
            type: 'bar',
            data: {
                labels: teamBar.map(x => x.label),
                datasets: [{ label: @json(__('7d sum')), data: teamBar.map(x => x.value), backgroundColor: '#3b82f6', borderRadius: 6 }]
            },
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } },
                          y: { grid: { display: false }, ticks: { color: tickColor } } }
            }
        });
    }

    const ctx1 = document.getElementById('coActivityLine');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: activityLabels,
                datasets: [{
                    label: @json(__('Entries per day')),
                    data: activityData,
                    borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.1)',
                    fill: true, tension: 0.35, pointRadius: 3, pointBackgroundColor: '#f97316'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top', labels: { color: tickColor, boxWidth: 12 } } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, color: tickColor }, grid: { color: gridColor } },
                    x: { ticks: { color: tickColor }, grid: { display: false } }
                }
            }
        });
    }

    const ctx2 = document.getElementById('coKpiBar');
    if (ctx2 && kpiBar && kpiBar.length) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: kpiBar.map(x => x.label),
                datasets: [{
                    data: kpiBar.map(x => x.value),
                    backgroundColor: ['#3b82f6','#2dd4bf','#f97316','#a78bfa','#38bdf8','#facc15','#fb923c'],
                    borderWidth: 3, borderColor: isDark ? '#1e293b' : '#fff'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12, padding: 10 } } }
            }
        });
    }
});
</script>
@endpush
