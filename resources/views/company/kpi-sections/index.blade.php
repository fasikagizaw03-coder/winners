@extends('layouts.app')

@section('title', __('KPI section groups'))
@section('nav_title', __('Section groups'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('KPI section groups') }}</h1>
            <p class="page-subtitle">{{ __('Group names appear as week entry headers. KPIs pick a section when added.') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('company.settings') }}" class="btn btn-secondary">
                <i class="fas fa-cog"></i> {{ __('Settings') }}
            </a>
            <a href="{{ route('company.kpi-sections.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> {{ __('Add section') }}
            </a>
        </div>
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
                        <th>{{ __('Order') }}</th>
                        <th>{{ __('KPIs') }}</th>
                        <th class="text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sections as $section)
                        <tr>
                            <td class="font-semibold text-slate-900 dark:text-white">{{ $section->name }}</td>
                            <td>
                                <span class="badge badge-slate">{{ $section->sort_order }}</span>
                            </td>
                            <td class="text-slate-500 dark:text-slate-400">{{ $section->kpi_definitions_count }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('company.kpi-sections.edit', $section) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-pencil text-[10px]"></i> {{ __('Edit') }}
                                    </a>
                                    <form method="post" action="{{ route('company.kpi-sections.destroy', $section) }}" class="inline"
                                          onsubmit="return confirm('{{ __('Delete this section? KPIs will become uncategorized.') }}')">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                @if($section->kpi_definitions_count > 0) title="{{ __('KPIs will be ungrouped') }}" @endif>
                                            <i class="fas fa-trash text-[10px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3 text-slate-400 dark:text-slate-600">
                                    <i class="fas fa-layer-group text-4xl opacity-30"></i>
                                    <p class="text-sm">{{ __('No sections yet. Add one, then assign KPIs to it.') }}</p>
                                    <a href="{{ route('company.kpi-sections.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> {{ __('Add section') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
