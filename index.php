<?php
/**
 * Application Entry Point & Page Router
 */

require_once __DIR__ . '/backend/config/config.php';
require_once BACKEND_PATH . '/helpers/render.php';

// Whitelist of available pages
$routes = [
    'home' => PAGES_PATH . '/home.php',
    'home2' => PAGES_PATH . '/home2.php',
];

$page = $_GET['page'] ?? 'home';

if (!array_key_exists($page, $routes) || !file_exists($routes[$page])) {
    http_response_code(404);
    $page = 'home';
}

require $routes[$page];
