<?php
require_once BACKEND_PATH . '/helpers/content.php';

header('Content-Type: application/xml; charset=utf-8');

$baseUrl = getPublicBaseUrl();
$today   = date('Y-m-d');

$pages = [
    ['loc' => $baseUrl . '/',                       'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => $baseUrl . '/?page=products',         'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => $baseUrl . '/?page=services',         'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => $baseUrl . '/?page=about',            'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => $baseUrl . '/blog',                   'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => $baseUrl . '/?page=privacy-policy',   'priority' => '0.4', 'changefreq' => 'monthly'],
    ['loc' => $baseUrl . '/?page=terms-of-service', 'priority' => '0.4', 'changefreq' => 'monthly'],
    ['loc' => $baseUrl . '/?page=refund-policy',    'priority' => '0.4', 'changefreq' => 'monthly'],
];

foreach (getPublishedBlogPosts() as $bp) {
    if (!empty($bp['id'])) {
        $pages[] = [
            'loc'        => $baseUrl . '/blog/' . urlencode($bp['id']),
            'priority'   => '0.7',
            'changefreq' => 'monthly',
        ];
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $item): ?>
    <url>
        <loc><?= htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') ?></loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq><?= $item['changefreq'] ?></changefreq>
        <priority><?= $item['priority'] ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
