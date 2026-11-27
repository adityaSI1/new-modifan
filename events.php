<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Events Page Entry Point (MVC)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Controllers\EventController;

$controller = new EventController();
$controller->index();
