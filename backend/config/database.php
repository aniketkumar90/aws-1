<?php
/**
 * MySQL / MariaDB PDO Connection & Auto-Migration Helper
 */

/**
 * SINGLE-POINT DATABASE CONFIGURATION
 * On live hosting (cPanel / Hostinger / VPS), update ONLY these 5 values
 * (or set DB_HOST / DB_PORT / DB_NAME / DB_USER / DB_PASS environment variables).
 */
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'addymize_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

/**
 * Get shared PDO connection (auto-creates database, tables, and migrates JSON data on first run).
 */
function getDb(): ?PDO
{
    static $pdo = null;
    static $failed = false;

    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if ($failed) {
        return null;
    }

    // Fast pre-check so offline MySQL never stalls page loads for 4+ seconds
    $probe = @fsockopen(DB_HOST, (int) DB_PORT, $errno, $errstr, 0.15);
    if (!$probe) {
        $failed = true;
        return null;
    }
    fclose($probe);

    $pdoOpts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 2,
    ];

    try {
        $dbDsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dbDsn, DB_USER, DB_PASS, $pdoOpts);
        return $pdo;
    } catch (PDOException $firstErr) {
        // Only auto-create DB when error is Unknown Database (1049)
        if ((int) ($firstErr->errorInfo[1] ?? 0) !== 1049) {
            $failed = true;
            return null;
        }
        try {
            $serverDsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', DB_HOST, DB_PORT);
            $conn = new PDO($serverDsn, DB_USER, DB_PASS, $pdoOpts);

            $conn->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $conn->exec("USE `" . DB_NAME . "`");

            ensureDatabaseSchemaAndSeed($conn);
            $pdo = $conn;
            return $pdo;
        } catch (Throwable $e) {
            $failed = true;
            return null;
        }
    }
}

/**
 * Ensure tables exist and migrate any existing JSON storage into MySQL once.
 */
