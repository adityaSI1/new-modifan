<?php
/**
 * View: Science, Publications & Clinical Guidelines (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var string $pageTitle
 * @var array $featuredPublication
 * @var array $morePublications
 * @var array $guidelines
 * @var string $searchQ
 * @var array $cmeCourses
 */
$isId = ($current_lang ?? 'en') === 'id';

$displayGuidelines = !empty($guidelines) ? $guidelines : [
    ['version' => 'EDISI 2025', 'file_size' => '3.2 MB', 'title' => 'PPK Tata Laksana Stroke Iskemik Hiperakut & Trombektomi Mekanik', 'title_en' => 'Hyperacute Ischemic Stroke & Mechanical Thrombectomy PPK', 'summary' => 'Pedoman konsensus nasional indikasi rtPA intravena, jendela trombektomi 6–24 jam, dan manajemen neuro-ICU.', 'summary_en' => 'National consensus protocol on IV rtPA indications, 6–24h thrombectomy window & neuro-ICU care.', 'committee' => 'Komite Stroke INI'],
    ['version' => 'KONSENSUS', 'file_size' => '2.8 MB', 'title' => 'Tata Laksana Status Epileptikus Refrakter & Video-EEG Telemetry', 'title_en' => 'Refractory Status Epilepticus & Video-EEG Telemetry', 'summary' => 'Algoritma terapi lini pertama hingga ketiga dan pemantauan EEG kontinu di unit intensif.', 'summary_en' => 'Stepwise anti-seizure treatment algorithms and continuous ICU EEG monitoring protocols.', 'committee' => 'Pokdi Epilepsi INI'],
    ['version' => 'TERBARU', 'file_size' => '2.4 MB', 'title' => 'Pedoman Neurotrauma & Monitoring Tekanan Intrakranial (ICP)', 'title_en' => 'Neurotrauma & Intracranial Pressure (ICP) Monitoring', 'summary' => 'Protokol stabilisasi gawat darurat cedera otak traumatik derajat sedang–berat.', 'summary_en' => 'Emergency stabilization and critical monitoring protocols for traumatic brain injury.', 'committee' => 'Pokdi Neurotrauma'],
];
$pubThumbs = ['assets/images/program_fellowship.jpg', 'assets/images/program_microscope.jpg', 'assets/images/news_hero_banner.png'];
?>
<div class="home-arch ini-subpage">

  <!-- 1. Atmospheric Subpage Hero -->
  <section class="ini-te-subhero">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-breadcrumbs">
        <a href="<?= BASE_URL ?>"><?= $isId ? 'Beranda' : 'Home' ?></a>
        <span>/</span>
        <span><?= $isId ? 'Sains &amp; Edukasi' : 'Science &amp; Education' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? '<span class="ini-te-accent">Sains</span>, Jurnal &amp; Edukasi Klinis' : '<span class="ini-te-accent">Science</span>, Journals &amp; Education' ?>
      </h1>
      <p class="ini-te-bordered-copy mb-4">
        <?= $isId
          ? 'Akses publikasi neurosains peer-reviewed, pedoman praktik klinis (PPK), kursus edX ber-SKP Kemenkes &amp; IDI, dan modul pembelajaran kedokteran saraf.'
          : 'Explore peer-reviewed Indonesian neuroscience journals, official clinical practice guidelines (PPK), and accredited CME academy courses.' ?>
      </p>
      <div class="ini-te-hero-actions">
        <a href="#explore-resources" class="ini-te-btn ini-te-btn-primary">
          <span><?= $isId ? 'Jelajahi Sumber Daya' : 'Explore Resources' ?></span>
          <span class="ini-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a href="#cme" class="ini-te-btn ini-te-btn-ghost">
          <span><?= $isId ? 'Dokumen PPK &amp; CME' : 'PPK Guidelines &amp; CME' ?></span>
        </a>
      </div>
    </div>
  </section>

  <!-- Sticky Subnav -->
  <div class="ini-te-subnav-bar">
    <div class="ini-te-wrap">
      <div class="ini-te-subnav-pills">
        <a href="#search-section" class="ini-te-subnav-link is-active"><?= $isId ? 'Pencarian' : 'Search' ?></a>
        <a href="#explore-resources" class="ini-te-subnav-link"><?= $isId ? 'Repositori' : 'Resources' ?></a>
        <a href="#cme" class="ini-te-subnav-link"><?= $isId ? 'Pedoman PPK' : 'PPK Guidelines' ?></a>
        <a href="#cme-academy" class="ini-te-subnav-link">CME Academy</a>
        <a href="#continuing-education" class="ini-te-subnav-link"><?= $isId ? 'Edukasi Anggota' : 'Continuing Ed' ?></a>
      </div>
    </div>
  </div>

  <!-- 2. Search Card + Featured & Related Publications -->
  <section class="ini-te-section pt-4">
    <div class="ini-te-wrap">

      <!-- Search Card (Fixed missing quote!) -->
      <div class="ini-te-filter-bar" id="search-section" data-ini-reveal>
        <form action="<?= BASE_URL ?>science-education#search-section" method="GET" class="row g-2 align-items-center mb-3">
          <div class="col-12 col-lg-5">
            <input type="text" name="q" value="<?= e($searchQ) ?>" class="ini-te-input" placeholder="<?= $isId ? 'Cari judul publikasi, penulis, atau topik neurologi...' : 'Search by keyword, topic, author, or resource...' ?>">
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <select name="type" class="ini-select-arch">
              <option value=""><?= $isId ? 'Semua Konten Ilmiah' : 'All Content' ?></option>
              <option value="publications"><?= $isId ? 'Publikasi Jurnal' : 'Publications' ?></option>
              <option value="guidelines"><?= $isId ? 'Panduan Klinis (PPK)' : 'Clinical Guidelines' ?></option>
              <option value="videos"><?= $isId ? 'Video Edukasi' : 'Educational Videos' ?></option>
              <option value="learning"><?= $isId ? 'Modul Belajar CME' : 'Learning Modules' ?></option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-lg-3 d-flex gap-2">
            <button type="submit" class="ini-te-btn ini-te-btn-primary w-100 py-2">
              <i class="bi bi-search" aria-hidden="true"></i>
              <span><?= $isId ? 'Cari' : 'Search' ?></span>
            </button>
            <?php if (!empty($searchQ)): ?>
              <a href="<?= BASE_URL ?>science-education#search-section" class="ini-te-btn ini-te-btn-ghost py-2 px-3">Reset</a>
            <?php endif; ?>
          </div>
        </form>

        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="small fw-semibold me-1" style="color:var(--ini-text-muted-light); font-size:12px;"><?= $isId ? 'Topik populer:' : 'Popular topics:' ?></span>
          <?php foreach (["Alzheimer's" => 'Alzheimer', 'Stroke' => 'Stroke', 'Neuroimaging' => 'Neuroimaging', 'Epilepsy' => 'Epilepsy', 'Brain Health' => 'Brain+Health', 'Neurorehabilitation' => 'Neurorehabilitation'] as $lbl => $qVal): ?>
            <a href="<?= BASE_URL ?>science-education?q=<?= $qVal ?>#search-section" class="ini-te-outline-badge text-decoration-none"><?= e($lbl) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Featured Journal Publication + Related Papers -->
      <div class="row g-4 align-items-stretch mb-5">
        <div class="col-12 col-lg-7" data-ini-reveal>
          <div class="ini-te-panel-glass h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <span class="ini-te-kicker mb-0"><?= $isId ? 'PUBLIKASI UNGGULAN' : 'FEATURED PUBLICATION' ?></span>
                <span class="ini-te-outline-badge">RESEARCH ARTICLE</span>
              </div>

              <div class="row g-4 align-items-start">
                <div class="col-12 col-sm-auto">
                  <div style="width:140px; border-radius:10px; padding:16px; background:linear-gradient(155deg, #082B5A, #1565C0); border:1px solid rgba(255,255,255,0.28); color:#FFFFFF;">
                    <div style="font-size:8.5px; font-weight:700; letter-spacing:0.1em; opacity:0.8;">OFFICIAL JOURNAL</div>
                    <div class="fw-bold mt-1 mb-3" style="font-size:12px; line-height:1.3;"><?= e($featuredPublication['journal_name'] ?? 'Journal of Neuroscience in Indonesia') ?></div>
                    <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Seal" style="width:36px; height:36px; filter:brightness(0) invert(1); margin-bottom:14px;">
                    <div style="font-size:10px; opacity:0.85;"><?= e($featuredPublication['volume_issue'] ?? 'Vol. 5 No. 1') ?></div>
                  </div>
                </div>
                <div class="col">
                  <h2 class="h4 fw-bold text-white mb-2" style="line-height:1.3;"><?= e($featuredPublication['title_en']) ?></h2>
                  <div class="small mb-2" style="color:var(--ini-accent-soft);">
                    <strong><?= e($featuredPublication['authors'] ?? 'S. Pratama, L. Wijaya, R. Handayani et al.') ?></strong>
                  </div>
                  <p class="ini-te-subcopy small mb-3"><?= e($featuredPublication['abstract_en'] ?? '') ?></p>
                </div>
              </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-3 border-top border-white border-opacity-10">
              <span class="small" style="color:var(--ini-text-muted-light);">
                <i class="bi bi-eye me-1" aria-hidden="true"></i><?= number_format((int)($featuredPublication['views_count'] ?? 2458)) ?> views
              </span>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" class="ini-te-btn ini-te-btn-ghost py-1.5 px-3" style="font-size:12px;"
                  onclick="copyCitation(<?= htmlspecialchars(json_encode(($featuredPublication['authors'] ?? '') . '. ' . ($featuredPublication['title_en'] ?? '') . '. ' . ($featuredPublication['journal_name'] ?? 'J Neurosci Ind') . '. 2025.'), ENT_QUOTES) ?>)">
                  <i class="bi bi-quote" aria-hidden="true"></i><span><?= $isId ? 'Sitasi' : 'Cite' ?></span>
                </button>
                <button type="button" class="ini-te-btn ini-te-btn-primary py-1.5 px-3" style="font-size:12px;"
                  onclick="openResourceModal(<?= htmlspecialchars(json_encode($featuredPublication['title_en']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featuredPublication['authors'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode(($featuredPublication['journal_name'] ?? '') . ' (' . ($featuredPublication['volume_issue'] ?? '') . ')'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featuredPublication['abstract_en'] ?? ''), ENT_QUOTES) ?>)">
                  <span><?= $isId ? 'Baca Naskah Lengkap' : 'Read Full Article' ?></span>
                  <span class="ini-arrow" aria-hidden="true">&rarr;</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-5" data-ini-reveal>
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="h6 fw-bold text-white mb-0"><?= $isId ? 'Publikasi Ilmiah Lainnya' : 'More From Our Publications' ?></h3>
            <a href="#search-section" class="ini-te-link" style="font-size:12px;"><?= $isId ? 'Semua' : 'View All' ?> &rarr;</a>
          </div>

          <div class="d-flex flex-column gap-3">
            <?php foreach ($morePublications as $mIdx => $mpub):
              $thumbPath = $pubThumbs[$mIdx % count($pubThumbs)];
            ?>
            <button type="button" class="ini-te-panel p-3 text-start d-flex align-items-center gap-3 w-100" style="cursor:pointer;"
              onclick="openResourceModal(<?= htmlspecialchars(json_encode($mpub['title_en']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($mpub['authors'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode(($mpub['journal_name'] ?? 'Journal of Neuroscience in Indonesia') . ' (' . ($mpub['volume_issue'] ?? '') . ')'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($mpub['abstract_en'] ?? ''), ENT_QUOTES) ?>)">
              <img src="<?= BASE_URL . e($thumbPath) ?>" alt="" style="width:74px; height:58px; object-fit:cover; border-radius:8px; flex-shrink:0;">
              <div class="flex-grow-1 min-w-0">
                <div class="fw-semibold text-white mb-1" style="font-size:13.5px; line-height:1.35;"><?= e($mpub['title_en']) ?></div>
                <div class="small" style="color:var(--ini-accent-soft); font-size:11.5px;"><?= e($mpub['volume_issue'] ?? 'INI Journal') ?></div>
              </div>
              <i class="bi bi-chevron-right text-info" aria-hidden="true"></i>
            </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- 3. Explore Scientific Resources (5 Cards) -->
      <div class="pt-3 mb-5" id="explore-resources">
        <div class="mb-4" data-ini-reveal>
          <span class="ini-te-kicker"><?= $isId ? 'JELAJAHI SUMBER DAYA' : 'SCIENTIFIC REPOSITORY' ?></span>
          <h2 class="ini-te-h2" data-ini-split="lines">
            <?= $isId ? 'Repositori <span class="ini-te-accent">Riset &amp; Edukasi</span> INI' : 'Explore <span class="ini-te-accent">INI Resources</span>' ?>
          </h2>
        </div>

        <div class="ini-te-grid-3" data-ini-stagger>
          <button type="button" class="ini-te-panel text-start" data-ini-stagger-item onclick="openResourceModal('INI Scientific Datasets & Brain Atlases 2025', 'Komite Riset INI', 'Data Repository INI', 'Kumpulan atlas fMRI 3D dan dataset gelombang EEG populasi Indonesia yang dapat diakses oleh peneliti terdaftar.')">
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
            <h4 class="h6 fw-semibold text-white mb-2"><?= $isId ? 'Sumber Daya Ilmiah' : 'Scientific Resources' ?></h4>
            <p class="ini-te-subcopy small mb-3"><?= $isId ? 'Akses alat terkurasi, dataset EEG, dan atlas otak 3D.' : 'Access curated tools, datasets, and 3D brain atlases.' ?></p>
            <span class="ini-te-link" style="font-size:12px;"><?= $isId ? 'Buka Detail &rarr;' : 'Open Repository &rarr;' ?></span>
          </button>

          <a href="#cme" class="ini-te-panel text-decoration-none" data-ini-stagger-item>
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-file-earmark-check" aria-hidden="true"></i></span>
            <h4 class="h6 fw-semibold text-white mb-2"><?= $isId ? 'Panduan &amp; Konsensus (PPK)' : 'Clinical Guidelines (PPK)' ?></h4>
            <p class="ini-te-subcopy small mb-3"><?= $isId ? 'Standar praktik klinis neurologi nasional &amp; konsensus stroke.' : 'National neurology clinical guidelines and consensus protocols.' ?></p>
            <span class="ini-te-link" style="font-size:12px;"><?= $isId ? 'Lihat PPK &rarr;' : 'Browse Guidelines &rarr;' ?></span>
          </a>

          <button type="button" class="ini-te-panel text-start" data-ini-stagger-item onclick="openResourceModal('Video Edukasi: Pemetaan Otak fMRI &amp; Neurostimulasi', 'Divisi Edukasi INI', 'Video Tutorial Ilmiah', 'Rekaman video tutorial prosedur klinis pemetaan jaringan saraf otak dan aplikasi neurostimulasi terarah.')">
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-play-btn" aria-hidden="true"></i></span>
            <h4 class="h6 fw-semibold text-white mb-2"><?= $isId ? 'Video Edukasi Klinis' : 'Educational Videos' ?></h4>
            <p class="ini-te-subcopy small mb-3"><?= $isId ? 'Kuliah pakar, prosedur neurointervensi &amp; simulasi klinis.' : 'Watch expert talks, clinical neuro-procedures &amp; seminars.' ?></p>
            <span class="ini-te-link" style="font-size:12px;"><?= $isId ? 'Tonton Ringkasan &rarr;' : 'Preview Videos &rarr;' ?></span>
          </button>
        </div>
      </div>

      <!-- 4. Official PPK Clinical Guidelines Shelf (#cme) -->
      <div class="pt-3 mb-5" id="cme">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-ini-reveal>
          <div>
            <span class="ini-te-kicker"><?= $isId ? 'STANDAR NASIONAL NEUROLOGI' : 'OFFICIAL CLINICAL PROTOCOLS' ?></span>
            <h2 class="ini-te-h2 mb-0" data-ini-split="lines">
              <?= $isId ? 'Pedoman <span class="ini-te-accent">Praktik Klinis</span> (PPK)' : 'Clinical Practice <span class="ini-te-accent">Guidelines</span>' ?>
            </h2>
          </div>
          <a href="<?= BASE_URL ?>member/courses" class="ini-te-btn ini-te-btn-ghost py-2 px-3" style="font-size:12.5px;">
            <span><?= $isId ? 'Portal Academy &amp; SKP' : 'CME Academy Portal' ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <div class="ini-te-grid-3" data-ini-stagger>
          <?php foreach ($displayGuidelines as $g):
            $gTitle = ($isId && !empty($g['title'])) ? $g['title'] : ($g['title_en'] ?? $g['title']);
            $gSum = ($isId && !empty($g['summary'])) ? $g['summary'] : ($g['summary_en'] ?? ($g['summary'] ?? ''));
          ?>
          <div class="ini-te-panel d-flex flex-column justify-content-between" data-ini-stagger-item>
            <div>
              <span class="ini-te-outline-badge mb-3"><?= e(strtoupper($g['version'] ?? 'OFFICIAL')) ?> &middot; <?= e($g['file_size'] ?? 'PDF') ?></span>
              <h3 class="h6 fw-semibold text-white mb-2"><?= e($gTitle) ?></h3>
              <p class="ini-te-subcopy small mb-3"><?= e($gSum) ?></p>
            </div>
            <div class="pt-3 border-top border-white border-opacity-10 d-flex align-items-center justify-content-between gap-2">
              <span class="small" style="color:var(--ini-accent-soft); font-size:11.5px;"><?= e($g['committee'] ?? 'INI Committee') ?></span>
              <button type="button" class="btn btn-sm p-0 border-0 bg-transparent ini-te-link" style="font-size:12px;"
                onclick="openResourceModal(<?= htmlspecialchars(json_encode($gTitle), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($g['committee'] ?? 'Komite Ilmiah INI'), ENT_QUOTES) ?>, 'PPK Nasional INI', <?= htmlspecialchars(json_encode($gSum), ENT_QUOTES) ?>)">
                <span><?= $isId ? 'Ringkasan &rarr;' : 'Preview &rarr;' ?></span>
              </button>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 5. INI edX Medical Academy Showcase (#cme-academy) -->
      <?php if (!empty($cmeCourses)): ?>
      <div class="pt-3 mb-5" id="cme-academy">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-ini-reveal>
          <div>
            <span class="ini-te-kicker">AKREDITASI PB IDI &amp; KEMENKES RI</span>
            <h2 class="ini-te-h2 mb-0" data-ini-split="lines">
              <?= $isId ? 'INI edX <span class="ini-te-accent">Medical Academy</span>' : 'INI edX <span class="ini-te-accent">CME Academy</span>' ?>
            </h2>
          </div>
          <a href="<?= BASE_URL ?>member/courses" class="ini-te-btn ini-te-btn-primary py-2 px-3" style="font-size:12.5px;">
            <span><?= $isId ? 'Masuk ke Portal Academy' : 'Open Academy Portal' ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <div class="ini-te-grid-3" data-ini-stagger>
          <?php foreach ($cmeCourses as $cIdx => $cCourse):
            $cTitle = $isId ? ($cCourse['title_id'] ?? $cCourse['title_en']) : ($cCourse['title_en'] ?? $cCourse['title_id']);
            $cDesc  = $isId ? ($cCourse['description_id'] ?? $cCourse['description_en']) : ($cCourse['description_en'] ?? $cCourse['description_id']);
            $rawCImg = $cCourse['thumbnail_image'] ?? '';
            $cImg = (!empty($rawCImg) && file_exists(ROOT_PATH . '/' . ltrim($rawCImg, '/')))
              ? BASE_URL . ltrim($rawCImg, '/')
              : BASE_URL . 'uploads/avatars/dr_irawan.jpg';
            $isFreeMem = ((int)($cCourse['is_free_for_members'] ?? 1) === 1);
          ?>
          <article class="ini-te-showcase-card" data-ini-stagger-item>
            <div class="ini-te-showcase-thumb">
              <img src="<?= e($cImg) ?>" alt="<?= e($cTitle) ?>" loading="lazy">
              <span class="ini-te-profile-tag"><i class="bi bi-award-fill me-1" aria-hidden="true"></i><?= (int)($cCourse['skp_idi'] ?? 4) ?> SKP IDI</span>
            </div>
            <div class="ini-te-showcase-body">
              <div>
                <div class="small fw-semibold mb-1" style="color:var(--ini-accent-soft); font-size:11.5px;">
                  <?= e($cCourse['category'] ?? 'Vascular Neurology') ?> &middot; <?= (int)($cCourse['duration_hours'] ?? 4) ?> JPL
                </div>
                <h3 class="ini-te-showcase-title"><?= e($cTitle) ?></h3>
                <p class="small mb-2" style="color:var(--ini-text-muted-light); line-height:1.5;"><?= e($cDesc) ?></p>
                <div class="small" style="color:rgba(255,255,255,0.75); font-size:12px;">
                  <i class="bi bi-person-badge me-1 text-info" aria-hidden="true"></i><?= e($cCourse['instructor_name'] ?? 'dr. Irawan Satriotomo, Ph.D') ?>
                </div>
              </div>
              <div class="ini-te-showcase-footer">
                <span class="ini-te-outline-badge">
                  <?= $isFreeMem ? ($isId ? 'Gratis Anggota' : 'Free for Members') : ('Rp ' . number_format((int)($cCourse['price_idr'] ?? 0), 0, ',', '.')) ?>
                </span>
                <a href="<?= BASE_URL ?>member/course-view?id=<?= (int)$cCourse['id'] ?>" class="ini-te-link" style="font-size:12px;">
                  <span><?= $isId ? 'Mulai Belajar' : 'Start Course' ?></span>
                  <span aria-hidden="true">&rarr;</span>
                </a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- 6. Continuing Education + Member Exclusive Access -->
      <div id="continuing-education" class="row g-4 align-items-stretch mb-4">
        <div class="col-12 col-lg-7" data-ini-reveal>
          <div class="ini-te-panel h-100">
            <span class="ini-te-kicker"><?= $isId ? 'PENDIDIKAN BERKELANJUTAN' : 'CONTINUING EDUCATION' ?></span>
            <h3 class="h4 fw-bold text-white mb-2">
              <?= $isId ? 'Tingkatkan Kompetensi Klinis <span class="ini-te-accent">Bersama INI</span>' : 'Advance Your Practice With <span class="ini-te-accent">INI CME</span>' ?>
            </h3>
            <p class="ini-te-subcopy small mb-4">
              <?= $isId
                ? 'Ikuti seminar terakreditasi SKP/CME, lokakarya intensif, dan pembelajaran daring langsung bersama pakar neurosains Indonesia.'
                : 'Join CME-accredited seminars, intensive neuro-workshops, and online courses led by top clinical neurologists.' ?>
            </p>
            <div class="ini-te-grid-2 mb-4" style="gap:12px;">
              <div class="ini-te-panel-glass p-3"><div class="h5 fw-bold text-info mb-0">150+</div><div class="small text-white-50"><?= $isId ? 'Agenda Ilmiah' : 'Scientific Events' ?></div></div>
              <div class="ini-te-panel-glass p-3"><div class="h5 fw-bold text-white mb-0">CME / SKP</div><div class="small text-white-50"><?= $isId ? 'Terakreditasi Resmi' : 'IDI Accredited' ?></div></div>
            </div>
            <a href="<?= BASE_URL ?>events" class="ini-te-btn ini-te-btn-ghost py-2">
              <span><?= $isId ? 'Lihat Program Mendatang' : 'View Upcoming Programs' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>

        <div class="col-12 col-lg-5" data-ini-reveal>
          <div class="ini-te-panel-glass h-100 d-flex flex-column justify-content-between">
            <div>
              <span class="ini-te-outline-badge mb-3"><i class="bi bi-lock-fill me-1" aria-hidden="true"></i><?= $isId ? 'KHUSUS ANGGOTA' : 'MEMBER RESOURCES' ?></span>
              <h3 class="h4 fw-bold text-white mb-2"><?= $isId ? 'Buka Akses Eksklusif' : 'Unlock Full Archive' ?></h3>
              <p class="ini-te-subcopy small mb-3">
                <?= $isId ? 'Nikmati akses naskah jurnal lengkap, panduan diagnosis, dataset EEG/fMRI, serta rekaman webinar khusus anggota.' : 'Full-text journals, diagnostic workflows, research datasets, and member-only webinar recordings.' ?>
              </p>
            </div>
            <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-primary w-100">
              <span><?= $isId ? 'Daftar Menjadi Anggota' : 'Become a Member' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>
      </div>

      <!-- 7. For Students Strip -->
      <div id="for-students" class="ini-te-panel d-flex flex-wrap align-items-center justify-content-between gap-3" data-ini-reveal>
        <div>
          <span class="ini-te-kicker mb-1"><?= $isId ? 'UNTUK MAHASISWA &amp; RESIDEN PPDS' : 'FOR STUDENTS &amp; TRAINEES' ?></span>
          <p class="ini-te-subcopy small mb-0">
            <?= $isId
              ? 'Jelajahi modul bimbingan riset, beasiswa pelatihan, dan komunitas mahasiswa kedokteran neurosains INI.'
              : 'Explore curated learning modules, clinical mentorships, and neuroscience student chapters nationwide.' ?>
          </p>
        </div>
        <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-ghost py-2">
          <span><?= $isId ? 'Peluang Mahasiswa' : 'Student Pathways' ?></span>
          <span class="ini-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </div>

    </div>
  </section>

</div>

<!-- Interactive Scientific Reader Modal -->
<div id="resourceReaderModal" class="ini-te-modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="resModalTitle">
  <div class="ini-te-modal-dialog">
    <div style="background:#FFFFFF; padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
      <div>
        <span class="badge bg-primary text-white fw-bold" style="font-size:10px; letter-spacing:0.06em;">
          <?= $isId ? 'PUBLIKASI RESMI INI' : 'OFFICIAL INI PUBLICATION' ?>
        </span>
        <span id="resModalMeta" class="small text-secondary ms-2 fw-semibold">Journal of Neuroscience in Indonesia</span>
      </div>
      <button type="button" onclick="closeResourceModal()" class="ini-vision-close position-static" aria-label="<?= $isId ? 'Tutup' : 'Close' ?>">&times;</button>
    </div>

    <div class="p-4">
      <h3 class="h5 fw-bold mb-2" style="color:#082B5A; line-height:1.35;" id="resModalTitle">Resource Title</h3>
      <div class="small fw-bold mb-3" style="color:#1565C0;" id="resModalAuthors">Authors</div>
      <div class="p-3 rounded-2 mb-4 small" style="background:#F6FAFF; border-left:3px solid #1565C0; color:#334155; line-height:1.6;" id="resModalAbstract">
        Abstract text goes here.
      </div>
      <div id="resModalNotice" class="small text-success fw-semibold mb-2" role="status" aria-live="polite"></div>
      <div class="d-flex gap-2 justify-content-end flex-wrap">
        <button type="button" onclick="copyCitation(document.getElementById('resModalTitle').innerText + '. ' + document.getElementById('resModalAuthors').innerText + '. INI Publication.')" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-quote me-1" aria-hidden="true"></i><?= $isId ? 'Salin Sitasi' : 'Copy Citation' ?>
        </button>
        <button type="button" onclick="closeResourceModal()" class="btn btn-primary btn-sm" style="background:#1565C0; border-color:#1565C0;">
          <?= $isId ? 'Tutup' : 'Close' ?>
        </button>
      </div>
    </div>
  </div>
</div>

<script>
function openResourceModal(title, authors, meta, abstract) {
  document.getElementById('resModalTitle').innerText = title || 'Resource';
  document.getElementById('resModalAuthors').innerText = authors || 'INI Scientific Team';
  document.getElementById('resModalMeta').innerText = meta || 'INI Publication';
  document.getElementById('resModalAbstract').innerText = abstract || '';
  var notice = document.getElementById('resModalNotice');
  if (notice) notice.innerText = '';
  document.getElementById('resourceReaderModal').style.display = 'flex';
}
function closeResourceModal() {
  document.getElementById('resourceReaderModal').style.display = 'none';
}
document.getElementById('resourceReaderModal')?.addEventListener('click', function(e) {
  if (e.target === this) closeResourceModal();
});
function copyCitation(text) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text);
  }
  var notice = document.getElementById('resModalNotice');
  if (notice) {
    notice.innerText = '<?= $isId ? "Sitasi berhasil disalin ke clipboard." : "Citation copied to clipboard." ?>';
  }
}
</script>
