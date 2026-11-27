<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\User;
use App\Models\Membership;

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$currentUser = $_SESSION['user'];
$userId = (int)$currentUser['id'];

// Handle Grant Application Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'apply_grant') {
    if (!verify_csrf()) {
        $_SESSION['flash_error'] = "Token keamanan CSRF tidak valid.";
        header("Location: " . BASE_URL . "member/grants.php");
        exit;
    }

    $grantType = trim($_POST['grant_type'] ?? 'Young Investigator Research Grant');
    $projectTitle = trim($_POST['project_title'] ?? '');
    $budget = trim($_POST['budget_requested'] ?? 'Rp 25.000.000');
    $abstract = trim($_POST['abstract'] ?? '');
    $refCode = 'INI-GRANT-' . date('Y') . '-' . sprintf('%04d', rand(100, 9999));

    if (isset($pdo) && $pdo) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO grant_applications (user_id, reference_no, grant_type, title, budget, abstract, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Under Review')
            ");
            $stmt->execute([$userId, $refCode, $grantType, $projectTitle, $budget, $abstract]);
        } catch (\Exception $e) {
            error_log("Grant app insert error: " . $e->getMessage());
        }
    }

    if (!isset($_SESSION['my_grants'])) {
        $_SESSION['my_grants'] = [];
    }

    $_SESSION['my_grants'][] = [
        'id' => time(),
        'grant_type' => $grantType,
        'title' => $projectTitle,
        'budget' => $budget,
        'status' => 'Under Review by Scientific Board',
        'submitted_at' => date('Y-m-d H:i:s'),
        'reference_no' => $refCode
    ];

    $_SESSION['flash_success'] = "🎉 Proposal pengajuan hibah / travel award Anda berhasil dikirimkan ke Dewan Hibah & Riset Ilmiah INI!";
    header("Location: " . BASE_URL . "member/grants.php");
    exit;
}

$pageTitle = "Research Grants & Travel Fellowship Awards - INI";
$activeTab = 'grants.php';
require_once __DIR__ . '/../includes/header.php';

// Flash Messages
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

