# ÉLAN JAWAI — PHASE 2 HOSTINGER DEPLOYMENT GUIDE

**Rule:** Deploy to a **protected Hostinger staging subdomain** first and complete all tests in `docs/phase2_testing_report.md` before deploying to production.

---

## 1. Prerequisites
- PHP 8.1 / 8.2 / 8.3 with `pdo`, `pdo_mysql`, `mbstring`, `json`, `fileinfo`.
- MySQL 8.x or MariaDB 10.6+ database.
- HTTPS enabled on the target subdomain.

## 2. Environment Configuration (`.env`, chmod `600`)
Copy `.env.example` → `.env` and configure:
```ini
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://staging.yourdomain.com
APP_TIMEZONE=Asia/Kolkata

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=your_staging_db
DB_USER=your_staging_user
DB_PASS=YOUR_STRONG_DB_PASSWORD
DB_CHARSET=utf8mb4

# Temporary one-time tokens (CLEAR IMMEDIATELY AFTER STEP 3!)
MIGRATE_TOKEN=RANDOM_32_CHAR_HEX
ADMIN_SEED_NAME="DSR Super Admin"
ADMIN_SEED_EMAIL=admin@yourdomain.com
ADMIN_SEED_PASS=STRONG_MIN_10_CHAR_PASSWORD
```

## 3. Run Migrations (`001`–`006`) & Create Initial Super Admin
Via Hostinger SSH (recommended):
```bash
php database/migrate.php
php database/create_super_admin.php
php database/verify_staging.php
```
*(Or via HTTPS with `?token=YOUR_MIGRATE_TOKEN` if SSH is unavailable.)*

## 4. Mandatory Post-Setup Security Cleanup
1. Edit `.env` and **clear `MIGRATE_TOKEN=` and `ADMIN_SEED_PASS=`** immediately.
2. Confirm `uploads/` is writable (`755`) and `uploads/.htaccess` is present (`644`).
3. Verify HTTP 403 on `/.env`, `/config/database.php`, `/admin/controllers/DashboardController.php`, `/admin/views/layout.php`, and `/database/migrations/004_create_admin_auth_rbac_and_audit.sql`.
4. Sign in at `https://staging.yourdomain.com/admin/login.php`, verify dashboard metrics, and create team accounts with least-privilege roles (`Administrator`, `Content Manager`, `Marketing Manager`, `Lead Manager`).
