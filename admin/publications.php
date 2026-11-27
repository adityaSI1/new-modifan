<?php
$pageTitle = "Master Publikasi & Jurnal Ilmiah";
require_once __DIR__ . '/admin_header.php';

use App\Models\Publication;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handlePublicationAction();
}

$publications = Publication::all('is_featured DESC, publish_date DESC, id DESC');
$action = $_GET['action'] ?? 'list';
$editId = (int)($_GET['edit'] ?? 0);
$editPub = $editId ? Publication::find($editId) : null;

// Summary counts
$totalPubs = count($publications);
$featuredCount = 0;
$totalViews = 0;
$journalsList = [];

foreach ($publications as $p) {
    if (!empty($p['is_featured'])) $featuredCount++;
    $totalViews += (int)($p['views_count'] ?? 0);
    $jName = trim($p['journal_name'] ?? '');
    if ($jName && !in_array($jName, $journalsList)) {
        $journalsList[] = $jName;
    }
}
?>

<style>
/* Responsive helper styles for Publications Master */
.pub-form-grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}

.pub-form-grid-3 {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}

.pub-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

@media (max-width: 992px) {
  .pub-stat-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .pub-form-grid-2,
  .pub-form-grid-3 {
    grid-template-columns: 1fr !important;
  }
  .pub-stat-grid {
    grid-template-columns: 1fr;
  }
  .pub-filter-bar {
    flex-direction: column;
    align-items: stretch !important;
  }
  .pub-filter-actions {
    width: 100%;
    flex-wrap: wrap;
  }
  .pub-filter-actions select {
    flex: 1 1 100%;
  }
}

