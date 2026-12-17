<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class PageRepository
{
    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->prepare('SELECT * FROM `pages` WHERE `slug` = ? AND `is_published` = 1 LIMIT 1');
                $stmt->execute([$slug]);
                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN PageRepo::findBySlug] ' . $e->getMessage());
            }
        }
        return null;
    }

    public static function findAnyBySlug(string $slug): ?array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->prepare('SELECT * FROM `pages` WHERE `slug` = ? LIMIT 1');
                $stmt->execute([$slug]);
                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN PageRepo::findAnyBySlug] ' . $e->getMessage());
            }
        }
        return null;
    }

    public static function allForSitemap(): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->query("SELECT `slug`, `canonical_path`, `sitemap_priority`, `updated_at` FROM `pages` WHERE `is_published` = 1 AND `sitemap_include` = 1 AND `robots_meta` NOT LIKE '%noindex%' ORDER BY `sitemap_priority` DESC, `id` ASC");
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN PageRepo::allForSitemap] ' . $e->getMessage());
            }
        }

        // Static fallback list preserving all 24 indexable URLs
        $fallback = [
            ['canonical_path' => '/', 'sitemap_priority' => '1.0'],
            ['canonical_path' => 'resorts.html', 'sitemap_priority' => '0.9'],
            ['canonical_path' => 'elan-luxuria.html', 'sitemap_priority' => '0.9'],
            ['canonical_path' => 'elan-vanya.html', 'sitemap_priority' => '0.9'],
            ['canonical_path' => 'leopard-safari.html', 'sitemap_priority' => '0.9'],
            ['canonical_path' => 'experiences.html', 'sitemap_priority' => '0.8'],
            ['canonical_path' => 'explore-jawai.html', 'sitemap_priority' => '0.8'],
            ['canonical_path' => 'best-time-to-visit-jawai.html', 'sitemap_priority' => '0.8'],
            ['canonical_path' => 'jawai-travel-guide.html', 'sitemap_priority' => '0.8'],
            ['canonical_path' => 'best-time-leopard-safari-jawai.html', 'sitemap_priority' => '0.8'],
            ['canonical_path' => 'dsr-group.html', 'sitemap_priority' => '0.7'],
            ['canonical_path' => 'wildlife-photography.html', 'sitemap_priority' => '0.7'],
            ['canonical_path' => 'nature-landscapes.html', 'sitemap_priority' => '0.7'],
            ['canonical_path' => 'village-culture.html', 'sitemap_priority' => '0.7'],
            ['canonical_path' => 'places-to-visit-near-jawai.html', 'sitemap_priority' => '0.7'],
            ['canonical_path' => 'journal.html', 'sitemap_priority' => '0.7'],
            ['canonical_path' => 'investors.html', 'sitemap_priority' => '0.6'],
            ['canonical_path' => 'about.html', 'sitemap_priority' => '0.6'],
            ['canonical_path' => 'gallery.html', 'sitemap_priority' => '0.6'],
            ['canonical_path' => 'contact.html', 'sitemap_priority' => '0.6'],
            ['canonical_path' => 'faqs.html', 'sitemap_priority' => '0.6'],
            ['canonical_path' => 'privacy-policy.html', 'sitemap_priority' => '0.2'],
            ['canonical_path' => 'terms-and-conditions.html', 'sitemap_priority' => '0.2'],
            ['canonical_path' => 'cancellation-policy.html', 'sitemap_priority' => '0.2'],
        ];
        $today = date('Y-m-d');
        foreach ($fallback as &$item) {
            $item['updated_at'] = $today;
        }
        return $fallback;
    }

    public static function allAdmin(): array
    {
        $pdo = Database::requireConnection();
        return $pdo->query('SELECT * FROM `pages` ORDER BY `template_type` ASC, `id` ASC')->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM `pages` WHERE `id` = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public static function updateCms(int $id, array $data): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'UPDATE `pages` SET
                `title` = ?, `h1` = ?, `hero_kicker` = ?, `hero_subtitle` = ?, `banner_image` = ?,
                `body_html` = ?, `meta_title` = ?, `meta_description` = ?, `canonical_path` = ?,
                `robots_meta` = ?, `og_title` = ?, `og_description` = ?, `og_image` = ?,
                `sitemap_priority` = ?, `sitemap_include` = ?, `is_published` = ?
             WHERE `id` = ?'
        );
        $stmt->execute([
            trim((string) ($data['title'] ?? '')),
            trim((string) ($data['h1'] ?? '')),
            trim((string) ($data['hero_kicker'] ?? '')) ?: null,
            trim((string) ($data['hero_subtitle'] ?? '')) ?: null,
            trim((string) ($data['banner_image'] ?? '')) ?: null,
            $data['body_html'] !== '' ? $data['body_html'] : null,
            trim((string) ($data['meta_title'] ?? '')),
            trim((string) ($data['meta_description'] ?? '')),
            trim((string) ($data['canonical_path'] ?? '')),
            trim((string) ($data['robots_meta'] ?? 'index, follow, max-image-preview:large')),
            trim((string) ($data['og_title'] ?? '')) ?: null,
            trim((string) ($data['og_description'] ?? '')) ?: null,
            trim((string) ($data['og_image'] ?? '')) ?: null,
            (float) ($data['sitemap_priority'] ?? 0.7),
            !empty($data['sitemap_include']) ? 1 : 0,
            !empty($data['is_published']) ? 1 : 0,
            $id,
        ]);
    }

    public static function updateSeo(int $id, array $data): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'UPDATE `pages` SET
                `meta_title` = ?, `meta_description` = ?, `canonical_path` = ?, `robots_meta` = ?,
                `og_title` = ?, `og_description` = ?, `og_image` = ?, `sitemap_priority` = ?, `sitemap_include` = ?
             WHERE `id` = ?'
        );
        $stmt->execute([
            trim((string) ($data['meta_title'] ?? '')),
            trim((string) ($data['meta_description'] ?? '')),
            trim((string) ($data['canonical_path'] ?? '')),
            trim((string) ($data['robots_meta'] ?? 'index, follow, max-image-preview:large')),
            trim((string) ($data['og_title'] ?? '')) ?: null,
            trim((string) ($data['og_description'] ?? '')) ?: null,
            trim((string) ($data['og_image'] ?? '')) ?: null,
            (float) ($data['sitemap_priority'] ?? 0.7),
            !empty($data['sitemap_include']) ? 1 : 0,
            $id,
        ]);
    }

    public static function recentUpdates(int $limit = 6): array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT `id`, `slug`, `title`, `updated_at`, `is_published` FROM `pages` ORDER BY `updated_at` DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
