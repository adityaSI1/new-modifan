<?php
/**
 * View: Complete Membership Application (Langkah 2: Lengkapi Data & Dokumen)
 * Variables available:
 * @var string $pageTitle
 * @var array $member
 * @var array $user
 * @var array $invoice
 * @var string|null $appError
 */

$isId = (($current_lang ?? 'en') === 'id');
?>

<!-- 1. Hero Banner: Bali Temple & Glowing Brain Hologram -->
<section class="programs-hero-scientific">
  <div class="container programs-hero-container">
    <div class="row align-items-center">
      <div class="col-lg-7 col-md-8">
        <div class="programs-hero-left">
          <div class="breadcrumbs" style="margin-bottom:12px; font-size:12.5px; font-weight:600;">
            <a href="<?= BASE_URL ?>" style=color:#0B57D0; text-decoration:none;"><?= $isId ? 'Beranda' : 'Home' ?></a>
            <span style="color:#94A3B8; margin:0 6px;">&gt;</span>
            <a href="<?= BASE_URL ?>membership" style=color:#0B57D0; text-decoration:none;"><?= $isId ? 'Keanggotaan' : 'Membership' ?></a>
            <span style="color:#94A3B8; margin:0 6px;">&gt;</span>
            <span style="color:#64748B;"><?= $isId ? 'Lengkapi Aplikasi' : 'Complete Application' ?></span>
          </div>

          <h1 class="programs-hero-title"><?= $isId ? 'Kelengkapan Berkas Aplikasi' : 'Complete Your Application' ?></h1>
          <div class="programs-hero-tagline">
            <?= $isId ? 'LANGKAH 2: LENGKAPI PROFIL & DOKUMEN STR/KTP' : 'STEP 2: COMPLETE PROFILE & CREDENTIAL DOCUMENTS' ?>
          </div>

          <p class="programs-hero-desc">
            <?= $isId 
              ? 'Lengkapi data profesional dan unggah dokumen pendukung untuk memverifikasi keabsahan kualifikasi ilmiah Anda sebelum penerbitan Kartu Tanda Anggota (KTA) resmi.' 
              : 'Complete your professional credentials and upload verification documents to authenticate your membership before official card issuance.' ?>
          </p>
        </div>
      </div>
      <div class="col-lg-5 col-md-4 d-none d-md-flex flex-column justify-content-between text-end" style="min-height:280px;">
        <!-- Banner image graphic -->
      </div>
    </div>
  </div>
</section>

<!-- 2. Multi-Step Progress Tracker Bar (Step 2 Active) -->
<?php 
if (file_exists(INCLUDES_PATH . '/progress_bar.php')) {
    require_once INCLUDES_PATH . '/progress_bar.php';
    if (function_exists('render_registration_steps')) {
        render_registration_steps(2);
    }
}
?>

