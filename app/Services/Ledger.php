<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Ledger
{
    private const NET_SQL = "COALESCE(SUM(CASE WHEN type = 'income' THEN CAST(amount AS SIGNED) ELSE -CAST(amount AS SIGNED) END), 0)";

    public function openingBalance(): int
    {
        return (int) Setting::read('opening_balance', 0);
    }

    public function openingDate(): Carbon
    {
        return Carbon::parse(Setting::read('opening_date', today()->startOfMonth()->toDateString()))->startOfDay();
    }

    public function version(): int
    {
        return (int) Cache::get('ledger_version', 1);
    }

    public function bump(): void
    {
        Cache::forever('ledger_version', $this->version() + 1);
    }

    public function balanceBefore(Carbon $date): int
    {
        $opening = $this->openingDate();

        if ($date->lte($opening)) {
            return $this->openingBalance();
        }

        $net = Transaction::query()
            ->where('date', '>=', $opening->toDateString())
            ->where('date', '<', $date->toDateString())
            ->selectRaw(self::NET_SQL.' AS net')
            ->value('net');

        return $this->openingBalance() + (int) $net;
    }

    public function currentBalance(): int
    {
        return $this->balanceBefore(today()->addDay());
    }

    public function report(Carbon $from, Carbon $to, ?string $type = null): array
    {
        $from = $from->copy()->startOfDay()->max($this->openingDate());
        $to = $to->copy()->startOfDay();
        $opening = $this->balanceBefore($from);
        $balance = $opening;
        $debit = 0;
        $credit = 0;
        $rows = [];

        $transactions = Transaction::query()
            ->with('category:id,name')
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        foreach ($transactions as $transaction) {
            $income = $transaction->isIncome();
            $balance += $income ? $transaction->amount : -$transaction->amount;

            if ($type !== null && $transaction->type !== $type) {
                continue;
            }

            if ($income) {
                $debit += $transaction->amount;
            } else {
                $credit += $transaction->amount;
            }

            $rows[] = [
                'date' => $transaction->date,
                'description' => $transaction->description,
                'donor' => $transaction->donor_name,
                'category' => $transaction->category->name,
                'debit' => $income ? $transaction->amount : 0,
                'credit' => $income ? 0 : $transaction->amount,
                'balance' => $balance,
            ];
        }

        return [
            'from' => $from,
            'to' => $to,
            'type' => $type,
            'opening' => $opening,
            'rows' => $rows,
            'debit' => $debit,
            'credit' => $credit,
            'closing' => $balance,
        ];
    }

    public function monthlySummary(Carbon $month): array
    {
        $month = $month->copy()->startOfMonth();
        $key = 'summary:'.$this->version().':'.$month->format('Y-m');

        return Cache::remember($key, now()->addDay(), function () use ($month) {
            $from = $month->copy()->max($this->openingDate());
            $to = $month->copy()->endOfMonth()->startOfDay();
            $opening = $this->balanceBefore($from);

            $byCategory = Transaction::query()
                ->join('categories', 'categories.id', '=', 'transactions.category_id')
                ->whereBetween('transactions.date', [$from->toDateString(), $to->toDateString()])
                ->groupBy('transactions.type', 'categories.name')
                ->selectRaw('transactions.type AS type, categories.name AS name, SUM(transactions.amount) AS total')
                ->orderByDesc('total')
                ->get()
                ->map(fn ($row) => ['type' => $row->type, 'name' => $row->name, 'total' => (int) $row->total])
                ->all();

            $income = array_sum(array_column(array_filter($byCategory, fn ($row) => $row['type'] === 'income'), 'total'));
            $expense = array_sum(array_column(array_filter($byCategory, fn ($row) => $row['type'] === 'expense'), 'total'));

            return [
                'month' => $month->format('Y-m'),
                'opening' => $opening,
                'income' => $income,
                'expense' => $expense,
                'closing' => $opening + $income - $expense,
                'by_category' => $byCategory,
                'trend' => $this->trend($month),
            ];
        });
    }

    private function trend(Carbon $month): array
    {
        $start = $month->copy()->subMonths(5)->startOfMonth()->max($this->openingDate()->copy()->startOfMonth());
        $end = $month->copy()->endOfMonth();

        $totals = Transaction::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->groupBy(DB::raw("DATE_FORMAT(date, '%Y-%m')"))
            ->selectRaw("DATE_FORMAT(date, '%Y-%m') AS period")
            ->selectRaw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) AS income")
            ->selectRaw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) AS expense")
            ->get()
            ->keyBy('period');

        $trend = ['labels' => [], 'income' => [], 'expense' => []];

        for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addMonth()) {
            $period = $cursor->format('Y-m');
            $trend['labels'][] = $cursor->locale('id')->translatedFormat('M Y');
            $trend['income'][] = (int) ($totals[$period]->income ?? 0);
            $trend['expense'][] = (int) ($totals[$period]->expense ?? 0);
        }

        return $trend;
    }
}
