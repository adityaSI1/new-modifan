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

Course::ensureTables();

$courseId = (int)($_GET['id'] ?? 0);
$course = Course::getCourseDetails($courseId);

if (!$course) {
    header("Location: " . BASE_URL . "member/courses");
    exit;
}

$pageTitle = $course['title_id'] . " | INI edX Academy";

$enrollment = Course::getUserEnrollment($userId, $course['id']);
$isFree = ((int)$course['is_free_for_members'] === 1 || (float)$course['price_idr'] == 0);
$isEnrolled = ($enrollment !== null && $enrollment['status'] !== 'Cancelled');

if (!$isEnrolled && $isFree) {
    Course::enrollUser($userId, $course['id']);
    $enrollment = Course::getUserEnrollment($userId, $course['id']);
    $isEnrolled = true;
}

// Handle Lesson Completion POST / AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'track_watch_progress') {
        $lessonId = (int)($_POST['lesson_id'] ?? 0);
        $watchedSec = (int)($_POST['watched_seconds'] ?? 0);
        $lastPosSec = (int)($_POST['last_position_seconds'] ?? 0);
        $watchPct = (int)($_POST['watch_percent'] ?? 0);

        $res = Course::updateWatchProgress($userId, $course['id'], $lessonId, $watchedSec, $lastPosSec, $watchPct);
        header('Content-Type: application/json');
        echo json_encode($res);
        exit;
    }

    if ($action === 'complete_lesson') {
        $lessonId = (int)($_POST['lesson_id'] ?? 0);
        $res = Course::completeLesson($userId, $course['id'], $lessonId);
        
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode($res);
            exit;
        }

        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&lesson=" . $lessonId);
        exit;
    }

    if ($action === 'claim_cert') {
        $certData = Course::claimCertificate($userId, $course['id']);
        if ($certData) {
            $_SESSION['flash_success'] = "🎉 Selamat! Sertifikat kelulusan <strong>" . e($course['title_id']) . "</strong> berhasil diterbitkan dengan kode: <strong>" . e($certData['code']) . "</strong>";
            header("Location: " . BASE_URL . "member/certificates");
            exit;
        }
    }

    if ($action === 'submit_quiz') {
        $answers = $_POST['answers'] ?? [];
        $quizResult = Course::submitQuizAttempt($userId, $course['id'], $answers);
        
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode($quizResult);
            exit;
        }

        if ($quizResult['is_passed']) {
            $_SESSION['flash_success'] = "🎉 Selamat! Anda LULUS Post-Test Evaluasi SKP dengan nilai <strong>" . $quizResult['score_pct'] . "%</strong>. Silakan klaim sertifikat Anda.";
        } else {
            $_SESSION['flash_error'] = "Nilai Anda: <strong>" . $quizResult['score_pct'] . "%</strong> (Belum mencapai batas kelulusan 80%). Silakan pelajari kembali materi dan ulangi ujian.";
        }

        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=quiz");
        exit;
    }

    if ($action === 'post_discussion') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $tags = trim($_POST['tags'] ?? 'Kasus Klinis');
        $lessonId = (int)($_POST['lesson_id'] ?? 0);

        if (!empty($title) && !empty($content)) {
            Course::postDiscussion($userId, $course['id'], $lessonId ?: null, $title, $content, $tags);
            $_SESSION['flash_success'] = "Kasus klinis Anda berhasil dipublikasikan. Instruktur fakultas INI & rekan sejawat akan segera merespons.";
        }
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=forum");
        exit;
    }

    if ($action === 'post_reply') {
        $discId = (int)($_POST['discussion_id'] ?? 0);
        $replyText = trim($_POST['reply_text'] ?? '');
        $isInstructor = (($member['role_slug'] ?? '') === 'admin' || ($member['role'] ?? '') === 'Admin');

        if ($discId > 0 && !empty($replyText)) {
            Course::postDiscussionReply($userId, $discId, $replyText, $isInstructor);
            $_SESSION['flash_success'] = "Tanggapan klinis Anda berhasil dikirimkan.";
        }
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=forum");
        exit;
    }

    if ($action === 'upvote_discussion') {
        $discId = (int)($_POST['discussion_id'] ?? 0);
        if ($discId > 0) {
            Course::upvoteDiscussion($discId);
        }
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=forum");
        exit;
    }

    if ($action === 'submit_review') {
        $rating = (int)($_POST['rating'] ?? 5);
        $reviewText = trim($_POST['review_text'] ?? '');
        $clinicalRole = trim($_POST['clinical_role'] ?? 'Spesialis Saraf (Sp.N)');

        if (!empty($reviewText)) {
            Course::submitCourseReview($userId, $course['id'], $rating, $reviewText, $clinicalRole);
            $_SESSION['flash_success'] = "Terima kasih atas ulasan & testimoni Anda! Masukan Anda sangat berharga bagi peningkatan mutu kurikulum INI.";
        }
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=reviews");
        exit;
    }

    if ($action === 'download_handout') {
        $handoutId = (int)($_POST['handout_id'] ?? 0);
        if ($handoutId > 0) {
            Course::incrementHandoutDownload($handoutId);
        }
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
    }

    if ($action === 'submit_evaluation') {
        $evalData = [
            'rating_overall' => (int)($_POST['rating_overall'] ?? 5),
            'rating_faculty' => (int)($_POST['rating_faculty'] ?? 5),
            'rating_relevance' => (int)($_POST['rating_relevance'] ?? 5),
            'rating_objectives' => (int)($_POST['rating_objectives'] ?? 5),
            'clinical_practice_impact' => trim($_POST['clinical_practice_impact'] ?? 'Akan mengubah/meningkatkan protokol klinis di unit kerja'),
            'practice_change_plan' => trim($_POST['practice_change_plan'] ?? ''),
            'feedback_suggestions' => trim($_POST['feedback_suggestions'] ?? ''),
        ];
        Course::submitCourseEvaluation($userId, $course['id'], $evalData);
        $certData = Course::claimCertificate($userId, $course['id']);

        $_SESSION['flash_success'] = "🎉 Terima kasih! Evaluasi mutu standar ACCME/IDI berhasil dikirimkan. Sertifikat resmi SKP Anda telah diterbitkan.";
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=quiz");
        exit;
    }

    if ($action === 'save_note') {
        $lessonId = (int)($_POST['lesson_id'] ?? 0);
        $noteTitle = trim($_POST['note_title'] ?? 'Catatan Klinis');
        $noteText = trim($_POST['note_text'] ?? '');
        $timestampSec = (int)($_POST['timestamp_seconds'] ?? 0);
        $isBookmark = !empty($_POST['is_bookmarked']) ? 1 : 0;

        if (!empty($noteText)) {
            Course::saveUserNote($userId, $course['id'], $lessonId ?: 1, $noteText, $timestampSec, $noteTitle, (bool)$isBookmark);
            $_SESSION['flash_success'] = "Catatan klinis dengan timestamp berhasil disimpan ke portofolio Anda.";
        }
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=notes_user");
        exit;
    }

    if ($action === 'delete_note') {
        $noteId = (int)($_POST['note_id'] ?? 0);
        if ($noteId > 0) {
            Course::deleteUserNote($userId, $noteId);
            $_SESSION['flash_success'] = "Catatan berhasil dihapus.";
        }
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&tab=notes_user");
        exit;
    }

    if ($action === 'toggle_bookmark') {
        $lessonId = (int)($_POST['lesson_id'] ?? 0);
        $bookmarked = false;
        if ($lessonId > 0) {
            $bookmarked = Course::toggleLessonBookmark($userId, $course['id'], $lessonId);
        }
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'is_bookmarked' => $bookmarked]);
            exit;
        }
        header("Location: " . BASE_URL . "member/course-view?id=" . $courseId . "&lesson=" . $lessonId);
        exit;
    }
}

// Load Quiz Data & User Attempt
$courseQuiz = Course::getCourseQuiz($course['id']);
$latestQuizAttempt = Course::getLatestQuizAttempt($userId, $course['id']);

// Load Course Handouts & Guidelines
$courseHandouts = Course::getCourseHandouts($course['id']);

// Load User ACCME/IDI Evaluation
$userEvaluation = Course::getUserCourseEvaluation($userId, $course['id']);

// Load Discussions & Clinical Case Q&A
$discussionFilter = $_GET['filter_disc'] ?? 'all';
$discussions = Course::getCourseDiscussions($course['id'], null, $discussionFilter);

// Load Reviews & Rating Stats
$reviews = Course::getCourseReviews($course['id']);
$ratingStats = Course::getCourseRatingStats($course['id']);

// Load Personal Notes
$userNotes = Course::getUserCourseNotes($userId, $course['id']);

$completedLessonIds = Course::getUserCompletedLessonIds($userId, $course['id']);
$allLessons = $course['all_lessons'] ?? [];

$requestedLessonId = (int)($_GET['lesson'] ?? 0);
$activeLesson = null;
if ($requestedLessonId > 0) {
    foreach ($allLessons as $ls) {
        if ((int)$ls['id'] === $requestedLessonId) {
            $activeLesson = $ls;
            break;
        }
    }
}
if (!$activeLesson && !empty($allLessons)) {
    foreach ($allLessons as $ls) {
        if (!in_array((int)$ls['id'], $completedLessonIds)) {
            $activeLesson = $ls;
            break;
        }
    }
    if (!$activeLesson) {
        $activeLesson = $allLessons[0];
    }
}

$isCurrentLessonBookmarked = $activeLesson ? Course::isLessonBookmarked($userId, (int)$activeLesson['id']) : false;

$currentLessonIndex = 0;
foreach ($allLessons as $idx => $ls) {
    if ($activeLesson && (int)$ls['id'] === (int)$activeLesson['id']) {
        $currentLessonIndex = $idx;
        break;
    }
}
$prevLesson = ($currentLessonIndex > 0) ? $allLessons[$currentLessonIndex - 1] : null;
$nextLesson = ($currentLessonIndex < count($allLessons) - 1) ? $allLessons[$currentLessonIndex + 1] : null;

$progressPercent = $enrollment ? (int)$enrollment['progress_percent'] : 0;
$isCourseCompleted = ($progressPercent >= 100 || (count($allLessons) > 0 && count($completedLessonIds) >= count($allLessons)));

$certCodeForCourse = !empty($enrollment['certificate_code']) 
    ? $enrollment['certificate_code'] 
    : ('INI-CME-' . date('Y') . '-' . sprintf('%04d', $userId) . '-' . sprintf('%02d', $courseId));

$verifyUrlForCourse = BASE_URL . 'verify?cert=' . urlencode($certCodeForCourse);
$viewCertUrlForCourse = BASE_URL . 'member/certificate-view.php?code=' . urlencode($certCodeForCourse);
$linkedInCourseUrl = \App\Models\Certificate::getLinkedInShareUrl([
    'title_id' => $course['title_id'] ?? ($course['title_en'] ?? 'INI CME Course'),
    'certificate_number' => $certCodeForCourse,
    'issue_date' => date('Y-m-d')
]);

// Load Live Watch-Time Progress & Anti-Skip States
$activeLessonProgress = $activeLesson ? Course::getLessonProgress($userId, (int)$activeLesson['id']) : ['watched_seconds' => 0, 'last_position_seconds' => 0, 'watch_percent' => 0, 'is_completed' => 0];
$isCurrentLessonDone = $activeLesson && in_array((int)$activeLesson['id'], $completedLessonIds);
$initialWatchPercent = $isCurrentLessonDone ? 100 : (int)($activeLessonProgress['watch_percent'] ?? 0);
$initialLastPosition = (int)($activeLessonProgress['last_position_seconds'] ?? 0);
$initialWatchedSeconds = (int)($activeLessonProgress['watched_seconds'] ?? 0);
$isWatchRequirementMet = ($initialWatchPercent >= 80 || $isCurrentLessonDone);

require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/edx-lms.css?v=<?= time() ?>">

