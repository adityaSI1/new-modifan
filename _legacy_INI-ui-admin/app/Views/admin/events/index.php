<?php $extra_css = ['/assets/css/events.css?v=20260924b']; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="admin-content"><div class="dashboard-container events-page">
        <div class="page-header events-header">
            <div><h1 class="page-title">Events Management</h1><p class="page-subtitle">Create, manage, and promote INI events, conferences, workshops, and public lectures.</p></div>
            <div class="events-actions"><button class="btn btn-outline-secondary btn-sm rounded-pill" type="button"><i class="bi bi-calendar-plus me-1"></i>Event Templates</button><button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-direct-action="event-calendar" data-event-calendar onclick="return window.INIEventActions.openCalendar(event);"><i class="bi bi-calendar3 me-1"></i>Calendar View</button><button class="btn btn-primary btn-sm rounded-pill" type="button" data-direct-action="event-create" data-event-create onclick="return window.INIEventActions.openCreate(event);"><i class="bi bi-plus-lg me-1"></i>Create Event</button></div>
        </div>
        <div class="event-stats">
            <div class="ini-card event-stat"><span class="event-stat-icon orange"><i class="bi bi-calendar-event"></i></span><div><small>Upcoming Events</small><strong><?= (int)($event_stats['upcoming'] ?? 0) ?></strong><em>From database</em></div></div>
            <div class="ini-card event-stat"><span class="event-stat-icon purple"><i class="bi bi-calendar2-check"></i></span><div><small>Total Events</small><strong><?= (int)($event_stats['total'] ?? 0) ?></strong><em>From database</em></div></div>
            <div class="ini-card event-stat"><span class="event-stat-icon green"><i class="bi bi-check-circle-fill"></i></span><div><small>Completed Events</small><strong><?= (int)($event_stats['past'] ?? 0) ?></strong><em>From database</em></div></div>
            <div class="ini-card event-stat"><span class="event-stat-icon cyan"><i class="bi bi-pencil-square"></i></span><div><small>Draft Events</small><strong><?= (int)($event_stats['drafts'] ?? 0) ?></strong><em>From database</em></div></div>
        </div>
        <?php $editingEvent = $event ?? null; ?>
        <div class="events-layout">
            <section class="ini-card event-list-card">
                <div class="event-list-heading"><div><h2>All Events</h2><p>Manage your upcoming and past events.</p></div><button class="btn btn-primary btn-sm rounded-pill" type="button" data-direct-action="event-create" data-event-create onclick="return window.INIEventActions.openCreate(event);"><i class="bi bi-plus-lg me-1"></i>Create Event</button></div>
                <div class="event-tabs" data-event-tabs><button class="active">All <span><?= count($events) ?></span></button><button>Upcoming <span><?= (int)($event_stats['upcoming'] ?? 0) ?></span></button><button>Past <span><?= (int)($event_stats['past'] ?? 0) ?></span></button><button>Drafts <span><?= (int)($event_stats['drafts'] ?? 0) ?></span></button></div>
                <div class="event-toolbar" data-event-toolbar><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span>                <input class="form-control" data-event-search placeholder="Search events..."></div><select class="form-select form-select-sm"><option>All Types</option><option>Conference</option><option>Workshop</option><option>Public Lecture</option></select><select class="form-select form-select-sm"><option>Sort: Date</option><option>Sort: A-Z</option></select></div>
                <div class="event-items">
                    <?php
                    $events = array_map(function (array $event) use ($current_lang): array {
                        if (isset($event['title_en'])) {
                            $date = new DateTime($event['event_date'] ?? 'now');
                            $title = $current_lang === 'id' && !empty($event['title_id']) ? $event['title_id'] : $event['title_en'];
                            $image = trim((string)($event['image'] ?? ''));
                            if ($image === '') $image = USER_BASE_URL . 'assets/images/brain-hero.svg';
                            elseif (!preg_match('#^https?://#i', $image)) $image = USER_BASE_URL . ltrim($image, '/');
                            return array_merge($event, ['day' => $date->format('d'), 'month' => strtoupper($date->format('M')), 'title' => $title, 'type' => $event['category'] ?? 'Event', 'time' => $event['event_time'] ?? '', 'place' => $event['location'] ?? '', 'status' => $event['status'] ?? 'Upcoming', 'image' => $image, 'selected' => false]);
                        }
                        return $event;
                    }, $events);
                    foreach ($events as $eventItem):
                    ?>
                    <button type="button" class="event-item <?= !empty($eventItem['selected']) ? 'selected' : '' ?>" data-event-id="<?= (int)($eventItem['id'] ?? 0) ?>">
                        <span class="event-date"><strong><?= $eventItem['day'] ?></strong><small><?= $eventItem['month'] ?></small></span><img src="<?= htmlspecialchars($eventItem['image']) ?>" alt="" onerror="this.onerror=null;this.src='<?= htmlspecialchars(USER_BASE_URL . 'assets/images/brain-hero.svg', ENT_QUOTES) ?>';"><span class="event-item-content"><strong><?= htmlspecialchars($eventItem['title']) ?></strong><small><i class="bi bi-clock me-1"></i><?= htmlspecialchars($eventItem['time']) ?> <i class="bi bi-geo-alt ms-2 me-1"></i><?= htmlspecialchars($eventItem['place']) ?></small><span><?= htmlspecialchars($eventItem['type']) ?></span></span><span class="event-item-right"><em class="<?= strtolower($eventItem['status']) ?>"><?= htmlspecialchars($eventItem['status']) ?></em><i class="bi bi-chevron-right"></i></span>
                    </button>
                    <?php endforeach; if (empty($events)): ?><div class="event-empty-state"><i class="bi bi-calendar-plus"></i><strong>No events yet</strong><span>Create your first event to see it here.</span></div><?php endif; ?>
                </div>
                <div class="event-list-footer">Showing <strong><?= count($events) ?></strong> event<?= count($events) === 1 ? '' : 's' ?></div>
            </section>
            <section class="ini-card event-editor-card">
                <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars(ADMIN_BASE_URL . 'index.php?page=admin/events/' . ($editingEvent ? 'update&id=' . (int)$editingEvent['id'] : 'store')) ?>">
                <div class="event-editor-heading"><div><h2><?= $editingEvent ? 'Edit Event' : 'Create Event' ?></h2><span class="event-status published"><?= htmlspecialchars($editingEvent['status'] ?? 'Upcoming') ?></span></div><div><button type="button" class="event-icon-button"><i class="bi bi-three-dots"></i></button><button type="submit" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-check2 me-1"></i>Save Changes</button></div></div>
                <div class="event-editor-body">
                    <?= csrf_field() ?>
                    <label>Event Title</label><input name="title_en" class="form-control form-control-sm" required value="<?= htmlspecialchars($editingEvent['title_en'] ?? '') ?>">
                    <div class="row g-2 mt-1"><div class="col-md-6"><label>Event Type</label><select name="category" class="form-select form-select-sm"><?php foreach (['Public Lecture','Workshop','Conference','Forum','Seminar'] as $type): ?><option <?= ($editingEvent['category'] ?? '') === $type ? 'selected' : '' ?>><?= $type ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label>Status</label><select name="status" class="form-select form-select-sm"><?php foreach (['Upcoming','Past','Cancelled','Draft'] as $status): ?><option <?= ($editingEvent['status'] ?? '') === $status ? 'selected' : '' ?>><?= $status ?></option><?php endforeach; ?></select></div></div>
                    <div class="event-editor-section"><h3>Date &amp; Time</h3><div class="row g-2"><div class="col-sm-6"><label>Start Date</label><input name="event_date" type="date" class="form-control form-control-sm" required value="<?= htmlspecialchars($editingEvent['event_date'] ?? '') ?>"></div><div class="col-sm-6"><label>Start Time</label><input name="event_time" class="form-control form-control-sm" value="<?= htmlspecialchars($editingEvent['event_time'] ?? '') ?>"></div></div></div>
                    <div class="event-editor-section"><h3>Location</h3><div class="row g-2"><div class="col-md-6"><label>Venue</label><input name="venue" class="form-control form-control-sm" value="<?= htmlspecialchars($editingEvent['venue'] ?? '') ?>"></div><div class="col-md-6"><label>Location</label><input name="location" class="form-control form-control-sm" required value="<?= htmlspecialchars($editingEvent['location'] ?? '') ?>"></div></div></div>
                    <label class="mt-3">Event Image</label><div class="event-image-picker">
                        <?php $eventImage = $editingEvent['image'] ?? ''; ?>
                        <?php if ($eventImage): ?><img src="<?= htmlspecialchars((str_starts_with($eventImage, 'http') ? $eventImage : USER_BASE_URL . ltrim($eventImage, '/'))) ?>" alt="" onerror="this.onerror=null;this.src='<?= htmlspecialchars(USER_BASE_URL . 'assets/images/brain-hero.svg', ENT_QUOTES) ?>';"><?php endif; ?>
                        <input type="hidden" name="existing_image" value="<?= htmlspecialchars($eventImage) ?>">
                        <input type="file" name="image_upload" accept="image/*" class="form-control form-control-sm mt-2">
                        <small class="text-muted">JPG, PNG, GIF, atau WebP · Maks 2MB</small>
                    </div>
                    <label class="mt-3">Description (English)</label><textarea name="description_en" class="form-control form-control-sm" rows="4"><?= htmlspecialchars($editingEvent['description_en'] ?? '') ?></textarea>
                    <label class="mt-3">Description (Indonesia)</label><textarea name="description_id" class="form-control form-control-sm" rows="4"><?= htmlspecialchars($editingEvent['description_id'] ?? '') ?></textarea>
                    <div class="event-editor-footer"><?php if ($editingEvent): ?><button type="button" class="btn btn-outline-danger btn-sm rounded-pill" data-crud-delete="events" data-id="<?= (int)$editingEvent['id'] ?>"><i class="bi bi-trash3 me-1"></i>Delete Event</button><?php endif; ?><button type="submit" class="btn btn-primary btn-sm rounded-pill">Update Event</button></div>
                </div>
                </form>
            </section>
        </div>
    </div></div>
