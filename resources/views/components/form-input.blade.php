@props([
    'name',
    'id' => null,
    'label' => null,
    'type' => 'text',
    'value' => null,
    'error' => null,
    'disabled' => false,
])
@php
$inputId = $id ?? $name;
$errorMessage = $error ?? (isset($errors) ? $errors->first($name) : null);
$errorId = $inputId.'-error';
$describedBy = trim(implode(' ', array_filter([
    $attributes->get('aria-describedby'),
    $errorMessage ? $errorId : null,
])));
// Passwords never repopulate from old() or a default value.
$currentValue = $type === 'password' ? null : old($name, $value);
$classes = 'block w-full rounded-md border border-line bg-surface px-3 py-2.5 text-sm text-ink placeholder:text-muted transition-colors duration-[120ms] focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-accent disabled:cursor-not-allowed disabled:opacity-60 aria-[invalid=true]:border-danger';
@endphp

@if ($label)
    <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</label>
@endif
<input
    type="{{ $type }}"
    id="{{ $inputId }}"
    name="{{ $name }}"
    @if ($currentValue !== null) value="{{ $currentValue }}" @endif
    @disabled($disabled)
    @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
    @if ($errorMessage) aria-invalid="true" @else aria-invalid="false" @endif
    {{ $attributes->except(['aria-describedby', 'aria-invalid'])->merge(['class' => $classes]) }}
>
@if ($errorMessage)
    <p id="{{ $errorId }}" class="mt-1.5 text-xs text-danger">{{ $errorMessage }}</p>
@endif
