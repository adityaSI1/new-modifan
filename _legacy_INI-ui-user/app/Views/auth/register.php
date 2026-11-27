<?php
/**
 * View: Member Registration Page
 * Variables available:
 * @var string $pageTitle
 * @var string $selectedType
 * @var string|null $regError
 */
?>

<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <a href="<?= BASE_URL ?>membership.php">Membership</a>
        <span>&gt;</span>
        <span>Register</span>
      </div>
      <h1 class="page-hero-title">Pendaftaran Keanggotaan INI</h1>
      <p class="page-hero-subtitle">Bergabunglah dengan komunitas ilmiah neurosains terdepan di Indonesia.</p>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<?php 
if (file_exists(__DIR__ . '/../../includes/progress_bar.php')) {
    require_once __DIR__ . '/../../includes/progress_bar.php';
    if (function_exists('render_registration_steps')) {
        render_registration_steps(1);
    }
}
?>

<!-- Registration Form -->
<section class="section section-bg-light">
  <div class="container" style="max-width:760px;">
    <div class="card" style="padding:clamp(18px, 4vw, 32px); border-top:4px solid var(--blue);">
      <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:6px;">Langkah 1: Formulir Data Diri Calon Anggota</h3>
      <p style="font-size:13px; color:var(--text-muted); margin-bottom:24px;">Setelah mendaftar, invoice dan QR code pembayaran akan dibuat otomatis untuk mengaktifkan keanggotaan Anda.</p>

      <?php if (!empty($regError)): ?>
        <div style="background:#FEE2E2; color:#B91C1C; padding:10px 14px; border-radius:6px; font-size:12.5px; margin-bottom:16px;">
          <?= e($regError) ?>
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>register.php" method="POST">
        <?= csrf_field() ?>
        <!-- Membership Type Selection -->
        <div style="margin-bottom:20px;">
          <label style="display:block; font-size:12.5px; font-weight:700; color:var(--navy); margin-bottom:8px;">Pilihan Kategori Keanggotaan *</label>
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:10px;">
            <label style="display:flex; align-items:center; gap:10px; padding:12px; border:1.5px solid #CBD5E1; border-radius:8px; cursor:pointer; background:#fff;">
              <input type="radio" name="membership_type" value="professional" <?= ($selectedType === 'professional' || empty($selectedType)) ? 'checked' : '' ?>>
              <div>
                <strong style="font-size:13px; color:var(--navy); display:block;">Professional Member</strong>
                <span style="font-size:11.5px; color:#64748B;">Rp 500.000 / tahun (Dokter / Peneliti)</span>
              </div>
            </label>
            <label style="display:flex; align-items:center; gap:10px; padding:12px; border:1.5px solid #CBD5E1; border-radius:8px; cursor:pointer; background:#fff;">
              <input type="radio" name="membership_type" value="student" <?= ($selectedType === 'student') ? 'checked' : '' ?>>
              <div>
                <strong style="font-size:13px; color:var(--navy); display:block;">Student Member</strong>
                <span style="font-size:11.5px; color:#64748B;">Rp 100.000 / tahun (Mahasiswa / PPDS)</span>
              </div>
            </label>
          </div>
        </div>

        <div class="grid-responsive-equal-2col" style="gap:16px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Nama Lengkap & Gelar *</label>
            <input type="text" name="name" required placeholder="contoh: dr. Budi Santoso, Sp.N" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Alamat Email Utama *</label>
            <input type="email" name="email" required placeholder="alamat.email@domain.com" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
        </div>

        <div class="grid-responsive-equal-2col" style="gap:16px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Nomor WhatsApp / HP *</label>
            <input type="tel" name="phone" required placeholder="contoh: 08123456789" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Institusi / Rumah Sakit *</label>
            <input type="text" name="institution" required placeholder="Nama RS atau Universitas" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
        </div>

        <div class="grid-responsive-equal-2col" style="gap:16px; margin-bottom:20px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Kata Sandi Akun *</label>
            <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Spesialisasi / Minat Klinis</label>
            <select name="specialty" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
              <option value="Neurology">Neurologi Umum (Sp.N)</option>
              <option value="Stroke">Stroke & Neurovaskular</option>
              <option value="Neurotrauma">Bedah Saraf & Neurotrauma</option>
              <option value="Neuroimaging">Neuroimaging & Radiologi</option>
              <option value="Research">Peneliti / Dosen Sains Otak</option>
              <option value="Student">Mahasiswa Kedokteran / Residen</option>
            </select>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:13px; font-weight:800; font-size:14px; margin-bottom:16px;">
          Lanjut ke Pembayaran Iuran Anggota &rarr;
        </button>

        <p style="text-align:center; font-size:12.5px; color:var(--text-muted);">
          Sudah memiliki akun? <a href="<?= BASE_URL ?>login.php" style="font-weight:700; color:var(--blue);">Masuk di sini &rarr;</a>
        </p>
      </form>
    </div>
  </div>
</section>

