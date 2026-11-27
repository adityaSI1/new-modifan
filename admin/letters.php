<?php
$pageTitle = "Manajemen Surat Resmi & Legalitas Digital (E-Letters)";
require_once __DIR__ . '/admin_header.php';

use App\Models\OfficialLetter;
use App\Models\User;
use App\Models\Membership;

// Handle Letter Admin Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create_letter') {
        $userId = (int)($_POST['user_id'] ?? 0);
        $user = User::find($userId);
        $member = Membership::findByUserId($userId);

        $letterType = trim($_POST['letter_type'] ?? 'good_standing');
        $letterNumber = trim($_POST['letter_number'] ?? '');
        if (empty($letterNumber)) {
            $letterNumber = OfficialLetter::generateNextNumber($letterType);
        }

        $recipientName = trim($_POST['recipient_name'] ?? ($member['full_name'] ?? ($user['name'] ?? 'Anggota INI')));
        $recipientInstitution = trim($_POST['recipient_institution'] ?? 'Institusi Terkait');
        $purpose = trim($_POST['purpose'] ?? 'Keperluan Registrasi & Dokumen Resmi');
        $titleId = trim($_POST['title_id'] ?? 'Surat Keterangan Anggota Aktif');
        $titleEn = trim($_POST['title_en'] ?? 'Certificate of Good Standing');
        $bodyContent = trim($_POST['body_content'] ?? '');
        $issueDate = trim($_POST['issue_date'] ?? date('Y-m-d'));
        $validUntil = !empty($_POST['valid_until']) ? trim($_POST['valid_until']) : date('Y-m-d', strtotime('+1 year'));
        $signatoryName = trim($_POST['signatory_name'] ?? 'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D');
        $signatoryTitle = trim($_POST['signatory_title'] ?? 'President & Chairman of Indonesia Neuroscience Institute');

        OfficialLetter::create([
            'letter_number' => $letterNumber,
            'user_id' => $userId,
            'member_id' => $member['id'] ?? null,
            'letter_type' => $letterType,
            'title_id' => $titleId,
            'title_en' => $titleEn,
            'recipient_name' => $recipientName,
            'recipient_institution' => $recipientInstitution,
            'purpose' => $purpose,
            'body_content' => $bodyContent,
            'issue_date' => $issueDate,
            'valid_until' => $validUntil,
            'verify_code' => OfficialLetter::generateVerifyCode(),
            'signatory_name' => $signatoryName,
            'signatory_title' => $signatoryTitle,
            'status' => 'Active'
        ]);

        $_SESSION['flash_success'] = "Surat resmi ($letterNumber) berhasil diterbitkan.";
        echo "<script>window.location.href='" . BASE_URL . "admin/letters.php';</script>";
        exit;
    } elseif ($action === 'update_status') {
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = trim($_POST['status'] ?? 'Active');
        OfficialLetter::update($id, ['status' => $newStatus]);
        $_SESSION['flash_success'] = "Status dokumen berhasil diubah menjadi: $newStatus";
        echo "<script>window.location.href='" . BASE_URL . "admin/letters.php';</script>";
        exit;
    } elseif ($action === 'delete_letter') {
        $id = (int)($_POST['id'] ?? 0);
        OfficialLetter::delete($id);
        $_SESSION['flash_success'] = "Dokumen resmi berhasil dihapus dari sistem.";
        echo "<script>window.location.href='" . BASE_URL . "admin/letters.php';</script>";
        exit;
    }
}

$letters = OfficialLetter::allWithDetails();
$users = User::all('name ASC');

// Statistics
$totalLetters = count($letters);
$activeLetters = 0;
$revokedLetters = 0;
foreach ($letters as $l) {
    if (($l['status'] ?? 'Active') === 'Active') {
        $activeLetters++;
    } else {
        $revokedLetters++;
    }
}
?>

