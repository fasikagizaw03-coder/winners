@extends('adminlte::page')

@section('title', __('Week entry'))

@section('content_header')
    @php
        $forQ = $targetUser->id !== auth()->id() ? ['for_user' => $targetUser->id] : [];
    @endphp
    <div class="d-flex flex-wrap justify-content-between align-items-start">
        <div class="mb-2 pr-3">
            <h1 class="mb-1">{{ $targetUser->company?->name ?? __('KPI week') }}</h1>
            <p class="text-uppercase small text-muted font-weight-bold mb-1">{{ __('Events follow-up format') }}</p>
            <h2 class="h4 text-muted font-weight-normal mb-0">
                {{ __('Week of') }} {{ $weekStart->format('M j') }} – {{ $weekEnd->format('M j, Y') }}
            </h2>
        </div>
        <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0">
            <div class="btn-group mb-2 mr-2" role="group">
                <a href="{{ route('kpi.week', array_merge(['week' => $weekStart->copy()->subWeek()->toDateString()], $forQ)) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-chevron-left mr-1"></i> {{ __('Previous week') }}
                </a>
                <a href="{{ route('kpi.week', array_merge(['week' => $weekStart->copy()->addWeek()->toDateString()], $forQ)) }}" class="btn btn-outline-secondary btn-sm">
                    {{ __('Next week') }} <i class="fas fa-chevron-right ml-1"></i>
                </a>
            </div>
            <a href="{{ route('kpi.week.export', array_merge(['week' => $weekStart->toDateString()], $forQ)) }}" class="btn btn-success btn-sm mb-2">
                <i class="fas fa-file-excel mr-1"></i> {{ __('Download Excel (this week)') }}
            </a>
        </div>
    </div>
    @if($targetUser->id !== auth()->id())
        <p class="text-muted mb-0">{{ __('Viewing') }}: <strong>{{ $targetUser->name }}</strong> ({{ __('read-only') }})</p>
    @endif
@stop

@section('content')
    @include('partials.flash')
    @php
        $dayCount = $days->count();
        $todayStart = \Carbon\Carbon::now(config('kpi.timezone'))->startOfDay();
        $planFuture = $weekStart->isAfter($todayStart);
    @endphp

    <div class="alert alert-light border kpi-week-hint mb-3">
        <i class="fas fa-info-circle text-info mr-1"></i>
        {{ __('All rows are optional — enter counts only for activities you did. The Weekly plan column is for your target for the week; day columns are actuals. Leave cells empty if not applicable.') }}
    </div>

    @if($kpis->isEmpty())
        <div class="alert alert-warning">{{ __('Your company has no active KPIs yet. Ask an admin to add them under KPI definitions.') }}</div>
    @elseif($readOnly)
        <div class="alert alert-info">{{ __('Admins can view team members’ weeks here. Values are not editable in this view.') }}</div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-body table-responsive p-0">
            @if($canEditPast)
            <form method="post" action="{{ route('kpi.week.update') }}">
                @csrf
                <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
            @endif
                    <table class="table table-bordered table-sm table-striped mb-0 text-nowrap align-middle kpi-week-table">
                        <thead class="thead-light">
                        <tr>
                            <th style="min-width: 12rem;">{{ __('Activity') }}</th>
                            <th class="text-center bg-light" style="min-width: 5.5rem;">
                                <div class="small text-uppercase text-muted">{{ __('Weekly plan') }}</div>
                                <div class="text-muted small font-weight-normal">{{ __('target') }}</div>
                                @if($planFuture)
                                    <span class="badge badge-secondary">{{ __('Future') }}</span>
                                @endif
                            </th>
                            @foreach($days as $d)
                                @php $future = $d->isAfter($todayStart); @endphp
                                <th class="text-center @if($future) text-muted @endif">
                                    <div class="small text-uppercase text-muted">{{ $d->translatedFormat('D') }}</div>
                                    <div>{{ $d->format('j M') }}</div>
                                    @if($future)
                                        <span class="badge badge-secondary">{{ __('Future') }}</span>
                                    @endif
                                </th>
                            @endforeach
                            <th class="text-center bg-light font-weight-bold text-dark" style="min-width: 5.5rem;">{{ __('Total') }}</th>
                        </tr>
                        </thead>
                        @foreach($kpisBySection as $sectionKey => $sectionKpis)
                            <tbody class="kpi-section-tbody">
                            <tr class="kpi-section-row">
                                <td class="kpi-section-title" colspan="{{ 3 + $dayCount }}">
                                    <i class="fas fa-folder-open text-warning mr-2"></i>
                                    <strong>{{ $sectionKey === '__none__' ? __('Other') : $sectionKey }}</strong>
                                </td>
                            </tr>
                            @foreach($sectionKpis as $kpi)
                            <tr>
                                <th scope="row" class="bg-white font-weight-normal pl-4">
                                    {{ $kpi->name }}
                                    @if($kpi->unit)
                                        <div class="small text-muted">{{ $kpi->unit }}</div>
                                    @endif
                                </th>
                                @php
                                    $planCell = $values->get($kpi->id.'|__plan__');
                                    $planV = $planCell?->value;
                                @endphp
                                <td class="p-1 text-center @if($planFuture) bg-light @endif">
                                    @if($canEditPast && ! $planFuture)
                                        <input type="text" inputmode="decimal" name="plan[{{ $kpi->id }}]" value="{{ $planV !== null ? rtrim(rtrim(number_format((float) $planV, 4, '.', ''), '0'), '.') : '' }}" class="form-control form-control-sm text-center kpi-week-input" placeholder="—" autocomplete="off" title="{{ __('Optional') }}">
                                    @else
                                        <span class="d-block py-1">{{ $planV !== null ? number_format((float) $planV, 2) : '—' }}</span>
                                    @endif
                                </td>
                                @foreach($days as $d)
                                    @php
                                        $future = $d->isAfter($todayStart);
                                        $key = $kpi->id.'|'.$d->toDateString();
                                        $cell = $values->get($key);
                                        $v = $cell?->value;
                                    @endphp
                                    <td class="p-1 text-center @if($future) bg-light @endif">
                                        @if($canEditPast && ! $future)
                                            <input type="text" inputmode="decimal" name="grid[{{ $kpi->id }}][{{ $d->toDateString() }}]" value="{{ $v !== null ? rtrim(rtrim(number_format((float) $v, 4, '.', ''), '0'), '.') : '' }}" class="form-control form-control-sm text-center kpi-week-input" placeholder="—" autocomplete="off" title="{{ __('Optional') }}">
                                        @else
                                            <span class="d-block py-1">{{ $v !== null ? number_format((float) $v, 2) : '—' }}</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center font-weight-bold bg-light align-middle kpi-week-total-cell">
                                    {{ number_format($kpiRowTotals[$kpi->id], 2) }}
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        @endforeach
                    </table>
            @if($canEditPast)
                <div class="card-footer d-flex flex-wrap justify-content-between align-items-center">
                    <p class="small text-muted mb-0 mr-2">{{ __('The weekly plan and future days stay locked until that week or day is current or past. You can fill day counts for past days anytime.') }}</p>
                    <button type="submit" class="btn btn-primary" @if($kpis->isEmpty() || $readOnly) disabled @endif>{{ __('Save week') }}</button>
                </div>
            </form>
            @endif
        </div>
    </div>
@stop
