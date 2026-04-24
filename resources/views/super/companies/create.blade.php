@extends('adminlte::page')

@section('title', __('New company'))

@section('content_header')
    <h1>{{ __('New company') }}</h1>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-primary" style="max-width: 32rem;">
        <form method="post" action="{{ route('super.companies.store') }}">
            @csrf
            <div class="card-body">
                <div class="form-group mb-0">
                    <label for="name">{{ __('Company name') }}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
                <a href="{{ route('super.companies.index') }}" class="btn btn-default">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
@stop
