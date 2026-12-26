/**
 * Public website behaviour: header compact-on-scroll, the triple-dot navigation
 * menu, billing toggle, unit slider, FAQ accordion and live search, and the
 * async contact form. Each feature is a no-op when its root element is absent.
 *
 * Called by app.js once window.NRN is set and form drafts are bound.
 * Text is always written with textContent, never innerHTML.
 */

const BILLING_KEY = 'nrn.billing';
const BILLING_MODES = ['monthly', 'yearly'];
const SEARCH_DEBOUNCE_MS = 250;
const CONTACT_DRAFT_KEY = 'contact-enquiry';
const COMPACT_HEADER_OFFSET = 40;

export function initPublic() {
    initHeader();
    initBilling();
    initUnitSlider();
    initFaqAccordion();
    initFaqSearch();
    initLegalTabs();
    initContactForm();
}

/** Short fade-up for swapped content containers. Callers never pass the page heading. */
function animateIn(element) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    element.getAnimations().forEach((animation) => animation.cancel());
    element.animate(
        [{ opacity: 0, transform: 'translateY(8px)' }, { opacity: 1, transform: 'translateY(0)' }],
        { duration: 240, easing: 'cubic-bezier(0.33, 1, 0.68, 1)' },
    );
}

/* ---------- Header ---------- */

