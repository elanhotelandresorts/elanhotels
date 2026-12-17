<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class UserRepository
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return null;
        }
        $stmt = $pdo->prepare(
            'SELECT u.*, r.`slug` AS `role_slug`, r.`name` AS `role_name`
             FROM `admin_users` u
             JOIN `roles` r ON r.`id` = u.`role_id`
             WHERE u.`email` = ? LIMIT 1'
        );
        $stmt->execute([strtolower(trim($email))]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return null;
        }
        $stmt = $pdo->prepare(
            'SELECT u.*, r.`slug` AS `role_slug`, r.`name` AS `role_name`
             FROM `admin_users` u
             JOIN `roles` r ON r.`id` = u.`role_id`
             WHERE u.`id` = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public static function all(): array
    {
        $pdo = Database::requireConnection();
        return $pdo->query(
            'SELECT u.`id`, u.`name`, u.`email`, u.`is_active`, u.`last_login_at`, u.`created_at`,
                    r.`id` AS `role_id`, r.`slug` AS `role_slug`, r.`name` AS `role_name`
             FROM `admin_users` u
             JOIN `roles` r ON r.`id` = u.`role_id`
             ORDER BY u.`id` ASC'
        )->fetchAll();
    }

    public static function allActiveForAssign(): array
    {
        $pdo = Database::requireConnection();
        return $pdo->query(
            'SELECT `id`, `name`, `email` FROM `admin_users` WHERE `is_active` = 1 ORDER BY `name` ASC'
        )->fetchAll();
    }

    public static function allRoles(): array
    {
        $pdo = Database::requireConnection();
        return $pdo->query('SELECT * FROM `roles` ORDER BY `id` ASC')->fetchAll();
    }

    public static function permissionsForRole(int $roleId): array
    {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return [];
        }
        $stmt = $pdo->prepare(
            'SELECT p.`slug`
             FROM `permissions` p
             JOIN `role_permissions` rp ON rp.`permission_id` = p.`id`
             WHERE rp.`role_id` = ?'
        );
        $stmt->execute([$roleId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function create(int $roleId, string $name, string $email, string $passwordHash, int $isActive = 1): int
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO `admin_users` (`role_id`, `name`, `email`, `password_hash`, `is_active`) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$roleId, trim($name), strtolower(trim($email)), $passwordHash, $isActive]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, int $roleId, string $name, string $email, int $isActive, ?string $newPasswordHash = null): void
    {
        $pdo = Database::requireConnection();
        if ($newPasswordHash !== null) {
            $stmt = $pdo->prepare(
                'UPDATE `admin_users` SET `role_id` = ?, `name` = ?, `email` = ?, `is_active` = ?, `password_hash` = ?, `password_changed_at` = NOW() WHERE `id` = ?'
            );
            $stmt->execute([$roleId, trim($name), strtolower(trim($email)), $isActive, $newPasswordHash, $id]);
        } else {
            $stmt = $pdo->prepare(
                'UPDATE `admin_users` SET `role_id` = ?, `name` = ?, `email` = ?, `is_active` = ? WHERE `id` = ?'
            );
            $stmt->execute([$roleId, trim($name), strtolower(trim($email)), $isActive, $id]);
        }
    }

    public static function updatePassword(int $id, string $passwordHash): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('UPDATE `admin_users` SET `password_hash` = ?, `password_changed_at` = NOW() WHERE `id` = ?');
        $stmt->execute([$passwordHash, $id]);
    }

    public static function touchLastLogin(int $id): void
    {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return;
        }
        $stmt = $pdo->prepare('UPDATE `admin_users` SET `last_login_at` = NOW() WHERE `id` = ?');
        $stmt->execute([$id]);
    }
}
