@extends('adminlte::page')

@section('title', __('Team'))

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">{{ __('Team users') }}</h1>
        <a href="{{ route('company.users.create') }}" class="btn btn-primary">{{ __('Add user') }}</a>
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
                    <th>{{ __('Email') }}</th>
                    <th class="text-right" style="min-width: 12rem;">{{ __('Actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('kpi.week', ['for_user' => $u->id]) }}" class="btn btn-sm btn-default">{{ __('View week') }}</a>
                            <a href="{{ route('company.users.edit', $u) }}" class="btn btn-sm btn-primary">{{ __('Edit') }}</a>
                            <form method="post" action="{{ route('company.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('{{ __('Remove this user?') }}');">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger">{{ __('Remove') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">{{ __('No team users yet.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="card-footer">{{ $users->links() }}</div>
        @endif
    </div>
@stop
