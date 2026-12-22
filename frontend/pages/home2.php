<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/content.php';

$siteContent = getHome2Content();
$sections = $siteContent['sectionsEnabled'] ?? [];

renderComponent('header', [
    'title' => APP_NAME,
    'activePage' => 'home',
]);
?>

<?php if ($sections['banner'] ?? true): ?>
    <?php renderComponent('home2/banner', ['hero' => $siteContent['hero'] ?? []]); ?>
<?php endif; ?>

<?php if ($sections['stats'] ?? true): ?>
    <?php renderComponent('home2/stats', ['stats' => $siteContent['stats'] ?? []]); ?>
<?php endif; ?>

<?php if ($sections['about'] ?? true): ?>
    <?php renderComponent('home2/about', ['about' => $siteContent['about'] ?? []]); ?>
<?php endif; ?>

<?php if (($sections['products'] ?? true) || ($sections['services'] ?? true)): ?>
    <?php renderComponent('home2/services', [
        'servicesData' => [
            'products' => $siteContent['products'] ?? [],
            'services' => $siteContent['services'] ?? [],
        ],
        'showProducts' => ($sections['products'] ?? true),
        'showServices' => ($sections['services'] ?? true),
    ]); ?>
<?php endif; ?>

<?php renderComponent('home2/works', ['works' => $siteContent['works'] ?? []]); ?>

<?php renderComponent('home2/industries', ['industriesData' => $siteContent['industries'] ?? []]); ?>

<?php renderComponent('home2/contact'); ?>

<?php renderComponent('footer'); ?>
