@php
    $menu = [
        'admin.dashboard' => ['Dashboard', 'admin.dashboard'],
        'admin.transaksi.index' => ['Transaksi', 'admin.transaksi.*'],
        'admin.kategori.index' => ['Kategori', 'admin.kategori.*'],
        'admin.laporan.index' => ['Laporan', 'admin.laporan.*'],
        'admin.periode.index' => ['Kunci Periode', 'admin.periode.*'],
        'admin.audit.index' => ['Log Aktivitas', 'admin.audit.*'],
        'admin.pengaturan.edit' => ['Pengaturan', 'admin.pengaturan.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased">
    <header class="border-b-4 border-brand-yellow bg-primary">
        <div class="mx-auto flex max-w-6xl items-center gap-3 px-4 py-3 md:px-8">
            @include('layouts.brand')
            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                @csrf
                <button class="rounded-md px-3 py-2 text-sm font-semibold text-white hover:bg-white/10">Keluar</button>
            </form>
        </div>
    </header>
    @unless (request()->routeIs('password.*'))
        <nav class="border-b border-border bg-surface-raised" aria-label="Menu admin">
            <div class="mx-auto flex max-w-6xl gap-1 overflow-x-auto px-2 md:px-6">
                @foreach ($menu as $route => [$label, $pattern])
                    <a href="{{ route($route) }}" @class([
                        'shrink-0 border-b-2 px-3 py-3 text-sm font-semibold',
                        'border-primary text-primary' => request()->routeIs($pattern),
                        'border-transparent text-ink-muted hover:text-ink' => ! request()->routeIs($pattern),
                    ])>{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    @endunless
    <main class="mx-auto max-w-6xl px-4 py-6 md:px-8">
        @foreach (['success' => 'success', 'warning' => 'warning', 'error' => 'error'] as $key => $icon)
            @if (session($key))
                <div hidden data-flash="{{ json_encode(['type' => $icon, 'message' => session($key)]) }}"></div>
                <noscript><p class="mb-4 rounded-md border border-border bg-surface-raised px-4 py-3 text-sm font-semibold">{{ session($key) }}</p></noscript>
            @endif
        @endforeach
        @if ($errors->any() && ! session('error'))
            <div hidden data-flash="{{ json_encode(['type' => 'error', 'message' => 'Periksa kembali isian yang ditandai.']) }}"></div>
        @endif
        @yield('content')
    </main>
</body>
</html>
