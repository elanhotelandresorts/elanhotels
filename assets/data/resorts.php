<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/repositories/ResortRepository.php';

header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: public, max-age=300');

$payload = ResortRepository::jsPayload();
$json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

echo "/* ÉLAN Jawai — dynamically generated from MySQL */\n";
echo "window.ELAN_RESORTS = " . ($json ?: '{}') . ";\n";
