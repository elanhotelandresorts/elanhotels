<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Journal / Blog CMS';
$action = (string) ($_GET['a'] ?? 'index');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $op = (string) ($_POST['op'] ?? 'save');

    try {
        if ($op === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            JournalRepository::delete($id);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'journal_delete', 'journal_post', (string) $id, 'Deleted journal article #' . $id);
            Auth::flash('ok', 'Article deleted.');
            header('Location: index.php?m=journal');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $slug = HtmlSanitizer::slugify((string) ($_POST['slug'] ?? $title));
        if ($title === '' || $slug === '') {
            throw new InvalidArgumentException('Title and slug are required.');
        }

        $featImg = trim((string) ($_POST['featured_image'] ?? ''));
        if (!empty($_FILES['featured_upload']['name'])) {
            $up = Uploader::uploadImage($_FILES['featured_upload']);
            if (!$up['ok']) {
                throw new RuntimeException($up['error']);
            }
            $featImg = $up['path'];
        }

        $ogImg = trim((string) ($_POST['og_image'] ?? '')) ?: $featImg;
        $bodyHtml = HtmlSanitizer::clean((string) ($_POST['body_html'] ?? ''));

        // Auto-generate TOC from <h2 id="..."> headings in body_html
        $toc = [];
        if (preg_match_all('/<h2[^>]*id=["\']([^"\']+)["\'][^>]*>(.*?)<\/h2>/is', $bodyHtml, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $toc[] = ['id' => $m[1], 'label' => trim(strip_tags($m[2]))];
            }
        }

        $keyPoints = array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['key_points_text'] ?? '')))));
        $sched = trim((string) ($_POST['scheduled_at'] ?? ''));
        if ($sched !== '') {
            $sched = str_replace('T', ' ', $sched) . (strlen($sched) === 16 ? ':00' : '');
        }

        $savedId = JournalRepository::save($id > 0 ? $id : null, [
            'slug' => $slug,
            'category' => $_POST['category'] ?? 'Jawai Travel Guide',
            'title' => $title,
            'excerpt' => $_POST['excerpt'] ?? '',
            'lead_paragraph' => HtmlSanitizer::clean((string) ($_POST['lead_paragraph'] ?? '')),
            'key_points_json' => json_encode($keyPoints, JSON_UNESCAPED_UNICODE),
            'body_html' => $bodyHtml,
            'toc_json' => json_encode($toc, JSON_UNESCAPED_UNICODE),
            'featured_image' => $featImg,
            'featured_image_alt' => $_POST['featured_image_alt'] ?? $title,
            'author_name' => $_POST['author_name'] ?? 'ÉLAN Team',
            'author_role' => $_POST['author_role'] ?? '',
            'read_time_mins' => (int) ($_POST['read_time_mins'] ?? 5),
            'is_featured' => !empty($_POST['is_featured']) ? 1 : 0,
            'status' => $_POST['status'] ?? 'draft',
            'published_at' => trim((string) ($_POST['published_at'] ?? '')) ?: date('Y-m-d'),
            'scheduled_at' => $sched ?: null,
            'meta_title' => $_POST['meta_title'] ?? $title,
            'meta_description' => $_POST['meta_description'] ?? '',
            'canonical_path' => trim((string) ($_POST['canonical_path'] ?? '')) ?: ($slug . '.html'),
            'og_image' => $ogImg,
        ]);

        ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], $id > 0 ? 'journal_update' : 'journal_create', 'journal_post', (string) $savedId, ($id > 0 ? 'Updated' : 'Created') . " article '{$title}'");
        Auth::flash('ok', "Article '{$title}' saved.");
        header('Location: index.php?m=journal&a=form&id=' . $savedId);
        exit;
    } catch (Throwable $e) {
        error_log('[ÉLAN JournalController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php?m=journal'));
        exit;
    }
}

if ($action === 'form') {
    $id = (int) ($_GET['id'] ?? 0);
    $post = $id > 0 ? JournalRepository::findById($id) : null;
    $pageTitle = $post ? ('Edit Article: ' . $post['title']) : 'New Journal Article';
    $viewFile = dirname(__DIR__) . '/views/journal/form.php';
} else {
    $posts = JournalRepository::allAdmin();
    $viewFile = dirname(__DIR__) . '/views/journal/index.php';
}
require dirname(__DIR__) . '/views/layout.php';
