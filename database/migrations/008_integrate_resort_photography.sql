-- ÉLAN Jawai — Migration 008: Dedicated Curated Photography for ÉLAN Luxuria & ÉLAN Vanya
-- Strictly separates Luxuria and Vanya libraries (0 cross-resort mixing).

-- 1. Update resort cover, OG, and feature banner images
UPDATE `resorts`
SET
    `cover_image` = 'assets/img/resorts/luxuria/hero-exterior-cottages.jpg',
    `og_image` = 'assets/img/resorts/luxuria/hero-exterior-cottages.jpg',
    `safari_banner_image` = 'assets/img/resorts/luxuria/garden-walkway-hills.jpg'
WHERE `slug` = 'elan-luxuria';

UPDATE `resorts`
SET
    `cover_image` = 'assets/img/resorts/vanya/hero-twilight-panorama.jpg',
    `og_image` = 'assets/img/resorts/vanya/hero-twilight-panorama.jpg',
    `safari_banner_image` = 'assets/img/resorts/vanya/golden-hour-cottages-hills.jpg'
WHERE `slug` = 'elan-vanya';

UPDATE `pages` SET `og_image` = 'assets/img/resorts/luxuria/hero-exterior-cottages.jpg' WHERE `slug` = 'elan-luxuria';
UPDATE `pages` SET `og_image` = 'assets/img/resorts/vanya/hero-twilight-panorama.jpg' WHERE `slug` = 'elan-vanya';

-- 2. Update room category images per resort
UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET rm.`image_path` = 'assets/img/resorts/luxuria/suite-balcony-wide.jpg',
    rm.`image_alt` = 'Spacious luxury suite at Élan Luxuria with wide sliding glass balcony doors'
WHERE r.`slug` = 'elan-luxuria' AND rm.`sort_order` = 1;

UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET rm.`image_path` = 'assets/img/resorts/luxuria/four-poster-stone-suite.jpg',
    rm.`image_alt` = 'Signature four-poster stone-wall suite at Élan Luxuria with cushioned window bay'
WHERE r.`slug` = 'elan-luxuria' AND rm.`sort_order` = 2;

UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET rm.`image_path` = 'assets/img/resorts/vanya/four-poster-suite-wide.jpg',
    rm.`image_alt` = 'White-draped four-poster luxury suite at Élan Vanya opening onto private veranda'
WHERE r.`slug` = 'elan-vanya' AND rm.`sort_order` = 1;

UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET rm.`image_path` = 'assets/img/resorts/vanya/suite-private-pergola-balcony.jpg',
    rm.`image_alt` = 'Private timber-pergola balcony suite at Élan Vanya overlooking Jawai plains'
WHERE r.`slug` = 'elan-vanya' AND rm.`sort_order` = 2;

-- 3. Deactivate legacy shared resort rows and insert dedicated per-resort curated galleries (duplicate-safe)
UPDATE `gallery_images` SET `is_active` = 0
WHERE `resort_id` IN (SELECT `id` FROM `resorts` WHERE `slug` IN ('elan-luxuria', 'elan-vanya'))
  AND `file_path` NOT LIKE 'assets/img/resorts/%';

