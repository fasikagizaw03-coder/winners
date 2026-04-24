@extends('adminlte::page')

@section('title', __('Settings'))

@section('content_header')
    <h1>{{ __('Settings') }}</h1>
    <p class="text-muted mb-0">
        {{ __('KPI management: section groups and definitions for the weekly entry sheet. Use the sidebar under Settings to jump straight to each area.') }}
    </p>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="card card-outline card-primary h-100">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group text-primary mr-1"></i> {{ __('Section groups') }}</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        {{ __('Group KPIs on the weekly sheet and reports (e.g. “Sales”, “Service”). Order matters.') }}
                    </p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('company.kpi-sections.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-right mr-1"></i> {{ __('Manage section groups') }}
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="card card-outline card-success h-100">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list text-success mr-1"></i> {{ __('KPI definitions') }}</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        {{ __('Define each line on the week grid: name, code, unit, section, and display order.') }}
                    </p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('company.kpi-definitions.index') }}" class="btn btn-success">
                        <i class="fas fa-arrow-right mr-1"></i> {{ __('Manage KPI definitions') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
