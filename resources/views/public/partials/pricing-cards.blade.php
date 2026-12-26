{{-- Shared pricing block: billing toggle, unit slider with recommendation, plan cards. Needs $plans. Optional $withHeading renders the pricing heading row with the toggle on its right. Optional $initialUnits (default 15) sets the slider's starting value. --}}
@php
    $hasPlans = count($plans) > 0;
    $withHeading = $withHeading ?? false;
    $initialUnits = $initialUnits ?? 15;
    // Portfolio (no unit limit): the DB price covers up to this many units; each unit above adds 1% of the period price.
    $portfolioBaseUnits = 25;
    $limitOf = fn ($plan) => $plan->max_units ?? PHP_INT_MAX;
    $coversUnits = fn ($plan, $units) => $plan->max_units === null || $plan->max_units >= $units;
    $portfolioPrice = fn ($base, $units) => $units <= $portfolioBaseUnits ? $base : $base + round(($units - $portfolioBaseUnits) * ($base / 100));
    $priceFor = fn ($plan, $base) => $plan->max_units === null ? $portfolioPrice($base, $initialUnits) : $base;
    // Feature lines that repeat the Properties, Units, Managers or Storage limits are left out; the limits are listed once.
    $extraFeatures = fn ($plan) => collect($plan->features ?? [])
        ->reject(fn ($feature) => preg_match('/\b(units?|propert(y|ies)|managers?|storage)\b/i', $feature))
        ->values();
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
            <input type="range" class="unit-range" id="unit-range" data-unit-slider min="1" max="200" step="1" value="{{ $initialUnits }}" aria-label="Portfolio unit count">
            <span class="unit-rec-pill" data-unit-recommendation aria-live="polite"></span>
        </div>

        <div class="pricing-grid">
            @foreach ($plans as $plan)
                @php
                    $isOver = ! $coversUnits($plan, $initialUnits);
                    // Set on every limited plan, because the slider can push it over its limit later.
                    $nextPlan = $plan->max_units !== null
                        ? collect($plans)->filter(fn ($other) => $limitOf($other) > $limitOf($plan))->sortBy($limitOf)->first()
                        : null;
                    $monthlyShown = $priceFor($plan, $plan->monthly_price_npr);
                    $yearlyShown = $priceFor($plan, $plan->yearly_price_npr);
                    $estimate = $isOver
                        ? 'Up to '.$plan->max_units.' units'.($nextPlan ? ' — upgrade to '.$nextPlan->name : '')
                        : '~Rs. '.number_format(round($monthlyShown / $initialUnits)).' / unit';
                @endphp
                <article class="price-card{{ $plan->is_featured ? ' price-card--featured' : '' }}{{ $isOver ? ' price-card--over' : '' }}" data-plan data-plan-name="{{ $plan->name }}" data-max-units="{{ $plan->max_units ?? '' }}" data-next-plan="{{ $nextPlan?->name ?? '' }}" data-monthly-npr="{{ $plan->monthly_price_npr }}" data-yearly-npr="{{ $plan->yearly_price_npr }}">
                    <div>
                        <div class="price-head-row">
                            <span class="price-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $plan->name }}</span>
                            <span class="price-badge" data-plan-badge{{ $plan === $recommendedPlan ? '' : ' hidden' }}>Recommended</span>
                        </div>
                        <h3 class="price-tier">{{ $plan->name }}</h3>
                        <p class="price-amount">
                            <span data-price data-monthly="Rs. {{ number_format($monthlyShown) }}" data-yearly="Rs. {{ number_format($yearlyShown) }}">Rs. {{ number_format($monthlyShown) }}</span>
                            <span class="price-period" data-period data-monthly="/ mo" data-yearly="/ year">/ mo</span>
                        </p>
                        <p class="price-desc tabular-nums" data-plan-estimate>{{ $estimate }}</p>
                        @if ($plan->max_units === null)
                            <p class="price-desc tabular-nums" data-plan-extended{{ $initialUnits > $portfolioBaseUnits ? '' : ' hidden' }}>Estimated for {{ $initialUnits }} units · base Rs. {{ number_format($plan->monthly_price_npr) }}</p>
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
                        @foreach ($extraFeatures($plan) as $feature)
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
