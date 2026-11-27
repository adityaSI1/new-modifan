-- ==========================================================
-- INDONESIA NEUROSCIENCE INSTITUTE (INI)
-- Official Website & Membership Information System Database
-- Target Engine: MySQL / MariaDB (XAMPP Default)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `ini_website` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ini_website`;

-- 1. Roles Table
CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `slug` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Super Administrator', 'admin', 'Full system access, all masters management'),
(2, 'Sekretaris', 'sekretaris', 'Secretariat: manage articles, verify members, issue certificates'),
(3, 'Member', 'member', 'Active verified member: access portal, card, certificates'),
(4, 'Non-Member', 'non-member', 'Public/registered user: apply for membership, make payments')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `slug`=VALUES(`slug`), `description`=VALUES(`description`);

-- 2. Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(191) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role_id` INT NOT NULL DEFAULT 4,
    `avatar` VARCHAR(255) NULL,
    `institution` VARCHAR(150) NULL,
    `phone` VARCHAR(30) NULL,
    `status` ENUM('active', 'pending', 'suspended') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Navigation Menus Table (Master Menu)
CREATE TABLE IF NOT EXISTS `menus` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title_en` VARCHAR(100) NOT NULL,
    `title_id` VARCHAR(100) NOT NULL,
    `url` VARCHAR(255) NOT NULL,
    `parent_id` INT NULL DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `target` VARCHAR(20) NOT NULL DEFAULT '_self',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Categories Table (Master Kategori)
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name_en` VARCHAR(100) NOT NULL,
    `name_id` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `type` ENUM('article', 'event', 'program') NOT NULL DEFAULT 'article',
    `description` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Membership Types Table (Master Paket)
CREATE TABLE IF NOT EXISTS `membership_types` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name_en` VARCHAR(100) NOT NULL,
    `name_id` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `annual_fee_idr` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `annual_fee_usd` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    `description_en` TEXT NULL,
    `description_id` TEXT NULL,
    `benefits_en` TEXT NULL,
    `benefits_id` TEXT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Members Profile Table
CREATE TABLE IF NOT EXISTS `members` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    `member_number` VARCHAR(50) NOT NULL UNIQUE,
    `full_name` VARCHAR(150) NOT NULL,
    `academic_title` VARCHAR(100) NULL,
    `gender` ENUM('Male', 'Female', 'Other') DEFAULT 'Female',
    `date_of_birth` DATE NULL,
    `nationality` VARCHAR(100) DEFAULT 'Indonesian',
    `phone` VARCHAR(30) NULL,
    `institution` VARCHAR(150) NULL,
    `department` VARCHAR(150) NULL,
    `position` VARCHAR(100) NULL,
    `highest_education` VARCHAR(100) NULL,
    `field_of_expertise` VARCHAR(150) NULL,
    `neuroscience_interest` TEXT NULL,
    `short_bio` TEXT NULL,
    `orcid` VARCHAR(50) NULL,
    `google_scholar` VARCHAR(255) NULL,
    `linkedin` VARCHAR(255) NULL,
    `qr_code_hash` VARCHAR(100) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Memberships Period Records
CREATE TABLE IF NOT EXISTS `memberships` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `member_id` INT NOT NULL,
    `membership_type_id` INT NOT NULL,
    `start_date` DATE NOT NULL,
    `expiry_date` DATE NOT NULL,
    `status` ENUM('Active', 'Pending', 'Expiring Soon', 'Expired', 'Suspended') DEFAULT 'Active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`membership_type_id`) REFERENCES `membership_types`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Payments Table (Modul Pembayaran & QRIS)
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_no` VARCHAR(50) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `membership_type_id` INT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `payment_method` VARCHAR(50) NOT NULL DEFAULT 'QRIS',
    `qr_code_data` TEXT NULL,
    `proof_file` VARCHAR(255) NULL,
    `description` VARCHAR(255) NOT NULL,
    `status` ENUM('Pending', 'Paid', 'Verified', 'Rejected') DEFAULT 'Pending',
    `paid_at` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Events Table
