<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Controllers\AdminController;
use App\Models\ContactMessage;
use App\Models\Payment;
use App\Models\User;

// Security check: only Admin and Sekretaris can access
$user = $_SESSION['user'] ?? null;
$roleSlug = strtolower($user['role_slug'] ?? ($user['role'] ?? ''));

if (!$user || ($roleSlug !== 'admin' && $roleSlug !== 'sekretaris')) {
    $_SESSION['login_error'] = "Akses khusus Administrator dan Sekretariat INI.";
    header("Location: " . BASE_URL . "login");
    exit;
}

// Fetch latest user avatar & details
$currentUser = User::find((int)$user['id']) ?? $user;
$userName = $currentUser['name'] ?? 'Dr. Sari Wulandari';
$userRoleTitle = ($roleSlug === 'admin') ? 'Super Admin' : 'Sekretariat INI';
$userAvatar = (!empty($currentUser['avatar']) && file_exists(ROOT_PATH . '/uploads/avatars/' . $currentUser['avatar']))
    ? BASE_URL . 'uploads/avatars/' . e($currentUser['avatar'])
    : BASE_URL . 'assets/images/dr-sari.svg';

$currentAdminPage = basename($_SERVER['PHP_SELF']);
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

// Quick counts for badges
$unreadMsgCount = ContactMessage::count("status = 'New'") ?: 3;
$pendingPayCount = Payment::count("status = 'Pending'") ?: 0;
?>
<!DOCTYPE html>
<html lang="<?= e($current_lang ?? 'en') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Indonesia Neuroscience Institute - Master Admin</title>
  <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>assets/images/logo.svg">
  
  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Clean Admin CSS & Styles -->
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css?v=<?= time() ?>">
</head>
<body class="admin-body">

  <!-- Mobile Sidebar Backdrop Overlay -->
  <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

  <div class="admin-layout-wrapper">
    <!-- ====================================================================
         CLEAN NAVY SIDEBAR (Matching Exact Screenshot)
         ==================================================================== -->
    <aside class="admin-sidebar" id="adminSidebar">
      <div>
        <!-- Sidebar Brand Header -->
        <a href="<?= BASE_URL ?>admin/" class="admin-sidebar-brand">
          <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo">
          <div class="admin-sidebar-brand-text">
            <span class="admin-sidebar-brand-title">INDONESIA<br>NEUROSCIENCE<br>INSTITUTE</span>
            <span class="admin-sidebar-brand-subtitle" style="font-size:8px; margin-top:2px;">For a Brighter Mind, A Healthier Indonesia</span>
          </div>
        </a>

        <!-- Sidebar Navigation Menu -->
        <nav class="admin-sidebar-nav">
          <ul class="admin-nav-list">
            <!-- 1. Dashboard -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/" class="admin-nav-link <?= in_array($currentAdminPage, ['index.php', 'index']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-house-door-fill"></i>
                  <span>Dashboard</span>
                </div>
              </a>
            </li>

            <!-- 2. Homepage Builder -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/pages?view=builder" class="admin-nav-link <?= (in_array($currentAdminPage, ['pages.php', 'pages']) && ($_GET['view'] ?? '') === 'builder') ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-layout-text-window-reverse"></i>
                  <span>Homepage Builder</span>
                </div>
              </a>
            </li>

            <!-- 3. Pages CMS -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/pages" class="admin-nav-link <?= (in_array($currentAdminPage, ['pages.php', 'pages']) && ($_GET['view'] ?? '') !== 'builder') ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-file-earmark-text"></i>
                  <span>Pages</span>
                </div>
              </a>
            </li>

            <!-- 4. News & Media -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/articles" class="admin-nav-link <?= in_array($currentAdminPage, ['articles.php', 'articles']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-newspaper"></i>
                  <span>News & Media</span>
                </div>
              </a>
            </li>

            <!-- 5. Taxonomy & Categories -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/categories" class="admin-nav-link <?= in_array($currentAdminPage, ['categories.php', 'categories']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-tags-fill"></i>
                  <span>Kategori & Tag</span>
                </div>
              </a>
            </li>

            <!-- 6. Media Library -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/media" class="admin-nav-link <?= in_array($currentAdminPage, ['media.php', 'media']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-images"></i>
                  <span>Media Library</span>
                </div>
              </a>
            </li>

            <!-- 7. Programs -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/programs" class="admin-nav-link <?= in_array($currentAdminPage, ['programs.php', 'programs']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-mortarboard-fill"></i>
                  <span>Programs</span>
                </div>
              </a>
            </li>

            <!-- 7b. edX Course LMS & CME Academy -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/courses" class="admin-nav-link <?= in_array($currentAdminPage, ['courses.php', 'courses']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-collection-play-fill" style="color:#38BDF8;"></i>
                  <span>edX LMS & Kursus CME</span>
                </div>
              </a>
            </li>

            <!-- 8. Events -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/events" class="admin-nav-link <?= in_array($currentAdminPage, ['events.php', 'events']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-calendar-event"></i>
                  <span>Events</span>
                </div>
              </a>
            </li>

            <!-- 9. Leadership -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/team" class="admin-nav-link <?= in_array($currentAdminPage, ['team.php', 'team']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-people-fill"></i>
                  <span>Leadership</span>
                </div>
              </a>
            </li>

            <!-- 10. Membership -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/memberships" class="admin-nav-link <?= in_array($currentAdminPage, ['memberships.php', 'memberships']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-person-badge"></i>
                  <span>Membership</span>
                </div>
              </a>
            </li>

            <!-- 11. Certificates SKP -->
            <!-- 11. Certificates Master -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/certificates" class="admin-nav-link <?= in_array($currentAdminPage, ['certificates.php', 'certificates']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-patch-check-fill"></i>
                  <span>Sertifikat SKP</span>
                </div>
              </a>
            </li>

            <!-- 11b. Official Letters & Legal Documents -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/letters" class="admin-nav-link <?= in_array($currentAdminPage, ['letters.php', 'letters']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-file-earmark-text-fill"></i>
                  <span>Surat Resmi & SK</span>
                </div>
              </a>
            </li>

            <!-- 12. Publications & Journals -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/publications" class="admin-nav-link <?= in_array($currentAdminPage, ['publications.php', 'publications']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-journal-text"></i>
                  <span>Publikasi & Jurnal</span>
                </div>
              </a>
            </li>

            <!-- 13. Contact Messages -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/messages" class="admin-nav-link <?= in_array($currentAdminPage, ['messages.php', 'messages']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-envelope-fill"></i>
                  <span>Contact Messages</span>
                </div>
                <?php if ($unreadMsgCount > 0): ?>
                  <span class="admin-nav-badge admin-nav-badge-red"><?= $unreadMsgCount ?></span>
                <?php endif; ?>
              </a>
            </li>

            <!-- 14. Navigation Menus Master -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/menus" class="admin-nav-link <?= in_array($currentAdminPage, ['menus.php', 'menus']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-list-nested"></i>
                  <span>Menu Navigasi</span>
                </div>
              </a>
            </li>

            <!-- 15. Users & Roles -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/users" class="admin-nav-link <?= in_array($currentAdminPage, ['users.php', 'users']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-person-gear"></i>
                  <span>Users & Roles</span>
                </div>
              </a>
            </li>

            <!-- 16. Payments & QRIS -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/payments" class="admin-nav-link <?= in_array($currentAdminPage, ['payments.php', 'payments']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-credit-card-2-front-fill"></i>
                  <span>Payments & QR</span>
                </div>
                <?php if ($pendingPayCount > 0): ?>
                  <span class="admin-nav-badge admin-nav-badge-amber"><?= $pendingPayCount ?></span>
                <?php endif; ?>
              </a>
            </li>

            <!-- 17. Settings -->
            <li class="admin-nav-item">
              <a href="<?= BASE_URL ?>admin/settings" class="admin-nav-link <?= in_array($currentAdminPage, ['settings.php', 'settings']) ? 'active' : '' ?>">
                <div class="admin-nav-link-content">
                  <i class="bi bi-gear-fill"></i>
                  <span>Settings</span>
                </div>
              </a>
            </li>

            <!-- Logout -->
            <li class="admin-nav-item" style="margin-top:12px; border-top:1px solid #1E293B; padding-top:8px;">
              <a href="<?= BASE_URL ?>member/logout" class="admin-nav-link" style="color:#EF4444;">
                <div class="admin-nav-link-content">
                  <i class="bi bi-box-arrow-left" style="color:#EF4444;"></i>
                  <span>Logout</span>
                </div>
              </a>
            </li>
          </ul>
        </nav>
      </div>

      <!-- Bottom Watermark (Matching Screenshot) -->
      <div class="admin-sidebar-footer">
        <div class="admin-watermark-tag">SCIENCE</div>
        <div class="admin-watermark-tag" style="color:#38BDF8;">PEOPLE</div>
        <div class="admin-watermark-sub">A BETTER TOMORROW</div>
      </div>
    </aside>

    <!-- ====================================================================
         MAIN CONTENT AREA & TOPBAR
         ==================================================================== -->
    <div class="admin-main-area">
      <!-- Clean Topbar (Matching Screenshot) -->
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <!-- Burger Menu Button (Mobile & Tablet) -->
          <button type="button" class="admin-burger-btn" id="adminBurgerBtn" aria-label="Toggle navigation menu">
            <i class="bi bi-list"></i>
          </button>

          <!-- Search Bar with ⌘ K shortcut -->
          <div class="admin-search-wrapper">
            <i class="bi bi-search admin-search-icon"></i>
            <input type="text" class="admin-search-input" id="adminGlobalSearch" placeholder="Search content, members, pages, etc...">
            <span class="admin-search-shortcut">&#8984; K</span>
          </div>
        </div>

        <div class="admin-topbar-right">
          <!-- Live Website Link -->
          <a href="<?= BASE_URL ?>" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm" style="border-radius:999px; gap:6px; text-decoration:none; font-size:12px; padding:6px 14px; white-space:nowrap;">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>View Site</span>
          </a>

          <!-- Notification Bell with Badge -->
          <a href="<?= BASE_URL ?>admin/messages" class="admin-icon-btn" title="Notifikasi Pesan & Transaksi">
            <i class="bi bi-bell"></i>
            <span class="admin-icon-badge"><?= $unreadMsgCount ?></span>
          </a>

          <!-- Language Switcher Pill (EN | ID) -->
          <div class="admin-lang-pill">
            <a href="?lang=en" class="admin-lang-btn <?= ($current_lang ?? 'en') === 'en' ? 'active' : '' ?>">EN</a>
            <a href="?lang=id" class="admin-lang-btn <?= ($current_lang ?? 'en') === 'id' ? 'active' : '' ?>">ID</a>
          </div>

          <!-- User Profile Avatar & Info -->
          <a href="<?= BASE_URL ?>admin/settings" class="admin-user-profile">
            <img src="<?= $userAvatar ?>" alt="<?= e($userName) ?>" class="admin-user-avatar">
            <div class="admin-user-info">
              <span class="admin-user-name"><?= e($userName) ?></span>
              <span class="admin-user-role"><?= e($userRoleTitle) ?></span>
            </div>
          </a>
        </div>
      </header>

      <!-- Main Body Container -->
      <main class="admin-content-container">
        <?php if ($flashSuccess): ?>
          <div style="background:#ECFDF5; color:#065F46; padding:12px 18px; border-radius:10px; font-size:13px; font-weight:600; margin-bottom:20px; border:1px solid #A7F3D0; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-check-circle-fill text-success" style="font-size:16px;"></i>
            <span><?= e($flashSuccess) ?></span>
          </div>
        <?php endif; ?>
        <?php if ($flashError): ?>
          <div style="background:#FEF2F2; color:#991B1B; padding:12px 18px; border-radius:10px; font-size:13px; font-weight:600; margin-bottom:20px; border:1px solid #FECACA; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size:16px;"></i>
            <span><?= e($flashError) ?></span>
          </div>
        <?php endif; ?>
