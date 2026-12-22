<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/sanitizer.php';

final class ResortRepository
{
    public static function allActive(): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->prepare('SELECT * FROM `resorts` WHERE `status` = ? ORDER BY `sort_order` ASC, `id` ASC');
                $stmt->execute(['active']);
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN ResortRepo::allActive] ' . $e->getMessage());
            }
        }

        return self::fallbackResorts();
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->prepare('SELECT * FROM `resorts` WHERE `slug` = ? AND `status` = ? LIMIT 1');
                $stmt->execute([$slug, 'active']);
                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN ResortRepo::findBySlug] ' . $e->getMessage());
            }
        }

        foreach (self::fallbackResorts() as $r) {
            if ($r['slug'] === $slug) {
                return $r;
            }
        }
        return null;
    }

    public static function roomsForResort(int $resortId): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO && $resortId > 0) {
            try {
                $stmt = $pdo->prepare('SELECT * FROM `rooms` WHERE `resort_id` = ? AND `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC');
                $stmt->execute([$resortId]);
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN ResortRepo::roomsForResort] ' . $e->getMessage());
            }
        }

        return [
            ['name' => '[Room category 1]', 'size_label' => '[Size]', 'occupancy_label' => 'Sleeps [n]', 'image_path' => 'assets/img/four-poster-room.jpg', 'image_alt' => 'Four-poster bed with a leopard-print throw'],
            ['name' => '[Room category 2]', 'size_label' => '[Size]', 'occupancy_label' => 'Sleeps [n]', 'image_path' => 'assets/img/room-balcony-view.jpg', 'image_alt' => 'A room opening onto a shaded balcony'],
        ];
    }

    public static function brochureForResort(int $resortId, string $slug = ''): ?array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO && $resortId > 0) {
            try {
                $stmt = $pdo->prepare('SELECT * FROM `brochures` WHERE `resort_id` = ? AND `is_active` = 1 LIMIT 1');
                $stmt->execute([$resortId]);
                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN ResortRepo::brochureForResort] ' . $e->getMessage());
            }
        }

        if ($slug === 'elan-luxuria') {
            return ['title' => 'Élan Luxuria brochure', 'file_path' => 'assets/brochures/elan-luxuria-brochure.pdf', 'file_size_label' => '1 MB'];
        }
        if ($slug === 'elan-vanya') {
            return ['title' => 'Élan Vanya brochure', 'file_path' => 'assets/brochures/elan-vanya-brochure.pdf', 'file_size_label' => '1 MB'];
        }
        return null;
    }

    public static function galleryForResort(int $resortId): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                if ($resortId > 0) {
                    $stmt = $pdo->prepare('SELECT * FROM `gallery_images` WHERE `resort_id` = ? AND `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC');
                    $stmt->execute([$resortId]);
                    $rows = $stmt->fetchAll();
                    if ($rows !== []) {
                        return $rows;
                    }
                }
                // Fallback to shared active gallery photos if resort has no dedicated photos yet (e.g. Élan Vanya)
                $stmt = $pdo->query('SELECT * FROM `gallery_images` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC LIMIT 16');
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN ResortRepo::galleryForResort] ' . $e->getMessage());
            }
        }

        return self::fallbackGallery();
    }

    /**
     * Build the exact window.ELAN_RESORTS payload expected by assets/gallery.js.
     */
    public static function jsPayload(): array
    {
        $resorts = self::allActive();
        $out = [];
        foreach ($resorts as $r) {
            $id = (int) ($r['id'] ?? 0);
            $slug = (string) $r['slug'];
            $brochure = self::brochureForResort($id, $slug);
            $images = self::galleryForResort($id);

            $gallery = [];
            foreach ($images as $im) {
                $gallery[] = [
                    'src' => (string) $im['file_path'],
                    'alt' => (string) ($im['alt_text'] ?? ''),
                    'category' => (string) ($im['category'] ?? 'Resort'),
                ];
            }

            $entry = [
                'name' => (string) $r['name'],
                'location' => (string) ($r['location_full'] ?? $r['location']),
                'url' => $slug . '.html',
                'brochure' => $brochure ? [
                    'url' => (string) $brochure['file_path'],
                    'label' => (string) $brochure['title'],
                    'size' => (string) ($brochure['file_size_label'] ?? ''),
                ] : ['url' => '', 'label' => $r['name'] . ' brochure', 'size' => ''],
                'gallery' => $gallery,
            ];

            if (!empty($r['cover_image'])) {
                $entry['cover'] = (string) $r['cover_image'];
            }

            $out[$slug] = $entry;
        }
        return $out;
    }

    public static function allAdmin(): array
    {
        $pdo = Database::requireConnection();
        return $pdo->query(
            'SELECT r.*,
                    (SELECT COUNT(*) FROM `rooms` rm WHERE rm.`resort_id` = r.`id`) AS `rooms_total`,
                    (SELECT COUNT(*) FROM `gallery_images` g WHERE g.`resort_id` = r.`id`) AS `photos_total`,
                    (SELECT b.`file_path` FROM `brochures` b WHERE b.`resort_id` = r.`id` LIMIT 1) AS `brochure_path`
             FROM `resorts` r
             ORDER BY r.`sort_order` ASC, r.`id` ASC'
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM `resorts` WHERE `id` = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public static function save(?int $id, array $data): int
    {
        return (int) Database::transaction(static function (PDO $pdo) use ($id, $data): int {
            $params = [
                $data['slug'],
                trim((string) ($data['name'] ?? '')),
                trim((string) ($data['hero_kicker'] ?? 'your Jawai retreat')),
                trim((string) ($data['location'] ?? 'Jawai')),
                trim((string) ($data['location_full'] ?? 'Jawai, Rajasthan')),
                $data['headline'] ?? '',
                trim((string) ($data['short_description'] ?? '')),
                trim((string) ($data['overview'] ?? '')),
                trim((string) ($data['room_count_label'] ?? '[n] rooms')),
                trim((string) ($data['max_guests_label'] ?? 'Up to [n] guests')),
                trim((string) ($data['safari_badge_label'] ?? 'Leopard safari')),
                trim((string) ($data['safari_banner_title'] ?? 'Jawai Leopard Safari')),
                trim((string) ($data['safari_banner_subtitle'] ?? '')),
                trim((string) ($data['address'] ?? '')) ?: null,
                trim((string) ($data['pin_code'] ?? '')) ?: null,
                trim((string) ($data['directions_summary'] ?? '')) ?: null,
                trim((string) ($data['phone'] ?? '')) ?: null,
                trim((string) ($data['price_range'] ?? '')) ?: null,
                trim((string) ($data['rate_label'] ?? 'On request')),
                trim((string) ($data['google_maps_url'] ?? '')) ?: null,
                trim((string) ($data['google_maps_embed'] ?? '')) ?: null,
                trim((string) ($data['whatsapp_message'] ?? '')) ?: null,
                trim((string) ($data['meta_title'] ?? '')) ?: null,
                trim((string) ($data['meta_description'] ?? '')) ?: null,
                trim((string) ($data['og_image'] ?? '')) ?: null,
                trim((string) ($data['logo_path'] ?? 'assets/elan-logo-white.png')),
                trim((string) ($data['cover_image'] ?? '')) ?: null,
                $data['highlights_json'] ?? '[]',
                $data['amenities_json'] ?? '[]',
                ($data['status'] ?? 'active') === 'active' ? 'active' : 'draft',
                (int) ($data['sort_order'] ?? 1),
            ];

            if ($id !== null && $id > 0) {
                $params[] = $id;
                $stmt = $pdo->prepare(
                    'UPDATE `resorts` SET
                        `slug`=?, `name`=?, `hero_kicker`=?, `location`=?, `location_full`=?, `headline`=?,
                        `short_description`=?, `overview`=?, `room_count_label`=?, `max_guests_label`=?,
                        `safari_badge_label`=?, `safari_banner_title`=?, `safari_banner_subtitle`=?,
                        `address`=?, `pin_code`=?, `directions_summary`=?, `phone`=?, `price_range`=?,
                        `rate_label`=?, `google_maps_url`=?, `google_maps_embed`=?, `whatsapp_message`=?,
                        `meta_title`=?, `meta_description`=?, `og_image`=?, `logo_path`=?, `cover_image`=?,
                        `highlights_json`=?, `amenities_json`=?, `status`=?, `sort_order`=?
                     WHERE `id` = ?'
                );
                $stmt->execute($params);
                $resortId = $id;
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO `resorts` (
                        `slug`, `name`, `hero_kicker`, `location`, `location_full`, `headline`,
                        `short_description`, `overview`, `room_count_label`, `max_guests_label`,
                        `safari_badge_label`, `safari_banner_title`, `safari_banner_subtitle`,
                        `address`, `pin_code`, `directions_summary`, `phone`, `price_range`,
                        `rate_label`, `google_maps_url`, `google_maps_embed`, `whatsapp_message`,
                        `meta_title`, `meta_description`, `og_image`, `logo_path`, `cover_image`,
                        `highlights_json`, `amenities_json`, `status`, `sort_order`
                     ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
                );
                $stmt->execute($params);
                $resortId = (int) $pdo->lastInsertId();
            }

            // Sync corresponding SEO entry in `pages` table so sitemap & head SEO stay aligned
            $metaTitle = trim((string) ($data['meta_title'] ?? '')) ?: ($data['name'] . ' | ÉLAN Jawai');
            $metaDesc = trim((string) ($data['meta_description'] ?? '')) ?: trim((string) ($data['short_description'] ?? ''));
            $ogImg = trim((string) ($data['og_image'] ?? '')) ?: trim((string) ($data['cover_image'] ?? 'assets/img/resort-at-dusk.jpg'));
            $isPub = (($data['status'] ?? 'active') === 'active') ? 1 : 0;

            $sync = $pdo->prepare(
                'INSERT INTO `pages` (`slug`, `template_type`, `title`, `h1`, `meta_title`, `meta_description`, `canonical_path`, `og_image`, `schema_type`, `sitemap_priority`, `is_published`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0.9, ?)
                 ON DUPLICATE KEY UPDATE
                    `title` = VALUES(`title`), `meta_title` = VALUES(`meta_title`), `meta_description` = VALUES(`meta_description`),
                    `og_image` = VALUES(`og_image`), `is_published` = VALUES(`is_published`)'
            );
            $sync->execute([
                $data['slug'], 'resort', trim((string) $data['name']), mb_strtoupper(trim((string) $data['name']), 'UTF-8'),
                $metaTitle, $metaDesc, $data['slug'] . '.html', $ogImg, 'Hotel', $isPub,
            ]);

            return $resortId;
        });
    }

    public static function saveBrochure(int $resortId, string $title, string $filePath, string $sizeLabel): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO `brochures` (`resort_id`, `title`, `file_path`, `file_size_label`, `is_active`)
             VALUES (?, ?, ?, ?, 1)
             ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `file_path` = VALUES(`file_path`), `file_size_label` = VALUES(`file_size_label`), `is_active` = 1'
        );
        $stmt->execute([$resortId, trim($title), $filePath, $sizeLabel]);
    }

    public static function saveRoom(int $resortId, ?int $roomId, array $data): void
    {
        $pdo = Database::requireConnection();
        $isActive = array_key_exists('is_active', $data) ? ((int) !empty($data['is_active'])) : 1;
        if ($roomId !== null && $roomId > 0) {
            $stmt = $pdo->prepare(
                'UPDATE `rooms` SET `name` = ?, `size_label` = ?, `occupancy_label` = ?, `rate_label` = ?, `description` = ?, `image_path` = ?, `image_alt` = ?, `sort_order` = ?, `is_active` = ? WHERE `id` = ? AND `resort_id` = ?'
            );
            $stmt->execute([
                trim((string) $data['name']),
                trim((string) ($data['size_label'] ?? '')),
                trim((string) ($data['occupancy_label'] ?? '')),
                trim((string) ($data['rate_label'] ?? '')) ?: null,
                trim((string) ($data['description'] ?? '')) ?: null,
                trim((string) ($data['image_path'] ?? '')) ?: null,
                trim((string) ($data['image_alt'] ?? '')) ?: null,
                (int) ($data['sort_order'] ?? 1),
                $isActive,
                $roomId,
                $resortId,
            ]);
            return;
        }
        $slug = HtmlSanitizer::slugify((string) $data['name']) ?: ('room-' . time());
        $stmt = $pdo->prepare(
            'INSERT INTO `rooms` (`resort_id`, `name`, `slug`, `size_label`, `occupancy_label`, `rate_label`, `description`, `image_path`, `image_alt`, `sort_order`, `is_active`)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $resortId,
            trim((string) $data['name']),
            $slug . '-' . substr(bin2hex(random_bytes(2)), 0, 4),
            trim((string) ($data['size_label'] ?? '')),
            trim((string) ($data['occupancy_label'] ?? '')),
            trim((string) ($data['rate_label'] ?? '')) ?: null,
            trim((string) ($data['description'] ?? '')) ?: null,
            trim((string) ($data['image_path'] ?? '')) ?: null,
            trim((string) ($data['image_alt'] ?? '')) ?: null,
            (int) ($data['sort_order'] ?? 1),
            $isActive,
        ]);
    }

    public static function roomsForResortAdmin(int $resortId): array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM `rooms` WHERE `resort_id` = ? ORDER BY `sort_order` ASC, `id` ASC');
        $stmt->execute([$resortId]);
        return $stmt->fetchAll();
    }

    public static function deleteRoom(int $resortId, int $roomId): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM `rooms` WHERE `id` = ? AND `resort_id` = ?');
        $stmt->execute([$roomId, $resortId]);
    }

    public static function deleteResort(int $id): void
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM `resorts` WHERE `id` = ?');
        $stmt->execute([$id]);
    }

    private static function fallbackResorts(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'elan-luxuria',
                'name' => 'Élan Luxuria',
                'hero_kicker' => 'your Jawai retreat',
                'location' => 'Jawai Bandh',
                'location_full' => 'Jawai Bandh, Rajasthan',
                'headline' => 'A luxury resort at Jawai Bandh, where the leopards <i>keep watch</i>',
                'short_description' => "[One honest line about what it's like — e.g. who it's best for.]",
                'overview' => '[Overview — 3 to 4 lines about Élan Luxuria: the setting by Jawai Bandh, the architecture, and what a stay feels like.]',
                'room_count_label' => '[n] rooms',
                'max_guests_label' => 'Up to [n] guests',
                'safari_badge_label' => 'Leopard safari',
                'safari_banner_title' => 'Jawai Leopard Safari',
                'safari_banner_subtitle' => '[Timings · duration · included or extra]',
                'address' => '[Street address]',
                'pin_code' => '[PIN]',
                'directions_summary' => '[Full address] · [Nearest station and airport, with drive times]',
                'phone' => '[+91 phone]',
                'price_range' => '[₹₹₹]',
                'rate_label' => 'On request',
                'google_maps_url' => '#',
                'google_maps_embed' => '',
                'logo_path' => 'assets/elan-luxuria-logo-white.png',
                'cover_image' => 'assets/img/resort-at-dusk.jpg',
                'highlights_json' => '["[Rooms: number and types]","[What makes it different]","[Safari: from the resort / nearby]"]',
                'amenities_json' => '["[Amenity]","[Amenity]","[Amenity]","[Amenity]","[Amenity]","[Amenity]"]',
            ],
            [
                'id' => 2,
                'slug' => 'elan-vanya',
                'name' => 'Élan Vanya',
                'hero_kicker' => 'your Jawai retreat',
                'location' => 'Jawai',
                'location_full' => 'Jawai, Rajasthan',
                'headline' => 'Your stay at Élan Vanya, in Jawai’s <i>leopard hills</i>',
                'short_description' => "[One honest line about what it's like — e.g. who it's best for.]",
                'overview' => '[Overview — 3 to 4 lines about Élan Vanya: the setting in Jawai, the architecture, and what a stay feels like.]',
                'room_count_label' => '[n] rooms',
                'max_guests_label' => 'Up to [n] guests',
                'safari_badge_label' => 'Leopard safari',
                'safari_banner_title' => 'Jawai Leopard Safari',
                'safari_banner_subtitle' => '[Timings · duration · included or extra]',
                'address' => '[Street address]',
                'pin_code' => '[PIN]',
                'directions_summary' => '[Full address] · [Nearest station and airport, with drive times]',
                'phone' => '[+91 phone]',
                'price_range' => '[₹₹₹]',
                'rate_label' => 'On request',
                'google_maps_url' => '#',
                'google_maps_embed' => '',
                'logo_path' => 'assets/elan-logo-white.png',
                'cover_image' => 'assets/img/cottages-and-pool.jpg',
                'highlights_json' => '["[Rooms: number and types]","[What makes it different]","[Safari: from the resort / nearby]"]',
                'amenities_json' => '["[Amenity]","[Amenity]","[Amenity]","[Amenity]","[Amenity]","[Amenity]"]',
            ],
        ];
    }

    private static function fallbackGallery(): array
    {
        return [
            ['file_path' => 'assets/img/resort-at-dusk.jpg', 'alt_text' => 'The resort at dusk, cottages and pool below the hills', 'category' => 'Resort'],
            ['file_path' => 'assets/img/four-poster-room.jpg', 'alt_text' => 'Four-poster bed with a leopard-print throw', 'category' => 'Rooms'],
            ['file_path' => 'assets/img/cottages-and-pool.jpg', 'alt_text' => 'Terracotta cottages beside the pool', 'category' => 'Resort'],
            ['file_path' => 'assets/img/room-balcony-view.jpg', 'alt_text' => 'A room opening onto a shaded balcony', 'category' => 'Rooms'],
            ['file_path' => 'assets/img/private-pool.jpg', 'alt_text' => 'A private pool between stone walls', 'category' => 'Resort'],
            ['file_path' => 'assets/img/room-green-headboard.jpg', 'alt_text' => 'A bed with leopard-print cushions', 'category' => 'Rooms'],
            ['file_path' => 'assets/img/room-curtains.jpg', 'alt_text' => 'A room with a green sofa and tall curtains', 'category' => 'Rooms'],
            ['file_path' => 'assets/img/candlelit-bath.jpg', 'alt_text' => 'A candlelit bath with rose petals', 'category' => 'Rooms'],
            ['file_path' => 'assets/img/poolside-breakfast.jpg', 'alt_text' => 'Breakfast by the pool', 'category' => 'Dining'],
            ['file_path' => 'assets/img/balcony-breakfast.jpg', 'alt_text' => 'Breakfast on a private balcony', 'category' => 'Dining'],
            ['file_path' => 'assets/img/in-room-breakfast.jpg', 'alt_text' => 'Breakfast in bed on an ÉLAN tray', 'category' => 'Dining'],
            ['file_path' => 'assets/img/chef-paneer-tikka.jpg', 'alt_text' => 'The chef preparing paneer tikka', 'category' => 'Dining'],
            ['file_path' => 'assets/img/grilled-paneer.jpg', 'alt_text' => 'Grilled paneer served in a bamboo steamer', 'category' => 'Dining'],
            ['file_path' => 'assets/img/evening-drink.jpg', 'alt_text' => 'An evening drink at the table', 'category' => 'Dining'],
            ['file_path' => 'assets/img/safari-jeep.jpg', 'alt_text' => 'The ÉLAN safari jeep, ready for a drive', 'category' => 'Experiences'],
            ['file_path' => 'assets/img/rabari-welcome.jpg', 'alt_text' => 'A Rabari host in a red turban at the entrance', 'category' => 'Experiences'],
        ];
    }
}
