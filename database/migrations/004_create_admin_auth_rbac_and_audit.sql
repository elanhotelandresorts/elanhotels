-- ÉLAN Jawai — Migration 004: Admin Authentication, 5-Role RBAC & Activity Audit Log
-- Strictly additive; preserves all Phase 1 tables.

CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(60) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_role_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(80) NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `module` VARCHAR(60) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_permission_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
    `role_id` INT UNSIGNED NOT NULL,
    `permission_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`, `permission_id`),
    CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(180) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login_at` DATETIME NULL,
    `password_changed_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admin_email` (`email`),
    KEY `idx_admin_role_active` (`role_id`, `is_active`),
    CONSTRAINT `fk_admin_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(180) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `succeeded` TINYINT(1) NOT NULL DEFAULT 0,
    `attempted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_login_ip_time` (`ip_address`, `attempted_at`),
    KEY `idx_login_email_time` (`email`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NULL,
    `user_name` VARCHAR(120) NOT NULL DEFAULT 'System',
    `action` VARCHAR(80) NOT NULL,
    `entity_type` VARCHAR(60) NULL,
    `entity_id` VARCHAR(60) NULL,
    `summary` VARCHAR(255) NOT NULL,
    `meta_json` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_activity_created` (`created_at`),
    KEY `idx_activity_user` (`user_id`, `created_at`),
    KEY `idx_activity_entity` (`entity_type`, `entity_id`),
    CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed 5 Roles
INSERT IGNORE INTO `roles` (`slug`, `name`, `description`) VALUES
('super_admin', 'Super Admin', 'Full system access including users, roles, settings, and audit logs'),
('administrator', 'Administrator', 'Manage website content, resorts, media, SEO, and leads'),
('content_manager', 'Content Manager', 'Manage pages, journal articles, FAQs, galleries, and website content'),
('marketing_manager', 'Marketing Manager', 'Manage SEO metadata, tracking settings, and marketing content'),
('lead_manager', 'Lead Manager', 'Manage enquiries, lead statuses, notes, and follow-ups');

-- Seed Granular Permissions
INSERT IGNORE INTO `permissions` (`slug`, `name`, `module`) VALUES
('dashboard.view', 'View Admin Dashboard', 'dashboard'),
('resorts.manage', 'Manage Resorts, Rooms & Brochures', 'resorts'),
('pages.manage', 'Manage Website Pages & FAQs', 'pages'),
('media.manage', 'Manage Media & Photo Galleries', 'media'),
('journal.manage', 'Manage Journal Articles', 'journal'),
('seo.manage', 'Manage Centralized SEO & Metadata', 'seo'),
('leads.manage', 'Manage Enquiries & Leads CRM', 'leads'),
('settings.manage', 'Manage Site & Tracking Settings', 'settings'),
('users.manage', 'Manage Admin Users & Roles', 'users'),
('audit.view', 'View Admin Activity Logs', 'audit');

-- Seed Role -> Permission Matrix
-- Super Admin: all permissions
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p WHERE r.slug = 'super_admin';

-- Administrator: everything except users.manage
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r JOIN `permissions` p
WHERE r.slug = 'administrator' AND p.slug IN (
    'dashboard.view','resorts.manage','pages.manage','media.manage','journal.manage','seo.manage','leads.manage','settings.manage','audit.view'
);

-- Content Manager: dashboard, pages, media, journal, resorts (content)
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r JOIN `permissions` p
WHERE r.slug = 'content_manager' AND p.slug IN (
    'dashboard.view','pages.manage','media.manage','journal.manage'
);

-- Marketing Manager: dashboard, seo, settings, journal
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r JOIN `permissions` p
WHERE r.slug = 'marketing_manager' AND p.slug IN (
    'dashboard.view','seo.manage','settings.manage','journal.manage'
);

-- Lead Manager: dashboard, leads
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r JOIN `permissions` p
WHERE r.slug = 'lead_manager' AND p.slug IN (
    'dashboard.view','leads.manage'
);
