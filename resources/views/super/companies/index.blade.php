@extends('layouts.app')

@section('title', __('Companies'))
@section('nav_title', __('Companies'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Companies') }}</h1>
            <p class="page-subtitle">{{ __('Manage all registered companies on the platform.') }}</p>
        </div>
        <a href="{{ route('super.companies.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('Add company') }}
        </a>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Slug') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                        <tr>
                            <td class="font-semibold text-slate-900 dark:text-white">{{ $company->name }}</td>
                            <td>
                                <code class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 px-2 py-0.5 rounded-lg font-mono">
                                    {{ $company->slug }}
                                </code>
                            </td>
                            <td>
                                @if($company->is_active)
                                    <span class="badge badge-green">
                                        <i class="fas fa-circle text-[6px] mr-1"></i>{{ __('Active') }}
                                    </span>
                                @else
                                    <span class="badge badge-slate">
                                        <i class="fas fa-circle text-[6px] mr-1"></i>{{ __('Inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('super.companies.show', $company) }}"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-arrow-right text-[10px]"></i> {{ __('Open') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3 text-slate-400 dark:text-slate-600">
                                    <i class="fas fa-building text-4xl opacity-30"></i>
                                    <p class="text-sm">{{ __('No companies yet. Create the first one.') }}</p>
                                    <a href="{{ route('super.companies.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> {{ __('Add company') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($companies->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/50">
                {{ $companies->links() }}
            </div>
        @endif
    </div>
@endsection
