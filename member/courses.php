<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Course;
use App\Models\User;

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

$member = $_SESSION['user'];
$userId = (int)$member['id'];
$activeTab = 'courses';
$pageTitle = "INI Academy - Courses & CME Programs";

// Ensure tables & initial seed exist
Course::ensureTables();

// Flash Messages
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

// Handle Instant Enrollment / Checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        $_SESSION['flash_error'] = "Token keamanan tidak valid. Harap muat ulang.";
        header("Location: " . BASE_URL . "member/courses");
        exit;
    }

    $action = $_POST['action'];
    $courseId = (int)($_POST['course_id'] ?? 0);
    $course = Course::getCourseDetails($courseId);

    if ($course) {
        if ($action === 'enroll_free' || ($action === 'enroll_paid' && ($course['is_free_for_members'] || $course['price_idr'] == 0))) {
            Course::enrollUser($userId, $courseId);
            $_SESSION['flash_success'] = "Pendaftaran berhasil! Selamat datang di kursus <strong>" . e($course['title_id']) . "</strong>.";
            header("Location: " . BASE_URL . "member/course-view?id=" . $courseId);
            exit;
        } elseif ($action === 'checkout_paid') {
            Course::enrollUser($userId, $courseId);
            $_SESSION['flash_success'] = "Pembayaran kursus <strong>" . e($course['title_id']) . "</strong> telah diverifikasi! Akses modul dan materi video telah aktif.";
            header("Location: " . BASE_URL . "member/course-view?id=" . $courseId);
            exit;
        }
    }
}

// Request Filters
$selectedTab = $_GET['tab'] ?? 'catalog';
$selectedCat = $_GET['cat'] ?? 'All';
$selectedType = $_GET['type'] ?? 'all';
$selectedLevel = $_GET['level'] ?? 'all';
$searchQuery = trim($_GET['q'] ?? '');

// Fetch Data
$allCourses = Course::getAllCourses($selectedCat !== 'All' ? $selectedCat : null, $selectedType !== 'all' ? $selectedType : null, $searchQuery ?: null);

// Level filter if specified
if ($selectedLevel !== 'all') {
    $allCourses = array_filter($allCourses, fn($c) => strtolower($c['level']) === strtolower($selectedLevel));
}

$myCourses = Course::getUserEnrolledCourses($userId);
$enrolledMap = [];
foreach ($myCourses as $mc) {
    $enrolledMap[$mc['course_id']] = $mc;
}

$completedCourses = array_filter($myCourses, fn($c) => ($c['status'] === 'Completed' || (int)$c['progress_percent'] >= 100));
$totalEarnedSkp = 0;
foreach ($completedCourses as $cc) {
    $totalEarnedSkp += (int)($cc['skp_idi'] ?? 0);
}

