@extends('adminlte::page')

@section('title', $company->name)

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-start">
        <div>
            <h1 class="mb-1">{{ $company->name }}</h1>
            <p class="text-muted mb-0">
                <code>{{ $company->slug }}</code> ·
                @if($company->is_active)
                    <span class="badge badge-success">{{ __('Active') }}</span>
                @else
                    <span class="badge badge-secondary">{{ __('Inactive') }}</span>
                @endif
            </p>
        </div>
        <div class="btn-group mt-2">
            <a href="{{ route('super.companies.admins.create', $company) }}" class="btn btn-primary">{{ __('Add admin') }}</a>
            <a href="{{ route('super.companies.edit', $company) }}" class="btn btn-default">{{ __('Edit') }}</a>
        </div>
    </div>
@stop

@section('content')
    @include('partials.flash')

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ __('Accounts') }}</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Role') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($company->users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge badge-secondary">{{ $u->role->label() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">{{ __('No users yet. Add an admin to get started.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="mb-0"><a href="{{ route('super.companies.index') }}">← {{ __('All companies') }}</a></p>
@stop
