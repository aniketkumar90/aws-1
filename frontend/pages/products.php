<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/content.php';

$productsPageData = getProductsPageContent();

renderComponent('header', [
    'title' => 'Products - ' . APP_NAME,
    'activePage' => 'products',
]);
?>

<?php renderComponent('services-page/hero', ['hero' => $productsPageData['hero'] ?? []]); ?>

<?php renderComponent('products-page/showcase', [
    'products' => $productsPageData['products'] ?? [],
]); ?>

<?php renderComponent('products-page/benefits', ['benefits' => $productsPageData['benefits'] ?? []]); ?>

<?php renderComponent('products-page/faq', ['faqs' => $productsPageData['faqs'] ?? []]); ?>

<?php renderComponent('home2/contact'); ?>

<?php renderComponent('footer'); ?>
