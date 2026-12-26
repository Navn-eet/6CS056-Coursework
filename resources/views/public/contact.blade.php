<x-layouts.public title="Contact">
    <section class="mx-auto grid gap-10 pb-16 lg:grid-cols-2 lg:items-start lg:gap-16">
        <div>
            <h1 class="font-display font-tight text-4xl text-ink sm:text-5xl">Contact us</h1>
            <p class="mt-4 text-muted">Send us an enquiry about onboarding, billing, a technical problem or anything else. Each enquiry is saved as a support ticket and you receive a reference code to quote in follow-up messages.</p>

            @if (filled($supportEmail) || filled($supportPhone))
                <dl class="mt-8 space-y-4 rounded-xl border border-line bg-surface p-6 text-sm">
                    @if (filled($supportEmail))
                        <div>
                            <dt class="font-medium text-ink">Email</dt>
                            <dd><a href="mailto:{{ $supportEmail }}" class="text-muted underline underline-offset-4 hover:text-ink">{{ $supportEmail }}</a></dd>
                        </div>
                    @endif
                    @if (filled($supportPhone))
                        <div>
                            <dt class="font-medium text-ink">Phone</dt>
                            <dd><a href="tel:{{ $supportPhone }}" class="text-muted underline underline-offset-4 hover:text-ink">{{ $supportPhone }}</a></dd>
                        </div>
                    @endif
                </dl>
            @endif
        </div>

        <h2 class="sr-only">Send an enquiry</h2>
        @include('public.partials.contact-form')
    </section>
</x-layouts.public>
