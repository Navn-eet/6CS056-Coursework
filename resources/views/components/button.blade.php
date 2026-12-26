@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])
@php
$base = 'inline-flex items-center justify-center gap-2 rounded-full text-sm font-medium transition-colors duration-[120ms] ease-[cubic-bezier(0.2,0,0,1)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent disabled:pointer-events-none disabled:opacity-50';

$variants = [
    'primary' => 'bg-primary px-5 py-2.5 text-on-primary hover:bg-primary/90',
    'accent' => 'bg-accent px-5 py-2.5 text-white dark:text-[#0F0A2E] hover:bg-accent/90',
    'coral' => 'bg-coral px-5 py-2.5 text-[#111318] hover:bg-coral/90',
    'secondary' => 'border border-line bg-surface px-5 py-2.5 text-ink hover:bg-soft',
    'ghost' => 'bg-transparent px-5 py-2.5 text-ink hover:bg-soft',
    'icon' => 'size-10 border border-line bg-surface p-0 text-ink hover:bg-soft',
];

$classes = $base.' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type === 'submit' ? 'submit' : 'button' }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