<div class="member-layout d-flex min-vh-100 edx-body">
  <!-- Shared Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <!-- Main edX Classroom Stage -->
  <main class="member-content-main flex-grow-1 p-3 p-md-4 p-xl-4" style="min-width: 0; width: 100%; max-width: 1480px; overflow-x: hidden;">

    <!-- edX Top LMS Navigation Ribbon -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0" style="font-size: 12.5px;">
          <li class="breadcrumb-item"><a href="<?= BASE_URL ?>member/" class="text-decoration-none text-muted">Portal</a></li>
          <li class="breadcrumb-item"><a href="<?= BASE_URL ?>member/courses" class="text-decoration-none text-muted">INI Academy</a></li>
          <li class="breadcrumb-item active text-navy fw-bold text-truncate" style="max-width: 320px;" aria-current="page"><?= e($course['title_id']) ?></li>
        </ol>
      </nav>

      <a href="<?= BASE_URL ?>member/courses" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold shadow-xs" style="font-size: 12px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
      </a>
    </div>

    <!-- edX Course Header Banner -->
    <div class="edx-lms-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
      <div>
        <div class="d-flex align-items-center gap-2 mb-1.5">
          <span class="badge bg-info text-navy fw-bold px-2 py-0.5" style="font-size: 10.5px;">
            <?= $course['skp_idi'] ?> SKP IDI
          </span>
          <span class="text-white-50 small" style="font-size: 11.5px;">
            <?= e($course['category']) ?> • <?= e($course['level']) ?>
          </span>
        </div>
        <h4 class="fw-bold text-white mb-0"><?= e($course['title_id']) ?></h4>
      </div>

      <!-- Top Progress Widget -->
      <div class="p-2.5 px-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-15 text-lg-end" style="min-width: 200px;">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-1 small text-white">
          <span class="text-white-50">Progres Kursus:</span>
          <strong id="topProgressText"><?= $progressPercent ?>% Selesai</strong>
        </div>
        <div class="progress" style="height: 6px; background: rgba(255,255,255,0.2);">
          <div class="progress-bar <?= $isCourseCompleted ? 'bg-success' : 'bg-info' ?>" id="topProgressBar" style="width: <?= $progressPercent ?>%;"></div>
        </div>
      </div>
    </div>

    <!-- edX Sequence Unit Ribbon (Horizontal Unit Stepper) -->
    <div class="edx-unit-ribbon">
      <span class="text-muted small fw-bold text-uppercase me-2" style="font-size: 11px;">Unit Nav:</span>
      <?php foreach ($allLessons as $uIdx => $uLs): ?>
        <?php 
          $isUActive = $activeLesson && (int)$activeLesson['id'] === (int)$uLs['id'];
          $isUDone = in_array((int)$uLs['id'], $completedLessonIds);
        ?>
        <a href="?id=<?= $courseId ?>&lesson=<?= (int)$uLs['id'] ?>" class="edx-unit-step <?= $isUActive ? 'active' : '' ?> <?= $isUDone ? 'completed' : '' ?>" title="<?= e($uLs['title_id']) ?>">
          <?php if ($isUDone): ?>
            <i class="bi bi-check-circle-fill text-success"></i>
          <?php elseif ($isUActive): ?>
            <i class="bi bi-play-circle-fill text-info"></i>
          <?php else: ?>
            <i class="bi bi-file-earmark-play"></i>
          <?php endif; ?>
          <span>Unit <?= $uIdx + 1 ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Main Learning Grid -->
    <div class="row g-4">
      
      <!-- Left Column: Video & Lesson Stage (Primary Content) -->
      <div class="col-12 col-xl-8" style="min-width: 0;">
        
        <?php if ($isEnrolled || ($activeLesson && (int)$activeLesson['is_preview'] === 1)): ?>
          <!-- Video Frame & Anti-Skip Stage -->
          <div class="card border-0 rounded-4 shadow-sm bg-black overflow-hidden mb-2 position-relative" id="videoStageCard">
            <!-- Floating Resume & Anti-Skip Alert Toast -->
            <div id="videoNoticeToast" class="position-absolute top-0 start-50 translate-middle-x mt-3 px-3.5 py-2 rounded-pill shadow-lg bg-dark bg-opacity-95 text-white border border-info border-opacity-50 small d-none" style="z-index: 100; font-size: 12px; backdrop-filter: blur(8px); transition: all 0.3s ease;">
              <i class="bi bi-info-circle-fill text-info me-1" id="videoNoticeIcon"></i>
              <span id="videoNoticeText">Memuat validasi pemutaran...</span>
            </div>

            <div class="ratio ratio-16x9 position-relative bg-dark">
              <?php
                $rawVideoUrl = !empty($activeLesson['video_url']) ? $activeLesson['video_url'] : 'https://www.youtube.com/embed/dQw4w9WgXcQ';
                $delimiter = (strpos($rawVideoUrl, '?') !== false) ? '&' : '?';
                $iframeSrc = $rawVideoUrl . $delimiter . 'enablejsapi=1&origin=' . urlencode(BASE_URL);
              ?>
              <iframe 
                id="edxVideoIframe"
                src="<?= e($iframeSrc) ?>" 
                title="<?= e($activeLesson['title_id'] ?? 'Lesson Video') ?>" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen 
                class="w-100 h-100 border-0">
              </iframe>
            </div>
          </div>

          <!-- SKP IDI Compliance & Anti-Skip Watch-Time Bar -->
          <div class="card border-0 rounded-3 shadow-xs bg-white p-2.5 px-3 mb-3 border">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1.5">
              <div class="d-flex align-items-center gap-2">
                <span class="badge <?= $isWatchRequirementMet ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle' ?> rounded-pill px-2.5 py-1 fw-bold" id="watchComplianceBadge" style="font-size: 11px;">
                  <i class="bi <?= $isWatchRequirementMet ? 'bi-shield-fill-check' : 'bi-shield-fill-exclamation' ?>"></i>
                  <span id="watchComplianceBadgeText"><?= $isWatchRequirementMet ? 'Standar SKP IDI Terpenuhi (≥80%)' : 'Validasi Akreditasi SKP Aktif (Min. 80%)' ?></span>
                </span>
                <span class="text-muted small" style="font-size: 11px;" id="watchSecondsCounterText">
                  Waktu Simak: <strong class="text-navy" id="watchSecDisplay"><?= sprintf('%02d:%02d', floor($initialWatchedSeconds / 60), $initialWatchedSeconds % 60) ?></strong> / <?= (int)($activeLesson['duration_minutes'] ?? 15) ?>m
                </span>
              </div>
              <div class="small fw-bold font-monospace" id="watchPercentText" style="color: <?= $isWatchRequirementMet ? '#16A34A' : '#0B57D0' ?>; font-size: 12px;">
                <?= $initialWatchPercent ?>% Selesai
              </div>
            </div>

            <!-- Progress Track -->
            <div class="progress position-relative" style="height: 7px; background: #E2E8F0; border-radius: 6px;">
              <!-- 80% Marker Indicator -->
              <div class="position-absolute top-0 bottom-0" style="left: 80%; width: 2px; background: #EF4444; z-index: 2;" title="Batas Minimal 80% Kelulusan SKP"></div>
              <div class="progress-bar <?= $isWatchRequirementMet ? 'bg-success' : 'bg-primary' ?> progress-bar-striped progress-bar-animated" id="watchProgressBar" role="progressbar" style="width: <?= $initialWatchPercent ?>%;" aria-valuenow="<?= $initialWatchPercent ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>

          <!-- Unit Action Bar -->
          <div class="card border-0 rounded-3 shadow-xs bg-white p-3 mb-3 border">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
              <div>
                <span class="text-muted small text-uppercase fw-bold" style="font-size: 10.5px;">Sedang Dipelajari:</span>
                <h6 class="fw-bold text-navy mb-0 mt-0.5"><?= e($activeLesson['title_id'] ?? '') ?></h6>
              </div>

              <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Quick Bookmark Unit Button -->
                <form action="" method="POST" class="d-inline" onsubmit="handleToggleBookmark(event, this)">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="toggle_bookmark">
                  <input type="hidden" name="lesson_id" value="<?= (int)($activeLesson['id'] ?? 0) ?>">
                  <button type="submit" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1" id="btnBookmarkUnit" style="font-size: 12px;">
                    <i class="bi <?= $isCurrentLessonBookmarked ? 'bi-bookmark-fill text-warning' : 'bi-bookmark' ?>"></i>
                    <span><?= $isCurrentLessonBookmarked ? 'Tersimpan' : 'Bookmark Unit' ?></span>
                  </button>
                </form>

                <!-- Quick Take Note Button -->
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1" onclick="openNoteComposer()" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i>
                  <span>Catat Menit Ini</span>
                </button>

                <?php if ($prevLesson): ?>
                  <a href="?id=<?= $courseId ?>&lesson=<?= (int)$prevLesson['id'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold" style="font-size: 12px;">
                    <i class="bi bi-arrow-left"></i> Sebelumnya
                  </a>
                <?php endif; ?>

                <!-- Complete Button (Locked until >= 80% watched or already done) -->
                <?php if ($isCurrentLessonDone): ?>
                  <button type="button" 
                          class="btn btn-success btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5 text-white" 
                          id="btnCompleteLesson" 
                          disabled
                          style="font-size: 12px;">
                    <i class="bi bi-check-circle-fill" id="btnCompleteIcon"></i>
                    <span id="btnCompleteText">Telah Selesai</span>
                  </button>
                <?php elseif ($isWatchRequirementMet): ?>
                  <button type="button" 
                          class="btn btn-dark btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5 text-white" 
                          id="btnCompleteLesson" 
                          onclick="markCurrentLessonCompleted(<?= (int)($activeLesson['id'] ?? 0) ?>)"
                          style="background: #0B132B; font-size: 12px;">
                    <i class="bi bi-check2" id="btnCompleteIcon"></i>
                    <span id="btnCompleteText">Tandai Selesai & Lanjut</span>
                  </button>
                <?php else: ?>
                  <button type="button" 
                          class="btn btn-secondary btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5 text-white" 
                          id="btnCompleteLesson" 
                          onclick="markCurrentLessonCompleted(<?= (int)($activeLesson['id'] ?? 0) ?>)"
                          disabled
                          style="opacity: 0.8; cursor: not-allowed; font-size: 12px;"
                          title="Simak materi minimal 80% untuk membuka tombol kelulusan unit ini">
                    <i class="bi bi-hourglass-split" id="btnCompleteIcon"></i>
                    <span id="btnCompleteText">Simak Min. 80% (<span id="btnWatchPctText"><?= $initialWatchPercent ?>%</span>)</span>
                  </button>
                <?php endif; ?>

                <?php if ($nextLesson): ?>
                  <a href="?id=<?= $courseId ?>&lesson=<?= (int)$nextLesson['id'] ?>" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-bold" style="font-size: 12px;">
                    Berikutnya <i class="bi bi-arrow-right"></i>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- edX Tabbed Content (Notes, Handouts, Quiz, Discussion, Reviews, User Notes) -->
          <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden mb-4 border">
            <div class="card-header bg-white border-bottom p-3">
              <ul class="nav nav-tabs card-header-tabs gap-2 border-0 flex-nowrap overflow-x-auto pb-1" id="edxTabs" role="tablist">
                <li class="nav-item">
                  <button class="nav-link active fw-bold text-navy rounded-3 border-0 py-2 px-3 text-nowrap" id="tab-notes" data-bs-toggle="tab" data-bs-target="#content-notes" type="button" role="tab">
                    <i class="bi bi-journal-text me-1.5 text-teal"></i> Catatan & Tinjauan Klinis
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-bold text-navy rounded-3 border-0 py-2 px-3 text-nowrap" id="tab-docs" data-bs-toggle="tab" data-bs-target="#content-docs" type="button" role="tab">
                    <i class="bi bi-download me-1.5 text-success"></i> Handout Slide & PPK
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-bold text-navy rounded-3 border-0 py-2 px-3 text-nowrap" id="tab-quiz" data-bs-toggle="tab" data-bs-target="#content-quiz" type="button" role="tab">
                    <i class="bi bi-patch-question-fill me-1.5 text-warning"></i> Kuis Evaluasi SKP
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-bold text-navy rounded-3 border-0 py-2 px-3 position-relative text-nowrap" id="tab-forum" data-bs-toggle="tab" data-bs-target="#content-forum" type="button" role="tab">
                    <i class="bi bi-chat-square-quote-fill me-1.5 text-primary"></i> Forum Kasus & Q&A
                    <span class="badge bg-primary rounded-pill ms-1" style="font-size: 10px;"><?= count($discussions) ?></span>
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-bold text-navy rounded-3 border-0 py-2 px-3 position-relative text-nowrap" id="tab-reviews" data-bs-toggle="tab" data-bs-target="#content-reviews" type="button" role="tab">
                    <i class="bi bi-star-fill me-1.5 text-warning"></i> Rating & Testimoni
                    <span class="badge bg-warning text-dark rounded-pill ms-1" style="font-size: 10px; font-weight:700;">★ <?= $ratingStats['average'] ?></span>
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-bold text-navy rounded-3 border-0 py-2 px-3 position-relative text-nowrap" id="tab-notes-user" data-bs-toggle="tab" data-bs-target="#content-notes-user" type="button" role="tab">
                    <i class="bi bi-journal-bookmark-fill me-1.5 text-success"></i> Catatan & Bookmark Saya
                    <span class="badge bg-success rounded-pill ms-1" style="font-size: 10px;"><?= count($userNotes) ?></span>
                  </button>
                </li>
              </ul>
            </div>

            <div class="card-body p-4">
              <div class="tab-content" id="edxTabContent">
                <div class="tab-pane fade show active" id="content-notes" role="tabpanel">
                  <h6 class="fw-bold text-navy mb-3">Tinjauan Akademik & Evidence-Based Protocols</h6>
                  <div class="lh-lg text-secondary mb-4" style="font-size: 13.5px;">
                    <?= $activeLesson['content_html'] ?? '<p>Modul materi ini merangkum studi klinis multisenter dan rekomendasi tata laksana terkini.</p>' ?>
                  </div>
                  <div class="p-3 rounded-3 bg-light border">
                    <h6 class="fw-bold text-navy mb-1 small"><i class="bi bi-check-all text-teal me-1"></i> Ringkasan Bukti Ilmiah (Key Clinical Pearls):</h6>
                    <ul class="small text-secondary mb-0 ps-3">
                      <li>Penerapan protokol penanganan terstandar meningkatkan luaran fungsional (mRS 0-2).</li>
                      <li>Dokumentasikan evaluasi pra dan pasca intervensi untuk audit klinis P2KB.</li>
                    </ul>
                  </div>
                </div>

                <div class="tab-pane fade" id="content-docs" role="tabpanel">
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                    <div>
                      <h6 class="fw-bold text-navy mb-0"><i class="bi bi-file-earmark-arrow-down-fill text-success me-1.5"></i> Dokumen Klinis, Slide PPT & Panduan Praktik (PPK)</h6>
                      <span class="text-muted small" style="font-size: 11.5px;">Unduh materi presentasi instruktur, referensi konsensus nasional, dan protokol klinis resmi.</span>
                    </div>
                    <span class="badge bg-light text-navy border rounded-pill px-2.5 py-1" style="font-size: 11px;">
                      <?= count($courseHandouts) ?> Dokumen Tersedia
                    </span>
                  </div>

                  <?php if (empty($courseHandouts)): ?>
                    <div class="p-4 text-center bg-light rounded-4 border">
                      <i class="bi bi-folder2-open fs-2 text-muted d-block mb-1"></i>
                      <span class="text-secondary small">Belum ada dokumen tambahan untuk kursus ini.</span>
                    </div>
                  <?php else: ?>
                    <div class="d-flex flex-column gap-2.5">
                      <?php foreach ($courseHandouts as $hDoc): 
                        $ext = strtolower(pathinfo($hDoc['file_name'] ?? '', PATHINFO_EXTENSION));
                        $iconClass = 'bi-file-earmark-pdf-fill text-danger';
                        if (in_array($ext, ['ppt', 'pptx'])) {
                          $iconClass = 'bi-file-earmark-easel-fill text-warning';
                        } elseif (in_array($ext, ['doc', 'docx'])) {
                          $iconClass = 'bi-file-earmark-word-fill text-primary';
                        } elseif (in_array($ext, ['xls', 'xlsx'])) {
                          $iconClass = 'bi-file-earmark-excel-fill text-success';
                        }
                      ?>
                        <div class="p-3 rounded-3 border bg-white shadow-xs d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                          <div class="d-flex align-items-start gap-3">
                            <div class="fs-2 flex-shrink-0">
                              <i class="bi <?= $iconClass ?>"></i>
                            </div>
                            <div>
                              <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <strong class="text-navy small lh-base"><?= e($hDoc['title']) ?></strong>
                                <span class="badge bg-dark-subtle text-dark border rounded-pill text-uppercase px-2 py-0.5" style="font-size: 9.5px;">
                                  <?= e($hDoc['file_type']) ?>
                                </span>
                                <?php if (!empty($hDoc['file_size_mb']) && $hDoc['file_size_mb'] > 0): ?>
                                  <span class="text-muted small" style="font-size: 11px;">• <?= $hDoc['file_size_mb'] ?> MB</span>
                                <?php endif; ?>
                              </div>
                              <?php if (!empty($hDoc['description'])): ?>
                                <p class="text-secondary small mb-1 lh-base" style="font-size: 12px;"><?= e($hDoc['description']) ?></p>
                              <?php endif; ?>
                              <span class="text-muted" style="font-size: 10.5px;">
                                <i class="bi bi-download me-1 text-teal"></i> Telah diunduh <span id="handoutCount<?= $hDoc['id'] ?>"><?= (int)$hDoc['download_count'] ?></span> kali
                              </span>
                            </div>
                          </div>
                          <div class="flex-shrink-0 text-md-end">
                            <a href="<?= e($hDoc['file_path']) ?>" download="<?= e($hDoc['file_name']) ?>" onclick="trackHandoutDownload(<?= (int)$hDoc['id'] ?>)" class="btn btn-outline-success btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" style="font-size: 12px;">
                              <i class="bi bi-download"></i> Unduh Berkas
                            </a>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>

                <!-- Tab 3: Interactive Timed Post-Test & Medical Rationales -->
                <div class="tab-pane fade" id="content-quiz" role="tabpanel">
                  
                  <?php if ($latestQuizAttempt): ?>
                    <!-- Result & Comprehensive Medical Rationale Screen -->
                    <div class="card border-0 rounded-4 shadow-xs p-4 mb-4 <?= $latestQuizAttempt['is_passed'] ? 'bg-success-subtle border border-success-subtle' : 'bg-warning-subtle border border-warning-subtle' ?>">
                      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                          <div class="rounded-circle p-3 <?= $latestQuizAttempt['is_passed'] ? 'bg-success text-white' : 'bg-warning text-dark' ?> fs-3 flex-shrink-0">
                            <i class="bi <?= $latestQuizAttempt['is_passed'] ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
                          </div>
                          <div>
                            <div class="text-uppercase fw-bold small <?= $latestQuizAttempt['is_passed'] ? 'text-success-emphasis' : 'text-warning-emphasis' ?>" style="font-size: 11px;">
                              Status Hasil Post-Test: <?= $latestQuizAttempt['is_passed'] ? 'LULUS (MEMENUHI SYARAT SKP)' : 'BELUM MEMENUHI SYARAT (MIN. 80%)' ?>
                            </div>
                            <h4 class="fw-bold text-navy mb-0">Skor Ujian: <?= $latestQuizAttempt['score_pct'] ?>% (<?= $latestQuizAttempt['correct_answers'] ?>/<?= $latestQuizAttempt['total_questions'] ?> Benar)</h4>
                          </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 align-items-center">
                          <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-bold" onclick="startNewQuizAttempt()">
                            <i class="bi bi-arrow-repeat me-1"></i> Ulangi Ujian
                          </button>
                          <?php if ($latestQuizAttempt['is_passed']): ?>
                            <?php if (!empty($userEvaluation)): ?>
                              <a href="<?= $viewCertUrlForCourse ?>" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-xs d-inline-flex align-items-center gap-1">
                                <i class="bi bi-file-earmark-pdf-fill"></i> Lembar Sertifikat
                              </a>
                              <a href="<?= $linkedInCourseUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm text-white fw-bold rounded-pill px-3 d-inline-flex align-items-center gap-1" style="background: #0A66C2;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                  <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                                </svg>
                                <span>Add to LinkedIn</span>
                              </a>
                              <a href="<?= $verifyUrlForCourse ?>" target="_blank" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-qr-code me-1"></i> Verifikasi Publik
                              </a>
                            <?php else: ?>
                              <button type="button" class="btn btn-warning btn-sm rounded-pill px-3.5 py-2 fw-bold text-dark shadow-xs" data-bs-toggle="modal" data-bs-target="#modalCourseEvaluation">
                                <i class="bi bi-clipboard2-check-fill me-1"></i> Isi Survey Mutu & Terbitkan Sertifikat
                              </button>
                            <?php endif; ?>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>

                    <?php if ($latestQuizAttempt['is_passed'] && empty($userEvaluation)): ?>
                      <!-- Required Evaluation Prompt Banner -->
                      <div class="alert alert-warning border-0 rounded-4 shadow-sm p-3.5 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-2.5">
                          <i class="bi bi-clipboard-pulse fs-2 text-warning flex-shrink-0"></i>
                          <div>
                            <strong class="d-block text-navy small">Standar Mutu CME ACCME / PB IDI: Evaluasi Wajib Peserta</strong>
                            <span class="text-secondary small" style="font-size: 11.5px;">Sesuai regulasi akreditasi CME internasional, harap mengisi kuesioner evaluasi dampak klinis singkat (1 menit) sebelum sertifikat resmi diterbitkan.</span>
                          </div>
                        </div>
                        <button type="button" class="btn btn-dark btn-sm rounded-pill px-3.5 py-2 fw-bold text-white shadow-xs flex-shrink-0" style="background:#0B132B;" data-bs-toggle="modal" data-bs-target="#modalCourseEvaluation">
                          <i class="bi bi-pencil-square me-1 text-warning"></i> Isi Survey Evaluasi Sekarang
                        </button>
                      </div>
                    <?php endif; ?>

                    <!-- Question by Question Comprehensive Medical Breakdown -->
                    <h6 class="fw-bold text-navy mb-3"><i class="bi bi-journal-medical me-1.5 text-teal"></i> Pembahasan Medis Komprehensif & Rationale Ilmiah:</h6>
                    
                    <div class="d-flex flex-column gap-3 mb-4">
                      <?php foreach ($latestQuizAttempt['results'] as $qIdx => $res): ?>
                        <div class="card border rounded-3 p-3.5 <?= $res['is_correct'] ? 'bg-white border-success-subtle' : 'bg-white border-danger-subtle' ?> shadow-xs">
                          <div class="d-flex align-items-start gap-2.5 mb-2">
                            <span class="badge <?= $res['is_correct'] ? 'bg-success' : 'bg-danger' ?> rounded-pill px-2.5 py-1 flex-shrink-0" style="font-size: 11px;">
                              Soal <?= $qIdx + 1 ?>: <?= $res['is_correct'] ? 'Benar ✓' : 'Salah ✗' ?>
                            </span>
                            <strong class="text-navy small lh-base"><?= e($res['question_text']) ?></strong>
                          </div>

                          <div class="p-2.5 rounded-2 bg-light mb-2.5 small">
                            <div class="mb-1">
                              <span class="text-muted">Jawaban Anda:</span> 
                              <strong class="<?= $res['is_correct'] ? 'text-success' : 'text-danger' ?>">[<?= e($res['user_answer_key']) ?>] <?= e($res['user_answer_text'] ?: 'Tidak dijawab') ?></strong>
                            </div>
                            <?php if (!$res['is_correct']): ?>
                              <div>
                                <span class="text-muted">Kunci Jawaban Benar:</span> 
                                <strong class="text-success">[<?= e($res['correct_answer_key']) ?>] <?= e($res['correct_answer_text']) ?></strong>
                              </div>
                            <?php endif; ?>
                          </div>

                          <!-- Clinical Rationale Box -->
                          <div class="p-3 rounded-3 bg-primary-subtle bg-opacity-15 border border-primary-subtle">
                            <div class="fw-bold text-navy small mb-1">
                              <i class="bi bi-lightbulb-fill text-warning me-1"></i> Pembahasan Klinis (Clinical Pearls):
                            </div>
                            <p class="text-secondary small mb-2 lh-base">
                              <?= e($res['explanation_rationale']) ?>
                            </p>
                            <div class="text-muted" style="font-size: 11px;">
                              <i class="bi bi-book-half me-1 text-primary"></i> <strong>Rujukan Ilmiah:</strong> <?= e($res['reference_journal']) ?>
                            </div>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>

                  <?php endif; ?>

                  <!-- Live Interactive Quiz Box (Shown if no attempt yet or user clicks Retake) -->
                  <div id="interactiveQuizWrapper" style="<?= $latestQuizAttempt ? 'display:none;' : '' ?>">
                    
                    <!-- Quiz Header with Live Countdown Timer -->
                    <div class="card border-0 rounded-4 shadow-sm bg-navy text-white p-3.5 mb-4" style="background: #0B132B;">
                      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                          <div class="d-inline-flex align-items-center gap-1.5 badge bg-info text-navy fw-bold px-2.5 py-1 mb-1.5" style="font-size: 10.5px;">
                            <i class="bi bi-stopwatch-fill"></i> POST-TEST TERAKREDITASI PB IDI
                          </div>
                          <h5 class="fw-bold text-white mb-0"><?= e($courseQuiz['title_id'] ?? 'Post-Test Evaluasi Klinis') ?></h5>
                          <span class="text-white-50 small" style="font-size: 11.5px;">
                            Syarat Kelulusan: Min. <?= $courseQuiz['passing_score_pct'] ?? 80 ?>% • Waktu: <?= $courseQuiz['duration_minutes'] ?? 10 ?> Menit
                          </span>
                        </div>

                        <!-- Live Timer Clock -->
                        <div class="p-2.5 px-3.5 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-20 text-center flex-shrink-0">
                          <span class="text-white-50 small d-block" style="font-size: 10px; letter-spacing: 0.5px;">SISA WAKTU:</span>
                          <span class="font-monospace fw-bold fs-4 text-warning" id="examCountdownClock">10:00</span>
                        </div>
                      </div>
                    </div>

                    <!-- Quiz Form -->
                    <form id="postTestForm" method="POST" action="">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="submit_quiz">
                      
                      <div class="d-flex flex-column gap-4 mb-4">
                        <?php foreach ($courseQuiz['questions'] as $qIdx => $q): ?>
                          <div class="card border rounded-3 p-3.5 bg-white shadow-xs">
                            <div class="d-flex align-items-start gap-2.5 mb-3">
                              <span class="badge bg-navy text-white rounded-pill px-2.5 py-1 flex-shrink-0" style="background:#0F172A; font-size: 11.5px;">
                                Kasus <?= $qIdx + 1 ?>
                              </span>
                              <div class="fw-bold text-navy" style="font-size: 13.5px; line-height: 1.5;">
                                <?= e($q['question_text']) ?>
                              </div>
                            </div>

                            <div class="d-flex flex-column gap-2 ps-md-4">
                              <?php foreach ($q['options'] as $opt): ?>
                                <label class="border rounded-3 p-2.5 d-flex align-items-center gap-2.5 cursor-pointer hover-bg-light quiz-option-label" style="font-size: 13px;">
                                  <input type="radio" 
                                         name="answers[<?= (int)$q['id'] ?>]" 
                                         value="<?= e($opt['option_key']) ?>" 
                                         class="form-check-input mt-0 flex-shrink-0" 
                                         required>
                                  <div>
                                    <strong class="text-navy me-1">[<?= e($opt['option_key']) ?>]</strong>
                                    <span class="text-secondary"><?= e($opt['option_text']) ?></span>
                                  </div>
                                </label>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        <?php endforeach; ?>
                      </div>

                      <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 border">
                        <span class="text-muted small">Pastikan semua soal kasus klinis telah dijawab sebelum dikirim.</span>
                        <button type="submit" class="btn btn-dark btn-lg rounded-pill px-4 fw-bold shadow-sm" style="background: #0B132B; font-size: 14px;">
                          <i class="bi bi-send-check-fill me-1.5 text-teal"></i> Kirim Jawaban & Buka Pembahasan
                        </button>
                      </div>
                    </form>

                  </div>

                </div>

                <!-- 4. Forum Kasus Klinis & Q&A Instruktur Tab Pane -->
                <div class="tab-pane fade" id="content-forum" role="tabpanel">
                  
                  <!-- Forum Header & Post New Case Trigger -->
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-3 border-bottom">
                    <div>
                      <h5 class="fw-bold text-navy mb-1">
                        <i class="bi bi-chat-square-quote-fill text-primary me-2"></i>Forum Kasus Klinis & Tanya Instruktur
                      </h5>
                      <p class="text-secondary small mb-0">
                        Ruang konsultasi kasus klinis, pertukaran pengalaman terapeutik (*second opinion*), dan bimbingan langsung bersama fakultas ahli INI.
                      </p>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3.5 py-2 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" data-bs-toggle="collapse" data-bs-target="#collapseNewCase">
                      <i class="bi bi-plus-circle-fill"></i> Tulis Kasus / Pertanyaan Baru
                    </button>
                  </div>

                  <!-- New Clinical Case Submission Form (Collapsible) -->
                  <div class="collapse mb-4" id="collapseNewCase">
                    <div class="card border rounded-4 p-4 shadow-sm bg-light">
                      <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <i class="bi bi-pencil-square text-primary fs-5"></i>
                        <h6 class="fw-bold text-navy mb-0">Ajukan Kasus Pasien atau Pertanyaan Klinis</h6>
                      </div>

                      <div class="alert alert-info py-2 px-3 small d-flex align-items-center gap-2 mb-3 rounded-3" style="font-size: 11.5px;">
                        <i class="bi bi-shield-lock-fill fs-5 text-primary flex-shrink-0"></i>
                        <div>
                          <strong>Etika Kerahasiaan Medis:</strong> Mohon anonimkan data identitas pasien (gunakan inisial/usia/jenis kelamin tanpa nama lengkap atau NIK/No RM).
                        </div>
                      </div>

                      <form action="" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="post_discussion">

                        <div class="row g-3">
                          <div class="col-12">
                            <label class="form-label small fw-bold text-navy">Judul Pertanyaan / Ringkasan Kasus *</label>
                            <input type="text" name="title" class="form-control rounded-3" placeholder="Contoh: Dilema Trombektomi Mekanik pada Pasien Onset 12 Jam dengan ASPECTS 7" required>
                          </div>

                          <div class="col-md-6">
                            <label class="form-label small fw-bold text-navy">Terkait Unit / Topik Modul (Opsional)</label>
                            <select name="lesson_id" class="form-select rounded-3">
                              <option value="">-- Terkait Keseluruhan Kursus --</option>
                              <?php foreach ($allLessons as $lsItem): ?>
                                <option value="<?= (int)$lsItem['id'] ?>" <?= ($activeLesson && (int)$activeLesson['id'] === (int)$lsItem['id']) ? 'selected' : '' ?>>
                                  <?= e($lsItem['title_id']) ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>

                          <div class="col-md-6">
                            <label class="form-label small fw-bold text-navy">Kategori / Tag Kasus</label>
                            <input type="text" name="tags" class="form-control rounded-3" value="#KasusAkut, #Neuroimaging, #Farmakoterapi" placeholder="#KasusAkut, #Trombolisis, #DilemaEtis">
                          </div>

                          <div class="col-12">
                            <label class="form-label small fw-bold text-navy">Deskripsi Kasus Klinis, Kronologi, & Dilema Terapi *</label>
                            <textarea name="content" rows="4" class="form-control rounded-3" placeholder="Jelaskan anamnesis singkat, skor NIHSS, temuan pencitraan (CT/MRI), komorbiditas, dan aspek klinis spesifik yang ingin dikonsultasikan dengan instruktur..." required></textarea>
                          </div>

                          <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="collapse" data-bs-target="#collapseNewCase">
                              Batal
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-xs">
                              <i class="bi bi-send-fill me-1"></i> Publikasikan Kasus ke Forum
                            </button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>

                  <!-- Filter Pills & Search Status -->
                  <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                    <span class="small fw-bold text-muted me-1">Filter Diskusi:</span>
                    <a href="?id=<?= $courseId ?>&tab=forum&filter_disc=all" class="btn btn-sm rounded-pill px-3 fw-bold <?= ($discussionFilter === 'all') ? 'btn-navy text-white' : 'btn-outline-secondary bg-white' ?>" style="<?= ($discussionFilter === 'all') ? 'background:#0B132B;' : '' ?> font-size: 11.5px;">
                      Semua Kasus (<?= count($discussions) ?>)
                    </a>
                    <a href="?id=<?= $courseId ?>&tab=forum&filter_disc=answered" class="btn btn-sm rounded-pill px-3 fw-bold <?= ($discussionFilter === 'answered') ? 'btn-success text-white' : 'btn-outline-success bg-white' ?>" style="font-size: 11.5px;">
                      <i class="bi bi-patch-check-fill me-1"></i> Dijawab Instruktur PB IDI
                    </a>
                  </div>

                  <!-- Discussion Thread Cards List -->
                  <?php if (empty($discussions)): ?>
                    <div class="text-center py-5 bg-light rounded-4 border">
                      <i class="bi bi-chat-square-text fs-1 text-muted d-block mb-2"></i>
                      <h6 class="fw-bold text-navy mb-1">Belum Ada Kasus Klinis yang Diajukan</h6>
                      <p class="text-muted small mb-3">Jadilah yang pertama mengajukan kasus klinis atau pertanyaan terkait modul ini.</p>
                      <button type="button" class="btn btn-primary btn-sm rounded-pill px-3.5 fw-bold" data-bs-toggle="collapse" data-bs-target="#collapseNewCase">
                        <i class="bi bi-plus-circle me-1"></i> Ajukan Kasus Pertama
                      </button>
                    </div>
                  <?php else: ?>
                    <div class="d-flex flex-column gap-3.5">
                      <?php foreach ($discussions as $disc): 
                        $avatarInitial = mb_strtoupper(mb_substr($disc['author_name'] ?? 'D', 0, 1));
                        $hasInstructorReply = ((int)$disc['is_instructor_answered'] === 1);
                        $replyCount = count($disc['replies'] ?? []);
                        $tagsList = array_filter(array_map('trim', explode(',', $disc['tags'] ?? '')));
                      ?>
                        <div class="card border rounded-4 p-3.5 bg-white shadow-xs <?= $hasInstructorReply ? 'border-primary-subtle' : '' ?>">
                          
                          <!-- Thread Author & Metadata Header -->
                          <div class="d-flex justify-content-between align-items-start gap-2 mb-2.5">
                            <div class="d-flex align-items-center gap-2.5">
                              <div class="rounded-circle bg-navy text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 14px; background: linear-gradient(135deg, #092E66, #1868CB);">
                                <?= e($avatarInitial) ?>
                              </div>
                              <div>
                                <div class="fw-bold text-navy small mb-0 d-flex align-items-center gap-1.5 flex-wrap">
                                  <span><?= e($disc['author_name']) ?></span>
                                  <?php if (!empty($disc['author_member_number'])): ?>
                                    <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">NPA: <?= e($disc['author_member_number']) ?></span>
                                  <?php endif; ?>
                                </div>
                                <div class="text-muted" style="font-size: 11px;">
                                  <?= e($disc['author_institution'] ?: 'Spesialis Saraf / Anggota INI') ?> &bull; <?= date('d M Y, H:i', strtotime($disc['created_at'])) ?>
                                </div>
                              </div>
                            </div>

                            <?php if ($hasInstructorReply): ?>
                              <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1" style="font-size: 10.5px;">
                                <i class="bi bi-patch-check-fill"></i> Dijawab Instruktur
                              </span>
                            <?php endif; ?>
                          </div>

                          <!-- Thread Title & Clinical Case Content -->
                          <div class="ps-md-5">
                            <h6 class="fw-bold text-navy mb-1.5" style="font-size: 14.5px;">
                              <?= e($disc['title']) ?>
                            </h6>
                            <p class="text-secondary small mb-2.5 lh-base" style="font-size: 13px;">
                              <?= nl2br(e($disc['content'])) ?>
                            </p>

                            <!-- Tags & Associated Unit -->
                            <div class="d-flex flex-wrap align-items-center gap-1.5 mb-3">
                              <?php if (!empty($disc['lesson_title'])): ?>
                                <span class="badge bg-light text-navy border rounded-pill px-2.5 py-1" style="font-size: 10.5px;">
                                  <i class="bi bi-book me-1 text-primary"></i> <?= e($disc['lesson_title']) ?>
                                </span>
                              <?php endif; ?>

                              <?php foreach ($tagsList as $tag): ?>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-0.5" style="font-size: 10.5px;">
                                  <?= e($tag) ?>
                                </span>
                              <?php endforeach; ?>
                            </div>

                            <!-- Thread Action Bar: Upvote & Reply Toggle -->
                            <div class="d-flex align-items-center gap-2 pb-2.5 border-bottom">
                              <form action="" method="POST" class="d-inline" onsubmit="handleUpvote(event, this)">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="upvote_discussion">
                                <input type="hidden" name="discussion_id" value="<?= (int)$disc['id'] ?>">
                                <button type="submit" class="btn btn-light btn-sm border rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1.5 text-navy fw-bold" style="font-size: 11.5px;">
                                  <i class="bi bi-hand-thumbs-up-fill text-primary"></i>
                                  <span>Bermanfaat</span>
                                  <span class="badge bg-white text-navy border ms-1 upvote-counter"><?= (int)$disc['upvotes'] ?></span>
                                </button>
                              </form>

                              <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1" data-bs-toggle="collapse" data-bs-target="#repliesDisc<?= (int)$disc['id'] ?>" style="font-size: 11.5px;">
                                <i class="bi bi-chat-left-text"></i> <?= $replyCount ?> Tanggapan
                              </button>
                            </div>

                            <!-- Replies Accordion Container -->
                            <div class="collapse show mt-3" id="repliesDisc<?= (int)$disc['id'] ?>">
                              <div class="d-flex flex-column gap-2.5 mb-3">
                                <?php foreach ($disc['replies'] as $rep): 
                                  $isInstReply = ((int)$rep['is_instructor'] === 1);
                                  $repInitial = mb_strtoupper(mb_substr($rep['author_name'] ?? 'I', 0, 1));
                                ?>
                                  <div class="p-3 rounded-3 <?= $isInstReply ? 'bg-primary-subtle bg-opacity-25 border border-primary-subtle' : 'bg-light border' ?>">
                                    <div class="d-flex justify-content-between align-items-center mb-1.5">
                                      <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle <?= $isInstReply ? 'bg-primary text-white' : 'bg-secondary text-white' ?> fw-bold d-flex align-items-center justify-content-center" style="width: 26px; height: 26px; font-size: 11px;">
                                          <?= e($repInitial) ?>
                                        </div>
                                        <div>
                                          <strong class="text-navy small"><?= e($rep['author_name']) ?></strong>
                                          <?php if ($isInstReply): ?>
                                            <span class="badge bg-warning text-dark border border-warning-subtle fw-bold ms-1" style="font-size: 9.5px;">
                                              <i class="bi bi-star-fill text-danger me-0.5"></i> FAKULTAS & INSTRUKTUR INI
                                            </span>
                                          <?php endif; ?>
                                        </div>
                                      </div>
                                      <span class="text-muted" style="font-size: 10.5px;"><?= date('d M Y, H:i', strtotime($rep['created_at'])) ?></span>
                                    </div>
                                    <p class="text-secondary small mb-0 ps-4 lh-base" style="font-size: 12.5px;">
                                      <?= nl2br(e($rep['reply_text'])) ?>
                                    </p>
                                  </div>
                                <?php endforeach; ?>
                              </div>

                              <!-- Reply Form -->
                              <form action="" method="POST" class="d-flex gap-2 align-items-start">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="post_reply">
                                <input type="hidden" name="discussion_id" value="<?= (int)$disc['id'] ?>">
                                <input type="text" name="reply_text" class="form-control form-control-sm rounded-pill px-3.5 py-1.5" placeholder="Tulis tanggapan klinis atau rujukan ilmiah tambahan..." required style="font-size: 12px;">
                                <button type="submit" class="btn btn-navy text-white btn-sm rounded-pill px-3 py-1.5 fw-bold shadow-xs flex-shrink-0" style="background:#0B132B; font-size: 12px;">
                                  <i class="bi bi-send-fill me-1 text-teal"></i> Kirim
                                </button>
                              </form>

                            </div>

                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>

                </div>

                <!-- 5. Rating, Ulasan & Testimoni Anggota Tab Pane -->
                <div class="tab-pane fade" id="content-reviews" role="tabpanel">
                  
                  <!-- Reviews Header Banner with Rating Breakdown -->
                  <div class="card border rounded-4 p-4 shadow-sm bg-white mb-4">
                    <div class="row align-items-center g-4">
                      
                      <!-- Left: Big Rating Score -->
                      <div class="col-12 col-md-5 border-end-md text-center text-md-start">
                        <span class="badge bg-warning text-dark fw-bold px-2.5 py-1 rounded-pill mb-2" style="font-size: 11px;">
                          <i class="bi bi-patch-check-fill me-1"></i> AKREDITASI CME & ULASAN TERVERIFIKASI
                        </span>
                        <div class="d-flex align-items-baseline justify-content-center justify-content-md-start gap-2 mb-1">
                          <span class="display-4 fw-bold text-navy"><?= number_format($ratingStats['average'], 1) ?></span>
                          <span class="text-muted fs-5 fw-bold">/ 5.0</span>
                        </div>
                        <div class="text-warning fs-5 mb-1.5">
                          <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi <?= ($i <= floor($ratingStats['average'])) ? 'bi-star-fill' : (($i - $ratingStats['average'] <= 0.5) ? 'bi-star-half' : 'bi-star') ?>"></i>
                          <?php endfor; ?>
                        </div>
                        <div class="text-secondary small fw-bold mb-1">
                          Berdasarkan <strong><?= $ratingStats['total_reviews'] ?> ulasan</strong> dokter spesialis & praktisi
                        </div>
                        <div class="text-success small fw-bold">
                          <i class="bi bi-hand-thumbs-up-fill me-1"></i> 98% Peserta Merekomendasikan Program Ini
                        </div>
                      </div>

                      <!-- Right: Star Rating Distribution Graph -->
                      <div class="col-12 col-md-7">
                        <div class="d-flex flex-column gap-2">
                          <?php for ($s = 5; $s >= 1; $s--): 
                            $pct = $ratingStats['star_percentages'][$s] ?? 0;
                            $count = $ratingStats['star_counts'][$s] ?? 0;
                          ?>
                            <div class="d-flex align-items-center gap-2 small">
                              <span class="fw-bold text-navy" style="width: 55px; font-size: 11.5px;"><?= $s ?> Bintang</span>
                              <div class="progress flex-grow-1" style="height: 8px; border-radius: 6px; background: #E2E8F0;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $pct ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                              </div>
                              <span class="text-muted text-end font-monospace" style="width: 40px; font-size: 11px;"><?= $pct ?>%</span>
                            </div>
                          <?php endfor; ?>
                        </div>
                      </div>

                    </div>
                  </div>

                  <!-- Write Review Trigger / Composer -->
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-2 border-bottom">
                    <h6 class="fw-bold text-navy mb-0">
                      <i class="bi bi-chat-heart-fill text-danger me-1.5"></i> Testimoni & Pengalaman Belajar Sejawat
                    </h6>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" data-bs-toggle="collapse" data-bs-target="#collapseWriteReview">
                      <i class="bi bi-pencil-fill"></i> Tulis Ulasan Anda
                    </button>
                  </div>

                  <!-- Review Submission Form (Collapsible) -->
                  <div class="collapse mb-4" id="collapseWriteReview">
                    <div class="card border rounded-4 p-4 shadow-sm bg-light">
                      <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <i class="bi bi-star-half text-warning fs-5"></i>
                        <h6 class="fw-bold text-navy mb-0">Bagikan Masukan & Pengalaman Klinis Anda</h6>
                      </div>

                      <form action="" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="submit_review">

                        <div class="row g-3">
                          
                          <!-- Star Rating Selector -->
                          <div class="col-md-6">
                            <label class="form-label small fw-bold text-navy mb-1">Penilaian Keseluruhan (Rating) *</label>
                            <div class="d-flex align-items-center gap-3 p-2 bg-white rounded-3 border">
                              <select name="rating" id="reviewRatingSelect" class="form-select form-select-sm rounded-pill fw-bold text-warning" style="max-width: 180px; font-size: 13px;">
                                <option value="5" selected>⭐⭐⭐⭐⭐ (5.0 Luar Biasa)</option>
                                <option value="4">⭐⭐⭐⭐ (4.0 Sangat Baik)</option>
                                <option value="3">⭐⭐⭐ (3.0 Cukup Baik)</option>
                                <option value="2">⭐⭐ (2.0 Kurang)</option>
                                <option value="1">⭐ (1.0 Perlu Perbaikan)</option>
                              </select>
                            </div>
                          </div>

                          <!-- Clinical Role / Specialty Selector -->
                          <div class="col-md-6">
                            <label class="form-label small fw-bold text-navy mb-1">Peran Profesi / Institusi *</label>
                            <input type="text" name="clinical_role" class="form-control form-control-sm rounded-3" value="Dokter Spesialis Saraf (Sp.N)" placeholder="Contoh: Dokter Spesialis Saraf / Residen Neurologi / Dokter IGD" required>
                          </div>

                          <!-- Testimonial Text -->
                          <div class="col-12">
                            <label class="form-label small fw-bold text-navy mb-1">Ulasan & Dampak Klinis (Clinical Impact) *</label>
                            <textarea name="review_text" rows="3" class="form-control rounded-3" placeholder="Bagikan pendapat Anda mengenai kedalaman materi, studi kasus, relevansi tatalaksana di IGD/RS, atau nilai praktis persiapan SKP..." required></textarea>
                          </div>

                          <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="collapse" data-bs-target="#collapseWriteReview">
                              Batal
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-xs">
                              <i class="bi bi-check-circle-fill me-1"></i> Simpan Ulasan
                            </button>
                          </div>

                        </div>
                      </form>
                    </div>
                  </div>

                  <!-- Reviews & Testimonials List -->
                  <div class="d-flex flex-column gap-3">
                    <?php foreach ($reviews as $rev): 
                      $rRating = max(1, min(5, (int)$rev['rating']));
                      $revInitial = mb_strtoupper(mb_substr($rev['reviewer_name'] ?? 'D', 0, 1));
                    ?>
                      <div class="card border rounded-4 p-3.5 bg-white shadow-xs">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                          <div class="d-flex align-items-center gap-2.5">
                            <div class="rounded-circle bg-navy text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 13.5px; background: linear-gradient(135deg, #092E66, #008272);">
                              <?= e($revInitial) ?>
                            </div>
                            <div>
                              <div class="fw-bold text-navy small mb-0 d-flex align-items-center gap-1.5 flex-wrap">
                                <span><?= e($rev['reviewer_name']) ?></span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 9.5px;">
                                  <i class="bi bi-shield-check"></i> Verified Member
                                </span>
                              </div>
                              <div class="text-muted" style="font-size: 11px;">
                                <?= e($rev['clinical_role'] ?: 'Dokter Spesialis Saraf') ?> &bull; <?= date('d M Y', strtotime($rev['created_at'])) ?>
                              </div>
                            </div>
                          </div>

                          <!-- Star Rating Badge -->
                          <div class="text-warning small d-flex align-items-center">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                              <i class="bi <?= ($i <= $rRating) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            <?php endfor; ?>
                          </div>
                        </div>

                        <!-- Review Text Body -->
                        <div class="ps-md-5">
                          <p class="text-secondary small mb-0 lh-base fst-italic" style="font-size: 13px;">
                            "<?= nl2br(e($rev['review_text'])) ?>"
                          </p>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>

                </div>

                <!-- 6. Catatan Pribadi & Bookmark Tab Pane -->
                <div class="tab-pane fade" id="content-notes-user" role="tabpanel">
                  
                  <!-- Notes Header & Actions -->
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-3 border-bottom">
                    <div>
                      <h5 class="fw-bold text-navy mb-1">
                        <i class="bi bi-journal-bookmark-fill text-success me-2"></i>Catatan Pribadi & Bookmark Timestamp
                      </h5>
                      <p class="text-secondary small mb-0">
                        Simpan intisari klinis ber-timestamp untuk memudahkan evaluasi ulang saat praktik klinis dan portofolio P2KB IDI.
                      </p>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                      <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1" onclick="window.print()">
                        <i class="bi bi-printer-fill"></i> Cetak / PDF
                      </button>
                      <button type="button" class="btn btn-success btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" data-bs-toggle="collapse" data-bs-target="#collapseNewNote">
                        <i class="bi bi-plus-circle-fill"></i> Tambah Catatan
                      </button>
                    </div>
                  </div>

                  <!-- New Note Composer (Collapsible) -->
                  <div class="collapse mb-4" id="collapseNewNote">
                    <div class="card border rounded-4 p-4 shadow-sm bg-light">
                      <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <i class="bi bi-pencil-square text-success fs-5"></i>
                        <h6 class="fw-bold text-navy mb-0">Tulis Catatan Klinis Baru</h6>
                      </div>

                      <form action="" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="save_note">
                        <input type="hidden" name="timestamp_seconds" id="inputNoteTimestampSec" value="0">

                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="form-label small fw-bold text-navy mb-1">Unit Materi Terkait *</label>
                            <select name="lesson_id" class="form-select form-select-sm rounded-3" required>
                              <?php foreach ($allLessons as $lsItem): ?>
                                <option value="<?= (int)$lsItem['id'] ?>" <?= ($activeLesson && (int)$activeLesson['id'] === (int)$lsItem['id']) ? 'selected' : '' ?>>
                                  <?= e($lsItem['title_id']) ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>

                          <div class="col-md-3">
                            <label class="form-label small fw-bold text-navy mb-1">Timestamp Video (Menit:Detik)</label>
                            <div class="input-group input-group-sm">
                              <span class="input-group-text"><i class="bi bi-stopwatch"></i></span>
                              <input type="text" name="timestamp_formatted" id="inputNoteTimeFormatted" class="form-control" value="00:00" placeholder="04:15">
                            </div>
                          </div>

                          <div class="col-md-3 d-flex align-items-end">
                            <div class="form-check mb-1">
                              <input class="form-check-input" type="checkbox" name="is_bookmarked" value="1" id="checkBookmark">
                              <label class="form-check-label small fw-bold text-navy" for="checkBookmark">
                                <i class="bi bi-pin-fill text-warning me-1"></i> Bookmark Penting
                              </label>
                            </div>
                          </div>

                          <div class="col-12">
                            <label class="form-label small fw-bold text-navy mb-1">Topik / Judul Catatan *</label>
                            <input type="text" name="note_title" class="form-control form-control-sm rounded-3" placeholder="Contoh: Dosis Titrasi Nikardipin pada Target BP < 180/105" required>
                          </div>

                          <div class="col-12">
                            <label class="form-label small fw-bold text-navy mb-1">Isi Catatan & Rekomendasi Klinis *</label>
                            <textarea name="note_text" rows="3" class="form-control rounded-3" placeholder="Tuliskan intisari protokol, tips praktis, atau poin penting instruktur..." required></textarea>
                          </div>

                          <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="collapse" data-bs-target="#collapseNewNote">
                              Batal
                            </button>
                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow-xs">
                              <i class="bi bi-check-circle-fill me-1"></i> Simpan Catatan
                            </button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>

                  <!-- Notes List -->
                  <?php if (empty($userNotes)): ?>
                    <div class="text-center py-5 bg-light rounded-4 border">
                      <i class="bi bi-journal-text fs-1 text-muted d-block mb-2"></i>
                      <h6 class="fw-bold text-navy mb-1">Belum Ada Catatan Klinis</h6>
                      <p class="text-muted small mb-3">Gunakan tombol "Catat Menit Ini" saat menyimak video materi untuk membuat catatan ber-timestamp.</p>
                      <button type="button" class="btn btn-success btn-sm rounded-pill px-3.5 fw-bold" data-bs-toggle="collapse" data-bs-target="#collapseNewNote">
                        <i class="bi bi-pencil-square me-1"></i> Buat Catatan Pertama
                      </button>
                    </div>
                  <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                      <?php foreach ($userNotes as $note): 
                        $isBmk = ((int)$note['is_bookmarked'] === 1);
                      ?>
                        <div class="card border rounded-4 p-3.5 bg-white shadow-xs <?= $isBmk ? 'border-warning-subtle' : '' ?>">
                          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                              
                              <!-- Timestamp Pill -->
                              <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1 font-monospace" style="font-size: 11px;">
                                <i class="bi bi-play-circle-fill text-teal"></i> <?= e($note['timestamp_formatted'] ?? '00:00') ?>
                              </span>

                              <!-- Lesson Name Badge -->
                              <span class="badge bg-light text-navy border rounded-pill px-2.5 py-1" style="font-size: 10.5px;">
                                <i class="bi bi-collection-play me-1 text-secondary"></i> <?= e($note['lesson_title'] ?: 'Materi Kursus') ?>
                              </span>

                              <?php if ($isBmk): ?>
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 10px;">
                                  <i class="bi bi-pin-fill text-warning"></i> Bookmark
                                </span>
                              <?php endif; ?>

                            </div>

                            <!-- Delete Action -->
                            <form action="" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?');">
                              <?= csrf_field() ?>
                              <input type="hidden" name="action" value="delete_note">
                              <input type="hidden" name="note_id" value="<?= (int)$note['id'] ?>">
                              <button type="submit" class="btn btn-sm text-danger border-0 p-1" title="Hapus Catatan">
                                <i class="bi bi-trash3"></i>
                              </button>
                            </form>
                          </div>

                          <!-- Note Title & Content -->
                          <div class="ps-1">
                            <h6 class="fw-bold text-navy mb-1.5" style="font-size: 14px;">
                              <?= e($note['note_title']) ?>
                            </h6>
                            <p class="text-secondary small mb-2 lh-base" style="font-size: 13px;">
                              <?= nl2br(e($note['note_text'])) ?>
                            </p>
                            <div class="text-muted" style="font-size: 10.5px;">
                              Tersimpan pada: <?= date('d M Y, H:i', strtotime($note['created_at'])) ?>
                            </div>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>

                </div>

              </div>
            </div>
          </div>

        <?php else: ?>
          <!-- Unenrolled / Paid Course Locked Screen -->
          <div class="card border-0 rounded-4 shadow-sm bg-white p-5 text-center mb-4 border">
            <div class="rounded-circle p-3 bg-light text-navy d-inline-flex mx-auto mb-3" style="width: 65px; height: 65px; align-items: center; justify-content: center;">
              <i class="bi bi-lock-fill fs-2 text-teal"></i>
            </div>
            <h5 class="fw-bold text-navy mb-2">Akses Terkunci: Program CME Premium</h5>
            <p class="text-secondary small mb-4 mx-auto" style="max-width: 500px;">
              Daftar sekarang untuk membuka seluruh modul video HD, slide kuliah, dan sertifikat terakreditasi <strong><?= $course['skp_idi'] ?> SKP IDI</strong>.
            </p>
            <form action="" method="POST">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="checkout_paid">
              <input type="hidden" name="course_id" value="<?= $courseId ?>">
              <button type="submit" class="btn btn-dark btn-lg rounded-pill px-5 fw-bold shadow-sm" style="background:#0B132B; font-size: 14.5px;">
                Buka Akses Sekarang (Rp <?= number_format($course['price_idr'], 0, ',', '.') ?>)
              </button>
            </form>
          </div>
        <?php endif; ?>

      </div>

      <!-- Right Column: edX Course Outline & Syllabus -->
      <div class="col-12 col-xl-4" style="min-width: 0;">
        
        <?php if ($isCourseCompleted || ($latestQuizAttempt && $latestQuizAttempt['is_passed'])): ?>
          <!-- Certificate Claim Notification Box -->
          <div class="card border-0 rounded-4 shadow-sm p-3.5 mb-3 text-white" style="background: linear-gradient(135deg, #092E66 0%, #008272 100%);">
            <div class="d-flex align-items-center gap-3 mb-2.5">
              <i class="bi bi-award-fill fs-2 text-warning"></i>
              <div>
                <h6 class="fw-bold mb-0 text-white">Sertifikat Kelulusan & SKP</h6>
                <span class="small text-white-50" style="font-size: 11px;"><?= $course['skp_idi'] ?> SKP IDI CME Accredited</span>
              </div>
            </div>
            
            <div class="d-flex flex-column gap-2">
              <?php if (!empty($userEvaluation)): ?>
                <a href="<?= $viewCertUrlForCourse ?>" target="_blank" class="btn btn-light btn-sm w-100 rounded-pill fw-bold text-navy shadow-xs py-2 text-center" style="font-size: 12.5px;">
                  <i class="bi bi-file-earmark-pdf-fill me-1 text-teal"></i> Lihat & Cetak Sertifikat Resmi
                </a>
                <a href="<?= $linkedInCourseUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm w-100 rounded-pill fw-bold text-white shadow-xs py-2 text-center d-inline-flex align-items-center justify-content-center gap-1.5" style="background: #0A66C2; font-size: 12px;">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                  </svg>
                  <span>Add to LinkedIn Profile</span>
                </a>
                <div class="text-center pt-1">
                  <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-2.5 py-1" style="font-size: 10px;">
                    <i class="bi bi-patch-check-fill text-info me-1"></i> Evaluasi Mutu CME Terverifikasi
                  </span>
                </div>
              <?php else: ?>
                <button type="button" class="btn btn-warning btn-sm w-100 rounded-pill fw-bold text-dark shadow-xs py-2 text-center" data-bs-toggle="modal" data-bs-target="#modalCourseEvaluation" style="font-size: 12.5px;">
                  <i class="bi bi-clipboard2-check-fill me-1"></i> Isi Survey Mutu & Buka Sertifikat
                </button>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- edX Course Outline Card -->
        <div class="edx-outline-card sticky-top" style="top: 85px;">
          <div class="edx-outline-header">
            <div>
              <h6 class="fw-bold mb-0 text-white" style="font-size: 13.5px;">Course Syllabus & Units</h6>
              <span class="text-white-50" style="font-size: 10.5px;"><?= count($allLessons) ?> Total Unit • <?= $course['duration_hours'] ?> Jam</span>
            </div>
            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-2 py-0.5" style="font-size: 10px;">
              <?= count($completedLessonIds) ?>/<?= count($allLessons) ?> Selesai
            </span>
          </div>

          <!-- Accordion of Modules -->
          <div class="accordion accordion-flush" id="outlineAccordion">
            <?php foreach ($course['modules'] as $mIndex => $mod): ?>
              <div class="accordion-item border-bottom">
                <h2 class="accordion-header" id="outHead<?= $mod['id'] ?>">
                  <button class="accordion-button <?= $mIndex === 0 ? '' : 'collapsed' ?> py-2.5 px-3 fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#outCol<?= $mod['id'] ?>" style="font-size: 12.5px;">
                    <span class="text-truncate me-2"><?= e($mod['title_id']) ?></span>
                  </button>
                </h2>
                <div id="outCol<?= $mod['id'] ?>" class="accordion-collapse collapse <?= $mIndex === 0 ? 'show' : '' ?>" data-bs-parent="#outlineAccordion">
                  <div class="accordion-body p-0">
                    <?php foreach ($mod['lessons'] as $ls): ?>
                      <?php 
                        $isLsActive = $activeLesson && (int)$activeLesson['id'] === (int)$ls['id'];
                        $isLsDone = in_array((int)$ls['id'], $completedLessonIds);
                      ?>
                      <a href="?id=<?= $courseId ?>&lesson=<?= (int)$ls['id'] ?>" class="edx-outline-item <?= $isLsActive ? 'active' : '' ?>">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                          <div class="flex-shrink-0" id="lsStatusIcon<?= $ls['id'] ?>">
                            <?php if ($isLsDone): ?>
                              <i class="bi bi-check-circle-fill text-success"></i>
                            <?php elseif ($isLsActive): ?>
                              <i class="bi bi-play-circle-fill text-teal"></i>
                            <?php else: ?>
                              <i class="bi bi-circle text-muted" style="font-size: 12px;"></i>
                            <?php endif; ?>
                          </div>
                          <span class="text-truncate small"><?= e($ls['title_id']) ?></span>
                        </div>
                        <span class="text-muted" style="font-size: 10.5px;"><?= $ls['duration_minutes'] ?>m</span>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="p-2.5 bg-light text-center small text-muted border-top" style="font-size: 10.5px;">
            <i class="bi bi-shield-check text-success me-1"></i> PB IDI & Kemenkes RI Certified
          </div>
        </div>

      </div>

    </div>

  </main>
