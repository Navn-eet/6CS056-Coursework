<form data-contact-form data-draft-key="contact-enquiry" method="POST" action="{{ route('public.contact.store') }}" novalidate class="space-y-5">
    @csrf

    <p data-form-status aria-live="polite" class="text-sm text-success-strong">{{ session('success') }}</p>

    <x-form-input name="name" id="contact-name" label="Full name" autocomplete="name" required />

    <x-form-input name="email" id="contact-email" type="email" label="Email address" autocomplete="email" required />

    <x-form-select name="category" id="contact-category" label="Category" :options="$categories" :value="$category ?? ''" required />

    <x-form-input name="subject" id="contact-subject" label="Subject" :value="$subject ?? ''" required />

    <x-form-textarea name="message" id="contact-message" label="Message" rows="6" required />

    <x-button type="submit" variant="primary">Send enquiry</x-button>
</form>
