<?php
/**
 * View: Home Page (Dribbble #26261396 Editorial System Adapted to INI Identity)
 * Light Editorial (#FFFFFF / #F4F7FB) + Deep Medical Navy (#061E42 / #1565C0)
 * Variables available:
 * @var bool $isId
 * @var string $pageTitle
 * @var array $featuredArticles
 * @var array $upcomingEvents
 */

global $pdo;

// Curated non-AI photography guard (excludes legacy holographic banners & neural wireframes)
$sanitizeHomeImg = static function (?string $candidate, string $fallback): string {
    $raw = trim((string)$candidate);
    if ($raw === '' || str_ends_with(strtolower($raw), '.svg')) {
        return $fallback;
    }
    $lower = strtolower($raw);
    if (
        str_contains($lower, 'neuroscience-brain-hero') ||
        str_contains($lower, 'neural-network-bg') ||
        str_contains($lower, 'neuroscience-banner') ||
        str_contains($lower, 'bali_neuroscience_hero') ||
        str_contains($lower, 'about_hero_banner') ||
        str_contains($lower, 'science_hero_banner') ||
        str_contains($lower, 'events_hero_banner') ||
        str_contains($lower, 'contact_hero_banner') ||
        str_contains($lower, 'leadership_hero_banner') ||
        str_contains($lower, 'membership_hero_banner') ||
        str_contains($lower, 'programs_hero_banner') ||
        basename($lower) === 'hero_banner.png'
    ) {
        return $fallback;
    }
    return ltrim($raw, '/');
};

$showHero     = (\App\Models\Setting::get('sec_hero_visible', '1') !== '0');
$showStats    = (\App\Models\Setting::get('sec_stats_visible', '1') !== '0');
$showPrograms = (\App\Models\Setting::get('sec_programs_visible', '1') !== '0');
$showFocus    = (\App\Models\Setting::get('sec_focus_visible', '1') !== '0');
$showNews     = (\App\Models\Setting::get('sec_news_visible', '1') !== '0');
$showEvents   = (\App\Models\Setting::get('sec_events_visible', '1') !== '0');
$showPartners = (\App\Models\Setting::get('sec_partners_visible', '1') !== '0');
$showCta      = (\App\Models\Setting::get('sec_cta_visible', '1') !== '0');
?>
<div class="home-arch">

