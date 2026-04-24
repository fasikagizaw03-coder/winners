@php
    $sortUrl = function (string $column) use ($sort, $direction) {
        $nextDir = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';

        return request()->fullUrlWithQuery(['sort' => $column, 'direction' => $nextDir, 'page' => 1]);
    };
    $thSort = function (string $column) use ($sort, $direction) {
        if ($sort !== $column) {
            return '↕';
        }

        return $direction === 'asc' ? '↑' : '↓';
    };
@endphp

<div class="card card-outline card-primary">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
            <thead class="thead-light">
            <tr>
                <th>
                    <a href="{{ $sortUrl('section') }}" class="kpi-def-list-nav text-dark text-nowrap" data-turbo="false">{{ __('Section / group') }} <span class="kpi-def-sort-ic ml-1 {{ $sort === 'section' ? 'text-primary font-weight-bold' : 'text-muted' }}" aria-hidden="true">{{ $thSort('section') }}</span></a>
                </th>
                <th>
                    <a href="{{ $sortUrl('name') }}" class="kpi-def-list-nav text-dark text-nowrap" data-turbo="false">{{ __('Name') }} <span class="kpi-def-sort-ic ml-1 {{ $sort === 'name' ? 'text-primary font-weight-bold' : 'text-muted' }}" aria-hidden="true">{{ $thSort('name') }}</span></a>
                </th>
                <th>
                    <a href="{{ $sortUrl('code') }}" class="kpi-def-list-nav text-dark text-nowrap" data-turbo="false">{{ __('Code') }} <span class="kpi-def-sort-ic ml-1 {{ $sort === 'code' ? 'text-primary font-weight-bold' : 'text-muted' }}" aria-hidden="true">{{ $thSort('code') }}</span></a>
                </th>
                <th>
                    <a href="{{ $sortUrl('unit') }}" class="kpi-def-list-nav text-dark text-nowrap" data-turbo="false">{{ __('Unit') }} <span class="kpi-def-sort-ic ml-1 {{ $sort === 'unit' ? 'text-primary font-weight-bold' : 'text-muted' }}" aria-hidden="true">{{ $thSort('unit') }}</span></a>
                </th>
                <th>
                    <a href="{{ $sortUrl('sort_order') }}" class="kpi-def-list-nav text-dark text-nowrap" data-turbo="false">{{ __('Order') }} <span class="kpi-def-sort-ic ml-1 {{ $sort === 'sort_order' ? 'text-primary font-weight-bold' : 'text-muted' }}" aria-hidden="true">{{ $thSort('sort_order') }}</span></a>
                </th>
                <th>
                    <a href="{{ $sortUrl('is_active') }}" class="kpi-def-list-nav text-dark text-nowrap" data-turbo="false">{{ __('Active') }} <span class="kpi-def-sort-ic ml-1 {{ $sort === 'is_active' ? 'text-primary font-weight-bold' : 'text-muted' }}" aria-hidden="true">{{ $thSort('is_active') }}</span></a>
                </th>
                <th class="text-right" style="min-width: 10rem;">{{ __('Actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse($kpis as $kpi)
                <tr>
                    <td class="text-muted small">{{ $kpi->section ?: '—' }}</td>
                    <td>{{ $kpi->name }}</td>
                    <td><code>{{ $kpi->code }}</code></td>
                    <td>{{ $kpi->unit ?? '—' }}</td>
                    <td>{{ $kpi->sort_order }}</td>
                    <td>
                        @if($kpi->is_active)
                            <span class="badge badge-success">{{ __('Yes') }}</span>
                        @else
                            <span class="badge badge-secondary">{{ __('No') }}</span>
                        @endif
                    </td>
                    <td class="text-right text-nowrap">
                        <a href="{{ route('company.kpi-definitions.edit', $kpi) }}" class="btn btn-sm btn-primary">{{ __('Edit') }}</a>
                        <form method="post" action="{{ route('company.kpi-definitions.destroy', $kpi) }}" class="d-inline" onsubmit="return confirm('{{ __('Remove this KPI and its data?') }}');">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-sm btn-danger">{{ __('Remove') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">{{ __('No KPIs yet. Add the ones you track on your sheet.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($kpis->hasPages())
        <div class="card-footer kpi-def-pager">{{ $kpis->links() }}</div>
    @endif
</div>
