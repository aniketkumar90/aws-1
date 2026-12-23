<?php
/**
 * Home V2 Content & Media Management Helpers (MySQL + JSON fallback)
 */

require_once BACKEND_PATH . '/config/database.php';

define('CONTENT_STORAGE_PATH', BACKEND_PATH . '/storage/home2-content.json');
define('PRODUCTS_PAGE_STORAGE_PATH', BACKEND_PATH . '/storage/products-page.json');
define('SERVICES_PAGE_STORAGE_PATH', BACKEND_PATH . '/storage/services-page.json');
define('ABOUT_PAGE_STORAGE_PATH', BACKEND_PATH . '/storage/about-page.json');
define('BLOG_PAGE_STORAGE_PATH', BACKEND_PATH . '/storage/blog-page.json');
define('POPUP_FORM_STORAGE_PATH', BACKEND_PATH . '/storage/popup-form.json');
define('SITE_SETTINGS_STORAGE_PATH', BACKEND_PATH . '/storage/site-settings.json');
define('FOOTER_STORAGE_PATH', BACKEND_PATH . '/storage/site-footer.json');
define('LEGAL_PAGES_STORAGE_PATH', BACKEND_PATH . '/storage/legal-pages.json');
define('UPLOAD_DIR_PATH', FRONTEND_PATH . '/assets/uploads');

function getDbContentKeyByPath(string $storagePath): string
{
    return match ($storagePath) {
        CONTENT_STORAGE_PATH       => 'home2_content',
        PRODUCTS_PAGE_STORAGE_PATH => 'products_page',
        SERVICES_PAGE_STORAGE_PATH => 'services_page',
        ABOUT_PAGE_STORAGE_PATH    => 'about_page',
        BLOG_PAGE_STORAGE_PATH     => 'blog_page',
        POPUP_FORM_STORAGE_PATH    => 'popup_form',
        SITE_SETTINGS_STORAGE_PATH => 'site_settings',
        FOOTER_STORAGE_PATH        => 'site_footer',
        LEGAL_PAGES_STORAGE_PATH   => 'legal_pages',
        default                    => md5($storagePath),
    };
}

function normalizeAssetPaths(mixed $value): mixed
{
    if (is_string($value)) {
        if (str_starts_with($value, '/AWS-1/frontend/')) {
            return url(ltrim(substr($value, strlen('/AWS-1')), '/'));
        }
        if (str_starts_with($value, '/frontend/')) {
            return url(ltrim($value, '/'));
        }
        return $value;
    }
    if (is_array($value)) {
        foreach ($value as $k => $v) {
            $value[$k] = normalizeAssetPaths($v);
        }
    }
    return $value;
}

function &getDbContentCache(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    $pdo = getDb();
    if (!($pdo instanceof PDO)) {
        return $cache;
    }
    try {
        $stmt = $pdo->query("SELECT `content_key`, `content_json` FROM `site_contents`");
        if ($stmt) {
            foreach ($stmt->fetchAll() as $row) {
                $decoded = json_decode((string) ($row['content_json'] ?? ''), true);
                if (is_array($decoded)) {
                    $cache[$row['content_key']] = normalizeAssetPaths($decoded);
                }
            }
        }
    } catch (Throwable $e) {
        ensureDatabaseSchemaAndSeed($pdo);
    }
    return $cache;
}

function getDbContent(string $key): ?array
{
    $cache = getDbContentCache();
    return $cache[$key] ?? null;
}

function saveDbContent(string $key, array $data): bool
{
    $pdo = getDb();
    if (!($pdo instanceof PDO)) {
        return false;
    }
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }
    $stmt = $pdo->prepare("
        INSERT INTO `site_contents` (`content_key`, `content_json`) VALUES (:k, :j)
        ON DUPLICATE KEY UPDATE `content_json` = VALUES(`content_json`)
    ");
    $ok = $stmt->execute([':k' => $key, ':j' => $json]);
    if ($ok) {
        $cache = &getDbContentCache();
        $cache[$key] = $data;
    }
    return $ok;
}

/**
 * Load Home V2 content from MySQL (auto-seeds from defaults on first run).
 */
