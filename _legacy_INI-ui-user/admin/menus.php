<?php
$pageTitle = "Master Menu Navigasi";
require_once __DIR__ . '/admin_header.php';

use App\Models\Menu;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleMenuAction();
}

$menus = Menu::all('sort_order ASC, id ASC');
$editId = (int)($_GET['edit'] ?? 0);
$editMenu = $editId ? Menu::find($editId) : null;
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:4px;">Master Menu Navigasi Depan</h2>
    <p style="font-size:13px; color:var(--text-muted);">Kelola struktur menu header navigasi website INI secara dinamis (urutan, judul dwibahasa, URL, dan status aktif).</p>
  </div>
</div>

<div class="admin-grid-2col">
  <!-- Form Create / Edit Menu -->
  <div class="card" style="padding:24px;">
    <h3 style="font-size:16px; font-weight:800; color:var(--navy); margin-bottom:14px;">
      <?= $editMenu ? 'Edit Menu: ' . e($editMenu['title_en']) : '+ Tambah Item Menu Baru' ?>
    </h3>

    <form action="<?= BASE_URL ?>admin/menus.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editMenu ? 'update' : 'create' ?>">
      <?php if ($editMenu): ?>
        <input type="hidden" name="id" value="<?= $editMenu['id'] ?>">
      <?php endif; ?>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Judul (English) *</label>
        <input type="text" name="title_en" required value="<?= e($editMenu['title_en'] ?? '') ?>" placeholder="e.g. Research Grants" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Judul (Bahasa Indonesia) *</label>
        <input type="text" name="title_id" required value="<?= e($editMenu['title_id'] ?? '') ?>" placeholder="e.g. Hibah Riset" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">URL Link Halaman *</label>
        <input type="text" name="url" required value="<?= e($editMenu['url'] ?? '') ?>" placeholder="e.g. programs.php" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Urutan (Sort Order)</label>
          <input type="number" name="sort_order" value="<?= e($editMenu['sort_order'] ?? '1') ?>" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
        <div style="display:flex; align-items:center; padding-top:20px;">
          <label style="font-size:13px; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="is_active" value="1" <?= (!$editMenu || $editMenu['is_active']) ? 'checked' : '' ?>>
            Status Aktif
          </label>
        </div>
      </div>

      <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-primary btn-sm" style="flex:1;">
          <?= $editMenu ? 'Simpan Perubahan' : 'Tambah Menu' ?>
        </button>
        <?php if ($editMenu): ?>
          <a href="<?= BASE_URL ?>admin/menus.php" class="btn btn-secondary btn-sm">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Menu List Table -->
  <div class="card" style="padding:0; overflow:hidden;">
    <div class="table-responsive">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
      <thead style="background:#0B3A82; color:#fff; text-align:left;">
        <tr>
          <th style="padding:12px 16px;">Urutan</th>
          <th style="padding:12px 16px;">Judul (EN / ID)</th>
          <th style="padding:12px 16px;">Target URL</th>
          <th style="padding:12px 16px;">Status</th>
          <th style="padding:12px 16px; text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($menus as $m): ?>
          <tr style="border-bottom:1px solid #E2E8F0;">
            <td style="padding:12px 16px; font-weight:700; color:var(--blue);"><?= $m['sort_order'] ?></td>
            <td style="padding:12px 16px;">
              <strong style="color:var(--navy);"><?= e($m['title_en']) ?></strong><br>
              <small style="color:#64748B;"><?= e($m['title_id']) ?></small>
            </td>
            <td style="padding:12px 16px; font-family:monospace; color:#334155;"><?= e($m['url']) ?></td>
            <td style="padding:12px 16px;">
              <span class="badge" style="background:<?= $m['is_active'] ? '#DCFCE7; color:#15803D' : '#F1F5F9; color:#64748B' ?>;">
                <?= $m['is_active'] ? 'Aktif' : 'Nonaktif' ?>
              </span>
            </td>
            <td style="padding:12px 16px; text-align:center;">
              <a href="<?= BASE_URL ?>admin/menus.php?edit=<?= $m['id'] ?>" style="color:var(--blue); font-weight:700; margin-right:8px;">Edit</a>
              <form action="<?= BASE_URL ?>admin/menus.php" method="POST" style="display:inline;" onsubmit="return confirm('Hapus menu navigasi ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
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
