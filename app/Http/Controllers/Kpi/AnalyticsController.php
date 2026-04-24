<?php

namespace App\Http\Controllers\Kpi;

use App\Http\Controllers\Controller;
use App\Models\KpiDefinition;
use App\Services\KpiUserAnalyticsService;
use App\Services\KpiWeekService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __construct(
        protected KpiWeekService $weeks,
        protected KpiUserAnalyticsService $analytics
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

        $rawWeeks = $request->query('weeks', []);
        if (! is_array($rawWeeks)) {
            $rawWeeks = [];
        }

        $normalized = [];
        foreach ($rawWeeks as $w) {
            if (! is_string($w) && ! is_numeric($w)) {
                continue;
            }
            try {
                $c = Carbon::parse((string) $w, $this->weeks->timezone());
                $normalized[] = $this->weeks->weekDaysContaining($c)->first()->toDateString();
            } catch (\Throwable) {
                continue;
            }
        }
        $normalized = array_values(array_unique($normalized));
        if (count($normalized) > KpiUserAnalyticsService::MAX_WEEKS) {
            $normalized = array_slice($normalized, 0, KpiUserAnalyticsService::MAX_WEEKS);
        }

        $data = $this->analytics->buildKpiCardRows($user, $kpis, $normalized);

        return view('kpi.analytics', [
            'user' => $user,
            'kpis' => $kpis,
            'weekChoices' => $this->analytics->weekChoices(24),
            'selectedStarts' => array_column($data['weeks'], 'start'),
            'weeks' => $data['weeks'],
            'rows' => $data['rows'],
        ]);
    }
}