</div>

<script>
// ============================================================================
// ANTI-SKIP & LIVE WATCH-TIME VALIDATION CONTROLLER (STANDAR AKREDITASI SKP IDI)
// ============================================================================
var lessonDurationSeconds = <?= (int)($activeLesson['duration_minutes'] ?? 15) * 60 ?>;
var initialWatchedSeconds = <?= $initialWatchedSeconds ?>;
var initialLastPosition = <?= $initialLastPosition ?>;
var initialWatchPercent = <?= $initialWatchPercent ?>;
var isLessonAlreadyDone = <?= $isCurrentLessonDone ? 'true' : 'false' ?>;
var lessonId = <?= (int)($activeLesson['id'] ?? 0) ?>;

var maxWatchedTime = Math.max(initialWatchedSeconds, initialLastPosition);
var currentWatchedSeconds = initialWatchedSeconds;
var currentWatchPercent = initialWatchPercent;
var ytPlayer = null;
var watchTrackerInterval = null;
var lastSavedTime = 0;

// Toast Notification Helper
function showVideoNotice(text, type) {
  var toast = document.getElementById('videoNoticeToast');
  var textEl = document.getElementById('videoNoticeText');
  var iconEl = document.getElementById('videoNoticeIcon');
  if (!toast || !textEl) return;

  textEl.innerText = text;
  if (type === 'warning') {
    if (iconEl) iconEl.className = 'bi bi-exclamation-triangle-fill text-warning me-1';
    toast.className = 'position-absolute top-0 start-50 translate-middle-x mt-3 px-3.5 py-2 rounded-pill shadow-lg bg-dark bg-opacity-95 text-white border border-warning border-opacity-75 small';
  } else if (type === 'success') {
    if (iconEl) iconEl.className = 'bi bi-check-circle-fill text-success me-1';
    toast.className = 'position-absolute top-0 start-50 translate-middle-x mt-3 px-3.5 py-2 rounded-pill shadow-lg bg-dark bg-opacity-95 text-white border border-success border-opacity-75 small';
  } else {
    if (iconEl) iconEl.className = 'bi bi-info-circle-fill text-info me-1';
    toast.className = 'position-absolute top-0 start-50 translate-middle-x mt-3 px-3.5 py-2 rounded-pill shadow-lg bg-dark bg-opacity-95 text-white border border-info border-opacity-50 small';
  }
  toast.classList.remove('d-none');

  setTimeout(function() {
    toast.classList.add('d-none');
  }, 4500);
}

