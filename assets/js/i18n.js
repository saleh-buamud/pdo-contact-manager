// assets/js/i18n.js - simple i18n helper
const STORAGE_KEY = 'app_lang';
const defaultLang = localStorage.getItem(STORAGE_KEY) || 'ar';
let current = defaultLang;

const messages = {
    en: {
        title: 'Contacts',
        subtitle: 'Simple contacts manager',
        search_placeholder: 'Search by name, email or phone',
        new: 'New',
        edit: 'Edit',
        delete: 'Delete',
        created_at: 'Created At',
        actions: 'Actions',
        name_required: 'Name is required',
        fetch_failed: 'Failed to fetch data',
        confirm_delete_long: 'Are you sure you want to delete this record? This action cannot be undone.',
        deleted: 'Deleted',
        updated: 'Updated',
        created: 'Created',
        confirm: 'Confirm',
        cancel: 'Cancel',
        total_items: 'Total {n} records',
        modal_new: 'New',
        modal_edit: 'Edit',
        spinner_loading: 'Loading...',
        name_label: 'Name',
        email_label: 'Email',
        phone_label: 'Phone',
        per_page_label: 'Rows per page'
    },
    ar: {
        title: 'قائمة جهات الإتصال',
        subtitle: 'إدارة بسيطة للجهات',
        search_placeholder: 'ابحث بالاسم أو البريد أو الهاتف',
        new: 'جديد',
        edit: 'تعديل',
        delete: 'حذف',
        created_at: 'تاريخ الإنشاء',
        actions: 'إجراءات',
        name_required: 'الاسم مطلوب',
        fetch_failed: 'فشل جلب البيانات',
        confirm_delete_long: 'هل أنت متأكد من حذف هذا السجل؟ هذا الإجراء لا يمكن التراجع عنه.',
        deleted: 'تم الحذف',
        updated: 'تم التحديث',
        created: 'تم الإنشاء',
        confirm: 'تأكيد',
        cancel: 'إلغاء',
        total_items: 'إجمالي {n} سجل',
        modal_new: 'جديد',
        modal_edit: 'تعديل',
        spinner_loading: 'جارٍ التحميل...',
        name_label: 'الاسم',
        email_label: 'البريد',
        phone_label: 'الهاتف',
        per_page_label: 'الصفوف لكل صفحة'
    }
};

export function t(key, vars = {}) {
    const msg = (messages[current] && messages[current][key]) || key;
    return msg.replace(/\{(\w+)\}/g, (_, v) => vars[v] ?? `{${v}}`);
}

export function getLang() { return current; }

export function setLang(lang) {
    if (!messages[lang]) return;
    current = lang;
    localStorage.setItem(STORAGE_KEY, lang);
    // update html attributes
    document.documentElement.lang = lang;
    document.documentElement.dir = (lang === 'ar') ? 'rtl' : 'ltr';
    translatePage();
    updateLangButtons(lang);
}

function updateLangButtons(lang) {
    const container = document.getElementById('langSwitch');
    if (!container) return;
    container.querySelectorAll('[data-lang]').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.lang === lang);
    });
}

export function translatePage() {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.dataset.i18n;
        if (!key) return;
        // for inputs use placeholder
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            if (el.dataset.i18nPlaceholder !== undefined) {
                el.placeholder = t(key);
            } else {
                el.value = t(key);
            }
        } else {
            el.textContent = t(key);
        }
    });
    // placeholder support
    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.dataset.i18nPlaceholder;
        if (!key) return;
        el.placeholder = t(key);
    });
}

export function initI18n() {
    // set initial attr and translations
    setLang(current);
    // wire language buttons
    const container = document.getElementById('langSwitch');
    if (container) {
        container.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-lang]');
            if (!btn) return;
            setLang(btn.dataset.lang);
        });
        updateLangButtons(current);
    }
}

// Auto export default init
export default { initI18n, t, setLang, getLang };
