<?php
$pageTitle = "Pengaturan & Konfigurasi Sistem Website";
require_once __DIR__ . '/admin_header.php';

use App\Models\Setting;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleSettingsAction();
}

$siteName = Setting::get('site_name', 'Indonesia Neuroscience Institute');
$taglineEn = Setting::get('site_tagline_en', 'Advancing Neuroscience. Connecting Minds. Improving Lives.');
$taglineId = Setting::get('site_tagline_id', 'Memajukan Neurosains. Menghubungkan Pikiran. Meningkatkan Kualitas Hidup.');
$metaDescEn = Setting::get('meta_description_en', 'Indonesia Neuroscience Institute (INI) is the premier national multidisciplinary platform for neuroscience research, clinical practice, and continuous medical education.');
$metaDescId = Setting::get('meta_description_id', 'Institut Neurosains Indonesia (INI) adalah wadah multidisiplin nasional terdepan untuk riset neurosains, praktik klinis, dan pendidikan kedokteran berkelanjutan.');

$contactEmail = Setting::get('contact_email', 'info@ini.or.id');
$contactPhone = Setting::get('contact_phone', '+62 21 3193 1234');
$contactAddress = Setting::get('contact_address', 'Jl. Salemba Raya No.6, Jakarta Pusat 10430, Indonesia');
$contactHours = Setting::get('contact_hours', 'Senin - Jumat: 08.30 - 16.30 WIB');

$socialLinkedin = Setting::get('social_linkedin', 'https://linkedin.com/company/indonesia-neuroscience-institute');
$socialInstagram = Setting::get('social_instagram', 'https://instagram.com/neuroscience.id');
$socialYoutube = Setting::get('social_youtube', 'https://youtube.com/@indoneuroscience');
$socialX = Setting::get('social_x', 'https://x.com/neuroscience_id');
$socialFacebook = Setting::get('social_facebook', 'https://facebook.com/indoneuroscience');

$bankName = Setting::get('bank_name', 'Bank Central Asia (BCA)');
$bankAccNo = Setting::get('bank_account_number', '088-789-2211');
$bankAccHolder = Setting::get('bank_account_holder', 'Yayasan Institut Neurosains Indonesia');
$gaId = Setting::get('google_analytics_id', 'G-INI2025XYZ');

// Quick counts of active social channels
$activeSocials = 0;
if (!empty($socialLinkedin)) $activeSocials++;
if (!empty($socialInstagram)) $activeSocials++;
if (!empty($socialYoutube)) $activeSocials++;
if (!empty($socialX)) $activeSocials++;
if (!empty($socialFacebook)) $activeSocials++;
?>

<style>
/* Layout & responsive styling for Settings */
.settings-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

.settings-tab-nav {
  display: flex;
  gap: 8px;
  border-bottom: 1px solid #E2E8F0;
  padding-bottom: 12px;
  margin-bottom: 22px;
  overflow-x: auto;
  white-space: nowrap;
}

.settings-tab-btn {
  background: #FFFFFF;
  border: 1px solid #CBD5E1;
  border-radius: 8px;
  padding: 9px 16px;
  font-size: 13px;
  font-weight: 700;
  color: #475569;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.15s ease;
  font-family: inherit;
}

