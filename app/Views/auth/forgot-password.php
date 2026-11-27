<?php
/**
 * View: Forgot Password
 * Variables available:
 * @var string $pageTitle
 * @var string|null $flashSuccess
 * @var string|null $flashError
 * @var string|null $directResetLink
 */
?>

<section class="section" style="min-height:75vh; display:flex; align-items:center; background:var(--very-light-blue);">
  <div class="container" style="max-width:480px;">
    <div class="card" style="padding:32px; box-shadow:var(--shadow-md); border-top: 4px solid var(--blue);">
      <div style="text-align:center; margin-bottom:24px;">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" style="width:52px; height:52px; margin:0 auto 12px;" alt="INI Logo">
        <h1 style="font-size:22px; font-weight:800; color:var(--navy); margin-bottom:6px;">Pemulihan Kata Sandi</h1>
        <p style="font-size:12.5px; color:var(--text-muted); margin-top:4px;">Masukkan alamat email akun Anda. Kami akan mengirimkan tautan aman untuk membuat kata sandi baru.</p>
      </div>

      <?php if (!empty($flashError)): ?>
        <div style="background:#FEE2E2; color:#B91C1C; padding:12px 16px; border-radius:8px; font-size:12.5px; font-weight:600; margin-bottom:18px; border:1px solid #FCA5A5;">
          ✕ <?= e($flashError) ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($flashSuccess)): ?>
        <div style="background:#DCFCE7; color:#15803D; padding:14px 16px; border-radius:8px; font-size:13px; margin-bottom:18px; border:1px solid #86EFAC; line-height:1.5;">
          ✓ <?= $flashSuccess ?>
        </div>

        <?php if (!empty($directResetLink)): ?>
          <div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:14px; margin-bottom:20px; font-size:12px; color:#1E40AF;">
            <strong>Mode Uji Coba / Sandbox Link:</strong><br>
            <p style="margin:6px 0;">Klik tautan di bawah ini untuk langsung mereset kata sandi tanpa menunggu email:</p>
            <a href="<?= e($directResetLink) ?>" class="btn btn-primary" style="font-size:12px; padding:6px 14px; font-weight:700; display:inline-block;">
              Buka Halaman Reset Kata Sandi &rarr;
            </a>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>forgot-password" method="POST">
        <?= csrf_field() ?>
        <div style="margin-bottom:20px;">
          <label style="display:block; font-size:12.5px; font-weight:700; color:var(--navy); margin-bottom:6px;">Alamat Email Akun Anda</label>
          <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="contoh: dokter@ini.or.id" required style="width:100%; padding:11px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; font-weight:700; font-size:13.5px; margin-bottom:16px;">
          Kirim Tautan Pemulihan via Email &rarr;
        </button>
      </form>

      <div style="text-align:center; font-size:12.5px; color:var(--text-muted); padding-top:16px; border-top:1px solid var(--border-color);">
        Sudah mengingat kata sandi? <a href="<?= BASE_URL ?>login" style="font-weight:700; color:var(--blue);">Kembali ke Halaman Login</a>
      </div>
    </div>
  </div>
</section>
