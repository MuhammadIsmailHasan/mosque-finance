@php($type = old('type', $transaction->type))
<div class="grid gap-4 md:grid-cols-2">
    <fieldset class="md:col-span-2">
        <legend class="label">Jenis</legend>
        <div class="grid grid-cols-2 gap-2">
            @foreach (\App\Models\Transaction::TYPES as $value => $label)
                <label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-md border border-border px-3 has-checked:border-primary has-checked:bg-primary-soft">
                    <input type="radio" name="type" value="{{ $value }}" @checked($type === $value) class="accent-primary">
                    <span class="text-sm font-semibold">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <x-field-error name="type" />
    </fieldset>

    <div>
        <label for="date" class="label">Tanggal</label>
        <input id="date" name="date" type="date" value="{{ old('date', $transaction->date?->format('Y-m-d')) }}" max="{{ today()->toDateString() }}" class="input" required>
        <x-field-error name="date" />
    </div>

    <div>
        <label for="category_id" class="label">Kategori</label>
        <select id="category_id" name="category_id" class="input" data-searchable required data-category-select>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" data-type="{{ $category->type }}" @selected((int) old('category_id', $transaction->category_id) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <x-field-error name="category_id" />
    </div>

    <div>
        <label for="amount" class="label">Nominal (Rp)</label>
        <input id="amount" name="amount" inputmode="numeric" autocomplete="off" value="{{ old('amount', $transaction->amount) }}" class="input amount" required data-rupiah>
        <x-field-error name="amount" />
    </div>

    <div>
        <label for="donor_name" class="label">Nama donatur <span class="font-normal text-ink-muted">(opsional)</span></label>
        <input id="donor_name" name="donor_name" value="{{ old('donor_name', $transaction->donor_name) }}" class="input" maxlength="150">
        <x-field-error name="donor_name" />
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Keterangan</label>
        <input id="description" name="description" value="{{ old('description', $transaction->description) }}" class="input" maxlength="255" required>
        <x-field-error name="description" />
    </div>

    <div class="md:col-span-2">
        <label for="proof" class="label">Bukti <span class="font-normal text-ink-muted">(opsional · JPG, PNG, WebP, PDF · maks. 2 MB)</span></label>
        <input id="proof" name="proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="input py-2">
        <x-field-error name="proof" />
        @if ($transaction->proof_path)
            <div class="mt-2 flex items-center gap-4 text-sm">
                <a href="{{ route('admin.transaksi.proof', $transaction) }}" target="_blank" rel="noopener" class="font-semibold text-primary">Lihat bukti saat ini</a>
                <label class="flex items-center gap-2"><input type="checkbox" name="remove_proof" value="1" class="accent-primary"> Hapus bukti</label>
            </div>
        @endif
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">Batal</a>
</div>
