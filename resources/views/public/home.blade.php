@extends('layouts.public')

@section('title', 'Laporan Kas '.bulan_label($summary['month']))

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-2xl font-bold md:text-[32px] md:leading-10">Laporan Kas {{ bulan_label($summary['month']) }}</h1>
            <p class="mt-1 text-sm text-ink-muted">Ringkasan pemasukan dan pengeluaran kas umum musholla.</p>
        </div>
        <form method="GET" action="{{ route('home') }}" class="w-full md:w-60">
            <label for="bulan" class="label">Periode laporan</label>
            <select id="bulan" name="bulan" class="input" data-searchable data-autosubmit>
                @foreach ($months as $value => $label)
                    <option value="{{ $value }}" @selected($value === $summary['month'])>{{ $label }}</option>
                @endforeach
            </select>
            <noscript><button class="btn btn-secondary mt-2 w-full">Tampilkan</button></noscript>
        </form>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
        <x-stat label="Saldo awal bulan" :value="$summary['opening']" />
        <x-stat label="Pemasukan (debit)" :value="$summary['income']" tone="debit" sign="+" />
        <x-stat label="Pengeluaran (kredit)" :value="$summary['expense']" tone="credit" sign="−" />
        <x-stat label="Saldo akhir" :value="$summary['closing']" class="border-primary/40 bg-primary-soft" />
    </div>

    <section class="card mt-6 p-4 md:p-6">
        <h2 class="text-lg font-semibold">Tren 6 bulan terakhir</h2>
        <div class="relative mt-4 h-64">
            <canvas data-chart='@json($summary['trend'])' role="img" aria-label="Grafik pemasukan dan pengeluaran per bulan"></canvas>
        </div>
    </section>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @foreach (['income' => ['Pemasukan per kategori', 'text-debit', '+'], 'expense' => ['Pengeluaran per kategori', 'text-credit', '−']] as $type => [$heading, $tone, $sign])
            @php($items = array_filter($summary['by_category'], fn ($row) => $row['type'] === $type))
            <section class="card p-4 md:p-6">
                <h2 class="text-lg font-semibold">{{ $heading }}</h2>
                @if ($items)
                    <ul class="mt-3 divide-y divide-border">
                        @foreach ($items as $item)
                            <li class="flex items-center justify-between gap-3 py-2.5 text-[15px]">
                                <span>{{ $item['name'] }}</span>
                                <span class="amount {{ $tone }}">{{ $sign }}{{ rupiah($item['total']) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-ink-muted">Belum ada transaksi bulan ini.</p>
                @endif
            </section>
        @endforeach
    </div>

    <section class="card mt-6 flex flex-col gap-3 p-4 md:flex-row md:items-center md:justify-between md:p-6">
        <div>
            <h2 class="text-lg font-semibold">Laporan lengkap</h2>
            <p class="text-sm text-ink-muted">Rincian setiap transaksi beserta debit, kredit, dan saldo.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('public.pdf', ['bulan' => $summary['month']]) }}" class="btn btn-primary flex-1 md:flex-none" target="_blank" rel="noopener">Cetak PDF</a>
            <a href="{{ route('public.excel', ['bulan' => $summary['month']]) }}" class="btn btn-secondary flex-1 md:flex-none">Unduh Excel</a>
        </div>
    </section>
@endsection
