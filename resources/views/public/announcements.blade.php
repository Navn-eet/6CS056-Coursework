<x-layouts.public title="Announcements">
    <section class="mx-auto max-w-3xl px-4 pb-16 sm:px-6">
        <h1 class="font-display font-tight text-4xl text-ink sm:text-5xl">Announcements</h1>
        <p class="mt-4 text-muted">Service status, maintenance windows, new features and policy updates from NRN Connect.</p>

        <ul class="mt-10 divide-y divide-line">
            @forelse ($announcements as $announcement)
                <li class="py-6">
                    <article>
                        <div class="flex flex-wrap items-center gap-3">
                            @php
                                $badgeVariant = match ($announcement->type) {
                                    'service_status' => 'info',
                                    'maintenance' => 'warning',
                                    'feature' => 'accent',
                                    'policy' => 'success',
                                    default => 'neutral',
                                };
                            @endphp
                            <x-badge :variant="$badgeVariant">{{ ucwords(str_replace('_', ' ', $announcement->type)) }}</x-badge>
                            @if ($announcement->published_at)
                                <time class="text-xs text-muted tabular-nums" datetime="{{ $announcement->published_at->format('Y-m-d') }}">{{ $announcement->published_at->format('j M Y') }}</time>
                            @endif
                        </div>
                        <h2 class="mt-3 font-tight text-xl font-semibold text-ink">{{ $announcement->title }}</h2>
                        <p class="mt-2 text-sm leading-7 text-muted">{{ $announcement->body }}</p>
                    </article>
                </li>
            @empty
                <li class="rounded-xl border border-line bg-soft p-6 text-sm text-muted">No announcements have been published yet.</li>
            @endforelse
        </ul>

        <div class="mt-10">
            {{ $announcements->links() }}
        </div>
    </section>
</x-layouts.public>
