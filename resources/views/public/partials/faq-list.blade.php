@foreach ($faqs as $faq)
    <details class="faq-item" data-open="{{ $loop->first ? 'true' : 'false' }}"@if ($loop->first) open @endif>
        <summary class="faq-q">
            <span class="faq-q-left"><span class="faq-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span>{{ $faq->question }}</span></span>
            <span class="faq-plus" aria-hidden="true">+</span>
        </summary>
        <div class="faq-a">{{ $faq->answer }}</div>
    </details>
@endforeach
