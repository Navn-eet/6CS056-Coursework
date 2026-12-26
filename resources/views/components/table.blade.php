<div class="overflow-x-auto rounded-xl border border-line bg-surface">
    <table {{ $attributes->merge(['class' => 'min-w-full text-left text-sm text-ink']) }}>
        @isset($head)
            <thead class="bg-soft text-xs font-medium text-muted">
                {{ $head }}
            </thead>
        @endisset
        <tbody class="divide-y divide-line">
            {{ $slot }}
        </tbody>
    </table>
</div>
