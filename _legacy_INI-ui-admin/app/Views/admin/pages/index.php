<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<style>
    .page-editor { max-width: 1700px; }
    .page-editor .breadcrumb { font-size: .72rem; margin-bottom: .65rem; }
    .page-editor .breadcrumb a { color: var(--ini-primary-blue); text-decoration: none; }
    .page-editor-header { align-items: flex-start; }
    .page-editor-header .page-title { font-size: 1.35rem; }
    .page-editor-header .page-subtitle { font-size: .76rem; line-height: 1.45; }
    .page-editor-actions { display: flex; gap: .35rem; flex-wrap: wrap; justify-content: flex-end; }
    .page-editor-actions .btn { font-size: .68rem; }
    .page-editor-grid { display: grid; grid-template-columns: 220px minmax(430px, 1fr) 260px; gap: .85rem; align-items: start; }
    .page-editor-grid .ini-card { height: auto; padding: .85rem; }
    .editor-card-title { color: var(--ini-primary-navy); font-size: .88rem; font-weight: 700; margin: 0; }
    .editor-card-help { color: var(--ini-secondary-gray); font-size: .64rem; margin: .2rem 0 0; }
    .sections-list { display: flex; flex-direction: column; gap: .16rem; margin-top: .75rem; }
    .page-section { width: 100%; display: flex; align-items: center; gap: .35rem; padding: .48rem .3rem; border: 1px solid transparent; border-radius: 5px; background: transparent; color: var(--ini-dark-text); text-align: left; font-size: .69rem; }
    .page-section:hover, .page-section.active { background: var(--ini-light-blue); border-color: #bdd8f5; }
    .page-section.active { color: var(--ini-primary-navy); font-weight: 700; }
    .page-section .drag { color: #a6b2c0; font-size: .85rem; }
    .page-section .number { color: #8d9aaa; min-width: 1.15rem; font-size: .61rem; }
    .page-section .icon { color: var(--ini-primary-blue); width: 1.1rem; text-align: center; }
    .page-section .name { flex: 1; }
    .page-section .more { color: #9aa6b4; }
    .section-item-wrap { position: relative; }
    .section-item-wrap .page-section { padding-right: 2rem; }
    .section-action-trigger { position: absolute; top: 50%; right: .25rem; transform: translateY(-50%); width: 25px; height: 25px; border: 0; border-radius: 6px; background: transparent; color: #9aa6b4; }
    .section-action-trigger:hover, .section-action-trigger[aria-expanded="true"] { background: #dcecff; color: var(--ini-primary-blue); }
    .section-action-menu { position: absolute; z-index: 20; top: calc(100% - .1rem); right: .25rem; min-width: 145px; padding: .3rem; border: 1px solid #dce6f1; border-radius: 9px; background: #fff; box-shadow: 0 10px 24px rgba(15, 42, 80, .16); }
    .section-action-menu button { display: flex; align-items: center; width: 100%; gap: .45rem; border: 0; border-radius: 6px; background: transparent; color: var(--ini-dark-text); font-size: .66rem; padding: .42rem .5rem; text-align: left; }
    .section-action-menu button:hover { background: var(--ini-light-blue); color: var(--ini-primary-blue); }
    .section-action-menu button[data-action="delete"]:hover { background: #fff1f2; color: #dc2626; }
    .add-section { width: 100%; border: 0; border-top: 1px solid var(--border-color); background: transparent; color: var(--ini-primary-blue); text-align: left; font-size: .68rem; font-weight: 600; padding: .65rem .2rem .1rem; margin-top: .55rem; }
    .editor-toolbar { display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem; border-bottom: 1px solid var(--border-color); padding-bottom: .7rem; margin-bottom: .75rem; }
    .section-type { display: inline-block; background: var(--ini-light-blue); color: var(--ini-primary-blue); border-radius: 4px; padding: .24rem .45rem; font-size: .61rem; font-weight: 600; margin-top: .3rem; }
    .section-tools { display: flex; gap: .2rem; flex-wrap: wrap; justify-content: flex-end; }
    .section-tools .btn { font-size: .62rem; padding: .25rem .4rem; }
    .editor-form label, .settings-card label { display: block; color: var(--ini-dark-text); font-size: .68rem; font-weight: 700; margin-bottom: .25rem; }
    .editor-form .form-control, .settings-card .form-control, .settings-card .form-select { font-size: .7rem; }
    .editor-help { color: var(--ini-secondary-gray); font-size: .61rem; margin-top: .25rem; }
    .editor-divider { border-color: var(--border-color); margin: .95rem 0; }
    .content-title { color: var(--ini-primary-navy); font-size: .78rem; font-weight: 700; margin-bottom: .55rem; }
    .language-tabs { display: flex; border-bottom: 1px solid var(--border-color); margin-bottom: .7rem; }
    .language-tabs button { border: 0; border-bottom: 2px solid transparent; background: transparent; color: var(--ini-secondary-gray); font-size: .65rem; font-weight: 600; padding: .38rem .55rem; }
    .language-tabs button.active { color: var(--ini-primary-blue); border-bottom-color: var(--ini-primary-blue); }
    .hero-preview { margin-top: .8rem; overflow: hidden; border: 1px solid var(--border-color); border-radius: 6px; background: #0b3a82; color: #fff; min-height: 155px; position: relative; }
    .hero-preview img { width: 100%; height: 155px; object-fit: cover; opacity: .65; }
    .hero-preview-content { position: absolute; inset: 0; padding: 1.1rem; display: flex; flex-direction: column; justify-content: center; max-width: 58%; }
    .hero-preview h3 { font-size: 1rem; line-height: 1.08; margin: 0 0 .45rem; }
    .hero-preview p { font-size: .6rem; line-height: 1.4; margin: 0 0 .6rem; }
    .hero-preview .btn { align-self: flex-start; font-size: .6rem; padding: .25rem .55rem; }
    .settings-card { margin-bottom: .85rem; }
    .settings-card:last-child { margin-bottom: 0; }
    .settings-header { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: .55rem; margin-bottom: .65rem; }
    .settings-header h3 { color: var(--ini-primary-navy); font-size: .78rem; font-weight: 700; margin: 0; }
    .settings-tabs { display: flex; border-bottom: 1px solid var(--border-color); margin: -.1rem -.85rem .7rem; padding: 0 .85rem; }
    .settings-tabs button { flex: 1; border: 0; border-bottom: 2px solid transparent; background: transparent; color: var(--ini-secondary-gray); font-size: .62rem; font-weight: 600; padding: .45rem .2rem; }
    .settings-tabs button.active { color: var(--ini-primary-blue); border-bottom-color: var(--ini-primary-blue); }
    .seo-meter { height: 5px; border-radius: 4px; background: #e5e7eb; overflow: hidden; margin: .35rem 0 .65rem; }
    .seo-meter span { display: block; width: 82%; height: 100%; background: #22c55e; }
    .image-picker { border: 1px dashed #cbd5e1; border-radius: 5px; padding: .55rem; color: var(--ini-secondary-gray); font-size: .62rem; text-align: center; }
    .section-create-modal { width: min(calc(100% - 2rem), 430px); max-height: calc(100vh - 2rem); padding: 0; border: 0; border-radius: 18px; background: transparent; overflow: visible; }
    .section-create-modal::backdrop { background: rgba(8, 32, 70, .52); backdrop-filter: blur(3px); }
    .section-create-modal .modal-dialog { width: 100%; margin: 0; }
    .section-create-modal .modal-content { border: 1px solid rgba(219, 230, 244, .9); border-radius: 18px; background: #fff; box-shadow: 0 24px 70px rgba(8, 32, 70, .28), 0 4px 14px rgba(8, 32, 70, .08); overflow: hidden; }
    .section-create-modal .modal-header { min-height: 72px; padding: 1.1rem 1.35rem; background: linear-gradient(135deg, #f7faff 0%, #eef5ff 100%); border-bottom: 1px solid #e3ebf5; }
    .section-create-modal .modal-title { display: flex; align-items: center; color: var(--ini-primary-navy); font-size: 1rem; font-weight: 750; letter-spacing: -.01em; }
    .section-create-modal .modal-title i { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; margin-right: .6rem; border-radius: 9px; background: #dcecff; color: var(--ini-primary-blue); font-size: .95rem; }
    .section-create-modal .btn-close { width: 30px; height: 30px; padding: .55rem; border-radius: 9px; opacity: .55; transition: background .15s ease, opacity .15s ease; }
    .section-create-modal .btn-close:hover { background: #dcecff; opacity: 1; }
    .section-create-modal .modal-body { padding: 1.35rem; }
    .section-create-modal .modal-footer { display: flex; justify-content: flex-end; gap: .55rem; padding: .95rem 1.35rem 1.25rem; border-top: 1px solid #e9eff6; background: #fff; }
    .section-create-modal .modal-footer .btn { min-height: 40px; padding: .55rem 1rem; font-size: .75rem; font-weight: 650; }
    .section-create-modal .modal-footer .btn-primary { box-shadow: 0 5px 12px rgba(21, 101, 192, .2); }
    .section-create-modal .form-label { color: var(--ini-primary-navy); font-size: .72rem; font-weight: 700; margin-bottom: .4rem; }
    .section-create-modal .form-control, .section-create-modal .form-select { min-height: 44px; border-color: #d6e1ee; border-radius: 10px; font-size: .78rem; padding: .65rem .8rem; color: var(--ini-dark-text); }
    .section-create-modal .form-control::placeholder { color: #9aa8b8; }
    .section-create-modal .form-control:focus, .section-create-modal .form-select:focus { border-color: var(--ini-primary-blue); box-shadow: 0 0 0 .22rem rgba(21, 101, 192, .13); }
    .section-create-modal .modal-help { color: var(--ini-secondary-gray); font-size: .68rem; line-height: 1.55; margin-bottom: 1.15rem !important; }
    @media (max-width: 480px) { .section-create-modal { width: calc(100% - 1.25rem); } .section-create-modal .modal-header, .section-create-modal .modal-body { padding-left: 1rem; padding-right: 1rem; } .section-create-modal .modal-footer { padding-left: 1rem; padding-right: 1rem; } }
    @media (max-width: 1199px) { .page-editor-grid { grid-template-columns: 205px minmax(380px, 1fr); } .page-settings { grid-column: 1 / -1; display: grid; grid-template-columns: 1fr 1fr; gap: .85rem; } .page-settings .ini-card { margin: 0; } }
    @media (max-width: 767px) { .page-editor-header { flex-direction: column; } .page-editor-grid, .page-settings { display: flex; flex-direction: column; } .page-editor-grid > *, .page-settings > * { width: 100%; } .section-tools { justify-content: flex-start; } }
</style>

<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="admin-content">
        <div class="dashboard-container page-editor">
            <div class="breadcrumb">
                <a href="/admin/pages">Pages</a><i class="bi bi-chevron-right mx-1"></i>
                <span>About INI</span><i class="bi bi-chevron-right mx-1"></i><strong>Edit</strong>
            </div>

            <div class="page-header page-editor-header">
                <div>
                    <h1 class="page-title">Edit Page: About Indonesia Neuroscience Institute</h1>
                    <p class="page-subtitle">Edit your page content, structure, and settings.<br>Changes will be reflected on the website after publishing.</p>
                </div>
                <div class="page-editor-actions">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-clock-history me-1"></i>Revisions</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-box-arrow-up-right me-1"></i>View on Website</button>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-save-button><i class="bi bi-file-earmark-text me-1"></i>Save Draft</button>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill" data-save-button><i class="bi bi-cloud-arrow-up me-1"></i>Update Page</button>
                </div>
            </div>

            <div class="page-editor-grid">
                <section class="ini-card">
                    <div class="ini-card-header mb-0">
                        <div><h2 class="editor-card-title">Page Sections</h2><p class="editor-card-help">Drag to reorder sections.</p></div>
                    </div>
                    <div class="sections-list" id="pageSections" data-page-id="<?= (int)($page['id'] ?? 0) ?>">
                        <?php
                        $sections = $pageSections ?? [];
                        if (!$sections) {
                            $sections = [
                                ['section_key' => 'hero', 'title' => 'Hero Banner', 'section_type' => 'Hero Banner', 'is_visible' => 1, 'content_data' => json_encode(['headline_en' => 'Advancing Neuroscience for a Healthier Indonesia', 'description_en' => 'Collaborative research, education, and innovation towards better brain health for all.', 'cta_text' => 'Learn More', 'cta_link' => '/about'])],
                                ['section_key' => 'introduction', 'title' => 'Introduction', 'section_type' => 'Introduction', 'is_visible' => 1, 'content_data' => '{}'],
                                ['section_key' => 'who-we-are', 'title' => 'Who We Are', 'section_type' => 'Who We Are', 'is_visible' => 1, 'content_data' => '{}'],
                                ['section_key' => 'mission', 'title' => 'Mission', 'section_type' => 'Mission', 'is_visible' => 1, 'content_data' => '{}'],
                                ['section_key' => 'vision', 'title' => 'Vision', 'section_type' => 'Vision', 'is_visible' => 1, 'content_data' => '{}'],
                                ['section_key' => 'core-values', 'title' => 'Core Values', 'section_type' => 'Core Values', 'is_visible' => 1, 'content_data' => '{}'],
                                ['section_key' => 'timeline', 'title' => 'Timeline', 'section_type' => 'Timeline', 'is_visible' => 1, 'content_data' => '{}'],
                                ['section_key' => 'cta', 'title' => 'CTA (Call to Action)', 'section_type' => 'CTA', 'is_visible' => 1, 'content_data' => '{}'],
                            ];
                        }
                        foreach ($sections as $i => $section):
                            $sectionContent = is_string($section['content_data'] ?? null) ? json_decode($section['content_data'], true) : ($section['content_data'] ?? []);
                        ?>
                            <button type="button" class="page-section <?= $i === 0 ? 'active' : '' ?>" data-section-key="<?= htmlspecialchars($section['section_key']) ?>" data-section-title="<?= htmlspecialchars($section['title']) ?>" data-section-type="<?= htmlspecialchars($section['section_type'] ?? 'Content') ?>" data-section-content="<?= htmlspecialchars(json_encode($sectionContent ?: []), ENT_QUOTES, 'UTF-8') ?>" data-section-visible="<?= !empty($section['is_visible']) ? '1' : '0' ?>">
                                <span class="drag"><i class="bi bi-grip-vertical"></i></span>
                                <span class="number"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                <span class="icon"><i class="bi bi-window-dock"></i></span>
                                <span class="name"><?= htmlspecialchars($section['title']) ?></span>
                                <i class="bi bi-three-dots-vertical more"></i>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="add-section" data-add-section aria-controls="addSectionModal"><i class="bi bi-plus-lg me-1"></i>Add New Section</button>
                </section>

                <section class="ini-card">
                    <div class="editor-toolbar">
                        <div><h2 class="editor-card-title">Edit Section</h2><span class="section-type"><i class="bi bi-window-dock me-1"></i><span class="section-type-text">Section Type: Hero Banner</span></span></div>
                        <div class="section-tools">
                            <button type="button" class="btn btn-light" title="Move up"><i class="bi bi-chevron-up"></i></button>
                            <button type="button" class="btn btn-light" title="Move down"><i class="bi bi-chevron-down"></i></button>
                            <button type="button" class="btn btn-outline-danger"><i class="bi bi-trash3 me-1"></i>Delete</button>
                        </div>
                    </div>
                    <div class="editor-form">
                        <label for="sectionTitle">Section Title (Internal Use)</label>
                        <input id="sectionTitle" type="text" class="form-control form-control-sm" value="Hero Banner">
                        <div class="editor-help">This title is only for your reference in the admin panel.</div>
                        <hr class="editor-divider">
                        <h3 class="content-title">Content</h3>
                        <div class="language-tabs">
                            <button type="button" class="active" data-language="en">English (EN)</button>
                            <button type="button" data-language="id">Bahasa Indonesia (ID)</button>
                        </div>
                        <div data-language-panel="en">
                            <label for="headlineEn">Headline</label>
                            <input id="headlineEn" type="text" class="form-control form-control-sm" value="Advancing Neuroscience for a Healthier Indonesia">
                            <label for="descriptionEn" class="mt-3">Description</label>
                            <textarea id="descriptionEn" class="form-control form-control-sm" rows="3">Collaborative research, education, and innovation towards better brain health for all.</textarea>
                            <div class="row g-2 mt-1">
                                <div class="col-sm-6"><label for="ctaText">Primary Button</label><input id="ctaText" class="form-control form-control-sm" value="Learn More"></div>
                                <div class="col-sm-6"><label for="ctaLink">Button Link</label><input id="ctaLink" class="form-control form-control-sm" value="/about"></div>
                            </div>
                        </div>
                        <div class="d-none" data-language-panel="id">
                            <label for="headlineId">Headline</label>
                            <input id="headlineId" type="text" class="form-control form-control-sm" value="Memajukan Neurosains untuk Indonesia yang Lebih Sehat">
                            <label for="descriptionId" class="mt-3">Description</label>
                            <textarea id="descriptionId" class="form-control form-control-sm" rows="3">Riset kolaboratif, edukasi, dan inovasi untuk kesehatan otak yang lebih baik bagi semua.</textarea>
                        </div>
                        <label class="mt-3">Hero Banner Image</label>
                        <div class="image-picker"><i class="bi bi-image fs-4 d-block mb-1"></i>Current image: INI campus and neuroscience research <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill d-block mx-auto mt-2">Choose Image</button></div>
                        <div class="hero-preview">
                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900&h=360&fit=crop" alt="Hero banner preview">
                            <div class="hero-preview-content"><h3>Advancing Neuroscience for a Healthier Indonesia</h3><p>Collaborative research, education, and innovation towards better brain health for all.</p><button type="button" class="btn btn-primary rounded-pill">Learn More</button></div>
                        </div>
                    </div>
                </section>

                <aside class="page-settings">
                    <section class="ini-card settings-card">
                        <div class="settings-header"><h3>Page Settings</h3><i class="bi bi-sliders text-muted"></i></div>
                        <div class="settings-tabs"><button type="button" class="active">General</button><button type="button">SEO &amp; Social</button></div>
                        <label for="pageStatus">Status</label>
                        <select id="pageStatus" class="form-select form-select-sm mb-3"><option selected>Published</option><option>Draft</option><option>Scheduled</option></select>
                        <label for="pageTemplate">Template</label>
                        <select id="pageTemplate" class="form-select form-select-sm mb-3"><option selected>Default Page</option><option>Landing Page</option></select>
                        <label for="pageSlug">URL Slug</label>
                        <div class="input-group input-group-sm"><span class="input-group-text">/</span><input id="pageSlug" class="form-control" value="<?= htmlspecialchars($page['slug'] ?? 'about-ini') ?>"></div>
                    </section>
                    <section class="ini-card settings-card">
                        <div class="settings-header"><h3>SEO &amp; Social</h3><i class="bi bi-search text-muted"></i></div>
                        <label for="metaTitle">Meta Title</label><input id="metaTitle" class="form-control form-control-sm" value="About Indonesia Neuroscience Institute">
                        <div class="seo-meter"><span></span></div>
                        <label for="metaDescription">Meta Description</label><textarea id="metaDescription" class="form-control form-control-sm" rows="3">Learn about Indonesia Neuroscience Institute, our mission, vision, and commitment to advancing neuroscience.</textarea>
                        <label class="mt-3">Social Image</label><div class="image-picker"><i class="bi bi-image"></i><br>1200 x 630 recommended<button type="button" class="btn btn-outline-secondary btn-sm rounded-pill d-block mx-auto mt-2">Upload Image</button></div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</main>

<dialog class="section-create-modal" id="addSectionModal" aria-labelledby="addSectionModalTitle">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSectionModalTitle"><i class="bi bi-layout-text-sidebar-reverse me-2"></i>Add New Section</h5>
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>
            <form id="addSectionForm">
                <div class="modal-body">
                    <p class="modal-help mb-3">Create a new content section and customize it from the editor.</p>
                    <label class="form-label" for="newSectionTitle">Section name</label>
                    <input type="text" class="form-control mb-3" id="newSectionTitle" maxlength="80" placeholder="e.g. Research Highlights" required>
                    <label class="form-label" for="newSectionType">Section type</label>
                    <select class="form-select" id="newSectionType">
                        <option value="Content">Content</option>
                        <option value="Hero Banner">Hero Banner</option>
                        <option value="Introduction">Introduction</option>
                        <option value="Cards">Cards</option>
                        <option value="Call to Action">Call to Action</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-section-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3" data-add-section-submit><i class="bi bi-plus-lg me-1"></i>Add Section</button>
                </div>
            </form>
        </div>
    </div>
</dialog>

<script>
document.addEventListener('click', function (event) {
    var modal = document.getElementById('addSectionModal');
    var closeButton = event.target.closest('#addSectionModal [data-section-modal-close], #addSectionModal .btn-close');
    if (closeButton && modal) {
        event.preventDefault();
        event.stopImmediatePropagation();
        modal.close();
        return;
    }
    var button = event.target.closest('[data-add-section]');
    if (!button || !modal) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    var title = document.getElementById('newSectionTitle');
    var type = document.getElementById('newSectionType');
    if (type) type.value = 'Content';
    if (title) {
        title.value = '';
        if (typeof modal.showModal === 'function') modal.showModal();
        else modal.setAttribute('open', '');
        window.setTimeout(function () { title.focus(); }, 50);
    }
}, true);

document.addEventListener('DOMContentLoaded', function () {
    var list = document.getElementById('pageSections');
    if (!list) return;
    var pageId = parseInt(list.dataset.pageId || '0', 10);
    var sections = Array.from(list.querySelectorAll('.page-section')).map(function (item) {
        var content = {};
        try { content = JSON.parse(item.dataset.sectionContent || '{}'); } catch (error) { content = {}; }
        return {
            key: item.dataset.sectionKey,
            title: item.dataset.sectionTitle,
            type: item.dataset.sectionType || 'Content',
            visible: item.dataset.sectionVisible !== '0',
            content: content
        };
    });
    var activeIndex = 0;
    var titleInput = document.getElementById('sectionTitle');
    var headlineEn = document.getElementById('headlineEn');
    var descriptionEn = document.getElementById('descriptionEn');
    var headlineId = document.getElementById('headlineId');
    var descriptionId = document.getElementById('descriptionId');
    var ctaText = document.getElementById('ctaText');
    var ctaLink = document.getElementById('ctaLink');

    function readEditor() {
        if (!sections[activeIndex]) return;
        var current = sections[activeIndex];
        current.title = titleInput ? titleInput.value.trim() || 'Untitled Section' : current.title;
        current.content = {
            headline_en: headlineEn ? headlineEn.value : '',
            description_en: descriptionEn ? descriptionEn.value : '',
            headline_id: headlineId ? headlineId.value : '',
            description_id: descriptionId ? descriptionId.value : '',
            cta_text: ctaText ? ctaText.value : '',
            cta_link: ctaLink ? ctaLink.value : ''
        };
    }
    function renderList() {
        list.innerHTML = '';
        sections.forEach(function (section, index) {
            var wrapper = document.createElement('div');
            wrapper.className = 'section-item-wrap';
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'page-section' + (index === activeIndex ? ' active' : '');
            button.dataset.index = index;
            button.innerHTML = '<span class="drag"><i class="bi bi-grip-vertical"></i></span>' +
                '<span class="number">' + String(index + 1).padStart(2, '0') + '</span>' +
                '<span class="icon"><i class="bi bi-window-dock"></i></span>' +
                '<span class="name"></span>';
            button.querySelector('.name').textContent = section.title;
            button.title = section.type + ' - ' + section.title;
            button.addEventListener('click', function () {
                readEditor();
                activeIndex = index;
                renderList();
                renderEditor();
            });
            var trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'section-action-trigger';
            trigger.setAttribute('aria-label', 'Actions for ' + section.title);
            trigger.setAttribute('aria-expanded', 'false');
            trigger.innerHTML = '<i class="bi bi-three-dots-vertical"></i>';
            var menu = document.createElement('div');
            menu.className = 'section-action-menu d-none';
            menu.innerHTML = '<button type="button" data-action="visibility"><i class="bi bi-eye"></i><span>' + (section.visible ? 'Hide section' : 'Show section') + '</span></button>' +
                '<button type="button" data-action="duplicate"><i class="bi bi-copy"></i><span>Duplicate</span></button>' +
                '<button type="button" data-action="delete"><i class="bi bi-trash3"></i><span>Delete</span></button>';
            trigger.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                document.querySelectorAll('.section-action-menu').forEach(function (item) { item.classList.add('d-none'); });
                document.querySelectorAll('.section-action-trigger').forEach(function (item) { item.setAttribute('aria-expanded', 'false'); });
                menu.classList.toggle('d-none');
                trigger.setAttribute('aria-expanded', menu.classList.contains('d-none') ? 'false' : 'true');
            });
            menu.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                var actionButton = event.target.closest('button');
                var action = actionButton ? actionButton.dataset.action : '';
                if (action === 'visibility') {
                    section.visible = !section.visible;
                } else if (action === 'duplicate') {
                    var copy = JSON.parse(JSON.stringify(section));
                    copy.key = section.key + '-copy-' + Date.now();
                    copy.title = section.title + ' Copy';
                    sections.splice(index + 1, 0, copy);
                    activeIndex = index + 1;
                } else if (action === 'delete') {
                    if (sections.length <= 1) return;
                    sections.splice(index, 1);
                    if (activeIndex > index) activeIndex -= 1;
                    activeIndex = Math.min(activeIndex, sections.length - 1);
                } else {
                    return;
                }
                renderList();
                renderEditor();
            });
            wrapper.appendChild(button);
            wrapper.appendChild(trigger);
            wrapper.appendChild(menu);
            list.appendChild(wrapper);
        });
    }
    function renderEditor() {
        var current = sections[activeIndex];
        if (!current) return;
        var content = current.content || {};
        if (titleInput) titleInput.value = current.title || '';
        if (headlineEn) headlineEn.value = content.headline_en || '';
        if (descriptionEn) descriptionEn.value = content.description_en || '';
        if (headlineId) headlineId.value = content.headline_id || '';
        if (descriptionId) descriptionId.value = content.description_id || '';
        if (ctaText) ctaText.value = content.cta_text || '';
        if (ctaLink) ctaLink.value = content.cta_link || '';
        var typeLabel = document.querySelector('.section-type');
        var typeText = typeLabel ? typeLabel.querySelector('.section-type-text') : null;
        if (typeText) typeText.textContent = 'Section Type: ' + (current.type || 'Content');
    }
    function saveSections() {
        readEditor();
        if (!pageId) {
            window.alert('Save the page first before saving its sections.');
            return;
        }
        var form = document.createElement('form');
        form.method = 'post';
        form.action = 'index.php?page=admin/pages/saveSections&id=' + pageId;
        [['csrf_token', window.INI_CSRF_TOKEN || ''], ['sections', JSON.stringify(sections)]].forEach(function (entry) {
            var input = document.createElement('input');
            input.type = 'hidden'; input.name = entry[0]; input.value = entry[1]; form.appendChild(input);
        });
        document.body.appendChild(form);
        form.submit();
    }
    document.querySelectorAll('[data-save-button]').forEach(function (button) {
        button.addEventListener('click', function () {
            saveSections();
        });
    });
    var addSectionModal = document.getElementById('addSectionModal');
    var addSectionForm = document.getElementById('addSectionForm');
    var newSectionTitle = document.getElementById('newSectionTitle');
    var newSectionType = document.getElementById('newSectionType');
    var addSectionModalInstance = null;
    function addSectionFromForm(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        readEditor();
        var title = (newSectionTitle ? newSectionTitle.value : '').trim();
        var type = (newSectionType ? newSectionType.value : 'Content').trim() || 'Content';
        if (!title) {
            if (newSectionTitle) newSectionTitle.focus();
            return;
        }

        var keyBase = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') || 'section';
        var key = keyBase;
        var suffix = 2;
        while (sections.some(function (section) { return section.key === key; })) {
            key = keyBase + '-' + suffix++;
        }

        sections.splice(activeIndex + 1, 0, {
            key: key,
            title: title,
            type: type,
            visible: true,
            content: {
                headline_en: title,
                headline_id: title,
                description_en: '',
                description_id: '',
                cta_text: '',
                cta_link: ''
            }
        });
        activeIndex += 1;
        renderList();
        renderEditor();
        if (addSectionModal && typeof addSectionModal.close === 'function') addSectionModal.close();
        if (titleInput) titleInput.focus();
        saveSections();
    }
    var addSectionSubmit = document.querySelector('[data-add-section-submit]');
    if (addSectionSubmit) addSectionSubmit.addEventListener('click', addSectionFromForm, true);
    if (addSectionForm) addSectionForm.addEventListener('submit', function (event) {
        event.preventDefault();
    }, true);
    var deleteSectionButton = document.querySelector('.section-tools .btn-outline-danger');
    if (deleteSectionButton) deleteSectionButton.addEventListener('click', function () {
        if (sections.length <= 1) return;
        sections.splice(activeIndex, 1);
        activeIndex = Math.max(0, activeIndex - 1);
        renderList();
        renderEditor();
    });
    document.querySelectorAll('.section-tools .btn-light').forEach(function (button, offset) {
        button.addEventListener('click', function () {
            var target = activeIndex + (offset === 0 ? -1 : 1);
            if (target < 0 || target >= sections.length) return;
            readEditor();
            var moved = sections.splice(activeIndex, 1)[0];
            sections.splice(target, 0, moved);
            activeIndex = target;
            renderList();
            renderEditor();
        });
    });
    document.querySelectorAll('[data-language]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var language = tab.dataset.language;
            document.querySelectorAll('[data-language]').forEach(function (item) { item.classList.toggle('active', item === tab); });
            document.querySelectorAll('[data-language-panel]').forEach(function (panel) { panel.classList.toggle('d-none', panel.dataset.languagePanel !== language); });
        });
    });
    if (sections.length) {
        renderList();
        renderEditor();
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
