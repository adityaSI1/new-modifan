<?php
/**
 * INI Admin Application Bootstrap & PSR-4 Autoloader
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// Ensure user models and core configs can be loaded
require_once __DIR__ . '/../../INI-ui-user/includes/config.php';
require_once __DIR__ . '/../../INI-ui-user/app/bootstrap.php';
require_once __DIR__ . '/../../INI-ui-user/includes/lang.php';

if (!defined('ADMIN_BASE_URL')) {
    define('ADMIN_BASE_URL', str_replace('/INI-ui-user/', '/INI-ui-admin/public/', defined('BASE_URL') ? BASE_URL : '/ini-website/INI-ui-admin/public/'));
}
if (!defined('USER_BASE_URL')) {
    define('USER_BASE_URL', str_replace('/INI-ui-admin/public/', '/INI-ui-user/', defined('BASE_URL') ? BASE_URL : '/ini-website/INI-ui-user/'));
}
if (!defined('ADMIN_ASSETS_URL')) {
    define('ADMIN_ASSETS_URL', rtrim(ADMIN_BASE_URL, '/') . '/assets/');
}

spl_autoload_register(function ($class) {
    $prefix = 'AdminApp\\';
    $baseDir = __DIR__ . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
