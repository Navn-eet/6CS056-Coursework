@props([
    'id',
    'title',
])
<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->merge(['class' => 'm-auto w-full max-w-lg rounded-xl border border-line bg-surface p-0 text-ink shadow-lg backdrop:bg-ink/40']) }}
>
    <div class="flex items-start justify-between gap-4 border-b border-line p-6">
        <h2 id="{{ $id }}-title" class="font-display text-xl font-semibold tracking-tight">{{ $title }}</h2>
        <button
            type="button"
            data-modal-close
            aria-label="Close dialog"
            class="inline-flex size-9 shrink-0 items-center justify-center rounded-full text-muted transition-colors duration-[120ms] hover:bg-soft hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
        >
            <span class="material-symbols-outlined text-xl leading-none" aria-hidden="true">close</span>
        </button>
    </div>
    <div class="p-6">
        {{ $slot }}
    </div>
</dialog>
