<?php
$pageTitle = "Categories Taxonomy CMS";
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

// Statistics Calculation
$totalCats = count($categories);
$articleCats = 0;
$eventCats = 0;
$programCats = 0;

foreach ($categories as $cat) {
    $t = strtolower($cat['type'] ?? '');
    if ($t === 'article') {
        $articleCats++;
    } elseif ($t === 'event') {
        $eventCats++;
    } elseif ($t === 'program') {
        $programCats++;
    }
}
?>

<style>
.cat-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}
.cat-main-grid {
  display: grid;
  grid-template-columns: 360px 1fr;
  gap: 24px;
}
.cat-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(15, 23, 42, 0.65);
  backdrop-filter: blur(4px);
  z-index: 1060;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  box-sizing: border-box;
}
.cat-modal-card {
  background: #ffffff;
  border-radius: 14px;
  width: 100%;
  max-width: 580px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  animation: catSlideUp 0.25s ease-out;
}
@keyframes catSlideUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
@media (max-width: 992px) {
  .cat-stat-grid { grid-template-columns: repeat(2, 1fr); }
  .cat-main-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
  .cat-stat-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Page Header -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--text-main); margin-bottom:4px; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-tags-fill" style="color:var(--admin-navy, #0B3A82);"></i> Taksonomi & Kategori Konten
    </h1>
    <p style="font-size:13px; color:var(--text-muted); margin:0;">
      Kelola struktur klasifikasi taksonomi untuk artikel riset, publikasi jurnal, simposium ilmiah, dan program neurosains.
    </p>
  </div>
  <?php if ($editCat): ?>
    <a href="<?= BASE_URL ?>admin/categories" class=admin-btn admin-btn-secondary">
      <i class="bi bi-plus-circle"></i> + Tambah Kategori Baru
    </a>
  <?php endif; ?>
</div>

<!-- Stat Cards -->
<div class="cat-stat-grid">
  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-folder-fill"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Total Kategori</div>
      <div style="font-size:22px; font-weight:800; color:var(--text-main);"><?= number_format($totalCats) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#F0FDF4; color:#15803D; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-newspaper"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Modul Artikel & Berita</div>
      <div style="font-size:22px; font-weight:800; color:#15803D;"><?= number_format($articleCats) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#FEF3C7; color:#B45309; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-calendar-event-fill"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Modul Simposium & Event</div>
      <div style="font-size:22px; font-weight:800; color:#B45309;"><?= number_format($eventCats) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#F3E8FF; color:#7E22CE; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-diagram-3-fill"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Modul Program & Riset</div>
      <div style="font-size:22px; font-weight:800; color:#7E22CE;"><?= number_format($programCats) ?></div>
    </div>
  </div>
</div>

<!-- Main 2-Column Responsive Layout -->
<div class="cat-main-grid">
  <!-- LEFT COLUMN: Form Create / Edit Category -->
  <div class="admin-card" style="padding:24px; height:fit-content;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:12px; margin-bottom:18px;">
      <h3 style="font-size:16px; font-weight:800; color:var(--text-main); margin:0;">
        <?= $editCat ? 'Edit Kategori: #' . $editCat['id'] : '+ Tambah Kategori Baru' ?>
      </h3>
      <?php if ($editCat): ?>
        <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px;">Mode Edit</span>
      <?php endif; ?>
    </div>

    <form action="<?= BASE_URL ?>admin/categories" method=POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editCat ? 'update' : 'create' ?>">
      <?php if ($editCat): ?>
        <input type="hidden" name="id" value="<?= $editCat['id'] ?>">
      <?php endif; ?>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Nama Kategori (English) *</label>
        <input type="text" name="name_en" required value="<?= e($editCat['name_en'] ?? '') ?>" placeholder="e.g. Cognitive Neuroscience & AI" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Nama Kategori (Bahasa Indonesia) *</label>
        <input type="text" name="name_id" required value="<?= e($editCat['name_id'] ?? '') ?>" placeholder="Contoh: Neurosains Kognitif & Kecerdasan Buatan" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Target Modul Konten *</label>
        <select name="type" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; background:#fff;">
          <option value="article" <?= ($editCat['type'] ?? '') === 'article' ? 'selected' : '' ?>>Artikel & Berita Ilmiah</option>
          <option value="event" <?= ($editCat['type'] ?? '') === 'event' ? 'selected' : '' ?>>Simposium & Workshop Event</option>
          <option value="program" <?= ($editCat['type'] ?? '') === 'program' ? 'selected' : '' ?>>Program Komunitas & Riset</option>
        </select>
      </div>

      <div style="margin-bottom:20px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Deskripsi Ruang Lingkup</label>
        <textarea name="description" rows="3" placeholder="Rincian ruang lingkup topik kategori..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; font-family:inherit;"><?= e($editCat['description'] ?? '') ?></textarea>
      </div>

      <div style="display:flex; gap:10px;">
        <button type="submit" class="admin-btn admin-btn-primary" style="flex:1;">
          <i class="bi bi-save"></i> <?= $editCat ? 'Simpan Perubahan' : 'Simpan Kategori' ?>
        </button>
        <?php if ($editCat): ?>
          <a href="<?= BASE_URL ?>admin/categories" class=admin-btn admin-btn-secondary">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- RIGHT COLUMN: Category List with Search & Filter -->
  <div>
    <!-- Search and Filter Bar -->
    <div class="admin-card" style="padding:14px 18px; margin-bottom:16px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; flex:1;">
          <div style="position:relative; width:220px;">
            <i class="bi bi-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:12px;"></i>
            <input type="text" id="catSearchInput" placeholder="Cari nama atau slug..." onkeyup="filterCategories()" style="width:100%; padding:7px 10px 7px 30px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>

          <select id="catTypeFilter" onchange="filterCategories()" style="padding:7px 10px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px;">
            <option value="">Semua Modul</option>
            <option value="article">Artikel / News</option>
            <option value="event">Simposium / Event</option>
            <option value="program">Program / Riset</option>
          </select>
        </div>

        <div style="font-size:12px; color:var(--text-muted);">
          <strong id="visibleCatCount" style="color:var(--text-main);"><?= count($categories) ?></strong> Kategori
        </div>
      </div>
    </div>

    <!-- Category Table -->
    <div class="admin-card" style="padding:0; overflow:hidden;">
      <div class="table-responsive">
        <table class="admin-table" id="catTable">
          <thead>
            <tr>
              <th style="width:50px;">ID</th>
              <th>Nama Kategori</th>
              <th>Slug URL</th>
              <th style="width:110px;">Modul</th>
              <th style="text-align:right; width:140px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($categories)): ?>
              <tr>
                <td colspan="5" style="padding:32px; text-align:center; color:var(--text-muted);">
                  Belum ada kategori yang dibuat.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($categories as $cat): ?>
                <tr class="cat-row"
                    data-name="<?= strtolower(e(($cat['name_en'] ?? '') . ' ' . ($cat['name_id'] ?? ''))) ?>"
                    data-slug="<?= strtolower(e($cat['slug'] ?? '')) ?>"
                    data-type="<?= strtolower(e($cat['type'] ?? '')) ?>">
                  <td style="font-weight:700; color:var(--text-muted); font-size:12px;">#<?= $cat['id'] ?></td>
                  <td>
                    <strong style="color:var(--text-main); font-size:13px;"><?= e($cat['name_en']) ?></strong><br>
                    <small style="color:#64748B;"><?= e($cat['name_id']) ?></small>
                  </td>
                  <td>
                    <code style="background:#F1F5F9; color:#0F172A; padding:2px 6px; border-radius:4px; font-size:11.5px;">
                      <?= e($cat['slug']) ?>
                    </code>
                  </td>
                  <td>
                    <?php
                    $t = strtolower($cat['type'] ?? '');
                    if ($t === 'article') {
                        echo '<span class="badge" style="background:#DCFCE7; color:#15803D; font-size:11px;">Artikel</span>';
                    } elseif ($t === 'event') {
                        echo '<span class="badge" style="background:#FEF3C7; color:#B45309; font-size:11px;">Event</span>';
                    } else {
                        echo '<span class="badge" style="background:#F3E8FF; color:#7E22CE; font-size:11px;">Program</span>';
                    }
                    ?>
                  </td>
                  <td style="text-align:right; white-space:nowrap;">
                    <div style="display:inline-flex; gap:5px; align-items:center;">
                      <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="openCatDetails(<?= htmlspecialchars(json_encode($cat), ENT_QUOTES, 'UTF-8') ?>)" title="Lihat Rincian">
                        <i class="bi bi-eye"></i>
                      </button>
                      <a href="<?= BASE_URL ?>admin/categories?edit=<?= $cat['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit Kategori">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="<?= BASE_URL ?>admin/categories" method=POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori: <?= e($cat['name_en']) ?>?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                        <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" style="padding:4px 8px;" title="Hapus Kategori">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Category Details Modal -->
<div id="catDetailModal" class="cat-modal-backdrop" style="display:none;" onclick="handleCatBackdropClick(event)">
  <div class="cat-modal-card" id="catModalCard">
    <div style="padding:18px 22px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; background:#F8FAFC; border-radius:14px 14px 0 0;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi bi-tags-fill"></i>
        </div>
        <div>
          <h3 style="font-size:15px; font-weight:800; color:var(--text-main); margin:0;">Rincian Taksonomi Kategori</h3>
          <span id="modalCatId" style="font-size:11.5px; color:#64748B;"></span>
        </div>
      </div>
      <button type="button" onclick="closeCatDetails()" style="background:none; border:none; color:#64748B; font-size:20px; cursor:pointer; line-height:1;">&times;</button>
    </div>

    <div style="padding:22px;">
      <div style="margin-bottom:16px;">
        <label style="font-size:11px; color:#64748B; font-weight:700; text-transform:uppercase;">Nama Kategori (English)</label>
        <div id="modalCatNameEn" style="font-size:15px; font-weight:800; color:var(--text-main); margin-top:2px;"></div>
      </div>

      <div style="margin-bottom:16px;">
        <label style="font-size:11px; color:#64748B; font-weight:700; text-transform:uppercase;">Nama Kategori (Bahasa Indonesia)</label>
        <div id="modalCatNameId" style="font-size:14px; font-weight:700; color:#334155; margin-top:2px;"></div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
        <div>
          <label style="font-size:11px; color:#64748B; font-weight:700; text-transform:uppercase;">Target Modul</label>
          <div id="modalCatTypeBadge" style="margin-top:4px;"></div>
        </div>
        <div>
          <label style="font-size:11px; color:#64748B; font-weight:700; text-transform:uppercase;">Slug URL</label>
          <div id="modalCatSlug" style="font-family:monospace; font-size:12.5px; color:#0B57D0; margin-top:4px;"></div>
        </div>
      </div>

      <div style="margin-bottom:20px;">
        <label style="font-size:11px; color:#64748B; font-weight:700; text-transform:uppercase;">Deskripsi / Ruang Lingkup</label>
        <div id="modalCatDesc" style="font-size:13px; color:#475569; line-height:1.5; background:#F8FAFC; padding:12px; border:1px solid #E2E8F0; border-radius:8px; margin-top:4px;"></div>
      </div>

      <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #E2E8F0; padding-top:14px;">
        <a id="modalCatEditLink" href="#" class="admin-btn admin-btn-primary admin-btn-sm">
          <i class="bi bi-pencil"></i> Edit Kategori Ini
        </a>
        <button type="button" onclick="closeCatDetails()" class="admin-btn admin-btn-secondary admin-btn-sm">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
function filterCategories() {
  const q = document.getElementById('catSearchInput').value.toLowerCase();
  const type = document.getElementById('catTypeFilter').value.toLowerCase();
  const rows = document.querySelectorAll('.cat-row');
  let count = 0;

  rows.forEach(row => {
    const name = row.dataset.name || '';
    const slug = row.dataset.slug || '';
    const rType = row.dataset.type || '';

    const matchSearch = (!q || name.includes(q) || slug.includes(q));
    const matchType = (!type || rType === type);

    if (matchSearch && matchType) {
      row.style.display = '';
      count++;
    } else {
      row.style.display = 'none';
    }
  });

  const counterEl = document.getElementById('visibleCatCount');
  if (counterEl) counterEl.textContent = count;
}

function openCatDetails(cat) {
  if (!cat) return;

  document.getElementById('modalCatId').textContent = 'ID Taksonomi #' + (cat.id || '');
  document.getElementById('modalCatNameEn').textContent = cat.name_en || '-';
  document.getElementById('modalCatNameId').textContent = cat.name_id || '-';
  document.getElementById('modalCatSlug').textContent = cat.slug || '-';
  document.getElementById('modalCatDesc').textContent = cat.description || 'Tidak ada deskripsi ruang lingkup khusus.';

  const type = (cat.type || 'article').toLowerCase();
  let badgeHtml = '';
  if (type === 'article') {
    badgeHtml = '<span class="badge" style="background:#DCFCE7; color:#15803D; font-size:12px;">Artikel & Berita Ilmiah</span>';
  } else if (type === 'event') {
    badgeHtml = '<span class="badge" style="background:#FEF3C7; color:#B45309; font-size:12px;">Simposium & Event</span>';
  } else {
    badgeHtml = '<span class="badge" style="background:#F3E8FF; color:#7E22CE; font-size:12px;">Program Komunitas & Riset</span>';
  }
  document.getElementById('modalCatTypeBadge').innerHTML = badgeHtml;

  document.getElementById('modalCatEditLink').href = '<?= BASE_URL ?>admin/categories.php?edit=' + encodeURIComponent(cat.id || '');

  document.getElementById('catDetailModal').style.display = 'flex';
}

function closeCatDetails() {
  document.getElementById('catDetailModal').style.display = 'none';
}

function handleCatBackdropClick(e) {
  if (e.target.id === 'catDetailModal') {
    closeCatDetails();
  }
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeCatDetails();
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
