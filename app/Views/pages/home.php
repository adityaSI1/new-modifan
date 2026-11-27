<?php
/**
 * View: Home Page (Travel Ease Editorial Layout Adapted to INI Primary Palette)
 * Variables available:
 * @var bool $isId
 * @var string $pageTitle
 * @var array $featuredArticles
 * @var array $upcomingEvents
 */

global $pdo;

// Curated non-AI photography guard (excludes AI HUD / neural wireframe banners)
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
    $heroTagline = \App\Models\Setting::get('hero_tagline', 'PEOPLE | SCIENCE | A BRIGHTER TOMORROW');
    $defaultHeroId = 'Memajukan Neurosains.<br>Menghubungkan Pikiran.<br>Meningkatkan Kualitas Hidup.';
    $defaultHeroEn = 'Advancing Neuroscience.<br>Connecting Minds.<br>Improving Lives.';
    $heroTitleRaw = $isId
      ? \App\Models\Setting::get('hero_title_id', $defaultHeroId)
      : \App\Models\Setting::get('hero_title_en', $defaultHeroEn);

    // Highlight first word in editorial blue accent while preserving any custom admin text safely
    $heroTitleClean = strip_tags($heroTitleRaw, '<br>');
    $heroTitleStyled = preg_replace('/^(\S+)/u', '<span class="ini-te-accent">$1</span>', trim($heroTitleClean), 1);

    $heroSubtitle = $isId
      ? \App\Models\Setting::get('hero_subtitle_id', 'Indonesia Neuroscience Institute (INI) menyatukan para klinisi, peneliti, pendidik, dan komunitas untuk memajukan ilmu saraf serta kesehatan otak di seluruh Indonesia.')
      : \App\Models\Setting::get('hero_subtitle_en', 'The Indonesia Neuroscience Institute (INI) unites clinicians, researchers, educators, and communities to advance brain science across Indonesia.');
    $heroBtnLink = preg_replace('/\.php$/i', '', ltrim((string)\App\Models\Setting::get('hero_btn_link', 'membership'), '/'));
    $heroBtnText = $isId
      ? \App\Models\Setting::get('hero_btn_text_id', 'Daftar Anggota')
      : \App\Models\Setting::get('hero_btn_text_en', 'Become a Member');
    $heroSecLink = preg_replace('/\.php$/i', '', ltrim((string)\App\Models\Setting::get('hero_sec_btn_link', 'about'), '/'));
    $heroSecText = $isId
      ? \App\Models\Setting::get('hero_sec_btn_text_id', 'Pelajari INI')
      : \App\Models\Setting::get('hero_sec_btn_text_en', 'Explore INI');
  ?>
  <!-- SECTION 1: FULL-BLEED ATMOSPHERIC HERO + SEAMLESS VERTICAL DISSOLVE -->
  <section class="ini-te-hero" id="top">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-hero-copy">
        <span class="ini-te-kicker"><?= e($heroTagline) ?></span>
        <h1 class="ini-te-hero-h1" data-ini-split="lines">
          <?= $heroTitleStyled ?>
        </h1>
        <p class="ini-te-hero-sub">
          <?= e(strip_tags($heroSubtitle)) ?>
        </p>
        <div class="ini-te-hero-actions">
          <a href="<?= BASE_URL . e($heroBtnLink) ?>" class="ini-te-btn ini-te-btn-primary">
            <span><?= e($heroBtnText) ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
          <a href="<?= BASE_URL . e($heroSecLink) ?>" class="ini-te-btn ini-te-btn-ghost">
            <span><?= e($heroSecText) ?></span>
          </a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if ($showPrograms): ?>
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
          ['id' => 1, 'title_en' => 'Clinical Fellowship', 'title_id' => 'Fellowship Klinis', 'subtitle_en' => '6–12 month neurointervention attachments in Singapore, Melbourne & Berlin.', 'subtitle_id' => 'Pertukaran klinis intervensi saraf 6–12 bulan ke Singapura, Melbourne & Berlin.'],
          ['id' => 2, 'title_en' => 'CME & SKP Education', 'title_id' => 'Edukasi SKP Kemenkes', 'subtitle_en' => 'Accredited symposiums, EEG workshops, and peer-reviewed medical training.', 'subtitle_id' => 'Simposium ber-SKP Kemenkes RI & IDI serta lokakarya neurofisiologi terapan.'],
          ['id' => 3, 'title_en' => 'Research Grants', 'title_id' => 'Hibah Riset Nasional', 'subtitle_en' => 'Peer-reviewed multi-center clinical trials across 34+ Indonesian provinces.', 'subtitle_id' => 'Pendanaan riset multi-senter dan pemetaan pencitraan otak di 34+ provinsi.'],
          ['id' => 4, 'title_en' => 'Community Brain Health', 'title_id' => 'Kesehatan Otak Publik', 'subtitle_en' => 'National Act FAST hyperacute stroke awareness and dementia screening outreach.', 'subtitle_id' => 'Kampanye darurat stroke SeGeRa Ke RS dan skrining kognitif dini masyarakat.'],
      ];
  }
  $programIcons = ['bi-hospital', 'bi-mortarboard', 'bi-journal-medical', 'bi-heart-pulse'];
  $programStackTargets = [0, 1, 1, 2];
  ?>
  <!-- SECTION 2: ASYMMETRIC 55/45 SPLIT ("WHAT INI OFFERS" — PROGRAMS 2x2 + 3 STACKED PHOTOS) -->
  <section class="ini-te-section" id="iniOfferSection">
    <div class="ini-te-wrap">
      <div class="ini-te-offer-grid" id="iniOfferGrid">
        <div data-ini-reveal>
          <span class="ini-te-kicker"><?= $isId ? 'Program Unggulan Nasional' : 'Flagship Initiatives' ?></span>
          <h2 class="ini-te-h2" data-ini-split="lines">
            <?= $isId ? 'Pilar Layanan <span class="ini-te-accent">Neurosains</span> Kami' : 'What We <span class="ini-te-accent">Deliver</span> Nationally' ?>
          </h2>
          <p class="ini-te-bordered-copy">
            <?= $isId
              ? 'Empat program inti INI menjembatani riset translasional laboratorium, pendidikan kedokteran berkelanjutan ber-SKP, hingga layanan stroke publik di seluruh Indonesia.'
              : 'Four flagship INI initiatives bridge laboratory research, accredited continuing medical education, and life-saving stroke care across all Indonesian provinces.' ?>
          </p>

          <div class="ini-te-offer-features" data-ini-stagger>
            <?php foreach ($homePrograms as $pIdx => $prog):
              $pTitle = ($isId && !empty($prog['title_id'])) ? $prog['title_id'] : $prog['title_en'];
              $pSub = ($isId && !empty($prog['subtitle_id'])) ? $prog['subtitle_id'] : ($prog['subtitle_en'] ?? ($prog['description_en'] ?? ''));
              $stackTarget = $programStackTargets[$pIdx % count($programStackTargets)];
            ?>
            <a href="<?= BASE_URL ?>programs?preview_id=<?= (int)($prog['id'] ?? ($pIdx + 1)) ?>"
               class="ini-te-feature-item<?= $pIdx === 0 ? ' is-active' : '' ?>"
               data-stack-target="<?= $stackTarget ?>"
               data-ini-stagger-item>
              <span class="ini-te-feature-badge">
                <i class="bi <?= $programIcons[$pIdx % count($programIcons)] ?>" aria-hidden="true"></i>
              </span>
              <h3 class="ini-te-feature-title"><?= e($pTitle) ?></h3>
              <p class="ini-te-feature-desc"><?= e($pSub) ?></p>
            </a>
            <?php endforeach; ?>
          </div>

          <a href="<?= BASE_URL ?>programs" class="ini-te-link">
            <span><?= $isId ? 'Jelajahi Seluruh Program INI' : 'Explore All INI Programs' ?></span>
            <span aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <div class="ini-te-photo-stack" data-ini-reveal>
          <div class="ini-te-stack-card is-highlighted">
            <img src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="<?= $isId ? 'Kolaborasi Klinis & MRI Otak INI' : 'INI Clinical Neurology & MRI Team' ?>" loading="lazy">
            <div class="ini-te-stack-caption">
              <span class="ini-te-stack-label"><?= $isId ? 'Fellowship Klinis &amp; Neurointervensi' : 'Clinical Fellowship &amp; Neuroimaging' ?></span>
              <span class="ini-te-stack-tag">01</span>
            </div>
          </div>

          <div class="ini-te-stack-card">
            <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="<?= $isId ? 'Riset Sirkuit Saraf &amp; SKP' : 'Neural Circuit Research &amp; CME' ?>" loading="lazy">
            <div class="ini-te-stack-caption">
              <span class="ini-te-stack-label"><?= $isId ? 'Riset Translasional &amp; Edukasi SKP' : 'Translational Research &amp; CME' ?></span>
              <span class="ini-te-stack-tag">02</span>
            </div>
          </div>

          <div class="ini-te-stack-card">
            <img src="<?= BASE_URL ?>assets/images/news_hero_banner.png" alt="<?= $isId ? 'Jangkauan Kesehatan Otak Nusantara' : 'National Brain Health Outreach' ?>" loading="lazy">
            <div class="ini-te-stack-caption">
              <span class="ini-te-stack-label"><?= $isId ? 'Jangkauan Kesehatan Otak 34+ Provinsi' : '34+ Province Brain Health Reach' ?></span>
              <span class="ini-te-stack-tag">03</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if ($showNews || $showFocus): ?>
  <?php
  $homeArticles = !empty($featuredArticles) ? array_slice($featuredArticles, 0, 3) : \App\Models\Article::getLatest(3);
  if (empty($homeArticles)) {
      $homeArticles = [
          ['id' => 1, 'title_en' => 'INI Strengthens Regional Collaboration in 2025', 'title_id' => 'INI Memperkuat Kolaborasi Regional pada 2025', 'category' => 'RESEARCH', 'publish_date' => '2025-02-10', 'image' => 'assets/images/program_fellowship.jpg'],
          ['id' => 2, 'title_en' => 'Indonesian Researchers Publish Study on Brain Plasticity', 'title_id' => 'Peneliti Indonesia Publikasikan Studi Plastisitas Otak', 'category' => 'RESEARCH', 'publish_date' => '2025-01-28', 'image' => 'assets/images/program_microscope.jpg'],
          ['id' => 3, 'title_en' => 'INI Launches National Brain Health Campaign', 'title_id' => 'INI Meluncurkan Kampanye Kesehatan Otak Nasional', 'category' => 'COMMUNITY', 'publish_date' => '2025-01-15', 'image' => 'assets/images/news_hero_banner.png'],
      ];
  }
  $fallbackNewsPhotos = ['assets/images/program_fellowship.jpg', 'assets/images/program_microscope.jpg', 'assets/images/news_hero_banner.png'];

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
          ['version' => 'EDISI 2025', 'version_en' => '2025 EDITION', 'file_size' => '3.2 MB', 'title' => 'PPK Stroke Iskemik Hiperakut & Trombektomi', 'title_en' => 'Hyperacute Ischemic Stroke & Thrombectomy PPK', 'committee' => 'Komite Stroke INI', 'committee_en' => 'INI Stroke Committee'],
          ['version' => 'KONSENSUS', 'version_en' => 'CONSENSUS', 'file_size' => '2.8 MB', 'title' => 'Tata Laksana Status Epileptikus Refrakter & Video-EEG', 'title_en' => 'Refractory Status Epilepticus & Video-EEG Protocol', 'committee' => 'Pokdi Epilepsi INI', 'committee_en' => 'INI Epilepsy Group'],
          ['version' => 'TERBARU', 'version_en' => 'LATEST', 'file_size' => '2.4 MB', 'title' => 'Pedoman Neurotrauma & Monitoring ICP Intensif', 'title_en' => 'Neurotrauma & Intracranial Pressure Monitoring', 'committee' => 'Pokdi Neurotrauma', 'committee_en' => 'INI Neurotrauma Group'],
      ];
  }

  $focusAreas = [
      ['num' => '01', 'tag_id' => 'Klinis', 'tag_en' => 'Clinical Care', 'title_id' => 'Neurosains Klinis', 'title_en' => 'Clinical Neuroscience', 'desc_id' => 'Diagnosis presisi dan perawatan saraf multidisiplin.', 'desc_en' => 'Precision diagnosis and integrated neurological care.', 'img' => 'assets/images/program_fellowship.jpg'],
      ['num' => '02', 'tag_id' => 'Kognitif', 'tag_en' => 'Plasticity', 'title_id' => 'Neurosains Kognitif', 'title_en' => 'Cognitive Neuroscience', 'desc_id' => 'Memahami memori manusia dan plastisitas otak.', 'desc_en' => 'Mapping memory pathways and adaptive brain plasticity.', 'img' => 'assets/images/program_microscope.jpg'],
      ['num' => '03', 'tag_id' => 'MRI', 'tag_en' => 'Neuroimaging', 'title_id' => 'Pencitraan Saraf', 'title_en' => 'Neuroimaging', 'desc_id' => 'Visualisasi traktus saraf & perfusi serebral cepat.', 'desc_en' => 'High-resolution brain tractography and perfusion imaging.', 'img' => 'assets/images/program_fellowship.jpg'],
      ['num' => '04', 'tag_id' => 'Neuro-AI', 'tag_en' => 'Neurotech', 'title_id' => 'Neuroteknologi & AI', 'title_en' => 'Neurotechnology & AI', 'desc_id' => 'Antarmuka otak-komputer dan perangkat diagnostik.', 'desc_en' => 'Brain-computer interfaces and diagnostic clinical AI.', 'img' => 'assets/images/program_microscope.jpg'],
      ['num' => '05', 'tag_id' => 'Preventif', 'tag_en' => 'Prevention', 'title_id' => 'Kesehatan Otak Preventif', 'title_en' => 'Preventive Brain Health', 'desc_id' => 'Pencegahan stroke & penuaan kognitif sehat.', 'desc_en' => 'Stroke prevention and early dementia cognitive screening.', 'img' => 'assets/images/news_hero_banner.png'],
      ['num' => '06', 'tag_id' => 'Pemulihan', 'tag_en' => 'Recovery', 'title_id' => 'Neurorehabilitasi', 'title_en' => 'Neurorehabilitation', 'desc_id' => 'Pemulihan motorik & pelatihan ulang fungsi saraf.', 'desc_en' => 'Structured post-stroke motor and cognitive retraining.', 'img' => 'assets/images/program_fellowship.jpg'],
  ];
  ?>
  <!-- SECTION 3: CENTERED FILTERABLE 3-COLUMN SHOWCASE ("WARTA, PPK & AREA FOKUS") -->
  <section class="ini-te-section" id="explore-neuroscience">
    <div class="ini-te-wrap">
      <div class="ini-te-center-head" data-ini-reveal>
        <span class="ini-te-kicker"><?= $isId ? 'Riset, Pedoman &amp; Area Fokus' : 'Research, Guidelines &amp; Disciplines' ?></span>
        <h2 class="ini-te-h2" data-ini-split="lines">
          <?= $isId ? 'Jelajahi <span class="ini-te-accent">Wawasan</span> &amp; Standar Neurosains' : 'Explore <span class="ini-te-accent">Insights</span> Across Neuroscience' ?>
        </h2>
        <p class="ini-te-subcopy mb-0">
          <?= $isId
            ? 'Pilih kategori di bawah untuk meninjau warta riset terbaru, pedoman praktik klinis (PPK), atau enam area fokus ilmiah INI.'
            : 'Filter below to browse INI latest research dispatches, national clinical practice guidelines (PPK), and six specialized neuroscience pillars.' ?>
        </p>
      </div>

      <div class="ini-te-filter-tabs" id="iniFilterTabs" role="tablist" aria-label="<?= $isId ? 'Filter kategori konten INI' : 'Filter INI content categories' ?>">
        <button type="button" role="tab" aria-selected="true" class="ini-te-filter-btn is-active" data-filter="featured">
          <?= $isId ? 'Semua Pilihan' : 'Featured All' ?>
        </button>
        <?php if ($showNews): ?>
        <button type="button" role="tab" aria-selected="false" class="ini-te-filter-btn" data-filter="news">
          <?= e(__('latest_news')) ?>
        </button>
        <?php endif; ?>
        <button type="button" role="tab" aria-selected="false" class="ini-te-filter-btn" data-filter="ppk">
          <?= $isId ? 'Pedoman Klinis (PPK)' : 'Clinical Guidelines (PPK)' ?>
        </button>
        <?php if ($showFocus): ?>
        <button type="button" role="tab" aria-selected="false" class="ini-te-filter-btn" data-filter="focus">
          <?= $isId ? 'Area Fokus (01–06)' : 'Focus Areas (01–06)' ?>
        </button>
        <?php endif; ?>
      </div>

      <div class="ini-te-showcase-grid" id="iniShowcaseGrid" data-ini-stagger>
        <?php foreach ($homeArticles as $aIdx => $art):
          $artTitle = ($isId && !empty($art['title_id'])) ? $art['title_id'] : $art['title_en'];
          $imgUrl = $sanitizeHomeImg($art['image'] ?? '', $fallbackNewsPhotos[$aIdx % count($fallbackNewsPhotos)]);
          $artLink = BASE_URL . 'news-media.php' . (!empty($art['id']) ? '?article=' . (int)$art['id'] : '');
          $groups = ($aIdx === 0) ? 'featured news' : 'news';
        ?>
        <article class="ini-te-showcase-card" data-groups="<?= $groups ?>" data-ini-stagger-item>
          <div class="ini-te-showcase-thumb">
            <img src="<?= BASE_URL . e($imgUrl) ?>" alt="<?= e($artTitle) ?>" loading="lazy">
          </div>
          <div class="ini-te-showcase-body">
            <div>
              <h3 class="ini-te-showcase-title"><a href="<?= e($artLink) ?>"><?= e($artTitle) ?></a></h3>
              <div class="ini-te-showcase-meta">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                <span><?= date('M d, Y', strtotime($art['publish_date'])) ?> &middot; INI Press</span>
              </div>
            </div>
            <div class="ini-te-showcase-footer">
              <span class="ini-te-outline-badge"><?= e(strtoupper($art['category'] ?? ($art['cat_name_en'] ?? 'RESEARCH'))) ?></span>
              <a href="<?= e($artLink) ?>" class="ini-te-link" style="font-size:12.5px;">
                <span><?= e(__('read_more')) ?></span>
                <span aria-hidden="true">&rarr;</span>
              </a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>

        <?php
        $ppkPhotos = ['assets/images/program_fellowship.jpg', 'assets/images/news_hero_banner.png', 'assets/images/program_microscope.jpg'];
        foreach ($featuredPPK as $kIdx => $ppk):
          $pTitle = ($isId && !empty($ppk['title'])) ? $ppk['title'] : ($ppk['title_en'] ?? $ppk['title']);
          $pComm = ($isId ? ($ppk['committee'] ?? 'Komite Ilmiah INI') : ($ppk['committee_en'] ?? ($ppk['committee'] ?? 'INI Committee')));
          $pVer = ($isId ? ($ppk['version'] ?? 'PPK RESMI') : ($ppk['version_en'] ?? ($ppk['version'] ?? 'GUIDELINE')));
          $groups = ($kIdx === 0) ? 'featured ppk' : 'ppk';
        ?>
        <article class="ini-te-showcase-card<?= $kIdx > 0 ? ' is-hidden-by-filter' : '' ?>" data-groups="<?= $groups ?>" data-ini-stagger-item>
          <div class="ini-te-showcase-thumb">
            <img src="<?= BASE_URL . e($ppkPhotos[$kIdx % count($ppkPhotos)]) ?>" alt="<?= e($pTitle) ?>" loading="lazy">
          </div>
          <div class="ini-te-showcase-body">
            <div>
              <h3 class="ini-te-showcase-title"><a href="<?= BASE_URL ?>science-education#cme"><?= e($pTitle) ?></a></h3>
              <div class="ini-te-showcase-meta">
                <i class="bi bi-file-earmark-medical" aria-hidden="true"></i>
                <span><?= e($pComm) ?> &middot; <?= e($ppk['file_size'] ?? 'PDF') ?></span>
              </div>
            </div>
            <div class="ini-te-showcase-footer">
              <span class="ini-te-outline-badge"><?= e(strtoupper($pVer)) ?></span>
              <a href="<?= BASE_URL ?>science-education#cme" class="ini-te-link" style="font-size:12.5px;">
                <span><?= $isId ? 'Unduh PDF' : 'Open PDF' ?></span>
                <span aria-hidden="true">&rarr;</span>
              </a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>

        <?php if ($showFocus): foreach ($focusAreas as $fIdx => $area):
          $fTitle = $isId ? $area['title_id'] : $area['title_en'];
          $fDesc = $isId ? $area['desc_id'] : $area['desc_en'];
          $fTag = $isId ? $area['tag_id'] : $area['tag_en'];
          $groups = ($fIdx === 0) ? 'featured focus' : 'focus';
        ?>
        <article class="ini-te-showcase-card<?= $fIdx > 0 ? ' is-hidden-by-filter' : '' ?>" data-groups="<?= $groups ?>" data-ini-stagger-item>
          <div class="ini-te-showcase-thumb">
            <img src="<?= BASE_URL . e($area['img']) ?>" alt="<?= e($fTitle) ?>" loading="lazy">
          </div>
          <div class="ini-te-showcase-body">
            <div>
              <h3 class="ini-te-showcase-title"><a href="<?= BASE_URL ?>science-education"><?= e($area['num']) ?>. <?= e($fTitle) ?></a></h3>
              <div class="ini-te-showcase-meta">
                <i class="bi bi-compass" aria-hidden="true"></i>
                <span><?= e($fDesc) ?></span>
              </div>
            </div>
            <div class="ini-te-showcase-footer">
              <span class="ini-te-outline-badge"><?= e(strtoupper($fTag)) ?></span>
              <a href="<?= BASE_URL ?>science-education" class="ini-te-link" style="font-size:12.5px;">
                <span><?= e(__('view_all_focus')) ?></span>
                <span aria-hidden="true">&rarr;</span>
              </a>
            </div>
          </div>
        </article>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if ($showEvents): ?>
  <?php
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
  $eventThumbs = ['assets/images/program_fellowship.jpg', 'assets/images/program_microscope.jpg', 'assets/images/news_hero_banner.png'];

  $glassSlidesMeta = [
      [
          'kicker' => $isId ? 'KALENDER ILMIAH TERDEKAT' : 'SCIENTIFIC CALENDAR',
          'title_html' => $isId ? 'Agenda <span class="ini-te-accent">Simposium</span> Mendatang' : 'Our Upcoming <span class="ini-te-accent">Symposiums</span>',
          'subtitle' => $isId ? 'Jakarta, Bandung & Surabaya' : 'Jakarta, Bandung & Surabaya',
          'desc' => $isId
            ? 'Ikuti pertemuan ilmiah tahunan ber-SKP Kemenkes & IDI, lokakarya praktik BCI/EEG, serta forum edukasi kesehatan otak masyarakat.'
            : 'Join Ministry of Health & IDI-accredited annual scientific meetings, hands-on clinical workshops, and public brain health forums.',
          'cta_label' => e(__('view_all_events')),
          'cta_url' => BASE_URL . 'events',
          'bg_image' => BASE_URL . 'assets/images/program_microscope.jpg',
      ],
      [
          'kicker' => $isId ? 'KESELAMATAN OTAK · WORLD STROKE ALLIANCE' : 'EMERGENCY PROTOCOL · WORLD STROKE ALLIANCE',
          'title_html' => $isId ? 'Tanggap Darurat <span class="ini-te-accent">SeGeRa Ke RS</span>' : 'Act <span class="ini-te-accent">FAST</span> For Stroke',
          'subtitle' => $isId ? 'Golden Period 4.5 Jam Pertama' : '4.5-Hour Golden Treatment Window',
          'desc' => $isId
            ? 'Stroke adalah keadaan gawat darurat medis. Kenali 4 tanda klinis dini pada panel kanan dan segera bawa pasien ke IGD rumah sakit rujukan.'
            : 'Every minute counts during acute stroke. Recognize the 4 early clinical signs on the right panel and call emergency hospital care immediately.',
          'cta_label' => $isId ? 'Protokol FAST Lengkap' : 'Full FAST Protocol',
          'cta_url' => BASE_URL . 'about#fast',
          'bg_image' => BASE_URL . 'assets/images/program_fellowship.jpg',
      ],
  ];
  ?>
  <!-- SECTION 4: FULL-BLEED SCENIC BAND + FROSTED GLASS TIMELINE OVERLAY -->
  <section class="ini-te-glass-band" id="iniGlassBand">
    <div class="ini-te-glass-bg" aria-hidden="true">
      <img id="iniGlassBgImg" src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="" loading="lazy">
      <div class="ini-te-glass-scrim"></div>
    </div>

    <div class="ini-te-wrap">
      <div class="ini-te-glass-grid">
        <div data-ini-reveal>
          <span class="ini-te-kicker" id="iniGlassKicker"><?= e($glassSlidesMeta[0]['kicker']) ?></span>
          <h2 class="ini-te-h2" id="iniGlassTitle" data-ini-split="lines">
            <?= $glassSlidesMeta[0]['title_html'] ?>
          </h2>
          <div class="ini-te-showcase-meta mb-3">
            <i class="bi bi-geo-alt-fill text-info" aria-hidden="true"></i>
            <span id="iniGlassLocation" style="font-weight:600; color:#FFFFFF;"><?= e($glassSlidesMeta[0]['subtitle']) ?></span>
          </div>
          <p class="ini-te-subcopy mb-0" id="iniGlassDesc">
            <?= e($glassSlidesMeta[0]['desc']) ?>
          </p>

          <div class="ini-te-dots" id="iniGlassDots">
            <button type="button" class="ini-te-dot is-active" aria-label="<?= $isId ? 'Slide Agenda Ilmiah' : 'Events Timeline Slide' ?>" aria-pressed="true"></button>
            <button type="button" class="ini-te-dot" aria-label="<?= $isId ? 'Slide Protokol Stroke FAST' : 'FAST Stroke Protocol Slide' ?>" aria-pressed="false"></button>
          </div>

          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="ini-te-pager-controls">
              <button type="button" class="ini-te-sq-arrow" id="iniGlassPrev" aria-label="<?= $isId ? 'Slide sebelumnya' : 'Previous slide' ?>">&larr;</button>
              <span class="small fw-semibold" style="color:var(--ini-text-muted-light);">Prev / Next</span>
              <button type="button" class="ini-te-sq-arrow" id="iniGlassNext" aria-label="<?= $isId ? 'Slide berikutnya' : 'Next slide' ?>">&rarr;</button>
            </div>

            <a href="<?= e($glassSlidesMeta[0]['cta_url']) ?>" id="iniGlassCta" class="ini-te-btn ini-te-btn-primary">
              <span><?= $glassSlidesMeta[0]['cta_label'] ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>

        <!-- Frosted Glass Timeline Card -->
        <div class="ini-te-glass-card" id="iniGlassCard" data-ini-reveal>
          <!-- Slide 0: Scientific Events Timeline -->
          <div class="ini-te-glass-panel is-active" data-glass-panel="0">
            <div class="ini-te-timeline-list">
              <?php foreach ($homeEvents as $eIdx => $evt):
                $eTitle = ($isId && !empty($evt['title_id'])) ? $evt['title_id'] : $evt['title_en'];
                $eDate = date('d M Y', strtotime($evt['event_date']));
              ?>
              <div class="ini-te-timeline-row">
                <div class="ini-te-node-col"><span class="ini-te-node-dot"></span></div>
                <div>
                  <div class="small fw-bold mb-1" style="color:var(--ini-accent-soft); font-size:11px; letter-spacing:0.06em;">
                    AGENDA 0<?= $eIdx + 1 ?> &middot; <?= e(strtoupper($eDate)) ?>
                  </div>
                  <a href="<?= BASE_URL ?>events" class="text-white text-decoration-none fw-semibold d-block mb-1" style="font-size:15px;">
                    <?= e($eTitle) ?>
                  </a>
                  <div class="small" style="color:var(--ini-text-muted-light); font-size:12px;">
                    <?= e($evt['location'] ?? 'Indonesia') ?>
                  </div>
                </div>
                <div class="ini-te-tl-thumb">
                  <img src="<?= BASE_URL . e($eventThumbs[$eIdx % count($eventThumbs)]) ?>" alt="<?= e($eTitle) ?>" loading="lazy">
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Slide 1: Acute Stroke FAST Emergency Protocol -->
          <div class="ini-te-glass-panel" data-glass-panel="1">
            <div class="ini-te-timeline-list">
              <div class="ini-te-timeline-row">
                <div class="ini-te-node-col"><span class="ini-te-node-dot"></span></div>
                <div>
                  <div class="small fw-bold mb-1" style="color:var(--ini-accent-soft); font-size:11px;"><?= $isId ? 'TAHAP 01 · WAJAH (Se)' : 'SIGN 01 · FACE DROOPING (F)' ?></div>
                  <div class="text-white fw-semibold" style="font-size:15px;"><?= $isId ? 'Senyum Mencong Tiba-tiba' : 'Sudden Asymmetric Smile' ?></div>
                  <div class="small" style="color:var(--ini-text-muted-light); font-size:12px;"><?= $isId ? 'Satu sisi wajah melemah atau mati rasa saat diminta tersenyum.' : 'One side of the face droops or feels numb when smiling.' ?></div>
                </div>
                <div class="ini-te-tl-urgent-tile" style="background:rgba(21,101,192,0.55); border:1px solid rgba(96,165,250,0.45);">
                  <span style="font-size:20px; line-height:1;"><?= $isId ? 'Se' : 'F' ?></span>
                  <span style="font-size:10px; opacity:0.85;">FACE</span>
                </div>
              </div>

              <div class="ini-te-timeline-row">
                <div class="ini-te-node-col"><span class="ini-te-node-dot"></span></div>
                <div>
                  <div class="small fw-bold mb-1" style="color:var(--ini-accent-soft); font-size:11px;"><?= $isId ? 'TAHAP 02 · LENGAN (Ge)' : 'SIGN 02 · ARM WEAKNESS (A)' ?></div>
                  <div class="text-white fw-semibold" style="font-size:15px;"><?= $isId ? 'Gerak Lengan/Tungkai Melemah' : 'One Arm Drifts Downward' ?></div>
                  <div class="small" style="color:var(--ini-text-muted-light); font-size:12px;"><?= $isId ? 'Lengan atau kaki mendadak lemas sebelah saat diangkat.' : 'Weakness or numbness in one arm or leg upon lifting.' ?></div>
                </div>
                <div class="ini-te-tl-urgent-tile" style="background:rgba(21,101,192,0.55); border:1px solid rgba(96,165,250,0.45);">
                  <span style="font-size:20px; line-height:1;"><?= $isId ? 'Ge' : 'A' ?></span>
                  <span style="font-size:10px; opacity:0.85;">ARM</span>
                </div>
              </div>

              <div class="ini-te-timeline-row">
                <div class="ini-te-node-col"><span class="ini-te-node-dot"></span></div>
                <div>
                  <div class="small fw-bold mb-1" style="color:var(--ini-accent-soft); font-size:11px;"><?= $isId ? 'TAHAP 03 · BICARA (Ra)' : 'SIGN 03 · SPEECH SLURRED (S)' ?></div>
                  <div class="text-white fw-semibold" style="font-size:15px;"><?= $isId ? 'Bicara Pelo / Sulit Dipahami' : 'Slurred or Garbled Speech' ?></div>
                  <div class="small" style="color:var(--ini-text-muted-light); font-size:12px;"><?= $isId ? 'Mendadak tidak bisa merangkai kalimat atau memahami ucapan.' : 'Sudden difficulty speaking clearly or repeating simple phrases.' ?></div>
                </div>
                <div class="ini-te-tl-urgent-tile" style="background:rgba(21,101,192,0.55); border:1px solid rgba(96,165,250,0.45);">
                  <span style="font-size:20px; line-height:1;"><?= $isId ? 'Ra' : 'S' ?></span>
                  <span style="font-size:10px; opacity:0.85;">SPEECH</span>
                </div>
              </div>

              <div class="ini-te-timeline-row">
                <div class="ini-te-node-col"><span class="ini-te-node-dot is-urgent"></span></div>
                <div>
                  <div class="small fw-bold mb-1" style="color:#FCA5A5; font-size:11px;"><?= $isId ? 'DARURAT · KE RS!' : 'CRITICAL · TIME (T)' ?></div>
                  <div class="text-white fw-semibold" style="font-size:15px;"><?= $isId ? 'Segera ke IGD dalam 4.5 Jam!' : 'Rush to Stroke ER Within 4.5h' ?></div>
                  <div class="small" style="color:var(--ini-text-muted-light); font-size:12px;"><?= $isId ? 'Penanganan trombolisis cepat menekan risiko kecacatan permanen.' : 'Hyperacute intervention saves brain tissue and mobility.' ?></div>
                </div>
                <div class="ini-te-tl-urgent-tile">
                  <span style="font-size:18px; line-height:1;"><?= $isId ? 'Ke RS' : 'T' ?></span>
                  <span style="font-size:9.5px;">4.5h WINDOW</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script type="application/json" id="iniGlassSlidesData"><?= json_encode($glassSlidesMeta, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  </section>
<?php endif; ?>

  <?php
  $voiceCards = [
      [
          'num' => '01 · CME / SKP',
          'title_id' => 'Akreditasi SKP Kemenkes & IDI',
          'title_en' => 'Accredited CME & SKP Credits',
          'role_id' => 'Pendidikan Berkelanjutan Anggota',
          'role_en' => 'Continuing Medical Education',
          'quote_id' => '“Setiap simposium klinis dan lokakarya neurofisiologi INI terintegrasi langsung dengan kredit SKP Kemenkes RI dan IDI untuk pemenuhan kompetensi spesialis.”',
          'quote_en' => '“Every official INI clinical symposium and hands-on neuro-workshop integrates directly with Ministry of Health and IDI CME/SKP accreditation.”',
      ],
      [
          'num' => '02 · E-KTA QR',
          'title_id' => 'Kredensial Digital CR80 Ber-QR',
          'title_en' => 'QR-Verified Digital Credential',
          'role_id' => 'Autentikasi Rumah Sakit Nasional',
          'role_en' => 'Hospital & Registry Validation',
          'quote_id' => '“Rumah sakit dan institusi pendidikan dapat memvalidasi status keanggotaan aktif serta keaslian sertifikat ilmiah dokter secara instan tanpa login.”',
          'quote_en' => '“Hospitals and academic institutions can verify active neurologist membership and accredited workshop certificates instantaneously.”',
      ],
      [
          'num' => '03 · FELLOWSHIP',
          'title_id' => 'Hibah Riset & Akses Global',
          'title_en' => 'Global Fellowships & Grants',
          'role_id' => 'Singapura · Melbourne · Berlin',
          'role_en' => 'NNI · Unimelb · Charité Network',
          'quote_id' => '“Anggota memperoleh prioritas pengajuan hibah riset multi-senter dan pertukaran klinis di NNI Singapore, Melbourne Brain Centre, dan Charité Berlin.”',
          'quote_en' => '“Active members gain priority access to multi-site research grants and clinical attachments across NNI Singapore, Melbourne, and Berlin.”',
      ],
      [
          'num' => '04 · NETWORK',
          'title_id' => 'Direktori Peer 34+ Provinsi',
          'title_en' => '34+ Province Specialist Network',
          'role_id' => '1.200+ Klinisi & Peneliti Saraf',
          'role_en' => '1,200+ Clinicians & Scientists',
          'quote_id' => '“Terhubung langsung bersama sejawat neurologi, bedah saraf, peneliti dasar, dan peserta PPDS dari seluruh pusat layanan otak Nusantara.”',
          'quote_en' => '“Connect directly with clinical neurologists, neurosurgeons, biomedical researchers, and fellows across all 34+ Indonesian provinces.”',
      ],
  ];

  $homeFaqs = [
      ['num' => '01', 'q_id' => 'Siapa saja yang dapat mendaftar menjadi anggota INI?', 'q_en' => 'Who is eligible to apply for INI membership?', 'a_id' => 'Dokter Spesialis Neurologi/Bedah Saraf (Professional Member), peserta didik PPDS/Residen (Trainee Member), serta peneliti neurosains dan mahasiswa kedokteran (Affiliate/Student Member) dari seluruh Indonesia.', 'a_en' => 'Board-certified neurologists and neurosurgeons (Professional Member), neurology/neurosurgery residents (Trainee Member), as well as neuroscience researchers and medical students (Affiliate/Student Member).'],
      ['num' => '02', 'q_id' => 'Bagaimana cara verifikasi keaslian KTA dan sertifikat SKP secara publik?', 'q_en' => 'How can hospitals publicly verify KTA and SKP certificates?', 'a_id' => 'Masukkan nomor KTA atau kode sertifikat pada alat Verifikasi Kredensial di bawah (atau halaman /verify). Sistem memvalidasi status anggota, poin SKP Kemenkes/IDI, dan QR terenkripsi secara instan tanpa login.', 'a_en' => 'Enter the member ID or certificate code in the Credential Verification widget below (or /verify). The registry validates active membership, CME accreditation, and encrypted QR records instantly without login.'],
      ['num' => '03', 'q_id' => 'Apakah kegiatan simposium dan workshop INI terakreditasi SKP?', 'q_en' => 'Are INI symposiums and workshops officially SKP/CME accredited?', 'a_id' => 'Ya. Setiap simposium, webinar klinis, dan hands-on workshop resmi INI terintegrasi dengan kredit P2KB/SKP Kemenkes RI dan IDI.', 'a_en' => 'Yes. All official INI clinical symposiums, webinars, and hands-on workshops carry Ministry of Health & IDI CME/SKP credits.'],
      ['num' => '04', 'q_id' => 'Bagaimana akses pengajuan hibah riset nasional & fellowship internasional?', 'q_en' => 'How do members apply for research grants and global fellowships?', 'a_id' => 'Anggota aktif dapat mengajukan proposal melalui Portal Anggota pada menu Program & Hibah Riset untuk program pertukaran ke NNI Singapore, Melbourne Brain Centre, dan Charité Berlin.', 'a_en' => 'Active members can submit proposals through the Member Portal under Programs & Grants for clinical attachments at NNI Singapore, Melbourne Brain Centre, and Charité Berlin.'],
      ['num' => '05', 'q_id' => 'Apakah masyarakat umum dapat mengakses direktori dokter saraf & panduan stroke?', 'q_en' => 'Can the general public access the neurologist directory and stroke protocol?', 'a_id' => 'Tentu. Panduan darurat stroke SeGeRa Ke RS (FAST) serta pencarian dokter spesialis saraf terverifikasi terbuka gratis bagi seluruh masyarakat Indonesia.', 'a_en' => 'Yes. Public brain health guidance, the Act FAST emergency stroke protocol, and the verified neurologist directory are openly accessible to the public.'],
  ];
  ?>
  <!-- SECTION 5: ASYMMETRIC 36/64 PEEKING CAROUSEL + LEADERSHIP & FAQ -->
  <section class="ini-te-section" id="leadership-voices">
    <div class="ini-te-wrap">
      <div class="ini-te-peek-grid">
        <div class="ini-te-quote-mark-wrap" data-ini-reveal>
          <span class="ini-te-big-quote" aria-hidden="true">&ldquo;</span>
          <span class="ini-te-kicker"><?= $isId ? 'Sambutan Ketua Umum &amp; Hak Anggota' : "President's Welcome &amp; Privileges" ?></span>
          <h2 class="ini-te-h2" data-ini-split="lines">
            <?= $isId ? 'Kepemimpinan &amp; <span class="ini-te-accent">Nilai Anggota</span> INI' : 'Scientific <span class="ini-te-accent">Leadership</span> &amp; Value' ?>
          </h2>
          <p class="ini-te-bordered-copy">
            <?= $isId
              ? '“Membawa Neurosains Indonesia ke Panggung Ilmiah Dunia Demi Kualitas Hidup Bangsa yang Lebih Baik.”'
              : '“Elevating Indonesian Neuroscience to the Global Scientific Stage for a Healthier Society.”' ?>
          </p>

          <div class="ini-te-president-mini">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg" alt="dr. Irawan Satriotomo, Ph.D., BCMAS">
            <div class="flex-grow-1">
              <div class="fw-semibold text-white" style="font-size:14px;">dr. Irawan Satriotomo, Ph.D., BCMAS</div>
              <div class="small mb-2" style="color:var(--ini-text-muted-light); font-size:11.5px;">
                <?= $isId ? 'Ketua Umum INI &bull; Konsultan Stroke' : 'President &amp; Chairman &bull; Stroke Consultant' ?>
              </div>
              <div class="d-flex flex-wrap gap-3 align-items-center">
                <button type="button" id="iniOpenVisionModal" class="btn btn-sm p-0 border-0 bg-transparent ini-te-link" style="font-size:12px;">
                  <i class="bi bi-play-circle-fill" aria-hidden="true"></i>
                  <span><?= $isId ? 'Mandat Ilmiah' : 'Strategic Vision' ?></span>
                </button>
                <a href="<?= BASE_URL ?>leadership" class="ini-te-link" style="font-size:12px;">
                  <span><?= $isId ? 'Dewan Pimpinan' : 'Board Profile' ?></span>
                  <span aria-hidden="true">&rarr;</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div data-ini-reveal>
          <div class="ini-te-peek-carousel-wrap">
            <div class="swiper ini-te-peek-swiper">
              <div class="swiper-wrapper">
                <?php foreach ($voiceCards as $vc): ?>
                <div class="swiper-slide ini-te-peek-slide">
                  <div class="ini-te-voice-card">
                    <div>
                      <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="ini-te-outline-badge"><?= e($vc['num']) ?></span>
                        <span class="ini-te-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                      </div>
                      <h3 class="h6 fw-semibold text-white mb-2"><?= e($isId ? $vc['title_id'] : $vc['title_en']) ?></h3>
                      <p class="small mb-0" style="color:var(--ini-text-muted-light); line-height:1.6;">
                        <?= e($isId ? $vc['quote_id'] : $vc['quote_en']) ?>
                      </p>
                    </div>
                    <div class="pt-3 border-top border-white border-opacity-10 d-flex align-items-center justify-content-between gap-2">
                      <span class="small fw-semibold" style="color:var(--ini-accent-soft); font-size:11.5px;">
                        <?= e($isId ? $vc['role_id'] : $vc['role_en']) ?>
                      </span>
                      <a href="<?= BASE_URL ?>membership" class="ini-te-link" style="font-size:12px;">
                        <span><?= $isId ? 'Detail' : 'Join' ?></span>
                        <span aria-hidden="true">&rarr;</span>
                      </a>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="d-flex align-items-center justify-content-between mt-3">
            <span class="small" style="color:var(--ini-text-muted-light);"><?= $isId ? 'Geser untuk melihat semua hak istimewa anggota' : 'Swipe or step through INI member privileges' ?></span>
            <div class="ini-te-pager-controls">
              <button type="button" class="ini-te-sq-arrow" id="iniPeekPrev" aria-label="<?= $isId ? 'Kartu sebelumnya' : 'Previous card' ?>">&larr;</button>
              <button type="button" class="ini-te-sq-arrow" id="iniPeekNext" aria-label="<?= $isId ? 'Kartu berikutnya' : 'Next card' ?>">&rarr;</button>
            </div>
          </div>
        </div>
      </div>

      <?php if ($showCta): ?>
      <div class="ini-te-faq-grid" data-ini-reveal>
        <div>
          <span class="ini-te-kicker">FAQ &amp; KEANGGOTAAN</span>
          <h3 class="h3 fw-bold text-white mb-3" style="letter-spacing:-0.025em;">
            <?= $isId ? 'Pertanyaan Umum <span class="ini-te-accent">Seputar INI</span>' : 'Frequently Asked <span class="ini-te-accent">Questions</span>' ?>
          </h3>
          <p class="ini-te-subcopy mb-4">
            <?= $isId
              ? 'Panduan singkat pendaftaran anggota baru, perolehan poin SKP Kemenkes/IDI, pengajuan hibah riset, dan layanan publik.'
              : 'Concise guidance on membership eligibility, Ministry of Health/IDI CME accrual, research fellowships, and public directory lookup.' ?>
          </p>
          <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-primary">
            <span><?= $isId ? 'Daftar Keanggotaan' : 'Apply for Membership' ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <div>
          <?php foreach ($homeFaqs as $fIdx => $faq): ?>
          <div class="ini-faq-item<?= $fIdx === 0 ? ' is-open' : '' ?>">
            <button type="button" class="ini-faq-toggle" aria-expanded="<?= $fIdx === 0 ? 'true' : 'false' ?>">
              <span class="ini-faq-q-left">
                <span class="ini-faq-num"><?= e($faq['num']) ?></span>
                <span class="ini-faq-q-text"><?= e($isId ? $faq['q_id'] : $faq['q_en']) ?></span>
              </span>
              <span class="ini-faq-plus" aria-hidden="true"><?= $fIdx === 0 ? '−' : '+' ?></span>
            </button>
            <div class="ini-faq-answer-wrap">
              <div class="ini-faq-answer-inner">
                <div class="ini-faq-answer-body"><?= e($isId ? $faq['a_id'] : $faq['a_en']) ?></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- SECTION 6: 50/50 EXPERIENCE PHOTO + 4 KPI COUNT-UP + NEUROLOGIST FINDER & CREDENTIAL VERIFY -->
  <section class="ini-te-section" id="public-services">
    <div class="ini-te-wrap">
      <div class="ini-te-exp-grid">
        <div class="ini-te-exp-photo" data-ini-reveal>
          <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="<?= $isId ? 'Laboratorium Riset Neurosains INI' : 'INI Neuroscience Research Laboratory' ?>" loading="lazy">
        </div>

        <div data-ini-reveal>
          <span class="ini-te-kicker"><?= $isId ? 'Tentang Indonesia Neuroscience Institute' : 'Experience &amp; National Reach' ?></span>
          <h2 class="ini-te-h2" data-ini-split="lines">
            <?= $isId ? 'Berakar pada <span class="ini-te-accent">Riset &amp; Dampak</span> Klinis' : 'Built on <span class="ini-te-accent">Clinical Science</span> &amp; Trust' ?>
          </h2>
          <p class="ini-te-bordered-copy">
            <?= $isId
              ? 'Bersama aliansi internasional termasuk World Stroke Organization, NNI Singapore, Melbourne Brain Centre, dan Charité Berlin, INI mempercepat transfer keilmuan intervensi saraf di rumah sakit rujukan nasional.'
              : 'Alongside global alliances including the World Stroke Organization, NNI Singapore, Melbourne Brain Centre, and Charité Berlin, INI elevates clinical neurology standards nationwide.' ?>
          </p>

          <?php if ($showStats): ?>
          <div class="ini-te-kpi-row" data-ini-stagger>
            <div data-ini-stagger-item>
              <div class="ini-te-kpi-num is-accent" data-ini-count data-target="1200" data-comma="1" data-suffix="+">1,200+</div>
              <div class="ini-te-kpi-label"><?= $isId ? 'Anggota Aktif' : 'Active Members' ?></div>
            </div>
            <div data-ini-stagger-item>
              <div class="ini-te-kpi-num" data-ini-count data-target="34" data-comma="0" data-suffix="+">34+</div>
              <div class="ini-te-kpi-label"><?= $isId ? 'Provinsi Terhubung' : 'Provinces' ?></div>
            </div>
            <div data-ini-stagger-item>
              <div class="ini-te-kpi-num is-accent" data-ini-count data-target="150" data-comma="0" data-suffix="+">150+</div>
              <div class="ini-te-kpi-label"><?= $isId ? 'Agenda Ilmiah' : 'CME Events' ?></div>
            </div>
            <div data-ini-stagger-item>
              <div class="ini-te-kpi-num" data-ini-count data-target="500" data-comma="0" data-suffix="+">500+</div>
              <div class="ini-te-kpi-label"><?= $isId ? 'Publikasi Ilmiah' : 'Publications' ?></div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Unified Public Utilities: Specialist Finder + Credential Verification -->
      <div class="ini-te-tools-grid" data-ini-reveal>
        <div class="ini-te-tool-panel">
          <div>
            <span class="ini-te-kicker"><?= $isId ? 'Direktori Masyarakat' : 'Public Specialist Directory' ?></span>
            <h3 class="h4 fw-bold text-white mb-2" style="letter-spacing:-0.02em;">
              <?= $isId ? 'Cari Dokter Spesialis <span class="ini-te-accent">Saraf</span> Terdekat' : 'Find a Verified <span class="ini-te-accent">Neurologist</span>' ?>
            </h3>
            <p class="ini-te-subcopy small mb-4">
              <?= $isId
                ? 'Telusuri dokter spesialis neurologi terakreditasi dan rumah sakit pusat layanan saraf berdasarkan wilayah & peminatan.'
                : 'Search accredited clinical neurologists and referral brain centers by province and clinical subspecialty.' ?>
            </p>
            <form action="<?= BASE_URL ?>leadership" method="GET">
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label for="homeRegionSelect" class="form-label small fw-semibold mb-1" style="color:var(--ini-accent-soft); font-size:11px; letter-spacing:0.06em;">
                    <?= $isId ? 'PROVINSI / WILAYAH' : 'PROVINCE / REGION' ?>
                  </label>
                  <select id="homeRegionSelect" name="region" class="ini-select-arch">
                    <option value=""><?= $isId ? 'Semua Wilayah (38 Provinsi)' : 'All Indonesia (38 Provinces)' ?></option>
                    <option value="dki"><?= $isId ? 'DKI Jakarta &amp; Bodetabek' : 'DKI Jakarta &amp; Greater Area' ?></option>
                    <option value="jabar"><?= $isId ? 'Jawa Barat (Bandung, Bogor)' : 'West Java (Bandung, Bogor)' ?></option>
                    <option value="jateng"><?= $isId ? 'Jawa Tengah &amp; Yogyakarta' : 'Central Java &amp; Yogyakarta' ?></option>
                    <option value="jatim"><?= $isId ? 'Jawa Timur (Surabaya, Malang)' : 'East Java (Surabaya, Malang)' ?></option>
                    <option value="sumatera"><?= $isId ? 'Sumatera (Medan, Palembang)' : 'Sumatra (Medan, Palembang)' ?></option>
                    <option value="sulawesi"><?= $isId ? 'Sulawesi &amp; Indonesia Timur' : 'Sulawesi &amp; Eastern Indonesia' ?></option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="homeSubspecialtySelect" class="form-label small fw-semibold mb-1" style="color:var(--ini-accent-soft); font-size:11px; letter-spacing:0.06em;">
                    <?= $isId ? 'PEMINATAN KLINIS' : 'CLINICAL SUBSPECIALTY' ?>
                  </label>
                  <select id="homeSubspecialtySelect" name="subspecialty" class="ini-select-arch">
                    <option value=""><?= $isId ? 'Semua Peminatan Saraf' : 'All Subspecialties' ?></option>
                    <option value="stroke"><?= $isId ? 'Stroke &amp; Neurovaskular' : 'Stroke &amp; Neurovascular' ?></option>
                    <option value="epilepsy"><?= $isId ? 'Epilepsi &amp; Kejang' : 'Epilepsy &amp; Seizures' ?></option>
                    <option value="pediatric"><?= $isId ? 'Neurologi Anak' : 'Pediatric Neurology' ?></option>
                    <option value="headache"><?= $isId ? 'Nyeri Kepala &amp; Vertigo' : 'Headache &amp; Vertigo' ?></option>
                    <option value="movement"><?= $isId ? 'Parkinson &amp; Gerak' : 'Parkinson &amp; Movement Disorders' ?></option>
                  </select>
                </div>
              </div>
              <button type="submit" class="ini-te-btn ini-te-btn-primary w-100">
                <span><?= $isId ? 'Cari Dokter Terverifikasi' : 'Search Verified Neurologists' ?></span>
                <span class="ini-arrow" aria-hidden="true">&rarr;</span>
              </button>
            </form>
          </div>
          <div class="small pt-3 mt-4 border-top border-white border-opacity-10" style="color:var(--ini-text-muted-light); font-size:12px;">
            <?= $isId ? 'Terhubung langsung dengan jejaring rumah sakit pendidikan rujukan nasional.' : 'Connected directly with academic referral hospitals nationwide.' ?>
          </div>
        </div>

        <div class="ini-te-tool-panel">
          <div>
            <span class="ini-te-kicker"><?= $isId ? 'Pangkalan Data Resmi' : 'Official Public Registry' ?></span>
            <h3 class="h4 fw-bold text-white mb-2" style="letter-spacing:-0.02em;">
              <?= $isId ? 'Verifikasi <span class="ini-te-accent">KTA &amp; Sertifikat</span> Publik' : 'Public <span class="ini-te-accent">Credential</span> Verification' ?>
            </h3>
            <p class="ini-te-subcopy small mb-0">
              <?= $isId
                ? 'Validasi keaslian nomor anggota dokter serta sertifikat simposium ber-SKP secara instan tanpa perlu login.'
                : 'Authenticate official INI neurologist member IDs and Ministry of Health / IDI CME certificates instantaneously.' ?>
            </p>
          </div>

          <div class="ini-verify-box">
            <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
              <span class="fw-semibold" style="color:var(--ini-deep-navy); font-size:13.5px;">
                <?= $isId ? 'Pencarian Kredensial Langsung' : 'Instant Credential Lookup' ?>
              </span>
              <span class="small fw-bold" style="color:var(--ini-blue); font-size:10px; letter-spacing:0.08em;">PUBLIC REGISTRY</span>
            </div>

            <form action="<?= BASE_URL ?>verify" method="GET" id="homeVerifyForm">
              <label for="homeVerifyInput" class="form-label small fw-semibold text-secondary mb-1" style="font-size:11px;">
                <?= $isId ? 'NOMOR KTA ATAU KODE SERTIFIKAT' : 'MEMBER ID (KTA) OR CERTIFICATE CODE' ?>
              </label>
              <div class="input-group mb-2">
                <input type="text" id="homeVerifyInput" name="cert" class="form-control fw-semibold" style="color:var(--ini-deep-navy); font-size:13px;" placeholder="<?= $isId ? 'Contoh: INI-2024-0156' : 'E.g., INI-2024-0156' ?>" required>
                <button type="submit" class="btn fw-semibold px-3 text-white" style="background:var(--ini-blue); font-size:13px;">
                  <?= $isId ? 'Periksa' : 'Check' ?>
                </button>
              </div>
            </form>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
              <div>
                <span class="text-muted small me-1" style="font-size:11px;"><?= $isId ? 'Sampel:' : 'Sample:' ?></span>
                <button type="button" class="btn btn-sm btn-link p-0 me-2 text-decoration-underline" style="color:var(--ini-navy); font-size:11px; font-family:monospace;" onclick="testHomeVerify('INI-2024-0156')">INI-2024-0156</button>
                <button type="button" class="btn btn-sm btn-link p-0 text-decoration-underline" style="color:var(--ini-navy); font-size:11px; font-family:monospace;" onclick="testHomeVerify('INI-CERT-2025-00412')">INI-CERT-2025-00412</button>
              </div>
              <a href="<?= BASE_URL ?>verify" class="small fw-semibold text-decoration-none" style="color:var(--ini-blue); font-size:11.5px;">
                <?= $isId ? 'Portal Lengkap &rarr;' : 'Full Portal &rarr;' ?>
              </a>
            </div>

            <div id="homeVerifyResult" style="display:none; border-radius:6px; padding:10px; margin-top:10px; font-size:12px;"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

<script>
function testHomeVerify(code) {
  var input = document.getElementById('homeVerifyInput');
  if (input) {
    input.value = code;
    fetchLiveVerify(code);
  }
}

document.getElementById('homeVerifyForm')?.addEventListener('submit', function(e) {
  var input = document.getElementById('homeVerifyInput');
  var code = input ? input.value.trim() : '';
  if (!code) return;
  e.preventDefault();
  fetchLiveVerify(code);
});

function fetchLiveVerify(code) {
  var resBox = document.getElementById('homeVerifyResult');
  if (!resBox) return;
  resBox.style.display = 'block';
  resBox.style.background = '#F6FAFF';
  resBox.style.border = '1px solid #CBD5E1';
  resBox.innerHTML = '<div class="text-center py-2 text-muted"><span class="spinner-border spinner-border-sm me-2"></span><?= $isId ? "Memeriksa ke pangkalan data resmi..." : "Verifying with national registry..." ?></div>';

  fetch('<?= BASE_URL ?>verify.php?cert=' + encodeURIComponent(code) + '&ajax=1')
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.isValid) {
        resBox.style.background = '#ECFDF5';
        resBox.style.border = '1.5px solid #10B981';
        var detailHtml = '';
        if (data.type === 'card') {
          detailHtml = `
            <div class="d-flex align-items-center gap-2 mb-1 text-success fw-bold">
              <i class="bi bi-check-circle-fill"></i> <span><?= $isId ? "KTA DOKTER AKTIF & RESMI" : "ACTIVE & VALID MEMBER CREDENTIAL" ?></span>
            </div>
            <div class="fw-bold text-navy" style="font-size:13px;">${data.data.full_name || '-'}</div>
            <div class="text-secondary small">${data.data.institution || '-'} &bull; <strong class="text-primary">${data.data.tier_name_en || 'Member'}</strong></div>
            <div class="mt-2 pt-2 border-top border-success-subtle d-flex justify-content-between align-items-center">
              <span class="text-muted small">No: <strong class="font-monospace">${data.data.member_number}</strong></span>
              <a href="<?= BASE_URL ?>verify?cert=${encodeURIComponent(code)}" class="btn btn-success btn-sm py-0 px-2 fw-bold" style="font-size:11px;"><?= $isId ? "Lihat Sertifikat &rarr;" : "View Certificate &rarr;" ?></a>
            </div>
          `;
        } else {
          detailHtml = `
            <div class="d-flex align-items-center gap-2 mb-1 text-success fw-bold">
              <i class="bi bi-check-circle-fill"></i> <span><?= $isId ? "SERTIFIKAT RESMI TERVERIFIKASI" : "VALID & ACCREDITED CERTIFICATE" ?></span>
            </div>
            <div class="fw-bold text-navy" style="font-size:13px;">${data.data.recipient_name || data.data.user_name || '-'}</div>
            <div class="text-secondary small">${data.data.event_title_id || data.data.event_title_en || data.data.title_en || '-'}</div>
            <div class="mt-2 pt-2 border-top border-success-subtle d-flex justify-content-between align-items-center">
              <span class="badge bg-primary text-white">${data.data.cme_points || '6'} SKP CME</span>
              <a href="<?= BASE_URL ?>verify?cert=${encodeURIComponent(code)}" class="btn btn-success btn-sm py-0 px-2 fw-bold" style="font-size:11px;"><?= $isId ? "Lihat Sertifikat &rarr;" : "View Certificate &rarr;" ?></a>
            </div>
          `;
        }
        resBox.innerHTML = detailHtml;
      } else {
        resBox.style.background = '#FEF2F2';
        resBox.style.border = '1.5px solid #EF4444';
        resBox.innerHTML = `
          <div class="text-danger fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i><?= $isId ? "Kredensial Tidak Ditemukan" : "Credential Not Found" ?></div>
          <div class="text-danger small"><?= $isId ? "Kode tidak tercatat dalam database resmi INI." : "Code is not registered in the official INI database." ?></div>
        `;
      }
    })
    .catch(function() {
      window.location.href = '<?= BASE_URL ?>verify.php?cert=' + encodeURIComponent(code);
    });
}
</script>

  <!-- SECTION 7: PARTNERS BAR + PRE-FOOTER CTA & WHITE-INPUT DIGEST -->
  <section>
    <?php if ($showPartners): ?>
    <?php
    $partnersList = [
        ['name' => 'Universitas Indonesia (FKUI)', 'logo' => 'assets/images/partners/ui.svg', 'category' => $isId ? 'Akademik & RS Pendidikan' : 'Academic & Teaching Hospital', 'url' => 'https://fk.ui.ac.id'],
        ['name' => 'Kementerian Kesehatan Republik Indonesia', 'logo' => 'assets/images/partners/kemenkes.svg', 'category' => $isId ? 'Regulator & SATUSEHAT' : 'Ministry of Health & SATUSEHAT', 'url' => 'https://kemkes.go.id'],
        ['name' => 'PERDOSNI (Perhimpunan Spesialis Saraf)', 'logo' => 'assets/images/partners/perdosni.svg', 'category' => $isId ? 'Organisasi Profesi Spesialis' : 'Indonesian Neurological Association', 'url' => 'https://perdosni.id'],
        ['name' => 'World Health Organization (WHO)', 'logo' => 'assets/images/partners/who.svg', 'category' => $isId ? 'Badan Kesehatan Dunia PBB' : 'United Nations Health Agency', 'url' => 'https://who.int'],
        ['name' => 'World Stroke Organization (WSO)', 'logo' => 'assets/images/partners/wso.svg', 'category' => 'Global Stroke Alliance', 'url' => 'https://world-stroke.org'],
        ['name' => 'The University of Melbourne', 'logo' => 'assets/images/partners/unimelb.svg', 'category' => 'Melbourne Brain Centre', 'url' => 'https://unimelb.edu.au'],
        ['name' => 'National University of Singapore (NUS)', 'logo' => 'assets/images/partners/nus.svg', 'category' => 'Yong Loo Lin Medicine', 'url' => 'https://nus.edu.sg'],
        ['name' => 'Badan Riset & Inovasi Nasional (BRIN)', 'logo' => 'assets/images/partners/brin.svg', 'category' => $isId ? 'Konsorsium Riset Nasional' : 'National Research Agency', 'url' => 'https://brin.go.id'],
        ['name' => 'National Neuroscience Institute (NNI Singapore)', 'logo' => 'assets/images/partners/nni.svg', 'category' => $isId ? 'Pusat Neurosains Regional' : 'Regional Neuroscience Center', 'url' => 'https://nni.com.sg'],
        ['name' => 'RSUPN Dr. Cipto Mangunkusumo (RSCM)', 'logo' => 'assets/images/partners/rscm.svg', 'category' => $isId ? 'Rumah Sakit Pendidikan Utama' : 'National Referral Hospital', 'url' => 'https://rscm.co.id'],
        ['name' => 'RS Pusat Otak Nasional (RSPON) Mahar Mardjono', 'logo' => 'assets/images/partners/rspon.svg', 'category' => $isId ? 'Pusat Rujukan Nasional Saraf' : 'National Brain Center Hospital', 'url' => 'https://rspon.co.id'],
        ['name' => 'Charité – Universitätsmedizin Berlin', 'logo' => 'assets/images/partners/charite.svg', 'category' => $isId ? 'Pusat Medis Universitas Jerman' : 'German University Medical Center', 'url' => 'https://charite.de'],
        ['name' => 'Wellcome Trust', 'logo' => 'assets/images/partners/wellcome.svg', 'category' => 'Global Research Trust', 'url' => 'https://wellcome.org'],
    ];
    ?>
    <div class="ini-te-wrap">
      <div class="ini-te-partners-card" data-ini-reveal>
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3 mb-4">
          <div>
            <span class="small fw-bold text-uppercase d-block mb-1" style="color:var(--ini-blue); font-size:11px; letter-spacing:0.12em;">
              <?= $isId ? 'Mitra &amp; Aliansi Global Kami' : 'Our Partners &amp; Global Alliances' ?>
            </span>
            <h2 class="h4 fw-bold mb-0" style="color:var(--ini-deep-navy); letter-spacing:-0.02em;">
              <?= $isId ? 'Bekerja Sama Demi Kesehatan Otak Nusantara' : 'In Collaboration for a Healthier Brain' ?>
            </h2>
          </div>
          <a href="<?= BASE_URL ?>leadership#governance" class="small fw-semibold text-decoration-none" style="color:var(--ini-navy);">
            <?= $isId ? 'Lihat Semua Mitra &rarr;' : 'View All Partners &rarr;' ?>
          </a>
        </div>

        <div class="swiper ini-partner-swiper">
          <div class="swiper-wrapper">
            <?php foreach ($partnersList as $p): ?>
            <div class="swiper-slide ini-partner-slide">
              <a href="<?= e($p['url']) ?>" target="_blank" rel="noopener noreferrer" class="ini-partner-logo-link" title="<?= e($p['name']) ?> (<?= e($p['category']) ?>)">
                <img src="<?= BASE_URL . e($p['logo']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
              </a>
              <span class="ini-partner-sq-dot" aria-hidden="true"></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="ini-carousel-footer">
          <div class="ini-progress-track" aria-hidden="true">
            <div class="ini-progress-fill" id="iniPartnerProgress"></div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="ini-sq-btn-light" id="iniPartnerPrev" aria-label="<?= $isId ? 'Mitra sebelumnya' : 'Previous partners' ?>">&larr;</button>
            <button type="button" class="ini-sq-btn-light" id="iniPartnerNext" aria-label="<?= $isId ? 'Mitra berikutnya' : 'Next partners' ?>">&rarr;</button>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="ini-te-prefooter" data-ini-reveal>
      <div class="ini-te-wrap">
        <div class="ini-te-cta-row">
          <div>
            <span class="ini-te-kicker"><?= $isId ? 'Kolaborasi &amp; Keanggotaan INI' : 'Membership &amp; Collaboration' ?></span>
            <h2 class="ini-te-h2 mb-0" data-ini-split="lines">
              <?= $isId ? 'Siap Memajukan <span class="ini-te-accent">Neurosains</span> Bersama?' : 'Ready to Advance <span class="ini-te-accent">Brain Science</span>?' ?>
            </h2>
          </div>
          <div class="d-flex flex-wrap gap-3">
            <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-primary">
              <span><?= $isId ? 'Daftar Keanggotaan' : 'Get Started' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </a>
            <a href="<?= BASE_URL ?>contact" class="ini-te-btn ini-te-btn-ghost">
              <span><?= $isId ? 'Hubungi Kami' : 'Contact Us' ?></span>
            </a>
          </div>
        </div>

        <div class="ini-te-digest-grid">
          <div>
            <div class="h5 fw-bold text-white mb-1">
              <?= $isId ? 'Berlangganan Buletin Mingguan Neurosains INI' : 'Subscribe to our weekly digest' ?>
            </div>
            <p class="ini-te-subcopy small mb-0">
              <?= $isId
                ? 'Rangkuman riset ilmiah terbaru, jadwal simposium ber-SKP, dan info fellowship ke kotak masuk Anda.'
                : 'Peer-reviewed research summaries, CME schedules, and international fellowship alerts directly to your inbox.' ?>
            </p>
          </div>
          <div>
            <form id="iniDigestForm" class="ini-newsletter-form" data-success-msg="<?= e($isId ? 'Terima kasih! Anda telah berlangganan buletin ilmiah INI.' : 'Thank you! You are subscribed to the INI Weekly Neuroscience Digest.') ?>">
              <label for="iniDigestEmail" class="visually-hidden"><?= $isId ? 'Alamat Email' : 'Email Address' ?></label>
              <input id="iniDigestEmail" type="email" placeholder="<?= $isId ? 'Masukkan alamat email Anda...' : 'Enter your email' ?>" required>
              <button type="submit" class="ini-te-btn ini-te-btn-primary" style="border-radius:0;">
                <span><?= $isId ? 'Berlangganan' : 'Subscribe' ?></span>
                <span class="ini-arrow" aria-hidden="true">&rarr;</span>
              </button>
            </form>
            <div id="iniDigestFeedback" class="ini-newsletter-feedback" role="status" aria-live="polite"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- President Scientific Mandate Quick Modal -->
  <div id="iniVisionModal" class="ini-vision-modal" role="dialog" aria-modal="true" aria-labelledby="iniVisionTitle" aria-hidden="true">
    <div class="ini-vision-dialog">
      <button type="button" class="ini-vision-close" id="iniCloseVisionModal" aria-label="<?= $isId ? 'Tutup dialog' : 'Close dialog' ?>">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </button>
      <span class="small fw-bold text-uppercase d-block mb-1" style="color:var(--ini-blue); font-size:11px; letter-spacing:0.12em;">
        <?= $isId ? 'Visi Strategis INI' : 'INI Strategic Mandate' ?>
      </span>
      <h3 id="iniVisionTitle" class="h4 fw-bold mb-3" style="color:var(--ini-deep-navy); letter-spacing:-0.02em;">
        dr. Irawan Satriotomo, Ph.D., BCMAS
      </h3>
      <p class="small mb-4" style="color:#475569; font-size:14.5px; line-height:1.65;">
        <?= $isId
          ? 'Indonesia Neuroscience Institute menyatukan kolaborasi riset multidisiplin, pendidikan kedokteran berkelanjutan ber-SKP Kemenkes &amp; IDI, serta aliansi internasional guna memperkuat penanganan gangguan saraf dan stroke dari hulu ke hilir.'
          : 'The Indonesia Neuroscience Institute unites multidisciplinary research, Ministry of Health &amp; IDI-accredited CME education, and global academic alliances to elevate neurological care and hyperacute stroke outcomes across Indonesia.' ?>
      </p>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL ?>leadership" class="ini-te-btn ini-te-btn-primary">
          <span><?= $isId ? 'Profil Dewan Pimpinan' : 'View Executive Board' ?></span>
          <span class="ini-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a href="<?= BASE_URL ?>about" class="ini-te-btn" style="background:var(--ini-light-blue); color:var(--ini-deep-navy) !important;">
          <span><?= $isId ? 'Visi &amp; Tata Kelola' : 'Vision &amp; Governance' ?></span>
        </a>
      </div>
    </div>
  </div>

</div>
