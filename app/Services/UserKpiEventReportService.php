<?php

namespace App\Services;

use App\Models\KpiDefinition;
use App\Models\KpiValue;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class UserKpiEventReportService
{
    public function __construct(
        protected KpiWeekService $weeks
    ) {}

    /**
     * @return list<array{
     *     weekStart: Carbon,
     *     weekEnd: Carbon,
     *     rangeLabel: string,
     *     days: Collection<int, Carbon>,
     *     dayLabels: list<string>,
     *     groups: list<array{sectionKey: string, sectionLabel: string, rows: list<array{kpi: KpiDefinition, weekPlan: float|null, dayValues: list<float|null>, total: float}>}>
     * }>
     */
    public function weekBlocks(User $user, int $companyId, string $from, string $to): array
    {
        $kpis = KpiDefinition::query()
            ->with('kpiSection')
            ->where('kpi_definitions.company_id', $companyId)
            ->where('kpi_definitions.is_active', true)
            ->leftJoin('kpi_sections as ks', 'ks.id', '=', 'kpi_definitions.kpi_section_id')
            ->orderBy('ks.sort_order')
            ->orderBy('ks.name')
            ->orderBy('kpi_definitions.sort_order')
            ->orderBy('kpi_definitions.name')
            ->select('kpi_definitions.*')
            ->get();

        $valueIndex = KpiValue::query()
            ->where('user_id', $user->id)
            ->whereBetween('entry_date', [$from, $to])
            ->get()
            ->keyBy(function (KpiValue $v) {
                if ($v->is_weekly_plan) {
                    return $v->kpi_definition_id.'|plan|'.$v->entry_date->toDateString();
                }

                return $v->kpi_definition_id.'|'.$v->entry_date->toDateString();
            });

        $weekStarts = $this->weeks->weekStartsBetween($from, $to);
        $blocks = [];

        foreach ($weekStarts as $weekStart) {
            $blocks[] = $this->buildOneWeekBlock(
                $valueIndex,
                $kpis,
                $weekStart,
                $from,
                $to
            );
        }

        return $blocks;
    }

    /**
     * One week grid (e.g. when navigating a single week on the report or exporting that week only).
     *
     * @param  \Illuminate\Support\Collection<string, KpiValue>  $valueIndex
     * @param  \Illuminate\Database\Eloquent\Collection<int, KpiDefinition>  $kpis
     * @return array{
     *     weekStart: Carbon,
     *     weekEnd: Carbon,
     *     rangeLabel: string,
     *     days: Collection<int, Carbon>,
     *     dayLabels: list<string>,
     *     groups: list<array{sectionKey: string, sectionLabel: string, rows: list<array{kpi: KpiDefinition, weekPlan: float|null, dayValues: list<float|null>, total: float}>}>
     * }|null
     */
    public function weekBlockForWeek(
        User $user,
        int $companyId,
        Carbon $weekStartAny,
        string $from,
        string $to
    ): ?array {
        $weekStart = $this->weeks->weekDaysContaining($weekStartAny->copy())->first();
        $allowed = $this->weeks->weekStartsBetween($from, $to);
        $inWindow = $allowed->first(fn (Carbon $w) => $w->toDateString() === $weekStart->toDateString());
        if (! $inWindow) {
            return null;
        }

        $kpis = KpiDefinition::query()
            ->with('kpiSection')
            ->where('kpi_definitions.company_id', $companyId)
            ->where('kpi_definitions.is_active', true)
            ->leftJoin('kpi_sections as ks', 'ks.id', '=', 'kpi_definitions.kpi_section_id')
            ->orderBy('ks.sort_order')
            ->orderBy('ks.name')
            ->orderBy('kpi_definitions.sort_order')
            ->orderBy('kpi_definitions.name')
            ->select('kpi_definitions.*')
            ->get();

        $valueIndex = KpiValue::query()
            ->where('user_id', $user->id)
            ->whereBetween('entry_date', [$from, $to])
            ->get()
            ->keyBy(function (KpiValue $v) {
                if ($v->is_weekly_plan) {
                    return $v->kpi_definition_id.'|plan|'.$v->entry_date->toDateString();
                }

                return $v->kpi_definition_id.'|'.$v->entry_date->toDateString();
            });

        return $this->buildOneWeekBlock($valueIndex, $kpis, $weekStart, $from, $to);
    }

    /**
     * @param  \Illuminate\Support\Collection<string, KpiValue>  $valueIndex
     * @param  \Illuminate\Database\Eloquent\Collection<int, KpiDefinition>  $kpis
     * @return array{
     *     weekStart: Carbon,
     *     weekEnd: Carbon,
     *     rangeLabel: string,
     *     days: Collection<int, Carbon>,
     *     dayLabels: list<string>,
     *     groups: list<array{sectionKey: string, sectionLabel: string, rows: list<array{kpi: KpiDefinition, weekPlan: float|null, dayValues: list<float|null>, total: float}>}>
     * }
     */
    private function buildOneWeekBlock(
        Collection $valueIndex,
        $kpis,
        Carbon $weekStart,
        string $from,
        string $to
    ): array {
        $dayCells = $this->weeks->weekDaysContaining($weekStart);
        $dayLabels = $dayCells->map(fn (Carbon $d) => $d->format('D j M'))->all();

        $grouped = $kpis->groupBy(function (KpiDefinition $k) {
            $s = $k->section;

            return $s === null || $s === '' ? '__none__' : $s;
        });

        $groups = [];
        foreach ($grouped as $sectionKey => $sectionKpis) {
            $rows = [];
            foreach ($sectionKpis as $kpi) {
                $planKey = $kpi->id.'|plan|'.$weekStart->toDateString();
                $planCell = $valueIndex->get($planKey);
                $weekPlan = $planCell === null || $planCell->value === null
                    ? null
                    : round((float) $planCell->value, 2);

                $dayValues = [];
                $sum = 0.0;
                foreach ($dayCells as $d) {
                    $ds = $d->toDateString();
                    if ($ds < $from || $ds > $to) {
                        $dayValues[] = null;
                        continue;
                    }
                    $cell = $valueIndex->get($kpi->id.'|'.$ds);
                    if ($cell === null || $cell->value === null || $cell->is_weekly_plan) {
                        $dayValues[] = null;
                    } else {
                        $n = (float) $cell->value;
                        $dayValues[] = $n;
                        $sum += $n;
                    }
                }
                $rows[] = [
                    'kpi' => $kpi,
                    'weekPlan' => $weekPlan,
                    'dayValues' => $dayValues,
                    'total' => round($sum, 2),
                ];
            }
            $groups[] = [
                'sectionKey' => $sectionKey,
                'sectionLabel' => $sectionKey === '__none__' ? (string) __('Other') : $sectionKey,
                'rows' => $rows,
            ];
        }

        $last = $dayCells->last();

        return [
            'weekStart' => $weekStart->copy(),
            'weekEnd' => $last->copy(),
            'rangeLabel' => $weekStart->format('M j, Y').' – '.$last->format('M j, Y'),
            'days' => $dayCells,
            'dayLabels' => $dayLabels,
            'groups' => $groups,
        ];
    }
}
