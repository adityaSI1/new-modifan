<?php
$extra_css  = ['/assets/css/news-media.css'];
$is_edit    = isset($news) && $news;
$form_title = $is_edit ? 'Edit Artikel' : 'New News Post';
?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<!-- TinyMCE WYSIWYG (self-hosted from the installed npm package) -->
<script src="<?= ADMIN_ASSETS_URL ?>vendor/tinymce/tinymce.min.js"></script>

<style>
.news-form-wrap { max-width: 100%; }
.news-form-wrap .ini-card { height: auto; }
.news-form-label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 5px; display: block; }
.news-form-label .req { color: #EF4444; }
.form-control, .form-select {
    border: 1.5px solid #E2E8F0;
    border-radius: 8px;
    font-size: 13.5px;
    padding: 9px 13px;
    background: #FAFBFD;
    transition: border-color .2s;
}
.form-control:focus, .form-select:focus {
    border-color: #3B82F6;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(59,130,246,.12);
}
.publish-card { background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 18px; }
.publish-card h6 { font-size: 12.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: .6px; margin-bottom: 14px; }
.img-thumb { width: 100%; max-height: 160px; object-fit: cover; border-radius: 8px; border: 1.5px solid #E2E8F0; display: none; }
.img-thumb.show { display: block; }
.tox-tinymce { border-radius: 8px !important; border: 1.5px solid #E2E8F0 !important; }
.tox-tinymce:focus-within { border-color: #3B82F6 !important; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
.editor-panel { position: relative; }
.editor-panel .tox-tinymce { min-height: 280px; }
.excerpt-editor .tox-tinymce { min-height: 180px; }
.editor-help { color: #94A3B8; font-size: 11px; margin-top: 7px; }
.field-tabs { display: flex; gap: 0; border: 1.5px solid #E2E8F0; border-radius: 8px; overflow: hidden; margin-bottom: 6px; }
.field-tab { flex: 1; padding: 7px 0; text-align: center; font-size: 12px; font-weight: 600; cursor: pointer; background: #F1F5F9; color: #64748B; border: none; transition: .2s; }
.field-tab.active { background: #3B82F6; color: #fff; }
.field-tab:hover:not(.active) { background: #E2E8F0; color: #334155; }
.lang-panel { display: none; }
.lang-panel.active { display: block; }
</style>

<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="admin-content">
        <div class="dashboard-container news-page news-form-wrap">

            <?php if (!empty($flash_success ?? null)): ?>
            <div class="alert alert-success alert-dismissible fade show mt-2"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flash_success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if (!empty($flash_error ?? null)): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-2"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($flash_error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header news-header">
                <div>
                    <h1 class="page-title"><?= $form_title ?></h1>
                    <p class="page-subtitle"><?= $is_edit ? 'Perbarui artikel yang sudah ada.' : 'Buat dan publikasikan berita atau artikel baru.' ?></p>
                </div>
                <div class="news-header-actions d-flex gap-2">
                    <a href="index.php?page=admin/news" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <button type="submit" form="newsForm" class="btn btn-primary btn-sm rounded-pill">
                        <i class="bi bi-check-circle me-1"></i><?= $is_edit ? 'Update' : 'Publish' ?>
                    </button>
                </div>
            </div>

            <form id="newsForm" method="POST" enctype="multipart/form-data"
                  action="index.php?page=admin/news/<?= htmlspecialchars($action ?? 'store') ?>">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <!-- ── Left: Content ── -->
                    <div class="col-xl-8 col-lg-7">

                        <!-- Title fields -->
                        <div class="ini-card p-4 mb-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="news-form-label">Title (EN) <span class="req">*</span></label>
                                    <input type="text" name="title_en" class="form-control"
                                           value="<?= htmlspecialchars($news['title_en'] ?? '') ?>"
                                           placeholder="Article title in English..." required>
                                </div>
                                <div class="col-md-6">
                                    <label class="news-form-label">Title (ID)</label>
                                    <input type="text" name="title_id" class="form-control"
                                           value="<?= htmlspecialchars($news['title_id'] ?? '') ?>"
                                           placeholder="Judul artikel dalam Bahasa Indonesia...">
                                </div>
                            </div>
                        </div>

                        <!-- Excerpt -->
                        <div class="ini-card p-4 mb-3">
                            <label class="news-form-label"><i class="bi bi-card-text me-1 text-primary"></i>Excerpt / Ringkasan</label>
                            <div class="field-tabs mb-2">
                                <button type="button" class="field-tab active" onclick="switchLang(this,'excerpt','en')">🇬🇧 English</button>
                                <button type="button" class="field-tab" onclick="switchLang(this,'excerpt','id')">🇮🇩 Indonesia</button>
                            </div>
                            <div id="excerpt-en" class="lang-panel editor-panel excerpt-editor active">
                                <textarea name="excerpt_en" id="excerpt_editor_en" placeholder="Short summary (shown in news card)..."><?= $news['excerpt_en'] ?? '' ?></textarea>
                            </div>
                            <div id="excerpt-id" class="lang-panel editor-panel excerpt-editor">
                                <textarea name="excerpt_id" id="excerpt_editor_id" placeholder="Ringkasan singkat (ditampilkan di kartu berita)..."><?= $news['excerpt_id'] ?? '' ?></textarea>
                            </div>
                            <div class="editor-help"><i class="bi bi-info-circle me-1"></i>Gunakan format teks, daftar, tautan, dan warna untuk membuat ringkasan lebih mudah dibaca.</div>
                        </div>

                        <!-- WYSIWYG Content -->
                        <div class="ini-card p-4 mb-3">
                            <label class="news-form-label"><i class="bi bi-pencil-square me-1 text-primary"></i>Content — WYSIWYG Editor</label>
                            <div class="field-tabs mb-3">
                                <button type="button" class="field-tab active" onclick="switchLang(this,'content','en')">🇬🇧 English Content</button>
                                <button type="button" class="field-tab" onclick="switchLang(this,'content','id')">🇮🇩 Konten Indonesia</button>
                            </div>
                            <div id="content-en" class="lang-panel editor-panel active">
                                <textarea name="content_en" id="editor_en"><?= $news['content_en'] ?? '' ?></textarea>
                            </div>
                            <div id="content-id" class="lang-panel editor-panel">
                                <textarea name="content_id" id="editor_id"><?= $news['content_id'] ?? '' ?></textarea>
                            </div>
                            <div class="editor-help"><i class="bi bi-info-circle me-1"></i>Tambahkan heading, gambar, video, tabel, kutipan, atau kode sesuai kebutuhan artikel.</div>
                        </div>
                    </div>

                    <!-- ── Right: Settings ── -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="publish-card mb-3">
                            <h6><i class="bi bi-send me-1"></i>Publish Settings</h6>
                            <div class="mb-3">
                                <label class="news-form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" <?= ($news['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>📝 Draft</option>
                                    <option value="published" <?= ($news['status'] ?? '') === 'published' ? 'selected' : '' ?>>✅ Published</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="news-form-label">Publish Date</label>
                                <input type="date" name="publish_date" class="form-control"
                                       value="<?= $news['publish_date'] ?? date('Y-m-d') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="news-form-label">Category</label>
                                <select name="category" class="form-select">
                                    <?php $cats = ['NEWS'=>'News / Berita','RESEARCH'=>'Research','EDUCATION'=>'Education / CME','COMMUNITY'=>'Community','ANNOUNCEMENT'=>'Announcement','PRESS'=>'Press Release','INSTITUTIONAL'=>'Institutional'];
                                    $cur = $news['category'] ?? ($defaultCategory ?? 'NEWS');
                                    foreach ($cats as $v => $l): ?>
                                    <option value="<?= $v ?>" <?= $cur === $v ? 'selected' : '' ?>><?= $l ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="news-form-label">Author</label>
                                <input type="text" name="author" class="form-control"
                                       value="<?= htmlspecialchars($news['author'] ?? ($_SESSION['user']['name'] ?? 'INI Editorial Team')) ?>">
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                                           <?= !empty($news['is_featured']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="isFeatured" style="font-size:13px;">
                                        ⭐ Jadikan artikel utama (Featured)
                                    </label>
                                </div>
                            </div>
                            <button type="submit" form="newsForm" class="btn btn-primary w-100 rounded-pill">
                                <i class="bi bi-check-circle me-1"></i><?= $is_edit ? 'Update Artikel' : 'Publikasikan Artikel' ?>
                            </button>
                        </div>

                        <!-- Image -->
                        <div class="publish-card">
                            <h6><i class="bi bi-image me-1"></i>Gambar Utama</h6>
                            <?php $cur_img = $news['image'] ?? ''; ?>
                            <?php if ($cur_img): ?>
                            <?php
                            $imgSrc = str_starts_with($cur_img, 'http')
                                ? $cur_img
                                : (str_starts_with(ltrim($cur_img, '/'), 'assets/')
                                    ? (defined('USER_BASE_URL') ? USER_BASE_URL : BASE_URL)
                                    : BASE_URL) . ltrim($cur_img, '/');
                            ?>
                            <img id="imgPreview" src="<?= htmlspecialchars($imgSrc) ?>" class="img-thumb show mb-2" alt="preview">
                            <?php else: ?>
                            <img id="imgPreview" src="" class="img-thumb mb-2" alt="preview">
                            <?php endif; ?>
                            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($cur_img) ?>">
                            <label class="news-form-label mt-1">Upload File</label>
                            <input type="file" name="image_upload" accept="image/*" class="form-control mb-2"
                                   onchange="previewFile(this)">
                            <small class="text-muted d-block mt-1">JPG, PNG, WebP · Maks 2MB</small>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<script>
// ── TinyMCE config ──────────────────────────────────────────────
const TINYMCE_CONFIG = {
    license_key: 'gpl',
    base_url: '<?= ADMIN_ASSETS_URL ?>vendor/tinymce',
    menubar: false,
    plugins: [
        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
        'insertdatetime', 'media', 'table', 'help', 'wordcount', 'emoticons',
        'codesample', 'directionality', 'quickbars', 'pagebreak', 'nonbreaking'
    ],
    toolbar:
        'undo redo | blocks | fontfamily fontsize | ' +
        'bold italic underline strikethrough | forecolor backcolor | ' +
        'alignleft aligncenter alignright alignjustify | ' +
        'bullist numlist outdent indent | ' +
        'link image media table | blockquote codesample | ' +
        'ltr rtl | code fullscreen | removeformat help',
    height: 420,
    min_height: 280,
    resize: true,
    branding: false,
    promotion: false,
    toolbar_mode: 'sliding',
    statusbar: true,
    elementpath: false,
    quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote',
    contextmenu: 'link image table',
    font_family_formats: 'DM Sans=DM Sans,sans-serif; Arial=arial,helvetica,sans-serif; Georgia=georgia,serif; Monospace=monospace',
    images_upload_handler: function (blobInfo) {
        return new Promise(function (resolve, reject) {
            const formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            formData.append('csrf_token', window.INI_CSRF_TOKEN || '');
            fetch('index.php?page=admin/news/uploadEditorImage', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(function (response) {
                return response.json().then(function (payload) {
                    if (!response.ok || !payload.location) {
                        throw new Error(payload.error || 'Gambar gagal diunggah.');
                    }
                    return payload.location;
                });
            })
            .then(resolve)
            .catch(reject);
        });
    },
    skin: 'oxide',
    content_style: 'body { font-family: DM Sans, Arial, sans-serif; font-size: 15px; color: #1E293B; line-height: 1.7; padding: 14px; } img { max-width: 100%; height: auto; }',
    placeholder: 'Tulis konten artikel di sini...',
    setup: function(editor) {
        editor.on('init', function() {
            editor.getContainer().setAttribute('data-editor-ready', 'true');
        });
    }
};

const EXCERPT_CONFIG = {
    ...TINYMCE_CONFIG,
    height: 190,
    min_height: 180,
    toolbar: 'undo redo | blocks | bold italic underline | forecolor | bullist numlist | link | removeformat',
    placeholder: 'Tulis ringkasan artikel...'
};

function initNewsEditors() {
    if (!window.tinymce) {
        document.querySelectorAll('.editor-panel').forEach(function(panel) {
            panel.classList.add('editor-fallback');
        });
        return;
    }
    tinymce.init({ ...TINYMCE_CONFIG, selector: '#editor_en', placeholder: 'Write the article content in English...' });
    tinymce.init({ ...TINYMCE_CONFIG, selector: '#editor_id', placeholder: 'Tulis konten artikel dalam Bahasa Indonesia...' });
    tinymce.init({ ...EXCERPT_CONFIG, selector: '#excerpt_editor_en', placeholder: 'Write a short summary in English...' });
    tinymce.init({ ...EXCERPT_CONFIG, selector: '#excerpt_editor_id', placeholder: 'Tulis ringkasan artikel dalam Bahasa Indonesia...' });
}

initNewsEditors();
document.getElementById('newsForm').addEventListener('submit', function() {
    if (window.tinymce) tinymce.triggerSave();
});

// ── Language tab switcher ────────────────────────────────────────
function switchLang(btn, prefix, lang) {
    const wrap = btn.closest('.ini-card, .p-4').parentElement || btn.parentElement.parentElement;
    btn.closest('.field-tabs').querySelectorAll('.field-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    wrap.querySelectorAll('.lang-panel').forEach(p => p.classList.remove('active'));
    const panel = document.getElementById(prefix + '-' + lang);
    if (panel) panel.classList.add('active');
    // Re-render TinyMCE if editor is inside the panel
    const edId = panel ? panel.querySelector('textarea')?.id : null;
    if (edId) {
        const ed = tinymce.get(edId);
        if (ed) ed.show();
    }
}

// ── Image preview ────────────────────────────────────────────────
function previewFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('imgPreview');
            img.src = e.target.result;
            img.classList.add('show');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function previewUrl(url) {
    const img = document.getElementById('imgPreview');
    if (url) { img.src = url; img.classList.add('show'); }
    else      { img.classList.remove('show'); }
}
</script>
