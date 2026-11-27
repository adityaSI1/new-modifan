<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Core Configuration & Database Bootstrap (Unified MVC)
 */

if (session_status() === PHP_SESSION_NONE) {
    @ini_set('session.cookie_httponly', '1');
    @ini_set('session.use_only_cookies', '1');
    session_start();
}

// Server Environment Normalization
if (!isset($_SERVER['REQUEST_METHOD'])) {
    $_SERVER['REQUEST_METHOD'] = 'GET';
}
if (!isset($_SERVER['REQUEST_URI'])) {
    $_SERVER['REQUEST_URI'] = '/';
}

// Security Response Headers
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
}

// Paths Definition
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', str_replace('\\', '/', dirname(__DIR__)));
}
if (!defined('INCLUDES_PATH')) {
    define('INCLUDES_PATH', ROOT_PATH . '/includes');
}
if (!defined('APP_PATH')) {
    define('APP_PATH', ROOT_PATH . '/app');
}
if (!defined('VIEW_PATH')) {
    define('VIEW_PATH', APP_PATH . '/Views');
}

// Database Credentials (Default XAMPP)
define('DB_HOST', 'localhost');
define('DB_USER', 'cufgloip_usriniwebsite');
define('DB_PASS', 'pwdiniwebsite26!');
define('DB_NAME', 'cufgloip_iniwebsite');

// Auto-determine Base URL accurately across root and subfolders
if (!defined('BASE_URL')) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    $protocol = $isHttps ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $docRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\'));
    $appDir = str_replace('\\', '/', ROOT_PATH);

    if ($docRoot !== '' && strpos($appDir, $docRoot) === 0) {
        $webPath = substr($appDir, strlen($docRoot));
    } else {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        if (preg_match('#^(.*/ini-website/INI-ui-user)#i', $scriptName, $m)) {
            $webPath = $m[1];
        } elseif (preg_match('#^(.*/ini-website)#i', $scriptName, $m)) {
            $webPath = $m[1];
        } elseif (preg_match('#^(.*/ini-sf)#i', $scriptName, $m)) {
            $webPath = $m[1];
        } else {
            $webPath = '';
        }
    }

    $baseUrl = rtrim($protocol . $host . '/' . ltrim($webPath, '/'), '/\\') . '/';
    define('BASE_URL', $baseUrl);
    define('ADMIN_BASE_URL', BASE_URL . 'admin/');
}

// Attempt Auto-Initialize DB
require_once INCLUDES_PATH . '/db_auto.php';
ensureDatabaseInitialized(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Global PDO Connection
$pdo = null;
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    $pdo = null;
}

// Helper Functions
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function activeClass($pageName, $currentPath) {
    return (basename($currentPath) == $pageName) ? 'active' : '';
}

// CSRF Protection Helpers
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            return false;
        }
    }
    return true;
}

// Include Language System
require_once INCLUDES_PATH . '/lang.php';
