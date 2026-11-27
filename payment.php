<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\PaymentController;

$controller = new PaymentController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->processPayment();
} else {
    $controller->showPayment();
}
