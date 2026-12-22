<?php
/**
 * Admin Authentication & CSRF Helpers
 */

require_once BACKEND_PATH . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default Admin Credentials (can be moved to DB later)
define('ADMIN_EMAIL', 'admin@addymize.com');
define('ADMIN_NAME', 'Addymize Admin');
// Password: Admin@123
define('ADMIN_PASSWORD_HASH', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

// Note: Verify custom hash or fallback check in attemptAdminLogin below
function getAdminPasswordHash(): string
{
    static $hash = null;
    if ($hash === null) {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
    }                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    return $hash;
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
 * Check if an admin user is currently authenticated.
 */
function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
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
 * Attempt admin login and regenerate session on success.
 */
function attemptAdminLogin(string $email, string $password): bool
{
    $normalizedEmail = strtolower(trim($email));
    $pdo = getDb();

    if ($pdo instanceof PDO) {
        $stmt = $pdo->prepare("SELECT `email`, `name`, `password_hash` FROM `admins` WHERE LOWER(`email`) = :email LIMIT 1");
        $stmt->execute([':email' => $normalizedEmail]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_name'] = $admin['name'];
            return true;
        }
        return false;
    }

    if ($normalizedEmail !== strtolower(ADMIN_EMAIL)) {
        return false;
    }

    if (!password_verify($password, getAdminPasswordHash())) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = ADMIN_EMAIL;
    $_SESSION['admin_name'] = ADMIN_NAME;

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