function ensureDatabaseSchemaAndSeed(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `email` VARCHAR(150) NOT NULL UNIQUE,
            `name` VARCHAR(120) NOT NULL,
            `password_hash` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `leads` (
            `id` VARCHAR(32) NOT NULL PRIMARY KEY,
            `name` VARCHAR(150) NOT NULL,
            `email` VARCHAR(150) NOT NULL,
            `phone` VARCHAR(60) DEFAULT '',
            `interest` VARCHAR(150) DEFAULT '',
            `message` TEXT,
            `status` VARCHAR(40) NOT NULL DEFAULT 'new',
            `assigned_to` VARCHAR(100) NOT NULL DEFAULT '',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_leads_status` (`status`),
            INDEX `idx_leads_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `site_contents` (
            `content_key` VARCHAR(80) NOT NULL PRIMARY KEY,
            `content_json` LONGTEXT NOT NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `payments` (
            `id` VARCHAR(32) NOT NULL PRIMARY KEY,
            `order_id` VARCHAR(80) NOT NULL DEFAULT '',
            `payment_id` VARCHAR(80) NOT NULL DEFAULT '',
            `name` VARCHAR(150) NOT NULL,
            `email` VARCHAR(150) NOT NULL,
            `phone` VARCHAR(60) DEFAULT '',
            `project_ref` VARCHAR(160) DEFAULT '',
            `amount_inr` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            `currency` VARCHAR(10) NOT NULL DEFAULT 'INR',
            `status` VARCHAR(24) NOT NULL DEFAULT 'pending',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_payments_status` (`status`),
            INDEX `idx_payments_order` (`order_id`),
            INDEX `idx_payments_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Seed default admin if admins table is empty
    $adminCount = (int) $pdo->query("SELECT COUNT(*) FROM `admins`")->fetchColumn();
    if ($adminCount === 0) {
        $stmt = $pdo->prepare("INSERT INTO `admins` (`email`, `name`, `password_hash`) VALUES (:email, :name, :hash)");
        $stmt->execute([
            ':email' => 'addymize@admin.com',
            ':name'  => 'Addymize Admin',
            ':hash'  => password_hash('admin@123', PASSWORD_DEFAULT),
        ]);
    } else {
        // Migrate legacy placeholder admin@addymize.com to addymize@admin.com if present
        $legacyStmt = $pdo->prepare("SELECT `id` FROM `admins` WHERE LOWER(`email`) = 'admin@addymize.com' LIMIT 1");
        $legacyStmt->execute();
        if ($legacyStmt->fetchColumn()) {
            $upd = $pdo->prepare("UPDATE `admins` SET `email` = 'addymize@admin.com', `password_hash` = :hash WHERE LOWER(`email`) = 'admin@addymize.com'");
            $upd->execute([':hash' => password_hash('admin@123', PASSWORD_DEFAULT)]);
        }
    }

    // Migrate existing JSON leads into MySQL if leads table is empty
    $leadsCount = (int) $pdo->query("SELECT COUNT(*) FROM `leads`")->fetchColumn();
    $leadsJsonPath = BACKEND_PATH . '/storage/leads.json';
    if ($leadsCount === 0 && file_exists($leadsJsonPath)) {
        $decoded = json_decode((string) file_get_contents($leadsJsonPath), true);
        if (is_array($decoded) && !empty($decoded)) {
            $ins = $pdo->prepare("
                INSERT IGNORE INTO `leads` (`id`, `name`, `email`, `phone`, `interest`, `message`, `status`, `assigned_to`, `created_at`)
                VALUES (:id, :name, :email, :phone, :interest, :message, :status, :assigned_to, :created_at)
            ");
            foreach ($decoded as $row) {
                $ins->execute([
                    ':id'          => (string) ($row['id'] ?? bin2hex(random_bytes(6))),
                    ':name'        => (string) ($row['name'] ?? ''),
                    ':email'       => (string) ($row['email'] ?? ''),
                    ':phone'       => (string) ($row['phone'] ?? ''),
                    ':interest'    => (string) ($row['interest'] ?? ''),
                    ':message'     => (string) ($row['message'] ?? ''),
                    ':status'      => (string) ($row['status'] ?? 'new'),
                    ':assigned_to' => (string) ($row['assigned_to'] ?? ''),
                    ':created_at'  => (string) ($row['created_at'] ?? date('Y-m-d H:i:s')),
                ]);
            }
        }
    }

    // Migrate existing JSON site_contents into MySQL if missing
    $jsonKeyMap = [
        'home2_content'    => BACKEND_PATH . '/storage/home2-content.json',
        'products_page'    => BACKEND_PATH . '/storage/products-page.json',
        'services_page'    => BACKEND_PATH . '/storage/services-page.json',
        'about_page'       => BACKEND_PATH . '/storage/about-page.json',
        'blog_page'        => BACKEND_PATH . '/storage/blog-page.json',
        'popup_form'       => BACKEND_PATH . '/storage/popup-form.json',
        'site_settings'    => BACKEND_PATH . '/storage/site-settings.json',
        'site_footer'      => BACKEND_PATH . '/storage/site-footer.json',
        'legal_pages'      => BACKEND_PATH . '/storage/legal-pages.json',
        'payment_settings' => BACKEND_PATH . '/storage/payment-settings.json',
    ];
    $checkStmt = $pdo->prepare("SELECT 1 FROM `site_contents` WHERE `content_key` = :k LIMIT 1");
    $putStmt   = $pdo->prepare("INSERT INTO `site_contents` (`content_key`, `content_json`) VALUES (:k, :j)");

    foreach ($jsonKeyMap as $key => $path) {
        if (!file_exists($path)) {
            continue;
        }
        $checkStmt->execute([':k' => $key]);
        if ($checkStmt->fetchColumn()) {
            continue;
        }
        $raw = file_get_contents($path);
        if ($raw !== false && json_decode($raw, true) !== null) {
            $putStmt->execute([':k' => $key, ':j' => $raw]);
        }
    }

    // Migrate existing JSON payments into MySQL if payments table is empty
    $paymentsCount = (int) $pdo->query("SELECT COUNT(*) FROM `payments`")->fetchColumn();
    $paymentsJsonPath = BACKEND_PATH . '/storage/payments.json';
    if ($paymentsCount === 0 && file_exists($paymentsJsonPath)) {
        $decoded = json_decode((string) file_get_contents($paymentsJsonPath), true);
        if (is_array($decoded) && !empty($decoded)) {
            $insPay = $pdo->prepare("
                INSERT IGNORE INTO `payments` (`id`, `order_id`, `payment_id`, `name`, `email`, `phone`, `project_ref`, `amount_inr`, `currency`, `status`, `created_at`)
                VALUES (:id, :order_id, :payment_id, :name, :email, :phone, :project_ref, :amount_inr, :currency, :status, :created_at)
            ");
            foreach ($decoded as $row) {
                $insPay->execute([
                    ':id'          => (string) ($row['id'] ?? ('PAY' . strtoupper(bin2hex(random_bytes(5))))),
                    ':order_id'    => (string) ($row['order_id'] ?? ''),
                    ':payment_id'  => (string) ($row['payment_id'] ?? ''),
                    ':name'        => (string) ($row['name'] ?? ''),
                    ':email'       => (string) ($row['email'] ?? ''),
                    ':phone'       => (string) ($row['phone'] ?? ''),
                    ':project_ref' => (string) ($row['project_ref'] ?? ''),
                    ':amount_inr'  => (float) ($row['amount_inr'] ?? 0),
                    ':currency'    => (string) ($row['currency'] ?? 'INR'),
                    ':status'      => (string) ($row['status'] ?? 'pending'),
                    ':created_at'  => (string) ($row['created_at'] ?? date('Y-m-d H:i:s')),
                ]);
            }
        }
    }
}
