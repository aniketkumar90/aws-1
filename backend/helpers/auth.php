<?php
/**
 * Admin Authentication, Secure Sessions & CSRF Helpers
 */

require_once BACKEND_PATH . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') == 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Default Admin Credentials
define('ADMIN_EMAIL', 'addymize@admin.com');
define('ADMIN_NAME', 'Addymize Admin');
define('ADMIN_SESSION_TIMEOUT', 7200); // 2 hours inactivity timeout
define('ADMIN_FALLBACK_AUTH_FILE', BACKEND_PATH . '/storage/admin-auth.json');

function getAdminFallbackPasswordHash(): string
{
    if (file_exists(ADMIN_FALLBACK_AUTH_FILE)) {
        $data = json_decode((string) file_get_contents(ADMIN_FALLBACK_AUTH_FILE), true);
        if (!empty($data['password_hash'])) {
            return (string) $data['password_hash'];
        }
    }
    return password_hash('admin@123', PASSWORD_DEFAULT);
}

/**
 * Generate or return the session CSRF token.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate submitted CSRF token.
 */
function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check if an admin user is currently authenticated and session is not expired.
 */
function isAdminLoggedIn(): bool
{
    if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        return false;
    }
    $lastActive = (int) ($_SESSION['admin_last_active'] ?? 0);
    if ($lastActive > 0 && (time() - $lastActive) > ADMIN_SESSION_TIMEOUT) {
        logoutAdmin();
        return false;
    }
    $_SESSION['admin_last_active'] = time();
    return true;
}

/**
 * Redirect unauthenticated users to the admin login page.
 */
function requireAdminAuth(): void
{
    if (!isAdminLoggedIn()) {
        header('Location: ' . url('?page=admin-login'));
        exit;
    }
}

/**
 * Check whether an email belongs to an admin account.
 */
function isValidAdminEmail(string $email): bool
{
    $normalized = strtolower(trim($email));
    if ($normalized === '') {
        return false;
    }
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        try {
            $stmt = $pdo->prepare("SELECT 1 FROM `admins` WHERE LOWER(`email`) = :email LIMIT 1");
            $stmt->execute([':email' => $normalized]);
            return (bool) $stmt->fetchColumn();
        } catch (Throwable $e) {
            return $normalized === strtolower(ADMIN_EMAIL);
        }
    }
    return $normalized === strtolower(ADMIN_EMAIL);
}

/**
 * Update admin password in MySQL (and fallback JSON file when offline).
 */
function updateAdminPassword(string $email, string $newPassword): bool
{
    $normalized = strtolower(trim($email));
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);

    $savedDb = false;
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        try {
            $stmt = $pdo->prepare("UPDATE `admins` SET `password_hash` = :hash WHERE LOWER(`email`) = :email");
            $stmt->execute([':hash' => $hash, ':email' => $normalized]);
            $savedDb = $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            $savedDb = false;
        }
    }

    $savedFile = false;
    if ($normalized === strtolower(ADMIN_EMAIL)) {
        $dir = dirname(ADMIN_FALLBACK_AUTH_FILE);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $json = json_encode(['email' => ADMIN_EMAIL, 'password_hash' => $hash], JSON_PRETTY_PRINT);
        $savedFile = $json !== false && file_put_contents(ADMIN_FALLBACK_AUTH_FILE, $json, LOCK_EX) !== false;
    }

    return $savedDb || $savedFile;
}

/**
 * Attempt admin login and regenerate session on success.
 */
function attemptAdminLogin(string $email, string $password): bool
{
    $normalizedEmail = strtolower(trim($email));
    $pdo = getDb();

    if ($pdo instanceof PDO) {
        try {
            ensureDatabaseSchemaAndSeed($pdo);
            $stmt = $pdo->prepare("SELECT `email`, `name`, `password_hash` FROM `admins` WHERE LOWER(`email`) = :email LIMIT 1");
            $stmt->execute([':email' => $normalizedEmail]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_last_active'] = time();
                return true;
            }
            return false;
        } catch (Throwable $e) {
            // Fall through to local fallback only on DB query failure
        }
    }

    if ($normalizedEmail !== strtolower(ADMIN_EMAIL)) {
        return false;
    }

    if (!password_verify($password, getAdminFallbackPasswordHash())) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = ADMIN_EMAIL;
    $_SESSION['admin_name'] = ADMIN_NAME;
    $_SESSION['admin_last_active'] = time();

    return true;
}

/**
 * Log out the current admin user.
 */
function logoutAdmin(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}
