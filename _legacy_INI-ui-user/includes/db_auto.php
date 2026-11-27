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
        } catch (PDOException $e) {
            error_log("Migration error for news table: " . $e->getMessage());
        }

        return true;
    } catch (PDOException $e) {
        // Fallback gracefully if database offline
        error_log("INI Database Initialization Note: " . $e->getMessage());
        return false;
    }
}
