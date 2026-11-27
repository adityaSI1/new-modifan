<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\User;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Certificate;

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$member = $_SESSION['user'];
$userId = (int)$member['id'];

// ============================================================================
// 1. POST ACTION HANDLER: PERPANJANGAN KEANGGOTAAN (MEMBERSHIP RENEWAL)
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'renew_membership') {
    if (!verify_csrf()) {
        $_SESSION['flash_error'] = "Token keamanan CSRF tidak valid. Harap muat ulang halaman.";
        header("Location: " . BASE_URL . "member/membership.php");
        exit;
    }

    $yearsToAdd = (int)($_POST['renewal_years'] ?? 1);
    if ($yearsToAdd < 1) $yearsToAdd = 1;
    if ($yearsToAdd > 5) $yearsToAdd = 5;

    $payMethod = $_POST['payment_option'] ?? 'qris_instant';
    $baseAnnualFee = 500000.00;
    $totalAmount = $baseAnnualFee * $yearsToAdd;
    if ($yearsToAdd >= 3) {
        $totalAmount = $totalAmount * 0.90; // Diskon 10% paket multi-tahun
    }

    $db = \App\Core\Database::getConnection();
    if ($db) {
        try {
            // Dapatkan member ID
            $mStmt = $db->prepare("SELECT id FROM members WHERE user_id = ?");
            $mStmt->execute([$userId]);
            $memberId = $mStmt->fetchColumn();

            if (!$memberId) {
                $memberNo = $_SESSION['user']['member_id'] ?? ('INI-' . date('Y') . '-' . sprintf('%04d', $userId));
                $stmtIns = $db->prepare("INSERT INTO members (user_id, member_number, full_name, qr_code_hash) VALUES (?, ?, ?, ?)");
                $stmtIns->execute([$userId, $memberNo, $_SESSION['user']['name'] ?? 'Member', $memberNo]);
                $memberId = (int)$db->lastInsertId();
            }

            // Dapatkan membership saat ini
            $msStmt = $db->prepare("SELECT * FROM memberships WHERE member_id = ? ORDER BY id DESC LIMIT 1");
            $msStmt->execute([$memberId]);
            $currentMs = $msStmt->fetch();

            $baseDate = date('Y-m-d');
            if ($currentMs && !empty($currentMs['expiry_date']) && strtotime($currentMs['expiry_date']) > time()) {
                $baseDate = $currentMs['expiry_date'];
            }
            $newExpiryDate = date('Y-m-d', strtotime("+$yearsToAdd year", strtotime($baseDate)));

            // Buat invoice resmi
            $invDesc = "Perpanjangan Iuran Keanggotaan INI ($yearsToAdd Tahun) - Masa Aktif s/d " . date('d M Y', strtotime($newExpiryDate));
            $createdInvId = Payment::createInvoice($userId, 1, $totalAmount, $invDesc);

            if ($payMethod === 'qris_instant') {
                if ($createdInvId) {
                    $upInv = $db->prepare("UPDATE payments SET status = 'Verified', paid_at = NOW(), payment_method = 'QRIS Instant' WHERE id = ?");
                    $upInv->execute([$createdInvId]);
                }
                if ($currentMs) {
                    $upMs = $db->prepare("UPDATE memberships SET expiry_date = ?, status = 'Active' WHERE id = ?");
                    $upMs->execute([$newExpiryDate, $currentMs['id']]);
                } else {
                    $insMs = $db->prepare("INSERT INTO memberships (member_id, membership_type_id, start_date, expiry_date, status) VALUES (?, 1, CURDATE(), ?, 'Active')");
                    $insMs->execute([$memberId, $newExpiryDate]);
                }

                $_SESSION['flash_success'] = "🎉 Pembayaran QRIS Berhasil! Masa aktif keanggotaan Anda telah berhasil diperpanjang $yearsToAdd tahun hingga " . date('d F Y', strtotime($newExpiryDate)) . ".";
            } else {
                $_SESSION['flash_success'] = "Tagihan perpanjangan sebesar Rp " . number_format($totalAmount, 0, ',', '.') . " berhasil diterbitkan. Silakan selesaikan pembayaran melalui Transfer Bank / QRIS.";
                header("Location: " . BASE_URL . "member/payments.php");
                exit;
            }
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = "Terjadi kendala saat memproses perpanjangan: " . $e->getMessage();
        }
    }

    header("Location: " . BASE_URL . "member/membership.php");
    exit;
}