// Format Seconds to MM:SS
function formatSeconds(sec) {
  var m = Math.floor(sec / 60);
  var s = Math.floor(sec % 60);
  return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
}

// Load YouTube API
var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
if (firstScriptTag && firstScriptTag.parentNode) {
  firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
}

function onYouTubeIframeAPIReady() {
  var iframe = document.getElementById('edxVideoIframe');
  if (!iframe) return;

  ytPlayer = new YT.Player('edxVideoIframe', {
    events: {
      'onReady': onPlayerReady,
      'onStateChange': onPlayerStateChange
    }
  });
}

function onPlayerReady(event) {
  if (ytPlayer && typeof ytPlayer.getDuration === 'function') {
    var dur = ytPlayer.getDuration();
    if (dur && dur > 0) {
      lessonDurationSeconds = dur;
    }
  }

  // Auto Resume Playback from last stored point
  if (initialLastPosition > 5 && initialLastPosition < (lessonDurationSeconds - 10)) {
    if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
      ytPlayer.seekTo(initialLastPosition, true);
    }
    showVideoNotice('Melanjutkan materi dari menit ' + formatSeconds(initialLastPosition) + '...', 'info');
  }
}

function onPlayerStateChange(event) {
  if (event.data === YT.PlayerState.PLAYING) {
    startWatchTracking();
  } else {
    stopWatchTracking();
    sendWatchProgressPing();
  }
}

