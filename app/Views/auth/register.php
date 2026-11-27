<?php
/**
 * View: Member Registration Page (Langkah 1: Buat Akun & Pilih Kategori)
 * Variables available:
 * @var string $pageTitle
 * @var string $selectedType
 * @var string|null $regError
 */

$isId = (($current_lang ?? 'en') === 'id');
?>

<!-- 1. Hero Banner: Bali Temple & Glowing Brain Hologram (Consistent with Membership & Programs) -->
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
            <span style="color:#64748B;"><?= $isId ? 'Pendaftaran' : 'Register' ?></span>
          </div>

          <h1 class="programs-hero-title"><?= $isId ? 'Pendaftaran Keanggotaan INI' : 'Membership Registration' ?></h1>
          <div class="programs-hero-tagline">
            <?= $isId ? 'LANGKAH 1: BUAT AKUN & PILIH KATEGORI' : 'STEP 1: CREATE ACCOUNT & SELECT CATEGORY' ?>
          </div>

          <p class="programs-hero-desc">
            <?= $isId 
              ? 'Bergabunglah dengan organisasi neurosains terdepan di Indonesia. Mulai dengan membuat akun pendaftaran Anda, lengkapi aplikasi keanggotaan, dan nikmati akses fasilitas ilmiah, seminar CME, dan jaringan periset internasional.' 
              : 'Join Indonesia\'s premier neuroscience society. Start by creating your account, complete the membership application, and gain access to scientific facilities, CME seminars, and global researcher networks.' ?>
          </p>
        </div>
      </div>
      <div class="col-lg-5 col-md-4 d-none d-md-flex flex-column justify-content-between text-end" style="min-height:280px;">
        <!-- Banner image graphic -->
      </div>
    </div>
  </div>
</section>

<!-- 2. Multi-Step Progress Tracker Bar (Step 1 Active) -->
<?php 
if (file_exists(INCLUDES_PATH . '/progress_bar.php')) {
    require_once INCLUDES_PATH . '/progress_bar.php';
    if (function_exists('render_registration_steps')) {
        render_registration_steps(1);
    }
}
?>

