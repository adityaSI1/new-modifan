<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Step 2: Complete Membership Application
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\AuthController;

$controller = new AuthController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->saveCompleteApplication();
} else {
    $controller->showCompleteApplication();
}
