# ÉLAN JAWAI — PHASE 2 TECHNICAL AUDIT & IMPLEMENTATION PLAN

**Client:** DSR Hotels & Group · **Agency:** Aegis Koncept  
**Project Directory:** `D:\elan website`  
**Git Remote:** `https://github.com/elanhotelandresorts/elanhotels.git` (`main`, HEAD `97becf4`)  
*(Note: The Phase 2 prompt referenced `elanhotelandres`, which was corrected in Phase 1 to `elanhotelandresorts`.)*  
**Stack:** Core PHP 8.x · MySQL 8.x / MariaDB 10.6+ (PDO + Prepared Statements) · HTML5 / CSS3 / Vanilla JS  
**Audit Date:** 2026-12-17  
**Status:** Step 1 Audit Complete — **STOPPED awaiting review & approval before Phase 2 implementation**

---

## 1. Existing Architecture & Phase 1 Deployment Status

### Current Project Footprint
- **Front Controller & Routing:** `index.php` + `.htaccess` route all 25 legacy `.html` URLs (with 301 canonical redirects from extensionless aliases and `/index.html` → `/`), plus dynamic `/sitemap.xml` (`sitemap.php`), `/robots.txt` (`robots.php`), and DB-backed JS endpoints (`assets/data/resorts.php`, `assets/data/site-settings.php`).
- **Configuration & PDO Layer:** `config/env.php` (zero-dependency `.env` loader), `config/app.php` (timezone `Asia/Kolkata`, production error suppression), `config/database.php` (singleton PDO with `ATTR_EMULATE_PREPARES => false`, `ERRMODE_EXCEPTION`, transactional helper).
- **Repositories (`includes/repositories/`):** 6 **read-only** repositories (`SettingsRepository`, `ResortRepository`, `PageRepository`, `GalleryRepository`, `JournalRepository`, `FaqRepository`), each with static fallbacks if the database is unreachable.
- **Public Views (`views/`):**
  - 6 DB-backed views: `home.php`, `resort.php` (serves `elan-luxuria`, `elan-vanya`, and any future DB resort), `resorts.php`, `gallery.php`, `journal.php`, `contact.php`.
  - 18 converted inner/policy/article/error views in `views/pages/*.php` that currently pull `<head>` SEO metadata, `nav.php`, `footer.php`, and `$waNum` dynamically from MySQL while keeping body HTML in PHP files.
- **Unfinished Journal Article Rendering:** `views/pages/best-time-leopard-safari-jawai.php` still renders hardcoded static article HTML, while `journal_posts.body_html` in `002_seed_initial_data.sql` is currently `NULL`. Phase 2 must populate `body_html` and replace static routing with a dynamic `views/article.php` serving any published `journal_posts` slug.

### Phase 1 Deployment & Migration Verification Status
> **Important:** Phase 1 deployment to Hostinger has **NOT been verified from this workspace**.
> - `.env` does not exist locally.
> - PHP 8.x, MySQL 8.x, and Apache are not installed in this workspace environment.
> - `docs/phase1_staging_verification.md` records that migrations `001`–`003` and live 25-URL checks remain **NOT EXECUTED** pending Hostinger staging deployment.
> - **Implication for Phase 2:** All Phase 2 migrations (`004`–`006`) must be strictly **additive and idempotent** (`CREATE TABLE IF NOT EXISTS`, safe column checks), assuming Phase 1 migrations `001`–`003` will run in order immediately before `004`–`006` on Hostinger.

---

## 2. Existing Database Schema (Phase 1 Migrations `001`–`003`)

10 InnoDB (`utf8mb4_unicode_ci`) tables currently exist in `001_create_core_tables.sql`:

