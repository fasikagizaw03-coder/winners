@extends('adminlte::page')

@section('title', __('Profile'))

@section('content_header')
    <h1>{{ __('Profile') }}</h1>
    <p class="text-muted mb-0">{{ __('Update your name, password, and profile photo. Email is fixed for sign-in.') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card card-outline card-primary kpi-profile-card">
                <div class="card-body">
                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <div class="form-group">
                            <label for="name">{{ __('Name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required maxlength="255" autocomplete="name">
                            @error('name')
                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">{{ __('Email') }}</label>
                            <input type="email" id="email" class="form-control" value="{{ $user->email }}" readonly disabled>
                            <small class="form-text text-muted">{{ __('Email cannot be changed here. Contact an administrator if you need a new address.') }}</small>
                        </div>

                        @if($user->company)
                            <div class="form-group">
                                <label>{{ __('Company') }}</label>
                                <p class="form-control-plaintext border rounded px-3 py-2 bg-light mb-0">{{ $user->company->name }}</p>
                            </div>
                        @endif

                        <hr class="my-4">
                        <h5 class="mb-3">{{ __('Profile photo') }}</h5>

                        <div class="d-flex flex-wrap align-items-start mb-3">
                            <div class="profile-avatar-preview mr-3 mb-2">
                                @if($user->profilePhotoUrl())
                                    <img src="{{ $user->profilePhotoUrl() }}" alt="" class="rounded-circle border" width="96" height="96" style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle border bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 96px; height: 96px; font-size: 2rem;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1" style="min-width: 200px;">
                                <div class="form-group mb-2">
                                    <label for="avatar" class="d-block">{{ __('Upload image') }}</label>
                                    <input type="file" name="avatar" id="avatar" accept="image/*" class="form-control-file @error('avatar') is-invalid @enderror">
                                    <small class="form-text text-muted">{{ __('JPG, PNG, or WebP. Max 2 MB.') }}</small>
                                    @error('avatar')
                                        <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                                @if($user->profilePhotoUrl())
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="remove_avatar" id="remove_avatar" value="1" @checked(old('remove_avatar'))>
                                        <label class="form-check-label" for="remove_avatar">{{ __('Remove current photo') }}</label>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3">{{ __('Change password') }}</h5>
                        <p class="text-muted small">{{ __('Leave blank to keep your current password.') }}</p>

                        <div class="form-group">
                            <label for="password">{{ __('New password') }}</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">{{ __('Confirm new password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">{{ __('Save changes') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
