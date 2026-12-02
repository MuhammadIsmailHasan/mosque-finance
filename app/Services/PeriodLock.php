<?php

namespace App\Services;

use App\Models\LockedPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class PeriodLock
{
    public function locked(): array
    {
        return Cache::rememberForever('locked_periods', fn () => LockedPeriod::query()->pluck('period')->all());
    }

    public function isLocked(mixed $date): bool
    {
        return in_array(Carbon::parse($date)->format('Y-m'), $this->locked(), true);
    }

    public function isPeriodLocked(string $period): bool
    {
        return in_array($period, $this->locked(), true);
    }

    public function refresh(): void
    {
        Cache::forget('locked_periods');
    }
}
