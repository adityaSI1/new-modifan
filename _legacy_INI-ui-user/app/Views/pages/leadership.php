<?php
/**
 * View: Leadership & Committees
 * Variables available:
 * @var string $pageTitle
 * @var array $teamMembers
 * @var bool $isId
 */
$isId = ($current_lang ?? 'en') === 'id';
?>

<!-- Leadership Hero Section (Indonesian Bali Temple & Glowing Brain Hologram Backdrop) -->
<section class="leadership-page-hero">
  <div class="container leadership-hero-container">
    <div class="row align-items-center">
      <!-- Left Hero Text Content -->
      <div class="col-12 col-lg-8">
        <div class="about-breadcrumbs">
          <a href="<?= BASE_URL ?>"><?= $isId ? 'Beranda' : 'Home' ?></a>
          <span>&gt;</span>
          <span><?= $isId ? 'Dewan Pimpinan & Komite' : 'Leadership & Committees' ?></span>
        </div>
        <h1 class="about-hero-title">
          <?= $isId ? 'Dewan Pimpinan & Komite' : 'Leadership & Committees' ?>
        </h1>
        <h2 class="h5 fw-bold mb-2" style="letter-spacing: -0.2px; color: #93C5FD;">
          <?= $isId ? 'Memandu Kolaborasi. Memajukan Neurosains.' : 'Guiding Collaboration. Advancing Neuroscience.' ?>
        </h2>
        <p class="about-hero-subtitle">
          <?= $isId 
              ? 'INI dipandu oleh tim kepemimpinan dan komite berdedikasi tinggi yang bersinergi memajukan misi kami — mewujudkan neurosains kelas dunia demi Indonesia yang lebih sehat dan masa depan yang lebih cerah.' 
              : 'INI is guided by a dedicated team of leaders and committees who work together to drive our mission forward — advancing neuroscience for a healthier Indonesia and a brighter tomorrow.' ?>
        </p>
      </div>

      <!-- Right Spacer for Temple, Brain Hologram & Indonesia Taglines -->
      <div class="col-12 col-lg-4">
        <!-- Transparent background display from banner image -->
      </div>
    </div>
  </div>
</section>

