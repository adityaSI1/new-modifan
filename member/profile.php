<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

use App\Models\User;
use App\Models\Membership;

$member = $_SESSION['user'];
$userId = (int)$member['id'];
if (empty($member['avatar'])) {
    $dbUser = User::find($userId);
    if ($dbUser && !empty($dbUser['avatar'])) {
        $_SESSION['user']['avatar'] = $dbUser['avatar'];
        $member['avatar'] = $dbUser['avatar'];
    }
}
$profileDetails = Membership::getMemberDetails($userId);

$saved = false;
$error = null;
$actionSuccess = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = "Token keamanan CSRF tidak valid. Silakan coba lagi.";
    } else {
        $action = $_POST['action'] ?? 'update_profile';

        // 1. UPDATE PROFILE DATA
        if ($action === 'update_profile') {
            $newName = trim($_POST['name'] ?? '');
            $newInstitution = trim($_POST['institution'] ?? '');
            $newDept = trim($_POST['department'] ?? '');
            $newExpertise = trim($_POST['field_of_expertise'] ?? '');
            $newOrcid = trim($_POST['orcid'] ?? '');
            $newPhone = trim($_POST['phone'] ?? '');
            $newAcademicTitle = trim($_POST['academic_title'] ?? '');

            if ($newName) {
                $member['name'] = $newName;
                $_SESSION['user']['name'] = $newName;
                $_SESSION['user']['institution'] = $newInstitution ?: ($member['institution'] ?? '');
                $_SESSION['user']['academic_title'] = $newAcademicTitle ?: ($member['academic_title'] ?? '');

                User::update($userId, [
                    'name' => $newName
                ]);

                $db = \App\Core\Database::getConnection();
                if ($db) {
                    $stmt = $db->prepare("SELECT id FROM members WHERE user_id = ?");
                    $stmt->execute([$userId]);
                    $mRec = $stmt->fetch();

                    if ($mRec) {
                        $stmtUp = $db->prepare("UPDATE members SET full_name = ?, academic_title = ?, institution = ?, department = ?, field_of_expertise = ?, orcid = ?, phone = ? WHERE user_id = ?");
                        $stmtUp->execute([$newName, $newAcademicTitle, $newInstitution, $newDept, $newExpertise, $newOrcid, $newPhone, $userId]);
                    } else {
                        $memberNo = $_SESSION['user']['member_id'] ?? ('INI-' . date('Y') . '-' . sprintf('%04d', $userId));
                        $stmtIns = $db->prepare("INSERT INTO members (user_id, member_number, full_name, academic_title, institution, department, field_of_expertise, orcid, phone, qr_code_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmtIns->execute([$userId, $memberNo, $newName, $newAcademicTitle, $newInstitution, $newDept, $newExpertise, $newOrcid, $newPhone, $memberNo]);
                    }
                }

                $profileDetails = Membership::getMemberDetails($userId);
                $saved = true;
                $actionSuccess = "Profil pribadi dan afiliasi akademis berhasil diperbarui.";
            } else {
                $error = "Nama lengkap wajib diisi.";
            }
        }

        // 2. UPLOAD PROFILE AVATAR
        elseif ($action === 'upload_avatar') {
            if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['avatar_file'];
                $maxSize = 3 * 1024 * 1024; // 3MB
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];

                if (!in_array($ext, $allowed)) {
                    $error = "Format berkas tidak didukung. Harap pilih gambar JPG, PNG, atau WEBP.";
                } elseif ($file['size'] > $maxSize) {
                    $error = "Ukuran foto melebihi batas maksimal (3MB).";
                } else {
                    $uploadDir = __DIR__ . '/../uploads/avatars/';
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0755, true);
                    }

                    $fileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                    $dest = $uploadDir . $fileName;

                    if (move_uploaded_file($file['tmp_name'], $dest)) {
                        User::update($userId, ['avatar' => $fileName]);
                        $_SESSION['user']['avatar'] = $fileName;
                        $member['avatar'] = $fileName;
                        $saved = true;
                        $actionSuccess = "Foto profil kartu tanda anggota berhasil diperbarui!";
                    } else {
                        $error = "Gagal memindahkan berkas ke folder penyimpanan.";
                    }
                }
            } else {
                $error = "Silakan pilih berkas foto untuk diunggah.";
            }
        }

        // 3. CHANGE PASSWORD
        elseif ($action === 'change_password') {
            $currentPass = $_POST['current_password'] ?? '';
            $newPass = $_POST['new_password'] ?? '';
            $confirmPass = $_POST['confirm_password'] ?? '';

            if (empty($currentPass) || empty($newPass) || empty($confirmPass)) {
                $error = "Seluruh kolom kata sandi wajib diisi.";
            } elseif (strlen($newPass) < 6) {
                $error = "Kata sandi baru minimal 6 karakter.";
            } elseif ($newPass !== $confirmPass) {
                $error = "Konfirmasi kata sandi baru tidak cocok.";
            } else {
                // Verify old password
                $userRec = User::find($userId);
                if (!$userRec || !password_verify($currentPass, $userRec['password'])) {
                    $error = "Kata sandi saat ini (lama) tidak sesuai.";
                } else {
                    $newHash = password_hash($newPass, PASSWORD_DEFAULT);
                    User::update($userId, ['password' => $newHash]);
                    $saved = true;
                    $actionSuccess = "Kata sandi akun Anda berhasil diperbarui dengan aman.";
                }
            }
        }
    }
}

