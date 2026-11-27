<?php
/**
 * View: Home Page (Landing)
 * Variables available:
 * @var bool $isId
 * @var string $pageTitle
 * @var array $featuredArticles
 * @var array $upcomingEvents
 */
?>

<!-- Hero Section (Blue Theme with Glowing Brain Map) -->
<section class="hero-scientific">
  <div class="container hero-grid">
    <div class="hero-content">
      <span class="hero-badge"><?= e(__('tagline_badge')) ?></span>
      <h1 class="hero-title"><?= e(__('hero_title')) ?></h1>
      <p class="hero-desc"><?= e(__('hero_subtitle')) ?></p>
      <div class="hero-ctas">
        <a href="<?= BASE_URL ?>membership.php" class="btn btn-primary" style="background:#1565C0; border:1px solid rgba(255,255,255,0.3); font-weight:700;">
          <?= e(__('hero_cta_become')) ?> &rarr;
        </a>
        <a href="<?= BASE_URL ?>about.php" class="btn btn-outline-white">
          <?= e(__('hero_cta_explore')) ?>
        </a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia">
        <?= e(__('hero_indonesia_tagline')) ?>
      </div>
      <div class="brain-map-wrapper">
        <img src="<?= BASE_URL ?>assets/images/neuroscience-brain-hero.jpg" alt="3D Neural Connectome & Neuroscience Research - INI" class="brain-hero-img">
        <div class="brain-hero-overlay-tag">
          <span class="pulse-dot"></span>
          <span><?= $isId ? 'Riset Konektom Saraf & AI Neurosains' : '3D Neural Connectome & Cognitive Mapping' ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- INI in Numbers Bar -->
<section class="stats-strip">
  <div class="container stats-grid">
    <!-- Members -->
    <div class="stat-item">
      <div class="stat-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?= e(__('stat_members')) ?></div>
        <div class="stat-label"><?= e(__('stat_members_label')) ?></div>
      </div>
    </div>
    <!-- Provinces -->
    <div class="stat-item">
      <div class="stat-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?= e(__('stat_provinces')) ?></div>
        <div class="stat-label"><?= e(__('stat_provinces_label')) ?></div>
      </div>
    </div>
    <!-- Events -->
    <div class="stat-item">
      <div class="stat-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?= e(__('stat_events')) ?></div>
        <div class="stat-label"><?= e(__('stat_events_label')) ?></div>
      </div>
    </div>
    <!-- Publications -->
    <div class="stat-item">
      <div class="stat-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
      </div>
      <div class="stat-content">
        <div class="stat-number"><?= e(__('stat_pubs')) ?></div>
        <div class="stat-label"><?= e(__('stat_pubs_label')) ?></div>
      </div>
    </div>
    <!-- Right Highlight -->
    <div class="stat-highlight">
      <?= e(__('stat_community_tagline')) ?>
    </div>
  </div>
</section>

<!-- President's Welcome & Scientific Vision -->
<section class="section bg-white border-bottom">
  <div class="container">
    <div class="row align-items-center g-4 gx-lg-4 justify-content-center justify-content-lg-start">
      <div class="col-12 col-lg-auto text-center text-lg-start">
        <div class="position-relative d-inline-block">
          <div class="rounded-4 overflow-hidden shadow-lg border border-3 border-primary-subtle" style="width: 290px; height: 350px; background: #0F172A; margin: auto;">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg" alt="dr. Irawan Satriotomo, Ph.D., BCMAS" class="w-100 h-100 object-fit-cover">
          </div>
          <div class="position-absolute bottom-0 start-50 translate-middle-x mb-n2 bg-white px-3 py-1.5 rounded-pill shadow-sm border d-flex align-items-center gap-1.5" style="white-space: nowrap;">
            <i class="bi bi-patch-check-fill text-primary"></i>
            <span class="fw-bold text-navy small" style="font-size: 11.5px;">
              <?= $isId ? 'Ketua Umum INI &bull; Konsultan Stroke' : 'President of INI &bull; Stroke Specialist Consultant' ?>
            </span>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg ps-lg-3">
        <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill mb-2.5 border border-primary border-opacity-25 bg-primary-subtle text-primary" style="font-size: 11px;">
          <i class="bi bi-award-fill"></i>
          <span class="text-uppercase fw-bold" style="letter-spacing: 0.8px;">
            <?= $isId ? 'SAMBUTAN KETUA UMUM' : "PRESIDENT'S SCIENTIFIC WELCOME" ?>
          </span>
        </div>
        <h2 class="h3 fw-bold text-navy mb-3" style="letter-spacing: -0.3px; line-height: 1.35;">
          <?= $isId 
              ? '"Membawa Neurosains Indonesia ke Panggung Ilmiah Dunia Demi Kualitas Hidup Bangsa yang Lebih Baik."' 
              : '"Elevating Indonesian Neuroscience to the Global Scientific Stage for a Healthier Society."' ?>
        </h2>
        <p class="text-secondary small mb-3" style="font-size: 13.5px; line-height: 1.7;">
          <?= $isId 
              ? 'Selamat datang di portal resmi <strong>Indonesia Neuroscience Institute (INI)</strong>. Kami mendedikasikan platform ini sebagai rumah besar bersama bagi para dokter spesialis neurologi, bedah saraf, periset, dan klinisi di seluruh pelosok nusantara.' 
              : 'Welcome to the official portal of the <strong>Indonesia Neuroscience Institute (INI)</strong>. We dedicate this platform as a collaborative home for clinical neurologists, neurosurgeons, researchers, and healthcare professionals across the Indonesian archipelago.' ?>
        </p>
        <p class="text-secondary small mb-4" style="font-size: 13.5px; line-height: 1.7;">
          <?= $isId 
              ? 'Bersama aliansi global seperti <em>World Stroke Organization</em> dan universitas terkemuka dunia, INI berkomitmen mempercepat transfer teknologi kateterisasi serebral, terapi trombolisis hiperakut, riset genomik saraf, dan pendidikan kedokteran berkelanjutan (CME) yang terstandarisasi internasional.' 
              : 'Together with global alliances such as the <em>World Stroke Organization</em> and leading international universities, INI is committed to accelerating the transfer of endovascular catheterization, hyperacute thrombolysis therapies, neural genomic research, and globally standardized Continuing Medical Education (CME).' ?>
        </p>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-3 border-top">
          <div>
            <div style="font-family: 'Brush Script MT', cursive; font-size: 28px; color: #092A5E; line-height: 1;">dr. Irawan Satriotomo</div>
            <div class="fw-bold text-navy small mt-1">dr. Irawan Satriotomo, Ph.D., BCMAS</div>
            <div class="text-muted" style="font-size: 11.5px;">
              <?= $isId ? 'Ketua Umum, Indonesia Neuroscience Institute' : 'President & Chairman, Indonesia Neuroscience Institute' ?>
            </div>
          </div>
          <a href="<?= BASE_URL ?>leadership.php" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3.5 py-2" style="font-size: 12px;">
            <?= $isId ? 'Profil Dewan Pimpinan &rarr;' : 'Board of Directors Profile &rarr;' ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Focus Areas -->
