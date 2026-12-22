<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Site & Tracking Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    try {
        SettingsRepository::saveMany([
            'whatsapp_number' => preg_replace('/[^0-9]/', '', (string) ($_POST['whatsapp_number'] ?? '')) ?: '917737759884',
            'whatsapp_hours' => $_POST['whatsapp_hours'] ?? '',
            'phone_display' => $_POST['phone_display'] ?? '',
            'phone_hours' => $_POST['phone_hours'] ?? '',
            'email_address' => $_POST['email_address'] ?? '',
            'footer_address' => $_POST['footer_address'] ?? '',
            'google_reviews_url' => $_POST['google_reviews_url'] ?? '#',
            'copyright_year' => $_POST['copyright_year'] ?? date('Y'),
        ], 'contact');

        $momentsRaw = trim((string) ($_POST['moments_videos_json'] ?? ''));
        if ($momentsRaw !== '') {
            $decodedMoments = json_decode($momentsRaw, true);
            if (!is_array($decodedMoments)) {
                throw new RuntimeException('Moments video JSON is invalid. Please provide a valid JSON array.');
            }
        }

        SettingsRepository::saveMany([
            'owner_note_published' => !empty($_POST['owner_note_published']) ? '1' : '0',
            'owner_note_eyebrow' => $_POST['owner_note_eyebrow'] ?? 'A NOTE FROM US',
            'owner_note_heading' => $_POST['owner_note_heading'] ?? 'A Message From the Heart of ÉLAN',
            'owner_note_quote' => $_POST['owner_note_quote'] ?? '',
            'owner_note_message' => $_POST['owner_note_message'] ?? '',
            'owner_note_supporting' => $_POST['owner_note_supporting'] ?? '',
            'owner_note_name' => $_POST['owner_note_name'] ?? '',
            'owner_note_designation' => $_POST['owner_note_designation'] ?? '',
            'owner_note_photo' => $_POST['owner_note_photo'] ?? '',
            'moments_videos_json' => $momentsRaw,
        ], 'homepage');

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
