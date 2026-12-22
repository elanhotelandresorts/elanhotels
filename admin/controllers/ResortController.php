<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Resorts & Rooms';
$action = (string) ($_GET['a'] ?? 'index');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $op = (string) ($_POST['op'] ?? 'save_resort');

    try {
        if ($op === 'save_resort') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $slug = HtmlSanitizer::slugify((string) ($_POST['slug'] ?? $name));
            if ($name === '' || $slug === '') {
                throw new InvalidArgumentException('Resort name and slug are required.');
            }

            $coverPath = trim((string) ($_POST['cover_image'] ?? ''));
            if (!empty($_FILES['cover_upload']['name'])) {
                $up = Uploader::uploadImage($_FILES['cover_upload']);
                if (!$up['ok']) {
                    throw new RuntimeException($up['error']);
                }
                $coverPath = $up['path'];
            }

            $highlights = array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['highlights_text'] ?? '')))));
            $amenities = array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['amenities_text'] ?? '')))));

            $savedId = ResortRepository::save($id > 0 ? $id : null, [
                'slug' => $slug,
                'name' => $name,
                'hero_kicker' => $_POST['hero_kicker'] ?? 'your Jawai retreat',
                'location' => $_POST['location'] ?? 'Jawai',
                'location_full' => $_POST['location_full'] ?? 'Jawai, Rajasthan',
                'headline' => strip_tags((string) ($_POST['headline'] ?? $name), '<i><em>'),
                'short_description' => $_POST['short_description'] ?? '',
                'overview' => $_POST['overview'] ?? '',
                'room_count_label' => $_POST['room_count_label'] ?? '[n] rooms',
                'max_guests_label' => $_POST['max_guests_label'] ?? 'Up to [n] guests',
                'safari_badge_label' => $_POST['safari_badge_label'] ?? 'Leopard safari',
                'safari_banner_title' => $_POST['safari_banner_title'] ?? 'Jawai Leopard Safari',
                'safari_banner_subtitle' => $_POST['safari_banner_subtitle'] ?? '',
                'address' => $_POST['address'] ?? '',
                'pin_code' => $_POST['pin_code'] ?? '',
                'directions_summary' => $_POST['directions_summary'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'check_in_time' => $_POST['check_in_time'] ?? '1:00 PM',
                'check_out_time' => $_POST['check_out_time'] ?? '11:00 AM',
                'price_range' => $_POST['price_range'] ?? '',
                'rate_label' => $_POST['rate_label'] ?? 'On request',
                'google_maps_url' => $_POST['google_maps_url'] ?? '',
                'google_maps_embed' => $_POST['google_maps_embed'] ?? '',
                'whatsapp_message' => $_POST['whatsapp_message'] ?? '',
                'cancellation_policy' => $_POST['cancellation_policy'] ?? '',
                'meta_title' => $_POST['meta_title'] ?? '',
                'meta_description' => $_POST['meta_description'] ?? '',
                'og_image' => $_POST['og_image'] ?? '',
                'logo_path' => $_POST['logo_path'] ?? 'assets/elan-logo-white.png',
                'cover_image' => $coverPath,
                'highlights_json' => json_encode($highlights, JSON_UNESCAPED_UNICODE),
                'amenities_json' => json_encode($amenities, JSON_UNESCAPED_UNICODE),
                'status' => $_POST['status'] ?? 'active',
                'sort_order' => (int) ($_POST['sort_order'] ?? 1),
            ]);

            if (!empty($_FILES['brochure_upload']['name'])) {
                $pdf = Uploader::uploadPdf($_FILES['brochure_upload']);
                if (!$pdf['ok']) {
                    throw new RuntimeException($pdf['error']);
                }
                $bTitle = trim((string) ($_POST['brochure_title'] ?? ($name . ' brochure')));
                ResortRepository::saveBrochure($savedId, $bTitle, $pdf['path'], $pdf['size_label']);
            }

            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], $id > 0 ? 'resort_update' : 'resort_create', 'resort', (string) $savedId, ($id > 0 ? 'Updated' : 'Created') . " resort {$name}");
            Auth::flash('ok', "Resort '{$name}' saved.");
            header('Location: index.php?m=resorts&a=form&id=' . $savedId);
            exit;
        }

        if ($op === 'save_room') {
            $resortId = (int) ($_POST['resort_id'] ?? 0);
            $roomId = (int) ($_POST['room_id'] ?? 0);
            $imgPath = trim((string) ($_POST['image_path'] ?? ''));
            if (!empty($_FILES['room_image']['name'])) {
                $up = Uploader::uploadImage($_FILES['room_image']);
                if (!$up['ok']) {
                    throw new RuntimeException($up['error']);
                }
                $imgPath = $up['path'];
            }
            ResortRepository::saveRoom($resortId, $roomId > 0 ? $roomId : null, [
                'name' => $_POST['name'] ?? '',
                'size_label' => $_POST['size_label'] ?? '',
                'occupancy_label' => $_POST['occupancy_label'] ?? '',
                'rate_label' => $_POST['rate_label'] ?? '',
                'description' => $_POST['description'] ?? '',
                'image_path' => $imgPath,
                'image_alt' => $_POST['image_alt'] ?? '',
                'sort_order' => (int) ($_POST['sort_order'] ?? 1),
                'is_active' => !empty($_POST['is_active']) ? 1 : 0,
            ]);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'room_save', 'resort', (string) $resortId, 'Saved room category: ' . trim((string) ($_POST['name'] ?? '')));
            Auth::flash('ok', 'Room saved.');
            header('Location: index.php?m=resorts&a=form&id=' . $resortId . '#rooms');
            exit;
        }

        if ($op === 'delete_room') {
            $resortId = (int) ($_POST['resort_id'] ?? 0);
            $roomId = (int) ($_POST['room_id'] ?? 0);
            ResortRepository::deleteRoom($resortId, $roomId);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'room_delete', 'room', (string) $roomId, 'Deleted room #' . $roomId);
            Auth::flash('ok', 'Room removed.');
            header('Location: index.php?m=resorts&a=form&id=' . $resortId . '#rooms');
            exit;
        }
    } catch (Throwable $e) {
        error_log('[ÉLAN ResortController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php?m=resorts'));
        exit;
    }
}

if ($action === 'form') {
    $id = (int) ($_GET['id'] ?? 0);
    $resort = $id > 0 ? ResortRepository::findById($id) : null;
    $rooms = $resort ? ResortRepository::roomsForResortAdmin((int) $resort['id']) : [];
    $brochure = $resort ? ResortRepository::brochureForResort((int) $resort['id'], (string) $resort['slug']) : null;
    $pageTitle = $resort ? ('Edit Resort: ' . $resort['name']) : 'Add New Resort';
    $viewFile = dirname(__DIR__) . '/views/resorts/form.php';
} else {
    $resorts = ResortRepository::allAdmin();
    $viewFile = dirname(__DIR__) . '/views/resorts/index.php';
}
require dirname(__DIR__) . '/views/layout.php';