<!-- 3. Complete Application Form Section -->
<section class="section section-bg-light" style="padding:40px 0 60px; background:#F8FAFC;">
  <div class="container" style="max-width:860px;">
    
    <!-- Account Created Success Banner -->
    <div style="background:#ECFDF5; border:1px solid #A7F3D0; border-radius:12px; padding:16px 20px; margin-bottom:24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; align-items:center; gap:12px;">
        <div style="width:36px; height:36px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0;">
          <i class="bi bi-check-lg"></i>
        </div>
        <div>
          <strong style="color:#065F46; font-size:14px; display:block;">
            <?= $isId ? 'Langkah 1 Selesai: Akun Anda Berhasil Dibuat!' : 'Step 1 Completed: Your Account Was Created!' ?>
          </strong>
          <span style="color:#047857; font-size:12.5px;">
            <?= e($user['name'] ?? 'Anggota') ?> (<?= e($user['email'] ?? '') ?>) &bull; <em><?= e($user['role_name'] ?? 'Calon Anggota') ?></em>
          </span>
        </div>
      </div>
      <span style="background:#D1FAE5; color:#065F46; font-size:11px; font-weight:800; padding:4px 10px; border-radius:20px; border:1px solid #6EE7B7;">
        <?= $isId ? 'TERDAFTAR' : 'REGISTERED' ?>
      </span>
    </div>

    <!-- Application Form Card -->
    <div class="card" style="padding:clamp(20px, 4vw, 36px); border-radius:14px; border:1px solid #E2E8F0; box-shadow:0 10px 30px rgba(0,0,0,0.04); background:#FFFFFF;">
      
      <div style="border-bottom:1px solid #E2E8F0; padding-bottom:18px; margin-bottom:24px;">
        <span style="font-size:11px; font-weight:800; color:#0B57D0; letter-spacing:1px; text-transform:uppercase;">
          <?= $isId ? 'LANGKAH 2 DARI 5 &bull; PROFIL & DOKUMEN PENDUKUNG' : 'STEP 2 OF 5 &bull; PROFILE & CREDENTIALS' ?>
        </span>
        <h2 style="font-size:22px; font-weight:800; color:#0A2540; margin:4px 0 6px;">
          <?= $isId ? 'Formulir Kelengkapan Aplikasi Keanggotaan' : 'Membership Application Details Form' ?>
        </h2>
        <p style="font-size:13px; color:#64748B; margin-bottom:0;">
          <?= $isId 
            ? 'Informasi di bawah ini digunakan untuk pencetakan identitas Kartu Tanda Anggota (KTA) digital dan direktori saintis neurosains resmi INI.' 
            : 'The information below is used for your official digital membership credential card and INI scientist directory listing.' ?>
        </p>
      </div>

      <?php if (!empty($appError)): ?>
        <div style="background:#FEE2E2; color:#B91C1C; padding:12px 16px; border-radius:8px; font-size:13px; font-weight:600; margin-bottom:20px; border:1px solid #FCA5A5; display:flex; align-items:center; gap:8px;">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <span><?= e($appError) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>complete-application" method=POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="inv" value="<?= (int)($invoice['id'] ?? ($_GET['inv'] ?? 0)) ?>">

        <!-- Section 1: Professional & Academic Credentials -->
        <h4 style="font-size:15px; font-weight:800; color:#0A2540; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
          <i class="bi bi-mortarboard" style="color:#0B57D0;"></i>
          <span><?= $isId ? '1. Kualifikasi Profesional & Akademik' : '1. Professional & Academic Credentials' ?></span>
        </h4>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Nomor STR / SIP / Kartu Mahasiswa (KTM) *' : 'License / Registration / Student ID *' ?>
            </label>
            <input type="text" name="str_number" value="<?= e($member['str_number'] ?? '') ?>" placeholder="contoh: 31.1.1.100.1.20.123456" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Pendidikan Terakhir & Almamater *' : 'Highest Degree & Alma Mater *' ?>
            </label>
            <input type="text" name="education" value="<?= e($member['education'] ?? '') ?>" placeholder="contoh: Dokter Spesialis Neurologi - FKUI" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Jabatan / Posisi Pekerjaan' : 'Designation / Current Role' ?>
            </label>
            <input type="text" name="job_title" value="<?= e($member['job_title'] ?? '') ?>" placeholder="contoh: Dokter Spesialis Saraf / Dosen" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Kota / Provinsi Domisili *' : 'City / Province *' ?>
            </label>
            <input type="text" name="city" value="<?= e($member['city'] ?? '') ?>" placeholder="contoh: Jakarta Pusat, DKI Jakarta" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
        </div>

        <!-- Section 2: Document Uploads -->
        <h4 style="font-size:15px; font-weight:800; color:#0A2540; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
          <i class="bi bi-file-earmark-arrow-up" style="color:#0B57D0;"></i>
          <span><?= $isId ? '2. Unggah Dokumen Pendukung & Pas Foto' : '2. Document Uploads & Photo' ?></span>
        </h4>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <div style="border:1.5px dashed #CBD5E1; border-radius:10px; padding:18px; text-align:center; background:#F8FAFC;">
              <i class="bi bi-person-bounding-box" style="font-size:28px; color:#0B57D0; margin-bottom:6px; display:inline-block;"></i>
              <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:4px;">
                <?= $isId ? 'Pas Foto Resmi (Latar Polos)' : 'Official Portrait Photo' ?>
              </label>
              <p style="font-size:11px; color:#64748B; margin-bottom:10px;">Format: JPG, PNG (Maks 3MB)</p>
              <input type="file" name="avatar" accept="image/*" style="font-size:12px; width:100%;">
            </div>
          </div>

          <div class="col-md-6">
            <div style="border:1.5px dashed #CBD5E1; border-radius:10px; padding:18px; text-align:center; background:#F8FAFC;">
              <i class="bi bi-file-earmark-medical" style="font-size:28px; color:#0B57D0; margin-bottom:6px; display:inline-block;"></i>
              <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:4px;">
                <?= $isId ? 'Dokumen Bukti STR / KTP / KTM' : 'Supporting Credential (STR/KTP/ID)' ?>
              </label>
              <p style="font-size:11px; color:#64748B; margin-bottom:10px;">Format: PDF, JPG, PNG (Maks 5MB)</p>
              <input type="file" name="document" accept=".pdf,image/*" style="font-size:12px; width:100%;">
            </div>
          </div>
        </div>

        <div class="mb-4">
          <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
            <?= $isId ? 'Alamat Korespondensi / Pengiriman Dokumen Lengkap' : 'Mailing & Correspondence Address' ?>
          </label>
          <textarea name="address" rows="2" placeholder="Alamat lengkap instansi atau tempat tinggal..." style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;"><?= e($member['address'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn-join-primary" style="width:100%; padding:14px; font-size:15px; font-weight:800; border-radius:8px; justify-content:center; gap:8px;">
          <span><?= $isId ? 'Simpan Berkas & Lanjut ke Pembayaran Iuran (Langkah 3)' : 'Save Application & Proceed to Payment (Step 3)' ?></span>
          <span>&rarr;</span>
        </button>

        <div style="text-align:center; margin-top:14px;">
          <a href="<?= BASE_URL ?>payment?inv=<?= (int)($invoice['id'] ?? ($_GET['inv'] ?? 0)) ?>" style="font-size:12.5px; color:#64748B; text-decoration:none;">
            <?= $isId ? 'Lewati dan bayar iuran terlebih dahulu &rarr;' : 'Skip and pay invoice first &rarr;' ?>
          </a>
        </div>
      </form>
    </div>
  </div>
</section>