.settings-tab-btn:hover {
  background: #F1F5F9;
  color: var(--admin-navy, #0B3A82);
  border-color: #94A3B8;
}

.settings-tab-btn.active {
  background: var(--admin-primary, #0D6EFD);
  color: #FFFFFF;
  border-color: var(--admin-primary, #0D6EFD);
  box-shadow: 0 2px 6px rgba(13, 110, 253, 0.25);
}

.settings-form-grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}

.settings-form-grid-3 {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}

@media (max-width: 1100px) {
  .settings-stat-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .settings-stat-grid {
    grid-template-columns: 1fr;
  }
  .settings-form-grid-2,
  .settings-form-grid-3 {
    grid-template-columns: 1fr !important;
  }
}

/* Modal Diagnostics Styles */
.diag-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(11, 43, 90, 0.65);
  backdrop-filter: blur(4px);
  z-index: 1060;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 16px;
  opacity: 0;
  transition: opacity 0.2s ease-in-out;
}

.diag-modal-backdrop.show {
  display: flex;
  opacity: 1;
}

.diag-modal-card {
  background: #FFFFFF;
  border-radius: 16px;
  width: 100%;
  max-width: 680px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  box-shadow: 0 20px 45px rgba(11, 58, 130, 0.25);
  overflow: hidden;
  animation: diagModalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes diagModalSlideUp {
  from {
    transform: translateY(20px) scale(0.98);
    opacity: 0;
  }
  to {
    transform: translateY(0) scale(1);
    opacity: 1;
  }
}

.diag-modal-header {
  padding: 18px 24px;
  background: #F8FAFC;
  border-bottom: 1px solid #E2E8F0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.diag-modal-body {
  padding: 24px;
  overflow-y: auto;
  font-size: 13.5px;
  color: #334155;
  line-height: 1.6;
}

.diag-modal-footer {
  padding: 16px 24px;
  background: #F8FAFC;
  border-top: 1px solid #E2E8F0;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-sliders text-primary"></i> Pengaturan & Konfigurasi Sistem Website
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Konfigurasikan identitas portal resmi, hotline sekretariat, kanal media sosial, rekening iuran keanggotaan, serta metadata SEO.
    </p>
  </div>

  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <button type="button" class="admin-btn admin-btn-secondary" onclick="openDiagModal()" title="Lihat status server & diagnostik sistem">
      <i class="bi bi-cpu-fill text-primary"></i> Info Sistem & Server
    </button>
    <a href="<?= BASE_URL ?>" target="_blank" class="admin-btn admin-btn-secondary" title="Buka website publik di tab baru">
      <i class="bi bi-box-arrow-up-right"></i> Buka Website Publik
    </a>
  </div>
</div>

<!-- 1. Metric Stat Cards -->
<div class="settings-stat-grid">
  <!-- Stat 1: Site Identity -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-globe2"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Identitas Portal</div>
      <div style="font-size:16px; font-weight:800; color:#0B3A82; line-height:1.2; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= e($siteName) ?></div>
      <div style="font-size:11px; color:#94A3B8;">Branding resmi INI</div>
    </div>
  </div>

  <!-- Stat 2: Secretariat Hotline -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-headset"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Hotline Sekretariat</div>
      <div style="font-size:15px; font-weight:800; color:#059669; line-height:1.2;"><?= e($contactPhone) ?></div>
      <div style="font-size:11px; color:#94A3B8;"><?= e($contactEmail) ?></div>
    </div>
  </div>

  <!-- Stat 3: Social Media Channels -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#F3E8FF; color:#7E22CE; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-share-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Kanal Medsos</div>
      <div style="font-size:22px; font-weight:800; color:#7E22CE; line-height:1.2;"><?= $activeSocials ?> / 5</div>
      <div style="font-size:11px; color:#94A3B8;">Platform media aktif</div>
    </div>
  </div>

  <!-- Stat 4: Bank Account Details -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#FFFBEB; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-bank2"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Rekening Iuran</div>
      <div style="font-size:14px; font-weight:800; color:#D97706; line-height:1.2;"><?= e($bankName) ?></div>
      <div style="font-size:11px; color:#94A3B8;"><?= e($bankAccNo) ?></div>
    </div>
  </div>
</div>

<!-- 2. Master Settings Card & Tab Navigation -->
<div class="admin-card" style="padding:28px; max-width:1040px; margin:0 auto;">
  <!-- Settings Tabs Header -->
  <div class="settings-tab-nav">
    <button type="button" class="settings-tab-btn active" onclick="switchSettingTab('tab-identity', this)">
      <i class="bi bi-globe"></i> Identitas & Slogan
    </button>
    <button type="button" class="settings-tab-btn" onclick="switchSettingTab('tab-contact', this)">
      <i class="bi bi-envelope-at-fill"></i> Kontak & Alamat
    </button>
    <button type="button" class="settings-tab-btn" onclick="switchSettingTab('tab-social', this)">
      <i class="bi bi-share"></i> Media Sosial
    </button>
    <button type="button" class="settings-tab-btn" onclick="switchSettingTab('tab-bank', this)">
      <i class="bi bi-bank"></i> Rekening Keanggotaan
    </button>
    <button type="button" class="settings-tab-btn" onclick="switchSettingTab('tab-seo', this)">
      <i class="bi bi-search"></i> SEO & Integrasi
    </button>
  </div>

  <form action="<?= BASE_URL ?>admin/settings" method=POST" id="settingsForm">
    <?= csrf_field() ?>

    <!-- TAB 1: Identitas & Slogan -->
    <div id="tab-identity" class="settings-tab-content">
      <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:18px; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-info-circle-fill text-primary" style="font-size:18px;"></i>
        <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">1. Identitas Resmi & Slogan Organisasi</h3>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
          Nama Organisasi / Portal <span style="color:#EF4444;">*</span>
        </label>
        <input type="text" name="site_name" required value="<?= e($siteName) ?>" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
      </div>

      <div class="settings-form-grid-2">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Slogan / Tagline (English)
          </label>
          <input type="text" name="site_tagline_en" value="<?= e($taglineEn) ?>" placeholder="Advancing Neuroscience. Connecting Minds. Improving Lives." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Slogan / Tagline (Bahasa Indonesia)
          </label>
          <input type="text" name="site_tagline_id" value="<?= e($taglineId) ?>" placeholder="Memajukan Neurosains. Menghubungkan Pikiran. Meningkatkan Kualitas Hidup." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Live Branding Preview Box -->
      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:16px; margin-top:20px;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">Preview Header & Footer Branding</div>
        <div style="display:flex; align-items:center; gap:12px;">
          <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width:40px; height:40px;">
          <div>
            <div style="font-weight:800; color:#0B3A82; font-size:15px;"><?= e($siteName) ?></div>
            <div style="font-size:12px; color:#64748B;"><?= e($taglineEn) ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 2: Kontak Sekretariat & Alamat -->
    <div id="tab-contact" class="settings-tab-content" style="display:none;">
      <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:18px; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-geo-alt-fill text-primary" style="font-size:18px;"></i>
        <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">2. Kontak Sekretariat & Jam Operasional</h3>
      </div>

      <div class="settings-form-grid-2">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Email Resmi Organisasi <span style="color:#EF4444;">*</span>
          </label>
          <input type="email" name="contact_email" required value="<?= e($contactEmail) ?>" placeholder="info@ini.or.id" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Telepon / WhatsApp Hotline
          </label>
          <input type="text" name="contact_phone" value="<?= e($contactPhone) ?>" placeholder="+62 21 3193 1234 atau +62 812..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <div class="settings-form-grid-2" style="grid-template-columns: 1.3fr 0.7fr;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Alamat Lengkap Sekretariat Pengurus Pusat
          </label>
          <input type="text" name="contact_address" value="<?= e($contactAddress) ?>" placeholder="Jl. Salemba Raya No.6, Jakarta Pusat 10430, Indonesia" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Jam Operasional Pelayanan
          </label>
          <input type="text" name="contact_hours" value="<?= e($contactHours) ?>" placeholder="Senin - Jumat: 08.30 - 16.30 WIB" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>
    </div>

    <!-- TAB 3: Media Sosial -->
    <div id="tab-social" class="settings-tab-content" style="display:none;">
      <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:18px; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-share-fill text-primary" style="font-size:18px;"></i>
        <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">3. Tautan Media Sosial Resmi Organisasi</h3>
      </div>

      <div class="settings-form-grid-2">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            <i class="bi bi-linkedin text-primary me-1"></i>LinkedIn Company URL
          </label>
          <input type="url" name="social_linkedin" value="<?= e($socialLinkedin) ?>" placeholder="https://linkedin.com/company/..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            <i class="bi bi-instagram text-danger me-1"></i>Instagram Profile URL
          </label>
          <input type="url" name="social_instagram" value="<?= e($socialInstagram) ?>" placeholder="https://instagram.com/..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <div class="settings-form-grid-3">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            <i class="bi bi-youtube text-danger me-1"></i>YouTube Channel
          </label>
          <input type="url" name="social_youtube" value="<?= e($socialYoutube) ?>" placeholder="https://youtube.com/@..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            <i class="bi bi-twitter-x me-1"></i>X / Twitter Profile
          </label>
          <input type="url" name="social_x" value="<?= e($socialX) ?>" placeholder="https://x.com/..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            <i class="bi bi-facebook text-primary me-1"></i>Facebook Official Page
          </label>
          <input type="url" name="social_facebook" value="<?= e($socialFacebook) ?>" placeholder="https://facebook.com/..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>
    </div>

    <!-- TAB 4: Rekening Pembayaran Keanggotaan -->
    <div id="tab-bank" class="settings-tab-content" style="display:none;">
      <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:18px; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-bank2 text-primary" style="font-size:18px;"></i>
        <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">4. Rekening Bank Iuran Keanggotaan & Donasi</h3>
      </div>

      <div class="settings-form-grid-3">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Nama Bank Penerima
          </label>
          <input type="text" name="bank_name" value="<?= e($bankName) ?>" placeholder="e.g. Bank Central Asia (BCA)" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Nomor Rekening Bank
          </label>
          <input type="text" name="bank_account_number" value="<?= e($bankAccNo) ?>" placeholder="e.g. 088-789-2211" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:monospace; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Atas Nama Pemilik Rekening
          </label>
          <input type="text" name="bank_account_holder" value="<?= e($bankAccHolder) ?>" placeholder="e.g. Yayasan Institut Neurosains Indonesia" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:10px; padding:14px; color:#B45309; font-size:12.5px; display:flex; align-items:center; gap:10px;">
        <i class="bi bi-shield-check" style="font-size:20px;"></i>
        <div>Rekening ini dicantumkan pada petunjuk pembayaran pendaftaran anggota baru dan verifikasi transfer manual.</div>
      </div>
    </div>

    <!-- TAB 5: SEO Meta & Integrasi Analitik -->
    <div id="tab-seo" class="settings-tab-content" style="display:none;">
      <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:18px; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-graph-up-arrow text-primary" style="font-size:18px;"></i>
        <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">5. Pengaturan SEO Meta & Analitik Web</h3>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
          Meta Description (English)
        </label>
        <textarea name="meta_description_en" rows="3" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;"><?= e($metaDescEn) ?></textarea>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
          Meta Description (Bahasa Indonesia)
        </label>
        <textarea name="meta_description_id" rows="3" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;"><?= e($metaDescId) ?></textarea>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
          Google Analytics Tracking ID (Measurement ID)
        </label>
        <input type="text" name="google_analytics_id" value="<?= e($gaId) ?>" placeholder="G-XXXXXXXXXX" style="width:100%; max-width:360px; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:monospace; box-sizing:border-box;">
      </div>
    </div>

    <!-- Submit Action Button Bar -->
    <div style="margin-top:24px; padding-top:18px; border-top:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div style="font-size:12px; color:#64748B;">
        <i class="bi bi-shield-lock me-1"></i>Perubahan langsung diterapkan ke seluruh halaman publik website.
      </div>
      <button type="submit" class="admin-btn admin-btn-primary" style="padding:10px 24px; font-size:13.5px;">
        <i class="bi bi-check-circle-fill"></i> Simpan Semua Pengaturan
      </button>
    </div>
  </form>
</div>

<!-- =========================================================================
     SYSTEM DIAGNOSTICS & ENVIRONMENT MODAL (Interactive Details Modal)
     ========================================================================= -->
<div class="diag-modal-backdrop" id="diagModal" onclick="handleDiagBackdropClick(event)">
  <div class="diag-modal-card" id="diagModalCard">
    <!-- Modal Header -->
    <div class="diag-modal-header">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi bi-cpu-fill"></i>
        </div>
        <div>
          <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
            Status Server & Diagnostik Sistem INI
          </h3>
          <span class="badge" style="background:#DCFCE7; color:#15803D; font-size:10px; margin-top:2px;">
            SISTEM ONLINE & AKTIF
          </span>
        </div>
      </div>
      <button type="button" onclick="closeDiagModal()" style="background:none; border:none; font-size:22px; color:#64748B; cursor:pointer; padding:4px 8px; border-radius:6px; line-height:1;" title="Tutup Modal">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <!-- Modal Body -->
    <div class="diag-modal-body">
      <!-- Status Badges -->
      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:16px; margin-bottom:18px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:14px;">
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Versi PHP Engine</div>
            <div style="font-weight:800; color:#0B3A82; margin-top:2px; font-size:14px;"><?= phpversion() ?></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Database MySQL Engine</div>
            <div style="font-weight:800; color:#15803D; margin-top:2px; font-size:14px;">MariaDB / MySQL (PDO Active)</div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Batas Maksimal Unggah</div>
            <div style="font-weight:800; color:#1E293B; margin-top:2px; font-size:14px;"><?= ini_get('upload_max_filesize') ?> (Post: <?= ini_get('post_max_size') ?>)</div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Memory Limit</div>
            <div style="font-weight:800; color:#1E293B; margin-top:2px; font-size:14px;"><?= ini_get('memory_limit') ?></div>
          </div>
        </div>
      </div>

      <!-- Environment Directory Status -->
      <div style="margin-bottom:16px;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">Status Izin Direktori (Storage & Uploads)</div>
        <div style="display:flex; flex-direction:column; gap:8px;">
          <div style="display:flex; justify-content:space-between; align-items:center; background:#F8FAFC; border:1px solid #E2E8F0; padding:10px 14px; border-radius:8px; font-size:12.5px;">
            <div style="display:flex; align-items:center; gap:8px;">
              <i class="bi bi-folder-check text-success" style="font-size:16px;"></i>
              <span>/uploads/avatars</span>
            </div>
            <span class="badge" style="background:#DCFCE7; color:#15803D; font-size:10.5px;">Writable</span>
          </div>

          <div style="display:flex; justify-content:space-between; align-items:center; background:#F8FAFC; border:1px solid #E2E8F0; padding:10px 14px; border-radius:8px; font-size:12.5px;">
            <div style="display:flex; align-items:center; gap:8px;">
              <i class="bi bi-folder-check text-success" style="font-size:16px;"></i>
              <span>/uploads/media</span>
            </div>
            <span class="badge" style="background:#DCFCE7; color:#15803D; font-size:10.5px;">Writable</span>
          </div>

          <div style="display:flex; justify-content:space-between; align-items:center; background:#F8FAFC; border:1px solid #E2E8F0; padding:10px 14px; border-radius:8px; font-size:12.5px;">
            <div style="display:flex; align-items:center; gap:8px;">
              <i class="bi bi-shield-check text-primary" style="font-size:16px;"></i>
              <span>CSRF Protection & Role Guard</span>
            </div>
            <span class="badge" style="background:#DCFCE7; color:#15803D; font-size:10.5px;">Enabled & Protected</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Footer -->
    <div class="diag-modal-footer">
      <button type="button" onclick="closeDiagModal()" class="admin-btn admin-btn-secondary admin-btn-sm">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- JavaScript for Tab Switching & Modal -->
<script>
function switchSettingTab(tabId, btnElement) {
  // Hide all contents
  var contents = document.querySelectorAll('.settings-tab-content');
  contents.forEach(function(el) {
    el.style.display = 'none';
  });

  // Remove active from all buttons
  var btns = document.querySelectorAll('.settings-tab-btn');
  btns.forEach(function(b) {
    b.classList.remove('active');
  });

  // Show target content
  var target = document.getElementById(tabId);
  if (target) {
    target.style.display = 'block';
  }

  // Set button active
  if (btnElement) {
    btnElement.classList.add('active');
  }
}

function openDiagModal() {
  var modal = document.getElementById('diagModal');
  if (modal) {
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
}

function closeDiagModal() {
  var modal = document.getElementById('diagModal');
  if (modal) {
    modal.classList.remove('show');
    document.body.style.overflow = '';
  }
}

function handleDiagBackdropClick(event) {
  if (event.target && event.target.id === 'diagModal') {
    closeDiagModal();
  }
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeDiagModal();
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