| Table | Purpose | Key Gaps for Phase 2 |
|---|---|---|
| `schema_migrations` | Applied SQL migration tracking | Sufficient as-is |
| `site_settings` | Global settings, contact, WhatsApp, SEO & tracking IDs | Needs write/upsert methods in `SettingsRepository` |
| `resorts` | Dynamic resort records (`elan-luxuria`, `elan-vanya`) | Needs `whatsapp_message`, `meta_title`, `meta_description`, `og_image` + full CRUD methods |
| `rooms` | Room categories per resort (`FK → resorts.id`) | Needs full CRUD methods inside Resort Management |
| `gallery_images` | Resort & global gallery + home hero slides | Needs upload/replace/delete/reorder CRUD methods |
| `brochures` | Resort PDF brochures (`FK → resorts.id`) | Needs upload/replace/delete CRUD methods |
| `pages` | 25 pages' SEO metadata, `breadcrumb_json`, `content_json` | Needs `og_title`, `og_description`, `sitemap_include`, `banner_image`, `body_html` + CMS/SEO CRUD |
| `faqs` | Scoped FAQs (`home`, `global`, `resort`, `investors`) | Needs CRUD methods |
| `journal_posts` | Articles (`slug`, `category`, `title`, `body_html`, etc.) | Needs `canonical_path`, `og_image`, `scheduled_at`, seeded `body_html` for `best-time-leopard-safari-jawai`, and full CRUD |
| `testimonials` | Guest reviews | Needs CRUD methods (optional/secondary) |

---

## 3. Existing Admin Features vs. Missing Phase 2 Features

### Existing Admin Features
- **Only a placeholder exists:** `admin/index.php` (27 lines) returns HTTP `503 Service Unavailable` with `noindex, nofollow` and a static notice ("Scheduled for Phase 2 implementation").
- **Zero** authentication, sessions, RBAC, dashboard, CRUD screens, file upload handlers, CRM tables, or activity logging exist yet.

### Missing Features Required in Phase 2
1. **Admin Authentication & Session Security:** Login, logout, `password_hash()` / `password_verify()`, session regeneration, secure cookies (`HttpOnly`, `Secure`, `SameSite=Lax`), 30-min idle timeout, CSRF tokens, DB-backed login rate limiting, password change, and server-side auth middleware.
2. **Role-Based Access Control (RBAC):** 5 roles (`Super Admin`, `Administrator`, `Content Manager`, `Marketing Manager`, `Lead Manager`), granular permissions matrix, server-side `require_permission()` enforcement, and Super Admin user/role management screen.
3. **Functional Admin Dashboard:** Live DB metrics (total enquiries, new enquiries, contact requests, resort-wise leads, recent enquiries, recent content updates, published vs. draft journal articles, recent admin activity log). Zero fake data.
4. **Resort Management (Full CRUD):** Create/edit/publish/unpublish resorts, highlights, amenities, rooms, gallery images, brochures, location/maps, WhatsApp/booking links, and resort SEO — zero hardcoded resort names.
5. **Website Page CMS:** List all 25+ pages, edit headings/subtitles/descriptions/CMS content blocks/banner images, publish/unpublish, manage SEO/OG/canonical URLs while preserving original frontend layout and URLs.
6. **Media & Gallery Management:** Secure image & PDF uploads (`finfo_file()` MIME check, allowlist extensions, size limits), preview, alt text, replacement, deletion, resort-wise and global gallery categorization.
7. **Journal / Blog CMS + Dynamic Public Article Rendering:** Create/edit/draft/publish/schedule articles, featured image, category, author, slug, rich body editor, SEO/OG/canonical/Article schema, AND dynamic `views/article.php` rendering `journal_posts.body_html` on the public website.
8. **Centralized SEO Manager:** Unified view across all pages, resorts, and journal posts for meta titles, descriptions, canonical URLs, robots directives, OG title/description/image, structured data settings, sitemap inclusion, and indexing status.
9. **Leads CRM + Public Lead Intake:** Public API (`api/lead.php`) capturing contact form submissions, resort enquiry submissions, and WhatsApp click attribution (with validation, honeypot, rate-limiting, no DB error leaks) + Admin CRM (list, search, filter by resort/source/status, detail view, status transitions `New/Contacted/Qualified/Follow-up/Converted/Lost`, internal notes, follow-up date, team assignment).
10. **Admin Activity Log:** Immutable audit trail recording login, logout, create, edit, publish/unpublish, delete, lead status changes, and user/permission changes with user, action, entity, IP, and timestamp.

---

## 4. Security Audit & Architectural Findings

