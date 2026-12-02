@extends('layouts.admin')

@section('title', 'Kunci Periode')

@section('content')
    <h1 class="text-2xl font-bold">Kunci Periode</h1>
    <p class="mt-1 text-sm text-ink-muted">Transaksi pada periode terkunci tidak bisa ditambah, diubah, atau dihapus. Koreksi dicatat sebagai transaksi baru di periode terbuka.</p>

    <div class="card mt-4 divide-y divide-border">
        @foreach ($months as $period => $label)
            @php($lock = $locked->get($period))
            <div class="flex flex-wrap items-center justify-between gap-3 p-4">
                <div>
                    <p class="font-semibold">{{ $label }}</p>
                    @if ($lock)
                        <p class="text-xs text-ink-muted">Dikunci {{ tanggal($lock->locked_at, 'j M Y H:i') }}{{ $lock->locker ? ' oleh '.$lock->locker->name : '' }}</p>
                    @else
                        <p class="text-xs text-ink-muted">Terbuka</p>
                    @endif
                </div>
                @if ($lock)
                    <form method="POST" action="{{ route('admin.periode.unlock', $period) }}" data-confirm="Buka kunci {{ $label }}?" data-confirm-text="Transaksi bulan ini akan bisa diubah kembali." data-confirm-button="Ya, buka kunci">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-secondary">Buka kunci</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.periode.lock', $period) }}" data-confirm="Kunci periode {{ $label }}?" data-confirm-text="Transaksi bulan ini tidak bisa ditambah, diubah, atau dihapus." data-confirm-button="Ya, kunci">
                        @csrf
                        <button class="btn btn-primary">Kunci</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endsection
