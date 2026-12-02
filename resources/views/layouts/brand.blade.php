<a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
    <img src="{{ asset('images/logo-96.png') }}" alt="Logo {{ config('organization.name') }}" width="44" height="44" class="size-11 shrink-0">
    <span class="min-w-0">
        <span class="block truncate text-base font-bold leading-tight text-white md:text-lg">{{ config('organization.name') }}</span>
        @if (config('organization.parent'))
            <span class="block truncate text-xs text-white/90">{{ config('organization.parent') }}</span>
        @endif
    </span>
</a>
