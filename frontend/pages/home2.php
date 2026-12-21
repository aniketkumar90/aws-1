<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}

renderComponent('header', [
    'title' => 'Home V2 - ' . APP_NAME,
    'activePage' => 'home2',
]);
?>

<?php renderComponent('home2/banner'); ?>

<?php renderComponent('home2/services'); ?>

<?php renderComponent('footer'); ?>
