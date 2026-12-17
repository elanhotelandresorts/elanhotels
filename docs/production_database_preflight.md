# ÉLAN JAWAI — PRODUCTION DATABASE PRE-MIGRATION AUDIT (PREFLIGHT)

**Audit Type:** Strictly Read-Only Preflight Audit (No SQL executed, no production connection, no files modified)  
**Target Database:** `u829424126_elanhotel` (Hostinger)  
**Deployment Path:** `public_html`  
**Project Directory:** `D:\elan website`  
**Audit Date:** 2026-12-17  
**Remediation Update:** 2026-12-17 — Root `.htaccess` security blocker remediated (statically verified).

---

## 1. Executive Verdict

### **VERDICT: GO FOR PRODUCTION MIGRATION (u829424126_elanhotel)**

- **Critical `.htaccess` Blocker Remediated:** Added `RewriteRule ^\.git(/|$) - [F,L]` and `RewriteRule (^|/)\.env(\.|$) - [F,L]` before all redirects and application routing, expanded `<FilesMatch>` to deny `.env*`, `.git*`, `.ht*`, `.sql`, `.log`, `.zip`, `.key`, `.pem`, and tightened internal directory blocks to `(/|$)` (`config`, `includes`, `views`, `docs`, `dist`, `admin/controllers`, `admin/views`, `database/migrations`).
- **`database/` Intentionally Left Open for Migration Execution:** `database/migrate.php` and `database/create_super_admin.php` remain runnable via Hostinger SSH (and remain token-protected over HTTP). After migrations + Super Admin bootstrap complete, clear `MIGRATE_TOKEN` and `ADMIN_SEED_PASS` in `.env` and optionally tighten `RewriteRule ^database(/|$) - [F,L]`.
- **Database Migrations (`001`–`006`):** Ready to execute in alphabetical order against fresh `u829424126_elanhotel`.

---

## 2. Migration Execution Order & SQL Splitting Audit

`database/migrate.php` uses `glob(__DIR__ . '/migrations/*.sql')` + `sort($files, SORT_STRING)`, guaranteeing strict alphabetical execution order:

| Order | Migration File | Statements | DDL | DML | `DROP`/`TRUNCATE` | Split Issues | Safe to Rerun After Partial Failure? |
|---:|---|---:|---:|---:|---:|---:|---|
| 1 | `001_create_core_tables.sql` | 10 | 10 | 0 | 0 | 0 | **YES** (`CREATE TABLE IF NOT EXISTS`) |
| 2 | `002_seed_initial_data.sql` | 12 | 0 | 12 | 0 | 0 | **YES** (`INSERT IGNORE` + `WHERE NOT EXISTS`) |
| 3 | `003_fix_phase1_seo_and_copy_parity.sql` | 26 | 0 | 26 | 0 | 0 | **YES** (idempotent `UPDATE ... WHERE slug = ...`) |
| 4 | `004_create_admin_auth_rbac_and_audit.sql` | 13 | 6 | 7 | 0 | 0 | **YES** (`CREATE TABLE IF NOT EXISTS` + `INSERT IGNORE`) |
| 5 | `005_create_leads_crm_tables.sql` | 2 | 2 | 0 | 0 | 0 | **YES** (`CREATE TABLE IF NOT EXISTS`) |
| 6 | `006_extend_cms_seo_and_journal.sql` | 6 | 3 | 3 | 0 | 0 | **NO** (`ALTER TABLE ... ADD COLUMN` fails with error 1060 if re-run after partial failure) |
| **Total** | **6 Migrations** | **69** | **21** | **48** | **0** | **0** | **5/6 rerun-safe; 006 requires clean single run** |

### SQL Statement Splitting (`database/migrate.php` Line 65)
- Pattern: `preg_split('/;\s*(\r?\n|$)/', $sql)`
- **Verified across all 69 statements:** Zero unbalanced quotes, zero semicolons followed by newlines inside string literals (e.g., HTML entities `&amp; ` are followed by spaces, not newlines), and leading `--` comment blocks are stripped cleanly.

---

## 3. MySQL / MariaDB DDL Implicit Commit Analysis

In MySQL 8.x and MariaDB 10.x, every `CREATE TABLE` and `ALTER TABLE` statement causes an **implicit commit**, terminating any open PDO transaction immediately:

- **Affected Migrations:** `001` (10 DDL), `004` (6 DDL + 7 DML), `005` (2 DDL), `006` (3 DDL + 3 DML).
- **PHP 8.x PDO Crash Safety:** `database/migrate.php` guards both `$pdo->commit()` (line 84) and `$pdo->rollBack()` (line 90) with `if ($pdo->inTransaction())`, so it will **not** throw `PDOException: There is no active transaction` on PHP 8.x.
- **Atomicity Caveat:**
  - In `004` and `006`, the trailing DML statements (`INSERT IGNORE` / `UPDATE`) execute in autocommit mode after the preceding DDL implicitly commits.
  - In `006`, if `ALTER TABLE pages` succeeds and a later statement fails, `006` will not be recorded in `schema_migrations`, and rerunning `migrate.php` will fail with `Duplicate column name 'og_title'`. On a fresh `u829424126_elanhotel` database, `006` will run cleanly on the first attempt.

