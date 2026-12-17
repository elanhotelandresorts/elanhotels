<?php
declare(strict_types=1);

define('ELAN_ROOT', dirname(__DIR__));

require_once ELAN_ROOT . '/config/env.php';
elan_load_env(ELAN_ROOT . '/.env');

define('ELAN_ENV', env_val('APP_ENV', 'production'));
define('ELAN_DEBUG', env_bool('APP_DEBUG', false));
define('ELAN_TIMEZONE', env_val('APP_TIMEZONE', 'Asia/Kolkata'));

date_default_timezone_set(ELAN_TIMEZONE);

if (ELAN_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

/**
 * Determine base site URL from DB setting, .env, or current HTTP host.
 */
function elan_base_url(?string $dbSiteUrl = null): string
{
    $candidate = trim((string) ($dbSiteUrl ?? ''));
    if ($candidate !== '' && !str_contains($candidate, 'YOUR-DOMAIN.com')) {
        return rtrim($candidate, '/');
    }

    $envUrl = trim(env_val('APP_URL', ''));
    if ($envUrl !== '' && !str_contains($envUrl, 'YOUR-DOMAIN.com')) {
        return rtrim($envUrl, '/');
    }

    if (!empty($_SERVER['HTTP_HOST'])) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . $_SERVER['HTTP_HOST'];
    }

    return $envUrl !== '' ? rtrim($envUrl, '/') : 'https://www.YOUR-DOMAIN.com';
}
