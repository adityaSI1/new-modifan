<?php
$pageTitle = "Master Program & Inisiatif";
require_once __DIR__ . '/admin_header.php';

use App\Models\Program;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleProgramAction();
}

$programs = Program::all('id ASC');
$action = $_GET['action'] ?? 'list';
$editId = (int)($_GET['edit'] ?? 0);
$editProgram = $editId ? Program::find($editId) : null;

// Summary counts
$totalPrograms = count($programs);
$flagshipCount = 0;
$eduCount = 0;
$researchCount = 0;
$communityCount = 0;
foreach ($programs as $p) {
    if (!empty($p['is_flagship'])) $flagshipCount++;
    $catLower = strtolower($p['category'] ?? '');
    if (strpos($catLower, 'edu') !== false) $eduCount++;
    elseif (strpos($catLower, 'research') !== false || strpos($catLower, 'collab') !== false) $researchCount++;
    elseif (strpos($catLower, 'comm') !== false) $communityCount++;
}
?>

<style>
@media (max-width: 768px) {
  .admin-form-grid {
    grid-template-columns: 1fr !important;
  }
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-mortarboard-fill text-primary"></i> Master Program & Inisiatif
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Kelola pilar program unggulan, hibah riset klinis, pendidikan saintis muda, kesehatan otak komunitas, dan kemitraan konsorsium global.
    </p>
  </div>
  
  <div>
    <?php if ($action === 'new' || $editProgram): ?>
      <a href="<?= BASE_URL ?>admin/programs" class=admin-btn admin-btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
      </a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/programs?action=new" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Program Baru
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($action === 'new' || $editProgram): ?>
  <!-- =========================================================================
       FORM CREATE / EDIT PROGRAM (Clean, Modern, Self-Contained Grid)
       ========================================================================= -->
  <div class="admin-card" style="padding:28px; max-width:920px; margin:0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:22px; flex-wrap:wrap; gap:10px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi <?= $editProgram ? 'bi-pencil-square' : 'bi-plus-circle-fill' ?>"></i>
        </div>
        <div>
          <h2 style="font-size:17px; font-weight:800; color:#0B3A82; margin:0;">
            <?= $editProgram ? 'Edit Program: ' . e($editProgram['title_en']) : 'Buat Program / Inisiatif Baru' ?>
          </h2>
          <span style="font-size:12px; color:#64748B;">Lengkapi rincian program dalam dwi-bahasa (English & Bahasa Indonesia).</span>
        </div>
      </div>
      <span class="badge" style="background:<?= !empty($editProgram['is_flagship']) ? '#FEF3C7; color:#B45309; border:1px solid #FDE68A' : '#F1F5F9; color:#64748B' ?>; font-size:11px;">
        <?= !empty($editProgram['is_flagship']) ? '★ FLAGSHIP' : 'STANDARD' ?>
      </span>
    </div>

    <form action="<?= BASE_URL ?>admin/programs" method=POST" id="programForm">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editProgram ? 'update' : 'create' ?>">
      <?php if ($editProgram): ?>
        <input type="hidden" name="id" value="<?= $editProgram['id'] ?>">
      <?php endif; ?>

      <!-- Row 1: Dual Language Titles -->
      <div class="admin-form-grid" style="display:grid; grid-template-columns: 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Program (English) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_en" required value="<?= e($editProgram['title_en'] ?? '') ?>" placeholder="e.g. Fellowship & Research Grants" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Program (Bahasa Indonesia) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_id" required value="<?= e($editProgram['title_id'] ?? '') ?>" placeholder="e.g. Program Fellowship & Hibah Penelitian" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 2: Category & Image Selection with Live Preview -->
      <div class="admin-form-grid" style="display:grid; grid-template-columns: 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Kategori Inisiatif <span style="color:#EF4444;">*</span>
          </label>
          <select name="category" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; box-sizing:border-box;">
            <option value="Education" <?= ($editProgram['category'] ?? '') === 'Education' ? 'selected' : '' ?>>Education & Training (Pendidikan & Pelatihan)</option>
            <option value="Research" <?= ($editProgram['category'] ?? '') === 'Research' ? 'selected' : '' ?>>Research Collaboration & Grants (Penelitian & Hibah)</option>
            <option value="Community" <?= ($editProgram['category'] ?? '') === 'Community' ? 'selected' : '' ?>>Community Brain Health (Kesehatan Otak Komunitas)</option>
            <option value="Collaboration" <?= ($editProgram['category'] ?? '') === 'Collaboration' ? 'selected' : '' ?>>International Collaboration (Kemitraan Global)</option>
            <option value="Clinical" <?= ($editProgram['category'] ?? '') === 'Clinical' ? 'selected' : '' ?>>Clinical Innovation (Inovasi Klinis & Bedah)</option>
          </select>
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Visual Thumbnail Asset
          </label>
          <div style="display:flex; align-items:center; gap:10px;">
            <select name="image" id="imageSelector" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; box-sizing:border-box; flex:1;" onchange="updateImagePreview(this.value)">
              <option value="assets/images/program_fellowship.jpg" <?= ($editProgram['image'] ?? '') === 'assets/images/program_fellowship.jpg' ? 'selected' : '' ?>>Program Fellowship Lab (program_fellowship.jpg)</option>
              <option value="assets/images/program_microscope.jpg" <?= ($editProgram['image'] ?? '') === 'assets/images/program_microscope.jpg' ? 'selected' : '' ?>>Mikroskop Penelitian (program_microscope.jpg)</option>
              <option value="assets/images/programs_hero_banner.png" <?= ($editProgram['image'] ?? '') === 'assets/images/programs_hero_banner.png' ? 'selected' : '' ?>>Banner Program INI (programs_hero_banner.png)</option>
              <option value="assets/images/neuroscience-banner.jpg" <?= ($editProgram['image'] ?? '') === 'assets/images/neuroscience-banner.jpg' ? 'selected' : '' ?>>Banner Neurosains Global (neuroscience-banner.jpg)</option>
              <option value="assets/images/neural-network-bg.jpg" <?= ($editProgram['image'] ?? '') === 'assets/images/neural-network-bg.jpg' ? 'selected' : '' ?>>Jejaring Neural (neural-network-bg.jpg)</option>
              <option value="assets/images/bali_neuroscience_hero.jpg" <?= ($editProgram['image'] ?? '') === 'assets/images/bali_neuroscience_hero.jpg' ? 'selected' : '' ?>>Simposium Riset Bali (bali_neuroscience_hero.jpg)</option>
              <option value="assets/images/article-1.svg" <?= ($editProgram['image'] ?? '') === 'assets/images/article-1.svg' ? 'selected' : '' ?>>Brain Synapse Vector (article-1.svg)</option>
            </select>
            <div style="width:48px; height:40px; border-radius:6px; border:1px solid #CBD5E1; overflow:hidden; flex-shrink:0; background:#F8FAFC;">
              <img id="livePreviewImg" src="<?= BASE_URL . (!empty($editProgram['image']) ? $editProgram['image'] : 'assets/images/program_fellowship.jpg') ?>" style="width:100%; height:100%; object-fit:cover;" alt="Preview">
            </div>
          </div>
        </div>
      </div>

      <!-- Row 3: Subtitles / Taglines -->
      <div class="admin-form-grid" style="display:grid; grid-template-columns: 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Sub-judul / Tagline (English)
          </label>
          <input type="text" name="subtitle_en" value="<?= e($editProgram['subtitle_en'] ?? '') ?>" placeholder="e.g. Funding cutting-edge brain research..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Sub-judul / Tagline (Bahasa Indonesia)
          </label>
          <input type="text" name="subtitle_id" value="<?= e($editProgram['subtitle_id'] ?? '') ?>" placeholder="e.g. Pendanaan riset neurosains mutakhir..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 4: Full Descriptions with WYSIWYG Multimedia Editor -->
      <div style="margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
          <label style="font-size:12px; font-weight:700; color:#1E293B; margin:0;">
            Deskripsi Program (English) <span style="font-weight:normal; color:#64748B;">[WYSIWYG Rich Editor]</span>
          </label>
          <span style="font-size:11.5px; color:#0B57D0; font-weight:600;">
            <i class="bi bi-magic"></i> Sisipkan Gambar, Video YouTube, Tabel & Link
          </span>
        </div>
        <textarea name="description_en" class="wysiwyg-editor" rows="6" placeholder="Detailed program description, objectives, scope, and multimedia in English..."><?= e($editProgram['description_en'] ?? '') ?></textarea>
      </div>

      <div style="margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
          <label style="font-size:12px; font-weight:700; color:#1E293B; margin:0;">
            Deskripsi Program (Bahasa Indonesia) <span style="font-weight:normal; color:#64748B;">[WYSIWYG Rich Editor]</span>
          </label>
          <span style="font-size:11.5px; color:#0B57D0; font-weight:600;">
            <i class="bi bi-magic"></i> Sisipkan Gambar, Video YouTube, Tabel & Link
          </span>
        </div>
        <textarea name="description_id" class="wysiwyg-editor" rows="6" placeholder="Deskripsi lengkap cakupan inisiatif, kurikulum, manfaat, gambar, dan video dalam Bahasa Indonesia..."><?= e($editProgram['description_id'] ?? '') ?></textarea>
      </div>

      <!-- Flagship Status Option Card -->
      <div style="padding:14px 18px; border-radius:8px; border:1px solid #E2E8F0; background:#F8FAFC; margin-bottom:24px; display:flex; align-items:center; gap:12px;">
        <input type="checkbox" id="flagshipCheckbox" name="is_flagship" value="1" <?= !empty($editProgram['is_flagship']) ? 'checked' : '' ?> style="width:18px; height:18px; cursor:pointer; accent-color:#0B57D0;">
        <label for="flagshipCheckbox" style="cursor:pointer; user-select:none; margin:0;">
          <div style="font-weight:700; color:#0B3A82; font-size:13px;">
            <i class="bi bi-star-fill" style="color:#D97706; margin-right:4px;"></i> Tandai sebagai Program Unggulan (Flagship Initiative)
          </div>
          <div style="font-size:11.5px; color:#64748B;">
            Program unggulan akan ditampilkan di section utama landing page dan sorotan teratas portal publikasi.
          </div>
        </label>
      </div>

      <!-- Action Buttons -->
      <div style="display:flex; align-items:center; gap:12px; padding-top:16px; border-top:1px solid #E2E8F0;">
        <button type="submit" class="admin-btn admin-btn-primary" style="padding:10px 24px;">
          <i class="bi bi-check2-circle"></i> <?= $editProgram ? 'Simpan Perubahan Program' : 'Publikasikan Program Baru' ?>
        </button>
        <a href="<?= BASE_URL ?>admin/programs" class=admin-btn admin-btn-secondary" style="padding:10px 20px;">
          Batal
        </a>
      </div>
    </form>
  </div>

  <script>
  function updateImagePreview(val) {
    var imgEl = document.getElementById('livePreviewImg');
    if (imgEl && val) {
      imgEl.src = '<?= BASE_URL ?>' + val;
    }
  }
  </script>

<?php else: ?>
  <!-- =========================================================================
       LIST OF PROGRAMS (Clean, Responsive Grid, High-Density Table with Filters)
       ========================================================================= -->

  <!-- 1. Quick Stats Strip -->
  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:24px;">
    <!-- Stat 1 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#EFF6FF; color:#0B57D0; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-mortarboard-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Inisiatif</div>
        <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $totalPrograms ?></div>
        <div style="font-size:11px; color:#94A3B8;">Program Aktif</div>
      </div>
    </div>

    <!-- Stat 2 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-star-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Program Unggulan</div>
        <div style="font-size:22px; font-weight:800; color:#D97706; line-height:1.2;"><?= $flagshipCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Flagship Items</div>
      </div>
    </div>

    <!-- Stat 3 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#10B981; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-journal-bookmark-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Edukasi & CME</div>
        <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $eduCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Training & Modul</div>
      </div>
    </div>

    <!-- Stat 4 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#F5F3FF; color:#7E22CE; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-globe-americas"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Riset & Kolaborasi</div>
        <div style="font-size:22px; font-weight:800; color:#7E22CE; line-height:1.2;"><?= $researchCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Hibah & Konsorsium</div>
      </div>
    </div>
  </div>

  <!-- 2. Search & Filter Bar Card -->
  <div class="admin-card" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:240px; max-width:380px;">
      <div style="position:relative; width:100%;">
        <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
        <input type="text" id="programSearchInput" placeholder="Cari nama program, kategori..." onkeyup="filterProgramsTable()" style="width:100%; padding:9px 12px 9px 36px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
      </div>
    </div>
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <select id="categoryFilterSelect" onchange="filterProgramsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Kategori</option>
        <option value="Education">Education & Training</option>
        <option value="Research">Research & Grants</option>
        <option value="Community">Community Brain Health</option>
        <option value="Collaboration">International Collaboration</option>
        <option value="Clinical">Clinical Innovation</option>
      </select>
      <select id="flagshipFilterSelect" onchange="filterProgramsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Status</option>
        <option value="FLAGSHIP">Hanya Flagship</option>
        <option value="STANDARD">Hanya Standard</option>
      </select>
    </div>
  </div>

  <!-- 3. Responsive Data Table -->
  <div class="admin-card" style="padding:0; overflow:hidden;">
    <div style="overflow-x:auto; width:100%;">
      <table class="admin-table" id="programsDataTable" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="width:45px; text-align:center;">No</th>
            <th>Rincian Program & Inisiatif</th>
            <th style="width:170px;">Kategori</th>
            <th style="width:130px;">Status Unggulan</th>
            <th style="width:150px; text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($programs)): ?>
            <tr>
              <td colspan="5" style="padding:48px 20px; text-align:center; color:#64748B;">
                <i class="bi bi-mortarboard" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
                <div style="font-weight:600; font-size:14px; margin-bottom:4px;">Belum ada program terdaftar di pangkalan data.</div>
                <div style="font-size:12px; margin-bottom:14px;">Mulai dengan menambahkan program inisiatif pertama.</div>
                <a href="<?= BASE_URL ?>admin/programs?action=new" class="admin-btn admin-btn-primary admin-btn-sm">
                  <i class="bi bi-plus-lg"></i> Tambah Program Pertama
                </a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($programs as $idx => $p): 
              $thumbImg = !empty($p['image']) ? (str_starts_with($p['image'], 'http') ? $p['image'] : BASE_URL . ltrim($p['image'], '/')) : (BASE_URL . 'assets/images/program_fellowship.jpg');
              $catName = $p['category'] ?? 'Education';
              $isFlagship = !empty($p['is_flagship']);

              $catBadgeBg = '#EFF6FF';
              $catBadgeColor = '#1D4ED8';
              if (stripos($catName, 'Research') !== false) { $catBadgeBg = '#F3E8FF'; $catBadgeColor = '#7E22CE'; }
              elseif (stripos($catName, 'Community') !== false) { $catBadgeBg = '#ECFDF5'; $catBadgeColor = '#047857'; }
              elseif (stripos($catName, 'Collab') !== false) { $catBadgeBg = '#EEF2FF'; $catBadgeColor = '#4338CA'; }
              elseif (stripos($catName, 'Clinical') !== false) { $catBadgeBg = '#FFF7ED'; $catBadgeColor = '#C2410C'; }
            ?>
              <tr class="program-row" data-category="<?= e($catName) ?>" data-flagship="<?= $isFlagship ? 'FLAGSHIP' : 'STANDARD' ?>">
                <td style="text-align:center; font-weight:700; color:#64748B; font-size:12px;">
                  <?= $idx + 1 ?>
                </td>
                
                <td>
                  <div style="display:flex; align-items:center; gap:12px;">
                    <div style="width:54px; height:38px; border-radius:6px; border:1px solid #E2E8F0; overflow:hidden; flex-shrink:0; background:#F8FAFC;">
                      <img src="<?= e($thumbImg) ?>" alt="Thumb" style="width:100%; height:100%; object-fit:cover;" onerror="this.onerror=null; this.src='<?= BASE_URL ?>assets/images/program_fellowship.jpg';">
                    </div>
                    <div>
                      <div style="font-weight:700; color:#0B3A82; font-size:13.5px; line-height:1.3;">
                        <?= e($p['title_en']) ?>
                      </div>
                      <div style="color:#64748B; font-size:11.5px; margin-top:2px;">
                        <?= e($p['title_id'] ?: ($p['subtitle_id'] ?? '')) ?>
                      </div>
                      <?php if (!empty($p['subtitle_en'])): ?>
                        <div style="color:#94A3B8; font-size:11px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:380px; margin-top:1px;">
                          <?= e($p['subtitle_en']) ?>
                        </div>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>

                <td>
                  <span class="badge" style="background:<?= $catBadgeBg ?>; color:<?= $catBadgeColor ?>; font-size:11px; padding:4px 8px;">
                    <?= e($catName) ?>
                  </span>
                </td>

                <td>
                  <?php if ($isFlagship): ?>
                    <span class="badge" style="background:#FEF3C7; color:#B45309; border:1px solid #FDE68A; font-size:11px; padding:4px 8px;">
                      ★ Flagship
                    </span>
                  <?php else: ?>
                    <span class="badge" style="background:#F1F5F9; color:#64748B; font-size:11px; padding:4px 8px;">
                      Standard
                    </span>
                  <?php endif; ?>
                </td>

                <td style="text-align:center;">
                  <div style="display:inline-flex; align-items:center; gap:6px;">
                    <a href="<?= BASE_URL ?>admin/programs?edit=<?= $p['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit Program">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    
                    <form action="<?= BASE_URL ?>admin/programs" method=POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program: <?= htmlspecialchars(addslashes($p['title_en']), ENT_QUOTES) ?>?');" style="display:inline-block; margin:0;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $p['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" title="Hapus Program">
                        <i class="bi bi-trash3"></i> Hapus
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
        Menampilkan <strong id="visibleProgramCount" style="color:#1E293B;"><?= count($programs) ?></strong> dari <strong style="color:#1E293B;"><?= count($programs) ?></strong> program
      </div>
      <div>
        <span>Sinkron otomatis ke <a href="<?= BASE_URL ?>programs" target="_blank" style="text-decoration:none; font-weight:700; color:#0B57D0;">Front-End Programs &rarr;</a></span>
      </div>
    </div>
  </div>

  <script>
  function filterProgramsTable() {
    var searchVal = (document.getElementById('programSearchInput')?.value || '').toLowerCase();
    var catVal = (document.getElementById('categoryFilterSelect')?.value || '').toLowerCase();
    var flagshipVal = (document.getElementById('flagshipFilterSelect')?.value || '');

    var rows = document.querySelectorAll('.program-row');
    var visibleCount = 0;

    rows.forEach(function(row) {
      var text = row.innerText.toLowerCase();
      var rowCat = (row.getAttribute('data-category') || '').toLowerCase();
      var rowFlag = row.getAttribute('data-flagship') || '';

      var matchSearch = !searchVal || text.indexOf(searchVal) !== -1;
      var matchCat = !catVal || rowCat.indexOf(catVal) !== -1;
      var matchFlag = !flagshipVal || rowFlag === flagshipVal;

      if (matchSearch && matchCat && matchFlag) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    var countEl = document.getElementById('visibleProgramCount');
    if (countEl) {
      countEl.innerText = visibleCount;
    }
  }
  </script>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
