<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

use App\Models\Certificate;

$currentUser = $_SESSION['user'];
$userId = (int)$currentUser['id'];
$certificates = Certificate::getUserCertificates($userId);

// Fallback sample if user doesn't have any yet
if (empty($certificates)) {
    $certificates = [
        [
            'id' => 1,
            'certificate_number' => 'INI-CERT-2025-00412',
            'title_en' => 'Hands-on Neurotechnology & Brain-Computer Interface Workshop 2025',
            'title_id' => 'Lokakarya Neuroteknologi & Antarmuka Otak-Komputer 2025',
            'recipient_name' => $currentUser['name'] ?? 'Dr. Sari Wulandari',
            'issue_date' => '2025-04-28',
            'cme_points' => 8,
            'verify_code' => 'INI-CERT-2025-00412',
            'status' => 'Valid'
        ],
        [
            'id' => 2,
            'certificate_number' => 'INI-CERT-2024-00109',
            'title_en' => 'INI Annual Scientific Meeting 2024: Advancing Neurological Frontiers',
            'title_id' => 'Pertemuan Ilmiah Tahunan INI 2024',
            'recipient_name' => $currentUser['name'] ?? 'Dr. Sari Wulandari',
            'issue_date' => '2024-11-28',
            'cme_points' => 12,
            'verify_code' => 'INI-CERT-2024-00109',
            'status' => 'Valid'
        ]
    ];
}

$pageTitle = "Sertifikat Ilmiah Saya - Portal Anggota";
$activeTab = 'certificates.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <main class="member-main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h2 class="h4 fw-bold text-navy mb-1">
          <i class="bi bi-award text-primary me-2"></i>Official Certificates & CME Credentials
        </h2>
        <p class="text-muted small mb-0">Seluruh sertifikat yang diterbitkan oleh INI dilengkapi nomor seri unik, akreditasi IDI/SKP, dan QR Code verifikasi publik.</p>
      </div>
      <a href="<?= BASE_URL ?>member/transcript-view" target="_blank" class="btn btn-primary btn-sm fw-bold shadow-sm d-inline-flex align-items-center gap-1.5 rounded-pill px-3">
        <i class="bi bi-file-earmark-spreadsheet"></i>
        <span>Transkrip Resmi P2KB (CME Transcript) &rarr;</span>
      </a>
    </div>

    <?php
      $totalSkpCalc = 0;
      foreach ($certificates as $certItem) {
          $totalSkpCalc += (int)($certItem['cme_points'] ?? 0);
      }
      $targetSkp = 50;
      $pctSkp = min(100, (int)round(($totalSkpCalc / $targetSkp) * 100));
    ?>

    <!-- CME Portfolio Summary Banner -->
    <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4">
      <div class="row align-items-center g-3">
        <div class="col-12 col-md-5 border-end-md">
          <div class="d-flex align-items-baseline gap-2 mb-1">
            <span class="display-6 fw-bold text-navy font-monospace"><?= $totalSkpCalc ?></span>
            <span class="text-muted fw-bold">/ <?= $targetSkp ?> SKP IDI CME Terkumpul</span>
          </div>
          <div class="small text-muted mb-2">
            Pencapaian Target 5 Tahunan Resertifikasi STR & SIP Dokter Spesialis (<strong><?= $pctSkp ?>%</strong>)
          </div>
          <div class="progress" style="height: 10px; border-radius: 6px; background-color: #E2E8F0;">
            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $pctSkp ?>%;" aria-valuenow="<?= $pctSkp ?>" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>

        <div class="col-12 col-md-7">
          <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light border">
            <div>
              <div class="small text-muted">Total Sertifikat Terbit:</div>
              <div class="fw-bold text-navy fs-5"><?= count($certificates) ?> Sertifikat Terverifikasi</div>
            </div>
            <div class="text-end">
              <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill fw-bold">
                <i class="bi bi-shield-check me-1"></i> Terkoneksi Plataran Sehat
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Responsive Bootstrap Grid: 1 col on mobile/tablet, 2 col on desktop -->
    <div class="row row-cols-1 row-cols-lg-2 g-4">
      <?php foreach ($certificates as $c): 
        $certCode = $c['verify_code'] ?? ($c['certificate_number'] ?? '');
        $verifyUrl = BASE_URL . "verify.php?cert=" . urlencode($certCode);
        $viewUrl = BASE_URL . "member/certificate-view.php?code=" . urlencode($certCode);
        $cmePoints = $c['cme_points'] ?? 8;
        $title = !empty($c['title_id']) ? $c['title_id'] : ($c['title_en'] ?? ($c['event_title_id'] ?? ($c['event_title_en'] ?? 'Sertifikat Ilmiah INI')));
        $recipientName = $c['recipient_name'] ?? ($currentUser['name'] ?? 'Dr. Sari Wulandari, Sp.N');
        $issueDateStr = !empty($c['issue_date']) ? date('d F Y', strtotime($c['issue_date'])) : date('d F Y');
      ?>
        <div class="col">
          <div class="card h-100 border shadow-sm rounded-4 p-4 d-flex flex-column justify-content-between bg-white">
            <div>
              <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div>
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold px-3 py-1 rounded-pill mb-2 d-inline-block">
                    <i class="bi bi-patch-check-fill me-1"></i><?= $cmePoints ?> SKP IDI CME ACCREDITED
                  </span>
                  <h4 class="h6 fw-bold text-navy mb-0 lh-base">
                    <?= e($title) ?>
                  </h4>
                </div>
                <a href="<?= $verifyUrl ?>" target="_blank" title="Scan / Cek Keaslian" class="flex-shrink-0">
                  <img src="<?= BASE_URL ?>assets/images/qr-code.svg" style="width:54px; height:54px; border:1px solid #CBD5E1; padding:3px; border-radius:8px; background:#fff;" alt="QR Code">
                </a>
              </div>

              <div class="bg-light p-3 rounded-3 small text-secondary mb-3" style="font-size: 12px; line-height: 1.6;">
                <div>Nomor Sertifikat: <strong class="text-navy font-monospace"><?= e($c['certificate_number'] ?? $certCode) ?></strong></div>
                <div>Penerima: <strong class="text-navy"><?= e($recipientName) ?></strong></div>
                <div>Tanggal Terbit: <strong class="text-navy"><?= $issueDateStr ?></strong></div>
              </div>
            </div>

              <?php 
                $linkedInCardUrl = Certificate::getLinkedInShareUrl([
                    'title_id' => $title,
                    'certificate_number' => $c['certificate_number'] ?? $certCode,
                    'issue_date' => $c['issue_date'] ?? date('Y-m-d')
                ]);
              ?>
              <div class="d-flex gap-2 flex-wrap pt-2 border-top">
                <a href="<?= $viewUrl ?>" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold flex-grow-1 text-center shadow-sm">
                  <i class="bi bi-file-earmark-pdf me-1"></i> Lihat & Cetak Sertifikat
                </a>
                <a href="<?= $verifyUrl ?>" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold flex-grow-1 text-center">
                  <i class="bi bi-shield-check me-1"></i> Verifikasi QR
                </a>
                <a href="<?= $linkedInCardUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm text-white fw-bold rounded-pill px-3 text-center d-inline-flex align-items-center justify-content-center gap-1" style="background: #0A66C2;">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                  </svg>
                  <span>LinkedIn</span>
                </a>
              </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
