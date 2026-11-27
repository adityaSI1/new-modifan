<?php
$pageTitle = "Ringkasan Master Dashboard";
require_once __DIR__ . '/admin_header.php';

use App\Controllers\AdminController;

$adminCtrl = new AdminController();
$data = $adminCtrl->dashboard();
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:4px;">Master Administration Dashboard</h2>
    <p style="font-size:13px; color:var(--text-muted);">Sistem manajemen terintegrasi Indonesia Neuroscience Institute untuk mengelola menu, artikel, kategori, pengguna, transaksi, dan sertifikat.</p>
  </div>
  <div style="display:flex; gap:10px;">
    <a href="<?= BASE_URL ?>admin/articles.php?action=new" class="btn btn-primary btn-sm">+ Tulis Artikel Baru</a>
    <a href="<?= BASE_URL ?>admin/certificates.php?action=new" class="btn btn-secondary btn-sm">+ Terbitkan Sertifikat</a>
  </div>
</div>

<!-- 4 Key Metrics Cards -->
<div class="admin-summary-grid" style="margin-bottom:28px;">
  <div class="card" style="padding:20px; border-left:4px solid #3B82F6;">
    <div style="font-size:11.5px; font-weight:700; color:#64748B; text-transform:uppercase;">Total Pengguna</div>
    <div style="font-size:28px; font-weight:800; color:var(--navy); margin:4px 0;"><?= $data['totalUsers'] ?></div>
    <a href="<?= BASE_URL ?>admin/users.php" style="font-size:12px; color:var(--blue); font-weight:700;">Kelola Pengguna &rarr;</a>
  </div>

  <div class="card" style="padding:20px; border-left:4px solid #10B981;">
    <div style="font-size:11.5px; font-weight:700; color:#64748B; text-transform:uppercase;">Artikel & Berita</div>
    <div style="font-size:28px; font-weight:800; color:var(--navy); margin:4px 0;"><?= $data['totalArticles'] ?></div>
    <a href="<?= BASE_URL ?>admin/articles.php" style="font-size:12px; color:var(--blue); font-weight:700;">Kelola Artikel &rarr;</a>
  </div>

  <div class="card" style="padding:20px; border-left:4px solid #F59E0B;">
    <div style="font-size:11.5px; font-weight:700; color:#64748B; text-transform:uppercase;">Transaksi Pembayaran</div>
    <div style="font-size:28px; font-weight:800; color:var(--navy); margin:4px 0;">
      <?= $data['totalPayments'] ?>
      <?php if ($data['pendingPayments'] > 0): ?>
        <span style="font-size:12px; font-weight:700; color:#D97706; background:#FEF3C7; padding:2px 8px; border-radius:999px;"><?= $data['pendingPayments'] ?> Pending</span>
      <?php endif; ?>
    </div>
    <a href="<?= BASE_URL ?>admin/payments.php" style="font-size:12px; color:var(--blue); font-weight:700;">Verifikasi Pembayaran &rarr;</a>
  </div>

  <div class="card" style="padding:20px; border-left:4px solid #8B5CF6;">
    <div style="font-size:11.5px; font-weight:700; color:#64748B; text-transform:uppercase;">Sertifikat Diterbitkan</div>
    <div style="font-size:28px; font-weight:800; color:var(--navy); margin:4px 0;"><?= $data['totalCertificates'] ?></div>
    <a href="<?= BASE_URL ?>admin/certificates.php" style="font-size:12px; color:var(--blue); font-weight:700;">Kelola Sertifikat &rarr;</a>
  </div>
</div>

<!-- Twin Columns: Recent Payments & Recent Articles -->
<div class="admin-grid-2col" style="gap:24px;">
  <!-- Invoices & Payments -->
  <div class="card" style="padding:0; overflow:hidden;">
    <div style="padding:16px 20px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; background:#F8FAFC;">
      <h3 style="font-size:15px; font-weight:800; color:var(--navy);">Transaksi Pembayaran Terbaru</h3>
      <a href="<?= BASE_URL ?>admin/payments.php" style="font-size:12px; color:var(--blue); font-weight:700;">Lihat Semua &rarr;</a>
    </div>
    <div class="table-responsive">
    <table style="width:100%; border-collapse:collapse; font-size:12.5px;">
      <thead style="background:#F1F5F9; color:#475569; text-align:left;">
        <tr>
          <th style="padding:10px 16px;">Invoice</th>
          <th style="padding:10px 16px;">Pengguna</th>
          <th style="padding:10px 16px;">Nominal</th>
          <th style="padding:10px 16px;">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (array_slice($data['recentPayments'], 0, 5) as $pay): ?>
          <tr style="border-bottom:1px solid #E2E8F0;">
            <td style="padding:12px 16px; font-weight:700; color:var(--navy);"><?= e($pay['invoice_no']) ?></td>
            <td style="padding:12px 16px;"><?= e($pay['user_name']) ?></td>
            <td style="padding:12px 16px; font-weight:600;">Rp <?= number_format($pay['amount'], 0, ',', '.') ?></td>
            <td style="padding:12px 16px;">
              <span class="badge" style="background:<?= $pay['status'] === 'Verified' ? '#DCFCE7; color:#15803D' : ($pay['status'] === 'Paid' ? '#DBEAFE; color:#1D4ED8' : '#FEF3C7; color:#D97706') ?>;">
                <?= e($pay['status']) ?>
              </span>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>

  <!-- Recent Articles -->
  <div class="card" style="padding:0; overflow:hidden;">
    <div style="padding:16px 20px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; background:#F8FAFC;">
      <h3 style="font-size:15px; font-weight:800; color:var(--navy);">Artikel Ilmiah Terkini</h3>
      <a href="<?= BASE_URL ?>admin/articles.php" style="font-size:12px; color:var(--blue); font-weight:700;">Lihat Semua &rarr;</a>
    </div>
    <div style="padding:12px 20px;">
      <?php foreach (array_slice($data['recentArticles'], 0, 4) as $art): ?>
        <div style="padding:10px 0; border-bottom:1px solid #F1F5F9;">
          <span class="badge badge-research" style="font-size:9px;"><?= e($art['category']) ?></span>
          <div style="font-size:13px; font-weight:700; color:var(--navy); margin-top:2px;">
            <?= e($art['title_id'] ?: $art['title_en']) ?>
          </div>
          <div style="font-size:11px; color:#64748B; margin-top:2px;">
            Penulis: <?= e($art['author']) ?> &bull; <?= date('d M Y', strtotime($art['publish_date'])) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
