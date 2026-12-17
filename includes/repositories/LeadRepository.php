<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class LeadRepository
{
    public const STATUSES = ['New', 'Contacted', 'Qualified', 'Follow-up', 'Converted', 'Lost'];
    public const SOURCES = ['contact_form', 'resort_enquiry', 'whatsapp_click', 'home_planner', 'other'];

    public static function create(array $data): int
    {
        $pdo = Database::requireConnection();
        $source = in_array($data['source'] ?? '', self::SOURCES, true) ? $data['source'] : 'other';
        $stmt = $pdo->prepare(
            'INSERT INTO `leads` (
                `resort_id`, `source`, `status`, `guest_name`, `email`, `phone`,
                `check_in`, `check_out`, `guests_label`, `rooms_label`, `message`,
                `page_url`, `lead_source_ref`, `ip_address`
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            !empty($data['resort_id']) ? (int) $data['resort_id'] : null,
            $source,
            'New',
            substr(trim((string) ($data['guest_name'] ?? '')), 0, 150),
            !empty($data['email']) ? substr(trim((string) $data['email']), 0, 180) : null,
            !empty($data['phone']) ? substr(trim((string) $data['phone']), 0, 60) : null,
            !empty($data['check_in']) ? $data['check_in'] : null,
            !empty($data['check_out']) ? $data['check_out'] : null,
            !empty($data['guests_label']) ? substr(trim((string) $data['guests_label']), 0, 80) : null,
            !empty($data['rooms_label']) ? substr(trim((string) $data['rooms_label']), 0, 80) : null,
            !empty($data['message']) ? trim((string) $data['message']) : null,
            !empty($data['page_url']) ? substr(trim((string) $data['page_url']), 0, 255) : null,
            !empty($data['lead_source_ref']) ? substr(trim((string) $data['lead_source_ref']), 0, 160) : null,
            substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45) ?: null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function isIpRateLimited(string $ip, int $maxPerHour = 25): bool
    {
        $pdo = Database::connect();
        if (!$pdo instanceof PDO) {
            return false;
        }
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM `leads` WHERE `ip_address` = ? AND `created_at` >= (NOW() - INTERVAL 1 HOUR)');
        $stmt->execute([$ip]);
        return ((int) $stmt->fetchColumn()) >= $maxPerHour;
    }

    public static function search(array $filters = []): array
    {
        $pdo = Database::requireConnection();
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $like = '%' . trim((string) $filters['q']) . '%';
            $where[] = '(l.`guest_name` LIKE ? OR l.`email` LIKE ? OR l.`phone` LIKE ? OR l.`message` LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        if (!empty($filters['status']) && in_array($filters['status'], self::STATUSES, true)) {
            $where[] = 'l.`status` = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['source']) && in_array($filters['source'], self::SOURCES, true)) {
            $where[] = 'l.`source` = ?';
            $params[] = $filters['source'];
        }
        if (!empty($filters['resort_id'])) {
            $where[] = 'l.`resort_id` = ?';
            $params[] = (int) $filters['resort_id'];
        }

        $sql = 'SELECT l.*, r.`name` AS `resort_name`, u.`name` AS `assigned_name`
                FROM `leads` l
                LEFT JOIN `resorts` r ON r.`id` = l.`resort_id`
                LEFT JOIN `admin_users` u ON u.`id` = l.`assigned_to`';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY l.`id` DESC LIMIT 200';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'SELECT l.*, r.`name` AS `resort_name`, u.`name` AS `assigned_name`
             FROM `leads` l
             LEFT JOIN `resorts` r ON r.`id` = l.`resort_id`
             LEFT JOIN `admin_users` u ON u.`id` = l.`assigned_to`
             WHERE l.`id` = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public static function updateWorkflow(int $id, string $status, ?int $assignedTo, ?string $followUpDate): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid lead status.');
        }
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('UPDATE `leads` SET `status` = ?, `assigned_to` = ?, `follow_up_date` = ? WHERE `id` = ?');
        $stmt->execute([
            $status,
            $assignedTo && $assignedTo > 0 ? $assignedTo : null,
            $followUpDate !== null && trim($followUpDate) !== '' ? trim($followUpDate) : null,
            $id,
        ]);
    }

    public static function notesForLead(int $leadId): array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM `lead_notes` WHERE `lead_id` = ? ORDER BY `id` DESC');
        $stmt->execute([$leadId]);
        return $stmt->fetchAll();
    }

    public static function addNote(int $leadId, ?int $userId, string $userName, string $note): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('INSERT INTO `lead_notes` (`lead_id`, `user_id`, `user_name`, `note`) VALUES (?, ?, ?, ?)');
        $stmt->execute([$leadId, $userId, $userName, trim($note)]);
    }

    public static function dashboardStats(): array
    {
        $pdo = Database::requireConnection();
        $total = (int) $pdo->query('SELECT COUNT(*) FROM `leads`')->fetchColumn();
        $newCount = (int) $pdo->query("SELECT COUNT(*) FROM `leads` WHERE `status` = 'New'")->fetchColumn();
        $contactCount = (int) $pdo->query("SELECT COUNT(*) FROM `leads` WHERE `source` = 'contact_form'")->fetchColumn();
        $byResort = $pdo->query(
            "SELECT COALESCE(r.`name`, 'General / Unassigned') AS `resort_name`, COUNT(*) AS `lead_count`
             FROM `leads` l
             LEFT JOIN `resorts` r ON r.`id` = l.`resort_id`
             GROUP BY l.`resort_id`, r.`name`
             ORDER BY `lead_count` DESC"
        )->fetchAll();
        $recent = $pdo->query(
            'SELECT l.*, r.`name` AS `resort_name`
             FROM `leads` l
             LEFT JOIN `resorts` r ON r.`id` = l.`resort_id`
             ORDER BY l.`id` DESC LIMIT 8'
        )->fetchAll();

        return [
            'total' => $total,
            'new' => $newCount,
            'contact_requests' => $contactCount,
            'by_resort' => $byResort,
            'recent' => $recent,
        ];
    }
}