function initHeader() {
    const header = document.getElementById('site-header');

    if (header) {
        const syncHeader = () => {
            header.classList.toggle('compact', window.scrollY > COMPACT_HEADER_OFFSET);
        };

        syncHeader();
        window.addEventListener('scroll', syncHeader, { passive: true });
    }

    // The menu is a native disclosure; scripts only add closing with Escape, an outside click or a link.
    const menu = document.getElementById('more-menu');
    const summary = menu?.querySelector('summary');

    if (!summary) {
        return;
    }

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.open = false;
        });
    });

    document.addEventListener('click', (event) => {
        if (!menu.open || menu.contains(event.target)) {
            return;
        }

        menu.open = false;

        // Focus returns to the toggle unless the click itself moved focus to another control.
        const control = document.activeElement?.closest('a[href], button, input, select, textarea, summary');

        if (!control || menu.contains(control)) {
            summary.focus({ preventScroll: true });
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.open) {
            menu.open = false;
            summary.focus();
        }
    });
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

            root.querySelectorAll('[data-price], [data-period], [data-included-note]').forEach((element) => {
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
    // An unlimited plan (empty limit) never runs out of units.
    const limitOf = (plan) => (plan.dataset.maxUnits ? Number(plan.dataset.maxUnits) : Infinity);

    const update = () => {
        const units = Number(slider.value);
        const yearly = scope.querySelector('[data-billing][aria-pressed="true"]')?.dataset.billing === 'yearly';
        const covering = plans.filter((plan) => limitOf(plan) >= units);

        // The first plan in list order that covers the units; null when none does.
        const recommended = covering[0] ?? null;

        // The badge follows the recommendation; featured card styling is left to the markup.
        plans.forEach((plan) => {
            const badge = plan.querySelector('[data-plan-badge]');

            if (badge) {
                badge.hidden = plan !== recommended;
            }

            const base = Number(yearly ? plan.dataset.yearlyNpr : plan.dataset.monthlyNpr);
            // Per-unit plans charge the base price for the included units plus a rate for each unit above them.
            const perUnit = Boolean(plan.dataset.includedUnits);
            const included = Number(plan.dataset.includedUnits);
            const extra = Number(yearly ? plan.dataset.extraYearlyNpr : plan.dataset.extraMonthlyNpr);
            const shown = perUnit ? base + Math.max(0, units - included) * extra : base;
            const over = units > limitOf(plan);
            const estimate = plan.querySelector('[data-plan-estimate]');

            plan.classList.toggle('price-card--over', over);

            if (estimate) {
                estimate.textContent = over
                    ? `Up to ${plan.dataset.maxUnits} units${covering.length > 0 ? ` — upgrade to ${recommended.dataset.planName}` : ''}`
                    : `~Rs. ${Math.round((yearly ? shown / 12 : shown) / units).toLocaleString('en-US')} / unit`;
            }

            if (perUnit) {
                const price = plan.querySelector('[data-price]');
                const note = plan.querySelector('[data-plan-extended]');

                if (price) {
                    price.textContent = `Rs. ${shown.toLocaleString('en-US')}`;
                }

                if (note) {
                    note.hidden = units <= included;
                    note.textContent = `Estimated for ${units} units · base Rs. ${base.toLocaleString('en-US')}`;
                }
            }
        });

        if (output) {
            output.textContent = `${units} units`;
        }

        if (recommendation) {
            recommendation.textContent = covering.length > 0
                ? `Recommended: ${recommended.dataset.planName}`
                : 'Contact us for a custom plan';
        }
    };

    slider.addEventListener('input', update);
    // initBilling registers its click handler first, so aria-pressed is already updated when update runs.
    scope.querySelectorAll('[data-billing]').forEach((button) => button.addEventListener('click', update));
    update();
}

/* ---------- FAQ accordion ---------- */

/** Keeps data-open in step with each item and lets only one item in a list stay open. */
function initFaqAccordion() {
    document.addEventListener('toggle', (event) => {
        const item = event.target;

        if (!(item instanceof HTMLDetailsElement) || !item.classList.contains('faq-item')) {
            return;
        }

        item.dataset.open = String(item.open);

        if (!item.open) {
            return;
        }

        item.parentElement?.querySelectorAll(':scope > details.faq-item').forEach((sibling) => {
            if (sibling !== item && sibling.open) {
                sibling.open = false;
            }
        });
    }, true);
}

/* ---------- FAQ live search ---------- */

function buildFaq(faq, index) {
    const details = document.createElement('details');
    const isFirst = index === 0;

    details.className = 'faq-item';
    details.dataset.open = String(isFirst);
    details.open = isFirst;

    const summary = document.createElement('summary');
    summary.className = 'faq-q';

    const left = document.createElement('span');
    left.className = 'faq-q-left';

    const number = document.createElement('span');
    number.className = 'faq-num';
    number.textContent = String(index + 1).padStart(2, '0');

    const question = document.createElement('span');
    question.textContent = faq.question;

    left.append(number, question);

    const plus = document.createElement('span');
    plus.className = 'faq-plus';
    plus.setAttribute('aria-hidden', 'true');
    plus.textContent = '+';

    summary.append(left, plus);

    const body = document.createElement('div');
    body.className = 'faq-a';
    body.textContent = faq.answer;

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
    const filterToggle = root.querySelector('[data-faq-filter-toggle]');
    const filterPanel = root.querySelector('[data-faq-filter-panel]');
    const filterLabel = root.querySelector('[data-faq-filter-label]');

    if (!endpoint || !input || !status || !results) {
        return;
    }

    let category = '';
    let sequence = 0;
    let controller = null;
    let timer = null;
    let animateResults = false;

    // Below lg the category pills sit behind a toggle button; at lg and above the panel is always shown.
    const setFilterOpen = (open) => {
        filterToggle.setAttribute('aria-expanded', String(open));
        filterPanel.classList.toggle('hidden', !open);
    };

    if (filterToggle && filterPanel) {
        filterToggle.addEventListener('click', () => {
            setFilterOpen(filterToggle.getAttribute('aria-expanded') !== 'true');
        });

        filterPanel.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && filterToggle.getAttribute('aria-expanded') === 'true') {
                setFilterOpen(false);
                filterToggle.focus();
            }
        });
    }

    // Any change makes the in-flight request stale at once, before the debounce starts.
    function cancelPending() {
        controller?.abort();
        controller = null;
        sequence += 1;
    }

    async function search() {
        cancelPending();

        const current = sequence;
        const pending = new AbortController();

        controller = pending;

        const url = new URL(endpoint, window.location.href);

        url.searchParams.set('q', input.value.trim());

        if (category) {
            url.searchParams.set('category', category);
        }

        status.textContent = 'Searching...';

        const response = await ria.getJson(url.href, { signal: pending.signal });

        // Discard responses that were superseded by a newer change.
        if (current !== sequence || response.aborted) {
            return;
        }

        if (!response.ok || !Array.isArray(response.data?.data)) {
            results.replaceChildren();
            status.textContent = 'We could not load the questions. Please try again.';

            return;
        }

        const faqs = response.data.data;

        results.replaceChildren(...faqs.map((faq, index) => buildFaq(faq, index)));

        if (animateResults) {
            animateResults = false;
            animateIn(results);
        }

        status.textContent = faqs.length === 0
            ? 'No questions match your search.'
            : `${faqs.length} ${faqs.length === 1 ? 'question' : 'questions'} found.`;
    }

    input.addEventListener('input', () => {
        cancelPending();
        clearTimeout(timer);
        timer = setTimeout(search, SEARCH_DEBOUNCE_MS);
    });

    categoryButtons.forEach((button) => {
        button.addEventListener('click', () => {
            category = button.dataset.faqCategory ?? '';

            categoryButtons.forEach((other) => {
                other.setAttribute('aria-pressed', String(other === button));
            });

            if (filterLabel) {
                filterLabel.textContent = button.textContent.trim();
            }

            animateResults = true;
            clearTimeout(timer);
            search();
        });
    });
}

/* ---------- Legal tabs ---------- */

function buildLegalSection(section) {
    const wrapper = document.createElement('div');
    const heading = document.createElement('h2');
    const paragraph = document.createElement('p');

    heading.className = 'font-tight text-lg font-semibold text-ink';
    heading.textContent = section.heading;
    paragraph.className = 'mt-2';
    paragraph.textContent = section.body;

    wrapper.append(heading, paragraph);

    return wrapper;
}

