@props([
    'name',
    'id' => null,
    'label' => null,
    'options' => [],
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
$selected = (string) old($name, $value);
$classes = 'block w-full rounded-md border border-line bg-surface px-3 py-2.5 text-sm text-ink transition-colors duration-[120ms] focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-accent disabled:cursor-not-allowed disabled:opacity-60 aria-[invalid=true]:border-danger';
@endphp

@if ($label)
    <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</label>
@endif
<select
    id="{{ $inputId }}"
    name="{{ $name }}"
    @disabled($disabled)
    @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
    @if ($errorMessage) aria-invalid="true" @else aria-invalid="false" @endif
    {{ $attributes->except(['aria-describedby', 'aria-invalid'])->merge(['class' => $classes]) }}
>
    @foreach ($options as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected((string) $optionValue === $selected)>{{ $optionLabel }}</option>
    @endforeach
</select>
@if ($errorMessage)
    <p id="{{ $errorId }}" class="mt-1.5 text-xs text-danger">{{ $errorMessage }}</p>
@endif
