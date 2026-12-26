{{-- Shared pricing block: billing toggle, unit slider with recommendation, plan cards. Needs $plans. --}}
@php
    $hasPlans = count($plans) > 0;
@endphp

<div data-pricing class="w-full">
    @if ($hasPlans)
        <div class="flex flex-wrap items-center justify-between gap-6">
            <div role="group" aria-label="Billing interval" class="inline-flex flex-wrap gap-1 rounded-full border border-line bg-surface p-1">
                <button type="button" class="nrn-toggle-btn" data-billing="monthly" aria-pressed="true">Monthly</button>
                <button type="button" class="nrn-toggle-btn" data-billing="yearly" aria-pressed="false">Yearly</button>
            </div>

            <div class="w-full max-w-md">
                <div class="flex items-baseline justify-between gap-4">
                    <label for="unit-count" class="text-sm font-medium text-ink">Number of units you manage</label>
                    <output for="unit-count" data-unit-value class="font-mono text-sm tabular-nums text-ink">10</output>
                </div>
                <input type="range" id="unit-count" data-unit-slider min="1" max="200" value="10" class="mt-3 w-full accent-accent">
                <p data-unit-recommendation aria-live="polite" class="mt-2 text-sm text-muted"></p>
            </div>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($plans as $plan)
                <article
                    class="nrn-plan nrn-lift flex flex-col justify-between gap-8 rounded-3xl border p-7 {{ $plan->is_featured ? 'border-white/10 bg-[#12151B] text-white' : 'border-line bg-surface text-ink' }}"
                    data-plan
                    data-plan-name="{{ $plan->name }}"
                    data-max-units="{{ $plan->max_units ?? '' }}"
                >
                    <div class="flex flex-col gap-5">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-display text-xl font-semibold tracking-tight">{{ $plan->name }}</h3>
                            @if ($plan->is_featured)
                                <span class="inline-flex shrink-0 items-center rounded-full bg-coral px-3 py-1 text-xs font-medium text-[#111318]">Recommended</span>
                            @endif
                        </div>

                        @if ($plan->description)
                            <p class="text-sm {{ $plan->is_featured ? 'text-white/70' : 'text-muted' }}">{{ $plan->description }}</p>
                        @endif

                        <p class="flex flex-wrap items-baseline gap-2">
                            <span data-price data-monthly="Rs. {{ number_format($plan->monthly_price_npr) }}" data-yearly="Rs. {{ number_format($plan->yearly_price_npr) }}" class="font-display text-4xl font-bold tracking-tight tabular-nums">Rs. {{ number_format($plan->monthly_price_npr) }}</span>
                            <span data-period data-monthly="/ month" data-yearly="/ year" class="text-sm {{ $plan->is_featured ? 'text-white/70' : 'text-muted' }}">/ month</span>
                        </p>

                        <dl class="grid grid-cols-2 gap-4 border-y py-4 text-sm {{ $plan->is_featured ? 'border-white/10' : 'border-line' }}">
                            <div>
                                <dt class="{{ $plan->is_featured ? 'text-white/70' : 'text-muted' }}">Properties</dt>
                                <dd class="font-mono tabular-nums">{{ $plan->max_properties ?? 'Unlimited' }}</dd>
                            </div>
                            <div>
                                <dt class="{{ $plan->is_featured ? 'text-white/70' : 'text-muted' }}">Units</dt>
                                <dd class="font-mono tabular-nums">{{ $plan->max_units ?? 'Unlimited' }}</dd>
                            </div>
                            <div>
                                <dt class="{{ $plan->is_featured ? 'text-white/70' : 'text-muted' }}">Managers</dt>
                                <dd class="font-mono tabular-nums">{{ $plan->max_managers ?? 'Unlimited' }}</dd>
                            </div>
                            <div>
                                <dt class="{{ $plan->is_featured ? 'text-white/70' : 'text-muted' }}">Storage</dt>
                                <dd class="font-mono tabular-nums">{{ number_format($plan->max_storage_mb) }} MB</dd>
                            </div>
                        </dl>

                        @if (! empty($plan->features))
                            <ul class="flex flex-col gap-3 text-sm">
                                @foreach ($plan->features as $feature)
                                    <li class="flex gap-3">
                                        <span aria-hidden="true" class="font-mono {{ $plan->is_featured ? 'text-coral' : 'text-accent' }}">+</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <x-button
                        :variant="$plan->is_featured ? 'coral' : 'secondary'"
                        href="{{ route('public.contact', ['category' => 'onboarding', 'subject' => $plan->name.' plan']) }}"
                        class="w-full"
                    >Choose {{ $plan->name }}</x-button>
                </article>
            @endforeach
        </div>
    @else
        <div class="rounded-3xl border border-dashed border-line bg-surface p-10 text-center">
            <h3 class="font-display text-lg font-semibold tracking-tight text-ink">Plans are not available yet</h3>
            <p class="mt-2 text-sm text-muted">Subscription plans are being prepared. Contact us and we will tell you which plan fits your portfolio.</p>
            <div class="mt-6">
                <x-button variant="secondary" href="{{ route('public.contact') }}">Contact us</x-button>
            </div>
        </div>
    @endif
</div>
