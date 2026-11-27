<?php
$pageTitle = "Master Sertifikat Ilmiah & SKP";
require_once __DIR__ . '/admin_header.php';

use App\Models\Certificate;
use App\Models\User;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleCertificateAction();
}

$certificates = Certificate::allWithDetails();
$users = User::all('name ASC');

$action = $_GET['action'] ?? 'list';
$editId = (int)($_GET['edit'] ?? 0);
$editCert = $editId ? Certificate::find($editId) : null;
if ($editCert) {
    $action = 'edit';
}

// Statistics Calculation
$totalCerts = count($certificates);
$validCerts = 0;
$revokedCerts = 0;
$totalCmePoints = 0;

foreach ($certificates as $c) {
    if (($c['status'] ?? 'Valid') === 'Valid') {
        $validCerts++;
    } else {
        $revokedCerts++;
    }
    $totalCmePoints += (int)($c['cme_points'] ?? 0);
}
?>

<style>
.cert-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}
.cert-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(15, 23, 42, 0.75);
  backdrop-filter: blur(6px);
  z-index: 1060;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  box-sizing: border-box;
}
.cert-modal-card {
  background: #ffffff;
  border-radius: 16px;
  width: 100%;
  max-width: 800px;
  max-height: 92vh;
  overflow-y: auto;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
  animation: certSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes certSlideUp {
  from { transform: translateY(24px) scale(0.97); opacity: 0; }
  to { transform: translateY(0) scale(1); opacity: 1; }
}

/* Certificate Visual Preview Document Box */
.cert-doc-preview {
  background: linear-gradient(135deg, #FAFBFD 0%, #FFFFFF 100%);
  border: 3px solid #D4AF37;
  border-radius: 14px;
  padding: 28px;
  position: relative;
  box-shadow: inset 0 0 0 5px #FDF8EC, 0 8px 24px rgba(11, 58, 130, 0.08);
  margin-bottom: 20px;
}
.cert-doc-preview::before {
  content: "";
  position: absolute;
  top: 8px;
  left: 8px;
  right: 8px;
  bottom: 8px;
  border: 1px dashed #D4AF37;
  pointer-events: none;
  border-radius: 10px;
}

/* Print Specific Rules */
@media print {
  body * {
    visibility: hidden !important;
  }
  #certDetailModal, #certDetailModal * {
    visibility: visible !important;
  }
  #certDetailModal {
    position: fixed !important;
    left: 0 !important;
    top: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: #fff !important;
    padding: 0 !important;
    margin: 0 !important;
    display: block !important;
    z-index: 999999 !important;
  }
  .cert-modal-card {
    max-width: 100% !important;
    max-height: none !important;
    box-shadow: none !important;
    border: none !important;
    padding: 0 !important;
  }
  .cert-no-print {
    display: none !important;
  }
  .cert-doc-preview {
    border: 3px solid #000 !important;
    box-shadow: none !important;
    page-break-inside: avoid;
    margin: 20px !important;
  }
}

@media (max-width: 992px) {
  .cert-stat-grid { grid-template-columns: repeat(2, 1fr); }
  .cert-form-grid { grid-template-columns: 1fr !important; }
}
@media (max-width: 640px) {
  .cert-stat-grid { grid-template-columns: 1fr; }
  .cert-toolbar-actions { width: 100%; flex-direction: column; align-items: stretch !important; }
}
</style>

