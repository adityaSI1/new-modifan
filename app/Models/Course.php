<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Database;
use PDO;

class Course extends Model {
    protected static string $table = 'courses';

    /**
     * Ensure course tables and rich initial course data exist
     */
    public static function ensureTables(): void {
        $db = static::db();
        if (!$db) return;

        try {
            // 1. Courses Table
            $db->exec("CREATE TABLE IF NOT EXISTS `courses` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `slug` VARCHAR(150) NOT NULL UNIQUE,
                `title_id` VARCHAR(255) NOT NULL,
                `title_en` VARCHAR(255) NOT NULL,
                `category` VARCHAR(100) NOT NULL DEFAULT 'Neurovascular',
                `level` ENUM('Beginner', 'Intermediate', 'Advanced', 'Specialist') DEFAULT 'Intermediate',
                `instructor_name` VARCHAR(150) NOT NULL,
                `instructor_title` VARCHAR(255) NOT NULL,
                `instructor_avatar` VARCHAR(255) NULL,
                `instructor_institution` VARCHAR(255) NULL,
                `description_id` TEXT NOT NULL,
                `description_en` TEXT NOT NULL,
                `learning_objectives` TEXT NULL,
                `skp_idi` INT DEFAULT 4,
                `duration_hours` DECIMAL(4,1) DEFAULT 4.0,
                `price_idr` DECIMAL(12,2) DEFAULT 0.00,
                `is_free_for_members` TINYINT(1) DEFAULT 1,
                `is_featured` TINYINT(1) DEFAULT 0,
                `badge_tag` VARCHAR(50) NULL DEFAULT 'CME SKP',
                `thumbnail_url` VARCHAR(255) NULL,
                `video_preview_url` VARCHAR(255) NULL,
                `status` ENUM('Published', 'Draft', 'Archived') DEFAULT 'Published',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX `idx_course_cat` (`category`),
                INDEX `idx_course_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 2. Course Modules Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_modules` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `course_id` INT NOT NULL,
                `title_id` VARCHAR(255) NOT NULL,
                `title_en` VARCHAR(255) NOT NULL,
                `order_index` INT DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_module_course` (`course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 3. Course Lessons Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_lessons` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `module_id` INT NOT NULL,
                `course_id` INT NOT NULL,
                `title_id` VARCHAR(255) NOT NULL,
                `title_en` VARCHAR(255) NOT NULL,
                `duration_minutes` INT DEFAULT 15,
                `video_url` VARCHAR(255) NULL,
                `content_html` LONGTEXT NULL,
                `resources_json` TEXT NULL,
                `is_preview` TINYINT(1) DEFAULT 0,
                `order_index` INT DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_lesson_module` (`module_id`),
                INDEX `idx_lesson_course` (`course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 4. Course Enrollments Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_enrollments` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `course_id` INT NOT NULL,
                `payment_id` INT NULL,
                `enrolled_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `status` ENUM('Active', 'Completed', 'Cancelled') DEFAULT 'Active',
                `progress_percent` INT DEFAULT 0,
                `completed_at` DATETIME NULL,
                `certificate_id` INT NULL,
                `certificate_code` VARCHAR(100) NULL,
                INDEX `idx_enrollment_user` (`user_id`),
                INDEX `idx_enrollment_course` (`course_id`),
                UNIQUE KEY `uk_user_course` (`user_id`, `course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 5. Course Lesson Progress Table (With Watch-Time & Anti-Skip Tracking)
            $db->exec("CREATE TABLE IF NOT EXISTS `course_lesson_progress` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `course_id` INT NOT NULL,
                `lesson_id` INT NOT NULL,
                `watched_seconds` INT DEFAULT 0,
                `last_position_seconds` INT DEFAULT 0,
                `watch_percent` INT DEFAULT 0,
                `is_completed` TINYINT(1) DEFAULT 0,
                `completed_at` DATETIME NULL,
                UNIQUE KEY `uk_user_lesson` (`user_id`, `lesson_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // Migration safeguards
            try {
                $db->exec("ALTER TABLE `course_lesson_progress` ADD COLUMN `watched_seconds` INT DEFAULT 0");
            } catch (\Exception $e) {}
            try {
                $db->exec("ALTER TABLE `course_lesson_progress` ADD COLUMN `last_position_seconds` INT DEFAULT 0");
            } catch (\Exception $e) {}
            try {
                $db->exec("ALTER TABLE `course_lesson_progress` ADD COLUMN `watch_percent` INT DEFAULT 0");
            } catch (\Exception $e) {}

            // 6. Course Quizzes Table (Post-Test CME SKP)
            $db->exec("CREATE TABLE IF NOT EXISTS `course_quizzes` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `course_id` INT NOT NULL,
                `title_id` VARCHAR(255) NOT NULL,
                `title_en` VARCHAR(255) NOT NULL,
                `duration_minutes` INT DEFAULT 15,
                `passing_score_pct` INT DEFAULT 80,
                `instructions_id` TEXT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_quiz_course` (`course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 7. Course Quiz Questions Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_quiz_questions` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `quiz_id` INT NOT NULL,
                `course_id` INT NOT NULL,
                `question_text` TEXT NOT NULL,
                `explanation_rationale` TEXT NOT NULL,
                `reference_journal` VARCHAR(255) NULL,
                `order_index` INT DEFAULT 1,
                INDEX `idx_q_quiz` (`quiz_id`),
                INDEX `idx_q_course` (`course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 8. Course Quiz Options Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_quiz_options` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `question_id` INT NOT NULL,
                `option_key` VARCHAR(10) NOT NULL,
                `option_text` TEXT NOT NULL,
                `is_correct` TINYINT(1) DEFAULT 0,
                INDEX `idx_opt_question` (`question_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 9. Course Quiz Attempts Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_quiz_attempts` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `course_id` INT NOT NULL,
                `quiz_id` INT NOT NULL,
                `score_pct` INT NOT NULL,
                `total_questions` INT NOT NULL,
                `correct_answers` INT NOT NULL,
                `is_passed` TINYINT(1) DEFAULT 0,
                `answers_json` LONGTEXT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_attempt_user` (`user_id`),
                INDEX `idx_attempt_course` (`course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 10. Course Discussions Table (Q&A Forum & Clinical Case Consultations)
            $db->exec("CREATE TABLE IF NOT EXISTS `course_discussions` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `course_id` INT NOT NULL,
                `lesson_id` INT NULL,
                `user_id` INT NOT NULL,
                `title` VARCHAR(255) NOT NULL,
                `content` TEXT NOT NULL,
                `tags` VARCHAR(255) DEFAULT 'Kasus Klinis',
                `is_instructor_answered` TINYINT(1) DEFAULT 0,
                `upvotes` INT DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_disc_course` (`course_id`),
                INDEX `idx_disc_lesson` (`lesson_id`),
                INDEX `idx_disc_user` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 11. Course Discussion Replies Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_discussion_replies` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `discussion_id` INT NOT NULL,
                `user_id` INT NOT NULL,
                `reply_text` TEXT NOT NULL,
                `is_instructor` TINYINT(1) DEFAULT 0,
                `upvotes` INT DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_reply_disc` (`discussion_id`),
                INDEX `idx_reply_user` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 12. Course Reviews & Testimonials Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_reviews` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `course_id` INT NOT NULL,
                `user_id` INT NOT NULL,
                `rating` INT DEFAULT 5,
                `review_text` TEXT NOT NULL,
                `clinical_role` VARCHAR(100) DEFAULT 'Spesialis Saraf (Sp.N)',
                `upvotes` INT DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_rev_course` (`course_id`),
                INDEX `idx_rev_user` (`user_id`),
                UNIQUE KEY `uk_user_course_rev` (`user_id`, `course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 13. Course Personal Notes & Timestamp Bookmarks Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_user_notes` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `course_id` INT NOT NULL,
                `lesson_id` INT NOT NULL,
                `timestamp_seconds` INT DEFAULT 0,
                `timestamp_formatted` VARCHAR(20) DEFAULT '00:00',
                `note_title` VARCHAR(255) DEFAULT 'Catatan Klinis',
                `note_text` TEXT NOT NULL,
                `is_bookmarked` TINYINT(1) DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX `idx_note_user` (`user_id`),
                INDEX `idx_note_course` (`course_id`),
                INDEX `idx_note_lesson` (`lesson_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 14. Course Handouts, Clinical PPK & Slides Table
            $db->exec("CREATE TABLE IF NOT EXISTS `course_handouts` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `course_id` INT NOT NULL,
                `lesson_id` INT NULL,
                `title` VARCHAR(255) NOT NULL,
                `file_type` VARCHAR(20) DEFAULT 'PDF',
                `file_url` VARCHAR(500) NOT NULL,
                `file_size` VARCHAR(50) DEFAULT '2.4 MB',
                `description` TEXT NULL,
                `download_count` INT DEFAULT 0,
                `order_index` INT DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_handout_course` (`course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 15. Course End-of-Activity Quality Evaluation Survey Table (ACCME / IDI P2KB Mandatory Standard)
            $db->exec("CREATE TABLE IF NOT EXISTS `course_evaluations` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `course_id` INT NOT NULL,
                `user_id` INT NOT NULL,
                `content_quality_score` INT DEFAULT 5,
                `instructor_clarity_score` INT DEFAULT 5,
                `clinical_relevance_score` INT DEFAULT 5,
                `practice_impact` VARCHAR(255) DEFAULT 'Meningkatkan kepatuhan protokol diagnostik & rujukan',
                `recommend_score` INT DEFAULT 10,
                `feedback_text` TEXT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_eval_course` (`course_id`),
                INDEX `idx_eval_user` (`user_id`),
                UNIQUE KEY `uk_user_course_eval` (`user_id`, `course_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // Seed courses if empty
            $countStmt = $db->query("SELECT COUNT(*) FROM courses");
            if ($countStmt && $countStmt->fetchColumn() == 0) {
                self::seedInitialCourses($db);
            }

            // Seed quizzes if empty
            $quizCountStmt = $db->query("SELECT COUNT(*) FROM course_quizzes");
            if ($quizCountStmt && $quizCountStmt->fetchColumn() == 0) {
                self::seedQuizzesAndQuestions($db);
            }

            // Seed handouts if empty
            $handoutCount = $db->query("SELECT COUNT(*) FROM course_handouts");
            if ($handoutCount && $handoutCount->fetchColumn() == 0) {
                self::seedInitialHandouts($db);
            }
        } catch (\Exception $e) {
            error_log("Course::ensureTables Error: " . $e->getMessage());
        }
    }

    /**
     * Seed initial high quality medical & neuroscience courses
     */
    private static function seedInitialCourses(PDO $db): void {
        $courses = [
            [
                'slug' => 'acute-stroke-mechanical-thrombectomy',
                'title_id' => 'Tata Laksana Stroke Iskemik Hiperakut & Trombektomi Mekanik Masterclass',
                'title_en' => 'Acute Ischemic Stroke Management & Mechanical Thrombectomy Masterclass',
                'category' => 'Neurovascular',
                'level' => 'Specialist',
                'instructor_name' => 'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D',
                'instructor_title' => 'Ketua Umum PP INI & Guru Besar Neurovaskular',
                'instructor_avatar' => 'dr_irawan.jpg',
                'instructor_institution' => 'Indonesia Neuroscience Institute / FKUI',
                'description_id' => 'Panduan komprehensif klinis dan radiologis dalam pengambilan keputusan trombolisis intravena (r-tPA) dan seleksi pasien trombektomi mekanik pada stroke iskemik oklusi pembuluh darah besar (LVO).',
                'description_en' => 'Comprehensive clinical and radiological masterclass in hyperacute stroke decision-making, IV thrombolysis, and mechanical thrombectomy patient selection in large vessel occlusions.',
                'learning_objectives' => "1. Menentukan kriteria jendela waktu emas (Golden Hour) dan extended window (DAWN/DEFUSE-3 trial)\n2. Membaca CT non-kontras ASPECTS score dan CT Angiography (CTA) multiphase\n3. Protokol tata laksana peri-prosedural dan pencegahan komplikasi perdarahan",
                'skp_idi' => 8,
                'duration_hours' => 6.5,
                'price_idr' => 0.00, // GRATIS untuk Member
                'is_free_for_members' => 1,
                'is_featured' => 1,
                'badge_tag' => 'Flagship CME • 8 SKP',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=800&q=80',
                'video_preview_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'slug' => 'ai-advanced-neuroimaging-mri-perfusion',
                'title_id' => 'Kecerdasan Buatan (AI) & Advanced Neuroimaging: Interpretasi MRI Difusi & Perfusi',
                'title_en' => 'AI in Advanced Neuroimaging: DWI, PWI, and CT Perfusion Interpretation',
                'category' => 'Neuroimaging',
                'level' => 'Advanced',
                'instructor_name' => 'Prof. Kenji Tanaka, M.D., Ph.D',
                'instructor_title' => 'Visiting Professor of Neuro-computational Imaging',
                'instructor_avatar' => 'prof_tanaka.jpg',
                'instructor_institution' => 'Tokyo Brain Research Institute & INI Global Fellow',
                'description_id' => 'Pelajari penerapan algoritma machine learning dan automated perfusion mapping dalam mendeteksi ischemic core vs ischemic penumbra pada kasus kelainan serebrovaskular dan neurodegeneratif.',
                'description_en' => 'Learn state-of-the-art machine learning algorithms and automated perfusion mapping in delineating ischemic core vs penumbra in cerebrovascular diseases.',
                'learning_objectives' => "1. Memahami prinsip Diffusion-Weighted Imaging (DWI) dan Apparent Diffusion Coefficient (ADC)\n2. Analisis kuantitatif Tmax > 6s dan CBF < 30% menggunakan AI-assisted software\n3. Studi kasus integrasi AI dalam alur triase gawat darurat saraf",
                'skp_idi' => 6,
                'duration_hours' => 5.0,
                'price_idr' => 350000.00, // Berbayar (Premium CME)
                'is_free_for_members' => 0,
                'is_featured' => 1,
                'badge_tag' => 'Premium CME • 6 SKP',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=800&q=80',
                'video_preview_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'slug' => 'clinical-eeg-epilepsy-monitoring',
                'title_id' => 'Mastery Elektroensefalografi (EEG) Klinis & Long-Term Video-EEG Monitoring',
                'title_en' => 'Clinical EEG Mastery & Long-Term Video-EEG Monitoring in Epilepsy',
                'category' => 'Neurophysiology',
                'level' => 'Intermediate',
                'instructor_name' => 'Dr. dr. Farhan Malik, Sp.N(K)',
                'instructor_title' => 'Konsultan Neurofisiologi Klinis & Epileptologi',
                'instructor_avatar' => 'dr_farhan.jpg',
                'instructor_institution' => 'PP INI & RS Pusat Otak Nasional',
                'description_id' => 'Kuasai identifikasi gelombang epileptiform interiktal, gelombang lambat fokal/difus, artefak perekaman, dan teknik lokalisasi zona epileptogenik pada kandidat bedah epilepsi.',
                'description_en' => 'Master interictal epileptiform discharges, focal vs generalized slowing, artifact recognition, and epileptogenic zone localization.',
                'learning_objectives' => "1. Standar pemasangan elektroda 10-20 system dan montase bipolar/referensial\n2. Diferensiasi kejang epileptik vs non-epileptik (PNES)\n3. Interpretasi Continuous EEG (cEEG) pada pasien kritis di ICU",
                'skp_idi' => 5,
                'duration_hours' => 4.5,
                'price_idr' => 0.00, // GRATIS untuk Member
                'is_free_for_members' => 1,
                'is_featured' => 0,
                'badge_tag' => 'Gratis Member • 5 SKP',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=800&q=80',
                'video_preview_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'slug' => 'neurorehabilitation-neuroplasticity-bci',
                'title_id' => 'Prinsip Neuroplastisitas Modern, Robotic Gait, & Brain-Computer Interface (BCI)',
                'title_en' => 'Principles of Neuroplasticity, Robotic Rehabilitation & Brain-Computer Interfaces',
                'category' => 'Neurorehabilitation',
                'level' => 'Intermediate',
                'instructor_name' => 'Dr. Sari Wulandari, Sp.N, Ph.D',
                'instructor_title' => 'Spesialis Neurologi & Peneliti Neurorestorasi',
                'instructor_avatar' => 'dr_sari.png',
                'instructor_institution' => 'Indonesia Neuroscience Institute / FKUI RSCM',
                'description_id' => 'Eksplorasi modalitas neurorestorasi terdepan: stimulasi otak non-invasif (tDCS / rTMS), robotik lokomotor, dan BCI dalam mempercepat pemulihan motorik pasca-trauma serebral.',
                'description_en' => 'Explore cutting-edge neurorestoration: non-invasive brain stimulation (tDCS/rTMS), robotic gait trainers, and BCI for functional neural recovery.',
                'learning_objectives' => "1. Mekanisme sinaptogenesis dan re-organisasi korteks pasca-stroke\n2. Protokol rTMS frekuensi tinggi vs rendah pada defisit motorik dan afasia\n3. Penggunaan eksoskeleton dan feedback neuromuskular di klinik",
                'skp_idi' => 6,
                'duration_hours' => 5.5,
                'price_idr' => 275000.00, // Berbayar
                'is_free_for_members' => 0,
                'is_featured' => 1,
                'badge_tag' => 'Specialist Course • 6 SKP',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
                'video_preview_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'slug' => 'cognitive-assessment-dementia-biomarkers',
                'title_id' => 'Penilaian Kognitif Komprehensif & Biomarker Presisi pada Alzheimer & Demensia',
                'title_en' => 'Comprehensive Cognitive Assessment & Fluid Biomarkers in Alzheimer & Dementia',
                'category' => 'Cognitive & Behavioral',
                'level' => 'Beginner',
                'instructor_name' => 'dr. Maya Prasetyo, Sp.N(K)',
                'instructor_title' => 'Konsultan Neurologi Perilaku & Kognitif',
                'instructor_avatar' => 'dr_maya.jpg',
                'instructor_institution' => 'Divisi Neurobehavior INI',
                'description_id' => 'Pedoman skrining neuropsikologis terkini (MoCA-Ina, MMSE, CDT), interpretasi biomarker plasma p-tau217, amyloid beta ratio, dan terapi penarget amiloid fase dini.',
                'description_en' => 'Updated neuropsychological battery, plasma p-tau217 interpretation, amyloid beta ratios, and early disease-modifying therapies.',
                'learning_objectives' => "1. Penerapan uji neurokognitif multimodal di fasilitas kesehatan primer & sekunder\n2. Interpretasi CSF dan blood-based biomarkers untuk diagnosis dini\n3. Manajemen non-farmakologis dan konseling keluarga pasien",
                'skp_idi' => 4,
                'duration_hours' => 3.5,
                'price_idr' => 0.00, // GRATIS untuk Member
                'is_free_for_members' => 1,
                'is_featured' => 0,
                'badge_tag' => 'Gratis Member • 4 SKP',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80',
                'video_preview_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'slug' => 'dbs-neuromodulation-parkinsons',
                'title_id' => 'Deep Brain Stimulation (DBS) & Advanced Neuromodulation pada Gangguan Gerak',
                'title_en' => 'Deep Brain Stimulation (DBS) & Advanced Neuromodulation in Movement Disorders',
                'category' => 'Neurosurgery & Movement Disorders',
                'level' => 'Specialist',
                'instructor_name' => 'Prof. Dr. dr. Ahmad Fauzi, Sp.BS(K)',
                'instructor_title' => 'Guru Besar Bedah Saraf Fungsional',
                'instructor_avatar' => 'prof_ahmad.jpg',
                'instructor_institution' => 'Departemen Bedah Saraf INI & RS Siloam',
                'description_id' => 'Seleksi kandidat DBS, targeting mikroelektroda (STN vs GPi), pemrograman neurostimulator, dan manajemen fluktuasi motorik pada penyakit Parkinson lanjut.',
                'description_en' => 'DBS patient candidacy, intraoperative microelectrode recording, STN/GPi target selection, and post-op programming in advanced Parkinson disease.',
                'learning_objectives' => "1. Kriteria 'Capsule' seleksi pasien DBS (Levodopa-responsive test)\n2. Teknik stereotaktik frameless vs framed dan pencegahan misplacement elektroda\n3. Algoritma troubleshooting efek samping stimulasi",
                'skp_idi' => 7,
                'duration_hours' => 6.0,
                'price_idr' => 450000.00, // Berbayar
                'is_free_for_members' => 0,
                'is_featured' => 1,
                'badge_tag' => 'Masterclass • 7 SKP',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=800&q=80',
                'video_preview_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ]
        ];

        $insCourse = $db->prepare("INSERT INTO `courses` (
            `slug`, `title_id`, `title_en`, `category`, `level`, `instructor_name`, `instructor_title`,
            `instructor_avatar`, `instructor_institution`, `description_id`, `description_en`,
            `learning_objectives`, `skp_idi`, `duration_hours`, `price_idr`, `is_free_for_members`,
            `is_featured`, `badge_tag`, `thumbnail_url`, `video_preview_url`, `status`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Published')");

        $insModule = $db->prepare("INSERT INTO `course_modules` (`course_id`, `title_id`, `title_en`, `order_index`) VALUES (?, ?, ?, ?)");
        $insLesson = $db->prepare("INSERT INTO `course_lessons` (`module_id`, `course_id`, `title_id`, `title_en`, `duration_minutes`, `video_url`, `content_html`, `is_preview`, `order_index`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        foreach ($courses as $c) {
            $insCourse->execute([
                $c['slug'], $c['title_id'], $c['title_en'], $c['category'], $c['level'],
                $c['instructor_name'], $c['instructor_title'], $c['instructor_avatar'],
                $c['instructor_institution'], $c['description_id'], $c['description_en'],
                $c['learning_objectives'], $c['skp_idi'], $c['duration_hours'], $c['price_idr'],
                $c['is_free_for_members'], $c['is_featured'], $c['badge_tag'],
                $c['thumbnail_url'], $c['video_preview_url']
            ]);
            $courseId = (int)$db->lastInsertId();

            // Create 3 sample modules per course
            $modules = [
                ['Modul 1: Landasan Teori & Patofisiologi', 'Module 1: Foundations & Pathophysiology'],
                ['Modul 2: Protokol Klinis & Analisis Kasus Riil', 'Module 2: Clinical Protocols & Real Case Analysis'],
                ['Modul 3: Hands-on Decision Making & Evaluasi SKP', 'Module 3: Hands-on Decision Making & SKP Assessment']
            ];

            foreach ($modules as $mIdx => $m) {
                $insModule->execute([$courseId, $m[0], $m[1], $mIdx + 1]);
                $modId = (int)$db->lastInsertId();

                // Create 2 lessons per module
                $lessons = [
                    [
                        'Lesson ' . ($mIdx * 2 + 1) . ': Prinsip Dasar & Evidence-Based Guidelines',
                        'Lesson ' . ($mIdx * 2 + 1) . ': Core Principles & Evidence-Based Guidelines',
                        25,
                        'https://www.youtube.com/embed/dQw4w9WgXcQ',
                        '<p>Pada sesi ini, kita akan membahas bukti klinis terbaru dari guideline internasional dan nasional INI, serta pemahaman patofisiologi mutakhir untuk menegakkan tata laksana berbasis bukti (Evidence-Based Medicine).</p><h4>Poin Kunci Pembelajaran:</h4><ul><li>Standar diagnostik baku emas</li><li>Indikasi dan kontraindikasi mutlak</li><li>Analisis risiko dan mitigasi komplikasi</li></ul>',
                        1
                    ],
                    [
                        'Lesson ' . ($mIdx * 2 + 2) . ': Studi Kasus Klinis Interaktif & Diskusi Komprehensif',
                        'Lesson ' . ($mIdx * 2 + 2) . ': Interactive Clinical Case Study & Deep Dive',
                        35,
                        'https://www.youtube.com/embed/dQw4w9WgXcQ',
                        '<p>Pembahasan studi kasus pasien riil di rumah sakit rujukan, mencakup pengambilan keputusan cepat di IGD, interpretasi modalitas neuroimaging, dan tindak lanjut pasca-intervensi.</p>',
                        0
                    ]
                ];

                foreach ($lessons as $lIdx => $l) {
                    $insLesson->execute([
                        $modId, $courseId, $l[0], $l[1], $l[2], $l[3], $l[4], $l[5], $lIdx + 1
                    ]);
                }
            }
        }
    }

    /**
     * Get All Courses with optional filters
     */
    public static function getAllCourses(?string $category = null, ?string $typeFilter = null, ?string $search = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $sql = "SELECT c.*, 
                           (SELECT COUNT(*) FROM course_modules WHERE course_id = c.id) as total_modules,
                           (SELECT COUNT(*) FROM course_lessons WHERE course_id = c.id) as total_lessons,
                           (SELECT COUNT(*) FROM course_enrollments WHERE course_id = c.id) as total_students
                    FROM courses c
                    WHERE c.status = 'Published'";
            $params = [];

            if ($category && $category !== 'All') {
                $sql .= " AND c.category = ?";
                $params[] = $category;
            }

            if ($typeFilter === 'free') {
                $sql .= " AND (c.price_idr = 0 OR c.is_free_for_members = 1)";
            } elseif ($typeFilter === 'paid') {
                $sql .= " AND c.price_idr > 0 AND c.is_free_for_members = 0";
            }

            if ($search) {
                $sql .= " AND (c.title_id LIKE ? OR c.title_en LIKE ? OR c.instructor_name LIKE ? OR c.description_id LIKE ?)";
                $searchWild = '%' . $search . '%';
                $params[] = $searchWild;
                $params[] = $searchWild;
                $params[] = $searchWild;
                $params[] = $searchWild;
            }

            $sql .= " ORDER BY c.is_featured DESC, c.id ASC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Course::getAllCourses Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get Course by ID or Slug
     */
    public static function getCourseDetails($idOrSlug): ?array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $isId = is_numeric($idOrSlug);
            $sql = "SELECT c.*, 
                           (SELECT COUNT(*) FROM course_modules WHERE course_id = c.id) as total_modules,
                           (SELECT COUNT(*) FROM course_lessons WHERE course_id = c.id) as total_lessons,
                           (SELECT COUNT(*) FROM course_enrollments WHERE course_id = c.id) as total_students
                    FROM courses c
                    WHERE " . ($isId ? "c.id = ?" : "c.slug = ?") . " LIMIT 1";

            $stmt = $db->prepare($sql);
            $stmt->execute([$idOrSlug]);
            $course = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$course) return null;

            // Load Modules & Lessons
            $mStmt = $db->prepare("SELECT * FROM course_modules WHERE course_id = ? ORDER BY order_index ASC, id ASC");
            $mStmt->execute([$course['id']]);
            $modules = $mStmt->fetchAll(PDO::FETCH_ASSOC);

            $lStmt = $db->prepare("SELECT * FROM course_lessons WHERE course_id = ? ORDER BY order_index ASC, id ASC");
            $lStmt->execute([$course['id']]);
            $allLessons = $lStmt->fetchAll(PDO::FETCH_ASSOC);

            // Group lessons by module_id
            $groupedLessons = [];
            foreach ($allLessons as $ls) {
                $groupedLessons[$ls['module_id']][] = $ls;
            }

            foreach ($modules as &$mod) {
                $mod['lessons'] = $groupedLessons[$mod['id']] ?? [];
            }

            $course['modules'] = $modules;
            $course['all_lessons'] = $allLessons;
            return $course;
        } catch (\Exception $e) {
            error_log("Course::getCourseDetails Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get user enrollment status for a course
     */
    public static function getUserEnrollment(int $userId, int $courseId): ?array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $stmt = $db->prepare("SELECT * FROM course_enrollments WHERE user_id = ? AND course_id = ? LIMIT 1");
            $stmt->execute([$userId, $courseId]);
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get all enrolled courses for a user
     */
    public static function getUserEnrolledCourses(int $userId): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $stmt = $db->prepare("
                SELECT e.*, c.slug, c.title_id, c.title_en, c.category, c.level, c.skp_idi, 
                       c.duration_hours, c.instructor_name, c.instructor_title, c.instructor_avatar,
                       c.thumbnail_url, c.is_free_for_members, c.price_idr,
                       (SELECT COUNT(*) FROM course_lessons WHERE course_id = c.id) as total_lessons
                FROM course_enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.user_id = ?
                ORDER BY e.enrolled_at DESC
            ");
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Course::getUserEnrolledCourses Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Enroll user in course (Free or Paid)
     */
    public static function enrollUser(int $userId, int $courseId, ?int $paymentId = null): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("
                INSERT INTO course_enrollments (user_id, course_id, payment_id, enrolled_at, status, progress_percent)
                VALUES (?, ?, ?, NOW(), 'Active', 0)
                ON DUPLICATE KEY UPDATE status = 'Active'
            ");
            return $stmt->execute([$userId, $courseId, $paymentId]);
        } catch (\Exception $e) {
            error_log("Course::enrollUser Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update video watch progress, last timestamp, and watch percentage for anti-skip compliance
     */
    public static function updateWatchProgress(int $userId, int $courseId, int $lessonId, int $watchedSeconds, int $lastPositionSeconds, int $watchPercent): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return ['success' => false];

        try {
            self::enrollUser($userId, $courseId);

            $stmt = $db->prepare("
                INSERT INTO course_lesson_progress (user_id, course_id, lesson_id, watched_seconds, last_position_seconds, watch_percent)
                VALUES (?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                    watched_seconds = GREATEST(COALESCE(watched_seconds, 0), VALUES(watched_seconds)),
                    last_position_seconds = VALUES(last_position_seconds),
                    watch_percent = GREATEST(COALESCE(watch_percent, 0), VALUES(watch_percent))
            ");
            $stmt->execute([$userId, $courseId, $lessonId, $watchedSeconds, $lastPositionSeconds, $watchPercent]);

            return [
                'success' => true,
                'watched_seconds' => $watchedSeconds,
                'last_position_seconds' => $lastPositionSeconds,
                'watch_percent' => $watchPercent,
                'is_eligible' => ($watchPercent >= 80)
            ];
        } catch (\Exception $e) {
            error_log("Course::updateWatchProgress Error: " . $e->getMessage());
            return ['success' => false];
        }
    }

    /**
     * Get watch progress and last playback position for a specific lesson
     */
    public static function getLessonProgress(int $userId, int $lessonId): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return ['watched_seconds' => 0, 'last_position_seconds' => 0, 'watch_percent' => 0, 'is_completed' => 0];

        try {
            $stmt = $db->prepare("SELECT * FROM course_lesson_progress WHERE user_id = ? AND lesson_id = ?");
            $stmt->execute([$userId, $lessonId]);
            $res = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($res) {
                return [
                    'watched_seconds' => (int)($res['watched_seconds'] ?? 0),
                    'last_position_seconds' => (int)($res['last_position_seconds'] ?? 0),
                    'watch_percent' => (int)($res['watch_percent'] ?? 0),
                    'is_completed' => (int)($res['is_completed'] ?? 0)
                ];
            }
            return ['watched_seconds' => 0, 'last_position_seconds' => 0, 'watch_percent' => 0, 'is_completed' => 0];
        } catch (\Exception $e) {
            return ['watched_seconds' => 0, 'last_position_seconds' => 0, 'watch_percent' => 0, 'is_completed' => 0];
        }
    }

    /**
     * Mark a lesson as completed & recalculate overall course progress
     */
    public static function completeLesson(int $userId, int $courseId, int $lessonId, bool $bypassCheck = false): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return ['success' => false, 'progress' => 0];

        try {
            // 1. Ensure enrollment exists
            self::enrollUser($userId, $courseId);

            // 2. Mark lesson complete in progress table
            $stmt = $db->prepare("
                INSERT INTO course_lesson_progress (user_id, course_id, lesson_id, is_completed, watch_percent, completed_at)
                VALUES (?, ?, ?, 1, 100, NOW())
                ON DUPLICATE KEY UPDATE is_completed = 1, watch_percent = GREATEST(COALESCE(watch_percent, 0), 100), completed_at = NOW()
            ");
            $stmt->execute([$userId, $courseId, $lessonId]);

            // 3. Count total lessons & completed lessons
            $totalStmt = $db->prepare("SELECT COUNT(*) FROM course_lessons WHERE course_id = ?");
            $totalStmt->execute([$courseId]);
            $totalLessons = (int)$totalStmt->fetchColumn();

            $compStmt = $db->prepare("
                SELECT COUNT(DISTINCT clp.lesson_id) 
                FROM course_lesson_progress clp 
                JOIN course_lessons cl ON clp.lesson_id = cl.id
                WHERE clp.user_id = ? AND cl.course_id = ? AND clp.is_completed = 1
            ");
            $compStmt->execute([$userId, $courseId]);
            $completedLessons = (int)$compStmt->fetchColumn();

            $progressPercent = ($totalLessons > 0) ? min(100, (int)round(($completedLessons / $totalLessons) * 100)) : 0;
            $isComplete = ($progressPercent >= 100);

            // 4. Update enrollment progress
            $upEnroll = $db->prepare("
                UPDATE course_enrollments 
                SET progress_percent = ?, 
                    status = IF(? >= 100, 'Completed', 'Active'),
                    completed_at = IF(? >= 100 AND completed_at IS NULL, NOW(), completed_at)
                WHERE user_id = ? AND course_id = ?
            ");
            $upEnroll->execute([$progressPercent, $progressPercent, $progressPercent, $userId, $courseId]);

            return [
                'success' => true,
                'progress' => $progressPercent,
                'completed_lessons' => $completedLessons,
                'total_lessons' => $totalLessons,
                'is_complete' => $isComplete
            ];
        } catch (\Exception $e) {
            error_log("Course::completeLesson Error: " . $e->getMessage());
            return ['success' => false, 'progress' => 0];
        }
    }

    /**
     * Get completed lesson IDs for a user in a course
     */
    public static function getUserCompletedLessonIds(int $userId, int $courseId): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $stmt = $db->prepare("
                SELECT lesson_id FROM course_lesson_progress
                WHERE user_id = ? AND course_id = ? AND is_completed = 1
            ");
            $stmt->execute([$userId, $courseId]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Claim official certificate for completed course
     */
    public static function claimCertificate(int $userId, int $courseId): ?array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $enrollment = self::getUserEnrollment($userId, $courseId);
            if (!$enrollment || (int)$enrollment['progress_percent'] < 100) {
                return null;
            }

            if (!empty($enrollment['certificate_code'])) {
                return [
                    'code' => $enrollment['certificate_code'],
                    'id' => $enrollment['certificate_id']
                ];
            }

            $course = self::getCourseDetails($courseId);
            if (!$course) return null;

            $certCode = 'INI-CME-' . date('Y') . '-' . sprintf('%04d', $userId) . '-' . sprintf('%03d', $courseId);
            
            // Link to certificates table if exists
            $certId = null;
            try {
                $userStmt = $db->prepare("SELECT name FROM users WHERE id = ?");
                $userStmt->execute([$userId]);
                $userName = $userStmt->fetchColumn() ?: 'Anggota INI';

                $insCert = $db->prepare("
                    INSERT INTO certificates (user_id, certificate_number, event_name, skp_points, issue_date, verify_code, qr_code)
                    VALUES (?, ?, ?, ?, CURDATE(), ?, ?)
                ");
                $insCert->execute([
                    $userId,
                    $certCode,
                    $course['title_id'] . ' (' . ($course['skp_idi'] ?? 4) . ' SKP IDI)',
                    (int)($course['skp_idi'] ?? 4),
                    $certCode,
                    $certCode
                ]);
                $certId = (int)$db->lastInsertId();
            } catch (\Exception $e) {}

            $up = $db->prepare("
                UPDATE course_enrollments
                SET certificate_code = ?, certificate_id = ?, status = 'Completed', completed_at = IFNULL(completed_at, NOW())
                WHERE user_id = ? AND course_id = ?
            ");
            $up->execute([$certCode, $certId, $userId, $courseId]);

            return [
                'code' => $certCode,
                'id' => $certId
            ];
        } catch (\Exception $e) {
            error_log("Course::claimCertificate Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Seed high-yield medical quiz questions and clinical rationales
     */
    public static function seedQuizzesAndQuestions(PDO $db): void {
        $quizzes = [
            1 => [
                'title_id' => 'Post-Test Evaluasi Klinis: Tata Laksana Stroke & Trombektomi Mekanik',
                'title_en' => 'Clinical Post-Test: Acute Stroke & Mechanical Thrombectomy',
                'duration_minutes' => 10,
                'passing_score_pct' => 80,
                'instructions' => 'Ujian post-test ini terdiri dari 3 kasus klinis berbasis skenario nyata. Syarat kelulusan minimal 80% untuk mengklaim 8 SKP IDI.',
                'questions' => [
                    [
                        'question' => 'Seorang pria 58 tahun dibawa ke IGD dengan hemiparesis dekstra dan afasia motorik akut. Onset gejala terjadi 2.5 jam yang lalu. Tekanan darah 170/95 mmHg, GDS 115 mg/dL. CT scan kepala non-kontras menunjukkan ASPECTS score 9 tanpa tanda perdarahan intrakranial. Langkah tata laksana paling tepat sesuai panduan AHA/ASA dan INI adalah...',
                        'explanation' => 'Pasien memenuhi seluruh kriteria inklusi trombolisis intravena (onset < 4.5 jam, tidak ada perdarahan pada CT scan, TD < 185/110 mmHg). Pemberian r-tPA IV (0.9 mg/kg, maks 90 mg) harus segera dimulai (Door-to-Needle < 45 menit), dilanjutkan pemeriksaan CTA untuk mengevaluasi Large Vessel Occlusion (LVO) guna tindakan trombektomi mekanik.',
                        'reference' => 'AHA/ASA 2024 Guidelines for Early Management of Acute Ischemic Stroke & Konsensus Stroke INI.',
                        'options' => [
                            ['A', 'Berikan Alteplase (r-tPA) IV 0.9 mg/kgBB segera sambil mempersiapkan CTA untuk evaluasi oklusi pembuluh besar (LVO)', 1],
                            ['B', 'Berikan Aspirin dosis loading 300 mg dan tunda trombolisis intravena', 0],
                            ['C', 'Turunkan tekanan darah secara agresif hingga < 120/80 mmHg terlebih dahulu', 0],
                            ['D', 'Lakukan pungsi lumbal untuk menyingkirkan infeksi susunan saraf pusat', 0]
                        ]
                    ],
                    [
                        'question' => 'Pasien wanita 65 tahun ditemukan mengalami kelemahan tubuh kiri saat bangun tidur (Wake-up Stroke), waktu terakhir terlihat normal (last known well) adalah 8 jam lalu. MRI menunjukkan DWI-FLAIR mismatch (lesi positif pada DWI, belum tampak hiperintens pada FLAIR) dan CTA menunjukkan oklusi arteri serebri media segmen M1. Rekomendasi intervensi menurut bukti klinis terkini adalah...',
                        'explanation' => 'Berdasarkan uji klinis multipusat DAWN dan DEFUSE-3, pasien stroke iskemik dengan oklusi pembuluh besar (LVO) pada jendela waktu 6-24 jam yang memiliki mismatch jaringan (penumbra iskemik bermakna) mendapatkan manfaat luaran fungsional yang superior dengan tindakan trombektomi mekanik endovaskular.',
                        'reference' => 'Nogueira RG, et al. Thrombectomy 6 to 24 Hours after Stroke with a Mismatch between Deficit and Infarct. N Engl J Med. 2018;378:11-21.',
                        'options' => [
                            ['A', 'Trombektomi mekanik endovaskular langsung berdasarkan kriteria mismatch jaringan', 1],
                            ['B', 'Tidak ada indikasi intervensi karena telah melewati batas waktu jendela 4.5 jam', 0],
                            ['C', 'Heparinisasi dosis penuh IV kontinu', 0],
                            ['D', 'Dekompresi hemikraniektomi profilaksis', 0]
                        ]
                    ],
                    [
                        'question' => 'Sebelum memulai pemberian bolus intravena r-tPA pada pasien stroke iskemik akut, target tekanan darah maksimal yang wajib dicapai dan dipertahankan adalah...',
                        'explanation' => 'Tekanan darah wajib dipertahankan < 185/110 mmHg sebelum r-tPA dimulai, dan dijaga < 180/105 mmHg selama minimal 24 jam pasca-trombolisis untuk mencegah risiko komplikasi transformasi hemoragik simptomatis (sICH).',
                        'reference' => 'European Stroke Organisation (ESO) Guidelines on Intravenous Thrombolysis for Acute Ischaemic Stroke. Eur Stroke J. 2021.',
                        'options' => [
                            ['A', 'Tekanan darah sistolik < 185 mmHg dan diastolik < 110 mmHg', 1],
                            ['B', 'Tekanan darah sistolik < 140 mmHg dan diastolik < 90 mmHg', 0],
                            ['C', 'Tekanan darah sistolik < 210 mmHg dan diastolik < 120 mmHg', 0],
                            ['D', 'Tekanan darah sistolik tidak perlu dikontrol selama MAP > 65 mmHg', 0]
                        ]
                    ]
                ]
            ],
            2 => [
                'title_id' => 'Post-Test Evaluasi Klinis: AI & Advanced Neuroimaging',
                'title_en' => 'Clinical Post-Test: AI in Advanced Neuroimaging',
                'duration_minutes' => 10,
                'passing_score_pct' => 80,
                'instructions' => 'Evaluasi interpretasi AI pada peta perfusi serebral CT dan MRI. Minimal nilai kelulusan 80% untuk 6 SKP IDI.',
                'questions' => [
                    [
                        'question' => 'Pada automated CT Perfusion (CTP) software, parameter kuantitatif yang paling spesifik untuk merepresentasikan jaringan iskemik yang telah mengalami infark ireversibel (Ischemic Core) adalah...',
                        'explanation' => 'Ischemic core didefinisikan secara kuantitatif sebagai jaringan otak dengan Cerebral Blood Flow (rCBF) < 30% dibandingkan hemisfer kontralateral yang normal, sedangkan penumbra didefinisikan dengan Tmax > 6 detik.',
                        'reference' => 'Albers GW, et al. Thrombectomy for Stroke at 6 to 16 Hours with Selection by Perfusion Imaging (DEFUSE 3). N Engl J Med. 2018.',
                        'options' => [
                            ['A', 'Regional Cerebral Blood Flow (rCBF) < 30% dari jaringan normal', 1],
                            ['B', 'Time to Maximum (Tmax) > 6 detik', 0],
                            ['C', 'Mean Transit Time (MTT) memanjang 2 detik', 0],
                            ['D', 'Cerebral Blood Volume (CBV) meningkat 50%', 0]
                        ]
                    ],
                    [
                        'question' => 'Apa peran utama artificial intelligence (deep learning) dalam alur triase stroke hiperakut di instalasi gawat darurat?',
                        'explanation' => 'AI deep learning secara otomatis memindai CT non-kontras dan CTA saat gambar selesai diakuisisi, menghitung ASPECTS score secara objektif, mendeteksi LVO otomatis, dan mengirimkan notifikasi instan ke tim neurointervensi untuk mempercepat Door-to-Groin puncture time.',
                        'reference' => 'Nagel S, et al. Automated ASPECTS and LVO detection in acute stroke. Radiology. 2023.',
                        'options' => [
                            ['A', 'Deteksi otomatis LVO dan kalkulasi ASPECTS score secara cepat untuk memicu aktivasi tim neurointervensi', 1],
                            ['B', 'Menggantikan dokter spesialis radiologi dalam penandatanganan hasil ekspertise', 0],
                            ['C', 'Mengatur dosis obat anestesi umum secara mandiri', 0],
                            ['D', 'Menentukan biaya tarif tindakan di kasir rumah sakit', 0]
                        ]
                    ]
                ]
            ]
        ];

        $insQuiz = $db->prepare("INSERT INTO `course_quizzes` (`course_id`, `title_id`, `title_en`, `duration_minutes`, `passing_score_pct`, `instructions_id`) VALUES (?, ?, ?, ?, ?, ?)");
        $insQ = $db->prepare("INSERT INTO `course_quiz_questions` (`quiz_id`, `course_id`, `question_text`, `explanation_rationale`, `reference_journal`, `order_index`) VALUES (?, ?, ?, ?, ?, ?)");
        $insOpt = $db->prepare("INSERT INTO `course_quiz_options` (`question_id`, `option_key`, `option_text`, `is_correct`) VALUES (?, ?, ?, ?)");

        foreach ($quizzes as $courseId => $qData) {
            $insQuiz->execute([
                $courseId, $qData['title_id'], $qData['title_en'], $qData['duration_minutes'],
                $qData['passing_score_pct'], $qData['instructions']
            ]);
            $quizId = (int)$db->lastInsertId();

            foreach ($qData['questions'] as $qIdx => $qItem) {
                $insQ->execute([
                    $quizId, $courseId, $qItem['question'], $qItem['explanation'], $qItem['reference'], $qIdx + 1
                ]);
                $questionId = (int)$db->lastInsertId();

                foreach ($qItem['options'] as $opt) {
                    $insOpt->execute([
                        $questionId, $opt[0], $opt[1], $opt[2]
                    ]);
                }
            }
        }
    }

    /**
     * Get Course Quiz and questions with options
     */
    public static function getCourseQuiz(int $courseId): ?array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $stmt = $db->prepare("SELECT * FROM course_quizzes WHERE course_id = ? LIMIT 1");
            $stmt->execute([$courseId]);
            $quiz = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$quiz) {
                // Auto seed generic quiz if not present
                $db->exec("INSERT INTO course_quizzes (course_id, title_id, title_en, duration_minutes, passing_score_pct, instructions_id) 
                           VALUES ({$courseId}, 'Post-Test Evaluasi SKP & Kompetensi Klinis', 'Clinical Competency & SKP Post-Test', 10, 80, 'Selesaikan uji kompetensi ini dengan skor minimal 80% untuk mengklaim sertifikat SKP.')");
                $quizId = (int)$db->lastInsertId();

                $db->exec("INSERT INTO course_quiz_questions (quiz_id, course_id, question_text, explanation_rationale, reference_journal, order_index)
                           VALUES ({$quizId}, {$courseId}, 'Berdasarkan bukti klinis (EBM) dan konsensus INI, pendekatan komprehensif apa yang paling penting dalam meningkatkan luaran klinis pasien?', 'Pendekatan multidisiplin terintegrasi dan tata laksana berbasis bukti terbukti secara signifikan menurunkan mortalitas dan meningkatkan skor kemandirian fungsional.', 'Indonesia Neuroscience Institute National Consensus 2025.', 1)");
                $qId = (int)$db->lastInsertId();

                $db->exec("INSERT INTO course_quiz_options (question_id, option_key, option_text, is_correct) VALUES 
                           ({$qId}, 'A', 'Protokol tata laksana terstandar berbasis bukti (Evidence-Based Medicine) dan evaluasi serial', 1),
                           ({$qId}, 'B', 'Pemberian antibiotik profilaksis pada semua kasus tanpa indikasi', 0),
                           ({$qId}, 'C', 'Menunda pemeriksaan penunjang hingga gejala memburuk', 0),
                           ({$qId}, 'D', 'Mengabaikan evaluasi komorbiditas kardiovaskular', 0)");

                return self::getCourseQuiz($courseId);
            }

            // Fetch Questions
            $qStmt = $db->prepare("SELECT * FROM course_quiz_questions WHERE quiz_id = ? ORDER BY order_index ASC, id ASC");
            $qStmt->execute([$quiz['id']]);
            $questions = $qStmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch Options
            foreach ($questions as &$q) {
                $optStmt = $db->prepare("SELECT * FROM course_quiz_options WHERE question_id = ? ORDER BY option_key ASC");
                $optStmt->execute([$q['id']]);
                $q['options'] = $optStmt->fetchAll(PDO::FETCH_ASSOC);
            }

            $quiz['questions'] = $questions;
            return $quiz;
        } catch (\Exception $e) {
            error_log("Course::getCourseQuiz Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Submit and Grade Quiz Attempt with Comprehensive Medical Rationale
     */
    public static function submitQuizAttempt(int $userId, int $courseId, array $submittedAnswers): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return ['success' => false, 'message' => 'Database offline'];

        try {
            $quiz = self::getCourseQuiz($courseId);
            if (!$quiz || empty($quiz['questions'])) {
                return ['success' => false, 'message' => 'Kuis tidak ditemukan'];
            }

            $questions = $quiz['questions'];
            $totalQuestions = count($questions);
            $correctCount = 0;
            $detailedResults = [];

            foreach ($questions as $q) {
                $qId = (int)$q['id'];
                $userAns = trim($submittedAnswers[$qId] ?? '');
                
                $correctOptKey = '';
                $correctOptText = '';
                $userOptText = '';

                foreach ($q['options'] as $opt) {
                    if ((int)$opt['is_correct'] === 1) {
                        $correctOptKey = $opt['option_key'];
                        $correctOptText = $opt['option_text'];
                    }
                    if ($opt['option_key'] === $userAns) {
                        $userOptText = $opt['option_text'];
                    }
                }

                $isCorrect = ($userAns !== '' && strtoupper($userAns) === strtoupper($correctOptKey));
                if ($isCorrect) {
                    $correctCount++;
                }

                $detailedResults[] = [
                    'question_id' => $qId,
                    'question_text' => $q['question_text'],
                    'user_answer_key' => $userAns,
                    'user_answer_text' => $userOptText,
                    'correct_answer_key' => $correctOptKey,
                    'correct_answer_text' => $correctOptText,
                    'is_correct' => $isCorrect,
                    'explanation_rationale' => $q['explanation_rationale'],
                    'reference_journal' => $q['reference_journal'] ?? 'International Neuroscience Consensus'
                ];
            }

            $scorePct = ($totalQuestions > 0) ? (int)round(($correctCount / $totalQuestions) * 100) : 0;
            $passingScore = (int)($quiz['passing_score_pct'] ?? 80);
            $isPassed = ($scorePct >= $passingScore);

            // Record attempt in database
            $insAttempt = $db->prepare("
                INSERT INTO course_quiz_attempts 
                (user_id, course_id, quiz_id, score_pct, total_questions, correct_answers, is_passed, answers_json, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $insAttempt->execute([
                $userId, $courseId, $quiz['id'], $scorePct, $totalQuestions, $correctCount,
                $isPassed ? 1 : 0, json_encode($detailedResults, JSON_UNESCAPED_UNICODE)
            ]);

            return [
                'success' => true,
                'quiz_title' => $quiz['title_id'],
                'score_pct' => $scorePct,
                'passing_score_pct' => $passingScore,
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctCount,
                'is_passed' => $isPassed,
                'results' => $detailedResults
            ];
        } catch (\Exception $e) {
            error_log("Course::submitQuizAttempt Error: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get Latest Quiz Attempt for a user in a course
     */
    public static function getLatestQuizAttempt(int $userId, int $courseId): ?array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $stmt = $db->prepare("
                SELECT * FROM course_quiz_attempts
                WHERE user_id = ? AND course_id = ?
                ORDER BY id DESC LIMIT 1
            ");
            $stmt->execute([$userId, $courseId]);
            $attempt = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($attempt && !empty($attempt['answers_json'])) {
                $attempt['results'] = json_decode($attempt['answers_json'], true) ?: [];
            }
            return $attempt ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get Discussions with Replies and Author Info for a Course
     */
    public static function getCourseDiscussions(int $courseId, ?int $lessonId = null, string $filter = 'all'): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            // Check if discussions are empty, seed initial clinical cases
            $countStmt = $db->prepare("SELECT COUNT(*) FROM course_discussions WHERE course_id = ?");
            $countStmt->execute([$courseId]);
            if ($countStmt->fetchColumn() == 0) {
                self::seedInitialDiscussions($db, $courseId);
            }

            $sql = "
                SELECT d.*, 
                       COALESCE(m.full_name, u.name, 'Dokter Spesialis Saraf') as author_name,
                       COALESCE(u.email, '') as author_email,
                       m.institution as author_institution,
                       m.member_number as author_member_number,
                       cl.title_id as lesson_title
                FROM course_discussions d
                LEFT JOIN users u ON d.user_id = u.id
                LEFT JOIN members m ON m.user_id = u.id
                LEFT JOIN course_lessons cl ON d.lesson_id = cl.id
                WHERE d.course_id = ?
            ";

            $params = [$courseId];
            if ($lessonId !== null && $lessonId > 0) {
                $sql .= " AND (d.lesson_id = ? OR d.lesson_id IS NULL)";
                $params[] = $lessonId;
            }

            if ($filter === 'answered') {
                $sql .= " AND d.is_instructor_answered = 1";
            }

            $sql .= " ORDER BY d.is_instructor_answered DESC, d.created_at DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $discussions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch replies for each discussion
            foreach ($discussions as &$disc) {
                $rStmt = $db->prepare("
                    SELECT r.*,
                           COALESCE(m.full_name, u.name, 'Dokter Spesialis') as author_name,
                           COALESCE(u.email, '') as author_email,
                           m.institution as author_institution,
                           m.member_number as author_member_number
                    FROM course_discussion_replies r
                    LEFT JOIN users u ON r.user_id = u.id
                    LEFT JOIN members m ON m.user_id = u.id
                    WHERE r.discussion_id = ?
                    ORDER BY r.created_at ASC
                ");
                $rStmt->execute([$disc['id']]);
                $disc['replies'] = $rStmt->fetchAll(PDO::FETCH_ASSOC);
            }

            return $discussions;
        } catch (\Exception $e) {
            error_log("Course::getCourseDiscussions Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Post a New Discussion Topic / Clinical Case
     */
    public static function postDiscussion(int $userId, int $courseId, ?int $lessonId, string $title, string $content, string $tags = 'Kasus Klinis'): ?int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $stmt = $db->prepare("
                INSERT INTO course_discussions (course_id, lesson_id, user_id, title, content, tags, is_instructor_answered, upvotes, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 0, 0, NOW())
            ");
            $stmt->execute([
                $courseId,
                ($lessonId && $lessonId > 0) ? $lessonId : null,
                $userId,
                trim($title),
                trim($content),
                trim($tags)
            ]);
            return (int)$db->lastInsertId();
        } catch (\Exception $e) {
            error_log("Course::postDiscussion Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Post a Reply to Discussion
     */
    public static function postDiscussionReply(int $userId, int $discussionId, string $replyText, bool $isInstructor = false): ?int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $stmt = $db->prepare("
                INSERT INTO course_discussion_replies (discussion_id, user_id, reply_text, is_instructor, upvotes, created_at)
                VALUES (?, ?, ?, ?, 0, NOW())
            ");
            $stmt->execute([
                $discussionId,
                $userId,
                trim($replyText),
                $isInstructor ? 1 : 0
            ]);
            $replyId = (int)$db->lastInsertId();

            if ($isInstructor) {
                $db->prepare("UPDATE course_discussions SET is_instructor_answered = 1 WHERE id = ?")->execute([$discussionId]);
            }

            return $replyId;
        } catch (\Exception $e) {
            error_log("Course::postDiscussionReply Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Upvote a Discussion
     */
    public static function upvoteDiscussion(int $discussionId): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("UPDATE course_discussions SET upvotes = upvotes + 1 WHERE id = ?");
            return $stmt->execute([$discussionId]);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Seed Initial Realistic Clinical Discussions with Instructor Answers
     */
    private static function seedInitialDiscussions($db, int $courseId): void {
        try {
            // Case 1: Wake-up Stroke & DWI-FLAIR Mismatch
            $db->exec("
                INSERT INTO course_discussions (course_id, lesson_id, user_id, title, content, tags, is_instructor_answered, upvotes, created_at)
                VALUES (
                    {$courseId},
                    NULL,
                    4,
                    'Dilema Kasus Wake-Up Stroke: Kapan Tepatnya Menggunakan MRI DWI-FLAIR Mismatch untuk Trombolisis?',
                    'Izin berdiskusi dengan dr. Irawan dan rekan sejawat sekalian. Kami di RSUD menghadapi pasien laki-laki 58 tahun dengan kelemahan separuh tubuh yang diketahui saat bangun tidur (jam 06.00, terakhir terlihat normal jam 22.00 malam sebelumnya). NIHSS = 12. CT Scan Non-Kontras awal normal. Apakah protokol WAKE-UP trial dengan rujukan DWI-FLAIR mismatch sudah dapat menjadi standar di RS dengan fasilitas MRI 1.5T?',
                    '#WakeUpStroke, #Neuroimaging, #Trombolisis',
                    1,
                    14,
                    DATE_SUB(NOW(), INTERVAL 2 DAY)
                )
            ");
            $disc1Id = (int)$db->lastInsertId();

            // Reply from Instructor dr. Irawan Satriotomo
            $db->exec("
                INSERT INTO course_discussion_replies (discussion_id, user_id, reply_text, is_instructor, upvotes, created_at)
                VALUES (
                    {$disc1Id},
                    1,
                    'Pertanyaan klinis yang sangat relevan dari dr. Sari! Berdasarkan pedoman AHA/ASA 2019 dan panduan INI: Pada pasien Wake-Up Stroke, bila MRI otak menunjukkan lesi hiperintens pada DWI tanpa adanya perubahan sinyal yang jelas pada FLAIR (DWI-FLAIR mismatch), ini mengindikasikan onset iskemia kemungkinan besar masih < 4.5 jam. Pemberian IV Alteplase (0.9 mg/kgBB) aman dan terbukti memberikan luaran fungsional yang signifikan (mRS 0-1 pada 90 hari). Namun pastikan kriteria eksklusi perdarahan terpenuhi dan tekanan darah terkontrol < 185/110 mmHg sebelum bolus diberikan.',
                    1,
                    19,
                    DATE_SUB(NOW(), INTERVAL 1 DAY)
                )
            ");

            // Case 2: Dual Antiplatelet vs Thrombolysis
            $db->exec("
                INSERT INTO course_discussions (course_id, lesson_id, user_id, title, content, tags, is_instructor_answered, upvotes, created_at)
                VALUES (
                    {$courseId},
                    NULL,
                    4,
                    'Protokol DAPT (Aspirin + Clopidogrel) pada Minor Stroke (NIHSS <= 3) vs Trombolisis IV',
                    'Sejawat, pada kasus minor non-disabling ischemic stroke dengan NIHSS 2 yang datang dalam 3 jam pertama: Apakah rekan-rekan lebih memilih loading DAPT sesuai protokol POINT/CHANCE trial atau tetap menawarkan trombolisis IV? Bagaimana manajemen risiko transformasi perdarahan pada minor stroke?',
                    '#MinorStroke, #DAPT, #EvidenceBasedMedicine',
                    1,
                    9,
                    DATE_SUB(NOW(), INTERVAL 4 DAY)
                )
            ");
            $disc2Id = (int)$db->lastInsertId();

            $db->exec("
                INSERT INTO course_discussion_replies (discussion_id, user_id, reply_text, is_instructor, upvotes, created_at)
                VALUES (
                    {$disc2Id},
                    1,
                    'Pada non-disabling minor stroke (NIHSS <= 3) tanpa defisit fungsional kritis (misal tanpa afasia atau hemianopia), pedoman internasional merekomendasikan DAPT dini (Aspirin 80-100 mg + Clopidogrel 300 mg loading lalu 75 mg/hari) selama 21 hari pertama. Manfaat trombolisis IV pada minor non-disabling stroke tidak mengungguli risiko perdarahan simtomatik (PRISMS Trial). Pengecualian adalah jika defisitnya disabling meskipun skor numerik NIHSS rendah.',
                    1,
                    15,
                    DATE_SUB(NOW(), INTERVAL 3 DAY)
                )
            ");
        } catch (\Exception $e) {
            error_log("Course::seedInitialDiscussions Error: " . $e->getMessage());
        }
    }

    /**
     * Get Course Reviews and Testimonials
     */
    public static function getCourseReviews(int $courseId): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $countStmt = $db->prepare("SELECT COUNT(*) FROM course_reviews WHERE course_id = ?");
            $countStmt->execute([$courseId]);
            if ($countStmt->fetchColumn() == 0) {
                self::seedInitialReviews($db, $courseId);
            }

            $stmt = $db->prepare("
                SELECT r.*, 
                       COALESCE(m.full_name, u.name, 'Dokter Spesialis Saraf') as reviewer_name,
                       m.institution as reviewer_institution,
                       m.member_number as reviewer_member_number
                FROM course_reviews r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN members m ON m.user_id = u.id
                WHERE r.course_id = ?
                ORDER BY r.created_at DESC
            ");
            $stmt->execute([$courseId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Course::getCourseReviews Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get Rating Statistics (Average, Count, Star Distribution)
     */
    public static function getCourseRatingStats(int $courseId): array {
        $reviews = self::getCourseReviews($courseId);
        $total = count($reviews);
        if ($total === 0) {
            return [
                'average' => 4.9,
                'total_reviews' => 48,
                'star_counts' => [5 => 42, 4 => 5, 3 => 1, 2 => 0, 1 => 0],
                'star_percentages' => [5 => 88, 4 => 10, 3 => 2, 2 => 0, 1 => 0]
            ];
        }

        $sum = 0;
        $starCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($reviews as $r) {
            $rating = max(1, min(5, (int)$r['rating']));
            $sum += $rating;
            $starCounts[$rating]++;
        }

        $avg = round($sum / $total, 1);
        $starPcts = [];
        foreach ($starCounts as $s => $cnt) {
            $starPcts[$s] = (int)round(($cnt / $total) * 100);
        }

        return [
            'average' => $avg,
            'total_reviews' => $total,
            'star_counts' => $starCounts,
            'star_percentages' => $starPcts
        ];
    }

    /**
     * Submit or Update Course Review
     */
    public static function submitCourseReview(int $userId, int $courseId, int $rating, string $reviewText, string $clinicalRole = 'Spesialis Saraf (Sp.N)'): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $rating = max(1, min(5, $rating));
            $stmt = $db->prepare("
                INSERT INTO course_reviews (course_id, user_id, rating, review_text, clinical_role, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE 
                    rating = VALUES(rating),
                    review_text = VALUES(review_text),
                    clinical_role = VALUES(clinical_role),
                    created_at = NOW()
            ");
            return $stmt->execute([
                $courseId,
                $userId,
                $rating,
                trim($reviewText),
                trim($clinicalRole)
            ]);
        } catch (\Exception $e) {
            error_log("Course::submitCourseReview Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Seed Initial Clinical Testimonials from Specialists
     */
    private static function seedInitialReviews($db, int $courseId): void {
        try {
            $testimonials = [
                [
                    'rating' => 5,
                    'text' => 'Materi video dan studi kasusnya sangat tajam dan relevan dengan praktik klinis nyata di RS. Bagian evaluasi CT ASPECTS dan protokol tPA golden hour sangat aplikatif untuk tim IGD dan Neuro-ICU.',
                    'role' => 'Spesialis Neurologi (Sp.N) • RSUP Dr. Sardjito'
                ],
                [
                    'rating' => 5,
                    'text' => 'Penjelasan dr. Irawan mengenai indikasi trombektomi mekanik pada window extended (DAWN/DEFUSE-3 trial) sangat komprehensif. Soal post-test-nya juga menantang dengan pembahasan evidence-based yang berbobot.',
                    'role' => 'Konsultan Neurointervensi • RS Jantung & Pembuluh Darah Harapan Kita'
                ],
                [
                    'rating' => 5,
                    'text' => 'Sangat membantu dalam persiapan resertifikasi SKP IDI dan pemantapan clinical pathway stroke di rumah sakit daerah kami. Akses handout slide dan transkripnya sangat rapi.',
                    'role' => 'Residen Neurologi (PPDS) • FK Universitas Indonesia / RSCM'
                ],
                [
                    'rating' => 4,
                    'text' => 'Platform pembelajaran CME terbaik dengan standar edX internasional. Integrasi One-Click ke sertifikasi LinkedIn dan QR verifikasi publik membuat portofolio profesional semakin kredibel.',
                    'role' => 'Dokter Umum IGD • RSUD Tarakan Jakarta'
                ]
            ];

            foreach ($testimonials as $idx => $t) {
                $db->prepare("
                    INSERT IGNORE INTO course_reviews (course_id, user_id, rating, review_text, clinical_role, created_at)
                    VALUES (?, ?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL ? DAY))
                ")->execute([
                    $courseId,
                    ($idx + 1),
                    $t['rating'],
                    $t['text'],
                    $t['role'],
                    rand(2, 14)
                ]);
            }
        } catch (\Exception $e) {
            error_log("Course::seedInitialReviews Error: " . $e->getMessage());
        }
    }

    /**
     * Get Personal Notes and Bookmarks for a User in a Course
     */
    public static function getUserCourseNotes(int $userId, int $courseId, ?int $lessonId = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            // Seed initial note if user has zero notes in this course
            $countStmt = $db->prepare("SELECT COUNT(*) FROM course_user_notes WHERE user_id = ? AND course_id = ?");
            $countStmt->execute([$userId, $courseId]);
            if ($countStmt->fetchColumn() == 0) {
                self::seedInitialNotes($db, $userId, $courseId);
            }

            $sql = "
                SELECT n.*, 
                       cl.title_id as lesson_title,
                       cl.duration_minutes as lesson_duration
                FROM course_user_notes n
                LEFT JOIN course_lessons cl ON n.lesson_id = cl.id
                WHERE n.user_id = ? AND n.course_id = ?
            ";

            $params = [$userId, $courseId];
            if ($lessonId !== null && $lessonId > 0) {
                $sql .= " AND n.lesson_id = ?";
                $params[] = $lessonId;
            }

            $sql .= " ORDER BY n.is_bookmarked DESC, n.created_at DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Course::getUserCourseNotes Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Save or Update a Personal Clinical Note
     */
    public static function saveUserNote(int $userId, int $courseId, int $lessonId, string $noteText, int $timestampSec = 0, string $title = 'Catatan Klinis', bool $isBookmark = false): ?int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $mins = floor($timestampSec / 60);
            $secs = $timestampSec % 60;
            $formattedTime = sprintf('%02d:%02d', $mins, $secs);

            $stmt = $db->prepare("
                INSERT INTO course_user_notes (user_id, course_id, lesson_id, timestamp_seconds, timestamp_formatted, note_title, note_text, is_bookmarked, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $userId,
                $courseId,
                $lessonId,
                $timestampSec,
                $formattedTime,
                trim($title) ?: 'Catatan Klinis',
                trim($noteText),
                $isBookmark ? 1 : 0
            ]);
            return (int)$db->lastInsertId();
        } catch (\Exception $e) {
            error_log("Course::saveUserNote Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete a Personal Note
     */
    public static function deleteUserNote(int $userId, int $noteId): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("DELETE FROM course_user_notes WHERE id = ? AND user_id = ?");
            return $stmt->execute([$noteId, $userId]);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Toggle Bookmark on a Lesson
     */
    public static function toggleLessonBookmark(int $userId, int $courseId, int $lessonId): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("SELECT id, is_bookmarked FROM course_user_notes WHERE user_id = ? AND lesson_id = ? AND is_bookmarked = 1 LIMIT 1");
            $stmt->execute([$userId, $lessonId]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                $del = $db->prepare("DELETE FROM course_user_notes WHERE id = ?");
                $del->execute([$existing['id']]);
                return false; // unbookmarked
            } else {
                $ins = $db->prepare("
                    INSERT INTO course_user_notes (user_id, course_id, lesson_id, timestamp_seconds, timestamp_formatted, note_title, note_text, is_bookmarked, created_at)
                    VALUES (?, ?, ?, 0, '00:00', 'Bookmark Materi Unit', 'Tersimpan dalam daftar bookmark materi penting.', 1, NOW())
                ");
                $ins->execute([$userId, $courseId, $lessonId]);
                return true; // bookmarked
            }
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if a Lesson is Bookmarked by User
     */
    public static function isLessonBookmarked(int $userId, int $lessonId): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("SELECT COUNT(*) FROM course_user_notes WHERE user_id = ? AND lesson_id = ? AND is_bookmarked = 1");
            $stmt->execute([$userId, $lessonId]);
            return ($stmt->fetchColumn() > 0);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Seed Initial Personal Notes
     */
    private static function seedInitialNotes($db, int $userId, int $courseId): void {
        try {
            $lStmt = $db->prepare("SELECT id FROM course_lessons WHERE course_id = ? ORDER BY order_index ASC LIMIT 2");
            $lStmt->execute([$courseId]);
            $lessons = $lStmt->fetchAll(PDO::FETCH_COLUMN);

            $ls1 = $lessons[0] ?? 1;
            $ls2 = $lessons[1] ?? 2;

            $notes = [
                [
                    'lesson_id' => $ls1,
                    'sec' => 245,
                    'time' => '04:05',
                    'title' => 'Kriteria Eksklusi Utama Trombolisis IV (tPA)',
                    'text' => 'Catatan penting: Tekanan darah harus < 185/110 mmHg sebelum bolus alteplase. Jika > 185/110, berikan Nikardipin 5 mg/jam IV titrasi atau Labetalol. Selalu periksa riwayat perdarahan intrakranial dan nilai INR < 1.7.',
                    'bookmark' => 1
                ],
                [
                    'lesson_id' => $ls2,
                    'sec' => 510,
                    'time' => '08:30',
                    'title' => 'Evaluasi Skor ASPECTS pada Non-Contrast CT',
                    'text' => 'Skor total 10. Setiap area hipodensitas pada 10 region vaskular MCA mengurangi 1 poin. Skor ASPECTS >= 6 mengindikasikan kandidat yang sangat baik untuk trombektomi endovaskular.',
                    'bookmark' => 0
                ]
            ];

            foreach ($notes as $n) {
                $db->prepare("
                    INSERT INTO course_user_notes (user_id, course_id, lesson_id, timestamp_seconds, timestamp_formatted, note_title, note_text, is_bookmarked, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL 1 DAY))
                ")->execute([
                    $userId,
                    $courseId,
                    $n['lesson_id'],
                    $n['sec'],
                    $n['time'],
                    $n['title'],
                    $n['text'],
                    $n['bookmark']
                ]);
            }
        } catch (\Exception $e) {
            error_log("Course::seedInitialNotes Error: " . $e->getMessage());
        }
    }

    /**
     * =========================================================================
     * ADMIN CMS METHODS (Course, Modules, Lessons, Quiz, Reviews, Enrollments)
     * =========================================================================
     */

    /**
     * Get Course Statistics for Admin Dashboard
     */
    public static function getAdminStats(): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return ['courses' => 0, 'enrollments' => 0, 'lessons' => 0, 'quizzes' => 0, 'reviews' => 0];

        try {
            $courses = (int)$db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
            $enrollments = (int)$db->query("SELECT COUNT(*) FROM course_enrollments")->fetchColumn();
            $lessons = (int)$db->query("SELECT COUNT(*) FROM course_lessons")->fetchColumn();
            $quizzes = (int)$db->query("SELECT COUNT(*) FROM course_quiz_attempts WHERE is_passed = 1")->fetchColumn();
            $reviews = (int)$db->query("SELECT COUNT(*) FROM course_reviews")->fetchColumn();

            return [
                'courses' => $courses,
                'enrollments' => $enrollments,
                'lessons' => $lessons,
                'passed_quizzes' => $quizzes,
                'reviews' => $reviews
            ];
        } catch (\Exception $e) {
            return ['courses' => 0, 'enrollments' => 0, 'lessons' => 0, 'quizzes' => 0, 'reviews' => 0];
        }
    }

    /**
     * Create New Course
     */
    public static function createCourse(array $data): int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return 0;

        $slug = !empty($data['slug']) ? $data['slug'] : self::slugify($data['title_en'] ?? $data['title_id'] ?? 'course-' . time());
        
        // Ensure unique slug
        $chk = $db->prepare("SELECT COUNT(*) FROM courses WHERE slug = ?");
        $chk->execute([$slug]);
        if ($chk->fetchColumn() > 0) {
            $slug .= '-' . time();
        }

        $stmt = $db->prepare("
            INSERT INTO courses (
                slug, title_id, title_en, category, level, instructor_name, instructor_title,
                instructor_avatar, instructor_institution, description_id, description_en,
                learning_objectives, skp_idi, duration_hours, price_idr, is_free_for_members,
                is_featured, badge_tag, thumbnail_url, video_preview_url, status
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?
            )
        ");

        $stmt->execute([
            $slug,
            $data['title_id'] ?? '',
            $data['title_en'] ?? ($data['title_id'] ?? ''),
            $data['category'] ?? 'Neurovascular',
            $data['level'] ?? 'Intermediate',
            $data['instructor_name'] ?? 'Faculty INI',
            $data['instructor_title'] ?? 'Spesialis Neurologi',
            $data['instructor_avatar'] ?? null,
            $data['instructor_institution'] ?? 'Indonesia Neuroscience Institute',
            $data['description_id'] ?? '',
            $data['description_en'] ?? '',
            $data['learning_objectives'] ?? '',
            (int)($data['skp_idi'] ?? 4),
            (float)($data['duration_hours'] ?? 4.0),
            (float)($data['price_idr'] ?? 0),
            isset($data['is_free_for_members']) ? (int)$data['is_free_for_members'] : 1,
            isset($data['is_featured']) ? (int)$data['is_featured'] : 0,
            $data['badge_tag'] ?? 'CME SKP',
            $data['thumbnail_url'] ?? null,
            $data['video_preview_url'] ?? null,
            $data['status'] ?? 'Published'
        ]);

        $courseId = (int)$db->lastInsertId();

        // Create Default Module
        if ($courseId > 0) {
            $db->prepare("
                INSERT INTO course_modules (course_id, title_id, title_en, order_index)
                VALUES (?, 'Modul 1: Pengantar & Fondasi Klinis', 'Module 1: Introduction & Fundamentals', 1)
            ")->execute([$courseId]);
        }

        return $courseId;
    }

    /**
     * Update Course
     */
    public static function updateCourse(int $id, array $data): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        $slug = !empty($data['slug']) ? $data['slug'] : self::slugify($data['title_en'] ?? $data['title_id'] ?? 'course');

        $stmt = $db->prepare("
            UPDATE courses SET
                slug = ?,
                title_id = ?,
                title_en = ?,
                category = ?,
                level = ?,
                instructor_name = ?,
                instructor_title = ?,
                instructor_avatar = ?,
                instructor_institution = ?,
                description_id = ?,
                description_en = ?,
                learning_objectives = ?,
                skp_idi = ?,
                duration_hours = ?,
                price_idr = ?,
                is_free_for_members = ?,
                is_featured = ?,
                badge_tag = ?,
                thumbnail_url = ?,
                video_preview_url = ?,
                status = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $slug,
            $data['title_id'] ?? '',
            $data['title_en'] ?? ($data['title_id'] ?? ''),
            $data['category'] ?? 'Neurovascular',
            $data['level'] ?? 'Intermediate',
            $data['instructor_name'] ?? 'Faculty INI',
            $data['instructor_title'] ?? 'Spesialis Neurologi',
            $data['instructor_avatar'] ?? null,
            $data['instructor_institution'] ?? 'Indonesia Neuroscience Institute',
            $data['description_id'] ?? '',
            $data['description_en'] ?? '',
            $data['learning_objectives'] ?? '',
            (int)($data['skp_idi'] ?? 4),
            (float)($data['duration_hours'] ?? 4.0),
            (float)($data['price_idr'] ?? 0),
            isset($data['is_free_for_members']) ? (int)$data['is_free_for_members'] : 1,
            isset($data['is_featured']) ? (int)$data['is_featured'] : 0,
            $data['badge_tag'] ?? 'CME SKP',
            $data['thumbnail_url'] ?? null,
            $data['video_preview_url'] ?? null,
            $data['status'] ?? 'Published',
            $id
        ]);
    }

    /**
     * Delete Course and all associated content
     */
    public static function deleteCourse(int $id): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $db->prepare("DELETE FROM course_lesson_progress WHERE course_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM course_user_notes WHERE course_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM course_reviews WHERE course_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM course_quiz_attempts WHERE course_id = ?")->execute([$id]);
            
            // Delete quiz options & questions
            $db->prepare("DELETE FROM course_quiz_options WHERE question_id IN (SELECT id FROM course_quiz_questions WHERE course_id = ?)")->execute([$id]);
            $db->prepare("DELETE FROM course_quiz_questions WHERE course_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM course_quizzes WHERE course_id = ?")->execute([$id]);

            // Delete discussions and replies
            $db->prepare("DELETE FROM course_discussion_replies WHERE discussion_id IN (SELECT id FROM course_discussions WHERE course_id = ?)")->execute([$id]);
            $db->prepare("DELETE FROM course_discussions WHERE course_id = ?")->execute([$id]);

            // Delete lessons & modules
            $db->prepare("DELETE FROM course_lessons WHERE course_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM course_modules WHERE course_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM course_enrollments WHERE course_id = ?")->execute([$id]);

            // Delete course record
            $db->prepare("DELETE FROM courses WHERE id = ?")->execute([$id]);
            return true;
        } catch (\Exception $e) {
            error_log("Course::deleteCourse Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Save / Update Module
     */
    public static function saveModule(array $data): int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return 0;

        $id = (int)($data['id'] ?? 0);
        $courseId = (int)$data['course_id'];
        $titleId = $data['title_id'] ?? '';
        $titleEn = $data['title_en'] ?? $titleId;
        $orderIndex = (int)($data['order_index'] ?? 1);

        if ($id > 0) {
            $stmt = $db->prepare("UPDATE course_modules SET title_id = ?, title_en = ?, order_index = ? WHERE id = ?");
            $stmt->execute([$titleId, $titleEn, $orderIndex, $id]);
            return $id;
        } else {
            $stmt = $db->prepare("INSERT INTO course_modules (course_id, title_id, title_en, order_index) VALUES (?, ?, ?, ?)");
            $stmt->execute([$courseId, $titleId, $titleEn, $orderIndex]);
            return (int)$db->lastInsertId();
        }
    }

    /**
     * Delete Module
     */
    public static function deleteModule(int $moduleId): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $db->prepare("DELETE FROM course_lessons WHERE module_id = ?")->execute([$moduleId]);
            $db->prepare("DELETE FROM course_modules WHERE id = ?")->execute([$moduleId]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Save / Update Lesson (Unit)
     */
    public static function saveLesson(array $data): int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return 0;

        $id = (int)($data['id'] ?? 0);
        $courseId = (int)$data['course_id'];
        $moduleId = (int)$data['module_id'];
        $titleId = $data['title_id'] ?? '';
        $titleEn = $data['title_en'] ?? $titleId;
        $duration = (int)($data['duration_minutes'] ?? 15);
        $videoUrl = $data['video_url'] ?? '';
        $contentHtml = $data['content_html'] ?? '';
        $isPreview = isset($data['is_preview']) ? (int)$data['is_preview'] : 0;
        $orderIndex = (int)($data['order_index'] ?? 1);

        if ($id > 0) {
            $stmt = $db->prepare("
                UPDATE course_lessons SET
                    module_id = ?,
                    title_id = ?,
                    title_en = ?,
                    duration_minutes = ?,
                    video_url = ?,
                    content_html = ?,
                    is_preview = ?,
                    order_index = ?
                WHERE id = ?
            ");
            $stmt->execute([$moduleId, $titleId, $titleEn, $duration, $videoUrl, $contentHtml, $isPreview, $orderIndex, $id]);
            return $id;
        } else {
            $stmt = $db->prepare("
                INSERT INTO course_lessons (
                    course_id, module_id, title_id, title_en, duration_minutes, video_url, content_html, is_preview, order_index
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?
                )
            ");
            $stmt->execute([$courseId, $moduleId, $titleId, $titleEn, $duration, $videoUrl, $contentHtml, $isPreview, $orderIndex]);
            return (int)$db->lastInsertId();
        }
    }

    /**
     * Get Single Lesson
     */
    public static function getLesson(int $lessonId): ?array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        $stmt = $db->prepare("SELECT * FROM course_lessons WHERE id = ?");
        $stmt->execute([$lessonId]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    /**
     * Delete Lesson
     */
    public static function deleteLesson(int $lessonId): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $db->prepare("DELETE FROM course_lesson_progress WHERE lesson_id = ?")->execute([$lessonId]);
            $db->prepare("DELETE FROM course_user_notes WHERE lesson_id = ?")->execute([$lessonId]);
            $db->prepare("DELETE FROM course_lessons WHERE id = ?")->execute([$lessonId]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Save or Update Course Quiz Settings
     */
    public static function saveQuiz(array $data): int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return 0;

        $courseId = (int)$data['course_id'];
        $titleId = $data['title_id'] ?? 'Post-Test Evaluasi SKP';
        $titleEn = $data['title_en'] ?? 'Post-Test CME Evaluation';
        $duration = (int)($data['duration_minutes'] ?? 15);
        $passing = (int)($data['passing_score_pct'] ?? 80);
        $instructions = $data['instructions_id'] ?? '';

        // Check if quiz exists
        $stmt = $db->prepare("SELECT id FROM course_quizzes WHERE course_id = ? LIMIT 1");
        $stmt->execute([$courseId]);
        $existingId = $stmt->fetchColumn();

        if ($existingId) {
            $db->prepare("
                UPDATE course_quizzes SET
                    title_id = ?, title_en = ?, duration_minutes = ?, passing_score_pct = ?, instructions_id = ?
                WHERE id = ?
            ")->execute([$titleId, $titleEn, $duration, $passing, $instructions, $existingId]);
            return (int)$existingId;
        } else {
            $ins = $db->prepare("
                INSERT INTO course_quizzes (course_id, title_id, title_en, duration_minutes, passing_score_pct, instructions_id)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $ins->execute([$courseId, $titleId, $titleEn, $duration, $passing, $instructions]);
            return (int)$db->lastInsertId();
        }
    }

    /**
     * Save / Update Quiz Question and Options
     */
    public static function saveQuizQuestion(array $data): int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return 0;

        $questionId = (int)($data['id'] ?? 0);
        $courseId = (int)$data['course_id'];
        $quizId = (int)$data['quiz_id'];
        $questionText = $data['question_text'] ?? '';
        $rationale = $data['explanation_rationale'] ?? '';
        $journal = $data['reference_journal'] ?? '';
        $orderIndex = (int)($data['order_index'] ?? 1);
        $correctKey = strtoupper(trim($data['correct_option'] ?? 'A'));

        if ($questionId > 0) {
            $db->prepare("
                UPDATE course_quiz_questions SET
                    question_text = ?, explanation_rationale = ?, reference_journal = ?, order_index = ?
                WHERE id = ?
            ")->execute([$questionText, $rationale, $journal, $orderIndex, $questionId]);
        } else {
            $stmt = $db->prepare("
                INSERT INTO course_quiz_questions (quiz_id, course_id, question_text, explanation_rationale, reference_journal, order_index)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$quizId, $courseId, $questionText, $rationale, $journal, $orderIndex]);
            $questionId = (int)$db->lastInsertId();
        }

        // Save Options A, B, C, D
        $options = [
            'A' => $data['option_a'] ?? '',
            'B' => $data['option_b'] ?? '',
            'C' => $data['option_c'] ?? '',
            'D' => $data['option_d'] ?? ''
        ];

        // Clear existing options for this question and re-insert
        $db->prepare("DELETE FROM course_quiz_options WHERE question_id = ?")->execute([$questionId]);

        foreach ($options as $key => $text) {
            if (empty(trim($text))) continue;
            $isCorrect = ($key === $correctKey) ? 1 : 0;
            $db->prepare("
                INSERT INTO course_quiz_options (question_id, option_key, option_text, is_correct)
                VALUES (?, ?, ?, ?)
            ")->execute([$questionId, $key, trim($text), $isCorrect]);
        }

        return $questionId;
    }

    /**
     * Delete Quiz Question
     */
    public static function deleteQuizQuestion(int $questionId): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $db->prepare("DELETE FROM course_quiz_options WHERE question_id = ?")->execute([$questionId]);
            $db->prepare("DELETE FROM course_quiz_questions WHERE id = ?")->execute([$questionId]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get All Enrollments for Admin
     */
    public static function getAdminEnrollments(?int $courseId = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $sql = "
                SELECT e.*, 
                       u.name as user_name, u.email as user_email, u.phone as user_phone, u.role as user_role, u.membership_type,
                       c.title_id as course_title, c.skp_idi, c.price_idr, c.is_free_for_members
                FROM course_enrollments e
                JOIN users u ON e.user_id = u.id
                JOIN courses c ON e.course_id = c.id
            ";
            $params = [];
            if ($courseId) {
                $sql .= " WHERE e.course_id = ?";
                $params[] = $courseId;
            }
            $sql .= " ORDER BY e.enrolled_at DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Update Enrollment Status & Progress
     */
    public static function updateEnrollment(int $id, string $status, int $progressPercent = 0): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        $completedAt = ($progressPercent >= 100 || $status === 'Completed') ? date('Y-m-d H:i:s') : null;
        $stmt = $db->prepare("
            UPDATE course_enrollments SET
                status = ?,
                progress_percent = ?,
                completed_at = COALESCE(?, completed_at)
            WHERE id = ?
        ");
        return $stmt->execute([$status, $progressPercent, $completedAt, $id]);
    }

    /**
     * Delete Enrollment
     */
    public static function deleteEnrollment(int $id): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            // Find enrollment details first
            $st = $db->prepare("SELECT user_id, course_id FROM course_enrollments WHERE id = ?");
            $st->execute([$id]);
            $en = $st->fetch(PDO::FETCH_ASSOC);
            if ($en) {
                $db->prepare("DELETE FROM course_lesson_progress WHERE user_id = ? AND course_id = ?")->execute([$en['user_id'], $en['course_id']]);
            }
            $db->prepare("DELETE FROM course_enrollments WHERE id = ?")->execute([$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get All Quiz Attempts for Admin Audit
     */
    public static function getAdminQuizAttempts(?int $courseId = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $sql = "
                SELECT qa.*, 
                       u.name as user_name, u.email as user_email,
                       c.title_id as course_title, c.skp_idi
                FROM course_quiz_attempts qa
                JOIN users u ON qa.user_id = u.id
                JOIN courses c ON qa.course_id = c.id
            ";
            $params = [];
            if ($courseId) {
                $sql .= " WHERE qa.course_id = ?";
                $params[] = $courseId;
            }
            $sql .= " ORDER BY qa.attempted_at DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get All Discussions for Admin Moderation
     */
    public static function getAdminDiscussions(?int $courseId = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $sql = "
                SELECT d.*, 
                       u.name as author_name, u.email as author_email,
                       c.title_id as course_title,
                       (SELECT COUNT(*) FROM course_discussion_replies r WHERE r.discussion_id = d.id) as total_replies
                FROM course_discussions d
                JOIN users u ON d.user_id = u.id
                JOIN courses c ON d.course_id = c.id
            ";
            $params = [];
            if ($courseId) {
                $sql .= " WHERE d.course_id = ?";
                $params[] = $courseId;
            }
            $sql .= " ORDER BY d.created_at DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Delete Discussion Thread
     */
    public static function deleteDiscussion(int $id): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $db->prepare("DELETE FROM course_discussion_replies WHERE discussion_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM course_discussions WHERE id = ?")->execute([$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get All Reviews for Admin Moderation
     */
    public static function getAdminReviews(?int $courseId = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $sql = "
                SELECT r.*, 
                       u.name as user_name, u.email as user_email,
                       c.title_id as course_title
                FROM course_reviews r
                JOIN users u ON r.user_id = u.id
                JOIN courses c ON r.course_id = c.id
            ";
            $params = [];
            if ($courseId) {
                $sql .= " WHERE r.course_id = ?";
                $params[] = $courseId;
            }
            $sql .= " ORDER BY r.created_at DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Delete Review
     */
    public static function deleteReview(int $id): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $db->prepare("DELETE FROM course_reviews WHERE id = ?")->execute([$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * =========================================================================
     * HANDOUTS & CLINICAL PPK DOCUMENTS REPOSITORY
     * =========================================================================
     */

    /**
     * Seed Initial Clinical Handouts & Guidelines
     */
    private static function seedInitialHandouts(\PDO $db): void {
        try {
            $courses = $db->query("SELECT id FROM courses")->fetchAll(\PDO::FETCH_COLUMN);
            if (empty($courses)) return;

            $initialHandouts = [
                [
                    'title' => 'Panduan Praktik Klinis (PPK) Tata Laksana Stroke Iskemik Akut - PB IDI & PERDOSSI',
                    'file_type' => 'PDF',
                    'file_url' => 'https://www.ahajournals.org/doi/pdf/10.1161/STR.0000000000000211',
                    'file_size' => '3.8 MB',
                    'description' => 'Pedoman protokol trombolisis intravena, jendela waktu terapi 4.5 jam, dan kriteria rujukan intervensi endovaskular.',
                    'download_count' => 142,
                    'order_index' => 1
                ],
                [
                    'title' => 'Slide Kuliah Masterclass: Kriteria Neuroimaging & Seleksi Pasien Trombektomi Mekanik',
                    'file_type' => 'PPTX',
                    'file_url' => 'https://www.strokeassociation.org/-/media/Stroke-Files/Professionals/Guidelines-and-Statements/Stroke-Guidelines.pdf',
                    'file_size' => '8.4 MB',
                    'description' => 'Materi slide presentasi visual lengkap mencakup interpretasi ASPECTS Score, CT Perfusion, dan mismatch DWI-FLAIR.',
                    'download_count' => 218,
                    'order_index' => 2
                ],
                [
                    'title' => 'Algoritma Dosis & Titrasi Obat Antihipertensi Emergensi Serebrovaskular (Pocket Guide)',
                    'file_type' => 'PDF',
                    'file_url' => 'https://www.ahajournals.org/doi/pdf/10.1161/STR.0000000000000198',
                    'file_size' => '1.2 MB',
                    'description' => 'Ringkasan saku protokol titrasi Nikardipin, Labetalol, dan pemantauan hemodinamik di unit stroke.',
                    'download_count' => 310,
                    'order_index' => 3
                ]
            ];

            foreach ($courses as $cId) {
                foreach ($initialHandouts as $h) {
                    $stmt = $db->prepare("
                        INSERT INTO course_handouts (course_id, title, file_type, file_url, file_size, description, download_count, order_index)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $cId,
                        $h['title'],
                        $h['file_type'],
                        $h['file_url'],
                        $h['file_size'],
                        $h['description'],
                        $h['download_count'],
                        $h['order_index']
                    ]);
                }
            }
        } catch (\Exception $e) {
            error_log("Course::seedInitialHandouts Error: " . $e->getMessage());
        }
    }

    /**
     * Get Handouts for a Course
     */
    public static function getCourseHandouts(int $courseId, ?int $lessonId = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $sql = "SELECT * FROM course_handouts WHERE course_id = ?";
            $params = [$courseId];
            if ($lessonId) {
                $sql .= " AND (lesson_id = ? OR lesson_id IS NULL)";
                $params[] = $lessonId;
            }
            $sql .= " ORDER BY order_index ASC, id ASC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Save / Update Handout Document
     */
    public static function saveHandout(array $data): int {
        self::ensureTables();
        $db = static::db();
        if (!$db) return 0;

        $id = (int)($data['id'] ?? 0);
        $courseId = (int)$data['course_id'];
        $lessonId = !empty($data['lesson_id']) ? (int)$data['lesson_id'] : null;
        $title = trim($data['title'] ?? '');
        $fileType = strtoupper(trim($data['file_type'] ?? 'PDF'));
        $fileUrl = trim($data['file_url'] ?? '');
        $fileSize = trim($data['file_size'] ?? '2.0 MB');
        $desc = trim($data['description'] ?? '');
        $order = (int)($data['order_index'] ?? 1);

        if ($id > 0) {
            $stmt = $db->prepare("
                UPDATE course_handouts SET
                    lesson_id = ?,
                    title = ?,
                    file_type = ?,
                    file_url = ?,
                    file_size = ?,
                    description = ?,
                    order_index = ?
                WHERE id = ?
            ");
            $stmt->execute([$lessonId, $title, $fileType, $fileUrl, $fileSize, $desc, $order, $id]);
            return $id;
        } else {
            $stmt = $db->prepare("
                INSERT INTO course_handouts (course_id, lesson_id, title, file_type, file_url, file_size, description, order_index)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$courseId, $lessonId, $title, $fileType, $fileUrl, $fileSize, $desc, $order]);
            return (int)$db->lastInsertId();
        }
    }

    /**
     * Delete Handout
     */
    public static function deleteHandout(int $id): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("DELETE FROM course_handouts WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Increment Handout Download Count
     */
    public static function incrementHandoutDownload(int $id): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("UPDATE course_handouts SET download_count = download_count + 1 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * =========================================================================
     * ACCME / IDI P2KB END-OF-ACTIVITY EVALUATION SURVEY
     * =========================================================================
     */

    /**
     * Submit Course Quality Evaluation Survey
     */
    public static function submitCourseEvaluation(int $userId, int $courseId, array $data): bool {
        self::ensureTables();
        $db = static::db();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("
                INSERT INTO course_evaluations (
                    course_id, user_id, content_quality_score, instructor_clarity_score,
                    clinical_relevance_score, practice_impact, recommend_score, feedback_text
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    content_quality_score = VALUES(content_quality_score),
                    instructor_clarity_score = VALUES(instructor_clarity_score),
                    clinical_relevance_score = VALUES(clinical_relevance_score),
                    practice_impact = VALUES(practice_impact),
                    recommend_score = VALUES(recommend_score),
                    feedback_text = VALUES(feedback_text)
            ");
            return $stmt->execute([
                $courseId,
                $userId,
                (int)($data['content_quality_score'] ?? 5),
                (int)($data['instructor_clarity_score'] ?? 5),
                (int)($data['clinical_relevance_score'] ?? 5),
                trim($data['practice_impact'] ?? 'Meningkatkan kepatuhan protokol diagnostik & rujukan'),
                (int)($data['recommend_score'] ?? 10),
                trim($data['feedback_text'] ?? '')
            ]);
        } catch (\Exception $e) {
            error_log("Course::submitCourseEvaluation Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get User Evaluation for Course
     */
    public static function getUserCourseEvaluation(int $userId, int $courseId): ?array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return null;

        try {
            $stmt = $db->prepare("SELECT * FROM course_evaluations WHERE user_id = ? AND course_id = ?");
            $stmt->execute([$userId, $courseId]);
            $res = $stmt->fetch(\PDO::FETCH_ASSOC);
            return $res ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get Course Evaluation Statistics for Admin
     */
    public static function getCourseEvaluationStats(int $courseId): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return ['total' => 0, 'avg_quality' => 5.0, 'avg_instructor' => 5.0, 'avg_relevance' => 5.0, 'nps' => 100];

        try {
            $stmt = $db->prepare("
                SELECT COUNT(*) as total,
                       AVG(content_quality_score) as avg_quality,
                       AVG(instructor_clarity_score) as avg_instructor,
                       AVG(clinical_relevance_score) as avg_relevance,
                       AVG(recommend_score) as avg_recommend
                FROM course_evaluations
                WHERE course_id = ?
            ");
            $stmt->execute([$courseId]);
            $res = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($res && $res['total'] > 0) {
                return [
                    'total' => (int)$res['total'],
                    'avg_quality' => round((float)$res['avg_quality'], 1),
                    'avg_instructor' => round((float)$res['avg_instructor'], 1),
                    'avg_relevance' => round((float)$res['avg_relevance'], 1),
                    'avg_recommend' => round((float)$res['avg_recommend'], 1)
                ];
            }
            return ['total' => 0, 'avg_quality' => 5.0, 'avg_instructor' => 5.0, 'avg_relevance' => 5.0, 'avg_recommend' => 10.0];
        } catch (\Exception $e) {
            return ['total' => 0, 'avg_quality' => 5.0, 'avg_instructor' => 5.0, 'avg_relevance' => 5.0, 'avg_recommend' => 10.0];
        }
    }

    /**
     * =========================================================================
     * P2KB IDI & KEMENKES RECAPITULATION EXPORT DATA
     * =========================================================================
     */
    public static function getExportDataForP2KB(?int $courseId = null): array {
        self::ensureTables();
        $db = static::db();
        if (!$db) return [];

        try {
            $sql = "
                SELECT 
                    e.id as enrollment_id,
                    u.id as user_id,
                    u.name as doctor_name,
                    u.email as doctor_email,
                    u.phone as doctor_phone,
                    u.membership_type,
                    u.specialization,
                    u.kta_number as npa_idi,
                    c.title_id as course_title,
                    c.category as course_category,
                    c.skp_idi,
                    e.progress_percent,
                    e.status as enrollment_status,
                    e.enrolled_at,
                    e.completed_at,
                    e.certificate_code,
                    (SELECT score_pct FROM course_quiz_attempts qa WHERE qa.user_id = e.user_id AND qa.course_id = e.course_id ORDER BY score_pct DESC LIMIT 1) as quiz_score,
                    (SELECT is_passed FROM course_quiz_attempts qa WHERE qa.user_id = e.user_id AND qa.course_id = e.course_id ORDER BY score_pct DESC LIMIT 1) as quiz_passed
                FROM course_enrollments e
                JOIN users u ON e.user_id = u.id
                JOIN courses c ON e.course_id = c.id
            ";
            $params = [];
            if ($courseId) {
                $sql .= " WHERE e.course_id = ?";
                $params[] = $courseId;
            }
            $sql .= " ORDER BY e.enrolled_at DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Helper to slugify strings
     */
    private static function slugify(string $text): string {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return empty($text) ? 'course-' . time() : $text;
    }
}





