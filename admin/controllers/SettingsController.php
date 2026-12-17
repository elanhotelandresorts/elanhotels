<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Site & Tracking Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    try {
        SettingsRepository::saveMany([
            'whatsapp_number' => preg_replace('/[^0-9]/', '', (string) ($_POST['whatsapp_number'] ?? '')) ?: '91XXXXXXXXXX',
            'whatsapp_hours' => $_POST['whatsapp_hours'] ?? '',
            'phone_display' => $_POST['phone_display'] ?? '',
            'phone_hours' => $_POST['phone_hours'] ?? '',
            'email_address' => $_POST['email_address'] ?? '',
            'footer_address' => $_POST['footer_address'] ?? '',
            'google_reviews_url' => $_POST['google_reviews_url'] ?? '#',
            'copyright_year' => $_POST['copyright_year'] ?? date('Y'),
        ], 'contact');

        SettingsRepository::saveMany([
            'gtm_id' => $_POST['gtm_id'] ?? '',
            'ga4_id' => $_POST['ga4_id'] ?? '',
            'google_ads_id' => $_POST['google_ads_id'] ?? '',
            'google_ads_lead_label' => $_POST['google_ads_lead_label'] ?? '',
            'meta_pixel_id' => $_POST['meta_pixel_id'] ?? '',
            'clarity_id' => $_POST['clarity_id'] ?? '',
            'consent_banner' => !empty($_POST['consent_banner']) ? '1' : '0',
        ], 'tracking');

        ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'settings_update', 'site_settings', 'all', 'Updated global contact and tracking settings');
        Auth::flash('ok', 'Site & tracking settings saved.');
    } catch (Throwable $e) {
        error_log('[ÉLAN SettingsController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
    }
    header('Location: index.php?m=settings');
    exit;
}

$settings = SettingsRepository::all();
$viewFile = dirname(__DIR__) . '/views/settings/index.php';
require dirname(__DIR__) . '/views/layout.php';
