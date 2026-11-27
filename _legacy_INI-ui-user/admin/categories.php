<?php
$pageTitle = "Master Kategori";
require_once __DIR__ . '/admin_header.php';

use App\Models\Category;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleCategoryAction();
}

$categories = Category::all('id ASC');
$editId = (int)($_GET['edit'] ?? 0);
$editCat = $editId ? Category::find($editId) : null;
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:4px;">Master Kategori</h2>
    <p style="font-size:13px; color:var(--text-muted);">Kelola kategori taksonomi untuk artikel ilmiah, berita riset, kegiatan simposium, dan program institut.</p>
  </div>
</div>

<div class="admin-grid-2col">
  <!-- Form Create / Edit Category -->
  <div class="card" style="padding:24px;">
    <h3 style="font-size:16px; font-weight:800; color:var(--navy); margin-bottom:14px;">
      <?= $editCat ? 'Edit Kategori: ' . e($editCat['name_en']) : '+ Tambah Kategori Baru' ?>
    </h3>

    <form action="<?= BASE_URL ?>admin/categories.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editCat ? 'update' : 'create' ?>">
      <?php if ($editCat): ?>
        <input type="hidden" name="id" value="<?= $editCat['id'] ?>">
      <?php endif; ?>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Nama Kategori (English) *</label>
        <input type="text" name="name_en" required value="<?= e($editCat['name_en'] ?? '') ?>" placeholder="e.g. Neuroimaging & AI" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Nama Kategori (Bahasa Indonesia) *</label>
        <input type="text" name="name_id" required value="<?= e($editCat['name_id'] ?? '') ?>" placeholder="e.g. Neuroimaging & Kecerdasan Buatan" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Tipe Modul *</label>
        <select name="type" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
          <option value="article" <?= ($editCat['type'] ?? '') === 'article' ? 'selected' : '' ?>>Artikel & Publikasi Ilmiah</option>
          <option value="event" <?= ($editCat['type'] ?? '') === 'event' ? 'selected' : '' ?>>Kegiatan / Simposium / Workshop</option>
          <option value="program" <?= ($editCat['type'] ?? '') === 'program' ? 'selected' : '' ?>>Program Komunitas</option>
        </select>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Deskripsi Singkat</label>
        <textarea name="description" rows="3" placeholder="Penjelasan ruang lingkup kategori..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;"><?= e($editCat['description'] ?? '') ?></textarea>
      </div>

      <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-primary btn-sm" style="flex:1;">
          <?= $editCat ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
        </button>
        <?php if ($editCat): ?>
          <a href="<?= BASE_URL ?>admin/categories.php" class="btn btn-secondary btn-sm">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Category Table -->
  <div class="card" style="padding:0; overflow:hidden;">
    <div class="table-responsive">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
      <thead style="background:#0B3A82; color:#fff; text-align:left;">
        <tr>
          <th style="padding:12px 16px;">ID</th>
          <th style="padding:12px 16px;">Nama Kategori</th>
          <th style="padding:12px 16px;">Slug</th>
          <th style="padding:12px 16px;">Tipe</th>
          <th style="padding:12px 16px; text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr style="border-bottom:1px solid #E2E8F0;">
            <td style="padding:12px 16px; font-weight:700; color:var(--navy);"><?= $cat['id'] ?></td>
            <td style="padding:12px 16px;">
              <strong style="color:var(--navy);"><?= e($cat['name_en']) ?></strong><br>
              <small style="color:#64748B;"><?= e($cat['name_id']) ?></small>
            </td>
            <td style="padding:12px 16px; font-family:monospace; color:#334155;"><?= e($cat['slug']) ?></td>
            <td style="padding:12px 16px;">
              <span class="badge" style="background:#E0F2FE; color:#0369A1; text-transform:uppercase;">
                <?= e($cat['type']) ?>
              </span>
            </td>
            <td style="padding:12px 16px; text-align:center;">
              <a href="<?= BASE_URL ?>admin/categories.php?edit=<?= $cat['id'] ?>" style="color:var(--blue); font-weight:700; margin-right:8px;">Edit</a>
              <form action="<?= BASE_URL ?>admin/categories.php" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                <button type="submit" style="background:none; border:none; color:#EF4444; font-weight:700; cursor:pointer; font-size:12px;">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