function startWatchTracking() {
  if (watchTrackerInterval) clearInterval(watchTrackerInterval);

  watchTrackerInterval = setInterval(function() {
    if (!ytPlayer || typeof ytPlayer.getCurrentTime !== 'function') return;

    var currentTime = ytPlayer.getCurrentTime();
    var duration = ytPlayer.getDuration() || lessonDurationSeconds;

    // ANTI-SKIP DETECTION:
    if (!isLessonAlreadyDone && currentTime > (maxWatchedTime + 5)) {
      ytPlayer.seekTo(maxWatchedTime, true);
      showVideoNotice('⚠️ Standar Akreditasi SKP IDI: Harap simak materi berurutan tanpa melewati (Anti-Skip).', 'warning');
      return;
    }

    if (currentTime > maxWatchedTime) {
      maxWatchedTime = currentTime;
    }
    currentWatchedSeconds = Math.max(currentWatchedSeconds, maxWatchedTime);

    var pct = Math.min(100, Math.round((currentWatchedSeconds / duration) * 100));
    currentWatchPercent = Math.max(currentWatchPercent, pct);

    updateWatchUI(currentWatchedSeconds, duration, currentWatchPercent);

    var now = Math.floor(Date.now() / 1000);
    if (now - lastSavedTime >= 6) {
      lastSavedTime = now;
      sendWatchProgressPing();
    }
  }, 1000);
}

