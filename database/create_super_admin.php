<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — One-Time Initial Super Admin Bootstrap Script
 *
 * Security:
 * - Reads ADMIN_SEED_NAME, ADMIN_SEED_EMAIL, ADMIN_SEED_PASS from .env (never hardcoded in Git).
 * - Runs via CLI (`php database/create_super_admin.php`) OR token-protected HTTPS (`?token=MIGRATE_TOKEN`).
 * - Refuses to overwrite an existing Super Admin unless none exists for that email.
 * - Clear ADMIN_SEED_PASS and MIGRATE_TOKEN from .env immediately after running!
 */

require_once dirname(__DIR__) . '/config/database.php';

$isCli = (PHP_SAPI === 'cli');
if (!$isCli) {
    $expected = env_val('MIGRATE_TOKEN', '');
    $provided = (string) ($_GET['token'] ?? '');
    if ($expected === '' || !hash_equals($expected, $provided)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "Forbidden.\n";
        exit;
    }
    header('Content-Type: text/plain; charset=utf-8');
}

$name = trim(env_val('ADMIN_SEED_NAME', 'Super Admin'));
$email = strtolower(trim(env_val('ADMIN_SEED_EMAIL', '')));
$password = env_val('ADMIN_SEED_PASS', '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "[ERROR] Set a valid ADMIN_SEED_EMAIL in .env before running this script.\n";
    exit(1);
}
if (strlen($password) < 10) {
    echo "[ERROR] Set ADMIN_SEED_PASS in .env (minimum 10 characters).\n";
    exit(1);
}

try {
    $pdo = Database::requireConnection();
    $roleId = (int) $pdo->query("SELECT `id` FROM `roles` WHERE `slug` = 'super_admin' LIMIT 1")->fetchColumn();
    if ($roleId <= 0) {
        echo "[ERROR] super_admin role not found. Run database/migrate.php first.\n";
        exit(1);
    }

    $exists = $pdo->prepare('SELECT `id` FROM `admin_users` WHERE `email` = ? LIMIT 1');
    $exists->execute([$email]);
    if ($exists->fetchColumn()) {
        echo "[SKIP] Admin user {$email} already exists.\n";
        exit(0);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO `admin_users` (`role_id`, `name`, `email`, `password_hash`, `is_active`) VALUES (?, ?, ?, ?, 1)');
    $stmt->execute([$roleId, $name, $email, $hash]);

    echo "[OK] Created Super Admin account: {$email}\n";
    echo "[IMPORTANT] Remove ADMIN_SEED_PASS and MIGRATE_TOKEN from .env immediately.\n";
} catch (Throwable $e) {
    if (!$isCli) {
        http_response_code(500);
    }
    echo '[ERROR] ' . $e->getMessage() . "\n";
    exit(1);
}
