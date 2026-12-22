<?php
require_once BACKEND_PATH . '/helpers/content.php';

header('Content-Type: text/plain; charset=utf-8');

$baseUrl = getPublicBaseUrl();
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin\n";
echo "Disallow: /?page=admin\n";
echo "Disallow: /?page=admin-login\n";
echo "Disallow: /?page=admin-dashboard\n\n";
echo "Sitemap: " . $baseUrl . "/sitemap.xml\n";
