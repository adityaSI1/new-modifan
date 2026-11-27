<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Controllers\AdminController;

// Security check: only Admin and Sekretaris can access
$user = $_SESSION['user'] ?? null;
$roleSlug = strtolower($user['role_slug'] ?? ($user['role'] ?? ''));

if (!$user || ($roleSlug !== 'admin' && $roleSlug !== 'sekretaris')) {
    $_SESSION['login_error'] = "Akses khusus Administrator dan Sekretariat INI.";
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$currentAdminPage = basename($_SERVER['PHP_SELF']);
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="<?= e($current_lang ?? 'en') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Master Admin Panel - INI</title>
  <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>assets/images/logo.svg">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/member.css">
</head>
<body style="background:#F1F5F9;">

  <!-- Admin Top Bar -->
  <div style="background:#0F172A; color:#F8FAFC; padding:10px 24px; border-bottom:1px solid #334155; font-size:12px;">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
      <div style="display:flex; align-items:center; gap:8px;">
        <span style="background:#0284C7; color:#FFF; padding:2px 8px; border-radius:4px; font-weight:700; text-transform:uppercase; font-size:10px;">
          <?= e($user['role'] ?? 'ADMIN') ?>
        </span>
        <span style="color:#94A3B8;">Terautentikasi: <strong><?= e($user['name']) ?></strong> (<?= e($user['email']) ?>)</span>
      </div>
      <div style="display:flex; align-items:center; gap:14px;">
        <a href="<?= BASE_URL ?>index.php" style="color:#38BDF8; font-weight:600; text-decoration:none;">&larr; Lihat Website Depan</a>
        <span style="color:#475569;">|</span>
        <a href="<?= BASE_URL ?>member/logout.php" style="color:#EF4444; font-weight:700; text-decoration:none;">Keluar &times;</a>
      </div>
    </div>
  </div>

  <div class="member-layout">
    <!-- Admin Sidebar -->
    <aside class="member-sidebar" style="background:#0B132B; border-right:1px solid #1E293B; color:#E2E8F0;">
      <div class="sidebar-header" style="border-bottom:1px solid #1E293B;">
        <div class="sidebar-brand-title" style="color:#FFFFFF;">
          <img src="<?= BASE_URL ?>assets/images/logo.svg" style="width:28px; height:28px;">
          <span>Master INI Panel</span>
        </div>
        <div class="sidebar-brand-subtitle" style="color:#94A3B8;">Pusat Kelola Data & Konten</div>
      </div>

      <ul class="sidebar-menu">
        <li>
          <a href="<?= BASE_URL ?>admin/index.php" class="<?= $currentAdminPage === 'index.php' ? 'active' : '' ?>" style="color:<?= $currentAdminPage === 'index.php' ? '#fff' : '#94A3B8' ?>;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            <span>Ringkasan Dashboard</span>
          </a>
        </li>
        <li style="margin-top:14px; padding:4px 14px; font-size:10px; font-weight:800; color:#64748B; text-transform:uppercase; letter-spacing:0.8px;">
          Master Konten & Tampilan
        </li>
        <li>
          <a href="<?= BASE_URL ?>admin/articles.php" class="<?= $currentAdminPage === 'articles.php' ? 'active' : '' ?>" style="color:<?= $currentAdminPage === 'articles.php' ? '#fff' : '#94A3B8' ?>;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            <span>Master Artikel / Berita</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>admin/categories.php" class="<?= $currentAdminPage === 'categories.php' ? 'active' : '' ?>" style="color:<?= $currentAdminPage === 'categories.php' ? '#fff' : '#94A3B8' ?>;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h7"></path></svg>
            <span>Master Kategori</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>admin/menus.php" class="<?= $currentAdminPage === 'menus.php' ? 'active' : '' ?>" style="color:<?= $currentAdminPage === 'menus.php' ? '#fff' : '#94A3B8' ?>;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
            <span>Master Menu Navigasi</span>
          </a>
        </li>

        <li style="margin-top:14px; padding:4px 14px; font-size:10px; font-weight:800; color:#64748B; text-transform:uppercase; letter-spacing:0.8px;">
          Master Anggota & Layanan
        </li>
        <li>
          <a href="<?= BASE_URL ?>admin/users.php" class="<?= $currentAdminPage === 'users.php' ? 'active' : '' ?>" style="color:<?= $currentAdminPage === 'users.php' ? '#fff' : '#94A3B8' ?>;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Master Akun & Aktor</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>admin/payments.php" class="<?= $currentAdminPage === 'payments.php' ? 'active' : '' ?>" style="color:<?= $currentAdminPage === 'payments.php' ? '#fff' : '#94A3B8' ?>;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
            <span>Master Pembayaran & QR</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>admin/certificates.php" class="<?= $currentAdminPage === 'certificates.php' ? 'active' : '' ?>" style="color:<?= $currentAdminPage === 'certificates.php' ? '#fff' : '#94A3B8' ?>;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            <span>Master Sertifikat</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>member/logout.php" class="logout-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
            <span>Keluar Panel</span>
          </a>
        </li>
      </ul>
    </aside>

    <!-- Admin Main Body -->
    <main class="member-main">
      <?php if ($flashSuccess): ?>
        <div style="background:#DCFCE7; color:#166534; padding:12px 18px; border-radius:8px; font-size:13px; font-weight:600; margin-bottom:20px; border:1px solid #BBF7D0;">
          &#10003; <?= e($flashSuccess) ?>
        </div>
      <?php endif; ?>
      <?php if ($flashError): ?>
        <div style="background:#FEE2E2; color:#B91C1C; padding:12px 18px; border-radius:8px; font-size:13px; font-weight:600; margin-bottom:20px; border:1px solid #FECACA;">
          &times; <?= e($flashError) ?>
        </div>
      <?php endif; ?>
