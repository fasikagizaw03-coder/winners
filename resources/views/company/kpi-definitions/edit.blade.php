@extends('layouts.app')

@section('title', __('Edit KPI'))
@section('nav_title', __('Edit KPI'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Edit KPI') }}</h1>
            <p class="page-subtitle">{{ $kpi->name }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('company.kpi-definitions.update', $kpi) }}">
                @csrf
                @method('put')
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $kpi->name) }}" required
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
                                <option value="{{ $section->id }}"
                                        @selected((string) old('kpi_section_id', $kpi->kpi_section_id) === (string) $section->id)>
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
                        <label for="code" class="form-label">{{ __('Code') }}</label>
                        <input type="text" name="code" id="code" value="{{ old('code', $kpi->code) }}" required
                               class="form-input font-mono @error('code') ring-2 ring-red-400 @enderror">
                        @error('code')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="unit" class="form-label">{{ __('Unit') }}</label>
                        <input type="text" name="unit" id="unit" value="{{ old('unit', $kpi->unit) }}"
                               class="form-input">
                    </div>

                    <div>
                        <label for="sort_order" class="form-label">{{ __('Sort order') }}</label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', $kpi->sort_order) }}" min="0"
                               class="form-input w-32">
                    </div>

                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <div class="relative">
                                <input type="checkbox" name="is_active" id="is_active" value="1"
                                       @checked(old('is_active', $kpi->is_active))
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer
                                            peer-checked:bg-blue-600 transition-colors duration-200
                                            after:content-[''] after:absolute after:top-0.5 after:left-0.5
                                            after:bg-white after:rounded-full after:h-5 after:w-5 after:shadow
                                            after:transition-all after:duration-200
                                            peer-checked:after:translate-x-5"></div>
                            </div>
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Active') }}</span>
                        </label>
                        <p class="text-xs text-slate-400 mt-1.5 ml-14">{{ __('Inactive KPIs do not appear on the week entry sheet.') }}</p>
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('company.kpi-definitions.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> {{ __('Save changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
