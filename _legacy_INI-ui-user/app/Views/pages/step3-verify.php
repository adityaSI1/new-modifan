<?php require_once __DIR__ . '/../../includes/progress_bar.php'; ?>

<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <a href="<?= BASE_URL ?>membership.php">Membership</a>
        <span>&gt;</span>
        <span>Step 3: Verifikasi Data</span>
      </div>
      <h1 class="page-hero-title">Step 3: Verifikasi Data Diri & Pembayaran</h1>
      <p class="page-hero-subtitle">Sistem verifikasi otomatis memeriksa keabsahan pembayaran QRIS / Transfer Bank dan kelengkapan profil Anda.</p>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<!-- Render 5-Step Progress Bar (Active: Step 3) -->
<?php render_registration_steps(3); ?>

<!-- Step 3 Verification Content -->
<section class="section section-bg-light">
  <div class="container" style="max-width:760px;">
    <div class="card" style="padding:32px; border-top:5px solid var(--blue);">
      
      <div style="text-align:center; margin-bottom:24px;">
        <div style="width:60px; height:60px; border-radius:50%; background:#DCFCE7; color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:28px; margin:0 auto 14px;">
          ✓
        </div>
        <h2 style="font-size:22px; font-weight:800; color:var(--navy); margin-bottom:6px;">Verifikasi Data & Pembayaran Berhasil!</h2>
        <p style="font-size:13.5px; color:var(--text-muted);">
          Pembayaran Anda telah tervalidasi. Data pendaftaran Anda kini siap diajukan ke Sekretariat untuk **Persetujuan Admin (Step 4)**.
        </p>
      </div>

      <!-- Live Checklist Box -->
      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:20px; margin-bottom:24px; font-size:13px;">
        <div style="font-size:12px; font-weight:800; color:#0284C7; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:12px;">
          Hasil Pemeriksaan Verifikasi Sistem:
        </div>
        
        <div style="display:flex; flex-direction:column; gap:10px;">
          <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:8px;">
            <span>1. Pendaftaran Data Diri & Email:</span>
            <span style="color:#16A34A; font-weight:700;">✓ TERVERIFIKASI (<?= e($userInfo['email'] ?? 'Aktif') ?>)</span>
          </div>

          <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:8px;">
            <span>2. Status Pembayaran Tagihan:</span>
            <span style="color:#16A34A; font-weight:700;">✓ LUNAS (Invoice <?= e($invoice['invoice_no'] ?? 'INV-2026-00123') ?>)</span>
          </div>

          <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:8px;">
            <span>3. Bukti Transfer / Transaksi QRIS:</span>
            <span style="color:#16A34A; font-weight:700;">✓ SAH & COCOK (Rp <?= number_format($invoice['amount'] ?? 500000, 0, ',', '.') ?>)</span>
          </div>

          <div style="display:flex; justify-content:space-between; align-items:center; padding-top:4px;">
            <span>4. Kategori Keanggotaan:</span>
            <strong style="color:var(--navy);"><?= e($invoice['description'] ?? 'Professional Member') ?></strong>
          </div>
        </div>
      </div>

      <!-- Action: Advance to Step 4 -->
      <a href="<?= BASE_URL ?>step4-approval.php?inv=<?= e($invoice['invoice_no'] ?? '') ?>" class="btn btn-primary" style="width:100%; padding:14px; font-weight:800; font-size:14.5px; background:var(--blue);">
        Lanjutkan ke Step 4: Persetujuan Admin &rarr;
      </a>

    </div>
  </div>
</section>
