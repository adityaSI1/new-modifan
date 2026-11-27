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

// Handle Career / Fellowship Application Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'apply_fellowship') {
    if (!verify_csrf()) {
        $_SESSION['flash_error'] = "Token keamanan CSRF tidak valid. Silakan coba kembali.";
        header("Location: " . BASE_URL . "member/careers.php");
        exit;
    }

    $positionTitle = trim($_POST['position_title'] ?? 'Clinical Fellowship Program');
    $institution = trim($_POST['institution'] ?? 'Institusi Mitra INI');
    $applicantName = trim($_POST['applicant_name'] ?? ($currentUser['name'] ?? 'Member INI'));
    $applicantEmail = trim($_POST['applicant_email'] ?? ($currentUser['email'] ?? ''));
    $applicantPhone = trim($_POST['applicant_phone'] ?? ($currentUser['phone'] ?? ''));
    $currentTitle = trim($_POST['current_qualification'] ?? 'Dokter Spesialis Neurologi (Sp.N)');
    $strNumber = trim($_POST['str_number'] ?? '');
    $statementOfPurpose = trim($_POST['statement_of_purpose'] ?? '');
    $portfolioUrl = trim($_POST['portfolio_url'] ?? '');

    $refCode = 'INI-FELLOW-' . date('Y') . '-' . sprintf('%04d', rand(1000, 9999));
    $cvFileName = !empty($_FILES['cv_file']['name']) ? basename($_FILES['cv_file']['name']) : 'Curriculum_Vitae_Dr_Sari_Wulandari.pdf';

    try {
        $db = \App\Core\Database::getConnection();
        $stmt = $db->prepare("INSERT INTO career_applications (user_id, reference_no, position_title, institution, applicant_name, applicant_email, applicant_phone, qualification, str_number, statement_of_purpose, portfolio_url, cv_file, status, status_step) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Under Institutional Review', 1)");
        $stmt->execute([
            $userId,
            $refCode,
            $positionTitle,
            $institution,
            $applicantName,
            $applicantEmail,
            $applicantPhone,
            $currentTitle,
            $strNumber,
            $statementOfPurpose,
            $portfolioUrl,
            $cvFileName
        ]);
    } catch (\Exception $e) {
        error_log("Career application save error: " . $e->getMessage());
    }

    // Also store in session for instantaneous UI reflection
    if (!isset($_SESSION['my_career_applications'])) {
        $_SESSION['my_career_applications'] = [];
    }
    $_SESSION['my_career_applications'][] = [
        'id' => time(),
        'reference_no' => $refCode,
        'position_title' => $positionTitle,
        'institution' => $institution,
        'applicant_name' => $applicantName,
        'qualification' => $currentTitle,
        'str_number' => $strNumber,
        'cv_file' => $cvFileName,
        'status' => 'Under Institutional Review',
        'status_step' => 1,
        'submitted_at' => date('Y-m-d H:i:s'),
        'portfolio_url' => $portfolioUrl
    ];

    $_SESSION['flash_success'] = "🎉 Berhasil! Berkas lamaran Anda untuk <strong>" . htmlspecialchars($positionTitle) . "</strong> di <strong>" . htmlspecialchars($institution) . "</strong> telah berhasil dikirimkan ke Panitia Seleksi & Dewan Kredensial INI. Kode Referensi: <strong>{$refCode}</strong>.";
    header("Location: " . BASE_URL . "member/careers.php?tab=applications");
    exit;
}

// Handle Post Job / Fellowship by Hospital / Lab
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'post_vacancy') {
    if (!verify_csrf()) {
        $_SESSION['flash_error'] = "Token keamanan CSRF tidak valid.";
        header("Location: " . BASE_URL . "member/careers.php");
        exit;
    }

    $jobTitle = trim($_POST['job_title'] ?? '');
    $hospitalName = trim($_POST['hospital_name'] ?? '');
    $jobType = trim($_POST['job_type'] ?? 'Clinical Fellowship');
    
    $_SESSION['flash_success'] = "✅ Pengajuan program fellowship/lowongan untuk <strong>" . htmlspecialchars($jobTitle) . "</strong> di <strong>" . htmlspecialchars($hospitalName) . "</strong> telah diterima. Tim Kredensial INI akan memvalidasi akreditasi program dalam 1-2 hari kerja sebelum ditayangkan.";
    header("Location: " . BASE_URL . "member/careers.php");
    exit;
}

$pageTitle = "Pusat Karir & Peluang Fellowship Neurosains - INI";
$activeTab = 'careers.php';
require_once __DIR__ . '/../includes/header.php';

// Flash Messages
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

// Active Tab from Query String
$currentViewTab = $_GET['tab'] ?? 'vacancies';

