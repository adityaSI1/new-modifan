<?php
/**
 * Redirect legacy admin URL to clean root admin MVC URL
 */
header("HTTP/1.1 301 Moved Permanently");
header("Location: ../../admin/index.php");
exit;