<section class="section section-bg-light">
  <div class="container">
    <div class="section-header-flex">
      <div>
        <span class="section-pretitle"><?= e(__('focus_title')) ?></span>
        <h2 class="section-title"><?= e(__('focus_heading')) ?></h2>
        <p class="section-desc"><?= e(__('focus_desc')) ?></p>
      </div>
      <a href="<?= BASE_URL ?>science-education.php" class="btn btn-secondary btn-sm" style="font-weight:700;">
        <?= e(__('view_all_focus')) ?> &rarr;
      </a>
    </div>

    <div class="focus-grid">
      <!-- 1. Clinical Neuroscience -->
      <div class="focus-card">
        <div class="focus-icon">
          <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
        </div>
        <h3 class="focus-title"><?= $isId ? 'Neurosains Klinis' : 'Clinical Neuroscience' ?></h3>
        <p class="focus-desc"><?= $isId ? 'Diagnosis lebih presisi, terapi mutakhir, dan perawatan pasien komprehensif.' : 'Better diagnosis, treatment, and comprehensive patient care.' ?></p>
        <a href="<?= BASE_URL ?>science-education.php" class="focus-link"><?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?></a>
      </div>
      <!-- 2. Cognitive Neuroscience -->
      <div class="focus-card">
        <div class="focus-icon">
          <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
        </div>
        <h3 class="focus-title"><?= $isId ? 'Neurosains Kognitif' : 'Cognitive Neuroscience' ?></h3>
        <p class="focus-desc"><?= $isId ? 'Memahami fungsi pikiran manusia, memori, dan plastisitas perilaku.' : 'Understanding the human mind, memory, and neural behavior.' ?></p>
        <a href="<?= BASE_URL ?>science-education.php" class="focus-link"><?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?></a>
      </div>
      <!-- 3. Neuroimaging -->
      <div class="focus-card">
        <div class="focus-icon">
          <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
        <h3 class="focus-title"><?= $isId ? 'Pencitraan Saraf (Neuroimaging)' : 'Neuroimaging' ?></h3>
        <p class="focus-desc"><?= $isId ? 'Visualisasi struktur saraf dan traktus otak untuk wawasan lebih mendalam.' : 'Visualizing neural structure and pathways for deeper clinical insights.' ?></p>
        <a href="<?= BASE_URL ?>science-education.php" class="focus-link"><?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?></a>
      </div>
      <!-- 4. Neurotechnology -->
      <div class="focus-card">
        <div class="focus-icon">
          <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
        </div>
        <h3 class="focus-title"><?= $isId ? 'Neuroteknologi' : 'Neurotechnology' ?></h3>
        <p class="focus-desc"><?= $isId ? 'Inovasi perangkat saraf dan kecerdasan komputasi untuk dampak nyata.' : 'Innovating neuro-devices and computational tools for real-world impact.' ?></p>
        <a href="<?= BASE_URL ?>science-education.php" class="focus-link"><?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?></a>
      </div>
      <!-- 5. Brain Health -->
      <div class="focus-card">
        <div class="focus-icon">
          <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
        </div>
        <h3 class="focus-title"><?= $isId ? 'Kesehatan Otak' : 'Brain Health' ?></h3>
        <p class="focus-desc"><?= $isId ? 'Pencegahan, kebugaran mental, ketahanan kognitif, dan penuaan sehat.' : 'Prevention, wellness, mental resilience, and healthy cognitive aging.' ?></p>
        <a href="<?= BASE_URL ?>science-education.php" class="focus-link"><?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?></a>
      </div>
      <!-- 6. Neurorehabilitation -->
      <div class="focus-card">
        <div class="focus-icon">
          <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="5" r="3"/><path d="M12 22V8M5 12H19"/></svg>
        </div>
        <h3 class="focus-title"><?= $isId ? 'Neurorehabilitasi' : 'Neurorehabilitation' ?></h3>
        <p class="focus-desc"><?= $isId ? 'Pemulihan fungsi motorik, pelatihan ulang kognitif, memberdayakan hidup.' : 'Restoring motor function, cognitive retraining, and empowering lives.' ?></p>
        <a href="<?= BASE_URL ?>science-education.php" class="focus-link"><?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?></a>
      </div>
    </div>
  </div>
</section>

<!-- Public Health & Emergency Education: FAST Campaign & Find Neurologist -->
<section class="section bg-white border-top border-bottom">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <!-- Left: FAST Interactive Campaign -->
      <div class="col-12 col-lg-7">
        <div class="h-100 p-4 p-md-5 rounded-4 border bg-light d-flex flex-column justify-content-between">
          <div>
            <div class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill mb-2 bg-danger-subtle text-danger fw-bold" style="font-size: 11px;">
              <i class="bi bi-exclamation-triangle-fill"></i>
              <span><?= $isId ? 'KAMPANYE KESELAMATAN OTAK &bull; WORLD STROKE ALLIANCE' : 'BRAIN HEALTH SAFETY CAMPAIGN &bull; WORLD STROKE ALLIANCE' ?></span>
            </div>
            <h3 class="h4 fw-bold text-navy mb-2">
              <?= $isId ? 'Kenali Gejala Dini Stroke: SeGeRa Ke RS (FAST)' : 'Recognize Early Stroke Symptoms: Act FAST' ?>
            </h3>
            <p class="text-secondary small mb-4" style="line-height: 1.6;">
              <?= $isId 
                  ? 'Stroke adalah keadaan gawat darurat medis! Penanganan dalam <strong>Golden Period (4.5 jam pertama)</strong> di rumah sakit dapat mencegah kecacatan permanen dan menyelamatkan nyawa.' 
                  : 'Stroke is a critical medical emergency! Immediate hospital treatment within the <strong>Golden Period (first 4.5 hours)</strong> can prevent permanent disability and save lives.' ?>
            </p>
            <div class="row g-2 text-center mb-3">
              <div class="col-6 col-sm-3">
                <div class="p-3 bg-white rounded-3 border shadow-xs h-100">
                  <div class="text-danger fw-bold fs-4 mb-1"><?= $isId ? 'Se' : 'F' ?></div>
                  <div class="fw-bold text-navy small" style="font-size: 11.5px;"><?= $isId ? 'Senyum Mencong' : 'Face Drooping' ?></div>
                  <div class="text-muted" style="font-size: 10px;"><?= $isId ? 'Bibir tidak simetris' : 'Uneven or numb smile' ?></div>
                </div>
              </div>
              <div class="col-6 col-sm-3">
                <div class="p-3 bg-white rounded-3 border shadow-xs h-100">
                  <div class="text-danger fw-bold fs-4 mb-1"><?= $isId ? 'Ge' : 'A' ?></div>
                  <div class="fw-bold text-navy small" style="font-size: 11.5px;"><?= $isId ? 'Gerak Melemah' : 'Arm Weakness' ?></div>
                  <div class="text-muted" style="font-size: 10px;"><?= $isId ? 'Separuh tubuh lumpuh' : 'Limb weakness / numbness' ?></div>
                </div>
              </div>
              <div class="col-6 col-sm-3">
                <div class="p-3 bg-white rounded-3 border shadow-xs h-100">
                  <div class="text-danger fw-bold fs-4 mb-1"><?= $isId ? 'Ra' : 'S' ?></div>
                  <div class="fw-bold text-navy small" style="font-size: 11.5px;"><?= $isId ? 'Bicara Pelo' : 'Speech Slurred' ?></div>
                  <div class="text-muted" style="font-size: 10px;"><?= $isId ? 'Cadel / sulit bicara' : 'Difficulty speaking' ?></div>
                </div>
              </div>
              <div class="col-6 col-sm-3">
                <div class="p-3 bg-danger text-white rounded-3 shadow-xs h-100">
                  <div class="fw-bold fs-4 mb-1"><?= $isId ? 'Ke RS' : 'T' ?></div>
                  <div class="fw-bold small" style="font-size: 11.5px;"><?= $isId ? 'Segera ke RS!' : 'Time to Call ER!' ?></div>
                  <div class="text-white-75" style="font-size: 10px;"><?= $isId ? 'Golden Period 4.5 Jam' : 'Golden Period 4.5h' ?></div>
                </div>
              </div>
            </div>
          </div>
          <div class="d-flex align-items-center justify-content-between pt-3 border-top flex-wrap gap-2">
            <span class="text-muted small" style="font-size: 12px;">
              <?= $isId ? 'Edukasi resmi dari Komisi Pengendalian Stroke INI.' : 'Official guidance from the INI Stroke Control Commission.' ?>
            </span>
            <a href="<?= BASE_URL ?>about.php#fast" class="btn btn-outline-danger btn-sm fw-bold px-3 rounded-pill" style="font-size: 12px;">
              <?= $isId ? 'Pelajari Protokol FAST Lengkap &rarr;' : 'Learn Full FAST Protocol &rarr;' ?>
            </a>
          </div>
        </div>
      </div>

      <!-- Right: Find a Neurologist Quick Widget -->
      <div class="col-12 col-lg-5">
        <div class="h-100 p-4 p-md-5 rounded-4 shadow-sm text-white d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, #092A5E 0%, #0F356B 100%);">
          <div>
            <div class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill mb-2 bg-white bg-opacity-15 text-info fw-bold" style="font-size: 11px;">
              <i class="bi bi-geo-alt-fill"></i>
              <span><?= $isId ? 'LAYANAN MASYARAKAT' : 'PUBLIC HEALTH SERVICE' ?></span>
            </div>
            <h3 class="h4 fw-bold mb-2 text-white">
              <?= $isId ? 'Cari Dokter Spesialis Saraf di Kota Anda' : 'Find a Neurologist in Your City' ?>
            </h3>
            <p class="text-white-75 small mb-3" style="line-height: 1.6;">
              <?= $isId 
                  ? 'Temukan profil dokter spesialis neurologi terakreditasi dan pusat pelayanan saraf terdekat untuk konsultasi medis keluarga Anda.' 
                  : 'Discover accredited clinical neurologists and specialized neuroscience centers near you for expert medical consultation.' ?>
            </p>
            <form action="<?= BASE_URL ?>leadership.php" method="GET">
              <div class="mb-2.5">
                <label class="form-label text-white-50 small mb-1" style="font-size: 11px;">
                  <?= $isId ? 'PILIH PROVINSI / WILAYAH' : 'SELECT PROVINCE / REGION' ?>
                </label>
                <select name="region" class="form-select form-select-sm bg-white text-navy fw-semibold">
                  <option value=""><?= $isId ? 'Semua Wilayah Indonesia (38 Provinsi)' : 'All Indonesia Regions (38 Provinces)' ?></option>
                  <option value="dki"><?= $isId ? 'DKI Jakarta & Bodetabek' : 'DKI Jakarta & Greater Area' ?></option>
                  <option value="jabar"><?= $isId ? 'Jawa Barat (Bandung, Bogor, dsb.)' : 'West Java (Bandung, Bogor, etc.)' ?></option>
                  <option value="jateng"><?= $isId ? 'Jawa Tengah & D.I. Yogyakarta' : 'Central Java & D.I. Yogyakarta' ?></option>
                  <option value="jatim"><?= $isId ? 'Jawa Timur (Surabaya, Malang)' : 'East Java (Surabaya, Malang)' ?></option>
                  <option value="sumatera"><?= $isId ? 'Sumatera (Medan, Palembang, Padang)' : 'Sumatra (Medan, Palembang, Padang)' ?></option>
                  <option value="sulawesi"><?= $isId ? 'Sulawesi & Indonesia Timur' : 'Sulawesi & Eastern Indonesia' ?></option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label text-white-50 small mb-1" style="font-size: 11px;">
                  <?= $isId ? 'PEMINATAN KLINIS' : 'CLINICAL SUBSPECIALTY' ?>
                </label>
                <select name="subspecialty" class="form-select form-select-sm bg-white text-navy fw-semibold">
                  <option value=""><?= $isId ? 'Semua Peminatan Saraf' : 'All Neurological Subspecialties' ?></option>
                  <option value="stroke"><?= $isId ? 'Stroke & Neurovaskular' : 'Stroke & Neurovascular' ?></option>
                  <option value="epilepsy"><?= $isId ? 'Epilepsi & Kejang' : 'Epilepsy & Seizures' ?></option>
                  <option value="pediatric"><?= $isId ? 'Neurologi Anak' : 'Pediatric Neurology' ?></option>
                  <option value="headache"><?= $isId ? 'Nyeri Kepala & Vertigo' : 'Headache & Vertigo' ?></option>
                  <option value="movement"><?= $isId ? 'Parkinson & Gerak' : 'Parkinson & Movement Disorders' ?></option>
                </select>
              </div>
              <button type="submit" class="btn btn-warning w-100 fw-bold text-dark py-2 rounded-3 shadow-xs">
                <i class="bi bi-search me-1"></i> <?= $isId ? 'Cari Dokter Terverifikasi &rarr;' : 'Search Verified Neurologists &rarr;' ?>
              </button>
            </form>
          </div>
          <div class="text-white-50 small pt-3 border-top border-white border-opacity-15 mt-3" style="font-size: 11px;">
            <?= $isId ? 'Terhubung dengan jejaring rumah sakit rujukan dan perhimpunan spesialis resmi.' : 'Connected with academic referral hospitals and official specialty colleges.' ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Public Credential & Certificate Verification Section (Non-Member Open Feature) -->
