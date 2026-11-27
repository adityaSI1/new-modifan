<?php $extra_css = ['/assets/css/settings.css']; $extra_js = ['/assets/js/settings.js']; ?>
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<script>window.INI_SETTINGS = <?= json_encode($settings ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;</script>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="admin-main">
<?php include __DIR__ . '/../layouts/topbar.php'; ?>
<div class="admin-content"><div class="dashboard-container settings-page">
    <div class="page-header settings-header">
        <div><h1 class="page-title">Settings</h1><p class="page-subtitle">Configure your website settings, organization information, and system preferences.</p></div>
    </div>
    <div class="settings-layout">
        <nav class="ini-card settings-nav" aria-label="Settings sections">
            <button type="button" class="settings-nav-item active" data-settings-section="general"><i class="bi bi-gear"></i><span><strong>General Settings</strong><small>Website name, description, and basic settings.</small></span></button>
            <button type="button" class="settings-nav-item" data-settings-section="organization"><i class="bi bi-building"></i><span><strong>Organization Information</strong><small>About INI and organization details.</small></span></button>
            <button type="button" class="settings-nav-item" data-settings-section="contact"><i class="bi bi-envelope"></i><span><strong>Contact Information</strong><small>Address, phone, and email settings.</small></span></button>
            <button type="button" class="settings-nav-item" data-settings-section="social"><i class="bi bi-share"></i><span><strong>Social Media</strong><small>Social media links and icons.</small></span></button>
            <button type="button" class="settings-nav-item" data-settings-section="seo"><i class="bi bi-search"></i><span><strong>SEO Settings</strong><small>Meta tags, site optimization, and analytics.</small></span></button>
            <button type="button" class="settings-nav-item" data-settings-section="payment"><i class="bi bi-credit-card-2-front"></i><span><strong>Payment Gateway (Midtrans)</strong><small>Server key, client key, and webhook config.</small></span></button>
            <button type="button" class="settings-nav-item" data-settings-section="smtp"><i class="bi bi-envelope-at-fill"></i><span><strong>SMTP & Email Dispatcher</strong><small>Outgoing mail server, welcome & invoice emails.</small></span></button>
            <button type="button" class="settings-nav-item" data-settings-section="appearance"><i class="bi bi-palette"></i><span><strong>Appearance</strong><small>Logo, favicon, and visual settings.</small></span></button>
        </nav>
        <section class="ini-card settings-form-card settings-section-panel" data-settings-panel="general">
            <div class="settings-card-heading"><h2>General Settings</h2><p>Manage basic website information and configuration.</p></div>
            <form class="settings-form">
                <div class="settings-form-grid">
                    <div><label for="websiteName">Website Name <em>*</em></label><input id="websiteName" class="form-control form-control-sm" value="Indonesia Neuroscience Institute"></div>
                    <div><label for="websiteUrl">Website URL <em>*</em></label><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-link-45deg"></i></span><input id="websiteUrl" class="form-control" value="https://www.ini.or.id"></div></div>
                </div>
                <div><label for="siteDescription">Site Description <em>*</em></label><textarea id="siteDescription" class="form-control form-control-sm" rows="3">For a Brighter Mind, A Healthier Indonesia</textarea><small class="field-count">39/160</small></div>
                <div class="settings-form-grid">
                    <div><label for="defaultLanguage">Default Language <em>*</em></label><select id="defaultLanguage" class="form-select form-select-sm"><option>English (EN)</option><option>Bahasa Indonesia (ID)</option></select></div>
                    <div><label for="timezone">Timezone <em>*</em></label><select id="timezone" class="form-select form-select-sm"><option>Asia/Jakarta (GMT+7)</option><option>Asia/Singapore (GMT+8)</option></select></div>
                </div>
                <div class="asset-setting"><div><label>Website Logo</label><div class="logo-preview"><span class="logo-brain"><img src="/assets/icons/otak-atas.jpg" alt=""></span><strong>INI <small>INDONESIA<br>NEUROSCIENCE<br>INSTITUTE</small></strong></div><small>Recommended size: 250 × 80 px<br>PNG, JPG (max 2 MB)</small></div><button type="button" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-upload me-1"></i>Change Logo</button></div>
                <div class="asset-setting favicon-setting"><div><label>Favicon</label><div class="favicon-preview"><img src="/assets/icons/otak-atas.jpg" alt=""></div><small>Recommended size: 32 × 32 px<br>PNG, PNG (max 1 MB)</small></div><button type="button" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-upload me-1"></i>Change Favicon</button></div>
                <div class="settings-form-actions"><button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button><button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Changes</button></div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="organization">
            <div class="settings-card-heading"><h2>Organization Information</h2><p>Manage the organization profile displayed across the public website.</p></div>
            <form class="settings-form">
                <div class="settings-form-grid">
                    <div><label for="organizationName">Organization Name <em>*</em></label><input id="organizationName" class="form-control form-control-sm" value="Indonesia Neuroscience Institute"></div>
                    <div><label for="organizationShortName">Short Name</label><input id="organizationShortName" class="form-control form-control-sm" value="INI"></div>
                </div>
                <div><label for="organizationDescription">Organization Description <em>*</em></label><textarea id="organizationDescription" class="form-control form-control-sm" rows="3">Indonesia Neuroscience Institute is a center for neuroscience research, education, and community impact.</textarea><small class="field-count" data-count-for="organizationDescription">112/300</small></div>
                <div class="settings-form-grid">
                    <div><label for="organizationType">Organization Type</label><select id="organizationType" class="form-select form-select-sm"><option>Research Institute</option><option>Non-profit Organization</option><option>Educational Institution</option></select></div>
                    <div><label for="foundedYear">Founded Year</label><input id="foundedYear" class="form-control form-control-sm" type="number" min="1900" max="2100" value="2020"></div>
                </div>
                <div><label for="organizationMission">Mission</label><textarea id="organizationMission" class="form-control form-control-sm" rows="3">Advancing neuroscience through research, education, and meaningful collaboration.</textarea></div>
                <div><label for="organizationVision">Vision</label><textarea id="organizationVision" class="form-control form-control-sm" rows="3">A brighter mind and a healthier Indonesia.</textarea></div>
                <div class="organization-summary"><i class="bi bi-info-circle"></i><div><strong>Public organization profile</strong><p>This information can be reused by public pages and content modules. Changes are currently preview-only until settings persistence is connected.</p></div></div>
                <div class="settings-form-actions"><button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button><button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Changes</button></div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="contact">
            <div class="settings-card-heading"><h2>Contact Information</h2><p>Manage the public contact details shown across the website.</p></div>
            <form class="settings-form">
                <div class="settings-form-grid">
                    <div><label for="contactEmail">Primary Email <em>*</em></label><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-envelope"></i></span><input id="contactEmail" class="form-control" type="email" value="hello@ini.or.id"></div></div>
                    <div><label for="contactPhone">Phone Number</label><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-telephone"></i></span><input id="contactPhone" class="form-control" type="tel" value="+62 21 555 0188"></div></div>
                </div>
                <div class="settings-form-grid">
                    <div><label for="contactWhatsapp">WhatsApp Number</label><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-whatsapp"></i></span><input id="contactWhatsapp" class="form-control" type="tel" value="+62 812 3456 7890"></div></div>
                    <div><label for="contactWebsite">Contact Page URL</label><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-link-45deg"></i></span><input id="contactWebsite" class="form-control" type="url" value="https://www.ini.or.id/contact"></div></div>
                </div>
                <div><label for="contactAddress">Office Address <em>*</em></label><textarea id="contactAddress" class="form-control form-control-sm" rows="3">Jl. Example No. 123, Jakarta Selatan, DKI Jakarta 12560, Indonesia</textarea></div>
                <div class="settings-form-grid">
                    <div><label for="contactCity">City</label><input id="contactCity" class="form-control form-control-sm" value="Jakarta Selatan"></div>
                    <div><label for="contactProvince">Province</label><input id="contactProvince" class="form-control form-control-sm" value="DKI Jakarta"></div>
                </div>
                <div class="settings-form-grid">
                    <div><label for="contactCountry">Country</label><input id="contactCountry" class="form-control form-control-sm" value="Indonesia"></div>
                    <div><label for="contactPostalCode">Postal Code</label><input id="contactPostalCode" class="form-control form-control-sm" value="12560"></div>
                </div>
                <div class="settings-form-grid">
                    <div><label for="contactOfficeHours">Office Hours</label><input id="contactOfficeHours" class="form-control form-control-sm" value="Monday - Friday, 09:00 - 17:00 WIB"></div>
                    <div><label for="contactMapsUrl">Google Maps URL</label><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-geo-alt"></i></span><input id="contactMapsUrl" class="form-control" type="url" value="https://maps.google.com/?q=Indonesia+Neuroscience+Institute"></div></div>
                </div>
                <div class="organization-summary"><i class="bi bi-info-circle"></i><div><strong>Public contact details</strong><p>These details can be reused by the website footer, Contact page, and inquiry forms.</p></div></div>
                <div class="settings-form-actions"><button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button><button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Changes</button></div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="social">
            <div class="settings-card-heading"><h2>Social Media</h2><p>Manage the social media profiles displayed on the public website.</p></div>
            <form class="settings-form">
                <div class="social-setting-row">
                    <div class="social-setting-icon social-facebook"><i class="bi bi-facebook"></i></div>
                    <div class="social-setting-field"><label for="socialFacebook">Facebook</label><input id="socialFacebook" class="form-control form-control-sm" type="url" value="https://facebook.com/ini.or.id"></div>
                    <div class="form-check form-switch social-setting-toggle"><input class="form-check-input" type="checkbox" id="socialFacebookEnabled" checked><label class="form-check-label" for="socialFacebookEnabled">Active</label></div>
                </div>
                <div class="social-setting-row">
                    <div class="social-setting-icon social-instagram"><i class="bi bi-instagram"></i></div>
                    <div class="social-setting-field"><label for="socialInstagram">Instagram</label><input id="socialInstagram" class="form-control form-control-sm" type="url" value="https://instagram.com/ini.or.id"></div>
                    <div class="form-check form-switch social-setting-toggle"><input class="form-check-input" type="checkbox" id="socialInstagramEnabled" checked><label class="form-check-label" for="socialInstagramEnabled">Active</label></div>
                </div>
                <div class="social-setting-row">
                    <div class="social-setting-icon social-linkedin"><i class="bi bi-linkedin"></i></div>
                    <div class="social-setting-field"><label for="socialLinkedin">LinkedIn</label><input id="socialLinkedin" class="form-control form-control-sm" type="url" value="https://linkedin.com/company/ini-or-id"></div>
                    <div class="form-check form-switch social-setting-toggle"><input class="form-check-input" type="checkbox" id="socialLinkedinEnabled" checked><label class="form-check-label" for="socialLinkedinEnabled">Active</label></div>
                </div>
                <div class="social-setting-row">
                    <div class="social-setting-icon social-youtube"><i class="bi bi-youtube"></i></div>
                    <div class="social-setting-field"><label for="socialYoutube">YouTube</label><input id="socialYoutube" class="form-control form-control-sm" type="url" value="https://youtube.com/@ini.or.id"></div>
                    <div class="form-check form-switch social-setting-toggle"><input class="form-check-input" type="checkbox" id="socialYoutubeEnabled"><label class="form-check-label" for="socialYoutubeEnabled">Active</label></div>
                </div>
                <div class="social-setting-row">
                    <div class="social-setting-icon social-x"><i class="bi bi-twitter-x"></i></div>
                    <div class="social-setting-field"><label for="socialX">X / Twitter</label><input id="socialX" class="form-control form-control-sm" type="url" value="https://x.com/ini_or_id"></div>
                    <div class="form-check form-switch social-setting-toggle"><input class="form-check-input" type="checkbox" id="socialXEnabled"><label class="form-check-label" for="socialXEnabled">Active</label></div>
                </div>
                <div class="organization-summary"><i class="bi bi-info-circle"></i><div><strong>Public profile links</strong><p>Only profiles marked Active should be shown in public navigation and footer components.</p></div></div>
                <div class="settings-form-actions"><button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button><button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Changes</button></div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="seo">
            <div class="settings-card-heading"><h2>SEO Settings</h2><p>Manage search engine metadata and social sharing defaults.</p></div>
            <form class="settings-form">
                <div><label for="seoMetaTitle">Site Meta Title <em>*</em></label><input id="seoMetaTitle" class="form-control form-control-sm" value="Indonesia Neuroscience Institute"><small class="field-count" data-count-for="seoMetaTitle">34/60</small></div>
                <div><label for="seoMetaDescription">Meta Description <em>*</em></label><textarea id="seoMetaDescription" class="form-control form-control-sm" rows="3">For a Brighter Mind, A Healthier Indonesia. Advancing neuroscience through research, education, and meaningful collaboration.</textarea><small class="field-count" data-count-for="seoMetaDescription">120/160</small></div>
                <div><label for="seoCanonicalUrl">Canonical URL</label><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-link-45deg"></i></span><input id="seoCanonicalUrl" class="form-control" type="url" value="https://www.ini.or.id"></div></div>
                <div class="seo-subheading"><i class="bi bi-search"></i><strong>Search Engine</strong></div>
                <div class="seo-switch-row"><div><label for="seoIndexing">Allow Search Engine Indexing</label><small>Allow public pages to appear in search engine results.</small></div><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="seoIndexing" checked></div></div>
                <div class="settings-form-grid">
                    <div><label for="seoGoogleVerification">Google Search Console Verification</label><input id="seoGoogleVerification" class="form-control form-control-sm" value="google-site-verification-token"></div>
                    <div><label for="seoBingVerification">Bing Webmaster Verification</label><input id="seoBingVerification" class="form-control form-control-sm" value="bing-site-verification-token"></div>
                </div>
                <div class="seo-subheading"><i class="bi bi-share"></i><strong>Social / Open Graph</strong></div>
                <div><label for="seoOgTitle">Open Graph Title</label><input id="seoOgTitle" class="form-control form-control-sm" value="Indonesia Neuroscience Institute"></div>
                <div><label for="seoOgDescription">Open Graph Description</label><textarea id="seoOgDescription" class="form-control form-control-sm" rows="2">Advancing neuroscience for a brighter mind and a healthier Indonesia.</textarea></div>
                <div class="seo-image-setting"><div><label>Default Social Image</label><div class="seo-image-preview"><img src="/assets/icons/otak-samping.jpg" alt=""><span>Current image</span></div><small>Uses the existing media reference. No new upload system is created.</small></div><button type="button" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-images me-1"></i>Choose Image</button></div>
                <div class="seo-preview"><div class="seo-preview-heading"><i class="bi bi-google"></i><strong>Google Search Preview</strong></div><a href="#" onclick="return false;">Indonesia Neuroscience Institute</a><span>www.ini.or.id</span><p>For a Brighter Mind, A Healthier Indonesia. Advancing neuroscience through research, education, and meaningful collaboration.</p></div>
                <div class="settings-form-actions"><button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button><button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Changes</button></div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="system">
            <div class="settings-card-heading"><h2>System Preferences</h2><p>Manage language, time, and basic website behavior.</p></div>
            <form class="settings-form">
                <div class="settings-form-grid">
                    <div><label for="systemLanguage">Default Language <em>*</em></label><select id="systemLanguage" class="form-select form-select-sm"><option>English (EN)</option><option>Bahasa Indonesia (ID)</option></select><small class="settings-field-help">Uses the languages configured in the Languages module.</small></div>
                    <div><label for="systemTimezone">Timezone <em>*</em></label><select id="systemTimezone" class="form-select form-select-sm"><option>Asia/Jakarta (GMT+7)</option><option>Asia/Singapore (GMT+8)</option><option>UTC (GMT+0)</option></select></div>
                </div>
                <div class="settings-form-grid">
                    <div><label for="systemDateFormat">Date Format</label><select id="systemDateFormat" class="form-select form-select-sm"><option>27 May 2025</option><option>2025-05-27</option><option>27/05/2025</option></select></div>
                    <div><label for="systemTimeFormat">Time Format</label><select id="systemTimeFormat" class="form-select form-select-sm"><option>24-hour (17:30)</option><option>12-hour (5:30 PM)</option></select></div>
                </div>
                <div class="seo-subheading"><i class="bi bi-tools"></i><strong>Maintenance Mode</strong></div>
                <div class="seo-switch-row"><div><label for="maintenanceMode">Enable Maintenance Mode</label><small>Temporarily show a maintenance message on the public website.</small></div><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="maintenanceMode"></div></div>
                <div><label for="maintenanceMessage">Maintenance Message</label><textarea id="maintenanceMessage" class="form-control form-control-sm" rows="3">We are currently improving our website. Please check back soon.</textarea></div>
                <div class="organization-summary"><i class="bi bi-shield-check"></i><div><strong>Administrator access</strong><p>Maintenance mode applies to the public website. Administrator access remains available when supported by the application architecture.</p></div></div>
                <div class="settings-form-actions"><button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button><button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Changes</button></div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="payment">
            <div class="settings-card-heading"><h2>Midtrans Payment Gateway Configuration</h2><p>Configure your Midtrans Snap & Core API credentials for automated membership transaction settlement.</p></div>
            <form class="settings-form">
                <div class="settings-form-grid">
                    <div>
                        <label for="midtrans_environment">Midtrans Environment <em>*</em></label>
                        <select id="midtrans_environment" class="form-select form-select-sm">
                            <option value="sandbox">Sandbox (Development / Testing Mode)</option>
                            <option value="production">Production (Live Payments)</option>
                        </select>
                        <small class="text-muted" style="font-size:11px;">Gunakan Sandbox untuk uji coba gratis dan Production saat peluncuran resmi.</small>
                    </div>
                    <div>
                        <label for="midtrans_merchant_id">Merchant ID</label>
                        <input id="midtrans_merchant_id" class="form-control form-control-sm" placeholder="e.g. G123456789">
                    </div>
                </div>
                <div>
                    <label for="midtrans_server_key">Midtrans Server Key <em>*</em></label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                        <input id="midtrans_server_key" class="form-control font-monospace" placeholder="SB-Mid-server-..." value="SB-Mid-server-vL4aO_DemoServerKey123">
                    </div>
                    <small class="text-muted" style="font-size:11px;">Kunci server rahasia dari Dashboard Midtrans (Access Keys &rarr; Server Key).</small>
                </div>
                <div>
                    <label for="midtrans_client_key">Midtrans Client Key <em>*</em></label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                        <input id="midtrans_client_key" class="form-control font-monospace" placeholder="SB-Mid-client-..." value="SB-Mid-client-W3pZ9_DemoClientKey123">
                    </div>
                    <small class="text-muted" style="font-size:11px;">Kunci publik untuk inisialisasi Midtrans Snap Popup pada antarmuka pengguna.</small>
                </div>
                <div class="p-3 rounded-3 bg-light border">
                    <label class="fw-bold text-navy mb-1" style="font-size:12.5px;">Webhook / Payment Notification URL:</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control bg-white font-monospace" readonly value="<?= rtrim(str_replace('/INI-ui-admin/public/', '/INI-ui-user/', defined('ADMIN_BASE_URL') ? ADMIN_BASE_URL : ''), '/') . '/api/midtrans-webhook.php' ?>">
                        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(this.previousElementSibling.value); alert('Tautan Webhook berhasil disalin!');">Salin URL</button>
                    </div>
                    <small class="text-muted" style="font-size:11px;">Tempel URL ini pada Dashboard Midtrans &rarr; Settings &rarr; Configuration &rarr; <strong>Payment Notification URL</strong>.</small>
                </div>
                <div class="settings-form-actions">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Midtrans Settings</button>
                </div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="smtp">
            <div class="settings-card-heading"><h2>SMTP & Outgoing Email Dispatcher</h2><p>Configure SMTP credentials for automated welcome emails, password reset tokens, and invoice notifications.</p></div>
            <form class="settings-form">
                <div class="settings-form-grid">
                    <div>
                        <label for="smtp_simulation_mode">Email Delivery Mode <em>*</em></label>
                        <select id="smtp_simulation_mode" class="form-select form-select-sm">
                            <option value="1">Simulation & Database Logging Mode (Safe Offline Mode)</option>
                            <option value="0">Live SMTP Dispatch (Deliver to Real Inbox)</option>
                        </select>
                        <small class="text-muted" style="font-size:11px;">Pilih Safe Mode saat development offline. Email akan tersimpan di tabel <code>email_logs</code>.</small>
                    </div>
                    <div>
                        <label for="smtp_encryption">Encryption Protocol</label>
                        <select id="smtp_encryption" class="form-select form-select-sm">
                            <option value="tls">TLS (Recommended - Port 587)</option>
                            <option value="ssl">SSL (Port 465)</option>
                            <option value="none">None (Port 25)</option>
                        </select>
                    </div>
                </div>
                <div class="settings-form-grid">
                    <div>
                        <label for="smtp_host">SMTP Host Server <em>*</em></label>
                        <input id="smtp_host" class="form-control form-control-sm" placeholder="e.g. smtp.gmail.com atau mail.ini.or.id" value="smtp.gmail.com">
                    </div>
                    <div>
                        <label for="smtp_port">SMTP Port <em>*</em></label>
                        <input id="smtp_port" type="number" class="form-control form-control-sm" value="587">
                    </div>
                </div>
                <div class="settings-form-grid">
                    <div>
                        <label for="smtp_user">SMTP Username / Email <em>*</em></label>
                        <input id="smtp_user" class="form-control form-control-sm" placeholder="secretariat@ini.or.id" value="secretariat@ini.or.id">
                    </div>
                    <div>
                        <label for="smtp_pass">SMTP Password / App Password</label>
                        <input id="smtp_pass" type="password" class="form-control form-control-sm" placeholder="••••••••••••••••">
                    </div>
                </div>
                <div class="settings-form-grid">
                    <div>
                        <label for="mail_from_name">Sender Name (From Name)</label>
                        <input id="mail_from_name" class="form-control form-control-sm" value="Indonesia Neuroscience Institute (INI)">
                    </div>
                    <div>
                        <label for="mail_from_email">Sender Email (From Email)</label>
                        <input id="mail_from_email" type="email" class="form-control form-control-sm" value="no-reply@ini.or.id">
                    </div>
                </div>
                <div class="p-3 rounded-3 bg-light border">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-info-circle-fill text-primary"></i>
                        <strong class="text-navy" style="font-size:12.5px;">Template Otomatis Terhubung:</strong>
                    </div>
                    <ul class="mb-0 text-muted" style="font-size:11.5px; padding-left: 20px;">
                        <li><strong>Email Selamat Datang:</strong> Dikirim otomatis saat pendaftaran anggota baru via <a href="<?= USER_BASE_URL ?>register.php" target="_blank">register.php</a>.</li>
                        <li><strong>Permintaan Reset Kata Sandi:</strong> Dikirim saat pengguna meminta pemulihan akun via <a href="<?= USER_BASE_URL ?>forgot-password.php" target="_blank">forgot-password.php</a>.</li>
                        <li><strong>Kwitansi Pembayaran Lunas:</strong> Dikirim saat pembayaran Midtrans/QRIS terverifikasi.</li>
                    </ul>
                </div>
                <div class="settings-form-actions">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save SMTP Settings</button>
                </div>
            </form>
        </section>
        <section class="ini-card settings-form-card settings-section-panel is-hidden" data-settings-panel="appearance">
            <div class="settings-card-heading"><h2>Appearance</h2><p>Manage the visual identity and public website presentation.</p></div>
            <form class="settings-form">
                <div class="settings-form-grid">
                    <div class="appearance-asset"><label>Website Logo</label><div class="logo-preview"><span class="logo-brain"><img src="/assets/icons/otak-atas.jpg" alt=""></span><strong>INI <small>INDONESIA<br>NEUROSCIENCE<br>INSTITUTE</small></strong></div><small class="settings-field-help">Uses the same logo reference configured in General Settings.</small></div>
                    <div class="appearance-asset"><label>Favicon</label><div class="favicon-preview"><img src="/assets/icons/otak-atas.jpg" alt=""></div><small class="settings-field-help">Uses the same favicon reference configured in General Settings.</small></div>
                </div>
                <div class="seo-subheading"><i class="bi bi-palette"></i><strong>Brand Identity</strong></div>
                <div class="settings-form-grid">
                    <div><label for="appearancePrimaryColor">Primary Color</label><div class="color-setting"><input id="appearancePrimaryColor" type="color" value="#1565C0"><input class="form-control form-control-sm" value="#1565C0" aria-label="Primary color value"></div></div>
                    <div><label for="appearanceSecondaryColor">Secondary Color</label><div class="color-setting"><input id="appearanceSecondaryColor" type="color" value="#0B3A82"><input class="form-control form-control-sm" value="#0B3A82" aria-label="Secondary color value"></div></div>
                </div>
                <div class="seo-subheading"><i class="bi bi-layout-text-window-reverse"></i><strong>Website Appearance</strong></div>
                <div class="settings-form-grid">
                    <div><label for="appearanceHeaderStyle">Header Style</label><select id="appearanceHeaderStyle" class="form-select form-select-sm"><option>Standard Header</option><option>Minimal Header</option></select></div>
                    <div><label for="appearanceFooterStyle">Footer Style</label><select id="appearanceFooterStyle" class="form-select form-select-sm"><option>Institutional Footer</option><option>Simple Footer</option></select></div>
                </div>
                <div><label for="appearanceButtonStyle">Default Button Style</label><select id="appearanceButtonStyle" class="form-select form-select-sm"><option>Rounded</option><option>Square</option><option>Outline</option></select></div>
                <div class="organization-summary"><i class="bi bi-info-circle"></i><div><strong>Public website only</strong><p>Brand colors and presentation settings apply to the public website. The Admin Panel theme will not change automatically.</p></div></div>
                <div class="settings-form-actions"><button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" data-settings-reset>Reset</button><button type="button" class="btn btn-primary btn-sm rounded-pill" data-settings-save><i class="bi bi-save me-1"></i>Save Changes</button></div>
            </form>
        </section>
        <aside class="settings-aside">
            <section class="ini-card website-status-card"><div class="aside-heading"><h2>Website Status</h2><button class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-box-arrow-up-right me-1"></i>View Website</button></div><span class="published-status"><i class="bi bi-circle-fill"></i> Published</span><p>Your website is live and accessible to the public.</p><div class="website-preview-image"><div><strong>Advancing<br>Neuroscience<br>for a Healthier Indonesia</strong><button class="btn btn-primary btn-sm rounded-pill">Learn More</button></div></div></section>
            <section class="ini-card basic-info-card"><h2>Basic Information</h2><dl><div><dt>Website Version</dt><dd>v1.0.0</dd></div><div><dt>Last Updated</dt><dd>27 May 2025, 10:24</dd></div><div><dt>Created At</dt><dd>10 Jan 2025, 09:15</dd></div><div><dt>Created By</dt><dd>Dr. Sari Wulandari</dd></div></dl></section>
            <section class="ini-card settings-quick-actions"><h2>Quick Actions</h2><div><button><i class="bi bi-trash3"></i>Clear Cache</button><button><i class="bi bi-speedometer2"></i>Maintenance Mode</button><button><i class="bi bi-database"></i>Backup Website</button><button><i class="bi bi-file-earmark-text"></i>View Logs</button></div></section>
        </aside>
    </div>
</div></div></main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
