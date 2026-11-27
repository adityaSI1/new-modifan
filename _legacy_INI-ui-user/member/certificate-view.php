<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Certificate;

$code = trim($_GET['code'] ?? 'INI-CERT-2025-00412');
$cert = Certificate::findByCode($code);

if (!$cert) {
    // Demo fallback
    $cert = [
        'certificate_number' => $code,
        'recipient_name' => 'Dr. Sari Wulandari, Sp.N, Ph.D',
        'title_en' => 'Hands-on Neurotechnology & Brain-Computer Interface Workshop 2025',
        'title_id' => 'Lokakarya Neuroteknologi & Antarmuka Otak-Komputer 2025',
        'issue_date' => '2025-04-28',
        'cme_points' => 8,
        'verify_code' => $code
    ];
}

$certCode = $cert['verify_code'] ?? ($cert['certificate_number'] ?? $code);
$recipientName = $cert['recipient_name'] ?? ($cert['user_name'] ?? ($cert['full_name'] ?? 'Dr. Sari Wulandari, Sp.N, Ph.D'));
$certTitle = !empty($cert['title_id']) ? $cert['title_id'] : ($cert['title_en'] ?? ($cert['event_title_id'] ?? ($cert['event_title_en'] ?? 'Lokakarya Neuroteknologi & Antarmuka Otak-Komputer 2025')));
$cmePoints = $cert['cme_points'] ?? 8;
$issueDateFormatted = !empty($cert['issue_date']) ? date('d F Y', strtotime($cert['issue_date'])) : date('d F Y');
$verifyUrl = BASE_URL . "verify.php?cert=" . urlencode($certCode);
?>
<!DOCTYPE html>
<html lang="<?= e($current_lang ?? 'en') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sertifikat Resmi - <?= e($certCode) ?></title>
  <!-- Bootstrap 5 CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/member.css">
  <style>
    body {
      background: #E2E8F0;
      padding: 40px 20px;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    .cert-container {
      max-width: 960px;
      margin: 0 auto;
      background: #FFFFFF;
      border: 12px double #0B3A82;
      padding: 50px 60px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.15);
      position: relative;
      text-align: center;
    }
    .cert-container::before {
      content: '';
      position: absolute;
      top: 8px; left: 8px; right: 8px; bottom: 8px;
      border: 1.5px solid #D97706;
      pointer-events: none;
    }
    .cert-signatures-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #E2E8F0;
    }
    @media (max-width: 680px) {
      body {
        padding: 16px 8px;
      }
      .cert-container {
        padding: 24px 14px;
        border-width: 6px;
      }
      .cert-container h1 {
        font-size: 22px !important;
      }
      .cert-container h2 {
        font-size: 18px !important;
      }
      .cert-signatures-row {
        flex-direction: column !important;
        align-items: center !important;
        gap: 20px !important;
      }
      .cert-signatures-row > div {
        width: 100% !important;
      }
    }
    @media print {
      * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      body { background: #fff; padding: 0; }
      .no-print { display: none !important; }
      .cert-container { border: 10px double #0B3A82; box-shadow: none; margin: 0; width: 100%; max-width: 100%; }
    }
  </style>
</head>
<body>

  <!-- Floating Print Controls -->
  <div class="no-print" style="max-width:960px; margin:0 auto 20px; display:flex; justify-content:space-between; align-items:center;">
    <a href="<?= BASE_URL ?>member/certificates.php" style="color:var(--navy); font-weight:700; text-decoration:none;">
      &larr; Kembali ke Portal Anggota
    </a>
    <button onclick="window.print()" class="btn btn-primary" style="padding:10px 20px; font-weight:700;">
      &#128424; Cetak / Unduh PDF Sertifikat
    </button>
  </div>

  <!-- Academic Certificate Document -->
  <div class="cert-container">
    <!-- Header: Logo & Title -->
    <div style="display:flex; justify-content:center; align-items:center; gap:16px; margin-bottom:16px;">
      <img src="<?= BASE_URL ?>assets/images/logo.svg" style="width:64px; height:64px;">
      <div style="text-align:left;">
        <div style="font-size:22px; font-weight:900; color:#0B3A82; letter-spacing:0.5px; line-height:1.1;">
          INDONESIA NEUROSCIENCE INSTITUTE
        </div>
        <div style="font-size:11.5px; color:#64748B; font-weight:700; letter-spacing:1px; text-transform:uppercase;">
          LEMBAGA ILMIAH NEUROSAINS INDONESIA &bull; CENTRAL SECRETARIAT
        </div>
      </div>
    </div>

    <div style="margin:24px 0 16px;">
      <span style="font-size:12px; font-weight:800; letter-spacing:3px; color:#D97706; text-transform:uppercase;">
        SERTIFIKAT AKREDITASI ILMIAH RESMI
      </span>
      <h1 style="font-size:32px; font-weight:900; color:#0B3A82; margin:6px 0; font-family:Georgia, serif; letter-spacing:1px;">
        CERTIFICATE OF ACHIEVEMENT
      </h1>
      <div style="font-size:12px; color:#64748B; font-family:monospace;">
        Nomor Sertifikat: <strong><?= e($certCode) ?></strong>
      </div>
    </div>

    <p style="font-size:14px; color:#475569; margin-bottom:12px; font-style:italic;">
      Diberikan dengan hormat kepada / Proudly awarded to:
    </p>

    <!-- Recipient Name -->
    <h2 style="font-size:28px; font-weight:800; color:#0F172A; text-decoration:underline; text-decoration-color:#D97706; text-underline-offset:8px; margin-bottom:20px; font-family:Georgia, serif;">
      <?= e($recipientName) ?>
    </h2>

    <p style="font-size:14px; color:#334155; max-width:680px; margin:0 auto 24px; line-height:1.6;">
      Atas partisipasi dan dedikasi aktif dalam kegiatan ilmiah tingkat lanjut yang diselenggarakan oleh Indonesia Neuroscience Institute:
    </p>

    <!-- Event Title & CME Accreditation -->
    <div style="background:#F0F9FF; border:1px solid #BAE6FD; padding:16px 24px; border-radius:8px; display:inline-block; margin-bottom:28px;">
      <h3 style="font-size:18px; font-weight:800; color:#0369A1; margin-bottom:4px;">
        "<?= e($certTitle) ?>"
      </h3>
      <div style="font-size:12px; color:#0284C7; font-weight:700;">
        Terakreditasi Ikatan Dokter Indonesia (IDI) Sebesar <?= e($cmePoints) ?> SKP CME Points &bull; Tanggal: <?= $issueDateFormatted ?>
      </div>
    </div>

    <!-- Signatures & Live Verifier QR -->
    <div class="cert-signatures-row">
      <!-- Signee 1: President -->
      <div style="text-align:center; width:220px;">
        <div style="font-family:'Brush Script MT', cursive; font-size:26px; color:#0B3A82; margin-bottom:4px;">
          dr. Irawan Satriotomo
        </div>
        <div style="border-top:1.5px solid #0F172A; padding-top:4px; font-size:12px; font-weight:800; color:#0F172A;">
          dr. Irawan Satriotomo, Ph.D., BCMAS
        </div>
        <div style="font-size:11px; color:#64748B;">President of INI</div>
      </div>

      <!-- Center: Official Seal & QR -->
      <div style="text-align:center;">
        <a href="<?= $verifyUrl ?>" target="_blank" style="text-decoration:none;">
          <img src="<?= BASE_URL ?>assets/images/qr-code.svg" style="width:78px; height:78px; border:1px solid #CBD5E1; padding:2px; background:#fff; border-radius:4px;">
          <div style="font-size:10px; font-weight:800; color:#0284C7; margin-top:4px;">
            PINDAI UNTUK VERIFIKASI RESMI
          </div>
        </a>
      </div>

      <!-- Signee 2: Secretary General -->
      <div style="text-align:center; width:220px;">
        <div style="font-family:'Brush Script MT', cursive; font-size:26px; color:#0B3A82; margin-bottom:4px;">
          dr. Farhan Malik
        </div>
        <div style="border-top:1.5px solid #0F172A; padding-top:4px; font-size:12px; font-weight:800; color:#0F172A;">
          dr. Farhan Malik, Sp.N
        </div>
        <div style="font-size:11px; color:#64748B;">Secretary General</div>
      </div>
    </div>
  </div>

</body>
</html>
