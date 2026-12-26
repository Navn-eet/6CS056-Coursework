<x-layouts.public title="FAQs">
    <section class="mx-auto max-w-3xl px-4 pb-16 sm:px-6">
        <h1 class="font-tight text-4xl text-ink sm:text-5xl">Frequently asked questions</h1>
        <p class="mt-4 text-muted">Answers about accounts, plans, properties, rent, maintenance and security.</p>

        <div class="mt-10" data-faq-search data-endpoint="{{ route('public.faqs.search') }}">
            <x-form-input name="q" id="faq-query" type="search" label="Search questions" maxlength="100" autocomplete="off" data-faq-query />

            <div class="mt-6 flex flex-wrap gap-2" role="group" aria-label="Filter by category">
                <button type="button" class="nrn-toggle-btn" data-faq-category="" aria-pressed="true">All</button>
                @foreach ($categories as $slug => $label)
                    <button type="button" class="nrn-toggle-btn" data-faq-category="{{ $slug }}" aria-pressed="false">{{ $label }}</button>
                @endforeach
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
