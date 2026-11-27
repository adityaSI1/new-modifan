<!-- 1. Hero Banner: Bali Temple & Glowing Brain Hologram -->
<section class="programs-hero-scientific">
  <div class="container programs-hero-container">
    <div class="row align-items-center">
      <div class="col-lg-7 col-md-8">
        <div class="programs-hero-left">
          <div class="breadcrumbs" style="margin-bottom:12px; font-size:12.5px; font-weight:600;">
            <a href="<?= BASE_URL ?>" style=color:#0B57D0; text-decoration:none;">Beranda</a>
            <span style="color:#94A3B8; margin:0 6px;">&gt;</span>
            <a href="<?= BASE_URL ?>membership" style=color:#0B57D0; text-decoration:none;">Keanggotaan</a>
            <span style="color:#94A3B8; margin:0 6px;">&gt;</span>
            <span style="color:#64748B;">Verifikasi Data</span>
          </div>

          <h1 class="programs-hero-title">Verifikasi Data & Pembayaran</h1>
          <div class="programs-hero-tagline">
            LANGKAH 4: PEMERIKSAAN KELENGKAPAN BERKAS & VALIDASI
          </div>

          <p class="programs-hero-desc">
            Sistem verifikasi otomatis memeriksa keabsahan transaksi iuran keanggotaan dan kelengkapan dokumen aplikasi Anda.
          </p>
        </div>
      </div>
      <div class="col-lg-5 col-md-4 d-none d-md-flex flex-column justify-content-between text-end" style="min-height:280px;">
        <!-- Banner image graphic -->
      </div>
    </div>
  </div>
</section>

<!-- 2. Multi-Step Progress Tracker Bar (Step 4 Active) -->
<?php 
if (file_exists(INCLUDES_PATH . '/progress_bar.php')) {
    require_once INCLUDES_PATH . '/progress_bar.php';
    if (function_exists('render_registration_steps')) {
        render_registration_steps(4);
    }
}
?>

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
      <a href="<?= BASE_URL ?>step4-approval?inv=<?= e($invoice['invoice_no'] ?? '') ?>" class="btn btn-primary" style="width:100%; padding:14px; font-weight:800; font-size:14.5px; background:var(--blue);">
        Lanjutkan ke Step 4: Persetujuan Admin &rarr;
      </a>

    </div>
  </div>
</section>
