<?php
/**
 * Clean /pay entrypoint (works even if server ignores .htaccess rewrites)
 */
$_GET['page'] = $_GET['page'] ?? 'pay';
require dirname(__DIR__) . '/index.php';
