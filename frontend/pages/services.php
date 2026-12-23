<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/content.php';

$servicesPageData = getServicesPageContent();

$__seo = $servicesPageData['seo'] ?? [];
renderComponent('header', [
    'title'       => !empty($__seo['metaTitle']) ? $__seo['metaTitle'] : ('Services - ' . APP_NAME),
    'description' => !empty($__seo['metaDescription']) ? $__seo['metaDescription'] : null,
    'keywords'    => !empty($__seo['metaKeywords']) ? $__seo['metaKeywords'] : null,
    'activePage'  => 'services',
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
