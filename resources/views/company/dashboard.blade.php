@extends('adminlte::page')

@section('title', __('Company dashboard'))

@section('content_header')
    <h1>{{ $company->name }}</h1>
    <p class="text-muted mb-0">{{ __('Performance overview and team activity') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <div class="row">
        <div class="col-lg-3 col-sm-6 col-12 mb-3">
            <div class="small-box kpi-stat kpi-stat-1 text-white">
                <div class="inner">
                    <h3>{{ $userCount }}</h3>
                    <p class="mb-0">{{ __('Team + admins') }}</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12 mb-3">
            <div class="small-box kpi-stat kpi-stat-2 text-white">
                <div class="inner">
                    <h3>{{ $activeUsers }}</h3>
                    <p class="mb-0">{{ __('Active (7d)') }}</p>
                </div>
                <div class="icon"><i class="fas fa-user-check"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12 mb-3">
            <div class="small-box kpi-stat kpi-stat-3 text-white">
                <div class="inner">
                    <h3>{{ number_format($entryCount) }}</h3>
                    <p class="mb-0">{{ __('KPI cell entries (7d)') }}</p>
                </div>
                <div class="icon"><i class="fas fa-table"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12 mb-3">
            <div class="small-box kpi-stat kpi-stat-4 text-white">
                <div class="inner">
                    <h3>{{ number_format($totalVolume, 0) }}</h3>
                    <p class="mb-0">{{ __('Volume sum (30d)') }}</p>
                </div>
                <div class="icon"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>

    @if($userCount > 0)
    <div class="row">
        <div class="col-12 mb-3">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-friends text-secondary mr-1"></i> {{ __('Team performance (analysis)') }}
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        {{ __('Rankings use the sum of actual daily KPI values (weekly plan targets are excluded). “Active days” is how many different days a member logged at least one value in the last 14 days.') }}
                    </p>
                    <div class="row">
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <h4 class="h6 text-success font-weight-bold border-bottom pb-2">{{ __('Strongest volume (7 days)') }}</h4>
                            @if($teamTop->isEmpty())
                                <p class="text-muted small mb-0">{{ __('No data in the last 7 days yet.') }}</p>
                            @else
                                <ol class="pl-3 mb-0 team-perf-top">
                                    @foreach($teamTop as $row)
                                        <li class="mb-2">
                                            <strong>{{ $row['user']->name }}</strong>
                                            <span class="d-block text-muted small">
                                                {{ number_format($row['volume_7d'], 1) }} {{ __('(7d)') }} ·
                                                {{ $row['active_days_14'] }}/14 {{ __('active days') }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ol>
                            @endif
                        </div>
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <h4 class="h6 text-warning font-weight-bold border-bottom pb-2">{{ __('More support (lowest 7d volume)') }}</h4>
                            @if($teamAtRisk->isEmpty() || $teamAtRisk->count() < 2)
                                <p class="text-muted small mb-0">{{ __('Need at least two team members to compare.') }}</p>
                            @else
                                <ol class="pl-3 mb-0 team-perf-risk">
                                    @foreach($teamAtRisk as $row)
                                        <li class="mb-2">
                                            <strong>{{ $row['user']->name }}</strong>
                                            <span class="d-block text-muted small">
                                                {{ number_format($row['volume_7d'], 1) }} {{ __('(7d)') }} ·
                                                {{ $row['active_days_14'] }}/14 {{ __('active days') }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ol>
                            @endif
                        </div>
                        <div class="col-lg-4">
                            <h4 class="h6 text-dark font-weight-bold border-bottom pb-2">{{ __('Volume this week (top members)') }}</h4>
                            @if(count($teamBar) === 0)
                                <p class="text-muted small mb-0">{{ __('No entries in the last 7 days to chart.') }}</p>
                            @else
                                <div class="position-relative" style="height: 200px;">
                                    <canvas id="coTeamBar"></canvas>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8 mb-3">
            <div class="card kpi-chart-card h-100">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-calendar-alt text-primary mr-1"></i> {{ __('Entry activity (14 days)') }}</h3>
                </div>
                <div class="card-body position-relative" style="height: 300px;">
                    <canvas id="coActivityLine"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="card kpi-chart-card h-100">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-trophy text-warning mr-1"></i> {{ __('KPI volume (30d)') }}</h3>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 300px;">
                    @if(count($kpiBars))
                        <canvas id="coKpiBar" class="w-100" style="max-height: 280px;"></canvas>
                    @else
                        <p class="text-muted text-center mb-0">{{ __('No KPI data in the last 30 days.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-rocket mr-1"></i> {{ __('Quick links') }}</h3>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('company.users.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-users text-primary fa-fw mr-3"></i> {{ __('Manage team users') }}
                    </a>
                    <a href="{{ route('company.settings') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-cog text-info fa-fw mr-3"></i> {{ __('Settings') }} — {{ __('KPI management') }}
                    </a>
                    <a href="{{ route('company.reports.users') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-chart-bar text-success fa-fw mr-3"></i> {{ __('Reports — by user') }}
                    </a>
                    <a href="{{ route('company.reports.kpis') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-chart-pie text-warning fa-fw mr-3"></i> {{ __('Reports — by KPI') }}
                    </a>
                    <a href="{{ route('kpi.dashboard') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-chart-bar text-secondary fa-fw mr-3"></i> {{ __('My KPI dashboard') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
                        datasets: [{
                            label: @json(__('7d sum')),
                            data: teamBar.map(x => x.value),
                            backgroundColor: '#2a5a7a',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { x: { beginAtZero: true } }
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
                            borderColor: '#3d5a80',
                            backgroundColor: 'rgba(61, 90, 128, 0.15)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                            pointBackgroundColor: '#ee6c4d',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: true, position: 'top' } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } }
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
                            backgroundColor: ['#3d5a80', '#2a9d8f', '#ee6c4d', '#7b68ee', '#4cc9f0', '#e9c46a', '#f4a261'],
                            borderWidth: 2,
                            borderColor: '#fff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'right' } }
                    }
                });
            }
        });
    </script>
@endpush