<!-- Page Header -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--text-main); margin-bottom:4px; letter-spacing:-0.02em; display:flex; align-items:center; gap:10px;">
      <span style="width:36px; height:36px; border-radius:10px; background:#EFF6FF; color:#0B57D0; display:inline-flex; align-items:center; justify-content:center; font-size:18px;">
        <i class="bi bi-patch-check-fill"></i>
      </span>
      Master Sertifikat Ilmiah & SKP
    </h1>
    <p style="font-size:13px; color:var(--text-muted); margin:0;">
      Penerbitan, pemantauan akreditasi SKP CME IDI, dan verifikasi otentikasi QR Code resmi Indonesia Neuroscience Institute.
    </p>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <?php if ($action === 'new' || $action === 'edit'): ?>
      <a href="<?= BASE_URL ?>admin/certificates" class=admin-btn admin-btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Sertifikat
      </a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/certificates?action=new" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-circle-fill"></i> + Terbitkan Sertifikat Baru
      </a>
      <a href="<?= BASE_URL ?>verify" target="_blank" class="admin-btn admin-btn-secondary" title="Buka Portal Verifikasi Publik">
        <i class="bi bi-qr-code-scan"></i> Portal Verifikasi &nearr;
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- Stat Cards -->
<div class="cert-stat-grid">
  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:48px; height:48px; border-radius:12px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:22px;">
      <i class="bi bi-award-fill"></i>
    </div>
    <div>
      <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.4px;">Total Sertifikat</div>
      <div style="font-size:22px; font-weight:800; color:var(--text-main); margin-top:2px;"><?= number_format($totalCerts) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:48px; height:48px; border-radius:12px; background:#DCFCE7; color:#15803D; display:flex; align-items:center; justify-content:center; font-size:22px;">
      <i class="bi bi-check-circle-fill"></i>
    </div>
    <div>
      <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.4px;">Status Valid / Aktif</div>
      <div style="font-size:22px; font-weight:800; color:#15803D; margin-top:2px;"><?= number_format($validCerts) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:48px; height:48px; border-radius:12px; background:#FEF3C7; color:#B45309; display:flex; align-items:center; justify-content:center; font-size:22px;">
      <i class="bi bi-lightning-charge-fill"></i>
    </div>
    <div>
      <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.4px;">Total Kredit SKP</div>
      <div style="font-size:22px; font-weight:800; color:#B45309; margin-top:2px;"><?= number_format($totalCmePoints) ?> <span style="font-size:13px; font-weight:700;">SKP</span></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:48px; height:48px; border-radius:12px; background:#FEE2E2; color:#B91C1C; display:flex; align-items:center; justify-content:center; font-size:22px;">
      <i class="bi bi-x-circle-fill"></i>
    </div>
    <div>
      <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.4px;">Dicabut / Revoked</div>
      <div style="font-size:22px; font-weight:800; color:#B91C1C; margin-top:2px;"><?= number_format($revokedCerts) ?></div>
    </div>
  </div>
</div>

