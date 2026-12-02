@extends('layouts.admin')

@section('title', 'Ganti Password')

@section('content')
    <div class="card mx-auto max-w-md p-4 md:p-6">
        <h1 class="text-2xl font-bold">Ganti Password</h1>
        <p class="mt-1 text-sm text-ink-muted">Minimal 8 karakter, berisi huruf dan angka.</p>
        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="label">Password lama</label>
                <input id="current_password" name="current_password" type="password" class="input" required autocomplete="current-password">
                <x-field-error name="current_password" />
            </div>
            <div>
                <label for="password" class="label">Password baru</label>
                <input id="password" name="password" type="password" class="input" required autocomplete="new-password">
                <x-field-error name="password" />
            </div>
            <div>
                <label for="password_confirmation" class="label">Ulangi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input" required autocomplete="new-password">
            </div>
            <button class="btn btn-primary w-full">Simpan password</button>
        </form>
    </div>
@endsection
