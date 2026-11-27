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
$pageTitle = "Clinical Guidelines, E-Library & Research Resources - INI";
$activeTab = 'resources.php';
require_once __DIR__ . '/../includes/header.php';

$categoryFilter = trim($_GET['cat'] ?? '');
$searchQuery = trim($_GET['q'] ?? '');

// Official Clinical Guidelines & Member Exclusive Resources Catalog
try {
    $db = \App\Core\Database::getConnection();
    $dbResources = $db->query("SELECT * FROM clinical_guidelines ORDER BY is_featured DESC, id ASC")->fetchAll(\PDO::FETCH_ASSOC);
    if (!empty($dbResources)) {
        $resources = [];
        foreach ($dbResources as $r) {
            $resources[] = [
                'id' => (int)$r['id'],
                'title' => $r['title'],
                'title_en' => $r['title_en'] ?? '',
                'category' => $r['category'],
                'category_slug' => $r['category_slug'] ?? 'ppk',
                'version' => $r['version'] ?? 'Edisi 2025',
                'file_size' => $r['file_size'] ?? '3.5 MB',
                'pages' => (int)($r['pages'] ?? 50),
                'committee' => $r['committee'] ?? 'Komite Ilmiah INI',
                'summary' => $r['summary'] ?? '',
                'icon' => $r['icon'] ?? 'bi-file-earmark-medical-fill',
                'color' => $r['color'] ?? '#1D4ED8',
                'is_featured' => (bool)$r['is_featured']
            ];
        }
    }
} catch (\Exception $e) {
    error_log("Error loading clinical guidelines: " . $e->getMessage());
}

