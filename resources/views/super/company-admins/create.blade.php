@extends('adminlte::page')

@section('title', __('Add company admin'))

@section('content_header')
    <h1>{{ __('Add admin for') }} {{ $company->name }}</h1>
    <p class="text-muted mb-0">{{ __('Creates a company admin who can manage team users and KPI definitions.') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-primary" style="max-width: 28rem;">
        <form method="post" action="{{ route('super.companies.admins.store', $company) }}">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="name">{{ __('Name') }}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="email">{{ __('Email') }}</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label for="password">{{ __('Password') }}</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="form-group mb-0">
                    <label for="password_confirmation">{{ __('Confirm password') }}</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ __('Create admin') }}</button>
                <a href="{{ route('super.companies.show', $company) }}" class="btn btn-default">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
@stop
