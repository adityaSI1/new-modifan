<?php
namespace AdminApp\Core;

abstract class AdminController {
    public function __construct() {
        $this->requireRole(['admin', 'sekretaris']);
    }

    protected function requireRole(array $allowedRoles): array {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $user = $_SESSION['user'] ?? null;
        $role = strtolower((string)($user['role_slug'] ?? $user['role'] ?? ''));
        $normalizedRoles = array_map(
            static fn ($allowedRole): string => strtolower((string)$allowedRole),
            $allowedRoles
        );

        if (!is_array($user) || !in_array($role, $normalizedRoles, true)) {
            $baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') . '/' : '/';
            $loginUrl = str_replace('/INI-ui-admin/public/', '/INI-ui-user/', $baseUrl) . 'login.php';
            header('Location: ' . $loginUrl);
            exit;
        }

        return $user;
    }

    protected function render(string $viewPath, array $data = []): void {
        if (!array_key_exists('current_lang', $data)) {
            $data['current_lang'] = $GLOBALS['current_lang'] ?? 'en';
        }
        extract($data);
        $fullPath = __DIR__ . '/../Views/' . $viewPath . '.php';
        if (file_exists($fullPath)) {
            require $fullPath;
        } else {
            echo "View not found: " . htmlspecialchars($viewPath);
        }
    }

    protected function redirect(string $url): void {
        if (isset($GLOBALS['current_lang']) && preg_match('/^(?:index\.php|\?)/', $url) && strpos($url, 'lang=') === false) {
            $separator = strpos($url, '?') === false ? '?' : '&';
            $url .= $separator . 'lang=' . rawurlencode((string)$GLOBALS['current_lang']);
        }
        header("Location: " . $url);
        exit;
    }

    protected function requirePost(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method Not Allowed');
        }
    }

    protected function verifyCsrf(): void {
        if (!function_exists('verify_csrf') || !verify_csrf()) {
            $this->setFlash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? 'index.php?page=admin/dashboard');
        }
    }

    protected function uploadImage(string $field, ?string $existingPath = null): ?string {
            $file = $_FILES[$field] ?? null;
            if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                return $existingPath;
            }
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                throw new \RuntimeException('Upload gambar gagal.');
            }
            if ((int)($file['size'] ?? 0) > 2 * 1024 * 1024) {
                throw new \RuntimeException('Ukuran gambar maksimal 2 MB.');
            }
            $imageInfo = @getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                throw new \RuntimeException('File yang dipilih bukan gambar yang valid.');
            }
            $extension = strtolower((string)image_type_to_extension($imageInfo[2], false));
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                throw new \RuntimeException('Format gambar harus JPG, PNG, GIF, atau WebP.');
            }
            $uploadDir = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'INI-ui-user' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                throw new \RuntimeException('Folder penyimpanan gambar tidak dapat dibuat.');
            }
            $filename = 'upload-' . bin2hex(random_bytes(12)) . '.' . $extension;
            if (!move_uploaded_file($file['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $filename)) {
                throw new \RuntimeException('Gambar tidak dapat disimpan.');
            }
            return 'assets/images/' . $filename;
    }

    protected function setFlash(string $key, string $message): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_' . $key] = $message;
    }

    protected function getFlash(string $key): ?string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $val = $_SESSION['flash_' . $key] ?? null;
        unset($_SESSION['flash_' . $key]);
        return $val;
    }
}