<section class="section py-5" style="background: linear-gradient(135deg, #071F42 0%, #0B3A82 60%, #1565C0 100%); color: #FFFFFF; position: relative; overflow: hidden;">
  <div style="position: absolute; top: -50px; right: -50px; width: 450px; height: 450px; background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, transparent 70%); pointer-events: none;"></div>
  
  <div class="container position-relative" style="z-index: 2;">
    <div class="row align-items-center g-4 g-lg-5">
      <!-- Left Column: Context & Trust Badges -->
      <div class="col-12 col-lg-6">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3 bg-white bg-opacity-10 border border-white border-opacity-20 text-info fw-bold" style="font-size: 11px;">
          <i class="bi bi-patch-check-fill"></i>
          <span><?= $isId ? 'LAYANAN VALIDASI PUBLIK RESMI' : 'OFFICIAL PUBLIC VALIDATION REGISTRY' ?></span>
        </div>
        <h2 class="h3 fw-bold mb-3 text-white" style="letter-spacing: -0.3px; line-height: 1.3;">
          <?= $isId 
              ? 'Verifikasi Keaslian KTA & Sertifikat Ilmiah Publik' 
              : 'Public Credential & Certificate Authenticity Verification' ?>
        </h2>
        <p class="text-white-75 small mb-4" style="line-height: 1.7; font-size: 13.5px;">
          <?= $isId 
              ? 'Fitur terbuka bagi Rumah Sakit, Fasilitas Kesehatan, Institusi Akademik, dan Masyarakat untuk memeriksa validitas nomor registrasi dokter spesialis saraf serta keabsahan sertifikat workshop & simposium ber-SKP tanpa perlu mendaftar akun.' 
              : 'An open registry for hospitals, medical clinics, academic institutions, and the public to instantly verify the membership credentials of neurologists and authenticate accredited CME workshop certificates without requiring an account.' ?>
        </p>

        <!-- 3 Key Guarantees -->
        <div class="d-flex flex-column gap-2.5 mb-4">
          <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-success bg-opacity-20 text-success d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; min-width: 28px;">
              <i class="bi bi-shield-check"></i>
            </div>
            <span class="small text-white-90" style="font-size: 12.5px;">
              <?= $isId ? 'Tercatat langsung dalam pangkalan data nasional terverifikasi INI' : 'Directly indexed in the verified INI national membership database' ?>
            </span>
          </div>
          <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-info bg-opacity-20 text-info d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; min-width: 28px;">
              <i class="bi bi-award"></i>
            </div>
            <span class="small text-white-90" style="font-size: 12.5px;">
              <?= $isId ? 'Akreditasi Poin SKP Kemenkes RI & Ikatan Dokter Indonesia (IDI)' : 'Accredited CME & SKP Points recognized by Ministry of Health & IDI' ?>
            </span>
          </div>
          <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning bg-opacity-20 text-warning d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; min-width: 28px;">
              <i class="bi bi-qr-code"></i>
            </div>
            <span class="small text-white-90" style="font-size: 12.5px;">
              <?= $isId ? 'Proteksi QR Code unik terenkripsi anti-pemalsuan ijazah/sertifikat' : 'Encrypted anti-counterfeiting QR Code protection on digital credentials' ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Right Column: Interactive Search & Live Verification Card -->
      <div class="col-12 col-lg-6">
        <div class="p-4 p-md-4.5 rounded-4 shadow-lg bg-white text-navy" style="border: 1px solid rgba(255, 255, 255, 0.3);">
          <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2.5">
            <div class="d-flex align-items-center gap-2">
              <span class="p-1.5 rounded-3 bg-primary-subtle text-primary">
                <i class="bi bi-search fs-6"></i>
              </span>
              <span class="fw-bold small text-navy" style="font-size: 13px;">
                <?= $isId ? 'Pencarian Kredensial Langsung' : 'Instant Credential Lookup' ?>
              </span>
            </div>
            <span class="badge bg-success-subtle text-success fw-bold" style="font-size: 10px;">
              <i class="bi bi-dot"></i> LIVE DATABASE
            </span>
          </div>

          <!-- Verification Form -->
          <form action="<?= BASE_URL ?>verify.php" method="GET" id="homeVerifyForm">
            <label class="form-label small fw-bold text-secondary mb-1.5" style="font-size: 11.5px;">
              <?= $isId ? 'MASUKKAN NOMOR KTA ATAU KODE SERTIFIKAT' : 'ENTER MEMBER ID (KTA) OR CERTIFICATE CODE' ?>
            </label>
            <div class="input-group mb-2">
              <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-upc-scan"></i>
              </span>
              <input type="text" id="homeVerifyInput" name="cert" class="form-control fw-bold border-start-0 text-navy" placeholder="<?= $isId ? 'Contoh: INI-2024-0156 atau INI-CERT-2025-00412' : 'E.g., INI-2024-0156 or INI-CERT-2025-00412' ?>" required style="font-size: 13.5px;">
              <button type="submit" class="btn btn-primary fw-bold px-3.5" style="font-size: 13px;">
                <?= $isId ? 'Periksa' : 'Check' ?>
              </button>
            </div>
          </form>

          <!-- Quick Interactive Sample Chips -->
          <div class="mb-3">
            <span class="text-muted small me-1" style="font-size: 11px;"><?= $isId ? 'Klik uji coba sampel:' : 'Quick test samples:' ?></span>
            <div class="d-inline-flex gap-1.5 flex-wrap mt-1">
              <button type="button" class="btn btn-sm btn-light border py-0.5 px-2 rounded-2" style="font-size: 11px; font-family: monospace;" onclick="testHomeVerify('INI-2024-0156')">
                INI-2024-0156 <span class="badge bg-primary-subtle text-primary" style="font-size: 9px;">KTA</span>
              </button>
              <button type="button" class="btn btn-sm btn-light border py-0.5 px-2 rounded-2" style="font-size: 11px; font-family: monospace;" onclick="testHomeVerify('INI-CERT-2025-00412')">
                INI-CERT-2025-00412 <span class="badge bg-success-subtle text-success" style="font-size: 9px;">SKP</span>
              </button>
            </div>
          </div>

          <!-- Live Result Container (AJAX Preview) -->
          <div id="homeVerifyResult" style="display: none; border-radius: 10px; padding: 14px; margin-top: 10px; font-size: 12.5px;">
            <!-- Populated via JavaScript -->
          </div>

          <div class="d-flex align-items-center justify-content-between pt-2.5 border-top mt-2.5">
            <span class="text-muted" style="font-size: 11px;">
              <i class="bi bi-info-circle me-1"></i> <?= $isId ? 'Hasil verifikasi valid secara hukum & institusi.' : 'Officially authenticated verification output.' ?>
            </span>
            <a href="<?= BASE_URL ?>verify.php" class="fw-bold text-primary text-decoration-none" style="font-size: 11.5px;">
              <?= $isId ? 'Portal Lengkap &rarr;' : 'Full Portal &rarr;' ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function testHomeVerify(code) {
  const input = document.getElementById('homeVerifyInput');
  if (input) {
    input.value = code;
    fetchLiveVerify(code);
  }
}