CREATE TABLE IF NOT EXISTS `events` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title_en` VARCHAR(255) NOT NULL,
    `title_id` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `category` VARCHAR(100) NOT NULL DEFAULT 'Conference',
    `mode` ENUM('Online', 'Onsite', 'Hybrid') NOT NULL DEFAULT 'Hybrid',
    `event_date` DATE NOT NULL,
    `event_time` VARCHAR(50) DEFAULT '09:00 - 16:00 WIB',
    `location` VARCHAR(150) NOT NULL,
    `venue` VARCHAR(255) NULL,
    `fee_member` DECIMAL(12,2) DEFAULT 0.00,
    `fee_regular` DECIMAL(12,2) DEFAULT 0.00,
    `speakers` VARCHAR(255) NULL,
    `description_en` TEXT NULL,
    `description_id` TEXT NULL,
    `image` VARCHAR(255) NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `status` ENUM('Upcoming', 'Past', 'Cancelled') DEFAULT 'Upcoming',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Certificates Table (Modul Sertifikat)
CREATE TABLE IF NOT EXISTS `certificates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `certificate_number` VARCHAR(100) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `member_id` INT NULL,
    `event_id` INT NULL,
    `title_en` VARCHAR(255) NOT NULL,
    `title_id` VARCHAR(255) NOT NULL,
    `recipient_name` VARCHAR(150) NOT NULL,
    `recipient_title` VARCHAR(100) NULL,
    `issue_date` DATE NOT NULL,
    `cme_points` INT DEFAULT 0,
    `verify_code` VARCHAR(100) NOT NULL UNIQUE,
    `qr_verification_url` VARCHAR(255) NULL,
    `status` ENUM('Valid', 'Revoked') DEFAULT 'Valid',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. News / Articles Table (Master Artikel)
CREATE TABLE IF NOT EXISTS `news` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT NULL,
    `title_en` VARCHAR(255) NOT NULL,
    `title_id` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `category` VARCHAR(100) NOT NULL DEFAULT 'RESEARCH',
    `publish_date` DATE NOT NULL,
    `author` VARCHAR(100) DEFAULT 'INI Editorial Team',
    `excerpt_en` TEXT NULL,
    `excerpt_id` TEXT NULL,
    `content_en` LONGTEXT NULL,
    `content_id` LONGTEXT NULL,
    `image` VARCHAR(255) NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `status` ENUM('published', 'draft') DEFAULT 'published',
    `views` INT DEFAULT 120,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11b. Official Letters Table (Tata Kelola & Legalitas Digital)
CREATE TABLE IF NOT EXISTS `official_letters` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `letter_number` VARCHAR(100) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `member_id` INT NULL,
    `letter_type` VARCHAR(50) NOT NULL DEFAULT 'good_standing',
    `title_id` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) NOT NULL,
    `recipient_name` VARCHAR(150) NOT NULL,
    `recipient_institution` VARCHAR(255) NULL,
    `purpose` TEXT NOT NULL,
    `body_content` LONGTEXT NULL,
    `issue_date` DATE NOT NULL,
    `valid_until` DATE NULL,
    `verify_code` VARCHAR(100) NOT NULL UNIQUE,
    `signatory_name` VARCHAR(150) NOT NULL DEFAULT 'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D',
    `signatory_title` VARCHAR(150) NOT NULL DEFAULT 'President of Indonesia Neuroscience Institute (INI)',
    `status` ENUM('Active', 'Pending', 'Revoked', 'Expired') DEFAULT 'Active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Programs Table
CREATE TABLE IF NOT EXISTS `programs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title_en` VARCHAR(150) NOT NULL,
    `title_id` VARCHAR(150) NOT NULL,
    `category` VARCHAR(100) NOT NULL DEFAULT 'Education',
    `subtitle_en` VARCHAR(255) NULL,
    `subtitle_id` VARCHAR(255) NULL,
    `description_en` TEXT NULL,
    `description_id` TEXT NULL,
    `is_flagship` TINYINT(1) DEFAULT 0,
    `image` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Publications Table
CREATE TABLE IF NOT EXISTS `publications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title_en` VARCHAR(255) NOT NULL,
    `title_id` VARCHAR(255) NOT NULL,
    `journal_name` VARCHAR(150) DEFAULT 'Journal of Neuroscience in Indonesia',
    `volume_issue` VARCHAR(50) DEFAULT 'Vol. 5, No. 1, January 2025',
    `authors` VARCHAR(255) NOT NULL,
    `abstract_en` TEXT NULL,
    `abstract_id` TEXT NULL,
    `views_count` INT DEFAULT 2458,
    `pdf_file` VARCHAR(255) NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `publish_date` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 14. Contact Messages Table
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `institution` VARCHAR(150) NULL,
    `subject` VARCHAR(150) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('New', 'Read', 'Replied') DEFAULT 'New',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================================
