<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/repositories/SettingsRepository.php';
require_once __DIR__ . '/includes/repositories/PageRepository.php';
require_once __DIR__ . '/includes/repositories/JournalRepository.php';

$settings = SettingsRepository::all();
$baseUrl = elan_base_url($settings['site_url'] ?? null);
$pages = PageRepository::allForSitemap();
$posts = JournalRepository::allPublished();

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

$seen = [];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $p) {
    $loc = abs_url($baseUrl, (string) ($p['canonical_path'] ?? '/'));
    if (isset($seen[$loc])) {
        continue;
    }
    $seen[$loc] = true;
    $lastmod = !empty($p['updated_at']) ? substr((string) $p['updated_at'], 0, 10) : date('Y-m-d');
    $priority = number_format((float) ($p['sitemap_priority'] ?? 0.7), 1, '.', '');
    echo '<url><loc>' . e($loc) . '</loc><lastmod>' . e($lastmod) . '</lastmod><priority>' . e($priority) . "</priority></url>\n";
}
foreach ($posts as $post) {
    $loc = abs_url($baseUrl, (string) ($post['canonical_path'] ?: ($post['slug'] . '.html')));
    if (isset($seen[$loc])) {
        continue;
    }
    $seen[$loc] = true;
    $lastmod = !empty($post['updated_at']) ? substr((string) $post['updated_at'], 0, 10) : date('Y-m-d');
    echo '<url><loc>' . e($loc) . '</loc><lastmod>' . e($lastmod) . "</lastmod><priority>0.8</priority></url>\n";
}
echo "</urlset>\n";