document.getElementById('homeVerifyForm')?.addEventListener('submit', function(e) {
  const input = document.getElementById('homeVerifyInput');
  const code = input ? input.value.trim() : '';
  if (!code) return;
  e.preventDefault();
  fetchLiveVerify(code);
});

function fetchLiveVerify(code) {
  const resBox = document.getElementById('homeVerifyResult');
  if (!resBox) return;
  resBox.style.display = 'block';
  resBox.style.background = '#F8FAFC';
  resBox.style.border = '1px solid #CBD5E1';
  resBox.innerHTML = '<div class="text-center py-2 text-muted"><span class="spinner-border spinner-border-sm me-2"></span><?= $isId ? "Memeriksa ke pangkalan data resmi..." : "Verifying with national registry..." ?></div>';

  fetch('<?= BASE_URL ?>verify.php?cert=' + encodeURIComponent(code) + '&ajax=1')
    .then(r => r.json())
    .then(data => {
      if (data.isValid) {
        resBox.style.background = '#ECFDF5';
        resBox.style.border = '1.5px solid #10B981';
        let detailHtml = '';
        if (data.type === 'card') {
          detailHtml = `
            <div class="d-flex align-items-center gap-2 mb-1.5 text-success fw-bold">
              <i class="bi bi-check-circle-fill"></i> <span><?= $isId ? "KTA DOKTER AKTIF & RESMI" : "ACTIVE & VALID MEMBER CREDENTIAL" ?></span>
            </div>
            <div class="fw-bold text-navy" style="font-size:13.5px;">${data.data.full_name || '-'}</div>
            <div class="text-secondary small">${data.data.institution || '-'} &bull; <strong class="text-primary">${data.data.tier_name_en || 'Member'}</strong></div>
            <div class="mt-2 pt-2 border-top border-success-subtle d-flex justify-content-between align-items-center">
              <span class="text-muted small">No: <strong class="font-monospace">${data.data.member_number}</strong></span>
              <a href="<?= BASE_URL ?>verify.php?cert=${encodeURIComponent(code)}" class="btn btn-success btn-sm py-0.5 px-2 fw-bold" style="font-size:11px;"><?= $isId ? "Lihat Sertifikat Kredensial &rarr;" : "View Full Certificate &rarr;" ?></a>
            </div>
          `;
        } else {
          detailHtml = `
            <div class="d-flex align-items-center gap-2 mb-1.5 text-success fw-bold">
              <i class="bi bi-check-circle-fill"></i> <span><?= $isId ? "SERTIFIKAT RESMI TERVERIFIKASI" : "VALID & ACCREDITED CERTIFICATE" ?></span>
            </div>
            <div class="fw-bold text-navy" style="font-size:13.5px;">${data.data.recipient_name || data.data.user_name || '-'}</div>
            <div class="text-secondary small">${data.data.event_title_id || data.data.event_title_en || data.data.title_en || '-'}</div>
            <div class="mt-2 pt-2 border-top border-success-subtle d-flex justify-content-between align-items-center">
              <span class="badge bg-primary text-white">${data.data.cme_points || '6'} SKP CME</span>
              <a href="<?= BASE_URL ?>verify.php?cert=${encodeURIComponent(code)}" class="btn btn-success btn-sm py-0.5 px-2 fw-bold" style="font-size:11px;"><?= $isId ? "Lihat Sertifikat Kredensial &rarr;" : "View Full Certificate &rarr;" ?></a>
            </div>
          `;
        }
        resBox.innerHTML = detailHtml;
      } else {
        resBox.style.background = '#FEF2F2';
        resBox.style.border = '1.5px solid #EF4444';
        resBox.innerHTML = `
          <div class="text-danger fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i><?= $isId ? "Kredensial Tidak Ditemukan" : "Credential Not Found" ?></div>
          <div class="text-danger small"><?= $isId ? "Kode tidak tercatat dalam database resmi INI. Pastikan format benar." : "Code is not registered in the official INI database." ?></div>
        `;
      }
    })
    .catch(err => {
      window.location.href = '<?= BASE_URL ?>verify.php?cert=' + encodeURIComponent(code);
    });
}
</script>

