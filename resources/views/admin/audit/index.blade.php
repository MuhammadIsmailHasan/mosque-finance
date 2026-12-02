@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
    <h1 class="text-2xl font-bold">Log Aktivitas</h1>
    <p class="mt-1 text-sm text-ink-muted">Semua aksi admin tercatat otomatis dan tidak bisa diubah.</p>

    <form method="GET" class="card mt-4 grid gap-3 p-4 md:grid-cols-4 md:items-end">
        <div>
            <label for="aksi" class="label">Aksi</label>
            <select id="aksi" name="aksi" class="input" data-searchable>
                <option value="">Semua aksi</option>
                @foreach (\App\Models\AuditLog::ACTIONS as $value => $label)
                    <option value="{{ $value }}" @selected($filters['aksi'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="dari" class="label">Dari tanggal</label>
            <input id="dari" name="dari" type="date" value="{{ $filters['dari'] }}" class="input">
        </div>
        <div>
            <label for="sampai" class="label">Sampai tanggal</label>
            <input id="sampai" name="sampai" type="date" value="{{ $filters['sampai'] }}" class="input">
        </div>
        <button class="btn btn-secondary">Terapkan</button>
    </form>

    <div class="card mt-4 divide-y divide-border">
        @forelse ($logs as $log)
            <details class="group p-4">
                <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-2">
                    <span>
                        <span class="font-semibold">{{ $log->label() }}</span>
                        @if ($log->auditable_id)
                            <span class="text-ink-muted">#{{ $log->auditable_id }}</span>
                        @endif
                        <span class="block text-xs text-ink-muted">{{ $log->user?->name ?? 'Tamu' }} · {{ $log->ip }}</span>
                    </span>
                    <span class="text-xs text-ink-muted">{{ tanggal($log->created_at, 'j M Y H:i:s') }}</span>
                </summary>
                @if ($log->old_values || $log->new_values)
                    <div class="mt-3 grid gap-3 md:grid-cols-2">
                        @foreach (['Sebelum' => $log->old_values, 'Sesudah' => $log->new_values] as $heading => $values)
                            @if ($values)
                                <div>
                                    <p class="text-[13px] font-semibold text-ink-muted">{{ $heading }}</p>
                                    <dl class="mt-1 rounded-sm bg-surface p-3 font-mono text-xs">
                                        @foreach ($values as $key => $value)
                                            <div class="flex gap-2">
                                                <dt class="shrink-0 text-ink-muted">{{ $key }}:</dt>
                                                <dd class="break-all">{{ is_array($value) ? json_encode($value) : $value }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </details>
        @empty
            <p class="p-8 text-center text-ink-muted">Belum ada aktivitas.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
