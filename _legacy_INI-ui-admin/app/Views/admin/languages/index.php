<?php $extra_css = ['/assets/css/languages.css']; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="admin-main">
<?php include __DIR__ . '/../layouts/topbar.php'; ?>
<?php
$languageRows = $languages ?? [];
$languageCount = count($languageRows);
$activeLanguageCount = count(array_filter($languageRows, static fn (array $language): bool => ($language['status'] ?? '') === 'Active'));
?>
<div class="admin-content"><div class="dashboard-container languages-page">
    <div class="page-header languages-header">
        <div><h1 class="page-title">Languages</h1><p class="page-subtitle">Manage languages and translation content for your website.</p></div>
        <button class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addLanguageModal"><i class="bi bi-plus-lg me-1"></i>Add Language</button>
    </div>

    <div class="language-stats">
        <div class="ini-card language-stat"><i class="bi bi-globe2"></i><div><small>Total Languages</small><strong><?= $languageCount ?></strong><span><?= e(implode(', ', array_map(static fn (array $language): string => strtoupper((string)$language['code']), $languageRows))) ?></span></div></div>
        <div class="ini-card language-stat"><i class="bi bi-file-earmark-text"></i><div><small>Translations</small><strong>84</strong><span>pages, sections, and content</span></div></div>
        <div class="ini-card language-stat"><i class="bi bi-check2-circle"></i><div><small>Completed</small><strong>72</strong><span>86% of total</span></div></div>
        <div class="ini-card language-stat"><i class="bi bi-clock"></i><div><small>Pending</small><strong>12</strong><span>14% of total</span></div></div>
    </div>

    <div class="languages-layout">
        <section class="ini-card language-table-card">
            <div class="language-card-heading"><h2>Languages</h2></div>
            <div class="language-toolbar">
                <div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" placeholder="Search languages..."></div>
                <select class="form-select form-select-sm"><option>All Status</option><option>Active</option><option>Inactive</option></select>
                <select class="form-select form-select-sm"><option>All Content Types</option><option>Pages</option><option>News</option><option>Programs</option></select>
                <button class="btn btn-outline-secondary btn-sm language-filter" title="More filters"><i class="bi bi-sliders2"></i></button>
            </div>
            <div class="language-table-wrap"><table class="table language-table align-middle mb-0">
                <thead><tr><th class="check-cell"><input type="checkbox"></th><th>Language</th><th>Code</th><th>Default</th><th>Status</th><th>Translation Progress</th><th>Last Updated</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($languageRows as $language): ?><tr><td class="check-cell"><input type="checkbox"></td><td><div class="language-name"><span class="language-flag <?= strtolower(e($language['code'])) ?>"><?= e($language['code']) ?></span><span><strong><?= e($language['name']) ?></strong><small><?= e($language['native_name']) ?></small></span></div></td><td><?= e($language['code']) ?></td><td><?= !empty($language['is_default']) ? '<span class="default-badge">Default</span>' : '–' ?></td><td><span class="language-status"><i class="bi bi-circle-fill"></i><?= e($language['status']) ?></span></td><td><div class="progress-info"><strong>100%</strong><div class="progress"><div class="progress-bar" style="width:100%"></div></div></div></td><td><span class="updated-date"><?= e($language['updated_at'] ?? '') ?></span></td><td><?php if (empty($language['is_default'])): ?><form method="post" action="index.php?page=admin/languages/delete&id=<?= (int)$language['id'] ?>" onsubmit="return confirm('Delete this language?')"><?= csrf_field() ?><button" class="language-more" title="Delete"><i class="bi bi-trash"></i></button></form><?php endif; ?></td></tr><?php endforeach; ?>
                </tbody>
            </table></div>
            <div class="languages-footer">Showing <strong><?= $languageCount ?></strong> languages</div>
        </section>

        <aside class="language-sidebar">
            <section class="ini-card translation-card">
                <div class="language-side-heading"><h2>Translation Management</h2><a href="#">View All <i class="bi bi-arrow-right"></i></a></div>
                <div class="translation-tabs"><button class="active">Overview</button><button>Content by Language</button></div>
                <div class="translation-item"><div class="translation-title"><span class="language-flag uk">UK</span><strong>English (US)</strong><em>Complete</em></div><div class="translation-progress"><div class="progress"><div class="progress-bar" style="width:96%"></div></div><span>96% translated <small>48 / 50 items</small></span></div><button class="manage-translation"><i class="bi bi-translate me-1"></i>Manage Translations <i class="bi bi-arrow-right"></i></button></div>
                <div class="translation-item"><div class="translation-title"><span class="language-flag id">ID</span><strong>Bahasa Indonesia</strong><em>Complete</em></div><div class="translation-progress"><div class="progress"><div class="progress-bar" style="width:100%"></div></div><span>100% translated <small>50 / 50 items</small></span></div><button class="manage-translation"><i class="bi bi-translate me-1"></i>Manage Translations <i class="bi bi-arrow-right"></i></button></div>
            </section>
            <section class="ini-card language-quick-actions"><h2>Quick Actions</h2><button><i class="bi bi-translate"></i>Translate Content<i class="bi bi-arrow-right"></i></button><button><i class="bi bi-arrow-repeat"></i>Sync Translations<i class="bi bi-arrow-right"></i></button><button><i class="bi bi-file-earmark-arrow-down"></i>Export Translations<i class="bi bi-arrow-right"></i></button></section>
        </aside>
    </div>
</div></div></main>
<div class="modal fade" id="addLanguageModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post" action="index.php?page=admin/languages/store"><div class="modal-header"><h5 class="modal-title">Add Language</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><?= csrf_field() ?><label class="form-label">Name</label><input name="name" class="form-control mb-2" required><label class="form-label">Native name</label><input name="native_name" class="form-control mb-2" required><label class="form-label">Code</label><input name="code" class="form-control" maxlength="5" required><label class="form-check mt-3"><input type="checkbox" name="is_default" value="1" class="form-check-input"> Default language</label></div><div class="modal-footer"><button class="btn btn-primary">Save</button></div></form></div></div></div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const languageModal = document.getElementById('addLanguageModal');
    if (!languageModal) return;
    languageModal.addEventListener('hide.bs.modal', function () {
        if (languageModal.contains(document.activeElement)) {
            document.activeElement.blur();
        }
    });
});
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
