<?php
$pageTitle = "Master Artikel & Berita";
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

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:4px;">Master Artikel & Berita Neurosains</h2>
    <p style="font-size:13px; color:var(--text-muted);">Kelola publikasi riset, berita terkini, artikel edukasi, dan siaran pers yang tampil di halaman depan dan halaman media.</p>
  </div>
  <div>
    <?php if ($action === 'new' || $editArticle): ?>
      <a href="<?= BASE_URL ?>admin/articles.php" class="btn btn-secondary btn-sm">&larr; Kembali ke Daftar Artikel</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/articles.php?action=new" class="btn btn-primary btn-sm">+ Tulis Artikel Baru</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($action === 'new' || $editArticle): ?>
  <!-- Form Create / Edit Article -->
  <div class="card" style="padding:28px; max-width:900px;">
    <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:20px; border-bottom:1px solid #E2E8F0; padding-bottom:10px;">
      <?= $editArticle ? 'Edit Artikel: ' . e($editArticle['title_id'] ?: $editArticle['title_en']) : 'Tulis Artikel / Berita Baru' ?>
    </h3>

    <form action="<?= BASE_URL ?>admin/articles.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editArticle ? 'update' : 'create' ?>">
      <?php if ($editArticle): ?>
        <input type="hidden" name="id" value="<?= $editArticle['id'] ?>">
      <?php endif; ?>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Judul (Bahasa Indonesia) *</label>
          <input type="text" name="title_id" required value="<?= e($editArticle['title_id'] ?? '') ?>" placeholder="Judul artikel dalam Bahasa Indonesia..." style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Judul (English) *</label>
          <input type="text" name="title_en" required value="<?= e($editArticle['title_en'] ?? '') ?>" placeholder="Article title in English..." style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Kategori Master *</label>
          <select name="category_id" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
            <?php foreach ($categories as $c): ?>
              <option value="<?= $c['id'] ?>" <?= ($editArticle && $editArticle['category_id'] == $c['id']) ? 'selected' : '' ?>>
                <?= e($c['name_en']) ?> (<?= e($c['name_id']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Tag Kategori Tampilan</label>
          <select name="category" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
            <option value="RESEARCH" <?= ($editArticle['category'] ?? '') === 'RESEARCH' ? 'selected' : '' ?>>RESEARCH</option>
            <option value="COMMUNITY" <?= ($editArticle['category'] ?? '') === 'COMMUNITY' ? 'selected' : '' ?>>COMMUNITY</option>
            <option value="EDUCATION" <?= ($editArticle['category'] ?? '') === 'EDUCATION' ? 'selected' : '' ?>>EDUCATION</option>
            <option value="EVENTS" <?= ($editArticle['category'] ?? '') === 'EVENTS' ? 'selected' : '' ?>>EVENTS</option>
            <option value="PARTNERSHIP" <?= ($editArticle['category'] ?? '') === 'PARTNERSHIP' ? 'selected' : '' ?>>PARTNERSHIP</option>
          </select>
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Tanggal Publikasi</label>
          <input type="date" name="publish_date" value="<?= e($editArticle['publish_date'] ?? date('Y-m-d')) ?>" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
      </div>

      <div style="display:grid; grid-template-columns: 1.2fr 0.8fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Penulis / Kontributor</label>
          <input type="text" name="author" value="<?= e($editArticle['author'] ?? 'Tim Redaksi INI') ?>" placeholder="e.g. Dr. Sari Wulandari, Sp.N" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Gambar Thumbnail (SVG/PNG)</label>
          <select name="image" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
            <option value="assets/images/article-1.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-1.svg' ? 'selected' : '' ?>>Visual Sinapsis Riset (article-1.svg)</option>
            <option value="assets/images/article-2.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-2.svg' ? 'selected' : '' ?>>Visual Plastisitas Otak (article-2.svg)</option>
            <option value="assets/images/article-3.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-3.svg' ? 'selected' : '' ?>>Visual Komunitas Kesehatan (article-3.svg)</option>
            <option value="assets/images/article-4.svg" <?= ($editArticle['image'] ?? '') === 'assets/images/article-4.svg' ? 'selected' : '' ?>>Visual Akreditasi SKP CME (article-4.svg)</option>
          </select>
        </div>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Ringkasan / Abstrak (Bahasa Indonesia)</label>
        <textarea name="excerpt_id" rows="2" placeholder="Ringkasan singkat artikel..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;"><?= e($editArticle['excerpt_id'] ?? '') ?></textarea>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Konten Lengkap (Bahasa Indonesia)</label>
        <textarea name="content_id" rows="5" placeholder="Tuliskan isi artikel ilmiah lengkap..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;"><?= e($editArticle['content_id'] ?? '') ?></textarea>
      </div>

      <div style="display:flex; align-items:center; gap:24px; margin-bottom:24px; padding:12px 16px; background:#F8FAFC; border-radius:6px;">
        <label style="font-size:13px; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:8px; cursor:pointer;">
          <input type="checkbox" name="is_featured" value="1" <?= (!empty($editArticle['is_featured'])) ? 'checked' : '' ?>>
          Jadikan Berita Utama (Featured Highlight)
        </label>
        <label style="font-size:13px; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:8px; cursor:pointer;">
          <input type="radio" name="status" value="published" <?= (!isset($editArticle['status']) || $editArticle['status'] === 'published') ? 'checked' : '' ?>>
          Publikasikan Langsung
        </label>
        <label style="font-size:13px; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:8px; cursor:pointer;">
          <input type="radio" name="status" value="draft" <?= (isset($editArticle['status']) && $editArticle['status'] === 'draft') ? 'checked' : '' ?>>
          Simpan sebagai Draf
        </label>
      </div>

      <div style="display:flex; gap:12px;">
        <button type="submit" class="btn btn-primary" style="padding:10px 24px;">Simpan Artikel &rarr;</button>
        <a href="<?= BASE_URL ?>admin/articles.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- Articles Table List -->
  <div class="card" style="padding:0; overflow:hidden;">
    <div class="table-responsive">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
      <thead style="background:#0B3A82; color:#fff; text-align:left;">
        <tr>
          <th style="padding:12px 16px;">Gambar</th>
          <th style="padding:12px 16px;">Judul Artikel</th>
          <th style="padding:12px 16px;">Kategori</th>
          <th style="padding:12px 16px;">Penulis</th>
          <th style="padding:12px 16px;">Tanggal</th>
          <th style="padding:12px 16px;">Status</th>
          <th style="padding:12px 16px; text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($articles as $art): ?>
          <tr style="border-bottom:1px solid #E2E8F0;">
            <td style="padding:12px 16px; width:64px;">
              <img src="<?= BASE_URL . e($art['image'] ?: 'assets/images/article-1.svg') ?>" style="width:52px; height:36px; object-fit:cover; border-radius:4px;">
            </td>
            <td style="padding:12px 16px; max-width:280px;">
              <strong style="color:var(--navy);"><?= e($art['title_id'] ?: $art['title_en']) ?></strong>
              <?php if ($art['is_featured']): ?>
                <span class="badge" style="background:#FEF3C7; color:#B45309; font-size:9px; margin-left:4px;">FEATURED</span>
              <?php endif; ?>
            </td>
            <td style="padding:12px 16px;">
              <span class="badge badge-research"><?= e($art['category']) ?></span>
            </td>
            <td style="padding:12px 16px; color:#475569;"><?= e($art['author']) ?></td>
            <td style="padding:12px 16px; color:#64748B; white-space:nowrap;"><?= date('d M Y', strtotime($art['publish_date'])) ?></td>
            <td style="padding:12px 16px;">
              <span class="badge" style="background:<?= $art['status'] === 'published' ? '#DCFCE7; color:#15803D' : '#F1F5F9; color:#64748B' ?>;">
                <?= e($art['status']) ?>
              </span>
            </td>
            <td style="padding:12px 16px; text-align:center; white-space:nowrap;">
              <a href="<?= BASE_URL ?>admin/articles.php?edit=<?= $art['id'] ?>" style="color:var(--blue); font-weight:700; margin-right:8px;">Edit</a>
              <form action="<?= BASE_URL ?>admin/articles.php" method="POST" style="display:inline;" onsubmit="return confirm('Hapus artikel ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $art['id'] ?>">
                <button type="submit" style="background:none; border:none; color:#EF4444; font-weight:700; cursor:pointer; font-size:12px;">Hapus</button>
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
