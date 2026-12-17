<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/repositories/SettingsRepository.php';

$settings = SettingsRepository::all();
$baseUrl = elan_base_url($settings['site_url'] ?? null);

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=3600');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /config/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /database/\n";
echo "Disallow: /views/\n\n";
echo "Sitemap: " . abs_url($baseUrl, 'sitemap.xml') . "\n";
