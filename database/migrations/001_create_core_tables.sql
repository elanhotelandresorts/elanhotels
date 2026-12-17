-- ÉLAN Jawai — Migration 001: Core Phase 1 Schema
-- Engine: InnoDB | Charset: utf8mb4_unicode_ci

CREATE TABLE IF NOT EXISTS `schema_migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `applied_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_migration` (`migration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT NULL,
    `setting_group` ENUM('general','contact','social','seo','tracking') NOT NULL DEFAULT 'general',
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_setting_key` (`setting_key`),
    KEY `idx_setting_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `resorts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(100) NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `hero_kicker` VARCHAR(150) NOT NULL DEFAULT 'your Jawai retreat',
    `location` VARCHAR(150) NOT NULL,
    `location_full` VARCHAR(200) NOT NULL,
    `headline` VARCHAR(255) NOT NULL,
    `short_description` TEXT NULL,
    `overview` TEXT NULL,
    `room_count_label` VARCHAR(80) NOT NULL DEFAULT '[n] rooms',
    `max_guests_label` VARCHAR(80) NOT NULL DEFAULT 'Up to [n] guests',
    `safari_badge_label` VARCHAR(100) NOT NULL DEFAULT 'Leopard safari',
    `safari_banner_title` VARCHAR(150) NOT NULL DEFAULT 'Jawai Leopard Safari',
    `safari_banner_subtitle` VARCHAR(255) NOT NULL DEFAULT '[Timings · duration · included or extra]',
    `safari_banner_image` VARCHAR(255) NULL,
    `address` VARCHAR(255) NULL,
    `pin_code` VARCHAR(30) NULL,
    `directions_summary` TEXT NULL,
    `phone` VARCHAR(60) NULL,
    `price_range` VARCHAR(40) NULL,
    `rate_label` VARCHAR(80) NOT NULL DEFAULT 'On request',
    `google_maps_url` VARCHAR(500) NULL,
    `google_maps_embed` TEXT NULL,
    `logo_path` VARCHAR(255) NOT NULL DEFAULT 'assets/elan-logo-white.png',
    `cover_image` VARCHAR(255) NULL,
    `highlights_json` JSON NULL,
    `amenities_json` JSON NULL,
    `status` ENUM('active','draft') NOT NULL DEFAULT 'active',
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_resort_slug` (`slug`),
    KEY `idx_resort_status_sort` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rooms` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `resort_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(120) NOT NULL,
    `size_label` VARCHAR(80) NULL,
    `occupancy_label` VARCHAR(80) NULL,
    `description` TEXT NULL,
    `rate_label` VARCHAR(80) NULL,
    `amenities_json` JSON NULL,
    `image_path` VARCHAR(255) NULL,
    `image_alt` VARCHAR(255) NULL,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 1,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_resort_room_slug` (`resort_id`, `slug`),
    KEY `idx_rooms_resort_sort` (`resort_id`, `is_active`, `sort_order`),
    CONSTRAINT `fk_rooms_resort` FOREIGN KEY (`resort_id`) REFERENCES `resorts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `resort_id` INT UNSIGNED NULL,
    `category` VARCHAR(80) NOT NULL DEFAULT 'Resort',
    `global_category` VARCHAR(80) NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `alt_text` VARCHAR(255) NOT NULL DEFAULT '',
    `caption` VARCHAR(255) NULL,
    `width` SMALLINT UNSIGNED NULL,
    `height` SMALLINT UNSIGNED NULL,
    `grid_span` ENUM('normal','wide','tall','big') NOT NULL DEFAULT 'normal',
    `is_hero_slide` TINYINT(1) NOT NULL DEFAULT 0,
    `hero_sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_global_gallery` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 1,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_gallery_resort` (`resort_id`, `is_active`, `sort_order`),
    KEY `idx_gallery_global` (`is_global_gallery`, `is_active`, `sort_order`),
    KEY `idx_gallery_hero` (`is_hero_slide`, `is_active`, `hero_sort_order`),
    CONSTRAINT `fk_gallery_resort` FOREIGN KEY (`resort_id`) REFERENCES `resorts`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `brochures` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `resort_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(180) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_size_label` VARCHAR(40) NOT NULL DEFAULT '1 MB',
    `mime_type` VARCHAR(80) NOT NULL DEFAULT 'application/pdf',
    `download_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_brochure_resort` (`resort_id`),
    CONSTRAINT `fk_brochures_resort` FOREIGN KEY (`resort_id`) REFERENCES `resorts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(150) NOT NULL,
    `template_type` ENUM('home','resort','inner','article','policy','error') NOT NULL DEFAULT 'inner',
    `title` VARCHAR(200) NOT NULL,
    `h1` VARCHAR(255) NULL,
    `hero_kicker` VARCHAR(120) NULL,
    `hero_subtitle` TEXT NULL,
    `breadcrumb_json` JSON NULL,
    `whatsapp_prefill` TEXT NULL,
    `content_json` JSON NULL,
    `meta_title` VARCHAR(255) NOT NULL,
    `meta_description` TEXT NULL,
    `canonical_path` VARCHAR(200) NOT NULL,
    `robots_meta` VARCHAR(120) NOT NULL DEFAULT 'index, follow, max-image-preview:large',
    `og_type` VARCHAR(40) NOT NULL DEFAULT 'website',
    `og_image` VARCHAR(255) NULL,
    `schema_type` VARCHAR(80) NOT NULL DEFAULT 'Organization',
    `sitemap_priority` DECIMAL(2,1) NOT NULL DEFAULT 0.7,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_page_slug` (`slug`),
    KEY `idx_pages_published` (`is_published`, `template_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faqs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `scope` ENUM('home','global','resort','investors') NOT NULL DEFAULT 'global',
    `resort_id` INT UNSIGNED NULL,
    `category` VARCHAR(100) NULL,
    `question` VARCHAR(300) NOT NULL,
    `answer` TEXT NOT NULL,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 1,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_faqs_scope` (`scope`, `resort_id`, `is_active`, `sort_order`),
    CONSTRAINT `fk_faqs_resort` FOREIGN KEY (`resort_id`) REFERENCES `resorts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `journal_posts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(180) NOT NULL,
    `category` VARCHAR(100) NOT NULL DEFAULT 'Jawai Travel Guide',
    `title` VARCHAR(255) NOT NULL,
    `excerpt` TEXT NULL,
    `lead_paragraph` TEXT NULL,
    `key_points_json` JSON NULL,
    `body_html` LONGTEXT NULL,
    `toc_json` JSON NULL,
    `featured_image` VARCHAR(255) NULL,
    `featured_image_alt` VARCHAR(255) NULL,
    `author_name` VARCHAR(120) NOT NULL DEFAULT '[Author name]',
    `author_role` VARCHAR(200) NOT NULL DEFAULT '[Role at ÉLAN, and one line on their experience in Jawai.]',
    `read_time_mins` SMALLINT UNSIGNED NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
    `published_at` DATE NULL,
    `meta_title` VARCHAR(255) NULL,
    `meta_description` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_journal_slug` (`slug`),
    KEY `idx_journal_status` (`status`, `is_featured`, `published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `testimonials` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `resort_id` INT UNSIGNED NULL,
    `guest_name` VARCHAR(120) NOT NULL,
    `guest_city` VARCHAR(120) NULL,
    `source_label` VARCHAR(80) NOT NULL DEFAULT 'Google review',
    `quote` TEXT NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 1,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_testimonials_resort` (`resort_id`, `is_active`, `is_featured`),
    CONSTRAINT `fk_testimonials_resort` FOREIGN KEY (`resort_id`) REFERENCES `resorts`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
