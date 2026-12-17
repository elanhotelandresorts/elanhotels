<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Website Pages CMS';
$action = (string) ($_GET['a'] ?? 'index');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    try {
        $existing = PageRepository::findById($id);
        if (!$existing) {
            throw new RuntimeException('Page not found.');
        }

        $bannerImg = trim((string) ($_POST['banner_image'] ?? ''));
        if (!empty($_FILES['banner_upload']['name'])) {
            $up = Uploader::uploadImage($_FILES['banner_upload']);
            if (!$up['ok']) {
                throw new RuntimeException($up['error']);
            }
            $bannerImg = $up['path'];
        }

        $ogImg = trim((string) ($_POST['og_image'] ?? ''));
        if (!empty($_FILES['og_upload']['name'])) {
            $up = Uploader::uploadImage($_FILES['og_upload']);
            if (!$up['ok']) {
                throw new RuntimeException($up['error']);
            }
            $ogImg = $up['path'];
        }

        PageRepository::updateCms($id, [
            'title' => $_POST['title'] ?? $existing['title'],
            'h1' => strip_tags((string) ($_POST['h1'] ?? ''), '<i><em>'),
            'hero_kicker' => $_POST['hero_kicker'] ?? '',
            'hero_subtitle' => $_POST['hero_subtitle'] ?? '',
            'banner_image' => $bannerImg,
            'body_html' => HtmlSanitizer::clean((string) ($_POST['body_html'] ?? '')),
            'meta_title' => $_POST['meta_title'] ?? '',
            'meta_description' => $_POST['meta_description'] ?? '',
            'canonical_path' => $_POST['canonical_path'] ?? $existing['canonical_path'],
            'robots_meta' => $_POST['robots_meta'] ?? $existing['robots_meta'],
            'og_title' => $_POST['og_title'] ?? '',
            'og_description' => $_POST['og_description'] ?? '',
            'og_image' => $ogImg,
            'sitemap_priority' => $_POST['sitemap_priority'] ?? $existing['sitemap_priority'],
            'sitemap_include' => !empty($_POST['sitemap_include']) ? 1 : 0,
            'is_published' => !empty($_POST['is_published']) ? 1 : 0,
        ]);

        ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'page_update', 'page', (string) $id, "Updated page /{$existing['slug']}");
        Auth::flash('ok', "Page '{$existing['slug']}' updated.");
    } catch (Throwable $e) {
        error_log('[ÉLAN PageController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
    }
    header('Location: index.php?m=pages&a=form&id=' . $id);
    exit;
}

if ($action === 'form') {
    $id = (int) ($_GET['id'] ?? 0);
    $pageRow = PageRepository::findById($id);
    if (!$pageRow) {
        Auth::flash('err', 'Page not found.');
        header('Location: index.php?m=pages');
        exit;
    }
    $pageTitle = 'Edit Page: ' . $pageRow['title'];
    $viewFile = dirname(__DIR__) . '/views/pages/form.php';
} else {
    $pages = PageRepository::allAdmin();
    $viewFile = dirname(__DIR__) . '/views/pages/index.php';
}
require dirname(__DIR__) . '/views/layout.php';