// Available Grant Schemes (From Database with Fallback)
$grantSchemes = [];
if (isset($pdo) && $pdo) {
    try {
        $grantSchemes = $pdo->query("SELECT * FROM grants WHERE status = 'Open' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (\Exception $e) {}
}

if (empty($grantSchemes)) {
    $grantSchemes = [
        [
            'id' => 1,
            'name' => 'INI Young Investigator Seed Grant 2025',
            'funding' => 'Hingga Rp 50.000.000',
            'deadline' => '30 Juni 2025',
            'badge' => 'Open for Proposals',
            'badge_color' => 'bg-success',
            'icon' => 'bi-lightbulb-fill',
            'description' => 'Pendanaan hibah riset pemula untuk dokter spesialis neurologi muda, residen, dan periset pascasarjana bidang neurosains translasi dan klinis di Indonesia.',
            'eligibility' => 'Anggota aktif INI berusia di bawah 45 tahun atau dalam 5 tahun pertama pasca-lulus spesialis.'
        ],
        [
            'id' => 2,
            'name' => 'ASM INI 2025 Travel Fellowship / Bursary Award',
            'funding' => 'Tiket Pesawat + Akomodasi + Registrasi Penuh',
            'deadline' => '15 Mei 2025',
            'badge' => 'Open for Applications',
            'badge_color' => 'bg-primary',
            'icon' => 'bi-airplane-engines-fill',
            'description' => 'Bantuan beasiswa perjalanan penuh bagi anggota dan residen dari luar wilayah Jabodetabek untuk mempresentasikan hasil karya ilmiah oral/poster pada Annual Scientific Meeting 2025.',
            'eligibility' => 'Telah mengirimkan abstrak ilmiah yang berstatus accepted pada komite ilmiah ASM INI.'
        ]
    ];
}

// Active Applications History (From Database with Session Fallback)
$myApplications = [];
if (isset($pdo) && $pdo) {
    try {
        $stmtApps = $pdo->prepare("SELECT * FROM grant_applications WHERE user_id = ? ORDER BY id DESC");
        $stmtApps->execute([$userId]);
        $myApplications = $stmtApps->fetchAll(PDO::FETCH_ASSOC);
    } catch (\Exception $e) {}
}

if (empty($myApplications)) {
    $myApplications = $_SESSION['my_grants'] ?? [
        [
            'id' => 1,
            'grant_type' => 'INI Young Investigator Seed Grant 2025',
            'title' => 'Studi Biomarker Hemodinamik Transcranial Doppler (TCD) dalam Prediksi Risiko Stroke Iskemik Berulang',
            'budget' => 'Rp 45.000.000',
            'status' => 'Under Review by Scientific Board',
            'submitted_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
            'reference_no' => 'INI-GRANT-2025-0142'
        ]
    ];
}
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <!-- Main Content Area -->
  <main class="member-main">

    <!-- Flash Notifications -->
    <?php if ($flashSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-xs rounded-3 border-success-subtle" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="small fw-semibold"><?= e($flashSuccess) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
      <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-xs rounded-3 border-danger-subtle" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
        <div class="small fw-semibold"><?= e($flashError) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill mb-1 border border-primary border-opacity-25 bg-primary-subtle text-primary" style="font-size: 11px;">
          <i class="bi bi-mortarboard-fill"></i>
          <span class="text-uppercase fw-bold" style="letter-spacing: 0.8px;">Scientific Grants & Fellowship Office</span>
        </div>
        <h1 class="h3 fw-bold text-navy mb-1">Hibah Penelitian & Beasiswa Perjalanan Konferensi</h1>
        <p class="text-muted small mb-0">Dukungan pendanaan riset ilmiah, travel bursary simposium internasional, dan mobilitas peneliti Indonesia Neuroscience Institute.</p>
      </div>

      <button type="button" class="btn btn-primary btn-sm fw-bold px-3 shadow-sm d-inline-flex align-items-center gap-1.5 rounded-pill" data-bs-toggle="modal" data-bs-target="#applyGrantModal">
        <i class="bi bi-plus-circle-fill"></i>
        <span>Ajukan Proposal Baru &rarr;</span>
      </button>
    </div>

    <!-- Active Grants Schemes Grid -->
    <div class="row row-cols-1 row-cols-lg-3 g-3 mb-4">
      <?php foreach ($grantSchemes as $scheme): ?>
        <div class="col">
          <div class="card h-100 border shadow-xs rounded-4 p-4 bg-white d-flex flex-column justify-content-between hover-card">
            <div>
              <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div class="p-2.5 rounded-3 bg-primary-subtle text-primary fs-4">
                  <i class="bi <?= $scheme['icon'] ?>"></i>
                </div>
                <span class="badge <?= $scheme['badge_color'] ?> rounded-pill" style="font-size: 10px;">
                  <?= e($scheme['badge']) ?>
                </span>
              </div>

              <h5 class="h6 fw-bold text-navy mb-1 lh-base" style="font-size: 15px;">
                <?= e($scheme['name']) ?>
              </h5>

              <div class="mb-2.5">
                <span class="text-muted small" style="font-size: 11px;">Alokasi Pendanaan:</span>
                <div class="fw-bold text-success font-monospace" style="font-size: 13.5px;">
                  <?= e($scheme['funding']) ?>
                </div>
              </div>

              <p class="text-secondary small mb-3 lh-base" style="font-size: 12px;">
                <?= e($scheme['description']) ?>
              </p>

              <div class="p-2.5 rounded-3 bg-light border small text-muted mb-3" style="font-size: 11px;">
                <strong class="text-navy">Kriteria Pelamar:</strong><br>
                <?= e($scheme['eligibility']) ?>
              </div>
            </div>

            <div class="pt-2.5 border-top d-flex justify-content-between align-items-center">
              <span class="text-muted small" style="font-size: 11px;">Batas Akhir: <strong><?= e($scheme['deadline']) ?></strong></span>
              <button type="button" class="btn btn-outline-primary btn-sm fw-bold px-3" onclick="openApplyWithScheme('<?= e(addslashes($scheme['name'])) ?>')">
                Ajukan &rarr;
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Active Proposals & Application History -->
    <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h5 class="h6 fw-bold text-navy mb-0">
            <i class="bi bi-clock-history text-primary me-2"></i>Status Permohonan Hibah & Travel Award Anda
          </h5>
          <span class="text-muted small">Pantau perkembangan telaah Dewan Juri Ilmiah dan verifikasi anggaran.</span>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
          <thead class="table-light">
            <tr>
              <th>Nomor Registrasi</th>
              <th>Skema Hibah</th>
              <th>Judul Proposal / Riset</th>
              <th>Dana Diajukan</th>
              <th>Status Penelaahan</th>
              <th>Tanggal Kirim</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($myApplications as $app): ?>
              <tr>
                <td class="font-monospace fw-bold text-primary"><?= e($app['reference_no']) ?></td>
                <td class="fw-semibold text-navy"><?= e($app['grant_type']) ?></td>
                <td>
                  <div class="fw-bold text-dark mb-0 text-truncate" style="max-width: 320px;" title="<?= e($app['title']) ?>">
                    <?= e($app['title']) ?>
                  </div>
                </td>
                <td class="fw-bold font-monospace text-success"><?= e($app['budget']) ?></td>
                <td>
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning px-2.5 py-1 fw-bold rounded-pill">
                    <i class="bi bi-hourglass-split me-1"></i><?= e($app['status']) ?>
                  </span>
                </td>
                <td class="text-muted"><?= date('d M Y', strtotime($app['submitted_at'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

<!-- ==========================================================================
     MODAL: FORMULIR PENGAJUAN HIBAH (APPLY GRANT MODAL)
     ========================================================================== -->
<div class="modal fade" id="applyGrantModal" tabindex="-1" aria-labelledby="applyGrantModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header py-3 px-4 bg-navy text-white">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-mortarboard-fill text-info fs-5"></i>
          <div>
            <h5 class="modal-title fw-bold text-white h6 mb-0" id="applyGrantModalLabel">Pengajuan Proposal Hibah Riset & Travel Award</h5>
            <span class="text-white-50" style="font-size: 11px;">Dewan Komite Riset & Pendanaan Ilmiah INI</span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= BASE_URL ?>member/grants.php" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="apply_grant">

        <div class="modal-body p-4 bg-white">
          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Pilih Skema Hibah / Penghargaan:</label>
            <select name="grant_type" id="modalGrantTypeSelect" class="form-select form-select-sm" required>
              <option value="INI Young Investigator Seed Grant 2025">INI Young Investigator Seed Grant 2025 (Hingga Rp 50.000.000)</option>
              <option value="ASM INI 2025 Travel Fellowship / Bursary Award">ASM INI 2025 Travel Fellowship / Bursary Award</option>
              <option value="International Research Mobility Grant (INI - Melbourne / NUS)">International Research Mobility Grant (INI - Melbourne / NUS)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Judul Proyek Riset / Abstrak Makalah:</label>
            <input type="text" name="project_title" class="form-control form-control-sm" placeholder="Tuliskan judul penelitian atau topik karya ilmiah secara lengkap" required>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-bold text-navy">Estimasi Usulan Dana / Biaya:</label>
              <input type="text" name="budget_requested" class="form-control form-control-sm" placeholder="Cth: Rp 35.000.000 / $2,000 USD" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold text-navy">Durasi / Waktu Pelaksanaan:</label>
              <input type="text" name="duration" class="form-control form-control-sm" placeholder="Cth: 6 Bulan / Oktober 2025" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Ringkasan Abstrak & Metodologi (Max 350 kata):</label>
            <textarea name="abstract" rows="4" class="form-control form-control-sm" placeholder="Uraikan latar belakang masalah, tujuan ilmiah, hipotesis, dan luaran yang diharapkan..." required></textarea>
          </div>

          <div class="p-3 rounded-3 bg-light border small text-muted">
            <i class="bi bi-paperclip me-1 text-primary"></i> Berkas proposal lengkap (Format PDF, CV peneliti, dan surat pengantar institusi) akan diverifikasi melalui sistem penelaahan sejawat INI.
          </div>
        </div>

        <div class="modal-footer border-top py-2.5 px-4 bg-light">
          <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">
            <i class="bi bi-send-fill me-1"></i> Kirim Proposal Sekarang &rarr;
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openApplyWithScheme(schemeName) {
  const select = document.getElementById('modalGrantTypeSelect');
  for (let i = 0; i < select.options.length; i++) {
    if (select.options[i].value === schemeName) {
      select.selectedIndex = i;
      break;
    }
  }
  const modal = new bootstrap.Modal(document.getElementById('applyGrantModal'));
  modal.show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
