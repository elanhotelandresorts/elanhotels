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

## Instagram Reels Showcase, Kadambagh Photography & Experience Gallery (2026-12-22)

### Completed
- **Production HTTP 500 Incident Resolved (`1e12318`):** Identified and stripped UTF-8 BOM (`0xEF 0xBB 0xBF`) before `declare(strict_types=1);` from 24 PHP files, restoring all routes on `https://elanhotelresort.com/` to HTTP 200.
- **Instagram Reels CMS & Homepage Showcase:** Built `ReelRepository.php`, Admin module (`admin/controllers/ReelController.php`, `admin/views/reels/index.php`), and lazy-loaded official Instagram Reel embed carousel (`assets/moments.js`, `views/home.php`) featuring all 10 supplied Reels (5 ÉLAN Vanya, 5 ÉLAN Luxuria) with working "Open on Instagram" fallback links and unlimited CMS scalability.
- **ÉLAN Kadambagh (Sariska) Photography Audit & Integration:** Visually audited all 68 DSLR photographs from `Kadam Bagh-20261222T104311Z-1-001.zip`, exported 16 web-optimized JPEGs into `assets/img/resorts/kadambagh/` (strict property isolation), integrated them into `ResortRepository.php` and `views/resort.php`, and seeded them into `gallery_images` via Migration `013`.
- **Homepage & Dedicated Experience Gallery (`/experience-gallery.html`):** Built the **EXPLORE ÉLAN — Experiences Beyond the Stay.** editorial preview on `views/home.php` and the dedicated filterable `/experience-gallery.html` page (`views/experience-gallery.php`) with property + category filters, responsive asymmetric grid, and keyboard-accessible lightbox.
- **Main Navigation & SEO:** Added **EXPERIENCE GALLERY** to desktop, mobile drawer, and floating bar navigation (`nav.php`, `menu.js`, `premium.js`), updated `index.php` SEO + routing, and created duplicate-safe `database/migrations/013_reels_kadambagh_gallery_and_experience_page.sql`.

## Official Property Contacts, Standard Timings & Booking Cancellation Policy (2026-12-22)

### Completed
- Added additive Migration `012_property_contacts_timings_and_booking_policy.sql` adding `check_in_time`, `check_out_time`, and `cancellation_policy` to `resorts` and storing dedicated property phone numbers (`ÉLAN Luxuria: +91 77377 59884`, `ÉLAN Vanya: +91 63774 55883`, `ÉLAN Kadambagh: +91 90018 53884`), standard timings (`1:00 PM` check-in / `11:00 AM` check-out), and the official ÉLAN Vanya Booking Cancellation Policy (strictly scoped to Vanya; Luxuria & Kadambagh maintain separate CMS policy fields).
- Extended `ResortRepository.php`, `ResortController.php`, and `admin/views/resorts/form.php` with `whatsappDigits()` and per-resort CMS fields for check-in/check-out and cancellation policy.
- Rebuilt `views/pages/cancellation-policy.php` (accessible via both `booking-policy.html` and `cancellation-policy.html` via `index.php`) with the Warm White & Charcoal design, visual 3-tier cancellation timeline, and all 8 official ÉLAN Vanya policy clauses.
- Updated `views/resort.php`, `includes/partials/footer.php`, `views/contact.php`, `views/pages/faqs.php`, and `api/lead.php` so every resort displays only its dedicated phone/WhatsApp number, standard `1:00 PM` / `11:00 AM` timings (without unconditionally promising early/late), Booking Policy links, and accurate non-confirmed enquiry acknowledgements.

## Master Website Expansion — 3-Property Platform, Refined Palette, Video Showcase & Corporate Pages (2026-12-22)

### Completed
- **Third Property Architecture (ÉLAN Kadambagh — Sariska):** Added `elan-kadambagh` across `ResortRepository.php`, `index.php`, `views/resort.php`, `views/resorts.php`, `views/home.php`, `views/pages/dsr-group.php`, `views/pages/investors.php`, navigation dropdown, footer, and `database/migrations/011_expand_kadambagh_owner_note_and_moments.sql` (strict property isolation; awaiting management photography in `assets/img/resorts/kadambagh/` and CMS approval for unverified details).
- **Refined Warm-White & Charcoal Luxury Palette:** Replaced excessive Burgundy backgrounds/headings across `assets/site.css`, `assets/mobile.css`, `includes/partials/head.php`, `includes/partials/cta-banner.php`, `includes/partials/footer.php`, and all 25 public views with Warm White (`#FAF9F6`), Pure White (`#FFFFFF`), Charcoal (`#262522`), Stone (`#E9E4DC` / `#F3EFE9`), Earth Brown (`#80664E`), and restrained Burgundy (`#641B32`) strictly for CTAs, active states, and fine editorial accents.
- **Moments at ÉLAN Video Showcase:** Built infinite 9:16 vertical video carousel (`assets/moments.js`, `config/moments.php`, `views/home.php`, `assets/site.css`) with seamless looping, drag + prev/next controls, hover/interaction pause, `prefers-reduced-motion` support, lazy video loading via `IntersectionObserver`, single-active-audio control, and Admin CMS JSON configuration (`moments_videos_json`).
- **Owner's Note / Founder's Message CMS:** Built two-column editorial Owner's Note component on `views/home.php` wired to Admin CMS Settings (`admin/controllers/SettingsController.php`, `admin/views/settings/index.php`) — remains unpublished on the live homepage until management approves and enables it.
- **DSR Hotels & Group + Investor Relations Pages:** Rebuilt `views/pages/dsr-group.php` and `views/pages/investors.php` with zero fabricated financials/placeholders, displaying all 3 properties and adding a CSRF-protected Investor Enquiry form connected to `api/lead.php`.
- **Global Navigation Redesign & Resort WhatsApp Fix:** Upgraded `includes/partials/nav.php`, `assets/menu.js`, and `assets/premium.js` to the 7-item main navigation (`HOME`, `OUR RESORTS` dropdown, `EXPERIENCES`, `JOURNAL`, `DSR HOTELS & GROUP`, `INVESTOR RELATIONS`, `CONTACT`, `ENQUIRE NOW`), and fixed `assets/site.js` so resort-specific WhatsApp numbers (Luxuria `917737759884` vs Vanya `916377455883`) are preserved.
- **Dummy Content Cleanup:** Replaced all `91XXXXXXXXXX` fallbacks across public views and removed fabricated placeholder blocks on homepage, contact, resorts, DSR Group, and Investor Relations pages.