-- SEED DATA
-- ==========================================================

-- Master Categories
INSERT INTO `categories` (`id`, `name_en`, `name_id`, `slug`, `type`, `description`) VALUES
(1, 'Research & Innovations', 'Riset & Inovasi', 'research', 'article', 'Cutting-edge neuroscience and brain discoveries in Indonesia'),
(2, 'Clinical Practice', 'Praktik Klinis', 'clinical', 'article', 'Case studies, neurology practices, and therapy breakthroughs'),
(3, 'Community & Health', 'Komunitas & Kesehatan', 'community', 'article', 'Public health outreach, brain health screenings, and awareness'),
(4, 'Education & CME', 'Edukasi & SKP', 'education', 'article', 'Continuous medical education, symposiums, and training'),
(5, 'Partnership', 'Kemitraan', 'partnership', 'article', 'Global and regional international research collaborations')
ON DUPLICATE KEY UPDATE `name_en`=VALUES(`name_en`), `name_id`=VALUES(`name_id`);

-- Master Menus (Front-End Navigation)
INSERT INTO `menus` (`id`, `title_en`, `title_id`, `url`, `parent_id`, `sort_order`, `is_active`) VALUES
(1, 'Home', 'Beranda', 'index.php', NULL, 1, 1),
(2, 'About INI', 'Tentang INI', 'about.php', NULL, 2, 1),
(3, 'Leadership', 'Pimpinan', 'leadership.php', NULL, 3, 1),
(4, 'Membership', 'Keanggotaan', 'membership.php', NULL, 4, 1),
(5, 'Events & Meetings', 'Kegiatan & Pertemuan', 'events.php', NULL, 5, 1),
(6, 'Science & Education', 'Sains & Edukasi', 'science-education.php', NULL, 6, 1),
(7, 'News & Media', 'Berita & Media', 'news-media.php', NULL, 7, 1),
(8, 'Contact', 'Kontak', 'contact.php', NULL, 8, 1)
ON DUPLICATE KEY UPDATE `title_en`=VALUES(`title_en`), `title_id`=VALUES(`title_id`), `url`=VALUES(`url`), `sort_order`=VALUES(`sort_order`);

-- Master Membership Types
INSERT INTO `membership_types` (`id`, `name_en`, `name_id`, `slug`, `annual_fee_idr`, `annual_fee_usd`, `description_en`, `description_id`, `benefits_en`, `benefits_id`) VALUES
(1, 'Professional Member', 'Anggota Profesional', 'professional', 500000.00, 35.00, 'For clinicians, neurologists, neurosurgeons, and senior researchers.', 'Untuk dokter spesialis, spesialis saraf, bedah saraf, dan peneliti senior.', 'Digital Membership Card, CME SKP points, Annual meeting discount, Full journal access', 'Kartu Anggota Digital, Akreditasi SKP CME, Diskon pertemuan ilmiah, Akses penuh jurnal'),
(2, 'Student Member', 'Anggota Mahasiswa', 'student', 100000.00, 10.00, 'For medical students, residents, and postgraduate neuroscience scholars.', 'Untuk mahasiswa kedokteran, residen spesialis saraf, dan mahasiswa pascasarjana.', 'Digital Membership Card, Mentorship access, Student research grant eligibility', 'Kartu Anggota Digital, Akses bimbingan mentor, Kesempatan hibah riset mahasiswa'),
(3, 'Associate Member', 'Anggota Rekan', 'associate', 300000.00, 20.00, 'For healthcare professionals in related fields, psychologists, and engineers.', 'Untuk praktisi kesehatan bidang terkait, psikolog, dan insinyur biomedis.', 'Digital Membership Card, Community forum access, Event notifications', 'Kartu Anggota Digital, Akses forum komunitas, Undangan kegiatan'),
(4, 'International Member', 'Anggota Internasional', 'international', 500000.00, 35.00, 'For overseas researchers and global neuroscience fellows.', 'Untuk akademisi, diaspora, dan peneliti neurosains internasional.', 'Digital Card, Global collaborative network, Publication fee discounts', 'Kartu Digital, Jaringan kolaborasi global, Diskon publikasi jurnal')
ON DUPLICATE KEY UPDATE `name_en`=VALUES(`name_en`), `annual_fee_idr`=VALUES(`annual_fee_idr`);