<?php if ($action === 'new' || $action === 'edit'): ?>
  <!-- Form Issue / Edit Certificate -->
  <div class="admin-card" style="padding:28px; max-width:840px; margin:0 auto 30px;">
    <div style="border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:22px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div>
        <h3 style="font-size:18px; font-weight:800; color:var(--text-main); margin:0 0 4px 0;">
          <?= ($action === 'edit') ? 'Edit Data Sertifikat: ' . e($editCert['certificate_number'] ?? '') : 'Penerbitan Sertifikat Ilmiah Resmi' ?>
        </h3>
        <p style="font-size:12.5px; color:var(--text-muted); margin:0;">
          Lengkapi identitas penerima, nama simposium/kegiatan ilmiah, kredit SKP, dan tanggal penerbitan resmi.
        </p>
      </div>
      <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px; padding:6px 12px; border-radius:20px;">
        <i class="bi bi-shield-lock-fill"></i> SKP Verifiable
      </span>
    </div>

    <form action="<?= BASE_URL ?>admin/certificates" method=POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= ($action === 'edit') ? 'update' : 'create' ?>">
      <?php if ($action === 'edit'): ?>
        <input type="hidden" name="id" value="<?= $editCert['id'] ?>">
      <?php endif; ?>

      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Pilih Akun Anggota Terdaftar *</label>
        <select name="user_id" id="certUserId" required onchange="autoFillRecipient()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-weight:600; background:#fff;">
          <option value="">-- Cari atau Pilih Anggota --</option>
          <?php foreach ($users as $u): ?>
            <?php
            $selected = ($editCert && $editCert['user_id'] == $u['id']) ? 'selected' : '';
            ?>
            <option value="<?= $u['id'] ?>" data-name="<?= e($u['name']) ?>" data-institution="<?= e($u['institution'] ?? '') ?>" <?= $selected ?>>
              <?= e($u['name']) ?> &mdash; <?= e($u['email']) ?> (ID #<?= $u['id'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <small style="color:var(--text-muted); font-size:11.5px; display:block; margin-top:4px;">Memilih anggota akan otomatis mengisi kolom nama penerima di bawah.</small>
      </div>

      <div class="cert-form-grid" style="display:grid; grid-template-columns: 1.3fr 0.9fr; gap:16px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Nama Lengkap Penerima (pada Sertifikat) *</label>
          <input type="text" name="recipient_name" id="certRecipientName" required value="<?= e($editCert['recipient_name'] ?? '') ?>" placeholder="Contoh: Dr. Sari Wulandari, Sp.N, Ph.D" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Gelar / Peran Peserta</label>
          <input type="text" name="recipient_title" value="<?= e($editCert['recipient_title'] ?? 'Peserta Terdaftar') ?>" placeholder="Contoh: Peserta / Pembicara Utama / Fasilitator" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
      </div>

      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Judul Kegiatan / Sertifikat (English) *</label>
        <input type="text" name="title_en" required value="<?= e($editCert['title_en'] ?? '') ?>" placeholder="e.g. Advanced Clinical Neurotechnology Workshop 2025" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
      </div>

      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Judul Kegiatan / Sertifikat (Bahasa Indonesia) *</label>
        <input type="text" name="title_id" required value="<?= e($editCert['title_id'] ?? '') ?>" placeholder="Contoh: Lokakarya Neuroteknologi Klinis Lanjut 2025" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
      </div>

      <div class="cert-form-grid" style="display:grid; grid-template-columns: 1fr 1fr <?= ($action === 'edit') ? '1fr' : '' ?>; gap:16px; margin-bottom:24px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Tanggal Penerbitan *</label>
          <input type="date" name="issue_date" value="<?= e($editCert['issue_date'] ?? date('Y-m-d')) ?>" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Kredit Poin Akreditasi (SKP IDI / CME)</label>
          <input type="number" name="cme_points" value="<?= e($editCert['cme_points'] ?? 8) ?>" min="0" max="100" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;">
        </div>
        <?php if ($action === 'edit'): ?>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Status Sertifikat</label>
            <select name="status" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; background:#fff;">
              <option value="Valid" <?= (($editCert['status'] ?? '') === 'Valid') ? 'selected' : '' ?>>Valid / Aktif</option>
              <option value="Revoked" <?= (($editCert['status'] ?? '') === 'Revoked') ? 'selected' : '' ?>>Dicabut (Revoked)</option>
            </select>
          </div>
        <?php endif; ?>
      </div>

      <div style="display:flex; gap:12px; padding-top:14px; border-top:1px solid #F1F5F9;">
        <button type="submit" class="admin-btn admin-btn-primary" style="padding:11px 26px;">
          <i class="bi bi-shield-check"></i> <?= ($action === 'edit') ? 'Simpan Perubahan Sertifikat' : 'Terbitkan Sertifikat Resmi &rarr;' ?>
        </button>
        <a href="<?= BASE_URL ?>admin/certificates" class=admin-btn admin-btn-secondary">Batal</a>
      </div>
    </form>
  </div>

  <script>
  function autoFillRecipient() {
    const sel = document.getElementById('certUserId');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.name && !document.getElementById('certRecipientName').value) {
      document.getElementById('certRecipientName').value = opt.dataset.name;
    }
  }
  </script>