// Field fallbacks
$nameVal = $member['name'] ?? ($profileDetails['full_name'] ?? '');
$emailVal = $member['email'] ?? ($profileDetails['email'] ?? '');
$instVal = $profileDetails['institution'] ?? ($member['institution'] ?? 'Universitas Indonesia / RSCM');
$deptVal = $profileDetails['department'] ?? 'Department of Neurology';
$expVal = $profileDetails['field_of_expertise'] ?? 'Clinical Neuroscience, Cognitive Neuroscience';
$orcidVal = $profileDetails['orcid'] ?? '0000-0002-8419-4102';
$phoneVal = $profileDetails['phone'] ?? ($member['phone'] ?? '+62 813 5555 7788');
$titleVal = $profileDetails['academic_title'] ?? ($member['academic_title'] ?? 'Dr., Sp.N, Ph.D');

// Avatar URL
$currentAvatarUrl = (!empty($member['avatar']) && file_exists(__DIR__ . '/../uploads/avatars/' . $member['avatar']))
    ? BASE_URL . 'uploads/avatars/' . e($member['avatar'])
    : BASE_URL . 'assets/images/dr-sari.svg';

$pageTitle = "My Profile - Member Portal";
$activeTab = 'profile.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <main class="member-main">
    <div class="mb-4">
      <h2 class="h4 fw-bold text-navy mb-1">
        <i class="bi bi-person-vcard text-primary me-2"></i>My Member Profile & Settings
      </h2>
      <p class="text-muted small mb-0">Kelola informasi profil pribadi, gelar akademis, foto kartu anggota, serta keamanan kata sandi Anda.</p>
    </div>

    <?php if ($saved && $actionSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert" style="max-width: 900px;">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div><?= e($actionSuccess) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert" style="max-width: 900px;">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><?= e($error) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="row g-4" style="max-width: 900px;">
      <!-- Left Column: Avatar & Photo Card -->
      <div class="col-12 col-md-4">
        <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
          <h5 class="h6 fw-bold text-navy mb-3">Foto Kartu Anggota</h5>
          
          <div class="mx-auto mb-3 position-relative" style="width: 120px; height: 120px;">
            <img src="<?= $currentAvatarUrl ?>" alt="Avatar" class="w-100 h-100 rounded-4 object-fit-cover shadow border border-2 border-primary" id="avatarPreview">
          </div>

          <div class="small fw-bold text-navy mb-1"><?= e($nameVal) ?></div>
          <div class="badge bg-primary-subtle text-primary border border-primary-subtle mb-3">
            ID: <?= e($member['member_id']) ?>
          </div>

          <!-- Avatar Upload Form -->
          <form action="<?= BASE_URL ?>member/profile" method=POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="upload_avatar">
            <div class="mb-2">
              <label for="avatarInput" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-bold">
                <i class="bi bi-camera me-1"></i> Pilih Foto Baru
              </label>
              <input type="file" id="avatarInput" name="avatar_file" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="previewSelectedImage(this)">
            </div>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 fw-bold shadow-sm" id="btnUploadAvatar" style="display:none;">
              <i class="bi bi-upload me-1"></i> Simpan Foto
            </button>
            <div class="text-muted" style="font-size: 11px;">Maks. 3MB (JPG, PNG, WEBP)</div>
          </form>
        </div>
      </div>

      <!-- Right Column: Personal Information Form -->
      <div class="col-12 col-md-8">
        <div class="card border shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
          <form action="<?= BASE_URL ?>member/profile" method=POST">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_profile">

            <!-- Section 1: Personal Info -->
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
              <i class="bi bi-person-circle text-primary fs-5"></i>
              <h5 class="h6 fw-bold text-navy mb-0">Data Pribadi & Kontak</h5>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Nama Lengkap & Gelar Utama *</label>
                <input type="text" name="name" value="<?= e($nameVal) ?>" required class="form-control" placeholder="Contoh: dr. Sari Wulandari">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Gelar Akademik & Spesialisasi</label>
                <input type="text" name="academic_title" value="<?= e($titleVal) ?>" placeholder="Contoh: Sp.N, Ph.D, FINR" class="form-control">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Alamat Email Terdaftar</label>
                <input type="email" value="<?= e($emailVal) ?>" disabled class="form-control bg-light" title="Email terikat pada akun login">
                <div class="form-text text-muted" style="font-size: 11px;">Email login utama pangkalan data.</div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" value="<?= e($phoneVal) ?>" placeholder="+62 812..." class="form-control">
              </div>
            </div>

            <!-- Section 2: Professional & Research -->
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
              <i class="bi bi-mortarboard-fill text-primary fs-5"></i>
              <h5 class="h6 fw-bold text-navy mb-0">Afiliasi Institusi & Riset Neurosains</h5>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Institusi / Rumah Sakit / Universitas</label>
                <input type="text" name="institution" value="<?= e($instVal) ?>" class="form-control" placeholder="Contoh: Universitas Indonesia / RSCM">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Departemen / Divisi</label>
                <input type="text" name="department" value="<?= e($deptVal) ?>" class="form-control" placeholder="Contoh: Departemen Neurologi">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Fokus Bidang Neurosains</label>
                <input type="text" name="field_of_expertise" value="<?= e($expVal) ?>" class="form-control" placeholder="Contoh: Cognitive Neuroscience, Neurorehabilitation">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">ORCID iD (Opsional)</label>
                <input type="text" name="orcid" value="<?= e($orcidVal) ?>" class="form-control" placeholder="0000-0000-0000-0000">
                <div class="form-text text-muted" style="font-size: 11px;">Integrasi identitas periset internasional.</div>
              </div>
            </div>

            <!-- Section 3: Special Interest Groups & Directory Privacy -->
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
              <i class="bi bi-gear-wide-connected text-primary fs-5"></i>
              <h5 class="h6 fw-bold text-navy mb-0">Peminatan Pokja Ilmiah (SIG) & Privasi Direktori</h5>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Afiliasi Kelompok Kerja Utama (SIG)</label>
                <select name="sig_primary" class="form-select">
                  <option value="Stroke, Neurovascular & Intervention" selected>Stroke, Neurovascular & Intervention</option>
                  <option value="Epilepsy & Clinical Neurophysiology">Epilepsy & Clinical Neurophysiology</option>
                  <option value="Neuro-Oncology & Brain Tumors">Neuro-Oncology & Brain Tumors</option>
                  <option value="Brain-Computer Interface & AI">Brain-Computer Interface & AI</option>
                  <option value="Neurodegenerative & Movement Disorders">Neurodegenerative & Movement Disorders</option>
                  <option value="Pediatric Neurology & Neurodevelopment">Pediatric Neurology & Neurodevelopment</option>
                </select>
                <div class="form-text text-muted" style="font-size: 11px;">Menerima sirkular riset dan agenda working group resmi.</div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Preferensi Privasi & Direktori Anggota</label>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" id="checkDirectoryPrivacy" checked>
                  <label class="form-check-label small fw-semibold text-navy" for="checkDirectoryPrivacy">
                    Tampilkan profil saya di Direktori Anggota Publik INI (Colleague Finder)
                  </label>
                </div>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="checkMessageAllow" checked>
                  <label class="form-check-label small fw-semibold text-navy" for="checkMessageAllow">
                    Izinkan rekan sejawat mengirimkan pesan ilmiah ke akun saya
                  </label>
                </div>
              </div>
            </div>

            <!-- Section 4: Conflict of Interest & Ethics -->
            <div class="p-3 rounded-3 bg-light border mb-4 small">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="checkCoi" checked required>
                <label class="form-check-label text-dark" for="checkCoi">
                  <strong>Deklarasi Kepatuhan Etika & Bebas Konflik Kepentingan (COI):</strong> Saya menyatakan mematuhi Kode Etik Profesi & Ilmiah Indonesia Neuroscience Institute serta Deklarasi Helsinki WMA tanpa konflik kepentingan finansial yang bertentangan dengan integritas publik.
                </label>
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-between pt-3 border-top flex-wrap gap-2">
              <span class="text-muted small">Data tersinkron otomatis ke sistem INI.</span>
              <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-save"></i>
                <span>Simpan Perubahan Profil</span>
              </button>
            </div>
          </form>
        </div>

        <!-- Section 3: Change Password Security Card -->
        <div class="card border shadow-sm rounded-4 p-4 p-md-5 bg-white">
          <form action="<?= BASE_URL ?>member/profile" method=POST">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_password">

            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
              <i class="bi bi-shield-lock-fill text-danger fs-5"></i>
              <h5 class="h6 fw-bold text-navy mb-0">Keamanan Akun & Ubah Kata Sandi</h5>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-12">
                <label class="form-label fw-bold text-navy small mb-1">Kata Sandi Saat Ini *</label>
                <input type="password" name="current_password" required class="form-control" placeholder="Masukkan kata sandi lama">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Kata Sandi Baru *</label>
                <input type="password" name="new_password" required minlength="6" class="form-control" placeholder="Minimal 6 karakter">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-navy small mb-1">Konfirmasi Kata Sandi Baru *</label>
                <input type="password" name="confirm_password" required minlength="6" class="form-control" placeholder="Ketik ulang kata sandi baru">
              </div>
            </div>

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-outline-danger px-4 py-2 fw-bold d-flex align-items-center gap-2">
                <i class="bi bi-key-fill"></i>
                <span>Perbarui Kata Sandi</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
function previewSelectedImage(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('avatarPreview').src = e.target.result;
      document.getElementById('btnUploadAvatar').style.display = 'block';
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
