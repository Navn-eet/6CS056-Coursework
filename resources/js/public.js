/**
 * Public website behaviour: billing toggle, unit slider, FAQ live search and the
 * async contact form. Each feature is a no-op when its root element is absent.
 *
 * Called by app.js once window.NRN is set and form drafts are bound.
 * Text is always written with textContent, never innerHTML.
 */

const BILLING_KEY = 'nrn.billing';
const BILLING_MODES = ['monthly', 'yearly'];
const SEARCH_DEBOUNCE_MS = 250;
const CONTACT_DRAFT_KEY = 'contact-enquiry';

export function initPublic() {
    initBilling();
    initUnitSlider();
    initFaqSearch();
    initContactForm();
}

/* ---------- Billing toggle ---------- */

function initBilling() {
    const roots = document.querySelectorAll('[data-pricing]');

    if (roots.length === 0) {
        return;
    }

    const { storage } = window.NRN.device;
    const stored = storage.get(BILLING_KEY);
    const initial = BILLING_MODES.includes(stored) ? stored : 'monthly';

    roots.forEach((root) => {
        const buttons = root.querySelectorAll('[data-billing]');

        const apply = (mode) => {
            buttons.forEach((button) => {
                button.setAttribute('aria-pressed', String(button.dataset.billing === mode));
            });

            root.querySelectorAll('[data-price], [data-period]').forEach((element) => {
                element.textContent = element.dataset[mode] ?? element.textContent;
            });
        };

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                const mode = button.dataset.billing;

                if (!BILLING_MODES.includes(mode)) {
                    return;
                }

                storage.set(BILLING_KEY, mode);
                apply(mode);
            });
        });

        apply(initial);
    });
}

/* ---------- Unit slider ---------- */

function initUnitSlider() {
    const slider = document.querySelector('[data-unit-slider]');

    if (!(slider instanceof HTMLInputElement)) {
        return;
    }

    const scope = slider.closest('[data-pricing]') ?? document;
    const output = scope.querySelector('[data-unit-value]');
    const recommendation = scope.querySelector('[data-unit-recommendation]');
    const plans = Array.from(scope.querySelectorAll('[data-plan]'));

    const update = () => {
        const units = Number(slider.value);
        let picked = false;

        // The first plan in DOM order whose limit is unlimited (empty) or covers the units.
        plans.forEach((plan) => {
            const limit = plan.dataset.maxUnits ?? '';
            const isRecommended = !picked && (limit === '' || Number(limit) >= units);

            picked = picked || isRecommended;
            plan.dataset.recommended = String(isRecommended);
        });

        if (output) {
            output.textContent = String(units);
        }

        if (recommendation) {
            const plan = plans.find((candidate) => candidate.dataset.recommended === 'true');

            recommendation.textContent = plan
                ? `Recommended for ${units} units: ${plan.dataset.planName}.`
                : `No standard plan covers ${units} units. Contact us for a custom plan.`;
        }
    };

    slider.addEventListener('input', update);
    update();
}

/* ---------- FAQ live search ---------- */

function buildFaq(faq) {
    const details = document.createElement('details');
    details.className = 'nrn-faq';

    const summary = document.createElement('summary');
    summary.className = 'nrn-faq-q';

    const question = document.createElement('span');
    question.textContent = faq.question;

    const plus = document.createElement('span');
    plus.className = 'nrn-faq-plus';
    plus.setAttribute('aria-hidden', 'true');
    plus.textContent = '+';

    summary.append(question, plus);

    const body = document.createElement('div');
    body.className = 'nrn-faq-a';

    const paragraph = document.createElement('p');
    paragraph.textContent = faq.answer;

    body.append(paragraph);
    details.append(summary, body);

    return details;
}

