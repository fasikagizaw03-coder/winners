<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class KpiWeekService
{
    public function timezone(): string
    {
        return config('kpi.timezone', config('app.timezone'));
    }

    public function nowInKpiZone(): Carbon
    {
        return Carbon::now($this->timezone());
    }

    /**
     * @return Collection<int, Carbon> Seven days, week start from config.
     */
    public function weekDaysContaining(?Carbon $anyDayInWeek = null): Collection
    {
        $anyDayInWeek ??= $this->nowInKpiZone();
        $startDow = config('kpi.week_starts_on', 1);

        $cursor = $anyDayInWeek->copy()->setTimezone($this->timezone());
        $currentDow = (int) $cursor->dayOfWeek; // 0=Sun

        $diff = ($currentDow - $startDow + 7) % 7;
        $weekStart = $cursor->copy()->subDays($diff)->startOfDay();

        return collect(range(0, 6))->map(fn (int $i) => $weekStart->copy()->addDays($i));
    }

    public function isEntryDateAllowed(Carbon $date): bool
    {
        $today = $this->nowInKpiZone()->startOfDay();
        $d = $date->copy()->setTimezone($this->timezone())->startOfDay();

        return $d->lessThanOrEqualTo($today);
    }

    /**
     * @return Collection<int, Carbon> Monday (or week_starts_on) of each week that overlaps [from, to] inclusive.
     */
    public function weekStartsBetween(string $fromDate, string $toDate): Collection
    {
        $from = Carbon::parse($fromDate, $this->timezone())->startOfDay();
        $to = Carbon::parse($toDate, $this->timezone())->startOfDay();
        if ($from->gt($to)) {
            return collect();
        }

        $first = $this->weekDaysContaining($from)->first();
        $lastWeekStart = $this->weekDaysContaining($to)->first();

        $out = collect();
        $cursor = $first->copy();
        while ($cursor->lessThanOrEqualTo($lastWeekStart)) {
            $out->push($cursor->copy());
            $cursor->addWeek();
        }

        return $out;
    }
}
