<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\KpiValue;
use App\Models\User;
use Illuminate\Support\Collection;

class CompanyTeamPerformanceService
{
    public function __construct(
        protected KpiWeekService $weeks
    ) {}

    /**
     * @return array{
     *   members: Collection<int, array{user: User, volume_7d: float, volume_30d: float, active_days_14: int}>,
     *   top: Collection<int, array{user: User, volume_7d: float, volume_30d: float, active_days_14: int}>,
     *   at_risk: Collection<int, array{user: User, volume_7d: float, volume_30d: float, active_days_14: int}>
     * }
     */
    public function analyze(int $companyId): array
    {
        $now = $this->weeks->nowInKpiZone();
        $day7 = $now->copy()->subDays(6)->startOfDay()->toDateString();
        $day30 = $now->copy()->subDays(29)->startOfDay()->toDateString();
        $day14 = $now->copy()->subDays(13)->startOfDay()->toDateString();

        $memberIds = User::query()
            ->where('company_id', $companyId)
            ->whereIn('role', [UserRole::User, UserRole::Admin])
            ->pluck('id');

        if ($memberIds->isEmpty()) {
            $empty = collect();

            return [
                'members' => $empty,
                'top' => $empty,
                'at_risk' => $empty,
            ];
        }

        $aggregates = KpiValue::query()
            ->where('kpi_values.company_id', $companyId)
            ->where('kpi_values.is_weekly_plan', false)
            ->whereIn('kpi_values.user_id', $memberIds)
            ->where('kpi_values.entry_date', '>=', $day30)
            ->select('kpi_values.user_id')
            ->selectRaw(
                'SUM(CASE WHEN kpi_values.entry_date >= ? THEN kpi_values.value ELSE 0 END) as volume_7d',
                [$day7]
            )
            ->selectRaw('SUM(COALESCE(kpi_values.value, 0)) as volume_30d')
            ->selectRaw(
                'COUNT(DISTINCT CASE WHEN kpi_values.entry_date >= ? THEN kpi_values.entry_date END) as active_days_14',
                [$day14]
            )
            ->groupBy('kpi_values.user_id')
            ->get()
            ->keyBy('user_id');

        $users = User::query()
            ->whereIn('id', $memberIds)
            ->orderBy('name')
            ->get();

        $rows = $users->map(function (User $u) use ($aggregates) {
            $r = $aggregates->get($u->id);

            return [
                'user' => $u,
                'volume_7d' => $r ? (float) $r->volume_7d : 0.0,
                'volume_30d' => $r ? (float) $r->volume_30d : 0.0,
                'active_days_14' => $r ? (int) $r->active_days_14 : 0,
            ];
        });

        $byVolume = $rows->sortByDesc(fn (array $x) => [$x['volume_7d'], $x['active_days_14']])->values();
        $weakest = $rows->sortBy(fn (array $x) => [$x['volume_7d'], $x['active_days_14']])->values();

        $n = $byVolume->count();
        $top = $byVolume->take(5);
        $atRisk = $n >= 2 ? $weakest->take(3) : collect();

        return [
            'members' => $byVolume,
            'top' => $top,
            'at_risk' => $atRisk,
        ];
    }

    /**
     * @return list<array{label: string, value: float}>
     */
    public function barChartData(Collection $orderedMembers, int $limit = 10): array
    {
        return $orderedMembers
            ->take($limit)
            ->map(fn (array $x) => [
                'label' => $x['user']->name,
                'value' => round($x['volume_7d'], 2),
            ])
            ->values()
            ->all();
    }
}