-- Master Users (The 4 Actors: Admin, Sekretaris, Member, Non-Member)
-- Passwords:
-- admin@ini.or.id -> admin123
-- sekretaris@ini.or.id -> sekretaris123
-- sari.wulandari@ini.or.id -> member123
-- budi.santoso@gmail.com -> user123
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role_id`, `institution`, `phone`, `status`) VALUES
(1, 'Administrator INI', 'admin@ini.or.id', '$2y$10$tZ2yYq/xWzL5Kk/4E0pIuOJ8C7mJjXm09u4UaZ8.uN56VlP8W0W7i', 1, 'Indonesia Neuroscience Institute Central Secretariat', '+62 811 1234 5678', 'active'),
(2, 'Sekretaris INI (dr. Farhan Malik)', 'sekretaris@ini.or.id', '$2y$10$B5Vj3LzM7hQcQW4V8e1vUeYk8lZ7d0mN6u2PqR5tT9sD1bC3eF5Gy', 2, 'Sekretariat Pengurus Pusat INI', '+62 812 9876 5432', 'active'),
(3, 'Dr. Sari Wulandari, Sp.N', 'sari.wulandari@ini.or.id', '$2y$10$c7Yx6R0w8Z1mQ8yU3m4uNuQ1c2m4p5q6r7s8t9u0v1w2x3y4z5a6b', 3, 'Universitas Indonesia / RSCM Jakarta', '+62 813 5555 7788', 'active'),
(4, 'Budi Santoso, S.Ked', 'budi.santoso@gmail.com', '$2y$10$wE9KvZ7aKlhvV2mCj8sNme.5eS5E5eX8xK2rS/jO1UuR6l7Pz2R8G', 4, 'Fakultas Kedokteran Universitas Airlangga', '+62 817 2222 3344', 'active')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `role_id`=VALUES(`role_id`), `status`=VALUES(`status`);

-- Member Profile for Dr. Sari Wulandari
INSERT INTO `members` (`id`, `user_id`, `member_number`, `full_name`, `academic_title`, `gender`, `institution`, `department`, `position`, `highest_education`, `field_of_expertise`, `qr_code_hash`) VALUES
(1, 3, 'INI-2024-0156', 'Dr. Sari Wulandari', 'Dr., Sp.N, Ph.D', 'Female', 'Universitas Indonesia / RSCM', 'Neurology Department', 'Clinical Neurologist & Senior Researcher', 'Doctoral Degree (Ph.D / Sp.2)', 'Cognitive Neuroscience & Neuroimaging', 'INI-CARD-2024-0156')
ON DUPLICATE KEY UPDATE `full_name`=VALUES(`full_name`), `member_number`=VALUES(`member_number`);

-- Membership Period Record
INSERT INTO `memberships` (`id`, `member_id`, `membership_type_id`, `start_date`, `expiry_date`, `status`) VALUES
(1, 1, 1, '2025-01-01', '2025-12-31', 'Active')
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

-- Payments (QRIS Invoices & Verification Samples)
INSERT INTO `payments` (`id`, `invoice_no`, `user_id`, `membership_type_id`, `amount`, `payment_method`, `qr_code_data`, `proof_file`, `description`, `status`, `paid_at`) VALUES
(1, 'INV-2025-00156', 3, 1, 500000.00, 'QRIS', '00020101021226580014ID.LINKAJA.WWW011893600911002025001565204599953033605802ID5914INI_MEMBERSHIP6007JAKARTA61051034062070703A016304E8A9', 'proof_inv_2025_00156.jpg', 'Annual Professional Membership 2025 (Dr. Sari Wulandari)', 'Verified', '2025-01-05 10:24:00'),
(2, 'INV-2024-00042', 3, 1, 500000.00, 'Bank Transfer BCA', '00020101021226580014ID.LINKAJA.WWW011893600911002024000425204599953033605802ID5914INI_MEMBERSHIP6007JAKARTA61051034062070703A016304E8A9', 'proof_inv_2024_00042.jpg', 'Annual Professional Membership 2024 (Dr. Sari Wulandari)', 'Verified', '2024-01-08 14:15:00'),
(3, 'INV-2025-00201', 4, 2, 100000.00, 'QRIS', '00020101021226580014ID.LINKAJA.WWW011893600911002025002015204599953033605802ID5914INI_MEMBERSHIP6007JAKARTA61051034062070703A016304E8A9', NULL, 'Student Membership Registration 2025 (Budi Santoso)', 'Pending', NULL)
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`), `amount`=VALUES(`amount`);

