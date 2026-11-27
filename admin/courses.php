<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Course;
use App\Models\User;

Course::ensureTables();

// Handle Direct CSV Export for IDI & Kemenkes P2KB Accreditation Audit
if (isset($_GET['export']) && $_GET['export'] === 'p2kb_csv') {
    $cId = (int)($_GET['id'] ?? 0);
    $data = Course::getExportDataForP2KB($cId ?: null);

    $filename = 'INI-LMS-Rekap-P2KB-SKP-' . ($cId ? 'Course-' . $cId . '-' : 'All-') . date('Ymd-His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    // Add UTF-8 BOM for Excel
    fputs($output, "\xEF\xBB\xBF");

    // CSV Headers
    fputcsv($output, [
        'ID Pendaftaran',
        'Nama Lengkap & Gelar',
        'Email',
        'No. Telepon',
        'NPA IDI / KTA',
        'Spesialisasi / Jenjang',
        'Kategori Anggota',
        'Judul Kursus CME',
        'Poin SKP IDI',
        'Progres Belajar (%)',
        'Nilai Post-Test (%)',
        'Status Ujian',
        'Status Pendaftaran',
        'Kode Sertifikat Resmi',
        'Tanggal Bergabung',
        'Tanggal Lulus'
    ]);

    foreach ($data as $row) {
        $examStatus = ($row['quiz_score'] !== null) ? (((int)$row['quiz_passed'] === 1) ? 'LULUS' : 'REMEDIAL') : 'BELUM UJIAN';
        fputcsv($output, [
            $row['enrollment_id'],
            $row['doctor_name'],
            $row['doctor_email'],
            $row['doctor_phone'] ?? '-',
            $row['npa_idi'] ?? '-',
            $row['specialization'] ?? '-',
            $row['membership_type'] ?? 'Professional Member',
            $row['course_title'],
            $row['skp_idi'] . ' SKP',
            $row['progress_percent'] . '%',
            ($row['quiz_score'] !== null ? $row['quiz_score'] . '%' : '-'),
            $examStatus,
            $row['enrollment_status'],
            $row['certificate_code'] ?? '-',
            $row['enrolled_at'],
            $row['completed_at'] ?? '-'
        ]);
    }
    fclose($output);
    exit;
}

$pageTitle = "Master edX LMS & Kursus CME";
require_once __DIR__ . '/admin_header.php';

$view = $_GET['view'] ?? 'list';
$courseId = (int)($_GET['id'] ?? 0);
$currentCourse = $courseId ? Course::getCourseDetails($courseId) : null;
$users = User::all('name ASC');

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // 1. Create Course
    if ($action === 'create_course') {
        $data = [
            'title_id' => trim($_POST['title_id'] ?? ''),
            'title_en' => trim($_POST['title_en'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
            'category' => $_POST['category'] ?? 'Neurovascular',
            'level' => $_POST['level'] ?? 'Intermediate',
            'instructor_name' => trim($_POST['instructor_name'] ?? 'Faculty INI'),
            'instructor_title' => trim($_POST['instructor_title'] ?? 'Spesialis Neurologi (Sp.N)'),
            'instructor_institution' => trim($_POST['instructor_institution'] ?? 'Indonesia Neuroscience Institute'),
            'instructor_avatar' => trim($_POST['instructor_avatar'] ?? ''),
            'description_id' => trim($_POST['description_id'] ?? ''),
            'description_en' => trim($_POST['description_en'] ?? ''),
            'learning_objectives' => trim($_POST['learning_objectives'] ?? ''),
            'skp_idi' => (int)($_POST['skp_idi'] ?? 4),
            'duration_hours' => (float)($_POST['duration_hours'] ?? 4.0),
            'price_idr' => (float)($_POST['price_idr'] ?? 0),
            'is_free_for_members' => isset($_POST['is_free_for_members']) ? 1 : 0,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'badge_tag' => trim($_POST['badge_tag'] ?? 'CME SKP'),
            'thumbnail_url' => trim($_POST['thumbnail_url'] ?? ''),
            'video_preview_url' => trim($_POST['video_preview_url'] ?? ''),
            'status' => $_POST['status'] ?? 'Published'
        ];

        $newId = Course::createCourse($data);
        if ($newId > 0) {
            $_SESSION['flash_success'] = "🎉 Kursus CME baru berhasil dibuat! Silakan tambahkan materi & modul kurikulum.";
            header("Location: " . BASE_URL . "admin/courses?view=curriculum&id=" . $newId);
            exit;
        } else {
            $_SESSION['flash_error'] = "Gagal membuat kursus. Pastikan data terisi lengkap.";
            header("Location: " . BASE_URL . "admin/courses?view=create");
            exit;
        }
    }

    // 2. Update Course
    if ($action === 'update_course') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'title_id' => trim($_POST['title_id'] ?? ''),
            'title_en' => trim($_POST['title_en'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
            'category' => $_POST['category'] ?? 'Neurovascular',
            'level' => $_POST['level'] ?? 'Intermediate',
            'instructor_name' => trim($_POST['instructor_name'] ?? 'Faculty INI'),
            'instructor_title' => trim($_POST['instructor_title'] ?? 'Spesialis Neurologi (Sp.N)'),
            'instructor_institution' => trim($_POST['instructor_institution'] ?? 'Indonesia Neuroscience Institute'),
            'instructor_avatar' => trim($_POST['instructor_avatar'] ?? ''),
            'description_id' => trim($_POST['description_id'] ?? ''),
            'description_en' => trim($_POST['description_en'] ?? ''),
            'learning_objectives' => trim($_POST['learning_objectives'] ?? ''),
            'skp_idi' => (int)($_POST['skp_idi'] ?? 4),
            'duration_hours' => (float)($_POST['duration_hours'] ?? 4.0),
            'price_idr' => (float)($_POST['price_idr'] ?? 0),
            'is_free_for_members' => isset($_POST['is_free_for_members']) ? 1 : 0,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'badge_tag' => trim($_POST['badge_tag'] ?? 'CME SKP'),
            'thumbnail_url' => trim($_POST['thumbnail_url'] ?? ''),
            'video_preview_url' => trim($_POST['video_preview_url'] ?? ''),
            'status' => $_POST['status'] ?? 'Published'
        ];

        if (Course::updateCourse($id, $data)) {
            $_SESSION['flash_success'] = "Data kursus berhasil diperbarui.";
        } else {
            $_SESSION['flash_error'] = "Gagal memperbarui kursus.";
        }
        header("Location: " . BASE_URL . "admin/courses?view=edit&id=" . $id);
        exit;
    }

    // 3. Delete Course
    if ($action === 'delete_course') {
        $id = (int)($_POST['id'] ?? 0);
        if (Course::deleteCourse($id)) {
            $_SESSION['flash_success'] = "Kursus dan seluruh modul, unit materi, kuis serta diskusi terkait berhasil dihapus.";
        } else {
            $_SESSION['flash_error'] = "Gagal menghapus kursus.";
        }
        header("Location: " . BASE_URL . "admin/courses");
        exit;
    }

    // 4. Save Module (Create / Update)
    if ($action === 'save_module') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $mId = (int)($_POST['module_id'] ?? 0);
        Course::saveModule([
            'id' => $mId,
            'course_id' => $cId,
            'title_id' => trim($_POST['title_id'] ?? ''),
            'title_en' => trim($_POST['title_en'] ?? ''),
            'order_index' => (int)($_POST['order_index'] ?? 1)
        ]);
        $_SESSION['flash_success'] = "Modul silabus berhasil disimpan.";
        header("Location: " . BASE_URL . "admin/courses?view=curriculum&id=" . $cId);
        exit;
    }

    // 5. Delete Module
    if ($action === 'delete_module') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $mId = (int)($_POST['module_id'] ?? 0);
        Course::deleteModule($mId);
        $_SESSION['flash_success'] = "Modul dan unit di dalamnya berhasil dihapus.";
        header("Location: " . BASE_URL . "admin/courses?view=curriculum&id=" . $cId);
        exit;
    }

    // 6. Save Lesson / Unit (Create / Update)
    if ($action === 'save_lesson') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $lId = (int)($_POST['lesson_id'] ?? 0);
        Course::saveLesson([
            'id' => $lId,
            'course_id' => $cId,
            'module_id' => (int)$_POST['module_id'],
            'title_id' => trim($_POST['title_id'] ?? ''),
            'title_en' => trim($_POST['title_en'] ?? ''),
            'duration_minutes' => (int)($_POST['duration_minutes'] ?? 15),
            'video_url' => trim($_POST['video_url'] ?? ''),
            'content_html' => trim($_POST['content_html'] ?? ''),
            'is_preview' => isset($_POST['is_preview']) ? 1 : 0,
            'order_index' => (int)($_POST['order_index'] ?? 1)
        ]);
        $_SESSION['flash_success'] = "Unit materi pembelajaran berhasil disimpan.";
        header("Location: " . BASE_URL . "admin/courses?view=curriculum&id=" . $cId);
        exit;
    }

    // 7. Delete Lesson
    if ($action === 'delete_lesson') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $lId = (int)($_POST['lesson_id'] ?? 0);
        Course::deleteLesson($lId);
        $_SESSION['flash_success'] = "Unit materi berhasil dihapus.";
        header("Location: " . BASE_URL . "admin/courses?view=curriculum&id=" . $cId);
        exit;
    }

    // 8. Save Quiz Settings
    if ($action === 'save_quiz') {
        $cId = (int)($_POST['course_id'] ?? 0);
        Course::saveQuiz([
            'course_id' => $cId,
            'title_id' => trim($_POST['title_id'] ?? 'Post-Test Evaluasi SKP'),
            'title_en' => trim($_POST['title_en'] ?? 'Post-Test CME Evaluation'),
            'duration_minutes' => (int)($_POST['duration_minutes'] ?? 15),
            'passing_score_pct' => (int)($_POST['passing_score_pct'] ?? 80),
            'instructions_id' => trim($_POST['instructions_id'] ?? '')
        ]);
        $_SESSION['flash_success'] = "Pengaturan Post-Test SKP berhasil diperbarui.";
        header("Location: " . BASE_URL . "admin/courses?view=quiz&id=" . $cId);
        exit;
    }

    // 9. Save Quiz Question
    if ($action === 'save_question') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $qId = (int)($_POST['question_id'] ?? 0);
        $quizId = (int)($_POST['quiz_id'] ?? 0);

        Course::saveQuizQuestion([
            'id' => $qId,
            'course_id' => $cId,
            'quiz_id' => $quizId,
            'question_text' => trim($_POST['question_text'] ?? ''),
            'option_a' => trim($_POST['option_a'] ?? ''),
            'option_b' => trim($_POST['option_b'] ?? ''),
            'option_c' => trim($_POST['option_c'] ?? ''),
            'option_d' => trim($_POST['option_d'] ?? ''),
            'correct_option' => trim($_POST['correct_option'] ?? 'A'),
            'explanation_rationale' => trim($_POST['explanation_rationale'] ?? ''),
            'reference_journal' => trim($_POST['reference_journal'] ?? ''),
            'order_index' => (int)($_POST['order_index'] ?? 1)
        ]);

        $_SESSION['flash_success'] = "Soal evaluasi SKP & pembahasan medis berhasil disimpan.";
        header("Location: " . BASE_URL . "admin/courses?view=quiz&id=" . $cId);
        exit;
    }

    // 10. Delete Quiz Question
    if ($action === 'delete_question') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $qId = (int)($_POST['question_id'] ?? 0);
        Course::deleteQuizQuestion($qId);
        $_SESSION['flash_success'] = "Soal kuis berhasil dihapus.";
        header("Location: " . BASE_URL . "admin/courses?view=quiz&id=" . $cId);
        exit;
    }

    // 11. Manual Enroll Member
    if ($action === 'manual_enroll') {
        $uId = (int)($_POST['user_id'] ?? 0);
        $cId = (int)($_POST['course_id'] ?? 0);
        if ($uId > 0 && $cId > 0) {
            Course::enrollUser($uId, $cId);
            $_SESSION['flash_success'] = "Anggota berhasil didaftarkan ke program kursus ini.";
        }
        header("Location: " . BASE_URL . "admin/courses?view=enrollments&id=" . $cId);
        exit;
    }

    // 12. Update Enrollment
    if ($action === 'update_enrollment') {
        $enId = (int)($_POST['enrollment_id'] ?? 0);
        $cId = (int)($_POST['course_id'] ?? 0);
        $status = $_POST['status'] ?? 'Active';
        $progress = (int)($_POST['progress_percent'] ?? 0);

        Course::updateEnrollment($enId, $status, $progress);
        $_SESSION['flash_success'] = "Status progres anggota berhasil diperbarui.";
        header("Location: " . BASE_URL . "admin/courses?view=enrollments" . ($cId ? "&id=" . $cId : ''));
        exit;
    }

    // 13. Delete Enrollment
    if ($action === 'delete_enrollment') {
        $enId = (int)($_POST['enrollment_id'] ?? 0);
        $cId = (int)($_POST['course_id'] ?? 0);
        Course::deleteEnrollment($enId);
        $_SESSION['flash_success'] = "Pendaftaran anggota berhasil dibatalkan/dihapus.";
        header("Location: " . BASE_URL . "admin/courses?view=enrollments" . ($cId ? "&id=" . $cId : ''));
        exit;
    }

    // 14. Post Faculty / Instructor Reply in Discussion
    if ($action === 'post_instructor_reply') {
        $discId = (int)($_POST['discussion_id'] ?? 0);
        $cId = (int)($_POST['course_id'] ?? 0);
        $replyText = trim($_POST['reply_text'] ?? '');
        $adminUserId = (int)($_SESSION['user']['id'] ?? 1);

        if ($discId > 0 && !empty($replyText)) {
            Course::postDiscussionReply($adminUserId, $discId, $replyText, true);
            $_SESSION['flash_success'] = "Tanggapan resmi Instruktur/Fakultas berhasil dikirim.";
        }
        header("Location: " . BASE_URL . "admin/courses?view=discussions" . ($cId ? "&id=" . $cId : ''));
        exit;
    }

    // 15. Delete Discussion Thread
    if ($action === 'delete_discussion') {
        $discId = (int)($_POST['discussion_id'] ?? 0);
        $cId = (int)($_POST['course_id'] ?? 0);
        Course::deleteDiscussion($discId);
        $_SESSION['flash_success'] = "Diskusi klinis berhasil dihapus.";
        header("Location: " . BASE_URL . "admin/courses?view=discussions" . ($cId ? "&id=" . $cId : ''));
        exit;
    }

    // 16. Delete Review
    if ($action === 'delete_review') {
        $revId = (int)($_POST['review_id'] ?? 0);
        $cId = (int)($_POST['course_id'] ?? 0);
        Course::deleteReview($revId);
        $_SESSION['flash_success'] = "Ulasan / rating berhasil dihapus.";
        header("Location: " . BASE_URL . "admin/courses?view=reviews" . ($cId ? "&id=" . $cId : ''));
        exit;
    }

    // 17. Save Handout / Document
    if ($action === 'save_handout') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $hId = (int)($_POST['handout_id'] ?? 0);

        Course::saveHandout([
            'id' => $hId,
            'course_id' => $cId,
            'lesson_id' => !empty($_POST['lesson_id']) ? (int)$_POST['lesson_id'] : null,
            'title' => trim($_POST['title'] ?? ''),
            'file_type' => trim($_POST['file_type'] ?? 'PDF'),
            'file_url' => trim($_POST['file_url'] ?? ''),
            'file_size' => trim($_POST['file_size'] ?? '2.0 MB'),
            'description' => trim($_POST['description'] ?? ''),
            'order_index' => (int)($_POST['order_index'] ?? 1)
        ]);

        $_SESSION['flash_success'] = "Dokumen materi & PPK berhasil disimpan.";
        header("Location: " . BASE_URL . "admin/courses?view=handouts&id=" . $cId);
        exit;
    }

    // 18. Delete Handout
    if ($action === 'delete_handout') {
        $cId = (int)($_POST['course_id'] ?? 0);
        $hId = (int)($_POST['handout_id'] ?? 0);
        Course::deleteHandout($hId);
        $_SESSION['flash_success'] = "Dokumen materi berhasil dihapus.";
        header("Location: " . BASE_URL . "admin/courses?view=handouts&id=" . $cId);
        exit;
    }
}

