@extends('layouts.app')

@section('title', __('Week entry'))
@section('nav_title', __('Week entry'))

@section('content_header')
    @php
        $forQ = $targetUser->id !== auth()->id() ? ['for_user' => $targetUser->id] : [];
    @endphp
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $targetUser->company?->name ?? __('KPI week') }}</h1>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-0.5">{{ __('Events follow-up format') }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                {{ __('Week of') }} {{ $weekStart->format('M j') }} – {{ $weekEnd->format('M j, Y') }}
            </p>
            @if($targetUser->id !== auth()->id())
                <p class="mt-1 text-sm text-amber-600 dark:text-amber-400 font-medium">
                    <i class="fas fa-eye mr-1"></i> {{ __('Viewing') }}: <strong>{{ $targetUser->name }}</strong> ({{ __('read-only') }})
                </p>
            @endif
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <div class="flex items-center gap-1">
                <a href="{{ route('kpi.week', array_merge(['week' => $weekStart->copy()->subWeek()->toDateString()], $forQ)) }}"
                   class="btn btn-outline btn-sm">
                    <i class="fas fa-chevron-left text-[10px]"></i> {{ __('Prev') }}
                </a>
                <a href="{{ route('kpi.week', array_merge(['week' => $weekStart->copy()->addWeek()->toDateString()], $forQ)) }}"
                   class="btn btn-outline btn-sm">
                    {{ __('Next') }} <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>
            <a href="{{ route('kpi.week.export', array_merge(['week' => $weekStart->toDateString()], $forQ)) }}"
               class="btn btn-success btn-sm">
                <i class="fas fa-file-excel text-[10px]"></i> {{ __('Excel') }}
            </a>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    @php
        $dayCount = $days->count();
        $todayStart = \Carbon\Carbon::now(config('kpi.timezone'))->startOfDay();
        $planFuture = $weekStart->isAfter($todayStart);
    @endphp

    <div class="alert alert-info mb-4">
        <i class="fas fa-circle-info shrink-0 mt-0.5"></i>
        <span>{{ __('All rows are optional — enter counts only for activities you did. The Weekly plan column is for your target for the week; day columns are actuals. Leave cells empty if not applicable.') }}</span>
    </div>

    @if($kpis->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-triangle-exclamation shrink-0"></i>
            <span>{{ __('Your company has no active KPIs yet. Ask an admin to add them under KPI definitions.') }}</span>
        </div>
    @elseif($readOnly)
        <div class="alert alert-warning">
            <i class="fas fa-lock shrink-0"></i>
            <span>{{ __('Admins can view team members\' weeks here. Values are not editable in this view.') }}</span>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="overflow-x-auto -webkit-overflow-scrolling-touch">
            @if($canEditPast)
            <form method="post" action="{{ route('kpi.week.update') }}">
                @csrf
                <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
            @endif
                <table class="w-full text-sm border-collapse" style="min-width: max-content;">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-700">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider sticky left-0 bg-slate-50 dark:bg-slate-900/90 z-10 min-w-44 shadow-[1px_0_0_0_rgba(0,0,0,0.06)] dark:shadow-[1px_0_0_0_rgba(255,255,255,0.04)]">
                                {{ __('Activity') }}
                            </th>
                            <th class="text-center px-3 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider min-w-20 bg-blue-50/50 dark:bg-blue-900/10">
                                <div>{{ __('Weekly plan') }}</div>
                                <div class="font-normal normal-case text-slate-400 dark:text-slate-500">{{ __('target') }}</div>
                                @if($planFuture)
                                    <span class="badge badge-slate mt-1">{{ __('Future') }}</span>
                                @endif
                            </th>
                            @foreach($days as $d)
                                @php $future = $d->isAfter($todayStart); @endphp
                                <th class="text-center px-3 py-3 text-xs font-semibold uppercase tracking-wider min-w-20
                                           {{ $future ? 'text-slate-400 dark:text-slate-600' : 'text-slate-500 dark:text-slate-400' }}">
                                    <div>{{ $d->translatedFormat('D') }}</div>
                                    <div class="font-normal normal-case">{{ $d->format('j M') }}</div>
                                    @if($future)
                                        <span class="badge badge-slate mt-1">{{ __('Future') }}</span>
                                    @endif
                                </th>
                            @endforeach
                            <th class="text-center px-3 py-3 text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider min-w-20 bg-slate-100/80 dark:bg-slate-900/60">
                                {{ __('Total') }}
                            </th>
                        </tr>
                    </thead>

                    @foreach($kpisBySection as $sectionKey => $sectionKpis)
                        <tbody>
                            <tr class="bg-amber-50/50 dark:bg-amber-900/10 border-b border-amber-100 dark:border-amber-900/30">
                                <td colspan="{{ 3 + $dayCount }}"
                                    class="px-4 py-2 text-xs font-bold text-amber-700 dark:text-amber-400 uppercase tracking-wider">
                                    <i class="fas fa-folder-open mr-1.5 opacity-70"></i>
                                    {{ $sectionKey === '__none__' ? __('Other') : $sectionKey }}
                                </td>
                            </tr>
                            @foreach($sectionKpis as $kpi)
                                <tr class="border-b border-slate-100 dark:border-slate-700/40 hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                                    <th scope="row" class="text-left px-4 py-2 font-normal text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 sticky left-0 z-10 shadow-[1px_0_0_0_rgba(0,0,0,0.06)] dark:shadow-[1px_0_0_0_rgba(255,255,255,0.04)]">
                                        <span class="pl-3">{{ $kpi->name }}</span>
                                        @if($kpi->unit)
                                            <span class="block pl-3 text-xs text-slate-400">{{ $kpi->unit }}</span>
                                        @endif
                                    </th>

                                    @php
                                        $planCell = $values->get($kpi->id.'|__plan__');
                                        $planV = $planCell?->value;
                                    @endphp
                                    <td class="px-2 py-1.5 text-center {{ $planFuture ? 'bg-slate-50 dark:bg-slate-900/30' : 'bg-blue-50/30 dark:bg-blue-900/5' }}">
                                        @if($canEditPast && ! $planFuture)
                                            <input type="number" inputmode="numeric"
                                                   name="plan[{{ $kpi->id }}]"
                                                   value="{{ $planV !== null ? (int) round((float) $planV) : '' }}"
                                                   step="1" min="0"
                                                   class="kpi-week-input"
                                                   placeholder="—" autocomplete="off">
                                        @else
                                            <span class="text-sm text-slate-500 dark:text-slate-400">
                                                {{ $planV !== null ? number_format((int) round((float) $planV)) : '—' }}
                                            </span>
                                        @endif
                                    </td>

                                    @foreach($days as $d)
                                        @php
                                            $future = $d->isAfter($todayStart);
                                            $key = $kpi->id.'|'.$d->toDateString();
                                            $cell = $values->get($key);
                                            $v = $cell?->value;
                                        @endphp
                                        <td class="px-2 py-1.5 text-center {{ $future ? 'bg-slate-50/80 dark:bg-slate-900/30' : '' }}">
                                            @if($canEditPast && ! $future)
                                                <input type="number" inputmode="numeric"
                                                       name="grid[{{ $kpi->id }}][{{ $d->toDateString() }}]"
                                                       value="{{ $v !== null ? (int) round((float) $v) : '' }}"
                                                       step="1" min="0"
                                                       class="kpi-week-input"
                                                       placeholder="—" autocomplete="off">
                                            @else
                                                <span class="text-sm {{ $future ? 'text-slate-300 dark:text-slate-600' : 'text-slate-600 dark:text-slate-300' }}">
                                                    {{ $v !== null ? number_format((int) round((float) $v)) : '—' }}
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach

                                    <td class="px-3 py-2 text-center font-bold text-sm text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-slate-900/40 font-mono">
                                        {{ number_format((int) round($kpiRowTotals[$kpi->id])) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endforeach
                </table>

            @if($canEditPast)
                <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-700/50 flex flex-wrap items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/30">
                    <p class="text-xs text-slate-400 dark:text-slate-500 max-w-md">
                        {{ __('The weekly plan and future days stay locked until that week or day is current or past. You can fill day counts for past days anytime.') }}
                    </p>
                    <button type="submit" class="btn btn-primary" @if($kpis->isEmpty() || $readOnly) disabled @endif>
                        <i class="fas fa-floppy-disk"></i> {{ __('Save week') }}
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
@endsection