<!-- 3. Registration Form Card (Step 1: Create Account) -->
<section class="section section-bg-light" style="padding:40px 0 60px; background:#F8FAFC;">
  <div class="container" style="max-width:820px;">
    
    <div class="card" style="padding:clamp(20px, 4vw, 36px); border-radius:14px; border:1px solid #E2E8F0; box-shadow:0 10px 30px rgba(0,0,0,0.04); background:#FFFFFF;">
      
      <div style="border-bottom:1px solid #E2E8F0; padding-bottom:18px; margin-bottom:24px;">
        <span style="font-size:11px; font-weight:800; color:#0B57D0; letter-spacing:1px; text-transform:uppercase;">
          <?= $isId ? 'LANGKAH 1 DARI 5 &bull; PEMBUATAN AKUN' : 'STEP 1 OF 5 &bull; ACCOUNT CREATION' ?>
        </span>
        <h2 style="font-size:22px; font-weight:800; color:#0A2540; margin:4px 0 6px;">
          <?= $isId ? 'Formulir Pembuatan Akun Calon Anggota' : 'Applicant Account Registration Form' ?>
        </h2>
        <p style="font-size:13px; color:#64748B; margin-bottom:0;">
          <?= $isId 
            ? 'Isi data akun dasar Anda di bawah ini. Setelah akun dibuat, Anda akan diarahkan ke Langkah 2 untuk melengkapi dokumen aplikasi keanggotaan.' 
            : 'Fill in your primary account details below. After creating your account, you will proceed to Step 2 to complete your application documents.' ?>
        </p>
      </div>

      <?php if (!empty($regError)): ?>
        <div style="background:#FEE2E2; color:#B91C1C; padding:12px 16px; border-radius:8px; font-size:13px; font-weight:600; margin-bottom:20px; border:1px solid #FCA5A5; display:flex; align-items:center; gap:8px;">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <span><?= e($regError) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>register" method=POST">
        <?= csrf_field() ?>

        <!-- Membership Type Category Selection Cards -->
        <div style="margin-bottom:24px;">
          <label style="display:block; font-size:13px; font-weight:700; color:#0A2540; margin-bottom:10px;">
            <?= $isId ? 'Pilih Kategori Keanggotaan *' : 'Select Membership Category *' ?>
          </label>
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:12px;">
            
            <!-- Professional -->
            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid <?= ($selectedType === 'professional' || empty($selectedType)) ? '#0B57D0' : '#E2E8F0' ?>; border-radius:10px; cursor:pointer; background:<?= ($selectedType === 'professional' || empty($selectedType)) ? '#EFF6FF' : '#FFFFFF' ?>; transition:all 0.2s ease;">
              <input type="radio" name="membership_type" value="professional" <?= ($selectedType === 'professional' || empty($selectedType)) ? 'checked' : '' ?> style="margin-top:3px;">
              <div>
                <strong style="font-size:13.5px; color:#0A2540; display:block;">Professional Member</strong>
                <span style="font-size:12px; color:#0B57D0; font-weight:700; display:block; margin:2px 0;">Rp 500.000 / tahun</span>
                <span style="font-size:11px; color:#64748B;"><?= $isId ? 'Dokter Spesialis Saraf / Bedah Saraf / Peneliti' : 'Clinicians, Specialists & Researchers' ?></span>
              </div>
            </label>

            <!-- Student -->
            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid <?= ($selectedType === 'student') ? '#0B57D0' : '#E2E8F0' ?>; border-radius:10px; cursor:pointer; background:<?= ($selectedType === 'student') ? '#EFF6FF' : '#FFFFFF' ?>; transition:all 0.2s ease;">
              <input type="radio" name="membership_type" value="student" <?= ($selectedType === 'student') ? 'checked' : '' ?> style="margin-top:3px;">
              <div>
                <strong style="font-size:13.5px; color:#0A2540; display:block;">Student Member</strong>
                <span style="font-size:12px; color:#0B57D0; font-weight:700; display:block; margin:2px 0;">Rp 100.000 / tahun</span>
                <span style="font-size:11px; color:#64748B;"><?= $isId ? 'Mahasiswa Kedokteran / Residen PPDS' : 'Medical Students & Residents' ?></span>
              </div>
            </label>

            <!-- Associate -->
            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid <?= ($selectedType === 'associate') ? '#0B57D0' : '#E2E8F0' ?>; border-radius:10px; cursor:pointer; background:<?= ($selectedType === 'associate') ? '#EFF6FF' : '#FFFFFF' ?>; transition:all 0.2s ease;">
              <input type="radio" name="membership_type" value="associate" <?= ($selectedType === 'associate') ? 'checked' : '' ?> style="margin-top:3px;">
              <div>
                <strong style="font-size:13.5px; color:#0A2540; display:block;">Associate Member</strong>
                <span style="font-size:12px; color:#0B57D0; font-weight:700; display:block; margin:2px 0;">Rp 300.000 / tahun</span>
                <span style="font-size:11px; color:#64748B;"><?= $isId ? 'Praktisi Medis & Tenaga Kesehatan Terkait' : 'Allied Health Professionals' ?></span>
              </div>
            </label>

            <!-- International -->
            <label style="display:flex; align-items:flex-start; gap:12px; padding:14px; border:1.5px solid <?= ($selectedType === 'international') ? '#0B57D0' : '#E2E8F0' ?>; border-radius:10px; cursor:pointer; background:<?= ($selectedType === 'international') ? '#EFF6FF' : '#FFFFFF' ?>; transition:all 0.2s ease;">
              <input type="radio" name="membership_type" value="international" <?= ($selectedType === 'international') ? 'checked' : '' ?> style="margin-top:3px;">
              <div>
                <strong style="font-size:13.5px; color:#0A2540; display:block;">International Member</strong>
                <span style="font-size:12px; color:#0B57D0; font-weight:700; display:block; margin:2px 0;">USD 35 / year</span>
                <span style="font-size:11px; color:#64748B;"><?= $isId ? 'Klinisi & Periset Luar Negeri' : 'Overseas Clinicians & Scholars' ?></span>
              </div>
            </label>

          </div>
        </div>

        <!-- Personal Info Inputs -->
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Nama Lengkap & Gelar *' : 'Full Name & Degree *' ?>
            </label>
            <input type="text" name="name" required placeholder="contoh: dr. Budi Santoso, Sp.N" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Alamat Email Utama *' : 'Primary Email Address *' ?>
            </label>
            <input type="email" name="email" required placeholder="alamat.email@domain.com" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Nomor WhatsApp / HP *' : 'WhatsApp / Mobile Number *' ?>
            </label>
            <input type="tel" name="phone" required placeholder="contoh: 08123456789" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Institusi / Rumah Sakit / Universitas *' : 'Institution / Hospital / University *' ?>
            </label>
            <input type="text" name="institution" required placeholder="Nama RS, Fakultas Kedokteran, atau Lab" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Kata Sandi Akun Baru *' : 'Account Password *' ?>
            </label>
            <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px;">
          </div>
          <div class="col-md-6">
            <label style="display:block; font-size:12.5px; font-weight:700; color:#0A2540; margin-bottom:6px;">
              <?= $isId ? 'Peminatan / Sub-Spesialisasi' : 'Clinical Focus / Specialty' ?>
            </label>
            <select name="specialty" style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13.5px; background:#fff;">
              <option value="Neurology"><?= $isId ? 'Neurologi Umum (Sp.N)' : 'General Neurology' ?></option>
              <option value="Stroke"><?= $isId ? 'Stroke & Neurovaskular' : 'Stroke & Neurovascular' ?></option>
              <option value="Neurosurgery"><?= $isId ? 'Bedah Saraf & Neurotrauma' : 'Neurosurgery & Neurotrauma' ?></option>
              <option value="Neuroimaging"><?= $isId ? 'Neuroimaging & Radiologi' : 'Neuroimaging & Radiology' ?></option>
              <option value="Research"><?= $isId ? 'Peneliti / Akademisi Neurosains' : 'Neuroscience Researcher' ?></option>
              <option value="Student"><?= $isId ? 'Mahasiswa Kedokteran / Residen' : 'Medical Student / Resident' ?></option>
            </select>
          </div>
        </div>

        <button type="submit" class="btn-join-primary" style="width:100%; padding:14px; font-size:15px; font-weight:800; border-radius:8px; justify-content:center; gap:8px;">
          <span><?= $isId ? 'Buat Akun & Lanjut ke Formulir Aplikasi (Langkah 2)' : 'Create Account & Continue to Application (Step 2)' ?></span>
          <span>&rarr;</span>
        </button>

        <p style="text-align:center; font-size:13px; color:#64748B; margin-top:18px; margin-bottom:0;">
          <?= $isId ? 'Sudah memiliki akun terdaftar?' : 'Already have a registered account?' ?> 
          <a href="<?= BASE_URL ?>login" style=font-weight:700; color:#0B57D0; text-decoration:none;"><?= $isId ? 'Masuk ke Member Portal &rarr;' : 'Login to Member Portal &rarr;' ?></a>
        </p>
      </form>
    </div>
  </div>
</section>
