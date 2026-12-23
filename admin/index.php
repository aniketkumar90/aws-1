<?php
/**
 * Clean /admin entrypoint (works even if server ignores .htaccess rewrites)
 */
$_GET['page'] = $_GET['page'] ?? 'admin';
require dirname(__DIR__) . '/index.php';