<!-- Main Leadership Content Area -->
<div class="py-5" style="background: #FAFAFB;">
  <div class="container">

    <!-- 1. Executive Board Section -->
    <section class="mb-5" id="exec-board">
      <div class="leader-section-header">
        <div>
          <h2 class="leader-section-title"><?= $isId ? 'Dewan Pengurus Harian (Executive Board)' : 'Executive Board' ?></h2>
          <p class="leader-section-desc">
            <?= $isId 
                ? 'Dewan Pengurus Harian memegang kepemimpinan strategis dan mengawasi arah kebijakan serta operasional INI secara menyeluruh.' 
                : 'The Executive Board provides strategic leadership and oversees the overall direction of INI.' ?>
          </p>
        </div>
      </div>

      <div class="exec-board-grid">
        <!-- 1. President -->
        <div class="leader-exec-card">
          <div class="leader-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg" alt="Prof. Dr. dr. Arifin Nugroho, Sp.N(K)">
            <div class="leader-photo-overlay">
              <span class="leader-badge-pill"><?= $isId ? 'Ketua Umum' : 'PRESIDENT' ?></span>
            </div>
          </div>
          <div class="leader-exec-content">
            <h3 class="leader-name">Prof. Dr. dr. Arifin Nugroho, Sp.N(K)</h3>
            <div class="leader-affil">
              <strong>Universitas Indonesia</strong><br>
              Cipto Mangunkusumo General Hospital
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:arifin.nugroho@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
                <a href="<?= BASE_URL ?>science-education" class="leader-social-btn" title="Publications"><i class="bi bi-journal-text"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Prof. Dr. dr. Arifin Nugroho, Sp.N(K)', '<?= $isId ? 'Ketua Umum' : 'PRESIDENT' ?>', 'Universitas Indonesia / Cipto Mangunkusumo General Hospital', 'Senior consultant in neurovascular and stroke intervention. Leading national researcher in cerebral ischemia and neuroprotective strategies.', '<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>

        <!-- 2. Vice President -->
        <div class="leader-exec-card">
          <div class="leader-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_maya.jpg" alt="Prof. Dr. dr. Meutia Rizky, Sp.S(K)">
            <div class="leader-photo-overlay">
              <span class="leader-badge-pill"><?= $isId ? 'Wakil Ketua Umum' : 'VICE PRESIDENT' ?></span>
            </div>
          </div>
          <div class="leader-exec-content">
            <h3 class="leader-name">Prof. Dr. dr. Meutia Rizky, Sp.S(K)</h3>
            <div class="leader-affil">
              <strong>Universitas Gadjah Mada</strong><br>
              Dr. Sardjito General Hospital
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:meutia.rizky@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
                <a href="<?= BASE_URL ?>science-education" class="leader-social-btn" title="Publications"><i class="bi bi-journal-text"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Prof. Dr. dr. Meutia Rizky, Sp.S(K)', '<?= $isId ? 'Wakil Ketua Umum' : 'VICE PRESIDENT' ?>', 'Universitas Gadjah Mada / Dr. Sardjito General Hospital', 'Specialist in cognitive neuroscience, dementia, and neurodegenerative disorder pathways across Southeast Asian populations.', '<?= BASE_URL ?>uploads/avatars/dr_maya.jpg')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>

        <!-- 3. Secretary -->
        <div class="leader-exec-card">
          <div class="leader-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_budi.jpg" alt="Dr. dr. Budi Santoso, Sp.N">
            <div class="leader-photo-overlay">
              <span class="leader-badge-pill"><?= $isId ? 'Sekretaris Jenderal' : 'SECRETARY' ?></span>
            </div>
          </div>
          <div class="leader-exec-content">
            <h3 class="leader-name">Dr. dr. Budi Santoso, Sp.N</h3>
            <div class="leader-affil">
              <strong>Universitas Airlangga</strong><br>
              Dr. Soetomo General Hospital
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:budi.santoso@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
                <a href="<?= BASE_URL ?>science-education" class="leader-social-btn" title="Publications"><i class="bi bi-journal-text"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Dr. dr. Budi Santoso, Sp.N', '<?= $isId ? 'Sekretaris Jenderal' : 'SECRETARY GENERAL' ?>', 'Universitas Airlangga / Dr. Soetomo General Hospital', 'Expert in neuro-critical care and medical informatics. Coordinates INI secretariat operations and multi-center clinical trials.', '<?= BASE_URL ?>uploads/avatars/dr_budi.jpg')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>

        <!-- 4. Treasurer -->
        <div class="leader-exec-card">
          <div class="leader-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_sari.png" alt="Dr. dr. Siti Rahmawati, Sp.N(K)">
            <div class="leader-photo-overlay">
              <span class="leader-badge-pill"><?= $isId ? 'Bendahara Umum' : 'TREASURER' ?></span>
            </div>
          </div>
          <div class="leader-exec-content">
            <h3 class="leader-name">Dr. dr. Siti Rahmawati, Sp.N(K)</h3>
            <div class="leader-affil">
              <strong>Universitas Padjadjaran</strong><br>
              Dr. Hasan Sadikin General Hospital
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:siti.rahmawati@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
                <a href="<?= BASE_URL ?>science-education" class="leader-social-btn" title="Publications"><i class="bi bi-journal-text"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Dr. dr. Siti Rahmawati, Sp.N(K)', '<?= $isId ? 'Bendahara Umum' : 'TREASURER' ?>', 'Universitas Padjadjaran / Dr. Hasan Sadikin General Hospital', 'Consultant in neuro-immunology and multiple sclerosis. Manages institute research endowments and fiscal compliance.', '<?= BASE_URL ?>uploads/avatars/dr_sari.png')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Board Members Section -->
    <section class="mb-5" id="board-members">
      <div class="leader-section-header">
        <div>
          <h2 class="leader-section-title"><?= $isId ? 'Dewan Penasihat & Anggota Dewan' : 'Board Members' ?></h2>
          <p class="leader-section-desc">
            <?= $isId 
                ? 'Anggota Dewan kami mewakili keahlian multidisiplin, fakultas kedokteran terkemuka, dan berbagai wilayah di nusantara.' 
                : 'Our Board Members represent diverse expertise and regions across Indonesia.' ?>
          </p>
        </div>
        <a href="#committees" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3 py-1.5" style="font-size: 12px;">
          <span><?= $isId ? 'Lihat Direktori Komite' : 'View Committee Directory' ?></span>
          <span class="ms-1">&rarr;</span>
        </a>
      </div>

      <div class="board-members-grid">
        <!-- 1 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/prof_ahmad.jpg" alt="Prof. Bambang">
          </div>
          <div class="board-member-content">
            <div class="board-name">Prof. Dr. dr. Bambang Setiawan, Sp.N(K)</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Universitas Diponegoro</div>
          </div>
        </div>

        <!-- 2 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_maya.jpg" alt="Prof. Dewi">
          </div>
          <div class="board-member-content">
            <div class="board-name">Prof. Dr. dr. Dewi Lestari, Sp.KJ(K)</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Universitas Sumatera Utara</div>
          </div>
        </div>

        <!-- 3 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_budi.jpg" alt="Dr. I Made">
          </div>
          <div class="board-member-content">
            <div class="board-name">Dr. dr. I Made Sudarma, Sp.N(K)</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Universitas Udayana</div>
          </div>
        </div>

        <!-- 4 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_sari.png" alt="Prof. Rina">
          </div>
          <div class="board-member-content">
            <div class="board-name">Prof. Dr. dr. Rina Hamidah, Sp.S(K)</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Universitas Hasanuddin</div>
          </div>
        </div>

        <!-- 5 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_farhan.jpg" alt="Dr. Andika">
          </div>
          <div class="board-member-content">
            <div class="board-name">Dr. dr. Andika Pratama, Sp.N</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Universitas Brawijaya</div>
          </div>
        </div>

        <!-- 6 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_maya.jpg" alt="Prof. Sylvia">
          </div>
          <div class="board-member-content">
            <div class="board-name">Prof. Dr. dr. Sylvia Tanuwidjaya, Ph.D</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Institut Teknologi Bandung</div>
          </div>
        </div>

        <!-- 7 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg" alt="Dr. Faisal">
          </div>
          <div class="board-member-content">
            <div class="board-name">Dr. dr. Faisal Rahman, Sp.N(K)</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Universitas Andalas</div>
          </div>
        </div>

        <!-- 8 -->
        <div class="board-member-card">
          <div class="board-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_sari.png" alt="Prof. Lina">
          </div>
          <div class="board-member-content">
            <div class="board-name">Prof. Dr. dr. Lina Kusuma, Sp.KJ(K)</div>
            <div class="board-inst"><i class="bi bi-building me-1 text-primary"></i>Universitas Sebelas Maret</div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Scientific Advisory Board Section -->
    <section class="mb-5" id="advisory-board">
      <div class="leader-section-header">
        <div>
          <h2 class="leader-section-title"><?= $isId ? 'Dewan Penasihat Ilmiah Internasional' : 'Scientific Advisory Board' ?></h2>
          <p class="leader-section-desc">
            <?= $isId 
                ? 'Dewan Penasihat Ilmiah memberikan masukan independen dan perspektif global guna memperkuat arah riset dan dampak internasional INI.' 
                : "Our Scientific Advisory Board provides independent advice and global perspective to strengthen INI's scientific direction and impact." ?>
          </p>
        </div>
        <a href="<?= BASE_URL ?>science-education" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3 py-1.5" style="font-size: 12px;">
          <span><?= $isId ? 'Lihat Riset & Publikasi' : 'View Research & Publications' ?></span>
          <span class="ms-1">&rarr;</span>
        </a>
      </div>

      <div class="exec-board-grid">
        <!-- Advisor 1 -->
        <div class="leader-advisor-card">
          <div class="advisor-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_farhan.jpg" alt="Prof. John D. Smith">
            <div class="advisor-country-tag">
              <i class="bi bi-globe-americas me-1"></i>USA
            </div>
          </div>
          <div class="advisor-content">
            <h3 class="advisor-name">Prof. John D. Smith, MD, PhD</h3>
            <div class="advisor-affil">
              <strong>Harvard Medical School</strong><br>
              United States of America
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:advisor@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Prof. John D. Smith, MD, PhD', 'INTERNATIONAL SCIENTIFIC ADVISOR', 'Harvard Medical School, USA', 'Pioneer in molecular neurology and translational therapeutics for neurodegenerative diseases. Advises on INI clinical research protocols.', '<?= BASE_URL ?>uploads/avatars/dr_farhan.jpg')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>

        <!-- Advisor 2 -->
        <div class="leader-advisor-card">
          <div class="advisor-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/prof_tanaka.jpg" alt="Prof. Yoko Tanaka">
            <div class="advisor-country-tag">
              <i class="bi bi-globe-asia-australia me-1"></i>JAPAN
            </div>
          </div>
          <div class="advisor-content">
            <h3 class="advisor-name">Prof. Yoko Tanaka, MD, PhD</h3>
            <div class="advisor-affil">
              <strong>The University of Tokyo</strong><br>
              Japan
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:advisor@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Prof. Yoko Tanaka, MD, PhD', 'INTERNATIONAL SCIENTIFIC ADVISOR', 'The University of Tokyo, Japan', 'Leading scholar in computational neural networks and functional connectome mapping. Facilitates Japan-Indonesia collaborative grants.', '<?= BASE_URL ?>uploads/avatars/prof_tanaka.jpg')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>

        <!-- Advisor 3 -->
        <div class="leader-advisor-card">
          <div class="advisor-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/prof_ahmad.jpg" alt="Prof. Michael Berwick">
            <div class="advisor-country-tag">
              <i class="bi bi-globe-asia-australia me-1"></i>AUSTRALIA
            </div>
          </div>
          <div class="advisor-content">
            <h3 class="advisor-name">Prof. Michael Berwick, PhD</h3>
            <div class="advisor-affil">
              <strong>University of Melbourne</strong><br>
              Australia
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:advisor@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Prof. Michael Berwick, PhD', 'INTERNATIONAL SCIENTIFIC ADVISOR', 'University of Melbourne, Australia', 'Expert in neural genomics and population neuroscience in the Asia-Pacific region. Guides INI fellow exchange programs.', '<?= BASE_URL ?>uploads/avatars/prof_ahmad.jpg')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>

        <!-- Advisor 4 -->
        <div class="leader-advisor-card">
          <div class="advisor-photo-box">
            <img src="<?= BASE_URL ?>uploads/avatars/dr_budi.jpg" alt="Prof. Raymond Chua">
            <div class="advisor-country-tag">
              <i class="bi bi-globe-asia-australia me-1"></i>SINGAPORE
            </div>
          </div>
          <div class="advisor-content">
            <h3 class="advisor-name">Prof. Raymond Chua, MD, PhD</h3>
            <div class="advisor-affil">
              <strong>National University of Singapore</strong><br>
              Singapore
            </div>
            <div class="leader-card-footer">
              <div class="leader-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="leader-social-btn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="mailto:advisor@ini.or.id" class="leader-social-btn" title="Email"><i class="bi bi-envelope"></i></a>
              </div>
              <button type="button" onclick="openLeaderModal('Prof. Raymond Chua, MD, PhD', 'INTERNATIONAL SCIENTIFIC ADVISOR', 'National University of Singapore (NUS)', 'Advisor on ASEAN health accreditation and neuro-technology standardization across Southeast Asia.', '<?= BASE_URL ?>uploads/avatars/dr_budi.jpg')" class="leader-view-profile-btn btn btn-link p-0">
                <?= $isId ? 'Profil' : 'Profile' ?> &rarr;
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Committee Directory Section -->
    <section class="mb-5" id="committees">
      <div class="leader-section-header">
        <div>
          <h2 class="leader-section-title"><?= $isId ? 'Direktori Komite Kerja' : 'Committee Directory' ?></h2>
          <p class="leader-section-desc">
            <?= $isId 
                ? 'Komite-komite kami memimpin inisiatif strategis dan memastikan keberhasilan pelaksanaan program ilmiah serta kegiatan INI.' 
                : 'Our committees drive key initiatives and ensure the effective implementation of INI\'s programs and activities.' ?>
          </p>
        </div>
      </div>

      <div class="committee-dir-grid">
        <!-- 1. Membership -->
        <div class="committee-card">
          <div class="committee-icon">
            <i class="bi bi-people-fill"></i>
          </div>
          <h3 class="committee-title"><?= $isId ? 'Komite Keanggotaan' : 'Membership Committee' ?></h3>
          <p class="committee-desc">
            <?= $isId ? 'Mengembangkan dan merangkul komunitas anggota profesional kami di seluruh Indonesia.' : 'Grow and engage our community of medical and research professionals.' ?>
          </p>
          <a href="<?= BASE_URL ?>membership" class="committee-link">
            <?= $isId ? 'Pelajari selengkapnya' : 'Learn more' ?> &rarr;
          </a>
        </div>

        <!-- 2. Scientific -->
        <div class="committee-card">
          <div class="committee-icon">
            <i class="bi bi-diagram-3-fill"></i>
          </div>
          <h3 class="committee-title"><?= $isId ? 'Komite Ilmiah' : 'Scientific Committee' ?></h3>
          <p class="committee-desc">
            <?= $isId ? 'Mengawasi program ilmiah, simposium berkala, dan inisiatif riset klinis.' : 'Oversee scientific programs, symposiums, and clinical research initiatives.' ?>
          </p>
          <a href="<?= BASE_URL ?>science-education" class="committee-link">
            <?= $isId ? 'Pelajari selengkapnya' : 'Learn more' ?> &rarr;
          </a>
        </div>

        <!-- 3. Education -->
        <div class="committee-card">
          <div class="committee-icon">
            <i class="bi bi-book-half"></i>
          </div>
          <h3 class="committee-title"><?= $isId ? 'Komite Pendidikan' : 'Education Committee' ?></h3>
          <p class="committee-desc">
            <?= $isId ? 'Merancang program pendidikan kedokteran berkelanjutan dan fellowship internasional.' : 'Develop and support continuous medical education and fellowship programs.' ?>
          </p>
          <a href="<?= BASE_URL ?>programs" class="committee-link">
            <?= $isId ? 'Pelajari selengkapnya' : 'Learn more' ?> &rarr;
          </a>
        </div>

        <!-- 4. Publication -->
        <div class="committee-card">
          <div class="committee-icon">
            <i class="bi bi-file-earmark-text-fill"></i>
          </div>
          <h3 class="committee-title"><?= $isId ? 'Komite Publikasi' : 'Publication Committee' ?></h3>
          <p class="committee-desc">
            <?= $isId ? 'Memajukan diseminasi pengetahuan melalui jurnal ilmiah bereputasi dan media resmi.' : 'Advance knowledge sharing through peer-reviewed journals and official media.' ?>
          </p>
          <a href="<?= BASE_URL ?>news-media" class="committee-link">
            <?= $isId ? 'Pelajari selengkapnya' : 'Learn more' ?> &rarr;
          </a>
        </div>

        <!-- 5. International Relations -->
        <div class="committee-card">
          <div class="committee-icon">
            <i class="bi bi-globe-americas"></i>
          </div>
          <h3 class="committee-title"><?= $isId ? 'Komite Hubungan Internasional' : 'International Relations Committee' ?></h3>
          <p class="committee-desc">
            <?= $isId ? 'Membangun kemitraan global dan kolaborasi saintifik lintas batas.' : 'Build international partnerships and global collaborative research networks.' ?>
          </p>
          <a href="<?= BASE_URL ?>about" class="committee-link">
            <?= $isId ? 'Pelajari selengkapnya' : 'Learn more' ?> &rarr;
          </a>
        </div>
      </div>
    </section>

    <!-- 5. Governance & Collaboration Section -->
    <section class="mb-4" id="governance">
      <div class="leader-section-header mb-3">
        <div>
          <h2 class="leader-section-title"><?= $isId ? 'Tata Kelola & Kolaborasi' : 'Governance & Collaboration' ?></h2>
        </div>
      </div>

      <div class="governance-card">
        <div class="row g-4 align-items-center">
          <!-- Left Meeting Graphic -->
          <div class="col-12 col-md-4">
            <div class="governance-meeting-img">
              <div class="governance-meeting-overlay">
                <div class="badge bg-primary px-2.5 py-1 mb-1 fw-bold" style="font-size: 10px; width: fit-content;">INI GOVERNANCE</div>
                <div class="fw-bold fs-6">Scientific Council &amp; Board of Trustees</div>
              </div>
            </div>
          </div>

          <!-- Center Description -->
          <div class="col-12 col-md-4">
            <h3 class="h5 fw-bold text-navy mb-2"><?= $isId ? 'Tata Kelola yang Baik untuk Dampak Lebih Besar' : 'Good Governance for Greater Impact' ?></h3>
            <p class="text-secondary small mb-3" style="line-height: 1.6; font-size: 13px;">
              <?= $isId 
                  ? 'INI berkomitmen pada tata kelola yang transparan, inklusif, dan akuntabel. Melalui kepemimpinan kolaboratif dan pelibatan multi-pemangku kepentingan, kami bersinergi dengan institusi akademik, rumah sakit, pemerintah, dan komunitas untuk memajukan neurosains di Indonesia dan dunia.' 
                  : 'INI is committed to transparent, inclusive, and accountable governance. Through collaborative leadership and multi-stakeholder engagement, we work with academic institutions, healthcare organizations, government, industry, and communities to advance neuroscience across Indonesia and the world.' ?>
            </p>
            <a href="<?= BASE_URL ?>about#mission" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3 py-1.5" style="font-size: 12px;">
              <?= $isId ? 'Pelajari Tata Kelola Kami' : 'Learn More About Our Governance' ?> &rarr;
            </a>
          </div>

          <!-- Right 4 Pillars Badges -->
          <div class="col-12 col-md-4">
            <div class="governance-badge-grid">
              <!-- Transparency -->
              <div class="governance-badge-item">
                <i class="bi bi-shield-check governance-badge-icon"></i>
                <div>
                  <div class="governance-badge-title"><?= $isId ? 'Transparansi' : 'Transparency' ?></div>
                  <div class="governance-badge-desc"><?= $isId ? 'Pengambilan keputusan terbuka dan akuntabel' : 'Open and accountable decision-making' ?></div>
                </div>
              </div>

              <!-- Collaboration -->
              <div class="governance-badge-item">
                <i class="bi bi-diagram-3 governance-badge-icon"></i>
                <div>
                  <div class="governance-badge-title"><?= $isId ? 'Kolaborasi' : 'Collaboration' ?></div>
                  <div class="governance-badge-desc"><?= $isId ? 'Lebih kuat bersama demi dampak lebih besar' : 'Stronger together for greater impact' ?></div>
                </div>
              </div>

              <!-- Inclusivity -->
              <div class="governance-badge-item">
                <i class="bi bi-people governance-badge-icon"></i>
                <div>
                  <div class="governance-badge-title"><?= $isId ? 'Inklusivitas' : 'Inclusivity' ?></div>
                  <div class="governance-badge-desc"><?= $isId ? 'Suara beragam & representasi luas' : 'Diverse voices and broad representation' ?></div>
                </div>
              </div>

              <!-- Sustainability -->
              <div class="governance-badge-item">
                <i class="bi bi-tree governance-badge-icon"></i>
                <div>
                  <div class="governance-badge-title"><?= $isId ? 'Keberlanjutan' : 'Sustainability' ?></div>
                  <div class="governance-badge-desc"><?= $isId ? 'Membangun nilai jangka panjang untuk masa depan' : 'Building long-term value for future generations' ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
