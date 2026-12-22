<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/content.php';

$servicesPageData = getServicesPageContent();

renderComponent('header', [
    'title' => 'Services - ' . APP_NAME,
    'activePage' => 'services',
]);
?>

<?php renderComponent('services-page/hero', ['hero' => $servicesPageData['hero'] ?? []]); ?>

<?php renderComponent('services-page/grid', ['services' => $servicesPageData['services'] ?? []]); ?>

<?php renderComponent('services-page/process-faq', [
    'process' => $servicesPageData['process'] ?? [],
    'technologies' => $servicesPageData['technologies'] ?? [],
    'faqs' => $servicesPageData['faqs'] ?? [],
]); ?>

<?php renderComponent('home2/contact'); ?>

<?php renderComponent('footer'); ?>
