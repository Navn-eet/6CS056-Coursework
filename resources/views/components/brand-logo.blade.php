{{-- variant: mark (rounded tile), circle (round tile for the portal sidebar), script (public wordmark). --}}
@props(['size' => 'md', 'variant' => 'mark'])

@php
    $sizes = [
        'sm' => ['tile' => 'h-7 w-7 rounded-lg', 'icon' => 'h-4 w-4', 'text' => 'text-base'],
        'md' => ['tile' => 'h-9 w-9 rounded-xl', 'icon' => 'h-5 w-5', 'text' => 'text-lg'],
        'lg' => ['tile' => 'h-12 w-12 rounded-2xl', 'icon' => 'h-7 w-7', 'text' => 'text-2xl'],
    ];
    $config = $sizes[$size] ?? $sizes['md'];
    $tile = $variant === 'circle' ? 'h-9 w-9 rounded-full' : $config['tile'];
@endphp

@if ($variant === 'script')
    <span {{ $attributes->class(['inline-block -skew-x-6 whitespace-nowrap font-script leading-none']) }}>NRN Connect<span class="ml-0.5 inline-block size-1.5 rounded-full bg-current" aria-hidden="true"></span></span>
@else
    <span {{ $attributes->class(['inline-flex items-center gap-2.5 font-display font-bold tracking-tight text-ink']) }}>
        <span class="{{ $tile }} inline-flex shrink-0 items-center justify-center bg-primary text-on-primary shadow-sm">
            <svg class="{{ $config['icon'] }}" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                <path d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-5.5h-6V21H4a1 1 0 0 1-1-1v-8.5Z" fill="currentColor"/>
                <circle cx="18.5" cy="5.5" r="2.5" fill="#5B3DF5"/>
            </svg>
        </span>
        <span data-logo-text class="{{ $config['text'] }} leading-none">NRN Connect</span>
    </span>
@endif
