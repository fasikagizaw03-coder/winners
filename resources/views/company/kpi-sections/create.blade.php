@extends('layouts.app')

@section('title', __('Add section'))
@section('nav_title', __('Add section'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Add section') }}</h1>
            <p class="page-subtitle">{{ __('Create a new KPI section group.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('company.kpi-sections.store') }}">
                @csrf
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Section name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               required maxlength="150" placeholder="{{ __('e.g. Prospecting events') }}"
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sort_order" class="form-label">{{ __('Sort order') }}</label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', 0) }}" min="0" max="9999"
                               class="form-input w-32">
                        <p class="text-xs text-slate-400 mt-1.5">{{ __('Lower numbers appear first.') }}</p>
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('company.kpi-sections.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> {{ __('Create section') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
