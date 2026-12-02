<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\Ledger;
use App\Services\PeriodLock;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TransactionController extends Controller
{
    public function __construct(private Ledger $ledger, private PeriodLock $locks)
    {
    }

    public function index(Request $request): View
    {
        $month = $this->resolveMonth($request->query('bulan'));
        $type = in_array($request->query('jenis'), ['income', 'expense'], true) ? $request->query('jenis') : null;
        $search = trim((string) $request->query('q'));

        $transactions = Transaction::query()
            ->with('category:id,name')
            ->whereBetween('date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($search !== '', fn ($query) => $query->where(fn ($where) => $where
                ->where('description', 'like', '%'.$search.'%')
                ->orWhere('donor_name', 'like', '%'.$search.'%')))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.transactions.index', [
            'transactions' => $transactions,
            'month' => $month,
            'months' => $this->monthOptions(),
            'type' => $type,
            'search' => $search,
            'locked' => $this->locks->isLocked($month),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.transactions.create', [
            'transaction' => new Transaction([
                'date' => today(),
                'type' => $request->query('jenis') === 'expense' ? 'expense' : 'income',
            ]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['proof', 'remove_proof']);
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('proof')) {
            $data['proof_path'] = $request->file('proof')->store('proofs');
        }

        $transaction = DB::transaction(function () use ($data) {
            $transaction = Transaction::query()->create($data);
            Audit::log('transaction.created', $transaction, null, $transaction->toArray());

            return $transaction;
        });

        $this->ledger->bump();

        return redirect()
            ->route('admin.transaksi.index', ['bulan' => $transaction->date->format('Y-m')])
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function edit(Transaction $transaction): View
    {
        $this->ensureOpen($transaction);

        return view('admin.transactions.edit', [
            'transaction' => $transaction,
            'categories' => $this->categories(),
        ]);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOpen($transaction);

        $old = $transaction->toArray();
        $transaction->fill($request->safe()->except(['proof', 'remove_proof']));
        $transaction->updated_by = $request->user()->id;
        $oldProof = $transaction->proof_path;

        if ($request->hasFile('proof')) {
            $transaction->proof_path = $request->file('proof')->store('proofs');
        } elseif ($request->boolean('remove_proof')) {
            $transaction->proof_path = null;
        }

        DB::transaction(function () use ($transaction, $old) {
            $transaction->save();
            Audit::log('transaction.updated', $transaction, $old, $transaction->toArray());
        });

        if ($oldProof && $oldProof !== $transaction->proof_path) {
            Storage::delete($oldProof);
        }

        $this->ledger->bump();

        return redirect()
            ->route('admin.transaksi.index', ['bulan' => $transaction->date->format('Y-m')])
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->ensureOpen($transaction);

        DB::transaction(function () use ($transaction) {
            Audit::log('transaction.deleted', $transaction, $transaction->toArray());
            $transaction->delete();
        });

        if ($transaction->proof_path) {
            Storage::delete($transaction->proof_path);
        }

        $this->ledger->bump();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    public function proof(Transaction $transaction): BinaryFileResponse
    {
        abort_unless($transaction->proof_path && Storage::exists($transaction->proof_path), 404);

        return response()->file(Storage::path($transaction->proof_path));
    }

    private function ensureOpen(Transaction $transaction): void
    {
        abort_if(
            $this->locks->isLocked($transaction->date),
            403,
            'Periode '.tanggal($transaction->date, 'F Y').' sudah dikunci.'
        );
    }

    private function categories()
    {
        return Category::query()
            ->withCount('transactions')
            ->orderByDesc('transactions_count')
            ->orderBy('name')
            ->get(['id', 'name', 'type']);
    }
}
