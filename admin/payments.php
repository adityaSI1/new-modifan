<?php
$pageTitle = "Master Transaksi & Pembayaran Keanggotaan";
require_once __DIR__ . '/admin_header.php';

use App\Models\Payment;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handlePaymentAction();
}

$payments = Payment::allWithUser();

// Summary metrics calculation
$totalInvoices = count($payments);
$verifiedCount = 0;
$pendingCount = 0;
$rejectedCount = 0;
$totalRevenue = 0;

foreach ($payments as $p) {
    $st = $p['status'] ?? 'Pending';
    if ($st === 'Verified' || $st === 'Paid') {
        $verifiedCount++;
        $totalRevenue += (float)($p['amount'] ?? 0);
    } elseif ($st === 'Pending') {
        $pendingCount++;
    } elseif ($st === 'Rejected') {
        $rejectedCount++;
    }
}
?>

<style>
/* Responsive helpers for Payments Master */
.pay-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

@media (max-width: 1100px) {
  .pay-stat-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 640px) {
  .pay-stat-grid {
    grid-template-columns: 1fr;
  }
  .pay-filter-bar {
    flex-direction: column;
    align-items: stretch !important;
  }
  .pay-filter-actions {
    width: 100%;
    flex-wrap: wrap;
  }
  .pay-filter-actions select {
    flex: 1 1 100%;
  }
}

