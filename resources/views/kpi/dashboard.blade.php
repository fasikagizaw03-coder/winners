@extends('adminlte::page')

@section('title', __('Home'))

@section('content_header')
    <h1>{{ __('Home') }}</h1>
    <p class="text-muted mb-0">{{ __('Charts for this week, week-over-week, and 30-day trends. Use Analytics for weekly totals in cards.') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <div class="row">
        <div class="col-lg-5 mb-3">
            <div class="card kpi-chart-card h-100">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-chart-pie text-info mr-1"></i> {{ __('This week — mix by KPI') }}</h3>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 280px;">
                    @if(array_sum($weekDist['values'] ?? []))
                        <canvas id="kpiWeekMix" class="w-100" style="max-height: 260px;"></canvas>
                    @else
                        <p class="text-muted text-center mb-0">{{ __('No entries this week yet.') }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-7 mb-3">
            <div class="card kpi-chart-card h-100">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-balance-scale text-primary mr-1"></i> {{ __('This week vs last week') }}</h3>
                </div>
                <div class="card-body" style="height: 280px;">
                    <canvas id="kpiWeekBar"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card kpi-chart-card">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-stream text-success mr-1"></i> {{ __('Last 30 days — daily trend') }}</h3>
                </div>
                <div class="card-body" style="height: 400px;">
                    @if(count($chartSeries) && collect($chartSeries)->sum(fn ($s) => count($s['points'])) > 0)
                        <canvas id="kpiTrend"></canvas>
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <p class="text-muted mb-0">{{ __('Enter data in Week entry to see trends here.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const weekDist = @json($weekDist);
            const weekCompare = @json($weekCompare);
            const series = @json($chartSeries);
            const colors = ['#3d5a80', '#2a9d8f', '#ee6c4d', '#7b68ee', '#4cc9f0', '#e9c46a', '#f4a261'];
            if (document.getElementById('kpiWeekMix') && weekDist && weekDist.values && weekDist.values.length && weekDist.values.reduce((a,b)=>a+b,0) > 0) {
                new Chart(document.getElementById('kpiWeekMix'), {
                    type: 'doughnut',
                    data: {
                        labels: weekDist.labels,
                        datasets: [{
                            data: weekDist.values,
                            backgroundColor: colors,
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
            if (document.getElementById('kpiWeekBar') && weekCompare && weekCompare.labels && weekCompare.labels.length) {
                new Chart(document.getElementById('kpiWeekBar'), {
                    type: 'bar',
                    data: {
                        labels: weekCompare.labels,
                        datasets: [
                            {
                                label: @json(__('This week')),
                                data: weekCompare.this_week,
                                backgroundColor: 'rgba(61, 90, 128, 0.85)',
                                borderRadius: 4,
                            },
                            {
                                label: @json(__('Last week')),
                                data: weekCompare.last_week,
                                backgroundColor: 'rgba(238, 108, 77, 0.7)',
                                borderRadius: 4,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } },
                        plugins: { legend: { position: 'top' } }
                    }
                });
            }
            if (document.getElementById('kpiTrend') && series && series.length && series.some(s => s.points && s.points.length)) {
                const labels = [...new Set(series.flatMap(s => s.points.map(p => p.x)))].sort();
                const rgba = ['rgba(61, 90, 128, 0.12)', 'rgba(42, 157, 143, 0.12)', 'rgba(238, 108, 77, 0.12)', 'rgba(123, 104, 238, 0.12)'];
                const datasets = series.map((s, i) => {
                    const col = colors[i % colors.length];
                    return {
                        label: s.kpi.name,
                        data: labels.map(d => {
                            const pt = s.points.find(p => p.x === d);
                            return pt && pt.y !== null ? pt.y : null;
                        }),
                        borderColor: col,
                        backgroundColor: rgba[i % rgba.length],
                        fill: true,
                        tension: 0.35,
                        spanGaps: true,
                    };
                });
                new Chart(document.getElementById('kpiTrend'), {
                    type: 'line',
                    data: { labels, datasets },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        scales: { y: { beginAtZero: true } },
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }
        });
    </script>
@endpush
