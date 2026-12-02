<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 font-sans text-ink antialiased">
    <main class="card w-full max-w-sm p-6">
        <div class="flex flex-col items-center text-center">
            <img src="{{ asset('images/logo-96.png') }}" alt="Logo {{ config('organization.name') }}" width="72" height="72" class="size-18">
            <h1 class="mt-3 text-2xl font-bold">Masuk Admin</h1>
            <p class="text-sm text-ink-muted">Keuangan {{ config('organization.name') }}</p>
        </div>
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required autofocus autocomplete="username">
                <x-field-error name="email" />
            </div>
            <div>
                <label for="password" class="label">Password</label>
                <input id="password" name="password" type="password" class="input" required autocomplete="current-password">
            </div>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
        <a href="{{ route('home') }}" class="mt-4 block text-center text-sm font-semibold text-primary">Kembali ke laporan publik</a>
    </main>
</body>
</html>
