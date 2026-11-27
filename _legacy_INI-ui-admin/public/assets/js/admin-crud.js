(function () {
    'use strict';

    const page = new URLSearchParams(window.location.search).get('page') || '';
    const module = page.replace(/^admin\//, '').split('/')[0];
    const configs = {
        news: {
            title: 'New News Post', action: 'admin/news/store',
            fields: [
                ['title_en', 'Title', 'text', true], ['title_id', 'Title (ID)', 'text', false],
                ['category', 'Category', 'text', true], ['publish_date', 'Publish date', 'date', true],
                ['status', 'Status', 'select', true, ['draft', 'published']], ['excerpt_en', 'Excerpt', 'textarea', false],
                ['content_en', 'Content', 'textarea', true]
            ]
        },
        events: {
            title: 'Create Event', action: 'admin/events/store',
            fields: [
                ['title_en', 'Event title', 'text', true], ['title_id', 'Event title (ID)', 'text', false],
                ['category', 'Category', 'text', true], ['event_date', 'Date', 'date', true],
                ['event_time', 'Time', 'text', true], ['location', 'Location', 'text', true],
                ['venue', 'Venue', 'text', false], ['mode', 'Mode', 'select', true, ['Online', 'Onsite', 'Hybrid']],
                ['status', 'Status', 'select', true, ['Upcoming', 'Past', 'Cancelled']],
                ['description_en', 'Description', 'textarea', false], ['image', 'Image URL', 'url', false]
            ]
        },
        programs: {
            title: 'Add Program', action: 'admin/programs/store',
            fields: [
                ['title_en', 'Program name', 'text', true], ['title_id', 'Program name (ID)', 'text', false],
                ['category', 'Category', 'select', true, ['Research', 'Education', 'Community']],
                ['subtitle_en', 'Short description', 'textarea', false], ['description_en', 'Description', 'textarea', false],
                ['image', 'Image URL', 'url', false]
            ]
        },
        leadership: {
            title: 'Add Leadership Member', action: 'admin/leadership/store',
            fields: [
                ['name', 'Name', 'text', true], ['position_title', 'Position', 'text', true],
                ['photo', 'Photo URL', 'url', false], ['bio_en', 'Biography', 'textarea', false],
                ['sort_order', 'Sort order', 'number', false]
            ]
        },
        pages: {
            title: 'Create Page', action: 'admin/pages/store',
            fields: [
                ['title_en', 'Page title', 'text', true], ['title_id', 'Page title (ID)', 'text', false],
                ['slug', 'Slug', 'text', true], ['status', 'Status', 'select', true, ['Draft', 'Published']],
                ['content_en', 'Content', 'textarea', false], ['content_id', 'Content (ID)', 'textarea', false]
            ]
        },
        membership: {
            title: 'Add Member', action: 'admin/membership/store',
            fields: [
                ['name', 'Full name', 'text', true], ['email', 'Email', 'email', true],
                ['membership_type_id', 'Membership type ID', 'number', true],
                ['status', 'Status', 'select', true, ['Active', 'Pending', 'Suspended']]
            ]
        },
        languages: {
            title: 'Add Language', action: 'admin/languages/store',
            fields: [
                ['name', 'Name', 'text', true], ['native_name', 'Native name', 'text', true],
                ['code', 'Code', 'text', true], ['is_default', 'Default (1 or 0)', 'number', false]
            ]
        }
    };

    function esc(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[char];
        });
    }

    function openModal(config) {
        let modal = document.getElementById('iniCrudModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'iniCrudModal';
            modal.className = 'modal fade';
            modal.tabIndex = -1;
            document.body.appendChild(modal);
        }
        const inputs = config.fields.map(function (field) {
            const name = field[0], label = field[1], type = field[2], required = field[3], options = field[4];
            let control;
            if (type === 'textarea') {
                control = '<textarea class="form-control" name="' + esc(name) + '" rows="3"' + (required ? ' required' : '') + '></textarea>';
            } else if (type === 'select') {
                control = '<select class="form-select" name="' + esc(name) + '"' + (required ? ' required' : '') + '>' +
                    options.map(function (option) { return '<option value="' + esc(option) + '">' + esc(option) + '</option>'; }).join('') + '</select>';
            } else {
                control = '<input class="form-control" type="' + esc(type) + '" name="' + esc(name) + '"' + (required ? ' required' : '') + '>';
            }
            return '<div class="mb-3"><label class="form-label">' + esc(label) + '</label>' + control + '</div>';
        }).join('');
        modal.innerHTML = '<div class="modal-dialog modal-lg"><div class="modal-content"><form method="post" action="index.php?page=' + esc(config.action) + '">' +
            '<div class="modal-header"><h5 class="modal-title">' + esc(config.title) + '</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>' +
            '<div class="modal-body"><input type="hidden" name="csrf_token" value="' + esc(window.INI_CSRF_TOKEN || '') + '">' + inputs + '</div>' +
            '<div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>' +
            '</form></div></div>';
        bootstrap.Modal.getOrCreateInstance(modal).show();
    }

    function submitAction(action, id, values) {
        const form = document.createElement('form');
        form.method = 'post';
        form.action = 'index.php?page=admin/' + action + (id ? '&id=' + encodeURIComponent(id) : '');
        const data = Object.assign({ csrf_token: window.INI_CSRF_TOKEN || '' }, values || {});
        Object.keys(data).forEach(function (key) {
            const input = document.createElement('input');
            input.type = 'hidden'; input.name = key; input.value = data[key];
            form.appendChild(input);
        });
        document.body.appendChild(form);
        form.submit();
    }

    document.addEventListener('click', function (event) {
        const button = event.target.closest('button, a');
        if (!button) return;
        if (button.dataset.directAction) return;
        const text = (button.textContent || '').trim().toLowerCase();

        const quickActions = {
            page: 'admin/pages/create',
            news: 'admin/news/create',
            event: 'admin/events/create',
            program: 'admin/programs/create',
            leadership: 'admin/leadership/create',
            members: 'admin/membership',
            media: 'admin/media'
        };
        if (button.dataset.quickAction && quickActions[button.dataset.quickAction]) {
            event.preventDefault();
            if (button.dataset.quickAction === 'media') {
                const uploadButton = document.querySelector('[data-upload-media]');
                if (uploadButton) uploadButton.click();
                else window.location.href = 'index.php?page=' + quickActions.media;
            } else {
                window.location.href = 'index.php?page=' + quickActions[button.dataset.quickAction];
            }
            return;
        }

        const dedicatedCreateRoutes = {
            news: 'admin/news/create',
            events: 'admin/events/create',
            programs: 'admin/programs/create',
            leadership: 'admin/leadership/create',
            pages: 'admin/pages/create'
        };
        if (dedicatedCreateRoutes[module] && /^(add|new|create)\b/.test(text)) {
            event.preventDefault();
            window.location.href = 'index.php?page=' + dedicatedCreateRoutes[module];
            return;
        }

        if (configs[module] && !dedicatedCreateRoutes[module] && /^(add|new|create)\b/.test(text)) {
            event.preventDefault();
            openModal(configs[module]);
            return;
        }

        if (module === 'pages' && button.matches('[data-save-button]') && !document.getElementById('pageSections')) {
            event.preventDefault();
            openModal(configs.pages);
            return;
        }

        if (configs[module] && !dedicatedCreateRoutes[module] && !button.closest('form') && /save changes|update (event|program|member|user)/i.test(text)) {
            event.preventDefault();
            openModal(configs[module]);
            return;
        }

        if (module === 'media' && /\b(upload media)\b/i.test(text)) {
            event.preventDefault();
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*,.pdf';
            input.onchange = function () {
                if (!input.files.length) return;
                const form = document.createElement('form');
                form.method = 'post'; form.enctype = 'multipart/form-data';
                form.action = 'index.php?page=admin/media/upload';
                const csrf = document.createElement('input');
                csrf.type = 'hidden'; csrf.name = 'csrf_token'; csrf.value = window.INI_CSRF_TOKEN || '';
                form.appendChild(csrf); form.appendChild(input);
                document.body.appendChild(form); form.submit();
            };
            input.click();
            return;
        }

        if (module === 'membership' && /\b(suspend|activate|approve)\b/i.test(text)) {
            const id = button.dataset.id;
            if (!id) return;
            event.preventDefault();
            const status = /\b(suspend)\b/i.test(text) ? 'Suspended' : 'Active';
            if (window.confirm('Update this membership status?')) submitAction('membership/update', id, { status: status });
            return;
        }

        if (module === 'messages' && /\b(delete message|archive message|mark as unread)\b/i.test(text)) {
            const id = button.dataset.id;
            if (!id) return;
            event.preventDefault();
            const status = /archive/i.test(text) ? 'Read' : 'New';
            if (/delete/i.test(text)) {
                if (window.confirm('Delete this message?')) submitAction('messages/delete', id);
            } else {
                submitAction('messages/update', id, { status: status });
            }
        }

        if (button.dataset.crudDelete) {
            event.preventDefault();
            if (!window.confirm('Delete this item?')) return;
            submitAction(button.dataset.crudDelete + '/delete', button.dataset.id);
        }
    });
})();
