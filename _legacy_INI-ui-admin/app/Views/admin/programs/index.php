<?php
$extra_css = ['/assets/css/programs.css?v=20260924'];
?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="admin-content">
        <div class="dashboard-container programs-page">
            <?php $editingProgram = $program ?? null; ?>
            <?php if (!empty($flash_success)): ?><div class="alert alert-success alert-dismissible fade show small" role="alert"><?= htmlspecialchars($flash_success) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?>
            <?php if (!empty($flash_error)): ?><div class="alert alert-danger alert-dismissible fade show small" role="alert"><?= htmlspecialchars($flash_error) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?>
            <div class="page-header programs-header">
                <div>
                    <h1 class="page-title">Programs</h1>
                    <p class="page-subtitle">Manage INI's research, education, and community programs.</p>
                </div>
                <div class="programs-actions">
                    <button type="button" data-program-create class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-plus-lg me-1"></i>Add Program</button>
                    <?php $previewUrl = USER_BASE_URL . 'programs.php' . (!empty($editingProgram['id'] ?? null) ? '?preview_id=' . (int)$editingProgram['id'] : ''); ?>
                    <a href="<?= htmlspecialchars($previewUrl) ?>" target="_blank" rel="noopener" data-direct-action="program-preview" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-eye me-1"></i>Preview Website</a>
                </div>
            </div>

            <div class="program-stats">
                <div class="ini-card program-stat"><span class="stat-symbol blue"><i class="bi bi-journal-bookmark-fill"></i></span><div><small>Total Programs</small><strong><?= (int)($program_stats['active'] ?? 0) ?></strong><em>From database</em></div></div>
                <div class="ini-card program-stat"><span class="stat-symbol yellow"><i class="bi bi-star-fill"></i></span><div><small>Featured Programs</small><strong><?= (int)($program_stats['featured'] ?? 0) ?></strong><em>From database</em></div></div>
                <div class="ini-card program-stat"><span class="stat-symbol purple"><i class="bi bi-file-earmark-check-fill"></i></span><div><small>Total Applications</small><strong><?= (int)($program_stats['applications'] ?? 0) ?></strong><em>No applications yet</em></div></div>
                <div class="ini-card program-stat"><span class="stat-symbol red"><i class="bi bi-building"></i></span><div><small>Partner Organizations</small><strong><?= (int)($program_stats['partners'] ?? 0) ?></strong><em>No partners yet</em></div></div>
            </div>

            <div class="programs-layout">
                <section class="ini-card program-list-card">
                    <div class="program-list-heading"><div><h2>All Programs</h2><p>Manage and organize your programs.</p></div><button type="button" data-program-create class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-plus-lg me-1"></i>Add Program</button></div>
                    <div class="program-tabs"><button class="active">All <span><?= count($programs) ?></span></button><?php foreach (($program_category_counts ?? []) as $category => $count): ?><button><?= htmlspecialchars($category) ?> <span><?= (int)$count ?></span></button><?php endforeach; ?></div>
                    <div class="program-list-toolbar"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span><input type="search" class="form-control" placeholder="Search programs..."></div><select class="form-select form-select-sm"><option>Sort: Recently Updated</option><option>Sort: A-Z</option><option>Sort: Participants</option></select></div>
                    <div class="program-items">
                        <?php
                        $programs = array_map(function (array $program) use ($current_lang): array {
                            if (isset($program['title_en'])) {
                                $name = $current_lang === 'id' && !empty($program['title_id']) ? $program['title_id'] : $program['title_en'];
                                $description = $current_lang === 'id' && !empty($program['description_id'])
                                    ? $program['description_id']
                                    : ($program['description_en'] ?? ($program['subtitle_en'] ?? ''));
                                $description = trim((string)preg_replace('/\s+/', ' ', strip_tags((string)$description)));
                                $image = trim((string)($program['image'] ?? ''));
                                if ($image === '') {
                                    $image = USER_BASE_URL . 'assets/images/brain-hero.svg';
                                } elseif (!preg_match('#^https?://#i', $image)) {
                                    $image = USER_BASE_URL . ltrim($image, '/');
                                }
                                return ['id' => $program['id'] ?? 0, 'name' => $name, 'type' => $program['category'] ?? 'Education', 'desc' => $description, 'participants' => $program['participants'] ?? 0, 'status' => !empty($program['is_flagship']) ? 'Featured' : 'Active', 'image' => $image, 'selected' => false];
                            }
                            return $program;
                        }, $programs);
                        foreach ($programs as $programItem): ?>
                            <button type="button" class="program-item <?= !empty($programItem['selected']) ? 'selected' : '' ?>" data-program-id="<?= (int)($programItem['id'] ?? 0) ?>" aria-label="Edit <?= htmlspecialchars($programItem['name']) ?>">
                                <img src="<?= htmlspecialchars($programItem['image']) ?>" alt="" onerror="this.onerror=null;this.src='<?= htmlspecialchars(USER_BASE_URL . 'assets/images/brain-hero.svg', ENT_QUOTES) ?>';">
                                <span class="program-item-content"><strong><?= htmlspecialchars($programItem['name']) ?></strong><small><?= htmlspecialchars($programItem['desc']) ?></small><span class="program-meta"><b><?= htmlspecialchars($programItem['type']) ?></b><i class="bi bi-people me-1"></i><?= htmlspecialchars($programItem['participants']) ?> participants</span></span>
                                <span class="program-item-right"><em class="<?= strtolower($programItem['status']) ?>"><?= htmlspecialchars($programItem['status']) ?></em><i class="bi bi-chevron-right"></i></span>
                            </button>
                        <?php endforeach; if (empty($programs)): ?>
                            <div class="program-empty-state"><i class="bi bi-journal-plus"></i><strong>No programs yet</strong><span>Add your first program to see it here.</span></div>
                        <?php endif; ?>
                    </div>
                    <div class="program-list-footer">Showing <strong><?= count($programs) ?></strong> program<?= count($programs) === 1 ? '' : 's' ?></div>
                </section>

                <section class="ini-card program-editor-card">
                    <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars(ADMIN_BASE_URL . 'index.php?page=admin/programs/' . ($editingProgram ? 'update&id=' . (int)$editingProgram['id'] : 'store')) ?>">
                    <div class="program-editor-header"><div><h2><?= $editingProgram ? 'Edit Program' : 'Create Program' ?></h2><span class="program-status active"><?= !empty($editingProgram['is_flagship']) ? 'Featured' : 'Active' ?></span></div><div><button type="button" class="icon-button"><i class="bi bi-three-dots"></i></button><button type="submit" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-check2 me-1"></i>Save Changes</button></div></div>
                    <div class="program-editor-body">
                        <?= csrf_field() ?>
                        <label>Program Name (English)</label><input name="title_en" required class="form-control form-control-sm" value="<?= htmlspecialchars($editingProgram['title_en'] ?? '') ?>">
                        <label class="mt-3">Program Name (Indonesia)</label><input name="title_id" class="form-control form-control-sm" value="<?= htmlspecialchars($editingProgram['title_id'] ?? '') ?>">
                        <div class="row g-2 mt-1"><div class="col-md-6"><label>Program Type</label><select name="category" class="form-select form-select-sm"><?php foreach (['Research','Education','Community'] as $category): ?><option <?= ($editingProgram['category'] ?? '') === $category ? 'selected' : '' ?>><?= $category ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label>Featured</label><select name="is_flagship" class="form-select form-select-sm"><option value="0">Standard</option><option value="1" <?= !empty($editingProgram['is_flagship']) ? 'selected' : '' ?>>Featured</option></select></div></div>
                        <label class="mt-3">Short Description</label><textarea id="editProgramSubtitleEn" name="subtitle_en" class="form-control form-control-sm program-short-description-editor" rows="2"><?= htmlspecialchars($editingProgram['subtitle_en'] ?? '') ?></textarea>
                        <label class="mt-3">Short Description (Indonesia)</label><textarea id="editProgramSubtitleId" name="subtitle_id" class="form-control form-control-sm program-short-description-editor" rows="2"><?= htmlspecialchars($editingProgram['subtitle_id'] ?? '') ?></textarea>
                        <label class="mt-3">Program Image</label><div class="program-image-picker">
                            <?php $programImage = $editingProgram['image'] ?? ''; ?>
                            <?php if ($programImage): ?><img src="<?= htmlspecialchars((str_starts_with($programImage, 'http') ? $programImage : USER_BASE_URL . ltrim($programImage, '/'))) ?>" alt=""><?php endif; ?>
                            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($programImage) ?>">
                            <input type="file" name="image_upload" accept="image/*" class="form-control form-control-sm mt-2">
                            <small class="text-muted">JPG, PNG, GIF, atau WebP · Maks 2MB</small>
                        </div>
                        <div class="program-editor-section"><h3>Program Description (English)</h3><textarea id="editProgramDescriptionEn" name="description_en" class="form-control form-control-sm program-description-editor" rows="5"><?= htmlspecialchars($editingProgram['description_en'] ?? '') ?></textarea></div>
                        <div class="program-editor-section"><h3>Program Description (Indonesia)</h3><textarea id="editProgramDescriptionId" name="description_id" class="form-control form-control-sm program-description-editor" rows="5"><?= htmlspecialchars($editingProgram['description_id'] ?? '') ?></textarea></div>
                        <div class="program-editor-footer"><?php if ($editingProgram): ?><button type="button" class="btn btn-outline-danger btn-sm rounded-pill" data-crud-delete="programs" data-id="<?= (int)$editingProgram['id'] ?>"><i class="bi bi-trash3 me-1"></i>Delete Program</button><?php endif; ?><button type="submit" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-check2 me-1"></i><?= $editingProgram ? 'Save Changes' : 'Create Program' ?></button></div>
                    </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</main>
