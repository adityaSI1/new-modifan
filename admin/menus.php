<?php
$pageTitle = "Master Menu & Navigasi Website";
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

// Summary stats
$totalMenus = count($menus);
$activeCount = 0;
$inactiveCount = 0;
$maxOrder = 0;

foreach ($menus as $m) {
    if (!empty($m['is_active'])) $activeCount++;
    else $inactiveCount++;
    if ((int)($m['sort_order'] ?? 0) > $maxOrder) {
        $maxOrder = (int)$m['sort_order'];
    }
}
?>

<style>
/* Layout and responsive helpers for Menus Master */
.menus-layout-grid {
  display: grid;
  grid-template-columns: 380px minmax(0, 1fr);
  gap: 24px;
  align-items: start;
}

.menus-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

@media (max-width: 1100px) {
  .menus-stat-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 992px) {
  .menus-layout-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 640px) {
  .menus-stat-grid {
    grid-template-columns: 1fr;
  }
  .menus-filter-bar {
    flex-direction: column;
    align-items: stretch !important;
  }
}

/* Detail Modal Styles */
.menu-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(11, 43, 90, 0.65);
  backdrop-filter: blur(4px);
  z-index: 1060;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 16px;
  opacity: 0;
  transition: opacity 0.2s ease-in-out;
}

.menu-modal-backdrop.show {
  display: flex;
  opacity: 1;
}

