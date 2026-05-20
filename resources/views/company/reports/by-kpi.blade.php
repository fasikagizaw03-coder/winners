@extends('layouts.app')

@section('title', __('Report by KPI'))
@section('nav_title', __('By KPI'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('KPI analysis — by measurement') }}</h1>
            <p class="page-subtitle">{{ __('Choose a KPI to see team contribution and the daily pattern.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    {{-- Filter bar --}}
    <div class="card card-body mb-5">
        <form method="get" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-48">
                <label for="kpi_id" class="form-label">{{ __('KPI') }}</label>
                <select name="kpi_id" id="kpi_id" class="form-select" onchange="this.form.submit()">
                    <option value="">{{ __('Select…') }}</option>
                    @foreach($kpis as $k)
                        <option value="{{ $k->id }}" @selected((string) $kpiId === (string) $k->id)>{{ $k->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="from" class="form-label">{{ __('From') }}</label>
                <input type="date" name="from" id="from" value="{{ $from }}" class="form-input">
            </div>
            <div>
                <label for="to" class="form-label">{{ __('To') }}</label>
                <input type="date" name="to" id="to" value="{{ $to }}" class="form-input">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> {{ __('Apply') }}
                </button>
                @if($kpiId)
                    <a href="{{ route('company.reports.kpis.export', ['kpi_id' => $kpiId, 'from' => $from, 'to' => $to]) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel"></i> {{ __('Export Excel') }}
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if($selectedKpi && ($chart['hasData'] ?? false))
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-5">
            <div class="chart-card lg:col-span-3">
                <div class="card-header">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-calendar-day text-emerald-500"></i>
                        {{ __('Daily total') }} — {{ $selectedKpi->name }}
                    </h2>
                </div>
                <div class="p-5 h-64 relative">
                    <canvas id="rptKpiLine"></canvas>
                </div>
            </div>
            <div class="chart-card lg:col-span-2">
                <div class="card-header">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-users text-blue-500"></i> {{ __('By team member') }}
                    </h2>
                </div>
                <div class="p-5 h-64 relative">
                    <canvas id="rptKpiBarUser"></canvas>
                </div>
            </div>
        </div>
    @elseif($selectedKpi)
        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle shrink-0"></i>
            <span>{{ __('No numeric entries in this range.') }}</span>
        </div>
    @endif

    {{-- Detail table --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-table text-slate-400"></i> {{ __('Detail table') }}
            </h2>
            @if($selectedKpi)
                <a href="{{ route('company.reports.kpis.export', ['kpi_id' => $selectedKpi->id, 'from' => $from, 'to' => $to]) }}"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel text-[10px]"></i> {{ __('Export same data') }}
                </a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('KPI') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th class="text-right">{{ __('Value') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td class="text-slate-400 dark:text-slate-500 text-xs">{{ $selectedKpi?->name ?? '—' }}</td>
                            <td>
                                <span class="badge badge-slate font-mono text-xs">{{ $row->entry_date->format('Y-m-d') }}</span>
                            </td>
                            <td class="font-medium text-slate-900 dark:text-white">{{ $row->user->name }}</td>
                            <td class="text-slate-500 dark:text-slate-400 text-xs">{{ $row->user->email }}</td>
                            <td class="text-right font-bold font-mono">
                                {{ $row->value !== null ? number_format((float) $row->value, 2) : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 dark:text-slate-500">
                                @if($kpiId){{ __('No rows in range.') }}@else{{ __('Select a KPI above.') }}@endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('js')
@if($selectedKpi && ($chart['hasData'] ?? false))
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var isDark = document.documentElement.classList.contains('dark');
    var gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    var tickColor = isDark ? '#94a3b8' : '#64748b';

    const line = @json($chart['line']);
    const bar = @json($chart['bar']);

    if (line && document.getElementById('rptKpiLine')) {
        new Chart(document.getElementById('rptKpiLine'), {
            type: 'bar',
            data: { labels: line.labels, datasets: [{ label: @json(__('Total per day')), data: line.data, backgroundColor: 'rgba(16,185,129,0.8)', borderRadius: 4 }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, x: { ticks: { color: tickColor }, grid: { display: false } } } }
        });
    }
    if (bar && bar.labels && document.getElementById('rptKpiBarUser')) {
        new Chart(document.getElementById('rptKpiBarUser'), {
            type: 'bar',
            data: { labels: bar.labels, datasets: [{ label: @json(__('Total')), data: bar.values, backgroundColor: 'rgba(139,92,246,0.8)', borderRadius: 4 }] },
            options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, scales: { x: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, y: { ticks: { color: tickColor }, grid: { display: false } } } }
        });
    }
});
</script>
@endif
@endpush
