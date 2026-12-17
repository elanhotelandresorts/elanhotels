# ÉLAN JAWAI — PHASE 2 INDEPENDENT CODE REVIEW

**Reviewer:** Independent Static & Architectural Review  
**Project:** `D:\elan website` · **Branch:** `main`  
**Git Remote:** `https://github.com/elanhotelandresorts/elanhotels.git` *(note: prompt referenced `elanhotelandres`, live remote is `elanhotelandresorts`)*  
**Review Date:** 2026-12-17  
**Environment Disclosure:** PHP 8.x CLI, MySQL 8.x/MariaDB, Apache, and a live browser runtime are **not installed in this workspace**. All static code, SQL schema, CSRF, RBAC, and public-to-admin data-flow checks were executed directly against the source files. Live runtime execution tests are explicitly marked **BLOCKED BY MISSING RUNTIME**.

---

## 1. Defects Discovered & Remediated During This Review

| ID | Severity | File(s) | Defect Found | Remediation Applied | Status |
|---|---|---|---|---|---|
| **CR-01** | **High** | `index.php`, `includes/repositories/PageRepository.php` | **Page CMS & Publish Disconnect:** Admin Page CMS (`admin/views/pages/form.php`) saved `h1`, `hero_subtitle`, `body_html`, and `is_published`, but public `index.php` ignored those fields on inner pages and still rendered unpublished (`is_published = 0`) pages via static file fallback. | Added `PageRepository::findAnyBySlug()` so explicitly unpublished pages return HTTP 404; added output-buffered CMS override injection in `index.php` for `h1`, `hero_subtitle`, and sanitized `body_html` while preserving original templates when fields are empty. | **FIXED** |
| **CR-02** | **High** | `views/resort.php`, `includes/repositories/ResortRepository.php`, `index.php` | **Resort CMS Disconnect & Missing Require:** `views/resort.php` ignored `resorts.whatsapp_message`; `index.php` did not apply `resorts.meta_title`/`meta_description`/`og_image` directly for newly added resorts; `ResortRepository::saveRoom()` called `HtmlSanitizer::slugify()` without `require_once sanitizer.php`. | Added `require_once sanitizer.php` to `ResortRepository.php`; wired `$resort['whatsapp_message']` in `views/resort.php`; wired resort SEO overrides in `index.php`. | **FIXED** |
| **CR-03** | **High** | `admin/index.php`, `admin/controllers/*.php` (11 files) | **Direct Controller Access Defense-in-Depth:** `.htaccess` blocked `admin/(controllers|views)/`, but individual PHP controller files lacked an in-PHP router guard if deployed on non-Apache/misconfigured servers. | Defined `ELAN_ADMIN_ROUTER` + `X-Robots-Tag: noindex, nofollow` + `Cache-Control: no-store` in `admin/index.php` and added `if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }` to all 11 admin controllers. | **FIXED** |
| **CR-04** | **Medium** | `admin/login.php`, `admin/logout.php` | **Missing Logout Flash Display:** `admin/logout.php` set `Auth::flash('ok', ...)`, but `admin/login.php` only rendered `Auth::flash('error')`, silently dropping logout confirmations. | Added `$okMsg = Auth::flash('ok')` rendering + `no-store`/`noindex` headers to `admin/login.php`. | **FIXED** |
| **CR-05** | **Medium** | `api/lead.php` | **Missing Same-Origin Header Check:** Public lead intake had honeypot + IP rate limit + validation, but did not reject cross-origin browser POSTs when `HTTP_ORIGIN` mismatched `HTTP_HOST`. | Added same-origin `HTTP_ORIGIN` verification + `X-Robots-Tag: noindex, nofollow` + `Cache-Control: no-store` to `api/lead.php`. | **FIXED** |
| **CR-06** | **Low** | `admin/views/pages/form.php`, `index.php` | **`pages.banner_image` Override:** Saved in DB by Page CMS, not yet swapped into individual inner-page `<header>` background slots automatically (header structures vary across inner pages). | Documented as minor Phase 2B limitation; can be added per-template or in Phase 3 without breaking `mobile.css`. | **DOCUMENTED** |

---

## 2. Database Audit (`001`–`006`)