.menu-modal-card {
  background: #FFFFFF;
  border-radius: 16px;
  width: 100%;
  max-width: 620px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  box-shadow: 0 20px 45px rgba(11, 58, 130, 0.25);
  overflow: hidden;
  animation: menuModalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes menuModalSlideUp {
  from {
    transform: translateY(20px) scale(0.98);
    opacity: 0;
  }
  to {
    transform: translateY(0) scale(1);
    opacity: 1;
  }
}

.menu-modal-header {
  padding: 18px 22px;
  background: #F8FAFC;
  border-bottom: 1px solid #E2E8F0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.menu-modal-body {
  padding: 22px;
  overflow-y: auto;
  font-size: 13.5px;
  color: #334155;
  line-height: 1.6;
}

.menu-modal-footer {
  padding: 16px 22px;
  background: #F8FAFC;
  border-top: 1px solid #E2E8F0;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.menu-info-box {
  background: #F8FAFC;
  border: 1px solid #E2E8F0;
  border-radius: 10px;
  padding: 14px 16px;
  margin-bottom: 16px;
}

/* Navbar simulation box */
.nav-preview-box {
  background: linear-gradient(135deg, #0B3A82 0%, #072B60 100%);
  border-radius: 10px;
  padding: 14px 18px;
  color: #FFF;
  margin-top: 14px;
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-list-nested text-primary"></i> Master Menu & Navigasi Website
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Kelola link navigasi header, label dwi-bahasa (English & Bahasa Indonesia), path target URL, urutan tampilan, dan status visibilitas di website.
    </p>
  </div>

  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <?php if ($editMenu): ?>
      <a href="<?= BASE_URL ?>admin/menus" class=admin-btn admin-btn-secondary">
        <i class="bi bi-plus-lg"></i> Buat Menu Baru
      </a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>" target="_blank" class="admin-btn admin-btn-secondary" title="Buka website publik di tab baru">
      <i class="bi bi-box-arrow-up-right"></i> Lihat Website Frontend
    </a>
  </div>
</div>

<!-- 1. Metric Stat Cards -->
<div class="menus-stat-grid">
  <!-- Stat 1: Total Menus -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-menu-button-wide-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Menu</div>
      <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $totalMenus ?></div>
      <div style="font-size:11px; color:#94A3B8;">Item navigasi terdaftar</div>
    </div>
  </div>

  <!-- Stat 2: Active Menus -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-check-circle-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Menu Aktif</div>
      <div style="font-size:22px; font-weight:800; color:#059669; line-height:1.2;"><?= $activeCount ?></div>
      <div style="font-size:11px; color:#94A3B8;">Tampil pada header bar</div>
    </div>
  </div>

  <!-- Stat 3: Inactive Menus -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#FEF2F2; color:#DC2626; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-eye-slash-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Menu Nonaktif</div>
      <div style="font-size:22px; font-weight:800; color:#DC2626; line-height:1.2;"><?= $inactiveCount ?></div>
      <div style="font-size:11px; color:#94A3B8;">Disembunyikan / Draft</div>
    </div>
  </div>

  <!-- Stat 4: Sorting Order Index -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#FFFBEB; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-sort-numeric-down"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Urutan Maksimum</div>
      <div style="font-size:22px; font-weight:800; color:#D97706; line-height:1.2;">Posisi #<?= $maxOrder ?: count($menus) ?></div>
      <div style="font-size:11px; color:#94A3B8;">Posisi sort urut kiri ke kanan</div>
    </div>
  </div>
</div>

<!-- 2. Main 2-Column Responsive Layout -->
<div class="menus-layout-grid">
  <!-- Left Column: Form Create / Edit Menu Card -->
  <div class="admin-card" style="padding:24px; position:sticky; top:88px;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:18px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi <?= $editMenu ? 'bi-pencil-square' : 'bi-plus-lg' ?>"></i>
        </div>
        <div>
          <h2 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
            <?= $editMenu ? 'Edit Menu: ' . e($editMenu['title_en']) : 'Tambah Menu Navigasi' ?>
          </h2>
          <span style="font-size:12px; color:#64748B;">Lengkapi parameter menu navigasi</span>
        </div>
      </div>
      <?php if ($editMenu): ?>
        <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px;">ID #<?= $editMenu['id'] ?></span>
      <?php endif; ?>
    </div>

    <!-- Quick Preset Template Dropdown -->
    <div style="margin-bottom:16px; background:#F8FAFC; border:1px solid #E2E8F0; padding:12px; border-radius:8px;">
      <label style="display:block; font-size:11.5px; font-weight:700; color:#0B3A82; margin-bottom:4px;">
        <i class="bi bi-magic me-1"></i>Pilih Preset Halaman Standar (Otomatis Isi):
      </label>
      <select id="presetSelect" onchange="applyPresetTemplate(this.value)" style="width:100%; padding:8px 10px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">-- Pilih Halaman Preset --</option>
        <option value="home">Home / Beranda (index.php)</option>
        <option value="about">About INI / Tentang INI (about.php)</option>
        <option value="leadership">Leadership / Pimpinan (leadership.php)</option>
        <option value="membership">Membership / Keanggotaan (membership.php)</option>
        <option value="events">Events & Meetings / Kegiatan & Pertemuan (events.php)</option>
        <option value="science">Science & Education / Sains & Edukasi (science-education.php)</option>
        <option value="news">News & Media / Berita & Media (news-media.php)</option>
        <option value="programs">Programs / Program Unggulan (programs.php)</option>
        <option value="contact">Contact / Kontak (contact.php)</option>
      </select>
    </div>

    <form action="<?= BASE_URL ?>admin/menus" method=POST" id="menuForm">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editMenu ? 'update' : 'create' ?>">
      <?php if ($editMenu): ?>
        <input type="hidden" name="id" value="<?= $editMenu['id'] ?>">
      <?php endif; ?>

      <!-- Title EN -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          Judul Menu (English) <span style="color:#EF4444;">*</span>
        </label>
        <input type="text" id="inputTitleEn" name="title_en" required value="<?= e($editMenu['title_en'] ?? '') ?>" placeholder="e.g. Science & Education" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
      </div>

      <!-- Title ID -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          Judul Menu (Bahasa Indonesia) <span style="color:#EF4444;">*</span>
        </label>
        <input type="text" id="inputTitleId" name="title_id" required value="<?= e($editMenu['title_id'] ?? '') ?>" placeholder="e.g. Sains & Edukasi" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
      </div>

      <!-- Target URL -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          Target URL / File Path <span style="color:#EF4444;">*</span>
        </label>
        <input type="text" id="inputUrl" name="url" required value="<?= e($editMenu['url'] ?? '') ?>" placeholder="e.g. science-education.php atau https://..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; font-family:monospace; box-sizing:border-box;">
        <small style="color:#64748B; font-size:11px; display:block; margin-top:3px;">Gunakan nama file relatif (cth: `programs.php`) atau link eksternal penuh.</small>
      </div>

      <!-- Sort Order & Active Switch -->
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:20px; align-items:center;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
            Nomor Urut (Order)
          </label>
          <input type="number" name="sort_order" min="1" value="<?= e($editMenu['sort_order'] ?? ($maxOrder + 1)) ?>" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:8px;">
            Status Visibilitas
          </label>
          <label style="font-size:12.5px; font-weight:700; color:#0B3A82; display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="is_active" value="1" <?= (!$editMenu || !empty($editMenu['is_active'])) ? 'checked' : '' ?> style="width:17px; height:17px; accent-color:#0B57D0; cursor:pointer;">
            <span>Aktif di Header</span>
          </label>
        </div>
      </div>

      <!-- Submit & Cancel Buttons -->
      <div style="display:flex; gap:10px;">
        <button type="submit" class="admin-btn admin-btn-primary" style="flex:1; justify-content:center;">
          <i class="bi <?= $editMenu ? 'bi-check-lg' : 'bi-plus-lg' ?>"></i>
          <?= $editMenu ? 'Simpan Perubahan' : 'Tambah Menu' ?>
        </button>
        <?php if ($editMenu): ?>
          <a href="<?= BASE_URL ?>admin/menus" class=admin-btn admin-btn-secondary" style="justify-content:center;">
            Batal
          </a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Right Column: Navigation Table & Filter Card -->
  <div>
    <!-- Search & Filter Toolbar -->
    <div class="admin-card menus-filter-bar" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:240px; max-width:380px;">
        <div style="position:relative; width:100%;">
          <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
          <input type="text" id="menuSearchInput" placeholder="Cari judul menu atau target URL..." onkeyup="filterMenusTable()" style="width:100%; padding:9px 12px 9px 36px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
        </div>
      </div>

      <div style="display:flex; align-items:center; gap:10px;">
        <select id="menuStatusSelect" onchange="filterMenusTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
          <option value="">Semua Status</option>
          <option value="active">Aktif Saja</option>
          <option value="inactive">Nonaktif Saja</option>
        </select>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="admin-card" style="padding:0; overflow:hidden;">
      <div style="padding:16px 20px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; background:#F8FAFC;">
        <h3 style="font-size:15px; font-weight:800; color:#0B3A82; margin:0; display:flex; align-items:center; gap:8px;">
          <i class="bi bi-layout-wtf text-primary"></i> Struktur Urutan Menu Header Navigasi
        </h3>
        <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px; padding:4px 10px;">
          <?= count($menus) ?> Item Terdaftar
        </span>
      </div>

      <div style="overflow-x:auto; width:100%;">
        <table class="admin-table" id="menusDataTable" style="width:100%; border-collapse:collapse;">
          <thead>
            <tr>
              <th style="width:70px; text-align:center;">Urutan</th>
              <th>Judul Menu (EN / ID)</th>
              <th style="width:200px;">Target URL / Link</th>
              <th style="width:120px;">Status</th>
              <th style="width:200px; text-align:center;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($menus)): ?>
              <tr>
                <td colspan="5" style="padding:48px 20px; text-align:center; color:#64748B;">
                  <i class="bi bi-list" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
                  <div style="font-weight:600; font-size:14px; margin-bottom:4px;">Belum ada menu navigasi terdaftar.</div>
                  <div style="font-size:12px;">Gunakan form di samping untuk menambahkan menu navigasi pertama.</div>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($menus as $m): 
                $isActive = !empty($m['is_active']);
                $menuUrl = trim($m['url'] ?? '');
                $isExternal = (strpos($menuUrl, 'http://') === 0 || strpos($menuUrl, 'https://') === 0);
                $fullLink = $isExternal ? $menuUrl : BASE_URL . $menuUrl;

                // JSON payload for modal details
                $menuJson = htmlspecialchars(json_encode([
                    'id' => $m['id'],
                    'title_en' => $m['title_en'] ?? '',
                    'title_id' => $m['title_id'] ?? '',
                    'url' => $menuUrl,
                    'full_link' => $fullLink,
                    'sort_order' => (int)($m['sort_order'] ?? 0),
                    'is_active' => $isActive ? 1 : 0
                ]), ENT_QUOTES, 'UTF-8');
              ?>
                <tr class="menu-row" data-status="<?= $isActive ? 'active' : 'inactive' ?>">
                  <!-- Sort Order Badge -->
                  <td style="text-align:center;">
                    <span style="display:inline-block; width:28px; height:28px; line-height:28px; border-radius:50%; background:#EFF6FF; color:#0B57D0; font-weight:800; font-size:12.5px;">
                      <?= (int)($m['sort_order'] ?? 1) ?>
                    </span>
                  </td>

                  <!-- Title EN & ID -->
                  <td>
                    <div style="font-weight:700; color:#0B3A82; font-size:13.5px; line-height:1.3;">
                      <a href="javascript:void(0)" onclick='openMenuModal(<?= $menuJson ?>)' style="color:#0B3A82; text-decoration:none;" onmouseover="this.style.color='#0B57D0'" onmouseout="this.style.color='#0B3A82'">
                        <?= e($m['title_en']) ?>
                      </a>
                    </div>
                    <div style="color:#64748B; font-size:12px; margin-top:2px;">
                      <?= e($m['title_id']) ?>
                    </div>
                  </td>

                  <!-- URL with Clickable Preview -->
                  <td>
                    <div style="display:flex; align-items:center; gap:6px;">
                      <span style="font-family:monospace; color:#1E293B; font-size:12px; background:#F1F5F9; padding:2px 6px; border-radius:4px; max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= e($m['url']) ?>">
                        <?= e($m['url']) ?>
                      </span>
                      <a href="<?= e($fullLink) ?>" target="_blank" style="color:#0B57D0; font-size:12px;" title="Buka tautan ini di tab baru">
                        <i class="bi bi-box-arrow-up-right"></i>
                      </a>
                    </div>
                  </td>

                  <!-- Status Badge -->
                  <td>
                    <span class="badge" style="background:<?= $isActive ? '#DCFCE7; color:#15803D' : '#F1F5F9; color:#64748B' ?>; font-size:11px; padding:4px 8px;">
                      <i class="bi <?= $isActive ? 'bi-check-circle-fill' : 'bi-dash-circle' ?> me-1"></i>
                      <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                  </td>

                  <!-- Actions: Detail, Edit, Toggle, Delete -->
                  <td style="text-align:center;">
                    <div style="display:inline-flex; align-items:center; gap:5px; flex-wrap:wrap; justify-content:center;">
                      <!-- Detail Button -->
                      <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick='openMenuModal(<?= $menuJson ?>)' title="Lihat Rincian Menu">
                        <i class="bi bi-eye"></i> Detail
                      </button>

                      <!-- Edit Button -->
                      <a href="<?= BASE_URL ?>admin/menus?edit=<?= $m['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit Menu">
                        <i class="bi bi-pencil-square"></i> Edit
                      </a>

                      <!-- Toggle Status Quick Button -->
                      <form action="<?= BASE_URL ?>admin/menus" method=POST" style="display:inline; margin:0;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="toggle_status">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="admin-btn admin-btn-secondary admin-btn-sm" title="<?= $isActive ? 'Sembunyikan Menu' : 'Aktifkan Menu' ?>" style="color:<?= $isActive ? '#D97706' : '#15803D' ?>;">
                          <i class="bi <?= $isActive ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                        </button>
                      </form>

                      <!-- Delete Button -->
                      <form action="<?= BASE_URL ?>admin/menus" method=POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu navigasi <?= htmlspecialchars(addslashes($m['title_en']), ENT_QUOTES) ?>?');" style="display:inline; margin:0;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" title="Hapus Menu">
                          <i class="bi bi-trash3"></i>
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

      <!-- Table Footer Meta -->
      <div style="padding:12px 18px; background:#F8FAFC; border-top:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; font-size:12px; color:#64748B;">
        <div>
          Menampilkan <strong id="visibleMenuCount" style="color:#1E293B;"><?= count($menus) ?></strong> dari <strong style="color:#1E293B;"><?= count($menus) ?></strong> item menu
        </div>
        <div>
          <span>Otomatis sinkron ke seluruh header halaman website INI.</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- =========================================================================
     MENU DETAILS MODAL (Interactive, Modern, Responsive)
     ========================================================================= -->
<div class="menu-modal-backdrop" id="menuDetailModal" onclick="handleMenuModalBackdropClick(event)">
  <div class="menu-modal-card" id="menuModalCard">
    <!-- Modal Header -->
    <div class="menu-modal-header">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi bi-list-nested"></i>
        </div>
        <div>
          <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
            Detail Item Navigasi Website
          </h3>
          <span id="modalMenuBadge" class="badge" style="background:#DCFCE7; color:#15803D; font-size:10px; margin-top:2px;">
            AKTIF DI HEADER
          </span>
        </div>
      </div>
      <button type="button" onclick="closeMenuModal()" style="background:none; border:none; font-size:22px; color:#64748B; cursor:pointer; padding:4px 8px; border-radius:6px; line-height:1;" title="Tutup Modal">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <!-- Modal Body -->
    <div class="menu-modal-body">
      <!-- Title EN -->
      <div style="margin-bottom:14px;">
        <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:4px;">Judul Navigasi (English)</div>
        <div id="modalMenuTitleEn" style="font-size:16px; font-weight:800; color:#0B3A82; line-height:1.35;"></div>
      </div>

      <!-- Title ID -->
      <div style="margin-bottom:16px;">
        <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:4px;">Judul Navigasi (Bahasa Indonesia)</div>
        <div id="modalMenuTitleId" style="font-size:14px; font-weight:600; color:#475569; line-height:1.4;"></div>
      </div>

      <!-- Meta Grid -->
      <div class="menu-info-box">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:14px;">
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B;">Target URL / Link Path</div>
            <div id="modalMenuUrl" style="font-family:monospace; font-weight:700; color:#0B57D0; margin-top:2px; word-break:break-all;"></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B;">Nomor Urutan (Sort Order)</div>
            <div id="modalMenuOrder" style="font-weight:800; color:#1E293B; margin-top:2px; font-size:14px;"></div>
          </div>
        </div>
      </div>

      <!-- Simulation View in Header -->
      <div>
        <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:6px;">Preview Tampilan di Navbar Header</div>
        <div class="nav-preview-box">
          <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
            <div style="font-size:11px; color:#93C5FD; font-weight:600;">INDONESIA NEUROSCIENCE INSTITUTE</div>
            <div style="display:flex; align-items:center; gap:12px; font-size:12.5px;">
              <span style="color:#C4D8EC;">Beranda</span>
              <span id="modalPreviewTab" style="color:#FFF; font-weight:800; background:rgba(255,255,255,0.2); padding:3px 10px; border-radius:6px; border:1px solid rgba(255,255,255,0.3);">
                Menu Item
              </span>
              <span style="color:#C4D8EC;">Kontak</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Footer -->
    <div class="menu-modal-footer">
      <a id="modalMenuEditBtn" href="#" class="admin-btn admin-btn-primary admin-btn-sm">
        <i class="bi bi-pencil-square"></i> Edit Menu Ini
      </a>
      <a id="modalMenuOpenLink" href="#" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm">
        <i class="bi bi-box-arrow-up-right"></i> Uji Buka Target URL
      </a>
      <button type="button" onclick="closeMenuModal()" class="admin-btn admin-btn-secondary admin-btn-sm">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- JavaScript for Quick Presets, Live Filter & Modal Details -->
<script>
// Preset template definition
var menuPresets = {
  home: { en: 'Home', id: 'Beranda', url: 'index.php' },
  about: { en: 'About INI', id: 'Tentang INI', url: 'about.php' },
  leadership: { en: 'Leadership', id: 'Pimpinan & Pengurus', url: 'leadership.php' },
  membership: { en: 'Membership', id: 'Keanggotaan', url: 'membership.php' },
  events: { en: 'Events & Meetings', id: 'Kegiatan & Pertemuan', url: 'events.php' },
  science: { en: 'Science & Education', id: 'Sains & Edukasi', url: 'science-education.php' },
  news: { en: 'News & Media', id: 'Berita & Media', url: 'news-media.php' },
  programs: { en: 'Programs', id: 'Program Unggulan', url: 'programs.php' },
  contact: { en: 'Contact Us', id: 'Hubungi Kami', url: 'contact.php' }
};

function applyPresetTemplate(key) {
  if (!key || !menuPresets[key]) return;
  var p = menuPresets[key];
  document.getElementById('inputTitleEn').value = p.en;
  document.getElementById('inputTitleId').value = p.id;
  document.getElementById('inputUrl').value = p.url;
}

function filterMenusTable() {
  var searchVal = (document.getElementById('menuSearchInput')?.value || '').toLowerCase();
  var statusVal = (document.getElementById('menuStatusSelect')?.value || '').toLowerCase();

  var rows = document.querySelectorAll('.menu-row');
  var visibleCount = 0;

  rows.forEach(function(row) {
    var text = row.innerText.toLowerCase();
    var rowStatus = (row.getAttribute('data-status') || '').toLowerCase();

    var matchSearch = !searchVal || text.indexOf(searchVal) !== -1;
    var matchStatus = !statusVal || rowStatus === statusVal;

    if (matchSearch && matchStatus) {
      row.style.display = '';
      visibleCount++;
    } else {
      row.style.display = 'none';
    }
  });

  var countEl = document.getElementById('visibleMenuCount');
  if (countEl) {
    countEl.innerText = visibleCount;
  }
}

function openMenuModal(data) {
  if (!data) return;

  // Set titles
  document.getElementById('modalMenuTitleEn').innerText = data.title_en || '-';
  document.getElementById('modalMenuTitleId').innerText = data.title_id || '-';
  document.getElementById('modalMenuUrl').innerText = data.url || '-';
  document.getElementById('modalMenuOrder').innerText = 'Posisi #' + (data.sort_order || '1');
  document.getElementById('modalPreviewTab').innerText = data.title_id || data.title_en || 'Menu';

  // Badge
  var badgeEl = document.getElementById('modalMenuBadge');
  if (data.is_active == 1) {
    badgeEl.style.background = '#DCFCE7';
    badgeEl.style.color = '#15803D';
    badgeEl.innerText = 'AKTIF DI HEADER';
  } else {
    badgeEl.style.background = '#F1F5F9';
    badgeEl.style.color = '#64748B';
    badgeEl.innerText = 'NONAKTIF / DISEMBUNYIKAN';
  }

  // Links
  document.getElementById('modalMenuEditBtn').href = '<?= BASE_URL ?>admin/menus.php?edit=' + data.id;
  document.getElementById('modalMenuOpenLink').href = data.full_link || '#';

  // Show modal
  var modal = document.getElementById('menuDetailModal');
  modal.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeMenuModal() {
  var modal = document.getElementById('menuDetailModal');
  if (modal) {
    modal.classList.remove('show');
    document.body.style.overflow = '';
  }
}

function handleMenuModalBackdropClick(event) {
  if (event.target && event.target.id === 'menuDetailModal') {
    closeMenuModal();
  }
}

// Keyboard escape listener to close modal
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeMenuModal();
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
