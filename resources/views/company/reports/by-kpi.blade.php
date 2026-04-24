@extends('adminlte::page')

@section('title', __('Report by KPI'))

@section('content_header')
    <h1>{{ __('KPI analysis — by measurement') }}</h1>
    <p class="text-muted mb-0">{{ __('Choose a KPI to see team contribution and the daily pattern') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <form method="get" class="form-inline flex-wrap align-items-end mb-4 kpi-filter-bar p-3 bg-white rounded shadow-sm">
        <div class="form-group mr-3 mb-2">
            <label for="kpi_id" class="mr-2 d-block text-muted small font-weight-bold">{{ __('KPI') }}</label>
            <select name="kpi_id" id="kpi_id" class="form-control" style="min-width: 220px;" onchange="this.form.submit()">
                <option value="">{{ __('Select…') }}</option>
                @foreach($kpis as $k)
                    <option value="{{ $k->id }}" @selected((string) $kpiId === (string) $k->id)>{{ $k->name }}</option>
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
        @if($kpiId)
            <a href="{{ route('company.reports.kpis.export', ['kpi_id' => $kpiId, 'from' => $from, 'to' => $to]) }}" class="btn btn-success mb-2 ml-1">
                <i class="fas fa-file-excel mr-1"></i> {{ __('Download Excel') }}
            </a>
        @endif
    </form>

    @if($selectedKpi && ($chart['hasData'] ?? false))
        <div class="row">
            <div class="col-lg-7 mb-3">
                <div class="card kpi-chart-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-calendar-day text-success mr-1"></i> {{ __('Daily total') }} — {{ $selectedKpi->name }}</h3>
                    </div>
                    <div class="card-body" style="height: 320px;">
                        <canvas id="rptKpiLine"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 mb-3">
                <div class="card kpi-chart-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-users text-info mr-1"></i> {{ __('By team member (range total)') }}</h3>
                    </div>
                    <div class="card-body" style="height: 320px;">
                        <canvas id="rptKpiBarUser"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @elseif($selectedKpi)
        <div class="alert alert-info"><i class="fas fa-info-circle mr-1"></i> {{ __('No numeric entries in this range.') }}</div>
    @endif

    <div class="card kpi-chart-card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fas fa-table mr-1"></i> {{ __('Detail table') }}</h3>
            @if($selectedKpi)
                <a href="{{ route('company.reports.kpis.export', ['kpi_id' => $selectedKpi->id, 'from' => $from, 'to' => $to]) }}" class="btn btn-sm btn-success">
                    <i class="fas fa-file-excel mr-1"></i> {{ __('Download Excel (same data)') }}
                </a>
            @endif
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-sm table-bordered table-striped mb-0 text-nowrap">
                <thead class="thead-dark">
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
                        <td class="text-muted small">{{ $selectedKpi?->name ?? '—' }}</td>
                        <td><span class="badge badge-light text-dark font-weight-normal">{{ $row->entry_date->format('Y-m-d') }}</span></td>
                        <td>{{ $row->user->name }}</td>
                        <td>{{ $row->user->email }}</td>
                        <td class="text-right font-weight-bold">{{ $row->value !== null ? number_format((float) $row->value, 2) : '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            @if($kpiId){{ __('No rows in range.') }}@else{{ __('Select a KPI.') }}@endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

@push('js')
    @if($selectedKpi && ($chart['hasData'] ?? false))
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const line = @json($chart['line']);
                const bar = @json($chart['bar']);
                if (line && document.getElementById('rptKpiLine')) {
                    new Chart(document.getElementById('rptKpiLine'), {
                        type: 'bar',
                        data: {
                            labels: line.labels,
                            datasets: [{
                                label: @json(__('Total per day')),
                                data: line.data,
                                backgroundColor: 'rgba(42, 157, 143, 0.75)',
                                borderRadius: 4,
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
                    });
                }
                if (bar && bar.labels && document.getElementById('rptKpiBarUser')) {
                    new Chart(document.getElementById('rptKpiBarUser'), {
                        type: 'bar',
                        data: {
                            labels: bar.labels,
                            datasets: [{
                                label: @json(__('Total')),
                                data: bar.values,
                                backgroundColor: 'rgba(123, 104, 238, 0.8)',
                                borderRadius: 4,
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: { x: { beginAtZero: true } }
                        }
                    });
                }
            });
        </script>
    @endif
@endpush
