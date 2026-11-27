<?php
// Get current user from session for topbar
$_topbar_user = $_SESSION['user'] ?? [];
$_topbar_name = $_topbar_user['name'] ?? 'Administrator';
$_topbar_role_slug = strtolower((string)($_topbar_user['role_slug'] ?? $_topbar_user['role'] ?? 'admin'));
$_topbar_role_label = match ($_topbar_role_slug) {
    'admin'      => 'Super Admin',
    'sekretaris' => 'Sekretaris',
    'member'     => 'Member',
    default      => ucfirst($_topbar_role_slug),
};
$_topbar_avatar_name = urlencode($_topbar_name);
$_topbar_avatar_bg = match ($_topbar_role_slug) {
    'admin'      => 'EAF3FF&color=1565C0',
    'sekretaris' => 'F3E8FF&color=7C3AED',
    default      => 'E8F5E9&color=2E7D32',
};
$language_url = static function (string $language): string {
    $query = $_GET;
    $query['lang'] = $language;
    return htmlspecialchars($_SERVER['PHP_SELF'] . '?' . http_build_query($query), ENT_QUOTES, 'UTF-8');
};
?>
<!-- Topbar -->
<header class="admin-topbar">
    <div class="topbar-left">
        <button class="sidebar-toggler" id="sidebarToggler">
            <i class="bi bi-list"></i>
        </button>
        
        <div class="global-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search content, members, pages, etc...">
            <span class="search-shortcut">⌘ K</span>
        </div>
    </div>
    
    <div class="topbar-right">
        <button class="topbar-btn">
            <i class="bi bi-bell"></i>
            <span class="notification-badge"></span>
        </button>
        
        <div class="topbar-divider d-none d-sm-block"></div>
        
        <div class="lang-switcher d-none d-sm-flex" aria-label="Language">
            <a href="<?= $language_url('en') ?>" class="lang-option <?= ($current_lang ?? 'en') === 'en' ? 'active' : '' ?>" data-language="en">EN</a>
            <a href="<?= $language_url('id') ?>" class="lang-option <?= ($current_lang ?? 'en') === 'id' ? 'active' : '' ?>" data-language="id">ID</a>
        </div>
        
        <div class="topbar-divider d-none d-sm-block"></div>
        
        <a href="#" class="admin-profile">
            <div class="profile-info text-end d-none d-md-flex">
                <span class="profile-name"><?= htmlspecialchars($_topbar_name) ?></span>
                <span class="profile-role"><?= htmlspecialchars($_topbar_role_label) ?></span>
            </div>
            <img src="https://ui-avatars.com/api/?name=<?= $_topbar_avatar_name ?>&background=<?= $_topbar_avatar_bg ?>&size=80" 
                 alt="<?= htmlspecialchars($_topbar_name) ?>" 
                 class="profile-avatar">
            <i class="bi bi-chevron-down text-secondary ms-1 d-none d-sm-block" style="font-size: 0.7rem;"></i>
        </a>
    </div>
</header>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectedLanguage = <?= json_encode($current_lang ?? 'en') ?>;
    document.documentElement.lang = selectedLanguage;

    // Keep the selected language on every admin navigation and form submission.
    document.querySelectorAll('a[href], form[action]').forEach(function (element) {
        const attribute = element.tagName === 'FORM' ? 'action' : 'href';
        const rawUrl = element.getAttribute(attribute);
        if (!rawUrl || rawUrl.indexOf('lang=') !== -1 || rawUrl.indexOf('http://') === 0 || rawUrl.indexOf('https://') === 0 || rawUrl.indexOf('#') === 0) {
            return;
        }
        const url = new URL(rawUrl, window.location.href);
        if (url.origin !== window.location.origin || url.pathname.indexOf('/INI-ui-admin/') === -1) {
            return;
        }
        url.searchParams.set('lang', selectedLanguage);
        element.setAttribute(attribute, url.pathname + url.search + url.hash);
    });
});
</script>
