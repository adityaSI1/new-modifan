<?php
/**
 * View: About Page (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var string $pageTitle
 * @var bool $isId
 */
use App\Models\Setting;

$isId = ($current_lang ?? 'en') === 'id';
$langSuffix = $isId ? '_id' : '_en';

$heroTitle = Setting::get('about_hero_title' . $langSuffix, $isId ? 'Tentang Indonesia Neuroscience Institute' : 'About Indonesia Neuroscience Institute');
$heroSubtitle = Setting::get('about_hero_subtitle' . $langSuffix, $isId ? 'Platform kolaboratif untuk kesehatan otak yang lebih baik dan Indonesia yang lebih cerah.' : 'A collaborative platform for a healthier brain and a brighter Indonesia.');
$heroTitleStyled = preg_replace('/^(\S+)/u', '<span class="ini-te-accent">$1</span>', trim((string)$heroTitle), 1);

$introTitle = Setting::get('about_intro_title' . $langSuffix, 'Indonesia Neuroscience Institute (INI)');
$introP1 = Setting::get('about_intro_p1' . $langSuffix, $isId
    ? 'Indonesia Neuroscience Institute (INI) adalah platform kolaboratif yang menyatukan para klinisi, peneliti, pendidik, dan komunitas untuk memajukan neurosains demi Indonesia yang lebih sehat dan masa depan yang lebih cerah.'
    : 'The Indonesia Neuroscience Institute (INI) is a collaborative platform uniting clinicians, researchers, educators, and communities to advance neuroscience for a healthier Indonesia and a better tomorrow.');
$introP2 = Setting::get('about_intro_p2' . $langSuffix, $isId
    ? 'Kami menghubungkan pikiran, pengetahuan, dan tindakan di seluruh Indonesia dan dunia untuk mengatasi beban gangguan saraf yang kian meningkat serta membuka potensi setiap individu melalui kesehatan otak.'
    : 'We connect minds, knowledge, and action across Indonesia and beyond to address the growing burden of brain disorders and to unlock the potential of every individual through brain health.');
$quoteText = Setting::get('about_quote_text' . $langSuffix, $isId ? 'Otak lebih sehat. Insan lebih tangguh. Indonesia lebih cerah.' : 'Healthier brains. Stronger people. A brighter Indonesia.');

$whoTitle = Setting::get('about_who_title' . $langSuffix, $isId ? 'Siapa Kami (Who We Are)' : 'Who We Are');
$whoText = Setting::get('about_who_text' . $langSuffix, $isId
    ? 'INI adalah jejaring dokter spesialis, periset medis, pendidik, mahasiswa, dan mitra komunitas yang memiliki tujuan bersama: memajukan kesehatan otak melalui kolaborasi, inovasi mutakhir, dan dampak nyata. Kami bekerja lintas disiplin ilmu untuk menerjemahkan ilmu neurosains menjadi pelayanan kesehatan yang lebih baik, kebijakan terarah, dan peluang kemajuan bagi seluruh masyarakat Indonesia.'
    : 'INI is a network of healthcare professionals, researchers, educators, students, and community partners who share a common purpose: to advance brain health through collaboration, innovation, and real-world impact. We work across disciplines and sectors to translate neuroscience knowledge into better care, policies, and opportunities for all Indonesians.');
$whoMottoTitle = Setting::get('about_who_motto_title', 'People. Science. A Brighter Tomorrow.');
$whoMottoSub = Setting::get('about_who_motto_sub', 'Indonesia Neuroscience Institute');

$mission1Title = Setting::get('about_mission1_title' . $langSuffix, $isId ? 'Memajukan Riset' : 'Advance Research');
$mission1Desc  = Setting::get('about_mission1_desc' . $langSuffix, $isId ? 'Menghasilkan dan menerjemahkan pengetahuan neurosains menjadi solusi dunia nyata.' : 'Generate and translate neuroscience knowledge into real-world solutions.');
$mission2Title = Setting::get('about_mission2_title' . $langSuffix, $isId ? 'Edukasi & Pemberdayaan' : 'Educate and Empower');
$mission2Desc  = Setting::get('about_mission2_desc' . $langSuffix, $isId ? 'Membangun generasi penerus pemimpin neurosains dan meningkatkan kesadaran publik.' : 'Build the next generation of neuroscience leaders and increase public awareness.');
$mission3Title = Setting::get('about_mission3_title' . $langSuffix, $isId ? 'Menghubungkan Komunitas' : 'Connect Communities');
$mission3Desc  = Setting::get('about_mission3_desc' . $langSuffix, $isId ? 'Mendorong kolaborasi lintas disiplin ilmu, institusi pendidikan, dan masyarakat.' : 'Foster collaboration across disciplines, institutions, and society.');
$mission4Title = Setting::get('about_mission4_title' . $langSuffix, $isId ? 'Meningkatkan Kualitas Hidup' : 'Improve Lives');
$mission4Desc  = Setting::get('about_mission4_desc' . $langSuffix, $isId ? 'Mendorong inovasi pencegahan, diagnosis, dan terapi gangguan saraf bagi komunitas yang lebih sehat.' : 'Drive innovations that prevent, diagnose, and treat brain disorders for healthier communities.');

