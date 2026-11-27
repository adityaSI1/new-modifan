<?php
$pageTitle = "News & Media Articles CMS";
require_once __DIR__ . '/admin_header.php';

use App\Models\Article;
use App\Models\Category;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleArticleAction();
}

$categories = Category::all('id ASC');
$articles = Article::allWithCategory();

$action = $_GET['action'] ?? 'list';
$editId = (int)($_GET['edit'] ?? 0);
$editArticle = $editId ? Article::find($editId) : null;
?>

<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--text-main); margin-bottom:4px; letter-spacing:-0.02em;">News & Media Management</h1>
    <p style="font-size:13px; color:var(--text-muted);">Manage neuroscience research publications, latest news, educational articles, and press releases.</p>
  </div>
  <div>
    <?php if ($action === 'new' || $editArticle): ?>
      <a href="<?= BASE_URL ?>admin/articles" class=admin-btn admin-btn-secondary">&larr; Back to Articles List</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/articles?action=new" class="admin-btn admin-btn-primary">+ Write New Article</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($action === 'new' || $editArticle): ?>
  <!-- Form Create / Edit Article with WYSIWYG -->
  <div class="admin-card" style="padding:28px; max-width:1050px; margin:0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:24px;">
      <div>
        <h2 style="font-size:18px; font-weight:800; color:var(--text-main);">
          <?= $editArticle ? 'Edit Article: ' . e($editArticle['title_id'] ?: $editArticle['title_en']) : 'Write New Article / Research Post' ?>
        </h2>
        <span style="font-size:12px; color:var(--text-muted);">Rich WYSIWYG editor supports images, YouTube videos, hyperlinks, and formatted text.</span>
      </div>
      <span class="badge" style="background:<?= ($editArticle['status'] ?? 'published') === 'published' ? '#DCFCE7; color:#15803D' : '#FEF3C7; color:#B45309' ?>; font-size:11px;">
        <?= ucfirst($editArticle['status'] ?? 'Draft') ?>
      </span>
    </div>

    <form action="<?= BASE_URL ?>admin/articles" method=POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editArticle ? 'update' : 'create' ?>">
      <?php if ($editArticle): ?>
        <input type="hidden" name="id" value="<?= $editArticle['id'] ?>">
      <?php endif; ?>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Title (Bahasa Indonesia) *</label>
          <input type="text" name="title_id" required value="<?= e($editArticle['title_id'] ?? '') ?>" placeholder="Judul artikel dalam Bahasa Indonesia..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Title (English) *</label>
          <input type="text" name="title_en" required value="<?= e($editArticle['title_en'] ?? '') ?>" placeholder="Article title in English..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Category *</label>
          <select name="category_id" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
            <?php foreach ($categories as $c): ?>
              <option value="<?= $c['id'] ?>" <?= ($editArticle && $editArticle['category_id'] == $c['id']) ? 'selected' : '' ?>>
                <?= e($c['name_en']) ?> (<?= e($c['name_id']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Badge Tag</label>
          <select name="category" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
            <option value="RESEARCH" <?= ($editArticle['category'] ?? '') === 'RESEARCH' ? 'selected' : '' ?>>RESEARCH</option>
            <option value="COMMUNITY" <?= ($editArticle['category'] ?? '') === 'COMMUNITY' ? 'selected' : '' ?>>COMMUNITY</option>
            <option value="EDUCATION" <?= ($editArticle['category'] ?? '') === 'EDUCATION' ? 'selected' : '' ?>>EDUCATION</option>
            <option value="EVENTS" <?= ($editArticle['category'] ?? '') === 'EVENTS' ? 'selected' : '' ?>>EVENTS</option>
            <option value="PARTNERSHIP" <?= ($editArticle['category'] ?? '') === 'PARTNERSHIP' ? 'selected' : '' ?>>PARTNERSHIP</option>
          </select>
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Publish Date</label>
          <input type="date" name="publish_date" value="<?= e($editArticle['publish_date'] ?? date('Y-m-d')) ?>" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
      </div>

      <div style="display:grid; grid-template-columns: 1.2fr 0.8fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Author / Contributor</label>
          <input type="text" name="author" value="<?= e($editArticle['author'] ?? 'Dr. Sari Wulandari, Ph.D.') ?>" placeholder="e.g. Dr. Sari Wulandari, Ph.D." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Featured Image / Visual Asset</label>
          <select name="image" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
            <option value="assets/images/article-1.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-1.svg' ? 'selected' : '' ?>>Brain Synapse Research (article-1.svg)</option>
            <option value="assets/images/article-2.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-2.svg' ? 'selected' : '' ?>>Neuroplasticity Hub (article-2.svg)</option>
            <option value="assets/images/article-3.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-3.svg' ? 'selected' : '' ?>>Brain Health Community (article-3.svg)</option>
            <option value="assets/images/article-4.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-4.svg' ? 'selected' : '' ?>>SKP CME Accreditation (article-4.svg)</option>
          </select>
        </div>
      </div>

      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Excerpt / Summary (Bahasa Indonesia)</label>
        <textarea name="excerpt_id" rows="2" placeholder="Short excerpt of the post..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;"><?= e($editArticle['excerpt_id'] ?? '') ?></textarea>
      </div>

      <!-- WYSIWYG Content Area (Indonesian) -->
      <div style="margin-bottom:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
          <label style="font-size:12px; font-weight:700; color:var(--text-main);">Main Content / Body (Bahasa Indonesia) * [WYSIWYG Rich Editor]</label>
          <span style="font-size:11px; color:#0F52BA;">✨ Supports Images, Video Embeds & Formatted Text</span>
        </div>
        <textarea name="content_id" class="wysiwyg-editor" rows="10" placeholder="Write full article content here..."><?= e($editArticle['content_id'] ?? '') ?></textarea>
      </div>

      <!-- Publishing Controls -->
      <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; margin-bottom:24px; padding:16px 20px; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px;">
        <div style="display:flex; align-items:center; gap:20px;">
          <label style="font-size:13px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1" <?= (!empty($editArticle['is_featured'])) ? 'checked' : '' ?>>
            Featured Highlight on Homepage
          </label>
          <label style="font-size:13px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="radio" name="status" value="published" <?= (!isset($editArticle['status']) || $editArticle['status'] === 'published') ? 'checked' : '' ?>>
            Publish Immediately
          </label>
          <label style="font-size:13px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="radio" name="status" value="draft" <?= (isset($editArticle['status']) && $editArticle['status'] === 'draft') ? 'checked' : '' ?>>
            Save as Draft
          </label>
        </div>
      </div>

      <div style="display:flex; gap:12px;">
        <button type="submit" class="admin-btn admin-btn-primary" style="padding:10px 24px;">Publish / Update Article &rarr;</button>
        <a href="<?= BASE_URL ?>admin/articles" class=admin-btn admin-btn-secondary">Cancel</a>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- Articles Table List -->
  <div class="admin-card" style="padding:0; overflow:hidden;">
    <div style="padding:16px 20px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; align-items:center; gap:12px;">
        <input type="text" placeholder="Search articles..." style="padding:7px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12px; width:220px;">
        <select style="padding:7px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12px;">
          <option>All Categories</option>
          <option>Research</option>
          <option>Community</option>
          <option>Education</option>
          <option>Events</option>
        </select>
      </div>
      <div style="font-size:12px; color:var(--text-muted);">
        Total: <strong><?= count($articles) ?></strong> posts
      </div>
    </div>

    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width:60px;">Image</th>
            <th>Title</th>
            <th>Category</th>
            <th>Author</th>
            <th>Date</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($articles as $art): ?>
            <tr>
              <td>
                <img src="<?= BASE_URL . e($art['image'] ?: 'assets/images/article-1.svg') ?>" style="width:52px; height:36px; object-fit:cover; border-radius:6px; border:1px solid #E2E8F0;">
              </td>
              <td>
                <strong style="color:var(--text-main); font-size:13px;"><?= e($art['title_id'] ?: $art['title_en']) ?></strong>
                <?php if ($art['is_featured']): ?>
                  <span class="badge" style="background:#FEF3C7; color:#B45309; font-size:9.5px; margin-left:6px;">FEATURED</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px;"><?= e($art['category']) ?></span>
              </td>
              <td style="color:#475569; font-size:12.5px;"><?= e($art['author']) ?></td>
              <td style="color:#64748B; font-size:12px; white-space:nowrap;"><?= date('d M Y', strtotime($art['publish_date'])) ?></td>
              <td>
                <span class="badge" style="background:<?= $art['status'] === 'published' ? '#DCFCE7; color:#15803D' : '#F1F5F9; color:#64748B' ?>; font-size:11px;">
                  <?= ucfirst(e($art['status'])) ?>
                </span>
              </td>
              <td style="text-align:right; white-space:nowrap;">
                <a href="<?= BASE_URL ?>admin/articles?edit=<?= $art['id'] ?>" class="admin-btn admin-btn-secondary" style="font-size:11px; padding:4px 10px; margin-right:4px;">Edit</a>
                <form action="<?= BASE_URL ?>admin/articles" method=POST" style="display:inline;" onsubmit="return confirm('Hapus artikel ini?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $art['id'] ?>">
                  <button type="submit" class="admin-btn" style="font-size:11px; padding:4px 10px; background:#FEE2E2; color:#DC2626; border:none;">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
