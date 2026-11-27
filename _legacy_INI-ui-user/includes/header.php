<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Menu;

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$isMemberArea = (strpos($requestUri, '/member') !== false);
$isAdminArea = (strpos($requestUri, '/admin') !== false);

// Fetch dynamic menus from Master Menu database
$navMenus = Menu::getActiveMenus();

// Current active role details
$currentUser = $_SESSION['user'] ?? null;
if ($currentUser && isset($currentUser['id']) && empty($currentUser['avatar'])) {
    $dbUser = \App\Models\User::find((int)$currentUser['id']);
    if ($dbUser && !empty($dbUser['avatar'])) {
        $_SESSION['user']['avatar'] = $dbUser['avatar'];
        $currentUser['avatar'] = $dbUser['avatar'];
    }
}
$userRoleSlug = strtolower($currentUser['role_slug'] ?? ($currentUser['role'] ?? 'guest'));
$userAvatarUrl = (!empty($currentUser['avatar']) && file_exists(__DIR__ . '/../uploads/avatars/' . $currentUser['avatar']))
    ? BASE_URL . 'uploads/avatars/' . e($currentUser['avatar'])
    : BASE_URL . 'assets/images/dr-sari.svg';
?>
<!DOCTYPE html>
<html lang="<?= e($current_lang ?? 'en') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Indonesia Neuroscience Institute (INI)</title>
  <meta name="description" content="Official scientific portal and membership management platform of the Indonesia Neuroscience Institute. Advancing neuroscience for a healthier Indonesia.">
  <!-- Bootstrap 5 CSS & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
  <?php if ($isMemberArea || $isAdminArea): ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/member.css">
  <?php endif; ?>
