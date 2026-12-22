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

    public static function roomsForResort(int $resortId, string $slug = ''): array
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

        if ($slug === 'elan-kadambagh' || $resortId === 3) {
            return [];
        }

        if ($slug === 'elan-vanya' || $resortId === 2) {
            return [
                [
                    'name' => 'Superior Room Suite',
                    'size_label' => '600 sq. ft. · Mountain / Garden View',
                    'occupancy_label' => '1 King Bed · Max 3 adults · Private Balcony',
                    'description' => 'Enjoy a relaxing stay in our elegantly designed Superior Room Suite, featuring comfortable bedding, a cosy seating area, private balcony, attached washroom, 32-inch television, air conditioning and airy windows.',
                    'image_path' => 'assets/img/resorts/vanya/four-poster-suite-wide.jpg',
                    'image_alt' => 'Superior Room Suite at Élan Vanya with four-poster bed and private balcony',
                ],
                [
                    'name' => 'Presidential Family Suites',
                    'size_label' => '700 sq. ft. · Garden View',
                    'occupancy_label' => '2 King Beds · Max 6 adults · Living Space',
                    'description' => 'Designed with families and larger groups in mind, the Presidential Family Suites offer generous space, two king beds, thoughtfully arranged living spaces, attached washroom, 42-inch television, air conditioning and airy windows.',
                    'image_path' => 'assets/img/resorts/vanya/suite-private-pergola-balcony.jpg',
                    'image_alt' => 'Presidential Family Suites at Élan Vanya overlooking Jawai gardens',
                ],
            ];
        }

        return [
            [
                'name' => 'The Leopard Royale Suite',
                'size_label' => '603 sq. ft. · 2 units',
                'occupancy_label' => '1 King Bed · Max 3 guests · Mountain / Garden View',
                'description' => 'Inspired by the untamed beauty of Jawai, The Leopard Royale Suite combines nature-inspired design with refined comfort. Stone-textured interiors, warm wooden details and distinctive leopard-inspired accents create an intimate atmosphere that reflects the wilderness outside.',
                'image_path' => 'assets/img/resorts/luxuria/four-poster-stone-suite.jpg',
                'image_alt' => 'The Leopard Royale Suite at Élan Luxuria with four-poster wooden bed and natural stone walls',
            ],
            [
                'name' => 'The Imperial Pool Villa',
                'size_label' => '646 sq. ft. · 2 units',
                'occupancy_label' => '1 King Bed · Max 3 guests · Pool / Nature View',
                'description' => 'Discover a more intimate side of luxury at The Imperial Pool Villa. Thoughtfully designed for privacy and relaxation, this accommodation combines elegant interiors, refined comforts and a private pool surrounded by the natural beauty of Jawai.',
                'image_path' => 'assets/img/resorts/luxuria/suite-balcony-wide.jpg',
                'image_alt' => 'The Imperial Pool Villa at Élan Luxuria with spacious interiors and private pool access',
            ],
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

    public static function galleryForResort(int $resortId, string $slug = ''): array
    {
        $pdo = Database::connect();
        if ($pdo instanceof PDO && $resortId > 0) {
            try {
                $stmt = $pdo->prepare('SELECT * FROM `gallery_images` WHERE `resort_id` = ? AND `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC');
                $stmt->execute([$resortId]);
                $rows = $stmt->fetchAll();
                if ($rows !== []) {
                    return $rows;
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN ResortRepo::galleryForResort] ' . $e->getMessage());
            }
        }

        if ($slug === 'elan-kadambagh' || $resortId === 3) {
            return self::fallbackKadambaghGallery();
        }
        if ($slug === 'elan-vanya' || $resortId === 2) {
            return self::fallbackVanyaGallery();
        }
        return self::fallbackLuxuriaGallery();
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
            $images = self::galleryForResort($id, $slug);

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

    public static function whatsappDigits(array $resort, string $fallback = '917737759884'): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) ($resort['phone'] ?? ''));
        if (strlen($digits) === 10) {
            return '91' . $digits;
        }
        if (strlen($digits) >= 11) {
            return $digits;
        }
        $fb = preg_replace('/[^0-9]/', '', $fallback);
        return strlen($fb) >= 10 ? $fb : '917737759884';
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
                trim((string) ($data['check_in_time'] ?? '1:00 PM')) ?: '1:00 PM',
                trim((string) ($data['check_out_time'] ?? '11:00 AM')) ?: '11:00 AM',
                trim((string) ($data['price_range'] ?? '')) ?: null,
                trim((string) ($data['rate_label'] ?? 'On request')),
                trim((string) ($data['google_maps_url'] ?? '')) ?: null,
                trim((string) ($data['google_maps_embed'] ?? '')) ?: null,
                trim((string) ($data['whatsapp_message'] ?? '')) ?: null,
                trim((string) ($data['cancellation_policy'] ?? '')) ?: null,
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
                        `address`=?, `pin_code`=?, `directions_summary`=?, `phone`=?, `check_in_time`=?, `check_out_time`=?, `price_range`=?,
                        `rate_label`=?, `google_maps_url`=?, `google_maps_embed`=?, `whatsapp_message`=?, `cancellation_policy`=?,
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
                        `address`, `pin_code`, `directions_summary`, `phone`, `check_in_time`, `check_out_time`, `price_range`,
                        `rate_label`, `google_maps_url`, `google_maps_embed`, `whatsapp_message`, `cancellation_policy`,
                        `meta_title`, `meta_description`, `og_image`, `logo_path`, `cover_image`,
                        `highlights_json`, `amenities_json`, `status`, `sort_order`
                     ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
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
                'hero_kicker' => 'ÉLAN BY DSR GROUP · LUXURIA JAWAI',
                'location' => 'Jawai Bandh',
                'location_full' => 'Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126',
                'headline' => 'Discover the Art of <i>Wild Serenity</i>',
                'short_description' => 'Where thoughtfully designed stone-inspired accommodation, dramatic granite landscapes and refined hospitality exist in harmony at Jawai Bandh.',
                'overview' => 'Nestled amid the striking granite hills and serene landscapes of Jawai, ÉLAN Luxuria offers an intimate escape where nature and refined hospitality exist in harmony. From distinctive stone-inspired accommodation to relaxing poolside moments and scenic dining, every element invites you to slow down and reconnect with your surroundings. Whether you are seeking a peaceful retreat, an adventurous leopard safari or meaningful moments with loved ones, ÉLAN Luxuria brings together the experiences that make Jawai special.',
                'room_count_label' => '4 Suites & Villas',
                'max_guests_label' => 'Up to 3 guests / suite',
                'safari_badge_label' => 'Leopard Safari',
                'safari_banner_title' => 'Beyond the Stay. Into the Wild.',
                'safari_banner_subtitle' => 'Leopard Safari · Jawai Bandh · Nature Walks · Riverside Wildlife Trails',
                'address' => 'Mantri Mod, Jawai Bandh, Jivda',
                'pin_code' => '306126',
                'directions_summary' => 'Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126 · Maharana Pratap Airport (~168 km) · Sumerpur Jawai Bandh Railway Station (~17 km) · Sumerpur Bus Stand (~25 km)',
                'phone' => '+91 77377 59884',
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'cancellation_policy' => null,
                'price_range' => '₹₹₹₹',
                'rate_label' => 'On request',
                'google_maps_url' => 'https://maps.google.com/?q=Mantri+Mod+Jawai+Bandh+Jivda+Rajasthan+306126',
                'google_maps_embed' => '',
                'logo_path' => 'assets/elan-luxuria-logo-white.png',
                'cover_image' => 'assets/img/resorts/luxuria/hero-exterior-cottages.jpg',
                'safari_banner_image' => 'assets/img/resorts/luxuria/garden-walkway-hills.jpg',
                'highlights_json' => '["4 Luxury Units: The Leopard Royale Suite (603 sq. ft.) & The Imperial Pool Villa (646 sq. ft.)","Mountain View Dining with Indian & traditional Rajasthani specialities","Curated Leopard Safari, Jawai Bandh, Candlelight Dinners & Folk Music evenings"]',
                'amenities_json' => '["Television","Air Conditioning","Telephone","Hair Dryer","Room Service","24-Hour Concierge","Parking","Wi-Fi","Mountain View Dining"]',
            ],
            [
                'id' => 2,
                'slug' => 'elan-vanya',
                'name' => 'Élan Vanya',
                'hero_kicker' => 'ÉLAN BY DSR GROUP · JAWAI, RAJASTHAN',
                'location' => 'Jawai Bandh',
                'location_full' => 'Jawai Bandh, Near Pola Hill, Kothar, Sumerpur, Rajasthan 306126',
                'headline' => 'An Escape Into the <i>Heart of Jawai</i>',
                'short_description' => 'A nature-inspired wilderness resort with 8 accommodation units, infinity pool, Dune & Flame restaurant, kids play area, gaming zone and curated Jawai experiences.',
                'overview' => 'Set amidst the breathtaking wilderness of Jawai, ÉLAN Vanya offers a refreshing escape where nature, tranquillity and refined hospitality come together. Surrounded by striking granite hills and the raw beauty of Rajasthan, the resort invites you to leave everyday life behind and reconnect with the natural world. Whether you are planning a peaceful couple\'s getaway, a family holiday or a memorable gathering with loved ones, ÉLAN Vanya offers a welcoming setting for meaningful moments. From relaxing by the infinity pool to discovering the wilderness and experiencing local culture, every stay brings together comfort, exploration and authentic hospitality.',
                'room_count_label' => '8 Accommodation Units',
                'max_guests_label' => 'Up to 6 adults / family suite',
                'safari_badge_label' => 'Infinity Pool & Safari',
                'safari_banner_title' => 'Discover the Wild Side of Jawai',
                'safari_banner_subtitle' => 'Leopard Safari · Jawai Bandh · Nature Walks · Riverside Wildlife Trails',
                'address' => 'Jawai Bandh, Near Pola Hill, Kothar, Sumerpur',
                'pin_code' => '306126',
                'directions_summary' => 'Jawai Bandh, Near Pola Hill, Kothar, Sumerpur, Rajasthan 306126 · Maharana Pratap Airport (~147 km) · Sumerpur Jawai Bandh Railway Station (~21 km) · Sumerpur Bus Stand (~25 km)',
                'phone' => '+91 63774 55883',
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'cancellation_policy' => 'Élan Vanya by DSR Group — Official Booking & Cancellation Policy',
                'price_range' => '₹₹₹₹',
                'rate_label' => 'On request',
                'google_maps_url' => 'https://maps.google.com/?q=Jawai+Bandh+Near+Pola+Hill+Kothar+Sumerpur+Rajasthan+306126',
                'google_maps_embed' => '',
                'logo_path' => 'assets/elan-logo-white.png',
                'cover_image' => 'assets/img/resorts/vanya/hero-twilight-panorama.jpg',
                'safari_banner_image' => 'assets/img/resorts/vanya/golden-hour-cottages-hills.jpg',
                'highlights_json' => '["8 thoughtfully designed units: Superior Room Suite (600 sq. ft.) & Presidential Family Suites (700 sq. ft.)","Infinity swimming pool, dedicated kids play area, indoor gaming zone & Dune & Flame restaurant","Folk Music, Live Kitchen, Candlelight Dinner, Pottery, Horse Riding, Mountain Hi-Tea & Leopard Safari"]',
                'amenities_json' => '["Television","Air Conditioning","Telephone","Hair Dryer","Mini Fridge","Room Service","24-Hour Concierge","Parking","Infinity Pool","Kids Play Area","Gaming Zone","Wi-Fi","Dune & Flame Dining"]',
            ],
            [
                'id' => 3,
                'slug' => 'elan-kadambagh',
                'name' => 'Élan Kadambagh',
                'hero_kicker' => 'ÉLAN BY DSR GROUP · SARISKA, RAJASTHAN',
                'location' => 'Sariska',
                'location_full' => 'Sariska, Rajasthan',
                'headline' => 'ÉLAN Kadambagh — <i>Sariska</i>',
                'short_description' => 'Our Sariska destination by DSR Hotels & Group. Verified property details, accommodation categories and curated photography are managed in the CMS.',
                'overview' => 'ÉLAN Kadambagh is part of the ÉLAN Hotels & Resorts portfolio by DSR Hotels & Group in Sariska, Rajasthan. Verified property overview, suite categories, dining details and Sariska wilderness itineraries are managed in the Admin CMS and will be published upon management approval.',
                'room_count_label' => 'Managed in CMS',
                'max_guests_label' => 'On enquiry',
                'safari_badge_label' => 'Sariska, Rajasthan',
                'safari_banner_title' => 'Sariska Wilderness',
                'safari_banner_subtitle' => 'Experiences and itineraries available on enquiry',
                'address' => 'Sariska, Rajasthan',
                'pin_code' => '',
                'directions_summary' => 'Verified address and travel distances for ÉLAN Kadambagh, Sariska are awaiting management approval in the Admin CMS.',
                'phone' => '+91 90018 53884',
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'cancellation_policy' => null,
                'price_range' => '',
                'rate_label' => 'On request',
                'google_maps_url' => '',
                'google_maps_embed' => '',
                'logo_path' => 'assets/elan-logo-white.png',
                'cover_image' => 'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg',
                'safari_banner_image' => 'assets/img/resorts/kadambagh/balcony-sariska-hills-view.jpg',
                'highlights_json' => '["Sariska, Rajasthan — Part of the ÉLAN by DSR Hotels & Group portfolio","Pool courtyard, arched heritage dining hall & private plunge-pool villas","Direct hospitality desk: +91 90018 53884"]',
                'amenities_json' => '[]',
            ],
        ];
    }

    private static function fallbackLuxuriaGallery(): array
    {
        return [
            ['file_path' => 'assets/img/resorts/luxuria/hero-exterior-cottages.jpg', 'alt_text' => 'Élan Luxuria twin stone-and-glass luxury cottages set beside manicured lawns', 'category' => 'Architecture', 'width' => 1920, 'height' => 1280],
            ['file_path' => 'assets/img/resorts/luxuria/suite-balcony-wide.jpg', 'alt_text' => 'Spacious luxury suite at Élan Luxuria with wide sliding glass balcony doors', 'category' => 'Rooms', 'width' => 1800, 'height' => 1198],
            ['file_path' => 'assets/img/resorts/luxuria/four-poster-stone-suite.jpg', 'alt_text' => 'Signature four-poster bed against natural stone walls with window seat at Élan Luxuria', 'category' => 'Rooms', 'width' => 1800, 'height' => 1198],
            ['file_path' => 'assets/img/resorts/luxuria/architecture-veranda-villas.jpg', 'alt_text' => 'Contemporary stone-clad villas with raised private verandas at Élan Luxuria', 'category' => 'Architecture', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/luxuria/garden-walkway-hills.jpg', 'alt_text' => 'Palm-lined stone garden pathway leading toward the hills of Jawai at Élan Luxuria', 'category' => 'Architecture', 'width' => 1000, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/luxuria/stone-villa-lawn-seating.jpg', 'alt_text' => 'Stone luxury villa with private outdoor lawn seating at Élan Luxuria', 'category' => 'Architecture', 'width' => 998, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/luxuria/balcony-suite-hill-view.jpg', 'alt_text' => 'Suite interior opening onto a private hill-view balcony at Élan Luxuria', 'category' => 'Rooms', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/luxuria/suite-lounge-interior.jpg', 'alt_text' => 'Emerald lounge seating and framed leopard art inside an Élan Luxuria suite', 'category' => 'Rooms', 'width' => 1000, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/luxuria/candlelit-stone-bath.jpg', 'alt_text' => 'Candlelit soaking tub strewn with rose petals against rustic stone walls at Élan Luxuria', 'category' => 'Bath & Wellness', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/luxuria/rose-petal-bath-detail.jpg', 'alt_text' => 'Warm candlelight and rose petals prepared for an evening bath at Élan Luxuria', 'category' => 'Bath & Wellness', 'width' => 998, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/luxuria/poolside-breakfast-view.jpg', 'alt_text' => 'Morning breakfast with fresh juices beside the turquoise swimming pool at Élan Luxuria', 'category' => 'Pool & Dining', 'width' => 1000, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/luxuria/poolside-breakfast-spread.jpg', 'alt_text' => 'Curated morning breakfast spread overlooking the stone-walled pool at Élan Luxuria', 'category' => 'Pool & Dining', 'width' => 1000, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/luxuria/chef-live-fire-grill.jpg', 'alt_text' => 'Élan Luxuria chef grilling over glowing open flames under the night sky', 'category' => 'Dining', 'width' => 1000, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/luxuria/traditional-thali-service.jpg', 'alt_text' => 'Smiling Élan Luxuria host presenting a traditional Rajasthani thali', 'category' => 'Hospitality', 'width' => 1000, 'height' => 1500],
        ];
    }

    private static function fallbackVanyaGallery(): array
    {
        return [
            ['file_path' => 'assets/img/resorts/vanya/hero-twilight-panorama.jpg', 'alt_text' => 'Élan Vanya illuminated terracotta cottages at blue-hour twilight beneath Jawai granite hills', 'category' => 'Architecture', 'width' => 1920, 'height' => 1277],
            ['file_path' => 'assets/img/resorts/vanya/golden-hour-cottages-hills.jpg', 'alt_text' => 'Golden-hour sunlight across Élan Vanya terracotta cottages, lawns and Jawai hills', 'category' => 'Architecture', 'width' => 1800, 'height' => 1198],
            ['file_path' => 'assets/img/resorts/vanya/four-poster-suite-wide.jpg', 'alt_text' => 'Bright white-draped four-poster luxury suite opening onto a private balcony at Élan Vanya', 'category' => 'Rooms', 'width' => 1800, 'height' => 1198],
            ['file_path' => 'assets/img/resorts/vanya/terracotta-villas-daylight.jpg', 'alt_text' => 'Daylight architectural view of Élan Vanya terracotta villas and landscaped pathways', 'category' => 'Architecture', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/vanya/twilight-veranda-deck.jpg', 'alt_text' => 'Illuminated timber-pergola veranda deck looking over evening lawns at Élan Vanya', 'category' => 'Architecture', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/vanya/cottages-granite-hills-dusk.jpg', 'alt_text' => 'Glowing Élan Vanya cottages nestled directly below Jawai granite ridge at dusk', 'category' => 'Architecture', 'width' => 998, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/vanya/four-poster-bed-detail.jpg', 'alt_text' => 'Canopy four-poster bed with leopard-print throw and warm bedside sconces at Élan Vanya', 'category' => 'Rooms', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/vanya/suite-private-pergola-balcony.jpg', 'alt_text' => 'Private pergola-shaded terrace balcony opening from a suite at Élan Vanya', 'category' => 'Rooms', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/vanya/suite-sitting-lounge.jpg', 'alt_text' => 'Sunlit suite sitting area overlooking the shaded balcony at Élan Vanya', 'category' => 'Rooms', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/vanya/modern-stone-bathroom.jpg', 'alt_text' => 'Warm stone luxury bathroom with vessel basin and frosted-glass shower at Élan Vanya', 'category' => 'Bath & Wellness', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/vanya/heritage-dining-hall.jpg', 'alt_text' => 'Warm timber-furnished dining hall with heritage patterned tile floor at Élan Vanya', 'category' => 'Dining', 'width' => 1600, 'height' => 1065],
            ['file_path' => 'assets/img/resorts/vanya/rabari-lantern-walkway.jpg', 'alt_text' => 'Rabari host in crimson turban carrying a glowing lantern along Élan Vanya cottage walkway', 'category' => 'Experiences', 'width' => 998, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/vanya/dusk-lantern-jawai-hills.jpg', 'alt_text' => 'Glowing hurricane lantern on the veranda railing with Jawai granite hills at dusk', 'category' => 'Experiences', 'width' => 844, 'height' => 1500],
            ['file_path' => 'assets/img/resorts/vanya/sunset-courtyard-lounge.jpg', 'alt_text' => 'Guests relaxing in the outdoor courtyard lounge at Élan Vanya at sunset', 'category' => 'Experiences', 'width' => 844, 'height' => 1500],
        ];
    }

    private static function fallbackKadambaghGallery(): array
    {
        return [
            ['file_path' => 'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg', 'alt_text' => 'ÉLAN Kadambagh Sariska central pool courtyard glowing at sunset', 'caption' => 'Sunset reflections across the central pool courtyard', 'category' => 'Architecture', 'width' => 1920, 'height' => 1124],
            ['file_path' => 'assets/img/resorts/kadambagh/twilight-pavilion-pool-view.jpg', 'alt_text' => 'Pillared veranda looking over the illuminated courtyard pool at ÉLAN Kadambagh', 'caption' => 'Twilight view from the veranda pavilion', 'category' => 'Architecture', 'width' => 1800, 'height' => 1059],
            ['file_path' => 'assets/img/resorts/kadambagh/private-pool-veranda-villa.jpg', 'alt_text' => 'Private plunge pool and covered veranda overlooking Sariska greenery at ÉLAN Kadambagh', 'caption' => 'Private plunge-pool veranda surrounded by Sariska trees', 'category' => 'Rooms', 'width' => 1800, 'height' => 1200],
            ['file_path' => 'assets/img/resorts/kadambagh/sunken-courtyard-pool-dusk.jpg', 'alt_text' => 'Sunken yellow-stone seating pit inside the twilight pool courtyard at ÉLAN Kadambagh', 'caption' => 'Sunken courtyard lounge amid the resort pool', 'category' => 'Pool & Dining', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/kadambagh/daylight-resort-pool-deck.jpg', 'alt_text' => 'Daylight swimming pool deck with loungers and palms at ÉLAN Kadambagh Sariska', 'caption' => 'Sunlit pool deck and palm-lined courtyard', 'category' => 'Experiences', 'width' => 1600, 'height' => 973],
            ['file_path' => 'assets/img/resorts/kadambagh/water-garden-cottages.jpg', 'alt_text' => 'Terracotta-roofed cottages beside ornamental water gardens at ÉLAN Kadambagh', 'caption' => 'Cottages framed by tranquil water gardens', 'category' => 'Architecture', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/kadambagh/illuminated-cottage-porch.jpg', 'alt_text' => 'Warm lantern-lit cottage porch at dusk at ÉLAN Kadambagh', 'caption' => 'Evening glow along the cottage veranda', 'category' => 'Architecture', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/kadambagh/veranda-lounge-pavilion.jpg', 'alt_text' => 'Open-air veranda lounge pavilion with woven lanterns at ÉLAN Kadambagh', 'caption' => 'Open-air lounge pavilion at twilight', 'category' => 'Experiences', 'width' => 1600, 'height' => 1001],
            ['file_path' => 'assets/img/resorts/kadambagh/arched-reception-lounge.jpg', 'alt_text' => 'Arched sage-green reception hall at ÉLAN Kadambagh Sariska', 'caption' => 'Vaulted reception lounge', 'category' => 'Architecture', 'width' => 1600, 'height' => 886],
            ['file_path' => 'assets/img/resorts/kadambagh/sage-brick-garden-suite.jpg', 'alt_text' => 'Sage-green brick suite with king bed and sliding balcony doors at ÉLAN Kadambagh', 'caption' => 'Garden-view suite with wildlife artwork', 'category' => 'Rooms', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/kadambagh/arched-pool-suite-interior.jpg', 'alt_text' => 'White-brick arched suite interior with lounge seating and king bed at ÉLAN Kadambagh', 'caption' => 'Arched suite interior with lounge seating', 'category' => 'Rooms', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/kadambagh/private-plunge-pool-cottage.jpg', 'alt_text' => 'Private stone-edged plunge pool outside a cottage at ÉLAN Kadambagh', 'caption' => 'Private plunge-pool cottage exterior', 'category' => 'Rooms', 'width' => 1600, 'height' => 1060],
            ['file_path' => 'assets/img/resorts/kadambagh/classic-heritage-king-room.jpg', 'alt_text' => 'Symmetrical heritage king bedroom with sage brick wall at ÉLAN Kadambagh', 'caption' => 'Classic king room interior', 'category' => 'Rooms', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/kadambagh/vaulted-dining-hall.jpg', 'alt_text' => 'Vaulted arched dining hall with woven pendant lamps at ÉLAN Kadambagh', 'caption' => 'Vaulted dining hall with woven pendant lanterns', 'category' => 'Dining', 'width' => 1600, 'height' => 969],
            ['file_path' => 'assets/img/resorts/kadambagh/stone-vanity-bath-suite.jpg', 'alt_text' => 'White-brick and natural stone vanity bathroom at ÉLAN Kadambagh', 'caption' => 'Natural stone and brick suite bathroom', 'category' => 'Bath & Wellness', 'width' => 1600, 'height' => 1067],
            ['file_path' => 'assets/img/resorts/kadambagh/balcony-sariska-hills-view.jpg', 'alt_text' => 'Covered balcony overlooking open Sariska meadows and Aravalli hills at ÉLAN Kadambagh', 'caption' => 'Private balcony looking toward the Sariska hills', 'category' => 'Experiences', 'width' => 1600, 'height' => 1067],
        ];
    }
}
