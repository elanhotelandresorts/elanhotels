-- ÉLAN Jawai — Migration 009: Real Production Content for ÉLAN Luxuria & Verified Contact Details

-- 1. Update global verified contact settings (DSR Hotels & Group)
UPDATE `site_settings` SET `setting_value` = '917737759884' WHERE `setting_key` = 'whatsapp_number';
UPDATE `site_settings` SET `setting_value` = '+91 77377 59884' WHERE `setting_key` = 'phone_display';
UPDATE `site_settings` SET `setting_value` = '+91 77377 59884 · Direct Hospitality Desk' WHERE `setting_key` = 'whatsapp_hours';
UPDATE `site_settings` SET `setting_value` = 'contact@dsrgroup.org.in' WHERE `setting_key` = 'email_address';
UPDATE `site_settings` SET `setting_value` = 'Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126' WHERE `setting_key` = 'footer_address';

-- 2. Update ÉLAN Luxuria resort record with verified production copy & location
UPDATE `resorts`
SET
    `hero_kicker` = 'ÉLAN BY DSR GROUP · LUXURIA JAWAI',
    `location` = 'Jawai Bandh',
    `location_full` = 'Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126',
    `headline` = 'Discover the Art of <i>Wild Serenity</i>',
    `short_description` = 'Where thoughtfully designed stone-inspired accommodation, dramatic granite landscapes and refined hospitality exist in harmony at Jawai Bandh.',
    `overview` = 'Nestled amid the striking granite hills and serene landscapes of Jawai, ÉLAN Luxuria offers an intimate escape where nature and refined hospitality exist in harmony. From distinctive stone-inspired accommodation to relaxing poolside moments and scenic dining, every element invites you to slow down and reconnect with your surroundings. Whether you are seeking a peaceful retreat, an adventurous leopard safari or meaningful moments with loved ones, ÉLAN Luxuria brings together the experiences that make Jawai special.',
    `room_count_label` = '4 Suites & Villas',
    `max_guests_label` = 'Up to 3 guests / suite',
    `safari_badge_label` = 'Leopard Safari',
    `safari_banner_title` = 'Beyond the Stay. Into the Wild.',
    `safari_banner_subtitle` = 'Leopard Safari · Jawai Bandh · Nature Walks · Riverside Wildlife Trails',
    `address` = 'Mantri Mod, Jawai Bandh, Jivda',
    `pin_code` = '306126',
    `directions_summary` = 'Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126 · Maharana Pratap Airport (~168 km) · Sumerpur Jawai Bandh Railway Station (~17 km) · Sumerpur Bus Stand (~25 km)',
    `phone` = '+91 77377 59884',
    `highlights_json` = '["4 Luxury Units: The Leopard Royale Suite (603 sq. ft.) & The Imperial Pool Villa (646 sq. ft.)", "Mountain View Dining with Indian & traditional Rajasthani specialities", "Curated Leopard Safari, Jawai Bandh, Candlelight Dinners & Folk Music evenings"]',
    `amenities_json` = '["Television", "Air Conditioning", "Telephone", "Hair Dryer", "Room Service", "24-Hour Concierge", "Parking", "Wi-Fi", "Mountain View Dining"]'
WHERE `slug` = 'elan-luxuria';

-- 3. Update ÉLAN Luxuria room categories (The Leopard Royale Suite & The Imperial Pool Villa)
UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET
    rm.`name` = 'The Leopard Royale Suite',
    rm.`size_label` = '603 sq. ft. · 2 units',
    rm.`occupancy_label` = '1 King Bed · Max 3 guests · Mountain / Garden View',
    rm.`description` = 'Inspired by the untamed beauty of Jawai, The Leopard Royale Suite combines nature-inspired design with refined comfort. Stone-textured interiors, warm wooden details and distinctive leopard-inspired accents create an intimate atmosphere that reflects the wilderness outside.',
    rm.`image_path` = 'assets/img/resorts/luxuria/four-poster-stone-suite.jpg',
    rm.`image_alt` = 'The Leopard Royale Suite at Élan Luxuria with four-poster wooden bed and natural stone walls'
WHERE r.`slug` = 'elan-luxuria' AND rm.`sort_order` = 1;

UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET
    rm.`name` = 'The Imperial Pool Villa',
    rm.`size_label` = '646 sq. ft. · 2 units',
    rm.`occupancy_label` = '1 King Bed · Max 3 guests · Pool / Nature View',
    rm.`description` = 'Discover a more intimate side of luxury at The Imperial Pool Villa. Thoughtfully designed for privacy and relaxation, this accommodation combines elegant interiors, refined comforts and a private pool surrounded by the natural beauty of Jawai.',
    rm.`image_path` = 'assets/img/resorts/luxuria/suite-balcony-wide.jpg',
    rm.`image_alt` = 'The Imperial Pool Villa at Élan Luxuria with spacious interiors and private pool access'
WHERE r.`slug` = 'elan-luxuria' AND rm.`sort_order` = 2;
