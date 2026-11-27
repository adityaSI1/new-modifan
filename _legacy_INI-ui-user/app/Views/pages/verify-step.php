<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <a href="<?= BASE_URL ?>membership.php">Membership</a>
        <span>&gt;</span>
        <span>Verifikasi & Approval</span>
      </div>
      <h1 class="page-hero-title">
        <?= $isApproved ? 'Keanggotaan Berhasil Disetujui (Selesai)' : 'Status Verifikasi & Persetujuan Admin' ?>
      </h1>
      <p class="page-hero-subtitle">
        <?= $isApproved ? 'Pendaftaran dan pembayaran Anda telah disetujui secara resmi oleh Sekretariat INI.' : 'Pembayaran Anda telah diterima. Tim Sekretariat INI sedang melakukan verifikasi data diri pendaftar.' ?>
      </p>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<!-- 5-Step Progress Bar -->
<section style="background:#fff; border-bottom:1px solid var(--border-color); padding:16px 0;">
  <div class="container">
    <div class="table-responsive">
      <div style="min-width:600px; display:grid; grid-template-columns: repeat(5, 1fr); gap:10px; text-align:center;">
        <!-- Step 1 -->
        <div style="padding:8px; opacity:0.9;">
          <div style="width:26px; height:26px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 4px; font-weight:800; font-size:11px;">✓</div>
          <span style="font-size:11px; font-weight:600;">1. Isi Data Diri</span>
        </div>

        <!-- Step 2 -->
        <div style="padding:8px; opacity:0.9;">
          <div style="width:26px; height:26px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 4px; font-weight:800; font-size:11px;">✓</div>
          <span style="font-size:11px; font-weight:600;">2. Pembayaran Lunas</span>
        </div>

        <!-- Step 3 -->
        <div style="padding:8px; opacity:0.9;">
          <div style="width:26px; height:26px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 4px; font-weight:800; font-size:11px;">✓</div>
          <span style="font-size:11px; font-weight:600;">3. Verifikasi Data</span>
        </div>

        <!-- Step 4 -->
        <div style="padding:8px; <?= $isApproved ? 'opacity:0.9;' : 'border-bottom:3px solid var(--blue);' ?>">
          <div style="width:26px; height:26px; border-radius:50%; background:<?= $isApproved ? '#10B981' : 'var(--blue)' ?>; color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 4px; font-weight:800; font-size:11px;">
            <?= $isApproved ? '✓' : '4' ?>
          </div>
          <span style="font-size:11px; font-weight:700; color:var(--navy);">4. Persetujuan Admin</span>
        </div>

        <!-- Step 5 -->
        <div style="padding:8px; <?= $isApproved ? 'border-bottom:3px solid #10B981;' : 'opacity:0.6;' ?>">
          <div style="width:26px; height:26px; border-radius:50%; background:<?= $isApproved ? '#10B981' : '#CBD5E1' ?>; color:<?= $isApproved ? '#fff' : '#334155' ?>; display:flex; align-items:center; justify-content:center; margin:0 auto 4px; font-weight:800; font-size:11px;">
            <?= $isApproved ? '✓' : '5' ?>
          </div>
          <span style="font-size:11px; font-weight:<?= $isApproved ? '800' : '600' ?>; color:<?= $isApproved ? '#166534' : 'inherit' ?>;">5. Kartu Digital Aktif</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Verification & Approval Card -->
