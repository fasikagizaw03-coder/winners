@extends('layouts.app')

@section('title', __('Settings'))
@section('nav_title', __('Settings'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Settings') }}</h1>
            <p class="page-subtitle">{{ __('KPI management: section groups and definitions for the weekly entry sheet.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="card flex flex-col">
            <div class="card-body flex-1">
                <div class="w-11 h-11 rounded-2xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mb-4">
                    <i class="fas fa-layer-group text-blue-600 dark:text-blue-400 text-lg"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white mb-2">{{ __('Section groups') }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    {{ __('Group KPIs on the weekly sheet and reports (e.g. "Sales", "Service"). Order matters.') }}
                </p>
            </div>
            <div class="card-footer">
                <a href="{{ route('company.kpi-sections.index') }}" class="btn btn-primary w-full justify-center">
                    <i class="fas fa-arrow-right"></i> {{ __('Manage section groups') }}
                </a>
            </div>
        </div>

        <div class="card flex flex-col">
            <div class="card-body flex-1">
                <div class="w-11 h-11 rounded-2xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center mb-4">
                    <i class="fas fa-list-check text-emerald-600 dark:text-emerald-400 text-lg"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white mb-2">{{ __('KPI definitions') }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    {{ __('Define each line on the week grid: name, code, unit, section, and display order.') }}
                </p>
            </div>
            <div class="card-footer">
                <a href="{{ route('company.kpi-definitions.index') }}" class="btn btn-success w-full justify-center">
                    <i class="fas fa-arrow-right"></i> {{ __('Manage KPI definitions') }}
                </a>
            </div>
        </div>
    </div>
@endsection
