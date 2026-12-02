<?php

namespace App\Http\Controllers;

use App\Services\Ledger;
use App\Services\PeriodLock;
use Illuminate\Support\Carbon;

abstract class Controller
{
    protected function resolveMonth(?string $value): Carbon
    {
        $first = $this->firstMonth();
        $last = $this->lastMonth();
        $month = today()->startOfMonth();

        if ($value && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)) {
            $month = Carbon::createFromFormat('!Y-m', $value);
        }

        if ($month->lt($first)) {
            $month = $first;
        }

        if ($month->gt($last)) {
            $month = $last;
        }

        return $month->copy()->startOfMonth();
    }

    protected function monthOptions(): array
    {
        $first = $this->firstMonth();
        $cursor = $this->lastMonth();
        $options = [];

        while ($cursor->gte($first)) {
            $options[$cursor->format('Y-m')] = bulan_label($cursor->format('Y-m'));
            $cursor = $cursor->copy()->subMonth();
        }

        return $options;
    }

    protected function monthEnd(Carbon $month): Carbon
    {
        $end = $month->copy()->endOfMonth()->startOfDay();

        return $month->isSameMonth(today()) ? $end->min(today()) : $end;
    }

    private function firstMonth(): Carbon
    {
        return app(Ledger::class)->openingDate()->copy()->startOfMonth();
    }

    private function lastMonth(): Carbon
    {
        $last = today()->startOfMonth()->max($this->firstMonth());
        $locked = app(PeriodLock::class)->locked();

        if ($locked) {
            $afterLocked = Carbon::createFromFormat('!Y-m', max($locked))->addMonth();
            $last = $last->max($afterLocked);
        }

        return $last->copy()->startOfMonth();
    }
}