function getHome2Content(): array
{
    $dbData = getDbContent('home2_content');
    if (is_array($dbData)) {
        if (!empty($dbData['hero']['centerImage']) && str_starts_with($dbData['hero']['centerImage'], '/frontend/')) {
            $dbData['hero']['centerImage'] = url(ltrim($dbData['hero']['centerImage'], '/'));
        }
        if (!empty($dbData['about']['image']) && str_starts_with($dbData['about']['image'], '/frontend/')) {
            $dbData['about']['image'] = url(ltrim($dbData['about']['image'], '/'));
        }
        if (empty($dbData['industries'])) {
            $dbData['industries'] = require BACKEND_PATH . '/data/home2-industries.php';
        }
        if (empty($dbData['works'])) {
            $dbData['works'] = require BACKEND_PATH . '/data/home2-works.php';
        }
        return $dbData;
    }

    if (file_exists(CONTENT_STORAGE_PATH)) {
        $raw = file_get_contents(CONTENT_STORAGE_PATH);
        $decoded = json_decode($raw ?: '', true);
        if (is_array($decoded)) {
            if (!empty($decoded['hero']['centerImage']) && str_starts_with($decoded['hero']['centerImage'], '/frontend/')) {
                $decoded['hero']['centerImage'] = url(ltrim($decoded['hero']['centerImage'], '/'));
            }
            if (!empty($decoded['about']['image']) && str_starts_with($decoded['about']['image'], '/frontend/')) {
                $decoded['about']['image'] = url(ltrim($decoded['about']['image'], '/'));
            }
            return $decoded;
        }
    }

    $hero = require BACKEND_PATH . '/data/home2-hero.php';
    $servicesData = require BACKEND_PATH . '/data/home2-services.php';
    $about = require BACKEND_PATH . '/data/home2-about.php';

    $defaults = [
        'sectionsEnabled' => [
            'banner' => true,
            'stats' => true,
            'about' => true,
            'products' => true,
            'services' => true,
        ],
        'hero' => $hero,
        'stats' => $servicesData['stats'] ?? [],
        'products' => $servicesData['products'] ?? [],
        'services' => $servicesData['services'] ?? [],
        'about' => $about,
    ];

    saveHome2Content($defaults);
    return $defaults;
}

/**
 * Persist Home V2 content array to JSON storage.
 */
function saveHome2Content(array $data): bool
{
    $savedDb = saveDbContent('home2_content', $data);
    $dir = dirname(CONTENT_STORAGE_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return $savedDb;
    }

    $savedFile = file_put_contents(CONTENT_STORAGE_PATH, $json, LOCK_EX) !== false;
    return $savedDb || $savedFile;
}

/**
 * Handle an optional image upload from $_FILES; returns new URL or fallback URL.
 */
function handleAdminImageUpload(array $file, string $fallbackUrl, bool $allowSvg = false): string
{
    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return trim($fallbackUrl);
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if ($allowSvg) {
        $allowedExts[] = 'svg';
    }
    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        return trim($fallbackUrl);
    }

    if ($ext === 'svg') {
        $svgBody = @file_get_contents($file['tmp_name']);
        if ($svgBody === false || stripos($svgBody, '<svg') === false) {
            return trim($fallbackUrl);
        }
    } else {
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return trim($fallbackUrl);
        }
    }

    if (!is_dir(UPLOAD_DIR_PATH)) {
        mkdir(UPLOAD_DIR_PATH, 0755, true);
    }

    $filename = 'media_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destination = UPLOAD_DIR_PATH . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return url('frontend/assets/uploads/' . $filename);
    }

    return trim($fallbackUrl);
}

/**
 * Load JSON page content from storage, auto-seeding from a PHP data file on first run.
 */
function loadJsonPageContent(string $storagePath, string $defaultDataFile): array
{
    $key = getDbContentKeyByPath($storagePath);
    $dbData = getDbContent($key);
    if (is_array($dbData)) {
        return $dbData;
    }

    if (file_exists($storagePath)) {
        $raw = file_get_contents($storagePath);
        $decoded = json_decode($raw ?: '', true);
        if (is_array($decoded)) {
            saveDbContent($key, $decoded);
            return $decoded;
        }
    }

    $defaults = require $defaultDataFile;
    saveJsonPageContent($storagePath, $defaults);
    return $defaults;
}

/**
 * Persist JSON page content array to MySQL & fallback file storage.
 */
function saveJsonPageContent(string $storagePath, array $data): bool
{
    $key = getDbContentKeyByPath($storagePath);
    $savedDb = saveDbContent($key, $data);

    $dir = dirname($storagePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return $savedDb;
    }

    $savedFile = file_put_contents($storagePath, $json, LOCK_EX) !== false;
    return $savedDb || $savedFile;
}

