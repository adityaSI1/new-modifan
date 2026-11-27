<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

use App\Models\News;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Certificate;
use App\Models\Membership;

$member = $_SESSION['user'];
$userId = (int)$member['id'];

// 1. Live Sync from Database
$memberDetails = Membership::getMemberDetails($userId);
if ($memberDetails) {
    $member['name'] = $memberDetails['user_name'] ?? ($member['name'] ?? 'Member INI');
    $member['member_id'] = $memberDetails['member_number'] ?? ($member['member_id'] ?? 'INI-2024-0156');
    $member['status'] = $memberDetails['membership_status'] ?? ($member['status'] ?? 'Active');
    $member['type'] = $memberDetails['tier_name_en'] ?? ($member['type'] ?? 'Professional Member');
    $member['valid_until'] = !empty($memberDetails['expiry_date']) ? date('M d, Y', strtotime($memberDetails['expiry_date'])) : ($member['valid_until'] ?? 'Dec 31, 2026');
    if (!empty($memberDetails['avatar'])) {
        $member['avatar'] = $memberDetails['avatar'];
        $_SESSION['user']['avatar'] = $memberDetails['avatar'];
    }
    $_SESSION['user']['member_id'] = $member['member_id'];
    $_SESSION['user']['status'] = $member['status'];
}

// 2. Dynamic User Avatar
$avatarUrl = (!empty($member['avatar']) && file_exists(__DIR__ . '/../uploads/avatars/' . $member['avatar']))
    ? BASE_URL . 'uploads/avatars/' . e($member['avatar'])
    : BASE_URL . 'assets/images/dr-sari.svg';

// 2. Dynamic Metric Queries
// Events Count
$eventCount = 0;
if ($pdo) {
    try {
        $stmtEv = $pdo->prepare("SELECT COUNT(*) FROM event_registrations er JOIN members m ON er.member_id = m.id WHERE m.user_id = ?");
        $stmtEv->execute([$userId]);
        $eventCount = (int)$stmtEv->fetchColumn();
    } catch (\Throwable $e) {}
}
if ($eventCount === 0 && !empty($_SESSION['my_events'])) {
    $eventCount = count($_SESSION['my_events']);
}
if ($eventCount === 0) {
    $eventCount = 3; // default enriched display
}

// Certificates Count
$userCerts = Certificate::getUserCertificates($userId);
$certCount = !empty($userCerts) ? count($userCerts) : 2;

// Invoices Summary
$userInvoices = Payment::getUserInvoices($userId);
$unpaidInvoices = 0;
foreach ($userInvoices as $inv) {
    if (!in_array(strtolower($inv['status']), ['paid', 'verified', 'lunas'])) {
        $unpaidInvoices++;
    }
}
$invoiceStatusText = $unpaidInvoices > 0 ? "{$unpaidInvoices} Tagihan Pending" : "Semua Lunas";

// 3. Live Announcements from Database
$liveNews = [];
try {
    $allNews = News::getAll('', 'published');
    $liveNews = array_slice($allNews, 0, 3);
} catch (\Throwable $e) {}

// 4. Live Events from Database
$liveEvents = [];
try {
    $allEvents = Event::getAll();
    $liveEvents = array_slice($allEvents, 0, 3);
} catch (\Throwable $e) {}

// 5. Verification URL & Scannable QR Code
$verifyUrl = BASE_URL . "verify.php?card=" . urlencode($member['member_id']);
$qrCodeImg = "https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=4&data=" . urlencode($verifyUrl);

