/**
 * Browser storage helpers: localStorage (theme, sidebar, generic values),
 * sessionStorage (form drafts), and the theme and sidebar state machines.
 *
 * Never store secrets or credentials through these helpers.
 */

export const THEME_KEY = 'nrn.theme';
export const SIDEBAR_KEY = 'nrn.sidebar';
export const DRAFT_PREFIX = 'nrn.draft.';

const THEMES = ['light', 'dark'];
const SIDEBAR_MODES = ['expanded', 'rail', 'closed'];
const DESKTOP_QUERY = '(min-width: 1024px)';
const SKIPPED_INPUT_TYPES = ['password', 'file', 'hidden', 'submit', 'button', 'reset', 'image'];
const SKIPPED_FIELD_NAMES = ['_token'];

const root = () => document.documentElement;

function isDesktop() {
    return window.matchMedia(DESKTOP_QUERY).matches;
}

export const storage = {
    get(key, fallback = null) {
        try {
            const value = window.localStorage.getItem(key);

            return value === null ? fallback : value;
        } catch {
            return fallback;
        }
    },

    set(key, value) {
        try {
            window.localStorage.setItem(key, String(value));

            return true;
        } catch {
            return false;
        }
    },

    remove(key) {
        try {
            window.localStorage.removeItem(key);

            return true;
        } catch {
            return false;
        }
    },
};

const session = {
    get(key) {
        try {
            return window.sessionStorage.getItem(key);
        } catch {
            return null;
        }
    },

    set(key, value) {
        try {
            window.sessionStorage.setItem(key, value);

            return true;
        } catch {
            return false;
        }
    },

    remove(key) {
        try {
            window.sessionStorage.removeItem(key);
        } catch {
            // Storage unavailable: nothing to clear.
        }
    },
};

/* ---------- Drafts (sessionStorage) ---------- */

function isDraftable(field) {
    if (!field.name || field.disabled) {
        return false;
    }

    if (SKIPPED_FIELD_NAMES.includes(field.name)) {
        return false;
    }

    if (field.hasAttribute('data-no-draft') || isSensitive(field)) {
        return false;
    }

    return !SKIPPED_INPUT_TYPES.includes(field.type);
}

/** Credentials, one-time codes and card details, whatever the input type. */
function isSensitive(field) {
    return (field.getAttribute('autocomplete') || '')
        .toLowerCase()
        .split(/\s+/)
        .some((token) => token.endsWith('-password') || token === 'one-time-code' || token.startsWith('cc-'));
}

function collect(form) {
    const values = {};

    for (const field of form.elements) {
        if (!isDraftable(field)) {
            continue;
        }

        if (field.type === 'checkbox') {
            values[field.name] = values[field.name] || [];

            if (field.checked) {
                values[field.name].push(field.value);
            }
        } else if (field.type === 'radio') {
            if (field.checked) {
                values[field.name] = field.value;
            } else {
                values[field.name] ??= null;
            }
        } else if (field.type === 'select-multiple') {
            values[field.name] = Array.from(field.selectedOptions, (option) => option.value);
        } else {
            values[field.name] = field.value;
        }
    }

    return values;
}

// Text-like fields that the server may have pre-filled (old input or defaults) are
// only overwritten by a draft while they still hold their rendered value.
const TEXT_LIKE_TYPES = ['text', 'email', 'search', 'tel', 'url', 'number', 'date', 'textarea'];

function isPristine(field) {
    const textLike = field.tagName === 'TEXTAREA' || TEXT_LIKE_TYPES.includes(field.type);

    return textLike ? field.value === field.defaultValue : true;
}

function restore(form, key) {
    const raw = session.get(DRAFT_PREFIX + key);

    if (!raw) {
        return;
    }

    let values;

    try {
        values = JSON.parse(raw);
    } catch {
        session.remove(DRAFT_PREFIX + key);

        return;
    }

    if (!values || typeof values !== 'object') {
        return;
    }

    for (const field of form.elements) {
        if (!isDraftable(field) || field.hasAttribute('data-server-value') || !(field.name in values) || !isPristine(field)) {
            continue;
        }

        const saved = values[field.name];

        if (field.type === 'checkbox') {
            field.checked = Array.isArray(saved) && saved.includes(field.value);
        } else if (field.type === 'radio') {
            field.checked = saved === field.value;
        } else if (field.type === 'select-multiple') {
            const selected = Array.isArray(saved) ? saved : [];

            for (const option of field.options) {
                option.selected = selected.includes(option.value);
            }
        } else if (typeof saved === 'string') {
            field.value = saved;
        }
    }
}

