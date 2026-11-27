<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Database Auto-Installer and Migrator for XAMPP
 */

function ensureDatabaseInitialized($host = '127.0.0.1', $user = 'root', $pass = '', $dbname = 'ini_website') {
    try {
        // Connect to MySQL server directly without database first
        $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        
        // Check if database exists
        $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = " . $pdo->quote($dbname));
        $dbExists = $stmt->fetch();

        if (!$dbExists) {
            $pdo->exec("CREATE DATABASE `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        }

        // Switch to the target database
        $pdo->exec("USE `{$dbname}`");

        // Check if essential tables exist; if any is missing, execute the full schema update
        $tablesToCheck = ['menus', 'payments', 'pages', 'homepage_sections', 'gallery', 'settings', 'team_members', 'programs'];
        $needsUpdate = false;
        foreach ($tablesToCheck as $tbl) {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$tbl}'");
            if (!$stmt->fetch()) {
                $needsUpdate = true;
                break;
            }
        }

        if ($needsUpdate) {
            $sqlFile = __DIR__ . '/../database.sql';
            if (file_exists($sqlFile)) {
                $sqlContent = file_get_contents($sqlFile);
                // Remove comments and USE statements
                $sqlContent = preg_replace('/^--.*$/m', '', $sqlContent);
                $sqlContent = preg_replace('/^USE `.+?`;/m', '', $sqlContent);
                
                // Split by semicolon and execute one by one to avoid multi-query PDO limitations
                $statements = explode(';', $sqlContent);
                foreach ($statements as $statement) {
                    $query = trim($statement);
                    if (!empty($query)) {
                        try {
                            $pdo->exec($query);
                        } catch (PDOException $e) {
                            error_log("INI Database Error on query execution: " . $e->getMessage());
                        }
                    }
                }
            }
        }
        // Auto-migrate schema updates for existing tables
        try {
            // Password Reset Tokens Table
            $pdo->exec("CREATE TABLE IF NOT EXISTS `password_resets` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `email` VARCHAR(191) NOT NULL,
                `token` VARCHAR(100) NOT NULL UNIQUE,
                `expires_at` DATETIME NOT NULL,
                `used` TINYINT(1) DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_email_token` (`email`, `token`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            // Ensure email_logs status column supports simulated and custom statuses
            $pdo->exec("ALTER TABLE `email_logs` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'Sent'");
            $pdo->exec("CREATE TABLE IF NOT EXISTS `languages` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL,
                `native_name` VARCHAR(100) NOT NULL,
                `code` VARCHAR(10) NOT NULL UNIQUE,
                `is_default` TINYINT(1) DEFAULT 0,
                `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $languageSeeds = [
                ['English', 'English', 'EN', 1],
                ['Indonesian', 'Bahasa Indonesia', 'ID', 0],
            ];
            $languageStmt = $pdo->prepare(
                "INSERT INTO `languages` (`name`, `native_name`, `code`, `is_default`, `status`)
                 VALUES (?, ?, ?, ?, 'Active')
                 ON DUPLICATE KEY UPDATE
                    `name` = VALUES(`name`),
                    `native_name` = VALUES(`native_name`),
                    `status` = 'Active'"
            );
            foreach ($languageSeeds as $languageSeed) {
                $languageStmt->execute($languageSeed);
            }
            $pdo->exec("UPDATE `languages` SET `is_default` = CASE WHEN `code` = 'EN' THEN 1 ELSE 0 END WHERE `code` IN ('EN', 'ID')");

            // Programs are managed from the admin panel. Keep this table available
            // even when an existing database predates the Programs module.
            $pdo->exec("CREATE TABLE IF NOT EXISTS `programs` (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $programColumns = [
                'title_id' => "ALTER TABLE `programs` ADD COLUMN `title_id` VARCHAR(150) NOT NULL DEFAULT '' AFTER `title_en`",
                'category' => "ALTER TABLE `programs` ADD COLUMN `category` VARCHAR(100) NOT NULL DEFAULT 'Education' AFTER `title_id`",
                'subtitle_en' => "ALTER TABLE `programs` ADD COLUMN `subtitle_en` VARCHAR(255) NULL AFTER `category`",
                'subtitle_id' => "ALTER TABLE `programs` ADD COLUMN `subtitle_id` VARCHAR(255) NULL AFTER `subtitle_en`",
                'description_en' => "ALTER TABLE `programs` ADD COLUMN `description_en` TEXT NULL AFTER `subtitle_id`",
                'description_id' => "ALTER TABLE `programs` ADD COLUMN `description_id` TEXT NULL AFTER `description_en`",
                'is_flagship' => "ALTER TABLE `programs` ADD COLUMN `is_flagship` TINYINT(1) DEFAULT 0 AFTER `description_id`",
                'image' => "ALTER TABLE `programs` ADD COLUMN `image` VARCHAR(255) NULL AFTER `is_flagship`",
                'created_at' => "ALTER TABLE `programs` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `image`",
            ];
            foreach ($programColumns as $column => $alterSql) {
                $columnStmt = $pdo->query("SHOW COLUMNS FROM `programs` LIKE " . $pdo->quote($column));
                if (!$columnStmt->fetch()) {
                    $pdo->exec($alterSql);
                }
            }

            // Check if category_id exists in news table
            $stmt = $pdo->query("SHOW COLUMNS FROM `news` LIKE 'category_id'");
            if (!$stmt->fetch()) {
                $pdo->exec("ALTER TABLE `news` ADD COLUMN `category_id` INT NULL AFTER `id`");
            }

            // Official Letters Table (Tata Kelola & Legalitas Digital)
            $pdo->exec("CREATE TABLE IF NOT EXISTS `official_letters` (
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
                INDEX `idx_letter_user` (`user_id`),
                INDEX `idx_letter_verify` (`verify_code`),
                INDEX `idx_letter_number` (`letter_number`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // Seed initial sample letters if table is empty
            $countStmt = $pdo->query("SELECT COUNT(*) FROM `official_letters`");
            if ($countStmt && $countStmt->fetchColumn() == 0) {
                // Find a user/member to attach sample letters to
                $sampleUserStmt = $pdo->query("SELECT u.id as user_id, m.id as member_id, u.name, m.full_name, m.institution FROM users u LEFT JOIN members m ON m.user_id = u.id ORDER BY u.id ASC LIMIT 1");
                $sampleUser = $sampleUserStmt->fetch(PDO::FETCH_ASSOC);
                
                $uId = $sampleUser['user_id'] ?? 1;
                $mId = $sampleUser['member_id'] ?? 1;
                $rName = $sampleUser['full_name'] ?? ($sampleUser['name'] ?? 'Dr. Sari Indrawati, Sp.N(K), Ph.D');
                $inst = $sampleUser['institution'] ?? 'Fakultas Kedokteran Universitas Indonesia / RSUPN Dr. Cipto Mangunkusumo';

                $seedLetters = [
                    [
                        '018/SKET-ANGGOTA/INI-PUSAT/II/2026',
                        $uId,
                        $mId,
                        'good_standing',
                        'Surat Keterangan Anggota Aktif (Good Standing)',
                        'Certificate of Good Standing and Active Membership',
                        $rName,
                        'Kementerian Kesehatan Republik Indonesia & Konsil Kedokteran Indonesia (KKI)',
                        'Persyaratan perpanjangan Surat Tanda Registrasi (STR) & Surat Izin Praktik (SIP) Dokter Spesialis Saraf.',
                        'Menerangkan dengan sebenarnya bahwa yang bersangkutan adalah Anggota Biasa Terdaftar dan Aktif pada perkumpulan Indonesia Neuroscience Institute (INI), berkelakuan baik, serta senantiasa mematuhi Kode Etik dan Standar Profesi Neurosains Indonesia.',
                        date('Y-m-d', strtotime('-1 month')),
                        date('Y-m-d', strtotime('+11 months')),
                        'INI-LTR-2026-00018',
                        'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D',
                        'President & Chairman of Indonesia Neuroscience Institute',
                        'Active'
                    ],
                    [
                        '007/REK-RISET/INI-PUSAT/I/2026',
                        $uId,
                        $mId,
                        'research_recommendation',
                        'Surat Rekomendasi Riset Neurosains & Etik Klinis',
                        'Official Research Endorsement & Clinical Ethics Recommendation',
                        $rName,
                        'Komite Etik Penelitian Kesehatan RSUPN Dr. Cipto Mangunkusumo & BRIN',
                        'Rekomendasi pelaksanaan riset multicenter: Analisis Biomarker Serum & fMRI Pasca-Rehabilitasi Stroke Iskemik Akut.',
                        'Dewan Pakar dan Pengurus Pusat Indonesia Neuroscience Institute (INI) telah menelaah protokol penelitian yang diajukan dan menyatakan memberikan rekomendasi serta dukungan penuh terhadap pelaksanaan riset ilmiah tersebut sesuai dengan kaidah Declaration of Helsinki.',
                        date('Y-m-d', strtotime('-2 months')),
                        date('Y-m-d', strtotime('+10 months')),
                        'INI-LTR-2026-00007',
                        'Prof. Dr. dr. Irawan Satriomo, Sp.N(K), Ph.D',
                        'President & Chairman of Indonesia Neuroscience Institute',
                        'Active'
                    ]
                ];

                $insLtr = $pdo->prepare("INSERT INTO `official_letters` 
                    (`letter_number`, `user_id`, `member_id`, `letter_type`, `title_id`, `title_en`, `recipient_name`, `recipient_institution`, `purpose`, `body_content`, `issue_date`, `valid_until`, `verify_code`, `signatory_name`, `signatory_title`, `status`)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                foreach ($seedLetters as $row) {
                    $insLtr->execute($row);
                }
            }
        } catch (PDOException $e) {
            error_log("Migration error in official_letters: " . $e->getMessage());
        }

        return true;
    } catch (PDOException $e) {
        // Fallback gracefully if database offline
        error_log("INI Database Initialization Note: " . $e->getMessage());
        return false;
    }
}
