<?php
namespace App\Core;

/**
 * Base Controller Class for INI MVC Architecture
 * Provides secure rendering with automated layout wrapping, redirection, JSON responses, CSRF checks, and session authentication.
 */
abstract class Controller {
    /**
     * Render a view file with data extraction and optional layout wrapping
     */
    protected function render(string $viewPath, array $data = [], bool $withLayout = true): void {
        extract($data);
        
        $baseDir = dirname(__DIR__); // app/
        $viewFile = (defined('VIEW_PATH') ? VIEW_PATH : ($baseDir . '/Views')) . '/' . ltrim($viewPath, '/') . '.php';
        
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "<div style='font-family:sans-serif; padding:40px; text-align:center;'><h2>View not found: " . htmlspecialchars($viewPath, ENT_QUOTES, 'UTF-8') . "</h2></div>";
            return;
        }

        $headerFile = (defined('INCLUDES_PATH') ? INCLUDES_PATH : (dirname($baseDir) . '/includes')) . '/header.php';
        $footerFile = (defined('INCLUDES_PATH') ? INCLUDES_PATH : (dirname($baseDir) . '/includes')) . '/footer.php';

        if ($withLayout && file_exists($headerFile)) {
            require_once $headerFile;
        }

        require $viewFile;

        if ($withLayout && file_exists($footerFile)) {
            require_once $footerFile;
        }
    }

    /**
     * Send JSON response with appropriate headers
     */
    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    /**
     * Safe redirect
     */
    protected function redirect(string $url): void {
        header("Location: " . $url);
        exit;
    }

    /**
     * Ensure current user is authenticated
     */
    protected function requireAuth(): array {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            $_SESSION['login_error'] = "Silakan masuk / login terlebih dahulu untuk mengakses halaman tersebut.";
            $this->redirect(BASE_URL . 'login.php');
        }
        return $_SESSION['user'];
    }

    /**
     * Ensure current user has authorized role (RBAC)
     */
    protected function requireRole(array $allowedRoles): array {
        $user = $this->requireAuth();
        $userRole = strtolower($user['role_slug'] ?? ($user['role'] ?? ''));
        $allowed = array_map('strtolower', $allowedRoles);

        if (!in_array($userRole, $allowed)) {
            $_SESSION['flash_error'] = "Akses ditolak. Anda tidak memiliki izin untuk halaman tersebut.";
            $this->redirect(BASE_URL . 'index.php');
        }
        return $user;
    }

    /**
     * Set a flash message
     */
    protected function setFlash(string $key, string $message): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_' . $key] = $message;
    }

    /**
     * Get and clear flash message
     */
    protected function getFlash(string $key): ?string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $val = $_SESSION['flash_' . $key] ?? null;
        unset($_SESSION['flash_' . $key]);
        return $val;
    }

    /**
     * Validate CSRF token or terminate/redirect safely
     */
    protected function validateCsrf(string $redirectUrl = ''): bool {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token keamanan CSRF tidak valid atau sesi Anda telah kedaluwarsa. Silakan coba kembali.');
            if ($redirectUrl) {
                $this->redirect($redirectUrl);
            }
            return false;
        }
        return true;
    }

    /**
     * Get currently logged-in user or null
     */
    protected function currentUser(): ?array {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['user'] ?? null;
    }
}

