# ÉLAN JAWAI — PHASE 2 DATABASE CHANGES

**Date:** 2026-12-17  
**Compatibility:** MySQL 8.x & MariaDB 10.6+ (`InnoDB`, `utf8mb4_unicode_ci`)  
**Policy:** Strictly additive migrations (`004`–`006`). Zero Phase 1 tables or rows are dropped or overwritten.

---

## Migration `004_create_admin_auth_rbac_and_audit.sql`
Creates 6 tables and seeds the 5-role RBAC matrix:
1. `roles` — Seeded with `super_admin`, `administrator`, `content_manager`, `marketing_manager`, `lead_manager`.
2. `permissions` — Seeded with 10 permissions (`dashboard.view`, `resorts.manage`, `pages.manage`, `media.manage`, `journal.manage`, `seo.manage`, `leads.manage`, `settings.manage`, `users.manage`, `audit.view`).
3. `role_permissions` — Junction table (`FK → roles.id CASCADE`, `FK → permissions.id CASCADE`) mapping each role to its authorized modules.
4. `admin_users` — Admin accounts (`email` UNIQUE, `password_hash`, `role_id` FK `RESTRICT`, `is_active`, `last_login_at`, `password_changed_at`).
5. `login_attempts` — Failed/succeeded login log indexed on `(ip_address, attempted_at)` and `(email, attempted_at)` for 15-minute brute-force lockouts.
6. `admin_activity_logs` — Immutable audit log (`user_id` FK `SET NULL`, `user_name`, `action`, `entity_type`, `entity_id`, `summary`, `meta_json`, `ip_address`, `created_at`).

## Migration `005_create_leads_crm_tables.sql`
Creates 2 CRM tables:
1. `leads` — Captures `resort_id` (`FK → resorts.id SET NULL`), `source` (`contact_form`, `resort_enquiry`, `whatsapp_click`, `home_planner`, `other`), `status` (`New`, `Contacted`, `Qualified`, `Follow-up`, `Converted`, `Lost`), guest details, stay dates, `page_url`, `lead_source_ref`, `assigned_to` (`FK → admin_users.id SET NULL`), `follow_up_date`, `ip_address`, timestamps.
2. `lead_notes` — Internal CRM notes (`lead_id` FK `CASCADE`, `user_id` FK `SET NULL`, `user_name`, `note`, `created_at`).

## Migration `006_extend_cms_seo_and_journal.sql`
Additive columns on 3 existing Phase 1 tables:
- `pages`: adds `og_title`, `og_description`, `sitemap_include` (default `1`; `0` for `404`), `banner_image`, `body_html`.
- `resorts`: adds `whatsapp_message`, `meta_title`, `meta_description`, `og_image` (backfilled from matching `pages` rows).
- `journal_posts`: adds `canonical_path`, `og_image`, `scheduled_at`, and seeds full `body_html` for `best-time-leopard-safari-jawai` so public rendering switches seamlessly to dynamic `views/article.php`.