<section class="section section-bg-light">
  <div class="container" style="max-width:720px;">
    <?php if ($isApproved): ?>
      <!-- State 3: Approved & Active -->
      <div class="card" style="padding:36px; border-top:6px solid #16A34A; text-align:center;">
        <div style="width:68px; height:68px; border-radius:50%; background:#DCFCE7; color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:36px; margin:0 auto 16px;">
          ✓
        </div>

        <h2 style="font-size:22px; font-weight:900; color:#166534; margin-bottom:6px;">SELESAI! Keanggotaan Anda Telah Resmi Disetujui</h2>
        <p style="font-size:13.5px; color:var(--text-muted); margin-bottom:24px;">
          Selamat, seluruh proses verifikasi pendaftaran dan pembayaran iuran keanggotaan Anda telah **DISETUJUI** secara resmi oleh Sekretariat INI.
        </p>

        <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:20px; text-align:left; font-size:13px; margin-bottom:24px;">
          <div style="font-size:12px; font-weight:800; color:#0284C7; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:10px;">
            Identitas Keanggotaan Terdaftar:
          </div>
          <div class="verify-detail-grid">
            <span style="color:#64748B;">Nomor Anggota KTA:</span>
            <strong style="color:var(--navy); font-family:monospace;"><?= e($userInfo['member_id'] ?? ('INI-' . date('Y') . '-' . sprintf('%04d', $userInfo['id'] ?? 4))) ?></strong>

            <span style="color:#64748B;">Nama Anggota:</span>
            <strong><?= e($userInfo['name'] ?? 'Member INI') ?></strong>

            <span style="color:#64748B;">Status Keanggotaan:</span>
            <span class="badge" style="background:#DCFCE7; color:#15803D;">AKTIF & TERDOKUMENTASI</span>

            <span style="color:#64748B;">Masa Berlaku:</span>
            <strong style="color:#16A34A;"><?= date('d F Y', strtotime('+1 year')) ?></strong>
          </div>
        </div>

        <a href="<?= BASE_URL ?>member/membership.php" class="btn btn-primary" style="width:100%; padding:14px; font-size:14.5px; font-weight:800; background:#1565C0;">
          📱 Buka Portal Member & Lihat Kartu Anggota Digital Saya &rarr;
        </a>
      </div>

    <?php else: ?>
      <!-- State 2: Paid, Pending Secretariat Approval -->
      <div class="card" style="padding:36px; border-top:6px solid #F59E0B; text-align:center;">
        
        <div style="width:64px; height:64px; border-radius:50%; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:32px; margin:0 auto 16px;">
          ⏳
        </div>

        <h2 style="font-size:22px; font-weight:800; color:var(--navy); margin-bottom:6px;">Tahap 3 & 4: Verifikasi Data & Persetujuan Admin</h2>
        <p style="font-size:13.5px; color:var(--text-muted); margin-bottom:24px;">
          Pembayaran Anda telah diterima. Berkas pendaftaran saat ini sedang melalui proses peninjauan keabsahan oleh Sekretariat Organisasi INI.
        </p>

        <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:20px; text-align:left; font-size:13px; margin-bottom:24px;">
          <div style="font-size:12px; font-weight:800; color:#0284C7; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:10px;">
            Status Rincian Pendaftaran:
          </div>
          <div class="verify-detail-grid">
            <span style="color:#64748B;">Nomor Invoice:</span>
            <strong style="color:var(--navy); font-family:monospace;"><?= e($invoice['invoice_no'] ?? 'INV-2026-00123') ?></strong>

            <span style="color:#64748B;">Pendaftar:</span>
            <strong><?= e($userInfo['name'] ?? 'Calon Anggota') ?></strong>

            <span style="color:#64748B;">Status Pembayaran:</span>
            <span class="badge" style="background:#DCFCE7; color:#15803D;">✓ LUNAS (PAID)</span>

            <span style="color:#64748B;">Status Verifikasi:</span>
            <span class="badge" style="background:#FEF3C7; color:#D97706;">PROSES DIVERIFIKASI SEKRETARIAT</span>
          </div>
        </div>

        <!-- Action: Secretariat Approval Simulation -->
        <form action="<?= BASE_URL ?>verify-step.php" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="approve_registration">
          <input type="hidden" name="user_id" value="<?= e($userInfo['id'] ?? 4) ?>">
          
          <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; font-size:14px; font-weight:800; background:#0284C7; border-color:#0284C7;">
            ✓ Simulasikan Persetujuan Sekretariat (Approval Admin) &rarr;
          </button>
        </form>

        <div style="font-size:11.5px; color:#64748B; margin-top:14px;">
          * Pada sistem produksi real, verifikasi dilakukan dalam 1x24 jam oleh Admin/Sekretaris INI di <a href="<?= BASE_URL ?>admin/payments.php" target="_blank" style="color:var(--blue); font-weight:700;">Panel Master Admin</a>.
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
