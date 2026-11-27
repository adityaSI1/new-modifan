<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Official Academic & Legal Letter Document Generator (E-Letter Viewer & PDF Exporter)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\OfficialLetter;
use App\Models\Membership;
use App\Models\User;

$code = trim($_GET['code'] ?? $_GET['number'] ?? 'INI-LTR-2026-00018');
$letter = OfficialLetter::findByCodeOrNumber($code);

if (!$letter) {
    // Fallback demo letter
    $letter = [
        'id' => 1,
        'letter_number' => '018/SKET-ANGGOTA/INI-PUSAT/II/2026',
        'letter_type' => 'good_standing',
        'title_id' => 'Surat Keterangan Anggota Aktif (Good Standing)',
        'title_en' => 'Certificate of Good Standing and Active Membership',
        'recipient_name' => 'Dr. Sari Indrawati, Sp.N(K), Ph.D',
        'academic_title' => 'Dr.',
        'member_number' => 'INI-2024-0156',
        'institution' => 'Fakultas Kedokteran Universitas Indonesia / RSUPN Dr. Cipto Mangunkusumo',
        'position' => 'Spesialis Saraf Konsultan & Peneliti Neurosains',
        'recipient_institution' => 'Kementerian Kesehatan Republik Indonesia & Konsil Kedokteran Indonesia (KKI)',
        'purpose' => 'Persyaratan perpanjangan Surat Tanda Registrasi (STR) & Surat Izin Praktik (SIP) Dokter Spesialis Saraf.',
        'body_content' => 'Menerangkan dengan sebenarnya bahwa yang bersangkutan adalah Anggota Biasa Terdaftar dan Aktif pada perkumpulan Indonesia Neuroscience Institute (INI), berkelakuan baik, berstatus sah, serta senantiasa mematuhi Kode Etik dan Standar Profesi Neurosains Indonesia.',
        'issue_date' => date('Y-m-d', strtotime('-1 month')),
        'valid_until' => date('Y-m-d', strtotime('+11 months')),
        'verify_code' => 'INI-LTR-2026-00018',
        'signatory_name' => 'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D',
        'signatory_title' => 'President & Chairman of Indonesia Neuroscience Institute',
        'status' => 'Active'
    ];
}

$letterNumber = $letter['letter_number'] ?? '018/SKET-ANGGOTA/INI-PUSAT/II/2026';
$verifyCode = $letter['verify_code'] ?? ($letter['id'] ? 'INI-LTR-2026-' . sprintf('%05d', $letter['id']) : 'INI-LTR-2026-00018');
$recipientName = $letter['recipient_name'] ?? ($letter['full_name'] ?? ($letter['user_name'] ?? 'Dr. Sari Indrawati, Sp.N(K), Ph.D'));
$memberNo = $letter['member_number'] ?? 'INI-2024-0156';
$institution = $letter['institution'] ?? 'Fakultas Kedokteran Universitas Indonesia / RSUPN Dr. Cipto Mangunkusumo';
$purpose = $letter['purpose'] ?? 'Keperluan Administratif Resmi';
$recipientInstitution = $letter['recipient_institution'] ?? 'Institusi / Instansi Terkait';
$issueDateFormatted = date('d F Y', strtotime($letter['issue_date'] ?? date('Y-m-d')));
$validUntilFormatted = !empty($letter['valid_until']) ? date('d F Y', strtotime($letter['valid_until'])) : 'Berlaku 1 (Satu) Tahun';

