// assets/js/main.js - orchestrator module
import { listContacts, createContact, updateContact, deleteContact } from './api.js';
import { renderRow, showAlert, setLoading, showConfirm } from './dom.js';
import i18n, { translatePage, initI18n } from './i18n.js';
import { debounce } from './utils.js';

document.addEventListener('DOMContentLoaded', () => {
    const contactsTbody = document.getElementById('contactsTbody');
    const alertPlaceholder = document.getElementById('alertPlaceholder');
    const loadingEl = document.getElementById('loading');
    const searchInput = document.getElementById('searchInput');
    const editModalEl = document.getElementById('editModal');
    const editModal = new bootstrap.Modal(editModalEl);
    const modalTitle = document.getElementById('modalTitle');
    const contactForm = document.getElementById('contactForm');
    const saveBtn = document.getElementById('saveBtn');
    const btnNew = document.getElementById('btnNew');
    const perPageSelect = document.getElementById('perPageSelect');
    const paginationUl = document.getElementById('pagination');

    let currentPage = 1;
    let perPage = parseInt(perPageSelect?.value || '10', 10);
    let currentQuery = '';

    async function fetchAndRender() {
        setLoading(loadingEl, true);
        try {
            const data = await listContacts({ q: currentQuery, page: currentPage, per_page: perPage });
            contactsTbody.innerHTML = data.items.map(renderRow).join('\n');
            attachRowHandlers();
            // translate newly-rendered rows/buttons
            translatePage();
            renderPagination(data.page, data.total_pages, data.total);
        } catch (e) {
            // Show a clearer message from the caught error and log stack for debugging
            console.error('fetchAndRender error', e);
            showAlert(alertPlaceholder, `فشل جلب البيانات: ${e.message}`, 'danger');
        }
        finally { setLoading(loadingEl, false); }
    }

    function attachRowHandlers() {
        document.querySelectorAll('.btn-edit').forEach(btn => btn.addEventListener('click', onEdit));
        document.querySelectorAll('.btn-delete').forEach(btn => btn.addEventListener('click', onDelete));
    }

    function onEdit(e) {
        const tr = e.target.closest('tr');
        const id = tr.dataset.id;
        modalTitle.textContent = 'تعديل';
        document.getElementById('contactId').value = id;
        document.getElementById('name').value = tr.children[0].textContent.trim();
        document.getElementById('email').value = tr.children[1].textContent.trim();
        document.getElementById('phone').value = tr.children[2].textContent.trim();
        editModal.show();
    }

    async function onDelete(e) {
        const tr = e.target.closest('tr');
        const id = tr.dataset.id;
        // showConfirm returns a Promise<boolean>
        const ok = await showConfirm('هل أنت متأكد من حذف هذا السجل؟ هذا الإجراء لا يمكن التراجع عنه.');
        if (!ok) return;
        try {
            await deleteContact(id);
            tr.remove();
            showAlert(alertPlaceholder, 'تم الحذف');
        } catch (err) { showAlert(alertPlaceholder, err.message || 'خطأ', 'danger'); }
    }

    btnNew.addEventListener('click', () => { modalTitle.textContent = 'جديد'; contactForm.reset(); document.getElementById('contactId').value = ''; editModal.show(); });

    perPageSelect?.addEventListener('change', () => { perPage = parseInt(perPageSelect.value, 10) || 10; currentPage = 1; fetchAndRender(); });

    // debounce search input to avoid firing requests on every keystroke
    const debouncedSearch = debounce(() => {
        currentQuery = (searchInput.value || '').trim();
        currentPage = 1;
        // debug: log the query so we can confirm search triggers in console
        console.debug('[search] query=', currentQuery);
        fetchAndRender();
    }, 350);
    searchInput?.addEventListener('input', debouncedSearch);

    // initialize i18n and translate static UI
    initI18n();

    saveBtn.addEventListener('click', async () => {
        const id = document.getElementById('contactId').value.trim();
        const payload = { id: id || undefined, name: document.getElementById('name').value.trim(), email: document.getElementById('email').value.trim(), phone: document.getElementById('phone').value.trim() };
        try {
            if (!payload.name) { showAlert(alertPlaceholder, 'الاسم مطلوب', 'warning'); return; }
            if (id) { await updateContact(payload); showAlert(alertPlaceholder, 'تم التحديث'); }
            else { await createContact(payload); showAlert(alertPlaceholder, 'تم الإنشاء'); }
            editModal.hide();
            fetchAndRender();
        } catch (err) { showAlert(alertPlaceholder, err.message || 'خطأ', 'danger'); }
    });

    function renderPagination(page, totalPages, totalItems) {
        paginationUl.innerHTML = '';
        const add = (p, label = null, disabled = false, active = false) => {
            const li = document.createElement('li'); li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
            const a = document.createElement('a'); a.className = 'page-link'; a.href = '#'; a.dataset.page = p; a.innerText = label || p;
            a.addEventListener('click', ev => { ev.preventDefault(); if (!disabled) { currentPage = p; fetchAndRender(); } });
            li.appendChild(a); return li;
        };
        paginationUl.appendChild(add(Math.max(1, page - 1), '‹', page <= 1));
        const delta = 2; const start = Math.max(1, page - delta); const end = Math.min(totalPages, page + delta);
        if (start > 1) paginationUl.appendChild(add(1)); if (start > 2) { const li = document.createElement('li'); li.className = 'page-item disabled'; li.innerHTML = '<span class="page-link">…</span>'; paginationUl.appendChild(li); }
        for (let p = start; p <= end; p++) paginationUl.appendChild(add(p, null, false, p === page));
        if (end < totalPages - 1) { const li = document.createElement('li'); li.className = 'page-item disabled'; li.innerHTML = '<span class="page-link">…</span>'; paginationUl.appendChild(li); } if (end < totalPages) paginationUl.appendChild(add(totalPages));
        paginationUl.appendChild(add(Math.min(totalPages, page + 1), '›', page >= totalPages));
        const existing = paginationUl.parentElement.querySelector('small.text-muted'); if (existing) existing.remove();
        const summary = document.createElement('small'); summary.className = 'text-muted ms-2'; summary.innerText = `إجمالي ${totalItems} سجل`;
        paginationUl.parentElement.appendChild(summary);
    }

    // initial load
    fetchAndRender();
});
