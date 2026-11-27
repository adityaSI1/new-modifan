<?php
/**
 * View: Leadership & Committees (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var string $pageTitle
 * @var array $teamMembers
 * @var bool $isId
 */
$isId = ($current_lang ?? 'en') === 'id';

$regionFilter = trim($_GET['region'] ?? '');
$subspecialtyFilter = trim($_GET['subspecialty'] ?? '');

$execBoard = [
    ['name' => 'Prof. Dr. dr. Arifin Nugroho, Sp.N(K)', 'role_id' => 'Ketua Umum', 'role_en' => 'PRESIDENT', 'inst' => 'Universitas Indonesia / Cipto Mangunkusumo General Hospital', 'short' => 'Universitas Indonesia &middot; RSCM', 'email' => 'arifin.nugroho@ini.or.id', 'photo' => 'uploads/avatars/dr_irawan.jpg', 'bio' => 'Senior consultant in neurovascular and stroke intervention. Leading national researcher in cerebral ischemia and neuroprotective strategies.'],
    ['name' => 'Prof. Dr. dr. Meutia Rizky, Sp.S(K)', 'role_id' => 'Wakil Ketua Umum', 'role_en' => 'VICE PRESIDENT', 'inst' => 'Universitas Gadjah Mada / Dr. Sardjito General Hospital', 'short' => 'Universitas Gadjah Mada &middot; RS Sardjito', 'email' => 'meutia.rizky@ini.or.id', 'photo' => 'uploads/avatars/dr_maya.jpg', 'bio' => 'Specialist in cognitive neuroscience, dementia, and neurodegenerative disorder pathways across Southeast Asian populations.'],
    ['name' => 'Dr. dr. Budi Santoso, Sp.N', 'role_id' => 'Sekretaris Jenderal', 'role_en' => 'SECRETARY GENERAL', 'inst' => 'Universitas Airlangga / Dr. Soetomo General Hospital', 'short' => 'Universitas Airlangga &middot; RS Dr. Soetomo', 'email' => 'budi.santoso@ini.or.id', 'photo' => 'uploads/avatars/dr_budi.jpg', 'bio' => 'Expert in neuro-critical care and medical informatics. Coordinates INI secretariat operations and multi-center clinical trials.'],
    ['name' => 'Dr. dr. Siti Rahmawati, Sp.N(K)', 'role_id' => 'Bendahara Umum', 'role_en' => 'TREASURER', 'inst' => 'Universitas Padjadjaran / Dr. Hasan Sadikin General Hospital', 'short' => 'Universitas Padjadjaran &middot; RSHS', 'email' => 'siti.rahmawati@ini.or.id', 'photo' => 'uploads/avatars/dr_sari.png', 'bio' => 'Consultant in neuro-immunology and multiple sclerosis. Manages institute research endowments and fiscal compliance.'],
];

$boardMembers = [
    ['name' => 'Prof. Dr. dr. Bambang Setiawan, Sp.N(K)', 'inst' => 'Universitas Diponegoro', 'region' => 'jateng', 'subspecialty' => 'stroke', 'photo' => 'uploads/avatars/prof_ahmad.jpg'],
    ['name' => 'Prof. Dr. dr. Dewi Lestari, Sp.KJ(K)', 'inst' => 'Universitas Sumatera Utara', 'region' => 'sumatera', 'subspecialty' => 'headache', 'photo' => 'uploads/avatars/dr_maya.jpg'],
    ['name' => 'Dr. dr. I Made Sudarma, Sp.N(K)', 'inst' => 'Universitas Udayana', 'region' => 'sulawesi', 'subspecialty' => 'epilepsy', 'photo' => 'uploads/avatars/dr_budi.jpg'],
    ['name' => 'Prof. Dr. dr. Rina Hamidah, Sp.S(K)', 'inst' => 'Universitas Hasanuddin', 'region' => 'sulawesi', 'subspecialty' => 'stroke', 'photo' => 'uploads/avatars/dr_sari.png'],
    ['name' => 'Dr. dr. Andika Pratama, Sp.N', 'inst' => 'Universitas Brawijaya', 'region' => 'jatim', 'subspecialty' => 'movement', 'photo' => 'uploads/avatars/dr_farhan.jpg'],
    ['name' => 'Prof. Dr. dr. Sylvia Tanuwidjaya, Ph.D', 'inst' => 'Institut Teknologi Bandung', 'region' => 'jabar', 'subspecialty' => 'pediatric', 'photo' => 'uploads/avatars/dr_maya.jpg'],
    ['name' => 'Dr. dr. Faisal Rahman, Sp.N(K)', 'inst' => 'Universitas Andalas', 'region' => 'sumatera', 'subspecialty' => 'epilepsy', 'photo' => 'uploads/avatars/dr_irawan.jpg'],
    ['name' => 'Prof. Dr. dr. Lina Kusuma, Sp.KJ(K)', 'inst' => 'Universitas Sebelas Maret', 'region' => 'jateng', 'subspecialty' => 'headache', 'photo' => 'uploads/avatars/dr_sari.png'],
];

