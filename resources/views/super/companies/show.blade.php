@extends('layouts.app')

@section('title', $company->name)
@section('nav_title', $company->name)

@section('content_header')
    <div class="page-header">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500/20 to-teal-500/20 dark:from-blue-500/30 dark:to-teal-500/30 flex items-center justify-center shrink-0">
                <i class="fas fa-building text-blue-500 text-lg"></i>
            </div>
            <div>
                <h1 class="page-title">{{ $company->name }}</h1>
                <div class="flex items-center gap-2 mt-1">
                    <code class="text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-2 py-0.5 rounded-lg font-mono">
                        {{ $company->slug }}
                    </code>
                    @if($company->is_active)
                        <span class="badge badge-green"><i class="fas fa-circle text-[6px] mr-1"></i>{{ __('Active') }}</span>
                    @else
                        <span class="badge badge-slate"><i class="fas fa-circle text-[6px] mr-1"></i>{{ __('Inactive') }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('super.companies.admins.create', $company) }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> {{ __('Add admin') }}
            </a>
            <a href="{{ route('super.companies.edit', $company) }}" class="btn btn-secondary">
                <i class="fas fa-pencil"></i> {{ __('Edit') }}
            </a>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Accounts') }}</h2>
            <span class="badge badge-slate">{{ $company->users->count() }} {{ __('users') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Role') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($company->users as $u)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $u->adminlte_image() }}" alt="{{ $u->name }}"
                                         class="w-8 h-8 rounded-full object-cover shrink-0">
                                    <span class="font-medium text-slate-900 dark:text-white">{{ $u->name }}</span>
                                </div>
                            </td>
                            <td class="text-slate-500 dark:text-slate-400">{{ $u->email }}</td>
                            <td>
                                <span class="badge {{ $u->isCompanyAdmin() ? 'badge-blue' : 'badge-slate' }}">
                                    {{ $u->role->label() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-12 text-center">
                                <div class="flex flex-col items-center gap-2 text-slate-400 dark:text-slate-600">
                                    <i class="fas fa-users text-3xl opacity-30"></i>
                                    <p class="text-sm">{{ __('No users yet. Add an admin to get started.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('super.companies.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
            <i class="fas fa-arrow-left text-xs"></i> {{ __('All companies') }}
        </a>
    </div>
@endsection
