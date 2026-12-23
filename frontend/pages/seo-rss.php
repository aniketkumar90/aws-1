<?php
require_once BACKEND_PATH . '/helpers/content.php';

header('Content-Type: application/rss+xml; charset=utf-8');

$baseUrl  = getPublicBaseUrl();
$settings = getSiteSettings();
$products = getProductsPageContent()['products'] ?? [];
$services = getServicesPageContent()['services'] ?? [];
$posts    = getPublishedBlogPosts();
$pubDate  = date(DATE_RSS);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0">
    <channel>
        <title><?= htmlspecialchars(APP_NAME, ENT_XML1, 'UTF-8') ?></title>
        <link><?= htmlspecialchars($baseUrl . '/', ENT_XML1, 'UTF-8') ?></link>
        <description><?= htmlspecialchars($settings['metaDescription'] ?? '', ENT_XML1, 'UTF-8') ?></description>
        <language>en-us</language>
        <lastBuildDate><?= $pubDate ?></lastBuildDate>

        <?php foreach ($products as $prod): ?>
            <item>
                <title><?= htmlspecialchars($prod['title'] ?? 'Product', ENT_XML1, 'UTF-8') ?></title>
                <link><?= htmlspecialchars($baseUrl . '/?page=products#' . ($prod['id'] ?? ''), ENT_XML1, 'UTF-8') ?></link>
                <description><?= htmlspecialchars($prod['description'] ?? '', ENT_XML1, 'UTF-8') ?></description>
                <pubDate><?= $pubDate ?></pubDate>
            </item>
        <?php endforeach; ?>

        <?php foreach ($services as $srv): ?>
            <item>
                <title><?= htmlspecialchars($srv['title'] ?? 'Service', ENT_XML1, 'UTF-8') ?></title>
                <link><?= htmlspecialchars($baseUrl . '/?page=services', ENT_XML1, 'UTF-8') ?></link>
                <description><?= htmlspecialchars($srv['description'] ?? '', ENT_XML1, 'UTF-8') ?></description>
                <pubDate><?= $pubDate ?></pubDate>
            </item>
        <?php endforeach; ?>
        <?php foreach ($posts as $post): ?>
            <item>
                <title><?= htmlspecialchars($post['title'] ?? 'Blog Post', ENT_XML1, 'UTF-8') ?></title>
                <link><?= htmlspecialchars($baseUrl . '/blog/' . urlencode($post['id'] ?? ''), ENT_XML1, 'UTF-8') ?></link>
                <description><?= htmlspecialchars($post['excerpt'] ?? '', ENT_XML1, 'UTF-8') ?></description>
                <pubDate><?= $pubDate ?></pubDate>
            </item>
        <?php endforeach; ?>
    </channel>
</rss>