function getProductsPageContent(): array
{
    $data = loadJsonPageContent(PRODUCTS_PAGE_STORAGE_PATH, BACKEND_PATH . '/data/products-page.php');
    if (!isset($data['faqs'])) {
        $defaults = require BACKEND_PATH . '/data/products-page.php';
        $data['faqs'] = $defaults['faqs'] ?? [];
    }
    return $data;
}

function saveProductsPageContent(array $data): bool
{
    return saveJsonPageContent(PRODUCTS_PAGE_STORAGE_PATH, $data);
}

function getServicesPageContent(): array
{
    return loadJsonPageContent(SERVICES_PAGE_STORAGE_PATH, BACKEND_PATH . '/data/services-page.php');
}

function saveServicesPageContent(array $data): bool
{
    return saveJsonPageContent(SERVICES_PAGE_STORAGE_PATH, $data);
}

function getAboutPageContent(): array
{
    $data = loadJsonPageContent(ABOUT_PAGE_STORAGE_PATH, BACKEND_PATH . '/data/about-page.php');
    if (empty($data['blocks']) || empty($data['whyChoose'])) {
        $defaults = require BACKEND_PATH . '/data/about-page.php';
        $data = array_merge($defaults, $data);
        if (empty($data['blocks'])) {
            $data['blocks'] = $defaults['blocks'];
        }
        if (empty($data['whyChoose'])) {
            $data['whyChoose'] = $defaults['whyChoose'];
        }
        if (empty($data['intro'])) {
            $data['intro'] = $defaults['intro'];
        }
    }
    return $data;
}

function saveAboutPageContent(array $data): bool
{
    return saveJsonPageContent(ABOUT_PAGE_STORAGE_PATH, $data);
}

function getBlogPageContent(): array
{
    return loadJsonPageContent(BLOG_PAGE_STORAGE_PATH, BACKEND_PATH . '/data/blog-page.php');
}

function isBlogPostPublished(array $post): bool
{
    return strtolower((string) ($post['status'] ?? 'published')) !== 'draft';
}

function getPublishedBlogPosts(?array $blogPageData = null): array
{
    $posts = ($blogPageData ?? getBlogPageContent())['posts'] ?? [];
    return array_values(array_filter($posts, 'isBlogPostPublished'));
}

function saveBlogPageContent(array $data): bool
{
    return saveJsonPageContent(BLOG_PAGE_STORAGE_PATH, $data);
}

function getPopupFormSettings(): array
{
    $defaults = [
        'enabled'       => true,
        'autoOpenDelay' => 5,
        'badge'         => 'Free Consultation',
        'heading'       => "Let's Build Something Great Together",
        'description'   => 'Share your project requirements and our team will reach out within 24 hours with a tailored roadmap & quote.',
        'ctaText'       => 'Send Request',
        'email'         => 'info@addymize.in',
        'phone'         => '+91 8789414340',
        'highlights'    => [
            '24-Hour Expert Response',
            'Free Strategy & Quote',
            '100% Custom Solution',
        ],
        'interests'     => [
            'Addymize CRM',
            'Addymize HRMS',
            'Website Design & Development',
            'SEO & Digital Marketing',
            'E-Commerce Solution',
            'Custom Web App',
        ],
        'enabledPages' => [
            'home'             => true,
            'products'         => true,
            'services'         => true,
            'about'            => true,
            'blog'             => true,
            'blog-post'        => true,
            'privacy-policy'   => false,
            'terms-of-service' => false,
            'refund-policy'    => false,
        ],
        'enabledButtons' => [
            'navbarContact' => true,
            'heroCta'       => true,
            'cardCta'       => true,
            'footerCta'     => true,
        ],
    ];

    $dbData = getDbContent('popup_form');
    if (is_array($dbData)) {
        return array_merge($defaults, $dbData);
    }

    if (file_exists(POPUP_FORM_STORAGE_PATH)) {
        $raw = file_get_contents(POPUP_FORM_STORAGE_PATH);
        $decoded = json_decode($raw ?: '', true);
        if (is_array($decoded)) {
            return array_merge($defaults, $decoded);
        }
    }

    savePopupFormSettings($defaults);
    return $defaults;
}

function savePopupFormSettings(array $data): bool
{
    return saveJsonPageContent(POPUP_FORM_STORAGE_PATH, $data);
}