</div>

<!-- Leader Profile Detail Interactive Modal -->
<div id="leaderModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(10, 37, 64, 0.65); backdrop-filter: blur(5px); z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div style="background:#fff; border-radius:16px; max-width:560px; width:100%; padding:28px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); position:relative; border: 1px solid #E2E8F0; animation: modalFadeIn 0.25s ease-out;">
    <button type="button" onclick="closeLeaderModal()" style="position:absolute; top:18px; right:18px; background:#F1F5F9; border:none; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:18px; cursor:pointer; color:#64748B; line-height: 1; transition:all 0.2s;" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F1F5F9'">&times;</button>
    
    <div style="display:flex; gap:18px; align-items:center; margin-bottom:18px;">
      <div style="width:85px; height:85px; border-radius:12px; overflow:hidden; background:#F1F5F9; border:2px solid #DBEAFE; flex-shrink:0; box-shadow: 0 4px 10px rgba(0,0,0,0.06);">
        <img id="modalLeaderPhoto" src="" alt="Leader" style="width:100%; height:100%; object-fit:cover; object-position:top center;">
      </div>
      <div>
        <span id="modalLeaderBadge" class="leader-badge-pill mb-1.5" style="box-shadow:none;">ROLE</span>
        <h3 id="modalLeaderName" class="h5 fw-bold text-navy mb-1" style="font-size:16px; line-height:1.3;">Name</h3>
        <p id="modalLeaderInst" class="text-secondary small mb-0 fw-semibold" style="font-size:12px;">Institution</p>
      </div>
    </div>

    <hr style="border:none; border-top:1px solid #E2E8F0; margin:16px 0;">
    
    <h4 class="h6 fw-bold text-navy mb-2"><?= $isId ? 'Biografi & Lingkup Kepemimpinan' : 'Biography & Leadership Scope' ?></h4>
    <p id="modalLeaderBio" class="text-secondary small mb-4" style="line-height:1.65; font-size:13px;"></p>
    
    <div class="d-flex justify-content-end gap-2">
      <button type="button" onclick="closeLeaderModal()" class="btn btn-secondary btn-sm rounded-pill px-3.5 fw-semibold" style="font-size: 12px;">
        <?= $isId ? 'Tutup' : 'Close' ?>
      </button>
      <a href="<?= BASE_URL ?>contact" class="btn btn-primary btn-sm rounded-pill px-3.5 fw-semibold" style="font-size: 12px;">
        <?= $isId ? 'Hubungi Sekretariat INI' : 'Contact INI Secretariat' ?>
      </a>
    </div>
  </div>
</div>

<style>
@keyframes modalFadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}
</style>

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
// Close on outside click
window.addEventListener('click', function(e) {
  var modal = document.getElementById('leaderModal');
  if (e.target === modal) {
    closeLeaderModal();
  }
});
</script>
