<?php
$isIndonesian = ($current_lang ?? 'en') === 'id';
$title = $isIndonesian && !empty($news['title_id']) ? $news['title_id'] : ($news['title_en'] ?? '');
$excerpt = $isIndonesian && !empty($news['excerpt_id']) ? $news['excerpt_id'] : ($news['excerpt_en'] ?? '');
$content = $isIndonesian && !empty($news['content_id']) ? $news['content_id'] : ($news['content_en'] ?? '');
$image = trim((string)($news['image'] ?? ''));
$imageUrl = '';
if ($image !== '') {
    $imageUrl = str_starts_with($image, 'http')
        ? $image
        : (defined('USER_BASE_URL') ? USER_BASE_URL : BASE_URL) . ltrim($image, '/');
}
?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<style>
.admin-news-preview { max-width: 980px; margin: 0 auto; }
.admin-news-preview-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(15,23,42,.06); }
.admin-news-preview-head { padding: 18px 24px; border-bottom: 1px solid #E2E8F0; display:flex; align-items:center; justify-content:space-between; gap:16px; }
.admin-news-preview-meta { display:flex; align-items:center; flex-wrap:wrap; gap:10px; color:#64748B; font-size:12px; }
.admin-news-preview-body { padding: 32px clamp(22px, 5vw, 72px) 48px; }
.admin-news-preview-image { width:100%; max-height:360px; object-fit:cover; border-radius:12px; margin-bottom:28px; }
.admin-news-preview-title { color:#0F2B5B; font-size:clamp(28px, 4vw, 44px); line-height:1.12; font-weight:800; margin:0 0 12px; }
.admin-news-preview-byline { color:#64748B; font-size:13px; padding-bottom:22px; border-bottom:1px solid #E2E8F0; }
.admin-news-preview-excerpt { color:#475569; font-size:16px; line-height:1.7; font-weight:600; background:#F1F7FE; border-left:4px solid #2563EB; padding:18px 20px; margin:24px 0; border-radius:0 10px 10px 0; }
.admin-news-preview-content { color:#1E293B; font-size:16px; line-height:1.85; overflow-wrap:anywhere; }
.admin-news-preview-content h1,.admin-news-preview-content h2,.admin-news-preview-content h3,.admin-news-preview-content h4 { color:#0F2B5B; line-height:1.3; margin:1.5em 0 .6em; }
.admin-news-preview-content p { margin:0 0 1em; }
.admin-news-preview-content ul,.admin-news-preview-content ol { padding-left:1.5em; }
.admin-news-preview-content img,.admin-news-preview-content video { max-width:100%; height:auto; border-radius:8px; }
.admin-news-preview-content blockquote { margin:1.25em 0; padding:12px 18px; border-left:4px solid #38BDF8; background:#F8FAFC; color:#475569; }
@media(max-width:576px) { .admin-news-preview-head { align-items:flex-start; flex-direction:column; } }
</style>

<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="admin-content">
        <div class="dashboard-container news-page admin-news-preview">
            <div class="page-header news-header">
                <div>
                    <h1 class="page-title">Preview Artikel</h1>
                    <p class="page-subtitle">Pratinjau artikel dalam modul News &amp; Media.</p>
                </div>
                <div class="news-header-actions">
                    <a href="index.php?page=admin/news/edit&id=<?= (int)$news['id'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-pencil me-1"></i>Edit Artikel</a>
                    <a href="index.php?page=admin/news" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
            </div>

            <article class="admin-news-preview-card">
                <header class="admin-news-preview-head">
                    <div class="admin-news-preview-meta">
                        <span class="badge badge-research"><?= htmlspecialchars((string)($news['category'] ?? 'NEWS')) ?></span>
                        <span><i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars((string)($news['publish_date'] ?? '')) ?></span>
                        <span class="news-status <?= ($news['status'] ?? 'draft') === 'published' ? 'green' : 'yellow' ?>"><i class="bi bi-circle-fill"></i><?= htmlspecialchars(ucfirst((string)($news['status'] ?? 'draft'))) ?></span>
                    </div>
                    <span class="text-muted small"><?= $isIndonesian ? 'Bahasa Indonesia' : 'English' ?></span>
                </header>
                <div class="admin-news-preview-body">
                    <?php if ($imageUrl !== ''): ?><img class="admin-news-preview-image" src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($title) ?>"><?php endif; ?>
                    <h2 class="admin-news-preview-title"><?= htmlspecialchars($title) ?></h2>
                    <div class="admin-news-preview-byline">Penulis / Contributor: <strong><?= htmlspecialchars((string)($news['author'] ?? 'Admin')) ?></strong></div>
                    <?php if (trim(strip_tags($excerpt)) !== ''): ?><div class="admin-news-preview-excerpt"><?= $excerpt ?></div><?php endif; ?>
                    <div class="admin-news-preview-content"><?= $content !== '' ? $content : '<p class="text-muted">Belum ada konten artikel.</p>' ?></div>
                </div>
            </article>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
