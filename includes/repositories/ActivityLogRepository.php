<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class ActivityLogRepository
{
    public static function log(
        ?int $userId,
        string $userName,
        string $action,
        ?string $entityType,
        ?string $entityId,
        string $summary,
        array $meta = []
    ): void {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return;
        }
        try {
            $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
            $metaJson = $meta !== [] ? json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
            $stmt = $pdo->prepare(
                'INSERT INTO `admin_activity_logs` (`user_id`, `user_name`, `action`, `entity_type`, `entity_id`, `summary`, `meta_json`, `ip_address`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                substr($userName, 0, 120),
                substr($action, 0, 80),
                $entityType !== null ? substr($entityType, 0, 60) : null,
                $entityId !== null ? substr($entityId, 0, 60) : null,
                substr($summary, 0, 255),
                $metaJson,
                $ip !== '' ? $ip : null,
            ]);
        } catch (Throwable $e) {
            error_log('[ÉLAN ActivityLog] ' . $e->getMessage());
        }
    }

    public static function recent(int $limit = 20): array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM `admin_activity_logs` ORDER BY `id` DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function search(?string $action = null, ?string $entityType = null, int $limit = 100): array
    {
        $pdo = Database::requireConnection();
        $where = [];
        $params = [];
        if ($action !== null && $action !== '') {
            $where[] = '`action` = ?';
            $params[] = $action;
        }
        if ($entityType !== null && $entityType !== '') {
            $where[] = '`entity_type` = ?';
            $params[] = $entityType;
        }
        $sql = 'SELECT * FROM `admin_activity_logs`';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY `id` DESC LIMIT ' . max(1, min(500, $limit));
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
