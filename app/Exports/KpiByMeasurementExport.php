<?php

namespace App\Exports;

use App\Models\KpiValue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class KpiByMeasurementExport implements FromQuery, WithHeadings, WithMapping, WithTitle
{
    public function __construct(
        protected int $kpiDefinitionId,
        protected string $kpiName,
        protected string $from,
        protected string $to
    ) {}

    public function query()
    {
        return KpiValue::query()
            ->where('kpi_definition_id', $this->kpiDefinitionId)
            ->where('is_weekly_plan', false)
            ->whereBetween('entry_date', [$this->from, $this->to])
            ->with('user')
            ->orderBy('entry_date')
            ->orderBy('user_id');
    }

    public function headings(): array
    {
        return [
            __('KPI'),
            __('Date'),
            __('Name'),
            __('Email'),
            __('Value'),
        ];
    }

    public function map($row): array
    {
        /** @var KpiValue $row */
        $u = $row->user;

        return [
            $this->kpiName,
            $row->entry_date->format('Y-m-d'),
            $u?->name ?? '',
            $u?->email ?? '',
            $row->value !== null ? (float) $row->value : '',
        ];
    }

    public function title(): string
    {
        // Excel sheet name: max 31 chars, no : * ? / \ [ ]
        $safe = preg_replace('/[:*?\/\\\\\[\]]/', '', $this->kpiName);
        $safe = trim(mb_substr($safe ?: 'KPI', 0, 31)) ?: 'KPI';

        return $safe;
    }
}
