<?php
/**
 * View: Login Portal INI
 * Variables available:
 * @var string $pageTitle
 * @var string|null $error
 */
?>

<section class="section" style="min-height:75vh; display:flex; align-items:center; background:var(--very-light-blue);">
  <div class="container" style="max-width:480px;">
    <div class="card" style="padding:32px; box-shadow:var(--shadow-md); border-top: 4px solid var(--blue);">
      <div style="text-align:center; margin-bottom:24px;">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" style="width:52px; height:52px; margin:0 auto 12px;" alt="INI Logo">
        <h1 style="font-size:22px; font-weight:800; color:var(--navy); margin-bottom:6px;">Sistem Portal Terpadu INI</h1>
        <p style="font-size:12.5px; color:var(--text-muted); margin-top:4px;">Masuk menggunakan kredensial akun Anda (Admin, Sekretaris, Member, atau Non-Member).</p>
      </div>

      <?php if (!empty($error)): ?>
        <div style="background:#FEE2E2; color:#B91C1C; padding:10px 14px; border-radius:6px; font-size:12px; margin-bottom:16px;">
          <?= e($error) ?>
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>login" method="POST">
        <?= csrf_field() ?>
        <div style="margin-bottom:16px;">
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Email Terdaftar</label>
          <input type="email" name="email" id="loginEmail" value="" autocomplete="email" placeholder="Masukkan email Anda" required style="width:100%; padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
        </div>

        <div style="margin-bottom:18px;">
          <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
            <label style="font-size:12px; font-weight:700; color:var(--navy);">Kata Sandi</label>
            <a href="<?= BASE_URL ?>forgot-password" style="font-size:11.5px; color:var(--blue); font-weight:600; text-decoration:none;">Lupa kata sandi?</a>
          </div>
          <input type="password" name="password" id="loginPass" value="" autocomplete="current-password" placeholder="Masukkan kata sandi Anda" required style="width:100%; padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; font-weight:700; margin-bottom:16px;">
          Masuk ke Sistem &rarr;
        </button>
      </form>

      <div style="text-align:center; font-size:12.5px; color:var(--text-muted); padding-top:14px; border-top:1px solid var(--border-color);">
        Belum memiliki akun? <a href="<?= BASE_URL ?>register" style="font-weight:700; color:var(--blue);">Daftar Anggota Baru &rarr;</a>
      </div>
    </div>
  </div>
</section>
