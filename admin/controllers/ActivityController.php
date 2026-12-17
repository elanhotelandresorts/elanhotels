<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Admin Activity Log';
$filterAction = trim((string) ($_GET['action'] ?? ''));
$filterEntity = trim((string) ($_GET['entity'] ?? ''));
$logs = ActivityLogRepository::search($filterAction ?: null, $filterEntity ?: null, 150);

$viewFile = dirname(__DIR__) . '/views/activity/index.php';
require dirname(__DIR__) . '/views/layout.php';
