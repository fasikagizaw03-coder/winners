@extends('adminlte::page')

@section('title', __('Analytics'))

@section('content_header')
    <h1>{{ __('Analytics') }}</h1>
    <p class="text-muted mb-0">{{ __('Pick the calendar weeks to compare. Cards show your total (sum of daily entries) per KPI for each week.') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <div class="card kpi-chart-card mb-4">
        <div class="card-header border-0 d-flex flex-wrap align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fas fa-calendar-check text-primary mr-1"></i> {{ __('Weeks to analyze') }}</h3>
            <span class="text-muted small">{{ __('Up to :n weeks', ['n' => 8]) }}</span>
        </div>
        <div class="card-body">
            <form method="get" action="{{ route('kpi.analytics') }}" class="kpi-analytics-filters" id="kpi-analytics-form">
                <div class="row">
                    @foreach($weekChoices as $choice)
                        <div class="col-6 col-md-4 col-lg-3 mb-2">
                            <div class="custom-control custom-checkbox">
                                <input
                                    class="custom-control-input"
                                    type="checkbox"
                                    name="weeks[]"
                                    id="w-{{ $choice['start'] }}"
                                    value="{{ $choice['start'] }}"
                                    @checked(in_array($choice['start'], $selectedStarts, true))
                                >
                                <label class="custom-control-label small" for="w-{{ $choice['start'] }}">{{ $choice['label'] }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex flex-wrap align-items-center mt-3">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-sync-alt mr-1"></i> {{ __('Update cards') }}
                    </button>
                    <a href="{{ route('kpi.analytics') }}" class="btn btn-outline-secondary">{{ __('Reset to last :n weeks', ['n' => 3]) }}</a>
                </div>
            </form>
        </div>
    </div>

    @if(count($rows) === 0)
        <div class="alert alert-info mb-0">{{ __('No active KPIs for your company yet.') }}</div>
    @else
        <p class="text-muted small mb-3">
            {{ __('Showing totals for:') }}
            @foreach($weeks as $w)
                <span class="badge badge-light border mr-1">{{ $w['label'] }}</span>
            @endforeach
        </p>

        @php
            $icons = ['fa-bullseye', 'fa-phone', 'fa-handshake', 'fa-users', 'fa-star', 'fa-chart-line'];
        @endphp
        <div class="row">
            @foreach($rows as $idx => $row)
                <div class="col-md-6 col-xl-4 mb-3">
                    <div class="card kpi-compare-card kpi-tone-{{ $idx % 6 }} h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                                <div>
                                    <div class="kpi-compare-icon"><i class="fas {{ $icons[$idx % 6] }}"></i></div>
                                    <h2 class="h6 text-muted text-uppercase font-weight-bold mb-3">{{ $row['kpi']->name }}</h2>
                                </div>
                            </div>
                            <div class="table-responsive kpi-analytics-table-wrap">
                                <table class="table table-sm table-borderless mb-0">
                                    <thead>
                                    <tr class="text-muted small">
                                        <th class="pl-0 border-0 pb-1">{{ __('Week') }}</th>
                                        <th class="text-right pr-0 border-0 pb-1">{{ __('Total') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($weeks as $w)
                                        <tr>
                                            <td class="pl-0 align-middle text-dark small border-top">{{ $w['label'] }}</td>
                                            <td class="text-right pr-0 align-middle font-weight-bold text-dark border-top">
                                                {{ number_format($row['totals'][$w['start']] ?? 0, 2) }}
                                                @if($row['kpi']->unit)
                                                    <span class="text-muted small font-weight-normal">{{ $row['kpi']->unit }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@stop

