@props([
    'variant' => 'default',
])
@php
$base = 'rounded-xl border p-6';

$variants = [
    'default' => 'border-line bg-surface text-ink',
    'dark' => 'border-white/10 bg-[#111318] text-white',
    'interactive' => 'border-line bg-surface text-ink transition-colors duration-[120ms] hover:border-accent/40 hover:bg-soft focus-within:border-accent/40',
];

$classes = $base.' '.($variants[$variant] ?? $variants['default']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
