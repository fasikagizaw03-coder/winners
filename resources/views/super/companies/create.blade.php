@extends('layouts.app')

@section('title', __('New company'))
@section('nav_title', __('New company'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('New company') }}</h1>
            <p class="page-subtitle">{{ __('Add a new company to the platform.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('super.companies.store') }}">
                @csrf
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Company name') }}</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name') }}"
                               required maxlength="255"
                               placeholder="{{ __('e.g. Winners International') }}"
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('super.companies.index') }}" class="btn btn-secondary">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> {{ __('Create company') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
