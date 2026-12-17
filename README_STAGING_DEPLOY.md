# ÉLAN Jawai — Hostinger hPanel Staging Deployment Guide (Phase 1)

**Package:** `dist/elan-jawai-phase1-staging.zip`  
**Stack:** Core PHP 8.x (8.1 / 8.2 / 8.3) · MySQL 8.x / MariaDB 10.6+ · Apache (`mod_rewrite`)  
**Safety Rule:** Deploy to a **dedicated staging subdomain** (e.g., `staging.yourdomain.com`) — **never overwrite an existing production site**.

---

## Step 1 — Create Staging Subdomain & Fresh Database in Hostinger hPanel

1. **Subdomain:** In Hostinger hPanel → **Domains → Subdomains**, create `staging` (Document Root: `public_html/staging`).
2. **PHP Version:** In **Advanced → PHP Configuration**, select **PHP 8.2** (or 8.1/8.3) and confirm `pdo_mysql`, `mbstring`, `json`, and `fileinfo` are enabled.
3. **SSL:** In **Security → SSL**, ensure HTTPS is active for `staging.yourdomain.com`.
4. **Fresh MySQL Database:** In **Databases → Management**, create a brand-new database (e.g., `u123456_elan_stg`), user, and strong password. Note the database host (usually `localhost` or `127.0.0.1`).

---

## Step 2 — Upload & Extract Staging Package

1. Upload `dist/elan-jawai-phase1-staging.zip` to `public_html/staging/` via Hostinger File Manager (or SFTP).
2. Extract it directly into `public_html/staging/` and **delete the uploaded `.zip` file** from the server immediately after extraction.
3. Verify permissions:
   - Folders: `755` (`config/`, `includes/`, `views/`, `database/`, `assets/`, `uploads/`, `admin/`)
   - Files: `644`
   - `.env`: `600` (after creating in Step 3)

---

## Step 3 — Configure `.env`

1. In `public_html/staging/`, copy `.env.example` to `.env` (chmod `600`).
2. Fill in your staging values:
   ```ini
   APP_ENV=staging
   APP_DEBUG=false
   APP_URL=https://staging.yourdomain.com
   APP_TIMEZONE=Asia/Kolkata

   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=u123456_elan_stg
   DB_USER=u123456_elan_user
   DB_PASS=YOUR_STRONG_PASSWORD
   DB_CHARSET=utf8mb4

   # Temporary one-time token for HTTPS migration (CLEAR after Step 4!)
   MIGRATE_TOKEN=PASTE_A_32_CHAR_RANDOM_HEX_STRING
   ```

---

## Step 4 — Execute Migrations (`001`, `002`, `003`) & Automated DB Check

- **Option A (Recommended — Hostinger SSH):**
  ```bash
  cd ~/domains/yourdomain.com/public_html/staging
  php database/migrate.php
  php database/verify_staging.php
  ```
- **Option B (HTTPS — if SSH is unavailable):**
  1. Open `https://staging.yourdomain.com/database/migrate.php?token=YOUR_MIGRATE_TOKEN` — verify `[OK]` for `001`, `002`, and `003`.
  2. Open `https://staging.yourdomain.com/database/verify_staging.php?token=YOUR_MIGRATE_TOKEN` — verify `0 FAILED`.
  3. **Immediately edit `.env` and clear `MIGRATE_TOKEN=`** so both scripts return HTTP 403 over the web.

---

## Step 5 — Live Website & Security Smoke Tests

Verify in a browser (Desktop 1440px, Tablet 768px, Mobile 375px):
1. **Home & Canonical:** `/` loads HTTP 200; `/index.html` returns 301 → `/`; `http://` returns 301 → `https://`.
2. **All 25 Pages:** Test every `.html` route listed in `docs/phase1_staging_verification.md`, plus clean alias redirect `/resorts` → 301 → `/resorts.html`, and unknown URL `/non-existent-page` → HTTP 404 (`noindex, follow`).
3. **Dynamic SEO & Feeds:** Check `/sitemap.xml` (24 URLs with staging domain), `/robots.txt`, `/assets/data/resorts.php`, and `/assets/data/site-settings.php`.
4. **Interactive Features:**
   - `/gallery.html`: Category filters work; clicking any photo opens lightbox; `ArrowLeft`/`ArrowRight`/`Escape` work.
   - `/elan-luxuria.html` & `/elan-vanya.html`: Hero slider, 6 scroll tabs, resort gallery + lightbox, brochure PDF download, booking form → live WhatsApp message.
   - Mobile (`375px`): Hamburger drawer opens/closes; sticky bottom "WhatsApp us to book" bar appears.
5. **Security Checks (all must return HTTP 403 Forbidden):**
   - `https://staging.yourdomain.com/.env`
   - `https://staging.yourdomain.com/config/database.php`
   - `https://staging.yourdomain.com/includes/helpers.php`
   - `https://staging.yourdomain.com/views/home.php`
   - `https://staging.yourdomain.com/database/migrations/001_create_core_tables.sql`
   - `https://staging.yourdomain.com/admin/` (must return HTTP 503)
6. **PHP Error Log:** Confirm zero PHP warnings/notices/fatals in Hostinger's PHP error log.
