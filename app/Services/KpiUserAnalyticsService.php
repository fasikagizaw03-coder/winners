<?php

namespace App\Services;

use App\Models\KpiValue;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class KpiUserAnalyticsService
{
    public const MAX_WEEKS = 8;

    public const DEFAULT_WEEK_COUNT = 3;

    public function __construct(
        protected KpiWeekService $weeks
    ) {}

    /**
     * @return Collection<int, array{ start: string, label: string }>
     */
    public function weekChoices(int $backCount = 24): Collection
    {
        $now = $this->weeks->nowInKpiZone();
        $out = collect();
        for ($i = 0; $i < $backCount; $i++) {
            $ref = $now->copy()->subWeeks($i);
            $start = $this->weeks->weekDaysContaining($ref)->first();
            $end = $this->weeks->weekDaysContaining($ref)->last();
            $key = $start->toDateString();
            if (! $out->has($key)) {
                $out->put($key, [
                    'start' => $key,
                    'label' => $start->format('M j').' – '.$end->format('M j, Y'),
                ]);
            }
        }

        return $out->values();
    }

    /**
     * @param  list<string>  $selectedWeekStarts  Any dates in the week; normalized to week start. Empty = default weeks.
     * @return array{ weeks: list<array{ start: string, label: string }>, rows: list<array{ kpi: \App\Models\KpiDefinition, totals: array<string, float> }> }
     */
    public function buildKpiCardRows(
        User $user,
        EloquentCollection $kpis,
        array $selectedWeekStarts
    ): array {
        $tz = $this->weeks->timezone();
        $normalized = [];
        foreach ($selectedWeekStarts as $s) {
            if (! is_string($s) && ! is_numeric($s)) {
                continue;
            }
            try {
                $c = Carbon::parse((string) $s, $tz);
                $key = $this->weeks->weekDaysContaining($c)->first()->toDateString();
                $normalized[$key] = true;
            } catch (\Throwable) {
                continue;
            }
        }
        $weekKeys = array_keys($normalized);
        sort($weekKeys, SORT_STRING);
        if ($weekKeys === []) {
            $weekKeys = array_column($this->defaultSelectedWeeksMeta(), 'start');
        }
        if (count($weekKeys) > self::MAX_WEEKS) {
            $weekKeys = array_slice($weekKeys, 0, self::MAX_WEEKS);
        }

        $weeksList = [];
        foreach ($weekKeys as $key) {
            $start = $this->weeks->weekDaysContaining(Carbon::parse($key, $tz))->first();
            $end = $this->weeks->weekDaysContaining(Carbon::parse($key, $tz))->last();
            $weeksList[] = [
                'start' => $key,
                'label' => $start->format('M j').' – '.$end->format('M j, Y'),
            ];
        }

        $from = $weekKeys[0];
        $to = $this->weeks->weekDaysContaining(Carbon::parse($weekKeys[array_key_last($weekKeys)], $tz))->last()->toDateString();

        $rows = [];
        foreach ($kpis as $kpi) {
            $totals = array_fill_keys($weekKeys, 0.0);
            $vals = KpiValue::query()
                ->where('user_id', $user->id)
                ->where('kpi_definition_id', $kpi->id)
                ->where('is_weekly_plan', false)
                ->whereBetween('entry_date', [$from, $to])
                ->get(['entry_date', 'value']);

            foreach ($vals as $v) {
                if ($v->value === null) {
                    continue;
                }
                $d = $v->entry_date->toDateString();
                $wStart = $this->weeks->weekDaysContaining(
                    Carbon::parse($d, $tz)
                )->first()->toDateString();
                if (array_key_exists($wStart, $totals)) {
                    $totals[$wStart] += (float) $v->value;
                }
            }
            $rows[] = [
                'kpi' => $kpi,
                'totals' => array_map(fn (float $x) => round($x, 2), $totals),
            ];
        }

        return [
            'weeks' => $weeksList,
            'rows' => $rows,
        ];
    }

    /**
     * @return list<array{ start: string, label: string }>
     */
    public function defaultSelectedWeeksMeta(): array
    {
        $now = $this->weeks->nowInKpiZone();
        $out = [];
        for ($i = 0; $i < self::DEFAULT_WEEK_COUNT; $i++) {
            $ref = $now->copy()->subWeeks($i);
            $start = $this->weeks->weekDaysContaining($ref)->first();
            $end = $this->weeks->weekDaysContaining($ref)->last();
            $out[] = [
                'start' => $start->toDateString(),
                'label' => $start->format('M j').' – '.$end->format('M j, Y'),
            ];
        }
        usort($out, fn ($a, $b) => strcmp($a['start'], $b['start']));

        return $out;
    }
}