</head>
<body>

  <!-- Top User Status Bar (Secure) -->
  <?php if ($currentUser): ?>
  <div style="background:#0F172A; color:#E2E8F0; padding:6px 0; font-size:11.5px; border-bottom:1px solid #1E293B;">
    <div class="container-fluid px-3 px-xl-4" style="display:flex; justify-content:space-between; align-items:center;">
      <div>
        <span>Selamat datang, <strong><?= e($currentUser['name']) ?></strong></span>
        <span style="background:#1E3A8A; color:#93C5FD; padding:2px 8px; border-radius:4px; font-size:10px; font-weight:700; margin-left:8px; text-transform:uppercase;"><?= e($currentUser['role'] ?? 'Member') ?></span>
      </div>
      <div style="display:flex; gap:12px; align-items:center;">
        <?php if ($userRoleSlug === 'admin' || $userRoleSlug === 'sekretaris'): ?>
          <a href="<?= ADMIN_BASE_URL ?>index.php" style="color:#38BDF8; font-weight:700; text-decoration:none;">&larr; Admin Panel</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>member/index.php" style="color:#38BDF8; font-weight:700; text-decoration:none;">Member Portal &rarr;</a>
        <?php endif; ?>
        <span style="color:#475569;">|</span>
        <a href="<?= BASE_URL ?>member/logout.php" style="color:#EF4444; font-weight:700; text-decoration:none;">Keluar &times;</a>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Top Micro Bar with EN | ID Language Switcher & Quick Actions -->
  <div class="top-bar-legal">
    <div class="container-fluid px-3 px-xl-4" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
      <span><?= e(__('tagline_badge')) ?></span>
      <div style="margin-left:auto; display:flex; gap:14px; align-items:center;">
        <span class="lang-switch" style="border:none; padding:0;">
          <a href="?lang=en" data-lang="en" class="<?= ($current_lang ?? 'en') == 'en' ? 'active' : '' ?>">EN</a> | 
          <a href="?lang=id" data-lang="id" class="<?= ($current_lang ?? 'en') == 'id' ? 'active' : '' ?>">ID</a>
        </span>
        <a href="<?= BASE_URL ?>verify.php" style="display:inline-flex; align-items:center; gap:4px; color:#38BDF8; font-weight:600;">
          <i class="bi bi-shield-check"></i>
          <span><?= ($current_lang ?? 'en') === 'id' ? 'Verifikasi KTA / Sertifikat' : 'Verify Credential' ?></span>
        </a>
        <a href="<?= BASE_URL ?>contact.php"><?= e(__('nav_contact')) ?></a>
        <?php if (!$currentUser): ?>
          <a href="<?= BASE_URL ?>login.php"><?= e(__('nav_login')) ?></a>
        <?php elseif ($userRoleSlug === 'admin' || $userRoleSlug === 'sekretaris'): ?>
          <a href="<?= ADMIN_BASE_URL ?>index.php" style="color:#F59E0B; font-weight:800;">Panel Master Admin &rarr;</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>member/index.php" style="color:#38BDF8; font-weight:700;">Portal Anggota &rarr;</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Main Navigation Header with Dynamic Menus -->
  <header class="main-header">
    <div class="container-fluid header-container px-3 px-xl-4">
      <!-- INI Logo -->
      <a href="<?= BASE_URL ?>index.php" class="brand-logo">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo">
        <div class="brand-text">
          <span class="brand-acronym">INI</span>
          <span class="brand-title">INDONESIA<br>NEUROSCIENCE<br>INSTITUTE</span>
        </div>
      </a>

      <!-- Dynamic Navigation Menu Generated From Master Menu -->
      <ul class="nav-menu">
        <?php foreach ($navMenus as $nav): 
          $title = (($current_lang ?? 'en') === 'id') ? ($nav['title_id'] ?? $nav['title_en']) : $nav['title_en'];
          $isActive = ($currentPage == $nav['url']) ? 'active' : '';
        ?>
          <li class="nav-item">
            <a href="<?= BASE_URL . e($nav['url']) ?>" class="nav-link <?= $isActive ?>"><?= e($title) ?></a>
            <?php if ($nav['url'] === 'about.php'): ?>
              <div class="dropdown-menu">
                <a href="<?= BASE_URL ?>about.php" class="dropdown-item">About INI</a>
                <a href="<?= BASE_URL ?>about.php#vision" class="dropdown-item">Vision & Mission</a>
                <a href="<?= BASE_URL ?>about.php#history" class="dropdown-item">History & Journey</a>
                <a href="<?= BASE_URL ?>about.php#governance" class="dropdown-item">Governance</a>
              </div>
            <?php elseif ($nav['url'] === 'leadership.php'): ?>
              <div class="dropdown-menu">
                <a href="<?= BASE_URL ?>leadership.php#exec" class="dropdown-item">Executive Board</a>
                <a href="<?= BASE_URL ?>leadership.php#board" class="dropdown-item">Board Members</a>
                <a href="<?= BASE_URL ?>leadership.php#advisory" class="dropdown-item">Scientific Advisory Board</a>
              </div>
            <?php elseif ($nav['url'] === 'membership.php'): ?>
              <div class="dropdown-menu">
                <a href="<?= BASE_URL ?>membership.php" class="dropdown-item">Why Join INI?</a>
                <a href="<?= BASE_URL ?>membership.php#categories" class="dropdown-item">Membership Categories</a>
                <a href="<?= BASE_URL ?>register.php" class="dropdown-item">Register as Member</a>
              </div>
            <?php elseif ($nav['url'] === 'events.php'): ?>
              <div class="dropdown-menu">
                <a href="<?= BASE_URL ?>events.php" class="dropdown-item">Upcoming Events</a>
                <a href="<?= BASE_URL ?>events.php?tab=past" class="dropdown-item">Past Events</a>
              </div>
            <?php elseif ($nav['url'] === 'science-education.php'): ?>
              <div class="dropdown-menu">
                <a href="<?= BASE_URL ?>science-education.php#journal" class="dropdown-item">Journal Publications</a>
                <a href="<?= BASE_URL ?>science-education.php#cme" class="dropdown-item">Continuing Education (CME)</a>
              </div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>

      <!-- Header Actions -->
      <div class="header-actions">
        <button class="search-trigger" id="searchTrigger" title="Search">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
        </button>

        <?php if (!$currentUser): ?>
          <a href="<?= BASE_URL ?>login.php" class="btn btn-secondary btn-sm"><?= e(__('nav_login')) ?></a>
          <a href="<?= BASE_URL ?>membership.php" class="btn btn-primary btn-sm"><?= e(__('nav_join')) ?></a>
        <?php elseif ($userRoleSlug === 'admin' || $userRoleSlug === 'sekretaris'): ?>
          <a href="<?= ADMIN_BASE_URL ?>index.php" class="btn btn-primary btn-sm" style="background:#0F172A; border-color:#334155;">
            <span>&#9881; Master Admin</span>
          </a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>member/index.php" class="btn btn-primary btn-sm" style="gap:6px;">
            <img src="<?= $userAvatarUrl ?>" alt="Avatar" style="width:20px; height:20px; border-radius:50%; object-fit:cover;">
            <span><?= $userRoleSlug === 'non-member' ? 'Portal Pendaftar' : 'Member Portal' ?></span>
          </a>
        <?php endif; ?>
        <!-- Mobile Hamburger Toggle Button -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Buka Menu" title="Menu Navigasi">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <script>
    // Mobile navigation toggle
    document.getElementById('mobileMenuToggle')?.addEventListener('click', function() {
      const menu = document.querySelector('.nav-menu');
      if (menu) {
        menu.classList.toggle('mobile-open');
      }
    });
  </script>

  <!-- Global Search Modal Popup -->
  <div id="searchModal" style="display:none; position:fixed; inset:0; background:rgba(8,43,90,0.7); z-index:2000; align-items:center; justify-content:center;">
    <div style="background:#fff; width:90%; max-width:600px; padding:30px; border-radius:12px; box-shadow:0 20px 40px rgba(0,0,0,0.3); position:relative;">
      <h3 style="color:#0B3A82; font-size:18px; margin-bottom:14px;">Search INI Scientific Portal</h3>
      <form action="<?= BASE_URL ?>science-education.php" method="GET" style="display:flex; gap:10px;">
        <input type="text" name="q" placeholder="Search publications, events, news, or guidelines..." style="flex:1; padding:12px 16px; border:1px solid #CBD5E1; border-radius:8px; font-size:14px;">
        <button type="submit" class="btn btn-primary">Search</button>
      </form>
      <button id="searchClose" style="position:absolute; top:16px; right:16px; background:none; border:none; font-size:22px; cursor:pointer; color:#64748B;">&times;</button>
    </div>
  </div>
  <script>
    document.getElementById('searchTrigger')?.addEventListener('click', () => {
      document.getElementById('searchModal').style.display = 'flex';
    });
    document.getElementById('searchClose')?.addEventListener('click', () => {
      document.getElementById('searchModal').style.display = 'none';
    });
  </script>