<!-- Upcoming Events & Latest News Twin Columns -->
<section class="section">
  <div class="container twin-section-grid">
    <!-- Left Column: Upcoming Events -->
    <div>
      <div class="section-header-flex" style="margin-bottom:20px;">
        <div>
          <span class="section-pretitle"><?= e(__('upcoming_events')) ?></span>
          <h2 class="section-title" style="font-size:22px;">
            <?= $isId ? 'Bergabung Bersama Komunitas Ilmiah Kami' : 'Join Our Scientific Community' ?>
          </h2>
        </div>
        <a href="<?= BASE_URL ?>events.php" class="btn btn-secondary btn-sm" style="font-size:11px;"><?= e(__('view_all_events')) ?> &rarr;</a>
      </div>

      <?php
      $homeEvents = [];
      if ($pdo) {
          try {
              $stmtEvt = $pdo->query("SELECT * FROM events WHERE status = 'Upcoming' ORDER BY event_date ASC LIMIT 3");
              $homeEvents = $stmtEvt->fetchAll();
          } catch (\Exception $e) {}
      }
      if (empty($homeEvents)) {
          $homeEvents = [
              ['id' => 1, 'title_en' => 'INI Annual Scientific Meeting 2025', 'title_id' => 'Pertemuan Ilmiah Tahunan INI 2025', 'event_date' => '2025-03-12', 'location' => 'Jakarta, Indonesia | Hybrid Event', 'description_en' => 'Bridging science, clinical practice and community for a healthier brain.', 'description_id' => 'Menjembatani sains, praktik klinis, dan masyarakat demi kesehatan otak yang lebih baik.'],
              ['id' => 2, 'title_en' => 'Hands-on Neurotechnology Workshop', 'title_id' => 'Lokakarya Neuroteknologi Praktis', 'event_date' => '2025-04-24', 'location' => 'Bandung, Indonesia | Workshop', 'description_en' => 'Hands-on workshop on emerging neurotechnologies, BCI, and clinical applications.', 'description_id' => 'Lokakarya praktik langsung mengenai teknologi saraf terkini, BCI, dan aplikasi klinis.'],
              ['id' => 3, 'title_en' => 'Brain Health Public Forum', 'title_id' => 'Forum Publik Kesehatan Otak', 'event_date' => '2025-06-18', 'location' => 'Surabaya, Indonesia | Forum', 'description_en' => 'Building brain health awareness and early prevention for a stronger society.', 'description_id' => 'Membangun kesadaran kesehatan otak dan pencegahan dini demi masyarakat yang tangguh.']
          ];
      }
      foreach ($homeEvents as $evt):
          $eTime = strtotime($evt['event_date']);
          $eDay = date('d', $eTime);
          $eMonth = strtoupper(date('M', $eTime));
          $eYear = date('Y', $eTime);
          $eTitle = ($isId && !empty($evt['title_id'])) ? $evt['title_id'] : $evt['title_en'];
          $eDesc = ($isId && !empty($evt['description_id'])) ? $evt['description_id'] : ($evt['description_en'] ?? '');
      ?>
        <div class="event-item-card">
          <div class="date-badge">
            <span class="day"><?= $eDay ?></span>
            <span class="month"><?= $eMonth ?></span>
            <span class="year"><?= $eYear ?></span>
          </div>
          <div class="event-item-content">
            <h4 class="event-item-title"><a href="<?= BASE_URL ?>events.php"><?= e($eTitle) ?></a></h4>
            <div class="event-item-location">
              <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              <span><?= e($evt['location'] ?? 'Indonesia') ?></span>
            </div>
            <p class="event-item-desc"><?= e($eDesc) ?></p>
            <a href="<?= BASE_URL ?>events.php" style="font-size:12px; font-weight:700;">
              <?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Right Column: Latest News from Master Article -->
    <div>
      <div class="section-header-flex" style="margin-bottom:20px;">
        <div>
          <span class="section-pretitle"><?= e(__('latest_news')) ?></span>
          <h2 class="section-title" style="font-size:22px;">
            <?= $isId ? 'Warta & Riset Terbaru dari INI' : 'Updates & Research from INI' ?>
          </h2>
        </div>
        <a href="<?= BASE_URL ?>news-media.php" class="btn btn-secondary btn-sm" style="font-size:11px;"><?= e(__('view_all_news')) ?> &rarr;</a>
      </div>

      <?php 
      $homeArticles = \App\Models\Article::getLatest(3);
      if (empty($homeArticles)) {
          $homeArticles = [
              ['title_en' => 'INI Strengthens Regional Collaboration in 2025', 'title_id' => 'INI Memperkuat Kolaborasi Regional pada 2025', 'category' => 'RESEARCH', 'publish_date' => '2025-02-10', 'excerpt_en' => 'Expanding partnerships across Asia to advance neuroscience research and clinical trials.', 'excerpt_id' => 'Memperluas kemitraan riset klinis dan konsorsium neurosains di kawasan Asia.', 'image' => 'assets/images/article-1.svg'],
              ['title_en' => 'Indonesian Researchers Publish Groundbreaking Study on Brain Plasticity', 'title_id' => 'Peneliti Indonesia Publikasikan Studi Terobosan tentang Plastisitas Otak', 'category' => 'RESEARCH', 'publish_date' => '2025-01-28', 'excerpt_en' => 'New clinical evidence highlights enhanced neurorehabilitation pathways.', 'excerpt_id' => 'Bukti klinis baru menyoroti efektivitas terapi neurorehabilitasi intensif.', 'image' => 'assets/images/article-2.svg'],
              ['title_en' => 'INI Launches Brain Health Awareness Campaign', 'title_id' => 'INI Meluncurkan Kampanye Kesadaran Kesehatan Otak', 'category' => 'COMMUNITY', 'publish_date' => '2025-01-15', 'excerpt_en' => 'United for healthier brains and early cognitive screening across Indonesia.', 'excerpt_id' => 'Bersama untuk kesehatan otak dan skrining kognitif dini di seluruh Indonesia.', 'image' => 'assets/images/article-3.svg']
          ];
      }
      foreach ($homeArticles as $art): 
          $artTitle = ($isId && !empty($art['title_id'])) ? $art['title_id'] : $art['title_en'];
          $artExcerpt = ($isId && !empty($art['excerpt_id'])) ? $art['excerpt_id'] : ($art['excerpt_en'] ?? '');
      ?>
        <div class="news-item-card">
          <div class="news-thumb" style="background:#0F356B;">
            <img src="<?= BASE_URL . e($art['image'] ?: 'assets/images/article-1.svg') ?>" style="width:100%; height:100%; object-fit:cover;" alt="News Thumbnail">
          </div>
          <div class="news-item-content">
            <div>
              <span class="badge badge-research"><?= e($art['category']) ?></span>
              <span class="news-date"><?= date('M d, Y', strtotime($art['publish_date'])) ?></span>
            </div>
            <h4 class="news-item-title">
              <a href="<?= BASE_URL ?>news-media.php"><?= e($artTitle) ?></a>
            </h4>
            <p style="font-size:12px; color:#64748B; margin-bottom:4px;"><?= e($artExcerpt) ?></p>
            <a href="<?= BASE_URL ?>news-media.php" style="font-size:12px; font-weight:700; color:var(--blue);">
              <?= e(__('read_more')) ?> &rarr;
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Programs -->
<section class="section section-bg-light">
  <div class="container">
    <div class="section-header-flex">
      <div>
        <span class="section-pretitle"><?= $isId ? 'PROGRAM UNGGULAN' : 'FEATURED PROGRAMS' ?></span>
        <h2 class="section-title">
          <?= $isId ? 'Memberdayakan Insan. Membangun Masa Depan Cerah.' : 'Empowering People. Building a Brighter Future.' ?>
        </h2>
        <p class="section-desc">
          <?= $isId 
              ? 'Jelajahi program unggulan INI yang dirancang untuk memajukan riset, edukasi, dan dampak masyarakat.' 
              : 'Explore INI key programs designed to advance research, education, and community impact.' ?>
        </p>
      </div>
      <a href="<?= BASE_URL ?>programs.php" class="btn btn-secondary btn-sm" style="font-weight:700;">
        <?= $isId ? 'Lihat Semua Program &rarr;' : 'View All Programs &rarr;' ?>
      </a>
    </div>

    <div class="programs-grid">
      <?php
      $homePrograms = [];
      if ($pdo) {
          try {
              $stmtProg = $pdo->query("SELECT * FROM programs WHERE is_flagship = 1 ORDER BY id ASC LIMIT 4");
              $homePrograms = $stmtProg->fetchAll();
              if (empty($homePrograms)) {
                  $stmtProg2 = $pdo->query("SELECT * FROM programs ORDER BY id ASC LIMIT 4");
                  $homePrograms = $stmtProg2->fetchAll();
              }
          } catch (\Exception $e) {}
      }
      if (empty($homePrograms)) {
          $homePrograms = [
              ['id' => 1, 'title_en' => 'INI Clinical Fellowship Program', 'title_id' => 'Program Fellowship Klinis INI', 'subtitle_en' => 'Nurturing the next generation of neuroscience clinicians and interventional researchers.', 'subtitle_id' => 'Membina generasi masa depan klinisi neurosains dan peneliti intervensi saraf.'],
              ['id' => 2, 'title_en' => 'Neuroscience Education Initiative', 'title_id' => 'Inisiatif Edukasi Neurosains', 'subtitle_en' => 'Accessible, accredited CME learning for healthcare professionals and residents.', 'subtitle_id' => 'Pembelajaran CME ber-SKP yang mudah diakses bagi dokter spesialis dan residen.'],
              ['id' => 3, 'title_en' => 'National Research Grant Program', 'title_id' => 'Program Hibah Riset Nasional', 'subtitle_en' => 'Supporting innovative, high-impact neuroscience projects across Indonesia.', 'subtitle_id' => 'Mendukung proyek riset neurosains inovatif dan berdampak tinggi di Indonesia.'],
              ['id' => 4, 'title_en' => 'Community Brain Health Program', 'title_id' => 'Program Kesehatan Otak Komunitas', 'subtitle_en' => 'Bringing brain health awareness, early screening, and guidance to communities.', 'subtitle_id' => 'Membawa edukasi kesehatan otak, skrining dini, dan panduan hidup sehat ke masyarakat.']
          ];
      }
      foreach ($homePrograms as $prog):
          $pTitle = ($isId && !empty($prog['title_id'])) ? $prog['title_id'] : $prog['title_en'];
          $pDesc = ($isId && !empty($prog['subtitle_id'])) ? $prog['subtitle_id'] : ($prog['subtitle_en'] ?? ($prog['description_en'] ?? ''));
      ?>
        <div class="program-card">
          <div class="program-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
          </div>
          <h3 class="program-title"><?= e($pTitle) ?></h3>
          <p class="program-desc"><?= e($pDesc) ?></p>
          <a href="<?= BASE_URL ?>programs.php?preview_id=<?= (int)$prog['id'] ?>" class="focus-link">
            <?= $isId ? 'Pelajari selengkapnya &rarr;' : 'Learn more &rarr;' ?>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Clinical Guidelines & PPK Spotlight -->
