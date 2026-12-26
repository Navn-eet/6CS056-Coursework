<x-layouts.public title="FAQs">
    @if (count($faqs) > 0)
        @push('jsonld')
            @php
                $jsonld = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqs->map(fn ($faq) => [
                        '@type' => 'Question',
                        'name' => $faq->question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                    ])->values()->all(),
                ];
            @endphp
            <script type="application/ld+json">{!! json_encode($jsonld, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
        @endpush
    @endif

    <section class="mx-auto max-w-3xl space-y-10 px-4 pb-12 sm:space-y-12 sm:px-6 sm:pb-16">
        <div>
            <h1 class="font-tight text-4xl text-ink sm:text-5xl">Frequently asked questions</h1>
            <p class="mt-4 text-muted">Answers about accounts, plans, properties, rent, maintenance and security.</p>
        </div>

        <div data-faq-search data-endpoint="{{ route('public.faqs.search') }}">
            <x-form-input name="q" id="faq-query" type="search" label="Search questions" maxlength="100" autocomplete="off" data-faq-query />

            <div class="mt-6">
                <button
                    type="button"
                    class="nrn-toggle-btn flex w-full items-center justify-between gap-3 lg:hidden"
                    aria-expanded="false"
                    aria-controls="faq-category-panel"
                    data-faq-filter-toggle
                >
                    <span>Filter by category</span>
                    <span data-faq-filter-label>All</span>
                </button>

                <div id="faq-category-panel" class="mt-3 hidden flex-wrap gap-2 lg:mt-0 lg:flex" role="group" aria-label="Filter by category" data-faq-filter-panel>
                    <button type="button" class="nrn-toggle-btn" data-faq-category="" aria-pressed="true">All</button>
                    @foreach ($categories as $slug => $label)
                        <button type="button" class="nrn-toggle-btn" data-faq-category="{{ $slug }}" aria-pressed="false">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <p data-faq-status aria-live="polite" class="mt-4 text-sm text-muted">Showing {{ count($faqs) }} {{ \Illuminate\Support\Str::plural('question', count($faqs)) }}.</p>

            <div class="faq-list mt-6" data-faq-results>
                @if (count($faqs) === 0)
                    <div class="rounded-xl border border-line bg-soft p-6 text-sm text-muted">
                        <p>No questions are published yet. <a href="{{ route('public.contact') }}" class="font-medium text-ink underline underline-offset-4">Contact us</a> and we will help.</p>
                    </div>
                @else
                    @include('public.partials.faq-list')
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