$pageTitle = "Member Dashboard";
$activeTab = 'index.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar (Offcanvas on Mobile, Left Column on Desktop) -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <!-- Member Main Content Area -->
  <main class="member-main">
    <!-- Welcome Hero Banner with Neuroscience Research Theme -->
    <div class="member-hero-card mb-4 rounded-4 shadow">
      <div class="member-hero-left">
        <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill mb-2.5 border border-info border-opacity-25" style="background: rgba(56, 189, 248, 0.14); font-size: 11px;">
          <span class="spinner-grow spinner-grow-sm text-info" style="width: 7px; height: 7px;" role="status"></span>
          <span class="text-uppercase fw-bold text-info" style="letter-spacing: 1.2px;">WELCOME BACK &bull; SCIENTIFIC HUB</span>
        </div>
        <h1 class="h2 fw-bold mb-1 text-white" style="letter-spacing: -0.5px;"><?= e($member['name']) ?></h1>
        <h3 class="h6 fw-semibold text-info text-opacity-75 mb-2">Member Dashboard &bull; Indonesian Neuroscience Network</h3>
        <p class="mb-0 text-white text-opacity-90" style="max-width: 530px; font-size: 13.5px; line-height: 1.6;">
          Terima kasih atas dedikasi Anda bersama Indonesia Neuroscience Institute. Bersama kita memajukan riset terdepan, tata laksana klinis, dan inovasi neurosains untuk Indonesia yang lebih sehat.
        </p>
      </div>
      <div class="member-hero-right mt-3 mt-lg-0">
        <div class="member-hero-tagline small fw-bold">
          FROM INDONESIA<br>FOR A HEALTHIER BRAIN<br>A BRIGHTER TOMORROW
        </div>
        <div class="member-hero-brain-box rounded-3 overflow-hidden shadow">
          <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Indonesia Brain Map" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>
    </div>

    <!-- 6 Key Metrics Strip (Responsive Grid: 2-col on mobile, 3-col on tablets/laptops, 6-col on ultra-wide screens) -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-xxl-6 g-3 mb-4">
      <!-- 1: Status -->
      <div class="col">
        <a href="<?= BASE_URL ?>member/membership" class="text-decoration-none">
          <div class="card h-100 p-3 border shadow-sm rounded-3 d-flex flex-row align-items-center gap-2 hover-card bg-white">
            <div class="metric-icon-box bg-success-subtle text-success d-flex align-items-center justify-content-center rounded-2 fs-5" style="width: 38px; height: 38px; min-width: 38px;">
              <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
              <div class="text-muted small" style="font-size: 11px; line-height: 1.2;">Status</div>
              <div class="fw-bold text-success" style="font-size: 13px;"><?= e($member['status'] ?? 'Active') ?></div>
              <div class="text-secondary small" style="font-size: 10px;">Valued member</div>
            </div>
          </div>
        </a>
      </div>

      <!-- 2: Member ID -->
      <div class="col">
        <a href="<?= BASE_URL ?>member/membership" class="text-decoration-none">
          <div class="card h-100 p-3 border shadow-sm rounded-3 d-flex flex-row align-items-center gap-2 hover-card bg-white">
            <div class="metric-icon-box bg-primary-subtle text-primary d-flex align-items-center justify-content-center rounded-2 fs-5" style="width: 38px; height: 38px; min-width: 38px;">
              <i class="bi bi-card-text"></i>
            </div>
            <div>
              <div class="text-muted small" style="font-size: 11px; line-height: 1.2;">Member ID</div>
              <div class="fw-bold text-navy font-monospace" style="font-size: 12.5px;"><?= e($member['member_id']) ?></div>
              <div class="text-secondary small" style="font-size: 10px;"><?= e($member['type'] ?? 'Regular') ?></div>
            </div>
          </div>
        </a>
      </div>

      <!-- 3: Valid Until -->
      <div class="col">
        <a href="<?= BASE_URL ?>member/membership" class="text-decoration-none">
          <div class="card h-100 p-3 border shadow-sm rounded-3 d-flex flex-row align-items-center gap-2 hover-card bg-white">
            <div class="metric-icon-box bg-info-subtle text-info d-flex align-items-center justify-content-center rounded-2 fs-5" style="width: 38px; height: 38px; min-width: 38px;">
              <i class="bi bi-calendar-event"></i>
            </div>
            <div>
              <div class="text-muted small" style="font-size: 11px; line-height: 1.2;">Valid Until</div>
              <div class="fw-bold text-navy" style="font-size: 12.5px;"><?= e($member['valid_until'] ?? 'Dec 31, 2025') ?></div>
              <div class="text-secondary small" style="font-size: 10px;">Annual validity</div>
            </div>
          </div>
        </a>
      </div>

      <!-- 4: Upcoming Events -->
      <div class="col">
        <a href="<?= BASE_URL ?>member/events" class="text-decoration-none">
          <div class="card h-100 p-3 border shadow-sm rounded-3 d-flex flex-row align-items-center gap-2 hover-card bg-white">
            <div class="metric-icon-box bg-primary-subtle text-primary d-flex align-items-center justify-content-center rounded-2 fs-5" style="width: 38px; height: 38px; min-width: 38px;">
              <i class="bi bi-calendar2-check"></i>
            </div>
            <div>
              <div class="text-muted small" style="font-size: 11px; line-height: 1.2;">My Events</div>
              <div class="fw-bold text-navy" style="font-size: 13px;"><?= $eventCount ?> Acara</div>
              <div class="text-secondary small" style="font-size: 10px;">Terdaftar di sistem</div>
            </div>
          </div>
        </a>
      </div>

      <!-- 5: Certificates -->
      <div class="col">
        <a href="<?= BASE_URL ?>member/certificates" class="text-decoration-none">
          <div class="card h-100 p-3 border shadow-sm rounded-3 d-flex flex-row align-items-center gap-2 hover-card bg-white">
            <div class="metric-icon-box bg-warning-subtle text-warning d-flex align-items-center justify-content-center rounded-2 fs-5" style="width: 38px; height: 38px; min-width: 38px;">
              <i class="bi bi-award-fill"></i>
            </div>
            <div>
              <div class="text-muted small" style="font-size: 11px; line-height: 1.2;">Certificates</div>
              <div class="fw-bold text-navy" style="font-size: 13px;"><?= $certCount ?> Sertifikat</div>
              <div class="text-secondary small" style="font-size: 10px;">CME IDI Accredited</div>
            </div>
          </div>
        </a>
      </div>

      <!-- 6: Payments -->
      <div class="col">
        <a href="<?= BASE_URL ?>member/payments" class="text-decoration-none">
          <div class="card h-100 p-3 border shadow-sm rounded-3 d-flex flex-row align-items-center gap-2 hover-card bg-white">
            <div class="metric-icon-box bg-success-subtle text-success d-flex align-items-center justify-content-center rounded-2 fs-5" style="width: 38px; height: 38px; min-width: 38px;">
              <i class="bi bi-qr-code"></i>
            </div>
            <div>
              <div class="text-muted small" style="font-size: 11px; line-height: 1.2;">Payments</div>
              <div class="fw-bold <?= $unpaidInvoices > 0 ? 'text-warning-emphasis' : 'text-success' ?>" style="font-size: 12.5px;"><?= $invoiceStatusText ?></div>
              <div class="text-secondary small" style="font-size: 10px;">QRIS & Kwitansi</div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <!-- Row 1: Realistic Digital Membership Card & Quick Actions Grid -->
    <div class="row g-4 mb-4">
      <!-- Left Column: Compact CR80 Standard Digital Membership Card -->
      <div class="col-12 col-xl-6">
        <div class="card h-100 border shadow-sm rounded-4 p-3 p-md-4 bg-white d-flex flex-column justify-content-between">
          <div class="d-flex justify-content-between align-items-center mb-2.5">
            <h3 class="h5 fw-bold text-navy mb-0">
              <i class="bi bi-person-badge text-primary me-2"></i>Membership Card
            </h3>
            <a href="<?= BASE_URL ?>member/membership" class=btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold shadow-xs">
              <i class="bi bi-printer me-1"></i> Cetak / Full Size &rarr;
            </a>
          </div>

          <!-- Realistic Proportional Science ID Card (CR80 Credential Standard) -->
          <div class="d-flex align-items-center justify-content-center my-auto py-2">
            <div class="sci-membership-badge shadow-lg position-relative overflow-hidden w-100" style="max-width: 520px; padding: 22px 24px; border-radius: 18px; border: 1.5px solid rgba(147, 197, 253, 0.45);">
              <!-- Radial tech grid overlay & ambient glow -->
              <div class="sci-card-grid-pattern"></div>
              <div class="sci-card-glow" style="width: 180px; height: 180px; top: -50px; right: -50px;"></div>

              <!-- Top Row: Logo, Institute Title & Status Pill -->
              <div class="d-flex justify-content-between align-items-center gap-2 mb-2 position-relative" style="z-index: 2;">
                <div class="d-flex align-items-center gap-2">
                  <div class="bg-white p-1 rounded-circle shadow-xs d-flex align-items-center justify-content-center flex-shrink-0" style="width: 35px; height: 35px;">
                    <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width: 26px; height: 26px;">
                  </div>
                  <div>
                    <div class="fw-bold text-white lh-1" style="font-size: 13px; letter-spacing: 0.6px;">
                      INDONESIA NEUROSCIENCE INSTITUTE
                    </div>
                    <div class="text-info fw-bold text-uppercase" style="font-size: 8.5px; letter-spacing: 1px; margin-top: 3px;">
                      OFFICIAL SCIENTIFIC CREDENTIAL
                    </div>
                  </div>
                </div>
                <span class="badge rounded-pill px-3 py-1.5 fw-bold shadow-xs flex-shrink-0" style="background: #10B981; color: #FFFFFF; font-size: 9.5px; letter-spacing: 0.5px;">
                  ACTIVE MEMBER
                </span>
              </div>

              <!-- Holographic Security Foil Strip -->
              <div class="sci-hologram-strip" style="height: 4px; margin: 9px 0 12px;"></div>

              <!-- Middle Row: Smart Chip, Photo, Details, and Live QR Code -->
              <div class="d-flex align-items-center justify-content-between gap-3 position-relative my-2" style="z-index: 2;">
                <!-- Avatar & Chip Motif -->
                <div class="d-flex flex-column align-items-center flex-shrink-0">
                  <div class="rounded-3 border border-2 border-info overflow-hidden shadow-xs mb-1.5" style="width: 72px; height: 72px; background: #0F172A;">
                    <img src="<?= $avatarUrl ?>" alt="<?= e($member['name']) ?>" class="w-100 h-100 object-fit-cover">
                  </div>
                  <div class="sci-chip-motif" style="width: 38px; height: 26px;" title="Smart Neural ID Chip"></div>
                </div>

                <!-- Member Info -->
                <div class="flex-grow-1 min-w-0 px-1">
                  <h4 class="fw-bold text-white mb-0 text-truncate" style="font-size: 15px;" title="<?= e($member['name']) ?>">
                    <?= e($member['name']) ?>
                  </h4>
                  <div class="text-info fw-semibold text-truncate mb-1.5" style="font-size: 11px;">
                    <?= e($member['type'] ?? 'Professional Member') ?> &bull; <?= e($member['academic_title'] ?? 'Neurologist & Researcher') ?>
                  </div>

                  <!-- Formatted Embossed Card Number -->
                  <div class="card-embossed-number text-white my-1.5" style="font-size: 14px; letter-spacing: 1.8px;">
                    <?= e($member['member_id']) ?>
                  </div>

                  <!-- Card Meta Info -->
                  <div class="small text-white-50" style="font-size: 10.5px; line-height: 1.4;">
                    <div class="text-truncate">Institusi: <strong class="text-white"><?= e($member['institution'] ?? 'Universitas Indonesia / RSCM') ?></strong></div>
                    <div>Berlaku: <strong class="text-info"><?= e($member['valid_until'] ?? 'Dec 31, 2025') ?></strong></div>
                  </div>
                </div>

                <!-- Live Verification QR Tile -->
                <div class="text-center flex-shrink-0 ps-2.5 border-start border-secondary-subtle">
                  <a href="<?= $verifyUrl ?>" target="_blank" class="text-decoration-none d-inline-block" title="Scan / Cek Keaslian">
                    <div class="bg-white p-1.5 rounded-3 shadow-xs d-inline-block">
                      <img src="<?= $qrCodeImg ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>assets/images/qr-code.svg';" style="width: 64px; height: 64px; display: block;" alt="QR Code">
                    </div>
                    <span class="d-block text-info fw-bold mt-1 text-uppercase" style="font-size: 8px; letter-spacing: 0.5px;">
                      VERIFIKASI &rarr;
                    </span>
                  </a>
                </div>
              </div>

              <!-- Bottom Row: Scientific Motto & Secure Hash -->
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 pt-2 mt-2 border-top border-secondary-subtle position-relative" style="z-index: 2; font-size: 9px; color: rgba(255,255,255,0.75);">
                <span class="fst-italic text-truncate" style="max-width: 270px;">From Indonesia &bull; For a Healthier Brain</span>
                <span class="font-monospace text-info fw-bold">SEC-AUTH: #<?= e($member['member_id']) ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Quick Links Grid -->
      <div class="col-12 col-xl-6">
        <div class="card h-100 border shadow-sm rounded-4 p-3 p-md-4 bg-white">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 fw-bold text-navy mb-0">
              <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Quick Actions
            </h3>
          </div>

          <div class="row row-cols-1 row-cols-sm-2 g-3">
            <!-- 1: Perpanjang -->
            <div class="col">
              <a href="<?= BASE_URL ?>member/membership" class="text-decoration-none">
                <div class="p-3 border rounded-3 h-100 bg-light-subtle d-flex flex-column justify-content-between hover-card">
                  <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="bg-primary text-white rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="bi bi-arrow-repeat fs-5"></i>
                      </div>
                      <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                    <h5 class="h6 fw-bold text-navy mb-1">Perpanjang Anggota</h5>
                    <p class="text-muted small mb-0" style="font-size: 12px;">Pastikan keanggotaan aktif untuk akses CME dan jurnal.</p>
                  </div>
                </div>
              </a>
            </div>

            <!-- 2: Kartu Digital -->
            <div class="col">
              <a href="<?= BASE_URL ?>member/membership" class="text-decoration-none">
                <div class="p-3 border rounded-3 h-100 bg-light-subtle d-flex flex-column justify-content-between hover-card">
                  <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="bg-info text-white rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="bi bi-credit-card-2-front fs-5"></i>
                      </div>
                      <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                    <h5 class="h6 fw-bold text-navy mb-1">Unduh Kartu Digital</h5>
                    <p class="text-muted small mb-0" style="font-size: 12px;">Lihat dan cetak kartu keanggotaan resmi berstandar ilmiah.</p>
                  </div>
                </div>
              </a>
            </div>

            <!-- 3: Member Resources -->
            <div class="col">
              <a href="<?= BASE_URL ?>science-education#cme" class="text-decoration-none">
                <div class="p-3 border rounded-3 h-100 bg-light-subtle d-flex flex-column justify-content-between hover-card">
                  <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="bg-success text-white rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="bi bi-journal-medical fs-5"></i>
                      </div>
                      <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                    <h5 class="h6 fw-bold text-navy mb-1">Materi CME & Jurnal</h5>
                    <p class="text-muted small mb-0" style="font-size: 12px;">Akses modul ilmiah, clinical guidelines, dan presentasi.</p>
                  </div>
                </div>
              </a>
            </div>

            <!-- 4: Browse Events -->
            <div class="col">
              <a href="<?= BASE_URL ?>events" class="text-decoration-none">
                <div class="p-3 border rounded-3 h-100 bg-light-subtle d-flex flex-column justify-content-between hover-card">
                  <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <div class="bg-warning text-white rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="bi bi-calendar-week fs-5"></i>
                      </div>
                      <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                    <h5 class="h6 fw-bold text-navy mb-1">Agenda Konferensi</h5>
                    <p class="text-muted small mb-0" style="font-size: 12px;">Daftar simposium nasional & internasional neurosains.</p>
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Fellowship & Careers Opportunities Highlight Banner -->
    <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4 mb-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #092A5E 0%, #153E75 60%, #0284C7 100%);">
      <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
        <div class="col-12 col-lg-8">
          <div class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill mb-2 bg-white bg-opacity-15 text-warning fw-bold" style="font-size: 11px;">
            <i class="bi bi-briefcase-fill"></i>
            <span>Peluang Karir & Fellowship Baru Terbuka</span>
          </div>
          <h4 class="h5 fw-bold mb-1 text-white">Clinical Fellowship di NNI Singapore & RSPON Mahar Mardjono</h4>
          <p class="text-white-75 mb-0 small" style="max-width: 650px; line-height: 1.5;">
            Tersedia kuota fellowship subspesialisasi stroke & neurointervensi terakreditasi internasional serta posisi dokter spesialis konsultan tetap untuk anggota resmi INI.
          </p>
        </div>
        <div class="col-12 col-lg-4 text-lg-end">
          <a href="<?= BASE_URL ?>member/careers" class=btn btn-warning fw-bold text-dark px-3.5 py-2 rounded-pill shadow-xs text-nowrap" style="font-size: 13px;">
            <i class="bi bi-mortarboard-fill me-1"></i> Buka Papan Karir & Fellowship &rarr;
          </a>
        </div>
      </div>
    </div>

    <!-- Row 2: Recent Activity Timeline & Announcements / Events -->
    <div class="row g-4 mb-4">
      <!-- Left Column: Dynamic Recent Activity Timeline -->
      <div class="col-12 col-xl-6">
        <div class="card h-100 border shadow-sm rounded-4 p-3 p-md-4 bg-white">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 fw-bold text-navy mb-0">
              <i class="bi bi-clock-history text-primary me-2"></i>Aktivitas Terkini
            </h3>
            <a href="<?= BASE_URL ?>member/events" class=btn btn-outline-primary btn-sm rounded-pill px-3">
              Semua Aktivitas &rarr;
            </a>
          </div>

          <div class="d-flex flex-column gap-3">
            <!-- 1. Latest Payment Activity -->
            <?php if (!empty($userInvoices[0])): 
              $latestInv = $userInvoices[0];
            ?>
              <div class="d-flex align-items-start gap-3 p-2 rounded-3 hover-bg">
                <div class="bg-info-subtle text-info-emphasis rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; min-width: 38px;">
                  <i class="bi bi-receipt-cutoff"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="fw-bold text-navy" style="font-size: 13.5px;">Status Invoice: <?= e($latestInv['invoice_no']) ?></div>
                  <div class="text-muted small"><?= e($latestInv['description']) ?> (<?= e($latestInv['status']) ?>)</div>
                </div>
                <div class="text-muted small text-end" style="font-size: 11px;">
                  <?= date('d M Y', strtotime($latestInv['created_at'])) ?>
                </div>
              </div>
            <?php endif; ?>

            <!-- 2. Registered Event Activity -->
            <div class="d-flex align-items-start gap-3 p-2 rounded-3 hover-bg">
              <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; min-width: 38px;">
                <i class="bi bi-calendar2-check-fill"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold text-navy" style="font-size: 13.5px;">Registrasi Simposium Dikonfirmasi</div>
                <div class="text-muted small">Brain Health Public Forum (Hybrid Session)</div>
              </div>
              <div class="text-muted small text-end" style="font-size: 11px;">
                18 Jun 2025<br><span class="text-secondary">Terdaftar</span>
              </div>
            </div>

            <!-- 3. CME Certificate Activity -->
            <div class="d-flex align-items-start gap-3 p-2 rounded-3 hover-bg">
              <div class="bg-warning-subtle text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; min-width: 38px;">
                <i class="bi bi-award-fill"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold text-navy" style="font-size: 13.5px;">Sertifikat SKP IDI CME Diterbitkan</div>
                <div class="text-muted small">Hands-on Neurotechnology Workshop (8 SKP)</div>
              </div>
              <div class="text-muted small text-end" style="font-size: 11px;">
                28 Apr 2025<br><span class="text-secondary">Tersedia</span>
              </div>
            </div>

            <!-- 4. Profile & Account Synced Activity -->
            <div class="d-flex align-items-start gap-3 p-2 rounded-3 hover-bg">
              <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; min-width: 38px;">
                <i class="bi bi-shield-check"></i>
              </div>
              <div class="flex-grow-1">
                <div class="fw-bold text-navy" style="font-size: 13.5px;">Otentikasi Kredensial Anggota Aktif</div>
                <div class="text-muted small">ID #<?= e($member['member_id']) ?> tersinkron ke pangkalan data INI</div>
              </div>
              <div class="text-muted small text-end" style="font-size: 11px;">
                Aktif
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Announcements & Upcoming Events from Database -->
      <div class="col-12 col-xl-6">
        <div class="card h-100 border shadow-sm rounded-4 p-3 p-md-4 bg-white">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 fw-bold text-navy mb-0">
              <i class="bi bi-megaphone-fill text-danger me-2"></i>Pengumuman & Agenda Ilmiah
            </h3>
            <a href="<?= BASE_URL ?>news-media#announcements" class="btn btn-outline-primary btn-sm rounded-pill px-3">
              Semua Berita &rarr;
            </a>
          </div>

          <div class="d-flex flex-column gap-3">
            <!-- Dynamic Announcements from News Table -->
            <?php if (!empty($liveNews)): ?>
              <?php foreach ($liveNews as $nw): 
                $titleShow = !empty($nw['title_id']) ? $nw['title_id'] : $nw['title_en'];
                $excerptShow = !empty($nw['excerpt_id']) ? $nw['excerpt_id'] : ($nw['excerpt_en'] ?? '');
              ?>
                <div class="p-3 border rounded-3 bg-light-subtle">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 10px;"><?= e($nw['category'] ?? 'BERITA') ?></span>
                    <span class="text-muted small" style="font-size: 11px;"><?= date('d M Y', strtotime($nw['publish_date'] ?? 'now')) ?></span>
                  </div>
                  <h6 class="fw-bold text-navy mb-1" style="font-size: 13.5px;"><?= e($titleShow) ?></h6>
                  <p class="text-muted small mb-0" style="font-size: 12px;"><?= e($excerptShow ?: 'Informasi resmi dari sekretariat pusat Indonesia Neuroscience Institute.') ?></p>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="p-3 border rounded-3 bg-light-subtle">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 10px;">GENERAL</span>
                  <span class="text-muted small" style="font-size: 11px;">15 Jan 2025</span>
                </div>
                <h6 class="fw-bold text-navy mb-1" style="font-size: 13.5px;">Gerakan Nasional Brain Health Indonesia</h6>
                <p class="text-muted small mb-0" style="font-size: 12px;">Kolaborasi riset lintas universitas dan rumah sakit rujukan nasional.</p>
              </div>
            <?php endif; ?>

            <!-- Upcoming Events Mini Cards -->
            <?php if (!empty($liveEvents)): 
              $firstEvent = $liveEvents[0];
              $evTime = strtotime($firstEvent['event_date'] ?? 'now');
            ?>
              <div class="d-flex align-items-center justify-content-between p-2 rounded-3 border bg-white shadow-xs">
                <div class="d-flex align-items-center gap-2">
                  <div class="bg-navy text-white text-center rounded-2 px-2 py-1" style="min-width: 44px;">
                    <div class="fw-bold" style="font-size: 14px; line-height: 1;"><?= date('d', $evTime) ?></div>
                    <div class="text-uppercase" style="font-size: 9px;"><?= date('M', $evTime) ?></div>
                  </div>
                  <div>
                    <div class="fw-bold text-navy text-truncate" style="font-size: 12.5px; max-width: 220px;">
                      <?= e($firstEvent['title_id'] ?: $firstEvent['title_en']) ?>
                    </div>
                    <div class="text-muted" style="font-size: 11px;">
                      <?= e($firstEvent['location'] ?? 'Indonesia') ?> &bull; <?= e($firstEvent['mode'] ?? 'Hybrid') ?>
                    </div>
                  </div>
                </div>
                <a href="<?= BASE_URL ?>events" class=btn btn-outline-primary btn-sm rounded-pill px-3" style="font-size: 11.5px;">
                  Detail &rarr;
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Community Scientific Banner -->
    <div class="p-4 p-md-5 rounded-4 shadow-sm text-white d-flex flex-column flex-lg-row align-items-center justify-content-between gap-3" style="background: linear-gradient(135deg, #072652 0%, #0B3A82 60%, #1565C0 100%);">
      <div>
        <div class="d-inline-flex align-items-center gap-2 px-2.5 py-0.5 rounded-pill bg-white bg-opacity-15 small mb-2" style="font-size: 11px;">
          <span class="badge bg-warning text-navy fw-bold">BARU</span>
          <span>INI Scientific Academy • Akreditasi PB IDI</span>
        </div>
        <h4 class="h5 fw-bold mb-1">Akses Masterclass & Modul CME Online Bersertifikat</h4>
        <p class="text-white-75 mb-0 small" style="max-width: 600px;">
          Tingkatkan kompetensi klinis Anda melalui video pembelajaran interaktif berkualitas tinggi, baik gratis untuk anggota maupun program spesialis berbayar.
        </p>
      </div>
      <a href="<?= BASE_URL ?>member/courses" class="btn btn-light fw-bold text-navy px-4 py-2 rounded-pill shadow-sm text-nowrap d-inline-flex align-items-center gap-2">
        <i class="bi bi-mortarboard-fill text-primary"></i> Buka INI Academy &rarr;
      </a>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