INSERT INTO `gallery_images` (`resort_id`, `category`, `global_category`, `file_path`, `alt_text`, `caption`, `width`, `height`, `grid_span`, `is_hero_slide`, `hero_sort_order`, `is_global_gallery`, `sort_order`, `is_active`)
SELECT r.`id`, t.category, t.global_category, t.file_path, t.alt_text, t.caption, t.width, t.height, t.grid_span, t.is_hero_slide, t.hero_sort_order, t.is_global_gallery, t.sort_order, 1
FROM `resorts` r
JOIN (
    SELECT 'Architecture' AS category, 'Resorts' AS global_category, 'assets/img/resorts/luxuria/hero-exterior-cottages.jpg' AS file_path, 'Élan Luxuria twin stone-and-glass luxury cottages set beside manicured lawns' AS alt_text, 'Stone cottages & lawns' AS caption, 1920 AS width, 1280 AS height, 'big' AS grid_span, 1 AS is_hero_slide, 1 AS hero_sort_order, 1 AS is_global_gallery, 1 AS sort_order
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/luxuria/suite-balcony-wide.jpg', 'Spacious luxury suite at Élan Luxuria with wide sliding glass balcony doors', 'Luxury balcony suite', 1800, 1198, 'normal', 0, 0, 1, 2
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/luxuria/four-poster-stone-suite.jpg', 'Signature four-poster bed against natural stone walls with window seat at Élan Luxuria', 'Four-poster stone suite', 1800, 1198, 'wide', 1, 3, 1, 3
    UNION ALL SELECT 'Architecture', 'Resorts', 'assets/img/resorts/luxuria/architecture-veranda-villas.jpg', 'Contemporary stone-clad villas with raised private verandas at Élan Luxuria', 'Private veranda villas', 1600, 1067, 'normal', 0, 0, 1, 4
    UNION ALL SELECT 'Architecture', 'Resorts', 'assets/img/resorts/luxuria/garden-walkway-hills.jpg', 'Palm-lined stone garden pathway leading toward the hills of Jawai at Élan Luxuria', 'Garden path & Jawai hills', 1000, 1500, 'tall', 0, 0, 0, 5
    UNION ALL SELECT 'Architecture', 'Resorts', 'assets/img/resorts/luxuria/stone-villa-lawn-seating.jpg', 'Stone luxury villa with private outdoor lawn seating at Élan Luxuria', 'Villa lawn seating', 998, 1500, 'normal', 0, 0, 0, 6
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/luxuria/balcony-suite-hill-view.jpg', 'Suite interior opening onto a private hill-view balcony at Élan Luxuria', 'Hill-view balcony suite', 1600, 1065, 'normal', 0, 0, 0, 7
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/luxuria/suite-lounge-interior.jpg', 'Emerald lounge seating and framed leopard art inside an Élan Luxuria suite', 'Suite lounge interior', 1000, 1500, 'normal', 0, 0, 0, 8
    UNION ALL SELECT 'Bath & Wellness', 'Rooms', 'assets/img/resorts/luxuria/candlelit-stone-bath.jpg', 'Candlelit soaking tub strewn with rose petals against rustic stone walls at Élan Luxuria', 'Candlelit stone bath', 1600, 1065, 'wide', 0, 0, 1, 9
    UNION ALL SELECT 'Bath & Wellness', 'Rooms', 'assets/img/resorts/luxuria/rose-petal-bath-detail.jpg', 'Warm candlelight and rose petals prepared for an evening bath at Élan Luxuria', 'Rose-petal bath detail', 998, 1500, 'normal', 0, 0, 0, 10
    UNION ALL SELECT 'Pool & Dining', 'Food', 'assets/img/resorts/luxuria/poolside-breakfast-view.jpg', 'Morning breakfast with fresh juices beside the turquoise swimming pool at Élan Luxuria', 'Poolside breakfast', 1000, 1500, 'tall', 1, 5, 1, 11
    UNION ALL SELECT 'Pool & Dining', 'Food', 'assets/img/resorts/luxuria/poolside-breakfast-spread.jpg', 'Curated morning breakfast spread overlooking the stone-walled pool at Élan Luxuria', 'Morning breakfast spread', 1000, 1500, 'normal', 0, 0, 0, 12
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/resorts/luxuria/chef-live-fire-grill.jpg', 'Élan Luxuria chef grilling over glowing open flames under the night sky', 'Live open-fire grill', 1000, 1500, 'normal', 0, 0, 1, 13
    UNION ALL SELECT 'Hospitality', 'People', 'assets/img/resorts/luxuria/traditional-thali-service.jpg', 'Smiling Élan Luxuria host presenting a traditional Rajasthani thali', 'Traditional thali hospitality', 1000, 1500, 'normal', 0, 0, 0, 14
) t
WHERE r.`slug` = 'elan-luxuria'
  AND NOT EXISTS (
      SELECT 1 FROM `gallery_images` g
      WHERE g.`resort_id` = r.`id` AND g.`file_path` = t.file_path
  );

