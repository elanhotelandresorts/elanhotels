-- ÉLAN Jawai — Migration 005: Leads CRM & Internal Notes Tables
-- Strictly additive; preserves all Phase 1 tables.

CREATE TABLE IF NOT EXISTS `leads` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `resort_id` INT UNSIGNED NULL,
    `source` ENUM('contact_form','resort_enquiry','whatsapp_click','home_planner','other') NOT NULL DEFAULT 'contact_form',
    `status` ENUM('New','Contacted','Qualified','Follow-up','Converted','Lost') NOT NULL DEFAULT 'New',
    `guest_name` VARCHAR(150) NOT NULL DEFAULT '',
    `email` VARCHAR(180) NULL,
    `phone` VARCHAR(60) NULL,
    `check_in` DATE NULL,
    `check_out` DATE NULL,
    `guests_label` VARCHAR(80) NULL,
    `rooms_label` VARCHAR(80) NULL,
    `message` TEXT NULL,
    `page_url` VARCHAR(255) NULL,
    `lead_source_ref` VARCHAR(160) NULL,
    `assigned_to` INT UNSIGNED NULL,
    `follow_up_date` DATE NULL,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_leads_status_created` (`status`, `created_at`),
    KEY `idx_leads_resort` (`resort_id`, `status`),
    KEY `idx_leads_source` (`source`, `created_at`),
    KEY `idx_leads_assigned` (`assigned_to`, `status`),
    KEY `idx_leads_followup` (`follow_up_date`),
    CONSTRAINT `fk_leads_resort` FOREIGN KEY (`resort_id`) REFERENCES `resorts`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_leads_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lead_notes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` BIGINT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NULL,
    `user_name` VARCHAR(120) NOT NULL DEFAULT 'Admin',
    `note` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_lead_notes_lead` (`lead_id`, `created_at`),
    CONSTRAINT `fk_lead_notes_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_lead_notes_user` FOREIGN KEY (`user_id`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
