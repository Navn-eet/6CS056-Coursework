<x-layouts.public title="Plans and pricing | NRN Connect">
    <section class="mx-auto w-full max-w-6xl px-6 pb-12 pt-12 lg:px-10 lg:pt-20">
        <x-badge variant="accent">Plans and pricing</x-badge>
        <h1 class="mt-6 max-w-3xl font-display text-4xl font-bold leading-tight tracking-tight text-ink sm:text-5xl">
            Pricing that grows with your portfolio.
        </h1>
        <p class="mt-6 max-w-2xl text-base leading-relaxed text-muted sm:text-lg">
            Pick a billing interval, move the slider to the number of units you manage, and see which plan fits. Prices are in Nepali rupees (NPR).
        </p>
    </section>

    <section class="mx-auto w-full max-w-6xl px-6 pb-16 lg:px-10" aria-label="Subscription plans">
        <h2 class="sr-only">Plans</h2>
        @include('public.partials.pricing-cards')
    </section>

    <section class="mx-auto w-full max-w-6xl px-6 py-16 lg:px-10" aria-labelledby="plan-comparison-heading">
        <h2 id="plan-comparison-heading" class="font-display text-2xl font-semibold tracking-tight text-ink">Compare plan limits</h2>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted sm:text-base">
            Each plan sets a limit on the properties, units and managers in your account, and on the document storage available to it. An entry of Unlimited means that plan has no limit for that item.
        </p>

        <div class="mt-8">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">Plan</th>
                        <th scope="col" class="px-4 py-3 font-medium">Properties</th>
                        <th scope="col" class="px-4 py-3 font-medium">Units</th>
                        <th scope="col" class="px-4 py-3 font-medium">Managers</th>
                        <th scope="col" class="px-4 py-3 font-medium">Storage</th>
                    </tr>
                </x-slot:head>
                @forelse ($plans as $plan)
                    <tr>
                        <th scope="row" class="px-4 py-3 font-medium text-ink">{{ $plan->name }}</th>
                        <td class="px-4 py-3 font-mono tabular-nums">{{ $plan->max_properties ?? 'Unlimited' }}</td>
                        <td class="px-4 py-3 font-mono tabular-nums">{{ $plan->max_units ?? 'Unlimited' }}</td>
                        <td class="px-4 py-3 font-mono tabular-nums">{{ $plan->max_managers ?? 'Unlimited' }}</td>
                        <td class="px-4 py-3 font-mono tabular-nums">{{ number_format($plan->max_storage_mb) }} MB</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-muted">No plans are available yet.</td>
                    </tr>
                @endforelse
            </x-table>
        </div>
    </section>

    <section class="mx-auto w-full max-w-6xl px-6 py-16 lg:px-10" aria-labelledby="billing-heading">
        <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 id="billing-heading" class="font-display text-2xl font-semibold tracking-tight text-ink">How billing works</h2>
                <ul class="mt-6 flex flex-col gap-4 text-sm leading-relaxed text-muted sm:text-base">
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="font-mono text-[#b33c0b] dark:text-coral">01</span>
                        <span>Use the Monthly and Yearly buttons to choose how often you are billed. The price on each plan updates to match your choice.</span>
                    </li>
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="font-mono text-[#b33c0b] dark:text-coral">02</span>
                        <span>Monthly plans are billed every month. Yearly plans are billed once every twelve months at the yearly price.</span>
                    </li>
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="font-mono text-[#b33c0b] dark:text-coral">03</span>
                        <span>Subscriptions renew at the end of each billing period, on the same plan and interval, until you change or end them.</span>
                    </li>
                </ul>
            </div>
            <div class="rounded-3xl border border-line bg-surface p-8">
                <h2 class="font-display text-xl font-semibold tracking-tight text-ink">Online checkout is not yet available</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted sm:text-base">
                    You cannot pay for a subscription on this website yet. To subscribe, contact us with the plan and billing interval you want, and we will arrange it with you.
                </p>
                <div class="mt-6">
                    <x-button variant="coral" href="{{ route('public.contact', ['category' => 'onboarding', 'subject' => 'Subscription plan enquiry']) }}">Contact us about a plan</x-button>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-6xl px-6 pb-24 pt-8 lg:px-10" aria-labelledby="subscription-faq-heading">
        <h2 id="subscription-faq-heading" class="font-display text-2xl font-semibold tracking-tight text-ink">Subscription questions</h2>
        <div class="faq-list mt-8">
            @include('public.partials.faq-list')
        </div>
    </section>
</x-layouts.public>
