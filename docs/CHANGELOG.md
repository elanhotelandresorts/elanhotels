# ÉLAN Jawai — Development Changelog

## Phase 1 — Core PHP 8.x & MySQL Foundation (2026-12-17)

### Completed
- Performed read-only technical audit of `ELAN-website-html.zip` (25 HTML pages, 2 CSS files, 7 JS files, 17 images, 3 logos, 2 PDF brochures).
- Preserved original `ELAN-website-html.zip` untouched in workspace root.
- Scaffolded Core PHP 8.x project structure compatible with Hostinger hPanel (`config/`, `includes/`, `views/`, `database/`, `assets/`, `admin/`, `docs/`).
- Created environment loader (`config/env.php`, `.env.example`, `.gitignore`) keeping production credentials out of version control.
- Built singleton PDO database layer (`config/database.php`) with strict prepared statements (`ATTR_EMULATE_PREPARES => false`), transactions, and graceful error logging.
- Authored versioned MySQL 8.x InnoDB migrations (`001_create_core_tables.sql`, `002_seed_initial_data.sql`) and idempotent runner (`database/migrate.php`).
- Built PDO repositories (`SettingsRepository`, `ResortRepository`, `PageRepository`, `GalleryRepository`, `JournalRepository`, `FaqRepository`).
- Built dynamic MySQL-backed JS endpoints (`assets/data/resorts.php`, `assets/data/site-settings.php`) routed seamlessly from `assets/data/resorts.js` and `assets/data/site-settings.js`.
- Updated `assets/site.js` to read `window.ELAN_WHATSAPP` dynamically from DB `site_settings`.
- Extracted reusable PHP partials (`head.php`, `nav.php`, `cta-banner.php`, `footer.php`, `scripts.php`) preserving exact navy/cream branding, typography, animations, and `mobile.css` inline-style selectors.
- Converted all 25 pages into dynamic PHP views routed via `index.php` (preserving `.html` URLs and supporting extensionless aliases).
- Implemented dynamic `/sitemap.xml` (`sitemap.php`), `/robots.txt` (`robots.php`), clean Schema.org JSON-LD (omitting bracketed placeholders), and `.htaccess` security/routing rules.

### Phase 1 Remediation (2026-12-17)
- Added `database/migrations/003_fix_phase1_seo_and_copy_parity.sql` and synced `002_seed_initial_data.sql` + `index.php` `$fallbackSeo` with 100% verbatim 25-page `meta_description` and `og:image` values from `ELAN-website-html.zip`.
- Restored verbatim `Élan Vanya` kicker and headline in migrations and `ResortRepository`.
- Restored 3-level `BreadcrumbList` JSON-LD (12 nested pages) and full `dsr-group` JSON-LD (`Organization` + `Brand` + `Hotel` + `BreadcrumbList`).
- Exposed `window.elanLightbox` in `assets/gallery.js` and wired click + keyboard (`Enter`/`Space`) lightbox support in `views/gallery.php`.
- Generalized `assets/tracking.js` to detect resorts dynamically from `window.ELAN_RESORTS`.
- Removed duplicate static `assets/data/resorts.js` and `assets/data/site-settings.js`; loaded `resorts.php` and `site-settings.php` directly in `scripts.php`.
- Added `uploads/.htaccess` script-execution hardening and loop-safe HTTPS + canonical 301 redirects in `.htaccess`.
- Cleared default `MIGRATE_TOKEN` in `.env.example` and published `docs/phase1_remediation_report.md`.

## Phase 2 — Functional Admin Panel, CMS & Leads CRM (2026-12-17)

### Completed
- Added additive MySQL/MariaDB migrations `004_create_admin_auth_rbac_and_audit.sql`, `005_create_leads_crm_tables.sql`, and `006_extend_cms_seo_and_journal.sql` plus one-time `.env`-driven `database/create_super_admin.php`.
- Built security core: `includes/auth.php` (secure sessions, `password_hash()`/`password_verify()`, CSRF, 15-min login rate limiting, 30-min idle timeout, 5-role server-side RBAC), `includes/upload.php` (`finfo_file()` MIME validation + safe deletion), and `includes/sanitizer.php` (allowlist HTML sanitizer).
- Built `UserRepository`, `ActivityLogRepository`, `LeadRepository`, and full CRUD write methods on `SettingsRepository`, `ResortRepository`, `PageRepository`, `GalleryRepository`, and `JournalRepository`.
- Built complete Core PHP Admin Panel (`admin/`): login/logout, password change, live DB Dashboard, Resort/Room/Brochure CRUD, 25-page Website CMS, Media & Gallery Manager, Journal/Blog CMS, Centralized SEO Manager, Site & Tracking Settings, Leads CRM (workflow statuses, notes, follow-ups, team assignment), Users & Roles Manager, and Activity Log.
- Replaced static journal article rendering with dynamic `views/article.php` routed automatically from `index.php` for all published `journal_posts` records, and updated `sitemap.php` + `includes/partials/head.php`.
- Built public lead intake API (`api/lead.php`), added design-consistent enquiry form on `views/contact.php`, and wired non-blocking WhatsApp click CRM attribution in `assets/tracking.js`.
- Hardened `.htaccess` for `/api/` and blocked direct access to `admin/controllers/` and `admin/views/`.
- Delivered `docs/phase2_audit_report.md`, `docs/phase2_implementation_report.md`, `docs/phase2_testing_report.md`, `docs/phase2_database_changes.md`, and `docs/phase2_deployment_guide.md`.

### Pending (Live Staging & Phase 3)
- Live PHP 8.x, MySQL/MariaDB (`001`–`006`), Apache, and cross-device browser verification on Hostinger staging.
- **Phase 3:** Advanced SEO automation, Google/Meta server-side & OAuth integrations, WhatsApp attribution reporting, Cron jobs, performance/security audit, backup, and production deployment.

### Known Issues / Notes
- Local PHP 8.x / MySQL CLI binaries were not present in the sandboxed environment; live PDO migration & HTTP verification should be run once deployed to Hostinger hPanel or a local XAMPP/Laragon environment with `.env` configured.
- Bracketed placeholder copy (`[Owner name]`, `[Address]`, `[Phone]`, policy text) from the original static HTML is preserved verbatim in the initial seeder so client content can be populated cleanly in Phase 2 Admin CMS.