$advisors = [
    ['name' => 'Prof. John D. Smith, MD, PhD', 'country' => 'USA', 'inst' => 'Harvard Medical School, United States', 'photo' => 'uploads/avatars/dr_farhan.jpg', 'bio' => 'Pioneer in molecular neurology and translational therapeutics for neurodegenerative diseases. Advises on INI clinical research protocols.'],
    ['name' => 'Prof. Yoko Tanaka, MD, PhD', 'country' => 'JAPAN', 'inst' => 'The University of Tokyo, Japan', 'photo' => 'uploads/avatars/prof_tanaka.jpg', 'bio' => 'Leading scholar in computational neural networks and functional connectome mapping. Facilitates Japan-Indonesia collaborative grants.'],
    ['name' => 'Prof. Michael Berwick, PhD', 'country' => 'AUSTRALIA', 'inst' => 'University of Melbourne, Australia', 'photo' => 'uploads/avatars/prof_ahmad.jpg', 'bio' => 'Expert in neural genomics and population neuroscience in the Asia-Pacific region. Guides INI fellow exchange programs.'],
    ['name' => 'Prof. Raymond Chua, MD, PhD', 'country' => 'SINGAPORE', 'inst' => 'National University of Singapore (NUS)', 'photo' => 'uploads/avatars/dr_budi.jpg', 'bio' => 'Advisor on ASEAN health accreditation and neuro-technology standardization across Southeast Asia.'],
];