<?php if ($showHero): ?>
  <?php
    $defaultHeroId = 'Memajukan Neurosains.<br>Menghubungkan Pikiran.<br>Menjaga Kesehatan Otak.';
    $defaultHeroEn = 'Advancing Neuroscience.<br>Connecting Minds.<br>Protecting Brain Health.';
    $heroTitleRaw = $isId
      ? \App\Models\Setting::get('hero_title_id', $defaultHeroId)
      : \App\Models\Setting::get('hero_title_en', $defaultHeroEn);
    $heroTitleClean = strip_tags($heroTitleRaw, '<br>');

    $heroSubtitle = $isId
      ? \App\Models\Setting::get('hero_subtitle_id', 'Indonesia Neuroscience Institute (INI) menghubungkan dokter saraf, peneliti, pendidik, dan rumah sakit rujukan di seluruh Indonesia.')
      : \App\Models\Setting::get('hero_subtitle_en', 'The Indonesia Neuroscience Institute (INI) unites clinicians, researchers, educators, and referral hospitals across Indonesia.');
    $heroBtnLink = preg_replace('/\.php$/i', '', ltrim((string)\App\Models\Setting::get('hero_btn_link', 'membership'), '/'));
    $heroBtnText = $isId
      ? \App\Models\Setting::get('hero_btn_text_id', 'Daftar Anggota')
      : \App\Models\Setting::get('hero_btn_text_en', 'Become a Member');
    $heroSecLink = preg_replace('/\.php$/i', '', ltrim((string)\App\Models\Setting::get('hero_sec_btn_link', 'about'), '/'));
    $heroSecText = $isId
      ? \App\Models\Setting::get('hero_sec_btn_text_id', 'Pelajari INI')
      : \App\Models\Setting::get('hero_sec_btn_text_en', 'Explore INI');
  ?>
  <!-- 1. FULL-BLEED ATMOSPHERIC HERO + MIST DISSOLVE INTO #FFFFFF -->
  <section class="ini-tr-hero" id="top">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>
    <div class="ini-tr-hero-mist" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-hero-copy">
        <h1 class="ini-te-hero-h1" data-ini-split="lines">
          <?= $heroTitleClean ?>
        </h1>
        <p class="ini-te-hero-sub">
          <?= e(strip_tags($heroSubtitle)) ?>
        </p>
        <div class="ini-te-hero-actions">
          <a href="<?= BASE_URL . e($heroBtnLink) ?>" class="ini-tr-btn-pill ini-tr-btn-navy">
            <span><?= e($heroBtnText) ?></span>
            <span class="ini-tr-arrow-circle" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
          </a>
          <a href="<?= BASE_URL . e($heroSecLink) ?>" class="ini-tr-btn-pill ini-tr-btn-frost">
            <span><?= e($heroSecText) ?></span>
            <span class="ini-tr-arrow-circle" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
          </a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

  <!-- 2. CENTERED ABOUT INI INTRO + INSTITUTIONAL METRICS -->
  <section class="ini-tr-section" id="about-overview">
    <div class="ini-te-wrap">
      <div class="ini-tr-center-intro" data-ini-reveal>
        <span class="ini-tr-pill"><?= $isId ? 'Tentang INI' : 'About INI' ?></span>
        <h2 class="ini-tr-h2">
          <?= $isId ? 'Jejaring Nasional Kedokteran &amp; Riset Ilmu Saraf Indonesia' : 'Indonesia’s Clinical &amp; Research Network in Brain Science' ?>
        </h2>
        <p class="ini-te-subcopy mb-4">
          <?= $isId
            ? 'Dari laboratorium neurobiologi hingga IGD layanan stroke hiperakut, Indonesia Neuroscience Institute menyusun pedoman praktik klinis, mendampingi fellowship spesialis, dan menjaga standar kompetensi ilmu saraf di 34+ provinsi.'
            : 'From hospital neurology wards to translational laboratories, INI develops clinical practice guidelines, mentors specialist fellows, and strengthens stroke readiness across more than 34 Indonesian provinces.' ?>
        </p>
        <a href="<?= BASE_URL ?>about" class="ini-tr-btn-pill ini-tr-btn-navy">
          <span><?= $isId ? 'Pelajari Sejarah &amp; Misi' : 'Contact &amp; Mission Details' ?></span>
          <span class="ini-tr-arrow-circle" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
        </a>
      </div>

      <?php if ($showStats):
        $statMembers   = \App\Models\Setting::get('stat_members', '1,200+');
        $statProvinces = \App\Models\Setting::get('stat_provinces', '34+');
        $statPartners  = \App\Models\Setting::get('stat_partners', '85+');
        $statSkp       = \App\Models\Setting::get('stat_skp', '150+');
      ?>
      <div class="ini-tr-stat-strip" data-ini-reveal>
        <div class="ini-tr-stat-item">
          <div class="ini-tr-stat-val"><?= e($statMembers) ?></div>
          <div class="ini-tr-stat-label"><?= $isId ? 'Anggota &amp; Peneliti Aktif' : 'Active Members &amp; Fellows' ?></div>
        </div>
        <div class="ini-tr-stat-item">
          <div class="ini-tr-stat-val"><?= e($statProvinces) ?></div>
          <div class="ini-tr-stat-label"><?= $isId ? 'Jangkauan Provinsi' : 'Indonesian Provinces' ?></div>
        </div>
        <div class="ini-tr-stat-item">
          <div class="ini-tr-stat-val"><?= e($statPartners) ?></div>
          <div class="ini-tr-stat-label"><?= $isId ? 'RS &amp; Universitas Mitra' : 'Hospital &amp; Campus Partners' ?></div>
        </div>
        <div class="ini-tr-stat-item">
          <div class="ini-tr-stat-val"><?= e($statSkp) ?></div>
          <div class="ini-tr-stat-label"><?= $isId ? 'Modul Ilmiah &amp; SKP' : 'Accredited CME Programs' ?></div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

