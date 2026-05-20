@extends('layouts.app')

@section('title', __('Edit company'))
@section('nav_title', __('Edit company'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Edit company') }}</h1>
            <p class="page-subtitle">{{ $company->name }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-lg">
        <div class="card">
            <form method="post" action="{{ route('super.companies.update', $company) }}">
                @csrf
                @method('put')
                <div class="card-body space-y-5">
                    <div>
                        <label for="name" class="form-label">{{ __('Company name') }}</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $company->name) }}"
                               required maxlength="255"
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            {{-- Hidden fallback for unchecked state --}}
                            <input type="hidden" name="is_active" value="0">
                            <div class="relative">
                                <input type="checkbox" name="is_active" id="is_active" value="1"
                                       @checked(old('is_active', $company->is_active))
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
                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1.5 ml-14">
                            {{ __('Inactive companies cannot be accessed by their users.') }}
                        </p>
                    </div>
                </div>
                <div class="card-footer justify-end">
                    <a href="{{ route('super.companies.show', $company) }}" class="btn btn-secondary">
                        {{ __('Back') }}
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> {{ __('Save changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
