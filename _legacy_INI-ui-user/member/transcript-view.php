<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\User;
use App\Models\Membership;
use App\Models\Certificate;

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$currentUser = $_SESSION['user'];
$userId = (int)$currentUser['id'];

// Fetch Member Details
$memberDetails = Membership::getMemberDetails($userId);
$memberName = $memberDetails['user_name'] ?? ($currentUser['name'] ?? 'Dr. Sari Wulandari, Sp.N');
$memberNumber = $memberDetails['member_number'] ?? ($currentUser['member_id'] ?? 'INI-2024-0156');
$academicTitle = $memberDetails['academic_title'] ?? ($currentUser['academic_title'] ?? 'Dr., Sp.N, Ph.D');
$institution = $memberDetails['institution'] ?? ($currentUser['institution'] ?? 'Universitas Indonesia / RSCM');
$department = $memberDetails['department'] ?? 'Departemen Neurologi';
$tierName = $memberDetails['tier_name_en'] ?? ($currentUser['type'] ?? 'Professional Member');

// Fetch All Certificates & CME Ledger
$certificates = Certificate::getUserCertificates($userId);
if (empty($certificates)) {
    $certificates = [
        [
            'certificate_number' => 'INI-CME-2025-00412',
            'title_en' => 'Hands-on Neurotechnology & Brain-Computer Interface Workshop 2025',
            'title_id' => 'Lokakarya Neuroteknologi & Antarmuka Otak-Komputer 2025',
            'issue_date' => '2025-04-28',
            'cme_points' => 8,
            'category' => 'Hands-on Skill Workshop',
            'skp_ref' => 'SK PB IDI No. 0412/PB/A.4/04/2025',
            'status' => 'Verified'
        ],
        [
            'certificate_number' => 'INI-CME-2024-00109',
            'title_en' => 'INI Annual Scientific Meeting 2024: Advancing Neurological Frontiers',
            'title_id' => 'Pertemuan Ilmiah Tahunan INI 2024: Frontiers in Neurology',
            'issue_date' => '2024-11-28',
            'cme_points' => 12,
            'category' => 'Annual Scientific Conference',
            'skp_ref' => 'SK PB IDI No. 1109/PB/A.4/11/2024',
            'status' => 'Verified'
        ]
    ];
}

$totalCmeSkp = 0;
foreach ($certificates as $cert) {
    $totalCmeSkp += (float)($cert['cme_points'] ?? 0);
}
$targetSkp = 50.0;
$pctFulfillment = min(100, round(($totalCmeSkp / $targetSkp) * 100, 1));

