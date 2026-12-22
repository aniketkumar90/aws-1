<?php
/**
 * MySQL / MariaDB PDO Connection & Auto-Migration Helper
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'addymize_db');
define('DB_USER', 'root');
define('DB_PASS', '');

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

    try {
        $serverDsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', DB_HOST, DB_PORT);
        $conn = new PDO($serverDsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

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

    // Seed default admin if admins table is empty
    $adminCount = (int) $pdo->query("SELECT COUNT(*) FROM `admins`")->fetchColumn();
    if ($adminCount === 0) {
        $stmt = $pdo->prepare("INSERT INTO `admins` (`email`, `name`, `password_hash`) VALUES (:email, :name, :hash)");
        $stmt->execute([
            ':email' => 'admin@addymize.com',
            ':name'  => 'Addymize Admin',
            ':hash'  => password_hash('Admin@123', PASSWORD_DEFAULT),
        ]);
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
        'home2_content' => BACKEND_PATH . '/storage/home2-content.json',
        'products_page' => BACKEND_PATH . '/storage/products-page.json',
        'services_page' => BACKEND_PATH . '/storage/services-page.json',
        'popup_form'    => BACKEND_PATH . '/storage/popup-form.json',
        'site_settings' => BACKEND_PATH . '/storage/site-settings.json',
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
}