| Area | Current State | Phase 2 Requirement / Fix |
|---|---|---|
| **Session & Cookie Security** | Not implemented | Configure `session.use_strict_mode=1`, `httponly=true`, `secure` (auto on HTTPS), `samesite=Lax`, `session_regenerate_id(true)` on login & privilege change, 30-min inactivity timeout. |
| **Password Security** | Not implemented | `password_hash($pw, PASSWORD_DEFAULT)` (Argon2id/Bcrypt), min length 10 chars, no default hardcoded weak password in code — seed initial Super Admin via CLI/env or force-change-on-first-login. |
| **Brute-Force Protection** | Not implemented | `login_attempts` table tracking failed attempts by IP + email (e.g., 5 failures → 15-minute lockout). |
| **CSRF Protection** | Not implemented | Per-session `bin2hex(random_bytes(32))` token checked via `hash_equals()` on every admin POST action and public form submission. |
| **RBAC Enforcement** | Not implemented | Server-side `Auth::requirePermission('module.action')` at the top of every admin route/handler — never rely on hiding UI links. |
| **Stored XSS (CMS/Journal HTML)** | All Phase 1 outputs use `e()` | Admin-authored `body_html` needs a strict allowlist HTML sanitizer (`includes/sanitizer.php`) stripping `<script>`, `<iframe>`, `on*` handlers, and `javascript:` URLs before saving/rendering. |
| **File Uploads** | `uploads/.htaccess` already blocks PHP execution | Add `includes/upload.php` validating real MIME via `finfo_file()`, allowlisted extensions (`jpg,jpeg,png,webp` ≤ 5 MB; `pdf` ≤ 10 MB), randomized filenames, and safe delete preventing path traversal (`realpath()` check inside `uploads/`). |
| **Public Lead Spam / Abuse** | No web lead endpoint yet | Add honeypot field, IP rate limiting, strict field validation, and generic JSON error messages (log details to `error_log()`, never echo SQL/PDO errors). |
| **`.htaccess` Routing for `/admin/` & `/api/`** | `/admin` excluded from clean-URL 301; `/api` not yet excluded | Exclude `api` from the clean-URL `.html` redirect rule in `.htaccess` and block direct access to `admin/includes/` or `admin/views/`. |

---

## 5. Required Phase 2 Database Migrations (Additive Only)

| Migration File | Tables / Changes |
|---|---|
| `004_create_admin_auth_rbac_and_audit.sql` | Creates `roles` (5 roles seeded), `permissions` (10 permissions seeded), `role_permissions` (exact RBAC matrix seeded), `admin_users`, `login_attempts`, `admin_activity_logs`. |
| `005_create_leads_crm_tables.sql` | Creates `leads` (FKs to `resorts.id` and `admin_users.id`, indexes on `status`, `resort_id`, `source`, `created_at`) and `lead_notes` (FK to `leads.id` CASCADE and `admin_users.id` SET NULL). |
| `006_extend_cms_seo_and_journal.sql` | Additive columns on `pages` (`og_title`, `og_description`, `sitemap_include`, `banner_image`, `body_html`), `resorts` (`whatsapp_message`, `meta_title`, `meta_description`, `og_image`), and `journal_posts` (`canonical_path`, `og_image`, `scheduled_at`); populates `journal_posts.body_html` for `best-time-leopard-safari-jawai`. |

*(Also provide a safe CLI/token bootstrap command `database/create_super_admin.php` or `.env`-configured initial Super Admin setup so no hardcoded production password is ever committed to Git.)*

---

## 6. Modular Phase 2 Implementation Plan

