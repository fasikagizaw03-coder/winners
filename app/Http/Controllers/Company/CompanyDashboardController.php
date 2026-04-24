<?php

namespace App\Http\Controllers\Company;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\KpiValue;
use App\Models\User;
use App\Services\CompanyTeamPerformanceService;
use App\Services\KpiWeekService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CompanyDashboardController extends Controller
{
    public function __construct(
        protected KpiWeekService $weeks,
        protected CompanyTeamPerformanceService $teamPerformance
    ) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $company = $user->company;
        if (! $company) {
            abort(403);
        }

        $now = $this->weeks->nowInKpiZone();
        $companyId = $company->id;

        $userCount = User::query()
            ->where('company_id', $companyId)
            ->whereIn('role', [UserRole::User, UserRole::Admin])
            ->count();

        $entryCount = KpiValue::query()
            ->where('company_id', $companyId)
            ->where('is_weekly_plan', false)
            ->where('entry_date', '>=', $now->copy()->subDays(7)->toDateString())
            ->count();

        $activeUsers = User::query()
            ->where('company_id', $companyId)
            ->whereIn('role', [UserRole::User, UserRole::Admin])
            ->whereHas('kpiValues', fn ($q) => $q->where('is_weekly_plan', false)->where('entry_date', '>=', $now->copy()->subDays(7)->toDateString()))
            ->count();

        $days = 14;
        $start = $now->copy()->subDays($days - 1)->startOfDay();
        $dailyRaw = KpiValue::query()
            ->where('company_id', $companyId)
            ->where('is_weekly_plan', false)
            ->where('entry_date', '>=', $start->toDateString())
            ->select('entry_date', DB::raw('count(*) as c'))
            ->groupBy('entry_date')
            ->pluck('c', 'entry_date');

        $activityLabels = [];
        $activityData = [];
        for ($i = 0; $i < $days; $i++) {
            $d = $start->copy()->addDays($i)->toDateString();
            $activityLabels[] = $start->copy()->addDays($i)->format('M j');
            $activityData[] = (int) ($dailyRaw[$d] ?? 0);
        }

        $kpiBars = KpiValue::query()
            ->where('kpi_values.company_id', $companyId)
            ->where('kpi_values.is_weekly_plan', false)
            ->where('kpi_values.entry_date', '>=', $now->copy()->subDays(30)->toDateString())
            ->join('kpi_definitions as kd', 'kd.id', '=', 'kpi_values.kpi_definition_id')
            ->select('kd.name', DB::raw('COALESCE(SUM(kpi_values.value), 0) as total'))
            ->groupBy('kd.id', 'kd.name', 'kd.sort_order')
            ->orderBy('kd.sort_order')
            ->orderBy('kd.name')
            ->get()
            ->map(fn ($r) => ['label' => $r->name, 'value' => (float) $r->total])
            ->values()
            ->all();

        $totalVolume = KpiValue::query()
            ->where('company_id', $companyId)
            ->where('is_weekly_plan', false)
            ->where('entry_date', '>=', $now->copy()->subDays(30)->toDateString())
            ->whereNotNull('value')
            ->sum('value');

        $teamPerf = $this->teamPerformance->analyze($companyId);
        $teamBar = $this->teamPerformance->barChartData(
            $teamPerf['members'],
            min(12, $userCount)
        );

        return view('company.dashboard', [
            'company' => $company,
            'userCount' => $userCount,
            'activeUsers' => $activeUsers,
            'entryCount' => $entryCount,
            'totalVolume' => (float) $totalVolume,
            'activityLabels' => $activityLabels,
            'activityData' => $activityData,
            'kpiBars' => $kpiBars,
            'teamTop' => $teamPerf['top'],
            'teamAtRisk' => $teamPerf['at_risk'],
            'teamMembers' => $teamPerf['members'],
            'teamBar' => $teamBar,
        ]);
    }
}
