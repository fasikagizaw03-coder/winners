@php
    $sortUrl = function (string $column) use ($sort, $direction) {
        $nextDir = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery(['sort' => $column, 'direction' => $nextDir, 'page' => 1]);
    };
    $sortIcon = function (string $column) use ($sort, $direction) {
        if ($sort !== $column) return '<i class="fas fa-sort text-slate-300 dark:text-slate-600"></i>';
        return $direction === 'asc'
            ? '<i class="fas fa-sort-up text-blue-500"></i>'
            : '<i class="fas fa-sort-down text-blue-500"></i>';
    };
@endphp

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        <a href="{{ $sortUrl('section') }}" class="kpi-def-list-nav inline-flex items-center gap-1.5 hover:text-slate-900 dark:hover:text-white transition-colors">
                            {{ __('Section') }} {!! $sortIcon('section') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('name') }}" class="kpi-def-list-nav inline-flex items-center gap-1.5 hover:text-slate-900 dark:hover:text-white transition-colors">
                            {{ __('Name') }} {!! $sortIcon('name') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('code') }}" class="kpi-def-list-nav inline-flex items-center gap-1.5 hover:text-slate-900 dark:hover:text-white transition-colors">
                            {{ __('Code') }} {!! $sortIcon('code') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('unit') }}" class="kpi-def-list-nav inline-flex items-center gap-1.5 hover:text-slate-900 dark:hover:text-white transition-colors">
                            {{ __('Unit') }} {!! $sortIcon('unit') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('sort_order') }}" class="kpi-def-list-nav inline-flex items-center gap-1.5 hover:text-slate-900 dark:hover:text-white transition-colors">
                            {{ __('Order') }} {!! $sortIcon('sort_order') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('is_active') }}" class="kpi-def-list-nav inline-flex items-center gap-1.5 hover:text-slate-900 dark:hover:text-white transition-colors">
                            {{ __('Active') }} {!! $sortIcon('is_active') !!}
                        </a>
                    </th>
                    <th class="text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kpis as $kpi)
                    <tr>
                        <td class="text-slate-400 dark:text-slate-500 text-xs">{{ $kpi->section ?: '—' }}</td>
                        <td class="font-semibold text-slate-900 dark:text-white">{{ $kpi->name }}</td>
                        <td>
                            <code class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 px-2 py-0.5 rounded-lg font-mono">
                                {{ $kpi->code }}
                            </code>
                        </td>
                        <td class="text-slate-500 dark:text-slate-400">{{ $kpi->unit ?? '—' }}</td>
                        <td>
                            <span class="badge badge-slate">{{ $kpi->sort_order }}</span>
                        </td>
                        <td>
                            @if($kpi->is_active)
                                <span class="badge badge-green"><i class="fas fa-circle text-[6px] mr-1"></i>{{ __('Yes') }}</span>
                            @else
                                <span class="badge badge-slate"><i class="fas fa-circle text-[6px] mr-1"></i>{{ __('No') }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('company.kpi-definitions.edit', $kpi) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-pencil text-[10px]"></i> {{ __('Edit') }}
                                </a>
                                <form method="post" action="{{ route('company.kpi-definitions.destroy', $kpi) }}" class="inline"
                                      onsubmit="return confirm('{{ __('Remove this KPI and all its data?') }}')">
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
                        <td colspan="7" class="py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-slate-400 dark:text-slate-600">
                                <i class="fas fa-list-check text-4xl opacity-30"></i>
                                <p class="text-sm">{{ __('No KPIs yet. Add the ones you track on your sheet.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kpis->hasPages())
        <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/50 kpi-def-pager">
            {{ $kpis->links() }}
        </div>
    @endif
</div>
