<?php
$pageTitle = "Master Sertifikat Ilmiah";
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
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:4px;">Master Sertifikat Resmi INI</h2>
    <p style="font-size:13px; color:var(--text-muted);">Penerbitan dan pengelolaan sertifikat ilmiah berakreditasi SKP CME dengan tautan verifikasi publik dan QR Code otentik.</p>
  </div>
  <div>
    <?php if ($action === 'new'): ?>
      <a href="<?= BASE_URL ?>admin/certificates.php" class="btn btn-secondary btn-sm">&larr; Kembali ke Daftar Sertifikat</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/certificates.php?action=new" class="btn btn-primary btn-sm">+ Terbitkan Sertifikat Baru</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($action === 'new'): ?>
  <!-- Form Issue New Certificate -->
  <div class="card" style="padding:28px; max-width:800px;">
    <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:20px; border-bottom:1px solid #E2E8F0; padding-bottom:10px;">
      Form Penerbitan Sertifikat Ilmiah Resmi
    </h3>

    <form action="<?= BASE_URL ?>admin/certificates.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create">

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Pilih Anggota / Penerima *</label>
        <select name="user_id" id="certUserId" required onchange="autoFillRecipient()" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; font-weight:600;">
          <option value="">-- Pilih Anggota Terdaftar --</option>
          <?php foreach ($users as $u): ?>
            <option value="<?= $u['id'] ?>" data-name="<?= e($u['name']) ?>" data-institution="<?= e($u['institution'] ?? '') ?>">
              <?= e($u['name']) ?> (<?= e($u['email']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="display:grid; grid-template-columns: 1.2fr 0.8fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Nama Lengkap Penerima (pada Sertifikat) *</label>
          <input type="text" name="recipient_name" id="certRecipientName" required placeholder="Contoh: Dr. Sari Wulandari, Sp.N, Ph.D" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Gelar / Kategori Peserta</label>
          <input type="text" name="recipient_title" placeholder="Contoh: Peserta / Pembicara Utama" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Judul Kegiatan / Sertifikat (English) *</label>
        <input type="text" name="title_en" required placeholder="e.g. Advanced Clinical Neurotechnology Workshop 2025" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Judul Kegiatan / Sertifikat (Bahasa Indonesia) *</label>
        <input type="text" name="title_id" required placeholder="e.g. Lokakarya Neuroteknologi Klinis Lanjut 2025" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:24px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Tanggal Penerbitan *</label>
          <input type="date" name="issue_date" value="<?= date('Y-m-d') ?>" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Kredit Poin Akreditasi (SKP IDI / CME)</label>
          <input type="number" name="cme_points" value="8" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
      </div>

      <div style="display:flex; gap:12px;">
        <button type="submit" class="btn btn-primary" style="padding:10px 24px;">Terbitkan Sertifikat Resmi &rarr;</button>
        <a href="<?= BASE_URL ?>admin/certificates.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>

  <script>
  function autoFillRecipient() {
    const sel = document.getElementById('certUserId');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.name) {
      document.getElementById('certRecipientName').value = opt.dataset.name;
    }
  }
  </script>

<?php else: ?>
  <!-- Certificates List -->
  <div class="card" style="padding:0; overflow:hidden;">
    <div class="table-responsive">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
      <thead style="background:#0B3A82; color:#fff; text-align:left;">
        <tr>
          <th style="padding:12px 16px;">Nomor Sertifikat</th>
          <th style="padding:12px 16px;">Penerima</th>
          <th style="padding:12px 16px;">Judul Sertifikat</th>
          <th style="padding:12px 16px;">Poin CME</th>
          <th style="padding:12px 16px;">Tanggal</th>
          <th style="padding:12px 16px;">Status</th>
          <th style="padding:12px 16px; text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($certificates as $cert): ?>
          <tr style="border-bottom:1px solid #E2E8F0;">
            <td style="padding:12px 16px; font-weight:800; color:var(--navy); font-family:monospace;">
              <?= e($cert['certificate_number']) ?>
            </td>
            <td style="padding:12px 16px;">
              <strong><?= e($cert['recipient_name']) ?></strong><br>
              <small style="color:#64748B;"><?= e($cert['user_email']) ?></small>
            </td>
            <td style="padding:12px 16px; max-width:280px;">
              <strong style="color:var(--navy);"><?= e($cert['title_id'] ?: $cert['title_en']) ?></strong>
            </td>
            <td style="padding:12px 16px;">
              <span class="badge" style="background:#E0F2FE; color:#0284C7; font-weight:700;">
                <?= $cert['cme_points'] ?> SKP
              </span>
            </td>
            <td style="padding:12px 16px; color:#64748B;"><?= date('d M Y', strtotime($cert['issue_date'])) ?></td>
            <td style="padding:12px 16px;">
              <span class="badge" style="background:<?= $cert['status'] === 'Valid' ? '#DCFCE7; color:#15803D' : '#FEE2E2; color:#B91C1C' ?>;">
                <?= e($cert['status']) ?>
              </span>
            </td>
            <td style="padding:12px 16px; text-align:center; white-space:nowrap;">
              <a href="<?= BASE_URL ?>verify.php?cert=<?= urlencode($cert['verify_code']) ?>" target="_blank" class="btn btn-secondary btn-sm" style="padding:4px 8px; font-size:11px; margin-right:4px;">
                Cek QR &rarr;
              </a>
              <?php if ($cert['status'] === 'Valid'): ?>
                <form action="<?= BASE_URL ?>admin/certificates.php" method="POST" style="display:inline;" onsubmit="return confirm('Cabut sertifikat ini?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="revoke">
                  <input type="hidden" name="id" value="<?= $cert['id'] ?>">
                  <button type="submit" style="background:none; border:none; color:#EF4444; font-weight:700; cursor:pointer; font-size:11px;">Cabut</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
