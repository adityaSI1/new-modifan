<?php require_once __DIR__ . '/../../includes/progress_bar.php'; ?>

<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <a href="<?= BASE_URL ?>membership.php">Membership</a>
        <span>&gt;</span>
        <span>Step 4: Persetujuan Admin</span>
      </div>
      <h1 class="page-hero-title">Step 4: Persetujuan Admin & Sekretariat INI</h1>
      <p class="page-hero-subtitle">Tahap persetujuan resmi (approval) oleh pengurus sebelum penerbitan Kartu Anggota Digital ber-QR Code.</p>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<!-- Render 5-Step Progress Bar (Active: Step 4) -->
<?php render_registration_steps(4); ?>

<!-- Step 4 Approval Content -->
<section class="section section-bg-light">
  <div class="container" style="max-width:760px;">
    <div class="card" style="padding:32px; border-top:5px solid #F59E0B; text-align:center;">
      
      <div style="width:64px; height:64px; border-radius:50%; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:32px; margin:0 auto 16px;">
        ⏳
      </div>

      <h2 style="font-size:22px; font-weight:800; color:var(--navy); margin-bottom:6px;">Menunggu Persetujuan Resmi Sekretariat INI</h2>
      <p style="font-size:13.5px; color:var(--text-muted); margin-bottom:24px;">
        Pendaftaran dan pembayaran Anda telah lolos verifikasi data (Step 3). Saat ini berkas Anda menunggu tanda tangan & persetujuan (*approval*) dari Sekretaris Organisasi.
      </p>

      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:20px; text-align:left; font-size:13px; margin-bottom:24px;">
        <div style="font-size:12px; font-weight:800; color:#0284C7; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:10px;">
          Rincian Berkas Siap Disetujui:
        </div>
        <div class="verify-detail-grid">
          <span style="color:#64748B;">Nomor Invoice:</span>
          <strong style="color:var(--navy); font-family:monospace;"><?= e($invoice['invoice_no'] ?? 'INV-2026-00123') ?></strong>

          <span style="color:#64748B;">Nama Pendaftar:</span>
          <strong><?= e($userInfo['name'] ?? 'Calon Anggota') ?></strong>

          <span style="color:#64748B;">Status Verifikasi Data:</span>
          <span class="badge" style="background:#DCFCE7; color:#15803D;">✓ VERIFIKASI LOLOS</span>

          <span style="color:#64748B;">Status Approval:</span>
          <span class="badge" style="background:#FEF3C7; color:#D97706;">MENUNGGU PERSETUJUAN ADMIN</span>
        </div>
      </div>

      <!-- Action: Admin Approval Simulation -->
      <form action="<?= BASE_URL ?>step4-approval.php" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="approve_registration">
        <input type="hidden" name="user_id" value="<?= e($userInfo['id'] ?? 4) ?>">
        
        <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; font-size:14.5px; font-weight:800; background:#0284C7; border-color:#0284C7;">
          ✓ Setujui Pendaftaran & Terbitkan Kartu Digital (Approval Admin) &rarr;
        </button>
      </form>

      <div style="font-size:11.5px; color:#64748B; margin-top:14px;">
        * Pada sistem produksi real, persetujuan dilakukan dalam 1x24 jam oleh Admin/Sekretaris INI di <a href="<?= BASE_URL ?>admin/payments.php" target="_blank" style="color:var(--blue); font-weight:700;">Panel Master Admin</a>.
      </div>

    </div>
  </div>
</section>