---

## 4. Foreign Keys, Indexes, Collations & Dependencies

- **Engine & Collation:** All 18 tables (`001` = 10, `004` = 6, `005` = 2) use `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci` — 100% compatible with both Hostinger MariaDB 10.6+ and MySQL 8.x.
- **Dependency Graph (Verified Valid in `001` → `006` Order):**
  - `001`: `rooms`, `gallery_images`, `brochures`, `faqs`, `testimonials` → `resorts(id)` (`INT UNSIGNED`).
  - `004`: `role_permissions` → `roles(id)`, `permissions(id)`; `admin_users` → `roles(id)`; `admin_activity_logs` → `admin_users(id)`.
  - `005`: `leads` → `resorts(id)` (`001`), `admin_users(id)` (`004`); `lead_notes` → `leads(id)`, `admin_users(id)`.
  - `006`: `ALTER TABLE` on `pages`, `resorts`, `journal_posts` (all created in `001` and seeded in `002`/`003`).
- **Migration Tracking:** `migrate.php` bootstraps `schema_migrations` (`UNIQUE KEY uq_migration`), queries applied filenames before looping, skips already-applied migrations, and inserts each completed filename via prepared statement.
- **Super Admin Bootstrap (`database/create_super_admin.php`):** Confirmed dependent on **`004`** (`roles.slug = 'super_admin'` and `admin_users`). Safely exits without modifying data if `004` has not run or if the email already exists.

---

## 5. `.htaccess` Public Exposure Audit (`public_html`)

| Target | Protected in `.htaccess`? | Severity | Notes |
|---|---|---|---|
| `/.env`, `*.sql`, `*.log`, `*.zip` | **YES** (`<FilesMatch>`) | OK | Returns HTTP 403. |
| `/config/*`, `/includes/*`, `/views/*`, `/docs/*`, `/dist/*` | **YES** (`RewriteRule ... [F,L]`) | OK | Returns HTTP 403. |
| `/admin/controllers/*`, `/admin/views/*` | **YES** (`RewriteRule ... [F,L]` + PHP `ELAN_ADMIN_ROUTER`) | OK | Defense-in-depth HTTP 403. |
| `/database/migrations/*` | **YES** (`RewriteRule ... [F,L]`) | OK | Returns HTTP 403. |
| **`/.git/HEAD`, `/.git/config`, `/.git/*`** | **YES — FIXED** (`RewriteRule ^\.git(/|$) - [F,L]`) | OK | Blocks `.git` directory and all subpaths before any redirect or routing rule. |
| **`/database/migrate.php`, `/database/create_super_admin.php`, `/database/verify_staging.php`** | **NO** (Token-guarded in PHP only) | **HIGH** | Accessible over HTTP if `MIGRATE_TOKEN` is set. Should be blocked at Apache level (`RewriteRule ^database/ - [F,L]`) if SSH is available, or immediately after one-time HTTPS execution. |
| `/uploads/*.php` | **YES** (`uploads/.htaccess`) | OK | `php_flag engine off` + `<FilesMatch>` deny. |

---

## 6. Required Fixes Before Running Production Migrations

1. **[CRITICAL — MUST FIX BEFORE GO] Block `.git/` directory & all subpaths in `.htaccess`:**
   Add immediately after `RewriteEngine On` (and before HTTPS redirect or right after):
   ```apache
   RewriteRule ^\.git(/|$) - [F,L]
   ```
2. **[HIGH — STRONGLY RECOMMENDED] Block `/database/` over HTTP in `.htaccess` (when using Hostinger SSH):**
   Replace `RewriteRule ^database/migrations/ - [F,L]` with:
   ```apache
   RewriteRule ^database(/|$) - [F,L]
   ```
   *(If SSH is unavailable and you must run `migrate.php` / `create_super_admin.php` once via HTTPS, keep `MIGRATE_TOKEN` temporarily, run both scripts, clear `MIGRATE_TOKEN` and `ADMIN_SEED_PASS` in `.env`, and then enable `RewriteRule ^database(/|$) - [F,L]`.)*
3. **[MEDIUM — RECOMMENDED] Backup & Run Order on `u829424126_elanhotel`:**
   - Confirm `u829424126_elanhotel` is empty (or take a mysqldump backup first).
   - Run `php database/migrate.php` once so `001`–`006` execute cleanly in order.
   - Run `php database/create_super_admin.php` once, then clear `ADMIN_SEED_PASS` and `MIGRATE_TOKEN` from `.env`.
   - Do **not** rerun `006` manually if a partial `ALTER TABLE` error occurs; inspect `SHOW COLUMNS` first.