function stopWatchTracking() {
  if (watchTrackerInterval) {
    clearInterval(watchTrackerInterval);
    watchTrackerInterval = null;
  }
}

function updateWatchUI(watchedSec, totalSec, pct) {
  var progressBar = document.getElementById('watchProgressBar');
  var percentText = document.getElementById('watchPercentText');
  var secDisplay = document.getElementById('watchSecDisplay');
  var badge = document.getElementById('watchComplianceBadge');
  var badgeText = document.getElementById('watchComplianceBadgeText');
  var btnComplete = document.getElementById('btnCompleteLesson');
  var btnText = document.getElementById('btnCompleteText');
  var btnIcon = document.getElementById('btnCompleteIcon');
  var btnWatchPct = document.getElementById('btnWatchPctText');

  if (progressBar) {
    progressBar.style.width = pct + '%';
    progressBar.setAttribute('aria-valuenow', pct);
  }
  if (percentText) {
    percentText.innerText = pct + '% Selesai';
    if (pct >= 80) percentText.style.color = '#16A34A';
  }
  if (secDisplay) {
    secDisplay.innerText = formatSeconds(watchedSec);
  }

  // When threshold >= 80% is achieved
  if (pct >= 80) {
    if (progressBar) progressBar.className = 'progress-bar bg-success progress-bar-striped progress-bar-animated';
    if (badge) badge.className = 'badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold';
    if (badgeText) badgeText.innerText = 'Standar SKP IDI Terpenuhi (≥80%)';

    // Unlock Complete button if not completed yet
    if (btnComplete && !isLessonAlreadyDone && btnComplete.disabled) {
      btnComplete.disabled = false;
      btnComplete.className = 'btn btn-dark btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5 text-white';
      btnComplete.style.background = '#0B132B';
      btnComplete.style.opacity = '1';
      btnComplete.style.cursor = 'pointer';
      if (btnIcon) btnIcon.className = 'bi bi-check2';
      if (btnText) btnText.innerText = 'Tandai Selesai & Lanjut';
      showVideoNotice('🎉 Luar biasa! Syarat simak ≥80% terpenuhi. Tombol Selesai kini telah terbuka.', 'success');
    }
  } else {
    if (btnWatchPct) btnWatchPct.innerText = pct + '%';
  }
}

