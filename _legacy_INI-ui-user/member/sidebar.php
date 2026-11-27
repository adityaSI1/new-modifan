<?php
/**
 * Shared Responsive Member Sidebar Component
 * Indonesia Neuroscience Institute (INI)
 * Uses Bootstrap 5 Offcanvas for Seamless Mobile/Tablet Responsiveness
 */
$currentMemberPage = basename($_SERVER['PHP_SELF']);
$memberUser = $_SESSION['user'] ?? [];
if ($memberUser && isset($memberUser['id']) && empty($memberUser['avatar'])) {
    $dbUser = \App\Models\User::find((int)$memberUser['id']);
    if ($dbUser && !empty($dbUser['avatar'])) {
        $_SESSION['user']['avatar'] = $dbUser['avatar'];
        $memberUser['avatar'] = $dbUser['avatar'];
    }
}
$activeTab = $activeTab ?? $currentMemberPage;

$sidebarAvatarUrl = (!empty($memberUser['avatar']) && file_exists(__DIR__ . '/../uploads/avatars/' . $memberUser['avatar']))
    ? BASE_URL . 'uploads/avatars/' . e($memberUser['avatar'])
    : BASE_URL . 'assets/images/dr-sari.svg';
?>

<!-- Mobile Sticky Sub-Nav Bar (Shown on screens < 992px) -->
<div class="d-lg-none bg-white border-bottom shadow-sm px-3 py-2 sticky-top" style="z-index: 1020;">
  <div class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <div class="rounded-circle overflow-hidden border border-primary shadow-xs flex-shrink-0" style="width:34px; height:34px; background:#0F172A;">
        <img src="<?= $sidebarAvatarUrl ?>" alt="Avatar" class="w-100 h-100 object-fit-cover">
      </div>
      <div>
        <div class="fw-bold text-navy" style="font-size: 13.5px; line-height: 1.2;">Member Portal</div>
        <div class="text-muted" style="font-size: 11px;">INI Community</div>
      </div>
    </div>
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-light btn-sm rounded-circle border shadow-xs position-relative p-0 d-flex align-items-center justify-content-center" type="button" onclick="openNotificationCenterModal(event)" data-bs-toggle="modal" data-bs-target="#notificationCenterModal" title="Pemberitahuan & Notifikasi" style="width: 32px; height: 32px; background: #FFFFFF; cursor: pointer;">
        <i class="bi bi-bell-fill text-primary" style="font-size: 13px; pointer-events: none;"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 8px; padding: 2px 4px; pointer-events: none;">3</span>
      </button>
      <button class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 fw-bold" type="button" data-bs-toggle="offcanvas" data-bs-target="#memberSidebarOffcanvas" aria-controls="memberSidebarOffcanvas">
        <i class="bi bi-list fs-5"></i>
        <span>Menu</span>
      </button>
    </div>
  </div>
</div>

