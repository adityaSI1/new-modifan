<?php
$extra_css = ['/assets/css/media-library.css'];
$media = is_array($media ?? null) ? $media : [];
$item = is_array($item ?? null) ? $item : null;
$mediaBaseUrl = rtrim(BASE_URL, '/') . '/';
$formatSize = static function (int $bytes): string {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return number_format($bytes / 1024, 1) . ' KB';
    return number_format($bytes / 1048576, 1) . ' MB';
};
?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="admin-main">
<?php include __DIR__ . '/../layouts/topbar.php'; ?>
<div class="admin-content"><div class="dashboard-container media-page">
    <div class="page-header media-header">
        <div><h1 class="page-title">Media Library</h1><p class="page-subtitle">Manage images and documents used across the INI website.</p></div>
        <button type="button" data-bs-toggle="modal" data-bs-target="#uploadMediaModal" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-cloud-upload me-1"></i>Upload Media</button>
    </div>

    <?php if (!empty($flash_success)): ?><div class="alert alert-success"><?= e($flash_success) ?></div><?php endif; ?>
    <?php if (!empty($flash_error)): ?><div class="alert alert-danger"><?= e($flash_error) ?></div><?php endif; ?>

    <section class="ini-card media-library-card">
        <div class="media-card-heading"><div><h2>Media Library</h2><p><?= count($media) ?> file(s) found.</p></div></div>
        <form method="get" class="media-toolbar">
            <input type="hidden" name="page" value="admin/media">
            <div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span><input name="search" value="<?= e($search ?? '') ?>" class="form-control" placeholder="Search media..."></div>
            <button class="btn btn-sm btn-outline-secondary">Search</button>
        </form>
        <div class="media-grid">
            <?php if (!$media): ?><div class="text-muted p-3">No media uploaded yet.</div><?php endif; ?>
            <?php foreach ($media as $file):
                $fileUrl = $mediaBaseUrl . ltrim((string)$file['file_path'], '/');
                $isImage = strpos((string)$file['file_type'], 'image/') === 0;
                $selected = $item && (int)$item['id'] === (int)$file['id'];
            ?>
                <a class="media-tile <?= $selected ? 'selected' : '' ?>" href="index.php?page=admin/media/edit&id=<?= (int)$file['id'] ?>">
                    <div class="media-thumb">
                        <?php if ($isImage): ?><img src="<?= e($fileUrl) ?>" alt="<?= e($file['title'] ?? '') ?>"><?php else: ?><div class="d-flex align-items-center justify-content-center h-100"><i class="bi bi-file-earmark-pdf fs-1 text-danger"></i></div><?php endif; ?>
                        <span class="media-file-type"><?= e(strtoupper(pathinfo((string)$file['file_path'], PATHINFO_EXTENSION))) ?></span>
                    </div>
                    <strong><?= e($file['title'] ?: 'Untitled') ?></strong>
                    <small><?= e($formatSize((int)$file['size_bytes'])) ?> · <?= e($file['uploaded_at'] ?? '') ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($item): ?>
    <section class="ini-card mt-3 p-3">
        <form method="post" action="index.php?page=admin/media/update&id=<?= (int)$item['id'] ?>">
            <?= csrf_field() ?>
            <label class="form-label">Media title</label>
            <input class="form-control mb-2" name="title" value="<?= e($item['title'] ?? '') ?>" required>
            <button class="btn btn-primary btn-sm">Save title</button>
        </form>
        <form method="post" action="index.php?page=admin/media/delete&id=<?= (int)$item['id'] ?>" class="mt-2" onsubmit="return confirm('Delete this media?')">
            <?= csrf_field() ?><button class="btn btn-outline-danger btn-sm">Delete media</button>
        </form>
    </section>
    <?php endif; ?>
</div></div>
</main>

<div class="modal fade" id="uploadMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <form method="post" action="index.php?page=admin/media/upload" enctype="multipart/form-data">
            <div class="modal-header"><h5 class="modal-title">Upload media</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <?= csrf_field() ?>
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control mb-3" maxlength="255">
                <label class="form-label">File</label>
                <input type="file" name="media" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp,application/pdf" required>
                <small class="text-muted">JPG, PNG, GIF, WEBP, or PDF. Maximum 10 MB.</small>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Upload</button></div>
        </form>
    </div></div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
