<x-layouts.public :title="$title">
    <section class="mx-auto max-w-3xl space-y-10 px-4 pb-12 sm:space-y-12 sm:px-6 sm:pb-16">
        <nav aria-label="Legal pages" class="flex flex-wrap gap-2" data-legal-tabs>
            @foreach ($pages as $slug => $label)
                <a
                    href="{{ route('public.legal', $slug) }}"
                    data-legal-slug="{{ $slug }}"
                    @if ($slug === $page) aria-current="page" @endif
                    class="inline-flex items-center justify-center gap-2 rounded-full border border-line bg-surface px-5 py-2.5 text-sm font-medium text-ink transition-colors duration-[120ms] hover:bg-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent aria-[current=page]:border-transparent aria-[current=page]:bg-primary aria-[current=page]:text-on-primary aria-[current=page]:hover:bg-primary/90"
                >{{ $label }}</a>
            @endforeach
        </nav>

        <div>
            <h1 class="font-tight text-4xl text-ink sm:text-5xl" data-legal-title>{{ $title }}</h1>
            <p class="mt-4 text-sm leading-7 text-muted" data-legal-summary>{{ $summary }}</p>
        </div>

        <div class="space-y-10 text-sm leading-7 text-muted sm:space-y-12" data-legal-sections>
            @foreach ($sections as $section)
                <div>
                    <h2 class="font-tight text-lg font-semibold text-ink">{{ $section['heading'] }}</h2>
                    <p class="mt-2">{{ $section['body'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.public>
