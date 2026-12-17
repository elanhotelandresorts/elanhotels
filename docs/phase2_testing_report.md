# ÉLAN JAWAI — PHASE 2 TESTING REPORT

**Date:** 2026-12-17  
**Environment Disclosure:** PHP 8.x CLI, MySQL 8.x/MariaDB, Apache, and a live browser runtime are **not installed in this workspace**. Static security, CSRF, RBAC, and SQL hygiene tests were executed locally and are marked **PASS (Static)**. All live runtime, database persistence, upload, and cross-device browser tests are marked **PENDING (Hostinger Staging Required)** — no unexecuted test is claimed as passed.

---

## 1. Executed Static & Structural Tests

| Test ID | Verification | Status | Evidence |
|---|---|---|---|
| **ST-01** | All 11 admin controllers enforce `Auth::requireCsrf()` on every `POST` handler | **PASS (Static)** | Automated PowerShell scan: 11/11 controllers, **0 missing CSRF checks**. |
| **ST-02** | Central admin router enforces `Auth::requireAuth()` + `Auth::requirePermission()` on every module | **PASS (Static)** | Verified `admin/index.php` `$routes` map covering all 11 modules. |
| **ST-03** | Zero dangerous PHP execution functions (`eval`, `shell_exec`, `passthru`, `proc_open`) across all 87 PHP files | **PASS (Static)** | Automated scan: **0 matches**. |
| **ST-04** | All 6 SQL migrations (`001`–`006`) free of control characters and MySQL-8-only collations (`0900_ai_ci`) | **PASS (Static)** | Automated scan: **0 issues**; compatible with both MySQL 8.x and MariaDB 10.6+. |
| **ST-05** | Password security (`password_hash` / `password_verify`, zero hardcoded passwords) | **PASS (Static)** | Verified `includes/auth.php`, `UserController.php`, `PasswordController.php`, `create_super_admin.php`. |
| **ST-06** | File upload security (`finfo_file()` MIME check, allowlist extensions, `uploads/.htaccess` PHP engine off) | **PASS (Static)** | Verified `includes/upload.php` & `uploads/.htaccess`. |
| **ST-07** | Original `ELAN-website-html.zip` untouched | **PASS** | Verified 5,782,063 bytes intact. |

---

## 2. Live Staging Tests — PENDING (Must Be Executed on Hostinger Staging)

| Test ID | Module | Test Case | Status |
|---|---|---|---|
| **RT-01** | Syntax | `php -l` across all 87 PHP files | **PENDING** |
| **RT-02** | Migrations | Execute `database/migrate.php` (`001`–`006`) + `database/create_super_admin.php` on fresh staging DB | **PENDING** |
| **RT-03** | Auth | Admin login, logout, session regeneration, 30-min idle timeout, password change, and 5-failure rate limit lockout | **PENDING** |
| **RT-04** | Authorization | Direct access to `/admin/index.php?m=resorts` logged out → redirect to `login.php`; Lead Manager accessing `?m=users` → HTTP 403 | **PENDING** |
| **RT-05** | CSRF | POST to any admin controller without `_csrf` → HTTP 403 | **PENDING** |
| **RT-06** | Resort CRUD | Create 3rd test resort, upload cover & brochure PDF, add room, verify public `/<slug>.html` & `/assets/data/resorts.php`, then unpublish | **PENDING** |
| **RT-07** | Page CMS & SEO | Edit page meta title/description/OG/sitemap toggle in Admin → verify reflected on public `<head>` & `/sitemap.xml` | **PENDING** |
| **RT-08** | Media Uploads | Upload valid JPG/WEBP (succeeds); attempt `.php` renamed to `.jpg` (rejected by `finfo_file()`); request uploaded file directly | **PENDING** |
| **RT-09** | Journal CMS | Edit `best-time-leopard-safari-jawai` body & create new article → verify dynamic rendering via `views/article.php` & `BlogPosting` schema | **PENDING** |
| **RT-10** | Leads CRM | Submit enquiry on `/contact.html` + click WhatsApp CTA → verify rows appear in `leads`, update status/assignee/follow-up, add internal note | **PENDING** |
| **RT-11** | Activity Log | Confirm login, edits, lead updates, and user changes appear in `/admin/index.php?m=activity` | **PENDING** |
| **RT-12** | Public Compatibility | Verify all 25 original public pages render identically across desktop (`1440px`), tablet (`768px`), and mobile (`375px`) with zero PHP log errors | **PENDING** |
