{{-- Shared pricing block: billing toggle, unit slider with recommendation, plan cards. Needs $plans. Optional $withHeading renders the pricing heading row with the toggle on its right. --}}
@php
    $hasPlans = count($plans) > 0;
    $withHeading = $withHeading ?? false;
    $initialUnits = 75;
    $coversUnits = fn ($plan, $units) => $plan->max_units === null || $plan->max_units >= $units;
    $recommendedPlan = $hasPlans
        ? (collect($plans)->filter(fn ($plan) => $coversUnits($plan, $initialUnits))->sortBy(fn ($plan) => $plan->max_units ?? PHP_INT_MAX)->first()
            ?? collect($plans)->sortByDesc(fn ($plan) => $plan->max_units ?? PHP_INT_MAX)->first())
        : null;
@endphp

<div data-pricing>
    @if ($withHeading)
        <div class="band-head">
            <div>
                <p class="band-eyebrow">Pricing</p>
                <h2 class="band-title">Simple, portfolio-scaled<br>pricing.</h2>
            </div>
    @endif
    @if ($hasPlans)
        @unless ($withHeading)
            <div class="band-head">
        @endunless
        <div class="billing-toggle" role="group" aria-label="Billing interval">
            <button type="button" class="billing-btn" data-billing="monthly" aria-pressed="true">Monthly</button>
            <button type="button" class="billing-btn" data-billing="yearly" aria-pressed="false">Yearly</button>
        </div>
        @unless ($withHeading)
            </div>
        @endunless
    @endif
    @if ($withHeading)
        </div>
    @endif

    @if ($hasPlans)
        <div class="unit-slider-bar">
            <div class="unit-slider-label">
                <span>Portfolio size</span>
                <span class="unit-slider-val" data-unit-value>{{ $initialUnits }} units</span>
            </div>
            <input type="range" class="unit-range" id="unit-range" data-unit-slider min="1" max="300" value="{{ $initialUnits }}" aria-label="Portfolio unit count">
            <span class="unit-rec-pill" data-unit-recommendation aria-live="polite"></span>
        </div>

        <div class="pricing-grid">
            @foreach ($plans as $plan)
                <article class="price-card{{ $plan->is_featured ? ' price-card--featured' : '' }}" data-plan data-plan-name="{{ $plan->name }}" data-max-units="{{ $plan->max_units ?? '' }}" data-monthly-npr="{{ $plan->monthly_price_npr }}" data-yearly-npr="{{ $plan->yearly_price_npr }}">
                    <div>
                        <div class="price-head-row">
                            <span class="price-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $plan->name }}</span>
                            <span class="price-badge" data-plan-badge @unless ($plan === $recommendedPlan) hidden @endunless>Recommended</span>
                        </div>
                        <h3 class="price-tier">{{ $plan->name }}</h3>
                        <p class="price-amount">
                            <span data-price data-monthly="Rs. {{ number_format($plan->monthly_price_npr) }}" data-yearly="Rs. {{ number_format($plan->yearly_price_npr) }}">Rs. {{ number_format($plan->monthly_price_npr) }}</span>
                            <span class="price-period" data-period data-monthly="/ mo" data-yearly="/ year">/ mo</span>
                        </p>
                        <p class="price-desc tabular-nums" data-plan-estimate>{{ $coversUnits($plan, $initialUnits) ? '~Rs. '.number_format(round($plan->monthly_price_npr / $initialUnits)).' / unit' : 'Covers up to '.$plan->max_units.' units' }}</p>
                        @if ($plan->max_units === null)
                            <p class="price-desc tabular-nums" data-plan-extended hidden>Estimated for {{ $initialUnits }} units · base Rs. {{ number_format($plan->monthly_price_npr) }}</p>
                        @endif
                        @if ($plan->description)
                            <p class="price-desc">{{ $plan->description }}</p>
                        @endif
                    </div>

                    <ul class="price-list">
                        <li><span class="price-mark" aria-hidden="true">+</span><span>Properties: {{ $plan->max_properties ?? 'Unlimited' }}</span></li>
                        <li><span class="price-mark" aria-hidden="true">+</span><span>Units: {{ $plan->max_units ?? 'Unlimited' }}</span></li>
                        <li><span class="price-mark" aria-hidden="true">+</span><span>Managers: {{ $plan->max_managers ?? 'Unlimited' }}</span></li>
                        <li><span class="price-mark" aria-hidden="true">+</span><span>Storage: {{ number_format($plan->max_storage_mb) }} MB</span></li>
                        @foreach ($plan->features ?? [] as $feature)
                            <li><span class="price-mark" aria-hidden="true">+</span><span>{{ $feature }}</span></li>
                        @endforeach
                    </ul>

                    <a class="price-btn" href="{{ route('public.contact', ['category' => 'onboarding', 'subject' => $plan->name.' plan']) }}">Choose {{ $plan->name }}</a>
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
