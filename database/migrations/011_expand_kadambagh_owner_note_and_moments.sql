-- ÉLAN Hotels & Resorts — Migration 011: ÉLAN Kadambagh (Sariska), Owner's Note CMS & Moments Video Showcase
-- Duplicate-safe additive migration (no DROP/TRUNCATE; preserves existing Luxuria & Vanya data).

-- 1. Register third independent property: ÉLAN Kadambagh (Sariska, Rajasthan)
INSERT INTO `resorts` (
    `slug`, `name`, `hero_kicker`, `location`, `location_full`, `headline`,
    `short_description`, `overview`, `room_count_label`, `max_guests_label`,
    `safari_badge_label`, `safari_banner_title`, `safari_banner_subtitle`,
    `address`, `pin_code`, `directions_summary`, `phone`, `price_range`, `rate_label`,
    `google_maps_url`, `logo_path`, `cover_image`, `highlights_json`, `amenities_json`,
    `status`, `sort_order`
) VALUES (
    'elan-kadambagh',
    'Élan Kadambagh',
    'ÉLAN BY DSR GROUP · SARISKA, RAJASTHAN',
    'Sariska',
    'Sariska, Rajasthan',
    'ÉLAN Kadambagh — <i>Sariska</i>',
    'Our Sariska destination by DSR Hotels & Group. Verified property details, accommodation categories and curated photography are managed in the CMS.',
    'ÉLAN Kadambagh is part of the ÉLAN Hotels & Resorts portfolio by DSR Hotels & Group in Sariska, Rajasthan. Verified property overview, suite categories, dining details and Sariska wilderness itineraries are managed in the Admin CMS and will be published upon management approval.',
    'Managed in CMS',
    'On enquiry',
    'Sariska, Rajasthan',
    'Sariska Wilderness',
    'Experiences and itineraries available on enquiry',
    'Sariska, Rajasthan',
    '',
    'Verified address and travel distances for ÉLAN Kadambagh, Sariska are awaiting management approval in the Admin CMS.',
    '+91 77377 59884',
    '',
    'On request',
    '',
    'assets/elan-logo-white.png',
    NULL,
    '["Sariska, Rajasthan — Part of the ÉLAN by DSR Hotels & Group portfolio", "Verified rooms, amenities and curated photography managed via Admin CMS", "Direct enquiry through our hospitality desk"]',
    '[]',
    'active',
    3
)
ON DUPLICATE KEY UPDATE
    `updated_at` = CURRENT_TIMESTAMP;

-- 2. Register ÉLAN Kadambagh SEO entry in pages table (for sitemap.xml & SEO Manager)
INSERT INTO `pages` (
    `slug`, `template_type`, `title`, `h1`, `meta_title`, `meta_description`,
    `canonical_path`, `og_image`, `schema_type`, `sitemap_priority`, `is_published`
) VALUES (
    'elan-kadambagh',
    'resort',
    'Élan Kadambagh, Sariska',
    'ÉLAN KADAMBAGH',
    'Élan Kadambagh, Sariska | ÉLAN by DSR Hotels & Group',
    'Élan Kadambagh in Sariska, Rajasthan, by DSR Hotels & Group. Enquire directly with our hospitality team for stays and experiences.',
    'elan-kadambagh.html',
    'assets/elan-logo-navy.png',
    'Hotel',
    0.9,
    1
)
ON DUPLICATE KEY UPDATE
    `updated_at` = CURRENT_TIMESTAMP;

-- 3. Seed CMS-controlled Owner's Note (unpublished by default until management approval) & Moments Video Showcase keys
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('owner_note_published', '0', 'homepage'),
('owner_note_eyebrow', 'A NOTE FROM US', 'homepage'),
('owner_note_heading', 'A Message From the Heart of ÉLAN', 'homepage'),
('owner_note_quote', '', 'homepage'),
('owner_note_message', '', 'homepage'),
('owner_note_supporting', '', 'homepage'),
('owner_note_name', '', 'homepage'),
('owner_note_designation', '', 'homepage'),
('owner_note_photo', '', 'homepage'),
('moments_videos_json', '', 'homepage');

-- 4. Update DSR Group & Investor Relations SEO metadata to reflect the 3-property portfolio
UPDATE `pages`
SET
    `meta_title` = 'DSR Hotels & Group | The Company Behind ÉLAN Resorts',
    `meta_description` = 'DSR Hotels & Group builds and operates ÉLAN Hotels & Resorts across Rajasthan — ÉLAN Luxuria (Jawai), ÉLAN Vanya (Jawai) and ÉLAN Kadambagh (Sariska).'
WHERE `slug` = 'dsr-group';

UPDATE `pages`
SET
    `meta_title` = 'Investor Relations | DSR Hotels & Group — ÉLAN Resorts',
    `meta_description` = 'Partner with DSR Hotels & Group in destination-led boutique hospitality under the ÉLAN Hotels & Resorts brand across Rajasthan.'
WHERE `slug` = 'investors';
