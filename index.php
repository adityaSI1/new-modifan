<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Home Page Entry Point (MVC)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\HomeController;

$controller = new HomeController();
$controller->index();
