<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class GalleryRepository
{
    public static function homeHeroSlides(): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->query('SELECT * FROM `gallery_images` WHERE `is_hero_slide` = 1 AND `is_active` = 1 ORDER BY `hero_sort_order` ASC, `id` ASC');
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN GalleryRepo::homeHeroSlides] ' . $e->getMessage());
            }
        }

        return [
            ['file_path' => 'assets/img/resort-at-dusk.jpg', 'alt_text' => 'ÉLAN Jawai at dusk, the cottages and pool below the hills', 'caption' => 'The resort at dusk', 'width' => 1800, 'height' => 1013],
            ['file_path' => 'assets/img/cottages-and-pool.jpg', 'alt_text' => 'Terracotta cottages beside the pool', 'caption' => 'Cottages by the pool', 'width' => 1198, 'height' => 1800],
            ['file_path' => 'assets/img/four-poster-room.jpg', 'alt_text' => 'Four-poster bed with a leopard-print throw', 'caption' => 'Four-poster rooms', 'width' => 1800, 'height' => 1198],
            ['file_path' => 'assets/img/safari-jeep.jpg', 'alt_text' => 'The ÉLAN safari jeep, ready for a drive', 'caption' => 'Leopard safari', 'width' => 1200, 'height' => 1800],
            ['file_path' => 'assets/img/poolside-breakfast.jpg', 'alt_text' => 'Breakfast by the pool', 'caption' => 'Breakfast by the pool', 'width' => 1200, 'height' => 1800],
        ];
    }

    public static function globalGallery(): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->query('SELECT * FROM `gallery_images` WHERE `is_global_gallery` = 1 AND `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC');
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN GalleryRepo::globalGallery] ' . $e->getMessage());
            }
        }

        return [
            ['file_path' => 'assets/img/resort-at-dusk.jpg', 'alt_text' => 'ÉLAN Jawai at dusk, the cottages and pool below the hills', 'global_category' => 'Resorts', 'width' => 1800, 'height' => 1013, 'grid_span' => 'big'],
            ['file_path' => 'assets/img/four-poster-room.jpg', 'alt_text' => 'Four-poster bed with a leopard-print throw', 'global_category' => 'Rooms', 'width' => 1800, 'height' => 1198, 'grid_span' => 'normal'],
            ['file_path' => 'assets/img/safari-jeep.jpg', 'alt_text' => 'The ÉLAN safari jeep, ready for a drive', 'global_category' => 'Wildlife', 'width' => 1200, 'height' => 1800, 'grid_span' => 'tall'],
            ['file_path' => 'assets/img/in-room-breakfast.jpg', 'alt_text' => 'Breakfast in bed on an ÉLAN tray', 'global_category' => 'Food', 'width' => 1200, 'height' => 1800, 'grid_span' => 'normal'],
            ['file_path' => 'assets/img/private-pool.jpg', 'alt_text' => 'A private pool between stone walls', 'global_category' => 'Resorts', 'width' => 1800, 'height' => 1200, 'grid_span' => 'normal'],
            ['file_path' => 'assets/img/room-balcony-view.jpg', 'alt_text' => 'A room opening onto a shaded balcony', 'global_category' => 'Rooms', 'width' => 1800, 'height' => 1198, 'grid_span' => 'wide'],
            ['file_path' => 'assets/img/poolside-breakfast.jpg', 'alt_text' => 'Breakfast by the pool', 'global_category' => 'Food', 'width' => 1200, 'height' => 1800, 'grid_span' => 'normal'],
            ['file_path' => 'assets/img/chef-paneer-tikka.jpg', 'alt_text' => 'The chef preparing paneer tikka', 'global_category' => 'Food', 'width' => 1012, 'height' => 1800, 'grid_span' => 'normal'],
            ['file_path' => 'assets/img/rabari-welcome.jpg', 'alt_text' => 'A Rabari host in a red turban at the ÉLAN entrance', 'global_category' => 'People', 'width' => 1200, 'height' => 1800, 'grid_span' => 'tall'],
            ['file_path' => 'assets/img/grilled-paneer.jpg', 'alt_text' => 'Grilled paneer served in a bamboo steamer', 'global_category' => 'Food', 'width' => 1200, 'height' => 1800, 'grid_span' => 'wide'],
            ['file_path' => 'assets/img/candlelit-bath.jpg', 'alt_text' => 'A candlelit bath with rose petals', 'global_category' => 'Rooms', 'width' => 1198, 'height' => 1800, 'grid_span' => 'normal'],
            ['file_path' => 'assets/img/cottages-and-pool.jpg', 'alt_text' => 'Terracotta cottages beside the pool', 'global_category' => 'Resorts', 'width' => 1198, 'height' => 1800, 'grid_span' => 'normal'],
        ];
    }

    public static function allAdmin(?int $resortId = null): array
    {
        $pdo = Database::requireConnection();
        if ($resortId !== null && $resortId > 0) {
            $stmt = $pdo->prepare(
                'SELECT g.*, r.`name` AS `resort_name`
                 FROM `gallery_images` g
                 LEFT JOIN `resorts` r ON r.`id` = g.`resort_id`
                 WHERE g.`resort_id` = ?
                 ORDER BY g.`sort_order` ASC, g.`id` DESC'
            );
            $stmt->execute([$resortId]);
            return $stmt->fetchAll();
        }
        return $pdo->query(
            'SELECT g.*, r.`name` AS `resort_name`
             FROM `gallery_images` g
             LEFT JOIN `resorts` r ON r.`id` = g.`resort_id`
             ORDER BY g.`id` DESC'
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM `gallery_images` WHERE `id` = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO `gallery_images` (
                `resort_id`, `category`, `global_category`, `file_path`, `alt_text`, `caption`,
                `width`, `height`, `grid_span`, `is_hero_slide`, `is_global_gallery`, `sort_order`, `is_active`
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
        );
        $stmt->execute([
            !empty($data['resort_id']) ? (int) $data['resort_id'] : null,
            trim((string) ($data['category'] ?? 'Resort')),
            trim((string) ($data['global_category'] ?? 'Resorts')) ?: null,
            $data['file_path'],
            trim((string) ($data['alt_text'] ?? '')),
            trim((string) ($data['caption'] ?? '')) ?: null,
            $data['width'] ?? null,
            $data['height'] ?? null,
            in_array($data['grid_span'] ?? 'normal', ['normal', 'wide', 'tall', 'big'], true) ? $data['grid_span'] : 'normal',
            !empty($data['is_hero_slide']) ? 1 : 0,
            !empty($data['is_global_gallery']) ? 1 : 0,
            (int) ($data['sort_order'] ?? 10),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'UPDATE `gallery_images` SET
                `resort_id` = ?, `category` = ?, `global_category` = ?, `alt_text` = ?, `caption` = ?,
                `grid_span` = ?, `is_hero_slide` = ?, `is_global_gallery` = ?, `sort_order` = ?, `file_path` = ?, `width` = ?, `height` = ?
             WHERE `id` = ?'
        );
        $stmt->execute([
            !empty($data['resort_id']) ? (int) $data['resort_id'] : null,
            trim((string) ($data['category'] ?? 'Resort')),
            trim((string) ($data['global_category'] ?? 'Resorts')) ?: null,
            trim((string) ($data['alt_text'] ?? '')),
            trim((string) ($data['caption'] ?? '')) ?: null,
            in_array($data['grid_span'] ?? 'normal', ['normal', 'wide', 'tall', 'big'], true) ? $data['grid_span'] : 'normal',
            !empty($data['is_hero_slide']) ? 1 : 0,
            !empty($data['is_global_gallery']) ? 1 : 0,
            (int) ($data['sort_order'] ?? 10),
            $data['file_path'],
            $data['width'] ?? null,
            $data['height'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM `gallery_images` WHERE `id` = ?');
        $stmt->execute([$id]);
    }
}