<section class="section bg-white border-bottom">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
      <div>
        <span class="section-pretitle"><?= $isId ? 'PEDOMAN PRAKTIK KLINIS (PPK)' : 'CLINICAL GUIDELINES & PPK' ?></span>
        <h2 class="section-title mb-1">
          <?= $isId ? 'Pedoman Praktik Klinis Neurosains Resmi' : 'Official Neuroscience Clinical Practice Guidelines' ?>
        </h2>
        <p class="section-desc mb-0">
          <?= $isId 
              ? 'Rujukan panduan tata laksana standar nasional bagi dokter spesialis dan fasilitas kesehatan.' 
              : 'National diagnostic and treatment consensus guidelines for specialists and healthcare facilities.' ?>
        </p>
      </div>
      <a href="<?= BASE_URL ?>science-education.php#cme" class="btn btn-secondary btn-sm" style="font-weight:700;">
        <?= $isId ? 'Semua Dokumen PPK &rarr;' : 'All PPK Guidelines &rarr;' ?>
      </a>
    </div>

    <div class="row g-3">
      <?php
      $featuredPPK = [];
      if ($pdo) {
          try {
              $stmtPpk = $pdo->query("SELECT * FROM clinical_guidelines WHERE is_featured = 1 ORDER BY id ASC LIMIT 3");
              $featuredPPK = $stmtPpk->fetchAll();
              if (empty($featuredPPK)) {
                  $stmtPpk = $pdo->query("SELECT * FROM clinical_guidelines ORDER BY id ASC LIMIT 3");
                  $featuredPPK = $stmtPpk->fetchAll();
              }
          } catch (\Exception $e) {}
      }
      if (empty($featuredPPK)) {
          $featuredPPK = [
              [
                  'version' => 'EDISI REVISI 2025',
                  'file_size' => '3.2 MB',
                  'title' => 'PPK Tata Laksana Stroke Iskemik Hiperakut & Trombektomi Mekanik',
                  'title_en' => 'Clinical Practice Guidelines for Hyperacute Ischemic Stroke & Thrombectomy',
                  'summary' => 'Pedoman konsensus komprehensif indikasi rtPA intravena, mechanical thrombectomy window 6–24 jam, dan protokol ICU.',
                  'committee' => 'Komite Stroke INI'
              ],
              [
                  'version' => 'KONSENSUS NASIONAL',
                  'file_size' => '2.8 MB',
                  'title' => 'Tata Laksana Status Epileptikus Refrakter & Video-EEG Telemetry',
                  'title_en' => 'Management of Refractory Status Epilepticus & Video-EEG Telemetry',
                  'summary' => 'Algoritma terapi lini pertama hingga ketiga, pemantauan EEG kontinu di ruang intensif, dan evaluasi bedah epilepsi.',
                  'committee' => 'Pokdi Epilepsi INI'
              ],
              [
                  'version' => 'PANDUAN TERBARU',
                  'file_size' => '2.4 MB',
                  'title' => 'Pedoman Neurotrauma & Monitoring Tekanan Intrakranial (ICP)',
                  'title_en' => 'Neurotrauma Protocol & Intracranial Pressure (ICP) Monitoring',
                  'summary' => 'Protokol penatalaksanaan cedera otak traumatik derajat sedang-berat di ruang gawat darurat dan unit rawat intensif saraf.',
                  'committee' => 'Pokdi Neurotrauma'
              ]
          ];
      }
      foreach ($featuredPPK as $ppk):
          $pTitle = ($isId && !empty($ppk['title'])) ? $ppk['title'] : ($ppk['title_en'] ?? $ppk['title']);
          $pSummary = $ppk['summary'] ?? '';
          $pComm = $ppk['committee'] ?? 'Komite Ilmiah INI';
          $pVer = $ppk['version'] ?? 'EDISI RESMI';
          $pSize = $ppk['file_size'] ?? 'PDF';
      ?>
      <div class="col-12 col-md-4">
        <div class="card h-100 border rounded-4 shadow-xs p-4 bg-white hover-card d-flex flex-column justify-content-between">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold" style="font-size: 10.5px;">
                <?= e(strtoupper($pVer)) ?>
              </span>
              <span class="text-muted small" style="font-size: 11px;"><i class="bi bi-file-earmark-pdf text-danger me-1"></i>PDF (<?= e($pSize) ?>)</span>
            </div>
            <h3 class="h6 fw-bold text-navy mb-2" style="line-height: 1.4;">
              <?= e($pTitle) ?>
            </h3>
            <p class="text-muted small mb-3" style="font-size: 12px; line-height: 1.5;">
              <?= e($pSummary) ?>
            </p>
          </div>
          <div class="pt-3 border-top d-flex align-items-center justify-content-between">
            <span class="text-secondary small fw-semibold" style="font-size: 11px;">
              <?= e($pComm) ?>
            </span>
            <a href="<?= BASE_URL ?>science-education.php#cme" class="btn btn-outline-primary btn-sm py-1 px-2.5 fw-bold" style="font-size: 11.5px;">
              <?= $isId ? 'Unduh PPK &rarr;' : 'Download PDF &rarr;' ?>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Why Join INI / Membership Privileges Section -->
