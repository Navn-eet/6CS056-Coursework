@props([
    'label',
])
<div
    role="group"
    aria-label="{{ $label }}"
    {{ $attributes->merge(['class' => 'inline-flex max-w-full flex-wrap items-center gap-1 rounded-full border border-line bg-soft p-1']) }}
>
    {{ $slot }}
</div>