<?php if ($showPrograms || $showNews || $showFocus): ?>
  <?php
  $homePrograms = [];
  if ($pdo) {
      try {
          $stmtProg = $pdo->query("SELECT * FROM programs WHERE is_flagship = 1 ORDER BY id ASC LIMIT 3");
          $homePrograms = $stmtProg->fetchAll();
          if (empty($homePrograms)) {
              $stmtProg2 = $pdo->query("SELECT * FROM programs ORDER BY id ASC LIMIT 3");
              $homePrograms = $stmtProg2->fetchAll();
          }
      } catch (\Exception $e) {}
  }
  if (empty($homePrograms)) {
      $homePrograms = [
          ['id' => 1, 'title_en' => 'Clinical Fellowship', 'title_id' => 'Fellowship Klinis', 'subtitle_en' => '6 to 12 month neurointervention attachments in Singapore, Melbourne & Berlin.', 'subtitle_id' => 'Program attachment intervensi saraf 6–12 bulan ke Singapura, Melbourne & Berlin.', 'image' => 'assets/images/program_fellowship.jpg'],
          ['id' => 2, 'title_en' => 'CME & SKP Education', 'title_id' => 'Edukasi SKP Kemenkes', 'subtitle_en' => 'Ministry of Health accredited symposiums, EEG workshops, and clinical rounds.', 'subtitle_id' => 'Simposium ber-SKP Kemenkes & IDI serta lokakarya neurofisiologi terapan.', 'image' => 'assets/images/program_microscope.jpg'],
          ['id' => 3, 'title_en' => 'Community Brain Health', 'title_id' => 'Kesehatan Otak Publik', 'subtitle_en' => 'National Act FAST acute stroke campaign and early cognitive screening outreach.', 'subtitle_id' => 'Kampanye darurat stroke SeGeRa Ke RS dan skrining kognitif dini masyarakat.', 'image' => 'assets/images/news_hero_banner.png'],
      ];
  }

  $homeArticles = !empty($featuredArticles) ? array_slice($featuredArticles, 0, 3) : \App\Models\Article::getLatest(3);
  if (empty($homeArticles)) {
      $homeArticles = [
          ['id' => 1, 'title_en' => 'INI Strengthens Regional Collaboration in 2025', 'title_id' => 'INI Memperkuat Kolaborasi Regional pada 2025', 'category' => 'RESEARCH', 'publish_date' => '2025-02-10', 'image' => 'assets/images/program_fellowship.jpg'],
          ['id' => 2, 'title_en' => 'Indonesian Researchers Publish Study on Brain Plasticity', 'title_id' => 'Peneliti Indonesia Publikasikan Studi Plastisitas Otak', 'category' => 'RESEARCH', 'publish_date' => '2025-01-28', 'image' => 'assets/images/program_microscope.jpg'],
          ['id' => 3, 'title_en' => 'INI Launches National Brain Health Campaign', 'title_id' => 'INI Meluncurkan Kampanye Kesehatan Otak Nasional', 'category' => 'COMMUNITY', 'publish_date' => '2025-01-15', 'image' => 'assets/images/news_hero_banner.png'],
      ];
  }

  $featuredPPK = [];
  if ($pdo) {
      try {
          $stmtPpk = $pdo->query("SELECT * FROM clinical_guidelines WHERE is_featured = 1 ORDER BY id ASC LIMIT 3");
          $featuredPPK = $stmtPpk->fetchAll();
          if (empty($featuredPPK)) {
              $stmtPpk2 = $pdo->query("SELECT * FROM clinical_guidelines ORDER BY id ASC LIMIT 3");
              $featuredPPK = $stmtPpk2->fetchAll();
          }
      } catch (\Exception $e) {}
  }
  if (empty($featuredPPK)) {
      $featuredPPK = [
          ['version' => 'EDISI 2025', 'version_en' => '2025 EDITION', 'file_size' => '3.2 MB', 'title' => 'PPK Stroke Iskemik Hiperakut', 'title_en' => 'Hyperacute Ischemic Stroke PPK', 'committee' => 'Komite Stroke INI', 'committee_en' => 'INI Stroke Committee'],
          ['version' => 'KONSENSUS', 'version_en' => 'CONSENSUS', 'file_size' => '2.8 MB', 'title' => 'Tata Laksana Status Epileptikus', 'title_en' => 'Refractory Status Epilepticus', 'committee' => 'Pokdi Epilepsi INI', 'committee_en' => 'INI Epilepsy Group'],
          ['version' => 'TERBARU', 'version_en' => 'LATEST', 'file_size' => '2.4 MB', 'title' => 'Pedoman Neurotrauma & ICP', 'title_en' => 'Neurotrauma & ICP Protocol', 'committee' => 'Pokdi Neurotrauma', 'committee_en' => 'INI Neurotrauma Group'],
      ];
  }

  $photoPool = ['assets/images/program_fellowship.jpg', 'assets/images/program_microscope.jpg', 'assets/images/news_hero_banner.png'];
  ?>
  <!-- 3. ASYMMETRIC SHOWCASE + SINGLE-ACTIVE PHOTO CARDS -->
  <section class="ini-tr-section is-mist" id="explore-neuroscience">
    <div class="ini-te-wrap">
      <div class="ini-tr-split-head" data-ini-reveal>
        <div>
          <span class="ini-tr-pill"><?= $isId ? 'Program &amp; Wawasan' : 'Initiatives &amp; Insights' ?></span>
          <h2 class="ini-tr-h2 mb-0">
            <?= $isId ? 'Dari Klinik ke Laboratorium: Fokus Kami' : 'From Clinic to Lab: Discover INI' ?>
          </h2>
        </div>
        <div>
          <p class="ini-te-bordered-copy">
            <?= $isId
              ? 'Pilih kategori di bawah untuk meninjau program unggulan nasional, warta riset terbaru, atau pedoman praktik klinis resmi.'
              : 'Select a category below to review our flagship clinical programs, recent research dispatches, and official clinical practice guidelines.' ?>
          </p>
          <div class="ini-te-filter-tabs" id="iniFilterTabs" role="tablist" aria-label="<?= $isId ? 'Filter kategori konten INI' : 'Filter INI showcase' ?>">
            <button type="button" role="tab" aria-selected="true" class="ini-te-filter-btn is-active" data-filter="featured">
              <?= $isId ? 'Program Unggulan' : 'Flagship Programs' ?>
            </button>
            <?php if ($showNews): ?>
            <button type="button" role="tab" aria-selected="false" class="ini-te-filter-btn" data-filter="news">
              <?= e(__('latest_news')) ?>
            </button>
            <?php endif; ?>
            <button type="button" role="tab" aria-selected="false" class="ini-te-filter-btn" data-filter="ppk">
              <?= $isId ? 'Pedoman Klinis (PPK)' : 'Guidelines (PPK)' ?>
            </button>
          </div>
        </div>
      </div>

      <div class="ini-tr-cards-grid" id="iniShowcaseGrid" data-ini-reveal>
        <?php foreach ($homePrograms as $pIdx => $prog):
          $pTitle = ($isId && !empty($prog['title_id'])) ? $prog['title_id'] : $prog['title_en'];
          $pSub   = ($isId && !empty($prog['subtitle_id'])) ? $prog['subtitle_id'] : ($prog['subtitle_en'] ?? ($prog['description_en'] ?? ''));
          $pImg   = $sanitizeHomeImg($prog['image'] ?? '', $photoPool[$pIdx % count($photoPool)]);
          $pBadge = match ($pIdx % 3) {
              0 => ($isId ? '6–12 Bulan · Klinis' : '6–12 Mo · Clinical'),
              1 => ($isId ? 'SKP Kemenkes & IDI' : 'CME · Accredited'),
              default => ($isId ? '34+ Provinsi' : '34+ Provinces'),
          };
          $pUrl = BASE_URL . 'programs?preview_id=' . (int)($prog['id'] ?? ($pIdx + 1));
        ?>
        <article class="ini-tr-photo-card<?= $pIdx === 0 ? ' is-active' : '' ?>" data-groups="featured" tabindex="0">
          <img src="<?= BASE_URL . e($pImg) ?>" alt="<?= e($pTitle) ?>" loading="lazy">
          <div class="ini-tr-card-top">
            <span class="ini-tr-duration-badge"><i class="bi bi-clock" aria-hidden="true"></i><?= e($pBadge) ?></span>
          </div>
          <div class="ini-tr-card-bottom">
            <h3 class="ini-tr-card-title"><?= e($pTitle) ?></h3>
            <p class="ini-tr-card-desc"><?= e($pSub) ?></p>
            <div class="ini-tr-card-cta-wrap">
              <a href="<?= e($pUrl) ?>" class="ini-tr-btn-pill ini-tr-btn-frost">
                <span><?= $isId ? 'Pelajari Program' : 'View Initiative' ?></span>
                <span class="ini-tr-arrow-circle" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
              </a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>

        <?php foreach ($homeArticles as $aIdx => $art):
          $artTitle = ($isId && !empty($art['title_id'])) ? $art['title_id'] : $art['title_en'];
          $artEx    = ($isId && !empty($art['excerpt_id'])) ? $art['excerpt_id'] : ($art['excerpt_en'] ?? ($isId ? 'Publikasi dan warta ilmiah resmi Indonesia Neuroscience Institute.' : 'Official clinical research dispatch from the Indonesia Neuroscience Institute.'));
          $imgUrl   = $sanitizeHomeImg($art['image'] ?? '', $photoPool[$aIdx % count($photoPool)]);
          $artLink  = BASE_URL . 'news-media?article=' . (int)($art['id'] ?? ($aIdx + 1));
        ?>
        <article class="ini-tr-photo-card is-hidden-by-filter" data-groups="news" tabindex="0">
          <img src="<?= BASE_URL . e($imgUrl) ?>" alt="<?= e($artTitle) ?>" loading="lazy">
          <div class="ini-tr-card-top">
            <span class="ini-tr-duration-badge"><i class="bi bi-calendar3" aria-hidden="true"></i><?= date('M d, Y', strtotime($art['publish_date'])) ?></span>
          </div>
          <div class="ini-tr-card-bottom">
            <h3 class="ini-tr-card-title"><?= e($artTitle) ?></h3>
            <p class="ini-tr-card-desc"><?= e(strip_tags($artEx)) ?></p>
            <div class="ini-tr-card-cta-wrap">
              <a href="<?= e($artLink) ?>" class="ini-tr-btn-pill ini-tr-btn-frost">
                <span><?= e(__('read_more')) ?></span>
                <span class="ini-tr-arrow-circle" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
              </a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>

        <?php foreach ($featuredPPK as $kIdx => $ppk):
          $kTitle = ($isId && !empty($ppk['title'])) ? $ppk['title'] : ($ppk['title_en'] ?? $ppk['title']);
          $kComm  = ($isId ? ($ppk['committee'] ?? 'Komite Ilmiah INI') : ($ppk['committee_en'] ?? ($ppk['committee'] ?? 'INI Committee')));
          $kVer   = ($isId ? ($ppk['version'] ?? 'PPK RESMI') : ($ppk['version_en'] ?? ($ppk['version'] ?? 'GUIDELINE')));
          $kImg   = $photoPool[$kIdx % count($photoPool)];
        ?>
        <article class="ini-tr-photo-card is-hidden-by-filter" data-groups="ppk" tabindex="0">
          <img src="<?= BASE_URL . e($kImg) ?>" alt="<?= e($kTitle) ?>" loading="lazy">
          <div class="ini-tr-card-top">
            <span class="ini-tr-duration-badge"><i class="bi bi-file-earmark-medical" aria-hidden="true"></i><?= e($kVer) ?> · <?= e($ppk['file_size'] ?? 'PDF') ?></span>
          </div>
          <div class="ini-tr-card-bottom">
            <h3 class="ini-tr-card-title"><?= e($kTitle) ?></h3>
            <p class="ini-tr-card-desc"><?= e($kComm) ?> &mdash; <?= $isId ? 'Pedoman praktik klinis rujukan nasional resmi INI.' : 'National clinical practice protocol compiled by INI specialist working groups.' ?></p>
            <div class="ini-tr-card-cta-wrap">
              <a href="<?= BASE_URL ?>science-education#cme" class="ini-tr-btn-pill ini-tr-btn-frost">
                <span><?= $isId ? 'Buka Pedoman' : 'Open Protocol' ?></span>
                <span class="ini-tr-arrow-circle" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
              </a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <div class="ini-tr-nav-controls">
        <button type="button" id="iniShowcasePrev" class="ini-tr-circle-nav is-primary" aria-label="<?= $isId ? 'Fokus kartu sebelumnya' : 'Previous card focus' ?>">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </button>
        <button type="button" id="iniShowcaseNext" class="ini-tr-circle-nav" aria-label="<?= $isId ? 'Fokus kartu berikutnya' : 'Next card focus' ?>">
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </section>
<?php endif; ?>

  <!-- 4. ASYMMETRIC FAQ & CLINICAL GOVERNANCE SPLIT -->
  <section class="ini-tr-section" id="ini-faq">
    <div class="ini-te-wrap">
      <div class="ini-tr-faq-split" data-ini-reveal>
        <div>
          <span class="ini-tr-pill">FAQ</span>
          <h2 class="ini-tr-h2">
            <?= $isId ? 'Hal Penting Sebelum Anda Bergabung' : 'Everything You Need to Know Before Joining' ?>
          </h2>
          <p class="ini-te-subcopy mb-4">
            <?= $isId
              ? 'Jawaban ringkas terkait kategori keanggotaan spesialis saraf, akreditasi SKP, verifikasi kredensial publik, dan protokol darurat stroke SeGeRa Ke RS.'
              : 'Concise answers covering specialist membership pathways, Ministry-accredited CME credits, public certificate verification, and stroke emergency protocols.' ?>
          </p>
          <a href="<?= BASE_URL ?>verify" class="ini-te-link">
            <span><?= $isId ? 'Cek Validasi KTA &amp; Sertifikat' : 'Open Public Verification Registry' ?></span>
            <span aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <div class="ini-tr-accordion">
          <?php
          $homeFaqs = $isId ? [
              ['q' => 'Siapa saja yang dapat mendaftar sebagai anggota INI?', 'a' => 'Dokter Spesialis Neurologi (Sp.N/Sp.S), Bedah Saraf, residen PPDS, peneliti ilmu saraf, serta mitra akademis internasional melalui kategori Anggota Biasa, Muda/Residen, dan Kehormatan di halaman Membership.'],
              ['q' => 'Bagaimana cara memverifikasi keaslian KTA atau sertifikat SKP INI?', 'a' => 'Institusi dan rumah sakit dapat memasukkan nomor registrasi (contoh: INI-2024-0156 atau INI-CERT-2025-00412) maupun memindai kode QR pada portal resmi Verify Credential.'],
              ['q' => 'Apakah seminar dan lokakarya INI mendapatkan SKP resmi?', 'a' => 'Ya. Setiap Pertemuan Ilmiah Tahunan (PIT) dan lokakarya klinis terintegrasi akreditasi Kemenkes RI serta Ikatan Dokter Indonesia (IDI).'],
              ['q' => 'Apa langkah protokol darurat stroke SeGeRa Ke RS (Act FAST)?', 'a' => 'Kenali Senyum tidak simetris, Gerak separuh tubuh lemah mendadak, bicAra pelo, dan segera bawa pasien ke IGD rumah sakit rujukan stroke dalam golden period 4,5 jam pertama.'],
              ['q' => 'Bagaimana cara mengakses Pedoman Praktik Klinis (PPK) terbaru?', 'a' => 'Daftar lengkap PPK Stroke Iskemik, Epilepsi, dan Neurotrauma tersedia di halaman Science & Education pada bagian Pedoman Klinis.'],
          ] : [
              ['q' => 'Who is eligible to apply for INI membership?', 'a' => 'Board-certified neurologists, neurosurgeons, clinical residents, neuroscience researchers, and international partners may apply across Ordinary, Associate, Trainee, or International categories.'],
              ['q' => 'How do hospitals verify an INI member ID or CME certificate?', 'a' => 'Enter the credential code (e.g., INI-2024-0156 or INI-CERT-2025-00412) or scan its encrypted QR badge on the public Verify page for instant status confirmation.'],
              ['q' => 'Are INI symposiums and workshops nationally accredited?', 'a' => 'Yes. Annual scientific meetings and clinical skills workshops carry accredited CME/SKP credits recognized by the Indonesian Ministry of Health and IDI.'],
              ['q' => 'Where can I review the Act FAST acute stroke emergency protocol?', 'a' => 'The full clinical and public emergency checklist covering Facial drooping, Arm weakness, Speech difficulty, and 4.5-hour urgent hospital transfer is documented at About INI (#fast).'],
              ['q' => 'How can fellows submit manuscripts or join research grants?', 'a' => 'Browse active multi-center research calls and download official Clinical Practice Guidelines (PPK) via Science & Education or contact our secretariat.'],
          ];
          foreach ($homeFaqs as $fIdx => $fq): $open = ($fIdx === 0); ?>
          <div class="ini-tr-acc-item<?= $open ? ' is-open' : '' ?>">
            <button type="button" class="ini-tr-acc-btn" aria-expanded="<?= $open ? 'true' : 'false' ?>">
              <span><?= e($fq['q']) ?></span>
              <span class="ini-tr-acc-symbol" aria-hidden="true"><?= $open ? '−' : '+' ?></span>
            </button>
            <div class="ini-tr-acc-panel"><?= e($fq['a']) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. LEADERSHIP VOICES: TWO-TONE QUOTE + GRAYSCALE-TO-COLOR PORTRAITS -->
  <section class="ini-tr-section is-mist" id="leadership-voices">
    <div class="ini-te-wrap">
      <div class="ini-tr-quote-box" data-ini-reveal>
        <span class="ini-tr-pill"><?= $isId ? 'Dewan Kepemimpinan' : 'Leadership Voices' ?></span>

        <?php
        $voices = [
            [
                'img' => 'uploads/avatars/dr_irawan.jpg',
                'author' => 'Prof. dr. Irawan Satriotomo, Ph.D',
                'role' => $isId ? 'Ketua Umum · Indonesia Neuroscience Institute' : 'President · Indonesia Neuroscience Institute',
                'main' => $isId
                  ? '“Kemajuan ilmu saraf di Indonesia menuntut kolaborasi nyata antara ruang rawat klinik dan riset laboratorium multi-senter. '
                  : '“Advancing Indonesian neurology demands disciplined collaboration between bedside care and multi-center laboratory science. ',
                'muted' => $isId
                  ? 'Bersama kita menjaga setiap jam emas demi pemulihan pasien.”'
                  : 'Together we protect every golden hour for our patients.”',
            ],
            [
                'img' => 'uploads/avatars/dr_maya.jpg',
                'author' => 'dr. Maya Kusumawati, Sp.N(K)',
                'role' => $isId ? 'Ketua Divisi Neurovaskular & Stroke Nasional' : 'Chair of National Stroke & Neurovascular Care',
                'main' => $isId
                  ? '“Standarisasi triase IGD dan jaringan trombektomi antarprovinsi memberi kesempatan hidup lebih baik bagi pasien stroke akut. '
                  : '“Standardizing emergency triage and inter-hospital thrombectomy pathways gives acute stroke patients a vital second chance. ',
                'muted' => $isId
                  ? 'Waktu adalah sel saraf yang tidak tergantikan.”'
                  : 'Time saved in triage directly preserves brain function.”',
            ],
            [
                'img' => 'uploads/avatars/prof_ahmad.jpg',
                'author' => 'Prof. Dr. Ahmad Hidayat, Ph.D',
                'role' => $isId ? 'Dewan Penasihat Ilmiah & Neurobiologi' : 'Scientific Advisory Chair · Neurobiology',
                'main' => $isId
                  ? '“Riset translasional yang berakar pada populasi kepulauan Indonesia memberi data klinis yang lebih presisi dan relevan secara global. '
                  : '“Translational research grounded in Indonesia’s diverse population delivers clinical evidence with lasting global value. ',
                'muted' => $isId
                  ? 'Mentorship saintis muda adalah fondasi jangka panjang kami.”'
                  : 'Mentoring early-career investigators secures our future.”',
            ],
            [
                'img' => 'uploads/avatars/dr_budi.jpg',
                'author' => 'dr. Budi Santoso, Sp.BS(K)',
                'role' => $isId ? 'Ketua Komite Bedah Saraf & Teknologi Medis' : 'Chair of Neurosurgery & Clinical Technology',
                'main' => $isId
                  ? '“Integrasi pemantauan EEG kontinu, pencitraan traktus presisi, dan pelatihan mikro-bedah mempersempit kesenjangan layanan rujukan. '
                  : '“Integrating continuous ICU neuromonitoring and high-resolution tractography narrows the referral gap across regions. ',
                'muted' => $isId
                  ? 'Akses mutu tinggi harus menjangkau seluruh Nusantara.”'
                  : 'High-precision care belongs within reach nationwide.”',
            ],
            [
                'img' => 'uploads/avatars/dr_farhan.jpg',
                'author' => 'dr. Farhan Malik, M.Kes',
                'role' => $isId ? 'Sekretaris Jenderal · Tata Kelola & SKP' : 'Secretary General · Governance & CME Credits',
                'main' => $isId
                  ? '“Transparansi verifikasi KTA digital serta akreditasi SKP berjenjang memudahkan institusi memeriksa kredensial tenaga medis secara instan. '
                  : '“Transparent digital credentialing and structured CME credits let hospitals verify specialist standing within seconds. ',
                'muted' => $isId
                  ? 'Kepercayaan publik bertumpu pada tata kelola yang terbuka.”'
                  : 'Public trust begins with verifiable medical governance.”',
            ],
        ];
        ?>

        <p class="ini-tr-quote-text">
          <span id="iniQuoteMain"><?= e($voices[0]['main']) ?></span>
          <span id="iniQuoteMuted" class="ini-tr-two-tone-muted"><?= e($voices[0]['muted']) ?></span>
        </p>

        <div class="ini-tr-portraits" role="group" aria-label="<?= $isId ? 'Pilih tokoh Dewan INI' : 'Select INI board leader' ?>">
          <?php foreach ($voices as $vIdx => $v): ?>
          <button type="button"
            class="ini-tr-portrait-btn<?= $vIdx === 0 ? ' is-active' : '' ?>"
            aria-pressed="<?= $vIdx === 0 ? 'true' : 'false' ?>"
            aria-label="<?= e($v['author']) ?>"
            data-quote-main="<?= e($v['main']) ?>"
            data-quote-muted="<?= e($v['muted']) ?>"
            data-author="<?= e($v['author']) ?>"
            data-role="<?= e($v['role']) ?>">
            <img src="<?= BASE_URL . e($v['img']) ?>" alt="<?= e($v['author']) ?>" loading="lazy">
          </button>
          <?php endforeach; ?>
        </div>

        <div id="iniQuoteAuthor" class="ini-tr-quote-author"><?= e($voices[0]['author']) ?></div>
        <div id="iniQuoteRole" class="ini-tr-quote-role"><?= e($voices[0]['role']) ?></div>
      </div>
    </div>
  </section>

