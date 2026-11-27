<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Menu;
use App\Models\Setting;
use App\Services\SeoHelper;

global $current_lang;
$current_lang = $current_lang ?? ($GLOBALS['current_lang'] ?? 'en');

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$isMemberArea = (preg_match('#(/|^)member/#i', $requestUri) === 1 || preg_match('#(/|^)member$#i', $requestUri) === 1);
$isAdminArea = (preg_match('#(/|^)admin/#i', $requestUri) === 1 || preg_match('#(/|^)admin$#i', $requestUri) === 1);
$publicRedesignPages = [
    'index.php', 'about.php', 'leadership.php', 'membership.php',
    'events.php', 'science-education.php', 'news-media.php',
    'contact.php', 'programs.php', 'verify.php'
];
$isHomePage = (!$isMemberArea && !$isAdminArea && in_array($currentPage, $publicRedesignPages, true));

// Build Global SEO Metadata & Schema.org JSON-LD
$customSeoData = [
    'page_key' => $currentPage,
    'title' => $pageTitle ?? null,
    'description' => $seoDescription ?? null,
    'keywords' => $seoKeywords ?? null,
    'og_image' => $ogImage ?? null,
    'og_type' => $ogType ?? null,
    'article' => $previewArticle ?? ($articleData ?? null),
    'breadcrumbs' => $breadcrumbs ?? null
];
$seo = SeoHelper::getSeoContext($customSeoData);

// Fetch dynamic menus from Master Menu database
$navMenus = Menu::getActiveMenus();

// Current active role details
$currentUser = $_SESSION['user'] ?? null;
if ($currentUser && isset($currentUser['id'])) {
    if (empty($currentUser['avatar'])) {
        $dbUser = \App\Models\User::find((int)$currentUser['id']);
        if ($dbUser && !empty($dbUser['avatar'])) {
            $_SESSION['user']['avatar'] = $dbUser['avatar'];
            $currentUser['avatar'] = $dbUser['avatar'];
        }
    }
    
    // Live sync active membership status to prevent stale NON-MEMBER status
    if (class_exists('\App\Models\Membership')) {
        $mDetails = \App\Models\Membership::getMemberDetails((int)$currentUser['id']);
        if ($mDetails && ($mDetails['membership_status'] ?? '') === 'Active') {
            $tierName = $mDetails['tier_name_en'] ?? 'Professional Member';
            $currentUser['role'] = $tierName;
            $currentUser['type'] = $tierName;
            $currentUser['role_slug'] = 'member';
            $_SESSION['user']['role'] = $tierName;
            $_SESSION['user']['type'] = $tierName;
            $_SESSION['user']['role_slug'] = 'member';
            if (!empty($mDetails['member_number'])) {
                $_SESSION['user']['member_id'] = $mDetails['member_number'];
                $currentUser['member_id'] = $mDetails['member_number'];
            }
        }
    }
}
$userRoleSlug = strtolower($currentUser['role_slug'] ?? ($currentUser['role'] ?? 'guest'));
$userAvatarUrl = (!empty($currentUser['avatar']) && file_exists(__DIR__ . '/../uploads/avatars/' . $currentUser['avatar']))
    ? BASE_URL . 'uploads/avatars/' . e($currentUser['avatar'])
    : BASE_URL . 'assets/images/dr-sari.svg';
