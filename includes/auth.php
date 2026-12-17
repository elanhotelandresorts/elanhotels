<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ActivityLogRepository.php';

/**
 * ÉLAN Jawai — Admin Authentication, Secure Sessions, CSRF, Rate Limiting & RBAC Middleware
 */
final class Auth
{
    private const IDLE_TIMEOUT_SECONDS = 1800; // 30 minutes
    private const MAX_FAILED_ATTEMPTS = 5;
    private const LOCKOUT_MINUTES = 15;

    private static ?array $currentUser = null;
    private static ?array $currentPermissions = null;

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_name('ELAN_ADMIN_SID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        // Enforce idle timeout for logged-in sessions
        if (!empty($_SESSION['admin_user_id'])) {
            $last = (int) ($_SESSION['admin_last_activity'] ?? 0);
            if ($last > 0 && (time() - $last) > self::IDLE_TIMEOUT_SECONDS) {
                self::clearSession();
                $_SESSION['flash_error'] = 'Your session timed out due to inactivity. Please sign in again.';
                return;
            }
            $_SESSION['admin_last_activity'] = time();
        }
    }

    public static function clientIp(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        return substr($ip, 0, 45);
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::csrfToken()) . '">';
    }

    public static function verifyCsrf(?string $token = null): bool
    {
        self::startSession();
        $sessionToken = (string) ($_SESSION['csrf_token'] ?? '');
        $provided = $token ?? (string) ($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return $sessionToken !== '' && $provided !== '' && hash_equals($sessionToken, $provided);
    }

    public static function requireCsrf(): void
    {
        if (!self::verifyCsrf()) {
            http_response_code(403);
            exit('Invalid or expired CSRF token. Please go back, refresh the page, and try again.');
        }
    }

    public static function isRateLimited(string $email): bool
    {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return false;
        }
        try {
            $ip = self::clientIp();
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM `login_attempts`
                 WHERE `succeeded` = 0
                   AND `attempted_at` >= (NOW() - INTERVAL ? MINUTE)
                   AND (`ip_address` = ? OR `email` = ?)'
            );
            $stmt->execute([self::LOCKOUT_MINUTES, $ip, strtolower(trim($email))]);
            return ((int) $stmt->fetchColumn()) >= self::MAX_FAILED_ATTEMPTS;
        } catch (Throwable $e) {
            error_log('[ÉLAN Auth::isRateLimited] ' . $e->getMessage());
            return false;
        }
    }

    private static function recordAttempt(string $email, bool $succeeded): void
    {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return;
        }
        try {
            $stmt = $pdo->prepare('INSERT INTO `login_attempts` (`email`, `ip_address`, `succeeded`) VALUES (?, ?, ?)');
            $stmt->execute([strtolower(trim($email)), self::clientIp(), $succeeded ? 1 : 0]);
        } catch (Throwable $e) {
            error_log('[ÉLAN Auth::recordAttempt] ' . $e->getMessage());
        }
    }

    /**
     * Attempt login. Returns [bool $ok, string $errorMessage].
     */
    public static function attemptLogin(string $email, string $password): array
    {
        self::startSession();
        $emailClean = strtolower(trim($email));

        if ($emailClean === '' || $password === '') {
            return [false, 'Please enter both email and password.'];
        }

        if (self::isRateLimited($emailClean)) {
            return [false, 'Too many failed sign-in attempts. Please wait 15 minutes before trying again.'];
        }

        $user = UserRepository::findByEmail($emailClean);
        if (!$user || !(int) $user['is_active'] || !password_verify($password, (string) $user['password_hash'])) {
            self::recordAttempt($emailClean, false);
            return [false, 'Invalid email or password.'];
        }

        self::recordAttempt($emailClean, true);

        // Rehash if algorithm/cost upgraded
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            UserRepository::updatePassword((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
        }
        UserRepository::touchLastLogin((int) $user['id']);

        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int) $user['id'];
        $_SESSION['admin_last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        self::$currentUser = null;
        self::$currentPermissions = null;

        ActivityLogRepository::log((int) $user['id'], (string) $user['name'], 'login', 'admin_user', (string) $user['id'], 'Signed in to admin panel');

        return [true, ''];
    }

    public static function logout(): void
    {
        self::startSession();
        $user = self::user();
        if ($user) {
            ActivityLogRepository::log((int) $user['id'], (string) $user['name'], 'logout', 'admin_user', (string) $user['id'], 'Signed out of admin panel');
        }
        self::clearSession();
    }

    private static function clearSession(): void
    {
        self::$currentUser = null;
        self::$currentPermissions = null;
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
    }

    public static function user(): ?array
    {
        self::startSession();
        if (self::$currentUser !== null) {
            return self::$currentUser;
        }
        $uid = (int) ($_SESSION['admin_user_id'] ?? 0);
        if ($uid <= 0) {
            return null;
        }
        $user = UserRepository::findById($uid);
        if (!$user || !(int) $user['is_active']) {
            self::clearSession();
            return null;
        }
        self::$currentUser = $user;
        return $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function permissions(): array
    {
        if (self::$currentPermissions !== null) {
            return self::$currentPermissions;
        }
        $user = self::user();
        if (!$user) {
            return [];
        }
        self::$currentPermissions = UserRepository::permissionsForRole((int) $user['role_id']);
        return self::$currentPermissions;
    }

    public static function can(string $permissionSlug): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        if (($user['role_slug'] ?? '') === 'super_admin') {
            return true;
        }
        return in_array($permissionSlug, self::permissions(), true);
    }

    public static function requireAuth(): array
    {
        $user = self::user();
        if (!$user) {
            header('Location: login.php');
            exit;
        }
        return $user;
    }

    public static function requirePermission(string $permissionSlug): array
    {
        $user = self::requireAuth();
        if (!self::can($permissionSlug)) {
            http_response_code(403);
            $pageTitle = 'Access Denied';
            $errorMsg = 'You do not have permission to access this module (' . $permissionSlug . ').';
            require ELAN_ROOT . '/admin/views/403.php';
            exit;
        }
        return $user;
    }

    public static function flash(string $key, ?string $message = null): ?string
    {
        self::startSession();
        if ($message !== null) {
            $_SESSION['flash_' . $key] = $message;
            return $message;
        }
        $val = $_SESSION['flash_' . $key] ?? null;
        unset($_SESSION['flash_' . $key]);
        return is_string($val) ? $val : null;
    }
}