function initFaqSearch() {
    const root = document.querySelector('[data-faq-search]');

    if (!root) {
        return;
    }

    const { ria } = window.NRN;
    const endpoint = root.dataset.endpoint;
    const input = root.querySelector('[data-faq-query]');
    const categoryButtons = root.querySelectorAll('[data-faq-category]');
    const status = root.querySelector('[data-faq-status]');
    const results = root.querySelector('[data-faq-results]');

    if (!endpoint || !input || !status || !results) {
        return;
    }

    let category = '';
    let sequence = 0;
    let controller = null;
    let timer = null;

    async function search() {
        controller?.abort();
        controller = new AbortController();

        const current = ++sequence;
        const url = new URL(endpoint, window.location.href);

        url.searchParams.set('q', input.value.trim());

        if (category) {
            url.searchParams.set('category', category);
        }

        status.textContent = 'Searching...';

        const response = await ria.getJson(url.href, { signal: controller.signal });

        // Discard responses that were superseded by a newer search.
        if (current !== sequence || response.aborted) {
            return;
        }

        if (!response.ok || !Array.isArray(response.data?.data)) {
            results.replaceChildren();
            status.textContent = 'We could not load the questions. Please try again.';

            return;
        }

        const faqs = response.data.data;

        results.replaceChildren(...faqs.map(buildFaq));
        status.textContent = faqs.length === 0
            ? 'No questions match your search.'
            : `${faqs.length} ${faqs.length === 1 ? 'question' : 'questions'} found.`;
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(search, SEARCH_DEBOUNCE_MS);
    });

    categoryButtons.forEach((button) => {
        button.addEventListener('click', () => {
            category = button.dataset.faqCategory ?? '';

            categoryButtons.forEach((other) => {
                other.setAttribute('aria-pressed', String(other === button));
            });

            clearTimeout(timer);
            search();
        });
    });
}

/* ---------- Contact form ---------- */

function errorIdFor(control) {
    return `${control.id}-error`;
}

function clearFieldErrors(form) {
    form.querySelectorAll('[aria-invalid]').forEach((control) => {
        control.removeAttribute('aria-invalid');

        if (control.getAttribute('aria-describedby') === errorIdFor(control)) {
            control.removeAttribute('aria-describedby');
        }
    });

    form.querySelectorAll('[data-field-error]').forEach((node) => {
        node.textContent = '';
        node.hidden = true;
    });
}

/** Shows the message under the control; returns false when no control matches the field name. */
function showFieldError(form, name, message) {
    const control = form.elements.namedItem(name);

    if (!(control instanceof HTMLElement) || !control.id) {
        return false;
    }

    const id = errorIdFor(control);
    let node = document.getElementById(id);

    if (!node) {
        node = document.createElement('p');
        node.id = id;
        node.dataset.fieldError = '';
        node.className = 'mt-1 text-sm text-coral';
        control.insertAdjacentElement('afterend', node);
    }

    node.textContent = message;
    node.hidden = false;

    control.setAttribute('aria-invalid', 'true');
    control.setAttribute('aria-describedby', id);

    return true;
}

function initContactForm() {
    const form = document.querySelector('[data-contact-form]');

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const { ria, device } = window.NRN;
    const button = form.querySelector('[type="submit"]');
    const status = form.querySelector('[data-form-status]');

    const fail = (message) => {
        device.drafts.save(CONTACT_DRAFT_KEY, form);

        if (status) {
            status.textContent = message;
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        // Build the payload before the button is disabled.
        const body = new FormData(form);

        if (status) {
            status.textContent = 'Sending your enquiry...';
        }

        const response = await ria.withLoading(button, () => ria.postForm(form.action, body));

        clearFieldErrors(form);

        if (response.status === 201) {
            if (status) {
                status.textContent = response.data.message;
            }

            form.reset();
            device.drafts.clear(CONTACT_DRAFT_KEY);

            return;
        }

        if (response.status === 422) {
            // Errors that match no control are reported in the status line instead.
            let unmatched = null;

            for (const [name, messages] of Object.entries(response.errors ?? {})) {
                if (!showFieldError(form, name, messages[0])) {
                    unmatched ??= messages[0];
                }
            }

            fail(unmatched ?? 'Please correct the highlighted fields.');

            return;
        }

        if (response.status === 429) {
            fail('Too many enquiries were sent from this connection. Please wait a minute and try again.');

            return;
        }

        if (response.status === 419) {
            fail('Your session has expired. Refresh the page and send your enquiry again.');

            return;
        }

        const firstError = Object.values(response.errors ?? {}).flat()[0];

        fail(firstError ?? 'Your enquiry could not be sent. Please try again.');
    });
}
