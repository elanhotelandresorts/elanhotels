<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — Admin Panel Front Controller (Phase 2)
 * Every route requires authentication; every module enforces server-side RBAC + CSRF.
 */

define('ELAN_ADMIN_ROUTER', true);
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/upload.php';
require_once dirname(__DIR__) . '/includes/sanitizer.php';
require_once dirname(__DIR__) . '/includes/repositories/SettingsRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/ResortRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/PageRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/GalleryRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/ReelRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/JournalRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/FaqRepository.php';
require_once dirname(__DIR__) . '/includes/repositories/LeadRepository.php';

$currentUser = Auth::requireAuth();
$module = preg_replace('/[^a-z]/', '', strtolower((string) ($_GET['m'] ?? 'dashboard'))) ?: 'dashboard';

$routes = [
    'dashboard' => ['perm' => 'dashboard.view', 'controller' => __DIR__ . '/controllers/DashboardController.php'],
    'resorts'   => ['perm' => 'resorts.manage', 'controller' => __DIR__ . '/controllers/ResortController.php'],
    'pages'     => ['perm' => 'pages.manage',   'controller' => __DIR__ . '/controllers/PageController.php'],
    'media'     => ['perm' => 'media.manage',   'controller' => __DIR__ . '/controllers/MediaController.php'],
    'reels'     => ['perm' => 'media.manage',   'controller' => __DIR__ . '/controllers/ReelController.php'],
    'journal'   => ['perm' => 'journal.manage', 'controller' => __DIR__ . '/controllers/JournalController.php'],
    'seo'       => ['perm' => 'seo.manage',     'controller' => __DIR__ . '/controllers/SeoController.php'],
    'leads'     => ['perm' => 'leads.manage',   'controller' => __DIR__ . '/controllers/LeadController.php'],
    'settings'  => ['perm' => 'settings.manage','controller' => __DIR__ . '/controllers/SettingsController.php'],
    'users'     => ['perm' => 'users.manage',   'controller' => __DIR__ . '/controllers/UserController.php'],
    'activity'  => ['perm' => 'audit.view',     'controller' => __DIR__ . '/controllers/ActivityController.php'],
    'password'  => ['perm' => null,             'controller' => __DIR__ . '/controllers/PasswordController.php'],
];

if (!isset($routes[$module])) {
    $module = 'dashboard';
}

if ($routes[$module]['perm'] !== null) {
    Auth::requirePermission($routes[$module]['perm']);
}

$activeModule = $module;
require $routes[$module]['controller'];