function sendWatchProgressPing() {
  if (!lessonId) return;

  var currentPos = (ytPlayer && typeof ytPlayer.getCurrentTime === 'function') ? Math.floor(ytPlayer.getCurrentTime()) : initialLastPosition;

  var formData = new FormData();
  formData.append('action', 'track_watch_progress');
  formData.append('lesson_id', lessonId);
  formData.append('watched_seconds', Math.floor(currentWatchedSeconds));
  formData.append('last_position_seconds', currentPos);
  formData.append('watch_percent', currentWatchPercent);
  formData.append('csrf_token', '<?= csrf_token() ?>');

  fetch(window.location.href, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: formData
  })
  .then(function(res) { return res.json(); })
  .catch(function(err) { console.warn('Watch progress sync:', err); });
}

window.addEventListener('beforeunload', function() {
  sendWatchProgressPing();
});

/**
 * Mark unit completed via AJAX
 */
function markCurrentLessonCompleted(lessonId) {
  if (!lessonId) return;

  var btn = document.getElementById('btnCompleteLesson');
  var btnText = document.getElementById('btnCompleteText');
  var btnIcon = document.getElementById('btnCompleteIcon');

  if (btn) {
    btn.disabled = true;
    btnText.innerText = 'Menyimpan...';
  }

  var formData = new FormData();
  formData.append('action', 'complete_lesson');
  formData.append('lesson_id', lessonId);
  formData.append('csrf_token', '<?= csrf_token() ?>');

  fetch(window.location.href, {
    method: 'POST',
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: formData
  })
  .then(function(res) { return res.json(); })
  .then(function(data) {
    if (btn) {
      btn.disabled = true;
      btn.className = 'btn btn-success btn-sm rounded-pill px-3.5 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5 text-white';
      btnText.innerText = 'Telah Selesai';
      if (btnIcon) btnIcon.className = 'bi bi-check-circle-fill';
    }

    if (data.progress !== undefined) {
      var topBar = document.getElementById('topProgressBar');
      var topText = document.getElementById('topProgressText');
      if (topBar) topBar.style.width = data.progress + '%';
      if (topText) topText.innerText = data.progress + '% Selesai';
    }

    var statusEl = document.getElementById('lsStatusIcon' + lessonId);
    if (statusEl) {
      statusEl.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i>';
    }

    if (data.is_complete) {
      alert('🎉 Selamat! Anda telah menyelesaikan seluruh unit pada kursus ini. Silakan buka tab Kuis Evaluasi SKP untuk menyelesaikan post-test.');
    }
  })
  .catch(function(err) {
    console.error('Error completing lesson:', err);
    if (btn) btn.disabled = false;
  });
}

/**
 * Switch to Retake Quiz Mode
 */
function startNewQuizAttempt() {
  var wrapper = document.getElementById('interactiveQuizWrapper');
  if (wrapper) {
    wrapper.style.display = 'block';
    wrapper.scrollIntoView({ behavior: 'smooth' });
    initQuizCountdown();
  }
}

/**
 * 10-Minute Live Countdown Timer for Exam
 */
