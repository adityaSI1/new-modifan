<?php
require_once __DIR__ . '/config.php';

use App\Models\Setting;
use App\Models\Menu;

global $current_lang;
$current_lang = $current_lang ?? ($GLOBALS['current_lang'] ?? 'en');

$footerEmail = Setting::get('contact_email', 'info@ini.or.id');
$footerPhone = Setting::get('contact_phone', '+62 21 3193 1234');
$footerAddress = Setting::get('contact_address', 'Jl. Salemba Raya No.6, Jakarta 10430, Indonesia');
$footerLinkedin = Setting::get('social_linkedin', 'https://linkedin.com');
$footerInstagram = Setting::get('social_instagram', 'https://instagram.com');
$footerYoutube = Setting::get('social_youtube', 'https://youtube.com');
$footerX = Setting::get('social_x', 'https://x.com');
$footerFacebook = Setting::get('social_facebook', 'https://facebook.com');

$footerAbout = (($current_lang ?? 'en') === 'id')
  ? Setting::get('footer_about_id', __('footer_tagline'))
  : Setting::get('footer_about_en', __('footer_tagline'));

$dynamicMenus = Menu::getActiveMenus();
?>
  <!-- Site Footer (Deep Navy #082B5A Theme) -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <!-- Col 1: INI Identity -->
        <div>
          <div class="footer-brand">
            <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="filter: brightness(0) invert(1); width: 38px; height: 38px;">
            <div class="brand-text">
              <span class="brand-acronym">INI</span>
              <span class="brand-title">INDONESIA NEUROSCIENCE INSTITUTE</span>
            </div>
          </div>
          <div class="footer-tagline-main"><?= e(__('better_indonesia')) ?></div>
          <p class="footer-tagline-sub">
            <?= e($footerAbout) ?>
          </p>
        </div>

        <!-- Col 2: Contact Us (Official FKUI Salemba Location) -->
        <div>
          <h4 class="footer-heading"><?= e(__('footer_contact_us')) ?></h4>
          <ul class="footer-contact-list">
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
              <span><?= e($footerAddress) ?><br><small style="color:rgba(255,255,255,0.55);">c/o Faculty of Medicine, Universitas Indonesia</small></span>
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
              <span><a href="mailto:<?= e($footerEmail) ?>" style="color:inherit; text-decoration:none;"><?= e($footerEmail) ?></a></span>
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
              <span><?= e($footerPhone) ?></span>
            </li>
          </ul>
        </div>

        <!-- Col 3: Quick Links Dynamic from Master Menus -->
        <div>
          <h4 class="footer-heading"><?= e(__('footer_quick_links')) ?></h4>
          <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
            <ul class="footer-links">
              <?php 
              $menuCount = count($dynamicMenus);
              $half = ceil($menuCount / 2);
              $firstHalf = array_slice($dynamicMenus, 0, $half);
              $secondHalf = array_slice($dynamicMenus, $half);
              foreach ($firstHalf as $fm): 
                $fmTitle = (($current_lang ?? 'en') === 'id') ? ($fm['title_id'] ?? $fm['title_en']) : $fm['title_en'];
                $cleanFm = preg_replace('/\.php$/i', '', $fm['url']);
                $fmUrl = ($cleanFm === 'index' || $cleanFm === '') ? BASE_URL : ((strpos($fm['url'], 'http://') === 0 || strpos($fm['url'], 'https://') === 0) ? $fm['url'] : BASE_URL . ltrim($cleanFm, '/'));
              ?>
                <li><a href="<?= e($fmUrl) ?>"><?= e($fmTitle) ?></a></li>
              <?php endforeach; ?>
            </ul>
            <ul class="footer-links">
              <?php foreach ($secondHalf as $sm): 
                $smTitle = (($current_lang ?? 'en') === 'id') ? ($sm['title_id'] ?? $sm['title_en']) : $sm['title_en'];
                $cleanSm = preg_replace('/\.php$/i', '', $sm['url']);
                $smUrl = ($cleanSm === 'index' || $cleanSm === '') ? BASE_URL : ((strpos($sm['url'], 'http://') === 0 || strpos($sm['url'], 'https://') === 0) ? $sm['url'] : BASE_URL . ltrim($cleanSm, '/'));
              ?>
                <li><a href="<?= e($smUrl) ?>"><?= e($smTitle) ?></a></li>
              <?php endforeach; ?>
              <li><a href="<?= BASE_URL ?>verify" style="color:#38BDF8; font-weight:700;"><i class="bi bi-shield-check me-1"></i><?= ($current_lang ?? 'en') === 'id' ? 'Verifikasi KTA/Sertifikat' : 'Verify Credential' ?></a></li>
            </ul>
          </div>
        </div>

        <!-- Col 4: Follow Us & Social -->
        <div>
          <h4 class="footer-heading"><?= e(__('footer_follow_us')) ?></h4>
          <div class="social-icons">
            <!-- LinkedIn -->
            <a href="<?= e($footerLinkedin) ?>" target="_blank" rel="noopener" class="social-btn" title="LinkedIn">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
            </a>
            <!-- Instagram -->
            <a href="<?= e($footerInstagram) ?>" target="_blank" rel="noopener" class="social-btn" title="Instagram">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            <!-- YouTube -->
            <a href="<?= e($footerYoutube) ?>" target="_blank" rel="noopener" class="social-btn" title="YouTube">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
            </a>
            <!-- X / Twitter -->
            <a href="<?= e($footerX) ?>" target="_blank" rel="noopener" class="social-btn" title="X">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <!-- Facebook -->
            <a href="<?= e($footerFacebook) ?>" target="_blank" rel="noopener" class="social-btn" title="Facebook">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.597 0 9 1.583 9 4.615V8z"/></svg>
            </a>
          </div>
          <p style="font-size: 12px; color: rgba(255,255,255,0.7);"><?= e(__('footer_connecting')) ?></p>
        </div>
      </div>

      <!-- Footer Bottom Legal Strip -->
      <div class="footer-bottom">
        <div class="footer-legal">
          <span>&copy; <?= date('Y') ?> <?= e(Setting::get('site_name', 'Indonesia Neuroscience Institute (INI)')) ?>. All Rights Reserved.</span>
          <span class="d-none d-md-inline">&bull;</span>
          <a href="<?= BASE_URL ?>about#governance"><?= e(__('footer_governance')) ?></a>
          <span>&bull;</span>
          <a href="<?= BASE_URL ?>about#vision"><?= e(__('footer_vision_mission')) ?></a>
          <span>&bull;</span>
          <a href="<?= BASE_URL ?>verify"><?= e(__('verify_menu')) ?></a>
        </div>
        <div class="footer-accreditation">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          <span>Accredited Scientific Organization &bull; Kementerian Kesehatan RI &amp; IDI</span>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= BASE_URL ?>assets/js/main.js"></script>
  <?php if (!empty($isHomePage)): ?>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
  <script src="<?= BASE_URL ?>assets/js/home-redesign.js?v=<?= file_exists(ROOT_PATH . '/assets/js/home-redesign.js') ? filemtime(ROOT_PATH . '/assets/js/home-redesign.js') : time() ?>" defer></script>
  <?php endif; ?>
</body>
</html>
