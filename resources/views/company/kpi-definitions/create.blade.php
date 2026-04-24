@extends('adminlte::page')

@section('title', __('Add KPI'))

@section('content_header')
    <h1>{{ __('Add KPI') }}</h1>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-primary" style="max-width: 32rem;">
        <form method="post" action="{{ route('company.kpi-definitions.store') }}">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="name">{{ __('Name') }}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="kpi_section_id">{{ __('Section / group') }} <span class="text-muted">({{ __('optional') }})</span></label>
                    <select name="kpi_section_id" id="kpi_section_id" class="form-control">
                        <option value="">{{ __('— None —') }}</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" @selected((string) old('kpi_section_id') === (string) $section->id)>{{ $section->name }}</option>
                        @endforeach
                    </select>
                    <p class="form-text text-muted small mb-0">
                        <a href="{{ route('company.kpi-sections.index') }}">{{ __('Manage section groups') }}</a>
                    </p>
                </div>
                <div class="form-group">
                    <label for="code">{{ __('Code') }} <span class="text-muted">({{ __('optional; auto from name if empty') }})</span></label>
                    <input type="text" name="code" id="code" class="form-control" value="{{ old('code') }}" placeholder="e.g. invites">
                </div>
                <div class="form-group">
                    <label for="unit">{{ __('Unit') }}</label>
                    <input type="text" name="unit" id="unit" class="form-control" value="{{ old('unit') }}" placeholder="e.g. people, points">
                </div>
                <div class="form-group mb-0">
                    <label for="sort_order">{{ __('Sort order') }}</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
                <a href="{{ route('company.kpi-definitions.index') }}" class="btn btn-default">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
@stop