$committees = [
    ['icon' => 'bi-people-fill', 'title_id' => 'Komite Keanggotaan', 'title_en' => 'Membership Committee', 'desc_id' => 'Mengembangkan dan merangkul komunitas anggota profesional kami di seluruh Indonesia.', 'desc_en' => 'Grow and engage our community of medical and research professionals.', 'url' => 'membership'],
    ['icon' => 'bi-diagram-3-fill', 'title_id' => 'Komite Ilmiah', 'title_en' => 'Scientific Committee', 'desc_id' => 'Mengawasi program ilmiah, simposium berkala, dan inisiatif riset klinis.', 'desc_en' => 'Oversee scientific programs, symposiums, and clinical research initiatives.', 'url' => 'science-education'],
    ['icon' => 'bi-book-half', 'title_id' => 'Komite Pendidikan', 'title_en' => 'Education Committee', 'desc_id' => 'Merancang program pendidikan kedokteran berkelanjutan dan fellowship internasional.', 'desc_en' => 'Develop and support continuous medical education and fellowship programs.', 'url' => 'programs'],
    ['icon' => 'bi-file-earmark-text-fill', 'title_id' => 'Komite Publikasi', 'title_en' => 'Publication Committee', 'desc_id' => 'Memajukan diseminasi pengetahuan melalui jurnal ilmiah bereputasi dan media resmi.', 'desc_en' => 'Advance knowledge sharing through peer-reviewed journals and official media.', 'url' => 'news-media'],
    ['icon' => 'bi-globe-americas', 'title_id' => 'Komite Hubungan Internasional', 'title_en' => 'International Relations Committee', 'desc_id' => 'Membangun kemitraan global dan kolaborasi saintifik lintas batas.', 'desc_en' => 'Build international partnerships and global collaborative research networks.', 'url' => 'about'],
];
?>
<div class="home-arch ini-subpage">

  <!-- 1. Atmospheric Hero -->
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
        <span><?= $isId ? 'Kepemimpinan &amp; Komite' : 'Leadership &amp; Committees' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? '<span class="ini-te-accent">Dewan Pimpinan</span> &amp; Komite' : '<span class="ini-te-accent">Leadership</span> &amp; Committees' ?>
      </h1>
      <p class="ini-te-bordered-copy">
        <?= $isId
          ? 'INI dipandu oleh para pakar neurologi klinis, peneliti, dan pemimpin akademik yang berdedikasi memajukan neurosains kelas dunia di Indonesia.'
          : 'INI is guided by distinguished clinical neurologists, biomedical scientists, and academic leaders advancing neuroscience across Indonesia.' ?>
      </p>
    </div>
  </section>

  <!-- Sticky Section Anchor Nav -->
  <div class="ini-te-subnav-bar">
    <div class="ini-te-wrap">
      <div class="ini-te-subnav-pills">
        <a href="#exec-board" class="ini-te-subnav-link is-active"><?= $isId ? 'Pengurus Harian' : 'Executive Board' ?></a>
        <a href="#board-members" class="ini-te-subnav-link"><?= $isId ? 'Anggota Dewan' : 'Regional Board' ?></a>
        <a href="#advisory-board" class="ini-te-subnav-link"><?= $isId ? 'Penasihat Global' : 'Advisory Board' ?></a>
        <a href="#committees" class="ini-te-subnav-link"><?= $isId ? 'Komite Kerja' : 'Committees' ?></a>
        <a href="#governance" class="ini-te-subnav-link"><?= $isId ? 'Tata Kelola' : 'Governance' ?></a>
      </div>
    </div>
  </div>

  <?php if ($regionFilter !== '' || $subspecialtyFilter !== ''): ?>
  <section class="ini-te-wrap pt-4">
    <div class="ini-te-panel-glass d-flex flex-wrap align-items-center justify-content-between gap-3">
      <div>
        <span class="ini-te-kicker mb-1"><?= $isId ? 'Filter Direktori Dokter &amp; Pakar Aktif' : 'Active Specialist Filter' ?></span>
        <div class="text-white small fw-semibold">
          <?= $isId ? 'Menampilkan pimpinan &amp; perwakilan wilayah' : 'Showing leaders &amp; regional specialists' ?>
          <?php if ($regionFilter): ?> &middot; <?= $isId ? 'Wilayah:' : 'Region:' ?> <span class="text-info"><?= e(strtoupper($regionFilter)) ?></span><?php endif; ?>
          <?php if ($subspecialtyFilter): ?> &middot; <?= $isId ? 'Peminatan:' : 'Subspecialty:' ?> <span class="text-info"><?= e(ucfirst($subspecialtyFilter)) ?></span><?php endif; ?>
        </div>
      </div>
      <a href="<?= BASE_URL ?>leadership" class="ini-te-btn ini-te-btn-ghost py-2 px-3" style="font-size:12px;">
        <?= $isId ? 'Tampilkan Semua' : 'Show All Leaders' ?>
      </a>
    </div>
  </section>
  <?php endif; ?>

  <!-- 2. Executive Board -->
  <section class="ini-te-section pb-4" id="exec-board">
    <span id="exec"></span>
    <div class="ini-te-wrap">
      <div class="mb-4" data-ini-reveal>
        <span class="ini-te-kicker">EXECUTIVE LEADERSHIP</span>
        <h2 class="ini-te-h2" data-ini-split="lines">
          <?= $isId ? 'Dewan <span class="ini-te-accent">Pengurus Harian</span>' : '<span class="ini-te-accent">Executive</span> Board' ?>
        </h2>
        <p class="ini-te-bordered-copy">
          <?= $isId
            ? 'Memegang kepemimpinan strategis dan mengawasi arah kebijakan ilmiah serta tata kelola INI secara menyeluruh.'
            : 'Provides strategic leadership and oversees institutional policy, governance, and clinical initiatives nationwide.' ?>
        </p>
      </div>

      <div class="ini-te-grid-4" data-ini-stagger>
        <?php foreach ($execBoard as $leader):
          $roleTxt = $isId ? $leader['role_id'] : $leader['role_en'];
        ?>
        <div class="ini-te-profile-card" data-ini-stagger-item>
          <div class="ini-te-profile-photo">
            <img src="<?= BASE_URL . e($leader['photo']) ?>" alt="<?= e($leader['name']) ?>">
            <span class="ini-te-profile-tag"><?= e($roleTxt) ?></span>
          </div>
          <div class="ini-te-profile-body">
            <div>
              <h3 class="h6 fw-bold text-white mb-2"><?= e($leader['name']) ?></h3>
              <div class="small" style="color:var(--ini-text-muted-light); font-size:12.5px;"><?= $leader['short'] ?></div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-3 border-top border-white border-opacity-10">
              <div class="ini-te-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="ini-te-social-sq" title="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                <a href="mailto:<?= e($leader['email']) ?>" class="ini-te-social-sq" title="Email"><i class="bi bi-envelope" aria-hidden="true"></i></a>
              </div>
              <button type="button"
                onclick="openLeaderModal(<?= htmlspecialchars(json_encode($leader['name']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($roleTxt), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($leader['inst']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($leader['bio']), ENT_QUOTES) ?>, '<?= BASE_URL . e($leader['photo']) ?>')"
                class="btn btn-sm p-0 border-0 bg-transparent ini-te-link" style="font-size:12.5px;">
                <span><?= $isId ? 'Profil' : 'Profile' ?></span>
                <span aria-hidden="true">&rarr;</span>
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. Regional Board Members -->
  <section class="ini-te-section py-5" id="board-members">
    <span id="board"></span>
    <div class="ini-te-wrap">
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-ini-reveal>
        <div>
          <span class="ini-te-kicker"><?= $isId ? 'Jejaring Akademik Nasional' : 'National Representation' ?></span>
          <h2 class="ini-te-h2 mb-0" data-ini-split="lines">
            <?= $isId ? 'Anggota <span class="ini-te-accent">Dewan Pakar</span> Wilayah' : '<span class="ini-te-accent">Board</span> Members' ?>
          </h2>
        </div>
        <a href="#committees" class="ini-te-btn ini-te-btn-ghost py-2 px-3" style="font-size:12.5px;">
          <span><?= $isId ? 'Direktori Komite' : 'Committee Directory' ?></span>
          <span class="ini-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </div>

      <div class="ini-te-grid-4" data-ini-stagger>
        <?php foreach ($boardMembers as $bm):
          $matchHighlight = ($regionFilter !== '' && $bm['region'] === $regionFilter) || ($subspecialtyFilter !== '' && $bm['subspecialty'] === $subspecialtyFilter);
        ?>
        <div class="ini-te-profile-card" style="<?= $matchHighlight ? 'border-color: var(--ini-accent); box-shadow: 0 0 0 1px var(--ini-accent);' : '' ?>" data-ini-stagger-item>
          <div class="ini-te-profile-photo">
            <img src="<?= BASE_URL . e($bm['photo']) ?>" alt="<?= e($bm['name']) ?>" loading="lazy">
          </div>
          <div class="ini-te-profile-body">
            <div>
              <h3 class="fw-semibold text-white mb-1" style="font-size:14.5px; line-height:1.35;"><?= e($bm['name']) ?></h3>
              <div class="small" style="color:var(--ini-accent-soft); font-size:12px;">
                <i class="bi bi-building me-1" aria-hidden="true"></i><?= e($bm['inst']) ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4. Scientific Advisory Board (International) -->
  <section class="ini-te-section py-5" id="advisory-board">
    <span id="advisory"></span>
    <div class="ini-te-wrap">
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-ini-reveal>
        <div>
          <span class="ini-te-kicker"><?= $isId ? 'Aliansi Global' : 'Global Scholars' ?></span>
          <h2 class="ini-te-h2 mb-0" data-ini-split="lines">
            <?= $isId ? 'Penasihat Ilmiah <span class="ini-te-accent">Internasional</span>' : '<span class="ini-te-accent">Scientific</span> Advisory Board' ?>
          </h2>
        </div>
        <a href="<?= BASE_URL ?>science-education" class="ini-te-btn ini-te-btn-ghost py-2 px-3" style="font-size:12.5px;">
          <span><?= $isId ? 'Riset &amp; Publikasi' : 'Research &amp; Publications' ?></span>
          <span class="ini-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </div>

      <div class="ini-te-grid-4" data-ini-stagger>
        <?php foreach ($advisors as $adv): ?>
        <div class="ini-te-profile-card" data-ini-stagger-item>
          <div class="ini-te-profile-photo">
            <img src="<?= BASE_URL . e($adv['photo']) ?>" alt="<?= e($adv['name']) ?>" loading="lazy">
            <span class="ini-te-profile-tag"><i class="bi bi-globe2 me-1" aria-hidden="true"></i><?= e($adv['country']) ?></span>
          </div>
          <div class="ini-te-profile-body">
            <div>
              <h3 class="h6 fw-bold text-white mb-1"><?= e($adv['name']) ?></h3>
              <div class="small" style="color:var(--ini-text-muted-light); font-size:12px;"><?= e($adv['inst']) ?></div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-3 border-top border-white border-opacity-10">
              <div class="ini-te-social-row">
                <a href="mailto:advisor@ini.or.id" class="ini-te-social-sq" title="Email"><i class="bi bi-envelope" aria-hidden="true"></i></a>
              </div>
              <button type="button"
                onclick="openLeaderModal(<?= htmlspecialchars(json_encode($adv['name']), ENT_QUOTES) ?>, 'INTERNATIONAL SCIENTIFIC ADVISOR', <?= htmlspecialchars(json_encode($adv['inst']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($adv['bio']), ENT_QUOTES) ?>, '<?= BASE_URL . e($adv['photo']) ?>')"
                class="btn btn-sm p-0 border-0 bg-transparent ini-te-link" style="font-size:12.5px;">
                <span><?= $isId ? 'Profil' : 'Profile' ?></span>
                <span aria-hidden="true">&rarr;</span>
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. Committees & Governance -->
  <section class="ini-te-section pt-4" id="committees">
    <div class="ini-te-wrap">
      <div class="mb-4" data-ini-reveal>
        <span class="ini-te-kicker"><?= $isId ? 'Pelaksana Strategis' : 'Working Committees' ?></span>
        <h2 class="ini-te-h2" data-ini-split="lines">
          <?= $isId ? 'Direktori <span class="ini-te-accent">Komite Kerja</span>' : 'Committee <span class="ini-te-accent">Directory</span>' ?>
        </h2>
      </div>

      <div class="ini-te-grid-3 mb-5" data-ini-stagger>
        <?php foreach ($committees as $cm): ?>
        <div class="ini-te-panel d-flex flex-column justify-content-between" data-ini-stagger-item>
          <div>
            <span class="ini-te-feature-badge mb-3"><i class="bi <?= $cm['icon'] ?>" aria-hidden="true"></i></span>
            <h3 class="h6 fw-semibold text-white mb-2"><?= e($isId ? $cm['title_id'] : $cm['title_en']) ?></h3>
            <p class="ini-te-subcopy small mb-3"><?= e($isId ? $cm['desc_id'] : $cm['desc_en']) ?></p>
          </div>
          <a href="<?= BASE_URL . e($cm['url']) ?>" class="ini-te-link" style="font-size:12.5px;">
            <span><?= $isId ? 'Pelajari selengkapnya' : 'Learn more' ?></span>
            <span aria-hidden="true">&rarr;</span>
          </a>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Governance Panel -->
      <div id="governance" class="ini-te-panel-glass" data-ini-reveal>
        <div class="row g-4 align-items-center">
          <div class="col-12 col-lg-4">
            <div class="ini-te-stack-card">
              <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="INI Governance" loading="lazy">
              <div class="ini-te-stack-caption">
                <span class="ini-te-stack-label">Scientific Council &amp; Board of Trustees</span>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-4">
            <span class="ini-te-kicker">INI GOVERNANCE</span>
            <h3 class="h4 fw-bold text-white mb-2">
              <?= $isId ? 'Tata Kelola yang Baik untuk <span class="ini-te-accent">Dampak</span> Lebih Besar' : 'Good Governance for <span class="ini-te-accent">Greater Impact</span>' ?>
            </h3>
            <p class="ini-te-subcopy small mb-3">
              <?= $isId
                ? 'INI berkomitmen pada tata kelola transparan, inklusif, dan akuntabel bersama rumah sakit rujukan, perguruan tinggi, dan mitra kesehatan dunia.'
                : 'INI upholds transparent, inclusive, and accountable governance with teaching hospitals, ministries, and global alliances.' ?>
            </p>
            <a href="<?= BASE_URL ?>about#vision-mission" class="ini-te-link" style="font-size:13px;">
              <span><?= $isId ? 'Visi &amp; Tata Kelola' : 'Vision &amp; Mission' ?></span>
              <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
          <div class="col-12 col-lg-4">
            <div class="ini-te-grid-2" style="gap:12px;">
              <div class="ini-te-panel p-3">
                <div class="fw-semibold text-white small mb-1"><i class="bi bi-shield-check text-info me-1" aria-hidden="true"></i><?= $isId ? 'Transparansi' : 'Transparency' ?></div>
                <div class="small" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Keputusan akuntabel' : 'Open decision-making' ?></div>
              </div>
              <div class="ini-te-panel p-3">
                <div class="fw-semibold text-white small mb-1"><i class="bi bi-diagram-3 text-info me-1" aria-hidden="true"></i><?= $isId ? 'Kolaborasi' : 'Collaboration' ?></div>
                <div class="small" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Sinergi lintas senter' : 'Multi-center synergy' ?></div>
              </div>
              <div class="ini-te-panel p-3">
                <div class="fw-semibold text-white small mb-1"><i class="bi bi-people text-info me-1" aria-hidden="true"></i><?= $isId ? 'Inklusivitas' : 'Inclusivity' ?></div>
                <div class="small" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Representasi 34+ prov.' : '34+ province reach' ?></div>
              </div>
              <div class="ini-te-panel p-3">
                <div class="fw-semibold text-white small mb-1"><i class="bi bi-award text-info me-1" aria-hidden="true"></i><?= $isId ? 'Keberlanjutan' : 'Sustainability' ?></div>
                <div class="small" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Nilai jangka panjang' : 'Long-term legacy' ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<!-- Leader Profile Detail Interactive Modal -->
