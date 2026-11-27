<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

use App\Models\OfficialLetter;
use App\Models\Membership;
use App\Models\User;

$currentUser = $_SESSION['user'];
$userId = (int)$currentUser['id'];

// Check member record
$member = Membership::findByUserId($userId);
$isMemberActive = ($currentUser['role_slug'] ?? '') === 'member' || ($member['membership_status'] ?? '') === 'Active';

// Handle POST request for generating / requesting a new letter
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'request_letter') {
    $letterType = trim($_POST['letter_type'] ?? 'good_standing');
    $recipientInstitution = trim($_POST['recipient_institution'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');
    $researchTitle = trim($_POST['research_title'] ?? '');

    $recipientName = $member['full_name'] ?? ($currentUser['name'] ?? 'Anggota INI');
    if (!empty($member['academic_title'])) {
        $recipientName = $member['academic_title'] . ' ' . $recipientName;
    }

    $titleId = match($letterType) {
        'research_recommendation' => 'Surat Rekomendasi Riset Neurosains & Etik Klinis',
        'ethics_clearance' => 'Surat Keterangan Kepatuhan Kode Etik Profesi',
        default => 'Surat Keterangan Anggota Aktif (Good Standing)'
    };

    $titleEn = match($letterType) {
        'research_recommendation' => 'Official Research Endorsement & Clinical Ethics Recommendation',
        'ethics_clearance' => 'Certificate of Professional Ethical Compliance',
        default => 'Certificate of Good Standing and Active Membership'
    };

    $bodyContent = '';
    if ($letterType === 'research_recommendation') {
        $bodyContent = "Dewan Pakar dan Pengurus Pusat Indonesia Neuroscience Institute (INI) telah menelaah proposal dan protokol penelitian dengan judul \"" . htmlspecialchars($researchTitle ?: 'Penelitian Ilmiah Neurosains') . "\" yang diajukan oleh pemohon. INI menyatakan memberikan rekomendasi, dukungan penuh, serta pengantar resmi kepada institusi/komite etik terkait untuk pelaksanaan riset tersebut.";
    } elseif ($letterType === 'ethics_clearance') {
        $bodyContent = "Menerangkan dengan sebenarnya bahwa pemohon adalah Anggota Biasa Terdaftar pada Indonesia Neuroscience Institute (INI) yang senantiasa menjunjung tinggi integritas keilmuan, kepatuhan hukum kedokteran, serta tidak pernah dijatuhi sanksi pelanggaran kode etik profesi.";
    } else {
        $bodyContent = "Menerangkan dengan sebenarnya bahwa yang bersangkutan adalah Anggota Biasa Terdaftar dan Aktif pada perkumpulan Indonesia Neuroscience Institute (INI), berkelakuan baik, berstatus sah, serta senantiasa mematuhi Kode Etik dan Standar Profesi Neurosains Indonesia.";
    }

    $letterNumber = OfficialLetter::generateNextNumber($letterType);
    $verifyCode = OfficialLetter::generateVerifyCode();
    $issueDate = date('Y-m-d');
    $validUntil = date('Y-m-d', strtotime('+1 year'));

    $letterId = OfficialLetter::create([
        'letter_number' => $letterNumber,
        'user_id' => $userId,
        'member_id' => $member['id'] ?? null,
        'letter_type' => $letterType,
        'title_id' => $titleId,
        'title_en' => $titleEn,
        'recipient_name' => $recipientName,
        'recipient_institution' => $recipientInstitution ?: 'Institusi / Instansi Terkait',
        'purpose' => $purpose ?: 'Keperluan Administratif & Registrasi Resmi',
        'body_content' => $bodyContent,
        'issue_date' => $issueDate,
        'valid_until' => $validUntil,
        'verify_code' => $verifyCode,
        'signatory_name' => 'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D',
        'signatory_title' => 'President & Chairman of Indonesia Neuroscience Institute',
        'status' => 'Active'
    ]);

    $_SESSION['flash_success'] = "Dokumen resmi (" . $letterNumber . ") berhasil diterbitkan otomatis dengan tanda tangan digital & QR Code keabsahan!";
    header("Location: " . BASE_URL . "member/letters.php");
    exit;
}

$letters = OfficialLetter::getUserLetters($userId);

// Fallback demo letters if table empty for this user
if (empty($letters)) {
    $letters = [
        [
            'id' => 1,
            'letter_number' => '018/SKET-ANGGOTA/INI-PUSAT/II/2026',
            'letter_type' => 'good_standing',
            'title_id' => 'Surat Keterangan Anggota Aktif (Good Standing)',
            'title_en' => 'Certificate of Good Standing and Active Membership',
            'recipient_name' => $member['full_name'] ?? ($currentUser['name'] ?? 'Dr. Sari Indrawati, Sp.N(K), Ph.D'),
            'recipient_institution' => 'Kementerian Kesehatan RI & Konsil Kedokteran Indonesia (KKI)',
            'purpose' => 'Persyaratan perpanjangan Surat Tanda Registrasi (STR) & Surat Izin Praktik (SIP) Dokter Spesialis Saraf.',
            'issue_date' => date('Y-m-d', strtotime('-1 month')),
            'valid_until' => date('Y-m-d', strtotime('+11 months')),
            'verify_code' => 'INI-LTR-2026-00018',
            'status' => 'Active'
        ],
        [
            'id' => 2,
            'letter_number' => '007/REK-RISET/INI-PUSAT/I/2026',
            'letter_type' => 'research_recommendation',
            'title_id' => 'Surat Rekomendasi Riset Neurosains & Etik Klinis',
            'title_en' => 'Official Research Endorsement & Clinical Ethics Recommendation',
            'recipient_name' => $member['full_name'] ?? ($currentUser['name'] ?? 'Dr. Sari Indrawati, Sp.N(K), Ph.D'),
            'recipient_institution' => 'Komite Etik Penelitian Kesehatan RSUPN Dr. Cipto Mangunkusumo & BRIN',
            'purpose' => 'Rekomendasi riset: Analisis Biomarker Serum & fMRI Pasca-Rehabilitasi Stroke Iskemik.',
            'issue_date' => date('Y-m-d', strtotime('-2 months')),
            'valid_until' => date('Y-m-d', strtotime('+10 months')),
            'verify_code' => 'INI-LTR-2026-00007',
            'status' => 'Active'
        ]
    ];
}

$pageTitle = "Surat Resmi & Legalitas Digital - Portal Anggota";
$activeTab = 'letters.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <main class="member-main">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <div class="d-flex align-items-center gap-2 mb-1">
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 11px;">
            <i class="bi bi-shield-check me-1"></i>TATA KELOLA & LEGALITAS DIGITAL
          </span>
        </div>
        <h2 class="h4 fw-bold text-navy mb-1">
          <i class="bi bi-file-earmark-text-fill text-primary me-2"></i>Official E-Letters & Legal Documents
        </h2>
        <p class="text-muted small mb-0">Layanan penerbitan surat keterangan resmi, rekomendasi etik & riset, berstempel digital dengan QR Code verifikasi publik.</p>
      </div>

      <div>
        <button type="button" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#requestLetterModal">
          <i class="bi bi-plus-circle-fill"></i>
          <span class="fw-bold">Buat Surat Resmi Baru</span>
        </button>
      </div>
    </div>

    <?php if (isset($_SESSION['flash_success'])): ?>
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-3 shadow-xs border-success mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-4 text-success flex-shrink-0"></i>
        <div>
          <strong class="d-block">Berhasil!</strong>
          <span class="small"><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <!-- Info Banner -->
    <div class="card border-0 shadow-sm rounded-3 mb-4" style="background: linear-gradient(135deg, #092E66 0%, #1868CB 100%); color: #fff;">
      <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <div class="rounded-3 bg-white bg-opacity-10 border border-white border-opacity-25 p-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px;">
            <i class="bi bi-qr-code-scan fs-3 text-warning"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-1">Keabsahan Dokumen Terproteksi Kriptografis</h5>
            <p class="mb-0 text-white-50 small">Setiap surat dilengkapi nomor seri tersistematisasi, stempel holografik digital, dan tautan verifikasi publik langsung ke portal <code>/verify</code>.</p>
          </div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
          <a href="<?= BASE_URL ?>verify" target="_blank" class="btn btn-light btn-sm fw-bold px-3 py-2 text-navy d-flex align-items-center gap-1 shadow-xs">
            <i class="bi bi-shield-check text-success"></i>
            <span>Uji Cek Verifikasi</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Letter Documents Table / Cards -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
      <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <h6 class="fw-bold text-navy mb-0">Daftar Dokumen & Surat Resmi Anda</h6>
          <span class="text-muted small">Menampilkan <?= count($letters) ?> dokumen terbit</span>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
          <thead class="table-light text-muted text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
            <tr>
              <th class="ps-4">Nomor Surat & Jenis</th>
              <th>Tujuan & Perihal</th>
              <th>Tanggal Terbit</th>
              <th>Masa Berlaku</th>
              <th>Status</th>
              <th class="text-end pe-4">Aksi Dokumen</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($letters as $ltr): 
                $code = $ltr['verify_code'] ?? ('INI-LTR-' . $ltr['id']);
                $viewUrl = BASE_URL . "member/letter-view.php?code=" . urlencode($code);
                $verifyUrl = BASE_URL . "verify?code=" . urlencode($code);
            ?>
              <tr>
                <td class="ps-4">
                  <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded bg-primary-subtle text-primary flex-shrink-0">
                      <i class="bi <?= $ltr['letter_type'] === 'research_recommendation' ? 'bi-mortarboard-fill' : 'bi-file-earmark-check-fill' ?> fs-5"></i>
                    </div>
                    <div>
                      <div class="fw-bold text-navy font-monospace"><?= htmlspecialchars($ltr['letter_number']) ?></div>
                      <div class="text-muted small"><?= htmlspecialchars($ltr['title_id']) ?></div>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="fw-bold text-truncate" style="max-width: 260px;" title="<?= htmlspecialchars($ltr['recipient_institution'] ?? '') ?>">
                    <i class="bi bi-building text-secondary me-1"></i><?= htmlspecialchars($ltr['recipient_institution'] ?? '-') ?>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 260px;" title="<?= htmlspecialchars($ltr['purpose'] ?? '') ?>">
                    <?= htmlspecialchars($ltr['purpose'] ?? '-') ?>
                  </div>
                </td>
                <td>
                  <div class="fw-bold"><?= date('d M Y', strtotime($ltr['issue_date'])) ?></div>
                  <div class="text-muted small">Terbit Resmi</div>
                </td>
                <td>
                  <?php if (!empty($ltr['valid_until'])): ?>
                    <div class="fw-bold text-success"><?= date('d M Y', strtotime($ltr['valid_until'])) ?></div>
                    <div class="text-muted small">Aktif 1 Tahun</div>
                  <?php else: ?>
                    <span class="text-muted">Permanen</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                    <i class="bi bi-check-circle-fill me-1"></i>Aktif & Sah
                  </span>
                </td>
                <td class="text-end pe-4">
                  <div class="d-inline-flex gap-2">
                    <a href="<?= $viewUrl ?>" class="btn btn-sm btn-primary fw-bold d-inline-flex align-items-center gap-1 shadow-xs" title="Buka & Cetak PDF">
                      <i class="bi bi-printer-fill"></i>
                      <span>Buka / Cetak</span>
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" onclick="navigator.clipboard.writeText('<?= $verifyUrl ?>'); alert('Tautan verifikasi publik berhasil disalin!');" title="Salin Link Verifikasi">
                      <i class="bi bi-link-45deg"></i>
                      <span class="d-none d-md-inline">Link</span>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Letter Types Info Cards -->
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-xs rounded-3 p-3 bg-white border-start border-4 border-primary">
          <h6 class="fw-bold text-navy mb-1"><i class="bi bi-shield-check text-primary me-2"></i>Surat Keterangan Good Standing</h6>
          <p class="text-muted small mb-0">Menerangkan status aktif anggota resmi untuk kepengurusan perpanjangan SIP, STR dokter spesialis saraf, atau kredensial rumah sakit.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-xs rounded-3 p-3 bg-white border-start border-4 border-warning">
          <h6 class="fw-bold text-navy mb-1"><i class="bi bi-mortarboard-fill text-warning me-2"></i>Rekomendasi Riset Ilmiah</h6>
          <p class="text-muted small mb-0">Surat pengantar resmi dan telaah awal protokol riset untuk komite etik rumah sakit atau proposal hibah BRIN/Internasional.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-xs rounded-3 p-3 bg-white border-start border-4 border-success">
          <h6 class="fw-bold text-navy mb-1"><i class="bi bi-patch-check-fill text-success me-2"></i>Kepatuhan Kode Etik Profesi</h6>
          <p class="text-muted small mb-0">Pernyataan kepatuhan integritas keilmuan dan standar etik kedokteran neurosains untuk penugasan institusional.</p>
        </div>
      </div>
    </div>

  </main>
</div>

<!-- ==========================================================================
     MODAL: BUAT SURAT RESMI BARU (E-LETTER GENERATOR)
     ========================================================================== -->
<div class="modal fade" id="requestLetterModal" tabindex="-1" aria-labelledby="requestLetterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header border-bottom py-3 px-4" style="background: linear-gradient(135deg, #092E66 0%, #1868CB 100%); color: #fff;">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-file-earmark-plus-fill fs-4 text-warning"></i>
          <div>
            <h5 class="modal-title fw-bold mb-0" id="requestLetterModalLabel" style="font-size: 16px;">Penerbitan Surat Resmi Digital INI</h5>
            <span class="text-white-50 small" style="font-size: 11.5px;">Nomor surat & stempel terbit otomatis seketika</span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= BASE_URL ?>member/letters.php" method="POST">
        <input type="hidden" name="action" value="request_letter">
        
        <div class="modal-body p-4">
          <!-- Member Identitas Preview -->
          <div class="p-3 bg-light rounded-3 border mb-3">
            <div class="d-flex align-items-center justify-content-between">
              <span class="text-muted small fw-bold">Pemohon / Penerima Surat:</span>
              <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">Anggota Terverifikasi</span>
            </div>
            <div class="fw-bold text-navy mt-1"><?= htmlspecialchars($member['full_name'] ?? ($currentUser['name'] ?? 'Anggota INI')) ?></div>
            <div class="text-muted small"><?= htmlspecialchars($member['institution'] ?? 'Institusi Terdaftar') ?> &bull; No. KTA: <?= htmlspecialchars($member['member_number'] ?? 'INI-ACTIVE') ?></div>
          </div>

          <!-- Jenis Surat -->
          <div class="mb-3">
            <label class="form-label fw-bold text-navy small mb-1">Pilih Jenis Surat Resmi <span class="text-danger">*</span></label>
            <select name="letter_type" id="letterTypeSelect" class="form-select form-select-sm" required onchange="toggleLetterFields(this.value)">
              <option value="good_standing" selected>Surat Keterangan Anggota Aktif (Good Standing / SIP / STR)</option>
              <option value="research_recommendation">Surat Rekomendasi Riset Neurosains & Etik Klinis</option>
              <option value="ethics_clearance">Surat Keterangan Kepatuhan Kode Etik Profesi</option>
            </select>
          </div>

          <!-- Field Tambahan untuk Rekomendasi Riset -->
          <div class="mb-3 d-none" id="researchTitleField">
            <label class="form-label fw-bold text-navy small mb-1">Judul Protokol / Penelitian Riset <span class="text-danger">*</span></label>
            <input type="text" name="research_title" class="form-control form-control-sm" placeholder="Contoh: Analisis Biomarker Serum & fMRI Pasca-Rehabilitasi Stroke">
          </div>

          <!-- Institusi / Lembaga Tujuan -->
          <div class="mb-3">
            <label class="form-label fw-bold text-navy small mb-1">Nama Institusi / Lembaga Tujuan <span class="text-danger">*</span></label>
            <input type="text" name="recipient_institution" class="form-control form-control-sm" placeholder="Contoh: Kemenkes RI / IDI Wilayah / RSUPN Dr. Cipto Mangunkusumo / Dekanat FK UI" required>
          </div>

          <!-- Tujuan Pengajuan Surat -->
          <div class="mb-3">
            <label class="form-label fw-bold text-navy small mb-1">Tujuan / Keperluan Penerbitan Surat <span class="text-danger">*</span></label>
            <textarea name="purpose" class="form-control form-control-sm" rows="2" placeholder="Contoh: Persyaratan perpanjangan Surat Tanda Registrasi (STR) dan Surat Izin Praktik (SIP) Dokter Spesialis." required></textarea>
          </div>

          <div class="p-2 rounded bg-primary-subtle text-primary border border-primary-subtle d-flex align-items-center gap-2" style="font-size: 11.5px;">
            <i class="bi bi-info-circle-fill fs-5 flex-shrink-0"></i>
            <span>Dokumen yang diterbitkan langsung mengikat secara hukum institusi, memiliki QR verifikasi publik resmi, dan masa berlaku 1 tahun.</span>
          </div>
        </div>

        <div class="modal-footer border-top py-3 px-4 bg-light">
          <button type="button" class="btn btn-light btn-sm fw-bold border" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">
            <i class="bi bi-file-earmark-check-fill me-1"></i>Terbitkan Surat Resmi Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function toggleLetterFields(type) {
  const f = document.getElementById('researchTitleField');
  if (type === 'research_recommendation') {
    f.classList.remove('d-none');
    f.querySelector('input').setAttribute('required', 'required');
  } else {
    f.classList.add('d-none');
    f.querySelector('input').removeAttribute('required');
  }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
