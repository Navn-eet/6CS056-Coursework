{{-- Shared pricing block: billing toggle, unit slider with recommendation, plan cards. Needs $plans. Optional $withHeading renders the pricing heading row with the toggle on its right. Optional $initialUnits (default 15) sets the slider's starting value. --}}
@php
    $hasPlans = count($plans) > 0;
    $withHeading = $withHeading ?? false;
    $initialUnits = $initialUnits ?? 15;
    $coversUnits = fn ($plan, $units) => $plan->max_units === null || $plan->max_units >= $units;
    $hasPerUnit = fn ($plan) => $plan->included_units !== null && $plan->extra_unit_monthly_price_npr !== null && $plan->extra_unit_yearly_price_npr !== null;
    // Per-unit plans charge the base price for the included units plus a rate for each unit above them.
    $priceFor = fn ($plan, $base, $extra) => $hasPerUnit($plan) ? $base + max(0, $initialUnits - $plan->included_units) * $extra : $base;
    // Feature lines that repeat the Properties, Units, Managers or Storage limits are left out; the limits are listed once.
    $extraFeatures = fn ($plan) => collect($plan->features ?? [])
        ->reject(fn ($feature) => preg_match('/\b(units?|propert(y|ies)|managers?|storage)\b/i', $feature))
        ->values();
    $recommendedPlan = $hasPlans
        ? (collect($plans)->filter(fn ($plan) => $coversUnits($plan, $initialUnits))->sortBy(fn ($plan) => $plan->max_units ?? PHP_INT_MAX)->first()
            ?? collect($plans)->sortByDesc(fn ($plan) => $plan->max_units ?? PHP_INT_MAX)->first())
        : null;
    $coveringPlan = $recommendedPlan && $coversUnits($recommendedPlan, $initialUnits) ? $recommendedPlan : null;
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
                    $monthlyShown = $priceFor($plan, $plan->monthly_price_npr, $plan->extra_unit_monthly_price_npr);
                    $yearlyShown = $priceFor($plan, $plan->yearly_price_npr, $plan->extra_unit_yearly_price_npr);
                    $monthlyNote = $hasPerUnit($plan) ? $plan->included_units.' units included, then Rs. '.number_format($plan->extra_unit_monthly_price_npr).' per extra unit per month' : '';
                    $yearlyNote = $hasPerUnit($plan) ? $plan->included_units.' units included, then Rs. '.number_format($plan->extra_unit_yearly_price_npr).' per extra unit per year' : '';
                    $estimate = $isOver
                        ? 'Up to '.$plan->max_units.' units'.($coveringPlan ? ' — upgrade to '.$coveringPlan->name : '')
                        : '~Rs. '.number_format(round($monthlyShown / $initialUnits)).' / unit';
                @endphp
                <article class="price-card{{ $plan->is_featured ? ' price-card--featured' : '' }}{{ $isOver ? ' price-card--over' : '' }}" data-plan data-plan-name="{{ $plan->name }}" data-max-units="{{ $plan->max_units ?? '' }}" data-monthly-npr="{{ $plan->monthly_price_npr }}" data-yearly-npr="{{ $plan->yearly_price_npr }}" data-included-units="{{ $hasPerUnit($plan) ? $plan->included_units : '' }}" data-extra-monthly-npr="{{ $hasPerUnit($plan) ? $plan->extra_unit_monthly_price_npr : '' }}" data-extra-yearly-npr="{{ $hasPerUnit($plan) ? $plan->extra_unit_yearly_price_npr : '' }}">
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
                        @if ($hasPerUnit($plan))
                            <p class="price-desc tabular-nums" data-included-note data-monthly="{{ $monthlyNote }}" data-yearly="{{ $yearlyNote }}">{{ $monthlyNote }}</p>
                            <p class="price-desc tabular-nums" data-plan-extended{{ $initialUnits > $plan->included_units ? '' : ' hidden' }}>Estimated for {{ $initialUnits }} units · base Rs. {{ number_format($plan->monthly_price_npr) }}</p>
                        @endif
                        @if ($plan->description)
                            <p class="price-desc">{{ $plan->description }}</p>
                        @endif
                    </div>

                    <ul class="price-list">
                        <li><span class="price-mark" aria-hidden="true">+</span><span>Properties: {{ $plan->max_properties ?? 'Unlimited' }}</span></li>
                        @if ($plan->max_units !== null)
                            <li><span class="price-mark" aria-hidden="true">+</span><span>Units: {{ $plan->max_units }}</span></li>
                        @elseif ($plan->included_units !== null)
                            <li><span class="price-mark" aria-hidden="true">+</span><span>No unit limit, {{ $plan->included_units }} included</span></li>
                        @else
                            <li><span class="price-mark" aria-hidden="true">+</span><span>Units: Unlimited</span></li>
                        @endif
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
