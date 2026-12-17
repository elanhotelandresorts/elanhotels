<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Centralized SEO Manager';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $op = (string) ($_POST['op'] ?? 'save_page_seo');
    try {
        if ($op === 'save_page_seo') {
            $id = (int) ($_POST['id'] ?? 0);
            $existing = PageRepository::findById($id);
            if (!$existing) {
                throw new RuntimeException('Page not found.');
            }
            PageRepository::updateSeo($id, [
                'meta_title' => $_POST['meta_title'] ?? '',
                'meta_description' => $_POST['meta_description'] ?? '',
                'canonical_path' => $_POST['canonical_path'] ?? $existing['canonical_path'],
                'robots_meta' => $_POST['robots_meta'] ?? 'index, follow, max-image-preview:large',
                'og_title' => $_POST['og_title'] ?? '',
                'og_description' => $_POST['og_description'] ?? '',
                'og_image' => $_POST['og_image'] ?? '',
                'sitemap_priority' => $_POST['sitemap_priority'] ?? 0.7,
                'sitemap_include' => !empty($_POST['sitemap_include']) ? 1 : 0,
            ]);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'seo_update', 'page', (string) $id, "Updated SEO for /{$existing['slug']}");
            Auth::flash('ok', "SEO updated for /{$existing['slug']}.");
        } elseif ($op === 'save_global_seo') {
            SettingsRepository::saveMany([
                'site_url' => $_POST['site_url'] ?? '',
                'site_name' => $_POST['site_name'] ?? 'ÉLAN Jawai',
                'organization_name' => $_POST['organization_name'] ?? 'ÉLAN by DSR Hotels & Group',
                'google_site_verification' => $_POST['google_site_verification'] ?? '',
                'instagram_url' => $_POST['instagram_url'] ?? '',
                'facebook_url' => $_POST['facebook_url'] ?? '',
            ], 'seo');
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'seo_global_update', 'site_settings', 'seo', 'Updated global SEO & Schema settings');
            Auth::flash('ok', 'Global SEO & structured data settings saved.');
        }
    } catch (Throwable $e) {
        error_log('[ÉLAN SeoController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
    }
    header('Location: index.php?m=seo');
    exit;
}

$settings = SettingsRepository::all();
$pages = PageRepository::allAdmin();
$viewFile = dirname(__DIR__) . '/views/seo/index.php';
require dirname(__DIR__) . '/views/layout.php';
