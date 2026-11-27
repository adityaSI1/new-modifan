<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\VerifyController;

$controller = new VerifyController();
$controller->showVerify();
