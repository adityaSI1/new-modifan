<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\VerifyController;

$controller = new VerifyController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->handleApprove();
} else {
    $controller->showVerifyStep();
}
