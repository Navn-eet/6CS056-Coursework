<x-layouts.public title="NRN Connect · Remote property management">
    <div class="mx-auto w-full max-w-6xl px-4 pb-16">

    {{-- Hero --}}
    <section id="top" aria-labelledby="hero-heading" class="grid items-center gap-12 py-12 lg:grid-cols-2 lg:py-20">
        <div class="flex flex-col gap-6">
            <x-badge variant="accent" :dot="true" class="self-start">6CS056 Advanced Full Stack Development</x-badge>

            <h1 id="hero-heading" class="font-display text-4xl font-extrabold leading-tight tracking-tight text-ink sm:text-5xl lg:text-6xl">
                Remote property management for owners, managers and tenants.
            </h1>

            <p class="max-w-xl text-lg leading-relaxed text-muted">
                NRN Connect brings rent, leases, maintenance and reporting into one workspace, so every role sees only the work that belongs to it.
            </p>

            <div class="flex flex-wrap items-center gap-3">
                @if (Route::has('register'))
                    <x-button variant="primary" href="{{ route('register') }}">Create an account</x-button>
                @elseif (Route::has('login'))
                    <x-button variant="primary" href="{{ route('login') }}">Log in</x-button>
                @endif
                <x-button variant="secondary" href="#features">Explore features</x-button>
            </div>
        </div>

        <x-card variant="dark" class="flex flex-col gap-5 p-6">
            <div class="flex items-center justify-between">
                <span class="font-display text-sm font-semibold text-white/70">Portfolio overview</span>
                <x-badge variant="success" :dot="true">Sample</x-badge>
            </div>

            <dl class="grid grid-cols-2 gap-4">
                <div class="rounded-xl bg-white/5 p-4">
                    <dt class="text-xs font-medium text-white/60">Rent collected</dt>
                    <dd class="mt-1 font-mono text-xl font-semibold tabular-nums text-white">Rs. 1,250,000</dd>
                </div>
                <div class="rounded-xl bg-white/5 p-4">
                    <dt class="text-xs font-medium text-white/60">Open work orders</dt>
                    <dd class="mt-1 font-mono text-xl font-semibold tabular-nums text-white">4</dd>
                </div>
            </dl>

            <p class="text-xs text-white/50">Sample figures in NPR (Rs.) for illustration only.</p>
        </x-card>
    </section>

    {{-- Features --}}
    <section id="features" aria-labelledby="features-heading" class="flex flex-col gap-8 py-12">
        <div class="flex max-w-2xl flex-col gap-3">
            <h2 id="features-heading" class="font-display text-3xl font-bold tracking-tight text-ink">Everything a property team needs, in one place</h2>
            <p class="text-muted">Each module is scoped to a role, so owners, managers and tenants work from the same records without seeing each other's private data.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <x-card variant="interactive" class="flex flex-col gap-3 p-6">
                <span class="material-symbols-outlined text-[28px] text-accent" aria-hidden="true">payments</span>
                <h3 class="font-display text-lg font-semibold text-ink">Rent and ledger</h3>
                <p class="text-sm leading-relaxed text-muted">Track rent due, payments received and balances by unit, in NPR (Rs.).</p>
            </x-card>

            <x-card variant="interactive" class="flex flex-col gap-3 p-6">
                <span class="material-symbols-outlined text-[28px] text-accent" aria-hidden="true">key</span>
                <h3 class="font-display text-lg font-semibold text-ink">Leases and units</h3>
                <p class="text-sm leading-relaxed text-muted">Keep every lease, unit and tenant record current from move-in to renewal.</p>
            </x-card>

            <x-card variant="interactive" class="flex flex-col gap-3 p-6">
                <span class="material-symbols-outlined text-[28px] text-accent" aria-hidden="true">build</span>
                <h3 class="font-display text-lg font-semibold text-ink">Maintenance requests</h3>
                <p class="text-sm leading-relaxed text-muted">Tenants report issues, managers assign work and everyone sees the status.</p>
            </x-card>
        </div>
    </section>

    {{-- Roles --}}
    <section id="roles" aria-labelledby="roles-heading" class="flex flex-col gap-8 py-12">
        <h2 id="roles-heading" class="font-display text-3xl font-bold tracking-tight text-ink">Built for five roles</h2>

        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <li><x-card variant="default" class="flex h-full flex-col gap-3 p-5"><x-badge variant="neutral">Role</x-badge><h3 class="font-display font-semibold text-ink">Guest visitor</h3><p class="text-sm text-muted">Browses public information about the platform.</p></x-card></li>
            <li><x-card variant="default" class="flex h-full flex-col gap-3 p-5"><x-badge variant="neutral">Role</x-badge><h3 class="font-display font-semibold text-ink">Property owner</h3><p class="text-sm text-muted">Follows the performance of their own properties.</p></x-card></li>
            <li><x-card variant="default" class="flex h-full flex-col gap-3 p-5"><x-badge variant="neutral">Role</x-badge><h3 class="font-display font-semibold text-ink">Property manager</h3><p class="text-sm text-muted">Runs day-to-day leasing, rent and maintenance.</p></x-card></li>
            <li><x-card variant="default" class="flex h-full flex-col gap-3 p-5"><x-badge variant="neutral">Role</x-badge><h3 class="font-display font-semibold text-ink">Tenant</h3><p class="text-sm text-muted">Views their lease and reports maintenance issues.</p></x-card></li>
            <li><x-card variant="default" class="flex h-full flex-col gap-3 p-5"><x-badge variant="neutral">Role</x-badge><h3 class="font-display font-semibold text-ink">Super administrator</h3><p class="text-sm text-muted">Manages accounts and platform-wide settings.</p></x-card></li>
        </ul>
    </section>

    </div>
</x-layouts.public>
