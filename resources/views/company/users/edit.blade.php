@extends('layouts.app')

@section('title', __('Edit user'))
@section('nav_title', __('Edit user'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Edit team user') }}</h1>
            <p class="page-subtitle">{{ $user->email }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('company.users.update', $user) }}">
                @csrf
                @method('put')
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Full name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                               maxlength="255"
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">{{ __('Email address') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                               class="form-input @error('email') ring-2 ring-red-400 @enderror">
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <hr class="border-slate-100 dark:border-slate-700">
                    <div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('Change password') }}</p>
                        <p class="text-xs text-slate-400 mb-3">{{ __('Leave blank to keep the current password.') }}</p>
                        <div class="space-y-4">
                            <div>
                                <label for="password" class="form-label">{{ __('New password') }}</label>
                                <input type="password" name="password" id="password" autocomplete="new-password"
                                       placeholder="{{ __('Leave blank to keep current') }}"
                                       class="form-input @error('password') ring-2 ring-red-400 @enderror">
                                @error('password')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="form-label">{{ __('Confirm new password') }}</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       autocomplete="new-password" class="form-input">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('company.users.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> {{ __('Save changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
