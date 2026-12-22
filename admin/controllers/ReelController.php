<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Instagram Reels Showcase';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $op = (string) ($_POST['op'] ?? 'save');

    try {
        if ($op === 'save') {
            $id = (int) ($_POST['id'] ?? 0);
            $savedId = ReelRepository::save($id > 0 ? $id : null, [
                'resort_slug' => $_POST['resort_slug'] ?? 'elan-vanya',
                'property_label' => $_POST['property_label'] ?? '',
                'reel_url' => $_POST['reel_url'] ?? '',
                'caption' => $_POST['caption'] ?? '',
                'sort_order' => (int) ($_POST['sort_order'] ?? 10),
                'is_published' => !empty($_POST['is_published']) ? 1 : 0,
            ]);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], $id > 0 ? 'reel_update' : 'reel_create', 'instagram_reel', (string) $savedId, ($id > 0 ? 'Updated' : 'Added') . ' Instagram Reel #' . $savedId);
            Auth::flash('ok', $id > 0 ? 'Instagram Reel updated.' : 'Instagram Reel added to showcase.');
        } elseif ($op === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                ReelRepository::delete($id);
                ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'reel_delete', 'instagram_reel', (string) $id, 'Deleted Instagram Reel #' . $id);
                Auth::flash('ok', 'Instagram Reel removed.');
            }
        }
    } catch (Throwable $e) {
        error_log('[ÉLAN ReelController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
    }

    header('Location: index.php?m=reels');
    exit;
}

$reels = ReelRepository::allAdmin();
$resorts = ResortRepository::allAdmin();
$viewFile = dirname(__DIR__) . '/views/reels/index.php';
require dirname(__DIR__) . '/views/layout.php';
