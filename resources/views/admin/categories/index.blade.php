@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <h1 class="text-2xl font-bold">Kategori</h1>
    <p class="mt-1 text-sm text-ink-muted">Diurutkan dari yang paling sering dipakai.</p>

    <form method="POST" action="{{ route('admin.kategori.store') }}" class="card mt-4 grid gap-3 p-4 md:grid-cols-[1fr_220px_auto] md:items-end">
        @csrf
        <div>
            <label for="name" class="label">Nama kategori baru</label>
            <input id="name" name="name" value="{{ old('name') }}" class="input" maxlength="100" required>
            <x-field-error name="name" />
        </div>
        <div>
            <label for="type" class="label">Jenis</label>
            <select id="type" name="type" class="input" data-searchable>
                @foreach (\App\Models\Transaction::TYPES as $value => $label)
                    <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Tambah</button>
    </form>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @foreach ($groups as $type => $categories)
            <section class="card p-4 md:p-6">
                <h2 class="text-lg font-semibold">{{ \App\Models\Transaction::TYPES[$type] }}</h2>
                <ul class="mt-3 divide-y divide-border">
                    @forelse ($categories as $category)
                        <li class="flex items-center gap-3 py-2.5">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[15px] font-semibold">{{ $category->name }}</p>
                                <p class="text-xs text-ink-muted">{{ $category->transactions_count }} transaksi</p>
                            </div>
                            <button type="button" class="btn btn-secondary" data-edit-category="{{ json_encode(['url' => route('admin.kategori.update', $category), 'name' => $category->name, 'type' => $category->type, 'used' => $category->transactions_count > 0]) }}">Ubah</button>
                            <form method="POST" action="{{ route('admin.kategori.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?" data-confirm-text="Kategori yang dihapus tidak bisa dikembalikan." data-confirm-variant="danger" data-confirm-button="Ya, hapus">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" @disabled($category->transactions_count > 0) title="{{ $category->transactions_count > 0 ? 'Kategori sudah dipakai transaksi' : 'Hapus' }}">Hapus</button>
                            </form>
                        </li>
                    @empty
                        <li class="py-2.5 text-sm text-ink-muted">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>

    <form id="category-edit-form" method="POST" hidden>
        @csrf
        @method('PUT')
        <input type="hidden" name="name">
        <input type="hidden" name="type">
    </form>
@endsection
