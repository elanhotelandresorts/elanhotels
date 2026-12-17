<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/repositories/SettingsRepository.php';
require_once __DIR__ . '/includes/repositories/PageRepository.php';

$settings = SettingsRepository::all();
$baseUrl = elan_base_url($settings['site_url'] ?? null);
$pages = PageRepository::allForSitemap();

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $p) {
    $loc = abs_url($baseUrl, (string) ($p['canonical_path'] ?? '/'));
    $lastmod = !empty($p['updated_at']) ? substr((string) $p['updated_at'], 0, 10) : date('Y-m-d');
    $priority = number_format((float) ($p['sitemap_priority'] ?? 0.7), 1, '.', '');
    echo '<url>';
    echo '<loc>' . e($loc) . '</loc>';
    echo '<lastmod>' . e($lastmod) . '</lastmod>';
    echo '<priority>' . e($priority) . '</priority>';
    echo "</url>\n";
}
echo "</urlset>\n";
