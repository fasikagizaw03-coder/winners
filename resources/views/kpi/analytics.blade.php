@extends('layouts.app')

@section('title', __('Analytics'))
@section('nav_title', __('Analytics'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Analytics') }}</h1>
            <p class="page-subtitle">{{ __('Pick calendar weeks to compare. Cards show your total per KPI for each week.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    {{-- Week selector --}}
    <div class="card mb-6">
        <div class="card-header">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-calendar-check text-blue-500"></i> {{ __('Weeks to analyze') }}
            </h2>
            <span class="text-xs text-slate-400">{{ __('Up to :n weeks', ['n' => 8]) }}</span>
        </div>
        <div class="card-body">
            <form method="get" action="{{ route('kpi.analytics') }}" id="kpi-analytics-form">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 mb-5">
                    @foreach($weekChoices as $choice)
                        <label class="flex items-center gap-2.5 cursor-pointer group p-2.5 rounded-xl
                                      border border-slate-200 dark:border-slate-700
                                      hover:border-blue-300 dark:hover:border-blue-600
                                      hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-all
                                      has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 dark:has-[:checked]:bg-blue-900/20">
                            <input type="checkbox" name="weeks[]"
                                   id="w-{{ $choice['start'] }}"
                                   value="{{ $choice['start'] }}"
                                   @checked(in_array($choice['start'], $selectedStarts, true))
                                   class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 focus:ring-offset-0 border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800">
                            <span class="text-sm text-slate-600 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">
                                {{ $choice['label'] }}
                            </span>
                        </label>
                    @endforeach
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> {{ __('Update cards') }}
                    </button>
                    <a href="{{ route('kpi.analytics') }}" class="btn btn-secondary">
                        {{ __('Reset to last :n weeks', ['n' => 3]) }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    @if(count($rows) === 0)
        <div class="alert alert-info">
            <i class="fas fa-info-circle shrink-0"></i>
            <span>{{ __('No active KPIs for your company yet.') }}</span>
        </div>
    @else
        {{-- Selected weeks summary --}}
        <div class="flex flex-wrap gap-1.5 mb-5">
            <span class="text-xs text-slate-500 dark:text-slate-400 self-center">{{ __('Showing:') }}</span>
            @foreach($weeks as $w)
                <span class="badge badge-blue">{{ $w['label'] }}</span>
            @endforeach
        </div>

        @php
            $gradients = [
                'from-blue-500/10 to-blue-600/5',
                'from-teal-500/10 to-teal-600/5',
                'from-violet-500/10 to-violet-600/5',
                'from-orange-500/10 to-orange-600/5',
                'from-emerald-500/10 to-emerald-600/5',
                'from-pink-500/10 to-pink-600/5',
            ];
            $iconColors = ['text-blue-500','text-teal-500','text-violet-500','text-orange-500','text-emerald-500','text-pink-500'];
            $icons = ['fa-bullseye','fa-phone','fa-handshake','fa-users','fa-star','fa-chart-line'];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($rows as $idx => $row)
                @php $gi = $idx % 6; @endphp
                <div class="card overflow-hidden">
                    <div class="card-body bg-gradient-to-br {{ $gradients[$gi] }}">
                        <div class="flex items-start gap-3 mb-4">
                            <div class="w-10 h-10 rounded-2xl bg-white dark:bg-slate-700 shadow-sm flex items-center justify-center shrink-0">
                                <i class="fas {{ $icons[$gi] }} {{ $iconColors[$gi] }} text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate">
                                    {{ $row['kpi']->name }}
                                </p>
                                @if($row['kpi']->unit)
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $row['kpi']->unit }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="space-y-2">
                            @foreach($weeks as $w)
                                @php $total = $row['totals'][$w['start']] ?? 0; @endphp
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $w['label'] }}</span>
                                    <span class="text-sm font-bold text-slate-900 dark:text-white font-mono">
                                        {{ number_format($total, 2) }}
                                    </span>
                                </div>
                                @if(!$loop->last)
                                    <div class="h-px bg-slate-100 dark:bg-slate-700/50"></div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
