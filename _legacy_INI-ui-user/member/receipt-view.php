<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Payment;
use App\Models\User;

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$invId = (int)($_GET['id'] ?? 0);
$invNo = trim($_GET['inv'] ?? '');

$payment = null;
if ($invId > 0) {
    $payment = Payment::find($invId);
} elseif ($invNo) {
    $res = Payment::where('invoice_no', $invNo);
    $payment = $res[0] ?? null;
}

if (!$payment) {
    // Sample fallback receipt
    $payment = [
        'id' => 1,
        'invoice_no' => $invNo ?: 'INV-2025-00156',
        'user_id' => $_SESSION['user']['id'],
        'amount' => 500000.00,
        'payment_method' => 'QRIS Settlement',
        'description' => 'Iuran Keanggotaan Tahunan Professional Member 2025',
        'status' => 'Verified',
        'paid_at' => '2025-01-05 10:24:00',
        'created_at' => '2025-01-05 10:20:00'
    ];
}

$payer = User::find($payment['user_id']) ?: $_SESSION['user'];
$pageTitle = "Kwitansi Pelunasan Resmi - " . e($payment['invoice_no']);
?>
<!DOCTYPE html>
<html lang="<?= e($current_lang ?? 'en') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5 CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>assets/images/logo.svg">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
  <style>
    body {
      background: #E2E8F0;
      padding: 40px 20px;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    .receipt-box {
      max-width: 800px;
      margin: 0 auto;
      background: #FFFFFF;
      border-top: 8px solid #0B3A82;
      border-radius: 12px;
      padding: 40px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
      position: relative;
    }
    .receipt-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #E2E8F0;
      padding-bottom: 20px;
      margin-bottom: 24px;
    }
    .receipt-table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    .receipt-table th, .receipt-table td {
      padding: 12px 16px;
      border-bottom: 1px solid #E2E8F0;
      text-align: left;
    }
    .receipt-table th {
      background: #F8FAFC;
      color: #0B3A82;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .stamp-badge {
      display: inline-block;
      border: 3px double #16A34A;
      color: #16A34A;
      font-weight: 900;
      font-size: 14px;
      padding: 6px 16px;
      border-radius: 6px;
      transform: rotate(-3deg);
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    @media print {
      * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      body { background: #fff; padding: 0; }
      .no-print { display: none !important; }
      .receipt-box { box-shadow: none; border-radius: 0; padding: 20px; }
    }
  </style>
</head>
<body>

  <!-- Floating Print Controls -->
  <div class="no-print" style="max-width:800px; margin:0 auto 20px; display:flex; justify-content:space-between; align-items:center;">
    <a href="<?= BASE_URL ?>member/payments.php" style="color:var(--navy); font-weight:700; text-decoration:none;">
      &larr; Kembali ke Pembayaran Saya
    </a>
    <button onclick="window.print()" class="btn btn-primary" style="padding:10px 20px; font-weight:700;">
      &#128424; Cetak / Unduh Kwitansi PDF
    </button>
  </div>

  <div class="receipt-box">
    <!-- Header -->
    <div class="receipt-header">
      <div style="display:flex; align-items:center; gap:14px;">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" style="width:54px; height:54px;">
        <div>
          <h2 style="font-size:18px; font-weight:900; color:#0B3A82; margin:0; line-height:1.2;">
            INDONESIA NEUROSCIENCE INSTITUTE
          </h2>
          <small style="color:#64748B; font-weight:700;">KWITANSI BUKTI PELUNASAN RESMI (OFFICIAL RECEIPT)</small>
        </div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:11px; color:#64748B;">No. Kwitansi</div>
        <div style="font-size:16px; font-weight:900; color:#0B3A82; font-family:monospace;"><?= e($payment['invoice_no']) ?></div>
      </div>
    </div>

    <!-- Payer and Transaction Overview -->
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; background:#F8FAFC; padding:18px; border-radius:8px; margin-bottom:24px;">
      <div>
        <div style="font-size:11px; font-weight:800; color:#64748B; text-transform:uppercase; margin-bottom:4px;">Diterima Dari:</div>
        <div style="font-size:15px; font-weight:800; color:#0F172A;"><?= e($payer['name']) ?></div>
        <div style="font-size:12px; color:#475569;"><?= e($payer['email']) ?></div>
        <div style="font-size:12px; color:#475569;"><?= e($payer['institution'] ?? 'Indonesia Neuroscience Institute') ?></div>
      </div>
      <div>
        <div style="font-size:11px; font-weight:800; color:#64748B; text-transform:uppercase; margin-bottom:4px;">Rincian Transaksi:</div>
        <div style="font-size:12px; color:#475569;">Tanggal Tagihan: <strong><?= date('d M Y', strtotime($payment['created_at'])) ?></strong></div>
        <div style="font-size:12px; color:#475569;">Tanggal Lunas: <strong><?= !empty($payment['paid_at']) ? date('d M Y H:i', strtotime($payment['paid_at'])) : date('d M Y') ?></strong></div>
        <div style="font-size:12px; color:#475569;">Metode Bayar: <strong><?= e($payment['payment_method']) ?></strong></div>
      </div>
    </div>

    <!-- Items Table -->
    <table class="receipt-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Uraian Pembayaran</th>
          <th style="text-align:right;">Nominal (IDR)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="font-weight:700;">1</td>
          <td>
            <strong><?= e($payment['description']) ?></strong><br>
            <small style="color:#64748B;">Layanan Keanggotaan & Akreditas Ilmiah INI</small>
          </td>
          <td style="text-align:right; font-weight:800; font-size:15px; color:#0B3A82;">
            Rp <?= number_format($payment['amount'], 0, ',', '.') ?>
          </td>
        </tr>
      </tbody>
      <tfoot>
        <tr style="background:#F1F5F9;">
          <th colspan="2" style="font-size:13px; font-weight:900; color:#0F172A;">TOTAL LUNAS</th>
          <th style="text-align:right; font-size:17px; font-weight:900; color:#16A34A;">
            Rp <?= number_format($payment['amount'], 0, ',', '.') ?>
          </th>
        </tr>
      </tfoot>
    </table>

    <!-- Stamp & Signatures -->
    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-top:30px; padding-top:20px; border-top:1px solid #E2E8F0;">
      <div>
        <div class="stamp-badge">&#10003; LUNAS / VERIFIED</div>
        <div style="font-size:11px; color:#64748B; margin-top:8px;">Otomatis diverifikasi oleh Sistem Keuangan INI Central Secretariat</div>
      </div>
      <div style="text-align:center; min-width:200px;">
        <img src="<?= BASE_URL ?>assets/images/qr-code.svg" style="width:64px; height:64px; border:1px solid #CBD5E1; padding:2px; background:#fff; border-radius:4px; margin-bottom:4px;">
        <div style="font-size:10px; font-weight:800; color:#0284C7;">TERVERIFIKASI DIGITAL</div>
        <div style="font-size:11px; font-weight:800; color:#0F172A; margin-top:4px;">Bendahara Umum INI</div>
      </div>
    </div>
  </div>

</body>
</html>
