<?php
/**
 * Application Entry Point & Page Router
 */

require_once __DIR__ . '/backend/config/config.php';
require_once BACKEND_PATH . '/helpers/render.php';

// Whitelist of available pages
$routes = [
    'home' => PAGES_PATH . '/home2.php',
    'services' => PAGES_PATH . '/services.php',
    'products' => PAGES_PATH . '/products.php',
    'about' => PAGES_PATH . '/about.php',
    'blog' => PAGES_PATH . '/blog.php',
    'blog-post' => PAGES_PATH . '/blog-post.php',
    'pay' => PAGES_PATH . '/pay.php',
    'privacy-policy' => PAGES_PATH . '/privacy-policy.php',
    'terms-of-service' => PAGES_PATH . '/terms-of-service.php',
    'refund-policy' => PAGES_PATH . '/refund-policy.php',
    'sitemap' => PAGES_PATH . '/seo-sitemap.php',
    'rss' => PAGES_PATH . '/seo-rss.php',
    'robots' => PAGES_PATH . '/seo-robots.php',
    'admin' => PAGES_PATH . '/admin-login.php',
    'admin-login' => PAGES_PATH . '/admin-login.php',
    'admin-dashboard' => PAGES_PATH . '/admin-dashboard.php',
];

$page = $_GET['page'] ?? 'home';

if (!array_key_exists($page, $routes) || !file_exists($routes[$page])) {
    http_response_code(404);
    $page = 'home';
}

require $routes[$page];
