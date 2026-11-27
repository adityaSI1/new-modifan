<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Forgot Password Page Entry Point (MVC)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\AuthController;

$controller = new AuthController();
$controller->showForgotPassword();
