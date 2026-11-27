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
            <span style="color:#64748B;">Persetujuan Admin</span>
          </div>

          <h1 class="programs-hero-title">Persetujuan & Penerbitan KTA</h1>
          <div class="programs-hero-tagline">
            LANGKAH 4: PROSES REVIEW OLEH SEKRETARIAT INI
          </div>

          <p class="programs-hero-desc">
            Tahap peninjauan resmi oleh Pengurus INI sebelum pengaktifan akses penuh dan penerbitan Kartu Tanda Anggota (KTA) Digital.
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
      <form action="<?= BASE_URL ?>step4-approval" method=POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="approve_registration">
        <input type="hidden" name="user_id" value="<?= e($userInfo['id'] ?? 4) ?>">
        
        <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; font-size:14.5px; font-weight:800; background:#0284C7; border-color:#0284C7;">
          ✓ Setujui Pendaftaran & Terbitkan Kartu Digital (Approval Admin) &rarr;
        </button>
      </form>

      <div style="font-size:11.5px; color:#64748B; margin-top:14px;">
        * Pada sistem produksi real, persetujuan dilakukan dalam 1x24 jam oleh Admin/Sekretaris INI di <a href="<?= BASE_URL ?>admin/payments" target="_blank" style="color:var(--blue); font-weight:700;">Panel Master Admin</a>.
      </div>

    </div>
  </div>
</section>