<div class="container-fluid p-0">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h1 class="h3 mb-1 text-gray-800 fw-bold">
        <i class="bi bi-file-earmark-text-fill text-primary me-2"></i>Tata Kelola Surat Resmi & Dokumen Legalitas (E-Letters)
      </h1>
      <p class="text-muted small mb-0">Kelola penerbitan surat keterangan anggota, rekomendasi etik & riset, SK pengurus, dan validasi QR Code publik.</p>
    </div>
    <div>
      <button class="btn btn-primary d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#createLetterModal">
        <i class="bi bi-plus-circle-fill"></i>
        <span class="fw-bold">Terbitkan Surat / SK Baru</span>
      </button>
    </div>
  </div>

  <?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
      <i class="bi bi-check-circle-fill fs-5"></i>
      <span><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
  <?php endif; ?>

  <!-- Summary Statistics Cards -->
  <div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
      <div class="card border-0 shadow-sm border-start border-primary border-4 p-3 bg-white">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Surat Terbit</div>
            <div class="h4 mb-0 fw-bold text-gray-800"><?= $totalLetters ?></div>
          </div>
          <div class="p-3 bg-primary-subtle text-primary rounded-circle">
            <i class="bi bi-file-earmark-ruled-fill fs-4"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-4 col-md-6">
      <div class="card border-0 shadow-sm border-start border-success border-4 p-3 bg-white">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-xs fw-bold text-success text-uppercase mb-1">Status Aktif & Sah</div>
            <div class="h4 mb-0 fw-bold text-gray-800"><?= $activeLetters ?></div>
          </div>
          <div class="p-3 bg-success-subtle text-success rounded-circle">
            <i class="bi bi-check-circle-fill fs-4"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-4 col-md-6">
      <div class="card border-0 shadow-sm border-start border-danger border-4 p-3 bg-white">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Dicabut / Kadaluarsa</div>
            <div class="h4 mb-0 fw-bold text-gray-800"><?= $revokedLetters ?></div>
          </div>
          <div class="p-3 bg-danger-subtle text-danger rounded-circle">
            <i class="bi bi-shield-x fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Letters Management Table -->
  <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
      <h6 class="m-0 fw-bold text-primary">Daftar Dokumen & Surat Resmi Organisasi</h6>
      <span class="badge bg-light text-dark border">Universal Verification Ready</span>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
        <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
          <tr>
            <th class="ps-4">No. Surat & Jenis</th>
            <th>Penerima / Pemohon</th>
            <th>Tujuan & Perihal</th>
            <th>Tanggal Terbit & Berlaku</th>
            <th>Status</th>
            <th class="text-end pe-4">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($letters)): ?>
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">Belum ada surat resmi yang diterbitkan.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($letters as $ltr): 
                $code = $ltr['verify_code'] ?? $ltr['letter_number'];
                $viewUrl = BASE_URL . "member/letter-view.php?code=" . urlencode($code);
                $verifyUrl = BASE_URL . "verify?code=" . urlencode($code);
            ?>
              <tr>
                <td class="ps-4">
                  <div class="fw-bold text-primary font-monospace"><?= htmlspecialchars($ltr['letter_number']) ?></div>
                  <div class="text-muted small"><?= htmlspecialchars($ltr['title_id']) ?></div>
                </td>
                <td>
                  <div class="fw-bold"><?= htmlspecialchars($ltr['recipient_name'] ?: ($ltr['user_name'] ?? 'Anggota')) ?></div>
                  <div class="text-muted small"><?= htmlspecialchars($ltr['institution'] ?? $ltr['user_email']) ?></div>
                </td>
                <td>
                  <div class="fw-bold text-truncate" style="max-width: 220px;" title="<?= htmlspecialchars($ltr['recipient_institution'] ?? '') ?>">
                    <?= htmlspecialchars($ltr['recipient_institution'] ?? '-') ?>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 220px;" title="<?= htmlspecialchars($ltr['purpose'] ?? '') ?>">
                    <?= htmlspecialchars($ltr['purpose'] ?? '-') ?>
                  </div>
                </td>
                <td>
                  <div class="fw-bold"><?= date('d M Y', strtotime($ltr['issue_date'])) ?></div>
                  <div class="text-muted small"><?= !empty($ltr['valid_until']) ? 's.d. ' . date('d M Y', strtotime($ltr['valid_until'])) : 'Permanen' ?></div>
                </td>
                <td>
                  <?php if (($ltr['status'] ?? 'Active') === 'Active'): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aktif & Sah</span>
                  <?php else: ?>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Dicabut (Revoked)</span>
                  <?php endif; ?>
                </td>
                <td class="text-end pe-4">
                  <div class="btn-group btn-group-sm">
                    <a href="<?= $viewUrl ?>" target="_blank" class="btn btn-outline-primary" title="Buka & Cetak PDF">
                      <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                    <a href="<?= $verifyUrl ?>" target="_blank" class="btn btn-outline-secondary" title="Halaman Verifikasi">
                      <i class="bi bi-shield-check"></i>
                    </a>
                    <button type="button" class="btn btn-outline-warning" title="Ubah Status" data-bs-toggle="modal" data-bs-target="#statusModal<?= $ltr['id'] ?>">
                      <i class="bi bi-toggles"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $ltr['id'] ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Modal Ubah Status -->
              <div class="modal fade" id="statusModal<?= $ltr['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                  <div class="modal-content">
                    <form action="<?= BASE_URL ?>admin/letters.php" method="POST">
                      <input type="hidden" name="action" value="update_status">
                      <input type="hidden" name="id" value="<?= $ltr['id'] ?>">
                      <div class="modal-header py-2">
                        <h6 class="modal-title fw-bold">Ubah Status Surat</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body py-3">
                        <label class="form-label small fw-bold">Pilih Status Baru:</label>
                        <select name="status" class="form-select form-select-sm">
                          <option value="Active" <?= ($ltr['status'] === 'Active') ? 'selected' : '' ?>>Aktif & Sah (Active)</option>
                          <option value="Revoked" <?= ($ltr['status'] === 'Revoked') ? 'selected' : '' ?>>Dicabut (Revoked)</option>
                        </select>
                      </div>
                      <div class="modal-footer py-2">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              <!-- Modal Hapus -->
              <div class="modal fade" id="deleteModal<?= $ltr['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                  <div class="modal-content">
                    <form action="<?= BASE_URL ?>admin/letters.php" method="POST">
                      <input type="hidden" name="action" value="delete_letter">
                      <input type="hidden" name="id" value="<?= $ltr['id'] ?>">
                      <div class="modal-header py-2 bg-danger text-white">
                        <h6 class="modal-title fw-bold">Hapus Surat Resmi</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body py-3 text-center">
                        <p class="small mb-0">Hapus dokumen <strong><?= htmlspecialchars($ltr['letter_number']) ?></strong> secara permanen?</p>
                      </div>
                      <div class="modal-footer py-2">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ==========================================================================
     MODAL: TERBITKAN SURAT / SK BARU OLEH ADMIN
     ========================================================================== -->
