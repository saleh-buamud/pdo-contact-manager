// assets/js/api.js - data layer for contacts API
// Functions here call the server API and return parsed JSON.
// listContacts returns an object with shape: { items: [...], total, page, per_page, total_pages }
async function requestJson(url, opts = {}) {
    // Ensure we accept JSON responses; for POST/PUT also send JSON content-type.
    opts.headers = Object.assign({ 'Accept': 'application/json' }, opts.headers || {});
    if (opts.body && !(opts.body instanceof FormData)) {
        opts.headers['Content-Type'] = 'application/json';
    }

    const res = await fetch(url, opts);
    const text = await res.text();
    let json = null;
    try { json = text ? JSON.parse(text) : null; } catch (e) { json = null; }

    if (!res.ok) {
        const serverMsg = json && json.error ? json.error : (text || res.statusText);
        throw new Error(`HTTP ${res.status}: ${serverMsg}`);
    }
    if (json === null) throw new Error('Invalid JSON response from server');
    return json;
}

export async function listContacts({ q = '', page = 1, per_page = 10 } = {}) {
    const params = new URLSearchParams({ action: 'list', q, page, per_page });
    return requestJson('api.php?' + params.toString());
}

export async function createContact(payload) {
    return requestJson('api.php?action=create', { method: 'POST', body: JSON.stringify(payload) });
}

export async function updateContact(payload) {
    return requestJson('api.php?action=update', { method: 'PUT', body: JSON.stringify(payload) });
}

export async function deleteContact(id) {
    return requestJson('api.php?action=delete&id=' + encodeURIComponent(id), { method: 'DELETE' });
}
