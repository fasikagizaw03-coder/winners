@extends('adminlte::page')

@section('title', __('Edit section'))

@section('content_header')
    <h1>{{ __('Edit section') }}</h1>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-primary" style="max-width: 32rem;">
        <form method="post" action="{{ route('company.kpi-sections.update', $section) }}">
            @csrf
            @method('put')
            <div class="card-body">
                <div class="form-group">
                    <label for="name">{{ __('Name') }}</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $section->name) }}" required maxlength="150">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group mb-0">
                    <label for="sort_order">{{ __('Sort order') }}</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $section->sort_order) }}" min="0" max="9999">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                <a href="{{ route('company.kpi-sections.index') }}" class="btn btn-default">{{ __('Back') }}</a>
            </div>
        </form>
    </div>
@stop
