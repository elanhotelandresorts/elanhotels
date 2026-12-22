<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

final class SettingsRepository
{
    private static ?array $cache = null;

    public static function defaults(): array
    {
        return [
            'site_name' => 'ÉLAN Jawai',
            'organization_name' => 'ÉLAN by DSR Hotels & Group',
            'site_url' => env_val('APP_URL', 'https://www.YOUR-DOMAIN.com'),
            'theme_color' => '#641B32',
            'copyright_year' => '2026',
            'whatsapp_number' => '917737759884',
            'phone_display' => '+91 77377 59884',
            'phone_hours' => '24-Hour Hospitality Desk',
            'whatsapp_hours' => '+91 77377 59884 · Direct Hospitality Desk',
            'email_address' => 'contact@dsrgroup.org.in',
            'footer_address' => 'Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126',
            'google_reviews_url' => '#',
            'instagram_url' => '#',
            'facebook_url' => '',
            'google_site_verification' => '',
            'gtm_id' => '',
            'ga4_id' => '',
            'google_ads_id' => '',
            'google_ads_lead_label' => '',
            'meta_pixel_id' => '',
            'clarity_id' => '',
            'consent_banner' => '1',
            'privacy_url' => 'privacy-policy.html',
        ];
    }

    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $settings = self::defaults();
        $pdo = Database::connect();
        if ($pdo instanceof PDO) {
            try {
                $stmt = $pdo->query('SELECT `setting_key`, `setting_value` FROM `site_settings`');
                foreach ($stmt->fetchAll() as $row) {
                    $settings[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
                }
            } catch (Throwable $e) {
                error_log('[ÉLAN SettingsRepo] ' . $e->getMessage());
            }
        }

        self::$cache = $settings;
        return $settings;
    }

    public static function get(string $key, string $default = ''): string
    {
        $all = self::all();
        return array_key_exists($key, $all) ? (string) $all[$key] : $default;
    }

    public static function trackingConfig(): array
    {
        $s = self::all();
        return [
            'gtm' => $s['gtm_id'] ?? '',
            'ga4' => $s['ga4_id'] ?? '',
            'googleAds' => $s['google_ads_id'] ?? '',
            'googleAdsLead' => $s['google_ads_lead_label'] ?? '',
            'metaPixel' => $s['meta_pixel_id'] ?? '',
            'clarity' => $s['clarity_id'] ?? '',
            'consentBanner' => ($s['consent_banner'] ?? '1') === '1',
            'privacyUrl' => $s['privacy_url'] ?: 'privacy-policy.html',
        ];
    }

    public static function saveMany(array $pairs, string $group = 'general'): void
    {
        Database::transaction(static function (PDO $pdo) use ($pairs, $group): void {
            $stmt = $pdo->prepare(
                'INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`)
                 VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)'
            );
            foreach ($pairs as $key => $val) {
                $stmt->execute([(string) $key, trim((string) $val), $group]);
            }
        });
        self::$cache = null;
    }
}
