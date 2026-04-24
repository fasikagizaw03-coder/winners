<?php

namespace App\Http\Controllers\Kpi;

use App\Http\Controllers\Controller;
use App\Models\KpiDefinition;
use App\Models\KpiValue;
use App\Services\KpiWeekService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected KpiWeekService $weeks
    ) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $company = $user->company;
        if (! $company) {
            abort(403);
        }

        $kpis = KpiDefinition::query()
            ->where('company_id', $company->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $now = $this->weeks->nowInKpiZone();
        $thisWeek = $this->weeks->weekDaysContaining($now);
        $lastWeek = $this->weeks->weekDaysContaining($now->copy()->subWeek());
        $thisStart = $thisWeek->first()->toDateString();
        $thisEnd = $thisWeek->last()->toDateString();
        $lastStart = $lastWeek->first()->toDateString();
        $lastEnd = $lastWeek->last()->toDateString();

        $chartSeries = [];
        foreach ($kpis as $kpi) {
            $values = KpiValue::query()
                ->where('user_id', $user->id)
                ->where('kpi_definition_id', $kpi->id)
                ->where('is_weekly_plan', false)
                ->where('entry_date', '>=', $now->copy()->subDays(30)->toDateString())
                ->orderBy('entry_date')
                ->get();

            $chartSeries[] = [
                'kpi' => $kpi,
                'points' => $values->map(fn (KpiValue $v) => [
                    'x' => $v->entry_date->toDateString(),
                    'y' => $v->value !== null ? (float) $v->value : null,
                ])->all(),
            ];
        }

        $weekDistLabels = [];
        $weekDistValues = [];
        $weekCompareLabels = [];
        $thisWeekData = [];
        $lastWeekData = [];

        foreach ($kpis as $kpi) {
            $thisTotal = (float) (KpiValue::query()
                ->where('user_id', $user->id)
                ->where('kpi_definition_id', $kpi->id)
                ->where('is_weekly_plan', false)
                ->whereBetween('entry_date', [$thisStart, $thisEnd])
                ->whereNotNull('value')
                ->sum('value') ?? 0);

            $lastTotal = (float) (KpiValue::query()
                ->where('user_id', $user->id)
                ->where('kpi_definition_id', $kpi->id)
                ->where('is_weekly_plan', false)
                ->whereBetween('entry_date', [$lastStart, $lastEnd])
                ->whereNotNull('value')
                ->sum('value') ?? 0);

            $weekCompareLabels[] = $kpi->name;
            $thisWeekData[] = round($thisTotal, 2);
            $lastWeekData[] = round($lastTotal, 2);

            if ($thisTotal > 0 || $kpis->count() <= 6) {
                $weekDistLabels[] = $kpi->name;
                $weekDistValues[] = round($thisTotal, 2);
            }
        }

        $weekCompare = [
            'labels' => $weekCompareLabels,
            'this_week' => $thisWeekData,
            'last_week' => $lastWeekData,
        ];

        return view('kpi.dashboard', [
            'user' => $user,
            'kpis' => $kpis,
            'chartSeries' => $chartSeries,
            'today' => $now->toDateString(),
            'weekDist' => [
                'labels' => $weekDistLabels,
                'values' => $weekDistValues,
            ],
            'weekCompare' => $weekCompare,
        ]);
    }
}