/* Details Modal */
.pub-modal-backdrop {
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

.pub-modal-backdrop.show {
  display: flex;
  opacity: 1;
}

.pub-modal-card {
  background: #FFFFFF;
  border-radius: 16px;
  width: 100%;
  max-width: 780px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  box-shadow: 0 20px 45px rgba(11, 58, 130, 0.25);
  overflow: hidden;
  animation: pubModalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes pubModalSlideUp {
  from {
    transform: translateY(20px) scale(0.98);
    opacity: 0;
  }
  to {
    transform: translateY(0) scale(1);
    opacity: 1;
  }
}

.pub-modal-header {
  padding: 18px 24px;
  background: #F8FAFC;
  border-bottom: 1px solid #E2E8F0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.pub-modal-body {
  padding: 24px;
  overflow-y: auto;
  font-size: 13.5px;
  color: #334155;
  line-height: 1.6;
}

.pub-modal-footer {
  padding: 16px 24px;
  background: #F8FAFC;
  border-top: 1px solid #E2E8F0;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.pub-info-box {
  background: #F8FAFC;
  border: 1px solid #E2E8F0;
  border-radius: 10px;
  padding: 14px 16px;
  margin-bottom: 16px;
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-journal-text text-primary"></i> Master Publikasi & Jurnal Neurosains
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Kelola naskah ilmiah, riset peer-reviewed, jurnal berkala, dan abstrak yang tampil pada halaman Science & Education.
    </p>
  </div>
  
  <div>
    <?php if ($action === 'new' || $editPub): ?>
      <a href="<?= BASE_URL ?>admin/publications" class=admin-btn admin-btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Publikasi
      </a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/publications?action=new" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Publikasi Baru
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($action === 'new' || $editPub): ?>
  <!-- =========================================================================
       FORM CREATE / EDIT PUBLICATION (Clean, Modern, Fully Responsive)
       ========================================================================= -->
  <div class="admin-card" style="padding:28px; max-width:960px; margin:0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:22px; flex-wrap:wrap; gap:10px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi <?= $editPub ? 'bi-pencil-square' : 'bi-journal-plus' ?>"></i>
        </div>
        <div>
          <h2 style="font-size:17px; font-weight:800; color:#0B3A82; margin:0;">
            <?= $editPub ? 'Edit Publikasi: ' . e($editPub['title_en']) : 'Tambah Publikasi Ilmiah Baru' ?>
          </h2>
          <span style="font-size:12px; color:#64748B;">Lengkapi metadata naskah ilmiah, sitasi jurnal, abstrak dwi-bahasa, dan link PDF.</span>
        </div>
      </div>
      <span class="badge" style="background:<?= !empty($editPub['is_featured']) ? '#FEF3C7; color:#B45309; border:1px solid #FDE68A' : '#F1F5F9; color:#64748B' ?>; font-size:11px;">
        <?= !empty($editPub['is_featured']) ? '★ FEATURED SPOTLIGHT' : 'REGULER' ?>
      </span>
    </div>

    <form action="<?= BASE_URL ?>admin/publications" method=POST" id="pubForm">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editPub ? 'update' : 'create' ?>">
      <?php if ($editPub): ?>
        <input type="hidden" name="id" value="<?= $editPub['id'] ?>">
      <?php endif; ?>

      <!-- Row 1: Titles EN & ID -->
      <div class="pub-form-grid-2">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Naskah (English) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_en" required value="<?= e($editPub['title_en'] ?? '') ?>" placeholder="e.g. Neural Plasticity and Cognitive Recovery After Stroke..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Naskah (Bahasa Indonesia) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_id" required value="<?= e($editPub['title_id'] ?? '') ?>" placeholder="e.g. Plastisitas Neural dan Pemulihan Kognitif Pasca-Stroke..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 2: Journal Name & Volume / Issue -->
      <div class="pub-form-grid-2">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Nama Jurnal / Penerbit Ilmiah <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="journal_name" required value="<?= e($editPub['journal_name'] ?? 'Journal of Neuroscience in Indonesia') ?>" placeholder="e.g. Journal of Neuroscience in Indonesia" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Volume & Nomor Edisi Terbitan
          </label>
          <input type="text" name="volume_issue" value="<?= e($editPub['volume_issue'] ?? 'Vol. 5, No. 1, 2025') ?>" placeholder="e.g. Vol. 5, No. 1, January 2025" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 3: Authors & Publish Date -->
      <div class="pub-form-grid-2" style="grid-template-columns: 1.3fr 0.7fr;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Penulis (Authors List) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="authors" required value="<?= e($editPub['authors'] ?? '') ?>" placeholder="e.g. S. Pratama, L. Wijaya, R. Handayani et al." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Tanggal Publikasi <span style="color:#EF4444;">*</span>
          </label>
          <input type="date" name="publish_date" required value="<?= e($editPub['publish_date'] ?? date('Y-m-d')) ?>" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 4: Abstracts EN & ID -->
      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
          Abstrak Riset (English)
        </label>
        <textarea name="abstract_en" rows="4" placeholder="Abstract text in English describing research background, methodology, results, and clinical significance..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; line-height:1.6; box-sizing:border-box;"><?= e($editPub['abstract_en'] ?? '') ?></textarea>
      </div>

      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
          Abstrak Riset (Bahasa Indonesia)
        </label>
        <textarea name="abstract_id" rows="4" placeholder="Teks abstrak dalam Bahasa Indonesia..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; line-height:1.6; box-sizing:border-box;"><?= e($editPub['abstract_id'] ?? '') ?></textarea>
      </div>

      <!-- Row 5: Views Count & PDF File Link -->
      <div class="pub-form-grid-2">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Jumlah Pembaca (Views Count)
          </label>
          <input type="number" name="views_count" value="<?= e($editPub['views_count'] ?? '120') ?>" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Link / Path File PDF Full Text
          </label>
          <input type="text" name="pdf_file" value="<?= e($editPub['pdf_file'] ?? '') ?>" placeholder="e.g. assets/docs/neural-plasticity-2025.pdf atau https://..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 6: Featured Checkbox -->
      <div style="margin-bottom:24px; background:#F8FAFC; border:1px solid #E2E8F0; padding:14px 18px; border-radius:10px;">
        <label style="font-size:13px; font-weight:700; color:#0B3A82; display:flex; align-items:center; gap:10px; cursor:pointer; margin:0;">
          <input type="checkbox" name="is_featured" value="1" <?= !empty($editPub['is_featured']) ? 'checked' : '' ?> style="width:18px; height:18px; accent-color:#0B57D0; cursor:pointer;">
          <span>
            Jadikan Publikasi Pilihan Utama (Featured Spotlight Article di Science & Education)
            <small style="display:block; font-weight:400; color:#64748B; margin-top:2px;">Naskah ini akan disorot pada kartu banner utama halaman Science & Education.</small>
          </span>
        </label>
      </div>

      <!-- Submit & Cancel Buttons -->
      <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <button type="submit" class="admin-btn admin-btn-primary">
          <i class="bi <?= $editPub ? 'bi-check-lg' : 'bi-plus-lg' ?>"></i>
          <?= $editPub ? 'Simpan Perubahan' : 'Terbitkan Publikasi' ?>
        </button>
        <a href="<?= BASE_URL ?>admin/publications" class=admin-btn admin-btn-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- =========================================================================
       PUBLICATION DASHBOARD LIST (Metrics, Live Filter, Responsive Table)
       ========================================================================= -->

  <!-- 1. Metrics & Stat Cards -->
  <div class="pub-stat-grid">
    <!-- Stat 1: Total Publications -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
      <div style="width:44px; height:44px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-journal-bookmark-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Publikasi</div>
        <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $totalPubs ?></div>
        <div style="font-size:11px; color:#94A3B8;">Naskah ilmiah terdaftar</div>
      </div>
    </div>

    <!-- Stat 2: Featured Articles -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
      <div style="width:44px; height:44px; border-radius:10px; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-star-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Featured Spotlight</div>
        <div style="font-size:22px; font-weight:800; color:#D97706; line-height:1.2;"><?= $featuredCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Sorotan utama Science</div>
      </div>
    </div>

    <!-- Stat 3: Total Views / Readers -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
      <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-eye-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Pembaca</div>
        <div style="font-size:22px; font-weight:800; color:#059669; line-height:1.2;"><?= number_format($totalViews) ?></div>
        <div style="font-size:11px; color:#94A3B8;">Views / Akses pembaca</div>
      </div>
    </div>

    <!-- Stat 4: Registered Journals -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
      <div style="width:44px; height:44px; border-radius:10px; background:#F3E8FF; color:#7E22CE; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-book-half"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Jurnal & Penerbit</div>
        <div style="font-size:22px; font-weight:800; color:#7E22CE; line-height:1.2;"><?= max(1, count($journalsList)) ?></div>
        <div style="font-size:11px; color:#94A3B8;">Seri terbitan aktif</div>
      </div>
    </div>
  </div>

  <!-- 2. Search & Filter Bar Card -->
  <div class="admin-card pub-filter-bar" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:240px; max-width:400px;">
      <div style="position:relative; width:100%;">
        <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
        <input type="text" id="pubSearchInput" placeholder="Cari judul, penulis, jurnal, abstrak..." onkeyup="filterPubsTable()" style="width:100%; padding:9px 12px 9px 36px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
      </div>
    </div>
    
    <div class="pub-filter-actions" style="display:flex; align-items:center; gap:10px;">
      <select id="pubFeaturedSelect" onchange="filterPubsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Status</option>
        <option value="featured">Featured Only</option>
        <option value="regular">Reguler Only</option>
      </select>

      <select id="pubJournalSelect" onchange="filterPubsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none; max-width:240px;">
        <option value="">Semua Jurnal</option>
        <?php foreach ($journalsList as $jn): ?>
          <option value="<?= e(strtolower($jn)) ?>"><?= e($jn) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <!-- 3. Responsive Data Table -->
  <div class="admin-card" style="padding:0; overflow:hidden;">
    <div style="overflow-x:auto; width:100%;">
      <table class="admin-table" id="pubsDataTable" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="width:130px;">Tanggal Terbit</th>
            <th>Judul Naskah Ilmiah & Penulis</th>
            <th style="width:220px;">Jurnal & Edisi</th>
            <th style="width:140px;">Status & Views</th>
            <th style="width:200px; text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($publications)): ?>
            <tr>
              <td colspan="5" style="padding:48px 20px; text-align:center; color:#64748B;">
                <i class="bi bi-journal-x" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
                <div style="font-weight:600; font-size:14px; margin-bottom:4px;">Belum ada naskah publikasi terdaftar.</div>
                <div style="font-size:12px; margin-bottom:14px;">Mulai dengan menerbitkan riset atau jurnal ilmiah pertama.</div>
                <a href="<?= BASE_URL ?>admin/publications?action=new" class="admin-btn admin-btn-primary admin-btn-sm">
                  <i class="bi bi-plus-lg"></i> Tambah Publikasi Pertama
                </a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($publications as $pub): 
              $pubTime = !empty($pub['publish_date']) ? strtotime($pub['publish_date']) : time();
              $isFeatured = !empty($pub['is_featured']);
              $pdfFile = trim($pub['pdf_file'] ?? '');

              // JSON payload for quick details modal
              $pubJson = htmlspecialchars(json_encode([
                  'id' => $pub['id'],
                  'title_en' => $pub['title_en'] ?? '',
                  'title_id' => $pub['title_id'] ?? '',
                  'journal_name' => $pub['journal_name'] ?? '',
                  'volume_issue' => $pub['volume_issue'] ?? '',
                  'authors' => $pub['authors'] ?? '',
                  'publish_date' => date('d F Y', $pubTime),
                  'abstract_en' => $pub['abstract_en'] ?? '',
                  'abstract_id' => $pub['abstract_id'] ?? '',
                  'views_count' => number_format((int)($pub['views_count'] ?? 0)),
                  'pdf_file' => $pdfFile,
                  'is_featured' => $isFeatured ? 1 : 0
              ]), ENT_QUOTES, 'UTF-8');
            ?>
              <tr class="pub-row" 
                  data-featured="<?= $isFeatured ? 'featured' : 'regular' ?>"
                  data-journal="<?= e(strtolower($pub['journal_name'] ?? '')) ?>">
                
                <!-- Date -->
                <td>
                  <div style="font-weight:700; color:#0B3A82; font-size:13px; line-height:1.2;">
                    <?= date('d M Y', $pubTime) ?>
                  </div>
                  <div style="color:#64748B; font-size:11px; margin-top:3px;">
                    <i class="bi bi-calendar3 me-1"></i><?= date('Y', $pubTime) ?>
                  </div>
                </td>

                <!-- Title & Authors -->
                <td>
                  <div style="font-weight:700; color:#0B3A82; font-size:13.5px; line-height:1.35;">
                    <a href="javascript:void(0)" onclick='openPubModal(<?= $pubJson ?>)' style="color:#0B3A82; text-decoration:none;" onmouseover="this.style.color='#0B57D0'" onmouseout="this.style.color='#0B3A82'">
                      <?= e($pub['title_en']) ?>
                    </a>
                    <?php if ($isFeatured): ?>
                      <span class="badge" style="background:#FEF3C7; color:#B45309; border:1px solid #FDE68A; font-size:9.5px; padding:2px 6px; margin-left:6px; vertical-align:middle;">
                        ★ FEATURED
                      </span>
                    <?php endif; ?>
                  </div>

                  <?php if (!empty($pub['title_id'])): ?>
                    <div style="color:#64748B; font-size:12px; margin-top:3px;">
                      <?= e($pub['title_id']) ?>
                    </div>
                  <?php endif; ?>

                  <div style="color:#475569; font-size:11.5px; margin-top:5px; display:flex; align-items:center; gap:5px; flex-wrap:wrap;">
                    <i class="bi bi-people-fill text-primary"></i>
                    <span style="font-weight:600;"><?= e($pub['authors']) ?></span>
                  </div>
                </td>

                <!-- Journal & Volume -->
                <td>
                  <div style="font-weight:700; color:#1E293B; font-size:12.5px;">
                    <i class="bi bi-book me-1 text-primary"></i><?= e($pub['journal_name']) ?>
                  </div>
                  <div style="color:#64748B; font-size:11.5px; margin-top:2px;">
                    <?= e($pub['volume_issue']) ?>
                  </div>
                  <?php if (!empty($pdfFile)): ?>
                    <div style="margin-top:4px;">
                      <a href="<?= (strpos($pdfFile, 'http') === 0) ? e($pdfFile) : BASE_URL . e($pdfFile) ?>" target="_blank" style="display:inline-flex; align-items:center; gap:4px; font-size:11px; font-weight:700; color:#DC2626; text-decoration:none; background:#FEE2E2; padding:2px 6px; border-radius:4px;">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF Document
                      </a>
                    </div>
                  <?php endif; ?>
                </td>

                <!-- Status & Views -->
                <td>
                  <div style="display:flex; flex-direction:column; gap:4px; align-items:flex-start;">
                    <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-weight:700; font-size:11px; padding:3px 8px;">
                      <i class="bi bi-eye me-1"></i><?= number_format((int)($pub['views_count'] ?? 0)) ?> Views
                    </span>
                    <span class="badge" style="background:<?= $isFeatured ? '#FEF3C7; color:#B45309;' : '#F1F5F9; color:#64748B;' ?> font-size:10px; padding:2px 6px;">
                      <?= $isFeatured ? 'Spotlight Utama' : 'Arsip Reguler' ?>
                    </span>
                  </div>
                </td>

                <!-- Actions: Detail, Edit, Hapus -->
                <td style="text-align:center;">
                  <div style="display:inline-flex; align-items:center; gap:6px; flex-wrap:wrap; justify-content:center;">
                    <!-- Detail Button -->
                    <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick='openPubModal(<?= $pubJson ?>)' title="Lihat Rincian Publikasi">
                      <i class="bi bi-eye"></i> Detail
                    </button>

                    <!-- Edit Button -->
                    <a href="<?= BASE_URL ?>admin/publications?edit=<?= $pub['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit Publikasi">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    
                    <!-- Delete Form Button -->
                    <form action="<?= BASE_URL ?>admin/publications" method=POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus naskah publikasi: <?= htmlspecialchars(addslashes($pub['title_en']), ENT_QUOTES) ?>?');" style="display:inline-block; margin:0;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $pub['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" title="Hapus Publikasi">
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
        Menampilkan <strong id="visiblePubCount" style="color:#1E293B;"><?= count($publications) ?></strong> dari <strong style="color:#1E293B;"><?= count($publications) ?></strong> publikasi
      </div>
      <div>
        <span>Tampil di portal publik: <a href="<?= BASE_URL ?>science-education" target="_blank" style="text-decoration:none; font-weight:700; color:#0B57D0;">Science & Education Portal &rarr;</a></span>
      </div>
    </div>
  </div>

  <!-- =========================================================================
       PUBLICATION DETAILS MODAL (Interactive, Modern, Responsive)
       ========================================================================= -->
  <div class="pub-modal-backdrop" id="pubDetailModal" onclick="handleModalBackdropClick(event)">
    <div class="pub-modal-card" id="pubModalCard">
      <!-- Modal Header -->
      <div class="pub-modal-header">
        <div style="display:flex; align-items:center; gap:10px;">
          <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
            <i class="bi bi-journal-text"></i>
          </div>
          <div>
            <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
              Detail Naskah Publikasi Ilmiah
            </h3>
            <span id="modalPubBadge" class="badge" style="background:#FEF3C7; color:#B45309; font-size:10px; margin-top:2px;">
              FEATURED
            </span>
          </div>
        </div>
        <button type="button" onclick="closePubModal()" style="background:none; border:none; font-size:22px; color:#64748B; cursor:pointer; padding:4px 8px; border-radius:6px; line-height:1;" title="Tutup Modal">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="pub-modal-body">
        <!-- Title EN -->
        <div style="margin-bottom:14px;">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:4px;">Judul Naskah (English)</div>
          <div id="modalTitleEn" style="font-size:16px; font-weight:800; color:#0B3A82; line-height:1.35;"></div>
        </div>

        <!-- Title ID -->
        <div style="margin-bottom:18px;">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:4px;">Judul Naskah (Bahasa Indonesia)</div>
          <div id="modalTitleId" style="font-size:14px; font-weight:600; color:#475569; line-height:1.4;"></div>
        </div>

        <!-- Meta Grid -->
        <div class="pub-info-box">
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:14px;">
            <div>
              <div style="font-size:11px; font-weight:700; color:#64748B;">Penulis / Authors</div>
              <div id="modalAuthors" style="font-weight:700; color:#1E293B; margin-top:2px;"></div>
            </div>
            <div>
              <div style="font-size:11px; font-weight:700; color:#64748B;">Jurnal & Edisi</div>
              <div id="modalJournal" style="font-weight:700; color:#0B57D0; margin-top:2px;"></div>
              <div id="modalVolume" style="font-size:12px; color:#64748B;"></div>
            </div>
            <div>
              <div style="font-size:11px; font-weight:700; color:#64748B;">Tanggal Publikasi</div>
              <div id="modalDate" style="font-weight:700; color:#1E293B; margin-top:2px;"></div>
            </div>
            <div>
              <div style="font-size:11px; font-weight:700; color:#64748B;">Total Pembaca / Views</div>
              <div id="modalViews" style="font-weight:700; color:#059669; margin-top:2px;"></div>
            </div>
          </div>
        </div>

        <!-- PDF Document Section -->
        <div id="modalPdfSection" style="margin-bottom:18px; display:none;">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:6px;">Dokumen Lengkap (Full Text)</div>
          <a id="modalPdfLink" href="#" target="_blank" style="display:inline-flex; align-items:center; gap:8px; padding:8px 14px; background:#FEE2E2; color:#B91C1C; font-weight:700; font-size:12.5px; border-radius:8px; text-decoration:none;">
            <i class="bi bi-file-earmark-pdf-fill" style="font-size:16px;"></i>
            <span>Unduh / Buka Dokumen PDF Naskah</span>
            <i class="bi bi-box-arrow-up-right" style="font-size:11px;"></i>
          </a>
        </div>

        <!-- Abstract EN -->
        <div style="margin-bottom:18px;">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:6px; display:flex; justify-content:space-between; align-items:center;">
            <span>Abstrak Riset (English)</span>
            <button type="button" onclick="copyAbstract('modalAbstractEn')" style="background:none; border:none; font-size:11px; color:#0B57D0; cursor:pointer; font-weight:700;">
              <i class="bi bi-copy me-1"></i>Salin Teks
            </button>
          </div>
          <div id="modalAbstractEn" style="background:#F8FAFC; border-left:4px solid #0B57D0; padding:12px 16px; border-radius:0 8px 8px 0; font-size:13px; color:#334155; line-height:1.65; white-space:pre-line;">
          </div>
        </div>

        <!-- Abstract ID -->
        <div id="modalAbstractIdWrap" style="margin-bottom:10px;">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:6px; display:flex; justify-content:space-between; align-items:center;">
            <span>Abstrak Riset (Bahasa Indonesia)</span>
            <button type="button" onclick="copyAbstract('modalAbstractId')" style="background:none; border:none; font-size:11px; color:#0B57D0; cursor:pointer; font-weight:700;">
              <i class="bi bi-copy me-1"></i>Salin Teks
            </button>
          </div>
          <div id="modalAbstractId" style="background:#F8FAFC; border-left:4px solid #10B981; padding:12px 16px; border-radius:0 8px 8px 0; font-size:13px; color:#334155; line-height:1.65; white-space:pre-line;">
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="pub-modal-footer">
        <a id="modalEditBtn" href="#" class="admin-btn admin-btn-primary admin-btn-sm">
          <i class="bi bi-pencil-square"></i> Edit Naskah Ini
        </a>
        <a href="<?= BASE_URL ?>science-education" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm">
          <i class="bi bi-box-arrow-up-right"></i> Buka Portal Science
        </a>
        <button type="button" onclick="closePubModal()" class="admin-btn admin-btn-secondary admin-btn-sm">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <!-- Scripts for Filter, Search & Details Modal -->
  <script>
  function filterPubsTable() {
    var searchVal = (document.getElementById('pubSearchInput')?.value || '').toLowerCase();
    var featVal = (document.getElementById('pubFeaturedSelect')?.value || '').toLowerCase();
    var journalVal = (document.getElementById('pubJournalSelect')?.value || '').toLowerCase();

    var rows = document.querySelectorAll('.pub-row');
    var visibleCount = 0;

    rows.forEach(function(row) {
      var text = row.innerText.toLowerCase();
      var rowFeat = (row.getAttribute('data-featured') || '').toLowerCase();
      var rowJournal = (row.getAttribute('data-journal') || '').toLowerCase();

      var matchSearch = !searchVal || text.indexOf(searchVal) !== -1;
      var matchFeat = !featVal || rowFeat === featVal;
      var matchJournal = !journalVal || rowJournal.indexOf(journalVal) !== -1;

      if (matchSearch && matchFeat && matchJournal) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    var countEl = document.getElementById('visiblePubCount');
    if (countEl) {
      countEl.innerText = visibleCount;
    }
  }

  function openPubModal(data) {
    if (!data) return;

    // Fill Titles
    document.getElementById('modalTitleEn').innerText = data.title_en || '-';
    document.getElementById('modalTitleId').innerText = data.title_id || '-';

    // Badge
    var badgeEl = document.getElementById('modalPubBadge');
    if (data.is_featured == 1) {
      badgeEl.style.display = 'inline-block';
      badgeEl.style.background = '#FEF3C7';
      badgeEl.style.color = '#B45309';
      badgeEl.innerText = '★ FEATURED SPOTLIGHT';
    } else {
      badgeEl.style.display = 'inline-block';
      badgeEl.style.background = '#F1F5F9';
      badgeEl.style.color = '#64748B';
      badgeEl.innerText = 'REGULER ARCHIVE';
    }

    // Fill Meta
    document.getElementById('modalAuthors').innerText = data.authors || '-';
    document.getElementById('modalJournal').innerText = data.journal_name || '-';
    document.getElementById('modalVolume').innerText = data.volume_issue || '';
    document.getElementById('modalDate').innerText = data.publish_date || '-';
    document.getElementById('modalViews').innerText = (data.views_count || '0') + ' Views';

    // PDF Link
    var pdfSec = document.getElementById('modalPdfSection');
    var pdfLink = document.getElementById('modalPdfLink');
    if (data.pdf_file && data.pdf_file.trim() !== '') {
      pdfSec.style.display = 'block';
      var fullPdfUrl = (data.pdf_file.indexOf('http') === 0) ? data.pdf_file : '<?= BASE_URL ?>' + data.pdf_file;
      pdfLink.href = fullPdfUrl;
    } else {
      pdfSec.style.display = 'none';
    }

    // Abstracts
    document.getElementById('modalAbstractEn').innerText = data.abstract_en || 'Tidak ada teks abstrak bahasa Inggris yang dicantumkan.';
    
    var absIdWrap = document.getElementById('modalAbstractIdWrap');
    if (data.abstract_id && data.abstract_id.trim() !== '') {
      absIdWrap.style.display = 'block';
      document.getElementById('modalAbstractId').innerText = data.abstract_id;
    } else {
      absIdWrap.style.display = 'none';
    }

    // Edit link
    document.getElementById('modalEditBtn').href = '<?= BASE_URL ?>admin/publications.php?edit=' + data.id;

    // Show modal
    var modal = document.getElementById('pubDetailModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
  }

  function closePubModal() {
    var modal = document.getElementById('pubDetailModal');
    if (modal) {
      modal.classList.remove('show');
      document.body.style.overflow = '';
    }
  }

  function handleModalBackdropClick(event) {
    if (event.target && event.target.id === 'pubDetailModal') {
      closePubModal();
    }
  }

  function copyAbstract(elementId) {
    var el = document.getElementById(elementId);
    if (!el) return;
    var text = el.innerText;
    navigator.clipboard.writeText(text).then(function() {
      alert('Teks abstrak berhasil disalin ke clipboard!');
    }).catch(function() {
      // Fallback
      var ta = document.createElement('textarea');
      ta.value = text;
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      document.body.removeChild(ta);
      alert('Teks abstrak berhasil disalin!');
    });
  }

  // Keyboard escape listener to close modal
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closePubModal();
    }
  });
  </script>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