export const drafts = {
    save(key, form) {
        return session.set(DRAFT_PREFIX + key, JSON.stringify(collect(form)));
    },

    restore(key, form) {
        restore(form, key);
    },

    clear(key) {
        session.remove(DRAFT_PREFIX + key);
    },

    /**
     * Restores any saved draft into the form, saves on every edit, and clears
     * the draft when the form is submitted (the server re-renders old input).
     */
    bind(form) {
        const key = form.dataset.draftKey;

        if (!key) {
            return;
        }

        restore(form, key);

        const save = () => drafts.save(key, form);

        form.addEventListener('input', save);
        form.addEventListener('change', save);
        // Contact forms clear their draft only after the server confirms the enquiry (public.js).
        form.addEventListener('submit', () => {
            if (!form.hasAttribute('data-contact-form')) {
                drafts.clear(key);
            }
        });
    },
};

/* ---------- Theme ---------- */

let themeSwitchTimer = null;

function applyTheme(mode) {
    root().classList.toggle('dark', mode === 'dark');

    document.querySelectorAll('[data-theme-toggle]').forEach((control) => {
        control.setAttribute('aria-pressed', String(mode === 'dark'));
    });
}

export const theme = {
    current() {
        return root().classList.contains('dark') ? 'dark' : 'light';
    },

    init() {
        const mode = storage.get(THEME_KEY) === 'dark' ? 'dark' : 'light';

        applyTheme(mode);

        return mode;
    },

    set(mode) {
        if (!THEMES.includes(mode)) {
            return false;
        }

        applyTheme(mode);
        storage.set(THEME_KEY, mode);

        return true;
    },

    toggle() {
        const next = theme.current() === 'dark' ? 'light' : 'dark';

        clearTimeout(themeSwitchTimer);
        document.documentElement.classList.add('nrn-theme-switching');

        theme.set(next);

        themeSwitchTimer = setTimeout(() => {
            document.documentElement.classList.remove('nrn-theme-switching');
            themeSwitchTimer = null;
        }, 160);

        return next;
    },
};

/* ---------- Sidebar ---------- */

function applySidebar(mode) {
    root().dataset.sidebar = mode;

    const panel = document.getElementById('app-sidebar');

    if (panel) {
        // Desktop: only `closed` hides the sidebar. Mobile: only `expanded` shows the drawer.
        panel.inert = isDesktop() ? mode === 'closed' : mode !== 'expanded';
    }

    document.querySelectorAll('[data-sidebar-mode]:not([aria-controls])').forEach((control) => {
        control.setAttribute('aria-pressed', String(control.dataset.sidebarMode === mode));
    });

    document.querySelectorAll('[aria-controls="app-sidebar"]').forEach((control) => {
        control.setAttribute('aria-expanded', String(Boolean(panel) && !panel.inert));
    });
}

let drawerOpener = null;

/** The toolbar control that reopens the drawer, used when no opener was recorded (e.g. restored after reload). */
function reopenControl(panel) {
    return Array.from(document.querySelectorAll('[data-sidebar-mode="expanded"]'))
        .find((control) => !panel.contains(control)) ?? null;
}

export const sidebar = {
    current() {
        return root().dataset.sidebar || null;
    },

    init() {
        const stored = storage.get(SIDEBAR_KEY);
        const mode = SIDEBAR_MODES.includes(stored) ? stored : (isDesktop() ? 'expanded' : 'closed');

        applySidebar(mode);

        window.matchMedia(DESKTOP_QUERY).addEventListener('change', () => {
            applySidebar(sidebar.current() || 'closed');
        });

        return mode;
    },

    /** `trigger` is the sidebar control that was activated; it receives focus back when the drawer closes. */
    setMode(mode, trigger = null) {
        if (!SIDEBAR_MODES.includes(mode)) {
            return false;
        }

        const panel = document.getElementById('app-sidebar');
        const active = document.activeElement;
        // Read before applying: making the drawer inert drops its focus.
        const hadFocus = Boolean(panel && panel.contains(active));

        applySidebar(mode);
        storage.set(SIDEBAR_KEY, mode);

        if (panel && !isDesktop()) {
            if (mode === 'expanded') {
                // A drawer control is not an opener; without a trigger the toolbar fallback is used on close.
                drawerOpener = trigger && !panel.contains(trigger) ? trigger : null;
                panel.querySelector('[data-sidebar-mode="closed"]')?.focus();
            } else if (hadFocus) {
                const returnTo = drawerOpener?.isConnected ? drawerOpener : reopenControl(panel);

                drawerOpener = null;
                returnTo?.focus();
            }
        }

        return true;
    },
};

export default { storage, drafts, theme, sidebar };
