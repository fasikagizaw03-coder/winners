@extends('layouts.app')

@section('title', __('Team users'))
@section('nav_title', __('Team users'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Team users') }}</h1>
            <p class="page-subtitle">{{ __('Manage your company\'s team members.') }}</p>
        </div>
        <a href="{{ route('company.users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> {{ __('Add user') }}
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
                        <th>{{ __('Email') }}</th>
                        <th class="text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $u->adminlte_image() }}" alt="{{ $u->name }}"
                                         class="w-8 h-8 rounded-full object-cover shrink-0">
                                    <span class="font-semibold text-slate-900 dark:text-white">{{ $u->name }}</span>
                                </div>
                            </td>
                            <td class="text-slate-500 dark:text-slate-400">{{ $u->email }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('kpi.week', ['for_user' => $u->id]) }}"
                                       class="btn btn-secondary btn-sm">
                                        <i class="fas fa-table-cells text-[10px]"></i> {{ __('View week') }}
                                    </a>
                                    <a href="{{ route('company.users.edit', $u) }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-pencil text-[10px]"></i> {{ __('Edit') }}
                                    </a>
                                    <form method="post" action="{{ route('company.users.destroy', $u) }}" class="inline"
                                          onsubmit="return confirm('{{ __('Remove this user? This will delete all their KPI data.') }}')">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash text-[10px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3 text-slate-400 dark:text-slate-600">
                                    <i class="fas fa-users text-4xl opacity-30"></i>
                                    <p class="text-sm">{{ __('No team users yet.') }}</p>
                                    <a href="{{ route('company.users.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-user-plus"></i> {{ __('Add user') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
