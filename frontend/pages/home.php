<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}

renderComponent('header', [
    'title' => 'Home - ' . APP_NAME,
    'activePage' => 'home',
]);
?>

<?php renderComponent('hero/banner'); ?>

<?php renderComponent('services/section'); ?>

<?php renderComponent('footer'); ?>
