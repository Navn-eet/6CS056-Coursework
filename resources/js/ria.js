/**
 * Fetch helper for JSON endpoints and form posts.
 *
 * Every call resolves (never rejects) to:
 *   { ok: boolean, status: number, data: any, errors: object|null, aborted: boolean }
 * `errors` is Laravel's 422 `errors` map when present, a generic map otherwise,
 * and null on success. `aborted` is true only when an AbortSignal cancelled the call.
 */

const NETWORK_ERROR_MESSAGE = 'The request could not be completed. Check your connection and try again.';

export function csrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');

    return meta ? meta.getAttribute('content') || '' : '';
}

function result({ ok = false, status = 0, data = null, errors = null, aborted = false }) {
    return { ok, status, data, errors, aborted };
}

function encodeBody(body, headers) {
    if (body === undefined || body === null) {
        return undefined;
    }

    if (body instanceof FormData || body instanceof URLSearchParams || typeof body === 'string') {
        return body;
    }

    headers['Content-Type'] = 'application/json';

    return JSON.stringify(body);
}

function parseBody(text) {
    if (!text) {
        return null;
    }

    try {
        return JSON.parse(text);
    } catch {
        return null;
    }
}

export async function request(url, options = {}) {
    const { method = 'GET', body, signal, headers: extraHeaders = {} } = options;
    const verb = String(method).toUpperCase();
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrfToken(),
        ...extraHeaders,
    };

    let payload;

    try {
        payload = encodeBody(body, headers);
    } catch {
        return result({ status: 0, errors: { body: ['The request body could not be encoded.'] } });
    }

    let response;

    try {
        response = await fetch(url, {
            method: verb,
            headers,
            body: verb === 'GET' || verb === 'HEAD' ? undefined : payload,
            signal,
            credentials: 'same-origin',
        });
    } catch (error) {
        if (error && error.name === 'AbortError') {
            return result({ aborted: true });
        }

        return result({ status: 0, errors: { network: [NETWORK_ERROR_MESSAGE] } });
    }

    let data = null;

    try {
        data = parseBody(await response.text());
    } catch {
        data = null;
    }

    if (response.ok) {
        return result({ ok: true, status: response.status, data });
    }

    const errors = data && data.errors ? data.errors : {
        general: [(data && data.message) || `The request failed with status ${response.status}.`],
    };

    return result({ status: response.status, data, errors });
}

export function getJson(url, options = {}) {
    return request(url, { ...options, method: 'GET' });
}

export function postForm(url, form, options = {}) {
    const body = form instanceof HTMLFormElement ? new FormData(form) : form;

    return request(url, { ...options, method: 'POST', body });
}

/**
 * Marks an element busy (aria-busy) and disables it while `task` runs.
 * Re-enables the element afterwards, even when the task throws.
 */
export function setBusy(element, busy) {
    if (!element) {
        return;
    }

    element.setAttribute('aria-busy', String(busy));

    if ('disabled' in element) {
        element.disabled = busy;
    }
}

export async function withLoading(element, task) {
    setBusy(element, true);

    try {
        return await task();
    } finally {
        setBusy(element, false);
    }
}

export default {
    request,
    getJson,
    postForm,
    setBusy,
    withLoading,
    csrfToken,
};