<!-- Responsive Member Sidebar (Offcanvas on Mobile/Tablet, Standard Column on Desktop >= 992px) -->
<div class="offcanvas-lg offcanvas-start member-sidebar bg-white border-end shadow-sm" tabindex="-1" id="memberSidebarOffcanvas" aria-labelledby="memberSidebarOffcanvasLabel" style="width: 270px; min-width: 270px;">
  <div class="offcanvas-header border-bottom py-3 px-3 d-flex d-lg-none justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width: 30px; height: 30px;">
      <div>
        <h6 class="offcanvas-title fw-bold text-navy mb-0" id="memberSidebarOffcanvasLabel">Member Portal</h6>
        <span class="text-muted small">Indonesia Neuroscience Inst.</span>
      </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#memberSidebarOffcanvas" aria-label="Close"></button>
  </div>

  <!-- Sidebar Desktop Header -->
  <div class="sidebar-header d-none d-lg-block">
    <div class="sidebar-brand-title">
      <i class="bi bi-person-badge text-primary fs-5"></i>
      <span>Member Portal</span>
    </div>
    <div class="sidebar-brand-subtitle">INI Community Area</div>
  </div>

  <!-- User Quick Profile Card & Notification Bell -->
  <div class="p-3 mx-2 my-2 rounded-3 bg-light border d-flex align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-2 overflow-hidden">
      <div class="rounded-circle overflow-hidden shadow-sm border border-2 border-primary flex-shrink-0" style="width: 42px; height: 42px; min-width: 42px; background: #0F172A;">
        <img src="<?= $sidebarAvatarUrl ?>" alt="<?= e($memberUser['name'] ?? 'Member') ?>" class="w-100 h-100 object-fit-cover">
      </div>
      <div class="overflow-hidden">
        <div class="fw-bold text-truncate text-navy" style="font-size: 13px;" title="<?= e($memberUser['name'] ?? 'Member') ?>">
          <?= e($memberUser['name'] ?? 'Member INI') ?>
        </div>
        <div class="d-flex align-items-center gap-1">
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 10px;">
            <?= e($memberUser['role'] ?? ($memberUser['role_slug'] ?? 'Member')) ?>
          </span>
          <span class="text-muted text-truncate" style="font-size: 10px;">
            <?= e($memberUser['member_id'] ?? '') ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Notification Bell Button -->
    <div class="flex-shrink-0">
      <button class="btn btn-white btn-sm rounded-circle border shadow-xs position-relative p-0 d-flex align-items-center justify-content-center" id="notifBellDesktopBtn" type="button" onclick="openNotificationCenterModal(event)" data-bs-toggle="modal" data-bs-target="#notificationCenterModal" title="Pemberitahuan & Notifikasi" style="width: 34px; height: 34px; background: #FFFFFF; cursor: pointer;">
        <i class="bi bi-bell-fill text-primary" style="font-size: 14px; pointer-events: none;"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 8px; padding: 2px 4px; pointer-events: none;">3</span>
      </button>
    </div>
  </div>

  <!-- Navigation Menu Links -->
  <div class="offcanvas-body p-0 d-flex flex-column flex-grow-1">
    <ul class="sidebar-menu flex-grow-1 px-2 py-1 list-unstyled mb-0">
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/index.php" class="<?= in_array($activeTab, ['index.php', 'dashboard']) ? 'active' : '' ?>">
          <i class="bi bi-grid-1x2-fill"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/profile.php" class="<?= in_array($activeTab, ['profile.php', 'profile']) ? 'active' : '' ?>">
          <i class="bi bi-person-vcard-fill"></i>
          <span>My Profile</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/membership.php" class="<?= in_array($activeTab, ['membership.php', 'membership']) ? 'active' : '' ?>">
          <i class="bi bi-card-heading"></i>
          <span>My Membership</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/payments.php" class="<?= in_array($activeTab, ['payments.php', 'payments']) ? 'active' : '' ?>">
          <i class="bi bi-credit-card-2-front-fill"></i>
          <span>My Payments</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/events.php" class="<?= in_array($activeTab, ['events.php', 'events']) ? 'active' : '' ?>">
          <i class="bi bi-calendar2-check-fill"></i>
          <span>My Events</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/certificates.php" class="<?= in_array($activeTab, ['certificates.php', 'certificates', 'certificate-view.php', 'transcript-view.php']) ? 'active' : '' ?>">
          <i class="bi bi-award-fill"></i>
          <span>My Certificates</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/directory.php" class="<?= in_array($activeTab, ['directory.php', 'directory']) ? 'active' : '' ?>">
          <i class="bi bi-people-fill"></i>
          <span>Member Directory</span>
        </a>
      </li>

      <li class="nav-divider my-2 border-top"></li>
      <li class="px-3 py-1 text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.8px;">
        Eksternal & CME
      </li>

      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/resources.php" class="<?= in_array($activeTab, ['resources.php', 'resources']) ? 'active' : '' ?>">
          <i class="bi bi-journal-bookmark-fill"></i>
          <span>Clinical Guidelines & PPK</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/grants.php" class="<?= in_array($activeTab, ['grants.php', 'grants']) ? 'active' : '' ?>">
          <i class="bi bi-mortarboard-fill"></i>
          <span>Grants & Travel Awards</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>member/careers.php" class="<?= in_array($activeTab, ['careers.php', 'careers', 'fellowships.php']) ? 'active' : '' ?>">
          <i class="bi bi-briefcase-fill"></i>
          <span>Careers & Fellowships</span>
          <span class="badge bg-success-subtle text-success ms-auto fw-bold" style="font-size: 9.5px;">Baru</span>
        </a>
      </li>
      <li class="mb-1">
        <a href="<?= BASE_URL ?>news-media.php#announcements" target="_blank">
          <i class="bi bi-megaphone-fill"></i>
          <span>Announcements</span>
        </a>
      </li>

      <li class="nav-divider my-2 border-top"></li>

      <li class="mb-2">
        <a href="<?= BASE_URL ?>member/logout.php" class="logout-link text-danger">
          <i class="bi bi-box-arrow-right"></i>
          <span>Logout</span>
        </a>
      </li>
    </ul>

    <!-- Footer helper in offcanvas -->
    <div class="p-3 text-center border-top text-muted small bg-light d-none d-lg-block" style="font-size: 11px;">
      &copy; <?= date('Y') ?> INI Member Portal<br>
      <span class="text-secondary">v2.5.0 Connected</span>
    </div>
  </div>
