@extends('adminlte::page')

@section('title', __('Edit company'))

@section('content_header')
    <h1>{{ __('Edit company') }}</h1>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-primary" style="max-width: 32rem;">
        <form method="post" action="{{ route('super.companies.update', $company) }}">
            @csrf
            @method('put')
            <div class="card-body">
                <div class="form-group">
                    <label for="name">{{ __('Company name') }}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $company->name) }}" required>
                </div>
                <div class="form-group mb-0">
                    <div class="icheck-primary">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $company->is_active))>
                        <label for="is_active">{{ __('Active') }}</label>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                <a href="{{ route('super.companies.show', $company) }}" class="btn btn-default">{{ __('Back') }}</a>
            </div>
        </form>
    </div>
@stop
