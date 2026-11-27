<?php
/**
 * View: Reset Password
 * Variables available:
 * @var string $pageTitle
 * @var string $token
 * @var string $email
 * @var bool $isValidToken
 * @var string|null $tokenError
 * @var bool $resetSuccess
 * @var string|null $formError
 */
?>

<section class="section" style="min-height:75vh; display:flex; align-items:center; background:var(--very-light-blue);">
  <div class="container" style="max-width:480px;">
    <div class="card" style="padding:32px; box-shadow:var(--shadow-md); border-top: 4px solid var(--blue);">
      <div style="text-align:center; margin-bottom:24px;">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" style="width:52px; height:52px; margin:0 auto 12px;" alt="INI Logo">
        <h1 style="font-size:22px; font-weight:800; color:var(--navy); margin-bottom:6px;">Buat Kata Sandi Baru</h1>
        <p style="font-size:12.5px; color:var(--text-muted); margin-top:4px;">
          Akun: <strong><?= e($email) ?></strong>
        </p>
      </div>

      <?php if ($resetSuccess): ?>
        <div style="text-align:center;">
          <div style="width:56px; height:56px; border-radius:50%; background:#DCFCE7; color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:26px; margin:0 auto 16px;">
            ✓
          </div>
          <h2 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:8px;">Kata Sandi Berhasil Diperbarui!</h2>
          <p style="font-size:13px; color:#475569; margin-bottom:24px;">
            Kata sandi akun Anda telah sukses diubah. Anda kini dapat masuk ke portal menggunakan kata sandi baru Anda.
          </p>
          <a href="<?= BASE_URL ?>login" class="btn btn-primary" style="display:block; padding:12px; font-weight:700;">
            Masuk ke Akun Anda &rarr;
          </a>
        </div>
      <?php elseif ($tokenError): ?>
        <div style="background:#FEE2E2; color:#B91C1C; padding:14px 16px; border-radius:8px; font-size:13px; margin-bottom:20px; border:1px solid #FCA5A5; line-height:1.5;">
          ✕ <?= e($tokenError) ?>
        </div>
        <div style="text-align:center;">
          <a href="<?= BASE_URL ?>forgot-password" class="btn btn-primary" style="padding:10px 20px; font-weight:700;">
            Ajukan Tautan Pemulihan Baru &rarr;
          </a>
        </div>
      <?php else: ?>

        <?php if ($formError): ?>
          <div style="background:#FEE2E2; color:#B91C1C; padding:12px 16px; border-radius:8px; font-size:12.5px; font-weight:600; margin-bottom:18px; border:1px solid #FCA5A5;">
            ✕ <?= e($formError) ?>
          </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>reset-password" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="token" value="<?= e($token) ?>">
          <input type="hidden" name="email" value="<?= e($email) ?>">

          <div style="margin-bottom:16px;">
            <label style="display:block; font-size:12.5px; font-weight:700; color:var(--navy); margin-bottom:6px;">Kata Sandi Baru</label>
            <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" style="width:100%; padding:11px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>

          <div style="margin-bottom:22px;">
            <label style="display:block; font-size:12.5px; font-weight:700; color:var(--navy); margin-bottom:6px;">Ulangi Kata Sandi Baru</label>
            <input type="password" name="password_confirm" required minlength="6" placeholder="Ketik ulang kata sandi baru" style="width:100%; padding:11px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; font-weight:700; font-size:13.5px; margin-bottom:16px;">
            Simpan Kata Sandi Baru &rarr;
          </button>
        </form>

        <div style="text-align:center; font-size:12.5px; color:var(--text-muted); padding-top:14px; border-top:1px solid var(--border-color);">
          Batal mereset? <a href="<?= BASE_URL ?>login" style="font-weight:700; color:var(--blue);">Kembali ke Login</a>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>
