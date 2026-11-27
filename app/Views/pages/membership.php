<?php
/**
 * View: Membership Information & Categories (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var string $pageTitle
 * @var array $activeMembershipTypes
 * @var bool $isId
 */
$isId = ($current_lang ?? 'en') === 'id';

$whyCards = [
    ['icon' => 'bi-people-fill', 'title_id' => 'Terhubung', 'title_en' => 'Connect', 'desc_id' => 'Bergabung dengan jejaring profesional, periset, dan mahasiswa se-Indonesia dan mancanegara.', 'desc_en' => 'Join a diverse network of clinicians, researchers, and students across Indonesia and beyond.'],
    ['icon' => 'bi-lightbulb-fill', 'title_id' => 'Belajar', 'title_en' => 'Learn', 'desc_id' => 'Akses simposium ilmiah, workshop bersertifikat SKP, dan materi edukasi mutakhir.', 'desc_en' => 'Access scientific events, accredited workshops, and educational resources.'],
    ['icon' => 'bi-bar-chart-fill', 'title_id' => 'Berkembang', 'title_en' => 'Grow', 'desc_id' => 'Raih peluang riset klinis bersama, bimbingan mentorship, dan jenjang karier akademis.', 'desc_en' => 'Gain opportunities for clinical research, mentorship, and career growth.'],
    ['icon' => 'bi-globe-americas', 'title_id' => 'Berdampak', 'title_en' => 'Make an Impact', 'desc_id' => 'Berkontribusi pada inisiatif peningkatan kesehatan otak dan keselamatan pasien di tanah air.', 'desc_en' => 'Contribute to initiatives improving brain health and stroke awareness nationwide.'],
    ['icon' => 'bi-star-fill', 'title_id' => 'Diakui', 'title_en' => 'Be Recognized', 'desc_id' => 'Bangun profil profesional Anda di pangkalan data komunitas ilmiah yang kredibel.', 'desc_en' => 'Build your verified credential profile inside an accredited medical registry.'],
    ['icon' => 'bi-heart-pulse-fill', 'title_id' => 'Masa Depan Sehat', 'title_en' => 'Advance Brain Care', 'desc_id' => 'Bersama menciptakan solusi kesehatan otak terbaik untuk generasi kini dan masa depan.', 'desc_en' => 'Co-create better neurological care for current and future generations.'],
];

$categoriesList = [
    ['icon' => 'bi-person-badge-fill', 'slug' => 'professional', 'featured' => true, 'title_id' => 'Anggota Profesional', 'title_en' => 'Professional Member', 'fee_idr' => 'Rp 500.000 / thn', 'fee_usd' => '$35 / yr', 'desc_id' => 'Bagi dokter spesialis, klinisi, periset, pendidik, dan praktisi kesehatan di bidang neurosains.', 'desc_en' => 'For clinicians, researchers, educators, and medical professionals in neuroscience.'],
    ['icon' => 'bi-mortarboard-fill', 'slug' => 'student', 'featured' => false, 'title_id' => 'Anggota Mahasiswa', 'title_en' => 'Student Member', 'fee_idr' => 'Rp 100.000 / thn', 'fee_usd' => '$10 / yr', 'desc_id' => 'Bagi mahasiswa kedokteran S1, S2, PPDS (residen), dan pascasarjana yang berminat pada neurosains.', 'desc_en' => 'For medical students, residents, and graduate scholars interested in brain science.'],
    ['icon' => 'bi-people-fill', 'slug' => 'associate', 'featured' => false, 'title_id' => 'Anggota Rekan (Associate)', 'title_en' => 'Associate Member', 'fee_idr' => 'Rp 300.000 / thn', 'fee_usd' => '$20 / yr', 'desc_id' => 'Bagi individu dari disiplin terkait, industri medis, dan pemerhati yang mendukung misi INI.', 'desc_en' => 'For allied health practitioners and life-science partners supporting INI’s mission.'],
    ['icon' => 'bi-globe-americas', 'slug' => 'international', 'featured' => false, 'title_id' => 'Anggota Internasional', 'title_en' => 'International Member', 'fee_idr' => 'Rp 500.000 / thn', 'fee_usd' => '$35 / yr', 'desc_id' => 'Bagi akademisi dan praktisi non-Indonesia yang ingin terhubung dengan konsorsium global kami.', 'desc_en' => 'For non-Indonesian researchers collaborating within our international consortium.'],
    ['icon' => 'bi-award-fill', 'slug' => '', 'featured' => false, 'title_id' => 'Anggota Kehormatan', 'title_en' => 'Honorary Member', 'fee_idr' => $isId ? 'Undangan Khusus' : 'By Invitation', 'fee_usd' => 'No fee', 'desc_id' => 'Berdasarkan undangan khusus bagi tokoh terkemuka dengan kontribusi luar biasa bagi ilmu saraf.', 'desc_en' => 'By invitation for distinguished leaders with extraordinary contributions to neuroscience.'],
];