<?php else: ?>
  <!-- Search & Filter Toolbar -->
  <div class="admin-card" style="padding:16px 20px; margin-bottom:20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap; flex:1;" class="cert-toolbar-actions">
        <div style="position:relative; width:320px; max-width:100%;">
          <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
          <input type="text" id="certSearchInput" placeholder="Cari no sertifikat, nama, email, judul..." onkeyup="filterCertificates()" style="width:100%; padding:8px 12px 8px 34px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <select id="certStatusFilter" onchange="filterCertificates()" style="padding:8px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; background:#fff;">
          <option value="">Semua Status</option>
          <option value="Valid">Valid / Aktif</option>
          <option value="Revoked">Dicabut (Revoked)</option>
        </select>
      </div>

      <div style="font-size:12.5px; color:var(--text-muted);">
        Menampilkan <strong id="visibleCertCount" style="color:var(--text-main); font-weight:800;"><?= count($certificates) ?></strong> dari <?= count($certificates) ?> sertifikat
      </div>
    </div>
  </div>

  <!-- Certificates Table -->
  <div class="admin-card" style="padding:0; overflow:hidden;">
    <div class="table-responsive">
      <table class="admin-table" id="certTable">
        <thead>
          <tr>
            <th style="width:160px;">No. Sertifikat</th>
            <th>Penerima & Afiliasi</th>
            <th>Judul Sertifikasi & Kegiatan</th>
            <th style="width:110px; text-align:center;">Poin SKP</th>
            <th style="width:120px;">Tgl Terbit</th>
            <th style="width:100px; text-align:center;">Status</th>
            <th style="width:190px; text-align:right;">Aksi & Detail</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($certificates)): ?>
            <tr>
              <td colspan="7" style="padding:40px 20px; text-align:center; color:var(--text-muted);">
                <i class="bi bi-award" style="font-size:40px; display:block; margin-bottom:10px; color:#CBD5E1;"></i>
                Belum ada data sertifikat yang diterbitkan. Klik <strong>"+ Terbitkan Sertifikat Baru"</strong> untuk memulai.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($certificates as $cert): ?>
              <?php
              $isValid = (($cert['status'] ?? 'Valid') === 'Valid');
              ?>
              <tr class="cert-row"
                  data-number="<?= strtolower(e($cert['certificate_number'] ?? '')) ?>"
                  data-recipient="<?= strtolower(e($cert['recipient_name'] ?? '')) ?>"
                  data-email="<?= strtolower(e($cert['user_email'] ?? '')) ?>"
                  data-title="<?= strtolower(e(($cert['title_id'] ?? '') . ' ' . ($cert['title_en'] ?? ''))) ?>"
                  data-status="<?= e($cert['status'] ?? 'Valid') ?>">
                <td>
                  <div style="display:flex; align-items:center; gap:6px;">
                    <span style="font-family:monospace; font-weight:800; color:var(--navy, #0B3A82); font-size:12px; background:#F8FAFC; padding:4px 8px; border:1px solid #E2E8F0; border-radius:6px; display:inline-block;">
                      <?= e($cert['certificate_number']) ?>
                    </span>
                    <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" style="padding:2px 6px; font-size:10px;" onclick="copyText('<?= e($cert['certificate_number']) ?>', 'Nomor Sertifikat')" title="Salin No Sertifikat">
                      <i class="bi bi-clipboard"></i>
                    </button>
                  </div>
                </td>
                <td>
                  <div style="font-weight:700; color:var(--text-main); font-size:13.5px;"><?= e($cert['recipient_name']) ?></div>
                  <div style="font-size:11.5px; color:var(--text-muted);"><?= e($cert['user_email'] ?? '-') ?></div>
                  <?php if (!empty($cert['recipient_title'])): ?>
                    <span style="font-size:11px; background:#F1F5F9; color:#475569; padding:2px 6px; border-radius:4px; display:inline-block; margin-top:2px;">
                      <?= e($cert['recipient_title']) ?>
                    </span>
                  <?php endif; ?>
                </td>
                <td style="max-width:280px;">
                  <div style="font-weight:700; color:var(--text-main); font-size:13px; margin-bottom:2px;">
                    <?= e($cert['title_id'] ?: $cert['title_en']) ?>
                  </div>
                  <?php if (!empty($cert['title_en']) && $cert['title_en'] !== $cert['title_id']): ?>
                    <div style="font-size:11.5px; color:var(--text-muted); font-style:italic;">
                      <?= e($cert['title_en']) ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td style="text-align:center;">
                  <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-weight:800; font-size:12px; padding:4px 9px; border-radius:20px;">
                    <?= (int)($cert['cme_points'] ?? 0) ?> SKP
                  </span>
                </td>
                <td style="color:#64748B; font-size:12px; white-space:nowrap;">
                  <?= date('d M Y', strtotime($cert['issue_date'])) ?>
                </td>
                <td style="text-align:center;">
                  <?php if ($isValid): ?>
                    <span class="badge" style="background:#DCFCE7; color:#15803D; font-weight:700; font-size:11px;">
                      <i class="bi bi-check-circle-fill"></i> Valid
                    </span>
                  <?php else: ?>
                    <span class="badge" style="background:#FEE2E2; color:#B91C1C; font-weight:700; font-size:11px;">
                      <i class="bi bi-x-circle-fill"></i> Dicabut
                    </span>
                  <?php endif; ?>
                </td>
                <td style="text-align:right; white-space:nowrap;">
                  <div style="display:inline-flex; gap:6px; align-items:center;">
                    <!-- Detail & Preview Modal Button -->
                    <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="openCertDetails(<?= htmlspecialchars(json_encode($cert), ENT_QUOTES, 'UTF-8') ?>)" title="Rincian & Dokumen Sertifikat">
                      <i class="bi bi-eye"></i> Detail
                    </button>

                    <!-- Edit Button -->
                    <a href="<?= BASE_URL ?>admin/certificates?edit=<?= $cert['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit Data Sertifikat">
                      <i class="bi bi-pencil"></i>
                    </a>

                    <!-- Public QR Check -->
                    <a href="<?= BASE_URL ?>verify?cert=<?= urlencode($cert['verify_code']) ?>" target="_blank" class="admin-btn admin-btn-primary admin-btn-sm" title="Buka Halaman Verifikasi Publik">
                      <i class="bi bi-qr-code"></i>
                    </a>

                    <!-- Revoke / Restore Action -->
                    <?php if ($isValid): ?>
                      <form action="<?= BASE_URL ?>admin/certificates" method=POST" style="display:inline;" onsubmit="return confirm('Cabut keabsahan sertifikat: <?= e($cert['certificate_number']) ?>?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="revoke">
                        <input type="hidden" name="id" value="<?= $cert['id'] ?>">
                        <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" style="padding:4px 8px; font-size:11px;" title="Cabut Sertifikat (Revoke)">
                          <i class="bi bi-slash-circle"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <form action="<?= BASE_URL ?>admin/certificates" method=POST" style="display:inline;" onsubmit="return confirm('Pulihkan status sertifikat menjadi Valid?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="restore">
                        <input type="hidden" name="id" value="<?= $cert['id'] ?>">
                        <button type="submit" class="admin-btn admin-btn-sm" style="padding:4px 8px; font-size:11px; background:#DCFCE7; color:#15803D; border:1px solid #86EFAC;" title="Pulihkan Validitas">
                          <i class="bi bi-check-circle"></i>
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<!-- Certificate Details & Authenticity Preview Modal -->
<div id="certDetailModal" class="cert-modal-backdrop" style="display:none;" onclick="handleCertBackdropClick(event)">
  <div class="cert-modal-card" id="certModalCard">
    <div class="cert-no-print" style="padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; background:#F8FAFC; border-radius:16px 16px 0 0;">
      <div style="display:flex; align-items:center; gap:12px;">
        <div style="width:40px; height:40px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px;">
          <i class="bi bi-patch-check-fill"></i>
        </div>
        <div>
          <h3 style="font-size:16px; font-weight:800; color:var(--text-main); margin:0;">Rincian & Otentikasi Sertifikat Resmi</h3>
          <span id="modalCertNumber" style="font-family:monospace; font-size:12px; color:var(--admin-navy, #0B3A82); font-weight:700;"></span>
        </div>
      </div>
      <button type="button" onclick="closeCertDetails()" style="background:none; border:none; color:#64748B; font-size:22px; cursor:pointer; line-height:1;">&times;</button>
    </div>

    <div style="padding:24px;">
      <!-- Elegant Certificate Preview Card -->
      <div class="cert-doc-preview" id="printableCertDocument">
        <!-- Certificate Header -->
        <div style="text-align:center; margin-bottom:18px;">
          <div style="font-size:20px; font-weight:900; letter-spacing:1.5px; color:#0B3A82; text-transform:uppercase; font-family:'Plus Jakarta Sans', sans-serif;">
            INDONESIA NEUROSCIENCE INSTITUTE
          </div>
          <div style="font-size:10px; color:#64748B; text-transform:uppercase; letter-spacing:1px; margin-top:2px;">
            Official Certificate of Continuing Medical Education & Scientific Competence
          </div>
          <div style="width:80px; height:2px; background:#D4AF37; margin:8px auto 0;"></div>
        </div>

        <!-- Recipient Section -->
        <div style="text-align:center; margin-bottom:18px;">
          <span style="font-size:11px; color:#64748B; text-transform:uppercase; letter-spacing:1.5px; display:block;">Diberikan Kepada / Awarded To:</span>
          <div id="modalPreviewRecipient" style="font-size:22px; font-weight:900; color:#0B3A82; font-family:'Playfair Display', Georgia, serif; margin:8px 0 2px;"></div>
          <div id="modalPreviewTitleBadge" style="font-size:12px; color:#475569; font-weight:600;"></div>
        </div>

        <!-- Activity Title Section -->
        <div style="text-align:center; background:rgba(239,246,255,0.7); padding:12px 16px; border-radius:10px; margin-bottom:18px; border:1px dashed #BFDBFE;">
          <span style="font-size:10.5px; color:#64748B; text-transform:uppercase; font-weight:700; letter-spacing:0.5px;">Atas Partisipasi Aktif Dalam Kegiatan Ilmiah:</span>
          <div id="modalPreviewTitleId" style="font-size:14.5px; font-weight:800; color:#0F172A; margin-top:4px;"></div>
          <div id="modalPreviewTitleEn" style="font-size:12px; color:#64748B; font-style:italic; margin-top:2px;"></div>
        </div>

        <!-- Meta Grid -->
        <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:12px; border-top:1px solid #E2E8F0; padding-top:14px; font-size:11.5px; margin-bottom:16px;">
          <div>
            <span style="color:#64748B; display:block; font-size:10.5px;">Kredit Poin Akreditasi:</span>
            <strong id="modalPreviewCme" style="color:#1D4ED8; font-size:13px;"></strong>
          </div>
          <div style="text-align:center;">
            <span style="color:#64748B; display:block; font-size:10.5px;">Tanggal Terbit Resmi:</span>
            <strong id="modalPreviewDate" style="color:#0F172A;"></strong>
          </div>
          <div style="text-align:right;">
            <span style="color:#64748B; display:block; font-size:10.5px;">Status Keabsahan:</span>
            <span id="modalPreviewStatusBadge"></span>
          </div>
        </div>

        <!-- Signatures and QR Code in Certificate Preview -->
        <div style="display:flex; justify-content:space-between; align-items:flex-end; border-top:1px dashed #D4AF37; padding-top:16px; margin-top:8px;">
          <div style="text-align:center; min-width:140px;">
            <div style="height:32px; display:flex; align-items:center; justify-content:center;">
              <span style="font-family:'Brush Script MT', cursive; font-size:22px; color:#0B3A82;">Prof. Dr. dr. INI</span>
            </div>
            <div style="border-top:1px solid #94A3B8; margin-top:4px; padding-top:4px; font-size:10px; font-weight:800; color:#0F172A;">
              Ketua Dewan Kehormatan
            </div>
            <div style="font-size:9px; color:#64748B;">Indonesia Neuroscience Institute</div>
          </div>

          <div style="text-align:center;">
            <img id="modalPreviewQrImg" src="" alt="QR Verification" style="width:72px; height:72px; border:2px solid #D4AF37; border-radius:6px; padding:2px; background:#fff;">
            <div style="font-size:8.5px; font-family:monospace; color:#0B3A82; font-weight:700; margin-top:3px;" id="modalPreviewCodeLabel"></div>
          </div>

          <div style="text-align:center; min-width:140px;">
            <div style="height:32px; display:flex; align-items:center; justify-content:center;">
              <span style="font-family:'Brush Script MT', cursive; font-size:22px; color:#0B3A82;">Dr. Sekretaris Jenderal</span>
            </div>
            <div style="border-top:1px solid #94A3B8; margin-top:4px; padding-top:4px; font-size:10px; font-weight:800; color:#0F172A;">
              Sekretaris Jenderal
            </div>
            <div style="font-size:9px; color:#64748B;">Akreditasi PB IDI</div>
          </div>
        </div>
      </div>

      <!-- Verification Link & Copy Toolbar -->
      <div class="cert-no-print" style="background:#F0FDF4; border:1px dashed #86EFAC; border-radius:10px; padding:14px 18px; margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
          <div style="flex:1; min-width:240px;">
            <div style="font-size:12px; font-weight:700; color:#15803D; margin-bottom:4px;">
              <i class="bi bi-shield-check"></i> Tautan Verifikasi Publik Berbasis QR:
            </div>
            <div id="modalCertVerifyUrl" style="font-family:monospace; font-size:11.5px; color:#166534; word-break:break-all; margin-bottom:8px;"></div>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="copyVerifyUrl()">
              <i class="bi bi-clipboard"></i> Salin Tautan Verifikasi
            </button>
          </div>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="cert-no-print" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; border-top:1px solid #E2E8F0; padding-top:16px;">
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <a id="modalCertPublicLink" href="#" target="_blank" class="admin-btn admin-btn-primary">
            <i class="bi bi-box-arrow-up-right"></i> Verifikasi Publik &nearr;
          </a>
          <button type="button" class="admin-btn admin-btn-secondary" onclick="printCertDoc()">
            <i class="bi bi-printer"></i> Cetak / Unduh PDF
          </button>
          <a id="modalCertEditLink" href="#" class="admin-btn admin-btn-secondary">
            <i class="bi bi-pencil"></i> Edit Sertifikat
          </a>
        </div>
        <button type="button" onclick="closeCertDetails()" class="admin-btn admin-btn-secondary">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
let currentVerifyUrl = '';

function filterCertificates() {
  const q = document.getElementById('certSearchInput').value.toLowerCase();
  const status = document.getElementById('certStatusFilter').value;
  const rows = document.querySelectorAll('.cert-row');
  let count = 0;

  rows.forEach(row => {
    const num = row.dataset.number || '';
    const rec = row.dataset.recipient || '';
    const email = row.dataset.email || '';
    const title = row.dataset.title || '';
    const rStatus = row.dataset.status || '';

    const matchSearch = (!q || num.includes(q) || rec.includes(q) || email.includes(q) || title.includes(q));
    const matchStatus = (!status || rStatus === status);

    if (matchSearch && matchStatus) {
      row.style.display = '';
      count++;
    } else {
      row.style.display = 'none';
    }
  });

  const counterEl = document.getElementById('visibleCertCount');
  if (counterEl) counterEl.textContent = count;
}

function copyText(text, label) {
  navigator.clipboard.writeText(text).then(() => {
    alert(label + ' berhasil disalin: ' + text);
  });
}

function openCertDetails(cert) {
  if (!cert) return;

  const certNum = cert.certificate_number || '-';
  const vCode = cert.verify_code || certNum;
  
  document.getElementById('modalCertNumber').textContent = certNum;
  document.getElementById('modalPreviewRecipient').textContent = cert.recipient_name || '-';
  document.getElementById('modalPreviewTitleBadge').textContent = cert.recipient_title ? ('(' + cert.recipient_title + ')') : '(Peserta Terdaftar)';
  document.getElementById('modalPreviewTitleId').textContent = cert.title_id || cert.title_en || '-';
  document.getElementById('modalPreviewTitleEn').textContent = cert.title_en || '';
  document.getElementById('modalPreviewCme').textContent = (cert.cme_points || 0) + ' SKP IDI / CME';
  document.getElementById('modalPreviewDate').textContent = cert.issue_date || '-';
  document.getElementById('modalPreviewCodeLabel').textContent = vCode;

  const status = cert.status || 'Valid';
  const statusBadge = document.getElementById('modalPreviewStatusBadge');
  if (status === 'Valid') {
    statusBadge.innerHTML = '<span class="badge" style="background:#DCFCE7; color:#15803D; font-weight:700;"><i class="bi bi-check-circle-fill"></i> Valid / Terverifikasi</span>';
  } else {
    statusBadge.innerHTML = '<span class="badge" style="background:#FEE2E2; color:#B91C1C; font-weight:700;"><i class="bi bi-x-circle-fill"></i> Dicabut (Revoked)</span>';
  }

  currentVerifyUrl = '<?= BASE_URL ?>verify.php?cert=' + encodeURIComponent(vCode);
  document.getElementById('modalCertVerifyUrl').textContent = currentVerifyUrl;
  document.getElementById('modalCertPublicLink').href = currentVerifyUrl;
  document.getElementById('modalCertEditLink').href = '<?= BASE_URL ?>admin/certificates.php?edit=' + encodeURIComponent(cert.id || '');
  
  // Set real QR Image
  const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + encodeURIComponent(currentVerifyUrl);
  document.getElementById('modalPreviewQrImg').src = qrUrl;

  document.getElementById('certDetailModal').style.display = 'flex';
}

function closeCertDetails() {
  document.getElementById('certDetailModal').style.display = 'none';
}

function handleCertBackdropClick(e) {
  if (e.target.id === 'certDetailModal') {
    closeCertDetails();
  }
}

function copyVerifyUrl() {
  if (!currentVerifyUrl) return;
  navigator.clipboard.writeText(currentVerifyUrl).then(() => {
    alert('Tautan verifikasi sertifikat berhasil disalin ke clipboard!');
  });
}

function printCertDoc() {
  window.print();
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeCertDetails();
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