// Comprehensive Fellowship & Career Vacancies Dataset
$careerListings = [
    [
        'id' => 'fellow_rspon',
        'title' => 'Clinical Fellowship in Endovascular Surgical Neuroradiology & Interventional Neurology',
        'institution' => 'RS Pusat Otak Nasional (RSPON) Prof. Dr. dr. Mahar Mardjono',
        'partner' => 'Kolegium Neurologi Indonesia (KNI) & World Stroke Organization (WSO)',
        'location' => 'Jakarta, Indonesia',
        'country_code' => 'id',
        'type' => 'Clinical Fellowship',
        'type_badge' => 'bg-primary-subtle text-primary border border-primary-subtle',
        'department' => 'Neurovascular & Intervensi',
        'duration' => '12 Bulan (Full-time)',
        'term_start' => 'Term I: 1 Juli 2026',
        'funding' => 'Fully Funded (Honorarium Klinis + Asuransi Medis)',
        'funding_badge' => 'bg-success-subtle text-success border border-success-subtle',
        'quota' => '2 Posisi / Tahun',
        'deadline' => '15 Desember 2025',
        'is_featured' => true,
        'mentors' => 'Dr. dr. Mursyid Bustami, Sp.S(K), KIC & Tim Neurointervensi RSPON',
        'description' => 'Program pelatihan fellowship klinis subspesialis komprehensif dalam bidang tindakan kateterisasi serebral (DSA), trombektomi mekanik pada stroke iskemik akut, koiling aneurisma intrakranial, stenting arteri karotis, dan embolisasi AVM dengan target minimal 150 prosedur hands-on terakreditasi.',
        'competencies' => ['Diagnostic DSA Serebral', 'Trombektomi Mekanik Akut', 'Aneurysm Coiling', 'Carotid Angioplasty & Stenting', 'Neuro-ICU Care'],
        'requirements' => [
            'Dokter Spesialis Neurologi (Sp.N / Sp.S) atau Spesialis Bedah Saraf (Sp.BS)',
            'Memiliki STR Aktif dan SIP yang dapat diterbitkan',
            'Anggota Aktif INI berstatus in Good Standing',
            'Surat Rekomendasi dari 2 Orang Fellow / Konsultan INI',
            'Sertifikasi ACLS dan Neurocritical Care Course yang masih berlaku'
        ],
        'facilities' => 'Dual-Plane Biplane Angiography Suite (Philips Azurion 7), Neuro-ICU 24 Bed, Laboratorium Simulasi Kateterisasi Endovaskular Virtual Reality.'
    ],
    [
        'id' => 'fellow_nni_sg',
        'title' => 'Advanced Clinical Fellowship in Stroke & Cerebrovascular Medicine',
        'institution' => 'National Neuroscience Institute (NNI), Singapore',
        'partner' => 'SingHealth Academy & INI International Strategic Partnership',
        'location' => 'Singapore (Tan Tock Seng Hospital / SGH Campus)',
        'country_code' => 'sg',
        'type' => 'International Fellowship',
        'type_badge' => 'bg-purple-subtle text-purple border border-purple-subtle',
        'department' => 'Vascular Neurology & Stroke',
        'duration' => '12 Bulan (Mulai Juli 2026)',
        'term_start' => 'Juli 2026 - Juni 2027',
        'funding' => 'SGD $8,500 / bulan (Stipend NNI-SingHealth)',
        'funding_badge' => 'bg-success-subtle text-success border border-success-subtle',
        'quota' => '1 Dokter dari Indonesia',
        'deadline' => '30 November 2025',
        'is_featured' => true,
        'mentors' => 'Prof. Deidre Anne De Silva & Assoc. Prof. Nigel Tan',
        'description' => 'Fellowship klinis internasional terkemuka di pusat rujukan neurosains regional Asia Pasifik. Peserta akan terlibat aktif dalam manajemen stroke hiperakut, advanced neurosonology (TCD & Carotid Duplex), protokol thrombolysis lanjutan, serta partisipasi dalam uji klinis multicenter stroke global.',
        'competencies' => ['Hyperacute Stroke Protocols', 'Transcranial Doppler (TCD) Monitoring', 'Intensive Neurosonology', 'Multicenter Clinical Trials', 'Secondary Stroke Prevention'],
        'requirements' => [
            'Dokter Spesialis Neurologi (Sp.N) lulusan program spesialis terakreditasi Unggul',
            'Skor TOEFL IBT min. 100 atau IELTS min. 7.5 / OET Grade B',
            'Surat dukungan resmi & nominasi dari Pengurus Pusat INI',
            'CV akademik dan portofolio publikasi internasional',
            'Letter of Intent (Motivation Letter max. 1000 kata)'
        ],
        'facilities' => 'State-of-the-art Stroke Unit, Siemens 3T Prisma MRI, Philips Biplane Angio Suite, dedicated Neurovascular Diagnostic Laboratory.'
    ],
    [
        'id' => 'postdoc_melbourne',
        'title' => 'Postdoctoral Research Fellowship in Brain-Computer Interfaces (BCI) & Neural Engineering',
        'institution' => 'Melbourne Brain Centre, The University of Melbourne & Royal Melbourne Hospital',
        'partner' => 'Department of Biomedical Engineering & Neurology Fellowship Program',
        'location' => 'Melbourne, Victoria, Australia',
        'country_code' => 'au',
        'type' => 'Research & Postdoctoral',
        'type_badge' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
        'department' => 'Neurotechnology & BCI',
        'duration' => '2 Tahun (Bisa Diperpanjang 1 Tahun)',
        'term_start' => 'Februari 2026 / Fleksibel',
        'funding' => 'AUD $98,000 - $108,000 / tahun + 17% Superannuation',
        'funding_badge' => 'bg-success-subtle text-success border border-success-subtle',
        'quota' => '2 Peneliti / Dokter Post-Doc',
        'deadline' => '15 Januari 2026',
        'is_featured' => false,
        'mentors' => 'Prof. Peter B. & Dr. David O. (Neural Prosthetics Laboratory)',
        'description' => 'Peluang riset pascadoktoral di garis depan teknologi neuroprostetika motorik dan dekoding sinyal saraf intrakranial / EEG. Fokus proyek: pengujian klinis translasi implan endovaskular BCI untuk penderita kelumpuhan motorik berat pasca-stroke atau ALS.',
        'competencies' => ['Neural Signal Decoding (Python/PyTorch)', 'In-vivo Electrophysiology', 'Translational Clinical Trial Design', 'Human-Machine Interfaces', 'Grant Writing & Q1 Publications'],
        'requirements' => [
            'MD/PhD atau Sp.N / Sp.KFR / PhD di bidang Neurosains Komputasional atau Teknik Biomedis',
            'Rekam jejak publikasi pertama (First Author) pada jurnal terindeks Scopus Q1/Q2',
            'Kemampuan pemrograman pengolahan sinyal biosinyal (Python/MATLAB)',
            'Kemampuan Bahasa Inggris level riset (IELTS Academic min. 7.0)'
        ],
        'facilities' => 'High-Density EEG Suite, Cleanroom Implantation Facility, Pre-clinical Surgical Suites, Supercomputing Cluster (Pawsey/NCI).'
    ],
    [
        'id' => 'fellow_rscm_pediatric',
        'title' => 'Fellowship Klinis Neurologi Anak & Bedah Epilepsi Pediatrik',
        'institution' => 'RSUPN Dr. Cipto Mangunkusumo / Fakultas Kedokteran Universitas Indonesia (FKUI)',
        'partner' => 'Departemen Neurologi & Departemen Ilmu Kesehatan Anak FKUI-RSCM',
        'location' => 'Jakarta Pusat, Indonesia',
        'country_code' => 'id',
        'type' => 'Clinical Fellowship',
        'type_badge' => 'bg-primary-subtle text-primary border border-primary-subtle',
        'department' => 'Pediatrik Neurologi & Epilepsi',
        'duration' => '12 Bulan',
        'term_start' => 'Term II: 1 September 2026',
        'funding' => 'Beasiswa Fellowship Kemenkes RI / Subsidi LPDP',
        'funding_badge' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        'quota' => '3 Dokter Spesialis',
        'deadline' => '31 Desember 2025',
        'is_featured' => false,
        'mentors' => 'Prof. Dr. dr. Hardiono D. Pusponegoro, Sp.A(K) & Konsultan Neurologi FKUI',
        'description' => 'Program pendidikan subspesialisasi lanjutan menangani kelainan neurologis kompleks pada anak, interpretasi Long-term Video EEG monitoring, seleksi kandidat bedah epilepsi refrakter, serta manajemen penyakit metabolik-genetik neurodegeneratif pediatrik.',
        'competencies' => ['Pediatric Video EEG Telemetry', 'Presurgical Epilepsy Evaluation', 'Ketogenic Diet Formulation', 'Pediatric Neuro-oncology Protocol', 'Developmental Delay Assessment'],
        'requirements' => [
            'Dokter Spesialis Anak (Sp.A) atau Dokter Spesialis Neurologi (Sp.N)',
            'Surat Izin Belajar / Tugas Belajar dari Direktur Instansi Asal',
            'KTA IDI dan KTA INI aktif',
            'Lolos Ujian Masuk Tulis & Wawancara Komite Pendidikan FKUI-RSCM'
        ],
        'facilities' => 'Pediatric Epilepsy Monitoring Unit (EMU) 4 Bed, High-Field Pediatric MRI 3T, Laboratorium Genomik Kedokteran RSCM.'
    ],
    [
        'id' => 'vacancy_siloam_specialist',
        'title' => 'Dokter Spesialis Saraf Tetap / Full-Time Neurologist Consultant',
        'institution' => 'Siloam Hospitals Lippo Village & MRCCC Siloam Semanggi',
        'partner' => 'Siloam Hospitals Group Center of Excellence in Neuroscience',
        'location' => 'Tangerang & DKI Jakarta, Indonesia',
        'country_code' => 'id',
        'type' => 'Dokter Spesialis / Konsultan',
        'type_badge' => 'bg-success-subtle text-success border border-success-subtle',
        'department' => 'Comprehensive Stroke & General Neurology',
        'duration' => 'Permanent Position (Pegawai Medis Tetap)',
        'term_start' => 'Segera (Immediate Start)',
        'funding' => 'Paket Remunerasi Spesialis Kompetitif + Insentif Tindakan + BPJS & Asuransi Swasta',
        'funding_badge' => 'bg-success-subtle text-success border border-success-subtle',
        'quota' => '2 Posisi Spesialis',
        'deadline' => '20 November 2025 (Urgent)',
        'is_featured' => false,
        'mentors' => 'Medical Committee & Department of Internal Medicine & Neurology Siloam',
        'description' => 'Mencari dokter spesialis neurologi berdedikasi tinggi untuk memimpin layanan Code Stroke Unit 24 Jam, rawat inap intensif neurosains, poliklinik spesialis saraf umum dan subspesialis, serta kolaborasi aktif dalam seminar edukasi publik.',
        'competencies' => ['Code Stroke Unit Leadership', 'Inpatient & Outpatient Management', 'EMG / NCS Proficiency', 'Lumbar Puncture & Diagnostic Procedures', 'Multidisciplinary Collaboration'],
        'requirements' => [
            'Dokter Spesialis Neurologi (Sp.N) dengan pengalaman minimal 1-2 tahun',
            'Memiliki STR Konsil Kedokteran Indonesia (KKI) yang masih berlaku',
            'Bersedia mengurus SIP di wilayah Tangerang / DKI Jakarta',
            'Sertifikasi ACLS dan ATLS aktif diutamakan'
        ],
        'facilities' => 'Catheterization Laboratory 24/7, CT-Scan 512 Slice, MRI 1.5T & 3T, Poliklinik Eksekutif, ICU Modern.'
    ],
    [
        'id' => 'observership_charite',
        'title' => 'Clinical Observership in Neuro-Oncology & Stereotactic Radiosurgery',
        'institution' => 'Charité – Universitätsmedizin Berlin, Germany',
        'partner' => 'Department of Neurosurgery & Comprehensive Cancer Center Charité',
        'location' => 'Berlin, Germany (Campus Charité Mitte)',
        'country_code' => 'de',
        'type' => 'Clinical Observership',
        'type_badge' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        'department' => 'Neuro-Onkologi & Stereotactic Surgery',
        'duration' => '3 Bulan (Spring / Autumn 2026)',
        'term_start' => 'April 2026 atau September 2026',
        'funding' => 'Subsidi Akomodasi INI-Charité Exchange Fund (€1,800 / bulan)',
        'funding_badge' => 'bg-primary-subtle text-primary border border-primary-subtle',
        'quota' => '2 Peserta dari Indonesia',
        'deadline' => '10 Januari 2026',
        'is_featured' => false,
        'mentors' => 'Prof. Dr. med. Peter Vajkoczy & Tim Multidisiplin Neuro-Onkologi',
        'description' => 'Program pengamatan klinis terstruktur (observership) di salah satu rumah sakit universitas terdepan di Eropa. Peserta mempelajari prosedur bedah mikro tumor otak primer, stereotactic radiosurgery (CyberKnife/Gamma Knife), mapping otak intraoperatif, dan tumor board mingguan.',
        'competencies' => ['Stereotactic Radiosurgery Planning', 'Intraoperative Neuromonitoring (IONM)', 'Awake Brain Surgery Observation', 'Molecular Neuro-Pathology', 'Clinical Tumor Board Case Review'],
        'requirements' => [
            'Dokter Spesialis Neurologi (Sp.N), Bedah Saraf (Sp.BS), atau Onkologi Radiasi (Sp.Onk.Rad)',
            'Kemampuan Bahasa Inggris aktif (Level B2/C1, sertifikat pendukung)',
            'Surat rekomendasi dari Pengurus INI atau institusi pendidikan asal',
            'Motivation Letter menguraikan rencana transfer ilmu ke Indonesia'
        ],
        'facilities' => 'Hybrid Operating Theaters, CyberKnife M6 Center, Intraoperative MRI Suite, Charité Comprehensive Cancer Center.'
    ]
];

