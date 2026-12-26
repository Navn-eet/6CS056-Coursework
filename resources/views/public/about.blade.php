<x-layouts.public title="About | NRN Connect">
    <section>
        <x-badge variant="neutral">About NRN Connect</x-badge>
        <h1 class="mt-6 max-w-3xl font-display text-4xl font-bold leading-tight tracking-tight text-ink sm:text-5xl">
            Looking after your Nepal property from wherever you live.
        </h1>
        <p class="mt-6 max-w-2xl text-base leading-relaxed text-muted sm:text-lg">
            NRN Connect is a property management platform built for Nepali non-resident owners. It gives you one place to see your properties, tenants, rent, maintenance and documents, and lets you delegate day-to-day work to people you trust in Nepal.
        </p>
    </section>

    <section>
        <div class="grid gap-10 lg:grid-cols-[1fr_1.4fr] lg:gap-16">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">The challenge of remote ownership</h2>
                <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">
                    Many owners who live abroad rely on family members, friends or a local agent to run their property. That arrangement often works, but it is hard to see what is happening from a distance.
                </p>
            </div>
            <ul class="grid gap-4 sm:grid-cols-2">
                <li class="rounded-xl border border-line bg-surface p-6">
                    <h3 class="font-display text-base font-semibold text-ink">Time zones and distance</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Problems at home are discovered late, after a phone call or a message has already gone back and forth.</p>
                </li>
                <li class="rounded-xl border border-line bg-surface p-6">
                    <h3 class="font-display text-base font-semibold text-ink">Rent you cannot easily verify</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Payments are often confirmed only by a verbal report, which makes it hard to match rent received with rent due.</p>
                </li>
                <li class="rounded-xl border border-line bg-surface p-6">
                    <h3 class="font-display text-base font-semibold text-ink">Scattered records</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Agreements, receipts and inspection notes live in folders, chat threads and paper files that are hard to find when they are needed.</p>
                </li>
                <li class="rounded-xl border border-line bg-surface p-6">
                    <h3 class="font-display text-base font-semibold text-ink">Dependence on one person</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">When a single manager holds all the knowledge, the owner has little visibility and little leverage if circumstances change.</p>
                </li>
            </ul>
        </div>
    </section>

    <section>
        <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="rounded-xl border border-line bg-surface p-6">
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Our mission</h2>
                <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">
                    To give non-resident Nepali owners clear, current and trustworthy control over the property they own at home, so that distance is never a reason for missed rent, delayed repairs or lost paperwork.
                </p>
            </div>
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Our objectives</h2>
                <ul class="mt-6 flex flex-col gap-5 text-sm leading-relaxed text-muted sm:text-base">
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="font-mono text-[#b33c0b] dark:text-coral">01</span>
                        <span>Keep every property, unit, tenant and agreement in one organised record.</span>
                    </li>
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="font-mono text-[#b33c0b] dark:text-coral">02</span>
                        <span>Make rent and payment status visible, with a clear trail for each payment.</span>
                    </li>
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="font-mono text-[#b33c0b] dark:text-coral">03</span>
                        <span>Let owners and the managers they appoint work from the same up-to-date information.</span>
                    </li>
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="font-mono text-[#b33c0b] dark:text-coral">04</span>
                        <span>Keep documents, inspections and maintenance history easy to find when they matter.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    @if (filled($supportEmail) || filled($supportPhone))
        <section>
            <div class="rounded-xl border border-line bg-surface p-6">
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Talk to our support team</h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted sm:text-base">
                    Reach us directly with questions about the platform or your account.
                </p>
                <div class="mt-8 grid gap-6 sm:grid-cols-2">
                    @if (filled($supportEmail))
                        <a href="mailto:{{ $supportEmail }}" class="flex items-center gap-4 rounded-lg p-2 text-ink no-underline transition-colors hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm text-muted">Email</span>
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
                                <span class="block text-sm text-muted">Phone</span>
                                <span class="block break-all font-medium">{{ $supportPhone }}</span>
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
