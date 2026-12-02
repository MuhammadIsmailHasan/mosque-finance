@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary">+ Transaksi</a>
    </div>

    <div class="card mt-4 border-primary/40 bg-primary-soft p-4 md:p-6">
        <p class="text-[13px] font-semibold text-ink-muted">Saldo kas saat ini</p>
        <p class="amount mt-1 text-[28px] leading-9 font-semibold">{{ rupiah($balance) }}</p>
    </div>

    <h2 class="mt-6 text-lg font-semibold">{{ bulan_label($summary['month']) }}</h2>
    <div class="mt-3 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
        <x-stat label="Saldo awal bulan" :value="$summary['opening']" />
        <x-stat label="Pemasukan" :value="$summary['income']" tone="debit" sign="+" />
        <x-stat label="Pengeluaran" :value="$summary['expense']" tone="credit" sign="−" />
        <x-stat label="Saldo akhir bulan" :value="$summary['closing']" />
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-5">
        <section class="card p-4 md:p-6 lg:col-span-3">
            <h2 class="text-lg font-semibold">Tren 6 bulan</h2>
            <div class="relative mt-4 h-64">
                <canvas data-chart='@json($summary['trend'])' role="img" aria-label="Grafik pemasukan dan pengeluaran per bulan"></canvas>
            </div>
        </section>
        <section class="card p-4 md:p-6 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold">Transaksi terakhir</h2>
                <a href="{{ route('admin.transaksi.index') }}" class="text-sm font-semibold text-primary">Semua</a>
            </div>
            <ul class="mt-3 divide-y divide-border">
                @forelse ($recent as $item)
                    <li class="flex items-start justify-between gap-3 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate text-[15px]">{{ $item->description }}</p>
                            <p class="text-xs text-ink-muted">{{ tanggal($item->date) }} · {{ $item->category->name }}</p>
                        </div>
                        <span @class(['amount text-[15px]', 'text-debit' => $item->isIncome(), 'text-credit' => ! $item->isIncome()])>{{ $item->isIncome() ? '+' : '−' }}{{ rupiah($item->amount) }}</span>
                    </li>
                @empty
                    <li class="py-2.5 text-sm text-ink-muted">Belum ada transaksi.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
