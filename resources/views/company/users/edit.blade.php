@extends('adminlte::page')

@section('title', __('Edit user'))

@section('content_header')
    <h1>{{ __('Edit team user') }}</h1>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-primary" style="max-width: 32rem;">
        <form method="post" action="{{ route('company.users.update', $user) }}">
            @csrf
            @method('put')
            <div class="card-body">
                <div class="form-group">
                    <label for="name">{{ __('Name') }}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="email">{{ __('Email') }}</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="form-group">
                    <label for="password">{{ __('New password') }}</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="{{ __('Leave blank to keep current') }}">
                </div>
                <div class="form-group mb-0">
                    <label for="password_confirmation">{{ __('Confirm password') }}</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                <a href="{{ route('company.users.index') }}" class="btn btn-default">{{ __('Back') }}</a>
            </div>
        </form>
    </div>
@stop
