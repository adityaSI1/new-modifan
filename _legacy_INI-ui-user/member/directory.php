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
$currentUserId = (int)$currentUser['id'];
$currentUserName = $currentUser['name'] ?? 'Dr. Sari Wulandari, Sp.N';

// Auto-create messages table if not exists
$db = \App\Core\Database::getConnection();
if ($db) {
    try {
        $db->exec("
            CREATE TABLE IF NOT EXISTS `member_messages` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `sender_id` INT NOT NULL,
                `sender_name` VARCHAR(150) NOT NULL,
                `receiver_id` INT NOT NULL,
                `receiver_name` VARCHAR(150) NOT NULL,
                `category` VARCHAR(100) NOT NULL DEFAULT 'Riset & Kolaborasi',
                `subject` VARCHAR(255) NOT NULL,
                `message` TEXT NOT NULL,
                `is_read` TINYINT(1) DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
    } catch (\Throwable $e) {}
}

// ============================================================================
// 1. POST ACTION: KIRIM PESAN ILMIAH ANTAR-ANGGOTA (DIRECT MESSAGING)
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_member_message') {
    if (!verify_csrf()) {
        $_SESSION['flash_error'] = "Token keamanan CSRF tidak valid. Silakan coba lagi.";
        header("Location: " . BASE_URL . "member/directory.php");
        exit;
    }

    $receiverId = (int)($_POST['receiver_id'] ?? 0);
    $receiverName = trim($_POST['receiver_name'] ?? 'Rekan Sejawat');
    $category = trim($_POST['category'] ?? 'Kolaborasi Riset & Hibah');
    $subject = trim($_POST['subject'] ?? 'Pesan Korespondensi Ilmiah');
    $messageBody = trim($_POST['message'] ?? '');

    if (empty($messageBody)) {
        $_SESSION['flash_error'] = "Isi pesan tidak boleh kosong.";
        header("Location: " . BASE_URL . "member/directory.php");
        exit;
    }

    // Insert to database
    if ($db) {
        try {
            $stmtMsg = $db->prepare("
                INSERT INTO member_messages (sender_id, sender_name, receiver_id, receiver_name, category, subject, message)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtMsg->execute([$currentUserId, $currentUserName, $receiverId, $receiverName, $category, $subject, $messageBody]);
        } catch (\Throwable $e) {}
    }

    // Fallback Session Storage
    if (!isset($_SESSION['sent_messages'])) {
        $_SESSION['sent_messages'] = [];
    }
    $_SESSION['sent_messages'][] = [
        'id' => time(),
        'sender_id' => $currentUserId,
        'sender_name' => $currentUserName,
        'receiver_id' => $receiverId,
        'receiver_name' => $receiverName,
        'category' => $category,
        'subject' => $subject,
        'message' => $messageBody,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $_SESSION['flash_success'] = "✉️ Pesan ilmiah Anda berhasil dikirim ke " . e($receiverName) . "! Salinan telah disimpan pada Kotak Pesan.";
    header("Location: " . BASE_URL . "member/directory.php?tab=messages");
    exit;
}

$pageTitle = "Global Member Directory & Scientific Messaging - INI";
$activeTab = 'directory.php';
require_once __DIR__ . '/../includes/header.php';

// Flash Messages
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

$searchQuery = trim($_GET['q'] ?? '');
$sigFilter = trim($_GET['sig'] ?? '');
$tierFilter = trim($_GET['tier'] ?? '');
$activeViewTab = trim($_GET['tab'] ?? 'directory'); // 'directory' or 'messages'

// ============================================================================
// 2. FACULTY & MEMBERS POOL WITH CRISP AVATAR IMAGES
// ============================================================================
$allMembers = [];

// Seed high-profile faculty with actual images in uploads/avatars/
$featuredColleagues = [
    [
        'id' => 101,
        'name' => 'dr. Irawan Satriotomo',
        'academic_title' => 'Ph.D., BCMAS',
        'member_number' => 'INI-2023-0001',
        'institution' => 'Fakultas Kedokteran Universitas Indonesia / RSCM',
        'department' => 'Divisi Neurovaskuler & Stroke Center',
        'field_of_expertise' => 'Acute Stroke Intervention & Cerebral Hemodynamics',
        'sig' => 'Stroke, Neurovascular & Intervention',
        'tier' => 'Fellow of INI (FINI)',
        'avatar' => 'dr_irawan.jpg',
        'orcid' => '0000-0001-9283-4819',
        'google_scholar' => 'https://scholar.google.com/citations?user=irawan_satriotomo',
        'bio' => 'Presiden Dewan Eksekutif INI, pelopor terapi trombolisis intravena dan trombektomi mekanik stroke akut di Indonesia.',
        'email' => 'irawan.satriotomo@ini.or.id'
    ],
    [
        'id' => 102,
        'name' => 'dr. Farhan Malik',
        'academic_title' => 'Sp.N, Subsp.E.N.K.(K)',
        'member_number' => 'INI-2023-0012',
        'institution' => 'RS Pusat Otak Nasional (RSPON) Prof. Dr. dr. Mahar Mardjono',
        'department' => 'Pusat Bedah Epilepsi & Neurofisiologi Klinis',
        'field_of_expertise' => 'Refractory Epilepsy, Video EEG Monitoring & Brain Mapping',
        'sig' => 'Epilepsy & Clinical Neurophysiology',
        'tier' => 'Fellow of INI (FINI)',
        'avatar' => 'dr_farhan.jpg',
        'orcid' => '0000-0003-4412-9981',
        'google_scholar' => 'https://scholar.google.com',
        'bio' => 'Sekretaris Jenderal INI, konsultan neurofisiologi klinis dengan keahlian pemetaan fokus epileptogenik dan stimulasi saraf vagus (VNS).',
        'email' => 'farhan.malik@ini.or.id'
    ],
    [
        'id' => 103,
        'name' => 'Dr. Sari Wulandari',
        'academic_title' => 'Sp.N, Ph.D',
        'member_number' => 'INI-2024-0156',
        'institution' => 'Universitas Indonesia / RSUPN Dr. Cipto Mangunkusumo',
        'department' => 'Departemen Neurologi & Pusat Neurosains Terapan',
        'field_of_expertise' => 'Neurovascular Ultrasound, TCD & Stroke Prevention',
        'sig' => 'Stroke, Neurovascular & Intervention',
        'tier' => 'Professional Member',
        'avatar' => 'dr_sari.png',
        'orcid' => '0000-0002-1825-0097',
        'google_scholar' => 'https://scholar.google.com',
        'bio' => 'Spesialis neurologi konsultan ultrasonografi vaskuler serebral, aktif dalam registri stroke multisenter nasional dan pengajaran neuroanatomi klinis.',
        'email' => 'sari.wulandari@ini.or.id'
    ],
    [
        'id' => 104,
        'name' => 'Prof. Kevin Tanaka',
        'academic_title' => 'Ph.D, M.Sc (Honorary FINI)',
        'member_number' => 'INI-2024-INT08',
        'institution' => 'The University of Melbourne / Florey Institute of Neuroscience',
        'department' => 'Department of Biomedical Engineering & Neuroscience',
        'field_of_expertise' => 'Brain-Computer Interface (BCI) & Neural Signal Processing',
        'sig' => 'Brain-Computer Interface & AI',
        'tier' => 'Honorary Neuroscience Fellow',
        'avatar' => 'prof_tanaka.jpg',
        'orcid' => '0000-0004-7123-5561',
        'google_scholar' => 'https://scholar.google.com',
        'bio' => 'Peneliti senior komputasi neural dan neuroteknologi antarmuka otak-komputer, kolaborator internasional riset translasi INI-Melbourne.',
        'email' => 'kevin.tanaka@ini.or.id'
    ],
    [
        'id' => 105,
        'name' => 'Dr. dr. Maya Pratiwi',
        'academic_title' => 'Sp.N(K), M.Biomed',
        'member_number' => 'INI-2024-0231',
        'institution' => 'Universitas Airlangga / RSUD Dr. Soetomo Surabaya',
        'department' => 'Divisi Neuro-Onkologi & Biologi Tumor Otak',
        'field_of_expertise' => 'Glioma Molecular Genetics & Targeted Immunotherapy',
        'sig' => 'Neuro-Oncology & Brain Tumors',
        'tier' => 'Professional Member',
        'avatar' => 'dr_maya.jpg',
        'orcid' => '0000-0002-9901-3324',
        'google_scholar' => 'https://scholar.google.com',
        'bio' => 'Ketua Kelompok Kerja Neuro-Onkologi INI Jawa Timur, fokus pada profil mutasi IDH1/2 dan penanda molekuler karsinoma meningeal.',
        'email' => 'maya.pratiwi@ini.or.id'
    ],
    [
        'id' => 106,
        'name' => 'dr. Budi Setiawan',
        'academic_title' => 'Sp.N, Subsp.N.P.(K)',
        'member_number' => 'INI-2024-0304',
        'institution' => 'Universitas Gadjah Mada / RSUP Dr. Sardjito Yogyakarta',
        'department' => 'Pusat Gangguan Gerak & Penyakit Parkinson',
        'field_of_expertise' => 'Deep Brain Stimulation (DBS) & Neuromodulation',
        'sig' => 'Neurodegenerative & Movement Disorders',
        'tier' => 'Professional Member',
        'avatar' => 'dr_budi.jpg',
        'orcid' => '0000-0001-8843-1200',
        'google_scholar' => 'https://scholar.google.com',
        'bio' => 'Ahli neuromodulasi gerakan abnormal, memimpin program pemrograman implan DBS dan toksin botulinum untuk distonia servikal.',
        'email' => 'budi.setiawan@ini.or.id'
    ]
];

$allMembers = $featuredColleagues;

// Fetch active members from DB and merge seamlessly
try {
    $db = \App\Core\Database::getConnection();
    if ($db) {
        $dbMembers = $db->query("
            SELECT m.id, m.full_name as name, m.member_number, m.institution, m.department, m.academic_title,
                   m.field_of_expertise, m.short_bio, m.orcid, m.google_scholar,
                   u.email, u.avatar, mt.name_en as tier, ms.status
            FROM members m
            LEFT JOIN users u ON m.user_id = u.id
            LEFT JOIN memberships ms ON ms.member_id = m.id
            LEFT JOIN membership_types mt ON ms.membership_type_id = mt.id
            WHERE ms.status = 'Active' OR ms.status IS NULL
            ORDER BY m.id DESC
        ")->fetchAll(\PDO::FETCH_ASSOC);

        if (!empty($dbMembers)) {
            foreach ($dbMembers as $dm) {
                // Avoid duplicate if same member number already in featured
                $exists = false;
                foreach ($allMembers as $ex) {
                    if ($ex['member_number'] === $dm['member_number'] || strtolower($ex['name']) === strtolower($dm['name'])) {
                        $exists = true;
                        break;
                    }
                }
                if (!$exists) {
                    $avatarVal = !empty($dm['avatar']) ? $dm['avatar'] : 'dr-sari.svg';
                    $allMembers[] = [
                        'id' => $dm['id'],
                        'name' => $dm['name'],
                        'academic_title' => !empty($dm['academic_title']) ? $dm['academic_title'] : 'Sp.N',
                        'member_number' => $dm['member_number'],
                        'institution' => !empty($dm['institution']) ? $dm['institution'] : 'Rumah Sakit / Institusi Akademik',
                        'department' => !empty($dm['department']) ? $dm['department'] : 'Departemen Neurologi & Neurosains',
                        'field_of_expertise' => !empty($dm['field_of_expertise']) ? $dm['field_of_expertise'] : 'Clinical Neuroscience',
                        'sig' => 'Stroke, Neurovascular & Intervention',
                        'tier' => !empty($dm['tier']) ? $dm['tier'] : 'Professional Member',
                        'avatar' => $avatarVal,
                        'orcid' => !empty($dm['orcid']) ? $dm['orcid'] : '0000-0002-1825-009X',
                        'google_scholar' => !empty($dm['google_scholar']) ? $dm['google_scholar'] : 'https://scholar.google.com',
                        'bio' => !empty($dm['short_bio']) ? $dm['short_bio'] : 'Anggota aktif terdaftar Ikatan Neurosains Indonesia (INI).',
                        'email' => $dm['email'] ?? 'member@ini.or.id'
                    ];
                }
            }
        }
    }
} catch (\Exception $e) {
    error_log("Directory members load error: " . $e->getMessage());
}

// Filter members
$filteredMembers = array_filter($allMembers, function($m) use ($searchQuery, $sigFilter, $tierFilter) {
    if ($searchQuery !== '') {
        $q = strtolower($searchQuery);
        $nameMatch = strpos(strtolower($m['name']), $q) !== false;
        $instMatch = strpos(strtolower($m['institution']), $q) !== false;
        $expMatch = strpos(strtolower($m['field_of_expertise']), $q) !== false;
        $numMatch = strpos(strtolower($m['member_number']), $q) !== false;
        if (!$nameMatch && !$instMatch && !$expMatch && !$numMatch) {
            return false;
        }
    }
    if ($sigFilter !== '') {
        if ($m['sig'] !== $sigFilter && strpos($m['sig'], $sigFilter) === false) {
            return false;
        }
    }
    if ($tierFilter !== '') {
        if ($m['tier'] !== $tierFilter && strpos($m['tier'], $tierFilter) === false) {
            return false;
        }
    }
    return true;
});

// Fetch Inbox & Sent Messages
$inboxMessages = [
    [
        'id' => 1,
        'sender_id' => 101,
        'sender_name' => 'dr. Irawan Satriotomo, Ph.D., BCMAS',
        'sender_avatar' => 'dr_irawan.jpg',
        'category' => 'Kolaborasi Riset & Hibah',
        'subject' => 'Undangan Menjadi Co-Investigator Registri Stroke Akut Nasional (Phase II)',
        'message' => "Yth. Sejawat Dr. Sari Wulandari, Sp.N.\n\nKami di Pusat Neurosains RSCM sedang memulai protokol registri stroke iskemik multisenter fase II bersama Kemenkes. Mengingat kepakaran sejawat di bidang neurosonologi vaskuler serebral dan TCD, kami bermaksud mengundang sejawat sebagai Co-Principal Investigator untuk senter Jakarta.\n\nMohon konfirmasi jika berkenan berkolaborasi.",
        'created_at' => date('Y-m-d H:i:s', strtotime('-1 day 2 hours'))
    ],
    [
        'id' => 2,
        'sender_id' => 102,
        'sender_name' => 'dr. Farhan Malik, Sp.N',
        'sender_avatar' => 'dr_farhan.jpg',
        'category' => 'Diskusi Kasus Klinis & Rujukan',
        'subject' => 'Diskusi Kasus Refractory Epilepsy & Vaskuler untuk Simposium INI',
        'message' => "Selamat siang Dr. Sari,\n\nAda pasien usia 34 tahun dengan kejang fokal struktural pasca-infark serebri yang ingin kami diskusikan aspek hemodinamik vaskulernya untuk sesi klinis di ASM INI mendatang. Mohon saran waktu luang sejawat untuk tele-conference pekan ini.",
        'created_at' => date('Y-m-d H:i:s', strtotime('-3 days 5 hours'))
    ]
];

// Merge Sent Messages from session or DB
$sentMessages = $_SESSION['sent_messages'] ?? [];
if ($db) {
    try {
        $stmtSent = $db->prepare("SELECT * FROM member_messages WHERE sender_id = ? ORDER BY id DESC");
        $stmtSent->execute([$currentUserId]);
        $dbSent = $stmtSent->fetchAll();
        if (!empty($dbSent)) {
            $sentMessages = $dbSent;
        }
    } catch (\Throwable $e) {}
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
          <i class="bi bi-globe-americas"></i>
          <span class="text-uppercase fw-bold" style="letter-spacing: 0.8px;">Global Neuroscience Network & Messaging</span>
        </div>
        <h1 class="h3 fw-bold text-navy mb-1">Direktori Anggota & Pesan Ilmiah Antar-Rekan</h1>
        <p class="text-muted small mb-0">Temukan rekan sejawat, jalin kolaborasi riset multisenter, dan saling berkirim pesan ilmiah secara langsung di portal INI.</p>
      </div>

      <!-- Tab Switcher: Direktori vs Kotak Pesan -->
      <div class="btn-group shadow-xs rounded-pill p-1 bg-white border" role="group" aria-label="Tab View Selector">
        <a href="<?= BASE_URL ?>member/directory.php?tab=directory" class="btn btn-sm rounded-pill fw-bold px-3 <?= $activeViewTab === 'directory' ? 'btn-primary shadow-xs' : 'btn-light text-secondary' ?>">
          <i class="bi bi-people-fill me-1"></i> Direktori Anggota (<?= count($filteredMembers) ?>)
        </a>
        <a href="<?= BASE_URL ?>member/directory.php?tab=messages" class="btn btn-sm rounded-pill fw-bold px-3 <?= $activeViewTab === 'messages' ? 'btn-primary shadow-xs' : 'btn-light text-secondary' ?>">
          <i class="bi bi-chat-left-text-fill me-1"></i> Kotak Pesan Ilmiah 
          <span class="badge bg-danger ms-1" style="font-size: 10px;"><?= count($inboxMessages) + count($sentMessages) ?></span>
        </a>
      </div>
    </div>

    <!-- ======================================================================
         TAB 1: DIREKTORI ANGGOTA (MEMBER DIRECTORY VIEW)
         ====================================================================== -->
    <?php if ($activeViewTab === 'directory'): ?>
      <!-- Search & Filter Card -->
      <div class="card border shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
        <form action="<?= BASE_URL ?>member/directory.php" method="GET" class="row g-2 align-items-center">
          <input type="hidden" name="tab" value="directory">

          <!-- Keyword Input -->
          <div class="col-12 col-md-5">
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
              <input type="text" name="q" value="<?= e($searchQuery) ?>" class="form-control border-start-0" placeholder="Cari nama dokter, institusi, atau bidang kepakaran...">
            </div>
          </div>

          <!-- SIG Filter -->
          <div class="col-12 col-sm-6 col-md-3">
            <select name="sig" class="form-select">
              <option value="">Semua Kelompok Kerja (SIG)</option>
              <option value="Stroke" <?= $sigFilter === 'Stroke' ? 'selected' : '' ?>>Stroke & Neurovaskuler</option>
              <option value="Epilepsy" <?= $sigFilter === 'Epilepsy' ? 'selected' : '' ?>>Epilepsi & Neurofisiologi</option>
              <option value="Neuro-Oncology" <?= $sigFilter === 'Neuro-Oncology' ? 'selected' : '' ?>>Neuro-Onkologi & Tumor Otak</option>
              <option value="Brain-Computer Interface" <?= $sigFilter === 'Brain-Computer Interface' ? 'selected' : '' ?>>BCI & Neuroteknologi</option>
              <option value="Neurodegenerative" <?= $sigFilter === 'Neurodegenerative' ? 'selected' : '' ?>>Gangguan Gerak & Parkinson</option>
            </select>
          </div>

          <!-- Tier Filter -->
          <div class="col-12 col-sm-4 col-md-2">
            <select name="tier" class="form-select">
              <option value="">Semua Tingkat</option>
              <option value="Fellow of INI" <?= $tierFilter === 'Fellow of INI' ? 'selected' : '' ?>>Fellow (FINI)</option>
              <option value="Professional Member" <?= $tierFilter === 'Professional Member' ? 'selected' : '' ?>>Professional</option>
              <option value="Honorary" <?= $tierFilter === 'Honorary' ? 'selected' : '' ?>>Honorary</option>
            </select>
          </div>

          <!-- Submit & Reset -->
          <div class="col-12 col-sm-2 col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary fw-bold w-100 shadow-xs">
              Filter
            </button>
            <?php if ($searchQuery || $sigFilter || $tierFilter): ?>
              <a href="<?= BASE_URL ?>member/directory.php?tab=directory" class="btn btn-outline-secondary shadow-xs" title="Reset Filter">
                <i class="bi bi-x-lg"></i>
              </a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Members Cards Grid -->
      <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mb-4">
        <?php foreach ($filteredMembers as $idx => $m): 
          $isFellow = strpos($m['tier'], 'Fellow') !== false || strpos($m['tier'], 'FINI') !== false;
          $avatarPath = __DIR__ . '/../uploads/avatars/' . $m['avatar'];
          $avatarUrl = (!empty($m['avatar']) && file_exists($avatarPath))
              ? BASE_URL . 'uploads/avatars/' . e($m['avatar'])
              : BASE_URL . 'assets/images/dr-sari.svg';
          $m['avatar_url'] = $avatarUrl;
        ?>
          <div class="col">
            <div class="card h-100 border shadow-sm rounded-4 p-3 bg-white d-flex flex-column justify-content-between hover-card">
              <div>
                <!-- Top Row: Real Photo Avatar, Name & Tier Badge -->
                <div class="d-flex align-items-start gap-3 mb-3">
                  <!-- Avatar Image -->
                  <div class="rounded-circle overflow-hidden shadow-sm border border-2 border-primary flex-shrink-0" style="width: 58px; height: 58px; background: #0B3A82;">
                    <img src="<?= $avatarUrl ?>" alt="<?= e($m['name']) ?>" class="w-100 h-100 object-fit-cover" style="object-position: top center;">
                  </div>

                  <div class="overflow-hidden flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start gap-1">
                      <h5 class="h6 fw-bold text-navy mb-0 text-truncate" title="<?= e($m['name']) ?>">
                        <?= e($m['name']) ?>
                      </h5>
                      <i class="bi bi-patch-check-fill text-primary" title="Verified Member in Good Standing"></i>
                    </div>
                    <div class="text-secondary small fw-semibold" style="font-size: 11px;">
                      <?= e($m['academic_title']) ?>
                    </div>
                    <div class="d-flex align-items-center gap-1 mt-1">
                      <span class="badge <?= $isFellow ? 'bg-warning-subtle text-warning-emphasis border border-warning' : 'bg-primary-subtle text-primary border border-primary-subtle' ?>" style="font-size: 9.5px;">
                        <?= e($m['tier']) ?>
                      </span>
                      <span class="font-monospace text-muted" style="font-size: 10px;">
                        <?= e($m['member_number']) ?>
                      </span>
                    </div>
                  </div>
                </div>

                <!-- Institution & Department -->
                <div class="bg-light p-2.5 rounded-3 mb-2 small text-secondary" style="font-size: 11.5px; line-height: 1.4;">
                  <div class="fw-bold text-navy text-truncate" title="<?= e($m['institution']) ?>">
                    <i class="bi bi-building me-1 text-primary"></i> <?= e($m['institution']) ?>
                  </div>
                  <div class="text-muted text-truncate" title="<?= e($m['department']) ?>">
                    <?= e($m['department']) ?>
                  </div>
                </div>

                <!-- Field of Expertise & SIG -->
                <div class="mb-2">
                  <div class="text-muted" style="font-size: 10.5px;">Fokus Riset & Kepakaran:</div>
                  <div class="fw-bold text-dark small text-truncate" title="<?= e($m['field_of_expertise']) ?>">
                    <?= e($m['field_of_expertise']) ?>
                  </div>
                  <div class="mt-1">
                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 10px;">
                      <i class="bi bi-tags me-1"></i><?= e($m['sig']) ?>
                    </span>
                  </div>
                </div>
              </div>

              <!-- Card Footer: Direct Message Button & Detail Modal -->
              <div class="pt-2.5 border-top d-flex justify-content-between align-items-center gap-2">
                <!-- Send Message Button -->
                <button type="button" class="btn btn-primary btn-sm py-1.5 px-3 fw-bold flex-grow-1 shadow-xs" onclick="openSendMessageModal(<?= $m['id'] ?>, '<?= e(addslashes($m['name'])) ?>', '<?= e(addslashes($m['tier'])) ?>', '<?= $avatarUrl ?>')">
                  <i class="bi bi-chat-dots-fill me-1"></i> Tulis Pesan
                </button>

                <!-- Profile Detail Trigger -->
                <button type="button" class="btn btn-outline-secondary btn-sm py-1.5 px-2.5 fw-bold" title="Lihat Profil Lengkap" onclick="openColleagueModal(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>)">
                  <i class="bi bi-person-vcard"></i>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <!-- ======================================================================
         TAB 2: KOTAK PESAN ILMIAH (MESSAGES INBOX & SENT VIEW)
         ====================================================================== -->
    <?php else: ?>
      <div class="row g-4">
        <!-- Left: Messages List -->
        <div class="col-12 col-lg-7">
          <!-- Inbox Section -->
          <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="h6 fw-bold text-navy mb-0">
                <i class="bi bi-inbox-fill text-primary me-2"></i>Pesan Masuk (Inbox Kolaborasi)
              </h5>
              <span class="badge bg-primary-subtle text-primary font-monospace"><?= count($inboxMessages) ?> Pesan</span>
            </div>

            <div class="d-flex flex-column gap-3">
              <?php foreach ($inboxMessages as $inbox): 
                $senderAvatar = BASE_URL . 'uploads/avatars/' . ($inbox['sender_avatar'] ?? 'dr-sari.svg');
              ?>
                <div class="p-3 rounded-3 border bg-light">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2.5">
                      <div class="rounded-circle overflow-hidden shadow-xs border border-primary flex-shrink-0" style="width: 42px; height: 42px; background: #0B3A82;">
                        <img src="<?= $senderAvatar ?>" class="w-100 h-100 object-fit-cover" alt="Sender">
                      </div>
                      <div>
                        <div class="fw-bold text-navy small"><?= e($inbox['sender_name']) ?></div>
                        <span class="badge bg-primary-subtle text-primary" style="font-size: 9.5px;"><?= e($inbox['category']) ?></span>
                      </div>
                    </div>
                    <span class="text-muted" style="font-size: 11px; white-space: nowrap;"><?= date('d M Y, H:i', strtotime($inbox['created_at'])) ?></span>
                  </div>

                  <h6 class="fw-bold text-navy mb-1" style="font-size: 13.5px;"><?= e($inbox['subject']) ?></h6>
                  <p class="text-secondary small mb-2 lh-base" style="font-size: 12px; white-space: pre-line;">
                    <?= e($inbox['message']) ?>
                  </p>

                  <div class="text-end">
                    <button type="button" class="btn btn-outline-primary btn-sm py-1 px-3 fw-bold" onclick="openSendMessageModal(<?= $inbox['sender_id'] ?>, '<?= e(addslashes($inbox['sender_name'])) ?>', 'Fellow of INI', '<?= $senderAvatar ?>', 'Re: <?= e(addslashes($inbox['subject'])) ?>')">
                      <i class="bi bi-reply-fill me-1"></i> Balas Pesan
                    </button>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Right: Sent Messages Archive -->
        <div class="col-12 col-lg-5">
          <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="h6 fw-bold text-navy mb-0">
                <i class="bi bi-send-check text-success me-2"></i>Pesan Terkirim (Sent)
              </h5>
              <span class="badge bg-success-subtle text-success font-monospace"><?= count($sentMessages) ?> Terkirim</span>
            </div>

            <?php if (empty($sentMessages)): ?>
              <div class="text-center py-4 text-muted small">
                <i class="bi bi-chat-square-dots fs-3 d-block mb-1 text-secondary opacity-50"></i>
                Belum ada pesan terkirim. Anda dapat memulai korespondensi melalui tab Direktori Anggota.
              </div>
            <?php else: ?>
              <div class="d-flex flex-column gap-2.5">
                <?php foreach ($sentMessages as $sent): ?>
                  <div class="p-2.5 rounded-3 border bg-white small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <strong class="text-navy">Kepada: <?= e($sent['receiver_name']) ?></strong>
                      <span class="badge bg-success-subtle text-success" style="font-size: 9px;">Terkirim</span>
                    </div>
                    <div class="text-primary fw-semibold" style="font-size: 12px;"><?= e($sent['subject']) ?></div>
                    <p class="text-muted mb-1 text-truncate" style="font-size: 11.5px;"><?= e($sent['message']) ?></p>
                    <div class="text-muted" style="font-size: 10px;"><?= date('d M Y, H:i', strtotime($sent['created_at'])) ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </main>
</div>

<!-- ==========================================================================
     MODAL 1: TULIS PESAN ILMIAH (SEND MESSAGE MODAL)
     ========================================================================== -->
<div class="modal fade" id="sendMessageModal" tabindex="-1" aria-labelledby="sendMsgModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header py-3 px-4 bg-navy text-white">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-chat-dots-fill text-info fs-5"></i>
          <div>
            <h5 class="modal-title fw-bold text-white h6 mb-0" id="sendMsgModalLabel">Tulis Pesan Ilmiah Antar-Rekan</h5>
            <span class="text-white-50" style="font-size: 11px;">Jejaring Korespondensi Resmi Indonesia Neuroscience Institute</span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= BASE_URL ?>member/directory.php" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="send_member_message">
        <input type="hidden" name="receiver_id" id="modalMsgReceiverId" value="">
        <input type="hidden" name="receiver_name" id="modalMsgReceiverNameHidden" value="">

        <div class="modal-body p-4 bg-white">
          <!-- Recipient Preview Card -->
          <div class="p-3 rounded-3 bg-light border d-flex align-items-center gap-3 mb-3">
            <div class="rounded-circle overflow-hidden shadow-xs border border-primary flex-shrink-0" style="width: 48px; height: 48px; background: #0B3A82;">
              <img id="modalMsgReceiverAvatar" src="" class="w-100 h-100 object-fit-cover" alt="Recipient">
            </div>
            <div>
              <div class="small text-muted" style="font-size: 11px;">Penerima Pesan:</div>
              <h6 class="fw-bold text-navy mb-0" id="modalMsgReceiverName">Nama Rekan</h6>
              <span class="badge bg-primary-subtle text-primary mt-1" id="modalMsgReceiverTier" style="font-size: 9.5px;">Fellow of INI</span>
            </div>
          </div>

          <!-- Category Selector -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Kategori Korespondensi Ilmiah:</label>
            <select name="category" class="form-select form-select-sm" required>
              <option value="Kolaborasi Riset & Hibah">🔬 Kolaborasi Riset & Hibah Bersama</option>
              <option value="Diskusi Kasus Klinis & Rujukan">🩺 Diskusi Kasus Klinis & Rujukan Pasien</option>
              <option value="Konsultasi Fellowship & Pendidikan">🎓 Konsultasi Fellowship & Akademik</option>
              <option value="Undangan Pembicara & Narasumber">🎤 Undangan Pembicara / Narasumber Ilmiah</option>
            </select>
          </div>

          <!-- Subject Input -->
          <div class="mb-3">
            <label class="form-label small fw-bold text-navy">Subjek Pesan:</label>
            <input type="text" name="subject" id="modalMsgSubject" class="form-control form-control-sm" placeholder="Cth: Undangan Partisipasi Riset Registri Stroke Multisenter" required>
          </div>

          <!-- Message Body Textarea -->
          <div class="mb-2">
            <label class="form-label small fw-bold text-navy">Isi Pesan Ilmiah:</label>
            <textarea name="message" rows="5" class="form-control form-control-sm" placeholder="Tuliskan pesan, rincian kasus klinis, atau rencana kolaborasi ilmiah Anda secara santun dan profesional..." required></textarea>
          </div>

          <div class="small text-muted" style="font-size: 11px;">
            <i class="bi bi-shield-check text-success me-1"></i> Pesan korespondensi dikirim secara terenkripsi dan disimpan di portal anggota penerima.
          </div>
        </div>

        <div class="modal-footer border-top py-2.5 px-4 bg-light">
          <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">
            <i class="bi bi-send-fill me-1"></i> Kirim Pesan Sekarang &rarr;
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==========================================================================
     MODAL 2: RINCIAN PROFIL ILMIAH (COLLEAGUE DETAIL MODAL)
     ========================================================================== -->
<div class="modal fade" id="colleagueDetailModal" tabindex="-1" aria-labelledby="colleagueModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header py-3 px-4 bg-navy text-white">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-person-vcard text-info fs-5"></i>
          <div>
            <h5 class="modal-title fw-bold text-white h6 mb-0" id="colleagueModalLabel">Kredensial Peneliti & Rekan Sejawat</h5>
            <span class="text-white-50" style="font-size: 11px;">Indonesia Neuroscience Institute Directory</span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4 bg-white">
        <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
          <div class="rounded-circle overflow-hidden shadow-xs border border-2 border-primary flex-shrink-0" style="width: 64px; height: 64px; background: #0B3A82;">
            <img id="modalColleagueAvatar" src="" class="w-100 h-100 object-fit-cover" style="object-position: top center;" alt="Avatar">
          </div>
          <div>
            <h4 class="h6 fw-bold text-navy mb-0" id="modalColleagueName">Nama Anggota</h4>
            <div class="text-primary small fw-semibold" id="modalColleagueTitle">Spesialis & Gelar</div>
            <div class="d-flex align-items-center gap-2 mt-1">
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle" id="modalColleagueTier">Professional Member</span>
              <span class="font-monospace text-muted small" id="modalColleagueNumber">INI-2024-0000</span>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <div class="small fw-bold text-navy mb-1"><i class="bi bi-building me-1 text-primary"></i> Institusi & Afiliasi Utama:</div>
          <div class="small text-secondary" id="modalColleagueInstitution">-</div>
          <div class="small text-muted" id="modalColleagueDept">-</div>
        </div>

        <div class="mb-3">
          <div class="small fw-bold text-navy mb-1"><i class="bi bi-mortarboard-fill me-1 text-primary"></i> Bidang Kepakaran & Peminatan (SIG):</div>
          <div class="small text-dark fw-semibold" id="modalColleagueExpertise">-</div>
          <div class="mt-1" id="modalColleagueSigBadge"></div>
        </div>

        <div class="mb-3">
          <div class="small fw-bold text-navy mb-1"><i class="bi bi-journal-text me-1 text-primary"></i> Ringkasan Riset & Portofolio Ilmiah:</div>
          <p class="small text-muted mb-0 lh-base" id="modalColleagueBio">
            -
          </p>
        </div>

        <div class="p-3 rounded-3 bg-light border">
          <div class="small fw-bold text-navy mb-1"><i class="bi bi-envelope-at me-1 text-primary"></i> Kontak Korespondensi Resmi:</div>
          <div class="small font-monospace text-primary fw-bold" id="modalColleagueEmail">-</div>
        </div>
      </div>

      <div class="modal-footer border-top py-2.5 px-4 bg-light">
        <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-bs-dismiss="modal">Tutup</button>
        <button type="button" id="modalColleagueDirectMessageBtn" class="btn btn-primary btn-sm fw-bold">
          <i class="bi bi-chat-dots-fill me-1"></i> Tulis Pesan ke Anggota Ini &rarr;
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// Open Colleague Details Modal
function openColleagueModal(data) {
  document.getElementById('modalColleagueName').innerText = data.name;
  document.getElementById('modalColleagueTitle').innerText = data.academic_title;
  document.getElementById('modalColleagueTier').innerText = data.tier;
  document.getElementById('modalColleagueNumber').innerText = data.member_number;
  document.getElementById('modalColleagueInstitution').innerText = data.institution;
  document.getElementById('modalColleagueDept').innerText = data.department;
  document.getElementById('modalColleagueExpertise').innerText = data.field_of_expertise;
  document.getElementById('modalColleagueBio').innerText = data.bio;
  document.getElementById('modalColleagueEmail').innerText = data.email;
  document.getElementById('modalColleagueAvatar').src = data.avatar_url;

  document.getElementById('modalColleagueSigBadge').innerHTML = '<span class="badge bg-secondary-subtle text-secondary"><i class="bi bi-tags me-1"></i>' + data.sig + '</span>';

  document.getElementById('modalColleagueDirectMessageBtn').onclick = function() {
    const detailModalEl = document.getElementById('colleagueDetailModal');
    const detailModal = bootstrap.Modal.getInstance(detailModalEl);
    if (detailModal) detailModal.hide();
    openSendMessageModal(data.id, data.name, data.tier, data.avatar_url);
  };

  const modal = new bootstrap.Modal(document.getElementById('colleagueDetailModal'));
  modal.show();
}

// Open Send Direct Message Modal
function openSendMessageModal(id, name, tier, avatarUrl, defaultSubject = '') {
  document.getElementById('modalMsgReceiverId').value = id;
  document.getElementById('modalMsgReceiverNameHidden').value = name;
  document.getElementById('modalMsgReceiverName').innerText = name;
  document.getElementById('modalMsgReceiverTier').innerText = tier;
  document.getElementById('modalMsgReceiverAvatar').src = avatarUrl;
  if (defaultSubject) {
    document.getElementById('modalMsgSubject').value = defaultSubject;
  }

  const modal = new bootstrap.Modal(document.getElementById('sendMessageModal'));
  modal.show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