-- Certificates (Official Accredited Credentials)
INSERT INTO `certificates` (`id`, `certificate_number`, `user_id`, `member_id`, `event_id`, `title_en`, `title_id`, `recipient_name`, `recipient_title`, `issue_date`, `cme_points`, `verify_code`, `qr_verification_url`, `status`) VALUES
(1, 'INI-CERT-2025-00412', 3, 1, 2, 'Hands-on Neurotechnology & Brain-Computer Interface Workshop', 'Lokakarya Neuroteknologi & Antarmuka Otak-Komputer', 'Dr. Sari Wulandari', 'Dr., Sp.N', '2025-04-28', 8, 'INI-CERT-2025-00412', 'verify.php?cert=INI-CERT-2025-00412', 'Valid'),
(2, 'INI-CERT-2024-00109', 3, 1, 1, 'INI Annual Scientific Meeting 2024: Advancing Neurological Frontiers', 'Pertemuan Ilmiah Tahunan INI 2024: Menembus Batas Riset Saraf', 'Dr. Sari Wulandari', 'Dr., Sp.N', '2024-11-28', 12, 'INI-CERT-2024-00109', 'verify.php?cert=INI-CERT-2024-00109', 'Valid'),
(3, 'INI-CERT-2024-00085', 3, 1, NULL, 'Certificate of Active Professional Neuroscience Fellowship 2024', 'Sertifikat Keanggotaan Aktif Kolegium Neurosains 2024', 'Dr. Sari Wulandari', 'Dr., Sp.N', '2024-01-10', 4, 'INI-CERT-2024-00085', 'verify.php?cert=INI-CERT-2024-00085', 'Valid')
ON DUPLICATE KEY UPDATE `title_en`=VALUES(`title_en`), `status`=VALUES(`status`);

