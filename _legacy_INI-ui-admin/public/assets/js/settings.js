document.addEventListener('DOMContentLoaded', function () {
    const savedSettings = window.INI_SETTINGS || {};
    document.querySelectorAll('.settings-form [id]').forEach(function (field) {
        if (!Object.prototype.hasOwnProperty.call(savedSettings, field.id)) return;
        const value = savedSettings[field.id];
        if (field.type === 'checkbox') {
            field.checked = value === '1' || value === 1 || value === true;
        } else if (value !== null) {
            field.value = value;
        }
    });

    function persistForm(form, button) {
        const hidden = document.createElement('form');
        hidden.method = 'post';
        hidden.action = 'index.php?page=admin/settings/save';
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = 'csrf_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
        hidden.appendChild(csrf);
        form.querySelectorAll('[id]').forEach(function (field) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'settings[' + field.id + ']';
            input.value = field.type === 'checkbox' ? (field.checked ? '1' : '0') : field.value;
            hidden.appendChild(input);
        });
        document.body.appendChild(hidden);
        button.disabled = true;
        hidden.submit();
    }
    const navItems = document.querySelectorAll('[data-settings-section]');
    const panels = document.querySelectorAll('[data-settings-panel]');

    navItems.forEach(function (item) {
        item.addEventListener('click', function () {
            const section = item.dataset.settingsSection;

            navItems.forEach(function (navItem) {
                navItem.classList.toggle('active', navItem === item);
            });

            panels.forEach(function (panel) {
                panel.classList.toggle('is-hidden', panel.dataset.settingsPanel !== section);
            });
        });
    });

    document.querySelectorAll('[data-settings-save]').forEach(function (button) {
        button.addEventListener('click', function () {
            const form = button.closest('form');
            if (form) persistForm(form, button);
        });
    });

    document.querySelectorAll('[data-settings-reset]').forEach(function (button) {
        button.addEventListener('click', function () {
            const form = button.closest('form');
            if (form) {
                form.reset();
            }
        });
    });

    document.querySelectorAll('[data-count-for]').forEach(function (counter) {
        const field = document.getElementById(counter.dataset.countFor);
        if (!field) {
            return;
        }

        const updateCount = function () {
            counter.textContent = field.value.length + '/300';
        };

        field.addEventListener('input', updateCount);
        updateCount();
    });
});
