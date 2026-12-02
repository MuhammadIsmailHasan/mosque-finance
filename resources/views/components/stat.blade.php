@props(['label', 'value', 'tone' => 'ink', 'sign' => null])
@php
    $toneClass = ['ink' => 'text-ink', 'debit' => 'text-debit', 'credit' => 'text-credit'][$tone] ?? 'text-ink';
@endphp
<div {{ $attributes->class('card p-4') }}>
    <p class="text-[13px] font-semibold text-ink-muted">{{ $label }}</p>
    <p class="amount mt-1 text-[15px] min-[400px]:text-lg md:text-2xl {{ $toneClass }}">{{ $sign }}{{ rupiah($value) }}</p>
</div>