-- Scientific Articles & News (Master Artikel)
INSERT INTO `news` (`id`, `category_id`, `title_en`, `title_id`, `slug`, `category`, `publish_date`, `author`, `excerpt_en`, `excerpt_id`, `content_en`, `content_id`, `image`, `is_featured`, `status`) VALUES
(1, 1, 'INI Strengthens Regional Neuroscience Research Consortium in 2025', 'INI Memperkuat Konsorsium Riset Neurosains Regional pada 2025', 'ini-regional-collab-2025', 'RESEARCH', '2025-02-10', 'dr. Irawan Satriotomo, Ph.D., BCMAS', 'Expanding clinical and neural imaging partnerships across Southeast Asia to advance brain disorder therapies.', 'Memperluas kemitraan klinis dan neuroimaging di Asia Tenggara guna mempercepat penemuan terapi gangguan saraf.', 'The Indonesia Neuroscience Institute has officially established a multilateral scientific consortium uniting researchers, clinical neurologists, and bioinformaticians from across ASEAN. The program focuses on accelerated genomic sequencing and advanced functional MRI mapping to understand unique neurological profiles in regional populations.', 'Institut Neurosains Indonesia secara resmi membentuk konsorsium ilmiah multilateral yang menyatukan peneliti, dokter spesialis saraf, dan bioinformatika dari seluruh ASEAN. Program ini berfokus pada sekuensing genomik dan pemetaan fMRI mutakhir untuk memahami profil neurologis spesifik populasi regional.', 'assets/images/article-1.svg', 1, 'published'),
(2, 1, 'Groundbreaking Clinical Study on Neural Plasticity and Post-Stroke Recovery', 'Studi Klinis Terobosan tentang Plastisitas Neural dan Pemulihan Pasca-Stroke', 'study-brain-plasticity', 'RESEARCH', '2025-01-28', 'Dr. Sari Wulandari, Sp.N', 'A multi-center clinical trial led by INI fellows reveals promising neurorehabilitation outcomes using targeted neurostimulation.', 'Uji klinis multi-senter yang dipimpin oleh tim peneliti INI mengungkap hasil neurorehabilitasi menjanjikan dengan neurostimulasi terarah.', 'Led by Dr. Sari Wulandari and our research division at UI/RSCM, this randomized controlled trial examined non-invasive brain stimulation coupled with intensive robotic physical therapy. Findings demonstrate a 42% enhancement in synaptic recovery and functional motor scores over standard therapeutic protocols.', 'Dipimpin oleh Dr. Sari Wulandari dan divisi riset di UI/RSCM, uji klinis acak ini meneliti stimulasi otak non-invasif yang dikombinasikan dengan terapi robotik intensif. Hasil menunjukkan peningkatan 42% dalam pemulihan sinaptik dan skor motorik fungsional dibandingkan protokol terapi standar.', 'assets/images/article-2.svg', 1, 'published'),
(3, 3, 'National Brain Health Awareness Campaign Launched Across 10 Provinces', 'Kampanye Nasional Kesadaran Kesehatan Otak Diluncurkan di 10 Provinsi', 'brain-health-campaign', 'COMMUNITY', '2025-01-15', 'Sekretariat INI', 'Promoting early screening for cognitive decline and lifestyle interventions for lifelong brain vitality.', 'Mendorong skrining dini penurunan fungsi kognitif dan intervensi gaya hidup demi vitalitas otak sepanjang hayat.', 'Through the Community Brain Health Program, INI clinicians have partnered with community health centers (Puskesmas) to deliver free mobile EEG and cognitive baseline screenings for over 15,000 citizens in both urban and rural communities.', 'Melalui Program Kesehatan Otak Komunitas, para klinisi INI bermitra dengan Puskesmas untuk menyediakan pemeriksaan EEG keliling gratis dan skrining kognitif dasar bagi lebih dari 15.000 warga di perkotaan maupun pedesaan.', 'assets/images/article-3.svg', 0, 'published'),
(4, 4, 'Neuroscience Continuing Medical Education Accredited with 24 SKP IDI', 'Program Pendidikan Kedokteran Berkelanjutan Neurosains Terakreditasi 24 SKP IDI', 'cme-accreditation-2025', 'EDUCATION', '2024-12-20', 'Komite Pendidikan INI', 'INI launches 4 modular online courses designed for specialists and general practitioners seeking CME points.', 'INI meluncurkan 4 modul pembelajaran daring bersertifikat resmi bagi dokter spesialis dan dokter umum.', 'The Indonesian Medical Association (IDI) has formally accredited the INI Scientific E-Learning Portal with 24 SKP credit units across four primary sub-specialties: Neurocritical Care, Neuroimaging Diagnostics, Pediatric Neurology, and Cognitive Rehabilitation.', 'Ikatan Dokter Indonesia (IDI) secara resmi memberikan akreditasi 24 SKP pada Portal E-Learning Ilmiah INI yang mencakup empat bidang utama: Rawat Kritis Saraf, Diagnostik Neuroimaging, Neurologi Anak, dan Rehabilitasi Kognitif.', 'assets/images/article-4.svg', 0, 'published')
ON DUPLICATE KEY UPDATE `title_en`=VALUES(`title_en`), `status`=VALUES(`status`);

-- ==========================================================
-- NEW TABLES FROM REQUIREMENTS
-- ==========================================================

-- 15. Membership Documents
CREATE TABLE IF NOT EXISTS `membership_documents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `member_id` INT NOT NULL,
    `document_type` VARCHAR(100) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `status` ENUM('Pending', 'Verified', 'Rejected') DEFAULT 'Pending',
    `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 16. Membership Renewals
CREATE TABLE IF NOT EXISTS `membership_renewals` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `member_id` INT NOT NULL,
    `renewal_date` DATE NOT NULL,
    `new_expiry_date` DATE NOT NULL,
    `payment_id` INT NULL,
    `status` ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 17. Invoices
CREATE TABLE IF NOT EXISTS `invoices` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_number` VARCHAR(100) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `due_date` DATE NOT NULL,
    `status` ENUM('Unpaid', 'Paid', 'Cancelled') DEFAULT 'Unpaid',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 18. Payment Methods
CREATE TABLE IF NOT EXISTS `payment_methods` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `type` VARCHAR(50) NOT NULL,
    `details` TEXT NULL,
    `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 19. Payment Notifications (Webhooks)