if (empty($resources)) {
    $resources = [
        [
            'id' => 1,
            'title' => 'Panduan Praktik Klinis (PPK): Tata Laksana Stroke Iskemik Hiperakut & Trombektomi Mekanik',
            'title_en' => 'National Clinical Practice Guideline: Acute Ischemic Stroke & Mechanical Thrombectomy',
            'category' => 'Panduan Klinis PPK',
            'category_slug' => 'ppk',
            'version' => 'Edisi Revisi 2025 (Kemenkes & INI)',
            'file_size' => '4.8 MB',
            'pages' => 74,
            'committee' => 'Kelompok Kerja Neurovaskuler & Stroke Center INI',
            'summary' => 'Protokol komprehensif penanganan stroke hiperakut dalam golden period 4.5 jam, kriteria inklusi r-tPA alteplase/tenecteplase, seleksi neuroimaging lanjutan (CT Perfusion / MRI DWI-FLAIR mismatch), dan alur rujukan trombektomi endovaskuler komprehensif.',
            'icon' => 'bi-file-earmark-medical-fill',
            'color' => '#1D4ED8',
            'is_featured' => true
        ],
        [
            'id' => 2,
            'title' => 'Konsensus Nasional Penanganan Status Epileptikus Refrakter Dewasa & Pediatrik',
            'title_en' => 'National Clinical Consensus: Refractory Status Epilepticus Management',
            'category' => 'Panduan Klinis PPK',
            'category_slug' => 'ppk',
            'version' => 'Konsensus Ilmiah 2024',
            'file_size' => '3.5 MB',
            'pages' => 58,
            'committee' => 'Pokja Epilepsi & Neurofisiologi Klinis INI',
            'summary' => 'Algoritma eskalasi lini pertama benzodiazepin, lini kedua antikonvulsan intravena (levetiracetam, valproat, fosfenitoin), dan protokol anestesi induksi burst suppression di ICU dengan continuous EEG monitoring.',
            'icon' => 'bi-activity',
            'color' => '#0284C7',
            'is_featured' => true
        ],
        [
            'id' => 3,
            'title' => 'Clinical Pathway & Algoritma Diagnosis Penyakit Parkinson & Sindrom Parkinsonisme',
            'title_en' => 'Clinical Pathway & Diagnostic Algorithm for Parkinson Disease & Atypical Syndromes',
            'category' => 'Panduan Klinis PPK',
            'category_slug' => 'ppk',
            'version' => 'Standar Praktik 2025',
            'file_size' => '2.9 MB',
            'pages' => 46,
            'committee' => 'Pokja Gangguan Gerak & Neuromodulasi INI',
            'summary' => 'Panduan diferensiasi klinis Parkinson idiopatik dengan Parkinsonisme atipikal (MSA, PSP, CBD), strategi titrasi levodopa/dopamine agonist, manajemen fluktuasi motorik, dan indikasi stimulasi otak dalam (DBS).',
            'icon' => 'bi-diagram-3-fill',
            'color' => '#7C3AED',
            'is_featured' => false
        ],
        [
            'id' => 4,
            'title' => 'Pedoman Multidisiplin Tata Laksana Glioma Derajat Tinggi & Tumor Otak Metastatik',
            'title_en' => 'Multidisciplinary Guideline for High-Grade Glioma & Brain Metastases',
            'category' => 'Panduan Klinis PPK',
            'category_slug' => 'ppk',
            'version' => 'WHO CNS5 Alignment 2024',
            'file_size' => '5.2 MB',
            'pages' => 82,
            'committee' => 'Pokja Neuro-Onkologi & Biologi Tumor INI',
            'summary' => 'Integrasi klasifikasi molekuler WHO CNS5 (status mutasi IDH1/2, 1p/19q codeletion, metilasi MGMT), batas reseksi bedah saraf berbasis neuronavigasi dan pemetaan kortikal intraoperatif, serta protokol radiokemoterapi Stupp.',
            'icon' => 'bi-shield-shaded',
            'color' => '#DC2626',
            'is_featured' => false
        ],
        [
            'id' => 5,
            'title' => 'Standar Proposal Telaah Etik Riset Neurosains & Clinical Trial GCP Toolkit',
            'title_en' => 'Standard Ethical Clearance Proposal Template & GCP Clinical Trial Toolkit',
            'category' => 'Etik Riset & Metodologi',
            'category_slug' => 'etik',
            'version' => 'Format Resmi Komite Etik 2025',
            'file_size' => '1.8 MB',
            'pages' => 32,
            'committee' => 'Dewan Etik Penelitian & Kredensial INI',
            'summary' => 'Template resmi formulir permohonan ethical clearance protokol riset klinis neurosains, naskah informed consent pasien neurologi, standar penanganan adverse event, dan panduan audit Good Clinical Practice (GCP).',
            'icon' => 'bi-clipboard2-check-fill',
            'color' => '#059669',
            'is_featured' => false
        ],
        [
            'id' => 6,
            'title' => 'Teaching Slide Decks: Neurosonologi Vaskuler Serebral & Transcranial Doppler (TCD)',
            'title_en' => 'Teaching Slide Deck: Transcranial Doppler (TCD) & Cerebrovascular Hemodynamics',
            'category' => 'Modul Pengajaran & CME',
            'category_slug' => 'modul',
            'version' => 'Master Slide Kuliah (PowerPoint / PDF)',
            'file_size' => '18.4 MB',
            'pages' => 95,
            'committee' => 'Divisi Pendidikan & Kurikulum Fellowship INI',
            'summary' => 'Koleksi slide presentasi resmi beresolusi tinggi mengenai prinsip hemodinamik TCD, teknik insonasi arteri intrakranial melalui jendela temporal dan foramen magnum, serta pola spektrum gelombang patologis vasospasme.',
            'icon' => 'bi-easel2-fill',
            'color' => '#D97706',
            'is_featured' => false
        ],
        [
            'id' => 7,
            'title' => 'Pedoman Protokol Monitoring Tekanan Intrakranial & Perawatan Neuro-Intensif (NICU)',
            'title_en' => 'Intracranial Pressure (ICP) Monitoring & Neuro-ICU Critical Care Guideline',
            'category' => 'Panduan Klinis PPK',
            'category_slug' => 'ppk',
            'version' => 'Edisi 2024',
            'file_size' => '3.8 MB',
            'pages' => 64,
            'committee' => 'Pokja Neuro-Trauma & Neuro-Intensif INI',
            'summary' => 'Panduan multimodal neuromonitoring pada cedera otak traumatik berat, target cerebral perfusion pressure (CPP), terapi osmotik (manitol vs salin hipertonik 3%), serta penanganan hipertensi intrakranial refrakter.',
            'icon' => 'bi-heart-pulse-fill',
            'color' => '#E11D48',
            'is_featured' => false
        ],
        [
            'id' => 8,
            'title' => 'Panduan Penulisan & Template Manuskrip Indonesian Journal of Clinical Neuroscience',
            'title_en' => 'Author Guidelines & Manuscript Submission Template for IJCN',
            'category' => 'Etik Riset & Metodologi',
            'category_slug' => 'etik',
            'version' => 'Pedoman Publikasi Scopus & SINTA',
            'file_size' => '1.2 MB',
            'pages' => 24,
            'committee' => 'Dewan Redaksi Jurnal Ilmiah INI',
            'summary' => 'Panduan penulisan artikel ilmiah original research, case report neurologi, dan systematic review berstandar internasional ICMJE, disertai template Microsoft Word dengan format sitasi Vancouver.',
            'icon' => 'bi-journal-richtext',
            'color' => '#0891B2',
            'is_featured' => false
        ]
    ];
}

