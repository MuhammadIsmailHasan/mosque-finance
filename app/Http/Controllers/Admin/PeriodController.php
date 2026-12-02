<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LockedPeriod;
use App\Services\PeriodLock;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeriodController extends Controller
{
    public function __construct(private PeriodLock $locks)
    {
    }

    public function index(): View
    {
        return view('admin.periods.index', [
            'months' => $this->monthOptions(),
            'locked' => LockedPeriod::query()->with('locker:id,name')->get()->keyBy('period'),
        ]);
    }

    public function lock(Request $request, string $period): RedirectResponse
    {
        abort_unless(array_key_exists($period, $this->monthOptions()), 404);

        $locked = LockedPeriod::query()->firstOrCreate(['period' => $period], [
            'locked_by' => $request->user()->id,
            'locked_at' => now(),
        ]);

        $this->locks->refresh();
        Audit::log('period.locked', $locked, null, ['period' => $period]);

        return back()->with('success', 'Periode '.bulan_label($period).' dikunci.');
    }

    public function unlock(string $period): RedirectResponse
    {
        $locked = LockedPeriod::query()->where('period', $period)->firstOrFail();
        Audit::log('period.unlocked', $locked, ['period' => $period]);
        $locked->delete();
        $this->locks->refresh();

        return back()->with('success', 'Kunci periode '.bulan_label($period).' dibuka.');
    }
}