CREATE TABLE IF NOT EXISTS `payment_notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `payment_id` INT NULL,
    `gateway` VARCHAR(50) NOT NULL,
    `payload` TEXT NOT NULL,
    `status` VARCHAR(50) NOT NULL,
    `received_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 20. Positions (Leadership)
CREATE TABLE IF NOT EXISTS `positions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title_en` VARCHAR(100) NOT NULL,
    `title_id` VARCHAR(100) NOT NULL,
    `level` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 21. Committees
CREATE TABLE IF NOT EXISTS `committees` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name_en` VARCHAR(100) NOT NULL,
    `name_id` VARCHAR(100) NOT NULL,
    `description` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 22. Team Members (Leadership Board)
CREATE TABLE IF NOT EXISTS `team_members` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `name` VARCHAR(150) NOT NULL,
    `position_id` INT NOT NULL,
    `photo` VARCHAR(255) NULL,
    `bio_en` TEXT NULL,
    `bio_id` TEXT NULL,
    `sort_order` INT DEFAULT 0,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`position_id`) REFERENCES `positions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 23. Committee Members
CREATE TABLE IF NOT EXISTS `committee_members` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `committee_id` INT NOT NULL,
    `team_member_id` INT NOT NULL,
    `role_in_committee` VARCHAR(100) NULL,
    FOREIGN KEY (`committee_id`) REFERENCES `committees`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`team_member_id`) REFERENCES `team_members`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 24. Pages (Static CMS Pages)
CREATE TABLE IF NOT EXISTS `pages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title_en` VARCHAR(255) NOT NULL,
    `title_id` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `content_en` LONGTEXT NULL,
    `content_id` LONGTEXT NULL,
    `status` ENUM('Draft', 'Published') DEFAULT 'Published',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 25. Homepage Sections
CREATE TABLE IF NOT EXISTS `homepage_sections` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `section_key` VARCHAR(50) NOT NULL UNIQUE,
    `title_en` VARCHAR(255) NULL,
    `title_id` VARCHAR(255) NULL,
    `subtitle_en` VARCHAR(255) NULL,
    `subtitle_id` VARCHAR(255) NULL,
    `content_data` JSON NULL,
    `is_visible` TINYINT(1) DEFAULT 1,
    `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 25b. Page Sections
CREATE TABLE IF NOT EXISTS `page_sections` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `page_id` INT NOT NULL,
    `section_key` VARCHAR(80) NOT NULL,
    `section_type` VARCHAR(80) NOT NULL DEFAULT 'Content',
    `title` VARCHAR(255) NOT NULL,
    `content_data` JSON NULL,
    `is_visible` TINYINT(1) DEFAULT 1,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_page_sections_page_order` (`page_id`, `sort_order`),
    CONSTRAINT `fk_page_sections_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 26. Gallery (Media Library)
CREATE TABLE IF NOT EXISTS `gallery` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_type` VARCHAR(50) NOT NULL,
    `size_bytes` INT NOT NULL DEFAULT 0,
    `uploaded_by` INT NULL,
    `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 27. Partners
CREATE TABLE IF NOT EXISTS `partners` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `logo_path` VARCHAR(255) NULL,
    `website_url` VARCHAR(255) NULL,
    `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 28. FAQs
CREATE TABLE IF NOT EXISTS `faqs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `question_en` VARCHAR(255) NOT NULL,
    `question_id` VARCHAR(255) NOT NULL,
    `answer_en` TEXT NOT NULL,
    `answer_id` TEXT NOT NULL,
    `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 29. Event Registrations
CREATE TABLE IF NOT EXISTS `event_registrations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `registration_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    `payment_id` INT NULL,
    FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 30. Event Attendance
