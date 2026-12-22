-- ÉLAN Jawai — Migration 010: Real Production Content for ÉLAN Vanya Jawai

-- 1. Update ÉLAN Vanya resort record with verified production copy, address & phone
UPDATE `resorts`
SET
    `hero_kicker` = 'ÉLAN BY DSR GROUP · JAWAI, RAJASTHAN',
    `location` = 'Jawai Bandh',
    `location_full` = 'Jawai Bandh, Near Pola Hill, Kothar, Sumerpur, Rajasthan 306126',
    `headline` = 'An Escape Into the <i>Heart of Jawai</i>',
    `short_description` = 'A nature-inspired wilderness resort with 8 accommodation units, infinity pool, Dune & Flame restaurant, kids play area, gaming zone and curated Jawai experiences.',
    `overview` = 'Set amidst the breathtaking wilderness of Jawai, ÉLAN Vanya offers a refreshing escape where nature, tranquillity and refined hospitality come together. Surrounded by striking granite hills and the raw beauty of Rajasthan, the resort invites you to leave everyday life behind and reconnect with the natural world. Whether you are planning a peaceful couple''s getaway, a family holiday or a memorable gathering with loved ones, ÉLAN Vanya offers a welcoming setting for meaningful moments. From relaxing by the infinity pool to discovering the wilderness and experiencing local culture, every stay brings together comfort, exploration and authentic hospitality.',
    `room_count_label` = '8 Accommodation Units',
    `max_guests_label` = 'Up to 6 adults / family suite',
    `safari_badge_label` = 'Infinity Pool & Safari',
    `safari_banner_title` = 'Discover the Wild Side of Jawai',
    `safari_banner_subtitle` = 'Leopard Safari · Jawai Bandh · Nature Walks · Riverside Wildlife Trails',
    `address` = 'Jawai Bandh, Near Pola Hill, Kothar, Sumerpur',
    `pin_code` = '306126',
    `directions_summary` = 'Jawai Bandh, Near Pola Hill, Kothar, Sumerpur, Rajasthan 306126 · Maharana Pratap Airport (~147 km) · Sumerpur Jawai Bandh Railway Station (~21 km) · Sumerpur Bus Stand (~25 km)',
    `phone` = '+91 6377455883',
    `google_maps_url` = 'https://maps.google.com/?q=Jawai+Bandh+Near+Pola+Hill+Kothar+Sumerpur+Rajasthan+306126',
    `highlights_json` = '["8 thoughtfully designed units: Superior Room Suite (600 sq. ft.) & Presidential Family Suites (700 sq. ft.)", "Infinity swimming pool, dedicated kids play area, indoor gaming zone & Dune & Flame restaurant", "Folk Music, Live Kitchen, Candlelight Dinner, Pottery, Horse Riding, Mountain Hi-Tea & Leopard Safari"]',
    `amenities_json` = '["Television", "Air Conditioning", "Telephone", "Hair Dryer", "Mini Fridge", "Room Service", "24-Hour Concierge", "Parking", "Infinity Pool", "Kids Play Area", "Gaming Zone", "Wi-Fi", "Dune & Flame Dining"]'
WHERE `slug` = 'elan-vanya';

-- 2. Update ÉLAN Vanya room categories (Superior Room Suite & Presidential Family Suites)
UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET
    rm.`name` = 'Superior Room Suite',
    rm.`size_label` = '600 sq. ft. · Mountain / Garden View',
    rm.`occupancy_label` = '1 King Bed · Max 3 adults · Private Balcony',
    rm.`description` = 'Enjoy a relaxing stay in our elegantly designed Superior Room Suite, featuring comfortable bedding, a cosy seating area, private balcony, attached washroom, 32-inch television, air conditioning and airy windows.',
    rm.`image_path` = 'assets/img/resorts/vanya/four-poster-suite-wide.jpg',
    rm.`image_alt` = 'Superior Room Suite at Élan Vanya with four-poster bed and private balcony'
WHERE r.`slug` = 'elan-vanya' AND rm.`sort_order` = 1;

UPDATE `rooms` rm
JOIN `resorts` r ON r.`id` = rm.`resort_id`
SET
    rm.`name` = 'Presidential Family Suites',
    rm.`size_label` = '700 sq. ft. · Garden View',
    rm.`occupancy_label` = '2 King Beds · Max 6 adults · Living Space',
    rm.`description` = 'Designed with families and larger groups in mind, the Presidential Family Suites offer generous space, two king beds, thoughtfully arranged living spaces, attached washroom, 42-inch television, air conditioning and airy windows.',
    rm.`image_path` = 'assets/img/resorts/vanya/suite-private-pergola-balcony.jpg',
    rm.`image_alt` = 'Presidential Family Suites at Élan Vanya overlooking Jawai gardens'
WHERE r.`slug` = 'elan-vanya' AND rm.`sort_order` = 2;