- **Execution Order:** `001` (core Phase 1 tables) → `002` (initial seed) → `003` (verbatim SEO & `Élan Vanya` parity) → `004` (roles, permissions, role_permissions, admin_users, login_attempts, admin_activity_logs) → `005` (leads, lead_notes) → `006` (additive columns on `pages`, `resorts`, `journal_posts` + `body_html` seed).
- **Foreign Keys:** All FKs match unsigned parent PK types (`INT UNSIGNED` / `BIGINT UNSIGNED`) with explicit `ON DELETE CASCADE` (`role_permissions`, `lead_notes`, `rooms`, `brochures`, `faqs`), `ON DELETE SET NULL` (`admin_activity_logs.user_id`, `leads.resort_id`, `leads.assigned_to`, `lead_notes.user_id`, `gallery_images.resort_id`), and `ON DELETE RESTRICT` (`admin_users.role_id`).
- **MySQL 8 & MariaDB 10.6+ Compatibility:** Verified **0** MySQL-8-only `0900_ai_ci` collations and **0** MariaDB-only `ADD COLUMN IF NOT EXISTS` syntax; all 6 files use `InnoDB` + `utf8mb4_unicode_ci`.
- **Phase 1 Data Preservation:** Strictly additive; zero `DROP TABLE` or `TRUNCATE` statements.

---

## 3. Functional Trace & Security Verification

| Area | Verification Result | Notes |
|---|---|---|
| **Auth & Sessions (`includes/auth.php`)** | **PASS (Static)** | `password_hash()`/`password_verify()`, `session_regenerate_id(true)`, `HttpOnly` + `SameSite=Lax` + `Secure` (HTTPS), `use_strict_mode=1`, 30-min idle timeout, 5-attempt/15-min lockout. |
| **CSRF Coverage** | **PASS (Static)** | 11/11 admin controllers call `Auth::requireCsrf()` on POST; 0 admin POST forms missing `Auth::csrfField()`. |
| **Server-Side RBAC** | **PASS (Static)** | Every admin module maps to a permission in `admin/index.php` enforced via `Auth::requirePermission()`. |
| **SQL Injection** | **PASS (Static)** | All dynamic queries use PDO prepared statements (`ATTR_EMULATE_PREPARES => false`); `ActivityLogRepository::search` clamps `LIMIT` via integer `max(1, min(500, $limit))`. |
| **XSS & HTML Sanitization** | **PASS (Static)** | Output escaped via `e()`; CMS/Journal rich HTML sanitized via allowlist `HtmlSanitizer::clean()` (strips `<script>`, `<iframe>`, `on*`, `javascript:`). |
| **File Uploads (`includes/upload.php`, `uploads/.htaccess`)** | **PASS (Static)** | `finfo_file()` real MIME validation, allowlists (`jpg/jpeg/png/webp` ≤ 5 MB; `pdf` ≤ 10 MB), randomized names, `realpath()` delete guard, `uploads/.htaccess` disables PHP/script execution. |
| **Secrets & Git Hygiene** | **PASS (Static)** | Zero `.env`, `.key`, `.pem`, `.log`, or hardcoded credentials in working tree (`git status` verified). |
| **Public 25-Page Regression** | **PASS (Static)** | All 25 original routes, verbatim SEO/OG/JSON-LD, `mobile.css` inline-style selectors, WhatsApp links, gallery lightbox, and `ELAN-website-html.zip` (5,782,063 bytes) preserved intact. |

---

## 4. Automated Test Classification

- **Passed (Static / Code Inspection):** CSRF coverage (11/11 controllers, 0 missing form tokens), direct-access guard (11/11 controllers), dangerous-function scan (0 across 87 PHP files), SQL hygiene & MySQL/MariaDB portability (6/6 migrations), Git secret check (0 leaks), original ZIP integrity.
- **Failed:** 0 remaining after fixing CR-01 through CR-05.
- **Blocked by Missing Runtime (NOT EXECUTED):** PHP 8.x `php -l`, disposable MySQL migration execution (`001`–`006`), live login/RBAC/CRUD/upload persistence, live `api/lead.php` POST, and desktop/tablet/mobile browser rendering.
