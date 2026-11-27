<section class="section" style="min-height:80vh; background: linear-gradient(180deg, #F0F4F8 0%, #E2E8F0 100%); display:flex; align-items:center; padding:50px 0;">
  <div class="container" style="max-width:760px;">
    
    <!-- Verification Main Card -->
    <div class="card" style="padding:40px 32px; border-radius:20px; box-shadow:0 20px 45px rgba(8, 43, 90, 0.12); border:1px solid #CBD5E1; border-top:6px solid <?= $result['hasQuery'] ? ($result['isValid'] ? '#16A34A' : '#DC2626') : '#0B3A82' ?>; background:#FFFFFF;">
      
      <!-- Card Header -->
      <div style="text-align:center; margin-bottom:30px;">
        <div style="width:68px; height:68px; border-radius:18px; background:linear-gradient(135deg, #092E66, #1868CB); display:flex; align-items:center; justify-content:center; margin:0 auto 16px; box-shadow:0 8px 20px rgba(11, 58, 130, 0.25);">
          <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width:42px; height:42px; filter:brightness(0) invert(1);">
        </div>
        <span class="badge" style="background:#EFF6FF; color:#0284C7; font-weight:800; font-size:11px; padding:6px 14px; border-radius:20px; border:1px solid #BFDBFE; text-transform:uppercase; letter-spacing:0.8px;">
          <?= $isId ? 'PORTAL VERIFIKASI RESMI' : 'OFFICIAL VERIFICATION REGISTRY' ?>
        </span>
        <h1 style="font-size:24px; font-weight:900; color:var(--navy); margin-top:10px; margin-bottom:6px;">
          <?= $isId ? 'Validasi Kredensial & Sertifikat Publik' : 'Public Credential & Certificate Verification' ?>
        </h1>
        <p style="font-size:13px; color:var(--text-muted); max-width:540px; margin:0 auto; line-height:1.6;">
          <?= $isId 
              ? 'Layanan verifikasi keaslian Kartu Tanda Anggota (KTA) dokter spesialis dan sertifikat kegiatan ilmiah resmi Indonesia Neuroscience Institute.' 
              : 'Public verification service validating the authentic membership credentials and accredited scientific event certificates issued by INI.' ?>
        </p>
      </div>

      <!-- Search Verification Form -->
      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:14px; padding:22px 20px; margin-bottom:28px;">
        <form action="<?= BASE_URL ?>verify.php" method="GET" id="verifyForm">
          <label for="verifyInput" style="display:block; font-size:12.5px; font-weight:700; color:var(--navy); margin-bottom:8px;">
            <?= $isId ? 'Masukkan Nomor Registrasi KTA atau Nomor Sertifikat:' : 'Enter Member ID (KTA) or Certificate Number:' ?>
          </label>
          <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <div style="position:relative; flex:1; min-width:240px;">
              <input type="text" id="verifyInput" name="cert" value="<?= e($result['searchedCode']) ?>" placeholder="<?= $isId ? 'Contoh: INI-2024-0156 atau INI-CERT-2025-00412' : 'E.g., INI-2024-0156 or INI-CERT-2025-00412' ?>" required style="width:100%; padding:12px 16px; border:1.5px solid #CBD5E1; border-radius:10px; font-size:13.5px; font-weight:600; color:#0F172A; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='#1868CB'" onblur="this.style.borderColor='#CBD5E1'">
            </div>
            <button type="submit" class="btn btn-primary" style="padding:12px 24px; font-weight:700; font-size:13.5px; border-radius:10px; display:inline-flex; align-items:center; gap:8px;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
              <span><?= $isId ? 'Cek Keaslian' : 'Verify Now' ?></span>
            </button>
          </div>
        </form>

        <!-- Quick Sample Chips for Visitors to test immediately -->
        <div style="margin-top:12px; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
          <span style="font-size:11.5px; color:#64748B; font-weight:600;"><?= $isId ? 'Uji coba sampel:' : 'Try sample codes:' ?></span>
          <button type="button" class="btn btn-sm btn-light border" style="font-size:11px; font-family:monospace; padding:3px 8px; border-radius:6px; background:#fff;" onclick="fillAndSearch('INI-2024-0156')">
            INI-2024-0156 (KTA)
          </button>
          <button type="button" class="btn btn-sm btn-light border" style="font-size:11px; font-family:monospace; padding:3px 8px; border-radius:6px; background:#fff;" onclick="fillAndSearch('INI-CERT-2025-00412')">
            INI-CERT-2025-00412 (Sertifikat)
          </button>
          <button type="button" class="btn btn-sm btn-light border" style="font-size:11px; font-family:monospace; padding:3px 8px; border-radius:6px; background:#fff;" onclick="fillAndSearch('INI-CERT-2024-00109')">
            INI-CERT-2024-00109 (PIT)
          </button>
        </div>
      </div>

      <!-- State 1: Verification Result - SUCCESS -->
      <?php if ($result['hasQuery'] && $result['isValid']): ?>
        <div style="background:#ECFDF5; border:1.5px solid #10B981; border-radius:12px; padding:18px 22px; display:flex; align-items:center; gap:16px; margin-bottom:24px; animation:fadeIn 0.3s ease;">
          <div style="width:46px; height:46px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; font-size:22px; font-weight:bold; flex-shrink:0; box-shadow:0 4px 12px rgba(16,185,129,0.3);">
            &#10003;
          </div>
          <div>
            <div style="font-size:16px; font-weight:900; color:#065F46; letter-spacing:0.3px;">
              <?= $isId ? 'KREDENSIAL RESMI TERVERIFIKASI & SAH' : 'OFFICIALLY VERIFIED & VALID CREDENTIAL' ?>
            </div>
            <div style="font-size:12.5px; color:#047857; margin-top:2px;">
              <?= $isId 
                  ? 'Data ini tercatat secara aktif dalam pangkalan data terakreditasi Indonesia Neuroscience Institute.' 
                  : 'This record is actively indexed and authenticated in the Indonesia Neuroscience Institute national registry.' ?>
            </div>
          </div>
        </div>

        <?php if ($result['type'] === 'card'): $card = $result['data']; ?>
          <!-- Member Card Details Box -->
          <div style="background:#FFFFFF; border:1.5px solid #E2E8F0; border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03);">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #F1F5F9; padding-bottom:12px; margin-bottom:16px;">
              <span style="font-size:12px; font-weight:800; color:#0284C7; text-transform:uppercase; letter-spacing:1px;">
                <?= $isId ? 'Rincian Kredensial Anggota (KTA)' : 'Membership Credential Details (KTA)' ?>
              </span>
              <span class="badge" style="background:#DCFCE7; color:#15803D; font-weight:800; font-size:11px; padding:4px 10px; border-radius:6px;">
                AKTIF & TERVERIFIKASI
              </span>
            </div>

            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Nomor Anggota (NPA)' : 'Member ID Number' ?></span>
                <span style="font-size:16px; font-weight:800; color:var(--navy); font-family:monospace;"><?= e($card['member_number']) ?></span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Nama Lengkap' : 'Full Name' ?></span>
                <span style="font-size:15px; font-weight:800; color:#0F172A;"><?= e($card['full_name']) ?></span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Institusi / RS' : 'Institution / Hospital' ?></span>
                <span style="font-size:13.5px; color:#334155; font-weight:600;"><?= e($card['institution'] ?: '-') ?></span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Kategori Keanggotaan' : 'Membership Tier' ?></span>
                <span style="font-size:13.5px; color:var(--blue); font-weight:700;"><?= e($isId ? ($card['tier_name_id'] ?: $card['tier_name_en']) : $card['tier_name_en']) ?></span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Masa Berlaku KTA' : 'Validity Period' ?></span>
                <span style="font-size:13.5px; color:#16A34A; font-weight:700;">
                  <?= !empty($card['expiry_date']) ? date('d F Y', strtotime($card['expiry_date'])) : 'Seumur Hidup / Permanent' ?>
                </span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Metode Verifikasi' : 'Verification Method' ?></span>
                <span style="font-size:12.5px; color:#64748B;">Enkripsi SHA256 & QR Registry</span>
              </div>
            </div>
          </div>

        <?php elseif ($result['type'] === 'certificate'): $cert = $result['data']; ?>
          <!-- Certificate Details Box -->
          <div style="background:#FFFFFF; border:1.5px solid #E2E8F0; border-radius:14px; padding:24px; margin-bottom:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03);">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #F1F5F9; padding-bottom:12px; margin-bottom:16px;">
              <span style="font-size:12px; font-weight:800; color:#0284C7; text-transform:uppercase; letter-spacing:1px;">
                <?= $isId ? 'Rincian Sertifikat Akademik / CME' : 'Academic & CME Certificate Details' ?>
              </span>
              <span class="badge" style="background:#DCFCE7; color:#15803D; font-weight:800; font-size:11px; padding:4px 10px; border-radius:6px;">
                TERAKREDITASI & VALID
              </span>
            </div>

            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Nomor Sertifikat' : 'Certificate Number' ?></span>
                <span style="font-size:15px; font-weight:800; color:var(--navy); font-family:monospace;"><?= e($cert['certificate_number']) ?></span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Nama Penerima' : 'Recipient Name' ?></span>
                <span style="font-size:15px; font-weight:800; color:#0F172A;"><?= e($cert['recipient_name'] ?: ($cert['user_name'] ?? '-')) ?></span>
              </div>
              <div class="col-12">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Nama Acara / Program Ilmiah' : 'Scientific Event / Program Title' ?></span>
                <span style="font-size:14px; font-weight:800; color:var(--navy); line-height:1.5;">
                  <?= e($isId ? ($cert['event_title_id'] ?: $cert['event_title_en']) : ($cert['event_title_en'] ?: ($cert['title_en'] ?? 'Program Ilmiah INI'))) ?>
                </span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Akreditasi SKP Kemenkes / IDI' : 'Accredited SKP CME Points' ?></span>
                <span style="font-size:13.5px; color:#0284C7; font-weight:800;"><?= e($cert['cme_points'] ?? '6') ?> SKP Terakreditasi</span>
              </div>
              <div class="col-12 col-sm-6">
                <span style="display:block; font-size:11.5px; color:#64748B; font-weight:600; text-transform:uppercase;"><?= $isId ? 'Tanggal Penerbitan' : 'Issue Date' ?></span>
                <span style="font-size:13.5px; color:#334155; font-weight:600;">
                  <?= date('d F Y', strtotime($cert['issue_date'] ?? $cert['created_at'])) ?>
                </span>
              </div>
            </div>
          </div>
        <?php endif; ?>

      <!-- State 2: Verification Result - NOT FOUND -->
      <?php elseif ($result['hasQuery'] && !$result['isValid']): ?>
        <div style="background:#FEF2F2; border:1.5px solid #EF4444; border-radius:12px; padding:22px; text-align:center; margin-bottom:24px; animation:fadeIn 0.3s ease;">
          <div style="width:46px; height:46px; border-radius:50%; background:#EF4444; color:#fff; display:flex; align-items:center; justify-content:center; font-size:24px; font-weight:bold; margin:0 auto 12px; box-shadow:0 4px 12px rgba(239,68,68,0.3);">
            &times;
          </div>
          <div style="font-size:16px; font-weight:900; color:#991B1B;">
            <?= $isId ? 'KREDENSIAL TIDAK DITEMUKAN ATAU TIDAK AKTIF' : 'CREDENTIAL NOT FOUND OR INACTIVE' ?>
          </div>
          <p style="font-size:13px; color:#B91C1C; margin-top:6px; max-width:540px; margin-left:auto; margin-right:auto; line-height:1.6;">
            <?= $isId 
                ? 'Nomor identifikasi <strong>"' . e($result['searchedCode']) . '"</strong> tidak terdaftar dalam pangkalan data resmi INI atau telah habis masa berlakunya. Pastikan nomor dimasukkan dengan benar sesuai format resmi.' 
                : 'The ID code <strong>"' . e($result['searchedCode']) . '"</strong> was not found in the official registry or is expired. Please verify the code spelling.' ?>
          </p>
        </div>

      <!-- State 3: INITIAL WELCOME STATE (No query entered yet) -->
      <?php else: ?>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-bottom:24px;">
          <!-- Feature 1 -->
          <div style="padding:18px; border-radius:12px; background:#F8FAFC; border:1px solid #E2E8F0; text-align:center;">
            <div style="width:38px; height:38px; border-radius:10px; background:#EFF6FF; color:#1868CB; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; font-size:18px;">
              <i class="bi bi-person-badge-fill"></i>
            </div>
            <h4 style="font-size:13px; font-weight:800; color:var(--navy); margin-bottom:4px;"><?= $isId ? 'Verifikasi KTA Anggota' : 'Member ID Verification' ?></h4>
            <p style="font-size:11.5px; color:#64748B; margin-bottom:0; line-height:1.5;">
              <?= $isId ? 'Cek status aktif dokter spesialis saraf anggota resmi INI.' : 'Check active status of certified neurologists and clinical members.' ?>
            </p>
          </div>
          <!-- Feature 2 -->
          <div style="padding:18px; border-radius:12px; background:#ECFDF5; color:#10B981; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; font-size:18px;">
            <div style="width:38px; height:38px; border-radius:10px; background:#ECFDF5; color:#10B981; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; font-size:18px;">
              <i class="bi bi-patch-check-fill"></i>
            </div>
            <h4 style="font-size:13px; font-weight:800; color:var(--navy); margin-bottom:4px;"><?= $isId ? 'Sertifikat SKP Resmi' : 'Accredited CME Points' ?></h4>
            <p style="font-size:11.5px; color:#64748B; margin-bottom:0; line-height:1.5;">
              <?= $isId ? 'Validasi poin SKP Kemenkes & IDI pada workshop/simposium.' : 'Verify SKP CME points awarded in accredited workshops & webinars.' ?>
            </p>
          </div>
          <!-- Feature 3 -->
          <div style="padding:18px; border-radius:12px; background:#F8FAFC; border:1px solid #E2E8F0; text-align:center;">
            <div style="width:38px; height:38px; border-radius:10px; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; font-size:18px;">
              <i class="bi bi-qr-code-scan"></i>
            </div>
            <h4 style="font-size:13px; font-weight:800; color:var(--navy); margin-bottom:4px;"><?= $isId ? 'Pindai QR Otomatis' : 'Direct QR Scan' ?></h4>
            <p style="font-size:11.5px; color:#64748B; margin-bottom:0; line-height:1.5;">
              <?= $isId ? 'Pindai QR code pada fisik kartu KTA atau sertifikat untuk validasi instan.' : 'Scan QR code on physical cards or digital PDFs for instant verification.' ?>
            </p>
          </div>
        </div>
      <?php endif; ?>

      <!-- Trust Footer Banner -->
      <div style="border-top:1px solid #E2E8F0; padding-top:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:8px; font-size:11.5px; color:#64748B;">
          <i class="bi bi-shield-lock-fill text-success" style="font-size:14px;"></i>
          <span><?= $isId ? 'Pangkalan Data Terproteksi & Akreditasi Resmi INI' : 'Official INI Secured Database & Certified Registry' ?></span>
        </div>
        <div>
          <a href="<?= BASE_URL ?>contact.php" style="font-size:12px; font-weight:700; color:var(--blue); text-decoration:none;">
            <?= $isId ? 'Pusat Bantuan & Layanan Anggota &rarr;' : 'Helpdesk & Member Support &rarr;' ?>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
function fillAndSearch(code) {
  document.getElementById('verifyInput').value = code;
  document.getElementById('verifyForm').submit();
}
</script>