// Query active careers from database
try {
    $db = \App\Core\Database::getConnection();
    $dbCareers = $db->query("SELECT * FROM careers WHERE status = 'Active' ORDER BY is_featured DESC, id DESC")->fetchAll(\PDO::FETCH_ASSOC);
    if (!empty($dbCareers)) {
        $formattedCareers = [];
        foreach ($dbCareers as $row) {
            // Normalize competencies & requirements arrays if stored as JSON or string
            $comp = !empty($row['competencies']) ? json_decode($row['competencies'], true) : [];
            if (!is_array($comp)) {
                $comp = !empty($row['competencies']) ? explode("\n", str_replace("\r", "", $row['competencies'])) : [];
            }
            $req = !empty($row['requirements']) ? json_decode($row['requirements'], true) : [];
            if (!is_array($req)) {
                $req = !empty($row['requirements']) ? explode("\n", str_replace("\r", "", $row['requirements'])) : [];
            }

            $careerType = $row['job_type'] ?? $row['type'] ?? 'Clinical Fellowship';
            $careerTitle = $row['position_title'] ?? $row['title'] ?? 'Fellowship Position';

            $badgeClass = 'bg-primary-subtle text-primary border border-primary-subtle';
            if (strpos($careerType, 'International') !== false) {
                $badgeClass = 'bg-purple-subtle text-purple border border-purple-subtle';
            } elseif (strpos($careerType, 'Research') !== false) {
                $badgeClass = 'bg-info-subtle text-info-emphasis border border-info-subtle';
            } elseif (strpos($careerType, 'Spesialis') !== false) {
                $badgeClass = 'bg-success-subtle text-success border border-success-subtle';
            }

            $formattedCareers[] = [
                'id' => $row['id'],
                'title' => $careerTitle,
                'institution' => $row['institution'] ?? '',
                'partner' => $row['partner'] ?? '',
                'location' => $row['location'] ?? '',
                'country_code' => $row['country_code'] ?? 'id',
                'type' => $careerType,
                'type_badge' => $badgeClass,
                'department' => $row['department'] ?? '',
                'duration' => $row['duration'] ?? '12 - 24 Bulan',
                'term_start' => $row['term_start'] ?? 'Batch 2026',
                'funding' => $row['funding'] ?? ($row['benefits'] ?? 'Funded / Stipend'),
                'funding_badge' => 'bg-success-subtle text-success border border-success-subtle',
                'quota' => $row['quota'] ?? '2 - 3 Kursi',
                'deadline' => $row['deadline'] ?? 'Open',
                'is_featured' => !empty($row['is_featured']),
                'mentors' => $row['mentors'] ?? '',
                'description' => $row['description'] ?? '',
                'competencies' => array_filter(array_map('trim', $comp)),
                'requirements' => array_filter(array_map('trim', $req)),
                'facilities' => $row['facilities'] ?? ($row['benefits'] ?? '')
            ];
        }
        $careerListings = $formattedCareers;
    }
} catch (\Exception $e) {
    error_log("Error loading careers: " . $e->getMessage());
}

