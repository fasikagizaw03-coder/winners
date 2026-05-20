<?php

namespace App\Http\Controllers\Kpi;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\KpiDefinition;
use App\Models\KpiValue;
use App\Models\User;
use App\Exports\UserKpiEventWorkbookExport;
use App\Services\KpiWeekService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WeekController extends Controller
{
    public function __construct(
        protected KpiWeekService $weeks
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $auth = $request->user();
        $targetUser = $this->resolveTargetUser($request);

        if ($targetUser instanceof RedirectResponse) {
            return $targetUser;
        }

        $weekParam = $request->query('week');
        if ($weekParam) {
            try {
                $ref = Carbon::parse($weekParam, $this->weeks->timezone());
            } catch (\Throwable) {
                $ref = $this->weeks->nowInKpiZone();
            }
        } else {
            $ref = $this->weeks->nowInKpiZone();
        }

        $days = $this->weeks->weekDaysContaining($ref);
        $weekStart = $days->first();
        $weekEnd = $days->last();

        $company = $targetUser->company;
        if (! $company) {
            abort(403);
        }

        $kpis = KpiDefinition::query()
            ->with('kpiSection')
            ->where('kpi_definitions.company_id', $company->id)
            ->where('kpi_definitions.is_active', true)
            ->leftJoin('kpi_sections as ks', 'ks.id', '=', 'kpi_definitions.kpi_section_id')
            ->orderBy('ks.sort_order')
            ->orderBy('ks.name')
            ->orderBy('kpi_definitions.sort_order')
            ->orderBy('kpi_definitions.name')
            ->select('kpi_definitions.*')
            ->get();

        $values = KpiValue::query()
            ->where('user_id', $targetUser->id)
            ->where(function ($q) use ($weekStart, $weekEnd) {
                $q->where(function ($q2) use ($weekStart, $weekEnd) {
                    $q2->whereBetween('entry_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                        ->where('is_weekly_plan', false);
                })->orWhere(function ($q2) use ($weekStart) {
                    $q2->where('entry_date', $weekStart->toDateString())
                        ->where('is_weekly_plan', true);
                });
            })
            ->get()
            ->keyBy(function (KpiValue $v) {
                if ($v->is_weekly_plan) {
                    return $v->kpi_definition_id.'|__plan__';
                }

                return $v->kpi_definition_id.'|'.$v->entry_date->toDateString();
            });

        $readOnly = $this->isReadOnlyView($auth, $targetUser);
        $canEditPast = $auth->canEnterKpi() && ! $readOnly;

        $kpiRowTotals = [];
        foreach ($kpis as $kpi) {
            $sum = 0.0;
            foreach ($days as $d) {
                $key = $kpi->id.'|'.$d->toDateString();
                $cell = $values->get($key);
                if ($cell?->value !== null) {
                    $sum += (float) $cell->value;
                }
            }
            $kpiRowTotals[$kpi->id] = (int) round($sum);
        }

        $kpisBySection = $kpis->groupBy(function (KpiDefinition $k) {
            $s = $k->section;

            return $s === null || $s === '' ? '__none__' : $s;
        });

        return view('kpi.week', [
            'targetUser' => $targetUser,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'days' => $days,
            'kpis' => $kpis,
            'kpisBySection' => $kpisBySection,
            'values' => $values,
            'readOnly' => $readOnly,
            'canEditPast' => $canEditPast,
            'kpiRowTotals' => $kpiRowTotals,
        ]);
    }

    /**
     * Event KPI–style Excel for the current week (same format as the company report).
     */
    public function exportExcel(Request $request): BinaryFileResponse|RedirectResponse
    {
        $targetUser = $this->resolveTargetUser($request);
        if ($targetUser instanceof RedirectResponse) {
            return $targetUser;
        }

        $request->validate(['week' => ['required', 'date']]);

        $weekRef = Carbon::parse($request->query('week'), $this->weeks->timezone());
        $days = $this->weeks->weekDaysContaining($weekRef);
        $from = $days->first()->toDateString();
        $to = $days->last()->toDateString();
        $weekStartStr = $days->first()->toDateString();

        $company = $targetUser->company;
        if (! $company) {
            abort(403);
        }

        $filename = 'kpi-user-'.$targetUser->id.'-week-'.$weekStartStr.'.xlsx';

        $spreadsheet = (new UserKpiEventWorkbookExport(
            $targetUser,
            $company,
            $from,
            $to,
            $weekStartStr
        ))->spreadsheet();

        $path = storage_path('app/'.uniqid('kpi_week_export_', true).'.xlsx');
        (new Xlsx($spreadsheet))->save($path);

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }

    public function update(Request $request): RedirectResponse
    {
        $auth = $request->user();
        $targetUser = $this->resolveTargetUser($request);
        if ($targetUser instanceof RedirectResponse) {
            return $targetUser;
        }

        if (! $auth->canEnterKpi() || $this->isReadOnlyView($auth, $targetUser)) {
            abort(403);
        }

        $data = $request->validate([
            'week' => ['required', 'date'],
            'grid' => ['array'],
            'plan' => ['nullable', 'array'],
        ]);

        $weekRef = Carbon::parse($data['week'], $this->weeks->timezone());
        $days = $this->weeks->weekDaysContaining($weekRef);
        $dayStrings = $days->map->toDateString()->all();
        $company = $targetUser->company;
        if (! $company) {
            abort(403);
        }

        $kpiIds = KpiDefinition::query()
            ->where('company_id', $company->id)
            ->pluck('id')
            ->all();

        $grid = $data['grid'] ?? [];
        $planInput = $data['plan'] ?? [];
        $weekStartRef = $days->first();
        $planLocked = $weekStartRef->isAfter(
            $this->weeks->nowInKpiZone()->startOfDay()
        );

        DB::transaction(function () use ($grid, $planInput, $kpiIds, $dayStrings, $targetUser, $company, $weekStartRef, $planLocked) {
            if (! $planLocked) {
                $anchor = $weekStartRef->toDateString();
                $allowed = $this->weeks->isEntryDateAllowed($weekStartRef);
                if ($allowed) {
                    foreach ($planInput as $kpiId => $raw) {
                        $kpiId = (int) $kpiId;
                        if (! in_array($kpiId, $kpiIds, true)) {
                            continue;
                        }
                        $str = is_string($raw) || is_numeric($raw) ? trim((string) $raw) : '';
                        if ($str === '') {
                            KpiValue::query()
                                ->where('user_id', $targetUser->id)
                                ->where('kpi_definition_id', $kpiId)
                                ->where('entry_date', $anchor)
                                ->where('is_weekly_plan', true)
                                ->delete();

                            continue;
                        }
                        if (! is_numeric($str)) {
                            continue;
                        }
                        $intValue = (int) round((float) $str);
                        if ($intValue < 0) {
                            continue;
                        }
                        KpiValue::query()->updateOrCreate(
                            [
                                'user_id' => $targetUser->id,
                                'kpi_definition_id' => $kpiId,
                                'entry_date' => $anchor,
                                'is_weekly_plan' => true,
                            ],
                            [
                                'company_id' => $company->id,
                                'value' => $intValue,
                            ]
                        );
                    }
                }
            }
            foreach ($grid as $kpiId => $dateMap) {
                $kpiId = (int) $kpiId;
                if (! in_array($kpiId, $kpiIds, true)) {
                    continue;
                }
                if (! is_array($dateMap)) {
                    continue;
                }
                foreach ($dateMap as $dateStr => $raw) {
                    if (! in_array($dateStr, $dayStrings, true)) {
                        continue;
                    }
                    $d = Carbon::parse($dateStr, $this->weeks->timezone())->startOfDay();
                    if (! $this->weeks->isEntryDateAllowed($d)) {
                        continue;
                    }
                    $str = is_string($raw) || is_numeric($raw) ? trim((string) $raw) : '';
                    if ($str === '') {
                        KpiValue::query()
                            ->where('user_id', $targetUser->id)
                            ->where('kpi_definition_id', $kpiId)
                            ->whereDate('entry_date', $d->toDateString())
                            ->where('is_weekly_plan', false)
                            ->delete();

                        continue;
                    }
                    if (! is_numeric($str)) {
                        continue;
                    }
                    $intValue = (int) round((float) $str);
                    if ($intValue < 0) {
                        continue;
                    }
                    KpiValue::query()->updateOrCreate(
                        [
                            'user_id' => $targetUser->id,
                            'kpi_definition_id' => $kpiId,
                            'entry_date' => $d->toDateString(),
                            'is_weekly_plan' => false,
                        ],
                        [
                            'company_id' => $company->id,
                            'value' => $intValue,
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('kpi.week', [
                'week' => $days->first()->toDateString(),
                'for_user' => $auth->isCompanyAdmin() ? $targetUser->id : null,
            ])
            ->with('status', __('Week saved.'));
    }

    /**
     * @return \App\Models\User|RedirectResponse
     */
    private function resolveTargetUser(Request $request): User|RedirectResponse
    {
        $auth = $request->user();
        $forUser = $request->input('for_user', $request->query('for_user'));
        if ($auth->isCompanyAdmin() && filled($forUser)) {
            $other = User::query()->where('id', (int) $forUser)->first();
            if (! $other || (int) $other->company_id !== (int) $auth->company_id) {
                return redirect()->route('kpi.week');
            }
            if (! in_array($other->role, [UserRole::User, UserRole::Admin], true)) {
                return redirect()->route('kpi.week');
            }

            return $other;
        }

        if (! in_array($auth->role, [UserRole::User, UserRole::Admin], true) || ! $auth->company_id) {
            return redirect()->route('login');
        }

        return $auth;
    }

    private function isReadOnlyView(User $auth, User $target): bool
    {
        if ($auth->isCompanyAdmin() && $auth->id !== $target->id) {
            return true;
        }

        return false;
    }
}
