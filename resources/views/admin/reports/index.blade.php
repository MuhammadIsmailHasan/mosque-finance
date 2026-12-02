@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
    <h1 class="text-2xl font-bold">Laporan</h1>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="card mt-4 grid gap-3 p-4 md:grid-cols-5 md:items-end">
        <div>
            <label for="dari" class="label">Dari tanggal</label>
            <input id="dari" name="dari" type="date" value="{{ $filters['dari'] }}" class="input" required>
            <x-field-error name="dari" />
        </div>
        <div>
            <label for="sampai" class="label">Sampai tanggal</label>
            <input id="sampai" name="sampai" type="date" value="{{ $filters['sampai'] }}" class="input" required>
            <x-field-error name="sampai" />
        </div>
        <div>
            <label for="jenis" class="label">Jenis</label>
            <select id="jenis" name="jenis" class="input" data-searchable>
                <option value="">Pemasukan & pengeluaran</option>
                <option value="income" @selected($filters['jenis'] === 'income')>Pemasukan saja</option>
                <option value="expense" @selected($filters['jenis'] === 'expense')>Pengeluaran saja</option>
            </select>
        </div>
        <div>
            <label for="tanggal_laporan" class="label">Tanggal laporan</label>
            <input id="tanggal_laporan" name="tanggal_laporan" type="date" value="{{ $filters['tanggal_laporan'] }}" class="input">
        </div>
        <button class="btn btn-primary">Tampilkan</button>
    </form>

    @if ($report)
        @php($query = array_filter($filters))
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-ink-muted">{{ tanggal($report['from'], 'j F Y') }} – {{ tanggal($report['to'], 'j F Y') }} · {{ count($report['rows']) }} transaksi</p>
            <div class="flex gap-2">
                <a href="{{ route('admin.laporan.pdf', $query) }}" target="_blank" rel="noopener" class="btn btn-primary">PDF</a>
                <a href="{{ route('admin.laporan.excel', $query) }}" class="btn btn-secondary">Excel</a>
            </div>
        </div>

        <div class="card mt-3 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th class="hidden md:table-cell">Kategori</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Kredit</th>
                        <th class="text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-surface">
                        <td colspan="5" class="font-semibold">Saldo awal</td>
                        <td class="amount text-right">{{ rupiah($report['opening']) }}</td>
                    </tr>
                    @forelse ($report['rows'] as $row)
                        <tr>
                            <td class="whitespace-nowrap">{{ tanggal($row['date']) }}</td>
                            <td>{{ $row['description'] }}@if ($row['donor'])<span class="block text-xs text-ink-muted">Donatur: {{ $row['donor'] }}</span>@endif</td>
                            <td class="hidden md:table-cell">{{ $row['category'] }}</td>
                            <td class="amount text-right text-debit">{{ $row['debit'] ? rupiah($row['debit']) : '' }}</td>
                            <td class="amount text-right text-credit">{{ $row['credit'] ? rupiah($row['credit']) : '' }}</td>
                            <td class="amount text-right">{{ rupiah($row['balance']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-ink-muted">Tidak ada transaksi pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-surface font-semibold">
                        <td colspan="3">Jumlah</td>
                        <td class="amount text-right text-debit">{{ rupiah($report['debit']) }}</td>
                        <td class="amount text-right text-credit">{{ rupiah($report['credit']) }}</td>
                        <td class="amount text-right">{{ rupiah($report['closing']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
@endsection
