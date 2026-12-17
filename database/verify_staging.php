<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — Phase 1 Hostinger Staging Environment & Database Verifier
 *
 * Usage (SSH / CLI):
 *   php database/verify_staging.php
 *
 * Usage (HTTPS if SSH unavailable — requires MIGRATE_TOKEN in .env):
 *   https://staging.your-domain.com/database/verify_staging.php?token=YOUR_MIGRATE_TOKEN
 *
 * SECURITY: Clear MIGRATE_TOKEN in .env immediately after verification completes.
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/helpers.php';
require_once dirname(__DIR__) . '/includes/repositories/SettingsRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/ResortRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/PageRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/GalleryRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/JournalRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/FaqRepository.php';

$isCli = (PHP_SAPI === 'cli');
if (!$isCli) {
    $expected = env_val('MIGRATE_TOKEN', '');
    $provided = (string) ($_GET['token'] ?? '');
    if ($expected === '' || !hash_equals($expected, $provided)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "Forbidden.\n";
        exit;
    }
    header('Content-Type: text/plain; charset=utf-8');
}

$passed = 0;
$failed = 0;

function check(string $label, bool $ok, string $detail = ''): void
{
    global $passed, $failed;
    if ($ok) {
        $passed++;
        echo "[PASS] {$label}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
    } else {
        $failed++;
        echo "[FAIL] {$label}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
    }
}

echo "=== ÉLAN JAWAI — PHASE 1 STAGING VERIFICATION ===\n\n";

// 1. PHP & Extensions
echo "--- 1. PHP & Environment ---\n";
check('PHP version >= 8.0', version_compare(PHP_VERSION, '8.0.0', '>='), PHP_VERSION);
foreach (['pdo', 'pdo_mysql', 'mbstring', 'json', 'fileinfo'] as $ext) {
    check("Extension: {$ext}", extension_loaded($ext));
}
check('APP_DEBUG disabled in production/staging', !ELAN_DEBUG, ELAN_ENV);
check('.env file present & readable', is_file(ELAN_ROOT . '/.env') && is_readable(ELAN_ROOT . '/.env'));
check('uploads/.htaccess present', is_file(ELAN_ROOT . '/uploads/.htaccess'));
check('No duplicate static assets/data/*.js', !is_file(ELAN_ROOT . '/assets/data/resorts.js') && !is_file(ELAN_ROOT . '/assets/data/site-settings.js'));

// 2. Database & Migrations
echo "\n--- 2. Database & Migrations ---\n";
$pdo = Database::connect();
check('PDO MySQL connection', $pdo instanceof PDO, $pdo ? (string) $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) : (Database::lastError() ?? 'Failed'));

if ($pdo instanceof PDO) {
    $expectedMigrations = [
        '001_create_core_tables.sql',
        '002_seed_initial_data.sql',
        '003_fix_phase1_seo_and_copy_parity.sql',
    ];
    try {
        $applied = $pdo->query('SELECT `migration` FROM `schema_migrations`')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($expectedMigrations as $m) {
            check("Migration applied: {$m}", in_array($m, $applied, true));
        }
    } catch (Throwable $e) {
        check('schema_migrations readable', false, $e->getMessage());
    }

    $tables = [
        'schema_migrations' => 3,
        'site_settings' => 23,
        'resorts' => 2,
        'rooms' => 4,
        'gallery_images' => 17,
        'brochures' => 2,
        'pages' => 25,
        'faqs' => 14,
        'journal_posts' => 1,
        'testimonials' => 1,
    ];
    foreach ($tables as $tbl => $minRows) {
        try {
            $cnt = (int) $pdo->query("SELECT COUNT(*) FROM `{$tbl}`")->fetchColumn();
            check("Table `{$tbl}` exists & seeded", $cnt >= $minRows, "{$cnt} row(s)");
        } catch (Throwable $e) {
            check("Table `{$tbl}` exists & seeded", false, $e->getMessage());
        }
    }

    // 3. Repositories
    echo "\n--- 3. PDO Repositories ---\n";
    $settings = SettingsRepository::all();
    check('SettingsRepository::all()', !empty($settings['site_name']), $settings['site_name'] ?? '');

    $resorts = ResortRepository::allActive();
    check('ResortRepository::allActive()', count($resorts) >= 2, count($resorts) . ' active resort(s)');

    $vanya = ResortRepository::findBySlug('elan-vanya');
    check('Élan Vanya verbatim kicker/headline', ($vanya['hero_kicker'] ?? '') === 'your Jawai retreat');

    $jsResorts = ResortRepository::jsPayload();
    check('ResortRepository::jsPayload() (gallery + brochure)', !empty($jsResorts['elan-luxuria']['gallery']) && !empty($jsResorts['elan-luxuria']['brochure']['url']), count($jsResorts['elan-luxuria']['gallery'] ?? []) . ' photos');

    $sitemapPages = PageRepository::allForSitemap();
    check('PageRepository::allForSitemap() (24 indexable pages)', count($sitemapPages) === 24, count($sitemapPages) . ' URLs');

    $globalGallery = GalleryRepository::globalGallery();
    check('GalleryRepository::globalGallery()', count($globalGallery) >= 12, count($globalGallery) . ' photos');

    $heroSlides = GalleryRepository::homeHeroSlides();
    check('GalleryRepository::homeHeroSlides()', count($heroSlides) === 5, count($heroSlides) . ' slides');

    $posts = JournalRepository::allPublished();
    check('JournalRepository::allPublished()', count($posts) >= 1, count($posts) . ' post(s)');

    $homeFaqs = FaqRepository::forScope('home');
    check('FaqRepository::forScope(home)', count($homeFaqs) >= 4, count($homeFaqs) . ' FAQs');
}

echo "\n=== SUMMARY: {$passed} PASSED | {$failed} FAILED ===\n";
if ($failed > 0) {
    exit(1);
}
