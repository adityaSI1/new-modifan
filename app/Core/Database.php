<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Singleton Database Connection Manager
 */
class Database {
    private static ?PDO $instance = null;
    private static bool $connectionFailed = false;

    public static function getConnection(): ?PDO {
        if (self::$instance === null && !self::$connectionFailed) {
            $host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
            $user = defined('DB_USER') ? DB_USER : 'root';
            $pass = defined('DB_PASS') ? DB_PASS : '';
            $dbname = defined('DB_NAME') ? DB_NAME : 'ini_website';

            try {
                self::$instance = new PDO(
                    "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
                    $user,
                    $pass,
                    [
                        PDO::ATTR_TIMEOUT => 2,
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                error_log("Database connection failure: " . $e->getMessage());
                self::$connectionFailed = true;
                self::$instance = null;
            }
        }
        return self::$instance;
    }

    public static function getInstance(): ?PDO {
        return self::getConnection();
    }
}
