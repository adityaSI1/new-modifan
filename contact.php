<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Contact Us Page Entry Point (MVC)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\PageController;

$controller = new PageController();
$controller->contact();