<script src="<?= ADMIN_ASSETS_URL ?>vendor/tinymce/tinymce.min.js"></script>
<dialog id="programCreateDialog" class="program-create-dialog" aria-labelledby="programCreateTitle">
    <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars(ADMIN_BASE_URL . 'index.php?page=admin/programs/store') ?>">
        <div class="program-dialog-header">
            <div>
                <h2 id="programCreateTitle"><i class="bi bi-journal-plus"></i>Add New Program</h2>
                <p>Create a bilingual program and publish it on the INI website.</p>
            </div>
            <button type="button" class="program-dialog-close" data-program-dialog-close aria-label="Close">&times;</button>
        </div>
        <div class="program-dialog-body">
            <?= csrf_field() ?>
            <div class="program-dialog-grid">
                <div><label for="programTitleEn">Program Name (English)</label><input id="programTitleEn" name="title_en" required maxlength="150" class="form-control" autocomplete="off"></div>
                <div><label for="programTitleId">Program Name (Indonesia)</label><input id="programTitleId" name="title_id" maxlength="150" class="form-control" autocomplete="off"></div>
                <div><label for="programCategory">Program Type</label><select id="programCategory" name="category" class="form-select"><option value="Research">Research</option><option value="Education" selected>Education</option><option value="Community">Community</option></select></div>
                <div><label for="programFeatured">Featured</label><select id="programFeatured" name="is_flagship" class="form-select"><option value="0">Standard</option><option value="1">Featured</option></select></div>
                <div class="program-dialog-full"><label for="programSubtitleEn">Short Description (English)</label><textarea id="programSubtitleEn" name="subtitle_en" maxlength="255" rows="2" class="form-control program-short-description-editor"></textarea></div>
                <div class="program-dialog-full"><label for="programSubtitleId">Short Description (Indonesia)</label><textarea id="programSubtitleId" name="subtitle_id" maxlength="255" rows="2" class="form-control program-short-description-editor"></textarea></div>
                <div class="program-dialog-full"><label for="programDescriptionEn">Description (English)</label><textarea id="programDescriptionEn" name="description_en" rows="6" class="form-control program-description-editor"></textarea></div>
                <div class="program-dialog-full"><label for="programDescriptionId">Description (Indonesia)</label><textarea id="programDescriptionId" name="description_id" rows="6" class="form-control program-description-editor"></textarea></div>
                <div class="program-dialog-full"><label for="programImage">Program Image</label><input id="programImage" type="file" name="image_upload" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control"><small>JPG, PNG, GIF, atau WebP. Maksimal 2 MB.</small></div>
            </div>
        </div>
        <div class="program-dialog-footer">
            <button type="button" class="btn btn-light rounded-pill" data-program-dialog-close>Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill"><i class="bi bi-check2 me-1"></i>Save Program</button>
        </div>
    </form>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function initProgramEditors() {
        if (!window.tinymce) return;
        tinymce.init({
            selector: '#programDescriptionEn, #programDescriptionId, #editProgramDescriptionEn, #editProgramDescriptionId',
            license_key: 'gpl',
            base_url: '<?= ADMIN_ASSETS_URL ?>vendor/tinymce',
            menubar: false,
            plugins: 'advlist autolink lists link charmap preview searchreplace visualblocks code fullscreen table wordcount emoticons codesample directionality quickbars',
            toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link table | blockquote codesample | ltr rtl | removeformat code fullscreen',
            height: 250,
            min_height: 220,
            resize: true,
            branding: false,
            promotion: false,
            toolbar_mode: 'sliding',
            statusbar: true,
            elementpath: false,
            content_style: 'body { font-family: Inter, Arial, sans-serif; font-size: 14px; color: #1F2937; line-height: 1.65; padding: 10px; }',
            setup: function (editor) {
                editor.on('init', function () {
                    editor.getContainer().setAttribute('data-editor-ready', 'true');
                });
            }
        });
        tinymce.init({
            selector: '#programSubtitleEn, #programSubtitleId, #editProgramSubtitleEn, #editProgramSubtitleId',
            license_key: 'gpl',
            base_url: '<?= ADMIN_ASSETS_URL ?>vendor/tinymce',
            menubar: false,
            plugins: 'advlist autolink lists link charmap preview code fullscreen wordcount',
            toolbar: 'undo redo | bold italic underline | forecolor | bullist numlist | link | removeformat | fullscreen',
            height: 150,
            min_height: 130,
            resize: true,
            branding: false,
            promotion: false,
            toolbar_mode: 'sliding',
            statusbar: true,
            elementpath: false,
            content_style: 'body { font-family: Inter, Arial, sans-serif; font-size: 14px; color: #1F2937; line-height: 1.6; padding: 10px; }',
            setup: function (editor) {
                editor.on('init', function () {
                    editor.getContainer().setAttribute('data-editor-ready', 'true');
                });
            }
        });
    }
    initProgramEditors();

    document.addEventListener('click', function (event) {
        var createButton = event.target.closest('[data-program-create]');
        if (createButton) {
            event.preventDefault();
            event.stopImmediatePropagation();
            var dialog = document.getElementById('programCreateDialog');
            if (dialog && typeof dialog.showModal === 'function' && !dialog.open) {
                dialog.showModal();
                var firstInput = document.getElementById('programTitleEn');
                if (firstInput) firstInput.focus();
            }
            return;
        }
        var closeButton = event.target.closest('[data-program-dialog-close]');
        if (closeButton) {
            event.preventDefault();
            event.stopImmediatePropagation();
            var openDialog = document.getElementById('programCreateDialog');
            if (openDialog && openDialog.open) openDialog.close();
        }
    }, true);

    var items = Array.from(document.querySelectorAll('.program-item'));
    var tabs = Array.from(document.querySelectorAll('.program-tabs button'));
    var search = document.querySelector('.program-list-toolbar input[type="search"]');
    var sort = document.querySelector('.program-list-toolbar select');
    var list = document.querySelector('.program-items');
    var activeCategory = 'All';

    function refreshList() {
        var query = search ? search.value.trim().toLowerCase() : '';
        var visible = items.filter(function (item) {
            var category = item.querySelector('.program-meta b');
            var text = item.textContent.toLowerCase();
            return (activeCategory === 'All' || (category && category.textContent.trim() === activeCategory)) && (!query || text.indexOf(query) !== -1);
        });
        if (sort && sort.value === 'Sort: A-Z') {
            visible.sort(function (a, b) { return a.textContent.localeCompare(b.textContent); });
        }
        items.forEach(function (item) { item.hidden = visible.indexOf(item) === -1; });
        if (list) visible.forEach(function (item) { list.appendChild(item); });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activeCategory = tab.textContent.replace(/\s+\d+$/, '').trim();
            tabs.forEach(function (item) { item.classList.toggle('active', item === tab); });
            refreshList();
        });
    });
    if (search) search.addEventListener('input', refreshList);
    if (sort) sort.addEventListener('change', refreshList);
    document.querySelectorAll('.program-list-footer button:not([disabled])').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            document.querySelectorAll('.program-list-footer button').forEach(function (item) { item.classList.remove('active'); });
            button.classList.add('active');
            refreshList();
        });
    });

    document.querySelectorAll('[data-program-id]').forEach(function (item) {
        item.addEventListener('click', function () {
            var id = parseInt(item.dataset.programId || '0', 10);
            if (id > 0) {
                window.location.href = 'index.php?page=admin/programs/edit&id=' + encodeURIComponent(id);
            }
        });
    });

    var menuButton = document.querySelector('.program-editor-header .icon-button');
    if (menuButton) {
        menuButton.addEventListener('click', function () {
            var id = <?= (int)($editingProgram['id'] ?? 0) ?>;
            if (!id) {
                window.alert('Save the program first before using program actions.');
                return;
            }
            var menu = document.getElementById('programEditorActions');
            if (menu) {
                menu.hidden = !menu.hidden;
                return;
            }
            menu = document.createElement('div');
            menu.id = 'programEditorActions';
            menu.className = 'program-editor-actions-menu';
            menu.innerHTML = '<button type="button" data-crud-delete="programs" data-id="' + id + '"><i class="bi bi-trash3 me-1"></i>Delete Program</button>';
            menuButton.parentElement.appendChild(menu);
        });
    }
    var createForm = document.querySelector('#programCreateDialog form');
    if (createForm) {
        createForm.addEventListener('submit', function () {
            if (window.tinymce) tinymce.triggerSave();
        });
    }
    var editForm = document.querySelector('.program-editor-card form');
    if (editForm) {
        editForm.addEventListener('submit', function () {
            if (window.tinymce) tinymce.triggerSave();
        });
    }
    refreshList();
});
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