// Fetch stats and lists based on view
$stats = Course::getAdminStats();
$allCourses = Course::getAllCourses(null, 'all', null);
?>

<!-- Course LMS Admin CSS Extensions -->
<style>
.lms-stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}
.lms-stat-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 12px;
  padding: 16px 20px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.lms-tab-nav {
  display: flex;
  gap: 8px;
  border-bottom: 2px solid #E2E8F0;
  margin-bottom: 24px;
  overflow-x: auto;
  white-space: nowrap;
  padding-bottom: 2px;
}
.lms-tab-link {
  padding: 10px 18px;
  border-radius: 8px 8px 0 0;
  font-size: 13.5px;
  font-weight: 700;
  color: #64748B;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.2s;
}
.lms-tab-link:hover {
  color: #0B3A82;
  background: #F8FAFC;
}
.lms-tab-link.active {
  color: #0B3A82;
  border-bottom: 3px solid #008272;
  background: #FFFFFF;
}
.course-thumb-preview {
  width: 54px;
  height: 38px;
  border-radius: 6px;
  object-fit: cover;
  background: #0F172A;
}
.module-accordion-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 10px;
  margin-bottom: 14px;
  overflow: hidden;
}
.module-accordion-header {
  background: #F8FAFC;
  padding: 12px 18px;
  border-bottom: 1px solid #E2E8F0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.lesson-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 18px;
  border-bottom: 1px solid #F1F5F9;
  font-size: 13px;
}
.lesson-row:last-child {
  border-bottom: none;
}
</style>

<!-- Top LMS Admin Header Bar -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:#0B3A82; margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-collection-play-fill" style="color:#008272;"></i> Master edX LMS & Kursus CME
    </h1>
    <p style="font-size:13px; color:#64748B; margin:0;">
      Pusat pengelolaan penuh katalog program ilmiah, kurikulum video HD, evaluasi post-test SKP IDI, survey kepatuhan ACCME, dan ekspor pelaporan P2KB.
    </p>
  </div>
  
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>admin/courses?export=p2kb_csv" class="admin-btn admin-btn-success" style="background:#15803D; color:#FFF; font-size:12.5px;" title="Unduh Rekapitulasi Data Seluruh Peserta & Kelulusan SKP untuk IDI">
      <i class="bi bi-file-earmark-excel-fill"></i> Export Rekap P2KB IDI (CSV)
    </a>
    <a href="<?= BASE_URL ?>member/courses" target="_blank" class="admin-btn admin-btn-secondary" style="font-size:12.5px;">
      <i class="bi bi-box-arrow-up-right"></i> Lihat Member Portal
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=create" class="admin-btn admin-btn-primary" style="font-size:12.5px;">
      <i class="bi bi-plus-lg"></i> Buat Kursus Baru
    </a>
  </div>
</div>

<!-- LMS KPI Summary Cards -->
<div class="lms-stat-grid">
  <div class="lms-stat-card">
    <div>
      <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Kursus CME</div>
      <div style="font-size:22px; font-weight:800; color:#0B3A82; margin-top:2px;"><?= $stats['courses'] ?></div>
    </div>
    <div style="width:42px; height:42px; border-radius:10px; background:rgba(0,130,114,0.12); color:#008272; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-journal-bookmark-fill"></i>
    </div>
  </div>

  <div class="lms-stat-card">
    <div>
      <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Pendaftaran</div>
      <div style="font-size:22px; font-weight:800; color:#0B3A82; margin-top:2px;"><?= $stats['enrollments'] ?></div>
    </div>
    <div style="width:42px; height:42px; border-radius:10px; background:rgba(11,87,208,0.12); color:#0B57D0; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-people-fill"></i>
    </div>
  </div>

  <div class="lms-stat-card">
    <div>
      <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Unit Materi Video</div>
      <div style="font-size:22px; font-weight:800; color:#0B3A82; margin-top:2px;"><?= $stats['lessons'] ?></div>
    </div>
    <div style="width:42px; height:42px; border-radius:10px; background:rgba(217,119,6,0.12); color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-play-circle-fill"></i>
    </div>
  </div>

  <div class="lms-stat-card">
    <div>
      <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Lulus Post-Test SKP</div>
      <div style="font-size:22px; font-weight:800; color:#0B3A82; margin-top:2px;"><?= $stats['passed_quizzes'] ?></div>
    </div>
    <div style="width:42px; height:42px; border-radius:10px; background:rgba(22,163,74,0.12); color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-patch-check-fill"></i>
    </div>
  </div>
