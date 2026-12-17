<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/repositories/SettingsRepository.php';

header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: public, max-age=300');

$tracking = SettingsRepository::trackingConfig();
$whatsapp = SettingsRepository::get('whatsapp_number', '91XXXXXXXXXX');
$json = json_encode($tracking, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
$waJson = json_encode($whatsapp, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

echo "/* ÉLAN Jawai — dynamically generated from MySQL */\n";
echo "window.ELAN_WHATSAPP = " . ($waJson ?: '"91XXXXXXXXXX"') . ";\n";
echo "window.ELAN_SETTINGS = " . ($json ?: '{}') . ";\n";