var quizTimerInterval = null;
function initQuizCountdown() {
  if (quizTimerInterval) clearInterval(quizTimerInterval);
  var totalSeconds = <?= (int)($courseQuiz['duration_minutes'] ?? 10) * 60 ?>;
  var clockEl = document.getElementById('examCountdownClock');
  if (!clockEl) return;

  quizTimerInterval = setInterval(function() {
    totalSeconds--;
    if (totalSeconds <= 0) {
      clearInterval(quizTimerInterval);
      clockEl.innerText = "00:00";
      alert("⏱️ Waktu ujian habis! Jawaban Anda akan otomatis dikirimkan.");
      var form = document.getElementById('postTestForm');
      if (form) form.submit();
      return;
    }

    var mins = Math.floor(totalSeconds / 60);
    var secs = totalSeconds % 60;
    var displayMins = mins < 10 ? '0' + mins : mins;
    var displaySecs = secs < 10 ? '0' + secs : secs;
    clockEl.innerText = displayMins + ":" + displaySecs;

    if (totalSeconds < 120) {
      clockEl.className = 'font-monospace fw-bold fs-4 text-danger animate-pulse';
    }
  }, 1000);
}

/**
 * Handle AJAX Discussion Upvotes
 */
function handleUpvote(e, form) {
  e.preventDefault();
  var formData = new FormData(form);
  var counterEl = form.querySelector('.upvote-counter');

  fetch(window.location.href, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: formData
  })
  .then(function(res) { return res.json(); })
  .then(function(data) {
    if (counterEl) {
      var current = parseInt(counterEl.innerText) || 0;
      counterEl.innerText = current + 1;
      counterEl.className = 'badge bg-primary text-white ms-1 upvote-counter';
    }
  })
  .catch(function(err) {
    form.submit();
  });
}

/**
 * Open Note Composer from Action Bar
 */
function openNoteComposer() {
  var notesTabBtn = document.getElementById('tab-notes-user');
  if (notesTabBtn && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
    new bootstrap.Tab(notesTabBtn).show();
  }
  var collapseEl = document.getElementById('collapseNewNote');
  if (collapseEl && typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
    new bootstrap.Collapse(collapseEl, { show: true });
    collapseEl.scrollIntoView({ behavior: 'smooth' });
  }
}

/**
 * Handle AJAX Bookmark Toggle
 */
function handleToggleBookmark(e, form) {
  e.preventDefault();
  var formData = new FormData(form);
  var btn = document.getElementById('btnBookmarkUnit');

  fetch(window.location.href, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: formData
  })
  .then(function(res) { return res.json(); })
  .then(function(data) {
    if (btn) {
      if (data.is_bookmarked) {
        btn.innerHTML = '<i class="bi bi-bookmark-fill text-warning"></i> <span>Tersimpan</span>';
        btn.className = 'btn btn-warning text-dark btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1';
      } else {
        btn.innerHTML = '<i class="bi bi-bookmark"></i> <span>Bookmark Unit</span>';
        btn.className = 'btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1';
      }
    }
  })
  .catch(function(err) {
    form.submit();
  });
}

document.addEventListener('DOMContentLoaded', function() {
  var urlParams = new URLSearchParams(window.location.search);
  var activeTabParam = urlParams.get('tab');

  if (activeTabParam === 'quiz') {
    var quizTabBtn = document.getElementById('tab-quiz');
    if (quizTabBtn && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
      new bootstrap.Tab(quizTabBtn).show();
    }
  } else if (activeTabParam === 'forum') {
    var forumTabBtn = document.getElementById('tab-forum');
    if (forumTabBtn && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
      new bootstrap.Tab(forumTabBtn).show();
    }
  } else if (activeTabParam === 'reviews') {
    var revTabBtn = document.getElementById('tab-reviews');
    if (revTabBtn && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
      new bootstrap.Tab(revTabBtn).show();
    }
  } else if (activeTabParam === 'notes_user') {
    var notesUserTabBtn = document.getElementById('tab-notes-user');
    if (notesUserTabBtn && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
      new bootstrap.Tab(notesUserTabBtn).show();
    }
  }

  // Auto start countdown if quiz is visible
  var wrapper = document.getElementById('interactiveQuizWrapper');
  if (wrapper && wrapper.style.display !== 'none') {
    initQuizCountdown();
  }
});

function trackHandoutDownload(handoutId) {
  if (!handoutId) return;
  var countEl = document.getElementById('handoutCount' + handoutId);
  if (countEl) {
    var cur = parseInt(countEl.innerText) || 0;
    countEl.innerText = cur + 1;
  }
  var formData = new FormData();
  formData.append('action', 'download_handout');
  formData.append('handout_id', handoutId);
  formData.append('csrf_token', '<?= csrf_token() ?>');
  fetch(window.location.href, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: formData
  }).catch(function(err){ console.warn(err); });
}
</script>

<!-- Modal: ACCME & PB IDI Standard End-of-Activity Quality Evaluation Survey -->
<div class="modal fade" id="modalCourseEvaluation" tabindex="-1" aria-labelledby="modalCourseEvaluationLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
      <div class="modal-header bg-navy text-white p-3.5" style="background: linear-gradient(135deg, #092E66 0%, #0B132B 100%);">
        <div class="d-flex align-items-center gap-2.5">
          <div class="p-2 rounded-circle bg-white bg-opacity-15 text-warning fs-5">
            <i class="bi bi-clipboard2-check-fill"></i>
          </div>
          <div>
            <h6 class="modal-title fw-bold text-white mb-0" id="modalCourseEvaluationLabel">
              Evaluasi Mutu Program CME (Standar Akreditasi ACCME & PB IDI)
            </h6>
            <span class="text-white-50" style="font-size: 11px;">
              Wajib diisi sebelum penerbitan sertifikat resmi kelulusan & kredit SKP
            </span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="submit_evaluation">

        <div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto;">
          <div class="alert alert-info-subtle border border-info-subtle rounded-3 p-3 mb-4 small text-secondary lh-base">
            <i class="bi bi-shield-check text-info me-1"></i>
            Evaluasi ini digunakan oleh Komite Akademik INI & PB IDI untuk menjaga mutu pendidikan kedokteran berkelanjutan dan relevansi luaran klinis pasien.
          </div>

          <div class="d-flex flex-column gap-3.5">
            <!-- Metric 1: Overall Quality -->
            <div class="p-3 bg-light rounded-3 border">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <label class="form-label fw-bold text-navy small mb-0">
                  1. Mutu Keseluruhan Kurikulum & Silabus Materi
                </label>
                <div class="d-flex gap-2 align-items-center">
                  <select name="rating_overall" class="form-select form-select-sm fw-bold text-warning rounded-pill px-3" style="width: 140px;">
                    <option value="5" selected>⭐⭐⭐⭐⭐ (5.0)</option>
                    <option value="4">⭐⭐⭐⭐ (4.0)</option>
                    <option value="3">⭐⭐⭐ (3.0)</option>
                    <option value="2">⭐⭐ (2.0)</option>
                    <option value="1">⭐ (1.0)</option>
                  </select>
                </div>
              </div>
              <p class="text-muted small mb-0" style="font-size: 11.5px;">Kesesuaian topik, kedalaman pembahasan, dan aktualitas referensi jurnal.</p>
            </div>

            <!-- Metric 2: Faculty Clarity -->
            <div class="p-3 bg-light rounded-3 border">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <label class="form-label fw-bold text-navy small mb-0">
                  2. Kejelasan Paparan & Kompetensi Fakultas / Narasumber
                </label>
                <div class="d-flex gap-2 align-items-center">
                  <select name="rating_faculty" class="form-select form-select-sm fw-bold text-warning rounded-pill px-3" style="width: 140px;">
                    <option value="5" selected>⭐⭐⭐⭐⭐ (5.0)</option>
                    <option value="4">⭐⭐⭐⭐ (4.0)</option>
                    <option value="3">⭐⭐⭐ (3.0)</option>
                    <option value="2">⭐⭐ (2.0)</option>
                    <option value="1">⭐ (1.0)</option>
                  </select>
                </div>
              </div>
              <p class="text-muted small mb-0" style="font-size: 11.5px;">Kemampuan narasumber menyampaikan materi kasus klinis dan menjawab diskusi ilmiah.</p>
            </div>

            <!-- Metric 3: Clinical Relevance -->
            <div class="p-3 bg-light rounded-3 border">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <label class="form-label fw-bold text-navy small mb-0">
                  3. Relevansi Praktis Terhadap Praktik Klinis Sehari-hari
                </label>
                <div class="d-flex gap-2 align-items-center">
                  <select name="rating_relevance" class="form-select form-select-sm fw-bold text-warning rounded-pill px-3" style="width: 140px;">
                    <option value="5" selected>⭐⭐⭐⭐⭐ (5.0)</option>
                    <option value="4">⭐⭐⭐⭐ (4.0)</option>
                    <option value="3">⭐⭐⭐ (3.0)</option>
                    <option value="2">⭐⭐ (2.0)</option>
                    <option value="1">⭐ (1.0)</option>
                  </select>
                </div>
              </div>
              <p class="text-muted small mb-0" style="font-size: 11.5px;">Dapat langsung diaplikasikan pada tatalaksana pasien di IGD, Rawat Inap, atau Poliklinik.</p>
            </div>

            <!-- Metric 4: Learning Objectives -->
            <div class="p-3 bg-light rounded-3 border">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <label class="form-label fw-bold text-navy small mb-0">
                  4. Pencapaian Sasaran Pembelajaran (Learning Objectives)
                </label>
                <div class="d-flex gap-2 align-items-center">
                  <select name="rating_objectives" class="form-select form-select-sm fw-bold text-warning rounded-pill px-3" style="width: 140px;">
                    <option value="5" selected>⭐⭐⭐⭐⭐ (5.0)</option>
                    <option value="4">⭐⭐⭐⭐ (4.0)</option>
                    <option value="3">⭐⭐⭐ (3.0)</option>
                    <option value="2">⭐⭐ (2.0)</option>
                    <option value="1">⭐ (1.0)</option>
                  </select>
                </div>
              </div>
              <p class="text-muted small mb-0" style="font-size: 11.5px;">Tercapainya kompetensi diagnosis, interpretasi neuroimaging, dan algoritma penanganan.</p>
            </div>

            <!-- Clinical Practice Impact Statement (ACCME Standard) -->
            <div class="p-3 bg-white rounded-3 border">
              <label class="form-label fw-bold text-navy small mb-2">
                5. Pernyataan Dampak Praktik Klinis (Practice Impact Statement) *
              </label>
              <div class="d-flex flex-column gap-2">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="clinical_practice_impact" id="impact1" value="Akan mengubah/meningkatkan protokol klinis di unit kerja" checked>
                  <label class="form-check-label small text-secondary" for="impact1">
                    <strong>Akan mengubah/meningkatkan</strong> protokol skrining, diagnosis, atau terapi di unit kerja saya.
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="clinical_practice_impact" id="impact2" value="Memperkuat konfirmasi atas praktik klinis berbasis bukti saat ini">
                  <label class="form-check-label small text-secondary" for="impact2">
                    <strong>Memperkuat konfirmasi</strong> bahwa praktik klinis yang saya lakukan saat ini telah sesuai bukti ilmiah terkini.
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="clinical_practice_impact" id="impact3" value="Memberikan wawasan penanganan kasus sulit & komplikasi">
                  <label class="form-check-label small text-secondary" for="impact3">
                    <strong>Memberikan wawasan baru</strong> untuk penatalaksanaan kasus-kasus sulit, komplikasi, atau rujukan.
                  </label>
                </div>
              </div>
            </div>

            <!-- Practice Change Plan & Feedback -->
            <div class="p-3 bg-white rounded-3 border">
              <label class="form-label fw-bold text-navy small mb-1">
                6. Rencana Perubahan Praktik atau Masukan Topik Selanjutnya (Opsional)
              </label>
              <textarea name="practice_change_plan" rows="2" class="form-control form-control-sm rounded-3" placeholder="Tuliskan poin praktis yang akan Anda terapkan atau usulan modul klinis berikutnya..."></textarea>
            </div>
          </div>
        </div>

        <div class="modal-footer bg-light p-3 border-top d-flex justify-content-between">
          <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold" data-bs-dismiss="modal">
            Batal
          </button>
          <button type="submit" class="btn btn-navy text-white btn-sm rounded-pill px-4 py-2 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" style="background:#0B132B;">
            <i class="bi bi-award-fill text-warning"></i> Simpan Evaluasi & Terbitkan Sertifikat SKP
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

