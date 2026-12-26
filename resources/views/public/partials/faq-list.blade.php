@foreach ($faqs as $faq)
<details class="nrn-faq"><summary class="nrn-faq-q"><span>{{ $faq->question }}</span><span class="nrn-faq-plus" aria-hidden="true">+</span></summary><div class="nrn-faq-a"><p>{{ $faq->answer }}</p></div></details>
@endforeach