function getSiteSettings(): array
{
    $defaults = [
        'metaDescription'   => 'Addymize Web Solutions builds custom websites, CRM & HRMS software, e-commerce platforms, and ROI-driven digital marketing.',
        'metaKeywords'      => 'Addymize, Web Solutions, CRM, HRMS, Web Development, SEO, Digital Marketing',
        'searchConsoleMeta' => '',
        'analyticsHeadCode' => '',
        'customBodyCode'    => '',
        'leadNotifyEnabled' => false,
        'smtpEmail'            => '',
        'smtpAppPassword'      => '',
        'leadNotifyToEmail'    => '',
        'forgotPasswordEmails' => '',
    ];

    $dbData = getDbContent('site_settings');
    if (is_array($dbData)) {
        return array_merge($defaults, $dbData);
    }

    if (file_exists(SITE_SETTINGS_STORAGE_PATH)) {
        $raw = file_get_contents(SITE_SETTINGS_STORAGE_PATH);
        $decoded = json_decode($raw ?: '', true);
        if (is_array($decoded)) {
            return array_merge($defaults, $decoded);
        }
    }

    saveSiteSettings($defaults);
    return $defaults;
}

function saveSiteSettings(array $data): bool
{
    return saveJsonPageContent(SITE_SETTINGS_STORAGE_PATH, $data);
}

function getFooterSettings(): array
{
    $defaults = [
        'description'   => 'At Addymize, we create brands, drive engagement, and transform clicks into profitable business outcomes.',
        'address'       => '425, 4th Floor Tower B, Logix Technova, Sector 132, Noida',
        'mapsUrl'       => 'https://www.google.com/maps/search/?api=1&query=425,+4th+Floor+Tower+B,+Logix+Technova,+Sector+132,+Noida',
        'phone'         => '+91 8789414340',
        'email'         => 'info@addymize.in',
        'facebook'      => '#facebook',
        'linkedin'      => '#linkedin',
        'instagram'     => '#instagram',
        'productsTitle' => 'Products',
        'productsLinks' => [
            ['label' => 'Addymize CRM', 'href' => '?page=products#crm'],
            ['label' => 'Addymize HRMS', 'href' => '?page=products#hrms'],
            ['label' => 'All Products', 'href' => '?page=products'],
        ],
        'servicesTitle' => 'Services',
        'servicesLinks' => [
            ['label' => 'UI/UX & Brand Design', 'href' => '?page=services'],
            ['label' => 'Web Development', 'href' => '?page=services'],
            ['label' => 'SEO & Digital Marketing', 'href' => '?page=services'],
            ['label' => 'E-Commerce Solutions', 'href' => '?page=services'],
            ['label' => 'CRM & ERP Integration', 'href' => '?page=services'],
        ],
        'companyTitle'  => 'Company',
        'companyLinks'  => [
            ['label' => 'Home', 'href' => '?page=home'],
            ['label' => 'About', 'href' => '?page=about'],
            ['label' => 'Blog', 'href' => '?page=blog'],
            ['label' => 'Case Studies', 'href' => '?page=home#case-studies'],
            ['label' => 'Contact', 'href' => '#get-a-quote'],
        ],
        'payTitle'      => 'Payments',
        'payText'       => 'Quick & secure project or invoice payment.',
        'payButtonText' => 'Pay Now',
        'payButtonUrl'  => 'pay',
        'copyright'     => APP_NAME . '. All rights reserved.',
    ];

    $dbData = getDbContent('site_footer');
    if (is_array($dbData)) {
        return array_merge($defaults, $dbData);
    }

    if (file_exists(FOOTER_STORAGE_PATH)) {
        $raw = file_get_contents(FOOTER_STORAGE_PATH);
        $decoded = json_decode($raw ?: '', true);
        if (is_array($decoded)) {
            return array_merge($defaults, $decoded);
        }
    }

    saveFooterSettings($defaults);
    return $defaults;
}

function saveFooterSettings(array $data): bool
{
    return saveJsonPageContent(FOOTER_STORAGE_PATH, $data);
}

function getLegalPagesContent(): array
{
    return loadJsonPageContent(LEGAL_PAGES_STORAGE_PATH, BACKEND_PATH . '/data/legal-pages.php');
}

function saveLegalPagesContent(array $data): bool
{
    return saveJsonPageContent(LEGAL_PAGES_STORAGE_PATH, $data);
}

function getPublicBaseUrl(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base   = defined('BASE_PATH') ? BASE_PATH : '';
    return $scheme . '://' . $host . $base;
}
