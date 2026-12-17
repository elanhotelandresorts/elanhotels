-- ÉLAN Jawai — Migration 006: Extend Phase 1 CMS, SEO & Dynamic Journal Columns
-- Strictly additive; preserves all Phase 1 data and seeds dynamic article body_html.

ALTER TABLE `pages`
    ADD COLUMN `og_title` VARCHAR(255) NULL AFTER `og_type`,
    ADD COLUMN `og_description` TEXT NULL AFTER `og_title`,
    ADD COLUMN `sitemap_include` TINYINT(1) NOT NULL DEFAULT 1 AFTER `sitemap_priority`,
    ADD COLUMN `banner_image` VARCHAR(255) NULL AFTER `hero_subtitle`,
    ADD COLUMN `body_html` LONGTEXT NULL AFTER `content_json`;

UPDATE `pages` SET `sitemap_include` = 0 WHERE `slug` = '404';

ALTER TABLE `resorts`
    ADD COLUMN `whatsapp_message` TEXT NULL AFTER `google_maps_embed`,
    ADD COLUMN `meta_title` VARCHAR(255) NULL AFTER `whatsapp_message`,
    ADD COLUMN `meta_description` TEXT NULL AFTER `meta_title`,
    ADD COLUMN `og_image` VARCHAR(255) NULL AFTER `meta_description`;

UPDATE `resorts` r
JOIN `pages` p ON p.`slug` = r.`slug`
SET
    r.`meta_title` = COALESCE(r.`meta_title`, p.`meta_title`),
    r.`meta_description` = COALESCE(r.`meta_description`, p.`meta_description`),
    r.`og_image` = COALESCE(r.`og_image`, p.`og_image`);

ALTER TABLE `journal_posts`
    ADD COLUMN `canonical_path` VARCHAR(220) NULL AFTER `meta_description`,
    ADD COLUMN `og_image` VARCHAR(255) NULL AFTER `canonical_path`,
    ADD COLUMN `scheduled_at` DATETIME NULL AFTER `published_at`;

UPDATE `journal_posts`
SET
    `canonical_path` = COALESCE(`canonical_path`, CONCAT(`slug`, '.html')),
    `og_image` = COALESCE(`og_image`, `featured_image`),
    `body_html` = COALESCE(`body_html`,
        '<h2 id="short-answer" class="serif" style="margin:44px 0 0;font-size:34px;line-height:1.15;color:#0E2A3D">The short answer</h2>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75">Plan for October to March if you want comfortable weather. If your dates are flexible, ask us on WhatsApp which weeks our guides prefer this year. [Add your guides’ own advice here.]</p>'
        '<h2 id="all-year" class="serif" style="margin:44px 0 0;font-size:34px;line-height:1.15;color:#0E2A3D">Can you see leopards in Jawai all year?</h2>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75">Yes. Jawai’s leopards are not in a fenced national park: they live among the granite hills and caves, close to villages, temples and the Rabari herders who share the land. Safaris run through the year, and every drive is different. No one can promise a sighting, and a good guide will tell you that honestly.</p>'
        '<h2 id="month-by-month" class="serif" style="margin:44px 0 0;font-size:34px;line-height:1.15;color:#0E2A3D">Jawai season by season</h2>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75"><strong>October to February (winter).</strong> Cool mornings and pleasant afternoons. Migratory birds gather at Jawai Bandh. This is the busiest season, so book early around holidays.</p>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75"><strong>March to June (summer).</strong> Days get hot, especially from April. Early-morning and late-afternoon drives are the most comfortable. [Add your guides’ view on summer sightings.]</p>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75"><strong>July to September (monsoon).</strong> The hills turn green and the dam fills. Some days may be wet, and a few tracks can be harder to drive.</p>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75">See our full guide to the <a href="best-time-to-visit-jawai.html">best time to visit Jawai</a> for weather and festivals.</p>'
        '<h2 id="morning-evening" class="serif" style="margin:44px 0 0;font-size:34px;line-height:1.15;color:#0E2A3D">Morning or evening safari?</h2>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75">Leopards are most active around dawn and dusk, so drives go out early in the morning and late in the afternoon. Mornings are cooler and the light is soft; evenings end with the hills turning gold. If you are staying two nights, try one of each. [Add your safari timings.]</p>'
        '<h2 id="what-to-pack" class="serif" style="margin:44px 0 0;font-size:34px;line-height:1.15;color:#0E2A3D">What to wear and pack</h2>'
        '<ul style="margin:14px 0 0;padding-left:20px;color:#3E4A53;font-size:18px;line-height:1.8"><li>Layers for winter mornings: it can be cold in an open jeep</li><li>Neutral colours, a hat and sunglasses</li><li>A camera or phone with a good zoom, and binoculars</li><li>Water and sunscreen</li></ul>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75">More tips in our <a href="jawai-travel-guide.html">Jawai travel guide</a>.</p>'
        '<h2 id="how-to-book" class="serif" style="margin:44px 0 0;font-size:34px;line-height:1.15;color:#0E2A3D">How to book your safari</h2>'
        '<p style="margin:14px 0 0;color:#3E4A53;font-size:18px;line-height:1.75">Tell us your dates and how many people are coming on WhatsApp, and we will add the <a href="leopard-safari.html">leopard safari</a> to your stay at <a href="elan-luxuria.html">Élan Luxuria</a> or <a href="elan-vanya.html">Élan Vanya</a>.</p>'
    )
WHERE `slug` = 'best-time-leopard-safari-jawai';