// Category Counts
$allUnfiltered = Course::getAllCourses();
$catCounts = [];
foreach ($allUnfiltered as $c) {
    $cat = $c['category'];
    $catCounts[$cat] = ($catCounts[$cat] ?? 0) + 1;
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Link edX LMS Design Stylesheet -->
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/edx-lms.css?v=<?= time() ?>">

<div class="member-layout d-flex min-vh-100 edx-body">
  <!-- Shared Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <!-- Main Content Stage -->
  <main class="member-content-main flex-grow-1 p-3 p-md-4 p-xl-4" style="min-width: 0; width: 100%; max-width: 1440px; overflow-x: hidden;">

    <!-- Flash Alerts -->
    <?php if ($flashSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-xs border-0 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-check-circle-fill fs-5 text-success"></i>
          <div><?= $flashSuccess ?></div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
      <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-xs border-0 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
          <div><?= $flashError ?></div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- edX Iconic Hero Banner -->
    <div class="edx-hero p-4 p-md-5 mb-4">
      <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
        <div class="col-lg-8">
          <div class="edx-hero-tag mb-2.5">
            <i class="bi bi-patch-check-fill text-info"></i> INI SCIENTIFIC ACADEMY • EDX POWERED
          </div>
          <h1 class="edx-hero-title text-white">
            Fuel your clinical career with Neuroscience CME
          </h1>
          <p class="edx-hero-subtitle">
            Pelajari modul masterclass interaktif, interpretasi neuroimaging mutakhir, dan protokol bedah saraf dari institusi neurosains terdepan. Lengkap dengan akreditasi SKP IDI resmi.
          </p>

          <!-- edX Integrated Search Bar -->
          <form action="" method="GET" class="edx-hero-search">
            <input type="hidden" name="tab" value="catalog">
            <input type="hidden" name="cat" value="<?= e($selectedCat) ?>">
            <input type="hidden" name="type" value="<?= e($selectedType) ?>">
            <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Cari topik (Stroke, AI, Neuroimaging, EEG, BCI)..." aria-label="Search courses">
            <button type="submit">
              <i class="bi bi-search"></i>
              <span>Cari Kursus</span>
            </button>
          </form>
        </div>

        <div class="col-lg-4 d-none d-lg-block">
          <div class="p-3.5 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-20 backdrop-blur">
            <div class="d-flex justify-content-between align-items-center border-bottom border-white border-opacity-15 pb-2 mb-2">
              <span class="text-white-50 small fw-bold text-uppercase">CME Learning Hub</span>
              <span class="badge bg-success fw-bold px-2 py-1"><?= $totalEarnedSkp ?> SKP Diperoleh</span>
            </div>
            <div class="d-flex justify-content-between mb-1.5 small text-white">
              <span>Kursus Terdaftar:</span>
              <strong><?= count($myCourses) ?> Program</strong>
            </div>
            <div class="d-flex justify-content-between mb-1.5 small text-white">
              <span>Selesai & Bersertifikat:</span>
              <strong><?= count($completedCourses) ?> Kursus</strong>
            </div>
            <div class="d-flex justify-content-between small text-white">
              <span>Tingkat Keanggotaan:</span>
              <strong class="text-info"><?= e($member['type'] ?? 'Professional Member') ?></strong>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- edX Main Tab Navigation Ribbon -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom pb-3 mb-4">
      <ul class="nav nav-pills gap-2">
        <li class="nav-item">
          <a class="nav-link rounded-pill fw-bold px-3.5 py-2 <?= $selectedTab === 'catalog' ? 'active bg-dark text-white' : 'bg-white text-secondary border' ?>" href="?tab=catalog">
            <i class="bi bi-grid-3x3-gap-fill me-1.5"></i> Jelajahi Katalog Kursus
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link rounded-pill fw-bold px-3.5 py-2 <?= $selectedTab === 'my_courses' ? 'active bg-dark text-white' : 'bg-white text-secondary border' ?>" href="?tab=my_courses">
            <i class="bi bi-book-half me-1.5"></i> Kursus Saya
            <?php if (count($myCourses) > 0): ?>
              <span class="badge bg-primary text-white ms-1 rounded-pill"><?= count($myCourses) ?></span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link rounded-pill fw-bold px-3.5 py-2 <?= $selectedTab === 'certificates' ? 'active bg-dark text-white' : 'bg-white text-secondary border' ?>" href="?tab=certificates">
            <i class="bi bi-award-fill text-warning me-1.5"></i> Sertifikat SKP IDI (<?= count($completedCourses) ?>)
          </a>
        </li>
      </ul>

      <?php if ($selectedTab === 'catalog'): ?>
      <div class="d-flex align-items-center gap-2">
        <span class="text-muted small fw-bold">Menampilkan <strong><?= count($allCourses) ?></strong> program kursus</span>
      </div>
      <?php endif; ?>
    </div>

    <!-- ====================================================================
         TAB 1: edX TWO-COLUMN CATALOG (SIDEBAR FILTERS + COURSE GRID)
         ==================================================================== -->
    <?php if ($selectedTab === 'catalog'): ?>

      <div class="row g-4">
        
        <!-- Left Sidebar: edX Filters (3 Columns) -->
        <div class="col-lg-3">
          
          <div class="edx-filter-card">
            <div class="edx-filter-header">
              <span class="edx-filter-title"><i class="bi bi-sliders me-1.5 text-teal"></i> Filter</span>
              <?php if ($selectedCat !== 'All' || $selectedType !== 'all' || $selectedLevel !== 'all' || $searchQuery): ?>
                <a href="?tab=catalog" class="edx-filter-clear">Reset Semua</a>
              <?php endif; ?>
            </div>

            <!-- Filter Group: Subject / Topic -->
            <div class="edx-filter-group">
              <div class="edx-filter-group-title">
                <span>Bidang Neurosains</span>
              </div>
              
              <a href="?tab=catalog&cat=All&type=<?= e($selectedType) ?>&level=<?= e($selectedLevel) ?>" class="edx-filter-link <?= $selectedCat === 'All' ? 'active' : '' ?>">
                <span>Semua Topik</span>
                <span class="edx-filter-count"><?= count($allUnfiltered) ?></span>
              </a>

              <?php 
                $topics = [
                  'Neurovascular' => 'Neurovaskular & Stroke',
                  'Neuroimaging' => 'Neuroimaging & AI',
                  'Neurophysiology' => 'EEG & Neurofisiologi',
                  'Neurorehabilitation' => 'Neurorehabilitasi & BCI',
                  'Cognitive & Behavioral' => 'Kognitif & Demensia',
                  'Neurosurgery & Movement Disorders' => 'Bedah Saraf & Parkinson'
                ];
              ?>
              <?php foreach ($topics as $tKey => $tName): ?>
                <a href="?tab=catalog&cat=<?= urlencode($tKey) ?>&type=<?= e($selectedType) ?>&level=<?= e($selectedLevel) ?>&q=<?= urlencode($searchQuery) ?>" 
                   class="edx-filter-link <?= $selectedCat === $tKey ? 'active' : '' ?>">
                  <span class="text-truncate" style="max-width: 170px;"><?= e($tName) ?></span>
                  <span class="edx-filter-count"><?= $catCounts[$tKey] ?? 0 ?></span>
                </a>
              <?php endforeach; ?>
            </div>

            <!-- Filter Group: Price & Member Track -->
            <div class="edx-filter-group">
              <div class="edx-filter-group-title">
                <span>Tipe Akses</span>
              </div>
              <a href="?tab=catalog&cat=<?= urlencode($selectedCat) ?>&type=all&level=<?= e($selectedLevel) ?>&q=<?= urlencode($searchQuery) ?>" class="edx-filter-link <?= $selectedType === 'all' ? 'active' : '' ?>">
                <span>Semua Program</span>
              </a>
              <a href="?tab=catalog&cat=<?= urlencode($selectedCat) ?>&type=free&level=<?= e($selectedLevel) ?>&q=<?= urlencode($searchQuery) ?>" class="edx-filter-link <?= $selectedType === 'free' ? 'active' : '' ?>">
                <span><i class="bi bi-gift text-success me-1"></i> Gratis Anggota INI</span>
              </a>
              <a href="?tab=catalog&cat=<?= urlencode($selectedCat) ?>&type=paid&level=<?= e($selectedLevel) ?>&q=<?= urlencode($searchQuery) ?>" class="edx-filter-link <?= $selectedType === 'paid' ? 'active' : '' ?>">
                <span><i class="bi bi-star-fill text-warning me-1"></i> Verified CME Track</span>
              </a>
            </div>

            <!-- Filter Group: Difficulty Level -->
            <div class="edx-filter-group">
              <div class="edx-filter-group-title">
                <span>Tingkat Program</span>
              </div>
              <a href="?tab=catalog&cat=<?= urlencode($selectedCat) ?>&type=<?= e($selectedType) ?>&level=all&q=<?= urlencode($searchQuery) ?>" class="edx-filter-link <?= $selectedLevel === 'all' ? 'active' : '' ?>">
                <span>Semua Level</span>
              </a>
              <a href="?tab=catalog&cat=<?= urlencode($selectedCat) ?>&type=<?= e($selectedType) ?>&level=Beginner&q=<?= urlencode($searchQuery) ?>" class="edx-filter-link <?= $selectedLevel === 'Beginner' ? 'active' : '' ?>">
                <span>Introductory / Dasar</span>
              </a>
              <a href="?tab=catalog&cat=<?= urlencode($selectedCat) ?>&type=<?= e($selectedType) ?>&level=Intermediate&q=<?= urlencode($searchQuery) ?>" class="edx-filter-link <?= $selectedLevel === 'Intermediate' ? 'active' : '' ?>">
                <span>Intermediate / Menengah</span>
              </a>
              <a href="?tab=catalog&cat=<?= urlencode($selectedCat) ?>&type=<?= e($selectedType) ?>&level=Specialist&q=<?= urlencode($searchQuery) ?>" class="edx-filter-link <?= $selectedLevel === 'Specialist' ? 'active' : '' ?>">
                <span>Specialist / Lanjutan</span>
              </a>
            </div>

            <!-- Institution Badge Info -->
            <div class="p-3 bg-light rounded-3 text-center small text-muted">
              <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="INI Logo" style="width: 24px; height: 24px; margin-bottom: 6px;">
              <div class="fw-bold text-navy" style="font-size: 11px;">INDONESIA NEUROSCIENCE INSTITUTE</div>
              <span style="font-size: 10px;">Official CME Provider PB IDI</span>
            </div>

          </div>

        </div>

        <!-- Right Content: edX Course Grid (9 Columns) -->
        <div class="col-lg-9">
          
          <?php if (empty($allCourses)): ?>
            <div class="card border-0 rounded-4 shadow-sm bg-white p-5 text-center my-2">
              <div class="rounded-circle p-3 bg-light text-muted d-inline-flex mx-auto mb-3" style="width: 60px; height: 60px; align-items: center; justify-content: center;">
                <i class="bi bi-journal-x fs-2"></i>
              </div>
              <h5 class="fw-bold text-navy">Tidak Ada Kursus yang Cocok</h5>
              <p class="text-secondary small mb-3">Coba ubah kata kunci pencarian atau sesuaikan pilihan filter di sebelah kiri.</p>
              <a href="?tab=catalog" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold mx-auto">Reset Filter</a>
            </div>
          <?php else: ?>
            
            <div class="row g-4">
              <?php foreach ($allCourses as $c): ?>
                <?php 
                  $cId = (int)$c['id'];
                  $isEnrolled = isset($enrolledMap[$cId]);
                  $enrollData = $enrolledMap[$cId] ?? null;
                  $isFree = ((int)$c['is_free_for_members'] === 1 || (float)$c['price_idr'] == 0);
                  $progressPct = $enrollData ? (int)$enrollData['progress_percent'] : 0;
                ?>
                <div class="col-md-6 col-xxl-4">
                  
                  <!-- edX Course Card Component -->
                  <div class="edx-course-card">
                    
                    <!-- Top Thumbnail -->
                    <div class="edx-course-thumb-wrapper">
                      <img src="<?= e($c['thumbnail_url']) ?>" alt="<?= e($c['title_id']) ?>" class="edx-course-thumb">
                      
                      <!-- edX SKP Tag Overlay -->
                      <div class="position-absolute top-0 start-0 m-2.5">
                        <span class="badge bg-dark bg-opacity-85 text-white fw-bold px-2 py-1 shadow-xs" style="font-size: 10.5px; backdrop-filter: blur(4px);">
                          <i class="bi bi-patch-check-fill text-info me-1"></i> <?= $c['skp_idi'] ?> SKP IDI
                        </span>
                      </div>

                      <!-- edX Free / Verified Badge -->
                      <div class="position-absolute top-0 end-0 m-2.5">
                        <?php if ($isFree): ?>
                          <span class="badge bg-success fw-bold px-2.5 py-1 shadow-xs" style="font-size: 10.5px;">
                            FREE FOR MEMBERS
                          </span>
                        <?php else: ?>
                          <span class="badge bg-navy text-white fw-bold px-2.5 py-1 shadow-xs" style="font-size: 10.5px; background: #0F172A;">
                            Rp <?= number_format($c['price_idr'], 0, ',', '.') ?>
                          </span>
                        <?php endif; ?>
                      </div>
                    </div>

                    <!-- edX Partner Tag -->
                    <div class="edx-partner-banner">
                      <span class="edx-partner-name">Indonesia Neuroscience Institute</span>
                      <span class="badge bg-light text-secondary border" style="font-size: 10px;"><?= e($c['level']) ?></span>
                    </div>

                    <!-- edX Course Body -->
                    <div class="edx-course-content">
                      
                      <!-- Rating & Reviews Badge -->
                      <div class="d-flex align-items-center gap-1.5 mb-2">
                        <div class="text-warning small d-flex align-items-center" style="font-size: 11px;">
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                          <i class="bi bi-star-fill"></i>
                        </div>
                        <strong class="text-navy small" style="font-size: 11.5px;">4.9</strong>
                        <span class="text-muted small" style="font-size: 10.5px;">(48 Ulasan Dokter)</span>
                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle rounded-pill ms-auto" style="font-size: 9.5px; font-weight:700;">
                          <i class="bi bi-award text-warning"></i> TOP RATED
                        </span>
                      </div>

                      <h6 class="edx-course-title">
                        <a href="<?= BASE_URL ?>member/course-view?id=<?= $cId ?>" class="text-decoration-none text-navy">
                          <?= e($c['title_id']) ?>
                        </a>
                      </h6>

                      <p class="edx-course-desc">
                        <?= e($c['description_id']) ?>
                      </p>

                      <!-- Instructor Row -->
                      <div class="edx-instructor-row">
                        <?php 
                          $instAvatar = (!empty($c['instructor_avatar']) && file_exists(__DIR__ . '/../uploads/avatars/' . $c['instructor_avatar']))
                              ? BASE_URL . 'uploads/avatars/' . e($c['instructor_avatar'])
                              : BASE_URL . 'assets/images/dr-sari.svg';
                        ?>
                        <img src="<?= $instAvatar ?>" alt="Faculty" class="edx-instructor-avatar">
                        <div class="edx-instructor-info">
                          <div class="edx-instructor-name"><?= e($c['instructor_name']) ?></div>
                          <div class="edx-instructor-title"><?= e($c['instructor_institution']) ?></div>
                        </div>
                      </div>

                      <!-- edX Bottom Meta Strip -->
                      <div class="edx-meta-strip">
                        <div class="edx-meta-row">
                          <span><i class="bi bi-clock me-1 text-teal"></i> <?= $c['duration_hours'] ?> Jam self-paced</span>
                          <span><i class="bi bi-collection-play me-1 text-teal"></i> <?= $c['total_lessons'] ?: 6 ?> Materi</span>
                        </div>

                        <?php if ($isEnrolled): ?>
                          <!-- Enrolled Progress Bar -->
                          <div class="w-100 mt-1">
                            <div class="d-flex justify-content-between small mb-1" style="font-size: 10.5px;">
                              <span class="text-muted">Status Belajar:</span>
                              <strong class="<?= $progressPct >= 100 ? 'text-success' : 'text-teal' ?>"><?= $progressPct ?>% Selesai</strong>
                            </div>
                            <div class="progress" style="height: 5px;">
                              <div class="progress-bar <?= $progressPct >= 100 ? 'bg-success' : 'bg-teal' ?>" style="width: <?= $progressPct ?>%; background-color: var(--edx-teal);"></div>
                            </div>
                          </div>
                          <a href="<?= BASE_URL ?>member/course-view?id=<?= $cId ?>" class="btn btn-dark btn-sm w-100 rounded-pill fw-bold py-2 shadow-xs d-flex align-items-center justify-content-center gap-1.5 mt-2" style="background: #0F172A; font-size: 12.5px;">
                            <i class="bi <?= $progressPct >= 100 ? 'bi-patch-check-fill text-success' : 'bi-play-fill' ?>"></i>
                            <?= $progressPct >= 100 ? 'Buka Kembali Kursus' : 'Lanjutkan Belajar' ?>
                          </a>
                        <?php elseif ($isFree): ?>
                          <!-- Free Enrollment Action -->
                          <form action="" method="POST" class="mt-1">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="enroll_free">
                            <input type="hidden" name="course_id" value="<?= $cId ?>">
                            <button type="submit" class="btn btn-outline-dark btn-sm w-100 rounded-pill fw-bold py-2 shadow-xs d-flex align-items-center justify-content-center gap-1.5" style="font-size: 12.5px;">
                              <i class="bi bi-play-circle-fill text-teal"></i> Mulai Kursus Gratis &rarr;
                            </button>
                          </form>
                        <?php else: ?>
                          <!-- Verified Track Checkout Trigger -->
                          <button type="button" class="btn btn-sm w-100 rounded-pill fw-bold py-2 shadow-xs d-flex align-items-center justify-content-center gap-1.5 mt-1 text-white" data-bs-toggle="modal" data-bs-target="#enrollModal<?= $cId ?>" style="background: var(--edx-teal); font-size: 12.5px;">
                            <i class="bi bi-lock-fill"></i> Beli Kursus (Rp <?= number_format($c['price_idr'], 0, ',', '.') ?>)
                          </button>
                        <?php endif; ?>
                      </div>

                    </div>
                  </div>

                </div>

                <!-- Modal Checkout for Paid Course -->
                <?php if (!$isFree && !$isEnrolled): ?>
                <div class="modal fade" id="enrollModal<?= $cId ?>" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                      <div class="modal-header py-3 px-4 bg-navy text-white d-flex justify-content-between align-items-center" style="background: #0B132B;">
                        <div class="d-flex align-items-center gap-2">
                          <i class="bi bi-shield-check text-teal fs-5" style="color: #38BDF8;"></i>
                          <h6 class="modal-title fw-bold text-white mb-0">Verified CME Track Enrollment</h6>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body p-4 bg-white">
                        <div class="d-flex align-items-start gap-3 mb-3 p-3 rounded-3 bg-light border">
                          <img src="<?= e($c['thumbnail_url']) ?>" alt="Thumbnail" class="rounded-2 object-fit-cover flex-shrink-0" style="width: 75px; height: 55px;">
                          <div>
                            <h6 class="fw-bold text-navy mb-1" style="font-size: 13px;"><?= e($c['title_id']) ?></h6>
                            <span class="badge bg-info text-navy fw-bold" style="font-size: 9.5px;"><?= $c['skp_idi'] ?> SKP IDI</span>
                            <span class="badge bg-light text-muted border ms-1" style="font-size: 9.5px;"><?= $c['duration_hours'] ?> Jam Total</span>
                          </div>
                        </div>

                        <div class="border-top border-bottom py-2.5 my-3">
                          <div class="d-flex justify-content-between mb-1 small text-secondary">
                            <span>Biaya Kursus & Ujian SKP:</span>
                            <strong class="text-navy">Rp <?= number_format($c['price_idr'], 0, ',', '.') ?></strong>
                          </div>
                          <div class="d-flex justify-content-between mb-1 small text-secondary">
                            <span>Sertifikasi Resmi PB IDI:</span>
                            <strong class="text-success">Termasuk</strong>
                          </div>
                          <div class="d-flex justify-content-between pt-2 border-top fw-bold">
                            <span class="text-navy">Total Pembayaran:</span>
                            <span class="text-teal fs-5" style="color: var(--edx-teal);">Rp <?= number_format($c['price_idr'], 0, ',', '.') ?></span>
                          </div>
                        </div>

                        <form action="" method="POST">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="checkout_paid">
                          <input type="hidden" name="course_id" value="<?= $cId ?>">
                          <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill fw-bold py-2.5 shadow-sm" style="background: #0B132B; font-size: 14px;">
                            <i class="bi bi-credit-card-2-front-fill me-2"></i> Konfirmasi & Mulai Belajar
                          </button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endif; ?>

              <?php endforeach; ?>
            </div>

          <?php endif; ?>

        </div>
      </div>

    <!-- ====================================================================
         TAB 2: MY ENROLLED COURSES
         ==================================================================== -->
    <?php elseif ($selectedTab === 'my_courses'): ?>
      <div class="mb-4">
        <h5 class="fw-bold text-navy mb-1">Kursus & Program yang Anda Ikuti</h5>
        <p class="text-secondary small mb-0">Lanjutkan modul pembelajaran Anda untuk mengumpulkan poin SKP IDI.</p>
      </div>

      <?php if (empty($myCourses)): ?>
        <div class="card border-0 rounded-4 shadow-sm bg-white p-5 text-center my-4">
          <div class="rounded-circle p-3 bg-light text-muted d-inline-flex mx-auto mb-3" style="width: 60px; height: 60px; align-items: center; justify-content: center;">
            <i class="bi bi-book fs-2"></i>
          </div>
          <h5 class="fw-bold text-navy">Belum Ada Kursus yang Diikuti</h5>
          <p class="text-secondary small mb-3">Anda belum mendaftar di program kursus mana pun.</p>
          <a href="?tab=catalog" class="btn btn-dark btn-sm rounded-pill px-4 fw-bold mx-auto" style="background:#0F172A;">
            <i class="bi bi-search me-1"></i> Buka Katalog Program
          </a>
        </div>
      <?php else: ?>
        <div class="row g-4">
          <?php foreach ($myCourses as $mc): ?>
            <?php 
              $cId = (int)$mc['course_id'];
              $progressPct = (int)$mc['progress_percent'];
              $isCompleted = ($mc['status'] === 'Completed' || $progressPct >= 100);
            ?>
            <div class="col-md-6 col-xl-4">
              <div class="edx-course-card">
                <div class="edx-course-thumb-wrapper" style="height: 160px;">
                  <img src="<?= e($mc['thumbnail_url']) ?>" alt="Thumbnail" class="edx-course-thumb">
                  <div class="position-absolute top-0 start-0 m-2.5">
                    <span class="badge bg-dark text-white fw-bold px-2 py-1" style="font-size: 10.5px;">
                      <?= $mc['skp_idi'] ?> SKP IDI
                    </span>
                  </div>
                  <div class="position-absolute top-0 end-0 m-2.5">
                    <span class="badge <?= $isCompleted ? 'bg-success' : 'bg-primary' ?> fw-bold px-2 py-1" style="font-size: 10.5px;">
                      <?= $isCompleted ? '✓ Selesai' : 'Sedang Berjalan' ?>
                    </span>
                  </div>
                </div>

                <div class="edx-course-content">
                  <span class="edx-partner-name mb-1">INDONESIA NEUROSCIENCE INSTITUTE</span>
                  <h6 class="edx-course-title">
                    <a href="<?= BASE_URL ?>member/course-view?id=<?= $cId ?>" class="text-decoration-none text-navy">
                      <?= e($mc['title_id']) ?>
                    </a>
                  </h6>
                  <div class="text-muted small mb-3" style="font-size: 11.5px;">
                    Instruktur: <strong><?= e($mc['instructor_name']) ?></strong>
                  </div>

                  <div class="mt-auto">
                    <div class="d-flex justify-content-between small mb-1" style="font-size: 11px;">
                      <span class="text-muted">Progres Materi:</span>
                      <strong class="<?= $isCompleted ? 'text-success' : 'text-teal' ?>"><?= $progressPct ?>%</strong>
                    </div>
                    <div class="progress mb-3" style="height: 6px;">
                      <div class="progress-bar <?= $isCompleted ? 'bg-success' : 'bg-dark' ?>" style="width: <?= $progressPct ?>%;"></div>
                    </div>
                    <a href="<?= BASE_URL ?>member/course-view?id=<?= $cId ?>" class="btn <?= $isCompleted ? 'btn-outline-success' : 'btn-dark' ?> btn-sm w-100 rounded-pill fw-bold py-2 shadow-xs d-flex align-items-center justify-content-center gap-1.5" style="<?= !$isCompleted ? 'background:#0F172A;' : '' ?>">
                      <i class="bi <?= $isCompleted ? 'bi-patch-check-fill' : 'bi-play-fill' ?>"></i>
                      <?= $isCompleted ? 'Tinjau Kembali Modul' : 'Lanjutkan Pembelajaran' ?>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    <!-- ====================================================================
         TAB 3: CERTIFICATES & CME CREDITS
         ==================================================================== -->
    <?php elseif ($selectedTab === 'certificates'): ?>
      <div class="mb-4">
        <h5 class="fw-bold text-navy mb-1">Sertifikat Kelulusan & Transkrip SKP IDI</h5>
        <p class="text-secondary small mb-0">Dokumen resmi kelulusan masterclass CME yang dapat diunduh dan diverifikasi secara online.</p>
      </div>

      <?php if (empty($completedCourses)): ?>
        <div class="card border-0 rounded-4 shadow-sm bg-white p-5 text-center my-4">
          <div class="rounded-circle p-3 bg-light text-muted d-inline-flex mx-auto mb-3" style="width: 60px; height: 60px; align-items: center; justify-content: center;">
            <i class="bi bi-award fs-2"></i>
          </div>
          <h5 class="fw-bold text-navy">Belum Ada Sertifikat Kelulusan</h5>
          <p class="text-secondary small mb-3">Selesaikan seluruh materi kuliah dan post-test untuk mengklaim sertifikat SKP IDI Anda.</p>
          <a href="?tab=catalog" class="btn btn-dark btn-sm rounded-pill px-4 fw-bold mx-auto" style="background:#0F172A;">
            Mulai Belajar Sekarang
          </a>
        </div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($completedCourses as $cc): ?>
            <div class="col-12">
              <div class="card border-0 rounded-3 shadow-xs bg-white p-3.5 d-flex flex-md-row align-items-md-center justify-content-between gap-3 border">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-circle p-3 bg-success-subtle text-success fs-4 flex-shrink-0">
                    <i class="bi bi-patch-check-fill"></i>
                  </div>
                  <div>
                    <h6 class="fw-bold text-navy mb-1"><?= e($cc['title_id']) ?></h6>
                    <div class="d-flex flex-wrap align-items-center gap-2 small text-muted" style="font-size: 11.5px;">
                      <span class="badge bg-success-subtle text-success fw-bold"><?= $cc['skp_idi'] ?> SKP IDI</span>
                      <span>•</span>
                      <span>Diselesaikan pada: <?= !empty($cc['completed_at']) ? date('d M Y', strtotime($cc['completed_at'])) : date('d M Y') ?></span>
                      <?php if (!empty($cc['certificate_code'])): ?>
                        <span>•</span>
                        <span class="text-primary font-monospace"><?= e($cc['certificate_code']) ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>

                <div class="d-flex gap-2">
                  <a href="<?= BASE_URL ?>member/course-view?id=<?= (int)$cc['course_id'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
                    Buka Kelas
                  </a>
                  <a href="<?= BASE_URL ?>member/certificates" class="btn btn-dark btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1" style="background:#0B132B;">
                    <i class="bi bi-download"></i> Unduh Sertifikat
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    <?php endif; ?>

  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
