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

### Pending (Scheduled for Phase 2 & Phase 3)
- **Phase 2:** Admin authentication, RBAC permissions, dashboard, resort/room/gallery/brochure/CMS/journal/SEO editors, and Lead CRM.
- **Phase 3:** Advanced SEO automation, Google/Meta server-side & OAuth integrations, WhatsApp attribution reporting, Cron jobs, performance/security audit, backup, and production deployment.

### Known Issues / Notes
- Local PHP 8.x / MySQL CLI binaries were not present in the sandboxed environment; live PDO migration & HTTP verification should be run once deployed to Hostinger hPanel or a local XAMPP/Laragon environment with `.env` configured.
- Bracketed placeholder copy (`[Owner name]`, `[Address]`, `[Phone]`, policy text) from the original static HTML is preserved verbatim in the initial seeder so client content can be populated cleanly in Phase 2 Admin CMS.