// Active User Submitted Applications (From Database + Session fallback)
$myApplications = [];
try {
    $db = \App\Core\Database::getConnection();
    $stmt = $db->prepare("SELECT * FROM career_applications WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$userId]);
    $dbApps = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    if (!empty($dbApps)) {
        foreach ($dbApps as $app) {
            $myApplications[] = [
                'id' => $app['id'],
                'reference_no' => $app['reference_no'],
                'position_title' => $app['position_title'],
                'institution' => $app['institution'],
                'applicant_name' => $app['applicant_name'],
                'qualification' => $app['qualification'] ?? 'Spesialis Neurologi',
                'str_number' => $app['str_number'] ?? '',
                'cv_file' => $app['cv_file'] ?? 'CV.pdf',
                'status' => $app['status'],
                'status_step' => (int)($app['status_step'] ?? 1),
                'submitted_at' => $app['created_at'],
                'portfolio_url' => $app['portfolio_url'] ?? ''
            ];
        }
    }
} catch (\Exception $e) {
    error_log("Error fetching career applications: " . $e->getMessage());
}

if (empty($myApplications) && isset($_SESSION['my_career_applications'])) {
    $myApplications = $_SESSION['my_career_applications'];
}
?>

<div class="member-layout">
  <!-- Shared Responsive Member Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <!-- Main Content Area -->
  <main class="member-main">

    <!-- Flash Alerts -->
    <?php if ($flashSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2.5 mb-4 shadow-sm rounded-3 border-success-subtle" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success flex-shrink-0"></i>
        <div class="small fw-semibold"><?= $flashSuccess ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
      <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2.5 mb-4 shadow-sm rounded-3 border-danger-subtle" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger flex-shrink-0"></i>
        <div class="small fw-semibold"><?= e($flashError) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Top Banner / Hero -->
    <div class="p-4 p-lg-4 rounded-4 mb-4 text-white shadow" style="background: linear-gradient(135deg, #092A5E 0%, #0F3B82 50%, #0284C7 100%); position: relative; overflow: hidden;">
      <div class="position-absolute end-0 top-0 translate-middle-y opacity-10 d-none d-lg-block" style="pointer-events: none; margin-right: -40px;">
        <i class="bi bi-mortarboard" style="font-size: 260px;"></i>
      </div>
      
      <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 position-relative" style="z-index: 2;">
        <div>
          <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill mb-2 border border-info border-opacity-25" style="background: rgba(56, 189, 248, 0.15); font-size: 11px;">
            <i class="bi bi-award-fill text-info"></i>
            <span class="text-uppercase fw-bold text-info" style="letter-spacing: 1px;">INI CAREERS & FELLOWSHIP BOARD</span>
          </div>
          <h1 class="h3 fw-bold text-white mb-1.5" style="letter-spacing: -0.3px;">
            Papan Karir, Spesialisasi & Peluang Fellowship Neurosains
          </h1>
          <p class="text-white-75 mb-0 small" style="max-width: 680px; line-height: 1.6;">
            Akses resmi bagi anggota Indonesia Neuroscience Institute ke program <em>Clinical Fellowship</em>, lowongan konsultan spesialis, beasiswa riset luar negeri, dan magang klinis terakreditasi internasional.
          </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
          <button type="button" class="btn btn-warning fw-bold text-dark px-3 py-2 rounded-3 shadow-xs d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#postVacancyModal" style="font-size: 13px;">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Pasang Info Lowongan RS</span>
          </button>
          <a href="#myApplicationsTab" onclick="switchMainTab('applications')" class="btn btn-outline-light fw-bold px-3 py-2 rounded-3 shadow-xs d-flex align-items-center gap-2" style="font-size: 13px;">
            <i class="bi bi-file-earmark-person-fill"></i>
            <span>Lamaran Saya (<?= count($myApplications) ?>)</span>
          </a>
        </div>
      </div>

      <!-- Quick Metrics Strip -->
      <div class="row g-2 mt-3 pt-3 border-top border-white border-opacity-15 position-relative" style="z-index: 2;">
        <div class="col-6 col-md-3">
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle p-1.5 bg-white bg-opacity-10 text-info fs-5">
              <i class="bi bi-hospital"></i>
            </div>
            <div>
              <div class="fw-bold text-white h6 mb-0"><?= count($careerListings) ?> Program</div>
              <div class="text-white-50" style="font-size: 11px;">Tersedia & Terakreditasi</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle p-1.5 bg-white bg-opacity-10 text-warning fs-5">
              <i class="bi bi-globe-americas"></i>
            </div>
            <div>
              <div class="fw-bold text-white h6 mb-0">4 Negara</div>
              <div class="text-white-50" style="font-size: 11px;">Indonesia, SG, AU, DE</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle p-1.5 bg-white bg-opacity-10 text-success fs-5">
              <i class="bi bi-shield-check"></i>
            </div>
            <div>
              <div class="fw-bold text-white h6 mb-0">100% Terverifikasi</div>
              <div class="text-white-50" style="font-size: 11px;">Mitra Resmi Dewan INI</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle p-1.5 bg-white bg-opacity-10 text-white fs-5">
              <i class="bi bi-cash-stack"></i>
            </div>
            <div>
              <div class="fw-bold text-white h6 mb-0">Fully Funded</div>
              <div class="text-white-50" style="font-size: 11px;">Stipend / Honorarium</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-pills mb-4 gap-2 border-bottom pb-3" id="careerMainTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link <?= $currentViewTab === 'vacancies' ? 'active' : '' ?> fw-bold px-3 py-2 d-flex align-items-center gap-2 rounded-3" id="tab-vacancies-btn" data-bs-toggle="pill" data-bs-target="#vacanciesTab" type="button" role="tab">
          <i class="bi bi-briefcase-fill"></i>
          <span>Daftar Peluang & Fellowship</span>
          <span class="badge bg-primary text-white rounded-pill ms-1" style="font-size: 11px;"><?= count($careerListings) ?></span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link <?= $currentViewTab === 'applications' ? 'active' : '' ?> fw-bold px-3 py-2 d-flex align-items-center gap-2 rounded-3" id="tab-applications-btn" data-bs-toggle="pill" data-bs-target="#myApplicationsTab" type="button" role="tab">
          <i class="bi bi-file-earmark-check-fill"></i>
          <span>Riwayat Lamaran Saya</span>
          <span class="badge bg-warning text-dark rounded-pill ms-1" style="font-size: 11px;"><?= count($myApplications) ?></span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold px-3 py-2 d-flex align-items-center gap-2 rounded-3" id="tab-partners-btn" data-bs-toggle="pill" data-bs-target="#partnersTab" type="button" role="tab">
          <i class="bi bi-buildings-fill"></i>
          <span>Institusi & RS Pendidikan Mitra</span>
        </button>
      </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="careerMainTabContent">

      <!-- ======================================================================
           TAB 1: DAFTAR PELUANG & FELLOWSHIP
           ====================================================================== -->
      <div class="tab-pane fade <?= $currentViewTab === 'vacancies' ? 'show active' : '' ?>" id="vacanciesTab" role="tabpanel">

        <!-- Search & Interactive Filter Bar -->
        <div class="card border-0 shadow-xs rounded-3 p-3 mb-4 bg-white">
          <div class="row g-2 align-items-center">
            <!-- Search Text -->
            <div class="col-12 col-md-5">
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="bi bi-search"></i>
                </span>
                <input type="text" id="careerSearchInput" class="form-control bg-light border-start-0 ps-0" placeholder="Cari posisi, kata kunci, misal: Stroke, NNI, BCI, Kateterisasi..." onkeyup="filterCareerListings()">
              </div>
            </div>

            <!-- Filter Type -->
            <div class="col-6 col-md-3">
              <select id="careerTypeSelect" class="form-select bg-light" onchange="filterCareerListings()">
                <option value="all">Semua Tipe Program</option>
                <option value="Clinical Fellowship">Clinical Fellowship</option>
                <option value="International Fellowship">International Fellowship</option>
                <option value="Research & Postdoctoral">Research & Postdoc</option>
                <option value="Dokter Spesialis / Konsultan">Spesialis / Konsultan Tetap</option>
                <option value="Clinical Observership">Clinical Observership</option>
              </select>
            </div>

            <!-- Filter Location -->
            <div class="col-6 col-md-2">
              <select id="careerLocationSelect" class="form-select bg-light" onchange="filterCareerListings()">
                <option value="all">Semua Lokasi</option>
                <option value="Indonesia">Indonesia</option>
                <option value="Singapore">Singapore</option>
                <option value="Australia">Australia</option>
                <option value="Germany">Jerman</option>
              </select>
            </div>

            <!-- Reset Filter -->
            <div class="col-12 col-md-2 text-md-end">
              <button class="btn btn-outline-secondary btn-sm w-100 py-2 d-flex align-items-center justify-content-center gap-1.5" onclick="resetCareerFilters()">
                <i class="bi bi-arrow-counterclockwise"></i>
                <span>Reset Filter</span>
              </button>
            </div>
          </div>

          <!-- Quick Department Badges Filter -->
          <div class="d-flex align-items-center gap-1.5 flex-wrap mt-2.5 pt-2.5 border-top" style="font-size: 12px;">
            <span class="text-muted fw-bold me-1">Peminatan:</span>
            <button type="button" class="btn btn-xs btn-outline-primary active dept-filter-btn" data-dept="all" onclick="filterByDept('all', this)">Semua</button>
            <button type="button" class="btn btn-xs btn-outline-primary dept-filter-btn" data-dept="Neurovascular" onclick="filterByDept('Neurovascular', this)">Neurovascular & Stroke</button>
            <button type="button" class="btn btn-xs btn-outline-primary dept-filter-btn" data-dept="Intervensi" onclick="filterByDept('Intervensi', this)">Neurointervensi / DSA</button>
            <button type="button" class="btn btn-xs btn-outline-primary dept-filter-btn" data-dept="Neurotechnology" onclick="filterByDept('Neurotechnology', this)">Neuroteknologi & BCI</button>
            <button type="button" class="btn btn-xs btn-outline-primary dept-filter-btn" data-dept="Pediatrik" onclick="filterByDept('Pediatrik', this)">Pediatrik Neurologi</button>
            <button type="button" class="btn btn-xs btn-outline-primary dept-filter-btn" data-dept="Neuro-Onkologi" onclick="filterByDept('Neuro-Onkologi', this)">Neuro-Onkologi</button>
          </div>
        </div>

        <!-- Listings Grid -->
        <div class="row g-3" id="careerListingsContainer">
          <?php foreach ($careerListings as $c): ?>
            <div class="col-12 career-item-card" 
                 data-title="<?= strtolower(e($c['title'])) ?>" 
                 data-institution="<?= strtolower(e($c['institution'])) ?>" 
                 data-type="<?= e($c['type']) ?>" 
                 data-location="<?= e($c['location']) ?>" 
                 data-department="<?= e($c['department']) ?>">
              <div class="card border rounded-4 shadow-xs overflow-hidden transition-all hover-card <?= $c['is_featured'] ? 'border-primary border-opacity-50' : '' ?>">
                
                <?php if ($c['is_featured']): ?>
                  <div class="bg-primary text-white py-1 px-3 d-flex align-items-center justify-content-between" style="font-size: 11px;">
                    <div class="d-flex align-items-center gap-1.5 fw-bold">
                      <i class="bi bi-star-fill text-warning"></i>
                      <span>PROGRAM UNGGULAN PILIHAN INI &bull; KUOTA PRIORITAS ANGGOTA RESMI</span>
                    </div>
                    <span class="badge bg-white text-primary fw-bold" style="font-size: 10px;">Recommended</span>
                  </div>
                <?php endif; ?>

                <div class="p-4 bg-white">
                  <div class="d-flex flex-column flex-lg-row align-items-start justify-content-between gap-3">
                    
                    <!-- Left: Main Info -->
                    <div class="flex-grow-1">
                      <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                        <span class="badge <?= $c['type_badge'] ?> px-2.5 py-1 fw-bold" style="font-size: 11.5px;">
                          <?= e($c['type']) ?>
                        </span>
                        <span class="badge bg-light text-navy border px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                          <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e($c['location']) ?>
                        </span>
                        <span class="badge <?= $c['funding_badge'] ?> px-2.5 py-1 fw-bold" style="font-size: 11px;">
                          <i class="bi bi-cash-coin me-1"></i><?= e($c['funding']) ?>
                        </span>
                        <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1" style="font-size: 11px;">
                          <i class="bi bi-people-fill me-1"></i><?= e($c['quota']) ?>
                        </span>
                      </div>

                      <h2 class="h5 fw-bold text-navy mb-1.5" style="line-height: 1.35;">
                        <?= e($c['title']) ?>
                      </h2>

                      <div class="d-flex align-items-center gap-2 text-muted small mb-2.5 flex-wrap">
                        <span class="fw-bold text-secondary">
                          <i class="bi bi-building me-1 text-primary"></i><?= e($c['institution']) ?>
                        </span>
                        <?php if (!empty($c['partner'])): ?>
                          <span class="text-muted d-none d-md-inline">&bull;</span>
                          <span class="text-muted" style="font-size: 12px;">Mitra: <?= e($c['partner']) ?></span>
                        <?php endif; ?>
                      </div>

                      <p class="text-secondary small mb-3" style="font-size: 13px; line-height: 1.6; max-width: 850px;">
                        <?= e($c['description']) ?>
                      </p>

                      <!-- Key Competencies Pills -->
                      <div class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="text-muted small fw-semibold me-1" style="font-size: 11.5px;">Kompetensi Utama:</span>
                        <?php foreach ($c['competencies'] as $comp): ?>
                          <span class="badge bg-light text-dark border fw-normal" style="font-size: 11px; padding: 4px 8px;">
                            <i class="bi bi-check2 text-primary me-0.5"></i> <?= e($comp) ?>
                          </span>
                        <?php endforeach; ?>
                      </div>
                    </div>

                    <!-- Right: Deadline & Action Buttons -->
                    <div class="d-flex flex-column align-items-lg-end justify-content-between gap-3 flex-shrink-0 pt-2 pt-lg-0 w-100 w-lg-auto border-top border-lg-0 pt-3 pt-lg-0">
                      <div class="text-lg-end">
                        <div class="text-muted small" style="font-size: 11px;">Batas Pendaftaran:</div>
                        <div class="fw-bold text-danger d-flex align-items-center gap-1" style="font-size: 13.5px;">
                          <i class="bi bi-clock-history"></i>
                          <span><?= e($c['deadline']) ?></span>
                        </div>
                        <div class="text-muted" style="font-size: 11px;"><?= e($c['term_start']) ?></div>
                      </div>

                      <div class="d-flex align-items-center gap-2 w-100 justify-content-lg-end">
                        <button type="button" class="btn btn-outline-primary btn-sm px-3 fw-bold rounded-3" 
                                data-bs-toggle="modal" 
                                data-bs-target="#detailModal_<?= $c['id'] ?>" style="font-size: 12.5px;">
                          <i class="bi bi-info-circle me-1"></i> Detail Program
                        </button>
                        <button type="button" class="btn btn-primary btn-sm px-3 fw-bold rounded-3 shadow-xs" 
                                onclick="openApplyModal('<?= e($c['title']) ?>', '<?= e($c['institution']) ?>')" style="font-size: 12.5px;">
                          <i class="bi bi-send-fill me-1"></i> Lamar Sekarang
                        </button>
                      </div>
                    </div>

                  </div>
                </div>

                <!-- Footer Strip -->
                <div class="px-4 py-2 bg-light border-top d-flex align-items-center justify-content-between text-muted small" style="font-size: 11.5px;">
                  <div>
                    <i class="bi bi-person-badge text-primary me-1"></i> Mentor/Supervisi: <strong><?= e($c['mentors']) ?></strong>
                  </div>
                  <div class="d-none d-sm-block">
                    <span class="text-success"><i class="bi bi-patch-check-fill me-1"></i>Akreditasi Terverifikasi</span>
                  </div>
                </div>

              </div>
            </div>

            <!-- Detail Modal for each Listing -->
            <div class="modal fade" id="detailModal_<?= $c['id'] ?>" tabindex="-1" aria-labelledby="modalLabel_<?= $c['id'] ?>" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                  
                  <div class="modal-header bg-navy text-white py-3 px-4">
                    <div>
                      <span class="badge <?= $c['type_badge'] ?> mb-1.5" style="font-size: 11px;"><?= e($c['type']) ?></span>
                      <h4 class="modal-title h5 fw-bold text-white mb-0" id="modalLabel_<?= $c['id'] ?>">
                        <?= e($c['title']) ?>
                      </h4>
                      <div class="text-white-75 small mt-1">
                        <i class="bi bi-building me-1"></i> <?= e($c['institution']) ?> &bull; <i class="bi bi-geo-alt me-1"></i> <?= e($c['location']) ?>
                      </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>

                  <div class="modal-body p-4 bg-white">
                    
                    <!-- Overview Section -->
                    <div class="mb-4">
                      <h6 class="fw-bold text-navy border-bottom pb-2">Deskripsi & Ruang Lingkup Program</h6>
                      <p class="text-secondary small lh-base" style="font-size: 13px;">
                        <?= e($c['description']) ?>
                      </p>
                    </div>

                    <!-- Program Specifications Grid -->
                    <div class="row g-3 mb-4">
                      <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                          <div class="text-muted small fw-bold mb-1" style="font-size: 11px;">DURASI & PERIODE BELAJAR</div>
                          <div class="fw-bold text-navy small mb-1"><?= e($c['duration']) ?></div>
                          <div class="text-secondary small" style="font-size: 12px;"><?= e($c['term_start']) ?></div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                          <div class="text-muted small fw-bold mb-1" style="font-size: 11px;">PENDANAAN & REMUNERASI</div>
                          <div class="fw-bold text-success small mb-1"><?= e($c['funding']) ?></div>
                          <div class="text-secondary small" style="font-size: 12px;">Kuota: <?= e($c['quota']) ?></div>
                        </div>
                      </div>
                    </div>

                    <!-- Eligibility Criteria -->
                    <div class="mb-4">
                      <h6 class="fw-bold text-navy border-bottom pb-2">Persyaratan Kualifikasi & Kelayakan</h6>
                      <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                        <?php foreach ($c['requirements'] as $req): ?>
                          <li class="d-flex align-items-start gap-2 small text-secondary" style="font-size: 12.5px;">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-0.5"></i>
                            <span><?= e($req) ?></span>
                          </li>
                        <?php endforeach; ?>
                      </ul>
                    </div>

                    <!-- Facilities -->
                    <div class="mb-3">
                      <h6 class="fw-bold text-navy border-bottom pb-2">Fasilitas & Wahana Pembelajaran Klinis</h6>
                      <p class="small text-secondary mb-0" style="font-size: 12.5px;">
                        <i class="bi bi-hospital-fill text-primary me-1"></i> <?= e($c['facilities']) ?>
                      </p>
                    </div>

                  </div>

                  <div class="modal-footer bg-light py-2.5 px-4 d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary btn-sm fw-bold px-4 shadow-xs" 
                            onclick="closeModalAndApply('detailModal_<?= $c['id'] ?>', '<?= e($c['title']) ?>', '<?= e($c['institution']) ?>')">
                      <i class="bi bi-send-fill me-1"></i> Lanjut Lamar Sekarang &rarr;
                    </button>
                  </div>

                </div>
              </div>
            </div>

          <?php endforeach; ?>
        </div>

        <!-- No Results Fallback -->
        <div id="noCareersFound" class="card border-0 rounded-4 shadow-xs p-5 text-center bg-white my-3 d-none">
          <i class="bi bi-search text-muted fs-1 mb-2"></i>
          <h5 class="fw-bold text-navy">Tidak Ada Program yang Sesuai</h5>
          <p class="text-muted small mb-3">Coba ubah kata kunci atau reset filter pencarian Anda.</p>
          <div>
            <button class="btn btn-outline-primary btn-sm px-3 fw-bold" onclick="resetCareerFilters()">Reset Filter</button>
          </div>
        </div>

      </div>

      <!-- ======================================================================
           TAB 2: RIWAYAT LAMARAN SAYA (APPLICATIONS TRACKER)
           ====================================================================== -->
      <div class="tab-pane fade <?= $currentViewTab === 'applications' ? 'show active' : '' ?>" id="myApplicationsTab" role="tabpanel">
        
        <div class="card border-0 rounded-4 shadow-xs p-4 bg-white mb-4">
          <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
            <div>
              <h5 class="fw-bold text-navy mb-0">Status Pelacakan Berkas Lamaran Fellowship & Karir</h5>
              <p class="text-muted small mb-0">Pantau proses verifikasi berkas, telaah komite, hingga jadwal wawancara.</p>
            </div>
            <span class="badge bg-primary rounded-pill px-3 py-1.5 fw-bold" style="font-size: 12px;">
              <?= count($myApplications) ?> Lamaran Aktif
            </span>
          </div>

          <?php if (empty($myApplications)): ?>
            <div class="p-5 text-center text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              <h6 class="fw-bold">Belum Ada Lamaran yang Dikirimkan</h6>
              <p class="small mb-3">Silakan telusuri daftar peluang fellowship dan lowongan spesialis di Tab "Daftar Peluang & Fellowship".</p>
              <button class="btn btn-primary btn-sm px-3 fw-bold" onclick="switchMainTab('vacancies')">Telusuri Peluang &rarr;</button>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr style="font-size: 12px;" class="text-uppercase text-muted">
                    <th scope="col" class="py-3">No. Referensi</th>
                    <th scope="col" class="py-3">Program & Institusi</th>
                    <th scope="col" class="py-3">Tanggal Diajukan</th>
                    <th scope="col" class="py-3">Status Saat Ini</th>
                    <th scope="col" class="py-3 text-end">Aksi / Dokumen</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($myApplications as $app): ?>
                    <tr>
                      <td>
                        <span class="fw-bold text-navy font-monospace" style="font-size: 13px;">
                          <?= e($app['reference_no']) ?>
                        </span>
                        <div class="text-muted" style="font-size: 11px;">Berkas Terenkripsi</div>
                      </td>
                      <td>
                        <div class="fw-bold text-navy" style="font-size: 13.5px;"><?= e($app['position_title']) ?></div>
                        <div class="text-muted small"><i class="bi bi-building me-1"></i><?= e($app['institution']) ?></div>
                      </td>
                      <td class="small text-muted" style="font-size: 12.5px;">
                        <?= date('d M Y, H:i', strtotime($app['submitted_at'])) ?> WIB
                      </td>
                      <td>
                        <?php if ($app['status'] === 'Shortlisted for Interview'): ?>
                          <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 fw-bold" style="font-size: 11.5px;">
                            <i class="bi bi-calendar-event me-1"></i> Shortlisted for Interview
                          </span>
                          <div class="text-success small fw-semibold mt-1" style="font-size: 11px;">
                            <i class="bi bi-info-circle me-1"></i> Jadwal Zoom Meeting Segera Dikirimkan
                          </div>
                        <?php elseif ($app['status'] === 'Accepted'): ?>
                          <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold" style="font-size: 11.5px;">
                            <i class="bi bi-check-circle-fill me-1"></i> Accepted / Lolos Seleksi
                          </span>
                        <?php else: ?>
                          <span class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1.5 fw-bold" style="font-size: 11.5px;">
                            <i class="bi bi-hourglass-split me-1"></i> <?= e($app['status']) ?>
                          </span>
                          <div class="text-muted small mt-1" style="font-size: 11px;">Tahap Verifikasi Dokumen & Kredensial</div>
                        <?php endif; ?>
                      </td>
                      <td class="text-end">
                        <div class="d-flex align-items-center justify-content-end gap-1.5">
                          <button type="button" class="btn btn-outline-primary btn-sm px-2.5 py-1 fw-bold" title="Lihat Resume Berkas" onclick="alert('Kode Referensi: <?= e($app['reference_no']) ?>\nProgram: <?= e($app['position_title']) ?>\nInstitusi: <?= e($app['institution']) ?>\nDokumen CV: <?= e($app['cv_file'] ?? 'CV.pdf') ?>\nStatus: <?= e($app['status']) ?>')">
                            <i class="bi bi-file-earmark-text"></i> Resume
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <!-- Application Process Guide Alert -->
        <div class="card border-0 rounded-4 shadow-xs p-4 text-white" style="background: linear-gradient(135deg, #092A5E 0%, #1E3A8A 100%);">
          <div class="row align-items-center g-3">
            <div class="col-md-8">
              <h5 class="fw-bold mb-1"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Panduan Kredensial & Seleksi Fellowship INI</h5>
              <p class="text-white-75 mb-0 small" style="line-height: 1.6;">
                Seluruh pelamar yang mendaftar melalui portal resmi INI mendapatkan verifikasi langsung status keanggotaan dan integritas etika profesi oleh Dewan Kredensial INI. Hal ini memberikan nilai tambah bobot rekomendasi bagi rumah sakit penerima di dalam maupun luar negeri.
              </p>
            </div>
            <div class="col-md-4 text-md-end">
              <a href="<?= BASE_URL ?>member/membership.php" class="btn btn-light fw-bold text-navy px-3 py-2 rounded-3 shadow-xs small">
                Cek Status KTA Aktif &rarr;
              </a>
            </div>
          </div>
        </div>

      </div>

      <!-- ======================================================================
           TAB 3: INSTITUSI & RUMAH SAKIT MITRA
           ====================================================================== -->
      <div class="tab-pane fade" id="partnersTab" role="tabpanel">
        
        <div class="row g-3">
          
          <div class="col-md-6 col-lg-4">
            <div class="card border rounded-4 shadow-xs p-4 bg-white h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-primary-subtle text-primary p-3 fs-3 flex-shrink-0">
                  <i class="bi bi-hospital"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-0">RS Pusat Otak Nasional</h6>
                  <span class="text-muted small">Prof. Dr. dr. Mahar Mardjono, Jakarta</span>
                </div>
              </div>
              <p class="text-secondary small mb-3" style="font-size: 12.5px; line-height: 1.5;">
                Pusat rujukan nasional tertinggi penanganan kelainan neurologis, bedah saraf, dan neurovaskular terpadu di Indonesia.
              </p>
              <div class="mt-auto border-top pt-2.5 text-muted small" style="font-size: 11px;">
                <i class="bi bi-check-circle-fill text-success me-1"></i> Program Aktif: <strong>Endovascular Interventional Fellowship</strong>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border rounded-4 shadow-xs p-4 bg-white h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-purple-subtle text-purple p-3 fs-3 flex-shrink-0">
                  <i class="bi bi-globe-americas"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-0">National Neuroscience Institute</h6>
                  <span class="text-muted small">Tan Tock Seng / SGH Campus, Singapore</span>
                </div>
              </div>
              <p class="text-secondary small mb-3" style="font-size: 12.5px; line-height: 1.5;">
                Lembaga rujukan regional Asia Tenggara untuk pengobatan stroke tingkat lanjut, bedah epilepsi, dan riset neurogenetika klinis.
              </p>
              <div class="mt-auto border-top pt-2.5 text-muted small" style="font-size: 11px;">
                <i class="bi bi-check-circle-fill text-success me-1"></i> Program Aktif: <strong>Advanced Stroke Fellowship</strong>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border rounded-4 shadow-xs p-4 bg-white h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-info-subtle text-info p-3 fs-3 flex-shrink-0">
                  <i class="bi bi-mortarboard"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-0">Melbourne Brain Centre</h6>
                  <span class="text-muted small">Univ. of Melbourne & Royal Melbourne Hospital</span>
                </div>
              </div>
              <p class="text-secondary small mb-3" style="font-size: 12.5px; line-height: 1.5;">
                Pusat riset neurosains nomor 1 di Australia yang memelopori implan Brain-Computer Interface Stentrode dan neurotrauma.
              </p>
              <div class="mt-auto border-top pt-2.5 text-muted small" style="font-size: 11px;">
                <i class="bi bi-check-circle-fill text-success me-1"></i> Program Aktif: <strong>BCI & Neural Engineering Postdoc</strong>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border rounded-4 shadow-xs p-4 bg-white h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-success-subtle text-success p-3 fs-3 flex-shrink-0">
                  <i class="bi bi-building-check"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-0">RSUPN Dr. Cipto Mangunkusumo / FKUI</h6>
                  <span class="text-muted small">Salemba Raya No. 6, Jakarta Pusat</span>
                </div>
              </div>
              <p class="text-secondary small mb-3" style="font-size: 12.5px; line-height: 1.5;">
                Rumah sakit pendidikan utama Fakultas Kedokteran Universitas Indonesia, pionir pendidikan spesialis dan subspesialisasi di Indonesia.
              </p>
              <div class="mt-auto border-top pt-2.5 text-muted small" style="font-size: 11px;">
                <i class="bi bi-check-circle-fill text-success me-1"></i> Program Aktif: <strong>Pediatric Neurology Fellowship</strong>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border rounded-4 shadow-xs p-4 bg-white h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-danger-subtle text-danger p-3 fs-3 flex-shrink-0">
                  <i class="bi bi-activity"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-0">Charité – Universitätsmedizin Berlin</h6>
                  <span class="text-muted small">Berlin, Germany</span>
                </div>
              </div>
              <p class="text-secondary small mb-3" style="font-size: 12.5px; line-height: 1.5;">
                Salah satu rumah sakit akademik terbesar dan tertua di Eropa dengan lebih dari separuh peraih Nobel Kedokteran Jerman.
              </p>
              <div class="mt-auto border-top pt-2.5 text-muted small" style="font-size: 11px;">
                <i class="bi bi-check-circle-fill text-success me-1"></i> Program Aktif: <strong>Neuro-Oncology Observership</strong>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border rounded-4 shadow-xs p-4 bg-white h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3 fs-3 flex-shrink-0">
                  <i class="bi bi-award"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-0">Siloam Hospitals Group</h6>
                  <span class="text-muted small">Center of Excellence Neuroscience</span>
                </div>
              </div>
              <p class="text-secondary small mb-3" style="font-size: 12.5px; line-height: 1.5;">
                Jaringan rumah sakit swasta terakreditasi internasional JCI terbesar di Indonesia dengan layanan stroke unit modern.
              </p>
              <div class="mt-auto border-top pt-2.5 text-muted small" style="font-size: 11px;">
                <i class="bi bi-check-circle-fill text-success me-1"></i> Lowongan Aktif: <strong>Dokter Spesialis Neurologi Konsultan</strong>
              </div>
            </div>
          </div>

        </div>

      </div>

    </div>

  </main>
</div>

<!-- ==========================================================================
     MODAL INTERAKTIF: FORMULIR PENDAFTARAN FELLOWSHIP / LAMAR ONLINE
     ========================================================================== -->
<div class="modal fade" id="applyFellowshipModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      
      <form action="<?= BASE_URL ?>member/careers.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="apply_fellowship">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <div class="modal-header bg-navy text-white py-3 px-4">
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle p-2 bg-primary bg-opacity-25 text-info fs-5">
              <i class="bi bi-send-check-fill"></i>
            </div>
            <div>
              <h5 class="modal-title h6 fw-bold text-white mb-0" id="applyModalLabel">
                Formulir Pendaftaran Fellowship & Karir
              </h5>
              <span class="text-white-50" style="font-size: 11px;">Berkas pendaftaran Anda akan diverifikasi langsung oleh Panitia Kredensial INI</span>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-4 bg-white">
          
          <!-- Program Info Box -->
          <div class="p-3 bg-light rounded-3 border mb-3">
            <div class="row g-2">
              <div class="col-md-7">
                <label class="form-label text-muted small fw-bold mb-0" style="font-size: 11px;">PROGRAM YANG DILAMAR</label>
                <input type="text" id="applyPositionTitle" name="position_title" class="form-control-plaintext fw-bold text-navy pt-0" readonly value="">
              </div>
              <div class="col-md-5">
                <label class="form-label text-muted small fw-bold mb-0" style="font-size: 11px;">INSTITUSI TUJUAN</label>
                <input type="text" id="applyInstitution" name="institution" class="form-control-plaintext fw-bold text-secondary pt-0" readonly value="">
              </div>
            </div>
          </div>

          <!-- Section 1: Data Pemohon (Auto-filled from Member Profile) -->
          <h6 class="fw-bold text-navy border-bottom pb-1.5 mb-3" style="font-size: 13.5px;">
            1. Profil Data Pemohon (Anggota INI)
          </h6>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Nama Lengkap & Gelar</label>
              <input type="text" name="applicant_name" class="form-control form-control-sm" required value="<?= e($currentUser['name'] ?? 'Dr. Sari Wulandari, Sp.N') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Email Resmi / Akun Anggota</label>
              <input type="email" name="applicant_email" class="form-control form-control-sm" required value="<?= e($currentUser['email'] ?? 'sari.wulandari@ini.or.id') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Kualifikasi Medis Terkini</label>
              <input type="text" name="current_qualification" class="form-control form-control-sm" required value="Dokter Spesialis Neurologi (Sp.N)">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Nomor STR Konsil Kedokteran (KKI)</label>
              <input type="text" name="str_number" class="form-control form-control-sm" placeholder="Contoh: 31.2.1.100.2.19.087462" required value="31.2.1.100.2.19.087462">
            </div>
          </div>

          <!-- Section 2: Pernyataan Minat (Statement of Purpose) -->
          <h6 class="fw-bold text-navy border-bottom pb-1.5 mb-3" style="font-size: 13.5px;">
            2. Pernyataan Tujuan & Rencana Klinis / Riset (Statement of Purpose)
          </h6>

          <div class="mb-3">
            <textarea name="statement_of_purpose" class="form-control form-control-sm" rows="3" placeholder="Uraikan secara singkat motivasi Anda mengikuti program ini, pengalaman klinis yang relevan, serta rencana pengabdian / transfer teknologi setelah menyelesaikan fellowship..." required>Saya memiliki minat mendalam dalam penanganan stroke iskemik akut dan teknologi intervensi endovaskular. Dengan bekal residensi neurologi dan pengalaman klinis di rumah sakit rujukan, fellowship ini akan memperkuat kemampuan prosedur kateterisasi serebral saya demi kemajuan penanganan stroke di Indonesia.</textarea>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Tautan Portofolio Riset / ORCID / Google Scholar (Opsional)</label>
            <input type="url" name="portfolio_url" class="form-control form-control-sm" placeholder="https://orcid.org/0000-0002-..." value="https://orcid.org/0000-0002-1825-009X">
          </div>

          <!-- Section 3: Unggah Berkas Persyaratan -->
          <h6 class="fw-bold text-navy border-bottom pb-1.5 mb-3" style="font-size: 13.5px;">
            3. Unggah Berkas & Dokumen Pendukung (PDF)
          </h6>

          <div class="row g-2 mb-2">
            <div class="col-md-6">
              <label class="form-label small text-secondary fw-semibold">Curriculum Vitae (CV) Akademik & Klinis *</label>
              <input type="file" name="cv_file" class="form-control form-control-sm" accept=".pdf,.docx">
              <span class="text-muted" style="font-size: 10.5px;">Format PDF, maksimal 10 MB.</span>
            </div>
            <div class="col-md-6">
              <label class="form-label small text-secondary fw-semibold">Salinan STR & Ijazah Spesialis *</label>
              <input type="file" name="str_file" class="form-control form-control-sm" accept=".pdf">
              <span class="text-muted" style="font-size: 10.5px;">Format PDF terlegalisir.</span>
            </div>
          </div>

          <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" id="agreeDeclaration" required checked>
            <label class="form-check-label small text-secondary" for="agreeDeclaration" style="font-size: 11.5px;">
              Saya menyatakan bahwa seluruh informasi dan dokumen yang saya kirimkan adalah benar, sah, dan dapat dipertanggungjawabkan di hadapan Dewan Kehormatan Etik Kedokteran dan Komite Ilmiah INI.
            </label>
          </div>

        </div>

        <div class="modal-footer bg-light py-2.5 px-4 d-flex justify-content-between">
          <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-4 shadow-xs">
            <i class="bi bi-check2-circle me-1"></i> Kirimkan Berkas Lamaran Sekarang
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- ==========================================================================
     MODAL INTERAKTIF: PASANG INFO LOWONGAN RS / FELLOWSHIP (UNTUK DIREKSI RS)
     ========================================================================== -->
<div class="modal fade" id="postVacancyModal" tabindex="-1" aria-labelledby="postModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      
      <form action="<?= BASE_URL ?>member/careers.php" method="POST">
        <input type="hidden" name="action" value="post_vacancy">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <div class="modal-header bg-navy text-white py-3 px-4">
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle p-2 bg-warning bg-opacity-25 text-warning fs-5">
              <i class="bi bi-megaphone-fill"></i>
            </div>
            <div>
              <h5 class="modal-title h6 fw-bold text-white mb-0" id="postModalLabel">
                Formulir Pengajuan Lowongan / Program Fellowship RS
              </h5>
              <span class="text-white-50" style="font-size: 11px;">Khusus Direksi Rumah Sakit Pendidikan, Laboratorium Riset, atau Kepala Departemen</span>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-4 bg-white">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold text-secondary">Judul Posisi / Nama Program Fellowship *</label>
              <input type="text" name="job_title" class="form-control form-control-sm" placeholder="Contoh: Clinical Fellowship in Neurocritical Care & Neuro-Trauma" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-secondary">Tipe Program *</label>
              <select name="job_type" class="form-select form-select-sm" required>
                <option value="Clinical Fellowship">Clinical Fellowship</option>
                <option value="International Fellowship">International Fellowship</option>
                <option value="Dokter Spesialis / Konsultan">Dokter Spesialis / Konsultan Tetap</option>
                <option value="Research & Postdoctoral">Research & Postdoctoral</option>
                <option value="Clinical Observership">Clinical Observership</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Nama Rumah Sakit / Universitas / Institusi *</label>
              <input type="text" name="hospital_name" class="form-control form-control-sm" placeholder="Contoh: RSUD Dr. Soetomo / FK UNAIR" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Kota & Negara *</label>
              <input type="text" name="location" class="form-control form-control-sm" placeholder="Contoh: Surabaya, Jawa Timur, Indonesia" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Durasi Program & Skema Pendanaan</label>
              <input type="text" name="funding_info" class="form-control form-control-sm" placeholder="Contoh: 12 Bulan (Fully Funded / Gaji Spesialis)">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary">Batas Waktu Pendaftaran (Deadline)</label>
              <input type="date" name="deadline" class="form-control form-control-sm">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold text-secondary">Uraian Ringkas & Kualifikasi yang Dibutuhkan</label>
              <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Sebutkan deskripsi tugas, syarat spesialisasi, dan kontak panitia seleksi..."></textarea>
            </div>
          </div>
        </div>

        <div class="modal-footer bg-light py-2.5 px-4 d-flex justify-content-between">
          <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-4 shadow-xs">
            <i class="bi bi-cloud-upload-fill me-1"></i> Ajukan ke Dewan Kredensial INI
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- Page Specific JavaScript for Dynamic Filtering & Applying -->
<script>
function openApplyModal(title, institution) {
  document.getElementById('applyPositionTitle').value = title;
  document.getElementById('applyInstitution').value = institution;
  var applyModal = new bootstrap.Modal(document.getElementById('applyFellowshipModal'));
  applyModal.show();
}

function closeModalAndApply(detailModalId, title, institution) {
  var detailModalEl = document.getElementById(detailModalId);
  var detailModalInstance = bootstrap.Modal.getInstance(detailModalEl);
  if (detailModalInstance) {
    detailModalInstance.hide();
  }
  setTimeout(function() {
    openApplyModal(title, institution);
  }, 350);
}

function switchMainTab(tabKey) {
  if (tabKey === 'applications') {
    var btn = document.getElementById('tab-applications-btn');
    if (btn) btn.click();
  } else if (tabKey === 'vacancies') {
    var btn = document.getElementById('tab-vacancies-btn');
    if (btn) btn.click();
  }
}

function filterCareerListings() {
  var searchVal = (document.getElementById('careerSearchInput').value || '').toLowerCase().trim();
  var typeVal = document.getElementById('careerTypeSelect').value;
  var locationVal = document.getElementById('careerLocationSelect').value;
  
  var cards = document.querySelectorAll('.career-item-card');
  var matchCount = 0;

  cards.forEach(function(card) {
    var title = card.getAttribute('data-title') || '';
    var institution = card.getAttribute('data-institution') || '';
    var type = card.getAttribute('data-type') || '';
    var location = card.getAttribute('data-location') || '';
    var dept = card.getAttribute('data-department') || '';

    var matchesSearch = !searchVal || title.indexOf(searchVal) !== -1 || institution.indexOf(searchVal) !== -1 || dept.toLowerCase().indexOf(searchVal) !== -1;
    var matchesType = (typeVal === 'all') || (type === typeVal);
    var matchesLocation = (locationVal === 'all') || (location.indexOf(locationVal) !== -1);

    if (matchesSearch && matchesType && matchesLocation) {
      card.style.display = '';
      matchCount++;
    } else {
      card.style.display = 'none';
    }
  });

  var noFoundEl = document.getElementById('noCareersFound');
  if (noFoundEl) {
    if (matchCount === 0) {
      noFoundEl.classList.remove('d-none');
    } else {
      noFoundEl.classList.add('d-none');
    }
  }
}

function filterByDept(deptName, btnEl) {
  document.querySelectorAll('.dept-filter-btn').forEach(function(b) {
    b.classList.remove('active');
  });
  if (btnEl) btnEl.classList.add('active');

  var cards = document.querySelectorAll('.career-item-card');
  var matchCount = 0;

  cards.forEach(function(card) {
    var dept = card.getAttribute('data-department') || '';
    if (deptName === 'all' || dept.indexOf(deptName) !== -1) {
      card.style.display = '';
      matchCount++;
    } else {
      card.style.display = 'none';
    }
  });

  var noFoundEl = document.getElementById('noCareersFound');
  if (noFoundEl) {
    if (matchCount === 0) {
      noFoundEl.classList.remove('d-none');
    } else {
      noFoundEl.classList.add('d-none');
    }
  }
}

function resetCareerFilters() {
  document.getElementById('careerSearchInput').value = '';
  document.getElementById('careerTypeSelect').value = 'all';
  document.getElementById('careerLocationSelect').value = 'all';
  document.querySelectorAll('.dept-filter-btn').forEach(function(b) {
    b.classList.remove('active');
  });
  var firstDeptBtn = document.querySelector('.dept-filter-btn[data-dept="all"]');
  if (firstDeptBtn) firstDeptBtn.classList.add('active');

  document.querySelectorAll('.career-item-card').forEach(function(card) {
    card.style.display = '';
  });
  var noFoundEl = document.getElementById('noCareersFound');
  if (noFoundEl) noFoundEl.classList.add('d-none');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
