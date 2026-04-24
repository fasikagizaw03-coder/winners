@extends('adminlte::page')

@section('title', __('Companies'))

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">{{ __('Companies') }}</h1>
        <a href="{{ route('super.companies.create') }}" class="btn btn-primary">{{ __('Add company') }}</a>
    </div>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-outline card-primary">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Slug') }}</th>
                    <th>{{ __('Active') }}</th>
                    <th class="text-right">{{ __('Actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($companies as $company)
                    <tr>
                        <td>{{ $company->name }}</td>
                        <td><code>{{ $company->slug }}</code></td>
                        <td>
                            @if($company->is_active)
                                <span class="badge badge-success">{{ __('Yes') }}</span>
                            @else
                                <span class="badge badge-secondary">{{ __('No') }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('super.companies.show', $company) }}" class="btn btn-sm btn-primary">{{ __('Open') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">{{ __('No companies yet.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($companies->hasPages())
            <div class="card-footer">{{ $companies->links() }}</div>
        @endif
    </div>
@stop