</div>

<!-- =========================================================================
     VIEW SWITCHER & COURSE SELECTION SUBNAV (When in detail view)
     ========================================================================= -->
<?php if ($currentCourse && $view !== 'list' && $view !== 'create'): ?>
  <div style="background:#0B132B; color:#FFF; border-radius:12px; padding:16px 20px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
      <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
        <span class="badge" style="background:#008272; color:#FFF; font-size:10.5px;"><?= $currentCourse['skp_idi'] ?> SKP IDI</span>
        <span style="font-size:11.5px; color:#94A3B8;"><?= e($currentCourse['category']) ?> • <?= e($currentCourse['level']) ?></span>
      </div>
      <h3 style="font-size:18px; font-weight:800; color:#FFF; margin:0;"><?= e($currentCourse['title_id']) ?></h3>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="<?= BASE_URL ?>admin/courses?export=p2kb_csv&id=<?= $currentCourse['id'] ?>" class="admin-btn admin-btn-success" style="background:#15803D; color:#FFF; border:none; font-size:12px;">
        <i class="bi bi-file-earmark-spreadsheet"></i> Export Nilai Kursus Ini (CSV)
      </a>
      <a href="<?= BASE_URL ?>member/course-view?id=<?= $currentCourse['id'] ?>" target="_blank" class="admin-btn admin-btn-secondary" style="background:rgba(255,255,255,0.15); color:#FFF; border:none; font-size:12px;">
        <i class="bi bi-eye"></i> Buka Classroom
      </a>
      <a href="<?= BASE_URL ?>admin/courses" class="admin-btn admin-btn-secondary" style="background:rgba(255,255,255,0.15); color:#FFF; border:none; font-size:12px;">
        <i class="bi bi-arrow-left"></i> Semua Kursus
      </a>
    </div>
  </div>

  <div class="lms-tab-nav">
    <a href="<?= BASE_URL ?>admin/courses?view=edit&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'edit' ? 'active' : '' ?>">
      <i class="bi bi-gear-fill"></i> Informasi & Pengaturan
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=curriculum&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'curriculum' ? 'active' : '' ?>">
      <i class="bi bi-collection-play"></i> Kurikulum & Unit Video (<?= count($currentCourse['all_lessons'] ?? []) ?>)
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=handouts&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'handouts' ? 'active' : '' ?>">
      <i class="bi bi-file-earmark-pdf-fill text-danger"></i> Dokumen & PPK (Handouts)
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=quiz&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'quiz' ? 'active' : '' ?>">
      <i class="bi bi-patch-question"></i> Post-Test & Evaluasi SKP
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=enrollments&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'enrollments' ? 'active' : '' ?>">
      <i class="bi bi-people"></i> Pendaftaran & Progres Peserta
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=evaluations&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'evaluations' ? 'active' : '' ?>">
      <i class="bi bi-clipboard-data-fill text-success"></i> Survey Mutu CME (ACCME)
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=discussions&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'discussions' ? 'active' : '' ?>">
      <i class="bi bi-chat-square-quote"></i> Diskusi & Q&A Klinis
    </a>
    <a href="<?= BASE_URL ?>admin/courses?view=reviews&id=<?= $currentCourse['id'] ?>" class="lms-tab-link <?= $view === 'reviews' ? 'active' : '' ?>">
      <i class="bi bi-star"></i> Ulasan & Testimoni
    </a>
  </div>
<?php endif; ?>

<!-- =========================================================================
     1. VIEW: LIST / CATALOG OF ALL COURSES
     ========================================================================= -->
<?php if ($view === 'list'): ?>
  <div class="admin-card">
    <div style="padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <h2 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
        Daftar Kursus & Modul CME INI Academy
      </h2>
      <div style="font-size:12.5px; color:#64748B;">
        Menampilkan <strong><?= count($allCourses) ?> kursus</strong> terdaftar
      </div>
    </div>

    <div class="table-responsive">
      <table class="admin-table" style="width:100%;">
        <thead>
          <tr>
            <th style="width:60px;">Media</th>
            <th>Judul Kursus & Kategori</th>
            <th>Instruktur</th>
            <th>SKP & Durasi</th>
            <th>Akses & Harga</th>
            <th>Status</th>
            <th style="width:220px; text-align:right;">Aksi & Pengelolaan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allCourses)): ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:32px; color:#64748B;">
                Belum ada kursus. Silakan klik tombol "Buat Kursus Baru".
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($allCourses as $c): 
              $thumb = !empty($c['thumbnail_url']) ? $c['thumbnail_url'] : (BASE_URL . 'assets/images/courses/course-stroke-th.jpg');
            ?>
              <tr>
                <td>
                  <img src="<?= e($thumb) ?>" alt="thumb" class="course-thumb-preview" onerror="this.src='https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=200&auto=format&fit=crop';">
                </td>
                <td>
                  <div style="font-weight:800; color:#0B3A82; font-size:13.5px; margin-bottom:2px;">
                    <a href="<?= BASE_URL ?>admin/courses?view=curriculum&id=<?= $c['id'] ?>" style="color:inherit; text-decoration:none;">
                      <?= e($c['title_id']) ?>
                    </a>
                  </div>
                  <div style="font-size:11.5px; color:#64748B;">
                    <span class="badge" style="background:#E2E8F0; color:#334155; font-size:10px;"><?= e($c['category']) ?></span>
                    <span style="margin-left:4px;"><?= e($c['level']) ?></span>
                  </div>
                </td>
                <td>
                  <div style="font-weight:700; color:#1E293B; font-size:12.5px;"><?= e($c['instructor_name']) ?></div>
                  <div style="font-size:11px; color:#64748B;"><?= e($c['instructor_title']) ?></div>
                </td>
                <td>
                  <div style="font-weight:800; color:#008272; font-size:12.5px;">
                    <i class="bi bi-award-fill"></i> <?= $c['skp_idi'] ?> SKP IDI
                  </div>
                  <div style="font-size:11px; color:#64748B;"><?= $c['duration_hours'] ?> Jam Total</div>
                </td>
                <td>
                  <?php if ((int)$c['is_free_for_members'] === 1 || (float)$c['price_idr'] == 0): ?>
                    <span class="badge" style="background:rgba(0,130,114,0.12); color:#008272; font-weight:700; font-size:11px;">
                      GRATIS ANGGOTA
                    </span>
                  <?php else: ?>
                    <span class="badge" style="background:rgba(11,19,43,0.1); color:#0B132B; font-weight:700; font-size:11px;">
                      Rp <?= number_format($c['price_idr'], 0, ',', '.') ?>
                    </span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($c['status'] === 'Published'): ?>
                    <span class="badge" style="background:#DCFCE7; color:#15803D; font-weight:700; font-size:11px;">
                      <i class="bi bi-check-circle-fill"></i> Published
                    </span>
                  <?php else: ?>
                    <span class="badge" style="background:#FEF3C7; color:#B45309; font-weight:700; font-size:11px;">
                      <?= e($c['status']) ?>
                    </span>
                  <?php endif; ?>
                </td>
                <td style="text-align:right;">
                  <div style="display:flex; justify-content:flex-end; gap:4px; flex-wrap:wrap;">
                    <a href="<?= BASE_URL ?>admin/courses?view=curriculum&id=<?= $c['id'] ?>" class="admin-btn admin-btn-primary" style="padding:5px 10px; font-size:11.5px;" title="Kelola Kurikulum & Unit Video">
                      <i class="bi bi-collection-play"></i> Kurikulum
                    </a>
                    <a href="<?= BASE_URL ?>admin/courses?view=edit&id=<?= $c['id'] ?>" class="admin-btn admin-btn-secondary" style="padding:5px 9px; font-size:11.5px;" title="Edit Pengaturan">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini beserta seluruh materi, kuis, dan data pendaftaran di dalamnya?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_course">
                      <input type="hidden" name="id" value="<?= $c['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-danger" style="padding:5px 8px; font-size:11.5px;" title="Hapus Kursus">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<!-- =========================================================================
     2. VIEW: CREATE OR EDIT COURSE DETAILS
     ========================================================================= -->
<?php if ($view === 'create' || $view === 'edit'): 
  $isEdit = ($view === 'edit' && $currentCourse);
  $formData = $isEdit ? $currentCourse : [];