<div id="leaderModal" class="ini-te-modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="modalLeaderName">
  <div class="ini-te-modal-dialog p-4 p-md-5 position-relative">
    <button type="button" onclick="closeLeaderModal()" class="ini-vision-close" aria-label="<?= $isId ? 'Tutup' : 'Close' ?>">&times;</button>

    <div class="d-flex gap-3 align-items-center mb-3">
      <div style="width:84px; height:84px; border-radius:12px; overflow:hidden; background:#F1F5F9; border:2px solid #DBEAFE; flex-shrink:0;">
        <img id="modalLeaderPhoto" src="<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg" alt="Leader" style="width:100%; height:100%; object-fit:cover; object-position:top center;">
      </div>
      <div>
        <span id="modalLeaderBadge" class="badge bg-primary text-white fw-bold mb-1" style="font-size:10px; letter-spacing:0.06em;">ROLE</span>
        <h3 id="modalLeaderName" class="h5 fw-bold mb-1" style="color:#082B5A;">Name</h3>
        <p id="modalLeaderInst" class="text-secondary small mb-0 fw-semibold">Institution</p>
      </div>
    </div>

    <hr class="border-secondary-subtle my-3">
    <h4 class="h6 fw-bold mb-2" style="color:#082B5A;"><?= $isId ? 'Biografi &amp; Lingkup Kepemimpinan' : 'Biography &amp; Leadership Scope' ?></h4>
    <p id="modalLeaderBio" class="text-secondary small mb-4" style="line-height:1.65;"></p>

    <div class="d-flex justify-content-end gap-2">
      <button type="button" onclick="closeLeaderModal()" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
        <?= $isId ? 'Tutup' : 'Close' ?>
      </button>
      <a href="<?= BASE_URL ?>contact" class="btn btn-primary btn-sm px-3 fw-semibold" style="background:#1565C0; border-color:#1565C0;">
        <?= $isId ? 'Hubungi Sekretariat INI' : 'Contact Secretariat' ?>
      </a>
    </div>
  </div>
</div>

<script>
function openLeaderModal(name, role, institution, bio, imageSrc) {
  document.getElementById('modalLeaderName').innerText = name;
  document.getElementById('modalLeaderBadge').innerText = role;
  document.getElementById('modalLeaderInst').innerText = institution;
  document.getElementById('modalLeaderBio').innerText = bio;
  var photoElem = document.getElementById('modalLeaderPhoto');
  if (imageSrc) {
    photoElem.src = imageSrc;
    photoElem.style.display = 'block';
  }
  document.getElementById('leaderModal').style.display = 'flex';
}
function closeLeaderModal() {
  document.getElementById('leaderModal').style.display = 'none';
}
window.addEventListener('click', function(e) {
  var modal = document.getElementById('leaderModal');
  if (e.target === modal) closeLeaderModal();
});
</script>
