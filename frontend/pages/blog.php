<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/content.php';

$blogPageData = getBlogPageContent();

$__seo = $blogPageData['seo'] ?? [];
renderComponent('header', [
    'title'       => !empty($__seo['metaTitle']) ? $__seo['metaTitle'] : ('Blog - ' . APP_NAME),
    'description' => !empty($__seo['metaDescription']) ? $__seo['metaDescription'] : null,
    'keywords'    => !empty($__seo['metaKeywords']) ? $__seo['metaKeywords'] : null,
    'activePage'  => 'blog',
]);
?>

<?php renderComponent('services-page/hero', ['hero' => $blogPageData['hero'] ?? []]); ?>

<?php renderComponent('blog-page/articles', ['posts' => getPublishedBlogPosts($blogPageData)]); ?>

<?php renderComponent('home2/contact'); ?>

<?php renderComponent('footer'); ?>