</main>
<dialog id="eventCreateDialog" class="event-create-dialog" aria-labelledby="eventCreateTitle">
    <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars(ADMIN_BASE_URL . 'index.php?page=admin/events/store') ?>">
        <div class="event-dialog-header"><div><h2 id="eventCreateTitle"><i class="bi bi-calendar-plus"></i>Create Event</h2><p>Add an event to the INI calendar.</p></div><button type="button" class="event-dialog-close" data-event-dialog-close aria-label="Close">&times;</button></div>
        <div class="event-dialog-body"><?= csrf_field() ?><div class="event-dialog-grid">
            <div class="event-dialog-full"><label>Event Title (English)</label><input name="title_en" required maxlength="255" class="form-control"></div>
            <div class="event-dialog-full"><label>Event Title (Indonesia)</label><input name="title_id" maxlength="255" class="form-control"></div>
            <div><label>Event Type</label><select name="category" class="form-select"><?php foreach (['Public Lecture','Workshop','Conference','Forum','Seminar'] as $type): ?><option><?= $type ?></option><?php endforeach; ?></select></div>
            <div><label>Status</label><select name="status" class="form-select"><option>Upcoming</option><option>Past</option><option>Cancelled</option><option>Draft</option></select></div>
            <div><label>Date</label><input type="date" name="event_date" required class="form-control"></div>
            <div><label>Time</label><input name="event_time" class="form-control" placeholder="09:00 - 16:00 WIB"></div>
            <div><label>Venue</label><input name="venue" class="form-control"></div>
            <div><label>Location</label><input name="location" required class="form-control"></div>
            <div class="event-dialog-full"><label>Event Image</label><input type="file" name="image_upload" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control"><small>JPG, PNG, GIF, atau WebP. Maksimal 2 MB.</small></div>
            <div class="event-dialog-full"><label>Description (English)</label><textarea name="description_en" rows="4" class="form-control"></textarea></div>
            <div class="event-dialog-full"><label>Description (Indonesia)</label><textarea name="description_id" rows="4" class="form-control"></textarea></div>
        </div></div>
        <div class="event-dialog-footer"><button type="button" class="btn btn-light rounded-pill" data-event-dialog-close>Cancel</button><button type="submit" class="btn btn-primary rounded-pill"><i class="bi bi-check2 me-1"></i>Save Event</button></div>
    </form>
