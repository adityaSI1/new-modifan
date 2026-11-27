<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Leadership Page Entry Point (MVC)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\PageController;

$controller = new PageController();
$controller->leadership();