$visionTitle  = Setting::get('about_vision_title' . $langSuffix, $isId ? 'Visi Kami' : 'Our Vision');
$visionText   = Setting::get('about_vision_text' . $langSuffix, $isId ? 'Indonesia yang lebih sehat melalui ilmu neurosains mutakhir untuk hari esok yang lebih cerah.' : 'A healthier Indonesia through neuroscience for a brighter tomorrow.');
$visionSlogan = Setting::get('about_vision_slogan', "Healthy Brains.<br>Thriving People.<br>A Stronger Indonesia.");

$values = [
    ['icon' => 'bi-shield-check', 'title' => Setting::get('about_val1_title' . $langSuffix, $isId ? 'Integritas' : 'Integrity'), 'desc' => Setting::get('about_val1_desc' . $langSuffix, $isId ? 'Menjunjung standar etika tertinggi dalam setiap tindakan.' : 'We uphold the highest ethical standards in all that we do.')],
    ['icon' => 'bi-people-fill', 'title' => Setting::get('about_val2_title' . $langSuffix, $isId ? 'Kolaborasi' : 'Collaboration'), 'desc' => Setting::get('about_val2_desc' . $langSuffix, $isId ? 'Percaya pada kekuatan pikiran yang beragam untuk bersinergi.' : 'We believe in the power of diverse minds working together.')],
    ['icon' => 'bi-lightbulb-fill', 'title' => Setting::get('about_val3_title' . $langSuffix, $isId ? 'Inovasi' : 'Innovation'), 'desc' => Setting::get('about_val3_desc' . $langSuffix, $isId ? 'Merangkul gagasan baru demi menjawab tantangan nyata.' : 'We embrace new ideas to solve real-world challenges.')],
    ['icon' => 'bi-bar-chart-fill', 'title' => Setting::get('about_val4_title' . $langSuffix, $isId ? 'Dampak Nyata' : 'Impact'), 'desc' => Setting::get('about_val4_desc' . $langSuffix, $isId ? 'Berkomitmen menciptakan perubahan bermakna dan berkelanjutan.' : 'We are committed to creating meaningful and lasting change.')],
    ['icon' => 'bi-star-fill', 'title' => Setting::get('about_val5_title' . $langSuffix, $isId ? 'Keunggulan' : 'Excellence'), 'desc' => Setting::get('about_val5_desc' . $langSuffix, $isId ? 'Mengejar standar tertinggi dalam riset, pendidikan, dan pelayanan.' : 'We pursue the highest standards in research, education, and service.')],
];

$milestones = [
    ['year' => '2018', 'desc' => Setting::get('about_hist_2018' . $langSuffix, $isId ? 'Gagasan pembentukan INI lahir di antara sekelompok klinisi dan periset.' : 'The idea for INI was born among a group of clinicians and researchers.'), 'active' => false],
    ['year' => '2020', 'desc' => Setting::get('about_hist_2020' . $langSuffix, $isId ? 'Jejaring awal terbentuk dan pelibatan komunitas ilmiah dimulai.' : 'Initial network formed and community engagements began.'), 'active' => false],
    ['year' => '2022', 'desc' => Setting::get('about_hist_2022' . $langSuffix, $isId ? 'INI resmi didirikan sebagai platform kolaboratif berjangkauan nasional.' : 'INI officially established as a collaborative platform with national reach.'), 'active' => false],
    ['year' => '2024', 'desc' => Setting::get('about_hist_2024' . $langSuffix, $isId ? 'Ekspansi program, kemitraan global, dan simposium ilmiah di seluruh nusantara.' : 'Expanded programs, partnerships, and scientific events across Indonesia.'), 'active' => false],
    ['year' => '2025+', 'desc' => Setting::get('about_hist_2025' . $langSuffix, $isId ? 'Terus bertumbuh menciptakan dampak lebih besar — Indonesia yang lebih sehat.' : 'Continuing to grow for greater impact — a healthier Indonesia.'), 'active' => true],
];

