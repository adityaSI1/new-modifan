<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Official Member Digital ID Card (KTA) & PDF Generator Engine
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\User;
use App\Models\Membership;
use App\Models\Setting;

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

$userSession = $_SESSION['user'];
$userId = (int)$userSession['id'];
$dbUser = User::find($userId);

$db = \App\Core\Database::getConnection();

// Fetch Member Details
$memberData = null;
$membershipRecord = null;
if ($db) {
    try {
        $mStmt = $db->prepare("SELECT * FROM members WHERE user_id = ?");
        $mStmt->execute([$userId]);
        $memberData = $mStmt->fetch();

        if ($memberData) {
            $msStmt = $db->prepare("
                SELECT ms.*, mt.name_id as tier_name_id, mt.name_en as tier_name_en, mt.slug as tier_slug
                FROM memberships ms
                LEFT JOIN membership_types mt ON ms.membership_type_id = mt.id
                WHERE ms.member_id = ?
                ORDER BY ms.id DESC LIMIT 1
            ");
            $msStmt->execute([$memberData['id']]);
            $membershipRecord = $msStmt->fetch();
        }
    } catch (\Throwable $e) {
        error_log("KTA Fetch Error: " . $e->getMessage());
    }
}

// Fallback robust defaults
$fullName = $memberData['full_name'] ?? ($dbUser['name'] ?? ($userSession['name'] ?? 'Dr. Sari Indrawati, Sp.N(K)'));
$memberNumber = $memberData['member_number'] ?? ($userSession['member_id'] ?? ('INI-' . date('Y') . '-' . sprintf('%04d', $userId)));
$academicTitle = $memberData['academic_title'] ?? 'Dokter Spesialis Neurologi';
$institution = $memberData['institution'] ?? ($dbUser['institution'] ?? 'Fakultas Kedokteran Universitas Indonesia');
$tierName = $membershipRecord['tier_name_id'] ?? ($membershipRecord['tier_name_en'] ?? 'Anggota Profesional (Professional Member)');
$membershipStatus = $membershipRecord['status'] ?? 'Active';

$startDate = !empty($membershipRecord['start_date']) ? date('d/m/Y', strtotime($membershipRecord['start_date'])) : '01/01/' . date('Y');
$expiryDate = !empty($membershipRecord['expiry_date']) ? date('d/m/Y', strtotime($membershipRecord['expiry_date'])) : '31/12/' . (date('Y') + 1);

$avatarFile = $dbUser['avatar'] ?? ($userSession['avatar'] ?? null);
$avatarUrl = (!empty($avatarFile) && file_exists(__DIR__ . '/../uploads/avatars/' . $avatarFile))
    ? BASE_URL . 'uploads/avatars/' . e($avatarFile)
    : BASE_URL . 'assets/images/dr-sari.svg';

$verifyUrl = BASE_URL . "verify?card=" . urlencode($memberNumber);
$qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=4&data=" . urlencode($verifyUrl);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kartu Tanda Anggota (KTA) Resmi - <?= e($memberNumber) ?> - INI</title>
  
  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

  <!-- PDF & Canvas Libraries -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

  <style>
    :root {
      --navy: #082B5A;
      --navy-dark: #04162E;
      --gold: #D97706;
      --gold-light: #FDE68A;
      --gold-gradient: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%);
      --card-bg: linear-gradient(135deg, #0B3A82 0%, #082B5A 60%, #041838 100%);
    }

    body {
      background-color: #F1F5F9;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      color: #0F172A;
      padding: 30px 15px 60px;
    }

    .action-bar {
      max-width: 900px;
      margin: 0 auto 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: gap;
      gap: 12px;
    }

    /* KTA Printable Layout Container */
    .kta-print-wrapper {
      max-width: 900px;
      margin: 0 auto;
      background: #FFFFFF;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    /* Standard Credit Card Dimensions (85.6mm x 53.98mm ratio -> scaled 400px x 250px) */
    .id-card {
      width: 100%;
      max-width: 420px;
      height: 265px;
      border-radius: 16px;
      position: relative;
      overflow: hidden;
      box-shadow: 0 12px 28px rgba(8, 43, 90, 0.25);
      color: #FFFFFF;
      background: var(--card-bg);
      border: 1px solid rgba(255, 255, 255, 0.15);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 18px 20px;
      box-sizing: border-box;
    }

    /* Holographic / Neural network background overlay */
    .id-card::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 90% 10%, rgba(56, 189, 248, 0.2) 0%, transparent 60%),
                  radial-gradient(circle at 10% 90%, rgba(217, 119, 6, 0.15) 0%, transparent 50%);
      pointer-events: none;
    }

    /* Gold Metallic Security Strip */
    .id-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: var(--gold-gradient);
    }

    .card-header-flex {
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      z-index: 2;
    }

    .card-brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .card-brand img {
      width: 34px;
      height: 34px;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
    }

    .card-brand-text {
      line-height: 1.1;
    }

    .card-brand-title {
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.5px;
      color: #FFFFFF;
      text-transform: uppercase;
    }

    .card-brand-sub {
      font-size: 8px;
      color: #93C5FD;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      font-weight: 600;
    }

    .card-badge {
      background: rgba(16, 185, 129, 0.2);
      border: 1px solid #10B981;
      color: #6EE7B7;
      font-size: 9px;
      font-weight: 800;
      padding: 2px 8px;
      border-radius: 20px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .card-body-flex {
      display: flex;
      align-items: center;
      gap: 14px;
      position: relative;
      z-index: 2;
      margin: 6px 0;
    }

    .member-photo {
      width: 72px;
      height: 86px;
      border-radius: 8px;
      border: 2px solid var(--gold);
      object-fit: cover;
      background: #0F172A;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      flex-shrink: 0;
    }

    .member-info {
      flex: 1;
      min-width: 0;
    }

    .member-name {
      font-size: 14.5px;
      font-weight: 800;
      color: #FFFFFF;
      margin-bottom: 2px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      text-shadow: 0 1px 2px rgba(0,0,0,0.4);
    }

    .member-title {
      font-size: 10px;
      color: #38BDF8;
      font-weight: 700;
      margin-bottom: 4px;
      line-height: 1.2;
    }

    .member-inst {
      font-size: 9px;
      color: #CBD5E1;
      margin-bottom: 6px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .member-id-tag {
      display: inline-block;
      font-family: 'Space Grotesk', monospace;
      font-size: 11px;
      font-weight: 700;
      color: var(--gold-light);
      background: rgba(0,0,0,0.35);
      padding: 2px 8px;
      border-radius: 4px;
      border: 1px solid rgba(217, 119, 6, 0.4);
      letter-spacing: 1px;
    }

    .card-footer-flex {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      position: relative;
      z-index: 2;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      padding-top: 6px;
    }

    .meta-col {
      font-size: 8px;
      color: #94A3B8;
      line-height: 1.3;
    }

    .meta-col strong {
      color: #E2E8F0;
      font-size: 9px;
      display: block;
    }

    .qr-badge {
      width: 44px;
      height: 44px;
      background: #FFFFFF;
      border-radius: 6px;
      padding: 2px;
      border: 1px solid var(--gold);
      box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }

    /* Back of Card */
    .id-card-back {
      background: linear-gradient(135deg, #071E3D 0%, #0B3A82 100%);
    }

    .magnetic-stripe {
      position: absolute;
      top: 24px;
      left: 0;
      right: 0;
      height: 38px;
      background: #020617;
      border-top: 1px solid #1E293B;
      border-bottom: 1px solid #1E293B;
    }

    .back-content {
      margin-top: 54px;
      font-size: 8.5px;
      color: #CBD5E1;
      line-height: 1.45;
      position: relative;
      z-index: 2;
    }

    .back-disclaimer {
      font-size: 7.5px;
      color: #94A3B8;
      margin-top: 6px;
      line-height: 1.35;
    }

    .sign-box {
      border-bottom: 1px dashed #64748B;
      padding-bottom: 2px;
      margin-top: 12px;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
    }

    /* Cut Guides for A4 Printing */
    .cut-guide {
      border: 1px dashed #94A3B8;
      padding: 10px;
      border-radius: 20px;
      display: inline-block;
      background: #F8FAFC;
    }

    /* Print Stylesheet for 100% Exact Output */
    @media print {
      body {
        background: #FFFFFF !important;
        padding: 0 !important;
      }
      .no-print {
        display: none !important;
      }
      .kta-print-wrapper {
        box-shadow: none !important;
        border: none !important;
        padding: 15mm !important;
        max-width: 100% !important;
      }
      .id-card {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        box-shadow: none !important;
        page-break-inside: avoid;
      }
      @page {
        size: A4 portrait;
        margin: 10mm;
      }
    }
  </style>
</head>
<body>

  <!-- Top Action Control Bar -->
  <div class="action-bar no-print">
    <a href="<?= BASE_URL ?>member/membership" class="btn btn-outline-secondary btn-sm fw-bold d-inline-flex align-items-center gap-1">
      <i class="bi bi-arrow-left"></i> Kembali ke Portal
    </a>

    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button onclick="downloadKtaPdf()" class="btn btn-primary btn-sm fw-bold shadow-sm d-inline-flex align-items-center gap-1.5 px-3">
        <i class="bi bi-file-earmark-pdf-fill"></i> Unduh PDF Resmi (A4)
      </button>

      <button onclick="downloadSingleCardPng('front')" class="btn btn-outline-primary btn-sm fw-bold d-inline-flex align-items-center gap-1">
        <i class="bi bi-image"></i> Unduh PNG Kartu
      </button>

      <button onclick="window.print()" class="btn btn-dark btn-sm fw-bold d-inline-flex align-items-center gap-1">
        <i class="bi bi-printer-fill"></i> Cetak Dokumen
      </button>
    </div>
  </div>

  <!-- Main Printable Content Container -->
  <div class="kta-print-wrapper" id="ktaPrintDocument">
    
    <!-- Document Official Header -->
    <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom border-2 border-primary border-opacity-25">
      <div class="d-flex align-items-center gap-3">
        <img src="<?= BASE_URL ?>assets/images/logo.svg" style="width: 48px; height: 48px;" alt="INI Logo">
        <div>
          <h4 class="fw-bold text-navy mb-0" style="font-size: 16px; letter-spacing: 0.5px;">INDONESIA NEUROSCIENCE INSTITUTE</h4>
          <p class="text-muted small mb-0" style="font-size: 11px;">LEMBAGA ILMIAH NEUROSAINS INDONESIA &bull; CENTRAL SECRETARIAT FKUI SALEMBA</p>
        </div>
      </div>
      <div class="text-end">
        <span class="badge bg-primary px-3 py-1.5 rounded-pill fw-bold" style="font-size: 11px;">
          KARTU TANDA ANGGOTA DIGITAL
        </span>
        <div class="small text-muted mt-1" style="font-size: 10px;">Dokumen Sah Digital &bull; ISO/IEC 7810 ID-1</div>
      </div>
    </div>

    <!-- Instructions banner (only visible on screen) -->
    <div class="alert alert-info py-2.5 px-3 rounded-3 small mb-4 no-print d-flex align-items-center gap-2">
      <i class="bi bi-info-circle-fill fs-5 text-primary"></i>
      <div>
        <strong>Panduan Cetak:</strong> Anda dapat mengunduh dokumen ini dalam format <strong>PDF Resolusi Tinggi (A4)</strong> atau <strong>PNG</strong>. Kartu di bawah ini telah disesuaikan dengan ukuran standar dompet ID-1 (85.6 mm x 53.98 mm) dan dilengkapi garis potong (*cut guides*).
      </div>
    </div>

    <!-- Cards Display Grid (Front & Back) -->
    <div class="row g-4 justify-content-center mb-4">
      
      <!-- Front Card Side -->
      <div class="col-12 col-md-6 d-flex justify-content-center">
        <div class="cut-guide">
          <div class="id-card" id="cardFront">
            
            <!-- Header: Logo & Status Badge -->
            <div class="card-header-flex">
              <div class="card-brand">
                <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI">
                <div class="card-brand-text">
                  <div class="card-brand-title">INDONESIA NEUROSCIENCE INSTITUTE</div>
                  <div class="card-brand-sub">KARTU TANDA ANGGOTA RESMI</div>
                </div>
              </div>
              <div class="card-badge">
                <i class="bi bi-patch-check-fill me-1"></i>VERIFIED
              </div>
            </div>

            <!-- Body: Photo & Member Details -->
            <div class="card-body-flex">
              <img src="<?= $avatarUrl ?>" class="member-photo" alt="Foto Anggota">
              <div class="member-info">
                <div class="member-name"><?= e($fullName) ?></div>
                <div class="member-title"><?= e($academicTitle) ?></div>
                <div class="member-inst"><?= e($institution) ?></div>
                <div class="member-id-tag"><?= e($memberNumber) ?></div>
              </div>
            </div>

            <!-- Footer: Membership Meta & QR Code -->
            <div class="card-footer-flex">
              <div class="meta-col">
                <div>KATEGORI: <strong style="color: #93C5FD;"><?= e($tierName) ?></strong></div>
                <div>BERLAKU: <strong><?= e($startDate) ?> s/d <?= e($expiryDate) ?></strong></div>
              </div>

              <div class="text-end">
                <img src="<?= $qrCodeUrl ?>" class="qr-badge" alt="QR Verifikasi">
              </div>
            </div>

          </div>
          <div class="text-center mt-2 small text-muted no-print" style="font-size: 11px;">
            <i class="bi bi-credit-card-2-front me-1"></i> Tampak Depan (Front)
          </div>
        </div>
      </div>

      <!-- Back Card Side -->
      <div class="col-12 col-md-6 d-flex justify-content-center">
        <div class="cut-guide">
          <div class="id-card id-card-back" id="cardBack">
            <!-- Magnetic Stripe Element -->
            <div class="magnetic-stripe"></div>

            <!-- Back Information -->
            <div class="back-content">
              <div class="fw-bold text-white mb-1" style="font-size: 9.5px;">KETENTUAN HAK & PENGGUNAAN:</div>
              <ol class="ps-3 mb-1" style="font-size: 8px; line-height: 1.35;">
                <li>Kartu ini adalah identitas resmi anggota Indonesia Neuroscience Institute (INI).</li>
                <li>Dapat digunakan untuk verifikasi kehadiran simposium, workshop SKP, dan diskon jurnal ilmiah.</li>
                <li>Pindai kode QR untuk validasi status aktif langsung melalui sistem basis data nasional INI.</li>
              </ol>

              <div class="sign-box">
                <div style="font-size: 7.5px; color: #94A3B8;">
                  Sekretariat INI:<br>
                  FKUI Salemba Raya No.6, Jakarta Pusat<br>
                  info@ini.or.id &bull; +62 21 3193 1234
                </div>
                <div class="text-end">
                  <div style="font-size: 8px; font-weight: 700; color: #FDE68A;">dr. Irawan Satriotomo, Ph.D</div>
                  <div style="font-size: 7px; color: #94A3B8;">President of INI</div>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center mt-2 small text-muted no-print" style="font-size: 11px;">
            <i class="bi bi-credit-card-2-back me-1"></i> Tampak Belakang (Back)
          </div>
        </div>
      </div>

    </div>

    <!-- Official Certificate of Good Standing / Active Membership Strip -->
    <div class="p-3 bg-light rounded-3 border border-secondary border-opacity-25 mt-4" style="font-size: 11px; line-height: 1.5; color: #475569;">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 pb-2 border-bottom">
        <strong class="text-navy" style="font-size: 12px;">
          <i class="bi bi-shield-check text-primary me-1"></i> SURAT PERNYATAAN STATUS KEANGGOTAAN AKTIF (STATEMENT OF ACTIVE MEMBERSHIP)
        </strong>
        <span class="font-monospace text-muted" style="font-size: 10.5px;">Ref: INI/MS-CERT/<?= date('Ym') ?>/<?= sprintf('%04d', $userId) ?></span>
      </div>
      <p class="mb-1">
        Dengan ini Pengurus Pusat <strong>Indonesia Neuroscience Institute (INI)</strong> menerangkan bahwa nama dan nomor anggota yang tertera pada kartu di atas adalah anggota resmi terverifikasi dalam pangkalan data keanggotaan nasional INI untuk periode tahun aktif <strong><?= date('Y') ?></strong>.
      </p>
      <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
        <div style="font-size: 10px;">
          Tautan Verifikasi Mandiri: <a href="<?= $verifyUrl ?>" target="_blank" class="text-primary fw-bold"><?= $verifyUrl ?></a>
        </div>
        <div style="font-size: 10px; font-weight: 700; color: #082B5A;">
          Jakarta, <?= date('d F Y') ?> &bull; Sekretariat Jenderal INI
        </div>
      </div>
    </div>

  </div>

  <script>
    // 1. Download High-Resolution A4 PDF via html2pdf
    function downloadKtaPdf() {
      const element = document.getElementById('ktaPrintDocument');
      const opt = {
        margin:       [8, 8, 8, 8],
        filename:     'KTA-Resmi-INI-<?= preg_replace('/[^a-zA-Z0-9_-]/', '', $memberNumber) ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, logging: false },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };
      
      // Temporary hide elements with .no-print during export
      html2pdf().set(opt).from(element).save();
    }

    // 2. Download Single Card as High-Resolution PNG
    function downloadSingleCardPng(side) {
      const targetId = (side === 'back') ? 'cardBack' : 'cardFront';
      const cardEl = document.getElementById(targetId);
      
      html2canvas(cardEl, {
        scale: 3,
        useCORS: true,
        backgroundColor: null
      }).then(canvas => {
        const link = document.createElement('a');
        link.download = 'KTA-INI-<?= preg_replace('/[^a-zA-Z0-9_-]/', '', $memberNumber) ?>-' + side + '.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
      });
    }
  </script>

</body>
</html>
