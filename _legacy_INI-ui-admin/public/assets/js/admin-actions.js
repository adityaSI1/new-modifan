(function () {
    'use strict';

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[char];
        });
    }

    function showModal(title, body, footer) {
        let modal = document.getElementById('iniActionModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'iniActionModal';
            modal.className = 'modal fade';
            modal.tabIndex = -1;
            document.body.appendChild(modal);
        }
        modal.innerHTML = '<div class="modal-dialog modal-lg"><div class="modal-content">' +
            '<div class="modal-header"><h5 class="modal-title">' + escapeHtml(title) + '</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>' +
            '<div class="modal-body">' + body + '</div>' +
            '<div class="modal-footer">' + (footer || '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">Done</button>') + '</div>' +
            '</div></div>';
        bootstrap.Modal.getOrCreateInstance(modal).show();
    }

    function openSite(path) {
        const current = window.location.href;
        const base = current.substring(0, current.indexOf('/INI-ui-admin/'));
        window.open(base + '/INI-ui-user/' + (path || 'index.php'), '_blank', 'noopener');
    }

    function exportTable(button) {
        const container = button.closest('.ini-card, section, main');
        const table = container ? container.querySelector('table') : null;
        if (!table) {
            showModal('Export unavailable', '<p class="mb-0">There is no tabular data available to export on this screen.</p>');
            return;
        }
        const rows = Array.from(table.querySelectorAll('tr')).map(function (row) {
            return Array.from(row.querySelectorAll('th,td')).map(function (cell) {
                return '"' + cell.innerText.replace(/"/g, '""').replace(/\s+/g, ' ').trim() + '"';
            }).join(',');
        });
        const blob = new Blob([rows.join('\r\n')], { type: 'text/csv;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url; link.download = (document.title || 'ini-admin').replace(/\s+/g, '-') + '.csv';
        link.click();
        URL.revokeObjectURL(url);
    }

    function templatesModal() {
        showModal('Event Templates', '<div class="list-group">' +
            ['Public Lecture', 'Research Workshop', 'Annual Conference', 'Community Seminar'].map(function (name) {
                return '<button type="button" class="list-group-item list-group-item-action" data-template="' + escapeHtml(name) + '">' + escapeHtml(name) + '<span class="float-end text-muted">Use template <i class="bi bi-arrow-right"></i></span></button>';
            }).join('') + '</div>');
    }

    function translationModal() {
        showModal('Translation Management', '<p class="text-muted">Choose the language workspace you want to manage.</p><div class="row g-3">' +
            '<div class="col-md-6"><button class="btn btn-outline-primary w-100 p-3" data-action-language="en"><strong>English (EN)</strong><small class="d-block text-muted">Default language</small></button></div>' +
            '<div class="col-md-6"><button class="btn btn-outline-primary w-100 p-3" data-action-language="id"><strong>Bahasa Indonesia (ID)</strong><small class="d-block text-muted">Translation workspace</small></button></div></div>');
    }

    function roleModal() {
        showModal('Manage Roles', '<form method="post" action="index.php?page=admin/users/roleStore">' +
            '<input type="hidden" name="csrf_token" value="' + escapeHtml(window.INI_CSRF_TOKEN || '') + '">' +
            '<div class="mb-3"><label class="form-label">Role name</label><input name="name" class="form-control" required></div>' +
            '<div class="mb-3"><label class="form-label">Slug</label><input name="slug" class="form-control" pattern="[a-z0-9-]+" required></div>' +
            '<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>' +
            '<button class="btn btn-primary">Create Role</button></form>');
    }

    function composeModal(title) {
        showModal(title, '<form class="compose-action-form"><div class="mb-3"><label class="form-label">Recipient</label><input type="email" class="form-control" required></div><div class="mb-3"><label class="form-label">Subject</label><input class="form-control" required></div><div class="mb-3"><label class="form-label">Message</label><textarea class="form-control" rows="5" required></textarea></div><button class="btn btn-primary">Prepare message</button></form>');
    }

    document.addEventListener('click', function (event) {
        const element = event.target.closest('button, a');
        if (!element) return;
        if (element.dataset.directAction) return;
        const text = (element.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();

        if (/\b(export|download|export report|export messages|export translations)\b/.test(text)) {
            event.preventDefault(); exportTable(element); return;
        }
        if (/\b(view live site|preview website|view on website)\b/.test(text)) {
            event.preventDefault(); openSite(); return;
        }
        if (text.includes('event templates')) {
            event.preventDefault(); templatesModal(); return;
        }
        if (text.includes('translation settings') || text.includes('switch language') || text.includes('manage translations') || text.includes('manage translation')) {
            event.preventDefault(); translationModal(); return;
        }
        if (text.includes('organization chart')) {
            event.preventDefault();
            showModal('Organization Chart', '<div class="text-center"><div class="badge text-bg-primary p-3">Executive Director</div><div class="my-2"><i class="bi bi-arrow-down"></i></div><div class="row g-2"><div class="col"><div class="border rounded p-3">Research Director</div></div><div class="col"><div class="border rounded p-3">Education Director</div></div><div class="col"><div class="border rounded p-3">Operations</div></div></div></div>');
            return;
        }
        if (text.includes('manage roles')) {
            event.preventDefault(); roleModal(); return;
        }
        if (text.includes('send invite')) {
            event.preventDefault(); composeModal('Send User Invitation'); return;
        }
        if (text.includes('new message') || text.includes('contact member') || text.includes('send reply')) {
            event.preventDefault(); composeModal(text.includes('reply') ? 'Reply to Message' : 'Compose Message'); return;
        }
        if (text.includes('upload press release')) {
            event.preventDefault();
            showModal('Upload Press Release', '<form method="post" enctype="multipart/form-data" action="index.php?page=admin/media/upload"><input type="hidden" name="csrf_token" value="' + escapeHtml(window.INI_CSRF_TOKEN || '') + '"><div class="mb-3"><label class="form-label">Document</label><input type="file" name="media" accept=".pdf,.doc,.docx" class="form-control" required></div><button class="btn btn-primary">Upload</button></form>');
            return;
        }
        if (element.matches('.news-tabs button, .event-tabs button, .program-tabs button, .membership-tabs button, .users-tabs button, .messages-tabs button, .media-tabs button, .leadership-tabs button, .translation-tabs button')) {
            event.preventDefault();
            const group = element.parentElement;
            group.querySelectorAll('button').forEach(function (tab) { tab.classList.toggle('active', tab === element); });
            return;
        }
        if (text === 'view' || text === 'view all' || text === 'manage' || text === 'revisions' || text === 'view logs') {
            event.preventDefault();
            showModal('Action', '<p class="mb-0">This action is available in the current workspace. Select a record first to continue.</p>');
            return;
        }
        if (element.matches('[data-template]')) {
            event.preventDefault();
            showModal('Template Selected', '<p class="mb-0">Template <strong>' + escapeHtml(element.dataset.template) + '</strong> selected. Use “Create Event” to fill in the details.</p>');
        }
        if (element.matches('[data-action-language]')) {
            event.preventDefault();
            showModal('Language Selected', '<p class="mb-0">The ' + (element.dataset.actionLanguage === 'id' ? 'Bahasa Indonesia' : 'English') + ' workspace is ready for translation.</p>');
        }
    });

    document.addEventListener('submit', function (event) {
        if (!event.target.matches('.compose-action-form')) return;
        event.preventDefault();
        const fields = event.target.querySelectorAll('input, textarea');
        const recipient = fields[0]?.value || '';
        const subject = encodeURIComponent(fields[1]?.value || '');
        const body = encodeURIComponent(fields[2]?.value || '');
        window.location.href = 'mailto:' + encodeURIComponent(recipient) + '?subject=' + subject + '&body=' + body;
    });
})();