CREATE TABLE IF NOT EXISTS `event_attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `registration_id` INT NOT NULL,
    `check_in_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `check_out_time` TIMESTAMP NULL,
    FOREIGN KEY (`registration_id`) REFERENCES `event_registrations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 31. Notifications
CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `type` VARCHAR(50) NOT NULL DEFAULT 'info',
    `link` VARCHAR(255) NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 32. Email Logs
CREATE TABLE IF NOT EXISTS `email_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `recipient_email` VARCHAR(191) NOT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `body` TEXT NOT NULL,
    `status` ENUM('Sent', 'Failed') DEFAULT 'Sent',
    `sent_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 33. Settings
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 34b. Languages
CREATE TABLE IF NOT EXISTS `languages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `native_name` VARCHAR(100) NOT NULL,
    `code` VARCHAR(10) NOT NULL UNIQUE,
    `is_default` TINYINT(1) DEFAULT 0,
    `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 34. Audit Logs
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `action` VARCHAR(255) NOT NULL,
    `table_name` VARCHAR(100) NULL,
    `record_id` INT NULL,
    `old_values` JSON NULL,
    `new_values` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 35. Password Resets
CREATE TABLE IF NOT EXISTS `password_resets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(191) NOT NULL,
    `token` VARCHAR(255) NOT NULL UNIQUE,
    `expires_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_pwd_reset_email` (`email`),
    INDEX `idx_pwd_reset_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed FAQs
INSERT INTO `faqs` (`id`, `question_en`, `question_id`, `answer_en`, `answer_id`, `sort_order`) VALUES
(1, 'How do I register or renew my INI Professional Membership?', 'Bagaimana cara mendaftar atau memperpanjang keanggotaan profesional INI?', 'You can register or renew through the Membership menu on the website. Complete your clinical profile, select your membership tier, and complete payment via QRIS, Bank Transfer, or Virtual Account powered by Midtrans.', 'Anda dapat mendaftar atau memperpanjang melalui menu Keanggotaan di situs web. Lengkapi profil klinis Anda, pilih paket keanggotaan, dan selesaikan pembayaran via QRIS, Transfer Bank, atau Virtual Account melalui Midtrans.', 1),
(2, 'How can I download my Digital Membership Card and CME Certificates?', 'Bagaimana cara mengunduh Kartu Anggota Digital dan Sertifikat SKP CME saya?', 'Log in to the Member Portal and navigate to the \"Membership Card\" or \"Certificates\" tab. You can download your official PDF credentials with encrypted QR verification codes anytime.', 'Masuk ke Portal Anggota dan buka tab \"Kartu Anggota\" atau \"Sertifikat\". Anda dapat mengunduh dokumen resmi PDF ber-QR code terverifikasi kapan saja.', 2),
(3, 'How do I submit an original neuroscience research manuscript for publication?', 'Bagaimana cara mengirimkan naskah riset neurosains untuk diterbitkan di jurnal?', 'Authors can submit their peer-reviewed abstracts and full papers via the Science & Education / Publications section or contact the editorial secretariat at editor@ini.or.id.', 'Penulis dapat mengirimkan abstrak dan naskah lengkap melalui bagian Sains & Edukasi / Publikasi atau menghubungi sekretariat redaksi di editor@ini.or.id.', 3),
(4, 'Are INI scientific events accredited with IDI CME SKP credits?', 'Apakah kegiatan ilmiah INI mendapatkan akreditasi SKP CME IDI resmi?', 'Yes, all national symposiums, hands-on workshops, and online CME webinars hosted by INI are accredited with Indonesian Medical Association (IDI) CME points.', 'Ya, seluruh simposium nasional, workshop neuroteknologi, dan webinar CME yang diselenggarakan INI memiliki akreditasi SKP resmi dari Ikatan Dokter Indonesia (IDI).', 4)
ON DUPLICATE KEY UPDATE `question_en`=VALUES(`question_en`);

-- Seed Partners
INSERT INTO `partners` (`id`, `name`, `logo_path`, `website_url`, `sort_order`) VALUES
(1, 'Fakultas Kedokteran Universitas Indonesia (FKUI)', 'assets/images/partners/ui.png', 'https://fk.ui.ac.id', 1),
(2, 'RSUP Nasional Dr. Cipto Mangunkusumo (RSCM)', 'assets/images/partners/rscm.png', 'https://rscm.co.id', 2),
(3, 'International Brain Research Organization (IBRO)', 'assets/images/partners/ibro.png', 'https://ibro.org', 3),
(4, 'Perhimpunan Dokter Spesialis Neurologi Indonesia (PERDOSNI)', 'assets/images/partners/perdosni.png', 'https://perdosni.id', 4),
(5, 'Badan Riset dan Inovasi Nasional (BRIN)', 'assets/images/partners/brin.png', 'https://brin.go.id', 5)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

