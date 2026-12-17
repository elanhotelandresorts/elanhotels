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
                $stmt = $pdo->query("SELECT * FROM `journal_posts` WHERE `status` = 'published' AND (`scheduled_at` IS NULL OR `scheduled_at` <= NOW()) ORDER BY `is_featured` DESC, `published_at` DESC, `id` DESC");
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
                $stmt = $pdo->prepare("SELECT * FROM `journal_posts` WHERE `slug` = ? AND `status` = 'published' AND (`scheduled_at` IS NULL OR `scheduled_at` <= NOW()) LIMIT 1");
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

    public static function allAdmin(): array
    {
        $pdo = Database::requireConnection();
        return $pdo->query('SELECT * FROM `journal_posts` ORDER BY `id` DESC')->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM `journal_posts` WHERE `id` = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public static function save(?int $id, array $data): int
    {
        $pdo = Database::requireConnection();
        $params = [
            $data['slug'],
            trim((string) ($data['category'] ?? 'Jawai Travel Guide')),
            trim((string) ($data['title'] ?? '')),
            trim((string) ($data['excerpt'] ?? '')) ?: null,
            trim((string) ($data['lead_paragraph'] ?? '')) ?: null,
            $data['key_points_json'] ?? null,
            $data['body_html'] ?? null,
            $data['toc_json'] ?? null,
            trim((string) ($data['featured_image'] ?? '')) ?: null,
            trim((string) ($data['featured_image_alt'] ?? '')) ?: null,
            trim((string) ($data['author_name'] ?? 'ÉLAN Team')),
            trim((string) ($data['author_role'] ?? '')),
            !empty($data['read_time_mins']) ? (int) $data['read_time_mins'] : null,
            !empty($data['is_featured']) ? 1 : 0,
            ($data['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
            !empty($data['published_at']) ? $data['published_at'] : null,
            !empty($data['scheduled_at']) ? $data['scheduled_at'] : null,
            trim((string) ($data['meta_title'] ?? '')) ?: null,
            trim((string) ($data['meta_description'] ?? '')) ?: null,
            trim((string) ($data['canonical_path'] ?? '')) ?: ($data['slug'] . '.html'),
            trim((string) ($data['og_image'] ?? '')) ?: null,
        ];

        if ($id !== null && $id > 0) {
            $params[] = $id;
            $stmt = $pdo->prepare(
                'UPDATE `journal_posts` SET
                    `slug`=?, `category`=?, `title`=?, `excerpt`=?, `lead_paragraph`=?,
                    `key_points_json`=?, `body_html`=?, `toc_json`=?, `featured_image`=?, `featured_image_alt`=?,
                    `author_name`=?, `author_role`=?, `read_time_mins`=?, `is_featured`=?, `status`=?,
                    `published_at`=?, `scheduled_at`=?, `meta_title`=?, `meta_description`=?, `canonical_path`=?, `og_image`=?
                 WHERE `id` = ?'
            );
            $stmt->execute($params);
            return $id;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO `journal_posts` (
                `slug`, `category`, `title`, `excerpt`, `lead_paragraph`,
                `key_points_json`, `body_html`, `toc_json`, `featured_image`, `featured_image_alt`,
                `author_name`, `author_role`, `read_time_mins`, `is_featured`, `status`,
                `published_at`, `scheduled_at`, `meta_title`, `meta_description`, `canonical_path`, `og_image`
             ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $stmt->execute($params);
        return (int) $pdo->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM `journal_posts` WHERE `id` = ?');
        $stmt->execute([$id]);
    }

    public static function counts(): array
    {
        $pdo = Database::requireConnection();
        $pub = (int) $pdo->query("SELECT COUNT(*) FROM `journal_posts` WHERE `status` = 'published'")->fetchColumn();
        $draft = (int) $pdo->query("SELECT COUNT(*) FROM `journal_posts` WHERE `status` = 'draft'")->fetchColumn();
        return ['published' => $pub, 'draft' => $draft];
    }
}
