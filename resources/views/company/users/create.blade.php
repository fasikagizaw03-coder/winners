@extends('layouts.app')

@section('title', __('Add team user'))
@section('nav_title', __('Add user'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Add team user') }}</h1>
            <p class="page-subtitle">{{ __('Create a new account for a team member.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('company.users.store') }}">
                @csrf
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Full name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               maxlength="255" autocomplete="name"
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">{{ __('Email address') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               autocomplete="email"
                               class="form-input @error('email') ring-2 ring-red-400 @enderror">
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <input type="password" name="password" id="password" required autocomplete="new-password"
                               class="form-input @error('password') ring-2 ring-red-400 @enderror">
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="form-label">{{ __('Confirm password') }}</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               required autocomplete="new-password" class="form-input">
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('company.users.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> {{ __('Create user') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
