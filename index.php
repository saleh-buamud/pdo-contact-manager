<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD لوحة التحكم</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Almarai', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            padding: 1.25rem;
            background: #f8f9fa;
        }

        .card {
            border-radius: 0.75rem;
        }

        .table-responsive {
            max-height: 58vh;
            overflow: auto;
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }

        .search-input {
            max-width: 420px;
        }

        .spinner-center {
            display: flex;
            justify-content: center;
            padding: 1.5rem 0;
        }

        @media (max-width: 576px) {
            .modal-dialog {
                margin: 0.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h1 class="h4 mb-0" data-i18n="title">قائمة جهات الاتصال</h1>
                        <small class="text-muted" data-i18n="subtitle">إدارة السجلات — متجاوب للمحمول والكمبيوتر</small>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <div id="langSwitch" class="btn-group btn-group-sm me-2" role="group" aria-label="Language">
                            <button type="button" class="btn btn-outline-secondary" data-lang="ar">العربية</button>
                            <button type="button" class="btn btn-outline-secondary" data-lang="en">English</button>
                        </div>
                        <input id="searchInput" class="form-control form-control-sm search-input"
                            data-i18n-placeholder="search_placeholder" placeholder="ابحث بالاسم أو البريد أو الهاتف">
                        <button id="btnNew" class="btn btn-primary btn-icon"><span class="bi bi-plus-lg"></span>
                            <span data-i18n="new">جديد</span></button>
                    </div>
                </div>
            </div>
        </div>

        <div id="alertPlaceholder"></div>

        <div class="card shadow-sm">
            <div class="card-body p-2">
                <div id="loading" class="spinner-center" style="display:none;">
                    <div class="spinner-border text-primary" role="status"><span
                            class="visually-hidden">Loading...</span></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th data-i18n="name_label">الاسم</th>
                                <th data-i18n="email_label">البريد</th>
                                <th data-i18n="phone_label">الهاتف</th>
                                <th data-i18n="created_at">تاريخ الإنشاء</th>
                                <th class="text-end" data-i18n="actions">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="contactsTbody"></tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <label class="small text-muted me-2" data-i18n="per_page_label">السطر لكل صفحة</label>
                        <select id="perPageSelect" class="form-select form-select-sm d-inline-block" style="width:auto">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    <nav aria-label="Pagination">
                        <ul id="pagination" class="pagination pagination-sm mb-0"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle" data-i18n="modal_new">جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="contactForm">
                        <input type="hidden" id="contactId">
                        <div class="mb-3">
                            <label class="form-label" data-i18n="name_label">الاسم</label>
                            <input id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" data-i18n="email_label">البريد</label>
                            <input id="email" type="email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" data-i18n="phone_label">الهاتف</label>
                            <input id="phone" class="form-control">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        data-i18n="cancel">إغلاق</button>
                    <button id="saveBtn" type="button" class="btn btn-primary" data-i18n="confirm">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تأكيد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-right small" data-i18n="confirm_delete_long">
                    هل أنت متأكد أنك تريد المتابعة؟
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"
                        data-i18n="cancel">إلغاء</button>
                    <button id="confirmBtn" type="button" class="btn btn-danger btn-sm" data-i18n="delete">حذف</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="assets/js/main.js"></script>
</body>

</html>