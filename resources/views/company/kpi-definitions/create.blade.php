@extends('layouts.app')

@section('title', __('Add KPI'))
@section('nav_title', __('Add KPI'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Add KPI') }}</h1>
            <p class="page-subtitle">{{ __('Define a new KPI line for the weekly entry sheet.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('company.kpi-definitions.store') }}">
                @csrf
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="kpi_section_id" class="form-label">
                            {{ __('Section / group') }}
                            <span class="text-slate-400 font-normal">({{ __('optional') }})</span>
                        </label>
                        <select name="kpi_section_id" id="kpi_section_id" class="form-select">
                            <option value="">{{ __('— None —') }}</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}" @selected((string) old('kpi_section_id') === (string) $section->id)>
                                    {{ $section->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-400 mt-1.5">
                            <a href="{{ route('company.kpi-sections.index') }}" class="text-blue-500 hover:text-blue-600 dark:hover:text-blue-400">
                                {{ __('Manage section groups →') }}
                            </a>
                        </p>
                    </div>

                    <div>
                        <label for="code" class="form-label">
                            {{ __('Code') }}
                            <span class="text-slate-400 font-normal">({{ __('auto from name if empty') }})</span>
                        </label>
                        <input type="text" name="code" id="code" value="{{ old('code') }}"
                               placeholder="e.g. invites"
                               class="form-input font-mono @error('code') ring-2 ring-red-400 @enderror">
                        @error('code')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="unit" class="form-label">{{ __('Unit') }}</label>
                        <input type="text" name="unit" id="unit" value="{{ old('unit') }}"
                               placeholder="{{ __('e.g. people, points, calls') }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="sort_order" class="form-label">{{ __('Sort order') }}</label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', 0) }}" min="0"
                               class="form-input w-32">
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('company.kpi-definitions.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> {{ __('Create KPI') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
