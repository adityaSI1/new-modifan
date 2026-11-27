<?php
/**
 * View: Programs & Initiatives (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var string $pageTitle
 * @var array $programs
 * @var int $previewId
 */
$isId = (($current_lang ?? 'en') === 'id');

$cleanProgImg = static function (?string $candidate, string $fallback): string {
    $raw = trim((string)$candidate);
    if ($raw === '') return $fallback;
    $lower = strtolower($raw);
    if (
        str_contains($lower, 'neural-network-bg') ||
        str_contains($lower, 'neuroscience-banner') ||
        str_contains($lower, 'neuroscience-brain-hero') ||
        str_contains($lower, 'bali_neuroscience_hero') ||
        str_contains($lower, 'about_hero_banner') ||
        str_contains($lower, 'science_hero_banner') ||
        str_contains($lower, 'programs_hero_banner') ||
        basename($lower) === 'hero_banner.png'
    ) {
        return $fallback;
    }
    return file_exists(ROOT_PATH . '/' . ltrim($raw, '/')) ? ltrim($raw, '/') : $fallback;
};

$allProgramsData = [];
$fallbackPool = ['assets/images/program_fellowship.jpg', 'assets/images/program_microscope.jpg', 'assets/images/news_hero_banner.png'];

if (!empty($programs)) {
    foreach ($programs as $idx => $p) {
        $cat = strtolower($p['category'] ?? 'education');
        $icon = match ($cat) {
            'research' => 'bi-journal-medical',
            'community' => 'bi-heart-pulse-fill',
            'collaboration' => 'bi-globe2',
            'clinical' => 'bi-file-earmark-medical-fill',
            default => 'bi-mortarboard-fill',
        };
        $allProgramsData[] = [
            'id' => (int)$p['id'],
            'category' => $cat,
            'icon' => $icon,
            'image' => $cleanProgImg($p['image'] ?? '', $fallbackPool[$idx % count($fallbackPool)]),
            'title_en' => $p['title_en'],
            'title_id' => $p['title_id'] ?: $p['title_en'],
            'desc_en' => $p['description_en'] ?: ($p['subtitle_en'] ?: 'Accessible learning and neuroscience research opportunities.'),
            'desc_id' => $p['description_id'] ?: ($p['subtitle_id'] ?: 'Peluang pembelajaran dan penelitian neurosains terstruktur.'),
            'link' => BASE_URL . 'contact?topic=' . urlencode($p['title_en']),
        ];
    }
}

