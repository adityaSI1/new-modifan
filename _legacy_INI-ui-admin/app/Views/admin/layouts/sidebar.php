<?php
$_sidebar_role = strtolower((string)($_SESSION['user']['role_slug'] ?? $_SESSION['user']['role'] ?? ''));
$_sidebar_is_admin = ($_sidebar_role === 'admin');

// Get pending membership count and unread messages for badges
$_pending_count = 0;
$_unread_msg_count = 0;
try {
    $pdo_check = new PDO("mysql:host=127.0.0.1;dbname=ini_website;charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $_stmt = $pdo_check->query("SELECT COUNT(*) FROM memberships WHERE status = 'Pending'");
    if ($_stmt) $_pending_count = (int)$_stmt->fetchColumn();
    $_stmt_m = $pdo_check->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'New'");
    if ($_stmt_m) $_unread_msg_count = (int)$_stmt_m->fetchColumn();
} catch (Exception $e) { $_pending_count = 0; $_unread_msg_count = 0; }
?>
<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= ADMIN_BASE_URL ?>" class="sidebar-logo">
        <span class="sidebar-logo-mark"><img src="<?= ADMIN_ASSETS_URL ?>icons/otak-atas.jpg" alt="INI brain logo"></span>
        <span class="sidebar-brand">
            <strong>INI</strong>
            <small>INDONESIA NEUROSCIENCE<br>INSTITUTE</small>
        </span>
    </a>

    <nav class="sidebar-menu" aria-label="Admin navigation">
        <div class="sidebar-section-title">Workspace</div>
        <ul>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/dashboard" class="sidebar-link <?= (isset($current_page) && $current_page === 'dashboard') ? 'active' : '' ?>"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/homepage" class="sidebar-link <?= (isset($current_page) && $current_page === 'homepage_builder') ? 'active' : '' ?>"><i class="bi bi-layout-text-window-reverse"></i>Homepage Builder</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/menus" class="sidebar-link <?= (isset($current_page) && $current_page === 'menus') ? 'active' : '' ?>"><i class="bi bi-menu-button-wide"></i>Menus &amp; Navigation</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/pages" class="sidebar-link <?= (isset($current_page) && in_array($current_page, ['pages_list','pages_edit'])) ? 'active' : '' ?>"><i class="bi bi-file-earmark-text"></i>Pages</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/news" class="sidebar-link <?= (isset($current_page) && $current_page === 'news_media') ? 'active' : '' ?>"><i class="bi bi-newspaper"></i>News &amp; Media</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/programs" class="sidebar-link <?= (isset($current_page) && $current_page === 'programs') ? 'active' : '' ?>"><i class="bi bi-journal-bookmark"></i>Programs</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/publications" class="sidebar-link <?= (isset($current_page) && $current_page === 'publications') ? 'active' : '' ?>"><i class="bi bi-journal-text"></i>Publications &amp; Journals</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/events" class="sidebar-link <?= (isset($current_page) && $current_page === 'events') ? 'active' : '' ?>"><i class="bi bi-calendar-event"></i>Events</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/leadership" class="sidebar-link <?= (isset($current_page) && $current_page === 'leadership') ? 'active' : '' ?>"><i class="bi bi-people"></i>Leadership</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/partners" class="sidebar-link <?= (isset($current_page) && $current_page === 'partners') ? 'active' : '' ?>"><i class="bi bi-diagram-3"></i>Partners &amp; Affiliates</a></li>
            <li class="sidebar-item">
                <a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership" class="sidebar-link d-flex justify-content-between align-items-center <?= (isset($current_page) && $current_page === 'membership') ? 'active' : '' ?>">
                    <span><i class="bi bi-person-badge"></i>Membership</span>
                    <?php if ($_pending_count > 0): ?>
                    <span class="badge bg-warning text-dark rounded-pill" title="<?= $_pending_count ?> pending approvals"><?= $_pending_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/opportunities" class="sidebar-link <?= (isset($current_page) && $current_page === 'opportunities') ? 'active' : '' ?>">
                    <i class="bi bi-mortarboard"></i>Grants &amp; Fellowships
                </a>
            </li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/media" class="sidebar-link <?= (isset($current_page) && $current_page === 'media_library') ? 'active' : '' ?>"><i class="bi bi-images"></i>Media Library</a></li>
        </ul>
        <div class="sidebar-section-title">Administration</div>
        <ul>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/faqs" class="sidebar-link <?= (isset($current_page) && $current_page === 'faqs') ? 'active' : '' ?>"><i class="bi bi-patch-question"></i>FAQs Management</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/messages" class="sidebar-link d-flex justify-content-between align-items-center <?= (isset($current_page) && $current_page === 'contact_messages') ? 'active' : '' ?>"><span><i class="bi bi-envelope"></i>Contact Messages</span><?php if ($_unread_msg_count > 0): ?><span" class="badge bg-danger rounded-pill"><?= $_unread_msg_count ?></span><?php endif; ?></a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/languages" class="sidebar-link <?= (isset($current_page) && $current_page === 'languages') ? 'active' : '' ?>"><i class="bi bi-translate"></i>Languages</a></li>
            <?php if ($_sidebar_is_admin): ?>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/users" class="sidebar-link <?= (isset($current_page) && $current_page === 'users_roles') ? 'active' : '' ?>"><i class="bi bi-person-gear"></i>Users &amp; Roles</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/logs" class="sidebar-link <?= (isset($current_page) && $current_page === 'logs') ? 'active' : '' ?>"><i class="bi bi-clock-history"></i>Audit &amp; Email Logs</a></li>
            <li class="sidebar-item"><a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/settings" class="sidebar-link <?= (isset($current_page) && $current_page === 'settings') ? 'active' : '' ?>"><i class="bi bi-gear"></i>Settings</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= ADMIN_BASE_URL ?>logout.php" class="sidebar-link text-danger"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </div>
    <div class="sidebar-decoration" aria-hidden="true">
        <img src="<?= ADMIN_ASSETS_URL ?>icons/otak-samping.jpg" alt="">
        <span>SCIENCE<br>PEOPLE<br>A BETTER TOMORROW</span>
    </div>
</aside>
