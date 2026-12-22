<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/content.php';

$aboutPageData = getAboutPageContent();

renderComponent('header', [
    'title' => 'About Us - ' . APP_NAME,
    'activePage' => 'about',
]);
?>

<?php renderComponent('services-page/hero', ['hero' => $aboutPageData['hero'] ?? []]); ?>

<?php renderComponent('about-page/story-values', ['aboutData' => $aboutPageData]); ?>

<?php renderComponent('home2/contact'); ?>

<?php renderComponent('footer'); ?>
