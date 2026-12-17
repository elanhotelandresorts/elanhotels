-- ÉLAN Jawai — Migration 002: Seed Initial Data from Static 25-Page Website

-- 1. Global Site Settings
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'ÉLAN Jawai', 'general'),
('organization_name', 'ÉLAN by DSR Hotels & Group', 'general'),
('site_url', 'https://www.YOUR-DOMAIN.com', 'seo'),
('theme_color', '#0E2A3D', 'general'),
('copyright_year', '2026', 'general'),
('whatsapp_number', '91XXXXXXXXXX', 'contact'),
('phone_display', '[Phone]', 'contact'),
('phone_hours', '[Hours you answer calls]', 'contact'),
('whatsapp_hours', '[+91 number] · replies [during reception hours]', 'contact'),
('email_address', '[Email]', 'contact'),
('footer_address', '[Address], Jawai, Rajasthan', 'contact'),
('google_reviews_url', '#', 'social'),
('instagram_url', '#', 'social'),
('facebook_url', '', 'social'),
('google_site_verification', '', 'seo'),
('gtm_id', '', 'tracking'),
('ga4_id', '', 'tracking'),
('google_ads_id', '', 'tracking'),
('google_ads_lead_label', '', 'tracking'),
('meta_pixel_id', '', 'tracking'),
('clarity_id', '', 'tracking'),
('consent_banner', '1', 'tracking'),
('privacy_url', 'privacy-policy.html', 'tracking');

-- 2. Resorts
INSERT IGNORE INTO `resorts` (
    `slug`, `name`, `hero_kicker`, `location`, `location_full`, `headline`,
    `short_description`, `overview`, `room_count_label`, `max_guests_label`,
    `safari_badge_label`, `safari_banner_title`, `safari_banner_subtitle`,
    `address`, `pin_code`, `directions_summary`, `phone`, `price_range`,
    `rate_label`, `google_maps_url`, `logo_path`, `cover_image`,
    `highlights_json`, `amenities_json`, `status`, `sort_order`
) VALUES
(
    'elan-luxuria',
    'Élan Luxuria',
    'your Jawai retreat',
    'Jawai Bandh',
    'Jawai Bandh, Rajasthan',
    'A luxury resort at Jawai Bandh, where the leopards <i>keep watch</i>',
    '[One honest line about what it''s like — e.g. who it''s best for.]',
    '[Overview — 3 to 4 lines about Élan Luxuria: the setting by Jawai Bandh, the architecture, and what a stay feels like.]',
    '[n] rooms',
    'Up to [n] guests',
    'Leopard safari',
    'Jawai Leopard Safari',
    '[Timings · duration · included or extra]',
    '[Street address]',
    '[PIN]',
    '[Full address] · [Nearest station and airport, with drive times]',
    '[+91 phone]',
    '[₹₹₹]',
    'On request',
    '#',
    'assets/elan-luxuria-logo-white.png',
    'assets/img/resort-at-dusk.jpg',
    '["[Rooms: number and types]", "[What makes it different]", "[Safari: from the resort / nearby]"]',
    '["[Amenity]", "[Amenity]", "[Amenity]", "[Amenity]", "[Amenity]", "[Amenity]"]',
    'active',
    1
),
(
    'elan-vanya',
    'Élan Vanya',
    'your Jawai retreat',
    'Jawai',
    'Jawai, Rajasthan',
    'Your stay at Élan Vanya, in Jawai’s <i>leopard hills</i>',
    '[One honest line about what it''s like — e.g. who it''s best for.]',
    '[Overview — 3 to 4 lines about Élan Vanya: the setting in Jawai, the architecture, and what a stay feels like.]',
    '[n] rooms',
    'Up to [n] guests',
    'Leopard safari',
    'Jawai Leopard Safari',
    '[Timings · duration · included or extra]',
    '[Street address]',
    '[PIN]',
    '[Full address] · [Nearest station and airport, with drive times]',
    '[+91 phone]',
    '[₹₹₹]',
    'On request',
    '#',
    'assets/elan-logo-white.png',
    'assets/img/cottages-and-pool.jpg',
    '["[Rooms: number and types]", "[What makes it different]", "[Safari: from the resort / nearby]"]',
    '["[Amenity]", "[Amenity]", "[Amenity]", "[Amenity]", "[Amenity]", "[Amenity]"]',
    'active',
    2
);