?>
<!DOCTYPE html>
<html lang="<?= e($seo['html_lang']) ?>" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <!-- Primary SEO Meta Tags -->
  <title><?= e($seo['title']) ?></title>
  <meta name="title" content="<?= e($seo['title']) ?>">
  <meta name="description" content="<?= e($seo['description']) ?>">
  <meta name="keywords" content="<?= e($seo['keywords']) ?>">
  <meta name="robots" content="<?= e($seo['robots']) ?>">
  <meta name="googlebot" content="<?= e($seo['robots']) ?>">
  <meta name="author" content="Indonesia Neuroscience Institute">
  <meta name="publisher" content="Indonesia Neuroscience Institute">
  <meta name="application-name" content="Indonesia Neuroscience Institute">
  <meta name="theme-color" content="#082B5A">
  <meta name="format-detection" content="telephone=no">

  <!-- Geo-Targeting & Regional Authority Tags -->
  <meta name="geo.region" content="ID-JK">
  <meta name="geo.placename" content="Jakarta Pusat">
  <meta name="geo.position" content="-6.1969;106.8483">
  <meta name="ICBM" content="-6.1969, 106.8483">

  <!-- Canonical & Multi-Language Hreflang URLs -->
  <link rel="canonical" href="<?= e($seo['canonical']) ?>">
  <link rel="alternate" hreflang="id" href="<?= e($seo['hreflang_id']) ?>">
  <link rel="alternate" hreflang="en" href="<?= e($seo['hreflang_en']) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e($seo['hreflang_default']) ?>">

  <!-- Open Graph / Facebook Meta Tags -->
  <meta property="og:type" content="<?= e($seo['og_type']) ?>">
  <meta property="og:site_name" content="<?= e($seo['og_site_name']) ?>">
  <meta property="og:title" content="<?= e($seo['title']) ?>">
  <meta property="og:description" content="<?= e($seo['description']) ?>">
  <meta property="og:url" content="<?= e($seo['canonical']) ?>">
  <meta property="og:image" content="<?= e($seo['og_image']) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= e($seo['title']) ?>">
  <meta property="og:locale" content="<?= e($seo['current_lang']) ?>">
  <meta property="og:locale:alternate" content="<?= e($seo['alternate_lang']) ?>">

  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:site" content="@ini_neuroscience">
  <meta name="twitter:creator" content="@ini_neuroscience">
  <meta name="twitter:title" content="<?= e($seo['title']) ?>">
  <meta name="twitter:description" content="<?= e($seo['description']) ?>">
  <meta name="twitter:image" content="<?= e($seo['og_image']) ?>">
  <meta name="twitter:image:alt" content="<?= e($seo['title']) ?>">

  <!-- Favicon & Touch Icons -->
  <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>assets/images/logo.svg">
  <link rel="apple-touch-icon" href="<?= BASE_URL ?>assets/images/logo.svg">

  <!-- Performance: Preconnect & DNS-Prefetch -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://cdn.jsdelivr.net">
  <link rel="dns-prefetch" href="//fonts.googleapis.com">
  <link rel="dns-prefetch" href="//fonts.gstatic.com">
  <link rel="dns-prefetch" href="//cdn.jsdelivr.net">

  <!-- Bootstrap 5 CSS & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Google Fonts: Plus Jakarta Sans, Inter & Caveat -->
  <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <?php if ($isHomePage): ?>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <?php endif; ?>

  <!-- Stylesheets -->
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=<?= file_exists(ROOT_PATH . '/assets/css/style.css') ? filemtime(ROOT_PATH . '/assets/css/style.css') : time() ?>">
  <?php if ($isHomePage): ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/home-redesign.css?v=<?= file_exists(ROOT_PATH . '/assets/css/home-redesign.css') ? filemtime(ROOT_PATH . '/assets/css/home-redesign.css') : time() ?>">
  <script>
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.documentElement.classList.add('ini-anim-js');
      setTimeout(function () {
        if (!document.documentElement.classList.contains('ini-anim-ready')) {
          document.documentElement.classList.add('ini-anim-ready');
        }
      }, 2200);
    }
  </script>
  <?php endif; ?>
  <?php if ($isMemberArea || $isAdminArea): ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/member.css?v=<?= file_exists(ROOT_PATH . '/assets/css/member.css') ? filemtime(ROOT_PATH . '/assets/css/member.css') : time() ?>">
  <?php endif; ?>

  <!-- Structured Data / JSON-LD (Schema.org) for Search Engines -->
  <?php if (!empty($seo['schema_json'])): ?>
    <?php foreach ($seo['schema_json'] as $schema): ?>
  <script type="application/ld+json">
  <?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
  </script>
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body class="<?= $isHomePage ? 'is-home-redesign' : '' ?>">

  <!-- Top User Status Bar (Secure) -->
  <?php if ($currentUser): ?>
  <?php 
    $displayBadgeRole = $currentUser['type'] ?? ($currentUser['role'] ?? 'Member');
    $isNonMemberRole = (strtolower($currentUser['role'] ?? '') === 'non-member' || strtolower($currentUser['role_slug'] ?? '') === 'non-member');
  ?>
  <div style="background:#0F172A; color:#E2E8F0; padding:6px 0; font-size:11.5px; border-bottom:1px solid #1E293B;">
    <div class="container-fluid px-3 px-xl-4" style="display:flex; justify-content:space-between; align-items:center;">
      <div>
        <span>Selamat datang, <strong><?= e($currentUser['name']) ?></strong></span>
        <span style="background:<?= $isNonMemberRole ? '#334155' : '#1E3A8A' ?>; color:<?= $isNonMemberRole ? '#94A3B8' : '#93C5FD' ?>; padding:2px 8px; border-radius:4px; font-size:10px; font-weight:700; margin-left:8px; text-transform:uppercase;"><?= e($displayBadgeRole) ?></span>
      </div>
      <div style="display:flex; gap:12px; align-items:center;">
        <?php if ($userRoleSlug === 'admin' || $userRoleSlug === 'sekretaris'): ?>
          <a href="<?= ADMIN_BASE_URL ?>index.php" style="color:#38BDF8; font-weight:700; text-decoration:none;">&larr; Admin Panel</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>member/" style="color:#38BDF8; font-weight:700; text-decoration:none;">Member Portal &rarr;</a>
        <?php endif; ?>
        <span style="color:#475569;">|</span>
        <a href="<?= BASE_URL ?>member/logout" style="color:#EF4444; font-weight:700; text-decoration:none;">Keluar &times;</a>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Main Navigation Header with Dynamic Menus -->
  <header class="main-header">
    <div class="container-fluid header-container px-3 px-xl-4">
      <!-- INI Logo -->
      <a href="<?= BASE_URL ?>" class="brand-logo" aria-label="Indonesia Neuroscience Institute Homepage">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="Indonesia Neuroscience Institute (INI) Logo" width="40" height="40">
        <div class="brand-text">
          <span class="brand-acronym">INI</span>
          <span class="brand-title">INDONESIA<br>NEUROSCIENCE<br>INSTITUTE</span>
        </div>
      </a>

      <!-- Dynamic Navigation Menu Generated From Master Menu -->
      <nav aria-label="Main Navigation">
        <ul class="nav-menu">
          <?php foreach ($navMenus as $nav): 
            $title = (($current_lang ?? 'en') === 'id') ? ($nav['title_id'] ?? $nav['title_en']) : $nav['title_en'];
            $cleanNavUrl = preg_replace('/\.php$/i', '', $nav['url']);
            $cleanCurrent = preg_replace('/\.php$/i', '', $currentPage);
            $isActive = ($cleanCurrent === $cleanNavUrl || ($cleanCurrent === 'index' && $cleanNavUrl === '')) ? 'active' : '';
            $targetUrl = ($cleanNavUrl === 'index') ? BASE_URL : BASE_URL . e($cleanNavUrl);
          ?>
            <li class="nav-item">
              <a href="<?= $targetUrl ?>" class="nav-link <?= $isActive ?>"><?= e($title) ?></a>
              <?php if ($cleanNavUrl === 'about'): ?>
                <div class="dropdown-menu">
                  <a href="<?= BASE_URL ?>about" class="dropdown-item">About INI</a>
                  <a href="<?= BASE_URL ?>about#vision" class="dropdown-item">Vision & Mission</a>
                  <a href="<?= BASE_URL ?>about#history" class="dropdown-item">History & Journey</a>
                  <a href="<?= BASE_URL ?>about#governance" class="dropdown-item">Governance</a>
                </div>
              <?php elseif ($cleanNavUrl === 'leadership'): ?>
                <div class="dropdown-menu">
                  <a href="<?= BASE_URL ?>leadership#exec" class="dropdown-item">Executive Board</a>
                  <a href="<?= BASE_URL ?>leadership#board" class="dropdown-item">Board Members</a>
                  <a href="<?= BASE_URL ?>leadership#advisory" class="dropdown-item">Scientific Advisory Board</a>
                </div>
              <?php elseif ($cleanNavUrl === 'membership'): ?>
                <div class="dropdown-menu">
                  <a href="<?= BASE_URL ?>membership" class="dropdown-item">Why Join INI?</a>
                  <a href="<?= BASE_URL ?>membership#categories" class="dropdown-item">Membership Categories</a>
                  <a href="<?= BASE_URL ?>register" class="dropdown-item">Register as Member</a>
                </div>
              <?php elseif ($cleanNavUrl === 'events'): ?>
                <div class="dropdown-menu">
                  <a href="<?= BASE_URL ?>events" class="dropdown-item">Upcoming Events</a>
                  <a href="<?= BASE_URL ?>events?tab=past" class="dropdown-item">Past Events</a>
                </div>
              <?php elseif ($cleanNavUrl === 'programs'): ?>
                <div class="dropdown-menu">
                  <a href="<?= BASE_URL ?>programs" class="dropdown-item">All Programs</a>
                  <a href="<?= BASE_URL ?>programs#flagship" class="dropdown-item">Fellowship & Research Grants</a>
                  <a href="<?= BASE_URL ?>programs#all-programs" class="dropdown-item">Education & Training</a>
                  <a href="<?= BASE_URL ?>programs#impact" class="dropdown-item">Our Impact</a>
                  <a href="<?= BASE_URL ?>programs#collaborate" class="dropdown-item">Propose Collaboration</a>
                </div>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <!-- Header Actions -->
      <div class="header-actions">
        <!-- Language Switcher in Header -->
        <span class="lang-switch-header">
          <a href="?lang=en" data-lang="en" class="<?= ($current_lang ?? 'en') == 'en' ? 'active' : '' ?>" title="Switch language to English">EN</a>
          <span class="lang-divider">|</span>
          <a href="?lang=id" data-lang="id" class="<?= ($current_lang ?? 'en') == 'id' ? 'active' : '' ?>" title="Ganti bahasa ke Bahasa Indonesia">ID</a>
        </span>

        <button class="search-trigger" id="searchTrigger" title="Search INI Scientific Portal" aria-label="Search Portal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
        </button>

        <?php if (!$currentUser): ?>
          <a href="<?= BASE_URL ?>login" class="btn-login-outline"><?= e(__('nav_login')) ?></a>
          <a href="<?= BASE_URL ?>membership" class="btn-join-primary"><?= e(__('nav_join')) ?></a>
        <?php elseif ($userRoleSlug === 'admin' || $userRoleSlug === 'sekretaris'): ?>
          <a href="<?= ADMIN_BASE_URL ?>index.php" class="btn-join-primary" style="background:#0F172A; border-color:#334155;">
            <span>&#9881; Master Admin</span>
          </a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>member/" class="btn-join-primary" style="gap:6px;">
            <img src="<?= $userAvatarUrl ?>" alt="Avatar" style="width:20px; height:20px; border-radius:50%; object-fit:cover;">
            <span><?= $userRoleSlug === 'non-member' ? 'Portal Pendaftar' : 'Member Portal' ?></span>
          </a>
        <?php endif; ?>
        <!-- Mobile Hamburger Toggle Button -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button" aria-label="<?= ($current_lang ?? 'en') === 'id' ? 'Buka Menu' : 'Open Menu' ?>" title="<?= ($current_lang ?? 'en') === 'id' ? 'Menu Navigasi' : 'Navigation Menu' ?>" onclick="toggleMobileNav(event)">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <script>
    function toggleMobileNav(e) {
      if (e) {
        e.preventDefault();
        e.stopPropagation();
      }
      var nav = document.querySelector('.nav-menu');
      if (nav) {
        nav.classList.toggle('mobile-open');
      }
    }

    document.addEventListener('click', function(e) {
      var nav = document.querySelector('.nav-menu');
      var btn = document.getElementById('mobileMenuToggle');
      if (nav && nav.classList.contains('mobile-open')) {
        if (!nav.contains(e.target) && (!btn || !btn.contains(e.target))) {
          nav.classList.remove('mobile-open');
        }
      }
    });
  </script>

  <!-- Global Search Modal Popup -->
  <div id="searchModal" style="display:none; position:fixed; inset:0; background:rgba(8,43,90,0.7); z-index:2000; align-items:center; justify-content:center;">
    <div style="background:#fff; width:90%; max-width:600px; padding:30px; border-radius:12px; box-shadow:0 20px 40px rgba(0,0,0,0.3); position:relative;">
      <h3 style="color:#0B3A82; font-size:18px; margin-bottom:14px;">Search INI Scientific Portal</h3>
      <form action="<?= BASE_URL ?>science-education" method="GET" style="display:flex; gap:10px;">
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
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        const modal = document.getElementById('searchModal');
        if (modal && modal.style.display === 'flex') modal.style.display = 'none';
        document.querySelector('.nav-menu')?.classList.remove('mobile-open');
      }
    });
  </script>
