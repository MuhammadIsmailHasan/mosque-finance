@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
    <div class="card mx-auto max-w-2xl p-4 md:p-6">
        <h1 class="text-2xl font-bold">Pengaturan</h1>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="mt-6 space-y-6">
            @csrf
            @method('PUT')
            <fieldset class="space-y-4">
                <legend class="text-lg font-semibold">Saldo awal</legend>
                @if ($openingLocked)
                    <p class="rounded-md border border-warning/30 bg-warning/10 px-3 py-2 text-sm text-warning">Periode saldo awal sudah dikunci. Buka kunci periode dulu untuk mengubahnya.</p>
                @endif
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="opening_balance" class="label">Saldo awal (Rp)</label>
                        <input id="opening_balance" name="opening_balance" inputmode="numeric" value="{{ old('opening_balance', $settings['opening_balance']) }}" class="input amount" required data-rupiah @readonly($openingLocked)>
                        <x-field-error name="opening_balance" />
                    </div>
                    <div>
                        <label for="opening_date" class="label">Per tanggal</label>
                        <input id="opening_date" name="opening_date" type="date" value="{{ old('opening_date', $settings['opening_date']) }}" class="input" required @readonly($openingLocked)>
                        <x-field-error name="opening_date" />
                    </div>
                </div>
            </fieldset>
            <fieldset class="space-y-4">
                <legend class="text-lg font-semibold">Pengurus takmir</legend>
                <p class="text-sm text-ink-muted">Ketua Takmir dan Bendahara menandatangani laporan.</p>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="ketua_name" class="label">Nama Ketua Takmir</label>
                        <input id="ketua_name" name="ketua_name" value="{{ old('ketua_name', $settings['ketua_name']) }}" class="input" maxlength="100">
                        <x-field-error name="ketua_name" />
                    </div>
                    <div>
                        <label for="bendahara_name" class="label">Nama Bendahara</label>
                        <input id="bendahara_name" name="bendahara_name" value="{{ old('bendahara_name', $settings['bendahara_name']) }}" class="input" maxlength="100">
                        <x-field-error name="bendahara_name" />
                    </div>
                    <div>
                        <label for="sekretaris_name" class="label">Nama Sekretaris</label>
                        <input id="sekretaris_name" name="sekretaris_name" value="{{ old('sekretaris_name', $settings['sekretaris_name']) }}" class="input" maxlength="100">
                        <x-field-error name="sekretaris_name" />
                    </div>
                    <div>
                        <label for="penasehat_name" class="label">Nama Penasehat</label>
                        <input id="penasehat_name" name="penasehat_name" value="{{ old('penasehat_name', $settings['penasehat_name']) }}" class="input" maxlength="100">
                        <x-field-error name="penasehat_name" />
                    </div>
                </div>
            </fieldset>
            <button class="btn btn-primary">Simpan pengaturan</button>
        </form>
    </div>
@endsection
