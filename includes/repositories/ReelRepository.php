<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class ReelRepository
{
    public static function extractShortcode(string $url): string
    {
        if (preg_match('#instagram\.com/(?:reel|reels|p)/([A-Za-z0-9_\-]+)#i', trim($url), $m)) {
            return $m[1];
        }
        return '';
    }

    public static function canonicalUrl(string $url): string
    {
        $code = self::extractShortcode($url);
        return $code !== '' ? "https://www.instagram.com/reel/{$code}/" : trim($url);
    }

    public static function allPublished(): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->query(
                    'SELECT * FROM `instagram_reels` WHERE `is_published` = 1 ORDER BY `sort_order` ASC, `id` ASC'
                );
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN ReelRepo::allPublished] ' . $e->getMessage());
            }
        }
        return self::defaultReels();
    }

    public static function allAdmin(): array
    {
        $pdo = Database::requireConnection();
        return $pdo->query('SELECT * FROM `instagram_reels` ORDER BY `sort_order` ASC, `id` ASC')->fetchAll();
    }

    public static function save(?int $id, array $data): int
    {
        $pdo = Database::requireConnection();
        $url = self::canonicalUrl((string) ($data['reel_url'] ?? ''));
        $code = self::extractShortcode($url);
        if ($code === '') {
            throw new InvalidArgumentException('Please enter a valid Instagram Reel URL (e.g. https://www.instagram.com/reel/...).');
        }

        $resortSlug = trim((string) ($data['resort_slug'] ?? 'elan-vanya'));
        $propLabel = trim((string) ($data['property_label'] ?? ''));
        if ($propLabel === '') {
            $propLabel = match ($resortSlug) {
                'elan-vanya' => 'ÉLAN Vanya · Jawai',
                'elan-luxuria' => 'ÉLAN Luxuria · Jawai',
                'elan-kadambagh' => 'ÉLAN Kadambagh · Sariska',
                default => 'ÉLAN Hotels & Resorts',
            };
        }
        $caption = trim((string) ($data['caption'] ?? ''));
        $sortOrder = (int) ($data['sort_order'] ?? 10);
        $isPublished = !empty($data['is_published']) ? 1 : 0;

        if ($id !== null && $id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE `instagram_reels`
                 SET `resort_slug`=?, `property_label`=?, `reel_url`=?, `shortcode`=?, `caption`=?, `sort_order`=?, `is_published`=?
                 WHERE `id` = ?'
            );
            $stmt->execute([$resortSlug, $propLabel, $url, $code, $caption, $sortOrder, $isPublished, $id]);
            return $id;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO `instagram_reels` (`resort_slug`, `property_label`, `reel_url`, `shortcode`, `caption`, `sort_order`, `is_published`)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$resortSlug, $propLabel, $url, $code, $caption, $sortOrder, $isPublished]);
        return (int) $pdo->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM `instagram_reels` WHERE `id` = ?');
        $stmt->execute([$id]);
    }

    public static function defaultReels(): array
    {
        return [
            // ÉLAN Vanya — 5 supplied Instagram Reels
            ['id' => 1, 'resort_slug' => 'elan-vanya', 'property_label' => 'ÉLAN Vanya · Jawai', 'reel_url' => 'https://www.instagram.com/reel/DgFZJBjAcTI/', 'shortcode' => 'DgFZJBjAcTI', 'caption' => 'Life at ÉLAN Vanya, Jawai', 'sort_order' => 1, 'is_published' => 1],
            ['id' => 2, 'resort_slug' => 'elan-vanya', 'property_label' => 'ÉLAN Vanya · Jawai', 'reel_url' => 'https://www.instagram.com/reel/DfPVl6tgiZT/', 'shortcode' => 'DfPVl6tgiZT', 'caption' => 'Wilderness serenity in Jawai', 'sort_order' => 2, 'is_published' => 1],
            ['id' => 3, 'resort_slug' => 'elan-vanya', 'property_label' => 'ÉLAN Vanya · Jawai', 'reel_url' => 'https://www.instagram.com/reel/Deg-QHMAKek/', 'shortcode' => 'Deg-QHMAKek', 'caption' => 'Evenings & resort moments at ÉLAN Vanya', 'sort_order' => 3, 'is_published' => 1],
            ['id' => 4, 'resort_slug' => 'elan-vanya', 'property_label' => 'ÉLAN Vanya · Jawai', 'reel_url' => 'https://www.instagram.com/reel/DeMaQJ6gFe2/', 'shortcode' => 'DeMaQJ6gFe2', 'caption' => 'Granite hills & hospitality at ÉLAN Vanya', 'sort_order' => 4, 'is_published' => 1],
            ['id' => 5, 'resort_slug' => 'elan-vanya', 'property_label' => 'ÉLAN Vanya · Jawai', 'reel_url' => 'https://www.instagram.com/reel/Ddy8wz8pCBV/', 'shortcode' => 'Ddy8wz8pCBV', 'caption' => 'Discover ÉLAN Vanya, Jawai', 'sort_order' => 5, 'is_published' => 1],
            // ÉLAN Luxuria — 5 supplied Instagram Reels
            ['id' => 6, 'resort_slug' => 'elan-luxuria', 'property_label' => 'ÉLAN Luxuria · Jawai', 'reel_url' => 'https://www.instagram.com/reel/DgzMnvty4H7/', 'shortcode' => 'DgzMnvty4H7', 'caption' => 'Refined luxury at ÉLAN Luxuria, Jawai', 'sort_order' => 6, 'is_published' => 1],
            ['id' => 7, 'resort_slug' => 'elan-luxuria', 'property_label' => 'ÉLAN Luxuria · Jawai', 'reel_url' => 'https://www.instagram.com/reel/DgKgSaMhnZF/', 'shortcode' => 'DgKgSaMhnZF', 'caption' => 'Suites & poolside moments at ÉLAN Luxuria', 'sort_order' => 7, 'is_published' => 1],
            ['id' => 8, 'resort_slug' => 'elan-luxuria', 'property_label' => 'ÉLAN Luxuria · Jawai', 'reel_url' => 'https://www.instagram.com/reel/Df4gwkog39W/', 'shortcode' => 'Df4gwkog39W', 'caption' => 'Wild serenity at ÉLAN Luxuria, Jawai', 'sort_order' => 8, 'is_published' => 1],
            ['id' => 9, 'resort_slug' => 'elan-luxuria', 'property_label' => 'ÉLAN Luxuria · Jawai', 'reel_url' => 'https://www.instagram.com/reel/De1k0nrt3V4/', 'shortcode' => 'De1k0nrt3V4', 'caption' => 'Jawai experiences with ÉLAN Luxuria', 'sort_order' => 9, 'is_published' => 1],
            ['id' => 10, 'resort_slug' => 'elan-luxuria', 'property_label' => 'ÉLAN Luxuria · Jawai', 'reel_url' => 'https://www.instagram.com/reel/Dd1NlqrzBl5/', 'shortcode' => 'Dd1NlqrzBl5', 'caption' => 'Evenings & dining at ÉLAN Luxuria', 'sort_order' => 10, 'is_published' => 1],
        ];
    }
}