if (empty($allProgramsData)) {
    $allProgramsData = [
        ['id' => 1, 'category' => 'education', 'icon' => 'bi-mortarboard-fill', 'image' => 'assets/images/program_fellowship.jpg', 'title_en' => 'Education & Training', 'title_id' => 'Pendidikan & Pelatihan', 'desc_en' => 'Accessible CME learning and clinical fellowship attachments in neurology.', 'desc_id' => 'Pembelajaran SKP & fellowship klinis terstruktur bagi klinisi dan residen.', 'link' => BASE_URL . 'register'],
        ['id' => 2, 'category' => 'research', 'icon' => 'bi-journal-medical', 'image' => 'assets/images/program_microscope.jpg', 'title_en' => 'Research Collaboration', 'title_id' => 'Kolaborasi Penelitian Ilmiah', 'desc_en' => 'Connecting multi-center investigators across 34+ provinces.', 'desc_id' => 'Menghubungkan peneliti lintas institusi untuk hibah riset neurosains.', 'link' => BASE_URL . 'contact?topic=collaboration'],
        ['id' => 3, 'category' => 'education', 'icon' => 'bi-people-fill', 'image' => 'assets/images/program_fellowship.jpg', 'title_en' => 'Young Neuroscientist Program', 'title_id' => 'Program Saintis Muda Neurosains', 'desc_en' => 'Mentorship, training, and global conference fellowships for early-career talent.', 'desc_id' => 'Bimbingan mentor berkaliber internasional untuk dokter muda dan peneliti pemula.', 'link' => BASE_URL . 'membership'],
        ['id' => 4, 'category' => 'community', 'icon' => 'bi-heart-pulse-fill', 'image' => 'assets/images/news_hero_banner.png', 'title_en' => 'Community Brain Health', 'title_id' => 'Kesehatan Otak Masyarakat', 'desc_en' => 'Nationwide Act FAST stroke awareness and early cognitive screening outreach.', 'desc_id' => 'Edukasi darurat stroke SeGeRa Ke RS serta skrining kesehatan otak nasional.', 'link' => BASE_URL . 'events'],
    ];
}
?>
<div class="home-arch ini-subpage">

  <!-- 1. Atmospheric Subpage Hero -->
  <section class="ini-te-subhero">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-breadcrumbs">
        <a href="<?= BASE_URL ?>"><?= $isId ? 'Beranda' : 'Home' ?></a>
        <span>/</span>
        <span><?= $isId ? 'Program &amp; Inisiatif' : 'Programs' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? 'Program &amp; <span class="ini-te-accent">Inisiatif Unggulan</span>' : 'Flagship <span class="ini-te-accent">Programs</span> &amp; Initiatives' ?>
      </h1>
      <p class="ini-te-bordered-copy mb-4">
        <?= $isId
          ? 'Dirancang menyeluruh untuk memajukan pendidikan kedokteran berkelanjutan, riset translasional, kolaborasi internasional, dan layanan publik.'
          : 'Designed to advance medical education, translational research, international fellowships, and national brain health outreach.' ?>
      </p>
      <div class="ini-te-hero-actions">
        <a href="#all-programs" class="ini-te-btn ini-te-btn-primary">
          <span><?= $isId ? 'Jelajahi Semua Program' : 'Explore Programs' ?></span>
          <span class="ini-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-ghost">
          <span><?= $isId ? 'Daftar Anggota' : 'Become a Member' ?></span>
        </a>
      </div>
    </div>
  </section>

  <!-- 2. Flagship Split Showcase (#flagship) -->
  <section class="ini-te-section pb-4" id="flagship">
    <div class="ini-te-wrap">
      <div class="mb-4" data-ini-reveal>
        <span class="ini-te-kicker"><?= $isId ? 'PROGRAM PRIORITAS' : 'FLAGSHIP INITIATIVES' ?></span>
        <h2 class="ini-te-h2" data-ini-split="lines">
          <?= $isId ? 'Inisiatif Untuk <span class="ini-te-accent">Dampak Nasional</span>' : 'Initiatives Built for <span class="ini-te-accent">Impact</span>' ?>
        </h2>
      </div>

      <div class="ini-te-grid-2 mb-5" data-ini-stagger>
        <div class="ini-te-panel-glass d-flex flex-column justify-content-between" data-ini-stagger-item>
          <div>
            <div class="ini-te-stack-card mb-3">
              <img src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="INI Fellowship Program">
              <div class="ini-te-stack-caption"><span class="ini-te-outline-badge"><?= $isId ? 'UNGGULAN 01' : 'FEATURED 01' ?></span></div>
            </div>
            <h3 class="h4 fw-bold text-white mb-2"><?= $isId ? 'Program Fellowship Klinis INI' : 'INI Clinical Fellowship Program' ?></h3>
            <p class="ini-te-subcopy small mb-4">
              <?= $isId
                ? 'Pertukaran klinis dan sub-spesialisasi bersama NNI Singapore, Melbourne Brain Centre, dan Charité Berlin bagi klinisi saraf Indonesia.'
                : 'Competitive clinical attachments with partner brain centers in Singapore, Melbourne, and Berlin.' ?>
            </p>
          </div>
          <a href="<?= BASE_URL ?>membership" class="ini-te-link"><?= $isId ? 'Daftar melalui Portal Anggota &rarr;' : 'Apply via Membership &rarr;' ?></a>
        </div>

        <div class="ini-te-panel-glass d-flex flex-column justify-content-between" data-ini-stagger-item>
          <div>
            <div class="ini-te-stack-card mb-3">
              <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="Research Grant Program">
              <div class="ini-te-stack-caption"><span class="ini-te-outline-badge"><?= $isId ? 'UNGGULAN 02' : 'FEATURED 02' ?></span></div>
            </div>
            <h3 class="h4 fw-bold text-white mb-2"><?= $isId ? 'Program Hibah Riset Ilmiah' : 'National Research Grant Program' ?></h3>
            <p class="ini-te-subcopy small mb-4">
              <?= $isId
                ? 'Pendanaan riset neurosains translasional, pencitraan otak, dan uji klinis multi-senter yang menjawab isu saraf prioritas di Indonesia.'
                : 'Peer-reviewed grants funding translational brain science, neuroimaging, and clinical cohorts across Indonesia.' ?>
            </p>
          </div>
          <a href="<?= BASE_URL ?>contact?topic=grants" class="ini-te-link"><?= $isId ? 'Ajukan Proposal Riset &rarr;' : 'Propose Research &rarr;' ?></a>
        </div>
      </div>

      <!-- 3. All Filterable Programs Grid (#all-programs) -->
      <div id="all-programs" class="pt-3 mb-5">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-ini-reveal>
          <div>
            <span class="ini-te-kicker"><?= $isId ? 'DIREKTORI PROGRAM' : 'PROGRAM DIRECTORY' ?></span>
            <h2 class="ini-te-h2 mb-0" data-ini-split="lines"><?= $isId ? 'Semua <span class="ini-te-accent">Program</span>' : 'All <span class="ini-te-accent">Programs</span>' ?></h2>
          </div>

          <div class="d-flex flex-wrap gap-2" id="programFilterTabs">
            <button type="button" class="ini-te-filter-btn filter-tab-btn is-active" data-category="all"><?= $isId ? 'Semua' : 'All' ?></button>
            <button type="button" class="ini-te-filter-btn filter-tab-btn" data-category="education"><?= $isId ? 'Pendidikan' : 'Education' ?></button>
            <button type="button" class="ini-te-filter-btn filter-tab-btn" data-category="research"><?= $isId ? 'Penelitian' : 'Research' ?></button>
            <button type="button" class="ini-te-filter-btn filter-tab-btn" data-category="community"><?= $isId ? 'Komunitas' : 'Community' ?></button>
            <button type="button" class="ini-te-filter-btn filter-tab-btn" data-category="collaboration"><?= $isId ? 'Kolaborasi' : 'Collaboration' ?></button>
          </div>
        </div>

        <div class="ini-te-grid-2" data-ini-stagger>
          <?php foreach ($allProgramsData as $pItem):
            $title = $isId ? $pItem['title_id'] : $pItem['title_en'];
            $desc = $isId ? $pItem['desc_id'] : $pItem['desc_en'];
            $isPreview = (!empty($previewId) && (int)$previewId === (int)$pItem['id']);
          ?>
          <article class="ini-te-showcase-card filterable-program-card" style="<?= $isPreview ? 'border-color:var(--ini-accent); box-shadow:0 0 0 1px var(--ini-accent);' : '' ?>" data-category="<?= e($pItem['category']) ?>" data-ini-stagger-item>
            <div class="ini-te-showcase-thumb">
              <img src="<?= BASE_URL . e($pItem['image']) ?>" alt="<?= e($title) ?>" loading="lazy">
              <span class="ini-te-profile-tag"><i class="bi <?= e($pItem['icon']) ?> me-1" aria-hidden="true"></i><?= e(strtoupper($pItem['category'])) ?></span>
            </div>
            <div class="ini-te-showcase-body">
              <div>
                <h3 class="ini-te-showcase-title"><?= e($title) ?></h3>
                <p class="small mb-0" style="color:var(--ini-text-muted-light); line-height:1.6;"><?= e($desc) ?></p>
              </div>
              <div class="ini-te-showcase-footer">
                <span class="ini-te-outline-badge"><?= $isPreview ? ($isId ? 'DIPILIH' : 'SELECTED') : 'INI PROGRAM' ?></span>
                <a href="<?= e($pItem['link']) ?>" class="ini-te-link" style="font-size:12.5px;">
                  <span><?= $isId ? 'Pelajari Selengkapnya' : 'Learn More' ?></span>
                  <span aria-hidden="true">&rarr;</span>
                </a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 4. Impact KPI Metrics (#impact) -->
      <div id="impact" class="ini-te-panel mb-5" data-ini-reveal>
        <span class="ini-te-kicker"><?= $isId ? 'DAMPAK TERUKUR' : 'OUR IMPACT' ?></span>
        <h3 class="h3 fw-bold text-white mb-4"><?= $isId ? 'Perubahan <span class="ini-te-accent">Berkelanjutan</span> Melalui Program INI' : 'Lasting <span class="ini-te-accent">Impact</span> Across Indonesia' ?></h3>

        <div class="ini-te-kpi-row mt-0 pt-0 border-0" data-ini-stagger>
          <div data-ini-stagger-item>
            <div class="ini-te-kpi-num is-accent" data-ini-count data-target="1200" data-comma="1" data-suffix="+">1,200+</div>
            <div class="ini-te-kpi-label"><?= $isId ? 'Peserta Terlatih' : 'Clinicians &amp; Students' ?></div>
          </div>
          <div data-ini-stagger-item>
            <div class="ini-te-kpi-num" data-ini-count data-target="300" data-comma="0" data-suffix="+">300+</div>
            <div class="ini-te-kpi-label"><?= $isId ? 'Proyek Riset Didukung' : 'Research Projects' ?></div>
          </div>
          <div data-ini-stagger-item>
            <div class="ini-te-kpi-num is-accent" data-ini-count data-target="50" data-comma="0" data-suffix="+">50+</div>
            <div class="ini-te-kpi-label"><?= $isId ? 'Mitra Global &amp; Nasional' : 'Partner Institutions' ?></div>
          </div>
          <div data-ini-stagger-item>
            <div class="ini-te-kpi-num" data-ini-count data-target="100000" data-comma="1" data-suffix="+">100,000+</div>
            <div class="ini-te-kpi-label"><?= $isId ? 'Masyarakat Terjangkau' : 'Citizens Reached' ?></div>
          </div>
        </div>
      </div>

      <!-- 5. Propose Collaboration (#collaborate) -->
      <div id="collaborate" class="ini-te-panel-glass d-flex flex-wrap align-items-center justify-content-between gap-4" data-ini-reveal>
        <div style="max-width:620px;">
          <span class="ini-te-kicker"><?= $isId ? 'KOLABORASI PROGRAM' : 'PARTNER WITH US' ?></span>
          <h3 class="h4 fw-bold text-white mb-2"><?= $isId ? 'Ajukan Kolaborasi atau Ikuti Program' : 'Propose a Collaboration or Join a Program' ?></h3>
          <p class="ini-te-subcopy small mb-0">
            <?= $isId ? 'Terbuka bagi rumah sakit pendidikan, universitas, peneliti, dan mahasiswa kedokteran.' : 'Open to academic hospitals, medical faculties, researchers, and medical trainees.' ?>
          </p>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= BASE_URL ?>contact?topic=collaboration" class="ini-te-btn ini-te-btn-primary">
            <span><?= $isId ? 'Ajukan Kolaborasi' : 'Propose Collaboration' ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
          <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-ghost">
            <span><?= $isId ? 'Ikuti Program' : 'Join a Program' ?></span>
          </a>
        </div>
      </div>

    </div>
  </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var filterBtns = document.querySelectorAll('.filter-tab-btn');
  var programCards = document.querySelectorAll('.filterable-program-card');

  filterBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      filterBtns.forEach(function(b) { b.classList.remove('is-active'); });
      this.classList.add('is-active');
      var cat = this.getAttribute('data-category');
      programCards.forEach(function(card) {
        if (cat === 'all' || card.getAttribute('data-category') === cat) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
});
</script>