$ctaTitle = Setting::get('about_cta_title' . $langSuffix, $isId ? 'Bergabung dengan Komunitas Kami' : 'Join Our Community');
$ctaDesc  = Setting::get('about_cta_desc' . $langSuffix, $isId ? 'Jadilah bagian dari jaringan profesional, mahasiswa, dan mitra yang berdedikasi memajukan neurosains demi Indonesia yang lebih baik.' : 'Be part of a growing network of professionals, students, and partners dedicated to advancing neuroscience for a better Indonesia.');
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
        <span><?= $isId ? 'Tentang INI' : 'About INI' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines"><?= $heroTitleStyled ?></h1>
      <p class="ini-te-bordered-copy"><?= e($heroSubtitle) ?></p>
    </div>
  </section>

  <!-- 2. Main Editorial Body with Sticky Sidebar -->
  <section class="ini-te-section pt-4">
    <div class="ini-te-wrap">
      <div class="ini-te-sidebar-split">

        <!-- Sticky Sub-Navigation Sidebar -->
        <aside class="ini-te-sidebar-card" aria-label="<?= $isId ? 'Navigasi Bagian' : 'Section Navigation' ?>">
          <a href="#about-ini" class="ini-te-subnav-link is-active">
            <i class="bi bi-building" aria-hidden="true"></i>
            <span><?= $isId ? 'Tentang INI' : 'About INI' ?></span>
          </a>
          <a href="#vision-mission" class="ini-te-subnav-link">
            <i class="bi bi-bullseye" aria-hidden="true"></i>
            <span><?= $isId ? 'Visi & Misi' : 'Vision & Mission' ?></span>
          </a>
          <a href="#history" class="ini-te-subnav-link">
            <i class="bi bi-clock-history" aria-hidden="true"></i>
            <span><?= $isId ? 'Sejarah & Perjalanan' : 'History & Journey' ?></span>
          </a>
          <a href="#fast" class="ini-te-subnav-link">
            <i class="bi bi-heart-pulse" aria-hidden="true"></i>
            <span><?= $isId ? 'Protokol Stroke FAST' : 'Stroke FAST Protocol' ?></span>
          </a>
          <a href="<?= BASE_URL ?>leadership" class="ini-te-subnav-link">
            <i class="bi bi-diagram-3" aria-hidden="true"></i>
            <span><?= $isId ? 'Struktur Organisasi' : 'Leadership Structure' ?></span>
          </a>
          <a href="<?= BASE_URL ?>leadership#governance" class="ini-te-subnav-link" id="governance">
            <i class="bi bi-shield-check" aria-hidden="true"></i>
            <span><?= $isId ? 'Tata Kelola (Governance)' : 'Governance' ?></span>
          </a>
        </aside>

        <!-- Main Content Flow -->
        <div class="d-flex flex-column gap-4">

          <!-- Intro & Institutional Quote -->
          <div id="about-ini" class="ini-te-panel" data-ini-reveal>
            <div class="row g-4 align-items-stretch">
              <div class="col-12 col-lg-8">
                <span class="ini-te-kicker"><?= $isId ? 'Profil Institusi' : 'Institutional Profile' ?></span>
                <h2 class="h3 fw-bold text-white mb-3"><?= e($introTitle) ?></h2>
                <p class="ini-te-subcopy mb-3"><?= nl2br(e($introP1)) ?></p>
                <p class="ini-te-subcopy mb-0"><?= nl2br(e($introP2)) ?></p>
              </div>
              <div class="col-12 col-lg-4">
                <div class="ini-te-panel-glass h-100 d-flex flex-column justify-content-between">
                  <div style="font-size:48px; line-height:1; color:var(--ini-accent); opacity:0.55;">&ldquo;</div>
                  <p class="fw-semibold text-white mb-3" style="font-size:16px; line-height:1.45;">
                    <?= e($quoteText) ?>
                  </p>
                  <div style="height:2px; width:44px; background:var(--ini-accent);"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Who We Are Split Card -->
          <div class="ini-te-panel" data-ini-reveal>
            <div class="row g-4 align-items-center">
              <div class="col-12 col-md-7">
                <div class="d-flex align-items-center gap-2 mb-3">
                  <span class="ini-te-feature-badge"><i class="bi bi-people-fill" aria-hidden="true"></i></span>
                  <h3 class="h5 fw-bold text-white mb-0"><?= e($whoTitle) ?></h3>
                </div>
                <p class="ini-te-subcopy mb-0"><?= nl2br(e($whoText)) ?></p>
              </div>
              <div class="col-12 col-md-5">
                <div class="ini-te-stack-card">
                  <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="<?= e($whoTitle) ?>" loading="lazy">
                  <div class="ini-te-stack-caption">
                    <div>
                      <div class="ini-te-stack-label"><?= e($whoMottoTitle) ?></div>
                      <div style="font-size:11px; color:var(--ini-accent-soft);"><?= e($whoMottoSub) ?></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Mission 2x2 Grid & Vision Banner -->
          <div id="vision-mission" class="pt-2" data-ini-reveal>
            <span id="vision"></span>
            <span class="ini-te-kicker"><?= $isId ? 'Arah Strategis' : 'Strategic Purpose' ?></span>
            <h3 class="h3 fw-bold text-white mb-2">
              <?= $isId ? 'Misi &amp; <span class="ini-te-accent">Visi Kami</span>' : 'Our Mission &amp; <span class="ini-te-accent">Vision</span>' ?>
            </h3>
            <p class="ini-te-bordered-copy mb-4">
              <?= $isId ? 'Kami bekerja bersama untuk menerjemahkan ilmu neurosains menjadi solusi nyata:' : 'We collaborate across disciplines to turn neuroscience breakthroughs into real-world health impact:' ?>
            </p>

            <div class="ini-te-grid-2 mb-4" data-ini-stagger>
              <?php
              $missions = [
                  ['icon' => 'bi-bezier2', 'title' => $mission1Title, 'desc' => $mission1Desc],
                  ['icon' => 'bi-book-half', 'title' => $mission2Title, 'desc' => $mission2Desc],
                  ['icon' => 'bi-people-fill', 'title' => $mission3Title, 'desc' => $mission3Desc],
                  ['icon' => 'bi-globe-americas', 'title' => $mission4Title, 'desc' => $mission4Desc],
              ];
              foreach ($missions as $ms): ?>
              <div class="ini-te-panel" data-ini-stagger-item>
                <span class="ini-te-feature-badge mb-3"><i class="bi <?= $ms['icon'] ?>" aria-hidden="true"></i></span>
                <h4 class="h6 fw-semibold text-white mb-2"><?= e($ms['title']) ?></h4>
                <p class="ini-te-subcopy small mb-0"><?= e($ms['desc']) ?></p>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="ini-te-panel-glass">
              <div class="row g-4 align-items-center">
                <div class="col-12 col-md-7">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="ini-te-feature-badge"><i class="bi bi-eye-fill" aria-hidden="true"></i></span>
                    <h4 class="h5 fw-bold text-white mb-0"><?= e($visionTitle) ?></h4>
                  </div>
                  <p class="ini-te-subcopy mb-0"><?= e($visionText) ?></p>
                </div>
                <div class="col-12 col-md-5 d-flex flex-column align-items-start align-items-md-end justify-content-center gap-3">
                  <div class="fw-bold text-white text-md-end" style="font-size:18px; line-height:1.3;">
                    <?= strip_tags($visionSlogan, '<br>') ?>
                  </div>
                  <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-primary">
                    <span><?= $isId ? 'Gabung INI' : 'Join INI' ?></span>
                    <span class="ini-arrow" aria-hidden="true">&rarr;</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Core Values (5 Pillars) -->
          <div class="pt-2" data-ini-reveal>
            <span class="ini-te-kicker"><?= $isId ? 'Nilai Institusi' : 'Institutional Values' ?></span>
            <h3 class="h3 fw-bold text-white mb-4">
              <?= $isId ? 'Nilai-Nilai <span class="ini-te-accent">Utama</span>' : 'Core <span class="ini-te-accent">Values</span>' ?>
            </h3>
            <div class="ini-te-grid-3" data-ini-stagger>
              <?php foreach ($values as $val): ?>
              <div class="ini-te-panel" data-ini-stagger-item>
                <span class="ini-te-feature-badge mb-3"><i class="bi <?= $val['icon'] ?>" aria-hidden="true"></i></span>
                <h4 class="h6 fw-semibold text-white mb-2"><?= e($val['title']) ?></h4>
                <p class="ini-te-subcopy small mb-0"><?= e($val['desc']) ?></p>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Our Journey (Travel Ease Frosted Timeline) -->
          <div id="history" class="ini-te-panel-glass" data-ini-reveal>
            <span class="ini-te-kicker"><?= $isId ? 'Tonggak Sejarah' : 'Milestones' ?></span>
            <h3 class="h3 fw-bold text-white mb-4">
              <?= $isId ? 'Perjalanan <span class="ini-te-accent">Kami</span> (2018 &ndash; 2025+)' : 'Our <span class="ini-te-accent">Journey</span> (2018 &ndash; 2025+)' ?>
            </h3>

            <div class="ini-te-timeline-list">
              <?php foreach ($milestones as $mIdx => $ms): ?>
              <div class="ini-te-timeline-row" style="grid-template-columns: 28px minmax(0, 1fr);">
                <div class="ini-te-node-col"><span class="ini-te-node-dot<?= !empty($ms['active']) ? ' is-urgent' : '' ?>" style="<?= !empty($ms['active']) ? 'background:#FFFFFF; box-shadow:0 0 0 3px rgba(96,165,250,0.65);' : '' ?>"></span></div>
                <div class="pb-2">
                  <span class="ini-te-outline-badge mb-1"><?= e($ms['year']) ?></span>
                  <p class="ini-te-subcopy mb-0"><?= e($ms['desc']) ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Why INI Matters + Stroke FAST Reference (#fast / #privacy / #faq anchors) -->
          <div id="fast" class="ini-te-panel" data-ini-reveal>
            <span id="privacy"></span>
            <span id="faq"></span>
            <span class="ini-te-kicker" style="color:#FCA5A5;"><?= $isId ? 'Keselamatan Publik &middot; World Stroke Alliance' : 'Public Safety &middot; World Stroke Alliance' ?></span>
            <h3 class="h4 fw-bold text-white mb-2">
              <?= $isId ? 'Mengapa INI Penting &amp; Protokol <span class="ini-te-accent">FAST Stroke</span>' : 'Why INI Matters &amp; <span class="ini-te-accent">Act FAST</span> Protocol' ?>
            </h3>
            <p class="ini-te-subcopy mb-4">
              <?= $isId
                ? 'Stroke adalah gawat darurat medis. Penanganan dalam Golden Period (4.5 jam pertama) menyelamatkan jaringan otak dan mencegah kecacatan permanen.'
                : 'Stroke is a time-critical medical emergency. Hospital care within the 4.5-hour Golden Period prevents permanent brain injury.' ?>
            </p>
            <div class="ini-te-grid-4">
              <div class="ini-te-panel-glass text-center">
                <div class="h4 fw-bold text-info mb-1"><?= $isId ? 'Se' : 'F' ?></div>
                <div class="fw-semibold text-white small"><?= $isId ? 'Senyum Mencong' : 'Face Drooping' ?></div>
              </div>
              <div class="ini-te-panel-glass text-center">
                <div class="h4 fw-bold text-info mb-1"><?= $isId ? 'Ge' : 'A' ?></div>
                <div class="fw-semibold text-white small"><?= $isId ? 'Gerak Melemah' : 'Arm Weakness' ?></div>
              </div>
              <div class="ini-te-panel-glass text-center">
                <div class="h4 fw-bold text-info mb-1"><?= $isId ? 'Ra' : 'S' ?></div>
                <div class="fw-semibold text-white small"><?= $isId ? 'Bicara Pelo' : 'Speech Slurred' ?></div>
              </div>
              <div class="ini-te-panel-glass text-center" style="background:rgba(220,38,38,0.85); border-color:rgba(252,165,165,0.6);">
                <div class="h4 fw-bold text-white mb-1"><?= $isId ? 'Ke RS' : 'T' ?></div>
                <div class="fw-semibold text-white small"><?= $isId ? 'IGD 4.5 Jam!' : 'Call ER Now!' ?></div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- 3. Pre-Footer Conversion Strip -->
  <section class="ini-te-prefooter" data-ini-reveal>
    <div class="ini-te-wrap">
      <div class="ini-te-cta-row border-0 pb-0 mb-0">
        <div style="max-width:620px;">
          <span class="ini-te-kicker">INDONESIA NEUROSCIENCE INSTITUTE</span>
          <h2 class="ini-te-h2 mb-2"><?= e($ctaTitle) ?></h2>
          <p class="ini-te-subcopy mb-0"><?= nl2br(e($ctaDesc)) ?></p>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-primary">
            <span><?= $isId ? 'Daftar Anggota' : 'Become a Member' ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
          <a href="<?= BASE_URL ?>programs" class="ini-te-btn ini-te-btn-ghost">
            <span><?= $isId ? 'Jelajahi Program' : 'Explore Programs' ?></span>
          </a>
        </div>
      </div>
    </div>
  </section>

</div>
