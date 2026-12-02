<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\Ledger;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Ledger $ledger): View
    {
        return view('admin.dashboard', [
            'balance' => $ledger->currentBalance(),
            'summary' => $ledger->monthlySummary(today()),
            'recent' => Transaction::query()
                ->with('category:id,name')
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->limit(8)
                ->get(),
        ]);
    }
}