<div class="modal fade" id="createLetterModal" tabindex="-1" aria-labelledby="createLetterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header bg-primary text-white py-3 px-4">
        <h5 class="modal-title fw-bold" id="createLetterModalLabel">
          <i class="bi bi-file-earmark-plus-fill me-2"></i>Terbitkan Surat Resmi / SK Digital INI
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= BASE_URL ?>admin/letters.php" method="POST">
        <input type="hidden" name="action" value="create_letter">

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Pilih Member / User Penerima <span class="text-danger">*</span></label>
              <select name="user_id" class="form-select form-select-sm" required>
                <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['email']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Jenis Surat Resmi <span class="text-danger">*</span></label>
              <select name="letter_type" class="form-select form-select-sm" required onchange="updateFormDefaults(this.value)">
                <option value="good_standing" selected>Surat Keterangan Anggota Aktif (Good Standing)</option>
                <option value="research_recommendation">Surat Rekomendasi Riset Neurosains & Etik Klinis</option>
                <option value="ethics_clearance">Surat Keterangan Kepatuhan Kode Etik Profesi</option>
                <option value="appointment">Surat Keputusan (SK) Pengurus / Kepanitiaan</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Nomor Surat (Kosongkan untuk otomatis)</label>
              <input type="text" name="letter_number" class="form-control form-control-sm font-monospace" placeholder="Otomatis: e.g. 019/SKET-ANGGOTA/INI-PUSAT/X/2026">
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Nama Lembaga / Instansi Tujuan <span class="text-danger">*</span></label>
              <input type="text" name="recipient_institution" class="form-control form-control-sm" placeholder="Contoh: Kemenkes RI / IDI Wilayah / Komite Etik RSUPN" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Judul Surat (Bahasa Indonesia) <span class="text-danger">*</span></label>
              <input type="text" name="title_id" id="fieldTitleId" class="form-control form-control-sm" value="Surat Keterangan Anggota Aktif (Good Standing)" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Judul Surat (English) <span class="text-danger">*</span></label>
              <input type="text" name="title_en" id="fieldTitleEn" class="form-control form-control-sm" value="Certificate of Good Standing and Active Membership" required>
            </div>

            <div class="col-12">
              <label class="form-label small fw-bold text-navy">Tujuan / Keperluan Surat <span class="text-danger">*</span></label>
              <input type="text" name="purpose" class="form-control form-control-sm" placeholder="Contoh: Persyaratan perpanjangan STR & SIP Dokter Spesialis Saraf." required>
            </div>

            <div class="col-12">
              <label class="form-label small fw-bold text-navy">Pernyataan Isi Surat (Body Content)</label>
              <textarea name="body_content" id="fieldBody" class="form-control form-control-sm" rows="3">Menerangkan dengan sebenarnya bahwa yang bersangkutan adalah Anggota Biasa Terdaftar dan Aktif pada perkumpulan Indonesia Neuroscience Institute (INI), berkelakuan baik, berstatus sah, serta senantiasa mematuhi Kode Etik dan Standar Profesi Neurosains Indonesia.</textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Tanggal Terbit</label>
              <input type="date" name="issue_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Berlaku Sampai (Masa Berlaku)</label>
              <input type="date" name="valid_until" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+1 year')) ?>">
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Nama Pejabat Penandatangan</label>
              <input type="text" name="signatory_name" class="form-control form-control-sm" value="Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D">
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold text-navy">Jabatan Pejabat</label>
              <input type="text" name="signatory_title" class="form-control form-control-sm" value="President & Chairman of Indonesia Neuroscience Institute">
            </div>
          </div>
        </div>

        <div class="modal-footer bg-light py-3 px-4">
          <button type="button" class="btn btn-light btn-sm fw-bold border" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">
            <i class="bi bi-check-circle-fill me-1"></i>Terbitkan Surat Resmi Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function updateFormDefaults(type) {
  const tId = document.getElementById('fieldTitleId');
  const tEn = document.getElementById('fieldTitleEn');
  const b = document.getElementById('fieldBody');

  if (type === 'research_recommendation') {
    tId.value = 'Surat Rekomendasi Riset Neurosains & Etik Klinis';
    tEn.value = 'Official Research Endorsement & Clinical Ethics Recommendation';
    b.value = 'Dewan Pakar dan Pengurus Pusat Indonesia Neuroscience Institute (INI) telah menelaah protokol penelitian yang diajukan dan menyatakan memberikan rekomendasi serta dukungan penuh terhadap pelaksanaan riset ilmiah tersebut sesuai kaidah Declaration of Helsinki.';
  } else if (type === 'ethics_clearance') {
    tId.value = 'Surat Keterangan Kepatuhan Kode Etik Profesi';
    tEn.value = 'Certificate of Professional Ethical Compliance';
    b.value = 'Menerangkan dengan sebenarnya bahwa pemohon adalah Anggota Biasa Terdaftar pada Indonesia Neuroscience Institute (INI) yang senantiasa menjunjung tinggi integritas keilmuan serta tidak pernah dijatuhi sanksi pelanggaran kode etik profesi.';
  } else if (type === 'appointment') {
    tId.value = 'Surat Keputusan (SK) Pengangkatan Panitia Simposium Ilmiah';
    tEn.value = 'Official Decree of Scientific Symposium Organizing Committee';
    b.value = 'Berdasarkan Rapat Pleno Pengurus Pusat INI, menetapkan dan mengesahkan susunan kepanitiaan Simposium & Workshop Ilmiah Nasional INI.';
  } else {
    tId.value = 'Surat Keterangan Anggota Aktif (Good Standing)';
    tEn.value = 'Certificate of Good Standing and Active Membership';
    b.value = 'Menerangkan dengan sebenarnya bahwa yang bersangkutan adalah Anggota Biasa Terdaftar dan Aktif pada perkumpulan Indonesia Neuroscience Institute (INI), berkelakuan baik, berstatus sah, serta senantiasa mematuhi Kode Etik dan Standar Profesi Neurosains Indonesia.';
  }
}
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