-- 3. Rooms (2 starter categories per resort)
INSERT IGNORE INTO `rooms` (`resort_id`, `name`, `slug`, `size_label`, `occupancy_label`, `image_path`, `image_alt`, `sort_order`, `is_active`)
SELECT r.id, '[Room category 1]', 'room-category-1', '[Size]', 'Sleeps [n]', 'assets/img/four-poster-room.jpg', 'Four-poster bed with a leopard-print throw', 1, 1
FROM `resorts` r WHERE r.slug IN ('elan-luxuria', 'elan-vanya');

INSERT IGNORE INTO `rooms` (`resort_id`, `name`, `slug`, `size_label`, `occupancy_label`, `image_path`, `image_alt`, `sort_order`, `is_active`)
SELECT r.id, '[Room category 2]', 'room-category-2', '[Size]', 'Sleeps [n]', 'assets/img/room-balcony-view.jpg', 'A room opening onto a shaded balcony', 2, 1
FROM `resorts` r WHERE r.slug IN ('elan-luxuria', 'elan-vanya');

-- 4. Brochures
INSERT IGNORE INTO `brochures` (`resort_id`, `title`, `file_path`, `file_size_label`, `is_active`)
SELECT id, 'Élan Luxuria brochure', 'assets/brochures/elan-luxuria-brochure.pdf', '1 MB', 1
FROM `resorts` WHERE slug = 'elan-luxuria';

INSERT IGNORE INTO `brochures` (`resort_id`, `title`, `file_path`, `file_size_label`, `is_active`)
SELECT id, 'Élan Vanya brochure', 'assets/brochures/elan-vanya-brochure.pdf', '1 MB', 1
FROM `resorts` WHERE slug = 'elan-vanya';

-- 5. Gallery Images (16 active resort/global images + 1 additional library image for Élan Luxuria; Élan Vanya shares via repo fallback or own rows)
INSERT INTO `gallery_images` (`resort_id`, `category`, `global_category`, `file_path`, `alt_text`, `caption`, `width`, `height`, `grid_span`, `is_hero_slide`, `hero_sort_order`, `is_global_gallery`, `sort_order`, `is_active`)
SELECT r.id, t.category, t.global_category, t.file_path, t.alt_text, t.caption, t.width, t.height, t.grid_span, t.is_hero_slide, t.hero_sort_order, t.is_global_gallery, t.sort_order, 1
FROM `resorts` r
JOIN (
    SELECT 'Resort' AS category, 'Resorts' AS global_category, 'assets/img/resort-at-dusk.jpg' AS file_path, 'ÉLAN Jawai at dusk, the cottages and pool below the hills' AS alt_text, 'The resort at dusk' AS caption, 1800 AS width, 1013 AS height, 'big' AS grid_span, 1 AS is_hero_slide, 1 AS hero_sort_order, 1 AS is_global_gallery, 1 AS sort_order
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/four-poster-room.jpg', 'Four-poster bed with a leopard-print throw', 'Four-poster rooms', 1800, 1198, 'normal', 1, 3, 1, 2
    UNION ALL SELECT 'Resort', 'Resorts', 'assets/img/cottages-and-pool.jpg', 'Terracotta cottages beside the pool', 'Cottages by the pool', 1198, 1800, 'normal', 1, 2, 1, 3
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/room-balcony-view.jpg', 'A room opening onto a shaded balcony', 'Shaded balcony', 1800, 1198, 'wide', 0, 0, 1, 4
    UNION ALL SELECT 'Resort', 'Resorts', 'assets/img/private-pool.jpg', 'A private pool between stone walls', 'Private pool', 1800, 1200, 'normal', 0, 0, 1, 5
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/room-green-headboard.jpg', 'A bed with leopard-print cushions', 'Suite bedroom', 1800, 1200, 'normal', 0, 0, 0, 6
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/room-curtains.jpg', 'A room with a green sofa and tall curtains', 'Suite lounge', 1800, 1200, 'normal', 0, 0, 0, 7
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/candlelit-bath.jpg', 'A candlelit bath with rose petals', 'Candlelit bath', 1198, 1800, 'normal', 0, 0, 1, 8
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/poolside-breakfast.jpg', 'Breakfast by the pool', 'Breakfast by the pool', 1200, 1800, 'normal', 1, 5, 1, 9
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/balcony-breakfast.jpg', 'Breakfast on a private balcony', 'Balcony breakfast', 1200, 1800, 'normal', 0, 0, 0, 10
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/in-room-breakfast.jpg', 'Breakfast in bed on an ÉLAN tray', 'In-room breakfast', 1200, 1800, 'normal', 0, 0, 1, 11
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/chef-paneer-tikka.jpg', 'The chef preparing paneer tikka', 'Chef at the grill', 1012, 1800, 'normal', 0, 0, 1, 12
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/grilled-paneer.jpg', 'Grilled paneer served in a bamboo steamer', 'Grilled paneer', 1200, 1800, 'wide', 0, 0, 1, 13
    UNION ALL SELECT 'Dining', 'Food', 'assets/img/evening-drink.jpg', 'An evening drink at the table', 'Evening drink', 1200, 1800, 'normal', 0, 0, 0, 14
    UNION ALL SELECT 'Experiences', 'Wildlife', 'assets/img/safari-jeep.jpg', 'The ÉLAN safari jeep, ready for a drive', 'Leopard safari', 1200, 1800, 'tall', 1, 4, 1, 15
    UNION ALL SELECT 'Experiences', 'People', 'assets/img/rabari-welcome.jpg', 'A Rabari host in a red turban at the ÉLAN entrance', 'Rabari welcome', 1200, 1800, 'tall', 0, 0, 1, 16
    UNION ALL SELECT 'Rooms', 'Rooms', 'assets/img/room-green-suite.jpg', 'Green suite interior at ÉLAN Jawai', 'Green suite', 1800, 1200, 'normal', 0, 0, 0, 17
) t
WHERE r.slug = 'elan-luxuria'
AND NOT EXISTS (SELECT 1 FROM `gallery_images` LIMIT 1);