## Curated Resort Photography & Verified ÉLAN Luxuria Content (2026-12-22)

### Completed
- Audited 225 ÉLAN Luxuria and 456 ÉLAN Vanya raw photographs, exported 28 EXIF-corrected web-optimized JPEGs (14 per resort under `assets/img/resorts/luxuria/` and `assets/img/resorts/vanya/` with zero cross-resort mixing), added `database/migrations/008_integrate_resort_photography.sql`, and documented the mapping in `docs/resort_image_mapping.md`.
- Integrated verified production copy and contact details for **ÉLAN Luxuria** and DSR Hotels & Group via `database/migrations/009_update_elan_luxuria_production_content.sql`:
  - Verified contact settings: Phone/WhatsApp `+91 77377 59884` (`917737759884`), Email `contact@dsrgroup.org.in`, Address `Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126`.
  - Accommodation categories: *The Leopard Royale Suite* (`603 sq. ft. · 2 units · 1 King Bed · Max 3 guests · Mountain / Garden View`) and *The Imperial Pool Villa* (`646 sq. ft. · 2 units · 1 King Bed · Max 3 guests · Pool / Nature View`).
  - Full Luxuria editorial sections in `views/resort.php`: Hero (`Where Wilderness Meets Refined Luxury` + dual CTAs), Introduction (`Discover the Art of Wild Serenity`), Categorized Amenities, *Mountain View Dining* (with hours & highlights), Experiences, Signature Resort Moments (Candlelight Dinner, Folk Music, Seasonal Evening Programmes), Discover Jawai, Location with Airport/Railway/Bus distances, and Final Booking CTA.
- Integrated verified production copy and contact details for **ÉLAN Vanya Jawai** via `database/migrations/010_update_elan_vanya_production_content.sql`:
  - Verified contact & address: Phone/WhatsApp `+91 6377455883` (`916377455883`), Email `elanvanya@gmail.com`, Address `Jawai Bandh, Near Pola Hill, Kothar, Sumerpur, Rajasthan 306126` (Airport ~147 km, Railway ~21 km, Bus Stand ~25 km).
  - Accommodation categories: *Superior Room Suite* (`600 sq. ft. · 1 King Bed · Max 3 adults · Private Balcony`) and *Presidential Family Suites* (`700 sq. ft. · 2 King Beds · Max 6 adults · Garden View`).
  - Full Vanya editorial sections in `views/resort.php`: Hero (`Where the Wild Finds Its Luxury.`), Introduction (`An Escape Into the Heart of Jawai`), 8-point Resort Highlights, Accommodation, 4-category Amenities, Leisure Experiences (*Infinity Pool*, *Gaming Zone*, *Kids Play Area*), *Dune & Flame* Dining, Signature Resort Moments (*Folk Music*, *Live Kitchen*, *Candlelight Dinner*, *Pottery*, *Horse Riding*, *Mountain Hi-Tea*), Wildlife & Nature, Location, and Final Booking CTA.
- Synced fallback defaults in `includes/repositories/ResortRepository.php` and `includes/repositories/SettingsRepository.php`.

## Brand Redesign & Production Readiness (2026-12-22)

### Completed
- Executed complete Burgundy & White luxury brand redesign (`#641B32`, `#421020`, `#7D2945`, `#FFFFFF`, `#FAF9F7`, `#F2EFEC`, `#252124`, `#777177`, `#E9E3E5`) across `assets/site.css`, `assets/mobile.css`, `assets/gallery.js`, `admin/assets/admin.css`, all 4 layout partials, `index.php`, and all 25 public PHP views (0 leftover navy/cream colors).
- Added additive migration `007_burgundy_theme_color.sql` updating `site_settings.theme_color` and `journal_posts.body_html`.
- Completed Room Management CRUD (`rate_label` pricing, `is_active` availability toggle, inline edit) in `ResortRepository.php`, `ResortController.php`, `admin/views/resorts/form.php`, and `views/resort.php`.
- Added session-bound `_public_csrf` protection to `views/contact.php` and `api/lead.php`.
- Added `mod_expires` static asset caching rules to `.htaccess`.
- Created `docs/master_execution_report.md`.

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
