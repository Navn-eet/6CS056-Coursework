@php
    $trustPhrases = [
        'Owners living abroad',
        'Rent tracked in NPR',
        'Tenant records in one place',
        'Maintenance logged and followed',
        'Monthly owner reports',
        'Managers assigned per property',
    ];
    $typeVariants = [
        'general' => 'neutral',
        'service_status' => 'info',
        'maintenance' => 'warning',
        'feature' => 'accent',
        'policy' => 'neutral',
    ];
    $featureItems = [
        ['01', 'Properties and units', 'Register each building, floor and unit with its monthly rent in Rs.'],
        ['02', 'Tenants and agreements', 'Keep tenant records and signed lease terms together.'],
        ['03', 'Rent and payment checks', 'Record each rent payment and confirm it against the ledger.'],
        ['04', 'Maintenance requests', 'Log issues, assign managers and follow each work order to completion.'],
        ['05', 'Inspections and documents', 'Store move-in and move-out inspections with files attached.'],
        ['06', 'Owner reporting', 'See occupancy, collections and expenses from anywhere.'],
    ];
@endphp

<x-layouts.public title="NRN Connect | Remote property management for Nepal">

    {{-- 1. Hero --}}
    <section class="nrn-hero px-5 pb-16 pt-10 sm:px-10 lg:pb-20" aria-labelledby="hero-title">
        <div class="mx-auto max-w-6xl">
            <svg class="nrn-float mx-auto size-28 text-ink sm:size-36" viewBox="0 0 120 120" fill="none" aria-hidden="true" focusable="false">
                <path d="M22 58 60 26l38 32v36a4 4 0 0 1-4 4H26a4 4 0 0 1-4-4V58Z" fill="currentColor"/>
                <path d="M50 98V76a10 10 0 0 1 20 0v22" fill="#FF5512"/>
                <circle cx="94" cy="28" r="9" stroke="#5B3DF5" stroke-width="4"/>
                <path d="M100 34 112 46M108 40l5-5M104 44l4-4" stroke="#5B3DF5" stroke-width="3.5" stroke-linecap="round"/>
            </svg>

            <div class="mt-8 grid items-end gap-8 lg:grid-cols-[1.5fr_1fr] lg:gap-12">
                <h1 id="hero-title" class="nrn-rise font-tight text-5xl font-semibold leading-[1.02] tracking-tight text-ink sm:text-6xl lg:text-7xl">
                    Run your Nepal property from anywhere.
                </h1>

                <div class="space-y-6">
                    <p class="text-lg leading-relaxed text-muted">
                        NRN Connect lets owners living abroad follow rent, tenants and repairs for every property in Nepal, with every amount shown in Rs.
                    </p>
                    <x-button variant="primary" :href="route('public.pricing')" class="px-6 py-3 text-base">Get Started</x-button>
                </div>
            </div>

            <div class="nrn-ticker mt-16 border-y border-line py-4">
                <ul class="nrn-ticker-track list-none">
                    @foreach ($trustPhrases as $phrase)
                        <li class="shrink-0 whitespace-nowrap px-8 font-tight text-lg font-medium text-muted">{{ $phrase }}</li>
                    @endforeach
                    @foreach ($trustPhrases as $phrase)
                        <li class="shrink-0 whitespace-nowrap px-8 font-tight text-lg font-medium text-muted" aria-hidden="true">{{ $phrase }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- 2. Dashboard preview: always dark, built from HTML and SVG --}}
    <section class="px-4 py-16 sm:px-10" aria-labelledby="preview-title">
        <h2 id="preview-title" class="sr-only">NRN Connect dashboard preview</h2>
        <div class="mx-auto max-w-6xl">
            <div class="nrn-laptop">
                <div class="flex gap-3 overflow-hidden rounded-xl bg-[#161A23] p-3 text-white sm:p-5">
                    <aside class="hidden w-44 shrink-0 flex-col gap-1 rounded-xl bg-[#111318] p-3 text-sm md:flex" aria-hidden="true">
                        <span class="mb-4 font-script text-lg -skew-x-6">NRN Connect</span>
                        <span class="rounded-lg bg-white/10 px-3 py-2 text-white">Overview</span>
                        <span class="rounded-lg px-3 py-2 text-white/60">Properties</span>
                        <span class="rounded-lg px-3 py-2 text-white/60">Tenants</span>
                        <span class="rounded-lg px-3 py-2 text-white/60">Maintenance</span>
                        <span class="rounded-lg px-3 py-2 text-white/60">Documents</span>
                    </aside>

                    <div class="min-w-0 flex-1 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-base font-semibold sm:text-xl">Overview</p>
                                <p class="truncate text-xs text-white/50">Kathmandu and Pokhara · Thu, Dec 17</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-[#34D399]/15 px-2.5 py-1 text-xs font-medium text-[#34D399]">Live</span>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-xl bg-[#111318] p-3">
                                <p class="text-xs text-white/50">Rent collected</p>
                                <p class="mt-1 font-mono text-lg font-semibold tabular-nums">Rs. 284,500</p>
                                <p class="mt-1 text-xs text-[#34D399]">+8.3% vs last period</p>
                            </div>
                            <div class="rounded-xl bg-[#111318] p-3">
                                <p class="text-xs text-white/50">Occupied units</p>
                                <p class="mt-1 font-mono text-lg font-semibold tabular-nums">142 of 148</p>
                                <p class="mt-1 text-xs text-white/50">96% occupancy</p>
                            </div>
                            <div class="rounded-xl bg-[#111318] p-3">
                                <p class="text-xs text-white/50">Open maintenance</p>
                                <p class="mt-1 font-mono text-lg font-semibold tabular-nums">4 requests</p>
                                <p class="mt-1 text-xs text-[#FBBF24]">1 due this week</p>
                            </div>
                        </div>

                        <div class="grid gap-3 md:grid-cols-[1.6fr_1fr]">
                            <div class="rounded-xl bg-[#111318] p-3">
                                <p class="text-xs text-white/50">Monthly rent, Rs. thousands</p>
                                <svg class="mt-3 h-36 w-full" viewBox="0 0 360 170" preserveAspectRatio="none" role="img" aria-label="Bar chart of monthly rent collected over twelve months">
                                    <rect x="6" y="90" width="18" height="60" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="36" y="78" width="18" height="72" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="66" y="84" width="18" height="66" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="96" y="66" width="18" height="84" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="126" y="72" width="18" height="78" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="156" y="54" width="18" height="96" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="186" y="60" width="18" height="90" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="216" y="42" width="18" height="108" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="246" y="48" width="18" height="102" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="276" y="36" width="18" height="114" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="306" y="52" width="18" height="98" rx="4" fill="#8B74FF" opacity=".55"/>
                                    <rect x="336" y="30" width="18" height="120" rx="4" fill="#FF5512"/>
                                    <line x1="0" y1="150" x2="360" y2="150" stroke="#2C2F36"/>
                                    <text x="15" y="166" fill="#9CA3AF" font-size="11" text-anchor="middle">Jan</text>
                                    <text x="75" y="166" fill="#9CA3AF" font-size="11" text-anchor="middle">Mar</text>
                                    <text x="135" y="166" fill="#9CA3AF" font-size="11" text-anchor="middle">May</text>
                                    <text x="195" y="166" fill="#9CA3AF" font-size="11" text-anchor="middle">Jul</text>
                                    <text x="255" y="166" fill="#9CA3AF" font-size="11" text-anchor="middle">Sep</text>
                                    <text x="315" y="166" fill="#9CA3AF" font-size="11" text-anchor="middle">Nov</text>
                                </svg>
                            </div>

                            <div class="rounded-xl bg-[#111318] p-3">
                                <p class="text-xs text-white/50">Recent activity</p>
                                <ul class="mt-3 space-y-2 text-xs">
                                    <li class="flex items-center justify-between gap-2">
                                        <span class="min-w-0 truncate">Thamel Heritage Flats · 3B</span>
                                        <span class="shrink-0 font-mono tabular-nums">Rs. 45,000</span>
                                    </li>
                                    <li class="flex items-center justify-between gap-2">
                                        <span class="min-w-0 truncate">Lazimpat Court · 2A</span>
                                        <span class="shrink-0 font-mono tabular-nums">Rs. 38,500</span>
                                    </li>
                                    <li class="flex items-center justify-between gap-2">
                                        <span class="min-w-0 truncate">Patan Residency · 4C</span>
                                        <span class="shrink-0 font-mono tabular-nums">Rs. 52,000</span>
                                    </li>
                                    <li class="flex items-center justify-between gap-2">
                                        <span class="min-w-0 truncate">Jhamsikhel Homes · 1A</span>
                                        <span class="shrink-0 font-mono tabular-nums">Rs. 80,000</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="nrn-laptop-base mx-auto w-[96%]" aria-hidden="true"></div>
        </div>
    </section>

    {{-- 3. Editorial statement --}}
    <section class="px-5 py-20 sm:px-10" aria-label="Platform statement">
        <p class="mx-auto max-w-5xl font-tight text-3xl font-semibold leading-tight tracking-tight text-ink sm:text-5xl lg:text-6xl">
            NRN Connect is the one property platform where owners manage rent, tenants, and maintenance remotely.
        </p>
    </section>

    {{-- 4. Features: six numbered items flanking a light tablet preview --}}
    <section id="features" class="px-5 py-20 sm:px-10" aria-labelledby="features-title">
        <div class="mx-auto max-w-6xl">
            <div class="mb-12 max-w-2xl">
                <p class="font-mono text-xs uppercase tracking-wider text-coral">Platform</p>
                <h2 id="features-title" class="mt-3 font-tight text-4xl font-semibold tracking-tight text-ink sm:text-5xl">Everything a remote owner needs</h2>
            </div>

            <div class="grid items-center gap-10 lg:grid-cols-[1fr_minmax(0,1.1fr)_1fr] lg:gap-12">
                <ul class="list-none">
                    @foreach (array_slice($featureItems, 0, 3) as [$number, $title, $text])
                        <li class="nrn-feature-item">
                            <span class="font-mono text-sm tabular-nums text-coral">{{ $number }}</span>
                            <h3 class="mt-1 font-semibold text-ink">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-muted">{{ $text }}</p>
                        </li>
                    @endforeach
                </ul>

                <div class="nrn-tablet mx-auto w-full max-w-md">
                    <div class="rounded-[18px] bg-white p-4 text-[#111318] sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold">Rent ledger</p>
                            <span class="rounded-full bg-[#DCFCE7] px-2.5 py-1 text-xs font-medium text-[#065F46]">Up to date</span>
                        </div>
                        <ul class="mt-5 space-y-3 text-sm">
                            <li class="flex items-center justify-between gap-2 rounded-xl bg-[#F4F7FB] px-3 py-3">
                                <span class="min-w-0 truncate">Thamel Heritage Flats · 3B</span>
                                <span class="shrink-0 font-mono tabular-nums">Rs. 45,000</span>
                            </li>
                            <li class="flex items-center justify-between gap-2 rounded-xl bg-[#F4F7FB] px-3 py-3">
                                <span class="min-w-0 truncate">Lazimpat Court · 2A</span>
                                <span class="shrink-0 font-mono tabular-nums">Rs. 38,500</span>
                            </li>
                            <li class="flex items-center justify-between gap-2 rounded-xl bg-[#F4F7FB] px-3 py-3">
                                <span class="min-w-0 truncate">Patan Residency · 4C</span>
                                <span class="shrink-0 font-mono tabular-nums">Rs. 52,000</span>
                            </li>
                        </ul>
                        <p class="mt-5 text-xs text-[#666C7A]">Each payment is confirmed against its unit. Sample data.</p>
                    </div>
                </div>

                <ul class="list-none">
                    @foreach (array_slice($featureItems, 3, 3) as [$number, $title, $text])
                        <li class="nrn-feature-item">
                            <span class="font-mono text-sm tabular-nums text-coral">{{ $number }}</span>
                            <h3 class="mt-1 font-semibold text-ink">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-muted">{{ $text }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-12 flex justify-center">
                <x-button variant="secondary" :href="route('public.features')">View all features</x-button>
            </div>
        </div>
    </section>

    {{-- 5. Pricing --}}
    <section id="pricing" class="px-5 py-20 sm:px-10" aria-labelledby="pricing-title">
        <div class="mx-auto max-w-6xl">
            <div class="mb-12 max-w-2xl">
                <p class="font-mono text-xs uppercase tracking-wider text-coral">Pricing</p>
                <h2 id="pricing-title" class="mt-3 font-tight text-4xl font-semibold tracking-tight text-ink sm:text-5xl">Plans that scale with your portfolio</h2>
                <p class="mt-4 text-muted">Prices are in Rs. Choose the tier that fits the number of units you manage.</p>
            </div>
            @include('public.partials.pricing-cards')
        </div>
    </section>

    {{-- 6. Contact and FAQ split --}}
    <section class="px-5 py-20 sm:px-10" aria-label="Contact and common questions">
        <div class="mx-auto grid max-w-6xl gap-12 lg:grid-cols-2 lg:gap-16">
            <x-card class="self-start">
                <h2 class="font-tight text-2xl font-semibold tracking-tight text-ink">Talk to our team</h2>
                <p class="mt-2 text-sm text-muted">Send a short enquiry and we will reply with a reference code.</p>
                <div class="mt-6">
                    @include('public.partials.contact-form', ['category' => null, 'subject' => null])
                </div>
            </x-card>

            <div>
                <h2 id="faq-title" class="font-tight text-4xl font-semibold tracking-tight text-ink sm:text-5xl">Common questions</h2>
                <div class="mt-8" aria-labelledby="faq-title">
                    @include('public.partials.faq-list')
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Announcements strip --}}
    <section class="px-4 pb-20 sm:px-10" aria-labelledby="announcements-title">
        <div class="mx-auto max-w-6xl rounded-[28px] border border-line bg-surface p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 id="announcements-title" class="font-tight text-2xl font-semibold tracking-tight text-ink">Latest announcements</h2>
                <x-button variant="secondary" :href="route('public.announcements')">All announcements</x-button>
            </div>

            @if (count($announcements) === 0)
                <p class="mt-6 text-sm text-muted">No announcements have been published yet.</p>
            @else
                <ul class="mt-6 grid gap-4 md:grid-cols-3">
                    @foreach ($announcements as $announcement)
                        <li>
                            <x-card class="h-full">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-badge :variant="$typeVariants[$announcement->type] ?? 'neutral'">{{ ucfirst(str_replace('_', ' ', $announcement->type)) }}</x-badge>
                                    <span class="font-mono text-xs text-muted tabular-nums">{{ optional($announcement->published_at)->format('d M Y') }}</span>
                                </div>
                                <h3 class="mt-3 font-semibold text-ink">{{ $announcement->title }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($announcement->body, 140) }}</p>
                            </x-card>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

</x-layouts.public>
