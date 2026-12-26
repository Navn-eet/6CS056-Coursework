@props([
    'variant' => 'neutral',
    'dot' => false,
])
@php
$base = 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium tabular-nums';

$variants = [
    'neutral' => 'bg-soft text-muted',
    'info' => 'bg-info-soft text-info-strong',
    'success' => 'bg-success-soft text-success-strong',
    'warning' => 'bg-warning-soft text-warning-strong',
    'danger' => 'bg-danger-soft text-danger-strong',
    'accent' => 'bg-accent/10 text-accent',
];

$classes = $base.' '.($variants[$variant] ?? $variants['neutral']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($dot)
        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
