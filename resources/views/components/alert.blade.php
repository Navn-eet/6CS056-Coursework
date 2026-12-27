@props([
    'type' => 'info',
    'title' => null,
    'role' => null,
])
@php
$styles = [
    'info' => ['classes' => 'border-info-soft bg-info-soft text-info-strong', 'icon' => 'info'],
    'success' => ['classes' => 'border-success-soft bg-success-soft text-success-strong', 'icon' => 'check_circle'],
    'warning' => ['classes' => 'border-warning-soft bg-warning-soft text-warning-strong', 'icon' => 'warning'],
    'danger' => ['classes' => 'border-danger-soft bg-danger-soft text-danger-strong', 'icon' => 'error'],
];

$style = $styles[$type] ?? $styles['info'];
$resolvedRole = $role ?? ($type === 'danger' ? 'alert' : 'status');
$classes = 'flex items-start gap-3 rounded-xl border p-4 text-sm '.$style['classes'];
@endphp

<div role="{{ $resolvedRole }}" {{ $attributes->merge(['class' => $classes]) }}>
    <span class="material-symbols-outlined shrink-0 text-xl leading-none" aria-hidden="true">{{ $style['icon'] }}</span>
    <div class="space-y-1">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>
</div>