$steps5 = [
    ['num' => '01', 'title_id' => 'Buat Akun', 'title_en' => 'Create an Account', 'desc_id' => 'Daftar akun secara daring melalui portal keanggotaan INI.', 'desc_en' => 'Sign up through the INI membership portal.'],
    ['num' => '02', 'title_id' => 'Lengkapi Profil & Berkas', 'title_en' => 'Complete Application', 'desc_id' => 'Isi data institusi serta unggah dokumen KTP, STR/KTM.', 'desc_en' => 'Submit affiliation details and upload credentials.'],
    ['num' => '03', 'title_id' => 'Pembayaran Iuran', 'title_en' => 'Make Payment', 'desc_id' => 'Lunasi iuran tahunan via QRIS atau Virtual Account Bank.', 'desc_en' => 'Complete annual dues via QRIS or Virtual Account.'],
    ['num' => '04', 'title_id' => 'Verifikasi Komite', 'title_en' => 'Application Review', 'desc_id' => 'Tim keanggotaan memeriksa validitas berkas dalam 1–3 hari kerja.', 'desc_en' => 'Membership team validates your submission (1–3 working days).'],
    ['num' => '05', 'title_id' => 'E-KTA & Akses Penuh', 'title_en' => 'Welcome to INI!', 'desc_id' => 'Aktifkan E-KTA digital ber-QR dan nikmati seluruh hak anggota.', 'desc_en' => 'Activate your QR digital card and access full member benefits.'],
];

$benefits = [
    ['icon' => 'bi-calendar-check-fill', 'title_id' => 'Diskon Acara Ilmiah', 'title_en' => 'Discounted Events', 'desc_id' => 'Tarif khusus simposium, workshop SKP, dan konferensi tahunan.', 'desc_en' => 'Member rates on symposiums, CME workshops & annual meetings.'],
    ['icon' => 'bi-book-fill', 'title_id' => 'Sumber Belajar Eksklusif', 'title_en' => 'Exclusive Resources', 'desc_id' => 'Akses rekaman webinar, pedoman PPK, dan jurnal ilmiah saraf.', 'desc_en' => 'Full access to recordings, clinical guidelines & research publications.'],
    ['icon' => 'bi-people-fill', 'title_id' => 'Jejaring Multidisiplin', 'title_en' => 'Networking Access', 'desc_id' => 'Terhubung dengan pakar, sejawat spesialis, dan periset nasional.', 'desc_en' => 'Direct links with specialists, investigators, and clinicians nationwide.'],
    ['icon' => 'bi-trophy-fill', 'title_id' => 'Dukungan Hibah Riset', 'title_en' => 'Research & Grants', 'desc_id' => 'Peluang kolaborasi publikasi dan informasi hibah penelitian.', 'desc_en' => 'Priority notices for research grants and multi-center studies.'],
    ['icon' => 'bi-gear-fill', 'title_id' => 'Pengembangan Karier', 'title_en' => 'Career Support', 'desc_id' => 'Program pembinaan karier, fellowship, dan mentorship terstruktur.', 'desc_en' => 'Clinical fellowship pathways and international attachments.'],
    ['icon' => 'bi-percent', 'title_id' => 'Tarif Khusus Mitra', 'title_en' => 'Partner Privileges', 'desc_id' => 'Keistimewaan tarif pada acara internasional dan institusi mitra.', 'desc_en' => 'Preferred access across partner academic conferences.'],
];

