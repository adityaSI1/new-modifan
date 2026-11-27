<?php
$pageTitle = "Master Pembayaran & QRIS";
require_once __DIR__ . '/admin_header.php';

use App\Models\Payment;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handlePaymentAction();
}

$payments = Payment::allWithUser();
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:4px;">Master Transaksi & Pembayaran QR</h2>
    <p style="font-size:13px; color:var(--text-muted);">Tinjau invoice pembayaran keanggotaan, verifikasi pelunasan QRIS / transfer bank, dan aktifkan status anggota.</p>
  </div>
</div>

<div class="card" style="padding:0; overflow:hidden;">
  <div class="table-responsive">
  <table style="width:100%; border-collapse:collapse; font-size:13px;">
    <thead style="background:#0B3A82; color:#fff; text-align:left;">
      <tr>
        <th style="padding:12px 16px;">Invoice No</th>
        <th style="padding:12px 16px;">Nama Pengguna</th>
        <th style="padding:12px 16px;">Uraian Tagihan</th>
        <th style="padding:12px 16px;">Metode & QR</th>
        <th style="padding:12px 16px;">Nominal</th>
        <th style="padding:12px 16px;">Bukti Bayar</th>
        <th style="padding:12px 16px;">Status</th>
        <th style="padding:12px 16px; text-align:center;">Verifikasi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($payments)): ?>
        <tr>
          <td colspan="8" style="padding:24px; text-align:center; color:#64748B;">Belum ada catatan pembayaran.</td>
        </tr>
      <?php endif; ?>

      <?php foreach ($payments as $pay): ?>
        <tr style="border-bottom:1px solid #E2E8F0;">
          <td style="padding:14px 16px; font-weight:800; color:var(--navy);">
            <?= e($pay['invoice_no']) ?>
          </td>
          <td style="padding:14px 16px;">
            <strong><?= e($pay['user_name']) ?></strong><br>
            <small style="color:#64748B;"><?= e($pay['user_email']) ?></small>
          </td>
          <td style="padding:14px 16px; max-width:240px; color:#334155;">
            <?= e($pay['description']) ?>
          </td>
          <td style="padding:14px 16px;">
            <span class="badge" style="background:#E0F2FE; color:#0284C7;"><?= e($pay['payment_method']) ?></span>
            <div style="font-size:10.5px; color:#64748B; margin-top:2px;">QRIS Settlement</div>
          </td>
          <td style="padding:14px 16px; font-weight:800; color:var(--navy);">
            Rp <?= number_format($pay['amount'], 0, ',', '.') ?>
          </td>
          <td style="padding:14px 16px;">
            <?php if ($pay['proof_file']): ?>
              <?php if (strpos($pay['proof_file'], 'qris_instant') !== false): ?>
                <span class="badge" style="background:#DBEAFE; color:#1D4ED8; font-weight:800;">QRIS Settlement</span>
                <small style="display:block; font-size:10px; color:#64748B; margin-top:2px;">Terbukti Otomatis</small>
              <?php else: ?>
                <a href="<?= BASE_URL ?>uploads/proofs/<?= urlencode($pay['proof_file']) ?>" target="_blank" class="badge" style="background:#DCFCE7; color:#15803D; text-decoration:none; font-weight:800; display:inline-block;">
                  &#128065; Lihat Berkas
                </a>
                <small style="display:block; font-size:10px; color:#64748B; margin-top:2px; max-width:110px; overflow:hidden; text-overflow:ellipsis;"><?= e($pay['proof_file']) ?></small>
              <?php endif; ?>
            <?php else: ?>
              <span style="color:#94A3B8; font-size:11px;">Belum Unggah</span>
            <?php endif; ?>
          </td>
          <td style="padding:14px 16px;">
            <span class="badge" style="background:<?= $pay['status'] === 'Verified' ? '#DCFCE7; color:#15803D' : ($pay['status'] === 'Paid' ? '#DBEAFE; color:#1D4ED8' : ($pay['status'] === 'Pending' ? '#FEF3C7; color:#D97706' : '#FEE2E2; color:#B91C1C')) ?>;">
              <?= e($pay['status']) ?>
            </span>
          </td>
          <td style="padding:14px 16px; text-align:center; white-space:nowrap;">
            <?php if ($pay['status'] !== 'Verified'): ?>
              <form action="<?= BASE_URL ?>admin/payments.php" method="POST" style="display:inline;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="verify">
                <input type="hidden" name="id" value="<?= $pay['id'] ?>">
                <button type="submit" class="btn btn-primary btn-sm" style="padding:5px 10px; font-size:11px; background:#16A34A; border-color:#16A34A;">
                  &#10003; Verifikasi
                </button>
              </form>
              <form action="<?= BASE_URL ?>admin/payments.php" method="POST" style="display:inline; margin-left:4px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="reject">
                <input type="hidden" name="id" value="<?= $pay['id'] ?>">
                <button type="submit" class="btn btn-secondary btn-sm" style="padding:5px 10px; font-size:11px; color:#DC2626;">
                  Tolak
                </button>
              </form>
            <?php else: ?>
              <span style="color:#16A34A; font-weight:700; font-size:11px;">&#10003; Terverifikasi</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
