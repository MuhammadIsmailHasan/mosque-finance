@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Transaksi</h1>
        @unless ($locked)
            <div class="flex gap-2">
                <a href="{{ route('admin.transaksi.create', ['jenis' => 'income']) }}" class="btn btn-primary">+ Pemasukan</a>
                <a href="{{ route('admin.transaksi.create', ['jenis' => 'expense']) }}" class="btn btn-secondary">+ Pengeluaran</a>
            </div>
        @endunless
    </div>

    <form method="GET" class="card mt-4 grid gap-3 p-4 md:grid-cols-4">
        <div>
            <label for="bulan" class="label">Bulan</label>
            <select id="bulan" name="bulan" class="input" data-searchable>
                @foreach ($months as $value => $label)
                    <option value="{{ $value }}" @selected($value === $month->format('Y-m'))>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="jenis" class="label">Jenis</label>
            <select id="jenis" name="jenis" class="input" data-searchable>
                <option value="">Semua</option>
                <option value="income" @selected($type === 'income')>Pemasukan</option>
                <option value="expense" @selected($type === 'expense')>Pengeluaran</option>
            </select>
        </div>
        <div>
            <label for="q" class="label">Cari</label>
            <input id="q" name="q" value="{{ $search }}" class="input" placeholder="Keterangan atau donatur">
        </div>
        <div class="flex items-end">
            <button class="btn btn-secondary w-full">Terapkan</button>
        </div>
    </form>

    @if ($locked)
        <div class="mt-4 rounded-md border border-warning/30 bg-warning/10 px-4 py-3 text-sm font-semibold text-warning">
            Periode {{ bulan_label($month->format('Y-m')) }} sudah dikunci. Transaksi hanya bisa dilihat.
        </div>
    @endif

    <div class="card mt-4 overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th class="hidden md:table-cell">Kategori</th>
                    <th class="text-right">Nominal</th>
                    <th class="hidden md:table-cell">Bukti</th>
                    @unless ($locked)<th class="text-right">Aksi</th>@endunless
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $item)
                    <tr>
                        <td class="whitespace-nowrap">{{ tanggal($item->date) }}</td>
                        <td>
                            <p>{{ $item->description }}</p>
                            @if ($item->donor_name)
                                <p class="text-xs text-ink-muted">Donatur: {{ $item->donor_name }}</p>
                            @endif
                            <p class="text-xs text-ink-muted md:hidden">{{ $item->category->name }}</p>
                        </td>
                        <td class="hidden md:table-cell">
                            <span @class(['badge', 'badge-income' => $item->isIncome(), 'badge-expense' => ! $item->isIncome()])>{{ $item->category->name }}</span>
                        </td>
                        <td @class(['amount text-right', 'text-debit' => $item->isIncome(), 'text-credit' => ! $item->isIncome()])>{{ $item->isIncome() ? '+' : '−' }}{{ rupiah($item->amount) }}</td>
                        <td class="hidden md:table-cell">
                            @if ($item->proof_path)
                                <a href="{{ route('admin.transaksi.proof', $item) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-primary">Lihat</a>
                            @else
                                <span class="text-ink-muted">-</span>
                            @endif
                        </td>
                        @unless ($locked)
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.transaksi.edit', $item) }}" class="text-sm font-semibold text-primary">Ubah</a>
                                <form method="POST" action="{{ route('admin.transaksi.destroy', $item) }}" class="inline" data-confirm="Hapus transaksi ini?" data-confirm-text="Bukti transaksi juga akan dihapus." data-confirm-variant="danger" data-confirm-button="Ya, hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ml-3 text-sm font-semibold text-credit">Hapus</button>
                                </form>
                            </td>
                        @endunless
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-ink-muted">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $transactions->links() }}</div>
@endsection
