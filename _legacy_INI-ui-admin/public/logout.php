<?php
require_once __DIR__ . '/../../INI-ui-user/includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
unset($_SESSION['user']);
session_destroy();

// Arahkan kembali ke halaman login utama di folder user
$loginUrl = str_replace('/INI-ui-admin/public/', '/INI-ui-user/', BASE_URL) . 'login.php';
header("Location: " . $loginUrl);
exit;
