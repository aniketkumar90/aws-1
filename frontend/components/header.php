<?php
require_once BACKEND_PATH . '/helpers/content.php';
$pageTitle = $title ?? APP_NAME;
$siteSettings = getSiteSettings();
$metaDesc = $description ?? ($siteSettings['metaDescription'] ?? '');
$metaKeys = $keywords ?? ($siteSettings['metaKeywords'] ?? '');
$gscMeta  = trim($siteSettings['searchConsoleMeta'] ?? '');
$headCode = trim($siteSettings['analyticsHeadCode'] ?? '');
?>
<!DOCTYPE html>
<html lang="en" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <?php if ($metaDesc !== ''): ?>
        <meta name="description" content="<?= e($metaDesc) ?>">
    <?php endif; ?>
    <?php if ($metaKeys !== ''): ?>
        <meta name="keywords" content="<?= e($metaKeys) ?>">
    <?php endif; ?>
    <link rel="sitemap" type="application/xml" title="Sitemap" href="<?= e(url('sitemap.xml')) ?>">
    <link rel="alternate" type="application/rss+xml" title="<?= e(APP_NAME) ?> RSS Feed" href="<?= e(url('rss.xml')) ?>">
    <?php
    if ($gscMeta !== '') {
        if (stripos($gscMeta, '<meta') !== false) {
            echo $gscMeta . "\n";
        } else {
            echo '<meta name="google-site-verification" content="' . e($gscMeta) . '">' . "\n";
        }
    }
    if ($headCode !== '') {
        echo $headCode . "\n";
    }
    ?>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        secondary: '#1e293b',
                    }
                }
            }
        }
    </script>
    <style>
        * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        *::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

<?php renderComponent('navbar', ['activePage' => $activePage ?? 'home']); ?>

<main class="flex-grow overflow-x-hidden">