// ============================================================================
// 2. POST ACTION HANDLER: PENGAJUAN NAIK TINGKAT KEANGGOTAAN (TIER UPGRADE)
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'request_upgrade') {
    if (!verify_csrf()) {
        $_SESSION['flash_error'] = "Token keamanan CSRF tidak valid.";
        header("Location: " . BASE_URL . "member/membership.php");
        exit;
    }

    $requestedTier = trim($_POST['requested_tier'] ?? 'Fellow of INI (FINI)');
    $strNumber = trim($_POST['str_number'] ?? '');
    $subspecialty = trim($_POST['subspecialty'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    if (!isset($_SESSION['upgrade_requests'])) {
        $_SESSION['upgrade_requests'] = [];
    }

    $_SESSION['upgrade_requests'][$userId] = [
        'user_id' => $userId,
        'requested_tier' => $requestedTier,
        'str_number' => $strNumber,
        'subspecialty' => $subspecialty,
        'reason' => $reason,
        'status' => 'Under Review',
        'submitted_at' => date('Y-m-d H:i:s')
    ];

    $_SESSION['flash_success'] = "Pengajuan kenaikan tingkat keanggotaan ke '" . e($requestedTier) . "' berhasil diajukan dan sedang dalam proses verifikasi Tim Kredensial Dewan Etik INI.";
    header("Location: " . BASE_URL . "member/membership.php");
    exit;
}

// ============================================================================
// 3. DATA FETCHING & FORMATTING
// ============================================================================
$pageTitle = "Kartu Anggota Digital & Kredensial Keanggotaan";
$activeTab = 'membership.php';
require_once __DIR__ . '/../includes/header.php';

// Flash Messages
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

// Sync User Avatar from DB if empty
if (empty($member['avatar'])) {
    $dbUser = User::find($userId);
    if ($dbUser && !empty($dbUser['avatar'])) {
        $_SESSION['user']['avatar'] = $dbUser['avatar'];
        $member['avatar'] = $dbUser['avatar'];
    }
}

// Fetch Deep Member Profile & Membership Details
$memberDetails = Membership::getMemberDetails($userId);

// Fallback & Formatting Values
$memberName = $memberDetails['user_name'] ?? ($member['name'] ?? 'Dr. Sari Wulandari, Sp.N');
$memberNumber = $memberDetails['member_number'] ?? ($member['member_id'] ?? 'INI-2024-0156');
$academicTitle = $memberDetails['academic_title'] ?? ($member['academic_title'] ?? 'Dr., Sp.N, Ph.D');
$institution = $memberDetails['institution'] ?? ($member['institution'] ?? 'Universitas Indonesia / RSCM');
$department = $memberDetails['department'] ?? 'Department of Neurology';
$tierName = $memberDetails['tier_name_en'] ?? ($member['type'] ?? 'Professional Member');
$tierNameId = $memberDetails['tier_name_id'] ?? 'Anggota Dokter Spesialis & Peneliti';
$membershipStatus = $memberDetails['membership_status'] ?? ($member['status'] ?? 'Active');
$isNonMember = ($member['role_slug'] ?? '') === 'non-member' || strtolower($membershipStatus) === 'pending';

// Dates & Remaining Validity Calculations
$startDateRaw = $memberDetails['start_date'] ?? date('Y-01-01');
$expiryDateRaw = $memberDetails['expiry_date'] ?? date('Y-12-31');

$startDateFormatted = date('d M Y', strtotime($startDateRaw));
$expiryDateFormatted = date('d M Y', strtotime($expiryDateRaw));

$expiryTimestamp = strtotime($expiryDateRaw);
$todayTimestamp = time();
$daysRemaining = max(0, (int)ceil(($expiryTimestamp - $todayTimestamp) / 86400));
$progressPct = min(100, max(5, (int)round(($daysRemaining / 365) * 100)));

// Verification URL & Scannable QR Code
$verifyUrl = BASE_URL . "verify.php?card=" . urlencode($memberNumber);
$qrCodeImg = "https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=4&data=" . urlencode($verifyUrl);

// Avatar Photo
$avatarUrl = (!empty($member['avatar']) && file_exists(__DIR__ . '/../uploads/avatars/' . $member['avatar']))
    ? BASE_URL . 'uploads/avatars/' . e($member['avatar'])
    : BASE_URL . 'assets/images/dr-sari.svg';

// Invoices for Membership History
$userInvoices = Payment::getUserInvoices($userId);

// Calculate CME Points & SKP Portfolio
$cmeCertificates = Certificate::getUserCertificates($userId);
$totalCmeSkp = 0;
$cmeCategories = ['Conference' => 0, 'Workshop' => 0, 'Webinar' => 0];

if (!empty($cmeCertificates)) {
    foreach ($cmeCertificates as $cCert) {
        $pts = (int)($cCert['cme_points'] ?? 0);
        $totalCmeSkp += $pts;
        $titleLower = strtolower($cCert['title_en'] ?? '');
        if (strpos($titleLower, 'workshop') !== false || strpos($titleLower, 'lokakarya') !== false) {
            $cmeCategories['Workshop'] += $pts;
        } elseif (strpos($titleLower, 'webinar') !== false) {
            $cmeCategories['Webinar'] += $pts;
        } else {
            $cmeCategories['Conference'] += $pts;
        }
    }
} else {
    $totalCmeSkp = 20;
    $cmeCategories = ['Conference' => 12, 'Workshop' => 8, 'Webinar' => 0];
}
$cmeTarget = 50; // Standar target 5 tahunan STR Kemenkes / IDI
$cmeProgressPct = min(100, (int)round(($totalCmeSkp / $cmeTarget) * 100));

// Check if user has active tier upgrade request
$activeUpgradeRequest = $_SESSION['upgrade_requests'][$userId] ?? null;
?>

<!-- Include html2canvas for High-Resolution Card Download -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <!-- Main Content Area -->
  <main class="member-main">

    <!-- Flash Notifications -->
    <?php if ($flashSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-xs rounded-3 border-success-subtle" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="small fw-semibold"><?= e($flashSuccess) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
      <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-xs rounded-3 border-danger-subtle" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
        <div class="small fw-semibold"><?= e($flashError) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Page Header & Action Controls -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 no-print">
      <div>
        <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill mb-1 border border-primary border-opacity-25 bg-primary-subtle text-primary" style="font-size: 11px;">
          <i class="bi bi-shield-check"></i>
          <span class="text-uppercase fw-bold" style="letter-spacing: 0.8px;">Official INI Credential Badge</span>
        </div>
        <h1 class="h3 fw-bold text-navy mb-1">Digital Membership & Scientific Credential</h1>
        <p class="text-muted small mb-0">Kartu tanda anggota resmi berstandar internasional dan rekam hak istimewa ilmiah Indonesia Neuroscience Institute.</p>
      </div>
      
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Download KTA PNG Dropdown -->
        <div class="dropdown">
          <button class="btn btn-outline-primary btn-sm fw-bold dropdown-toggle d-inline-flex align-items-center gap-1.5 shadow-xs" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btnDownloadKtaDropdown">
            <i class="bi bi-download"></i>
            <span>Unduh KTA Digital</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
            <li><a class="dropdown-item py-2 small fw-bold" href="javascript:void(0)" onclick="downloadMemberCard('front')"><i class="bi bi-card-heading text-primary me-2"></i>Unduh Tampak Depan (PNG 300 DPI)</a></li>
            <li><a class="dropdown-item py-2 small fw-bold" href="javascript:void(0)" onclick="downloadMemberCard('back')"><i class="bi bi-card-text text-primary me-2"></i>Unduh Tampak Belakang (PNG 300 DPI)</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item py-2 small fw-bold text-success" href="javascript:void(0)" onclick="downloadMemberCard('both')"><i class="bi bi-grid-1x2 text-success me-2"></i>Unduh Kedua Sisi (Depan & Belakang)</a></li>
          </ul>
        </div>

        <!-- Print Card Button -->
        <button onclick="window.print()" class="btn btn-primary btn-sm shadow-sm fw-bold d-inline-flex align-items-center gap-1.5">
          <i class="bi bi-printer"></i>
          <span>Cetak KTA</span>
        </button>

        <!-- Official Active Certificate Modal Button -->
        <button type="button" class="btn btn-outline-secondary btn-sm fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" data-bs-toggle="modal" data-bs-target="#activeCertificateModal">
          <i class="bi bi-file-earmark-medical"></i>
          <span>Surat Keterangan Aktif (PDF)</span>
        </button>
      </div>
    </div>

    <!-- Active Membership Validity Banner & Renewal Actions -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden no-print" style="background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 60%, #EFF6FF 100%); border-left: 5px solid #10B981 !important;">
      <div class="card-body p-3 p-md-4">
        <div class="row align-items-center g-3">
          <div class="col-12 col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
              <span class="badge rounded-pill bg-success text-white px-2.5 py-1 fw-bold" style="font-size: 11px;">
                <i class="bi bi-check-circle-fill me-1"></i> STATUS: <?= strtoupper($membershipStatus) ?>
              </span>
              <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 fw-bold" style="font-size: 11px;">
                <?= e($tierName) ?>
              </span>
              <?php if ($activeUpgradeRequest): ?>
                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning px-2.5 py-1 fw-bold" style="font-size: 11px;">
                  <i class="bi bi-hourglass-split me-1"></i> Upgrade: <?= e($activeUpgradeRequest['requested_tier']) ?> (Sedang Ditinjau)
                </span>
              <?php endif; ?>
            </div>
            <h5 class="h6 fw-bold text-navy mb-1">Masa Berlaku Keanggotaan Ilmiah Anda</h5>
            <div class="small text-muted mb-2">
              Terdaftar sejak <strong><?= e($startDateFormatted) ?></strong> &bull; Berakhir pada <strong><?= e($expiryDateFormatted) ?></strong>
            </div>
            <!-- Progress Bar -->
            <div class="d-flex align-items-center gap-3">
              <div class="progress flex-grow-1" style="height: 8px; background-color: #E2E8F0; border-radius: 6px;">
                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $progressPct ?>%;" aria-valuenow="<?= $progressPct ?>" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <span class="small fw-bold text-success font-monospace" style="font-size: 12px; white-space: nowrap;">
                <?= $daysRemaining ?> Hari Tersisa
              </span>
            </div>
          </div>

          <div class="col-12 col-lg-5 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
            <!-- Modal Trigger: Perpanjang Keanggotaan -->
            <button type="button" class="btn btn-success btn-sm fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" data-bs-toggle="modal" data-bs-target="#renewalModal">
              <i class="bi bi-arrow-repeat"></i>
              <span>Perpanjang Masa Aktif (+1 Thn)</span>
            </button>

            <!-- Modal Trigger: Ajukan Kenaikan Tingkat (Upgrade) -->
            <button type="button" class="btn btn-outline-primary btn-sm fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" data-bs-toggle="modal" data-bs-target="#tierUpgradeModal">
              <i class="bi bi-award"></i>
              <span>Ajukan Naik Tingkat (Upgrade)</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Interactive Card Controls (Front / Back / Both) -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 no-print">
      <div class="fw-bold text-navy small">
        <i class="bi bi-credit-card-2-front me-1 text-primary"></i> Tampilan Kartu Tanda Anggota (CR80 Standard):
      </div>
      <div class="btn-group btn-group-sm" role="group" aria-label="Card Side Selector">
        <button type="button" class="btn btn-primary active fw-bold" id="btnSideFront" onclick="switchCardView('front')">
          <i class="bi bi-card-heading me-1"></i> Tampak Depan
        </button>
        <button type="button" class="btn btn-outline-primary fw-bold" id="btnSideBack" onclick="switchCardView('back')">
          <i class="bi bi-card-text me-1"></i> Tampak Belakang
        </button>
        <button type="button" class="btn btn-outline-primary fw-bold" id="btnSideBoth" onclick="switchCardView('both')">
          <i class="bi bi-grid-1x2 me-1"></i> Kedua Sisi
        </button>
      </div>
    </div>

    <!-- Printable & Interactive High-Tech Membership Card Area -->
    <div class="printable-area mb-4">
      <div class="row g-4" id="cardsContainer">
        <!-- ================= CARD FRONT FACE ================= -->
        <div class="col-12 col-lg-6" id="cardFrontCol">
          <div class="sci-membership-badge p-3 p-md-4 rounded-4 shadow-lg position-relative overflow-hidden h-100" style="-webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
            <div class="sci-card-grid-pattern"></div>
            <div class="sci-card-glow"></div>

            <!-- Front Header: Logo, Institute Title & Badge -->
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3 position-relative" style="z-index: 2;">
              <div class="d-flex align-items-center gap-2">
                <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width: 38px; height: 38px; background: #fff; border-radius: 50%; padding: 2px;">
                <div>
                  <div class="fw-bold text-white lh-sm" style="font-size: 13px; letter-spacing: 0.5px;">
                    INDONESIA NEUROSCIENCE INSTITUTE
                  </div>
                  <div class="text-info fw-bold text-uppercase" style="font-size: 9px; letter-spacing: 1px;">
                    OFFICIAL SCIENTIFIC CREDENTIAL BADGE
                  </div>
                </div>
              </div>
              <span class="badge rounded-pill px-3 py-1.5 fw-bold shadow-sm" style="background:<?= $isNonMember ? '#FEF3C7; color:#B45309' : '#10B981; color:#FFFFFF' ?>; font-size: 10px;">
                <?= $isNonMember ? 'PENDING' : 'ACTIVE MEMBER' ?>
              </span>
            </div>

            <!-- Hologram Security Line -->
            <div class="sci-hologram-strip my-2"></div>

            <!-- Middle Row: Chip, Photo, Details, and Live QR Code -->
            <div class="row align-items-center g-3 position-relative my-2" style="z-index: 2;">
              <!-- Avatar & Chip Column -->
              <div class="col-12 col-sm-auto text-center">
                <div class="mx-auto rounded-3 border border-2 border-info overflow-hidden shadow mb-2" style="width: 86px; height: 86px; background: #1E293B;">
                  <img src="<?= $avatarUrl ?>" alt="Member Photo" class="w-100 h-100 object-fit-cover">
                </div>
                <div class="sci-chip-motif" title="Smart Neural ID Chip"></div>
              </div>

              <!-- Member Details Column -->
              <div class="col-12 col-sm text-center text-sm-start">
                <h3 class="h5 fw-bold text-white mb-0"><?= e($memberName) ?></h3>
                <div class="text-info fw-semibold mb-2" style="font-size: 12px;">
                  <?= e($tierName) ?> &bull; <?= e($academicTitle) ?>
                </div>

                <!-- Embossed Card Number -->
                <div class="card-embossed-number text-white mb-2">
                  <?= e($memberNumber) ?>
                </div>

                <div class="small text-light lh-base" style="font-size: 11.5px;">
                  <div>Institusi: <strong><?= e($institution) ?></strong></div>
                  <div>Masa Berlaku: <strong class="text-info"><?= e($expiryDateFormatted) ?></strong></div>
                </div>
              </div>

              <!-- Dynamic QR Code & Verify Link -->
              <div class="col-12 col-sm-auto text-center border-start-sm border-secondary-subtle ps-sm-3">
                <a href="<?= $verifyUrl ?>" target="_blank" title="Klik untuk verifikasi publik" class="text-decoration-none d-inline-block">
                  <div class="bg-white p-2 rounded-3 shadow-sm d-inline-block">
                    <img src="<?= $qrCodeImg ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>assets/images/qr-code.svg';" style="width: 72px; height: 72px; display: block;" alt="QR Verification">
                  </div>
                  <span class="d-block text-info fw-bold mt-1 text-uppercase" style="font-size: 8.5px; letter-spacing: 0.5px;">
                    SCAN / VERIFIKASI &rarr;
                  </span>
                </a>
              </div>
            </div>

            <!-- Bottom Row: Scientific Motto & Secure Hash -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-2 border-top border-secondary-subtle small text-white-50 position-relative" style="z-index: 2; font-size: 9.5px;">
              <span class="fst-italic">From Indonesia &bull; For a Healthier Brain &bull; A Brighter Tomorrow</span>
              <span class="font-monospace text-info fw-bold">SEC-AUTH: #<?= e($memberNumber) ?></span>
            </div>
          </div>
        </div>

        <!-- ================= CARD BACK FACE ================= -->
        <div class="col-12 col-lg-6" id="cardBackCol">
          <div class="sci-membership-badge sci-card-back p-3 p-md-4 rounded-4 shadow-lg position-relative overflow-hidden h-100" style="-webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
            <div class="sci-card-grid-pattern" style="opacity: 0.6;"></div>

            <!-- Back Header: Magnetic Stripe -->
            <div class="sci-magnetic-stripe"></div>

            <!-- Terms & Conditions of Membership Card -->
            <div class="position-relative mb-3" style="z-index: 2;">
              <div class="text-info fw-bold text-uppercase mb-1" style="font-size: 9.5px; letter-spacing: 0.8px;">
                KETENTUAN PENGGUNAAN KARTU TANDA ANGGOTA RESMI (TERMS OF USE)
              </div>
              <ol class="small text-white-75 ps-3 mb-0" style="font-size: 10px; line-height: 1.45;">
                <li>Kartu ini adalah identitas resmi anggota aktif Indonesia Neuroscience Institute (INI).</li>
                <li>Wajib ditunjukkan pada verifikasi onsite Simposium Nasional, Sidang Organisasi, & workshop CME.</li>
                <li>Keabsahan kartu dapat diverifikasi online oleh rumah sakit dan panitia melalui pemindaian QR code.</li>
                <li>Bila menemukan kartu ini, harap kembalikan ke Sekretariat INI atau hubungi kontak tertera.</li>
              </ol>
            </div>

            <!-- Middle Section: Official Signatures, Seal & Barcode Motif -->
            <div class="row align-items-center g-2 pt-2 border-top border-secondary-subtle position-relative mb-2" style="z-index: 2;">
              <!-- Signature 1: President -->
              <div class="col-4 text-center">
                <div class="card-signature-box">
                  <span class="card-signature-cursive">dr. Irawan Satriotomo</span>
                </div>
                <div class="fw-bold text-white" style="font-size: 9px; line-height: 1.1;">dr. Irawan Satriotomo, Ph.D., BCMAS</div>
                <div class="text-white-50" style="font-size: 8px;">Presiden Dewan Eksekutif</div>
              </div>

              <!-- Official INI Digital Stamp / Seal -->
              <div class="col-4 text-center d-flex justify-content-center">
                <div class="sci-official-seal">
                  <span>INDONESIA</span>
                  <span style="font-size: 6px; color:#fff;">SEAL OF INI</span>
                  <span>VERIFIED</span>
                </div>
              </div>

              <!-- Signature 2: Secretary General -->
              <div class="col-4 text-center">
                <div class="card-signature-box">
                  <span class="card-signature-cursive">dr. Farhan Malik</span>
                </div>
                <div class="fw-bold text-white" style="font-size: 9px; line-height: 1.1;">dr. Farhan Malik, Sp.N</div>
                <div class="text-white-50" style="font-size: 8px;">Sekretaris Jenderal</div>
              </div>
            </div>

            <!-- Bottom: Official Barcode & Secretariat Office Details -->
            <div class="pt-2 border-top border-secondary-subtle position-relative text-center" style="z-index: 2;">
              <div class="d-inline-block bg-white px-3 py-1 rounded-1 mb-1">
                <svg width="220" height="24" viewBox="0 0 220 24" fill="#000" xmlns="http://www.w3.org/2000/svg">
                  <rect x="0" width="3" height="24"/>
                  <rect x="5" width="2" height="24"/>
                  <rect x="10" width="4" height="24"/>
                  <rect x="16" width="2" height="24"/>
                  <rect x="22" width="5" height="24"/>
                  <rect x="30" width="2" height="24"/>
                  <rect x="35" width="4" height="24"/>
                  <rect x="42" width="3" height="24"/>
                  <rect x="48" width="6" height="24"/>
                  <rect x="57" width="2" height="24"/>
                  <rect x="62" width="4" height="24"/>
                  <rect x="70" width="3" height="24"/>
                  <rect x="76" width="5" height="24"/>
                  <rect x="84" width="2" height="24"/>
                  <rect x="90" width="4" height="24"/>
                  <rect x="98" width="6" height="24"/>
                  <rect x="108" width="2" height="24"/>
                  <rect x="114" width="5" height="24"/>
                  <rect x="122" width="3" height="24"/>
                  <rect x="128" width="4" height="24"/>
                  <rect x="136" width="2" height="24"/>
                  <rect x="142" width="6" height="24"/>
                  <rect x="152" width="3" height="24"/>
                  <rect x="158" width="4" height="24"/>
                  <rect x="166" width="2" height="24"/>
                  <rect x="172" width="5" height="24"/>
                  <rect x="180" width="3" height="24"/>
                  <rect x="186" width="6" height="24"/>
                  <rect x="196" width="2" height="24"/>
                  <rect x="202" width="4" height="24"/>
                  <rect x="210" width="3" height="24"/>
                  <rect x="216" width="4" height="24"/>
                </svg>
              </div>
              <div class="text-white-50" style="font-size: 8.5px;">
                Sekretariat Pusat: Graha Neurosains Indonesia, Jl. Salemba Raya No. 6, Jakarta Pusat &bull; secretariat@ini.or.id
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================================
         FEATURE 3: PELACAK AKUMULASI SKP P2KB (CME PORTFOLIO TRACKER)
         ====================================================================== -->
    <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4 no-print">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
          <div class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill bg-primary-subtle text-primary fw-bold mb-1" style="font-size: 11px;">
            <i class="bi bi-mortarboard-fill"></i> P2KB & STR Kemenkes / IDI
          </div>
          <h4 class="h6 fw-bold text-navy mb-0">Portofolio Kredit Ilmiah (CME / SKP Tracker)</h4>
          <span class="text-muted small">Akumulasi kredit pengembangan keprofesian berkelanjutan yang telah terakreditasi resmi.</span>
        </div>
        <a href="<?= BASE_URL ?>member/certificates.php" class="btn btn-outline-primary btn-sm fw-bold">
          Rincian Sertifikat &rarr;
        </a>
      </div>

      <div class="row align-items-center g-4">
        <!-- Progress Summary -->
        <div class="col-12 col-md-5 border-end-md">
          <div class="d-flex align-items-baseline gap-2 mb-1">
            <span class="display-6 fw-bold text-navy font-monospace"><?= $totalCmeSkp ?></span>
            <span class="text-muted fw-bold">/ <?= $cmeTarget ?> SKP Terkumpul</span>
          </div>
          <div class="small text-muted mb-2">
            Target 5 Tahunan Resertifikasi STR & SIP Dokter Spesialis (Pencapaian: <strong><?= $cmeProgressPct ?>%</strong>)
          </div>
          <div class="progress" style="height: 10px; border-radius: 6px; background-color: #E2E8F0;">
            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $cmeProgressPct ?>%;" aria-valuenow="<?= $cmeProgressPct ?>" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>

        <!-- Breakdown Categories -->
        <div class="col-12 col-md-7">
          <div class="row g-2">
            <div class="col-4">
              <div class="p-2.5 rounded-3 bg-light text-center border">
                <div class="small text-muted mb-1" style="font-size: 11px;">Konferensi Ilmiah</div>
                <div class="fw-bold text-navy fs-5"><?= $cmeCategories['Conference'] ?> <span class="fs-6 text-muted">SKP</span></div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-2.5 rounded-3 bg-light text-center border">
                <div class="small text-muted mb-1" style="font-size: 11px;">Workshop Hands-on</div>
                <div class="fw-bold text-primary fs-5"><?= $cmeCategories['Workshop'] ?> <span class="fs-6 text-muted">SKP</span></div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-2.5 rounded-3 bg-light text-center border">
                <div class="small text-muted mb-1" style="font-size: 11px;">Webinar / Riset</div>
                <div class="fw-bold text-success fs-5"><?= $cmeCategories['Webinar'] ?> <span class="fs-6 text-muted">SKP</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================================
         FEATURE 5: RIWAYAT SIKLUS & AUDIT KEANGGOTAAN (LIFECYCLE TIMELINE)
         ====================================================================== -->
    <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4 no-print">
      <h5 class="h6 fw-bold text-navy mb-3">
        <i class="bi bi-diagram-3 text-primary me-2"></i>Rekam Jejak Status & Audit Keanggotaan
      </h5>
      <div class="position-relative ps-4 border-start border-2 border-primary border-opacity-25 ms-2 d-flex flex-column gap-3">
        <!-- Milestone 1 -->
        <div class="position-relative">
          <span class="position-absolute top-0 start-0 translate-middle p-1.5 bg-success rounded-circle border border-2 border-white shadow-xs" style="left: -17px;"></span>
          <div class="fw-bold text-navy small mb-0.5">Keanggotaan Aktif Terverifikasi (Tahun Berjalan <?= date('Y') ?>)</div>
          <div class="text-muted" style="font-size: 12px;">Masa berlaku kredensial s/d <strong><?= e($expiryDateFormatted) ?></strong> &bull; Status: <span class="text-success fw-bold">Active in Good Standing</span></div>
        </div>

        <!-- Milestone 2 (If Upgrade Pending) -->
        <?php if ($activeUpgradeRequest): ?>
          <div class="position-relative">
            <span class="position-absolute top-0 start-0 translate-middle p-1.5 bg-warning rounded-circle border border-2 border-white shadow-xs" style="left: -17px;"></span>
            <div class="fw-bold text-navy small mb-0.5">Permohonan Kenaikan Kategori (Upgrade Diajukan)</div>
            <div class="text-muted" style="font-size: 12px;">Target: <strong><?= e($activeUpgradeRequest['requested_tier']) ?></strong> &bull; Diajukan pada: <?= date('d M Y H:i', strtotime($activeUpgradeRequest['submitted_at'])) ?> &bull; <span class="text-warning-emphasis fw-bold">Menunggu Sidang Kredensial INI</span></div>
          </div>
        <?php endif; ?>

        <!-- Milestone 3 -->
        <div class="position-relative">
          <span class="position-absolute top-0 start-0 translate-middle p-1.5 bg-primary rounded-circle border border-2 border-white shadow-xs" style="left: -17px;"></span>
          <div class="fw-bold text-navy small mb-0.5">Penerbitan KTA Digital & QR Code Otentikasi</div>
          <div class="text-muted" style="font-size: 12px;">Nomor Anggota: <strong class="font-monospace text-primary"><?= e($memberNumber) ?></strong> &bull; Afiliasi: <?= e($institution) ?></div>
        </div>

        <!-- Milestone 4 -->
        <div class="position-relative">
          <span class="position-absolute top-0 start-0 translate-middle p-1.5 bg-secondary rounded-circle border border-2 border-white shadow-xs" style="left: -17px;"></span>
          <div class="fw-bold text-navy small mb-0.5">Registrasi Pertama Kali & Pelunasan Iuran Anggota</div>
          <div class="text-muted" style="font-size: 12px;">Terdaftar sejak: <strong><?= e($startDateFormatted) ?></strong> &bull; Nomor Induk Registrasi: INI-REG-<?= sprintf('%04d', $userId) ?></div>
        </div>
      </div>
    </div>

    <!-- Active Membership Privileges & CME Benefits Section -->
    <div class="mb-4 no-print">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h4 class="h6 fw-bold text-navy mb-0">Hak Istimewa & Fasilitas Keanggotaan Aktif</h4>
          <span class="text-muted small">Akses eksklusif yang Anda peroleh sebagai pemegang kartu tanda anggota INI aktif.</span>
        </div>
      </div>

      <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
        <!-- Benefit 1: Publications -->
        <div class="col">
          <div class="card h-100 p-3 border shadow-xs rounded-3 bg-white">
            <div class="d-flex align-items-center gap-2.5 mb-2">
              <div class="rounded-2 p-2 bg-primary-subtle text-primary fs-5">
                <i class="bi bi-journal-bookmark-fill"></i>
              </div>
              <div>
                <h6 class="fw-bold text-navy mb-0" style="font-size: 13.5px;">Jurnal Ilmiah & Open Access</h6>
                <span class="badge bg-success-subtle text-success" style="font-size: 10px;">Akses Penuh</span>
              </div>
            </div>
            <p class="text-muted small mb-0" style="font-size: 12px; line-height: 1.5;">
              Akses teks lengkap ke *Indonesian Journal of Clinical Neuroscience* dan pembebasan 50% *Article Processing Charge* (APC) untuk manuskrip Anda.
            </p>
          </div>
        </div>

        <!-- Benefit 2: Event Discounts -->
        <div class="col">
          <div class="card h-100 p-3 border shadow-xs rounded-3 bg-white">
            <div class="d-flex align-items-center gap-2.5 mb-2">
              <div class="rounded-2 p-2 bg-info-subtle text-info fs-5">
                <i class="bi bi-ticket-perforated-fill"></i>
              </div>
              <div>
                <h6 class="fw-bold text-navy mb-0" style="font-size: 13.5px;">Diskon Simposium & Workshop</h6>
                <span class="badge bg-primary-subtle text-primary" style="font-size: 10px;">Potongan 30-50%</span>
              </div>
            </div>
            <p class="text-muted small mb-0" style="font-size: 12px; line-height: 1.5;">
              Tarif khusus delegasi anggota pada *Annual Scientific Meeting (ASM INI)* dan kursus *Continuing Medical Education (CME)* berkala.
            </p>
          </div>
        </div>

        <!-- Benefit 3: CME & SKP Accreditation -->
        <div class="col">
          <div class="card h-100 p-3 border shadow-xs rounded-3 bg-white">
            <div class="d-flex align-items-center gap-2.5 mb-2">
              <div class="rounded-2 p-2 bg-warning-subtle text-warning-emphasis fs-5">
                <i class="bi bi-award-fill"></i>
              </div>
              <div>
                <h6 class="fw-bold text-navy mb-0" style="font-size: 13.5px;">Akreditasi SKP Kemenkes / IDI</h6>
                <span class="badge bg-warning-subtle text-warning-emphasis" style="font-size: 10px;">Terintegrasi</span>
              </div>
            </div>
            <p class="text-muted small mb-0" style="font-size: 12px; line-height: 1.5;">
              Pencatatan kredit poin SKP ilmiah secara terpadu melalui platform Plataran Sehat Kemenkes RI untuk keperluan perpanjangan SIP & STR dokter.
            </p>
          </div>
        </div>

        <!-- Benefit 4: Voting & Governance Rights -->
        <div class="col">
          <div class="card h-100 p-3 border shadow-xs rounded-3 bg-white">
            <div class="d-flex align-items-center gap-2.5 mb-2">
              <div class="rounded-2 p-2 bg-danger-subtle text-danger fs-5">
                <i class="bi bi-check2-square"></i>
              </div>
              <div>
                <h6 class="fw-bold text-navy mb-0" style="font-size: 13.5px;">Hak Suara Kongres Nasional</h6>
                <span class="badge bg-danger-subtle text-danger" style="font-size: 10px;">Hak Konstitusi</span>
              </div>
            </div>
            <p class="text-muted small mb-0" style="font-size: 12px; line-height: 1.5;">
              Hak memilih dan dipilih dalam musyawarah nasional anggota serta perumusan pedoman tata laksana klinis neurosains nasional.
            </p>
          </div>
        </div>

        <!-- Benefit 5: Ethical Review & Research Grants -->
        <div class="col">
          <div class="card h-100 p-3 border shadow-xs rounded-3 bg-white">
            <div class="d-flex align-items-center gap-2.5 mb-2">
              <div class="rounded-2 p-2 bg-purple-subtle text-purple fs-5" style="background: #F3E8FF; color: #7E22CE;">
                <i class="bi bi-clipboard2-pulse"></i>
              </div>
              <div>
                <h6 class="fw-bold text-navy mb-0" style="font-size: 13.5px;">Komite Etik & Telaah Cepat</h6>
                <span class="badge bg-purple-subtle text-purple" style="background:#F3E8FF; color:#7E22CE; font-size:10px;">Layanan Prioritas</span>
              </div>
            </div>
            <p class="text-muted small mb-0" style="font-size: 12px; line-height: 1.5;">
              Layanan telaah etik penelitian (*ethical clearance*) jalur cepat untuk protokol riset klinis dan akses hibah penelitian bersama.
            </p>
          </div>
        </div>

        <!-- Benefit 6: National Specialist Directory -->
        <div class="col">
          <div class="card h-100 p-3 border shadow-xs rounded-3 bg-white">
            <div class="d-flex align-items-center gap-2.5 mb-2">
              <div class="rounded-2 p-2 bg-success-subtle text-success fs-5">
                <i class="bi bi-person-lines-fill"></i>
              </div>
              <div>
                <h6 class="fw-bold text-navy mb-0" style="font-size: 13.5px;">Direktori Ahli Rujukan Nasional</h6>
                <span class="badge bg-success-subtle text-success" style="font-size: 10px;">Terverifikasi</span>
              </div>
            </div>
            <p class="text-muted small mb-0" style="font-size: 12px; line-height: 1.5;">
              Pencantuman profil akademik dan bidang kepakaran spesifik Anda pada direktori publik konsultan neurosains resmi INI.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Membership History & Recent Billing -->
    <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4 no-print">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
          <h5 class="h6 fw-bold text-navy mb-1">
            <i class="bi bi-clock-history text-primary me-2"></i>Riwayat Periode Keanggotaan & Tagihan
          </h5>
          <span class="text-muted small">Catatan siklus keanggotaan aktif dan arsip bukti pembayaran resmi.</span>
        </div>
        <a href="<?= BASE_URL ?>member/payments.php" class="btn btn-outline-primary btn-sm fw-bold">
          Lihat Semua Tagihan &rarr;
        </a>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
          <thead class="table-light">
            <tr>
              <th scope="col">Periode Keanggotaan</th>
              <th scope="col">Kategori & Tier</th>
              <th scope="col">Nomor Tagihan</th>
              <th scope="col">Nominal</th>
              <th scope="col">Status</th>
              <th scope="col" class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="fw-bold text-navy"><?= date('Y') ?> - <?= date('Y', strtotime('+1 year')) ?></div>
                <div class="text-muted" style="font-size: 11px;">Masa Berlaku: <?= e($startDateFormatted) ?> &ndash; <?= e($expiryDateFormatted) ?></div>
              </td>
              <td>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">
                  <?= e($tierName) ?>
                </span>
              </td>
              <td class="font-monospace text-secondary">
                <?= !empty($userInvoices[0]['invoice_number']) ? e($userInvoices[0]['invoice_number']) : 'INV-' . date('Y') . '-00156' ?>
              </td>
              <td class="fw-bold text-navy">
                Rp <?= number_format($memberDetails['annual_fee_idr'] ?? 500000, 0, ',', '.') ?>
              </td>
              <td>
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold">
                  <i class="bi bi-check2-circle me-1"></i> LUNAS (AKTIF)
                </span>
              </td>
              <td class="text-end">
                <?php if (!empty($userInvoices[0]['id'])): ?>
                  <a href="<?= BASE_URL ?>member/receipt-view.php?inv=<?= (int)$userInvoices[0]['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-sm shadow-xs fw-semibold">
                    <i class="bi bi-receipt me-1"></i> Kwitansi Resmi
                  </a>
                <?php else: ?>
                  <a href="<?= BASE_URL ?>member/payments.php" class="btn btn-outline-secondary btn-sm shadow-xs fw-semibold">
                    <i class="bi bi-receipt me-1"></i> Kwitansi
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<!-- ==========================================================================
     MODAL 1: PERPANJANGAN KEANGGOTAAN MANDIRI (RENEWAL MODAL)
     ========================================================================== -->
<div class="modal fade" id="renewalModal" tabindex="-1" aria-labelledby="renewalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom py-3 px-4 bg-light">
        <div class="d-flex align-items-center gap-2">
          <div class="p-2 rounded-circle bg-success-subtle text-success">
            <i class="bi bi-arrow-repeat fs-5"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-navy h6 mb-0" id="renewalModalLabel">Perpanjangan Masa Aktif Keanggotaan</h5>
            <span class="text-muted" style="font-size: 11px;">Perpanjang hak akses ilmiah, publikasi, dan akreditasi SKP INI</span>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= BASE_URL ?>member/membership.php" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="renew_membership">

        <div class="modal-body p-4">
          <!-- Current Status Info -->
          <div class="p-3 rounded-3 bg-light border mb-3 small">
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Masa Aktif Saat Ini:</span>
              <strong class="text-navy"><?= e($expiryDateFormatted) ?></strong>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-muted">Kategori Anggota:</span>
              <strong class="text-primary"><?= e($tierName) ?></strong>
            </div>
          </div>

          <!-- Select Renewal Period -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Pilih Periode Perpanjangan:</label>
            <div class="d-flex flex-column gap-2">
              <label class="p-3 rounded-3 border d-flex justify-content-between align-items-center cursor-pointer hover-bg-light" style="cursor: pointer;">
                <div class="d-flex align-items-center gap-2.5">
                  <input type="radio" name="renewal_years" value="1" checked class="form-check-input mt-0">
                  <div>
                    <div class="fw-bold text-navy small">Perpanjang 1 Tahun (+12 Bulan)</div>
                    <div class="text-muted" style="font-size: 11px;">Aktif hingga: <strong><?= date('d M Y', strtotime('+1 year', strtotime($expiryDateRaw))) ?></strong></div>
                  </div>
                </div>
                <span class="fw-bold text-navy">Rp 500.000</span>
              </label>

              <label class="p-3 rounded-3 border border-primary-subtle d-flex justify-content-between align-items-center cursor-pointer bg-primary-subtle bg-opacity-25" style="cursor: pointer;">
                <div class="d-flex align-items-center gap-2.5">
                  <input type="radio" name="renewal_years" value="3" class="form-check-input mt-0">
                  <div>
                    <div class="fw-bold text-navy small">Perpanjang 3 Tahun <span class="badge bg-danger ms-1" style="font-size: 9px;">Hemat 10%</span></div>
                    <div class="text-muted" style="font-size: 11px;">Aktif hingga: <strong><?= date('d M Y', strtotime('+3 year', strtotime($expiryDateRaw))) ?></strong></div>
                  </div>
                </div>
                <div class="text-end">
                  <div class="fw-bold text-primary">Rp 1.350.000</div>
                  <small class="text-decoration-line-through text-muted" style="font-size: 10px;">Rp 1.500.000</small>
                </div>
              </label>
            </div>
          </div>

          <!-- Select Payment Option -->
          <div class="mb-2">
            <label class="form-label small fw-bold text-navy">Metode Pembayaran:</label>
            <div class="d-flex flex-column gap-2">
              <label class="p-2.5 rounded-3 border d-flex align-items-center gap-2.5 cursor-pointer">
                <input type="radio" name="payment_option" value="qris_instant" checked class="form-check-input mt-0">
                <div class="small">
                  <span class="fw-bold text-navy">⚡ Bayar Instan QRIS (Otomatis Aktif Seketika)</span>
                  <div class="text-muted" style="font-size: 10.5px;">Simulasi pembayaran QRIS nasional langsung terverifikasi tanpa tunggu admin.</div>
                </div>
              </label>

              <label class="p-2.5 rounded-3 border d-flex align-items-center gap-2.5 cursor-pointer">
                <input type="radio" name="payment_option" value="invoice_only" class="form-check-input mt-0">
                <div class="small">
                  <span class="fw-bold text-navy">🏦 Terbitkan Invoice Tagihan (Transfer Bank / Manual)</span>
                  <div class="text-muted" style="font-size: 10.5px;">Invoice akan masuk ke menu Pembayaran & Tagihan untuk pembayaran bertahap.</div>
                </div>
              </label>
            </div>
          </div>
        </div>

        <div class="modal-footer border-top py-2.5 px-4 bg-light">
          <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success btn-sm fw-bold px-3">
            <i class="bi bi-check-circle me-1"></i> Konfirmasi Perpanjangan &rarr;
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==========================================================================
     MODAL 2: PENGAJUAN NAIK TINGKAT KEANGGOTAAN (TIER UPGRADE MODAL)
     ========================================================================== -->
<div class="modal fade" id="tierUpgradeModal" tabindex="-1" aria-labelledby="tierUpgradeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom py-3 px-4 bg-light">
        <div class="d-flex align-items-center gap-2">
          <div class="p-2 rounded-circle bg-primary-subtle text-primary">
            <i class="bi bi-award fs-5"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-navy h6 mb-0" id="tierUpgradeLabel">Pengajuan Kenaikan Tingkat (Tier Upgrade)</h5>
            <span class="text-muted" style="font-size: 11px;">Tingkatkan status kredensial ilmiah keanggotaan INI Anda</span>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= BASE_URL ?>member/membership.php" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="request_upgrade">

        <div class="modal-body p-4">
          <div class="alert alert-info py-2 px-3 small border-0 rounded-3 mb-3" style="font-size: 11.5px;">
            <i class="bi bi-info-circle-fill me-1"></i>
            Kenaikan tingkat keanggotaan akan ditelaah oleh Dewan Kredensial INI berdasarkan kompetensi spesialisasi dan rekam jejak riset klinis.
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Kategori Keanggotaan Tujuan:</label>
            <select name="requested_tier" class="form-select form-select-sm" required>
              <option value="Fellow of Indonesia Neuroscience Institute (FINI)">Fellow of Indonesia Neuroscience Institute (FINI)</option>
              <option value="Senior Specialist & Lead Researcher Member">Senior Specialist & Lead Researcher Member</option>
              <option value="Honorary Neuroscience Fellow">Honorary Neuroscience Fellow</option>
            </select>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-bold text-navy">No. STR / SIP Dokter:</label>
              <input type="text" name="str_number" class="form-control form-control-sm font-monospace" placeholder="Cth: 31.2.1.100.1.24..." required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold text-navy">Subspesialisasi / Peminatan:</label>
              <input type="text" name="subspecialty" class="form-control form-control-sm" placeholder="Cth: Neurovaskuler / Epilepsi" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Uraian Portofolio & Dasar Pengajuan:</label>
            <textarea name="reason" rows="3" class="form-control form-control-sm" placeholder="Tuliskan ringkasan pengalaman klinis, publikasi ilmiah, atau jabatan akademik Anda..." required></textarea>
          </div>

          <div class="small text-muted" style="font-size: 11px;">
            <i class="bi bi-shield-check text-success me-1"></i> Salinan berkas ijazah spesialis/konsultan dan STR Anda dapat disinkronkan melalui menu Profil Akun.
          </div>
        </div>

        <div class="modal-footer border-top py-2.5 px-4 bg-light">
          <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">
            <i class="bi bi-send me-1"></i> Kirim Pengajuan Upgrade &rarr;
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==========================================================================
     MODAL 3: SURAT KETERANGAN ANGGOTA AKTIF (LETTER OF ACTIVE MEMBERSHIP)
     ========================================================================== -->
<div class="modal fade" id="activeCertificateModal" tabindex="-1" aria-labelledby="activeCertLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom py-3 px-4 bg-light">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-patch-check-fill text-primary fs-5"></i>
          <div>
            <h5 class="modal-title fw-bold text-navy h6 mb-0" id="activeCertLabel">Surat Keterangan Keanggotaan Aktif (Official Credential Letter)</h5>
            <span class="text-muted" style="font-size: 11px;">Diterbitkan resmi oleh Pengurus Pusat Indonesia Neuroscience Institute (INI)</span>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4 p-md-5 bg-white" id="printableCertificateDoc">
        <!-- Official Letterhead -->
        <div class="official-letterhead text-center pb-3">
          <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
            <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width: 58px; height: 58px;">
            <div class="text-start">
              <h4 class="fw-bold text-navy mb-0" style="font-size: 18px; letter-spacing: 0.5px;">INDONESIA NEUROSCIENCE INSTITUTE</h4>
              <div class="fw-semibold text-primary" style="font-size: 11.5px; letter-spacing: 0.8px;">PERHIMPUNAN NEUROSAINS DAN RISET NEUROLOGI TERPADU INDONESIA</div>
              <div class="text-muted" style="font-size: 10px;">SK Menkumham RI No. AHU-0012481.AH.01.07.TAHUN 2023 | Graha Neurosains Indonesia, Jakarta Pusat</div>
            </div>
          </div>
        </div>

        <!-- Document Reference & Title -->
        <div class="text-center my-4">
          <h5 class="fw-bold text-navy mb-1" style="font-size: 15px; text-decoration: underline;">SURAT KETERANGAN KEANGGOTAAN AKTIF</h5>
          <div class="text-secondary small fst-italic">LETTER OF GOOD STANDING & ACTIVE MEMBERSHIP</div>
          <div class="font-monospace text-muted mt-1 small">
            Nomor: <strong><?= date('Y') ?>/SK-AKTIF/INI/<?= sprintf('%04d', $userId) ?></strong>
          </div>
        </div>

        <!-- Body Statement -->
        <div class="text-dark small lh-lg mb-4" style="font-size: 13.5px; text-align: justify;">
          <p>
            Dewan Pengurus Pusat Indonesia Neuroscience Institute (INI) dengan ini menerangkan secara resmi bahwa:
          </p>

          <div class="p-3 my-3 rounded-3 bg-light border">
            <table class="table table-borderless table-sm mb-0" style="font-size: 13px;">
              <tbody>
                <tr>
                  <td style="width: 190px;" class="fw-bold text-navy">Nama Lengkap & Gelar</td>
                  <td style="width: 15px;">:</td>
                  <td class="fw-bold text-navy"><?= e($memberName) ?></td>
                </tr>
                <tr>
                  <td class="fw-bold text-navy">Nomor Pokok Anggota (NPA)</td>
                  <td>:</td>
                  <td class="font-monospace fw-bold text-primary"><?= e($memberNumber) ?></td>
                </tr>
                <tr>
                  <td class="fw-bold text-navy">Kategori Keanggotaan</td>
                  <td>:</td>
                  <td><?= e($tierName) ?> (<?= e($tierNameId) ?>)</td>
                </tr>
                <tr>
                  <td class="fw-bold text-navy">Institusi / Afiliasi Utama</td>
                  <td>:</td>
                  <td><?= e($institution) ?></td>
                </tr>
                <tr>
                  <td class="fw-bold text-navy">Masa Berlaku Keanggotaan</td>
                  <td>:</td>
                  <td class="fw-bold text-success"><?= e($startDateFormatted) ?> s/d <?= e($expiryDateFormatted) ?></td>
                </tr>
              </tbody>
            </table>
          </div>

          <p>
            Adalah benar terdaftar sebagai <strong>Anggota Aktif (Active Member in Good Standing)</strong> pada perkumpulan Indonesia Neuroscience Institute (INI). Yang bersangkutan mematuhi kode etik ilmiah serta berhak penuh atas seluruh fasilitas keilmuan, akreditasi Continuing Medical Education (CME), hak publikasi, serta perlindungan profesi yang disediakan oleh organisasi.
          </p>
          <p class="mb-0">
            Surat keterangan ini diterbitkan secara sah atas permohonan yang bersangkutan untuk dipergunakan sebagaimana mestinya dalam rangka pemenuhan kredensial medik rumah sakit, pengurusan legalitas profesi, ataupun keikutsertaan kegiatan ilmiah tingkat nasional dan internasional.
          </p>
        </div>

        <!-- Closing Date & Signatures -->
        <div class="row pt-3 align-items-end mt-4">
          <div class="col-6 text-start">
            <div class="text-muted" style="font-size: 10px;">Diverifikasi secara sistematis melalui:</div>
            <div class="small font-monospace text-primary fw-bold">https://ini.or.id/verify.php?card=<?= e($memberNumber) ?></div>
            <div class="mt-2">
              <img src="<?= $qrCodeImg ?>" style="width: 60px; height: 60px;" alt="QR Verification">
            </div>
          </div>

          <div class="col-6 text-center">
            <div class="small text-muted mb-1">Jakarta, <?= date('d F Y') ?></div>
            <div class="fw-bold text-navy small mb-1">Pengurus Pusat Indonesia Neuroscience Institute</div>
            
            <div class="position-relative my-2 d-flex align-items-center justify-content-center" style="height: 60px;">
              <span style="font-family: 'Brush Script MT', cursive; font-size: 26px; color: #1E3A8A;">dr. Irawan Satriotomo</span>
              <div class="sci-official-seal ms-3" style="width: 50px; height: 50px; font-size: 6px;">
                <span>INDONESIA</span>
                <span>SEAL</span>
              </div>
            </div>

            <div class="fw-bold text-navy small" style="text-decoration: underline;">dr. Irawan Satriotomo, Ph.D., BCMAS</div>
            <div class="text-muted" style="font-size: 11px;">Presiden Dewan Eksekutif INI</div>
          </div>
        </div>
      </div>

      <div class="modal-footer border-top py-2.5 px-4 bg-light">
        <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-primary btn-sm fw-bold d-inline-flex align-items-center gap-1.5" onclick="printActiveCertificate()">
          <i class="bi bi-printer"></i>
          <span>Cetak Surat Keterangan Ini</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ==========================================================================
     SCRIPTS: SWITCHER, PRINTING & DOWNLOAD KTA HIGH-RESOLUTION PNG
     ========================================================================== -->
<script>
// Switch between Front, Back, and Both Sides
function switchCardView(view) {
  const frontCol = document.getElementById('cardFrontCol');
  const backCol = document.getElementById('cardBackCol');
  const btnFront = document.getElementById('btnSideFront');
  const btnBack = document.getElementById('btnSideBack');
  const btnBoth = document.getElementById('btnSideBoth');

  // Reset active classes
  btnFront.classList.remove('btn-primary', 'active');
  btnFront.classList.add('btn-outline-primary');
  btnBack.classList.remove('btn-primary', 'active');
  btnBack.classList.add('btn-outline-primary');
  btnBoth.classList.remove('btn-primary', 'active');
  btnBoth.classList.add('btn-outline-primary');

  if (view === 'front') {
    frontCol.style.display = 'block';
    frontCol.className = 'col-12 col-md-8 col-lg-7 mx-auto';
    backCol.style.display = 'none';
    btnFront.classList.add('btn-primary', 'active');
    btnFront.classList.remove('btn-outline-primary');
  } else if (view === 'back') {
    frontCol.style.display = 'none';
    backCol.style.display = 'block';
    backCol.className = 'col-12 col-md-8 col-lg-7 mx-auto';
    btnBack.classList.add('btn-primary', 'active');
    btnBack.classList.remove('btn-outline-primary');
  } else {
    frontCol.style.display = 'block';
    frontCol.className = 'col-12 col-lg-6';
    backCol.style.display = 'block';
    backCol.className = 'col-12 col-lg-6';
    btnBoth.classList.add('btn-primary', 'active');
    btnBoth.classList.remove('btn-outline-primary');
  }
}

// Download KTA As High-Resolution PNG (300 DPI scale)
function downloadMemberCard(side) {
  if (typeof html2canvas === 'undefined') {
    alert('Modul pengunduh kartu digital sedang dimuat. Harap coba lagi dalam 2 detik.');
    return;
  }

  const memberNum = '<?= e($memberNumber) ?>'.replace(/[^a-zA-Z0-9_-]/g, '_');

  if (side === 'front') {
    const el = document.querySelector('#cardFrontCol .sci-membership-badge');
    const prevFrontDisplay = document.getElementById('cardFrontCol').style.display;
    document.getElementById('cardFrontCol').style.display = 'block';

    html2canvas(el, { scale: 3, useCORS: true, backgroundColor: null }).then(canvas => {
      document.getElementById('cardFrontCol').style.display = prevFrontDisplay || 'block';
      const link = document.createElement('a');
      link.download = `KTA-INI-Depan-${memberNum}.png`;
      link.href = canvas.toDataURL('image/png');
      link.click();
    });
  } else if (side === 'back') {
    const el = document.querySelector('#cardBackCol .sci-membership-badge');
    const backCol = document.getElementById('cardBackCol');
    const prevDisplay = backCol.style.display;
    backCol.style.display = 'block';

    html2canvas(el, { scale: 3, useCORS: true, backgroundColor: null }).then(canvas => {
      backCol.style.display = prevDisplay;
      const link = document.createElement('a');
      link.download = `KTA-INI-Belakang-${memberNum}.png`;
      link.href = canvas.toDataURL('image/png');
      link.click();
    });
  } else if (side === 'both') {
    downloadMemberCard('front');
    setTimeout(() => {
      downloadMemberCard('back');
    }, 1000);
  }
}

// Dedicated Certificate Print Function (Using Hidden Iframe for Zero Popup Blocking)
function printActiveCertificate() {
  const content = document.getElementById('printableCertificateDoc').innerHTML;
  let printFrame = document.getElementById('certificatePrintIframe');
  if (!printFrame) {
    printFrame = document.createElement('iframe');
    printFrame.id = 'certificatePrintIframe';
    printFrame.style.position = 'fixed';
    printFrame.style.right = '0';
    printFrame.style.bottom = '0';
    printFrame.style.width = '0';
    printFrame.style.height = '0';
    printFrame.style.border = '0';
    document.body.appendChild(printFrame);
  }
  const frameDoc = printFrame.contentWindow || printFrame.contentDocument.document || printFrame.contentDocument;
  frameDoc.document.open();
  frameDoc.document.write('<!DOCTYPE html><html><head><title>Surat Keterangan Anggota Aktif - INI</title>');
  frameDoc.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
  frameDoc.document.write('<style>');
  frameDoc.document.write('@page { size: A4 portrait; margin: 15mm 20mm; }');
  frameDoc.document.write('body { padding: 10px; font-family: "Times New Roman", Times, Georgia, serif; color: #000; background: #fff; line-height: 1.6; }');
  frameDoc.document.write('.official-letterhead { border-bottom: 3px double #0B3A82; margin-bottom: 20px; padding-bottom: 12px; }');
  frameDoc.document.write('.sci-official-seal { border: 2px dashed #0B3A82; width: 50px; height: 50px; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 6px; font-weight: bold; color: #0B3A82; }');
  frameDoc.document.write('table { width: 100%; }');
  frameDoc.document.write('td { padding: 4px 6px; }');
  frameDoc.document.write('@media print { body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; } }');
  frameDoc.document.write('</style>');
  frameDoc.document.write('</head><body>');
  frameDoc.document.write(content);
  frameDoc.document.write('</body></html>');
  frameDoc.document.close();

  setTimeout(() => {
    try {
      printFrame.contentWindow.focus();
      printFrame.contentWindow.print();
    } catch (e) {
      console.error('Iframe print error, falling back to window.print():', e);
      window.print();
    }
  }, 350);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
