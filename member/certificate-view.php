<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Official Academic Certificate Document & High-Resolution PDF Generator
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Certificate;

$code = trim($_GET['code'] ?? 'INI-CERT-2025-00412');
$cert = Certificate::findByCode($code);

if (!$cert) {
    // Demo fallback
    $cert = [
        'certificate_number' => $code,
        'recipient_name' => 'Dr. Sari Indrawati, Sp.N(K), Ph.D',
        'title_en' => 'Hands-on Neurotechnology & Brain-Computer Interface Workshop 2025',
        'title_id' => 'Lokakarya Neuroteknologi & Antarmuka Otak-Komputer 2025',
        'issue_date' => '2025-04-28',
        'cme_points' => 8,
        'verify_code' => $code
    ];
}

$certCode = $cert['verify_code'] ?? ($cert['certificate_number'] ?? $code);
$recipientName = $cert['recipient_name'] ?? ($cert['user_name'] ?? ($cert['full_name'] ?? 'Dr. Sari Indrawati, Sp.N(K), Ph.D'));
$certTitle = !empty($cert['title_id']) ? $cert['title_id'] : ($cert['title_en'] ?? ($cert['event_title_id'] ?? ($cert['event_title_en'] ?? 'Lokakarya Neuroteknologi & Antarmuka Otak-Komputer 2025')));
$cmePoints = $cert['cme_points'] ?? 8;
$issueDateFormatted = !empty($cert['issue_date']) ? date('d F Y', strtotime($cert['issue_date'])) : date('d F Y');
$verifyUrl = BASE_URL . "verify?cert=" . urlencode($certCode);
$qrCodeImg = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=4&data=" . urlencode($verifyUrl);
?>
<!DOCTYPE html>
<html lang="<?= e($current_lang ?? 'id') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sertifikat Resmi - <?= e($certCode) ?> - INI</title>
  
  <!-- Bootstrap 5 CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Google Fonts: Playfair Display, Plus Jakarta Sans, Caveat -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Caveat:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

  <!-- PDF Engine -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

  <style>
    :root {
      --navy: #082B5A;
      --navy-dark: #04162E;
      --gold: #D97706;
      --gold-dark: #B45309;
      --gold-light: #FDE68A;
      --gold-gradient: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%);
    }

    body {
      background: #E2E8F0;
      padding: 30px 15px 60px;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      color: #0F172A;
    }

    .action-bar {
      max-width: 1040px;
      margin: 0 auto 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    /* Certificate Landscape Canvas Container (A4 Landscape 297mm x 210mm Ratio) */
    .cert-wrapper {
      max-width: 1040px;
      margin: 0 auto;
      background: #FFFFFF;
      position: relative;
      padding: 36px 44px;
      border-radius: 8px;
      box-shadow: 0 20px 50px rgba(8, 43, 90, 0.15);
      box-sizing: border-box;
      border: 14px double #0B3A82;
      background-image: 
        radial-gradient(circle at 15% 15%, rgba(11, 58, 130, 0.03) 0%, transparent 40%),
        radial-gradient(circle at 85% 85%, rgba(217, 119, 6, 0.03) 0%, transparent 40%);
    }

    /* Inner Gold Filigree Frame */
    .cert-wrapper::before {
      content: '';
      position: absolute;
      top: 6px;
      left: 6px;
      right: 6px;
      bottom: 6px;
      border: 2px solid #D97706;
      pointer-events: none;
    }

    .cert-wrapper::after {
      content: '';
      position: absolute;
      top: 10px;
      left: 10px;
      right: 10px;
      bottom: 10px;
      border: 1px dashed rgba(11, 58, 130, 0.35);
      pointer-events: none;
    }

    .cert-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #0B3A82;
      padding-bottom: 14px;
      margin-bottom: 20px;
      position: relative;
      z-index: 2;
    }

    .cert-brand {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .cert-brand img {
      width: 54px;
      height: 54px;
    }

    .cert-brand-title {
      font-size: 18px;
      font-weight: 900;
      color: #0B3A82;
      letter-spacing: 0.8px;
      line-height: 1.15;
    }

    .cert-brand-sub {
      font-size: 10px;
      color: #64748B;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
    }

    .cert-main-title {
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 4px;
      color: #D97706;
      text-transform: uppercase;
      margin-bottom: 2px;
    }

    .cert-headline {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 32px;
      font-weight: 900;
      color: #0B3A82;
      letter-spacing: 1px;
      margin-bottom: 2px;
    }

    .cert-number {
      font-family: 'Space Grotesk', monospace;
      font-size: 11.5px;
      color: #475569;
      letter-spacing: 0.5px;
      margin-bottom: 16px;
    }

    .cert-recipient {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 26px;
      font-weight: 800;
      color: #0F172A;
      margin: 10px auto;
      display: inline-block;
      border-bottom: 2px solid #D97706;
      padding-bottom: 4px;
    }

    .cert-event-card {
      background: #F0F9FF;
      border: 1.5px solid #BAE6FD;
      border-radius: 8px;
      padding: 12px 20px;
      margin: 16px auto;
      max-width: 780px;
      box-shadow: 0 4px 12px rgba(3, 105, 161, 0.06);
    }

    .cert-event-title {
      font-size: 16px;
      font-weight: 800;
      color: #0369A1;
      margin-bottom: 4px;
    }

    .cert-event-meta {
      font-size: 11.5px;
      color: #0284C7;
      font-weight: 700;
    }

    .cert-signatures {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-top: 24px;
      padding-top: 16px;
      border-top: 1px solid #E2E8F0;
      position: relative;
      z-index: 2;
    }

    .sign-col {
      text-align: center;
      width: 220px;
    }

    .sign-cursive {
      font-family: 'Alex Brush', cursive;
      font-size: 28px;
      color: #0B3A82;
      line-height: 1;
      margin-bottom: 2px;
    }

    .sign-name {
      border-top: 1.5px solid #0F172A;
      padding-top: 4px;
      font-size: 11.5px;
      font-weight: 800;
      color: #0F172A;
    }

    .sign-title {
      font-size: 10px;
      color: #64748B;
      font-weight: 600;
    }

    .qr-verification-seal {
      text-align: center;
    }

    .qr-verification-seal img {
      width: 68px;
      height: 68px;
      border: 1px solid #CBD5E1;
      padding: 2px;
      background: #FFFFFF;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    @media print {
      body {
        background: #FFFFFF !important;
        padding: 0 !important;
      }
      .no-print {
        display: none !important;
      }
      .cert-wrapper {
        border-width: 10px !important;
        box-shadow: none !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 25mm 20mm !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      @page {
        size: A4 landscape;
        margin: 0mm;
      }
    }
  </style>
</head>
<body>

<?php
$linkedInUrl = Certificate::getLinkedInShareUrl([
    'title_id' => $certTitle,
    'certificate_number' => $certCode,
    'issue_date' => $cert['issue_date'] ?? date('Y-m-d')
]);
?>
  <!-- Floating Action Control Bar -->
  <div class="action-bar no-print">
    <a href="<?= BASE_URL ?>member/certificates" class="btn btn-outline-secondary btn-sm fw-bold d-inline-flex align-items-center gap-1.5">
      <i class="bi bi-arrow-left"></i> Kembali ke Daftar Sertifikat
    </a>

    <div class="d-flex align-items-center gap-2 flex-wrap">
      <a href="<?= $linkedInUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1.5 px-3" style="background: #0A66C2; border-radius: 6px; box-shadow: 0 2px 6px rgba(10,102,194,0.35);">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
          <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
        </svg>
        <span>Add to LinkedIn</span>
      </a>
      <button onclick="downloadCertificatePdf()" class="btn btn-primary btn-sm fw-bold shadow-sm d-inline-flex align-items-center gap-1.5 px-3">
        <i class="bi bi-file-earmark-pdf-fill"></i> Unduh PDF Resmi
      </button>
      <button onclick="window.print()" class="btn btn-dark btn-sm fw-bold d-inline-flex align-items-center gap-1.5 px-3">
        <i class="bi bi-printer-fill"></i> Cetak Dokumen
      </button>
      <button onclick="copyVerifyLink()" class="btn btn-outline-primary btn-sm fw-bold d-inline-flex align-items-center gap-1.5" id="btnCopyLink">
        <i class="bi bi-link-45deg"></i> Salin Link Verifikasi
      </button>
    </div>
  </div>

  <!-- Main Certificate Canvas -->
  <div class="cert-wrapper text-center" id="certDocument">
    
    <!-- Header: INI Identity & Accreditation Partner -->
    <div class="cert-header">
      <div class="cert-brand">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo">
        <div class="text-start">
          <div class="cert-brand-title">INDONESIA NEUROSCIENCE INSTITUTE</div>
          <div class="cert-brand-sub">LEMBAGA ILMIAH NEUROSAINS INDONESIA &bull; CENTRAL SECRETARIAT</div>
        </div>
      </div>

      <div class="text-end">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill fw-bold" style="font-size: 10.5px;">
          <i class="bi bi-patch-check-fill me-1"></i> AKREDITASI RESMI SKP IDI / KEMENKES
        </span>
      </div>
    </div>

    <!-- Document Title & Series Number -->
    <div class="cert-main-title">SERTIFIKAT KEIKUTSERTAAN ILMIAH RESMI</div>
    <h1 class="cert-headline">CERTIFICATE OF ACHIEVEMENT</h1>
    <div class="cert-number">
      Nomor Registrasi Sertifikat: <strong><?= e($certCode) ?></strong> &bull; Terdaftar di Pangkalan Data Ilmiah INI
    </div>

    <p style="font-size: 13px; color: #475569; margin-bottom: 6px; font-style: italic;">
      Diberikan dengan hormat dan apresiasi setinggi-tingginya kepada / Proudly awarded to:
    </p>

    <!-- Recipient Full Name & Academic Title -->
    <div>
      <h2 class="cert-recipient">
        <?= e($recipientName) ?>
      </h2>
    </div>

    <p style="font-size: 12.5px; color: #334155; max-width: 720px; margin: 0 auto 10px; line-height: 1.55;">
      Atas partisipasi aktif, kontribusi ilmiah, dan kelulusan evaluasi kompetensi pada kegiatan ilmiah yang diselenggarakan oleh <strong>Indonesia Neuroscience Institute (INI)</strong>:
    </p>

    <!-- Event Title & CME Accreditation Summary -->
    <div class="cert-event-card">
      <div class="cert-event-title">
        "<?= e($certTitle) ?>"
      </div>
      <div class="cert-event-meta">
        <i class="bi bi-award-fill me-1"></i> Memperoleh <strong><?= e($cmePoints) ?> SKP IDI CME Points</strong> &bull; Diterbitkan pada: <strong><?= $issueDateFormatted ?></strong>
      </div>
    </div>

    <!-- Signatures & Verification Seal -->
    <div class="cert-signatures">
      <!-- Signee 1: President -->
      <div class="sign-col">
        <div class="sign-cursive">dr. Irawan Satriotomo</div>
        <div class="sign-name">dr. Irawan Satriotomo, Ph.D., BCMAS</div>
        <div class="sign-title">President of INI</div>
      </div>

      <!-- Center QR Code & Digital Hash Verification -->
      <div class="qr-verification-seal">
        <a href="<?= $verifyUrl ?>" target="_blank" style="text-decoration: none;">
          <img src="<?= $qrCodeImg ?>" alt="QR Code Verifikasi">
          <div style="font-size: 9.5px; font-weight: 800; color: #0369A1; margin-top: 4px; letter-spacing: 0.5px;">
            PINDAI UNTUK VERIFIKASI RESMI
          </div>
        </a>
      </div>

      <!-- Signee 2: Secretary General -->
      <div class="sign-col">
        <div class="sign-cursive">dr. Farhan Malik</div>
        <div class="sign-name">dr. Farhan Malik, Sp.N</div>
        <div class="sign-title">Secretary General of INI</div>
      </div>
    </div>

  </div>

  <script>
    // 1. Download High-Resolution Landscape PDF via html2pdf
    function downloadCertificatePdf() {
      const element = document.getElementById('certDocument');
      const opt = {
        margin:       [6, 6, 6, 6],
        filename:     'Sertifikat-INI-<?= preg_replace('/[^a-zA-Z0-9_-]/', '', $certCode) ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, logging: false },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
      };

      html2pdf().set(opt).from(element).save();
    }

    // 2. Copy Verification Link Helper
    function copyVerifyLink() {
      const link = '<?= $verifyUrl ?>';
      navigator.clipboard.writeText(link).then(() => {
        const btn = document.getElementById('btnCopyLink');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2"></i> Tautan Tersalin!';
        btn.classList.replace('btn-outline-primary', 'btn-success');
        setTimeout(() => {
          btn.innerHTML = originalHtml;
          btn.classList.replace('btn-success', 'btn-outline-primary');
        }, 2000);
      });
    }
  </script>

</body>
</html>
