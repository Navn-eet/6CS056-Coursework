<x-layouts.public title="Contact">
    <section class="grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-16">
        <div>
            <h1 class="font-display font-tight text-4xl text-ink sm:text-5xl">Contact us</h1>
            <p class="mt-4 text-muted">Send us an enquiry about onboarding, billing, a technical problem or anything else. Each enquiry is saved as a support ticket and you receive a reference code to quote in follow-up messages.</p>

            @if (filled($supportEmail) || filled($supportPhone))
                <div class="mt-8 w-fit max-w-full space-y-2 rounded-xl border border-line bg-surface p-4 text-sm">
                    @if (filled($supportEmail))
                        <a href="mailto:{{ $supportEmail }}" class="flex items-center gap-4 rounded-lg p-2 text-ink no-underline transition-colors hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-muted">Email</span>
                                <span class="block break-all font-medium">{{ $supportEmail }}</span>
                            </span>
                        </a>
                    @endif
                    @if (filled($supportPhone))
                        <a href="tel:{{ $supportPhone }}" class="flex items-center gap-4 rounded-lg p-2 text-ink no-underline transition-colors hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                                <span class="material-symbols-outlined" aria-hidden="true">call</span>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-muted">Phone</span>
                                <span class="block break-all font-medium">{{ $supportPhone }}</span>
                            </span>
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <h2 class="sr-only">Send an enquiry</h2>
        @include('public.partials.contact-form')
    </section>
</x-layouts.public>