<?php if ($showEvents || $showPartners): ?>
  <!-- 6. UPCOMING SCIENTIFIC AGENDA & PARTNER INSTITUTIONS -->
  <section class="ini-tr-section" id="agenda-partners">
    <div class="ini-te-wrap">
      <?php if ($showEvents):
        $homeEvents = !empty($upcomingEvents) ? array_slice($upcomingEvents, 0, 3) : [];
        if (empty($homeEvents) && $pdo) {
            try {
                $stmtEvt = $pdo->query("SELECT * FROM events WHERE status = 'Upcoming' ORDER BY event_date ASC LIMIT 3");
                $homeEvents = $stmtEvt->fetchAll();
            } catch (\Exception $e) {}
        }
        if (empty($homeEvents)) {
            $homeEvents = [
                ['id' => 1, 'title_en' => 'INI Annual Scientific Meeting 2025', 'title_id' => 'Pertemuan Ilmiah Tahunan INI 2025', 'event_date' => '2025-03-12', 'location' => 'Jakarta | Hybrid Symposium'],
                ['id' => 2, 'title_en' => 'Hands-on Neurotechnology Workshop', 'title_id' => 'Lokakarya Neuroteknologi Praktis', 'event_date' => '2025-04-24', 'location' => 'Bandung | Clinical Workshop'],
                ['id' => 3, 'title_en' => 'Brain Health Public Forum', 'title_id' => 'Forum Publik Kesehatan Otak', 'event_date' => '2025-06-18', 'location' => 'Surabaya | Public Outreach'],
            ];
        }
      ?>
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-ini-reveal>
        <div>
          <span class="ini-tr-pill"><?= $isId ? 'Agenda Ilmiah' : 'Scientific Calendar' ?></span>
          <h2 class="ini-tr-h2 mb-0"><?= $isId ? 'Pertemuan &amp; Lokakarya Terdekat' : 'Upcoming Meetings &amp; Workshops' ?></h2>
        </div>
        <a href="<?= BASE_URL ?>events" class="ini-te-link">
          <span><?= e(__('view_all_events')) ?></span>
          <span aria-hidden="true">&rarr;</span>
        </a>
      </div>

      <div data-ini-reveal>
        <?php foreach ($homeEvents as $ev):
          $evTitle = ($isId && !empty($ev['title_id'])) ? $ev['title_id'] : $ev['title_en'];
          $evDate  = date('d M Y', strtotime($ev['event_date']));
        ?>
        <a href="<?= BASE_URL ?>events" class="ini-tr-agenda-row">
          <div class="ini-tr-agenda-date"><?= e($evDate) ?></div>
          <div>
            <div class="fw-bold" style="color:var(--ini-ink); font-size:1.05rem;"><?= e($evTitle) ?></div>
            <div class="small" style="color:var(--ini-muted);"><?= e($ev['location'] ?? 'Indonesia') ?></div>
          </div>
          <div class="ini-te-link">
            <span><?= $isId ? 'Detail' : 'Details' ?></span>
            <span aria-hidden="true">&rarr;</span>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if ($showPartners):
        $partnerSvgs = ['ui.svg', 'kemenkes.svg', 'perdosni.svg', 'who.svg', 'wso.svg', 'unimelb.svg', 'nus.svg', 'brin.svg', 'nni.svg', 'rscm.svg', 'rspon.svg', 'charite.svg', 'wellcome.svg'];
      ?>
      <div class="ini-te-marquee-viewport" aria-label="<?= $isId ? 'Mitra institusi INI' : 'INI Partner Institutions' ?>">
        <div class="ini-te-marquee-track">
          <?php for ($loop = 0; $loop < 2; $loop++): foreach ($partnerSvgs as $svg): ?>
          <img src="<?= BASE_URL ?>assets/images/partners/<?= e($svg) ?>" alt="<?= e(strtoupper(pathinfo($svg, PATHINFO_FILENAME))) ?>" class="ini-te-partner-logo" loading="lazy">
          <?php endforeach; endfor; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<?php if ($showCta): ?>
  <!-- 7. FULL-BLEED ATMOSPHERIC CTA + PILL NEWSLETTER BAR -->
  <section class="ini-tr-cta-banner" id="iniNewsletterBanner">
    <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="" loading="lazy">
    <div class="ini-te-wrap">
      <div class="ini-tr-cta-inner" data-ini-reveal>
        <h2><?= $isId ? 'Terhubung dengan Riset &amp; Simposium INI' : 'Stay Connected With Indonesian Brain Science' ?></h2>
        <p>
          <?= $isId
            ? 'Dapatkan ringkasan warta neurosains, pembaruan pedoman klinis PPK, dan pembukaan registrasi simposium ber-SKP.'
            : 'Receive monthly neuroscience research dispatches, PPK guideline releases, and symposium registration openings.' ?>
        </p>

        <form id="iniDigestForm" class="ini-newsletter-form" data-success-msg="<?= $isId ? 'Email Anda terdaftar untuk pembaruan ilmiah INI' : 'Registered for INI scientific dispatches' ?>">
          <label for="iniDigestEmail" class="visually-hidden"><?= $isId ? 'Alamat Email' : 'Email Address' ?></label>
          <input id="iniDigestEmail" type="email" placeholder="<?= $isId ? 'Masukkan alamat email Anda...' : 'Drop your email address here...' ?>" required>
          <button type="submit"><?= $isId ? 'Langganan' : 'Subscribe' ?></button>
        </form>

        <div class="mt-4">
          <a href="<?= BASE_URL ?>membership" class="ini-tr-btn-pill ini-tr-btn-frost">
            <span><?= $isId ? 'Ajukan Keanggotaan INI' : 'Apply for INI Membership' ?></span>
            <span class="ini-tr-arrow-circle" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
          </a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

</div>
