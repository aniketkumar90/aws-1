<?php
/**
 * Global Helper Functions
 */

/**
 * Safely escape output for HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Render a reusable component from frontend/components/.
 *
 * @param string $name Component file name (without .php), e.g. 'header', 'navbar', 'footer'
 * @param array  $data Associative array of variables to extract into the component
 */
function renderComponent(string $name, array $data = []): void
{
    $filePath = COMPONENTS_PATH . '/' . ltrim($name, '/') . '.php';

    if (!file_exists($filePath)) {
        throw new RuntimeException("Component not found: {$name}");
    }

    extract($data, EXTR_SKIP);
    require $filePath;
}

/**
 * Generate a URL relative to BASE_URL.
 */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path !== '' ? '/' . $path : '/');
}