```text
admin/
├── index.php                 # Admin front controller & permission router
├── login.php                 # Login form + rate-limited auth handler
├── logout.php                # CSRF-protected POST logout
├── assets/
│   ├── admin.css             # Clean ÉLAN navy/cream/gold admin UI stylesheet
│   └── admin.js              # Modal confirms, image preview, rich-text toolbar, tabs
├── controllers/              # Server-side handlers (strict Auth + Permission + CSRF)
│   ├── DashboardController.php
│   ├── ResortController.php
│   ├── PageController.php
│   ├── MediaController.php
│   ├── JournalController.php
│   ├── SeoController.php
│   ├── LeadController.php
│   ├── SettingsController.php
│   ├── UserController.php
│   └── ActivityController.php
└── views/                    # Modular PHP admin layouts & screens
    ├── layout.php            # Sidebar (permission-filtered), topbar, flash messages
    ├── dashboard.php
    ├── resorts/{index,form}.php
    ├── pages/{index,form}.php
    ├── media/index.php
    ├── journal/{index,form}.php
    ├── seo/index.php
    ├── leads/{index,view}.php
    ├── settings/index.php
    ├── users/{index,form}.php
    ├── profile/password.php
    └── activity/index.php

api/
└── lead.php                  # Public lead intake (contact form, resort enquiry, WhatsApp click beacon)

includes/
├── auth.php                  # Sessions, password hashing, CSRF, rate limiting, RBAC middleware
├── upload.php                # Secure image & PDF upload manager
├── sanitizer.php             # Allowlist HTML sanitizer for CMS/Journal rich content
└── repositories/             # Extended with full CRUD + new UserRepo, LeadRepo, ActivityLogRepo

views/
└── article.php               # Dynamic public journal article renderer (replaces static best-time-leopard-safari-jawai.php)
```

### Build Order (Upon Approval)
1. **Migrations `004`–`006`** + initial Super Admin setup script.
2. **Security Core:** `includes/auth.php`, `includes/upload.php`, `includes/sanitizer.php`, `ActivityLogRepository`, `UserRepository`, `LeadRepository`.
3. **Admin Shell & Auth:** `admin/login.php`, `admin/logout.php`, `admin/index.php`, `admin/views/layout.php`, `admin/assets/admin.css` & `admin.js`, password change screen.
4. **Admin Modules:** Dashboard → Resort & Room/Brochure CRUD → Page CMS → Media & Gallery Manager → Journal CMS (+ dynamic public `views/article.php`) → Centralized SEO Manager & Settings → Leads CRM (+ public `api/lead.php`, contact enquiry form, WhatsApp attribution beacon) → User/Role Manager & Activity Log.
5. **Public Website Compatibility Updates:** Wire `index.php` to dynamic `views/article.php`, honor `pages.sitemap_include` & `og_title`/`og_description` & `pages.body_html` overrides without altering Phase 1 design, and update `.htaccess` for `/api/` and `/admin/`.
6. **Testing & Phase 2 Documentation:** Execute all possible static/automated tests, honestly flag any environment-blocked live PHP/MySQL/browser tests, and deliver `docs/phase2_implementation_report.md`, `docs/phase2_testing_report.md`, `docs/phase2_database_changes.md`, and `docs/phase2_deployment_guide.md`.

---

## 7. Risks & Dependencies

| Risk / Dependency | Impact | Mitigation |
|---|---|---|
| **No local PHP 8.x / MySQL runtime in workspace** | Live login, CRUD persistence, file upload, and browser testing cannot run locally inside this sandbox. | Write strict, zero-syntax-error Core PHP 8.x + provide an automated `database/verify_phase2.php` test suite for Hostinger staging; never claim unexecuted live tests passed. |
| **Phase 1 migrations `001`–`003` not yet verified on Hostinger** | Running `004`–`006` before `001`–`003` would fail FKs. | `database/migrate.php` executes migrations strictly in sorted order (`001` → `006`) inside one command. |
| **Preserving original 25-page public design & `mobile.css`** | Overwriting static page layouts with a generic CMS template would break the luxury navy/cream design. | Keep all existing page templates intact; CMS edits update structured headings, subtitles, SEO/OG fields, banners, and optional rich body overrides cleanly. |
| **Initial Super Admin Credentials** | Hardcoding a default password in Git is a security vulnerability. | Read initial Super Admin email/password from `.env` (`ADMIN_SEED_EMAIL`, `ADMIN_SEED_PASS`) via `database/create_super_admin.php` (one-time CLI/token script) so zero credentials ever enter Git. |
| **Git Remote URL Discrepancy** | Prompt mentioned `elanhotelandres`, whereas the live repo is `elanhotelandresorts`. | Continue using the verified `origin` (`https://github.com/elanhotelandresorts/elanhotels.git`). |

---

### Ready for Your Review

Step 1 (Phase 2 Audit) is complete and **no Phase 2 implementation code has been written yet**.  
Please review `docs/phase2_audit_report.md` and confirm when you approve proceeding with **Step 2 through Step 14** of Phase 2.
