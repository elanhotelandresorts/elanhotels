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

    public static function allForSitemap(): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->query("SELECT `slug`, `canonical_path`, `sitemap_priority`, `updated_at` FROM `pages` WHERE `is_published` = 1 AND `robots_meta` NOT LIKE '%noindex%' ORDER BY `sitemap_priority` DESC, `id` ASC");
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
}
