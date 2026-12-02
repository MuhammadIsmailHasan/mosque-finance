<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased">
    <header class="border-b-4 border-brand-yellow bg-primary">
        <div class="mx-auto flex max-w-5xl items-center gap-3 px-4 py-3 md:px-8">
            @include('layouts.brand')
            <a href="{{ route('login') }}" class="ml-auto rounded-md px-3 py-2 text-sm font-semibold text-white hover:bg-white/10">Masuk</a>
        </div>
    </header>
    <main class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
        @yield('content')
    </main>
    @if (config('organization.credit'))
        <footer class="mx-auto max-w-5xl px-4 pb-8 text-center text-xs text-ink-muted md:px-8">
            Developed with <span class="text-credit" role="img" aria-label="love">♥</span> by {{ config('organization.credit') }}
        </footer>
    @endif
</body>
</html>
