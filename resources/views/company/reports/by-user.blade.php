@extends('layouts.app')

@section('title', __('Report by user'))
@section('nav_title', __('By user'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('KPI analysis — by user') }}</h1>
            <p class="page-subtitle">{{ __('Pick a member and date range, then step through one calendar week at a time.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    {{-- Filter bar --}}
    <div class="card card-body mb-5">
        <form method="get" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-48">
                <label for="user_id" class="form-label">{{ __('Team member') }}</label>
                <select name="user_id" id="user_id" class="form-select" onchange="this.form.submit()">
                    <option value="">{{ __('Select…') }}</option>
                    @foreach($team as $u)
                        <option value="{{ $u->id }}" @selected((string) $userId === (string) $u->id)>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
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
                @if($userId && $selectedUser && $activeWeekStart)
                    <a href="{{ route('company.reports.users.export', ['user_id' => $userId, 'from' => $from, 'to' => $to, 'week_start' => $activeWeekStart]) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel"></i> {{ __('Export Excel') }}
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if($selectedUser && ($chart['hasData'] ?? false))
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">
            <div class="chart-card lg:col-span-2">
                <div class="card-header">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-chart-area text-blue-500"></i>
                        {{ __('Daily total — :name', ['name' => $selectedUser->name]) }}
                    </h2>
                </div>
                <div class="p-5 h-64 relative">
                    <canvas id="rptUserLine"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <div class="card-header">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-chart-pie text-amber-500"></i> {{ __('Share by KPI') }}
                    </h2>
                </div>
                <div class="p-5 flex items-center justify-center" style="min-height: 256px;">
                    <canvas id="rptUserDoughnut" class="max-h-56"></canvas>
                </div>
            </div>
        </div>
    @elseif($selectedUser)
        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle shrink-0"></i>
            <span>{{ __('No numeric entries in this range (charts are empty; the weekly table may still list KPIs with no values).') }}</span>
        </div>
    @endif

    @if($selectedUser && $currentWeekBlock)
        {{-- Week navigation --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-1.5">
                @if($prevWeekStart)
                    <a href="{{ route('company.reports.users', ['user_id' => $userId, 'from' => $from, 'to' => $to, 'week_start' => $prevWeekStart]) }}"
                       class="btn btn-outline btn-sm">
                        <i class="fas fa-chevron-left text-[10px]"></i> {{ __('Previous week') }}
                    </a>
                @else
                    <button class="btn btn-outline btn-sm" disabled>
                        <i class="fas fa-chevron-left text-[10px]"></i> {{ __('Previous week') }}
                    </button>
                @endif
                @if($nextWeekStart)
                    <a href="{{ route('company.reports.users', ['user_id' => $userId, 'from' => $from, 'to' => $to, 'week_start' => $nextWeekStart]) }}"
                       class="btn btn-outline btn-sm">
                        {{ __('Next week') }} <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                @else
                    <button class="btn btn-outline btn-sm" disabled>
                        {{ __('Next week') }} <i class="fas fa-chevron-right text-[10px]"></i>
                    </button>
                @endif
            </div>
            @if($weekCount > 0 && $activeWeekIndex)
                <span class="text-xs text-slate-400">{{ __('Week :n of :total', ['n' => $activeWeekIndex, 'total' => $weekCount]) }}</span>
            @endif
        </div>

        {{-- Week report card --}}
        <div class="card overflow-hidden mb-4">
            <div class="py-5 px-5 text-center border-b border-slate-100 dark:border-slate-700/50 bg-gradient-to-b from-slate-50 to-white dark:from-slate-800/80 dark:to-slate-800">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $company?->name ?? __('Your company') }}</h2>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-0.5">{{ __('Events follow-up format') }}</p>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1.5">
                    {{ __('From :from to :to', ['from' => $currentWeekBlock['weekStart']->format('M j, Y'), 'to' => $currentWeekBlock['weekEnd']->format('M j, Y')]) }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="min-w-48">{{ __('Activity') }}</th>
                            <th class="text-right min-w-16">{{ __('Plan') }}</th>
                            @foreach($currentWeekBlock['dayLabels'] as $label)
                                <th class="text-right min-w-14">{{ $label }}</th>
                            @endforeach
                            <th class="text-right min-w-16 font-bold">{{ __('Total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($currentWeekBlock['groups'] as $group)
                            <tr class="bg-slate-50 dark:bg-slate-900/40">
                                <td colspan="{{ 3 + count($currentWeekBlock['dayLabels']) }}"
                                    class="py-2 px-4 text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                    <i class="fas fa-folder-open text-amber-500 mr-2"></i>
                                    {{ rtrim($group['sectionLabel'], " \t;") }}
                                </td>
                            </tr>
                            @foreach($group['rows'] as $line)
                                <tr>
                                    <td class="pl-8 text-slate-700 dark:text-slate-300">— {{ $line['kpi']->name }}</td>
                                    <td class="text-right font-mono text-xs">
                                        @if(($line['weekPlan'] ?? null) !== null){{ number_format((float) $line['weekPlan'], 2) }}@endif
                                    </td>
                                    @foreach($line['dayValues'] as $v)
                                        <td class="text-right font-mono text-xs">
                                            @if($v !== null){{ number_format((float) $v, 2) }}@endif
                                        </td>
                                    @endforeach
                                    <td class="text-right font-bold font-mono text-xs text-slate-900 dark:text-white">
                                        {{ number_format((float) $line['total'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/50 text-xs text-slate-400 text-center italic">
                {{ __('Member') }}: {{ $selectedUser->name }} — {{ $selectedUser->email }}
            </div>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('company.reports.users.export', ['user_id' => $selectedUser->id, 'from' => $from, 'to' => $to, 'week_start' => $activeWeekStart]) }}"
               class="btn btn-success">
                <i class="fas fa-file-excel"></i> {{ __('Download Excel (this week)') }}
            </a>
        </div>

    @elseif($selectedUser)
        <div class="card card-body text-center text-slate-400 dark:text-slate-500 py-12">
            <i class="fas fa-calendar-xmark text-3xl opacity-30 mb-3 block"></i>
            {{ __('No full calendar week overlaps your date range. Widen From/To so at least one full week (Mon–Sun) is included.') }}
        </div>
    @else
        <div class="card card-body text-center text-slate-400 dark:text-slate-500 py-12">
            <i class="fas fa-user-clock text-3xl opacity-30 mb-3 block"></i>
            {{ __('Select a user to load the weekly table.') }}
        </div>
    @endif
@endsection

@push('js')
@if($selectedUser && ($chart['hasData'] ?? false))
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var isDark = document.documentElement.classList.contains('dark');
    var gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    var tickColor = isDark ? '#94a3b8' : '#64748b';

    const line = @json($chart['line']);
    const dnut = @json($chart['doughnut']);

    if (line && document.getElementById('rptUserLine')) {
        new Chart(document.getElementById('rptUserLine'), {
            type: 'line',
            data: { labels: line.labels, datasets: [{ label: @json(__('Daily total')), data: line.data, borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.1)', fill: true, tension: 0.3 }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, x: { ticks: { color: tickColor }, grid: { display: false } } } }
        });
    }
    if (dnut && dnut.labels && dnut.labels.length && document.getElementById('rptUserDoughnut')) {
        new Chart(document.getElementById('rptUserDoughnut'), {
            type: 'doughnut',
            data: { labels: dnut.labels, datasets: [{ data: dnut.values, backgroundColor: ['#3b82f6','#2dd4bf','#f97316','#a78bfa','#38bdf8','#facc15','#fb923c'], borderWidth: 3, borderColor: isDark ? '#1e293b' : '#fff' }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { color: tickColor, boxWidth: 12 } } } }
        });
    }
});
</script>
@endif
@endpush
