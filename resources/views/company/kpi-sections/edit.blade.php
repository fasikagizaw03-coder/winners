@extends('layouts.app')

@section('title', __('Edit section'))
@section('nav_title', __('Edit section'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Edit section') }}</h1>
            <p class="page-subtitle">{{ $section->name }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('company.kpi-sections.update', $section) }}">
                @csrf
                @method('put')
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Section name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $section->name) }}"
                               required maxlength="150"
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sort_order" class="form-label">{{ __('Sort order') }}</label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', $section->sort_order) }}" min="0" max="9999"
                               class="form-input w-32">
                        <p class="text-xs text-slate-400 mt-1.5">{{ __('Lower numbers appear first.') }}</p>
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('company.kpi-sections.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> {{ __('Save changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
