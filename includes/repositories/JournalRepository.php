<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class JournalRepository
{
    public static function allPublished(): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->query("SELECT * FROM `journal_posts` WHERE `status` = 'published' ORDER BY `is_featured` DESC, `published_at` DESC, `id` DESC");
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN JournalRepo::allPublished] ' . $e->getMessage());
            }
        }
        return [];
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM `journal_posts` WHERE `slug` = ? AND `status` = 'published' LIMIT 1");
                $stmt->execute([$slug]);
                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN JournalRepo::findBySlug] ' . $e->getMessage());
            }
        }
        return null;
    }
}
