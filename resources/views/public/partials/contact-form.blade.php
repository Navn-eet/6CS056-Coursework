<form class="contact-card" data-contact-form data-draft-key="contact-enquiry" method="POST" action="{{ route('public.contact.store') }}" novalidate>
    @csrf

    <h3 class="contact-title">Still have questions? Contact us</h3>
    <p class="contact-sub">Tell us about your portfolio and our onboarding team will follow up.</p>

    <div class="contact-row">
        <div>
            <label for="contact-name" class="sr-only">Full name</label>
            <input type="text" class="contact-input" id="contact-name" name="name" value="{{ old('name') }}" placeholder="Full name" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror>
            @error('name')
                <p class="field-error" id="contact-name-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="contact-email" class="sr-only">Work email</label>
            <input type="email" class="contact-input" id="contact-email" name="email" value="{{ old('email') }}" placeholder="Work email" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror>
            @error('email')
                <p class="field-error" id="contact-email-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <label for="contact-category" class="sr-only">Category</label>
    <div class="relative">
        <select class="contact-select pr-10" id="contact-category" name="category" required @error('category') aria-invalid="true" aria-describedby="contact-category-error" @enderror>
            @foreach ($categories as $slug => $label)
                <option value="{{ $slug }}" @selected((string) $slug === (string) old('category', $category ?? ''))>{{ $label }}</option>
            @endforeach
        </select>
        <svg class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-muted" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
            <path d="m6 8 4 4 4-4" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
    @error('category')
        <p class="field-error" id="contact-category-error">{{ $message }}</p>
    @enderror

    <label for="contact-subject" class="sr-only">Subject</label>
    <input type="text" class="contact-input" id="contact-subject" name="subject" value="{{ old('subject', $subject ?? '') }}" placeholder="Subject" required @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror>
    @error('subject')
        <p class="field-error" id="contact-subject-error">{{ $message }}</p>
    @enderror

    <label for="contact-message" class="sr-only">Message</label>
    <textarea class="contact-textarea" id="contact-message" name="message" placeholder="Tell us how we can help..." required @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ old('message') }}</textarea>
    @error('message')
        <p class="field-error" id="contact-message-error">{{ $message }}</p>
    @enderror

    <button type="submit" class="contact-submit">Send message</button>
    <p class="contact-status show" data-form-status role="status">{{ session('success') }}</p>
</form>