// Filtering
$filteredResources = array_filter($resources, function($r) use ($categoryFilter, $searchQuery) {
    if ($categoryFilter !== '' && $r['category_slug'] !== $categoryFilter) {
        return false;
    }
    if ($searchQuery !== '') {
        $q = strtolower($searchQuery);
        $titleMatch = strpos(strtolower($r['title']), $q) !== false;
        $titleEnMatch = strpos(strtolower($r['title_en']), $q) !== false;
        $summaryMatch = strpos(strtolower($r['summary']), $q) !== false;
        $commMatch = strpos(strtolower($r['committee']), $q) !== false;
        if (!$titleMatch && !$titleEnMatch && !$summaryMatch && !$commMatch) {
            return false;
        }
    }
    return true;
});
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <!-- Main Content Area -->
  <main class="member-main">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill mb-1 border border-primary border-opacity-25 bg-primary-subtle text-primary" style="font-size: 11px;">
          <i class="bi bi-shield-lock-fill"></i>
          <span class="text-uppercase fw-bold" style="letter-spacing: 0.8px;">Exclusive Member Clinical E-Library</span>
        </div>
        <h1 class="h3 fw-bold text-navy mb-1">Panduan Praktik Klinis (PPK) & E-Library Eksklusif</h1>
        <p class="text-muted small mb-0">Arsip dokumen klinis resmi, konsensus nasional, template etik riset, dan modul pengajaran terakreditasi Indonesia Neuroscience Institute.</p>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="<?= BASE_URL ?>science-education.php" target="_blank" class="btn btn-outline-primary btn-sm fw-bold shadow-xs">
          <i class="bi bi-journal-text me-1"></i> Jurnal Ilmiah Terbuka (IJCN) &rarr;
        </a>
      </div>
    </div>

    <!-- Search & Category Filters -->
    <div class="card border shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
      <form action="<?= BASE_URL ?>member/resources.php" method="GET" class="row g-2 align-items-center">
        <!-- Keyword Search -->
        <div class="col-12 col-md-7">
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" name="q" value="<?= e($searchQuery) ?>" class="form-control border-start-0" placeholder="Cari judul pedoman klinis (stroke, epilepsi, parkinson, biomarker, dsb)...">
          </div>
        </div>

        <!-- Category Dropdown -->
        <div class="col-12 col-sm-8 col-md-3">
          <select name="cat" class="form-select">
            <option value="">Semua Kategori Dokumen</option>
            <option value="ppk" <?= $categoryFilter === 'ppk' ? 'selected' : '' ?>>Panduan Praktik Klinis (PPK)</option>
            <option value="etik" <?= $categoryFilter === 'etik' ? 'selected' : '' ?>>Etik Riset & Metodologi</option>
            <option value="modul" <?= $categoryFilter === 'modul' ? 'selected' : '' ?>>Modul Pengajaran & CME</option>
          </select>
        </div>

        <!-- Filter Submit -->
        <div class="col-12 col-sm-4 col-md-2 d-flex gap-1">
          <button type="submit" class="btn btn-primary fw-bold w-100 shadow-xs">
            Cari
          </button>
          <?php if ($searchQuery || $categoryFilter): ?>
            <a href="<?= BASE_URL ?>member/resources.php" class="btn btn-outline-secondary shadow-xs" title="Reset Pencarian">
              <i class="bi bi-x-lg"></i>
            </a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Results Status Strip -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="small text-muted">
        Menampilkan <strong><?= count($filteredResources) ?></strong> dokumen panduan resmi terakreditasi
      </div>
      <div class="small text-muted d-none d-md-block">
        <i class="bi bi-patch-check-fill text-success me-1"></i>Seluruh dokumen telah disahkan oleh Dewan Pakar Medis INI
      </div>
    </div>

    <!-- Resources Cards Grid -->
    <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
      <?php foreach ($filteredResources as $res): ?>
        <div class="col">
          <div class="card h-100 border shadow-xs rounded-4 p-3.5 bg-white d-flex flex-column justify-content-between hover-card">
            <div>
              <!-- Header Badges -->
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge rounded-pill fw-bold px-2.5 py-1" style="background-color: <?= $res['color'] ?>15; color: <?= $res['color'] ?>; font-size: 10px;">
                  <i class="bi <?= $res['icon'] ?> me-1"></i><?= e($res['category']) ?>
                </span>
                <span class="text-muted font-monospace" style="font-size: 11px;">
                  <?= e($res['file_size']) ?> &bull; <?= e($res['pages']) ?> Hal
                </span>
              </div>

              <!-- Title -->
              <h5 class="h6 fw-bold text-navy mb-1 lh-base" style="font-size: 14.5px;">
                <?= e($res['title']) ?>
              </h5>
              <div class="text-muted small fst-italic mb-2" style="font-size: 11.5px;">
                <?= e($res['title_en']) ?>
              </div>

              <!-- Committee & Version -->
              <div class="p-2 rounded-2 bg-light mb-2.5 text-secondary small" style="font-size: 11px;">
                <div><i class="bi bi-people-fill text-primary me-1"></i> Penyusun: <strong><?= e($res['committee']) ?></strong></div>
                <div class="text-muted mt-0.5"><i class="bi bi-tag-fill me-1"></i> Edisi: <?= e($res['version']) ?></div>
              </div>

              <!-- Summary -->
              <p class="text-secondary small mb-3 lh-base" style="font-size: 12px;">
                <?= e($res['summary']) ?>
              </p>
            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-2.5 border-top d-flex justify-content-between align-items-center gap-2">
              <button type="button" class="btn btn-outline-secondary btn-sm fw-bold px-3" onclick="openResourceModal(<?= htmlspecialchars(json_encode($res), ENT_QUOTES, 'UTF-8') ?>)">
                <i class="bi bi-eye me-1"></i> Pratinjau
              </button>

              <button type="button" class="btn btn-primary btn-sm fw-bold px-3 shadow-xs d-inline-flex align-items-center gap-1.5" onclick="downloadResource(<?= htmlspecialchars(json_encode($res), ENT_QUOTES, 'UTF-8') ?>)">
                <i class="bi bi-download"></i>
                <span>Unduh Dokumen (PDF)</span>
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </main>
</div>

