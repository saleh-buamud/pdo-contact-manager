// assets/js/dom.js - DOM helpers and renderers
// Small helpers responsible for rendering HTML snippets and updating the DOM.
import { escapeHtml } from './utils.js';

// renderRow: returns a table row HTML for a contact object
export function renderRow(c) {
    return `<tr data-id="${c.id}">
    <td class="fw-semibold">${escapeHtml(c.name)}</td>
    <td>${escapeHtml(c.email)}</td>
    <td>${escapeHtml(c.phone)}</td>
        <td class="text-muted small">${escapeHtml(c.created_at)}</td>
        <td class="text-end">
            <button class="btn btn-sm btn-outline-primary btn-edit me-1" data-i18n="edit">تعديل</button>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-i18n="delete">حذف</button>
        </td>
  </tr>`;
}

// showAlert: injects a Bootstrap alert into the provided container element
export function showAlert(container, message, type = 'success') {
    container.innerHTML = `<div class="alert alert-${type} alert-dismissible" role="alert">${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
}

// setLoading: simple helper to toggle a loading spinner element
export function setLoading(el, visible) { el.style.display = visible ? 'flex' : 'none'; }

// showConfirm: shows a bootstrap confirm modal and returns a Promise<boolean>
export function showConfirm(message = 'Are you sure?', options = {}) {
    // Create a lightweight API around the modal in the page (assumes #confirmModal exists)
    const modalEl = document.getElementById('confirmModal');
    if (!modalEl) {
        // fallback to native confirm when modal not present
        return Promise.resolve(confirm(message));
    }

    const modal = new bootstrap.Modal(modalEl);
    // set message if provided
    const body = modalEl.querySelector('.modal-body');
    if (body && message) body.textContent = message;

    return new Promise(resolve => {
        const btn = modalEl.querySelector('#confirmBtn');
        const onConfirm = () => { resolve(true); cleanup(); };
        const onHide = () => { resolve(false); cleanup(); };

        function cleanup() {
            if (btn) btn.removeEventListener('click', onConfirm);
            modalEl.removeEventListener('hidden.bs.modal', onHide);
        }

        if (btn) btn.addEventListener('click', onConfirm);
        modalEl.addEventListener('hidden.bs.modal', onHide);
        modal.show();
    });
}
