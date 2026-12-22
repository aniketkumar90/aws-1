<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}

renderComponent('header', [
    'title' => 'Refund & Cancellation Policy - ' . APP_NAME,
    'activePage' => 'legal',
]);
?>

<?php renderComponent('legal/page', ['policyKey' => 'refund-policy']); ?>

<?php renderComponent('footer'); ?>