</div>

<!-- ==========================================================================
     GLOBAL NOTIFICATION CENTER MODAL (PUSAT NOTIFIKASI PORTAL ANGGOTA)
     ========================================================================== -->
<div class="modal fade" id="notificationCenterModal" tabindex="-1" aria-labelledby="notifModalLabel" aria-hidden="true" style="z-index: 99999;">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <!-- Modal Header -->
      <div class="modal-header py-3 px-4 bg-navy text-white d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2.5">
          <div class="p-2 rounded-circle bg-primary-subtle text-primary bg-opacity-25 fs-5">
            <i class="bi bi-bell-fill text-info"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-white h6 mb-0" id="notifModalLabel">Pusat Notifikasi Anggota</h5>
            <span class="text-white-50" style="font-size: 11px;">Pemberitahuan resmi dan korespondensi ilmiah Anda</span>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10px;">3 Belum Dibaca</span>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>

      <!-- Modal Body (Notification Items) -->
      <div class="modal-body p-3 p-md-4 bg-white d-flex flex-column gap-2.5">
        <!-- Item 1: Pesan Ilmiah -->
        <div class="p-3 rounded-3 border bg-light d-flex align-items-start gap-3 hover-card">
          <div class="rounded-circle p-2 bg-primary-subtle text-primary fs-5 flex-shrink-0">
            <i class="bi bi-chat-left-text-fill"></i>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-baseline mb-1">
              <span class="fw-bold text-navy small">Pesan Ilmiah Baru</span>
              <span class="text-muted" style="font-size: 10.5px;">Baru saja</span>
            </div>
            <p class="text-secondary small mb-2 lh-base" style="font-size: 12px;">
              <strong>dr. Irawan Satriotomo, Ph.D., BCMAS</strong> mengirimi Anda pesan: <em>"Undangan Co-Investigator Registri Stroke Akut Nasional..."</em>
            </p>
            <a href="<?= BASE_URL ?>member/directory.php?tab=messages" class="btn btn-primary btn-sm py-1 px-3 fw-bold" style="font-size: 11px;">
              <i class="bi bi-reply-fill me-1"></i> Buka Pesan & Balas &rarr;
            </a>
          </div>
        </div>

        <!-- Item 2: Sertifikat Terbit -->
        <div class="p-3 rounded-3 border bg-light d-flex align-items-start gap-3 hover-card">
          <div class="rounded-circle p-2 bg-warning-subtle text-warning-emphasis fs-5 flex-shrink-0">
            <i class="bi bi-award-fill"></i>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-baseline mb-1">
              <span class="fw-bold text-navy small">Sertifikat CME Resmi Terbit</span>
              <span class="text-muted" style="font-size: 10.5px;">1 hari lalu</span>
            </div>
            <p class="text-secondary small mb-2 lh-base" style="font-size: 12px;">
              Sertifikat <strong>Hands-on Neurotechnology & BCI Workshop 2025</strong> (8 SKP IDI) telah divalidasi dan ditambahkan ke portofolio P2KB Anda.
            </p>
            <a href="<?= BASE_URL ?>member/certificates.php" class="btn btn-outline-primary btn-sm py-1 px-3 fw-bold" style="font-size: 11px;">
              Lihat Sertifikat &rarr;
            </a>
          </div>
        </div>

        <!-- Item 3: Pedoman Klinis PPK -->
        <div class="p-3 rounded-3 border bg-light d-flex align-items-start gap-3 hover-card">
          <div class="rounded-circle p-2 bg-success-subtle text-success fs-5 flex-shrink-0">
            <i class="bi bi-file-earmark-medical-fill"></i>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-baseline mb-1">
              <span class="fw-bold text-navy small">Pedoman Klinis PPK Rilis</span>
              <span class="text-muted" style="font-size: 10.5px;">3 hari lalu</span>
            </div>
            <p class="text-secondary small mb-2 lh-base" style="font-size: 12px;">
              Dokumen <strong>PPK Tata Laksana Stroke Iskemik Hiperakut & Trombektomi Mekanik Edisi 2025</strong> resmi disahkan dan siap diunduh.
            </p>
            <a href="<?= BASE_URL ?>member/resources.php" class="btn btn-outline-secondary btn-sm py-1 px-3 fw-bold" style="font-size: 11px;">
              Unduh Dokumen (PDF) &rarr;
            </a>
          </div>
        </div>

        <!-- Item 4: KTA Aktif -->
        <div class="p-3 rounded-3 border bg-light d-flex align-items-start gap-3 hover-card">
          <div class="rounded-circle p-2 bg-info-subtle text-info fs-5 flex-shrink-0">
            <i class="bi bi-shield-check"></i>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-baseline mb-1">
              <span class="fw-bold text-navy small">Keanggotaan Aktif Terverifikasi</span>
              <span class="text-muted" style="font-size: 10.5px;">Sistem</span>
            </div>
            <p class="text-secondary small mb-2 lh-base" style="font-size: 12px;">
              Kredensial Kartu Tanda Anggota (KTA) resmi Anda berstatus <strong>Active in Good Standing</strong> s/d 31 Desember 2026.
            </p>
            <a href="<?= BASE_URL ?>member/membership.php" class="btn btn-outline-success btn-sm py-1 px-3 fw-bold" style="font-size: 11px;">
              Tinjau KTA Digital &rarr;
            </a>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer border-top py-2.5 px-4 bg-light d-flex justify-content-between">
        <button type="button" class="btn btn-link text-muted p-0 text-decoration-none small fw-bold" onclick="alert('Seluruh notifikasi telah ditandai sebagai dibaca.')">
          <i class="bi bi-check2-all me-1"></i> Tandai Semua Dibaca
        </button>
        <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
/**
 * Global Fail-Proof Handler for Notification Center Modal
 */
function openNotificationCenterModal(e) {
  if (e && typeof e.preventDefault === 'function') {
    e.preventDefault();
  }
  var modalEl = document.getElementById('notificationCenterModal');
  if (!modalEl) return;

  // Move modal to body if inside another container to prevent z-index & overflow clipping
  if (modalEl.parentElement && modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }

  // Use Bootstrap 5 API if available
  if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
    var modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
    modalInstance.show();
  } else {
    // Fallback: vanilla display
    modalEl.classList.add('show');
    modalEl.style.display = 'block';
    modalEl.removeAttribute('aria-hidden');
    modalEl.setAttribute('aria-modal', 'true');
    document.body.classList.add('modal-open');
    var backdrop = document.querySelector('.modal-backdrop');
    if (!backdrop) {
      backdrop = document.createElement('div');
      backdrop.className = 'modal-backdrop fade show';
      document.body.appendChild(backdrop);
    }
  }
}

document.addEventListener('DOMContentLoaded', function() {
  var modalEl = document.getElementById('notificationCenterModal');
  if (modalEl && modalEl.parentElement && modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }
});
</script>
