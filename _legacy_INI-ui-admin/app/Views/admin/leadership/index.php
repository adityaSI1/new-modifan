<?php
$extra_css = ['/assets/css/leadership.css?v=20260924', '/assets/css/events.css?v=20260924b'];
$member = $member ?? null;
$members = $members ?? [];
$positions = $positions ?? [];
$imageFallback = USER_BASE_URL . 'assets/images/brain-hero.svg';
$memberCount = count($members);
$positionCount = count(array_unique(array_filter(array_map(static fn (array $item): string => (string)($item['position_title'] ?? ''), $members))));
?>
<style>
.leadership-empty{grid-column:1/-1;display:flex;min-height:180px;flex-direction:column;align-items:center;justify-content:center;gap:.35rem;padding:2rem;color:var(--ini-secondary-gray);text-align:center}.leadership-empty i{font-size:2rem;color:#9bb9db}.leadership-empty strong{color:var(--ini-primary-navy);font-size:.78rem}.leadership-empty span{font-size:.65rem}.leadership-empty.compact{min-height:120px;padding:1rem}.leadership-empty.compact i{font-size:1.4rem}.bottom-leadership{display:grid;grid-template-columns:1.2fr .8fr;gap:.8rem;margin-top:.8rem}.bottom-leadership>.ini-card{padding:.75rem}.bottom-heading{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border-color);padding-bottom:.55rem}.bottom-heading h2{margin:0;color:var(--ini-primary-navy);font-size:.8rem}.bottom-leadership p{color:var(--ini-secondary-gray);font-size:.58rem}.leadership-info-dialog .event-dialog-body{display:flex;align-items:center;justify-content:center}.leadership-info-empty{text-align:center;color:var(--ini-secondary-gray)}.leadership-info-empty i{display:block;margin-bottom:.5rem;color:var(--ini-primary-blue);font-size:2rem}.leadership-info-empty strong,.leadership-info-empty span{display:block}.leadership-info-empty strong{color:var(--ini-primary-navy);font-size:.78rem}.leadership-info-empty span{margin-top:.3rem;font-size:.65rem}@media(max-width:991px){.bottom-leadership{grid-template-columns:1fr}}
</style>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="admin-main">
<?php include __DIR__ . '/../layouts/topbar.php'; ?>
<div class="admin-content"><div class="dashboard-container leadership-page">
    <div class="page-header leadership-header"><div><h1 class="page-title">Leadership &amp; Committees</h1><p class="page-subtitle">Manage INI's leadership team, committees, and organizational structure.</p></div><div class="leadership-actions"><button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-direct-action="leadership-chart"><i class="bi bi-diagram-3 me-1"></i>Organization Chart</button><button class="btn btn-primary btn-sm rounded-pill" type="button" data-leadership-create><i class="bi bi-person-plus me-1"></i>Add Member</button></div></div>
    <div class="leadership-stats"><div class="ini-card leader-stat"><i class="bi bi-people-fill blue"></i><div><small>Total Members</small><strong><?= $memberCount ?></strong><em>From database</em></div></div><div class="ini-card leader-stat"><i class="bi bi-award-fill gold"></i><div><small>Committees</small><strong>0</strong><em>Configured committees</em></div></div><div class="ini-card leader-stat"><i class="bi bi-person-badge-fill purple"></i><div><small>Leadership Roles</small><strong><?= $positionCount ?></strong><em>From database</em></div></div><div class="ini-card leader-stat"><i class="bi bi-globe2 green"></i><div><small>Institutions</small><strong>0</strong><em>Optional profile data</em></div></div></div>
    <div class="leadership-tabs"><button class="active">All Members <span><?= $memberCount ?></span></button></div>
    <div class="leadership-layout">
        <section class="ini-card member-card">
            <div class="member-heading"><div><h2>Leadership Members</h2><p>Manage the leadership team and executive roles.</p></div><button class="btn btn-primary btn-sm rounded-pill" type="button" data-leadership-create><i class="bi bi-person-plus me-1"></i>Add Member</button></div>
            <form class="member-toolbar" method="get"><input type="hidden" name="page" value="admin/leadership"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" name="search" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Search members..."></div><button class="btn btn-outline-secondary btn-sm" type="submit">Search</button></form>
            <div class="member-grid">
            <?php foreach ($members as $item):
                $photo = trim((string)($item['photo'] ?? ''));
                if ($photo === '') $photo = $imageFallback; elseif (!preg_match('#^https?://#i', $photo)) $photo = USER_BASE_URL . ltrim($photo, '/');
            ?>
                <button class="member-tile <?= $member && (int)$member['id'] === (int)$item['id'] ? 'selected' : '' ?>" type="button" data-leadership-edit="<?= (int)$item['id'] ?>"><img src="<?= htmlspecialchars($photo) ?>" onerror="this.onerror=null;this.src='<?= htmlspecialchars($imageFallback, ENT_QUOTES) ?>';" alt=""><strong><?= htmlspecialchars($item['name']) ?></strong><span><?= htmlspecialchars($item['position_title'] ?? 'Leadership Member') ?></span><small><?= htmlspecialchars($item['institution'] ?? '') ?></small><em><i class="bi bi-circle-fill"></i> Active</em></button>
            <?php endforeach; ?>
            <?php if (!$members): ?><div class="leadership-empty"><i class="bi bi-people"></i><strong>No leadership members yet</strong><span>Use Add Member to create the first profile.</span></div><?php endif; ?>
            </div>
        </section>
        <aside class="ini-card profile-card">
        <?php if ($member):
            $profilePhoto = trim((string)($member['photo'] ?? '')); if ($profilePhoto === '') $profilePhoto = $imageFallback; elseif (!preg_match('#^https?://#i', $profilePhoto)) $profilePhoto = USER_BASE_URL . ltrim($profilePhoto, '/');
        ?>
            <div class="profile-heading"><div><h2><?= htmlspecialchars($member['name']) ?></h2><span><?= htmlspecialchars($member['position_title'] ?? 'Leadership Member') ?></span></div><button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-leadership-edit="<?= (int)$member['id'] ?>"><i class="bi bi-pencil me-1"></i>Edit</button></div>
            <div class="profile-main"><img src="<?= htmlspecialchars($profilePhoto) ?>" onerror="this.onerror=null;this.src='<?= htmlspecialchars($imageFallback, ENT_QUOTES) ?>';" alt=""><div><strong><?= htmlspecialchars($member['name']) ?></strong><p><?= htmlspecialchars($member['position_title'] ?? '') ?></p><span class="active-label">● Active</span></div></div>
            <div class="profile-bio"><h3>Biography</h3><p><?= nl2br(htmlspecialchars(($current_lang ?? 'en') === 'id' && !empty($member['bio_id']) ? $member['bio_id'] : ($member['bio_en'] ?? ''))) ?></p></div>
            <div class="profile-footer"><form method="post" action="index.php?page=admin/leadership/delete&id=<?= (int)$member['id'] ?>" onsubmit="return confirm('Delete this member?')"><?= csrf_field() ?><button" class="btn btn-outline-danger btn-sm rounded-pill"><i class="bi bi-trash3 me-1"></i>Remove</button></form></div>
        <?php else: ?><div class="leadership-empty"><i class="bi bi-person-badge"></i><strong>Select a member</strong><span>Choose a member to view and edit the profile.</span></div><?php endif; ?>
        </aside>
    </div>
    <div class="bottom-leadership">
        <section class="ini-card"><div class="bottom-heading"><h2>Committees Management</h2><button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-leadership-committees>Manage Committees</button></div><p>Organize members into committees and working groups.</p><div class="leadership-empty compact"><i class="bi bi-diagram-3"></i><span>No committees configured yet.</span></div></section>
        <section class="ini-card featured-profile"><div class="bottom-heading"><h2>Featured Profile</h2><button class="btn btn-link btn-sm" type="button" data-leadership-featured>Manage</button></div><div class="leadership-empty compact"><i class="bi bi-person-badge"></i><span>No featured profile selected.</span></div></section>
    </div>
</div></div></main>
<script src="<?= ADMIN_ASSETS_URL ?>vendor/tinymce/tinymce.min.js"></script>
<dialog id="leadershipDialog" class="event-create-dialog" aria-labelledby="leadershipDialogTitle">
    <form method="post" enctype="multipart/form-data" action="index.php?page=admin/leadership/store">
        <div class="event-dialog-header"><div><h2 id="leadershipDialogTitle"><i class="bi bi-person-plus"></i><span data-leadership-dialog-title>Add Leadership Member</span></h2><p>Create or update a leadership profile.</p></div><button type="button" class="event-dialog-close" data-leadership-close>&times;</button></div>
        <div class="event-dialog-body"><?= csrf_field() ?><input type="hidden" name="existing_photo" data-leadership-existing><div class="event-dialog-grid">
            <div class="event-dialog-full"><label>Name</label><input name="name" class="form-control" required maxlength="150"></div>
            <div><label>Position</label><select name="position_id" class="form-select"><option value="">Select position</option><?php foreach ($positions as $position): ?><option value="<?= (int)$position['id'] ?>"><?= htmlspecialchars($position['title_en']) ?></option><?php endforeach; ?></select></div>
            <div><label>New position (optional)</label><input name="position_title" class="form-control" maxlength="100"></div>
            <div class="event-dialog-full"><label>Photo</label><input type="file" name="photo_upload" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp"></div>
            <div class="event-dialog-full"><label>Biography (English)</label><textarea id="leadershipBioEn" name="bio_en" rows="4" class="form-control"></textarea></div>
            <div class="event-dialog-full"><label>Biography (Indonesia)</label><textarea id="leadershipBioId" name="bio_id" rows="4" class="form-control"></textarea></div>
            <div><label>Sort order</label><input name="sort_order" type="number" min="0" class="form-control" value="0"></div>
        </div></div>
        <div class="event-dialog-footer"><button type="button" class="btn btn-light rounded-pill" data-leadership-close>Cancel</button><button type="submit" class="btn btn-primary rounded-pill">Save Member</button></div>
    </form>
</dialog>
<dialog id="leadershipInfoDialog" class="event-create-dialog leadership-info-dialog">
    <div class="event-dialog-header"><div><h2><i class="bi bi-diagram-3"></i><span data-leadership-info-title>Organization Chart</span></h2><p data-leadership-info-copy>Leadership information from the database.</p></div><button type="button" class="event-dialog-close" data-leadership-info-close>&times;</button></div>
    <div class="event-dialog-body"><div class="leadership-info-empty"><i class="bi bi-info-circle"></i><strong data-leadership-info-message>No organizational data has been configured yet.</strong><span>Add leadership members to build this section.</span></div></div>
    <div class="event-dialog-footer"><button type="button" class="btn btn-primary rounded-pill" data-leadership-info-close>Close</button></div>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var dialog = document.getElementById('leadershipDialog');
    var form = dialog ? dialog.querySelector('form') : null;
    function initBiographyEditors() {
        if (!window.tinymce) return Promise.resolve();
        var selectors = ['#leadershipBioEn', '#leadershipBioId'].filter(function (selector) {
            return document.querySelector(selector) && !tinymce.get(selector.substring(1));
        });
        if (!selectors.length) return Promise.resolve();
        return tinymce.init({
            selector: selectors.join(', '),
            license_key: 'gpl',
            base_url: '<?= ADMIN_ASSETS_URL ?>vendor/tinymce',
            menubar: false,
            plugins: 'advlist autolink lists link charmap preview searchreplace visualblocks code fullscreen table wordcount emoticons',
            toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link table | removeformat code fullscreen',
            height: 220,
            branding: false
        }).then(function () {
            dialog.classList.add('leadership-editors-ready');
        });
    }
    function openMember(data) {
        if (!dialog || !form) return;
        form.action = data && data.id ? 'index.php?page=admin/leadership/update&id=' + data.id : 'index.php?page=admin/leadership/store';
        form.querySelector('[name="name"]').value = data ? data.name : '';
        form.querySelector('[name="position_id"]').value = data ? data.position_id : '';
        form.querySelector('[name="position_title"]').value = '';
        var editorEn = window.tinymce ? tinymce.get('leadershipBioEn') : null;
        var editorId = window.tinymce ? tinymce.get('leadershipBioId') : null;
        if (editorEn && editorId) {
            editorEn.setContent(data ? data.bio_en : '');
            editorId.setContent(data ? data.bio_id : '');
        } else {
            form.querySelector('[name="bio_en"]').value = data ? data.bio_en : '';
            form.querySelector('[name="bio_id"]').value = data ? data.bio_id : '';
        }
        form.querySelector('[name="sort_order"]').value = data ? data.sort_order : 0;
        form.querySelector('[data-leadership-dialog-title]').textContent = data ? 'Edit Leadership Member' : 'Add Leadership Member';
        dialog.showModal();
        initBiographyEditors().then(function () {
            var loadedEn = tinymce.get('leadershipBioEn');
            var loadedId = tinymce.get('leadershipBioId');
            if (loadedEn) loadedEn.setContent(data ? data.bio_en : '');
            if (loadedId) loadedId.setContent(data ? data.bio_id : '');
        });
    }
    document.querySelectorAll('[data-leadership-create]').forEach(function (button) { button.addEventListener('click', function (event) { event.preventDefault(); event.stopPropagation(); openMember(null); }); });
    document.querySelectorAll('[data-leadership-edit]').forEach(function (button) { button.addEventListener('click', function () { window.location.href = 'index.php?page=admin/leadership/edit&id=' + button.dataset.leadershipEdit; }); });
    form.addEventListener('submit', function () { if (window.tinymce) tinymce.triggerSave(); });
    dialog.querySelectorAll('[data-leadership-close]').forEach(function (button) { button.addEventListener('click', function () { dialog.close(); }); });
    var infoDialog = document.getElementById('leadershipInfoDialog');
    document.querySelector('[data-direct-action="leadership-chart"]').addEventListener('click', function () {
        infoDialog.querySelector('[data-leadership-info-title]').textContent = 'Organization Chart';
        infoDialog.querySelector('[data-leadership-info-copy]').textContent = 'Review the leadership structure managed in INI.';
        infoDialog.querySelector('[data-leadership-info-message]').textContent = 'No organizational chart has been configured yet.';
        infoDialog.showModal();
    });
    document.querySelector('[data-leadership-committees]').addEventListener('click', function () {
        infoDialog.querySelector('[data-leadership-info-title]').textContent = 'Committees Management';
        infoDialog.querySelector('[data-leadership-info-copy]').textContent = 'Committee management will use the configured committee records.';
        infoDialog.querySelector('[data-leadership-info-message]').textContent = 'No committees have been configured yet.';
        infoDialog.showModal();
    });
    document.querySelector('[data-leadership-featured]').addEventListener('click', function () {
        infoDialog.querySelector('[data-leadership-info-title]').textContent = 'Featured Profile';
        infoDialog.querySelector('[data-leadership-info-copy]').textContent = 'Select a leadership member to feature on the public website.';
        infoDialog.querySelector('[data-leadership-info-message]').textContent = 'No featured profile has been selected yet.';
        infoDialog.showModal();
    });
    infoDialog.querySelectorAll('[data-leadership-info-close]').forEach(function (button) { button.addEventListener('click', function () { infoDialog.close(); }); });
});
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
