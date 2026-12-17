<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Dashboard';
$leadStats = LeadRepository::dashboardStats();
$journalCounts = JournalRepository::counts();
$recentPages = PageRepository::recentUpdates(6);
$recentActivity = ActivityLogRepository::recent(10);

$viewFile = dirname(__DIR__) . '/views/dashboard.php';
require dirname(__DIR__) . '/views/layout.php';
