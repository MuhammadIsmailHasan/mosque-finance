<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Transaction;
use App\Services\Ledger;
use App\Services\PeriodLock;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const KEYS = ['opening_balance', 'opening_date', 'ketua_name', 'bendahara_name', 'sekretaris_name', 'penasehat_name'];

    public function __construct(private Ledger $ledger, private PeriodLock $locks)
    {
    }

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => collect(self::KEYS)->mapWithKeys(fn ($key) => [$key => Setting::read($key)])->all(),
            'openingLocked' => $this->locks->isLocked($this->ledger->openingDate()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge(['opening_balance' => preg_replace('/\D/', '', (string) $request->input('opening_balance'))]);

        $data = $request->validate([
            'opening_balance' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'opening_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'ketua_name' => ['nullable', 'string', 'max:100'],
            'bendahara_name' => ['nullable', 'string', 'max:100'],
            'sekretaris_name' => ['nullable', 'string', 'max:100'],
            'penasehat_name' => ['nullable', 'string', 'max:100'],
        ], [], [
            'opening_balance' => 'saldo awal',
            'opening_date' => 'tanggal saldo awal',
            'ketua_name' => 'nama ketua takmir',
            'bendahara_name' => 'nama bendahara',
            'sekretaris_name' => 'nama sekretaris',
            'penasehat_name' => 'nama penasehat',
        ]);

        $old = collect(self::KEYS)->mapWithKeys(fn ($key) => [$key => Setting::read($key)])->all();
        $openingChanged = (string) $old['opening_balance'] !== (string) $data['opening_balance']
            || $old['opening_date'] !== $data['opening_date'];

        if ($openingChanged) {
            if ($this->locks->isLocked($old['opening_date']) || $this->locks->isLocked($data['opening_date'])) {
                return back()->withInput()->withErrors(['opening_balance' => 'Saldo awal tidak bisa diubah karena periodenya sudah dikunci.']);
            }

            if (Transaction::query()->where('date', '<', $data['opening_date'])->exists()) {
                return back()->withInput()->withErrors(['opening_date' => 'Ada transaksi sebelum tanggal tersebut.']);
            }
        }

        foreach (self::KEYS as $key) {
            Setting::write($key, $data[$key] ?? '');
        }

        Audit::log('settings.updated', null, $old, $data);
        $this->ledger->bump();

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
