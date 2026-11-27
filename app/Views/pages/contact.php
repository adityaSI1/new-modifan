<?php
/**
 * View: Contact Us Page (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var string $pageTitle
 */
$isId = ($current_lang ?? 'en') === 'id';

$sentSuccess = !empty($_SESSION['flash_success']);
$contactError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<div class="home-arch ini-subpage">

  <!-- 1. Atmospheric Subpage Hero -->
  <section class="ini-te-subhero">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/news_hero_banner.png" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-breadcrumbs">
        <a href="<?= BASE_URL ?>"><?= $isId ? 'Beranda' : 'Home' ?></a>
        <span>/</span>
        <span><?= $isId ? 'Kontak &amp; Sekretariat' : 'Contact Us' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? 'Hubungi <span class="ini-te-accent">Sekretariat</span> INI' : '<span class="ini-te-accent">Contact</span> INI Secretariat' ?>
      </h1>
      <p class="ini-te-bordered-copy">
        <?= $isId
          ? 'Kami siap terhubung bersama klinisi, peneliti, mahasiswa, mitra rumah sakit, dan masyarakat untuk memajukan neurosains di Indonesia.'
          : 'We welcome collaboration inquiries from clinicians, researchers, hospitals, universities, media, and community partners.' ?>
      </p>
    </div>
  </section>

  <!-- 2. Main Split: Secretariat Channels + Contact Form -->
  <section class="ini-te-section pt-4">
    <div class="ini-te-wrap">
      <div class="row g-4 align-items-stretch mb-5">

        <!-- Left: Official Secretariat Info -->
        <div class="col-12 col-lg-5" data-ini-reveal>
          <div class="ini-te-panel h-100 d-flex flex-column justify-content-between gap-4">
            <div>
              <span class="ini-te-kicker"><?= $isId ? 'SALURAN RESMI' : 'OFFICIAL CHANNELS' ?></span>
              <h2 class="h4 fw-bold text-white mb-2"><?= $isId ? 'Informasi Kontak Kami' : 'Our Contact Information' ?></h2>
              <p class="ini-te-subcopy small mb-4">
                <?= $isId ? 'Hubungi kami melalui salah satu saluran resmi sekretariat di Jakarta Pusat.' : 'Reach our secretariat at Faculty of Medicine Universitas Indonesia, Central Jakarta.' ?>
              </p>

              <div class="d-flex flex-column gap-4">
                <div class="d-flex gap-3">
                  <span class="ini-te-feature-badge flex-shrink-0"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></span>
                  <div>
                    <div class="fw-semibold text-white small mb-1"><?= $isId ? 'Alamat Kantor' : 'Office Address' ?></div>
                    <div class="small" style="color:var(--ini-text-muted-light);">Jl. Salemba Raya No.6, Jakarta 10430, Indonesia<br><em>c/o Faculty of Medicine, Universitas Indonesia</em></div>
                  </div>
                </div>

                <div class="d-flex gap-3">
                  <span class="ini-te-feature-badge flex-shrink-0"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                  <div>
                    <div class="fw-semibold text-white small mb-1">Email</div>
                    <a href="mailto:info@ini.or.id" class="ini-te-link" style="font-size:13.5px;">info@ini.or.id</a>
                    <div class="small mt-1" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Respon rata-rata 1–2 hari kerja.' : 'Typically responds within 1–2 business days.' ?></div>
                  </div>
                </div>

                <div class="d-flex gap-3">
                  <span class="ini-te-feature-badge flex-shrink-0"><i class="bi bi-telephone-fill" aria-hidden="true"></i></span>
                  <div>
                    <div class="fw-semibold text-white small mb-1"><?= $isId ? 'Telepon' : 'Phone' ?></div>
                    <a href="tel:+622131931234" class="text-white text-decoration-none fw-semibold">+62 21 3193 1234</a>
                  </div>
                </div>

                <div class="d-flex gap-3">
                  <span class="ini-te-feature-badge flex-shrink-0"><i class="bi bi-clock-fill" aria-hidden="true"></i></span>
                  <div>
                    <div class="fw-semibold text-white small mb-1"><?= $isId ? 'Jam Operasional' : 'Office Hours' ?></div>
                    <div class="small" style="color:var(--ini-text-muted-light);"><?= $isId ? 'Senin – Jumat' : 'Monday – Friday' ?> &middot; 08:00 – 16:00 WIB</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="pt-3 border-top border-white border-opacity-10">
              <div class="small fw-semibold text-white mb-2"><?= $isId ? 'Ikuti Kanal Resmi' : 'Connect With Us' ?></div>
              <div class="ini-te-social-row">
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="ini-te-social-sq" title="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                <a href="https://instagram.com" target="_blank" rel="noopener" class="ini-te-social-sq" title="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                <a href="https://youtube.com" target="_blank" rel="noopener" class="ini-te-social-sq" title="YouTube"><i class="bi bi-youtube" aria-hidden="true"></i></a>
                <a href="https://x.com" target="_blank" rel="noopener" class="ini-te-social-sq" title="X"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                <a href="https://facebook.com" target="_blank" rel="noopener" class="ini-te-social-sq" title="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Interactive Contact Form (Fixed method="POST"!) -->
        <div class="col-12 col-lg-7" data-ini-reveal>
          <div class="ini-te-panel-glass h-100">
            <span class="ini-te-kicker"><?= $isId ? 'FORMULIR PESAN LANGSUNG' : 'DIRECT INQUIRY' ?></span>
            <h2 class="h4 fw-bold text-white mb-2"><?= $isId ? 'Kirimkan Pesan Kepada Kami' : 'Send Us a Message' ?></h2>
            <p class="ini-te-subcopy small mb-4">
              <?= $isId ? 'Punya pertanyaan, usulan riset, atau kemitraan? Isi formulir di bawah ini.' : 'Have a question, research inquiry, or institutional proposal? Fill out the form below.' ?>
            </p>

            <?php if ($sentSuccess): ?>
              <div class="alert alert-success d-flex align-items-center mb-4" style="font-size:13px;">
                <i class="bi bi-check-circle-fill me-2 fs-5" aria-hidden="true"></i>
                <div><?= $isId ? 'Terima kasih! Pesan Anda berhasil terkirim. Tim kami akan segera menghubungi Anda.' : 'Thank you! Your message has been sent successfully.' ?></div>
              </div>
            <?php endif; ?>

            <?php if ($contactError): ?>
              <div class="alert alert-danger d-flex align-items-center mb-4" style="font-size:13px;">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5" aria-hidden="true"></i>
                <div><?= e($contactError) ?></div>
              </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>contact" method="POST" id="contactForm">
              <?= csrf_field() ?>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                  <label for="contactName" class="ini-te-label"><?= $isId ? 'Nama Lengkap *' : 'Full Name *' ?></label>
                  <input id="contactName" type="text" name="name" required class="ini-te-input" placeholder="<?= $isId ? 'Nama lengkap Anda' : 'Your full name' ?>">
                </div>
                <div class="col-12 col-sm-6">
                  <label for="contactEmail" class="ini-te-label"><?= $isId ? 'Alamat Email *' : 'Email Address *' ?></label>
                  <input id="contactEmail" type="email" name="email" required class="ini-te-input" placeholder="your.email@domain.com">
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                  <label for="contactInst" class="ini-te-label"><?= $isId ? 'Institusi / Organisasi' : 'Institution / Organization' ?></label>
                  <input id="contactInst" type="text" name="institution" class="ini-te-input" placeholder="<?= $isId ? 'Rumah sakit / universitas' : 'Hospital or university' ?>">
                </div>
                <div class="col-12 col-sm-6">
                  <label for="contactSubject" class="ini-te-label"><?= $isId ? 'Subjek Pesan *' : 'Subject *' ?></label>
                  <select id="contactSubject" name="subject" required class="ini-select-arch">
                    <option value=""><?= $isId ? 'Pilih subjek' : 'Select a subject' ?></option>
                    <option value="General Inquiry"><?= $isId ? 'Pertanyaan Umum' : 'General Inquiry' ?></option>
                    <option value="Research Collaboration"><?= $isId ? 'Kolaborasi Riset' : 'Research Collaboration' ?></option>
                    <option value="Membership & Certification"><?= $isId ? 'Keanggotaan &amp; Sertifikasi' : 'Membership &amp; Certification' ?></option>
                    <option value="Event Registration"><?= $isId ? 'Pendaftaran Acara / Simposium' : 'Event Registration' ?></option>
                    <option value="Media & Press Request"><?= $isId ? 'Permintaan Media &amp; Pers' : 'Media &amp; Press Request' ?></option>
                    <option value="Student Opportunities"><?= $isId ? 'Peluang &amp; Beasiswa Mahasiswa' : 'Student Opportunities' ?></option>
                  </select>
                </div>
              </div>

              <div class="mb-3">
                <label for="messageArea" class="ini-te-label"><?= $isId ? 'Pesan *' : 'Message *' ?></label>
                <textarea name="message" id="messageArea" rows="5" required class="ini-te-textarea" maxlength="1000" placeholder="<?= $isId ? 'Tuliskan pesan Anda di sini...' : 'Write your message here...' ?>" oninput="updateCharCount(this)"></textarea>
                <div class="d-flex justify-content-end mt-1">
                  <span id="charCounter" style="font-size:11px; color:var(--ini-text-muted-light);">0/1000</span>
                </div>
              </div>

              <button type="submit" class="ini-te-btn ini-te-btn-primary px-4">
                <span><?= $isId ? 'Kirim Pesan' : 'Send Message' ?></span>
                <span class="ini-arrow" aria-hidden="true">&rarr;</span>
              </button>

              <div class="d-flex align-items-center gap-2 mt-3 small" style="color:var(--ini-text-muted-light); font-size:11.5px;">
                <i class="bi bi-lock-fill text-info" aria-hidden="true"></i>
                <span>
                  <?= $isId
                    ? 'Data Anda terlindungi dan merujuk pada <a href="' . BASE_URL . 'about#privacy" class="text-info text-decoration-underline">Kebijakan Privasi INI</a>.'
                    : 'Protected under our <a href="' . BASE_URL . 'about#privacy" class="text-info text-decoration-underline">INI Privacy Policy</a>.' ?>
                </span>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- 3. Campus Location + Map -->
      <div class="ini-te-panel mb-5" data-ini-reveal>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
          <div>
            <span class="ini-te-kicker mb-1"><?= $isId ? 'LOKASI SEKRETARIAT' : 'OFFICE LOCATION' ?></span>
            <h3 class="h4 fw-bold text-white mb-0"><?= $isId ? 'Fakultas Kedokteran Universitas Indonesia (FKUI)' : 'Faculty of Medicine Universitas Indonesia, Salemba' ?></h3>
          </div>
          <a href="https://maps.google.com/?q=Faculty+of+Medicine+Universitas+Indonesia+Salemba+6+Jakarta" target="_blank" rel="noopener noreferrer" class="ini-te-btn ini-te-btn-ghost py-2">
            <span><?= $isId ? 'Petunjuk Arah' : 'Get Directions' ?></span>
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
          </a>
        </div>

        <div class="row g-4 align-items-stretch">
          <div class="col-12 col-lg-8">
            <div style="border-radius:10px; overflow:hidden; border:1px solid var(--ini-border-subtle); height:290px;">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5218776632734!2d106.84883387586827!3d-6.194663760687315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f43f07a4b087%3A0x6a05e263ce2f12ff!2sFaculty%20of%20Medicine%20Universitas%20Indonesia!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid"
                style="width:100%; height:100%; border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Faculty of Medicine Universitas Indonesia Salemba">
              </iframe>
            </div>
          </div>
          <div class="col-12 col-lg-4 d-flex flex-column justify-content-between">
            <div>
              <h4 class="h6 fw-bold text-white mb-2"><i class="bi bi-building text-info me-2" aria-hidden="true"></i><?= $isId ? 'Kunjungan Institusi' : 'Visit Us' ?></h4>
              <p class="ini-te-subcopy small mb-3">
                <?= $isId
                  ? 'Sekretariat kami berlokasi di kompleks FKUI Salemba Raya No. 6, Jakarta Pusat. Kunjungan tatap muka tersedia melalui perjanjian.'
                  : 'Located at FKUI Campus, Salemba Raya, Central Jakarta. In-person meetings welcome by appointment.' ?>
              </p>
            </div>
            <p class="ini-te-bordered-copy small">
              “<?= $isId ? 'Menghubungkan pikiran hari ini demi hari esok yang lebih sehat.' : 'Connecting minds today for a healthier tomorrow.' ?>” &mdash; INI
            </p>
          </div>
        </div>
      </div>

      <!-- 4. 3 Direct Desk Cards + FAQ Strip -->
      <div class="ini-te-grid-3 mb-4" data-ini-stagger>
        <div class="ini-te-panel d-flex flex-column justify-content-between" data-ini-stagger-item>
          <div>
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i></span>
            <h4 class="h6 fw-semibold text-white mb-2"><?= $isId ? 'Pertanyaan Mahasiswa' : 'Student Inquiries' ?></h4>
            <p class="ini-te-subcopy small mb-3"><?= $isId ? 'Program magang, beasiswa riset &amp; bimbingan.' : 'Internships, fellowships &amp; academic inquiries.' ?></p>
          </div>
          <a href="mailto:education@ini.or.id" class="ini-te-link" style="font-size:12.5px;">education@ini.or.id &rarr;</a>
        </div>

        <div class="ini-te-panel d-flex flex-column justify-content-between" data-ini-stagger-item>
          <div>
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-people-fill" aria-hidden="true"></i></span>
            <h4 class="h6 fw-semibold text-white mb-2"><?= $isId ? 'Pertanyaan Kerjasama' : 'Collaboration Inquiries' ?></h4>
            <p class="ini-te-subcopy small mb-3"><?= $isId ? 'Kemitraan rumah sakit, uji klinis &amp; konsorsium.' : 'Research alliances and institutional partnerships.' ?></p>
          </div>
          <a href="mailto:collaboration@ini.or.id" class="ini-te-link" style="font-size:12.5px;">collaboration@ini.or.id &rarr;</a>
        </div>

        <div class="ini-te-panel d-flex flex-column justify-content-between" data-ini-stagger-item>
          <div>
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-megaphone-fill" aria-hidden="true"></i></span>
            <h4 class="h6 fw-semibold text-white mb-2"><?= $isId ? 'Media &amp; Pers' : 'Media Inquiries' ?></h4>
            <p class="ini-te-subcopy small mb-3"><?= $isId ? 'Wawancara narasumber pakar &amp; siaran pers.' : 'Press coverage &amp; expert media interviews.' ?></p>
          </div>
          <a href="mailto:media@ini.or.id" class="ini-te-link" style="font-size:12.5px;">media@ini.or.id &rarr;</a>
        </div>
      </div>

      <div class="ini-te-panel-glass d-flex flex-wrap align-items-center justify-content-between gap-3" data-ini-reveal>
        <div>
          <div class="fw-bold text-white mb-1"><i class="bi bi-question-circle-fill text-info me-2" aria-hidden="true"></i><?= $isId ? 'Pertanyaan yang Sering Diajukan (FAQ)' : 'Frequently Asked Questions' ?></div>
          <div class="small" style="color:var(--ini-text-muted-light);"><?= $isId ? 'Jawaban singkat seputar keanggotaan, verifikasi KTA, dan acara ilmiah.' : 'Quick answers on membership, credential validation &amp; CME events.' ?></div>
        </div>
        <a href="<?= BASE_URL ?>membership#faq" class="ini-te-btn ini-te-btn-ghost py-2">
          <span><?= $isId ? 'Lihat FAQ &rarr;' : 'View FAQs &rarr;' ?></span>
        </a>
      </div>

    </div>
  </section>

</div>

<script>
function updateCharCount(textarea) {
  var count = textarea.value.length;
  var el = document.getElementById('charCounter');
  if (el) el.innerText = count + '/1000';
}
</script>
