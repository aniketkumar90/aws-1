<?php
/**
 * Application Configuration
 */

define('APP_NAME', 'Addymize Web Solutions');

// Root filesystem paths
define('ROOT_PATH', dirname(__DIR__, 2));
define('FRONTEND_PATH', ROOT_PATH . '/frontend');
define('BACKEND_PATH', ROOT_PATH . '/backend');
define('COMPONENTS_PATH', FRONTEND_PATH . '/components');
define('PAGES_PATH', FRONTEND_PATH . '/pages');

// Auto-detect Base URL for XAMPP / VirtualHost compatibility (works from root or direct page files)
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$rootDir = str_replace('\\', '/', ROOT_PATH);
if ($docRoot !== '' && stripos($rootDir, $docRoot) === 0) {
    $baseUrl = substr($rootDir, strlen($docRoot));
} else {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $baseUrl = preg_replace('#/frontend/pages$#', '', rtrim($scriptDir, '/'));
}
define('BASE_URL', rtrim($baseUrl, '/'));