$verifyUrl = BASE_URL . "verify?code=" . urlencode($verifyCode);
$qrCodeImg = "https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=4&data=" . urlencode($verifyUrl);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Surat Resmi - <?= htmlspecialchars($letterNumber) ?> - INI</title>
  
  <!-- Bootstrap 5 CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,400&family=Cinzel:wght@600;700&display=swap" rel="stylesheet">

  <!-- PDF Engine -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

  <style>
    :root {
      --navy: #082B5A;
      --navy-dark: #04162E;
      --gold: #D97706;
      --gold-dark: #B45309;
    }

    body {
      background: #E2E8F0;
      padding: 30px 15px 60px;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      color: #0F172A;
    }

    .action-bar {
      max-width: 820px;
      margin: 0 auto 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    /* Standard A4 Paper Document Styling */
    .letter-paper {
      width: 100%;
      max-width: 820px;
      min-height: 1120px;
      margin: 0 auto;
      background: #FFFFFF;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
      border-radius: 4px;
      position: relative;
      padding: 50px 60px 60px 60px;
      box-sizing: border-box;
      border: 1px solid #CBD5E1;
      overflow: hidden;
    }

    /* Watermark background */
    .letter-watermark {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-25deg);
      opacity: 0.035;
      width: 460px;
      pointer-events: none;
      user-select: none;
      z-index: 1;
    }

    /* Official Kop Surat (Letterhead) */
    .letter-kop {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 18px;
      border-bottom: 3.5px double #082B5A;
      margin-bottom: 25px;
      position: relative;
      z-index: 2;
    }

    .letter-kop-logo {
      width: 75px;
      height: 75px;
      flex-shrink: 0;
    }

    .letter-kop-center {
      text-align: center;
      flex-grow: 1;
      padding: 0 15px;
    }

    .letter-kop-org {
      font-family: 'Cinzel', serif;
      font-size: 19px;
      font-weight: 700;
      color: #082B5A;
      letter-spacing: 0.8px;
      line-height: 1.2;
      margin-bottom: 2px;
    }

    .letter-kop-sub {
      font-size: 13px;
      font-weight: 700;
      color: #1868CB;
      text-transform: uppercase;
      letter-spacing: 1.2px;
      margin-bottom: 4px;
    }

    .letter-kop-addr {
      font-size: 10.5px;
      color: #64748B;
      line-height: 1.4;
      margin-bottom: 0;
    }

    /* Letter Meta */
    .letter-meta-grid {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 25px;
      font-size: 13px;
      line-height: 1.6;
      position: relative;
      z-index: 2;
    }

    .letter-meta-table td {
      padding: 1.5px 6px;
      vertical-align: top;
    }

    /* Letter Title */
    .letter-heading-box {
      text-align: center;
      margin: 25px 0;
      position: relative;
      z-index: 2;
    }

    .letter-heading-title {
      font-size: 16px;
      font-weight: 800;
      color: #082B5A;
      text-transform: uppercase;
      text-decoration: underline;
      text-underline-offset: 4px;
      margin-bottom: 4px;
    }

    .letter-heading-no {
      font-size: 12.5px;
      font-weight: 600;
      color: #475569;
      font-family: monospace;
    }

    /* Body Paragraphs */
    .letter-body {
      font-size: 13.5px;
      line-height: 1.75;
      color: #1E293B;
      position: relative;
      z-index: 2;
      text-align: justify;
    }

    .member-bio-table {
      width: 100%;
      margin: 16px 0;
      font-size: 13px;
      line-height: 1.6;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      border-radius: 6px;
      padding: 12px 16px;
    }

    .member-bio-table td {
      padding: 3px 6px;
      vertical-align: top;
    }

    /* Signatory & QR Block */
    .letter-footer-section {
      margin-top: 40px;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      position: relative;
      z-index: 2;
    }

    .signature-box {
      text-align: center;
      width: 280px;
    }

    .signature-space {
      height: 75px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .digital-seal-stamp {
      position: absolute;
      width: 95px;
      opacity: 0.85;
      right: 15px;
      top: -10px;
      pointer-events: none;
    }

    .signature-line-name {
      font-weight: 800;
      color: #082B5A;
      font-size: 13.5px;
      text-decoration: underline;
      text-underline-offset: 3px;
      margin-bottom: 2px;
    }

    .signature-line-title {
      font-size: 11px;
      color: #64748B;
      font-weight: 600;
    }

    .qr-verification-box {
      display: flex;
      align-items: center;
      gap: 12px;
      background: #F8FAFC;
      border: 1px solid #CBD5E1;
      padding: 10px 14px;
      border-radius: 8px;
      max-width: 320px;
    }

    .qr-verification-box img {
      width: 72px;
      height: 72px;
      border-radius: 4px;
      border: 1px solid #CBD5E1;
      background: #fff;
    }

    .qr-verification-text {
      font-size: 10px;
      color: #475569;
      line-height: 1.35;
    }

    /* Bottom security bar */
    .letter-security-footer {
      margin-top: 35px;
      padding-top: 12px;
      border-top: 1px dashed #CBD5E1;
      font-size: 9.5px;
      color: #94A3B8;
      display: flex;
      justify-content: space-between;
      position: relative;
      z-index: 2;
    }

    @media print {
      body {
        background: #fff;
        padding: 0;
      }
      .action-bar {
        display: none !important;
      }
      .letter-paper {
        box-shadow: none;
        border: none;
        padding: 40px 45px;
      }
    }
  </style>
</head>
<body>

  <!-- Action Bar -->
  <div class="action-bar">
    <a href="<?= BASE_URL ?>member/letters.php" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali ke Portal Surat</span>
    </a>

    <div class="d-flex gap-2">
      <button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-2" onclick="navigator.clipboard.writeText('<?= $verifyUrl ?>'); alert('Tautan verifikasi publik berhasil disalin!');">
        <i class="bi bi-link-45deg"></i>
        <span>Salin Link Verifikasi</span>
      </button>
      <button type="button" id="downloadPdfBtn" class="btn btn-primary btn-sm fw-bold d-inline-flex align-items-center gap-2 shadow-sm" onclick="exportToPdf()">
        <i class="bi bi-file-earmark-pdf-fill"></i>
        <span>Unduh PDF Resmi</span>
      </button>
      <button type="button" class="btn btn-dark btn-sm d-inline-flex align-items-center gap-2" onclick="window.print()">
        <i class="bi bi-printer-fill"></i>
        <span>Cetak</span>
      </button>
    </div>
  </div>

  <!-- Official Letter Canvas (Target for PDF Generator) -->
  <div class="letter-paper" id="letterPaper">
    <!-- Watermark Logo -->
    <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Watermark" class="letter-watermark">

    <!-- Kop Surat Resmi -->
    <div class="letter-kop">
      <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="Logo INI" class="letter-kop-logo">
      <div class="letter-kop-center">
        <div class="letter-kop-org">INDONESIA NEUROSCIENCE INSTITUTE</div>
        <div class="letter-kop-sub">Perkumpulan Dokter Spesialis & Peneliti Neurosains Indonesia</div>
        <div class="letter-kop-addr">
          Sekretariat Pusat: Gedung Riset Kedokteran Terpadu, Jl. Salemba Raya No. 6, Jakarta Pusat 10430<br>
          Email: secretariat@neuroscience.or.id &bull; Website: www.neuroscience.or.id &bull; Telp: (021) 3190-2828
        </div>
      </div>
      <div style="width: 75px; text-align: center; flex-shrink: 0;">
        <span class="badge bg-primary text-white border" style="font-size: 8px; letter-spacing: 0.5px; padding: 4px 6px;">OFFICIAL INI</span>
      </div>
    </div>

    <!-- Letter Meta Info -->
    <div class="letter-meta-grid">
      <table class="letter-meta-table">
        <tr>
          <td style="width: 70px; font-weight: 600; color: #64748B;">Nomor</td>
          <td style="width: 10px;">:</td>
          <td style="font-weight: 700; font-family: monospace; color: #082B5A;"><?= htmlspecialchars($letterNumber) ?></td>
        </tr>
        <tr>
          <td style="font-weight: 600; color: #64748B;">Lampiran</td>
          <td>:</td>
          <td>- (Satu Berkas)</td>
        </tr>
        <tr>
          <td style="font-weight: 600; color: #64748B;">Perihal</td>
          <td>:</td>
          <td style="font-weight: 700; color: #082B5A;"><?= htmlspecialchars($letter['title_id'] ?? 'Surat Keterangan Resmi') ?></td>
        </tr>
      </table>

      <div style="text-align: right;">
        <div style="font-size: 13px; font-weight: 600; color: #475569;">Jakarta, <?= $issueDateFormatted ?></div>
        <div style="font-size: 11.5px; color: #64748B; margin-top: 15px; text-align: left;">
          <strong>Kepada Yth.</strong><br>
          <?= nl2br(htmlspecialchars($recipientInstitution)) ?>
        </div>
      </div>
    </div>

    <!-- Letter Title Heading -->
    <div class="letter-heading-box">
      <div class="letter-heading-title"><?= htmlspecialchars($letter['title_id'] ?? 'SURAT KETERANGAN RESMI') ?></div>
      <div class="letter-heading-no">Nomor: <?= htmlspecialchars($letterNumber) ?></div>
    </div>

    <!-- Letter Content Body -->
    <div class="letter-body">
      <p>Pengurus Pusat <strong>Indonesia Neuroscience Institute (INI)</strong> dengan ini menerangkan bahwa:</p>

      <!-- Member Bio / Identity Table -->
      <table class="member-bio-table">
        <tr>
          <td style="width: 170px; font-weight: 600; color: #475569;">Nama Lengkap</td>
          <td style="width: 12px;">:</td>
          <td style="font-weight: 800; color: #082B5A; font-size: 13.5px;"><?= htmlspecialchars($recipientName) ?></td>
        </tr>
        <tr>
          <td style="font-weight: 600; color: #475569;">Nomor Anggota (NPA/KTA)</td>
          <td>:</td>
          <td style="font-weight: 700; font-family: monospace; color: #1868CB;"><?= htmlspecialchars($memberNo) ?></td>
        </tr>
        <tr>
          <td style="font-weight: 600; color: #475569;">Institusi / Rumah Sakit</td>
          <td>:</td>
          <td><?= htmlspecialchars($institution) ?></td>
        </tr>
        <tr>
          <td style="font-weight: 600; color: #475569;">Status Keanggotaan</td>
          <td>:</td>
          <td><span style="background: #DCFCE7; color: #15803D; font-weight: 800; padding: 2px 8px; border-radius: 4px; font-size: 11px;">ANGGOTA BIASA AKTIF & TERVERIFIKASI</span></td>
        </tr>
      </table>

      <p><?= nl2br(htmlspecialchars($letter['body_content'] ?? 'Menerangkan dengan sebenarnya bahwa yang bersangkutan adalah Anggota Biasa Terdaftar dan Aktif pada perkumpulan Indonesia Neuroscience Institute (INI), berkelakuan baik, serta senantiasa mematuhi Kode Etik dan Standar Profesi Neurosains Indonesia.')) ?></p>

      <p>Surat keterangan ini diterbitkan secara sah dan resmi sebagai: <em>"<?= htmlspecialchars($purpose) ?>"</em> dan berlaku sampai dengan tanggal <strong><?= $validUntilFormatted ?></strong>.</p>

      <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya oleh pihak yang berkepentingan.</p>
    </div>

    <!-- Signature & QR Section -->
    <div class="letter-footer-section">
      <!-- QR Verification Widget -->
      <div class="qr-verification-box">
        <img src="<?= $qrCodeImg ?>" alt="QR Code Verifikasi">
        <div class="qr-verification-text">
          <div style="font-weight: 800; color: #082B5A; font-size: 11px; margin-bottom: 2px;">VERIFIKASI KEABSAHAN</div>
          <span>Pindai QR Code untuk memvalidasi keaslian surat ini pada pangkalan data resmi INI.</span><br>
          <span style="font-family: monospace; font-size: 9px; color: #1868CB; font-weight: 700;">ID: <?= htmlspecialchars($verifyCode) ?></span>
        </div>
      </div>

      <!-- Official Signature -->
      <div class="signature-box">
        <div style="font-size: 12px; color: #475569; margin-bottom: 4px;">Pengurus Pusat<br><strong>Indonesia Neuroscience Institute</strong></div>
        <div class="signature-space">
          <!-- Digital Stempel Hologram -->
          <svg class="digital-seal-stamp" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="50" cy="50" r="46" stroke="#082B5A" stroke-width="2.5" stroke-dasharray="3 3"/>
            <circle cx="50" cy="50" r="42" stroke="#1868CB" stroke-width="1.5"/>
            <path id="curve" d="M 20 50 A 30 30 0 1 1 80 50" fill="none"/>
            <text font-size="7.5" font-weight="900" fill="#082B5A" letter-spacing="1">
              <textPath href="#curve" startOffset="50%" text-anchor="middle">INDONESIA NEUROSCIENCE INST.</textPath>
            </text>
            <circle cx="50" cy="50" r="16" fill="#1868CB" opacity="0.12"/>
            <text x="50" y="53" font-size="8" font-weight="900" fill="#082B5A" text-anchor="middle">SEALED</text>
            <text x="50" y="63" font-size="6" font-weight="700" fill="#1868CB" text-anchor="middle">& VERIFIED</text>
          </svg>
          
          <!-- Signature Simulation Font -->
          <span style="font-family: 'Playfair Display', serif; font-style: italic; font-size: 22px; color: #082B5A; font-weight: 700;">
            Prof. Irawan Satriomo
          </span>
        </div>
        <div class="signature-line-name"><?= htmlspecialchars($letter['signatory_name'] ?? 'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D') ?></div>
        <div class="signature-line-title"><?= htmlspecialchars($letter['signatory_title'] ?? 'President & Chairman of INI') ?></div>
      </div>
    </div>

    <!-- Security & Checksum Footer -->
    <div class="letter-security-footer">
      <span>Dokumen Elektronik Sah &bullet; Diterbitkan melalui Sistem Informasi Manajemen Terpadu INI</span>
      <span>Verify Hash: <?= substr(hash('sha256', $verifyCode . $letterNumber), 0, 16) ?> &bullet; <?= date('Y-m-d H:i:s') ?> WIB</span>
    </div>
  </div>

  <script>
  function exportToPdf() {
    const btn = document.getElementById('downloadPdfBtn');
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Membuat PDF...';
    btn.disabled = true;

    const element = document.getElementById('letterPaper');
    const opt = {
      margin: [8, 8, 8, 8],
      filename: 'Surat_Resmi_INI_<?= preg_replace('/[^a-zA-Z0-9_-]/', '_', $letterNumber) ?>.pdf',
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: { scale: 2, useCORS: true, logging: false },
      jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save().then(() => {
      btn.innerHTML = originalHtml;
      btn.disabled = false;
    }).catch(err => {
      console.error(err);
      alert('Gagal membuat PDF otomatis. Mengalihkan ke menu Cetak...');
      window.print();
      btn.innerHTML = originalHtml;
      btn.disabled = false;
    });
  }
  </script>
</body>
</html>