?>
  <div class="admin-card" style="padding:28px; max-width:960px; margin:0 auto;">
    <div style="border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center;">
      <h2 style="font-size:17px; font-weight:800; color:#0B3A82; margin:0;">
        <i class="bi <?= $isEdit ? 'bi-pencil-square' : 'bi-plus-circle' ?> me-1"></i>
        <?= $isEdit ? 'Edit Rincian Kursus: ' . e($formData['title_id']) : 'Buat Program Kursus CME Baru' ?>
      </h2>
      <a href="<?= BASE_URL ?>admin/courses" class="admin-btn admin-btn-secondary" style="font-size:12px;">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
      </a>
    </div>

    <form action="" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $isEdit ? 'update_course' : 'create_course' ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $formData['id'] ?>">
      <?php endif; ?>

      <!-- Dual Titles -->
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Kursus (Bahasa Indonesia) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_id" required value="<?= e($formData['title_id'] ?? '') ?>" placeholder="Contoh: Tata Laksana Stroke Iskemik Hiperakut & Trombektomi" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Kursus (English) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_en" required value="<?= e($formData['title_en'] ?? '') ?>" placeholder="e.g. Hyperacute Ischemic Stroke & Mechanical Thrombectomy Masterclass" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>
      </div>

      <!-- Slug & Badge -->
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            URL Slug (Opsional - otomatis dibuat jika kosong)
          </label>
          <input type="text" name="slug" value="<?= e($formData['slug'] ?? '') ?>" placeholder="tata-laksana-stroke-iskemik" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Badge Tag / Pita Khusus
          </label>
          <input type="text" name="badge_tag" value="<?= e($formData['badge_tag'] ?? 'CME SKP') ?>" placeholder="Contoh: 8 SKP IDI, Masterclass, Terpopuler" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>
      </div>

      <!-- Category, Level, SKP, Duration -->
      <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:14px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Kategori Spesialisasi <span style="color:#EF4444;">*</span>
          </label>
          <select name="category" required style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
            <?php 
              $cats = ['Neurovascular', 'Neuro-Oncology', 'Neuro-Trauma', 'Pediatric Neurology', 'Spine & Peripheral', 'Neuro-Immunology', 'Neuro-Degenerative', 'Clinical Neuroscience'];
              foreach ($cats as $cat):
            ?>
              <option value="<?= $cat ?>" <?= (($formData['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Target Level Peserta <span style="color:#EF4444;">*</span>
          </label>
          <select name="level" required style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
            <option value="Beginner" <?= (($formData['level'] ?? '') === 'Beginner') ? 'selected' : '' ?>>Semua Jenjang / GP</option>
            <option value="Intermediate" <?= (($formData['level'] ?? '') === 'Intermediate') ? 'selected' : '' ?>>Residen & Dokter Umum</option>
            <option value="Advanced" <?= (($formData['level'] ?? '') === 'Advanced') ? 'selected' : '' ?>>Spesialis Saraf (Sp.N / Sp.BS)</option>
            <option value="Specialist" <?= (($formData['level'] ?? '') === 'Specialist') ? 'selected' : '' ?>>Konsultan Subspesialis</option>
          </select>
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Poin SKP IDI <span style="color:#EF4444;">*</span>
          </label>
          <input type="number" name="skp_idi" min="1" max="50" required value="<?= (int)($formData['skp_idi'] ?? 4) ?>" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Estimasi Jam Belajar
          </label>
          <input type="number" step="0.5" name="duration_hours" min="0.5" max="100" value="<?= (float)($formData['duration_hours'] ?? 4.0) ?>" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>
      </div>

      <!-- Pricing & Member Access -->
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px; background:#F8FAFC; padding:16px; border-radius:8px; border:1px solid #E2E8F0;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Harga Normal Non-Member (IDR)
          </label>
          <input type="number" name="price_idr" min="0" step="50000" value="<?= (float)($formData['price_idr'] ?? 0) ?>" placeholder="0 untuk kursus gratis" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div style="display:flex; flex-direction:column; justify-content:center; gap:8px;">
          <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:700; color:#0B3A82; cursor:pointer;">
            <input type="checkbox" name="is_free_for_members" value="1" <?= (!isset($formData['is_free_for_members']) || (int)$formData['is_free_for_members'] === 1) ? 'checked' : '' ?> style="width:18px; height:18px;">
            <span>Akses Gratis untuk Anggota INI (Benefit Membership)</span>
          </label>
          <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:700; color:#D97706; cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1" <?= (!empty($formData['is_featured'])) ? 'checked' : '' ?> style="width:18px; height:18px;">
            <span>Tampilkan di Sorotan Utama (Featured Masterclass)</span>
          </label>
        </div>
      </div>

      <!-- Instructor Info -->
      <div style="border-top:1px dashed #E2E8F0; padding-top:16px; margin-bottom:16px;">
        <h4 style="font-size:13.5px; font-weight:800; color:#0B3A82; margin:0 0 12px 0;">Profil Instruktur & Narasumber</h4>
        <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Nama Instruktur *</label>
            <input type="text" name="instructor_name" required value="<?= e($formData['instructor_name'] ?? 'Prof. Dr. dr. Handoko, Sp.S(K)') ?>" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Gelar & Jabatan Klinis *</label>
            <input type="text" name="instructor_title" required value="<?= e($formData['instructor_title'] ?? 'Konsultan Neurovaskular & Intervensi Endovaskular') ?>" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Institusi / Afiliasi</label>
            <input type="text" name="instructor_institution" value="<?= e($formData['instructor_institution'] ?? 'Indonesia Neuroscience Institute / RS Jantung & Otak') ?>" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
          </div>
        </div>
      </div>

      <!-- Media URLs -->
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Thumbnail / Banner Image URL</label>
          <input type="text" name="thumbnail_url" value="<?= e($formData['thumbnail_url'] ?? '') ?>" placeholder="https://..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Video Teaser / Trailer Preview URL (YouTube Embed / MP4)</label>
          <input type="text" name="video_preview_url" value="<?= e($formData['video_preview_url'] ?? '') ?>" placeholder="https://www.youtube.com/embed/..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>
      </div>

      <!-- Descriptions (ID & EN) -->
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Deskripsi Silabus (Bahasa Indonesia) *
          </label>
          <textarea name="description_id" rows="4" required style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;"><?= e($formData['description_id'] ?? '') ?></textarea>
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Deskripsi Silabus (English)
          </label>
          <textarea name="description_en" rows="4" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;"><?= e($formData['description_en'] ?? '') ?></textarea>
        </div>
      </div>

      <!-- Learning Objectives -->
      <div style="margin-bottom:20px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
          Tujuan Pembelajaran Khusus (Learning Objectives) - Pisahkan dengan enter/bullet
        </label>
        <textarea name="learning_objectives" rows="3" placeholder="Contoh:&#10;• Memahami kriteria inklusi dan eksklusi pemberian rtPA IV&#10;• Menginterpretasikan skor ASPECTS pada CT Scan non-kontras&#10;• Menerapkan protokol pasca trombektomi mekanik" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;"><?= e($formData['learning_objectives'] ?? '') ?></textarea>
      </div>

      <!-- Status & Submit -->
      <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #E2E8F0; padding-top:18px;">
        <div style="display:flex; align-items:center; gap:10px;">
          <label style="font-size:12px; font-weight:700; color:#1E293B;">Status Publikasi:</label>
          <select name="status" style="padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
            <option value="Published" <?= (($formData['status'] ?? '') === 'Published') ? 'selected' : '' ?>>Published (Aktif & Dapat Diakses)</option>
            <option value="Draft" <?= (($formData['status'] ?? '') === 'Draft') ? 'selected' : '' ?>>Draft (Belum Dipublikasi)</option>
            <option value="Archived" <?= (($formData['status'] ?? '') === 'Archived') ? 'selected' : '' ?>>Archived (Diarsipkan)</option>
          </select>
        </div>

        <button type="submit" class="admin-btn admin-btn-primary" style="padding:10px 24px; font-size:13.5px;">
          <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Buat Kursus & Lanjut ke Kurikulum' ?>
        </button>
      </div>

    </form>
  </div>
<?php endif; ?>

<!-- =========================================================================
     3. VIEW: CURRICULUM & LESSON UNIT BUILDER
     ========================================================================= -->
<?php if ($view === 'curriculum' && $currentCourse): ?>
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
    <div>
      <h3 style="font-size:17px; font-weight:800; color:#0B3A82; margin:0;">
        <i class="bi bi-diagram-3-fill me-1"></i> Struktur Modul & Unit Pembelajaran Video
      </h3>
      <p style="font-size:12.5px; color:#64748B; margin:0;">
        Kelola urutan bab (*modules*), video materi, durasi, dan catatan klinis interaktif untuk peserta.
      </p>
    </div>

    <!-- Add Module Trigger Button -->
    <button type="button" class="admin-btn admin-btn-primary" onclick="openAddModuleModal()" style="font-size:12px;">
      <i class="bi bi-folder-plus"></i> Tambah Modul (Bab) Baru
    </button>
  </div>

  <?php if (empty($currentCourse['modules'])): ?>
    <div class="admin-card" style="padding:36px; text-align:center;">
      <i class="bi bi-collection-play fs-1 text-muted d-block mb-2"></i>
      <h4 style="font-size:16px; font-weight:700; color:#0B3A82;">Belum Ada Modul pada Kursus Ini</h4>
      <p style="font-size:13px; color:#64748B; margin-bottom:16px;">Buat modul pertama untuk mulai menambahkan unit video materi.</p>
      <button type="button" class="admin-btn admin-btn-primary" onclick="openAddModuleModal()">
        <i class="bi bi-folder-plus me-1"></i> Tambah Modul 1
      </button>
    </div>
  <?php else: ?>
    <?php foreach ($currentCourse['modules'] as $mod): ?>
      <div class="module-accordion-card">
        <div class="module-accordion-header">
          <div style="display:flex; align-items:center; gap:10px;">
            <span class="badge" style="background:#0B132B; color:#FFF; font-size:11px;">
              Urutan #<?= $mod['order_index'] ?>
            </span>
            <strong style="font-size:14.5px; color:#0B3A82;"><?= e($mod['title_id']) ?></strong>
            <span style="font-size:12px; color:#64748B;">(<?= count($mod['lessons']) ?> Unit Materi)</span>
          </div>

          <div style="display:flex; gap:6px;">
            <button type="button" class="admin-btn admin-btn-primary" style="padding:4px 10px; font-size:11.5px;" onclick="openAddLessonModal(<?= $mod['id'] ?>)">
              <i class="bi bi-plus-lg"></i> Tambah Unit Video
            </button>
            <button type="button" class="admin-btn admin-btn-secondary" style="padding:4px 8px; font-size:11.5px;" onclick="openEditModuleModal(<?= $mod['id'] ?>, '<?= addslashes(e($mod['title_id'])) ?>', <?= $mod['order_index'] ?>)">
              <i class="bi bi-pencil"></i>
            </button>
            <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Hapus modul ini beserta seluruh unit materi di dalamnya?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete_module">
              <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
              <input type="hidden" name="module_id" value="<?= $mod['id'] ?>">
              <button type="submit" class="admin-btn admin-btn-danger" style="padding:4px 8px; font-size:11.5px;">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </div>
        </div>

        <div style="background:#FFFFFF;">
          <?php if (empty($mod['lessons'])): ?>
            <div style="padding:16px 20px; font-size:12.5px; color:#94A3B8; font-style:italic;">
              Belum ada unit video di modul ini. Klik tombol "Tambah Unit Video" di atas.
            </div>
          <?php else: ?>
            <?php foreach ($mod['lessons'] as $uIdx => $ls): ?>
              <div class="lesson-row">
                <div style="display:flex; align-items:center; gap:12px;">
                  <div style="width:28px; height:28px; border-radius:50%; background:rgba(0,130,114,0.1); color:#008272; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:11px;">
                    <?= $uIdx + 1 ?>
                  </div>
                  <div>
                    <div style="font-weight:700; color:#1E293B;">
                      <?= e($ls['title_id']) ?>
                      <?php if (!empty($ls['is_preview'])): ?>
                        <span class="badge" style="background:#FEF3C7; color:#B45309; font-size:9.5px; margin-left:4px;">PREVIEW GRATIS</span>
                      <?php endif; ?>
                    </div>
                    <div style="font-size:11.5px; color:#64748B; display:flex; gap:10px; margin-top:2px;">
                      <span><i class="bi bi-clock"></i> <?= $ls['duration_minutes'] ?> menit</span>
                      <span><i class="bi bi-play-btn"></i> <?= !empty($ls['video_url']) ? 'Video Tersemat' : 'Default Teaser' ?></span>
                    </div>
                  </div>
                </div>

                <div style="display:flex; gap:6px;">
                  <a href="<?= BASE_URL ?>member/course-view?id=<?= $currentCourse['id'] ?>&lesson=<?= $ls['id'] ?>" target="_blank" class="admin-btn admin-btn-secondary" style="padding:4px 8px; font-size:11.5px;" title="Lihat di Member Player">
                    <i class="bi bi-play-fill text-success"></i>
                  </a>
                  <button type="button" class="admin-btn admin-btn-secondary" style="padding:4px 8px; font-size:11.5px;" onclick='openEditLessonModal(<?= json_encode($ls) ?>)' title="Edit Unit">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Hapus unit materi ini?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_lesson">
                    <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
                    <input type="hidden" name="lesson_id" value="<?= $ls['id'] ?>">
                    <button type="submit" class="admin-btn admin-btn-danger" style="padding:4px 8px; font-size:11.5px;" title="Hapus Unit">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <!-- Modal Add/Edit Module -->
  <div id="moduleModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#FFF; border-radius:12px; width:90%; max-width:500px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.2);">
      <h3 id="moduleModalTitle" style="font-size:16px; font-weight:800; color:#0B3A82; margin:0 0 16px 0;">Tambah Modul Baru</h3>
      <form action="" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_module">
        <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
        <input type="hidden" name="module_id" id="inputModuleId" value="0">
        
        <div style="margin-bottom:14px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Nama / Topik Modul (ID) *</label>
          <input type="text" name="title_id" id="inputModuleTitle" required placeholder="Contoh: Modul 2: Protokol Trombektomi & Intervensi" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom:16px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Nomor Urutan Modul</label>
          <input type="number" name="order_index" id="inputModuleOrder" min="1" value="1" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div style="display:flex; justify-content:flex-end; gap:8px;">
          <button type="button" class="admin-btn admin-btn-secondary" onclick="closeModuleModal()">Batal</button>
          <button type="submit" class="admin-btn admin-btn-primary">Simpan Modul</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Add/Edit Lesson -->
  <div id="lessonModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; overflow-y:auto; padding:20px;">
    <div style="background:#FFF; border-radius:12px; width:90%; max-width:680px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.2); margin:auto;">
      <h3 id="lessonModalTitle" style="font-size:16px; font-weight:800; color:#0B3A82; margin:0 0 16px 0;">Tambah Unit Video Baru</h3>
      <form action="" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_lesson">
        <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
        <input type="hidden" name="lesson_id" id="inputLessonId" value="0">
        
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:14px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Judul Unit Materi *</label>
            <input type="text" name="title_id" id="inputLessonTitle" required placeholder="Contoh: Unit 1.1: Pemilihan Pasien Berdasarkan CT Perfusion" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Modul Induk *</label>
            <select name="module_id" id="selectLessonModule" required style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
              <?php foreach ($currentCourse['modules'] as $m): ?>
                <option value="<?= $m['id'] ?>"><?= e($m['title_id']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: 2fr 1fr 1fr; gap:14px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">URL Video Embed (YouTube, Vimeo, MP4) *</label>
            <input type="text" name="video_url" id="inputLessonVideo" placeholder="https://www.youtube.com/embed/..." style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Durasi (Menit)</label>
            <input type="number" name="duration_minutes" id="inputLessonDuration" min="1" max="300" value="15" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Urutan</label>
            <input type="number" name="order_index" id="inputLessonOrder" min="1" value="1" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
          </div>
        </div>

        <div style="margin-bottom:14px;">
          <label style="display:flex; align-items:center; gap:8px; font-size:12.5px; font-weight:700; color:#B45309; cursor:pointer;">
            <input type="checkbox" name="is_preview" id="checkLessonPreview" value="1">
            <span>Izinkan Preview Terbuka (Sampel Gratis untuk Calon Peserta)</span>
          </label>
        </div>

        <div style="margin-bottom:16px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">Catatan Klinis & Ringkasan Evidence-Based (HTML / Teks)</label>
          <textarea name="content_html" id="inputLessonContent" rows="5" placeholder="Tuliskan poin penting, protokol dosis, atau ringkasan materi unit ini..." style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;"></textarea>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:8px;">
          <button type="button" class="admin-btn admin-btn-secondary" onclick="closeLessonModal()">Batal</button>
          <button type="submit" class="admin-btn admin-btn-primary">Simpan Unit Materi</button>
        </div>
      </form>
    </div>
  </div>

  <script>
  function openAddModuleModal() {
    document.getElementById('moduleModalTitle').innerText = 'Tambah Modul Baru';
    document.getElementById('inputModuleId').value = '0';
    document.getElementById('inputModuleTitle').value = '';
    document.getElementById('moduleModal').style.display = 'flex';
  }
  function openEditModuleModal(id, title, order) {
    document.getElementById('moduleModalTitle').innerText = 'Edit Modul';
    document.getElementById('inputModuleId').value = id;
    document.getElementById('inputModuleTitle').value = title;
    document.getElementById('inputModuleOrder').value = order;
    document.getElementById('moduleModal').style.display = 'flex';
  }
  function closeModuleModal() {
    document.getElementById('moduleModal').style.display = 'none';
  }
  function openAddLessonModal(modId) {
    document.getElementById('lessonModalTitle').innerText = 'Tambah Unit Video Baru';
    document.getElementById('inputLessonId').value = '0';
    document.getElementById('inputLessonTitle').value = '';
    document.getElementById('inputLessonVideo').value = '';
    document.getElementById('inputLessonContent').value = '';
    document.getElementById('checkLessonPreview').checked = false;
    if (modId) document.getElementById('selectLessonModule').value = modId;
    document.getElementById('lessonModal').style.display = 'flex';
  }
  function openEditLessonModal(ls) {
    document.getElementById('lessonModalTitle').innerText = 'Edit Unit Video';
    document.getElementById('inputLessonId').value = ls.id;
    document.getElementById('inputLessonTitle').value = ls.title_id;
    document.getElementById('selectLessonModule').value = ls.module_id;
    document.getElementById('inputLessonVideo').value = ls.video_url || '';
    document.getElementById('inputLessonDuration').value = ls.duration_minutes || 15;
    document.getElementById('inputLessonOrder').value = ls.order_index || 1;
    document.getElementById('checkLessonPreview').checked = (parseInt(ls.is_preview) === 1);
    document.getElementById('inputLessonContent').value = ls.content_html || '';
    document.getElementById('lessonModal').style.display = 'flex';
  }
  function closeLessonModal() {
    document.getElementById('lessonModal').style.display = 'none';
  }
  </script>
<?php endif; ?>

<!-- =========================================================================
     3B. VIEW: HANDOUTS & CLINICAL PPK REPOSITORY BUILDER
     ========================================================================= -->
<?php if ($view === 'handouts' && $currentCourse): 
  $handouts = Course::getCourseHandouts($currentCourse['id']);
?>
  <div class="admin-card" style="padding:22px;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:18px; flex-wrap:wrap; gap:10px;">
      <div>
        <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
          <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Repositori Berkas Handout, Slide & Panduan Praktik Klinis (PPK)
        </h3>
        <p style="font-size:12.5px; color:#64748B; margin:0;">
          Kelola materi PDF, slide presentasi resmi, dan dokumen panduan rujukan yang dapat diunduh langsung oleh dokter peserta.
        </p>
      </div>

      <button type="button" class="admin-btn admin-btn-primary" onclick="openAddHandoutModal()" style="font-size:12px;">
        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Tambah Dokumen / Handout Baru
      </button>
    </div>

    <div class="table-responsive">
      <table class="admin-table" style="width:100%;">
        <thead>
          <tr>
            <th style="width:50px;">Format</th>
            <th>Judul Materi & Deskripsi</th>
            <th>Ukuran File</th>
            <th>Diunduh</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($handouts)): ?>
            <tr>
              <td colspan="5" style="text-align:center; padding:32px; color:#64748B;">
                Belum ada dokumen materi untuk kursus ini. Klik "Tambah Dokumen Baru".
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($handouts as $h): 
              $isPdf = (strtoupper($h['file_type']) === 'PDF');
            ?>
              <tr>
                <td>
                  <div style="width:36px; height:36px; border-radius:8px; background:<?= $isPdf ? '#FEE2E2; color:#DC2626;' : '#FEF3C7; color:#D97706;' ?> display:flex; align-items:center; justify-content:center; font-weight:800; font-size:11px;">
                    <?= e($h['file_type']) ?>
                  </div>
                </td>
                <td>
                  <strong style="color:#0B3A82; font-size:13px;"><?= e($h['title']) ?></strong>
                  <div style="font-size:12px; color:#64748B; margin-top:2px; line-height:1.4;"><?= e($h['description']) ?></div>
                </td>
                <td style="font-size:12px; font-weight:700; color:#334155;">
                  <?= e($h['file_size']) ?>
                </td>
                <td style="font-size:12px; color:#64748B;">
                  <i class="bi bi-download text-teal me-0.5"></i> <?= (int)$h['download_count'] ?>x
                </td>
                <td style="text-align:right;">
                  <div style="display:flex; justify-content:flex-end; gap:6px;">
                    <a href="<?= e($h['file_url']) ?>" target="_blank" class="admin-btn admin-btn-secondary" style="padding:4px 8px; font-size:11.5px;" title="Buka / Coba Unduh">
                      <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                    <button type="button" class="admin-btn admin-btn-secondary" style="padding:4px 8px; font-size:11.5px;" onclick='openEditHandoutModal(<?= json_encode($h) ?>)' title="Edit Dokumen">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Hapus berkas handout ini?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_handout">
                      <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
                      <input type="hidden" name="handout_id" value="<?= $h['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-danger" style="padding:4px 8px; font-size:11.5px;">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Add/Edit Handout -->
  <div id="handoutModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; overflow-y:auto; padding:20px;">
    <div style="background:#FFF; border-radius:12px; width:90%; max-width:620px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.2); margin:auto;">
      <h3 id="handoutModalTitle" style="font-size:16px; font-weight:800; color:#0B3A82; margin:0 0 16px 0;">Tambah Dokumen Handout Baru</h3>
      
      <form action="" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_handout">
        <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
        <input type="hidden" name="handout_id" id="inputHandoutId" value="0">

        <div style="margin-bottom:14px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Judul Dokumen / Panduan Praktik Klinis *</label>
          <input type="text" name="title" id="inputHandoutTitle" required placeholder="Contoh: Panduan Praktik Klinis (PPK) Tata Laksana Stroke Iskemik - PB IDI" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:12px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Format Berkas</label>
            <select name="file_type" id="selectHandoutType" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; box-sizing:border-box;">
              <option value="PDF">PDF (Dokumen / PPK)</option>
              <option value="PPTX">PPTX (Slide Presentasi)</option>
              <option value="DOCX">DOCX (Format Word)</option>
              <option value="ZIP">ZIP (Bundel Lengkap)</option>
            </select>
          </div>

          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Perkiraan Ukuran</label>
            <input type="text" name="file_size" id="inputHandoutSize" value="3.5 MB" placeholder="Contoh: 3.5 MB" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>

          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Urutan</label>
            <input type="number" name="order_index" id="inputHandoutOrder" min="1" value="1" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>
        </div>

        <div style="margin-bottom:14px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">URL Unduhan / File Link (Cloud Storage / PDF URL) *</label>
          <input type="text" name="file_url" id="inputHandoutUrl" required placeholder="https://..." style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom:16px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Keterangan Singkat & Rujukan</label>
          <textarea name="description" id="inputHandoutDesc" rows="2" placeholder="Ringkasan isi dokumen, pedoman dosis, atau konsensus organisasi..." style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;"></textarea>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:8px;">
          <button type="button" class="admin-btn admin-btn-secondary" onclick="closeHandoutModal()">Batal</button>
          <button type="submit" class="admin-btn admin-btn-primary">Simpan Dokumen</button>
        </div>
      </form>
    </div>
  </div>

  <script>
  function openAddHandoutModal() {
    document.getElementById('handoutModalTitle').innerText = 'Tambah Dokumen Handout Baru';
    document.getElementById('inputHandoutId').value = '0';
    document.getElementById('inputHandoutTitle').value = '';
    document.getElementById('inputHandoutUrl').value = '';
    document.getElementById('inputHandoutDesc').value = '';
    document.getElementById('handoutModal').style.display = 'flex';
  }
  function openEditHandoutModal(h) {
    document.getElementById('handoutModalTitle').innerText = 'Edit Dokumen Handout';
    document.getElementById('inputHandoutId').value = h.id;
    document.getElementById('inputHandoutTitle').value = h.title;
    document.getElementById('selectHandoutType').value = h.file_type || 'PDF';
    document.getElementById('inputHandoutSize').value = h.file_size || '2.0 MB';
    document.getElementById('inputHandoutOrder').value = h.order_index || 1;
    document.getElementById('inputHandoutUrl').value = h.file_url;
    document.getElementById('inputHandoutDesc').value = h.description || '';
    document.getElementById('handoutModal').style.display = 'flex';
  }
  function closeHandoutModal() {
    document.getElementById('handoutModal').style.display = 'none';
  }
  </script>
<?php endif; ?>

<!-- =========================================================================
     4. VIEW: TIMED POST-TEST & QUIZ BUILDER
     ========================================================================= -->
<?php if ($view === 'quiz' && $currentCourse): 
  $quiz = Course::getCourseQuiz($currentCourse['id']);
  $questions = $quiz['questions'] ?? [];
  $attempts = Course::getAdminQuizAttempts($currentCourse['id']);
?>
  <div style="display:grid; grid-template-columns: 1fr 2fr; gap:20px; align-items:flex-start;">
    
    <!-- Left Column: Quiz Settings Form -->
    <div class="admin-card" style="padding:22px;">
      <h3 style="font-size:15px; font-weight:800; color:#0B3A82; margin:0 0 14px 0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-gear-fill text-warning"></i> Pengaturan Post-Test SKP
      </h3>

      <form action="" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_quiz">
        <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">

        <div style="margin-bottom:12px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Judul Evaluasi (ID) *</label>
          <input type="text" name="title_id" required value="<?= e($quiz['title_id'] ?? 'Post-Test Evaluasi SKP') ?>" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; box-sizing:border-box;">
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:12px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Passing Grade (%)</label>
            <input type="number" name="passing_score_pct" min="50" max="100" value="<?= (int)($quiz['passing_score_pct'] ?? 80) ?>" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Waktu (Menit)</label>
            <input type="number" name="duration_minutes" min="1" max="120" value="<?= (int)($quiz['duration_minutes'] ?? 15) ?>" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; box-sizing:border-box;">
          </div>
        </div>

        <div style="margin-bottom:16px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Petunjuk Ujian & Aturan Kelulusan</label>
          <textarea name="instructions_id" rows="4" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;"><?= e($quiz['instructions_id'] ?? "Ujian evaluasi SKP IDI terdiri dari soal pilihan ganda. Batas kelulusan adalah 80%. Pembahasan medis berdasar bukti akan terbuka setelah ujian diselesaikan.") ?></textarea>
        </div>

        <button type="submit" class="admin-btn admin-btn-primary" style="width:100%; justify-content:center;">
          <i class="bi bi-save me-1"></i> Simpan Pengaturan
        </button>
      </form>

      <!-- Quiz Attempts Quick Audit -->
      <div style="margin-top:24px; border-top:1px solid #E2E8F0; padding-top:16px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
          <h4 style="font-size:13px; font-weight:800; color:#0B3A82; margin:0;">
            Audit Hasil Ujian (<?= count($attempts) ?> Peserta)
          </h4>
          <a href="<?= BASE_URL ?>admin/courses?export=p2kb_csv&id=<?= $currentCourse['id'] ?>" class="badge bg-success text-white text-decoration-none" style="font-size:10px;">
            <i class="bi bi-download"></i> CSV
          </a>
        </div>
        <div style="max-height:220px; overflow-y:auto; font-size:12px;">
          <?php if (empty($attempts)): ?>
            <div style="color:#94A3B8; font-style:italic;">Belum ada peserta yang mengambil ujian.</div>
          <?php else: ?>
            <?php foreach ($attempts as $att): ?>
              <div style="display:flex; justify-content:space-between; align-items:center; padding:6px 0; border-bottom:1px solid #F1F5F9;">
                <div>
                  <strong><?= e($att['user_name']) ?></strong>
                  <div style="color:#64748B; font-size:10.5px;"><?= date('d M Y, H:i', strtotime($att['attempted_at'])) ?></div>
                </div>
                <div>
                  <span class="badge" style="background:<?= ((int)$att['is_passed'] === 1) ? '#DCFCE7; color:#15803D;' : '#FEE2E2; color:#B91C1C;' ?> font-weight:700;">
                    <?= $att['score_pct'] ?>% (<?= ((int)$att['is_passed'] === 1) ? 'LULUS' : 'REMEDIAL' ?>)
                  </span>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

    </div>

    <!-- Right Column: Question Bank & Builder -->
    <div>
      <div class="admin-card" style="padding:22px; margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:12px; margin-bottom:16px;">
          <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
            <i class="bi bi-patch-question-fill text-teal me-1"></i> Bank Soal Post-Test & Pembahasan Medis
          </h3>
          <button type="button" class="admin-btn admin-btn-primary" onclick="openAddQuestionModal(<?= (int)($quiz['id'] ?? 1) ?>)" style="font-size:12px;">
            <i class="bi bi-plus-lg"></i> Tambah Soal Baru
          </button>
        </div>

        <?php if (empty($questions)): ?>
          <div style="text-align:center; padding:32px; color:#64748B;">
            Belum ada soal untuk kuis ini. Silakan klik "Tambah Soal Baru".
          </div>
        <?php else: ?>
          <div style="display:flex; flex-direction:column; gap:16px;">
            <?php foreach ($questions as $qIdx => $q): 
              $opts = $q['options'] ?? [];
            ?>
              <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:16px;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:10px;">
                  <div style="display:flex; align-items:flex-start; gap:8px;">
                    <span class="badge" style="background:#0B132B; color:#FFF; font-size:11px; margin-top:2px;">
                      #<?= $qIdx + 1 ?>
                    </span>
                    <strong style="font-size:13.5px; color:#1E293B; line-height:1.4;">
                      <?= nl2br(e($q['question_text'])) ?>
                    </strong>
                  </div>
                  <div style="display:flex; gap:4px; flex-shrink:0;">
                    <button type="button" class="admin-btn admin-btn-secondary" style="padding:3px 8px; font-size:11px;" onclick='openEditQuestionModal(<?= json_encode($q) ?>, <?= (int)($quiz['id'] ?? 1) ?>)'>
                      <i class="bi bi-pencil"></i>
                    </button>
                    <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Hapus soal ini?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_question">
                      <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
                      <input type="hidden" name="question_id" value="<?= $q['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-danger" style="padding:3px 8px; font-size:11px;">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </div>

                <!-- Options Preview -->
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; margin-bottom:12px; font-size:12.5px;">
                  <?php foreach ($opts as $op): 
                    $isCor = ((int)$op['is_correct'] === 1);
                  ?>
                    <div style="padding:6px 10px; border-radius:6px; background:<?= $isCor ? '#DCFCE7; border:1px solid #86EFAC; color:#15803D; font-weight:700;' : '#FFFFFF; border:1px solid #E2E8F0; color:#334155;' ?>">
                      <strong><?= $op['option_key'] ?>.</strong> <?= e($op['option_text']) ?>
                      <?php if ($isCor): ?>
                        <i class="bi bi-check-circle-fill ms-1"></i> (Kunci)
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>

                <!-- Evidence-Based Rationale Preview -->
                <div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:6px; padding:10px 12px; font-size:12px; color:#1E40AF;">
                  <strong><i class="bi bi-journal-medical me-1"></i> Pembahasan Klinis:</strong>
                  <div style="margin-top:2px; line-height:1.4;"><?= nl2br(e($q['explanation_rationale'])) ?></div>
                  <?php if (!empty($q['reference_journal'])): ?>
                    <div style="font-size:11px; color:#6B7280; margin-top:4px; font-style:italic;">
                      Rujukan: <?= e($q['reference_journal']) ?>
                    </div>
                  <?php endif; ?>
                </div>

              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Modal Question Form (Create / Edit) -->
  <div id="questionModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; overflow-y:auto; padding:20px;">
    <div style="background:#FFF; border-radius:12px; width:90%; max-width:720px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.2); margin:auto;">
      <h3 id="questionModalTitle" style="font-size:16px; font-weight:800; color:#0B3A82; margin:0 0 16px 0;">Tambah Soal Evaluasi SKP</h3>
      
      <form action="" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_question">
        <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
        <input type="hidden" name="quiz_id" id="inputQuestionQuizId" value="<?= (int)($quiz['id'] ?? 1) ?>">
        <input type="hidden" name="question_id" id="inputQuestionId" value="0">

        <div style="margin-bottom:14px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Teks Pertanyaan Kasus Klinis *</label>
          <textarea name="question_text" id="inputQuestionText" rows="3" required placeholder="Contoh: Pasien pria 64 tahun datang dengan hemiparesis dekstra onset 2.5 jam... Pemeriksaan penunjang pilihan pertama adalah?" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; box-sizing:border-box;"></textarea>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Pilihan A *</label>
            <input type="text" name="option_a" id="inputOptA" required placeholder="Pilihan jawaban A" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Pilihan B *</label>
            <input type="text" name="option_b" id="inputOptB" required placeholder="Pilihan jawaban B" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Pilihan C *</label>
            <input type="text" name="option_c" id="inputOptC" required placeholder="Pilihan jawaban C" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Pilihan D *</label>
            <input type="text" name="option_d" id="inputOptD" required placeholder="Pilihan jawaban D" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#15803D; margin-bottom:4px;">Kunci Jawaban Benar *</label>
            <select name="correct_option" id="selectCorrectOption" required style="width:100%; padding:8px 12px; border:1px solid #86EFAC; background:#F0FDF4; border-radius:6px; font-size:13px; font-weight:700; color:#15803D; box-sizing:border-box;">
              <option value="A">Pilihan A</option>
              <option value="B">Pilihan B</option>
              <option value="C">Pilihan C</option>
              <option value="D">Pilihan D</option>
            </select>
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">Jurnal / Rujukan Ilmiah (Opsional)</label>
            <input type="text" name="reference_journal" id="inputRefJournal" placeholder="Contoh: AHA/ASA Guidelines Stroke 2024" style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;">
          </div>
        </div>

        <div style="margin-bottom:16px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:4px;">
            Pembahasan Medis Berbasis Bukti (Evidence-Based Rationale) *
          </label>
          <textarea name="explanation_rationale" id="inputRationale" rows="3" required placeholder="Jelaskan alasan ilmiah mengapa jawaban tersebut benar dan rujukan klinisnya..." style="width:100%; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; box-sizing:border-box;"></textarea>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:8px;">
          <button type="button" class="admin-btn admin-btn-secondary" onclick="closeQuestionModal()">Batal</button>
          <button type="submit" class="admin-btn admin-btn-primary">Simpan Soal</button>
        </div>
      </form>
    </div>
  </div>

  <script>
  function openAddQuestionModal(quizId) {
    document.getElementById('questionModalTitle').innerText = 'Tambah Soal Evaluasi SKP';
    document.getElementById('inputQuestionId').value = '0';
    document.getElementById('inputQuestionQuizId').value = quizId;
    document.getElementById('inputQuestionText').value = '';
    document.getElementById('inputOptA').value = '';
    document.getElementById('inputOptB').value = '';
    document.getElementById('inputOptC').value = '';
    document.getElementById('inputOptD').value = '';
    document.getElementById('selectCorrectOption').value = 'A';
    document.getElementById('inputRefJournal').value = '';
    document.getElementById('inputRationale').value = '';
    document.getElementById('questionModal').style.display = 'flex';
  }
  function openEditQuestionModal(q, quizId) {
    document.getElementById('questionModalTitle').innerText = 'Edit Soal Evaluasi SKP';
    document.getElementById('inputQuestionId').value = q.id;
    document.getElementById('inputQuestionQuizId').value = quizId;
    document.getElementById('inputQuestionText').value = q.question_text;
    document.getElementById('inputRefJournal').value = q.reference_journal || '';
    document.getElementById('inputRationale').value = q.explanation_rationale || '';
    
    // Set options
    if (q.options && q.options.length) {
      q.options.forEach(function(op) {
        if (op.option_key === 'A') document.getElementById('inputOptA').value = op.option_text;
        if (op.option_key === 'B') document.getElementById('inputOptB').value = op.option_text;
        if (op.option_key === 'C') document.getElementById('inputOptC').value = op.option_text;
        if (op.option_key === 'D') document.getElementById('inputOptD').value = op.option_text;
        if (parseInt(op.is_correct) === 1) document.getElementById('selectCorrectOption').value = op.option_key;
      });
    }
    document.getElementById('questionModal').style.display = 'flex';
  }
  function closeQuestionModal() {
    document.getElementById('questionModal').style.display = 'none';
  }
  </script>
<?php endif; ?>

<!-- =========================================================================
     5. VIEW: ENROLLMENT & STUDENT PROGRESS MANAGEMENT
     ========================================================================= -->
<?php if ($view === 'enrollments'): 
  $enrollments = Course::getAdminEnrollments($currentCourse ? $currentCourse['id'] : null);
?>
  <div class="admin-card">
    <div style="padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h2 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
          Daftar Anggota Terdaftar & Progres Belajar
        </h2>
        <span style="font-size:12px; color:#64748B;">Total <?= count($enrollments) ?> anggota terdaftar</span>
      </div>

      <!-- Actions: Export CSV + Manual Enroll -->
      <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <a href="<?= BASE_URL ?>admin/courses?export=p2kb_csv<?= $currentCourse ? '&id=' . $currentCourse['id'] : '' ?>" class="admin-btn admin-btn-success" style="background:#15803D; color:#FFF; font-size:12px;">
          <i class="bi bi-file-earmark-excel-fill"></i> Export CSV Pelaporan IDI
        </a>

        <!-- Quick Manual Enrollment Form -->
        <form action="" method="POST" style="display:flex; align-items:center; gap:6px;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="manual_enroll">
          <?php if ($currentCourse): ?>
            <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?>">
          <?php else: ?>
            <select name="course_id" required style="padding:6px 10px; border:1px solid #CBD5E1; border-radius:6px; font-size:12px;">
              <option value="">-- Pilih Kursus --</option>
              <?php foreach ($allCourses as $ac): ?>
                <option value="<?= $ac['id'] ?>"><?= e($ac['title_id']) ?></option>
              <?php endforeach; ?>
            </select>
          <?php endif; ?>

          <select name="user_id" required style="padding:6px 10px; border:1px solid #CBD5E1; border-radius:6px; font-size:12px; max-width:200px;">
            <option value="">-- Daftarkan Anggota --</option>
            <?php foreach ($users as $u): ?>
              <option value="<?= $u['id'] ?>"><?= e($u['name']) ?> (<?= e($u['email']) ?>)</option>
            <?php endforeach; ?>
          </select>

          <button type="submit" class="admin-btn admin-btn-primary" style="padding:6px 12px; font-size:12px;">
            <i class="bi bi-person-plus-fill me-1"></i> Daftarkan
          </button>
        </form>
      </div>
    </div>

    <div class="table-responsive">
      <table class="admin-table" style="width:100%;">
        <thead>
          <tr>
            <th>Peserta</th>
            <th>Kursus Terdaftar</th>
            <th>Tanggal Daftar</th>
            <th>Progres Belajar</th>
            <th>Sertifikat</th>
            <th>Status</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($enrollments)): ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:32px; color:#64748B;">
                Belum ada data pendaftaran anggota untuk kursus ini.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($enrollments as $en): ?>
              <tr>
                <td>
                  <strong style="color:#0B3A82; font-size:13px;"><?= e($en['user_name']) ?></strong>
                  <div style="font-size:11px; color:#64748B;"><?= e($en['user_email']) ?></div>
                </td>
                <td>
                  <div style="font-size:12.5px; font-weight:700; color:#1E293B;"><?= e($en['course_title']) ?></div>
                  <span class="badge" style="background:#E2E8F0; color:#334155; font-size:10px;"><?= $en['skp_idi'] ?> SKP IDI</span>
                </td>
                <td style="font-size:12px; color:#64748B;">
                  <?= date('d M Y, H:i', strtotime($en['enrolled_at'])) ?>
                </td>
                <td>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <div style="flex-grow:1; height:8px; background:#E2E8F0; border-radius:6px; overflow:hidden; min-width:80px;">
                      <div style="height:100%; background:<?= ((int)$en['progress_percent'] >= 100) ? '#16A34A' : '#008272' ?>; width:<?= (int)$en['progress_percent'] ?>%;"></div>
                    </div>
                    <span style="font-size:11.5px; font-weight:700; color:#1E293B;"><?= (int)$en['progress_percent'] ?>%</span>
                  </div>
                </td>
                <td>
                  <?php if (!empty($en['certificate_code'])): ?>
                    <a href="<?= BASE_URL ?>verify?cert=<?= urlencode($en['certificate_code']) ?>" target="_blank" class="badge" style="background:#DCFCE7; color:#15803D; text-decoration:none; font-size:10.5px;">
                      <i class="bi bi-award-fill"></i> <?= e($en['certificate_code']) ?>
                    </a>
                  <?php else: ?>
                    <span style="font-size:11.5px; color:#94A3B8;">Belum Terbit</span>
                  <?php endif; ?>
                </td>
                <td>
                  <form action="" method="POST" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_enrollment">
                    <input type="hidden" name="enrollment_id" value="<?= $en['id'] ?>">
                    <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?? 0 ?>">
                    <select name="status" onchange="this.form.submit()" style="padding:3px 6px; border:1px solid #CBD5E1; border-radius:4px; font-size:11px;">
                      <option value="Active" <?= ($en['status'] === 'Active') ? 'selected' : '' ?>>Active</option>
                      <option value="Completed" <?= ($en['status'] === 'Completed') ? 'selected' : '' ?>>Completed</option>
                      <option value="Cancelled" <?= ($en['status'] === 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                  </form>
                </td>
                <td style="text-align:right;">
                  <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Hapus akses pendaftaran anggota ini?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_enrollment">
                    <input type="hidden" name="enrollment_id" value="<?= $en['id'] ?>">
                    <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?? 0 ?>">
                    <button type="submit" class="admin-btn admin-btn-danger" style="padding:4px 8px; font-size:11px;">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<!-- =========================================================================
     5B. VIEW: ACCME / IDI QUALITY EVALUATION SURVEYS AUDIT
     ========================================================================= -->
<?php if ($view === 'evaluations' && $currentCourse): 
  $evalStats = Course::getCourseEvaluationStats($currentCourse['id']);
  $evalsDb = static::db();
  $evalList = $evalsDb ? $evalsDb->prepare("
      SELECT ce.*, u.name as doctor_name, u.email as doctor_email, u.membership_type
      FROM course_evaluations ce
      JOIN users u ON ce.user_id = u.id
      WHERE ce.course_id = ?
      ORDER BY ce.created_at DESC
  ") : null;
  if ($evalList) {
    $evalList->execute([$currentCourse['id']]);
    $evals = $evalList->fetchAll(\PDO::FETCH_ASSOC) ?: [];
  } else {
    $evals = [];
  }
?>
  <div style="margin-bottom:20px;">
    <!-- Evaluation Stats Grid -->
    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:14px; margin-bottom:20px;">
      <div class="admin-card" style="padding:16px; text-align:center;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Total Survey Terkumpul</div>
        <div style="font-size:24px; font-weight:800; color:#0B3A82; margin-top:2px;"><?= $evalStats['total'] ?></div>
        <span style="font-size:10.5px; color:#16A34A;"><i class="bi bi-patch-check-fill"></i> Standar ACCME / IDI</span>
      </div>

      <div class="admin-card" style="padding:16px; text-align:center;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Mutu Konten Ilmiah</div>
        <div style="font-size:24px; font-weight:800; color:#D97706; margin-top:2px;"><?= $evalStats['avg_quality'] ?> <span style="font-size:14px; color:#64748B;">/ 5.0</span></div>
        <span style="font-size:10.5px; color:#64748B;">Evidence-Based Quality</span>
      </div>

      <div class="admin-card" style="padding:16px; text-align:center;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Kejelasan Instruktur</div>
        <div style="font-size:24px; font-weight:800; color:#0B57D0; margin-top:2px;"><?= $evalStats['avg_instructor'] ?> <span style="font-size:14px; color:#64748B;">/ 5.0</span></div>
        <span style="font-size:10.5px; color:#64748B;">Faculty Delivery Rating</span>
      </div>

      <div class="admin-card" style="padding:16px; text-align:center;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase;">Relevansi Praktik Klinis</div>
        <div style="font-size:24px; font-weight:800; color:#15803D; margin-top:2px;"><?= $evalStats['avg_relevance'] ?> <span style="font-size:14px; color:#64748B;">/ 5.0</span></div>
        <span style="font-size:10.5px; color:#64748B;">Clinical Practice Impact</span>
      </div>
    </div>

    <!-- Evaluation Submissions Table -->
    <div class="admin-card">
      <div style="padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
        <h2 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
          Umpan Balik Mutu Pembelajaran Dokter (ACCME Activity Evaluation)
        </h2>
        <span style="font-size:12px; color:#64748B;"><?= count($evals) ?> Responden</span>
      </div>

      <div class="table-responsive">
        <table class="admin-table" style="width:100%;">
          <thead>
            <tr>
              <th>Dokter / Responden</th>
              <th>Skor Mutu</th>
              <th>Dampak terhadap Praktik Klinis Pasien</th>
              <th>Saran & Masukan</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($evals)): ?>
              <tr>
                <td colspan="5" style="text-align:center; padding:32px; color:#64748B;">
                  Belum ada survey evaluasi yang masuk dari peserta kursus ini.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($evals as $ev): ?>
                <tr>
                  <td>
                    <strong style="color:#0B3A82; font-size:13px;"><?= e($ev['doctor_name']) ?></strong>
                    <div style="font-size:11px; color:#64748B;"><?= e($ev['doctor_email']) ?></div>
                  </td>
                  <td>
                    <div style="font-size:11.5px; line-height:1.4;">
                      <div>Konten: <strong><?= $ev['content_quality_score'] ?>/5</strong></div>
                      <div>Instruktur: <strong><?= $ev['instructor_clarity_score'] ?>/5</strong></div>
                      <div>Relevansi: <strong><?= $ev['clinical_relevance_score'] ?>/5</strong></div>
                    </div>
                  </td>
                  <td style="font-size:12.5px; color:#1E293B; max-width:320px;">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill mb-1" style="font-size:10px;">
                      Impact: <?= e($ev['practice_impact']) ?>
                    </span>
                  </td>
                  <td style="font-size:12px; color:#64748B; max-width:300px; line-height:1.4;">
                    <?= !empty($ev['feedback_text']) ? nl2br(e($ev['feedback_text'])) : '<span class="text-muted italic">Tidak ada catatan tambahan</span>' ?>
                  </td>
                  <td style="font-size:11.5px; color:#64748B;">
                    <?= date('d M Y', strtotime($ev['created_at'])) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif; ?>

<!-- =========================================================================
     6. VIEW: CLINICAL CASE Q&A FORUM MODERATION
     ========================================================================= -->
<?php if ($view === 'discussions'): 
  $discussions = Course::getAdminDiscussions($currentCourse ? $currentCourse['id'] : null);
?>
  <div class="admin-card">
    <div style="padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
      <h2 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
        Moderasi Forum Tanya Jawab Kasus Klinis & Q&A
      </h2>
      <span style="font-size:12px; color:#64748B;"><?= count($discussions) ?> Diskusi Aktif</span>
    </div>

    <div style="padding:20px;">
      <?php if (empty($discussions)): ?>
        <div style="text-align:center; padding:32px; color:#64748B;">
          Belum ada diskusi kasus klinis yang diunggah oleh anggota.
        </div>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:16px;">
          <?php foreach ($discussions as $disc): ?>
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:16px;">
              <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">
                <div>
                  <span class="badge" style="background:#0B132B; color:#FFF; font-size:10.5px;"><?= e($disc['course_title']) ?></span>
                  <span class="badge" style="background:#E2E8F0; color:#334155; font-size:10.5px; margin-left:4px;"><?= e($disc['tags']) ?></span>
                  <h4 style="font-size:14.5px; font-weight:800; color:#0B3A82; margin:6px 0 2px 0;"><?= e($disc['title']) ?></h4>
                  <div style="font-size:11.5px; color:#64748B;">
                    Oleh <strong><?= e($disc['author_name']) ?></strong> (<?= e($disc['author_email']) ?>) • <?= date('d M Y, H:i', strtotime($disc['created_at'])) ?>
                  </div>
                </div>

                <form action="" method="POST" onsubmit="return confirm('Hapus utas diskusi ini beserta seluruh balasannya?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete_discussion">
                  <input type="hidden" name="discussion_id" value="<?= $disc['id'] ?>">
                  <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?? 0 ?>">
                  <button type="submit" class="admin-btn admin-btn-danger" style="padding:4px 8px; font-size:11.5px;">
                    <i class="bi bi-trash"></i> Hapus Utas
                  </button>
                </form>
              </div>

              <div style="font-size:13px; color:#334155; line-height:1.5; margin-bottom:14px; background:#FFF; padding:12px; border-radius:6px; border:1px solid #E2E8F0;">
                <?= nl2br(e($disc['content'])) ?>
              </div>

              <!-- Quick Faculty Reply Form -->
              <form action="" method="POST" style="display:flex; gap:8px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="post_instructor_reply">
                <input type="hidden" name="discussion_id" value="<?= $disc['id'] ?>">
                <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?? 0 ?>">
                <input type="text" name="reply_text" required placeholder="Tulis jawaban resmi Fakultas / Instruktur INI..." style="flex-grow:1; padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px;">
                <button type="submit" class="admin-btn admin-btn-primary" style="padding:8px 16px; font-size:12px; flex-shrink:0;">
                  <i class="bi bi-send-fill me-1"></i> Balas sbg Fakultas
                </button>
              </form>

            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<!-- =========================================================================
     7. VIEW: REVIEWS & TESTIMONIALS MODERATION
     ========================================================================= -->
<?php if ($view === 'reviews'): 
  $reviews = Course::getAdminReviews($currentCourse ? $currentCourse['id'] : null);
?>
  <div class="admin-card">
    <div style="padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
      <h2 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
        Moderasi Rating, Ulasan & Testimoni Dokter
      </h2>
      <span style="font-size:12px; color:#64748B;"><?= count($reviews) ?> Ulasan Terkumpul</span>
    </div>

    <div class="table-responsive">
      <table class="admin-table" style="width:100%;">
        <thead>
          <tr>
            <th>Dokter / Anggota</th>
            <th>Kursus</th>
            <th>Rating</th>
            <th>Isi Ulasan & Testimoni</th>
            <th>Tanggal</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($reviews)): ?>
            <tr>
              <td colspan="6" style="text-align:center; padding:32px; color:#64748B;">
                Belum ada ulasan yang masuk.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($reviews as $rev): ?>
              <tr>
                <td>
                  <strong style="color:#0B3A82; font-size:13px;"><?= e($rev['user_name']) ?></strong>
                  <div style="font-size:11px; color:#64748B;"><?= e($rev['clinical_role']) ?></div>
                </td>
                <td style="font-size:12px; font-weight:700; color:#1E293B;">
                  <?= e($rev['course_title']) ?>
                </td>
                <td>
                  <div style="color:#F59E0B; font-size:12px;">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                      <i class="bi <?= ($s <= (int)$rev['rating']) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                    <?php endfor; ?>
                    <span style="font-weight:800; color:#1E293B; margin-left:4px;"><?= $rev['rating'] ?>.0</span>
                  </div>
                </td>
                <td style="font-size:12.5px; color:#334155; line-height:1.4; max-width:380px;">
                  <?= nl2br(e($rev['review_text'])) ?>
                </td>
                <td style="font-size:11.5px; color:#64748B;">
                  <?= date('d M Y', strtotime($rev['created_at'])) ?>
                </td>
                <td style="text-align:right;">
                  <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Hapus ulasan ini?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_review">
                    <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                    <input type="hidden" name="course_id" value="<?= $currentCourse['id'] ?? 0 ?>">
                    <button type="submit" class="admin-btn admin-btn-danger" style="padding:4px 8px; font-size:11px;">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