</dialog>
<dialog id="eventCalendarDialog" class="event-calendar-dialog" aria-labelledby="eventCalendarTitle">
    <div class="event-calendar-panel">
        <div class="event-calendar-header"><div><span class="event-dialog-kicker">EVENTS</span><h2 id="eventCalendarTitle"><i class="bi bi-calendar3"></i>Events Calendar</h2><p>View scheduled events by date and open an event to edit it.</p></div><button type="button" class="event-dialog-close" data-event-calendar-close aria-label="Close">&times;</button></div>
        <div class="event-calendar-toolbar"><button type="button" class="btn btn-light btn-sm rounded-pill" data-calendar-prev><i class="bi bi-chevron-left"></i></button><strong data-calendar-month></strong><button type="button" class="btn btn-light btn-sm rounded-pill" data-calendar-next><i class="bi bi-chevron-right"></i></button><button type="button" class="btn btn-outline-primary btn-sm rounded-pill ms-auto" data-calendar-today>Today</button></div>
        <div class="event-calendar-body"><div class="event-calendar-weekdays"><?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $weekday): ?><span><?= $weekday ?></span><?php endforeach; ?></div><div class="event-calendar-grid" data-calendar-grid></div><aside class="event-calendar-details" data-calendar-details><strong>Select a date</strong><span>Dates with events are marked in blue.</span></aside></div>
        <div class="event-calendar-footer"><span><i class="calendar-dot upcoming"></i>Upcoming <i class="calendar-dot past"></i>Past <i class="calendar-dot cancelled"></i>Cancelled</span><button type="button" class="btn btn-primary btn-sm rounded-pill" data-event-calendar-close>Close</button></div>
    </div>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var eventItems = Array.prototype.slice.call(document.querySelectorAll('.event-items .event-item'));
    var eventSearch = document.querySelector('[data-event-search]');
    var eventToolbar = document.querySelector('[data-event-toolbar]');
    var activeFilter = 'all';
    function applyEventFilters() {
        var query = eventSearch ? eventSearch.value.toLowerCase().trim() : '';
        var typeSelect = eventToolbar ? eventToolbar.querySelector('select') : null;
        var selectedType = typeSelect ? typeSelect.value.toLowerCase() : 'all';
        if (selectedType === 'all types') selectedType = 'all';
        var sortSelect = eventToolbar ? eventToolbar.querySelectorAll('select')[1] : null;
        eventItems.sort(function (a, b) {
            if (sortSelect && sortSelect.value === 'name') return a.textContent.trim().localeCompare(b.textContent.trim());
            return (a.dataset.eventDate || '').localeCompare(b.dataset.eventDate || '');
        }).forEach(function (item) { item.parentElement.appendChild(item); });
        eventItems.forEach(function (item) {
            var text = item.textContent.toLowerCase();
            var status = (item.querySelector('.event-item-right em') || {}).textContent || '';
            var type = (item.querySelector('.event-item-content > span') || {}).textContent || '';
            var statusMatch = activeFilter === 'all' || status.toLowerCase() === activeFilter || (activeFilter === 'drafts' && status.toLowerCase() === 'draft');
            item.hidden = !(statusMatch && (!query || text.indexOf(query) !== -1) && (selectedType === 'all' || type.toLowerCase() === selectedType));
        });
    }
    if (eventSearch) eventSearch.addEventListener('input', applyEventFilters);
    if (eventToolbar) eventToolbar.addEventListener('change', applyEventFilters);
    document.querySelectorAll('.event-tabs button').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.event-tabs button').forEach(function (button) { button.classList.remove('active'); });
            tab.classList.add('active');
            activeFilter = tab.textContent.trim().split(' ')[0].toLowerCase();
            if (activeFilter === 'all') activeFilter = 'all';
            applyEventFilters();
        });
    });
    <?php $_active_lang = $_SESSION['lang'] ?? 'en'; ?>
    var calendarEvents = <?= json_encode(array_values(array_map(static function (array $item) use ($_active_lang): array {
        return [
            'id' => (int)($item['id'] ?? 0),
            'date' => (string)($item['event_date'] ?? ''),
            'title' => (string)($_active_lang === 'id' && !empty($item['title_id']) ? $item['title_id'] : ($item['title_en'] ?? '')),
            'category' => (string)($item['category'] ?? 'Event'),
            'time' => (string)($item['event_time'] ?? ''),
            'location' => (string)($item['location'] ?? ''),
            'status' => (string)($item['status'] ?? 'Upcoming'),
        ];
    }, $events)), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?: '[]' ?>;
    var calendarDialog = document.getElementById('eventCalendarDialog');
    var calendarDate = new Date();
    var calendarGrid = calendarDialog ? calendarDialog.querySelector('[data-calendar-grid]') : null;
    var calendarMonth = calendarDialog ? calendarDialog.querySelector('[data-calendar-month]') : null;
    var calendarDetails = calendarDialog ? calendarDialog.querySelector('[data-calendar-details]') : null;
    function calendarRenderDetails(dateKey) {
        var matches = calendarEvents.filter(function (item) { return item.date === dateKey; });
        if (!calendarDetails) return;
        if (!matches.length) { calendarDetails.innerHTML = '<strong>No events on this date</strong><span>Select another date to view its schedule.</span>'; return; }
        calendarDetails.innerHTML = '<strong>' + new Date(dateKey + 'T00:00:00').toLocaleDateString(undefined, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) + '</strong>' + matches.map(function (item) {
            return '<button type="button" class="calendar-event-detail" data-calendar-event-id="' + item.id + '"><b>' + escapeHtml(item.title) + '</b><span><i class="bi bi-clock me-1"></i>' + escapeHtml(item.time || 'Time not set') + ' · ' + escapeHtml(item.location || 'Location not set') + '</span><em class="' + item.status.toLowerCase() + '">' + escapeHtml(item.status) + '</em></button>';
        }).join('');
    }
    function escapeHtml(value) { return String(value).replace(/[&<>"']/g, function (char) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[char]; }); }
    function calendarRender() {
        if (!calendarGrid || !calendarMonth) return;
        var year = calendarDate.getFullYear(), month = calendarDate.getMonth(), first = new Date(year, month, 1), days = new Date(year, month + 1, 0).getDate(), start = first.getDay();
        calendarMonth.textContent = calendarDate.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
        calendarGrid.innerHTML = '';
        for (var i = 0; i < start; i++) calendarGrid.insertAdjacentHTML('beforeend', '<span class="calendar-day empty"></span>');
        for (var day = 1; day <= days; day++) {
            var key = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
            var dayEvents = calendarEvents.filter(function (item) { return item.date === key; });
            var button = document.createElement('button'); button.type = 'button'; button.className = 'calendar-day' + (dayEvents.length ? ' has-events' : '');
            button.innerHTML = '<b>' + day + '</b>' + (dayEvents.length ? '<span class="calendar-count">' + dayEvents.length + '</span><small>' + escapeHtml(dayEvents[0].title) + '</small>' : '');
            button.addEventListener('click', function () { calendarRenderDetails(this.dataset.date); });
            button.dataset.date = key; calendarGrid.appendChild(button);
        }
        calendarRenderDetails('');
    }
    window.INIEventCalendarRender = calendarRender;
    window.INIEventActions = {
        openCreate: function (event) {
            if (event) { event.preventDefault(); event.stopPropagation(); }
            var dialog = document.getElementById('eventCreateDialog');
            if (dialog && !dialog.open) dialog.showModal();
            return false;
        },
        openCalendar: function (event) {
            if (event) { event.preventDefault(); event.stopPropagation(); }
            if (calendarDialog) {
                calendarRender();
                if (!calendarDialog.open) calendarDialog.showModal();
            }
            return false;
        }
    };
    document.addEventListener('click', function (event) {
        var open = event.target.closest('[data-event-calendar]');
        var close = event.target.closest('[data-event-calendar-close]');
        var nav = event.target.closest('[data-calendar-prev], [data-calendar-next], [data-calendar-today]');
        var detail = event.target.closest('[data-calendar-event-id]');
        if (open && calendarDialog) { event.preventDefault(); return; }
        if (close && calendarDialog) { event.preventDefault(); event.stopImmediatePropagation(); calendarDialog.close(); return; }
        if (nav && calendarDialog) { event.preventDefault(); event.stopImmediatePropagation(); if (nav.matches('[data-calendar-prev]')) calendarDate.setMonth(calendarDate.getMonth() - 1); if (nav.matches('[data-calendar-next]')) calendarDate.setMonth(calendarDate.getMonth() + 1); if (nav.matches('[data-calendar-today]')) calendarDate = new Date(); calendarRender(); return; }
        if (detail) { event.preventDefault(); window.location.href = 'index.php?page=admin/events/edit&id=' + encodeURIComponent(detail.dataset.calendarEventId); }
    }, true);
    document.addEventListener('click', function (event) {
        var create = event.target.closest('[data-event-create]');
        var close = event.target.closest('[data-event-dialog-close]');
        var dialog = document.getElementById('eventCreateDialog');
        if (create && dialog) { event.preventDefault(); return; }
        if (close && dialog) { event.preventDefault(); event.stopImmediatePropagation(); if (dialog.open) dialog.close(); return; }
        var item = event.target.closest('[data-event-id]');
        if (item && item.dataset.eventId) { window.location.href = 'index.php?page=admin/events/edit&id=' + encodeURIComponent(item.dataset.eventId); }
    }, true);
});
</script>
<script>
(function () {
    function openEventDialog(id) {
        var dialog = document.getElementById(id);
        if (!dialog) return false;
        if (!dialog.open) dialog.showModal();
        return false;
    }
    window.INIEventActions = window.INIEventActions || {};
    window.INIEventActions.openCreate = function (event) {
        if (event) { event.preventDefault(); event.stopPropagation(); }
        return openEventDialog('eventCreateDialog');
    };
    window.INIEventActions.openCalendar = function (event) {
        if (event) { event.preventDefault(); event.stopPropagation(); }
        if (typeof window.INIEventCalendarRender === 'function') window.INIEventCalendarRender();
        return openEventDialog('eventCalendarDialog');
    };
    document.addEventListener('click', function (event) {
        var create = event.target.closest('[data-event-create]');
        var calendar = event.target.closest('[data-event-calendar]');
        var closeCreate = event.target.closest('[data-event-dialog-close]');
        var closeCalendar = event.target.closest('[data-event-calendar-close]');
        if (create || calendar || closeCreate || closeCalendar) {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (create) openEventDialog('eventCreateDialog');
            if (calendar) {
                if (typeof window.INIEventCalendarRender === 'function') window.INIEventCalendarRender();
                openEventDialog('eventCalendarDialog');
            }
            if (closeCreate) document.getElementById('eventCreateDialog').close();
            if (closeCalendar) document.getElementById('eventCalendarDialog').close();
        }
    }, true);
})();
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