<section class="section" style="background: linear-gradient(180deg, #F8FAFC 0%, #EFF6FF 100%);">
  <div class="container">
    <div class="text-center max-w-700 mx-auto mb-5">
      <span class="section-pretitle"><?= $isId ? 'HAK ISTIMEWA ANGGOTA' : 'MEMBERSHIP PRIVILEGES' ?></span>
      <h2 class="section-title">
        <?= $isId ? 'Mengapa Bergabung Bersama Indonesia Neuroscience Institute?' : 'Why Join the Indonesia Neuroscience Institute?' ?>
      </h2>
      <p class="section-desc">
        <?= $isId 
            ? 'Akselerasi kompetensi klinis, perluasan jejaring rujukan nasional, dan rekognisi ilmiah internasional untuk setiap tahap karir Anda.' 
            : 'Accelerate your clinical skills, expand your national referral network, and achieve global scientific recognition at every stage of your career.' ?>
      </p>
    </div>

    <!-- 4 Key Value Pillars Grid -->
    <div class="row g-4 mb-5">
      <!-- Pillar 1 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white hover-card text-center">
          <div class="rounded-circle p-3 bg-primary-subtle text-primary mx-auto mb-3 fs-3" style="width: 64px; height: 64px; display:flex; align-items:center; justify-content:center;">
            <i class="bi bi-award-fill"></i>
          </div>
          <h3 class="h6 fw-bold text-navy mb-2">
            <?= $isId ? 'Akreditasi SKP Kemenkes & IDI' : 'Accredited CME & SKP Points' ?>
          </h3>
          <p class="text-muted small mb-0" style="font-size: 12.5px; line-height: 1.5;">
            <?= $isId 
                ? 'Kemudahan pengumpulan kredit P2KB (Continuous Medical Education) melalui simposium, webinar, dan hands-on workshop resmi.' 
                : 'Seamless Continuing Medical Education credit accrual through accredited symposiums, webinars, and hands-on workshops.' ?>
          </p>
        </div>
      </div>
      <!-- Pillar 2 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white hover-card text-center">
          <div class="rounded-circle p-3 bg-success-subtle text-success mx-auto mb-3 fs-3" style="width: 64px; height: 64px; display:flex; align-items:center; justify-content:center;">
            <i class="bi bi-shield-check"></i>
          </div>
          <h3 class="h6 fw-bold text-navy mb-2">
            <?= $isId ? 'E-KTA Kredensial Ilmiah' : 'Digital Scientific Credential' ?>
          </h3>
          <p class="text-muted small mb-0" style="font-size: 12.5px; line-height: 1.5;">
            <?= $isId 
                ? 'Kartu Tanda Anggota digital berstandar CR80 dengan QR Code scannable yang terverifikasi langsung ke pangkalan data nasional.' 
                : 'CR80 standard digital membership card featuring an instant scannable verification QR Code.' ?>
          </p>
        </div>
      </div>
      <!-- Pillar 3 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white hover-card text-center">
          <div class="rounded-circle p-3 bg-warning-subtle text-warning-emphasis mx-auto mb-3 fs-3" style="width: 64px; height: 64px; display:flex; align-items:center; justify-content:center;">
            <i class="bi bi-mortarboard-fill"></i>
          </div>
          <h3 class="h6 fw-bold text-navy mb-2">
            <?= $isId ? 'Hibah Riset & Fellowship Global' : 'Research Grants & Fellowships' ?>
          </h3>
          <p class="text-muted small mb-0" style="font-size: 12.5px; line-height: 1.5;">
            <?= $isId 
                ? 'Akses prioritas beasiswa sub-spesialisasi klinis dan pertukaran riset di NNI Singapore, Melbourne Brain Centre, dan Charité Berlin.' 
                : 'Priority access to clinical subspecialty fellowships and research attachments at NNI Singapore, Melbourne Brain Centre, and Charité Berlin.' ?>
          </p>
        </div>
      </div>
      <!-- Pillar 4 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white hover-card text-center">
          <div class="rounded-circle p-3 bg-info-subtle text-info mx-auto mb-3 fs-3" style="width: 64px; height: 64px; display:flex; align-items:center; justify-content:center;">
            <i class="bi bi-people-fill"></i>
          </div>
          <h3 class="h6 fw-bold text-navy mb-2">
            <?= $isId ? 'Direktori & Konsultasi Peer' : 'National Peer Directory' ?>
          </h3>
          <p class="text-muted small mb-0" style="font-size: 12.5px; line-height: 1.5;">
            <?= $isId 
                ? 'Jaringan korespondensi ilmiah langsung antar lebih dari 1.200 dokter spesialis saraf dan periset di seluruh 38 provinsi Indonesia.' 
                : 'Direct peer correspondence network connecting over 1,200 clinical specialists and neuroscientists across all 38 Indonesian provinces.' ?>
          </p>
        </div>
      </div>
    </div>

    <!-- Membership Tiers Preview Banner -->
    <div class="p-4 p-lg-5 rounded-4 shadow-sm text-white" style="background: linear-gradient(135deg, #092A5E 0%, #153E75 60%, #0284C7 100%);">
      <div class="row align-items-center g-4">
        <div class="col-12 col-lg-8">
          <span class="badge bg-warning text-dark fw-bold px-3 py-1.5 rounded-pill mb-2" style="font-size: 11px;">
            <?= $isId ? 'REGISTRASI ANGGOTA RESMI DIBUKA' : 'OFFICIAL REGISTRATION OPEN' ?>
          </span>
          <h3 class="h4 fw-bold mb-2 text-white">
            <?= $isId ? 'Bergabunglah Bersama Komunitas Neurosains Terbesar di Indonesia' : 'Join the Largest Neuroscience Community in Indonesia' ?>
          </h3>
          <p class="text-white-75 mb-0 small" style="max-width: 650px; line-height: 1.6;">
            <?= $isId 
                ? 'Tersedia kategori untuk Dokter Spesialis Saraf / Konsultan (Professional Member), Peserta PPDS / Residen (Trainee Member), hingga Peneliti & Mahasiswa Kedokteran.' 
                : 'Categories available for Neurologists & Consultants (Professional Member), Residents & Trainees (Trainee Member), and Medical Students & Researchers.' ?>
          </p>
        </div>
        <div class="col-12 col-lg-4 text-lg-end">
          <a href="<?= BASE_URL ?>membership.php" class="btn btn-light fw-bold text-navy px-4 py-2.5 rounded-pill shadow-sm" style="font-size: 13.5px;">
            <?= $isId ? 'Daftar Keanggotaan Sekarang &rarr;' : 'Apply for Membership Now &rarr;' ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Weekly Neuroscience Newsletter Subscription -->
<section class="py-4 bg-navy text-white">
  <div class="container">
    <div class="row align-items-center g-3">
      <div class="col-12 col-lg-7">
        <div class="d-flex align-items-center gap-3">
          <div class="p-2.5 rounded-circle bg-white bg-opacity-10 text-info fs-4 d-none d-sm-flex align-items-center justify-content-center" style="width: 48px; height: 48px; min-width: 48px;">
            <i class="bi bi-envelope-paper-fill"></i>
          </div>
          <div>
            <h4 class="h6 fw-bold mb-1 text-white">
              <?= $isId ? 'Berlangganan Buletin Mingguan Neurosains INI' : 'Subscribe to INI Weekly Neuroscience Digest' ?>
            </h4>
            <p class="text-white-75 mb-0 small" style="font-size: 12px;">
              <?= $isId 
                  ? 'Dapatkan rangkuman riset ilmiah terkini, jadwal webinar ber-SKP, dan pengumuman fellowship langsung ke email Anda.' 
                  : 'Receive cutting-edge scientific research summaries, accredited CME webinar schedules, and fellowship announcements directly to your inbox.' ?>
            </p>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-5">
        <form class="newsletter-form d-flex gap-2" onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan!');">
          <input type="email" class="form-control form-control-sm bg-white text-navy px-3" placeholder="<?= $isId ? 'Masukkan alamat email Anda...' : 'Enter your email address...' ?>" required>
          <button type="submit" class="btn btn-warning btn-sm fw-bold px-3 text-dark text-nowrap">
            <?= $isId ? 'Berlangganan &rarr;' : 'Subscribe &rarr;' ?>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Institutional Partners Strip & Interactive Auto-Moving Carousel -->