<!-- ==========================================================================
     MODAL: PRATINJAU DOKUMEN RESMI (RESOURCE PREVIEW MODAL)
     ========================================================================== -->
<div class="modal fade" id="resourceDetailModal" tabindex="-1" aria-labelledby="resourceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header py-3 px-4 bg-navy text-white">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-journal-bookmark-fill text-info fs-5"></i>
          <div>
            <h5 class="modal-title fw-bold text-white h6 mb-0" id="resourceModalLabel">Pratinjau Panduan Praktik Klinis Resmi</h5>
            <span class="text-white-50" style="font-size: 11px;">Indonesia Neuroscience Institute Guidelines Library</span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4 bg-white">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge bg-primary-subtle text-primary fw-bold" id="modalResCategory">Panduan Klinis PPK</span>
          <span class="badge bg-success-subtle text-success fw-bold">Disahkan Kemenkes & INI</span>
        </div>

        <h4 class="h5 fw-bold text-navy mb-1" id="modalResTitle">Judul Panduan</h4>
        <div class="text-secondary small fst-italic mb-3" id="modalResTitleEn">Title in English</div>

        <div class="p-3 rounded-3 bg-light border mb-3 small">
          <div class="row g-2">
            <div class="col-sm-6">
              <span class="text-muted">Komite Penyusun:</span>
              <div class="fw-bold text-navy" id="modalResCommittee">-</div>
            </div>
            <div class="col-sm-6">
              <span class="text-muted">Edisi / Versi:</span>
              <div class="fw-bold text-navy" id="modalResVersion">-</div>
            </div>
          </div>
        </div>

        <h6 class="fw-bold text-navy small mb-1">Ringkasan Eksekutif & Cakupan Klinis:</h6>
        <p class="text-secondary small mb-3 lh-lg" id="modalResSummary">
          -
        </p>

        <div class="alert alert-info py-2.5 px-3 small rounded-3 mb-0" style="font-size: 12px;">
          <i class="bi bi-info-circle-fill me-1"></i>
          Dokumen lengkap berformat PDF beresolusi tinggi memuat alur bagan alir (*flowchart algorithm*), dosis obat, tabel pemantauan laboratorium, dan daftar pustaka evidence-based medicine level 1A.
        </div>
      </div>

      <div class="modal-footer border-top py-2.5 px-4 bg-light">
        <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-bs-dismiss="modal">Tutup</button>
        <button type="button" id="modalDownloadBtn" class="btn btn-primary btn-sm fw-bold shadow-xs">
          <i class="bi bi-download me-1"></i> Unduh Berkas PDF Sekarang &rarr;
        </button>
      </div>
    </div>
  </div>