INSERT INTO `gallery_images` (`resort_id`, `category`, `global_category`, `file_path`, `alt_text`, `caption`, `width`, `height`, `grid_span`, `is_hero_slide`, `hero_sort_order`, `is_global_gallery`, `sort_order`, `is_active`)
SELECT r.`id`, t.category, t.global_category, t.file_path, t.alt_text, t.caption, t.width, t.height, t.grid_span, t.is_hero_slide, t.hero_sort_order, t.is_global_gallery, t.sort_order, 1
FROM `resorts` r
JOIN (
    SELECT 'Architecture' AS category, 'Resorts' AS global_category, 'assets/img/resorts/vanya/hero-twilight-panorama.jpg' AS file_path, 'Élan Vanya illuminated terracotta cottages at blue-hour twilight beneath Jawai granite hills' AS alt_text, 'Élan Vanya at twilight' AS caption, 1920 AS width, 1277 AS height, 'big' AS grid_span, 1 AS is_hero_slide, 2 AS hero_sort_order, 1 AS is_global_gallery, 1 AS sort_order
    UNION ALL SELECT 'Architecture', 'Resorts', 'assets/img/resorts/vanya/golden-hour-cottages-hills.jpg', 'Golden-hour sunlight across Élan Vanya terracotta cottages, lawns and Jawai hills', 'Golden hour in Jawai', 1800, 1198, 'wide', 0, 0, 1, 2
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/vanya/four-poster-suite-wide.jpg', 'Bright white-draped four-poster luxury suite opening onto a private balcony at Élan Vanya', 'Four-poster canopy suite', 1800, 1198, 'normal', 0, 0, 1, 3
    UNION ALL SELECT 'Architecture', 'Resorts', 'assets/img/resorts/vanya/terracotta-villas-daylight.jpg', 'Daylight architectural view of Élan Vanya terracotta villas and landscaped pathways', 'Terracotta villas', 1600, 1065, 'normal', 0, 0, 0, 4
    UNION ALL SELECT 'Architecture', 'Resorts', 'assets/img/resorts/vanya/twilight-veranda-deck.jpg', 'Illuminated timber-pergola veranda deck looking over evening lawns at Élan Vanya', 'Twilight veranda deck', 1600, 1065, 'normal', 0, 0, 0, 5
    UNION ALL SELECT 'Architecture', 'Jawai', 'assets/img/resorts/vanya/cottages-granite-hills-dusk.jpg', 'Glowing Élan Vanya cottages nestled directly below Jawai granite ridge at dusk', 'Cottages below granite hills', 998, 1500, 'tall', 0, 0, 1, 6
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/vanya/four-poster-bed-detail.jpg', 'Canopy four-poster bed with leopard-print throw and warm bedside sconces at Élan Vanya', 'Four-poster bed detail', 1600, 1065, 'normal', 0, 0, 0, 7
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/vanya/suite-private-pergola-balcony.jpg', 'Private pergola-shaded terrace balcony opening from a suite at Élan Vanya', 'Private pergola balcony', 1600, 1065, 'normal', 0, 0, 0, 8
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/resorts/vanya/suite-sitting-lounge.jpg', 'Sunlit suite sitting area overlooking the shaded balcony at Élan Vanya', 'Suite sitting lounge', 1600, 1065, 'normal', 0, 0, 0, 9
    UNION ALL SELECT 'Bath & Wellness', 'Rooms', 'assets/img/resorts/vanya/modern-stone-bathroom.jpg', 'Warm stone luxury bathroom with vessel basin and frosted-glass shower at Élan Vanya', 'Stone luxury bathroom', 1600, 1065, 'normal', 0, 0, 0, 10
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/resorts/vanya/heritage-dining-hall.jpg', 'Warm timber-furnished dining hall with heritage patterned tile floor at Élan Vanya', 'Heritage dining hall', 1600, 1065, 'normal', 0, 0, 1, 11
    UNION ALL SELECT 'Experiences', 'People', 'assets/img/resorts/vanya/rabari-lantern-walkway.jpg', 'Rabari host in crimson turban carrying a glowing lantern along Élan Vanya cottage walkway', 'Rabari lantern welcome', 998, 1500, 'tall', 1, 4, 1, 12
    UNION ALL SELECT 'Experiences', 'Jawai', 'assets/img/resorts/vanya/dusk-lantern-jawai-hills.jpg', 'Glowing hurricane lantern on the veranda railing with Jawai granite hills at dusk', 'Dusk lantern & hills', 844, 1500, 'normal', 0, 0, 0, 13
    UNION ALL SELECT 'Experiences', 'People', 'assets/img/resorts/vanya/sunset-courtyard-lounge.jpg', 'Guests relaxing in the outdoor courtyard lounge at Élan Vanya at sunset', 'Sunset courtyard lounge', 844, 1500, 'normal', 0, 0, 0, 14
) t
WHERE r.`slug` = 'elan-vanya'
  AND NOT EXISTS (
      SELECT 1 FROM `gallery_images` g
      WHERE g.`resort_id` = r.`id` AND g.`file_path` = t.file_path
  );