/* Modal Details Styles */
.pay-modal-backdrop {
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

.pay-modal-backdrop.show {
  display: flex;
  opacity: 1;
}

.pay-modal-card {
  background: #FFFFFF;
  border-radius: 16px;
  width: 100%;
  max-width: 720px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  box-shadow: 0 20px 45px rgba(11, 58, 130, 0.25);
  overflow: hidden;
  animation: payModalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes payModalSlideUp {
  from {
    transform: translateY(20px) scale(0.98);
    opacity: 0;
  }
  to {
    transform: translateY(0) scale(1);
    opacity: 1;
  }
}

.pay-modal-header {
  padding: 18px 24px;
  background: #F8FAFC;
  border-bottom: 1px solid #E2E8F0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.pay-modal-body {
  padding: 24px;
  overflow-y: auto;
  font-size: 13.5px;
  color: #334155;
  line-height: 1.6;
}

.pay-modal-footer {
  padding: 16px 24px;
  background: #F8FAFC;
  border-top: 1px solid #E2E8F0;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.pay-avatar-circle {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #0B57D0;
  color: #FFF;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 14px;
  flex-shrink: 0;
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-credit-card-2-front-fill text-primary"></i> Master Transaksi & Pembayaran Keanggotaan
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Verifikasi pelunasan iuran keanggotaan via QRIS Dinamis & Transfer Bank, konfirmasi pembayaran, dan aktivasi hak anggota otomatis.
    </p>
  </div>

  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>admin/memberships" class=admin-btn admin-btn-secondary" title="Buka data keanggotaan">
      <i class="bi bi-person-badge"></i> Data Keanggotaan
    </a>
    <a href="<?= BASE_URL ?>admin/certificates" class=admin-btn admin-btn-secondary" title="Buka master sertifikat">
      <i class="bi bi-award-fill"></i> Sertifikat CME
    </a>
  </div>
</div>

<!-- 1. Metric Stat Cards -->
<div class="pay-stat-grid">
  <!-- Stat 1: Total Invoices -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-receipt-cutoff"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Transaksi</div>
      <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $totalInvoices ?></div>
      <div style="font-size:11px; color:#94A3B8;">Invoice diterbitkan</div>
    </div>
  </div>

  <!-- Stat 2: Verified / Lunas -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-check-circle-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Lunas / Verified</div>
      <div style="font-size:22px; font-weight:800; color:#059669; line-height:1.2;"><?= $verifiedCount ?></div>
      <div style="font-size:11px; color:#94A3B8;">Status keanggotaan aktif</div>
    </div>
  </div>

  <!-- Stat 3: Pending Verification -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#FFFBEB; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-hourglass-split"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Menunggu Verifikasi</div>
      <div style="font-size:22px; font-weight:800; color:#D97706; line-height:1.2;"><?= $pendingCount ?></div>
      <div style="font-size:11px; color:#94A3B8;">Perlu ditinjau sekretariat</div>
    </div>
  </div>

  <!-- Stat 4: Total Revenue -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#F0FDF4; color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-cash-stack"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Kas Masuk</div>
      <div style="font-size:20px; font-weight:800; color:#16A34A; line-height:1.2;">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
      <div style="font-size:11px; color:#94A3B8;">Akumulasi penerimaan</div>
    </div>
  </div>
</div>

<!-- 2. Search & Filter Toolbar -->
<div class="admin-card pay-filter-bar" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
  <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:240px; max-width:400px;">
    <div style="position:relative; width:100%;">
      <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
      <input type="text" id="paySearchInput" placeholder="Cari no invoice, nama pengguna, email, uraian..." onkeyup="filterPaymentsTable()" style="width:100%; padding:9px 12px 9px 36px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
    </div>
  </div>

  <div class="pay-filter-actions" style="display:flex; align-items:center; gap:10px;">
    <select id="payStatusSelect" onchange="filterPaymentsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
      <option value="">Semua Status</option>
      <option value="verified">Verified / Lunas</option>
      <option value="pending">Pending</option>
      <option value="rejected">Rejected (Ditolak)</option>
    </select>

    <select id="payMethodSelect" onchange="filterPaymentsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
      <option value="">Semua Metode</option>
      <option value="qris">QRIS</option>
      <option value="transfer">Bank Transfer</option>
    </select>
  </div>
</div>

<!-- 3. Transactions Data Table Card -->
<div class="admin-card" style="padding:0; overflow:hidden;">
  <div style="padding:16px 20px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; background:#F8FAFC;">
    <h3 style="font-size:15px; font-weight:800; color:#0B3A82; margin:0; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-clock-history text-primary"></i> Daftar Riwayat Transaksi & Pelunasan
    </h3>
    <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px; padding:4px 10px;">
      <?= count($payments) ?> Invoice Tercatat
    </span>
  </div>

  <div style="overflow-x:auto; width:100%;">
    <table class="admin-table" id="paymentsDataTable" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="width:140px;">No. Invoice & Waktu</th>
          <th>Nama Pengguna (Pembayar)</th>
          <th style="width:200px;">Paket / Uraian</th>
          <th style="width:150px;">Nominal & Metode</th>
          <th style="width:140px;">Bukti Bayar</th>
          <th style="width:120px;">Status</th>
          <th style="width:190px; text-align:center;">Aksi & Verifikasi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($payments)): ?>
          <tr>
            <td colspan="7" style="padding:48px 20px; text-align:center; color:#64748B;">
              <i class="bi bi-wallet2" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
              <div style="font-weight:600; font-size:14px; margin-bottom:4px;">Belum ada catatan pembayaran.</div>
              <div style="font-size:12px;">Tagihan membership yang dibuat pengguna akan otomatis muncul di halaman ini.</div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($payments as $pay): 
            $status = $pay['status'] ?? 'Pending';
            $method = strtoupper($pay['payment_method'] ?? 'QRIS');
            $createdAt = !empty($pay['created_at']) ? date('d M Y, H:i', strtotime($pay['created_at'])) : '-';
            $paidAt = !empty($pay['paid_at']) ? date('d M Y, H:i', strtotime($pay['paid_at'])) : '-';
            $proofFile = trim($pay['proof_file'] ?? '');

            $statusBadgeStyle = match($status) {
                'Verified' => 'background:#DCFCE7; color:#15803D; border:1px solid #BBF7D0;',
                'Paid' => 'background:#DBEAFE; color:#1D4ED8; border:1px solid #BFDBFE;',
                'Pending' => 'background:#FEF3C7; color:#B45309; border:1px solid #FDE68A;',
                default => 'background:#FEE2E2; color:#B91C1C; border:1px solid #FECACA;'
            };

            // Avatar Initials
            $words = explode(' ', trim($pay['user_name'] ?? 'User'));
            $initials = strtoupper(substr($words[0] ?? 'U', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

            // JSON payload for modal details
            $payJson = htmlspecialchars(json_encode([
                'id' => $pay['id'] ?? 0,
                'invoice_no' => $pay['invoice_no'] ?? '',
                'user_name' => $pay['user_name'] ?? '',
                'user_email' => $pay['user_email'] ?? '',
                'tier_name' => $pay['tier_name_id'] ?? ($pay['tier_name_en'] ?? 'Membership INI'),
                'description' => $pay['description'] ?? 'Iuran Keanggotaan INI',
                'amount' => number_format((float)($pay['amount'] ?? 0), 0, ',', '.'),
                'raw_amount' => (float)($pay['amount'] ?? 0),
                'payment_method' => $method,
                'proof_file' => $proofFile,
                'status' => $status,
                'created_at' => $createdAt,
                'paid_at' => $paidAt
            ]), ENT_QUOTES, 'UTF-8');
          ?>
            <tr class="pay-row" 
                data-status="<?= strtolower($status) ?>"
                data-method="<?= strtolower($method) ?>">
              
              <!-- Invoice & Date -->
              <td>
                <div style="font-weight:800; color:#0B3A82; font-size:13px; font-family:monospace;">
                  <?= e($pay['invoice_no']) ?>
                </div>
                <div style="color:#64748B; font-size:11.5px; margin-top:2px;">
                  <i class="bi bi-calendar3 me-1"></i><?= $createdAt ?>
                </div>
              </td>

              <!-- User Info -->
              <td>
                <div style="display:flex; align-items:center; gap:10px;">
                  <div class="pay-avatar-circle">
                    <?= e($initials) ?>
                  </div>
                  <div>
                    <div style="font-weight:700; color:#0B3A82; font-size:13.5px; line-height:1.2;">
                      <a href="javascript:void(0)" onclick='openPayModal(<?= $payJson ?>)' style="color:#0B3A82; text-decoration:none;" onmouseover="this.style.color='#0B57D0'" onmouseout="this.style.color='#0B3A82'">
                        <?= e($pay['user_name']) ?>
                      </a>
                    </div>
                    <div style="color:#64748B; font-size:11.5px; margin-top:2px;">
                      <i class="bi bi-envelope me-1"></i><?= e($pay['user_email']) ?>
                    </div>
                  </div>
                </div>
              </td>

              <!-- Package Description -->
              <td>
                <div style="font-weight:700; color:#1E293B; font-size:12.5px;">
                  <?= e($pay['tier_name_id'] ?? ($pay['tier_name_en'] ?? 'Keanggotaan INI')) ?>
                </div>
                <div style="color:#64748B; font-size:11.5px; margin-top:2px;">
                  <?= e($pay['description'] ?: 'Iuran Tahunan Anggota') ?>
                </div>
              </td>

              <!-- Amount & Method -->
              <td>
                <div style="font-weight:800; color:#0B3A82; font-size:13.5px;">
                  Rp <?= number_format((float)($pay['amount'] ?? 0), 0, ',', '.') ?>
                </div>
                <div style="margin-top:3px;">
                  <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:10px; padding:2px 6px;">
                    <i class="bi bi-qr-code me-1"></i><?= e($method) ?>
                  </span>
                </div>
              </td>

              <!-- Proof File Status -->
              <td>
                <?php if ($proofFile): ?>
                  <?php if (strpos($proofFile, 'qris_instant') !== false): ?>
                    <span class="badge" style="background:#E0F2FE; color:#0284C7; font-weight:700; font-size:10.5px; padding:3px 7px;">
                      <i class="bi bi-lightning-charge-fill me-1"></i>QRIS Auto
                    </span>
                  <?php else: ?>
                    <a href="<?= (strpos($proofFile, 'http') === 0) ? e($proofFile) : BASE_URL . 'uploads/proofs/' . urlencode($proofFile) ?>" target="_blank" class="badge" style="background:#DCFCE7; color:#15803D; text-decoration:none; font-weight:700; font-size:10.5px; padding:3px 7px; display:inline-flex; align-items:center; gap:4px;">
                      <i class="bi bi-file-earmark-image"></i> Berkas
                    </a>
                  <?php endif; ?>
                <?php else: ?>
                  <span style="color:#94A3B8; font-size:11.5px;">
                    <i class="bi bi-dash-circle me-1"></i>Belum ada
                  </span>
                <?php endif; ?>
              </td>

              <!-- Status Badge -->
              <td>
                <span class="badge" style="<?= $statusBadgeStyle ?> font-size:11px; padding:4px 8px;">
                  <?= e($status) ?>
                </span>
              </td>

              <!-- Actions: Detail & Verification -->
              <td style="text-align:center;">
                <div style="display:inline-flex; align-items:center; gap:5px; flex-wrap:wrap; justify-content:center;">
                  <!-- Detail Button -->
                  <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick='openPayModal(<?= $payJson ?>)' title="Lihat Rincian Transaksi">
                    <i class="bi bi-eye"></i> Detail
                  </button>

                  <!-- Verify Button (If not verified) -->
                  <?php if ($status !== 'Verified'): ?>
                    <form action="<?= BASE_URL ?>admin/payments" method=POST" style="display:inline; margin:0;" onsubmit="return confirm('Verifikasi pembayaran invoice <?= e($pay['invoice_no']) ?>? Hak akses keanggotaan pengguna akan langsung diaktifkan.');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="verify">
                      <input type="hidden" name="id" value="<?= $pay['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-primary admin-btn-sm" style="background:#16A34A; border-color:#16A34A;" title="Verifikasi & Aktifkan Anggota">
                        <i class="bi bi-check-lg"></i> Lunas
                      </button>
                    </form>

                    <!-- Reject Button -->
                    <form action="<?= BASE_URL ?>admin/payments" method=POST" style="display:inline; margin:0;" onsubmit="return confirm('Tolak pembayaran invoice <?= e($pay['invoice_no']) ?>?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="reject">
                      <input type="hidden" name="id" value="<?= $pay['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" title="Tolak Pembayaran">
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </form>
                  <?php else: ?>
                    <span style="color:#16A34A; font-weight:700; font-size:11px; display:inline-flex; align-items:center; gap:3px;">
                      <i class="bi bi-patch-check-fill"></i> Terverifikasi
                    </span>
                  <?php endif; ?>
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
      Menampilkan <strong id="visiblePayCount" style="color:#1E293B;"><?= count($payments) ?></strong> dari <strong style="color:#1E293B;"><?= count($payments) ?></strong> transaksi
    </div>
    <div>
      <span>Verifikasi otomatis meng-upgrade akun pengguna menjadi Member & menerbitkan nomor anggota.</span>
    </div>
  </div>
</div>

<!-- =========================================================================
     PAYMENT DETAILS MODAL (Interactive, Modern, Responsive)
     ========================================================================= -->
<div class="pay-modal-backdrop" id="paymentDetailModal" onclick="handlePayModalBackdropClick(event)">
  <div class="pay-modal-card" id="payModalCard">
    <!-- Modal Header -->
    <div class="pay-modal-header">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi bi-receipt"></i>
        </div>
        <div>
          <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;" id="modalInvoiceNo">
            Detail Invoice Transaksi
          </h3>
          <span id="modalPayStatusBadge" class="badge" style="background:#FEF3C7; color:#B45309; font-size:10px; margin-top:2px;">
            PENDING
          </span>
        </div>
      </div>
      <button type="button" onclick="closePayModal()" style="background:none; border:none; font-size:22px; color:#64748B; cursor:pointer; padding:4px 8px; border-radius:6px; line-height:1;" title="Tutup Modal">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <!-- Modal Body -->
    <div class="pay-modal-body">
      <!-- Invoice Amount Banner -->
      <div style="display:flex; justify-content:space-between; align-items:center; background:#F8FAFC; border:1px solid #E2E8F0; padding:18px 20px; border-radius:12px; margin-bottom:18px; flex-wrap:wrap; gap:10px;">
        <div>
          <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Tagihan Pembayaran</div>
          <div id="modalPayAmount" style="font-size:24px; font-weight:800; color:#0B3A82; line-height:1.2; margin-top:3px;">
            Rp 0
          </div>
        </div>
        <div>
          <span id="modalPayMethodBadge" class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:12px; padding:6px 12px; font-weight:800;">
            <i class="bi bi-qr-code me-1"></i>QRIS SETTLEMENT
          </span>
        </div>
      </div>

      <!-- User & Billing Info Grid -->
      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:16px; margin-bottom:18px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:14px;">
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Pembayar (User)</div>
            <div id="modalUserName" style="font-weight:700; color:#1E293B; margin-top:2px;"></div>
            <div id="modalUserEmail" style="font-size:12px; color:#64748B;"></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Paket / Uraian</div>
            <div id="modalPayTier" style="font-weight:700; color:#0B57D0; margin-top:2px;"></div>
            <div id="modalPayDesc" style="font-size:12px; color:#64748B;"></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Tanggal Terbit Invoice</div>
            <div id="modalPayCreatedAt" style="font-weight:600; color:#1E293B; margin-top:2px;"></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Waktu Pelunasan</div>
            <div id="modalPayPaidAt" style="font-weight:600; color:#059669; margin-top:2px;"></div>
          </div>
        </div>
      </div>

      <!-- Proof Section -->
      <div id="modalProofSection">
        <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:8px;">Bukti Pembayaran / Settlement</div>
        <div id="modalProofContent" style="background:#F8FAFC; border:1px solid #E2E8F0; padding:14px; border-radius:10px;">
          <!-- Injected via JS -->
        </div>
      </div>
    </div>

    <!-- Modal Footer -->
    <div class="pay-modal-footer">
      <div id="modalActionForms" style="display:flex; gap:8px; align-items:center;">
        <form id="modalVerifyForm" action="<?= BASE_URL ?>admin/payments" method=POST" style="display:inline; margin:0;" onsubmit="return confirm('Verifikasi dan aktifkan keanggotaan pengguna ini?');">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="verify">
          <input type="hidden" id="modalVerifyId" name="id" value="">
          <button type="submit" class="admin-btn admin-btn-primary admin-btn-sm" style="background:#16A34A; border-color:#16A34A;">
            <i class="bi bi-check-lg"></i> Verifikasi Pembayaran
          </button>
        </form>

        <form id="modalRejectForm" action="<?= BASE_URL ?>admin/payments" method=POST" style="display:inline; margin:0;" onsubmit="return confirm('Tolak transaksi pembayaran ini?');">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="reject">
          <input type="hidden" id="modalRejectId" name="id" value="">
          <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm">
            <i class="bi bi-x-lg"></i> Tolak
          </button>
        </form>
      </div>

      <button type="button" onclick="closePayModal()" class="admin-btn admin-btn-secondary admin-btn-sm">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- JavaScript for Live Filter & Modal Details -->
<script>
function filterPaymentsTable() {
  var searchVal = (document.getElementById('paySearchInput')?.value || '').toLowerCase();
  var statusVal = (document.getElementById('payStatusSelect')?.value || '').toLowerCase();
  var methodVal = (document.getElementById('payMethodSelect')?.value || '').toLowerCase();

  var rows = document.querySelectorAll('.pay-row');
  var visibleCount = 0;

  rows.forEach(function(row) {
    var text = row.innerText.toLowerCase();
    var rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
    var rowMethod = (row.getAttribute('data-method') || '').toLowerCase();

    var matchSearch = !searchVal || text.indexOf(searchVal) !== -1;
    var matchStatus = !statusVal || rowStatus === statusVal;
    var matchMethod = !methodVal || rowMethod.indexOf(methodVal) !== -1;

    if (matchSearch && matchStatus && matchMethod) {
      row.style.display = '';
      visibleCount++;
    } else {
      row.style.display = 'none';
    }
  });

  var countEl = document.getElementById('visiblePayCount');
  if (countEl) {
    countEl.innerText = visibleCount;
  }
}

function openPayModal(data) {
  if (!data) return;

  // Header & Invoice Info
  document.getElementById('modalInvoiceNo').innerText = 'Invoice #' + (data.invoice_no || '-');
  document.getElementById('modalPayAmount').innerText = 'Rp ' + (data.amount || '0');
  document.getElementById('modalPayMethodBadge').innerText = (data.payment_method || 'QRIS') + ' SETTLEMENT';

  // Status Badge
  var badge = document.getElementById('modalPayStatusBadge');
  badge.innerText = (data.status || 'PENDING').toUpperCase();
  if (data.status === 'Verified' || data.status === 'Paid') {
    badge.style.background = '#DCFCE7';
    badge.style.color = '#15803D';
  } else if (data.status === 'Pending') {
    badge.style.background = '#FEF3C7';
    badge.style.color = '#B45309';
  } else {
    badge.style.background = '#FEE2E2';
    badge.style.color = '#B91C1C';
  }

  // Grid Values
  document.getElementById('modalUserName').innerText = data.user_name || '-';
  document.getElementById('modalUserEmail').innerText = data.user_email || '-';
  document.getElementById('modalPayTier').innerText = data.tier_name || 'Membership INI';
  document.getElementById('modalPayDesc').innerText = data.description || 'Iuran Keanggotaan';
  document.getElementById('modalPayCreatedAt').innerText = data.created_at || '-';
  document.getElementById('modalPayPaidAt').innerText = data.paid_at || '-';

  // Proof content rendering
  var proofContainer = document.getElementById('modalProofContent');
  if (data.proof_file && data.proof_file.trim() !== '') {
    if (data.proof_file.indexOf('qris_instant') !== -1) {
      proofContainer.innerHTML = '<div style="display:flex; align-items:center; gap:10px; color:#1D4ED8;"><i class="bi bi-patch-check-fill" style="font-size:22px;"></i><div><strong>QRIS Real-Time Settlement</strong><div style="font-size:12px; color:#64748B;">Transaksi diselesaikan melalui QRIS Payment Gateway secara otomatis.</div></div></div>';
    } else {
      var proofUrl = (data.proof_file.indexOf('http') === 0) ? data.proof_file : '<?= BASE_URL ?>uploads/proofs/' + encodeURIComponent(data.proof_file);
      proofContainer.innerHTML = '<div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;"><div><div style="font-weight:700; color:#1E293B;"><i class="bi bi-file-earmark-check text-success me-1"></i>Berkas Bukti Transfer Terlampir</div><div style="font-size:12px; color:#64748B;">' + data.proof_file + '</div></div><a href="' + proofUrl + '" target="_blank" class="admin-btn admin-btn-primary admin-btn-sm"><i class="bi bi-box-arrow-up-right"></i> Buka / Unduh Berkas</a></div>';
    }
  } else {
    proofContainer.innerHTML = '<div style="color:#64748B; font-size:12.5px;"><i class="bi bi-info-circle me-1 text-primary"></i>Pengguna belum mengunggah struk bukti transfer atau pembayaran sedang diproses.</div>';
  }

  // Action form IDs
  document.getElementById('modalVerifyId').value = data.id || '';
  document.getElementById('modalRejectId').value = data.id || '';

  var actionForms = document.getElementById('modalActionForms');
  if (data.status === 'Verified') {
    actionForms.style.display = 'none';
  } else {
    actionForms.style.display = 'flex';
  }

  // Show Modal
  var modal = document.getElementById('paymentDetailModal');
  modal.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closePayModal() {
  var modal = document.getElementById('paymentDetailModal');
  if (modal) {
    modal.classList.remove('show');
    document.body.style.overflow = '';
  }
}

function handlePayModalBackdropClick(event) {
  if (event.target && event.target.id === 'paymentDetailModal') {
    closePayModal();
  }
}

// Keyboard escape listener to close modal
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closePayModal();
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