</div>

<script>
let currentActiveResource = null;

function openResourceModal(res) {
  currentActiveResource = res;
  document.getElementById('modalResTitle').innerText = res.title;
  document.getElementById('modalResTitleEn').innerText = res.title_en;
  document.getElementById('modalResCategory').innerText = res.category;
  document.getElementById('modalResCommittee').innerText = res.committee;
  document.getElementById('modalResVersion').innerText = res.version;
  document.getElementById('modalResSummary').innerText = res.summary;

  document.getElementById('modalDownloadBtn').onclick = function() {
    downloadResource(res);
  };

  const modal = new bootstrap.Modal(document.getElementById('resourceDetailModal'));
  modal.show();
}

function downloadResource(res) {
  // Create simulated instant download with official filename
  const cleanName = res.title_en.replace(/[^a-zA-Z0-9]/g, '_');
  const filename = `INI-Guideline-${cleanName}.pdf`;

  // Provide download prompt feedback
  const toastMsg = document.createElement('div');
  toastMsg.className = 'alert alert-success position-fixed top-0 start-50 translate-middle-x shadow-lg mt-3 d-flex align-items-center gap-2';
  toastMsg.style.zIndex = '99999';
  toastMsg.innerHTML = `<i class="bi bi-check-circle-fill fs-5"></i> <div><strong>Mengunduh Dokumen Resmi:</strong><br><span style="font-size:12px;">${filename} (${res.file_size})</span></div>`;
  document.body.appendChild(toastMsg);

  setTimeout(() => {
    toastMsg.remove();
  }, 4000);

  // Trigger download action
  const fakeBlob = new Blob([
    `INDONESIA NEUROSCIENCE INSTITUTE (INI)\n` +
    `OFFICIAL CLINICAL PRACTICE GUIDELINE & MEMBER RESOURCE\n\n` +
    `TITLE: ${res.title}\n` +
    `ENGLISH: ${res.title_en}\n` +
    `CATEGORY: ${res.category}\n` +
    `COMMITTEE: ${res.committee}\n` +
    `VERSION: ${res.version}\n\n` +
    `EXECUTIVE SUMMARY:\n${res.summary}\n\n` +
    `VERIFICATION: Authenticated via INI Member Portal for Dr. Sari Wulandari (NPA: INI-2024-0156)\n` +
    `TIMESTAMP: ${new Date().toISOString()}\n`
  ], { type: 'application/pdf' });

  const url = URL.createObjectURL(fakeBlob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