-- 6. Pages SEO & Routing Registry (All 25 pages)
INSERT IGNORE INTO `pages` (`slug`, `template_type`, `title`, `h1`, `meta_title`, `meta_description`, `canonical_path`, `robots_meta`, `og_type`, `og_image`, `schema_type`, `sitemap_priority`, `is_published`) VALUES
('index', 'home', 'Home', 'Luxury resorts in Jawai, Rajasthan', 'Luxury Resorts in Jawai, Rajasthan | Leopard Safari Stays | ÉLAN', 'Two luxury resorts in the leopard hills of Jawai, Rajasthan. Stay at Élan Luxuria or Élan Vanya, add a leopard safari, and book directly on WhatsApp.', '/', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'Home', 1.0, 1),
('resorts', 'inner', 'Our Resorts', 'Our resorts, <i>side by side</i>', 'Our Resorts in Jawai: Élan Luxuria & Élan Vanya | ÉLAN', 'Compare ÉLAN’s two resorts in Jawai, Rajasthan, and choose the stay that suits you. Both can arrange leopard safaris. Ask the price on WhatsApp.', 'resorts.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/cottages-and-pool.jpg', 'Organization', 0.9, 1),
('elan-luxuria', 'resort', 'Élan Luxuria', 'ÉLAN LUXURIA', 'Élan Luxuria, Jawai Bandh | Luxury Resort & Leopard Safari', 'Élan Luxuria is a luxury resort at Jawai Bandh, Rajasthan. See rooms, amenities, dining and leopard safari options, then check dates on WhatsApp.', 'elan-luxuria.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'Hotel', 0.9, 1),
('elan-vanya', 'resort', 'Élan Vanya', 'ÉLAN VANYA', 'Élan Vanya, Jawai | Resort Stay in Rajasthan’s Leopard Hills', 'Élan Vanya is an ÉLAN resort in Jawai, Rajasthan, among the granite leopard hills. See rooms, amenities and safaris, then check dates on WhatsApp.', 'elan-vanya.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'Hotel', 0.9, 1),
('experiences', 'inner', 'Experiences', 'Days in <i>Jawai</i>', 'Things to Do in Jawai | Leopard Safari & Culture | ÉLAN', 'Leopard safaris, wildlife photography, village visits and sunsets at Jawai Bandh. See the experiences ÉLAN can arrange during your stay in Jawai.', 'experiences.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/safari-jeep.jpg', 'Organization', 0.8, 1),
('leopard-safari', 'inner', 'Leopard Safari', 'Jawai Leopard <i>Safari</i>', 'Jawai Leopard Safari | Timings, Tips & Booking | ÉLAN', 'Plan a leopard safari in Jawai, Rajasthan: what a drive is like, what to bring and how to book it with your ÉLAN stay on WhatsApp.', 'leopard-safari.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/safari-jeep.jpg', 'BreadcrumbList', 0.9, 1),
('wildlife-photography', 'inner', 'Wildlife & Photography', 'Wildlife &amp; <i>Photography</i>', 'Wildlife & Bird Photography in Jawai | ÉLAN', 'Hyenas, nilgai, crocodiles and winter birds at Jawai Bandh. Plan wildlife and bird photography in Jawai during your ÉLAN stay.', 'wildlife-photography.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'BreadcrumbList', 0.7, 1),
('nature-landscapes', 'inner', 'Nature & Landscapes', 'Nature &amp; <i>Landscapes</i>', 'Nature & Landscapes of Jawai | Walks and Sunsets | ÉLAN', 'Granite hills, open scrub and sunsets over Jawai Bandh. Short walks and sunrise spots you can enjoy from ÉLAN in Jawai, Rajasthan.', 'nature-landscapes.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/cottages-and-pool.jpg', 'BreadcrumbList', 0.7, 1),
('village-culture', 'inner', 'Village & Culture', 'Village &amp; <i>Culture</i>', 'Rabari Village & Culture Experiences in Jawai | ÉLAN', 'Meet Rabari herders, visit a village potter and see how people in Jawai live alongside leopards. Cultural experiences arranged by ÉLAN.', 'village-culture.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/rabari-welcome.jpg', 'BreadcrumbList', 0.7, 1),
('explore-jawai', 'inner', 'Explore Jawai', 'Jawai, <i>Rajasthan</i>', 'Explore Jawai, Rajasthan | Travel Information | ÉLAN', 'Jawai is a land of granite hills, leopards and Rabari herders in Pali district, between Udaipur and Jodhpur. Plan your visit with ÉLAN.', 'explore-jawai.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'Organization', 0.8, 1),
('best-time-to-visit-jawai', 'inner', 'Best Time to Visit Jawai', 'Jawai through <i>the seasons</i>', 'Best Time to Visit Jawai | Seasons & Weather Guide | ÉLAN', 'When to visit Jawai, Rajasthan: what winter, summer and monsoon are like, and which months suit a leopard safari.', 'best-time-to-visit-jawai.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/cottages-and-pool.jpg', 'BreadcrumbList', 0.8, 1),
('jawai-travel-guide', 'inner', 'Jawai Travel Guide', 'The Jawai <i>field guide</i>', 'Jawai Travel Guide | How to Reach, What to Pack | ÉLAN', 'How to reach Jawai by air, train and road, what to pack, and how to be a good guest in Jawai’s villages and leopard hills.', 'jawai-travel-guide.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/safari-jeep.jpg', 'BreadcrumbList', 0.8, 1),
('places-to-visit-near-jawai', 'inner', 'Places Near Jawai', 'Beyond <i>the hills</i>', 'Places to Visit near Jawai | Day Trips | ÉLAN', 'Day trips from Jawai: Ranakpur Jain Temple, Kumbhalgarh Fort, Jawai Bandh, Bera, Mount Abu and Udaipur. Let ÉLAN plan the route.', 'places-to-visit-near-jawai.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'BreadcrumbList', 0.7, 1),
('gallery', 'inner', 'Gallery', 'Moments from <i>Jawai</i>', 'Photo Gallery | ÉLAN Resorts in Jawai, Rajasthan', 'Photos of ÉLAN in Jawai: rooms, pools, food, safaris and the people who make your stay.', 'gallery.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/four-poster-room.jpg', 'Organization', 0.6, 1),
('journal', 'inner', 'Journal', 'The Jawai <i>journal</i>', 'Jawai Journal | Travel Guides & Leopard Safari Tips | ÉLAN', 'Guides and honest advice on Jawai, leopard safaris and Rajasthan travel, from the team at ÉLAN.', 'journal.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/safari-jeep.jpg', 'Organization', 0.7, 1),
('best-time-leopard-safari-jawai', 'article', 'Best Time for a Leopard Safari in Jawai', 'Best time for a leopard safari in Jawai', 'Best Time for a Leopard Safari in Jawai (Season Guide)', 'The best months for a leopard safari in Jawai, Rajasthan, how morning and evening drives compare, what to pack, and how to book.', 'best-time-leopard-safari-jawai.html', 'index, follow, max-image-preview:large', 'article', 'assets/img/safari-jeep.jpg', 'BlogPosting', 0.8, 1),
('about', 'inner', 'About ÉLAN', 'The story of <i>ÉLAN</i>', 'About ÉLAN | Resorts in Jawai by DSR Hotels & Group', 'The story of ÉLAN, a group of resorts in Jawai, Rajasthan, by DSR Hotels & Group, and the people who look after you during your stay.', 'about.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/rabari-welcome.jpg', 'Organization', 0.6, 1),
('dsr-group', 'inner', 'DSR Hotels & Group', 'DSR Hotels &amp; Group: <i>hospitality in Jawai</i>', 'DSR Hotels & Group | The Company Behind ÉLAN Resorts', 'DSR Hotels & Group builds and runs ÉLAN resorts in Jawai, Rajasthan. Our story, our hotels, leadership, associations, and how to partner with us.', 'dsr-group.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/cottages-and-pool.jpg', 'Organization', 0.7, 1),
('investors', 'inner', 'Investors', 'Invest in Jawai’s <i>next great stays</i>', 'Invest in Boutique Resorts in Jawai | DSR Hotels & Group', 'Partner with DSR Hotels & Group, the company behind ÉLAN resorts in Jawai, Rajasthan. Development, joint venture and brand partnership opportunities.', 'investors.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'BreadcrumbList', 0.6, 1),
('contact', 'inner', 'Contact', 'Write to <i>us</i>', 'Contact ÉLAN Jawai | WhatsApp, Phone & Directions', 'Reach ÉLAN on WhatsApp, phone or email, and find directions to Élan Luxuria and Élan Vanya in Jawai, Rajasthan.', 'contact.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/rabari-welcome.jpg', 'Organization', 0.6, 1),
('faqs', 'inner', 'FAQs', 'Questions, <i>answered</i>', 'FAQs | Booking, Leopard Safari & Getting to Jawai | ÉLAN', 'Answers to common questions about booking ÉLAN, leopard safaris, food, children and getting to Jawai, Rajasthan.', 'faqs.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'Organization', 0.6, 1),
('privacy-policy', 'policy', 'Privacy Policy', 'Privacy policy', 'Privacy Policy | ÉLAN Jawai', 'How ÉLAN collects, uses and protects your information.', 'privacy-policy.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'None', 0.2, 1),
('terms-and-conditions', 'policy', 'Terms & Conditions', 'Terms &amp; conditions', 'Terms & Conditions | ÉLAN Jawai', 'Terms for bookings, payments, stays and activities at ÉLAN in Jawai.', 'terms-and-conditions.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'None', 0.2, 1),
('cancellation-policy', 'policy', 'Cancellation Policy', 'Cancellation policy', 'Cancellation Policy | ÉLAN Jawai', 'How cancellations, refunds and date changes work for stays at ÉLAN in Jawai.', 'cancellation-policy.html', 'index, follow, max-image-preview:large', 'website', 'assets/img/resort-at-dusk.jpg', 'None', 0.2, 1),
('404', 'error', 'Page Not Found', 'This trail goes <i>nowhere</i>.', 'Page Not Found | ÉLAN Jawai', 'The page you are looking for has moved. Return to ÉLAN’s resorts in Jawai.', '404.html', 'noindex, follow', 'website', 'assets/img/resort-at-dusk.jpg', 'None', 0.0, 1);

-- 7. FAQs (Home + Resort-specific)
INSERT INTO `faqs` (`scope`, `resort_id`, `category`, `question`, `answer`, `sort_order`, `is_active`)
SELECT 'home', NULL, 'Planning', q, a, s, 1
FROM (
    SELECT 'Where is Jawai?' AS q, 'Jawai is in Pali district, Rajasthan, between Udaipur and Jodhpur, around Jawai Bandh, a large dam and reservoir.' AS a, 1 AS s
    UNION ALL SELECT 'How do I book a stay at ÉLAN?', 'Send us your dates on WhatsApp. We reply with availability, room options and prices. There is no account or long form to fill in.', 2
    UNION ALL SELECT 'Can you arrange a leopard safari?', 'Yes. Ask when you book and we will suggest timings for your dates. [Confirm what is included in each stay.]', 3
    UNION ALL SELECT 'Which airport is nearest to Jawai?', 'Udaipur and Jodhpur airports are the usual choices, followed by a drive of about [x] hours.', 4
) t
WHERE NOT EXISTS (SELECT 1 FROM `faqs` WHERE `scope` = 'home' LIMIT 1);

INSERT INTO `faqs` (`scope`, `resort_id`, `category`, `question`, `answer`, `sort_order`, `is_active`)
SELECT 'resort', r.id, 'Resort',
    REPLACE(t.q, '{RESORT}', r.name),
    t.a, t.s, 1
FROM `resorts` r
JOIN (
    SELECT 'What are the check-in and check-out times at {RESORT}?' AS q, '[Check-in time] / [Check-out time]' AS a, 1 AS s
    UNION ALL SELECT 'Is the leopard safari included at {RESORT}?', '[Included / on request, with price]', 2
    UNION ALL SELECT 'Is {RESORT} good for families with children?', '[Your answer]', 3
    UNION ALL SELECT 'How far is {RESORT} from Udaipur?', 'About [x] hours by road. We can arrange a pick-up: [yes / no].', 4
    UNION ALL SELECT 'What food is served?', '[Vegetarian / non-vegetarian, meal plans, dietary needs]', 5
) t
WHERE NOT EXISTS (SELECT 1 FROM `faqs` WHERE `scope` = 'resort' LIMIT 1);

-- 8. Featured Journal Post
INSERT IGNORE INTO `journal_posts` (
    `slug`, `category`, `title`, `excerpt`, `lead_paragraph`, `key_points_json`,
    `toc_json`, `featured_image`, `featured_image_alt`, `author_name`, `author_role`,
    `read_time_mins`, `is_featured`, `status`, `meta_title`, `meta_description`
) VALUES (
    'best-time-leopard-safari-jawai',
    'Leopard Safari',
    'Best time for a leopard safari in Jawai',
    'The best months for a leopard safari in Jawai, Rajasthan, how morning and evening drives compare, what to pack, and how to book.',
    'For most travellers, the best time for a leopard safari in Jawai is <strong>October to March</strong>, when mornings are cool and long drives are comfortable. Leopards live in Jawai all year, so the weather, more than the cats, decides the best months for most people.',
    '["October to March: cool mornings, pleasant days, the most popular time", "April to June: hot days, so early and late drives matter most", "July to September: green hills after the rains, with some wet days", "Sightings are never guaranteed in any month"]',
    '[{"id":"short-answer","label":"The short answer"},{"id":"all-year","label":"Can you see leopards in Jawai all year?"},{"id":"month-by-month","label":"Jawai season by season"},{"id":"morning-evening","label":"Morning or evening safari?"},{"id":"what-to-pack","label":"What to wear and pack"},{"id":"how-to-book","label":"How to book your safari"}]',
    'assets/img/safari-jeep.jpg',
    'The ÉLAN safari jeep, ready for a drive',
    '[Author name]',
    '[Role at ÉLAN, and one line on their experience in Jawai.]',
    5,
    1,
    'published',
    'Best Time for a Leopard Safari in Jawai (Season Guide)',
    'The best months for a leopard safari in Jawai, Rajasthan, how morning and evening drives compare, what to pack, and how to book.'
);

-- 9. Starter Guest Testimonial
INSERT INTO `testimonials` (`resort_id`, `guest_name`, `guest_city`, `source_label`, `quote`, `rating`, `is_featured`, `sort_order`, `is_active`)
SELECT NULL, '[Guest first name]', '[city]', 'Google review', '[A real review, copied word for word from Google.]', 5, 1, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `testimonials` LIMIT 1);