<?php
$partnersList = [
    [
        'name' => 'Universitas Indonesia (FKUI)',
        'logo' => 'assets/images/partners/ui.svg',
        'category' => $isId ? 'Akademik & RS Pendidikan' : 'Academic & Teaching Hospital',
        'url' => 'https://fk.ui.ac.id'
    ],
    [
        'name' => 'Kementerian Kesehatan Republik Indonesia',
        'logo' => 'assets/images/partners/kemenkes.svg',
        'category' => $isId ? 'Regulator & SATUSEHAT' : 'Ministry of Health & SATUSEHAT',
        'url' => 'https://kemkes.go.id'
    ],
    [
        'name' => 'PERDOSNI (Perhimpunan Spesialis Saraf)',
        'logo' => 'assets/images/partners/perdosni.svg',
        'category' => $isId ? 'Organisasi Profesi Spesialis' : 'Indonesian Neurological Association',
        'url' => 'https://perdosni.id'
    ],
    [
        'name' => 'World Health Organization (WHO)',
        'logo' => 'assets/images/partners/who.svg',
        'category' => $isId ? 'Badan Kesehatan Dunia PBB' : 'United Nations Health Agency',
        'url' => 'https://who.int'
    ],
    [
        'name' => 'World Stroke Organization (WSO)',
        'logo' => 'assets/images/partners/wso.svg',
        'category' => $isId ? 'Global Stroke Alliance' : 'Global Stroke Alliance',
        'url' => 'https://world-stroke.org'
    ],
    [
        'name' => 'The University of Melbourne',
        'logo' => 'assets/images/partners/unimelb.svg',
        'category' => 'Melbourne Brain Centre',
        'url' => 'https://unimelb.edu.au'
    ],
    [
        'name' => 'National University of Singapore (NUS)',
        'logo' => 'assets/images/partners/nus.svg',
        'category' => 'Yong Loo Lin Medicine',
        'url' => 'https://nus.edu.sg'
    ],
    [
        'name' => 'Badan Riset & Inovasi Nasional (BRIN)',
        'logo' => 'assets/images/partners/brin.svg',
        'category' => $isId ? 'Konsorsium Riset Nasional' : 'National Research & Innovation Agency',
        'url' => 'https://brin.go.id'
    ],
    [
        'name' => 'National Neuroscience Institute (NNI Singapore)',
        'logo' => 'assets/images/partners/nni.svg',
        'category' => $isId ? 'Pusat Neurosains Regional' : 'Regional Neuroscience Center',
        'url' => 'https://nni.com.sg'
    ],
    [
        'name' => 'RSUPN Dr. Cipto Mangunkusumo (RSCM)',
        'logo' => 'assets/images/partners/rscm.svg',
        'category' => $isId ? 'Rumah Sakit Pendidikan Utama' : 'National Referral Teaching Hospital',
        'url' => 'https://rscm.co.id'
    ],
    [
        'name' => 'RS Pusat Otak Nasional (RSPON) Mahar Mardjono',
        'logo' => 'assets/images/partners/rspon.svg',
        'category' => $isId ? 'Pusat Rujukan Nasional Saraf' : 'National Brain Center Hospital',
        'url' => 'https://rspon.co.id'
    ],
    [
        'name' => 'Charité – Universitätsmedizin Berlin',
        'logo' => 'assets/images/partners/charite.svg',
        'category' => $isId ? 'Pusat Medis Universitas Jerman' : 'German University Medical Center',
        'url' => 'https://charite.de'
    ],
    [
        'name' => 'Wellcome Trust',
        'logo' => 'assets/images/partners/wellcome.svg',
        'category' => 'Global Research Trust',
        'url' => 'https://wellcome.org'
    ]
];
?>
<section class="partners-section">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
      <div>
        <span class="section-pretitle"><?= $isId ? 'MITRA & ALIANSI GLOBAL KAMI' : 'OUR PARTNERS & GLOBAL ALLIANCES' ?></span>
        <h3 class="h4 fw-bold text-navy mb-1" style="letter-spacing: -0.3px;">
          <?= $isId ? 'Bekerja Sama Demi Kesehatan Otak & Masa Depan Lebih Cerah' : 'In Collaboration for a Healthier Brain & A Brighter Tomorrow' ?>
        </h3>
        <p class="text-muted small mb-0">
          <?= $isId 
              ? 'Kemitraan strategis dengan kementerian, universitas kedokteran unggulan, dan pusat neurosains terkemuka dunia.' 
              : 'Strategic partnerships with ministries, premier academic medical schools, and leading neuroscience institutions worldwide.' ?>
        </p>
      </div>

      <!-- Arrow Navigation Controls -->
      <div class="d-flex align-items-center gap-2 flex-shrink-0">
        <button class="partner-carousel-arrow" id="partnerPrevBtn" type="button" title="<?= $isId ? 'Geser ke Kiri' : 'Slide Left' ?>" aria-label="<?= $isId ? 'Geser ke Kiri' : 'Slide Left' ?>">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>
        <button class="partner-carousel-arrow" id="partnerNextBtn" type="button" title="<?= $isId ? 'Geser ke Kanan' : 'Slide Right' ?>" aria-label="<?= $isId ? 'Geser ke Kanan' : 'Slide Right' ?>">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
        <a href="<?= BASE_URL ?>leadership.php#governance" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3 ms-1" style="font-size:12px;">
          <?= $isId ? 'Lihat Semua Mitra &rarr;' : 'View All Partners &rarr;' ?>
        </a>
      </div>
    </div>
    
    <!-- Auto-Moving Carousel Wrapper -->
    <div class="partners-carousel-wrapper" id="partnerCarouselWrapper">
      <div class="partners-track" id="partnerTrack">
        <?php 
        // Duplicate list twice for continuous seamless infinite loop
        for ($loop = 0; $loop < 2; $loop++):
          foreach ($partnersList as $idx => $p): 
        ?>
          <a href="<?= e($p['url']) ?>" target="_blank" rel="noopener noreferrer" class="partner-card-item" title="<?= e($p['name']) ?> (<?= e($p['category']) ?>)">
            <img src="<?= BASE_URL ?><?= e($p['logo']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
          </a>
        <?php 
          endforeach;
        endfor; 
        ?>
      </div>
    </div>
  </div>
</section>

<!-- Auto-Scroll & Arrow Navigation Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const wrapper = document.getElementById('partnerCarouselWrapper');
  const track = document.getElementById('partnerTrack');
  const prevBtn = document.getElementById('partnerPrevBtn');
  const nextBtn = document.getElementById('partnerNextBtn');

  if (!wrapper || !track) return;

  let isPaused = false;
  let resumeTimer = null;
  let scrollSpeed = 0.8;
  let isDown = false;
  let startX = 0;
  let scrollLeftStart = 0;

  function autoScrollLoop() {
    if (!isPaused && !isDown) {
      wrapper.scrollLeft += scrollSpeed;
      if (wrapper.scrollLeft >= track.scrollWidth / 2) {
        wrapper.scrollLeft = 0;
      }
    }
    requestAnimationFrame(autoScrollLoop);
  }
  requestAnimationFrame(autoScrollLoop);

  wrapper.addEventListener('mouseenter', () => { isPaused = true; });
  wrapper.addEventListener('mouseleave', () => { isPaused = false; });
  wrapper.addEventListener('touchstart', () => { isPaused = true; }, { passive: true });
  wrapper.addEventListener('touchend', () => { isPaused = false; });

  function pauseTemporarily(duration = 3500) {
    isPaused = true;
    if (resumeTimer) clearTimeout(resumeTimer);
    resumeTimer = setTimeout(() => {
      isPaused = false;
    }, duration);
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', (e) => {
      e.preventDefault();
      pauseTemporarily();
      wrapper.scrollBy({ left: -320, behavior: 'smooth' });
      setTimeout(() => {
        if (wrapper.scrollLeft <= 0) {
          wrapper.scrollLeft = (track.scrollWidth / 2) - 320;
        }
      }, 400);
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', (e) => {
      e.preventDefault();
      pauseTemporarily();
      wrapper.scrollBy({ left: 320, behavior: 'smooth' });
      setTimeout(() => {
        if (wrapper.scrollLeft >= track.scrollWidth / 2) {
          wrapper.scrollLeft = 0;
        }
      }, 400);
    });
  }

  wrapper.addEventListener('mousedown', (e) => {
    isDown = true;
    isPaused = true;
    wrapper.classList.add('active');
    startX = e.pageX - wrapper.offsetLeft;
    scrollLeftStart = wrapper.scrollLeft;
  });

  window.addEventListener('mouseup', () => {
    if (isDown) {
      isDown = false;
      wrapper.classList.remove('active');
      pauseTemporarily(2000);
    }
  });

  wrapper.addEventListener('mousemove', (e) => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - wrapper.offsetLeft;
    const walk = (x - startX) * 1.5;
    wrapper.scrollLeft = scrollLeftStart - walk;
  });
});
</script>

