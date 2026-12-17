<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Media & Gallery Manager';
$resorts = ResortRepository::allAdmin();
$filterResort = (int) ($_GET['resort_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $op = (string) ($_POST['op'] ?? 'upload');

    try {
        if ($op === 'upload') {
            $up = Uploader::uploadImage($_FILES['image_file'] ?? []);
            if (!$up['ok']) {
                throw new RuntimeException($up['error']);
            }
            $newId = GalleryRepository::create([
                'resort_id' => (int) ($_POST['resort_id'] ?? 0) ?: null,
                'category' => $_POST['category'] ?? 'Resort',
                'global_category' => $_POST['global_category'] ?? 'Resorts',
                'file_path' => $up['path'],
                'alt_text' => $_POST['alt_text'] ?? '',
                'caption' => $_POST['caption'] ?? '',
                'width' => $up['width'],
                'height' => $up['height'],
                'grid_span' => $_POST['grid_span'] ?? 'normal',
                'is_hero_slide' => !empty($_POST['is_hero_slide']) ? 1 : 0,
                'is_global_gallery' => !empty($_POST['is_global_gallery']) ? 1 : 0,
                'sort_order' => (int) ($_POST['sort_order'] ?? 10),
            ]);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'media_upload', 'gallery_image', (string) $newId, 'Uploaded image ' . basename($up['path']));
            Auth::flash('ok', 'Image uploaded and added to gallery.');
        } elseif ($op === 'update') {
            $id = (int) ($_POST['id'] ?? 0);
            $existing = GalleryRepository::findById($id);
            if (!$existing) {
                throw new RuntimeException('Image record not found.');
            }
            $filePath = $existing['file_path'];
            $w = $existing['width'];
            $h = $existing['height'];
            if (!empty($_FILES['replace_file']['name'])) {
                $up = Uploader::uploadImage($_FILES['replace_file']);
                if (!$up['ok']) {
                    throw new RuntimeException($up['error']);
                }
                Uploader::deleteUploadedFile($filePath);
                $filePath = $up['path'];
                $w = $up['width'];
                $h = $up['height'];
            }
            GalleryRepository::update($id, [
                'resort_id' => (int) ($_POST['resort_id'] ?? 0) ?: null,
                'category' => $_POST['category'] ?? $existing['category'],
                'global_category' => $_POST['global_category'] ?? $existing['global_category'],
                'alt_text' => $_POST['alt_text'] ?? '',
                'caption' => $_POST['caption'] ?? '',
                'grid_span' => $_POST['grid_span'] ?? 'normal',
                'is_hero_slide' => !empty($_POST['is_hero_slide']) ? 1 : 0,
                'is_global_gallery' => !empty($_POST['is_global_gallery']) ? 1 : 0,
                'sort_order' => (int) ($_POST['sort_order'] ?? 10),
                'file_path' => $filePath,
                'width' => $w,
                'height' => $h,
            ]);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'media_update', 'gallery_image', (string) $id, 'Updated gallery image #' . $id);
            Auth::flash('ok', 'Image details updated.');
        } elseif ($op === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $existing = GalleryRepository::findById($id);
            if ($existing) {
                Uploader::deleteUploadedFile($existing['file_path']);
                GalleryRepository::delete($id);
                ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'media_delete', 'gallery_image', (string) $id, 'Deleted gallery image #' . $id);
                Auth::flash('ok', 'Image deleted.');
            }
        }
    } catch (Throwable $e) {
        error_log('[ÉLAN MediaController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
    }
    header('Location: index.php?m=media' . ($filterResort > 0 ? '&resort_id=' . $filterResort : ''));
    exit;
}

$images = GalleryRepository::allAdmin($filterResort > 0 ? $filterResort : null);
$viewFile = dirname(__DIR__) . '/views/media/index.php';
require dirname(__DIR__) . '/views/layout.php';
