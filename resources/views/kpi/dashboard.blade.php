@extends('layouts.app')

@section('title', __('KPI Dashboard'))
@section('nav_title', __('KPI Dashboard'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('My KPI Dashboard') }}</h1>
            <p class="page-subtitle">{{ __('Charts for this week, week-over-week, and 30-day trends.') }}</p>
        </div>
        <a href="{{ route('kpi.analytics') }}" class="btn btn-secondary">
            <i class="fas fa-chart-area"></i> {{ __('Analytics') }}
        </a>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-4">
        {{-- Doughnut --}}
        <div class="chart-card lg:col-span-2">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-chart-pie text-blue-500"></i> {{ __('This week — mix by KPI') }}
                </h2>
            </div>
            <div class="p-5 flex items-center justify-center" style="min-height: 260px;">
                @if(array_sum($weekDist['values'] ?? []))
                    <canvas id="kpiWeekMix" class="max-h-56"></canvas>
                @else
                    <div class="flex flex-col items-center gap-2 text-slate-400 dark:text-slate-600">
                        <i class="fas fa-chart-pie text-3xl opacity-30"></i>
                        <p class="text-sm text-center">{{ __('No entries this week yet.') }}</p>
                        <a href="{{ route('kpi.week') }}" class="btn btn-primary btn-sm mt-1">{{ __('Enter data →') }}</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Bar comparison --}}
        <div class="chart-card lg:col-span-3">
            <div class="card-header">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-balance-scale text-violet-500"></i> {{ __('This week vs last week') }}
                </h2>
            </div>
            <div class="p-5 h-64 relative">
                <canvas id="kpiWeekBar"></canvas>
            </div>
        </div>
    </div>

    {{-- Trend --}}
    <div class="chart-card">
        <div class="card-header">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-stream text-emerald-500"></i> {{ __('Last 30 days — daily trend') }}
            </h2>
        </div>
        <div class="p-5 h-80 relative">
            @if(count($chartSeries) && collect($chartSeries)->sum(fn ($s) => count($s['points'])) > 0)
                <canvas id="kpiTrend"></canvas>
            @else
                <div class="absolute inset-0 flex flex-col items-center justify-center gap-3 text-slate-400 dark:text-slate-600">
                    <i class="fas fa-chart-line text-4xl opacity-30"></i>
                    <p class="text-sm">{{ __('Enter data in Week entry to see trends here.') }}</p>
                    <a href="{{ route('kpi.week') }}" class="btn btn-primary btn-sm">{{ __('Go to Week entry →') }}</a>
                </div>
            @endif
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
    var borderColor = isDark ? '#1e293b' : '#ffffff';

    const colors = ['#3b82f6','#2dd4bf','#f97316','#a78bfa','#38bdf8','#facc15','#fb923c'];
    const weekDist = @json($weekDist);
    const weekCompare = @json($weekCompare);
    const series = @json($chartSeries);

    if (document.getElementById('kpiWeekMix') && weekDist && weekDist.values && weekDist.values.reduce((a,b)=>a+b,0) > 0) {
        new Chart(document.getElementById('kpiWeekMix'), {
            type: 'doughnut',
            data: { labels: weekDist.labels, datasets: [{ data: weekDist.values, backgroundColor: colors, borderWidth: 3, borderColor }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { color: tickColor, boxWidth: 12, padding: 12 } } } }
        });
    }

    if (document.getElementById('kpiWeekBar') && weekCompare && weekCompare.labels && weekCompare.labels.length) {
        new Chart(document.getElementById('kpiWeekBar'), {
            type: 'bar',
            data: {
                labels: weekCompare.labels,
                datasets: [
                    { label: @json(__('This week')), data: weekCompare.this_week, backgroundColor: 'rgba(59,130,246,0.85)', borderRadius: 4 },
                    { label: @json(__('Last week')), data: weekCompare.last_week, backgroundColor: 'rgba(249,115,22,0.7)', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, x: { ticks: { color: tickColor }, grid: { display: false } } },
                plugins: { legend: { position: 'top', labels: { color: tickColor, boxWidth: 12 } } }
            }
        });
    }

    if (document.getElementById('kpiTrend') && series && series.length && series.some(s => s.points && s.points.length)) {
        const labels = [...new Set(series.flatMap(s => s.points.map(p => p.x)))].sort();
        const datasets = series.map((s, i) => {
            const col = colors[i % colors.length];
            return {
                label: s.kpi.name,
                data: labels.map(d => { const pt = s.points.find(p => p.x === d); return pt && pt.y !== null ? pt.y : null; }),
                borderColor: col, backgroundColor: col.replace(')', ', 0.08)').replace('rgb', 'rgba'),
                fill: true, tension: 0.35, spanGaps: true, borderWidth: 2
            };
        });
        new Chart(document.getElementById('kpiTrend'), {
            type: 'line',
            data: { labels, datasets },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, x: { ticks: { color: tickColor }, grid: { display: false } } },
                plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 12, padding: 12 } } }
            }
        });
    }
});
</script>
@endpush
