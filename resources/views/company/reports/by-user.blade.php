@extends('adminlte::page')

@section('title', __('Report by user'))

@section('content_header')
    <h1>{{ __('KPI analysis — by user') }}</h1>
    <p class="text-muted mb-0">{{ __('Pick a member and date range, then step through one calendar week at a time. Excel export includes only the week you are viewing.') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <form method="get" class="form-inline flex-wrap align-items-end mb-4 kpi-filter-bar p-3 bg-white rounded shadow-sm">
        <div class="form-group mr-3 mb-2">
            <label for="user_id" class="mr-2 d-block text-muted small font-weight-bold">{{ __('User') }}</label>
            <select name="user_id" id="user_id" class="form-control" style="min-width: 220px;" onchange="this.form.submit()">
                <option value="">{{ __('Select…') }}</option>
                @foreach($team as $u)
                    <option value="{{ $u->id }}" @selected((string) $userId === (string) $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mr-3 mb-2">
            <label for="from" class="mr-2 d-block text-muted small font-weight-bold">{{ __('From') }}</label>
            <input type="date" name="from" id="from" class="form-control" value="{{ $from }}">
        </div>
        <div class="form-group mr-3 mb-2">
            <label for="to" class="mr-2 d-block text-muted small font-weight-bold">{{ __('To') }}</label>
            <input type="date" name="to" id="to" class="form-control" value="{{ $to }}">
        </div>
        <button type="submit" class="btn btn-primary mb-2"><i class="fas fa-filter mr-1"></i> {{ __('Apply') }}</button>
        @if($userId && $selectedUser && $activeWeekStart)
            <a href="{{ route('company.reports.users.export', ['user_id' => $userId, 'from' => $from, 'to' => $to, 'week_start' => $activeWeekStart]) }}" class="btn btn-success mb-2 ml-1">
                <i class="fas fa-file-excel mr-1"></i> {{ __('Download Excel (this week)') }}
            </a>
        @endif
    </form>

    @if($selectedUser && ($chart['hasData'] ?? false))
        <div class="row">
            <div class="col-lg-8 mb-3">
                <div class="card kpi-chart-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-area text-primary mr-1"></i> {{ __('Daily total (all KPIs) — :name', ['name' => $selectedUser->name]) }}</h3>
                    </div>
                    <div class="card-body" style="height: 320px;">
                        <canvas id="rptUserLine"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="card kpi-chart-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-pie text-warning mr-1"></i> {{ __('Share by KPI') }}</h3>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 300px;">
                        <canvas id="rptUserDoughnut" class="w-100" style="max-height: 280px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @elseif($selectedUser)
        <div class="alert alert-info"><i class="fas fa-info-circle mr-1"></i> {{ __('No numeric entries in this range (charts are empty; the weekly table may still list KPIs with no values).') }}</div>
    @endif

    @if($selectedUser && $currentWeekBlock)
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 kpi-week-nav">
            <div class="btn-group mb-2" role="group">
                @if($prevWeekStart)
                    <a href="{{ route('company.reports.users', ['user_id' => $userId, 'from' => $from, 'to' => $to, 'week_start' => $prevWeekStart]) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-chevron-left mr-1"></i> {{ __('Previous week') }}
                    </a>
                @else
                    <button type="button" class="btn btn-outline-secondary" disabled><i class="fas fa-chevron-left mr-1"></i> {{ __('Previous week') }}</button>
                @endif
                @if($nextWeekStart)
                    <a href="{{ route('company.reports.users', ['user_id' => $userId, 'from' => $from, 'to' => $to, 'week_start' => $nextWeekStart]) }}" class="btn btn-outline-secondary">
                        {{ __('Next week') }} <i class="fas fa-chevron-right ml-1"></i>
                    </a>
                @else
                    <button type="button" class="btn btn-outline-secondary" disabled>{{ __('Next week') }} <i class="fas fa-chevron-right ml-1"></i></button>
                @endif
            </div>
            @if($weekCount > 0 && $activeWeekIndex)
                <span class="text-muted small mb-2">{{ __('Week :n of :total', ['n' => $activeWeekIndex, 'total' => $weekCount]) }}</span>
            @endif
        </div>

        <div class="card kpi-week-report-card mb-4 shadow-sm border-0">
            <div class="card-header kpi-week-report-header text-center border-0 py-3">
                <div class="h4 font-weight-bold mb-1 text-dark">{{ $company?->name ?? __('Your company') }}</div>
                <div class="text-uppercase small text-muted font-weight-bold mb-0">{{ __('Events follow-up format') }}</div>
                <div class="h6 text-muted font-weight-normal mb-0 mt-2">
                    {{ __('From :from to :to', ['from' => $currentWeekBlock['weekStart']->format('M j, Y'), 'to' => $currentWeekBlock['weekEnd']->format('M j, Y')]) }}
                </div>
            </div>
            <div class="card-body p-0">
                <div class="d-flex flex-wrap justify-content-center border-bottom p-2 bg-light small text-muted">
                    <span class="mr-3 mb-1">{{ __('Weekly Commission Goal') }}: _______________________________</span>
                    <span class="mb-1">{{ __('Actual Commission') }}: _______________________________</span>
                </div>
                <div class="table-responsive kpi-week-table-wrap">
                    <table class="table table-bordered table-sm mb-0 kpi-week-grid text-nowrap">
                        <thead class="kpi-week-thead text-center">
                        <tr>
                            <th class="align-middle kpi-activity-th">{{ __('Activity') }}</th>
                            <th class="kpi-day-th">{{ __('Weekly plan') }}</th>
                            @foreach($currentWeekBlock['dayLabels'] as $label)
                                <th class="kpi-day-th">{{ $label }}</th>
                            @endforeach
                            <th class="kpi-day-th">{{ __('Total') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($currentWeekBlock['groups'] as $group)
                            <tr class="kpi-section-row">
                                <td colspan="{{ 3 + count($currentWeekBlock['dayLabels']) }}" class="kpi-section-title">
                                    <i class="fas fa-folder-open text-warning mr-2"></i>
                                    <strong>{{ rtrim($group['sectionLabel'], " \t;") }}:</strong>
                                </td>
                            </tr>
                            @foreach($group['rows'] as $line)
                                <tr>
                                    <td class="kpi-activity-td small pl-4">- {{ $line['kpi']->name }}</td>
                                    <td class="text-right kpi-value-cell">@if(($line['weekPlan'] ?? null) !== null){{ number_format((float) $line['weekPlan'], 2) }}@endif</td>
                                    @foreach($line['dayValues'] as $v)
                                        <td class="text-right kpi-value-cell">@if($v !== null){{ number_format((float) $v, 2) }}@endif</td>
                                    @endforeach
                                    <td class="text-right font-weight-bold kpi-value-cell">{{ number_format((float) $line['total'], 2) }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center text-muted small py-2 font-italic border-top">
                    {{ __('Member') }}: {{ $selectedUser->name }} — {{ $selectedUser->email }}
                </div>
            </div>
        </div>

        <div class="text-right mb-3">
            <a href="{{ route('company.reports.users.export', ['user_id' => $selectedUser->id, 'from' => $from, 'to' => $to, 'week_start' => $activeWeekStart]) }}" class="btn btn-success">
                <i class="fas fa-file-excel mr-1"></i> {{ __('Download Excel (this week)') }}
            </a>
        </div>
    @elseif($selectedUser)
        <div class="card kpi-chart-card">
            <div class="card-body text-center text-muted py-5">
                <p class="mb-0">{{ __('No full calendar week overlaps your date range. Widen From/To so at least one full week (Mon–Sun, per your settings) is included.') }}</p>
            </div>
        </div>
    @else
        <div class="card kpi-chart-card">
            <div class="card-body text-center text-muted py-5">
                <p class="mb-0">{{ __('Select a user to load the weekly table.') }}</p>
            </div>
        </div>
    @endif
@stop

@push('js')
    @if($selectedUser && ($chart['hasData'] ?? false))
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const line = @json($chart['line']);
                const dnut = @json($chart['doughnut']);
                if (line && document.getElementById('rptUserLine')) {
                    new Chart(document.getElementById('rptUserLine'), {
                        type: 'line',
                        data: {
                            labels: line.labels,
                            datasets: [{
                                label: @json(__('Daily total')),
                                data: line.data,
                                borderColor: '#3d5a80',
                                backgroundColor: 'rgba(61, 90, 128, 0.15)',
                                fill: true,
                                tension: 0.3,
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                    });
                }
                if (dnut && dnut.labels && dnut.labels.length && document.getElementById('rptUserDoughnut')) {
                    new Chart(document.getElementById('rptUserDoughnut'), {
                        type: 'doughnut',
                        data: {
                            labels: dnut.labels,
                            datasets: [{
                                data: dnut.values,
                                backgroundColor: ['#3d5a80', '#2a9d8f', '#ee6c4d', '#7b68ee', '#4cc9f0', '#e9c46a', '#f4a261'],
                                borderWidth: 2, borderColor: '#fff',
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
                    });
                }
            });
        </script>
    @endif
@endpush

@push('css')
    <style>
        .kpi-week-nav .btn:disabled { pointer-events: none; opacity: 0.45; }
        .kpi-week-report-header { background: linear-gradient(180deg, #f6f8fb 0%, #fff 100%); }
        .kpi-week-thead th { background: #e8eef5; color: #2c3e50; font-size: 0.75rem; border-color: #b8c2cc !important; }
        .kpi-activity-th { min-width: 12rem; max-width: 16rem; white-space: normal; font-weight: 600; }
        .kpi-day-th { min-width: 4rem; }
        .kpi-activity-td { max-width: 16rem; white-space: normal; }
        .kpi-value-cell { min-width: 2.5rem; font-variant-numeric: tabular-nums; }
        .kpi-week-table-wrap { box-shadow: inset 0 0 0 1px rgba(0,0,0,0.06); }
    </style>
@endpush
