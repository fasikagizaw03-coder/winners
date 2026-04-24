@extends('adminlte::page')

@section('title', __('KPI section groups'))

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <h1 class="mb-0">{{ __('KPI section groups') }}</h1>
        <div class="mb-2">
            <a href="{{ route('company.settings') }}" class="btn btn-default mr-1"><i class="fas fa-cog mr-1"></i>{{ __('Settings') }}</a>
            <a href="{{ route('company.kpi-sections.create') }}" class="btn btn-primary">{{ __('Add section') }}</a>
        </div>
    </div>
    <p class="text-muted mb-0 small">{{ __('These names appear as week entry group headers. KPIs pick a section from the list when you add or edit them.') }}</p>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-outline card-primary">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Order') }}</th>
                    <th>{{ __('KPIs') }}</th>
                    <th class="text-right" style="min-width: 10rem;">{{ __('Actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($sections as $section)
                    <tr>
                        <td class="font-weight-bold">{{ $section->name }}</td>
                        <td>{{ $section->sort_order }}</td>
                        <td class="text-muted">{{ $section->kpi_definitions_count }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('company.kpi-sections.edit', $section) }}" class="btn btn-sm btn-primary">{{ __('Edit') }}</a>
                            <form method="post" action="{{ route('company.kpi-sections.destroy', $section) }}" class="d-inline" onsubmit="return confirm('{{ __('Delete this section? KPIs will become uncategorized.') }}');">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger" @if($section->kpi_definitions_count > 0) title="{{ __('KPIs will be ungrouped') }}" @endif>{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">{{ __('No sections yet. Add one, then assign KPIs to it.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