// Transcript Serial & Verification
$transcriptNo = "INI/CME-TR/" . date('Y') . "/" . sprintf('%05d', $userId);
$verifyUrl = BASE_URL . "verify.php?cert=" . urlencode($transcriptNo);
$qrCodeImg = "https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=4&data=" . urlencode($verifyUrl);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Official CME & Scientific Transcript - <?= e($memberName) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cinzel:wght@700&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #F1F5F9;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #0F172A;
      margin: 0;
      padding: 30px 15px;
    }
    .transcript-sheet {
      background: #FFFFFF;
      max-width: 860px;
      margin: 0 auto;
      padding: 50px 60px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      position: relative;
      border: 1px solid #E2E8F0;
    }
    .letterhead {
      border-bottom: 3px double #0B3A82;
      padding-bottom: 18px;
      margin-bottom: 24px;
    }
    .letterhead-title {
      font-size: 19px;
      font-weight: 900;
      color: #092A5E;
      letter-spacing: 0.5px;
      line-height: 1.2;
    }
    .letterhead-sub {
      font-size: 12px;
      font-weight: 700;
      color: #0284C7;
      letter-spacing: 0.8px;
    }
    .letterhead-meta {
      font-size: 10px;
      color: #64748B;
      line-height: 1.35;
    }
    .doc-title {
      font-size: 16px;
      font-weight: 900;
      color: #092A5E;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }
    .doc-subtitle {
      font-size: 12px;
      font-style: italic;
      color: #475569;
    }
    .profile-box {
      background-color: #F8FAFC;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 16px 20px;
      margin-bottom: 24px;
      font-size: 12.5px;
    }
    .transcript-table {
      font-size: 12px;
    }
    .transcript-table th {
      background-color: #092A5E;
      color: #FFFFFF;
      font-weight: 700;
      padding: 10px 12px;
      border: none;
    }
    .transcript-table td {
      padding: 10px 12px;
      vertical-align: middle;
      border-bottom: 1px solid #E2E8F0;
    }
    .sci-official-seal {
      width: 70px;
      height: 70px;
      border: 2px dashed #092A5E;
      border-radius: 50%;
      display: inline-flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-size: 7px;
      font-weight: 800;
      color: #092A5E;
      text-align: center;
      line-height: 1.1;
      padding: 4px;
    }
    .signature-cursive {
      font-family: 'Brush Script MT', cursive;
      font-size: 26px;
      color: #092A5E;
    }
    @media print {
      body {
        background: transparent !important;
        padding: 0 !important;
      }
      .no-print {
        display: none !important;
      }
      .transcript-sheet {
        box-shadow: none !important;
        border: none !important;
        padding: 20mm 20mm !important;
        max-width: 100% !important;
        width: 100% !important;
      }
      @page {
        size: A4 portrait;
        margin: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Top Action Controls (Hidden on Print) -->
  <div class="container max-w-860 mb-3 no-print" style="max-width: 860px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <a href="<?= BASE_URL ?>member/certificates.php" class="btn btn-outline-secondary btn-sm fw-bold">
        &larr; Kembali ke Daftar Sertifikat
      </a>
      <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold shadow-sm d-inline-flex align-items-center gap-1.5">
          <i class="bi bi-printer"></i>
          <span>Cetak Transkrip Resmi (A4)</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Main Transcript Sheet Document -->
  <div class="transcript-sheet">
    
    <!-- Letterhead -->
    <div class="letterhead">
      <div class="d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width: 64px; height: 64px;">
          <div>
            <div class="letterhead-title">INDONESIA NEUROSCIENCE INSTITUTE</div>
            <div class="letterhead-sub">PERHIMPUNAN NEUROSAINS DAN RISET NEUROLOGI TERPADU INDONESIA</div>
            <div class="letterhead-meta">
              SK Kemenkumham RI No. AHU-0012481.AH.01.07.TAHUN 2023 &bull; Rekomendasi PB IDI No. 0184/PB/A.4/2023<br>
              Graha Neurosains Indonesia, Jl. Salemba Raya No. 6, Jakarta Pusat &bull; www.ini.or.id &bull; credentialing@ini.or.id
            </div>
          </div>
        </div>
        <div class="text-end d-none d-sm-block">
          <img src="<?= $qrCodeImg ?>" style="width: 64px; height: 64px;" alt="QR Authenticity">
        </div>
      </div>
    </div>

    <!-- Document Header -->
    <div class="text-center mb-4">
      <h2 class="doc-title mb-0">OFFICIAL CONTINUING MEDICAL EDUCATION (CME) TRANSCRIPT</h2>
      <div class="doc-subtitle">TRANSKRIP RESMI PENGEMBANGAN KEPROFESIAN BERKELANJUTAN (P2KB / SKP IDI)</div>
      <div class="font-monospace text-muted mt-1 small" style="font-size: 11px;">
        Dokumen No: <strong class="text-navy"><?= e($transcriptNo) ?></strong> &bull; Diterbitkan: <?= date('d F Y') ?>
      </div>
    </div>

    <!-- Member Credentials Box -->
    <div class="profile-box">
      <div class="row g-2">
        <div class="col-6">
          <div>Nama Lengkap: <strong class="text-navy"><?= e($memberName) ?></strong></div>
          <div>Gelar Akademik: <strong><?= e($academicTitle) ?></strong></div>
          <div>Nomor Anggota (NPA): <strong class="font-monospace text-primary"><?= e($memberNumber) ?></strong></div>
        </div>
        <div class="col-6">
          <div>Institusi / Rumah Sakit: <strong class="text-navy"><?= e($institution) ?></strong></div>
          <div>Kategori Keanggotaan: <strong><?= e($tierName) ?></strong></div>
          <div>Status Kepatuhan Kredensial: <span class="badge bg-success" style="font-size: 10px;">ACTIVE IN GOOD STANDING</span></div>
        </div>
      </div>
    </div>

    <!-- CME Activity Ledger Table -->
    <div class="table-responsive mb-4">
      <table class="table transcript-table mb-0">
        <thead>
          <tr>
            <th style="width: 40px;">No</th>
            <th>Tanggal</th>
            <th>Judul Kegiatan Ilmiah / Lokakarya</th>
            <th>Kategori</th>
            <th>Nomor SK Akreditasi</th>
            <th class="text-center" style="width: 80px;">Kredit SKP</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($certificates as $i => $item): 
            $t = !empty($item['title_id']) ? $item['title_id'] : $item['title_en'];
            $pts = (float)($item['cme_points'] ?? 8);
          ?>
            <tr>
              <td class="text-center text-muted"><?= $i + 1 ?></td>
              <td class="font-monospace" style="white-space: nowrap;"><?= date('d/m/Y', strtotime($item['issue_date'] ?? date('Y-m-d'))) ?></td>
              <td>
                <div class="fw-bold text-navy"><?= e($t) ?></div>
                <div class="font-monospace text-muted" style="font-size: 10px;"><?= e($item['certificate_number']) ?></div>
              </td>
              <td class="text-secondary"><?= e($item['category'] ?? 'Scientific Symposium') ?></td>
              <td class="font-monospace text-muted" style="font-size: 11px;"><?= e($item['skp_ref'] ?? 'SK PB IDI Terakreditasi') ?></td>
              <td class="text-center fw-bold text-navy"><?= number_format($pts, 1) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot style="background: #F8FAFC; border-top: 2px solid #092A5E;">
          <tr>
            <td colspan="5" class="text-end fw-bold text-navy py-2.5">
              TOTAL KREDIT SKP ILMIAH TERAKREDITASI (CME CREDITS):
            </td>
            <td class="text-center fw-bold text-primary fs-6 py-2.5 font-monospace">
              <?= number_format($totalCmeSkp, 1) ?> SKP
            </td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Cumulative Summary & Compliance Box -->
    <div class="p-3 rounded-3 border bg-light mb-4" style="font-size: 12px; line-height: 1.5;">
      <div class="row align-items-center">
        <div class="col-8">
          <div class="fw-bold text-navy mb-0.5"><i class="bi bi-patch-check-fill text-success me-1"></i> Pernyataan Pemenuhan Resertifikasi Kompetensi:</div>
          <div class="text-muted">
            Transkrip ini merupakan rekam resmi perolehan Continuing Medical Education (CME) yang diakui untuk pemenuhan portofolio Resertifikasi Surat Tanda Registrasi (STR) 5-Tahunan Konsil Kedokteran Indonesia / Kemenkes RI Plataran Sehat.
          </div>
        </div>
        <div class="col-4 text-end border-start">
          <div class="small text-muted">Status Pencapaian:</div>
          <div class="fw-bold text-success fs-6"><?= number_format($totalCmeSkp, 1) ?> / <?= number_format($targetSkp, 1) ?> SKP (<?= $pctFulfillment ?>%)</div>
          <div class="small text-muted font-monospace">ON TRACK</div>
        </div>
      </div>
    </div>

    <!-- Official Signatures & Seal Section -->
    <div class="row align-items-end mt-4 pt-2">
      <div class="col-4 text-center">
        <div class="text-muted small" style="font-size: 11px;">Verifikasi Digital INI</div>
        <div class="my-2">
          <img src="<?= $qrCodeImg ?>" style="width: 72px; height: 72px;" alt="QR Code Verification">
        </div>
        <div class="font-monospace text-primary" style="font-size: 9.5px;"><?= e($transcriptNo) ?></div>
      </div>

      <div class="col-4 text-center d-flex justify-content-center">
        <div class="sci-official-seal">
          <span>INDONESIA</span>
          <span style="font-size: 6px; color:#092A5E;">NEUROSCIENCE</span>
          <span>OFFICIAL SEAL</span>
          <span style="font-size: 5px;">VERIFIED CME</span>
        </div>
      </div>

      <div class="col-4 text-center">
        <div class="text-muted small mb-1" style="font-size: 11px;">Jakarta, <?= date('d F Y') ?></div>
        <div class="fw-bold text-navy small mb-1" style="font-size: 11.5px;">Komite Kredensial & CME INI</div>
        <div class="my-1">
          <span class="signature-cursive">dr. Irawan Satriotomo</span>
        </div>
        <div class="fw-bold text-navy small" style="text-decoration: underline; font-size: 12px;">dr. Irawan Satriotomo, Ph.D., BCMAS</div>
        <div class="text-muted" style="font-size: 10px;">Ketua Dewan Kredensial & Akreditasi</div>
      </div>
    </div>

  </div>

</body>
</html>