$memberFaqs = [
    ['num' => '01', 'q_id' => 'Bagaimana cara memperpanjang masa aktif keanggotaan?', 'q_en' => 'How do I renew my membership?', 'a_id' => 'Perpanjangan keanggotaan dilakukan melalui menu Akun Saya &gt; Riwayat Iuran di Portal Anggota setelah masuk dengan akun Anda.', 'a_en' => 'Membership renewal can be completed directly inside My Account &gt; Dues History inside the INI Member Portal.'],
    ['num' => '02', 'q_id' => 'Metode pembayaran apa saja yang diterima?', 'q_en' => 'What payment methods are accepted?', 'a_id' => 'Kami menerima pembayaran instan QRIS (GoPay, OVO, Dana, QR Bank) serta Transfer Bank Virtual Account.', 'a_en' => 'We accept instant QRIS payments and major Indonesian Bank Virtual Account transfers.'],
    ['num' => '03', 'q_id' => 'Siapa saja yang memenuhi syarat menjadi anggota INI?', 'q_en' => 'Who is eligible to become a member?', 'a_id' => 'Dokter spesialis neurologi/bedah saraf, peserta didik PPDS, peneliti ilmu saraf, mahasiswa kedokteran, dan tenaga kesehatan terkait berhak mendaftar sesuai kategori.', 'a_en' => 'Neurologists, neurosurgeons, residents, biomedical researchers, medical students, and allied healthcare practitioners are welcome to apply.'],
];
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
        <span><?= $isId ? 'Keanggotaan' : 'Membership' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? '<span class="ini-te-accent">Keanggotaan</span> Resmi INI' : 'INI <span class="ini-te-accent">Membership</span>' ?>
      </h1>
      <p class="ini-te-bordered-copy mb-4">
        <?= $isId
          ? 'Bergabunglah bersama komunitas spesialis saraf, periset, pendidik, dan mahasiswa untuk memajukan kesehatan otak Indonesia dan dunia.'
          : 'Connect with neurologists, scientists, educators, and students committed to advancing brain health across Indonesia and beyond.' ?>
      </p>
      <div class="ini-te-hero-actions">
        <a href="<?= BASE_URL ?>register" class="ini-te-btn ini-te-btn-primary">
          <span><?= $isId ? 'Daftar Anggota' : 'Become a Member' ?></span>
          <span class="ini-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a href="<?= BASE_URL ?>login" class="ini-te-btn ini-te-btn-ghost">
          <span><?= $isId ? 'Masuk Anggota' : 'Member Login' ?></span>
        </a>
      </div>
    </div>
  </section>

  <!-- Sticky Subnav -->
  <div class="ini-te-subnav-bar">
    <div class="ini-te-wrap">
      <div class="ini-te-subnav-pills">
        <a href="#why-join" class="ini-te-subnav-link is-active"><?= $isId ? 'Mengapa Bergabung' : 'Why Join' ?></a>
        <a href="#categories" class="ini-te-subnav-link"><?= $isId ? 'Kategori' : 'Categories' ?></a>
        <a href="#fees-and-process" class="ini-te-subnav-link"><?= $isId ? 'Iuran &amp; Alur' : 'Fees &amp; Steps' ?></a>
        <a href="#member-benefits" class="ini-te-subnav-link"><?= $isId ? 'Manfaat' : 'Benefits' ?></a>
        <a href="#faq" class="ini-te-subnav-link">FAQ</a>
      </div>
    </div>
  </div>

  <!-- 2. Why Join INI -->
  <section class="ini-te-section pb-4" id="why-join">
    <div class="ini-te-wrap">
      <div class="mb-4" data-ini-reveal>
        <span class="ini-te-kicker"><?= $isId ? 'MENGAPA BERGABUNG' : 'WHY JOIN INI' ?></span>
        <h2 class="ini-te-h2" data-ini-split="lines">
          <?= $isId ? 'Bagian dari <span class="ini-te-accent">Gerakan Ilmiah</span> Nasional' : 'Be Part of <span class="ini-te-accent">Something Bigger</span>' ?>
        </h2>
      </div>

      <div class="ini-te-grid-3" data-ini-stagger>
        <?php foreach ($whyCards as $wc): ?>
        <div class="ini-te-panel" data-ini-stagger-item>
          <span class="ini-te-feature-badge mb-3"><i class="bi <?= $wc['icon'] ?>" aria-hidden="true"></i></span>
          <h3 class="h6 fw-semibold text-white mb-2"><?= e($isId ? $wc['title_id'] : $wc['title_en']) ?></h3>
          <p class="ini-te-subcopy small mb-0"><?= e($isId ? $wc['desc_id'] : $wc['desc_en']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. Membership Categories -->
  <section class="ini-te-section py-5" id="categories">
    <div class="ini-te-wrap">
      <div class="mb-4" data-ini-reveal>
        <span class="ini-te-kicker"><?= $isId ? 'KATEGORI KEANGGOTAAN' : 'MEMBERSHIP TIERS' ?></span>
        <h2 class="ini-te-h2" data-ini-split="lines">
          <?= $isId ? 'Pilih <span class="ini-te-accent">Kategori</span> yang Tepat' : 'Choose Your <span class="ini-te-accent">Membership Tier</span>' ?>
        </h2>
      </div>

      <div class="ini-te-grid-3" data-ini-stagger>
        <?php foreach ($categoriesList as $cat):
          $ctaHref = $cat['slug'] ? (BASE_URL . 'register?type=' . e($cat['slug'])) : (BASE_URL . 'contact');
        ?>
        <div class="ini-te-tier-card<?= $cat['featured'] ? ' is-featured' : '' ?>" data-ini-stagger-item>
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="ini-te-feature-badge"><i class="bi <?= $cat['icon'] ?>" aria-hidden="true"></i></span>
              <span class="ini-te-outline-badge"><?= e($cat['fee_idr']) ?></span>
            </div>
            <h3 class="h5 fw-bold text-white mb-2"><?= e($isId ? $cat['title_id'] : $cat['title_en']) ?></h3>
            <p class="ini-te-subcopy small mb-0"><?= e($isId ? $cat['desc_id'] : $cat['desc_en']) ?></p>
          </div>
          <a href="<?= $ctaHref ?>" class="ini-te-btn <?= $cat['featured'] ? 'ini-te-btn-primary' : 'ini-te-btn-ghost' ?> w-100">
            <span><?= $cat['slug'] ? ($isId ? 'Daftar Kategori Ini' : 'Register Now') : ($isId ? 'Pelajari Ketentuan' : 'Contact Secretariat') ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4. Dual Block: Fee Schedule & 5-Step Glowing Process -->
  <section class="ini-te-section py-5" id="fees-and-process">
    <div class="ini-te-wrap">
      <div class="row g-4 align-items-stretch">
        <div class="col-12 col-lg-6" data-ini-reveal>
          <div class="ini-te-panel h-100">
            <span class="ini-te-kicker"><?= $isId ? 'IURAN TAHUNAN' : 'MEMBERSHIP FEES' ?></span>
            <h3 class="h4 fw-bold text-white mb-2"><?= $isId ? 'Iuran Transparan &amp; Terjangkau' : 'Annual Fee Schedule' ?></h3>
            <p class="ini-te-subcopy small mb-4">
              <?= $isId ? 'Iuran mendukung riset klinis, lokakarya SKP, serta edukasi publik INI.' : 'Annual dues sustain accredited educational workshops, research grants, and community programs.' ?>
            </p>
            <div class="table-responsive">
              <table class="ini-te-table">
                <thead>
                  <tr>
                    <th><?= $isId ? 'Kategori' : 'Category' ?></th>
                    <th>IDR</th>
                    <th>USD*</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($activeMembershipTypes)): foreach ($activeMembershipTypes as $mt): ?>
                  <tr>
                    <td class="fw-semibold"><?= e($isId ? ($mt['name_id'] ?? $mt['name_en']) : $mt['name_en']) ?></td>
                    <td class="fw-bold" style="color:var(--ini-accent);">Rp <?= number_format((int)($mt['annual_fee_idr'] ?? 0), 0, ',', '.') ?></td>
                    <td>$ <?= e((string)($mt['annual_fee_usd'] ?? 0)) ?></td>
                  </tr>
                  <?php endforeach; endif; ?>
                  <tr>
                    <td class="fw-semibold">Honorary Member</td>
                    <td class="fw-semibold" style="color:var(--ini-accent-soft);"><?= $isId ? 'Gratis / Undangan' : 'No fee' ?></td>
                    <td><?= $isId ? 'Gratis' : 'No fee' ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p class="small mt-3 mb-0" style="color:var(--ini-text-muted-light); font-size:11px;">
              * <?= $isId ? 'Nilai USD bersifat perkiraan mengikuti kurs resmi.' : 'USD amounts are approximate.' ?>
            </p>
          </div>
        </div>

        <div class="col-12 col-lg-6" data-ini-reveal>
          <div class="ini-te-panel-glass h-100">
            <span class="ini-te-kicker"><?= $isId ? 'CARA MENDAFTAR' : 'HOW TO JOIN' ?></span>
            <h3 class="h4 fw-bold text-white mb-4"><?= $isId ? '5 Langkah Mudah Keanggotaan' : 'Simple 5-Step Process' ?></h3>
            <div class="ini-te-timeline-list">
              <?php foreach ($steps5 as $sIdx => $st): ?>
              <div class="ini-te-timeline-row" style="grid-template-columns: 28px minmax(0, 1fr);">
                <div class="ini-te-node-col"><span class="ini-te-node-dot"></span></div>
                <div>
                  <span class="small fw-bold" style="color:var(--ini-accent-soft); font-size:11px; letter-spacing:0.06em;">STEP <?= e($st['num']) ?></span>
                  <div class="fw-semibold text-white" style="font-size:14.5px;"><?= e($isId ? $st['title_id'] : $st['title_en']) ?></div>
                  <div class="small" style="color:var(--ini-text-muted-light); font-size:12.5px;"><?= e($isId ? $st['desc_id'] : $st['desc_en']) ?></div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Member Benefits & Interactive FAQ Accordion -->
  <section class="ini-te-section pt-4" id="member-benefits">
    <div class="ini-te-wrap">
      <div class="mb-4" data-ini-reveal>
        <span class="ini-te-kicker"><?= $isId ? 'MANFAAT ANGGOTA' : 'MEMBER BENEFITS' ?></span>
        <h2 class="ini-te-h2" data-ini-split="lines">
          <?= $isId ? 'Hak Istimewa <span class="ini-te-accent">Anggota</span> Resmi' : 'More Opportunities, <span class="ini-te-accent">Greater Impact</span>' ?>
        </h2>
      </div>

      <div class="ini-te-grid-3 mb-5" data-ini-stagger>
        <?php foreach ($benefits as $bf): ?>
        <div class="ini-te-panel" data-ini-stagger-item>
          <span class="ini-te-feature-badge mb-3"><i class="bi <?= $bf['icon'] ?>" aria-hidden="true"></i></span>
          <h3 class="h6 fw-semibold text-white mb-2"><?= e($isId ? $bf['title_id'] : $bf['title_en']) ?></h3>
          <p class="ini-te-subcopy small mb-0"><?= e($isId ? $bf['desc_id'] : $bf['desc_en']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>

      <div id="faq" class="ini-te-faq-grid" data-ini-reveal>
        <div>
          <span class="ini-te-kicker">FAQ</span>
          <h3 class="h3 fw-bold text-white mb-3"><?= $isId ? 'Pertanyaan <span class="ini-te-accent">Umum</span>' : 'Quick <span class="ini-te-accent">Answers</span>' ?></h3>
          <p class="ini-te-subcopy small mb-4">
            <?= $isId ? 'Klik pertanyaan di samping untuk melihat penjelasan langsung.' : 'Expand any question below for immediate membership information.' ?>
          </p>
          <a href="<?= BASE_URL ?>contact" class="ini-te-btn ini-te-btn-ghost">
            <span><?= $isId ? 'Hubungi Sekretariat' : 'Ask Our Team' ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <div>
          <?php foreach ($memberFaqs as $fIdx => $fq): ?>
          <div class="ini-faq-item<?= $fIdx === 0 ? ' is-open' : '' ?>">
            <button type="button" class="ini-faq-toggle" aria-expanded="<?= $fIdx === 0 ? 'true' : 'false' ?>">
              <span class="ini-faq-q-left">
                <span class="ini-faq-num"><?= e($fq['num']) ?></span>
                <span class="ini-faq-q-text"><?= e($isId ? $fq['q_id'] : $fq['q_en']) ?></span>
              </span>
              <span class="ini-faq-plus" aria-hidden="true"><?= $fIdx === 0 ? '−' : '+' ?></span>
            </button>
            <div class="ini-faq-answer-wrap">
              <div class="ini-faq-answer-inner">
                <div class="ini-faq-answer-body"><?= $isId ? $fq['a_id'] : $fq['a_en'] ?></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. Pre-Footer Action -->
  <section class="ini-te-prefooter" data-ini-reveal>
    <div class="ini-te-wrap">
      <div class="ini-te-cta-row border-0 pb-0 mb-0">
        <div>
          <span class="ini-te-kicker"><?= $isId ? 'GABUNG SEKARANG' : 'JOIN OUR COMMUNITY' ?></span>
          <h2 class="ini-te-h2 mb-2"><?= $isId ? 'Siap Menciptakan <span class="ini-te-accent">Dampak Nyata?</span>' : 'Ready to Make a <span class="ini-te-accent">Difference?</span>' ?></h2>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= BASE_URL ?>register" class="ini-te-btn ini-te-btn-primary">
            <span><?= $isId ? 'Daftar Anggota' : 'Become a Member' ?></span>
            <span class="ini-arrow" aria-hidden="true">&rarr;</span>
          </a>
          <a href="<?= BASE_URL ?>login" class="ini-te-btn ini-te-btn-ghost">
            <span><?= $isId ? 'Masuk Anggota' : 'Member Login' ?></span>
          </a>
        </div>
      </div>
    </div>
  </section>

</div>
