@php
    $defaultCategory = is_string($category ?? null) ? $category : '';
    $defaultSubject = is_string($subject ?? null) ? $subject : '';
    $oldName = is_string(old('name')) ? old('name') : '';
    $oldEmail = is_string(old('email')) ? old('email') : '';
    $oldCategory = is_string(old('category')) ? old('category') : $defaultCategory;
    $oldSubject = is_string(old('subject')) ? old('subject') : $defaultSubject;
    $oldMessage = is_string(old('message')) ? old('message') : '';
    $hasOldInput = session()->hasOldInput();
    $categoryPrefilled = $defaultCategory !== '' && request()->query('category') === $defaultCategory;
    $subjectPrefilled = $defaultSubject !== '';
@endphp
<form class="contact-card" data-contact-form data-draft-key="contact-enquiry" method="POST" action="{{ route('public.contact.store') }}" novalidate>
    @csrf

    <h3 class="contact-title">Still have questions? Contact us</h3>
    <p class="contact-sub">Tell us about your portfolio and our onboarding team will follow up.</p>

    <div class="contact-row">
        <div>
            <label for="contact-name" class="sr-only">Full name</label>
            <input type="text" class="contact-input" id="contact-name" name="name" value="{{ $oldName }}" placeholder="Full name" autocomplete="name" required @if ($hasOldInput) data-server-value @endif @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror>
            @error('name')
                <p class="field-error" id="contact-name-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="contact-email" class="sr-only">Work email</label>
            <input type="email" class="contact-input" id="contact-email" name="email" value="{{ $oldEmail }}" placeholder="Work email" autocomplete="email" required @if ($hasOldInput) data-server-value @endif @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror>
            @error('email')
                <p class="field-error" id="contact-email-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <label for="contact-category" class="sr-only">Category</label>
    <div class="relative">
        <select class="contact-select pr-10" id="contact-category" name="category" required @if ($hasOldInput || $categoryPrefilled) data-server-value @endif @error('category') aria-invalid="true" aria-describedby="contact-category-error" @enderror>
            @foreach ($categories as $slug => $label)
                <option value="{{ $slug }}" @selected((string) $slug === $oldCategory)>{{ $label }}</option>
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
    <input type="text" class="contact-input" id="contact-subject" name="subject" value="{{ $oldSubject }}" placeholder="Subject" required @if ($hasOldInput || $subjectPrefilled) data-server-value @endif @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror>
    @error('subject')
        <p class="field-error" id="contact-subject-error">{{ $message }}</p>
    @enderror

    <label for="contact-message" class="sr-only">Message</label>
    <textarea class="contact-textarea" id="contact-message" name="message" placeholder="Tell us how we can help..." required @if ($hasOldInput) data-server-value @endif @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ $oldMessage }}</textarea>
    @error('message')
        <p class="field-error" id="contact-message-error">{{ $message }}</p>
    @enderror

    <button type="submit" class="contact-submit">Send message</button>
    <p class="contact-status show" data-form-status role="status">{{ session('success') }}</p>
</form>
