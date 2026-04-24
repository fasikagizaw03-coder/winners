<?php

namespace App\Http\Controllers\Company;

use App\Enums\UserRole;
use App\Exports\KpiByMeasurementExport;
use App\Exports\UserKpiEventWorkbookExport;
use App\Http\Controllers\Controller;
use App\Models\KpiDefinition;
use App\Models\KpiValue;
use App\Models\User;
use App\Services\KpiWeekService;
use App\Services\UserKpiEventReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EntryReportController extends Controller
{
    public function byUser(Request $request): View
    {
        $companyId = (int) $request->user()->company_id;
        $userId = $request->query('user_id');
        $from = $request->query('from', now()->subDays(14)->toDateString());
        $to = $request->query('to', now()->toDateString());

        $team = User::query()
            ->where('company_id', $companyId)
            ->whereIn('role', [UserRole::User, UserRole::Admin])
            ->orderBy('name')
            ->get();

        $rows = collect();
        $selectedUser = null;
        $currentWeekBlock = null;
        $weekStartsInRange = collect();
        $activeWeekStart = null;
        $prevWeekStart = null;
        $nextWeekStart = null;
        $activeWeekIndex = null;

        if ($userId) {
            $selectedUser = User::query()
                ->where('company_id', $companyId)
                ->whereIn('role', [UserRole::User, UserRole::Admin])
                ->whereKey((int) $userId)
                ->first();
            if ($selectedUser) {
                $rows = KpiValue::query()
                    ->where('user_id', $selectedUser->id)
                    ->where('is_weekly_plan', false)
                    ->whereBetween('entry_date', [$from, $to])
                    ->with('kpiDefinition')
                    ->orderBy('entry_date', 'desc')
                    ->orderBy('kpi_definition_id')
                    ->get();

                $kpiWeeks = app(KpiWeekService::class);
                $weekStartsInRange = $kpiWeeks->weekStartsBetween($from, $to)->values();
                $reportService = app(UserKpiEventReportService::class);

                if ($weekStartsInRange->isNotEmpty()) {
                    $requested = $request->query('week_start');
                    $activeWeek = null;
                    if ($requested) {
                        $canonical = $kpiWeeks->weekDaysContaining(Carbon::parse($requested))->first();
                        $activeWeek = $weekStartsInRange->first(
                            fn (Carbon $w) => $w->toDateString() === $canonical->toDateString()
                        );
                    }
                    if ($activeWeek === null) {
                        $toWeekStart = $kpiWeeks->weekDaysContaining(Carbon::parse($to))->first();
                        $activeWeek = $weekStartsInRange->first(
                            fn (Carbon $w) => $w->toDateString() === $toWeekStart->toDateString()
                        ) ?? $weekStartsInRange->last();
                    }

                    $activeWeekStart = $activeWeek->toDateString();
                    $idx = $weekStartsInRange->search(
                        fn (Carbon $w) => $w->toDateString() === $activeWeek->toDateString()
                    );
                    if ($idx !== false && $idx > 0) {
                        $prevWeekStart = $weekStartsInRange[$idx - 1]->toDateString();
                    }
                    if ($idx !== false && $idx < $weekStartsInRange->count() - 1) {
                        $nextWeekStart = $weekStartsInRange[$idx + 1]->toDateString();
                    }
                    if ($idx !== false) {
                        $activeWeekIndex = (int) $idx + 1;
                    }

                    $currentWeekBlock = $reportService->weekBlockForWeek(
                        $selectedUser,
                        $companyId,
                        $activeWeek,
                        $from,
                        $to
                    );
                }
            }
        }

        $chart = $this->buildChartsForUserReport($rows, $from, $to);

        return view('company.reports.by-user', [
            'team' => $team,
            'userId' => $userId,
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'selectedUser' => $selectedUser,
            'currentWeekBlock' => $currentWeekBlock,
            'activeWeekStart' => $activeWeekStart,
            'prevWeekStart' => $prevWeekStart,
            'nextWeekStart' => $nextWeekStart,
            'weekCount' => $weekStartsInRange->count(),
            'activeWeekIndex' => $activeWeekIndex,
            'chart' => $chart,
            'company' => $request->user()->company,
        ]);
    }

    public function exportUserExcel(Request $request): BinaryFileResponse
    {
        $request->validate([
            'user_id' => ['required', 'integer'],
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
            'week_start' => ['required', 'date'],
        ]);
        $companyId = (int) $request->user()->company_id;
        $user = User::query()
            ->where('company_id', $companyId)
            ->whereIn('role', [UserRole::User, UserRole::Admin])
            ->whereKey($request->integer('user_id'))
            ->with('company')
            ->firstOrFail();

        $from = $request->input('from');
        $to = $request->input('to');
        $kpiWeeks = app(KpiWeekService::class);
        $allowedWeeks = $kpiWeeks->weekStartsBetween($from, $to);
        $canonical = $kpiWeeks->weekDaysContaining(Carbon::parse($request->input('week_start')))->first();
        $weekInRange = $allowedWeeks->first(
            fn (Carbon $w) => $w->toDateString() === $canonical->toDateString()
        );
        if ($weekInRange === null) {
            throw ValidationException::withMessages([
                'week_start' => [__('The selected week is not within the report date range.')],
            ]);
        }

        $weekLabel = $canonical->toDateString();
        $filename = 'kpi-user-'.$user->id.'-week-'.$weekLabel.'.xlsx';

        if ($user->company === null) {
            abort(404);
        }

        $spreadsheet = (new UserKpiEventWorkbookExport(
            $user,
            $user->company,
            $from,
            $to,
            $weekLabel
        ))->spreadsheet();

        $path = storage_path('app/'.uniqid('kpi_user_export_', true).'.xlsx');
        (new Xlsx($spreadsheet))->save($path);

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }

    public function exportKpiExcel(Request $request): BinaryFileResponse
    {
        $request->validate([
            'kpi_id' => ['required', 'integer'],
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ]);
        $companyId = (int) $request->user()->company_id;
        $kpi = KpiDefinition::query()
            ->where('company_id', $companyId)
            ->whereKey($request->integer('kpi_id'))
            ->firstOrFail();
        $from = $request->input('from');
        $to = $request->input('to');
        $filename = 'kpi-'.Str::slug($kpi->code, '-').'-'.$from.'-'.$to.'.xlsx';

        return Excel::download(
            new KpiByMeasurementExport($kpi->id, $kpi->name, $from, $to),
            $filename
        );
    }

    public function byKpi(Request $request): View
    {
        $companyId = (int) $request->user()->company_id;
        $kpiId = $request->query('kpi_id');
        $from = $request->query('from', now()->subDays(14)->toDateString());
        $to = $request->query('to', now()->toDateString());

        $kpis = KpiDefinition::query()
            ->with('kpiSection')
            ->where('kpi_definitions.company_id', $companyId)
            ->leftJoin('kpi_sections as ks', 'ks.id', '=', 'kpi_definitions.kpi_section_id')
            ->orderBy('ks.sort_order')
            ->orderBy('ks.name')
            ->orderBy('kpi_definitions.sort_order')
            ->orderBy('kpi_definitions.name')
            ->select('kpi_definitions.*')
            ->get();

        $rows = collect();
        $selectedKpi = null;
        if ($kpiId) {
            $selectedKpi = KpiDefinition::query()
                ->where('company_id', $companyId)
                ->whereKey((int) $kpiId)
                ->first();
            if ($selectedKpi) {
                $rows = KpiValue::query()
                    ->where('kpi_definition_id', $selectedKpi->id)
                    ->where('is_weekly_plan', false)
                    ->whereBetween('entry_date', [$from, $to])
                    ->with('user')
                    ->orderBy('entry_date', 'desc')
                    ->orderBy('user_id')
                    ->get();
            }
        }

        $chart = $this->buildChartsForKpiReport($rows, $from, $to);

        return view('company.reports.by-kpi', [
            'kpis' => $kpis,
            'kpiId' => $kpiId,
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'selectedKpi' => $selectedKpi,
            'chart' => $chart,
        ]);
    }

    private function buildChartsForUserReport(Collection $rows, string $from, string $to): array
    {
        if ($rows->isEmpty()) {
            return [
                'hasData' => false,
                'line' => null,
                'doughnut' => null,
            ];
        }

        $byDate = $rows
            ->filter(fn (KpiValue $v) => $v->value !== null && ! $v->is_weekly_plan)
            ->groupBy(fn (KpiValue $v) => $v->entry_date->toDateString())
            ->map(fn (Collection $g) => (float) $g->sum(fn (KpiValue $v) => (float) $v->value));

        $byKpi = $rows
            ->filter(fn (KpiValue $v) => $v->value !== null && ! $v->is_weekly_plan)
            ->groupBy('kpi_definition_id')
            ->map(fn (Collection $g) => (float) $g->sum(fn (KpiValue $v) => (float) $v->value));

        $lineLabels = [];
        $lineData = [];
        $cur = Carbon::parse($from)->startOfDay();
        $end = Carbon::parse($to)->startOfDay();
        while ($cur->lte($end)) {
            $ds = $cur->toDateString();
            $lineLabels[] = $cur->format('M j');
            $lineData[] = round($byDate[$ds] ?? 0, 2);
            $cur->addDay();
        }

        $doughnutLabels = [];
        $doughnutValues = [];
        foreach ($byKpi as $kpiId => $total) {
            $doughnutLabels[] = $rows->firstWhere('kpi_definition_id', $kpiId)?->kpiDefinition?->name ?? (string) $kpiId;
            $doughnutValues[] = round($total, 2);
        }
        $doughnut = [
            'labels' => $doughnutLabels,
            'values' => $doughnutValues,
        ];

        return [
            'hasData' => true,
            'line' => [
                'labels' => $lineLabels,
                'data' => $lineData,
            ],
            'doughnut' => $doughnut,
        ];
    }

    private function buildChartsForKpiReport(Collection $rows, string $from, string $to): array
    {
        if ($rows->isEmpty()) {
            return [
                'hasData' => false,
                'line' => null,
                'bar' => null,
            ];
        }

        $byDate = $rows
            ->filter(fn (KpiValue $v) => $v->value !== null && ! $v->is_weekly_plan)
            ->groupBy(fn (KpiValue $v) => $v->entry_date->toDateString())
            ->map(fn (Collection $g) => (float) $g->sum(fn (KpiValue $v) => (float) $v->value));

        $byUser = $rows
            ->filter(fn (KpiValue $v) => $v->value !== null && ! $v->is_weekly_plan)
            ->groupBy('user_id')
            ->map(function (Collection $g) {
                $name = $g->first()?->user?->name ?? '—';

                return [
                    'label' => $name,
                    'total' => (float) $g->sum(fn (KpiValue $v) => (float) $v->value),
                ];
            })->values();

        $lineLabels = [];
        $lineData = [];
        $cur = Carbon::parse($from)->startOfDay();
        $end = Carbon::parse($to)->startOfDay();
        while ($cur->lte($end)) {
            $ds = $cur->toDateString();
            $lineLabels[] = $cur->format('M j');
            $lineData[] = round($byDate[$ds] ?? 0, 2);
            $cur->addDay();
        }

        return [
            'hasData' => true,
            'line' => [
                'labels' => $lineLabels,
                'data' => $lineData,
            ],
            'bar' => [
                'labels' => $byUser->pluck('label')->all(),
                'values' => $byUser->pluck('total')->map(fn ($v) => round($v, 2))->all(),
            ],
        ];
    }
}