function isLegalPage(data) {
    return typeof data?.slug === 'string'
        && typeof data.title === 'string'
        && typeof data.summary === 'string'
        && Array.isArray(data.sections);
}

/** Switches legal pages in place. The real hrefs stay, so modified clicks and failed loads use normal navigation. */
function initLegalTabs() {
    const nav = document.querySelector('[data-legal-tabs]');
    const title = document.querySelector('[data-legal-title]');
    const summary = document.querySelector('[data-legal-summary]');
    const sections = document.querySelector('[data-legal-sections]');

    if (!nav || !title || !summary || !sections) {
        return;
    }

    const { ria } = window.NRN;
    const links = Array.from(nav.querySelectorAll('[data-legal-slug]'));
    let sequence = 0;
    let controller = null;

    // Resolves to 'rendered', 'stale' (superseded by a newer load) or 'failed'.
    async function load(url, push) {
        controller?.abort();

        const pending = new AbortController();
        const current = sequence + 1;

        sequence = current;
        controller = pending;

        const response = await ria.getJson(url, { signal: pending.signal });

        if (current !== sequence) {
            return 'stale';
        }

        if (!response.ok || !isLegalPage(response.data)) {
            return 'failed';
        }

        const page = response.data;

        document.title = page.title;
        title.textContent = page.title;
        summary.textContent = page.summary;

        links.forEach((link) => {
            if (link.dataset.legalSlug === page.slug) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });

        sections.replaceChildren(...page.sections.map(buildLegalSection));
        animateIn(sections);

        if (push && url !== window.location.href) {
            history.pushState({ slug: page.slug }, '', url);
        }

        return 'rendered';
    }

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();

            load(link.href, true).then((result) => {
                if (result === 'failed') {
                    window.location.assign(link.href);
                }
            });
        });
    });

    window.addEventListener('popstate', () => {
        load(window.location.href, false).then((result) => {
            if (result === 'failed') {
                window.location.reload();
            }
        });
    });
}

/* ---------- Contact form ---------- */

function errorIdFor(control) {
    return `${control.id}-error`;
}

function describedByTokens(control) {
    return (control.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
}

function setDescribedByTokens(control, tokens) {
    if (tokens.length > 0) {
        control.setAttribute('aria-describedby', tokens.join(' '));
    } else {
        control.removeAttribute('aria-describedby');
    }
}

function hideErrorNode(node) {
    node.textContent = '';
    node.hidden = true;
}

/** Clears the error nodes of a previous submit, server-rendered or script-built. Unrelated describedby ids stay. */
function clearFieldErrors(form) {
    for (const control of form.elements) {
        if (!control.id) {
            continue;
        }

        const id = errorIdFor(control);
        const node = document.getElementById(id);

        if (node) {
            hideErrorNode(node);
        }

        const tokens = describedByTokens(control);

        if (tokens.includes(id)) {
            setDescribedByTokens(control, tokens.filter((token) => token !== id));
        }
    }

    form.querySelectorAll('[aria-invalid]').forEach((control) => {
        control.removeAttribute('aria-invalid');
    });

    form.querySelectorAll('.field-error').forEach(hideErrorNode);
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
        node.className = 'field-error';
        control.insertAdjacentElement('afterend', node);
    }

    node.textContent = message;
    node.hidden = false;

    control.setAttribute('aria-invalid', 'true');

    const tokens = describedByTokens(control);

    if (!tokens.includes(id)) {
        tokens.push(id);
    }

    setDescribedByTokens(control, tokens);

    return true;
}

/** readOnly keeps text fields in the request; disabled drops the select from drafts, so it is re-enabled as soon as the request ends. */
function setFieldsLocked(form, locked) {
    form.querySelectorAll('input[type="text"], input[type="email"], textarea').forEach((field) => {
        field.readOnly = locked;
    });

    form.querySelectorAll('select').forEach((field) => {
        field.disabled = locked;
    });
}

/** Success needs the 201 status and the message and reference the endpoint returns. */
function isConfirmed(response) {
    return response.ok
        && response.status === 201
        && typeof response.data?.message === 'string'
        && typeof response.data?.reference_code === 'string';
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

    let sending = false;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (sending) {
            return;
        }

        sending = true;

        // Build the payload before the fields are locked.
        const body = new FormData(form);

        if (status) {
            status.textContent = 'Sending your enquiry...';
        }

        setFieldsLocked(form, true);

        let response;

        try {
            response = await ria.withLoading(button, () => ria.postForm(form.action, body));
        } finally {
            setFieldsLocked(form, false);
            sending = false;
        }

        clearFieldErrors(form);

        if (isConfirmed(response)) {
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
