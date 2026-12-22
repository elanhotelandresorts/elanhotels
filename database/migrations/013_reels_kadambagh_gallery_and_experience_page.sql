-- ÉLAN Hotels & Resorts — Migration 013: Instagram Reels CMS Table, Curated Kadambagh Photography & Experience Gallery SEO
-- Duplicate-safe additive migration (no DROP/TRUNCATE; preserves all Luxuria & Vanya data).

-- 1. Create manageable Instagram Reels table (unlimited entries)
CREATE TABLE IF NOT EXISTS `instagram_reels` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `resort_slug` VARCHAR(80) NOT NULL DEFAULT 'elan-vanya',
    `property_label` VARCHAR(120) NOT NULL,
    `reel_url` VARCHAR(255) NOT NULL,
    `shortcode` VARCHAR(64) NOT NULL,
    `caption` VARCHAR(255) NULL,
    `sort_order` INT NOT NULL DEFAULT 10,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_reel_shortcode` (`shortcode`),
    KEY `idx_reels_pub_order` (`is_published`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Seed all 10 supplied Instagram Reels (First 5: ÉLAN Vanya, Next 5: ÉLAN Luxuria)
INSERT IGNORE INTO `instagram_reels` (`resort_slug`, `property_label`, `reel_url`, `shortcode`, `caption`, `sort_order`, `is_published`) VALUES
('elan-vanya', 'ÉLAN Vanya · Jawai', 'https://www.instagram.com/reel/DgFZJBjAcTI/', 'DgFZJBjAcTI', 'Life at ÉLAN Vanya, Jawai', 1, 1),
('elan-vanya', 'ÉLAN Vanya · Jawai', 'https://www.instagram.com/reel/DfPVl6tgiZT/', 'DfPVl6tgiZT', 'Wilderness serenity in Jawai', 2, 1),
('elan-vanya', 'ÉLAN Vanya · Jawai', 'https://www.instagram.com/reel/Deg-QHMAKek/', 'Deg-QHMAKek', 'Evenings & resort moments at ÉLAN Vanya', 3, 1),
('elan-vanya', 'ÉLAN Vanya · Jawai', 'https://www.instagram.com/reel/DeMaQJ6gFe2/', 'DeMaQJ6gFe2', 'Granite hills & hospitality at ÉLAN Vanya', 4, 1),
('elan-vanya', 'ÉLAN Vanya · Jawai', 'https://www.instagram.com/reel/Ddy8wz8pCBV/', 'Ddy8wz8pCBV', 'Discover ÉLAN Vanya, Jawai', 5, 1),
('elan-luxuria', 'ÉLAN Luxuria · Jawai', 'https://www.instagram.com/reel/DgzMnvty4H7/', 'DgzMnvty4H7', 'Refined luxury at ÉLAN Luxuria, Jawai', 6, 1),
('elan-luxuria', 'ÉLAN Luxuria · Jawai', 'https://www.instagram.com/reel/DgKgSaMhnZF/', 'DgKgSaMhnZF', 'Suites & poolside moments at ÉLAN Luxuria', 7, 1),
('elan-luxuria', 'ÉLAN Luxuria · Jawai', 'https://www.instagram.com/reel/Df4gwkog39W/', 'Df4gwkog39W', 'Wild serenity at ÉLAN Luxuria, Jawai', 8, 1),
('elan-luxuria', 'ÉLAN Luxuria · Jawai', 'https://www.instagram.com/reel/De1k0nrt3V4/', 'De1k0nrt3V4', 'Jawai experiences with ÉLAN Luxuria', 9, 1),
('elan-luxuria', 'ÉLAN Luxuria · Jawai', 'https://www.instagram.com/reel/Dd1NlqrzBl5/', 'Dd1NlqrzBl5', 'Evenings & dining at ÉLAN Luxuria', 10, 1);

-- 3. Update ÉLAN Kadambagh cover & banner images with curated Sariska photography
UPDATE `resorts`
SET
    `cover_image` = 'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg',
    `safari_banner_image` = 'assets/img/resorts/kadambagh/balcony-sariska-hills-view.jpg',
    `og_image` = 'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg'
WHERE `slug` = 'elan-kadambagh';

-- 4. Insert 16 curated ÉLAN Kadambagh (Sariska) photographs into gallery_images (duplicate-safe)
INSERT INTO `gallery_images` (`resort_id`, `file_path`, `alt_text`, `caption`, `category`, `global_category`, `width`, `height`, `sort_order`, `is_active`)
SELECT r.`id`, v.`file_path`, v.`alt_text`, v.`caption`, v.`category`, v.`global_category`, v.`width`, v.`height`, v.`sort_order`, 1
FROM `resorts` r
JOIN (
    SELECT 'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg' AS file_path, 'ÉLAN Kadambagh Sariska central pool courtyard glowing at sunset' AS alt_text, 'Sunset reflections across the central pool courtyard' AS caption, 'Architecture' AS category, 'Resorts' AS global_category, 1920 AS width, 1124 AS height, 1 AS sort_order
    UNION ALL SELECT 'assets/img/resorts/kadambagh/twilight-pavilion-pool-view.jpg', 'Pillared veranda looking over the illuminated courtyard pool at ÉLAN Kadambagh', 'Twilight view from the veranda pavilion', 'Architecture', 'Resorts', 1800, 1059, 2
    UNION ALL SELECT 'assets/img/resorts/kadambagh/private-pool-veranda-villa.jpg', 'Private plunge pool and covered veranda overlooking Sariska greenery at ÉLAN Kadambagh', 'Private plunge-pool veranda surrounded by Sariska trees', 'Rooms', 'Rooms', 1800, 1200, 3
    UNION ALL SELECT 'assets/img/resorts/kadambagh/sunken-courtyard-pool-dusk.jpg', 'Sunken yellow-stone seating pit inside the twilight pool courtyard at ÉLAN Kadambagh', 'Sunken courtyard lounge amid the resort pool', 'Pool & Dining', 'Resorts', 1600, 1067, 4
    UNION ALL SELECT 'assets/img/resorts/kadambagh/daylight-resort-pool-deck.jpg', 'Daylight swimming pool deck with loungers and palms at ÉLAN Kadambagh Sariska', 'Sunlit pool deck and palm-lined courtyard', 'Experiences', 'Resorts', 1600, 973, 5
    UNION ALL SELECT 'assets/img/resorts/kadambagh/water-garden-cottages.jpg', 'Terracotta-roofed cottages beside ornamental water gardens at ÉLAN Kadambagh', 'Cottages framed by tranquil water gardens', 'Architecture', 'Resorts', 1600, 1067, 6
    UNION ALL SELECT 'assets/img/resorts/kadambagh/illuminated-cottage-porch.jpg', 'Warm lantern-lit cottage porch at dusk at ÉLAN Kadambagh', 'Evening glow along the cottage veranda', 'Architecture', 'Resorts', 1600, 1067, 7
    UNION ALL SELECT 'assets/img/resorts/kadambagh/veranda-lounge-pavilion.jpg', 'Open-air veranda lounge pavilion with woven lanterns at ÉLAN Kadambagh', 'Open-air lounge pavilion at twilight', 'Experiences', 'Resorts', 1600, 1001, 8
    UNION ALL SELECT 'assets/img/resorts/kadambagh/arched-reception-lounge.jpg', 'Arched sage-green reception hall at ÉLAN Kadambagh Sariska', 'Vaulted reception lounge', 'Architecture', 'Resorts', 1600, 886, 9
    UNION ALL SELECT 'assets/img/resorts/kadambagh/sage-brick-garden-suite.jpg', 'Sage-green brick suite with king bed and sliding balcony doors at ÉLAN Kadambagh', 'Garden-view suite with wildlife artwork', 'Rooms', 'Rooms', 1600, 1067, 10
    UNION ALL SELECT 'assets/img/resorts/kadambagh/arched-pool-suite-interior.jpg', 'White-brick arched suite interior with lounge seating and king bed at ÉLAN Kadambagh', 'Arched suite interior with lounge seating', 'Rooms', 'Rooms', 1600, 1067, 11
    UNION ALL SELECT 'assets/img/resorts/kadambagh/private-plunge-pool-cottage.jpg', 'Private stone-edged plunge pool outside a cottage at ÉLAN Kadambagh', 'Private plunge-pool cottage exterior', 'Rooms', 'Rooms', 1600, 1060, 12
    UNION ALL SELECT 'assets/img/resorts/kadambagh/classic-heritage-king-room.jpg', 'Symmetrical heritage king bedroom with sage brick wall at ÉLAN Kadambagh', 'Classic king room interior', 'Rooms', 'Rooms', 1600, 1067, 13
    UNION ALL SELECT 'assets/img/resorts/kadambagh/vaulted-dining-hall.jpg', 'Vaulted arched dining hall with woven pendant lamps at ÉLAN Kadambagh', 'Vaulted dining hall with woven pendant lanterns', 'Dining', 'Food', 1600, 969, 14
    UNION ALL SELECT 'assets/img/resorts/kadambagh/stone-vanity-bath-suite.jpg', 'White-brick and natural stone vanity bathroom at ÉLAN Kadambagh', 'Natural stone and brick suite bathroom', 'Bath & Wellness', 'Rooms', 1600, 1067, 15
    UNION ALL SELECT 'assets/img/resorts/kadambagh/balcony-sariska-hills-view.jpg', 'Covered balcony overlooking open Sariska meadows and Aravalli hills at ÉLAN Kadambagh', 'Private balcony looking toward the Sariska hills', 'Experiences', 'Jawai', 1600, 1067, 16
) v
WHERE r.`slug` = 'elan-kadambagh'
  AND NOT EXISTS (
      SELECT 1 FROM `gallery_images` g
      WHERE g.`resort_id` = r.`id` AND g.`file_path` = v.`file_path`
  );

-- 5. Register dedicated Experience Gallery page in pages table (for XML sitemap & SEO Manager)
INSERT INTO `pages` (
    `slug`, `template_type`, `title`, `h1`, `meta_title`, `meta_description`,
    `canonical_path`, `og_image`, `schema_type`, `sitemap_priority`, `is_published`
) VALUES (
    'experience-gallery',
    'gallery',
    'ÉLAN Experience Gallery',
    'A Closer Look at ÉLAN.',
    'ÉLAN Experience Gallery | Explore Our Resorts & Experiences',
    'Explore the ÉLAN Hotels & Resorts experience gallery featuring Luxuria, Vanya and Kadambagh through authentic resort photography and memorable experiences.',
    'experience-gallery.html',
    'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg',
    'Organization',
    0.8,
    1
)
ON DUPLICATE KEY UPDATE
    `meta_title` = VALUES(`meta_title`),
    `meta_description` = VALUES(`meta_description`),
    `og_image` = VALUES(`og_image`),
    `is_published` = 1;
