<x-layouts.public title="Page not found | NRN Connect" description="The page you asked for could not be found.">
    <section>
        <x-badge variant="neutral">Error 404</x-badge>
        <h1 class="mt-6 max-w-3xl font-display text-4xl font-bold leading-tight tracking-tight text-ink sm:text-5xl">
            Page not found
        </h1>
        <p class="mt-6 max-w-2xl text-base leading-relaxed text-muted sm:text-lg">
            The page you asked for could not be found.
        </p>
        <a href="{{ route('home') }}" class="mt-8 inline-flex items-center rounded-full bg-primary px-6 py-3 text-sm font-semibold text-on-primary hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
            Back to the home page
        </a>
    </section>
</x-layouts.public>
