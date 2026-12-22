<?php
declare(strict_types=1);

/**
 * Shared Admin Shell Layout.
 * Expects: $pageTitle, $activeModule, $currentUser, $viewFile (or $contentHtml).
 */
$flashOk = Auth::flash('ok');
$flashErr = Auth::flash('err');
$navItems = [
    ['mod' => 'dashboard', 'label' => 'Dashboard', 'perm' => 'dashboard.view'],
    ['mod' => 'resorts', 'label' => 'Resorts & Rooms', 'perm' => 'resorts.manage'],
    ['mod' => 'pages', 'label' => 'Website Pages', 'perm' => 'pages.manage'],
    ['mod' => 'media', 'label' => 'Media & Gallery', 'perm' => 'media.manage'],
    ['mod' => 'reels', 'label' => 'Instagram Reels', 'perm' => 'media.manage'],
    ['mod' => 'journal', 'label' => 'Journal / Blog', 'perm' => 'journal.manage'],
    ['mod' => 'seo', 'label' => 'SEO Manager', 'perm' => 'seo.manage'],
    ['mod' => 'leads', 'label' => 'Leads CRM', 'perm' => 'leads.manage'],
    ['mod' => 'settings', 'label' => 'Site Settings', 'perm' => 'settings.manage'],
    ['mod' => 'users', 'label' => 'Users & Roles', 'perm' => 'users.manage'],
    ['mod' => 'activity', 'label' => 'Activity Log', 'perm' => 'audit.view'],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($pageTitle ?? 'Admin') ?> | ÉLAN Jawai Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="adm-wrap">
<aside class="adm-side">
<div class="adm-brand">
<a href="index.php"><img src="../assets/elan-logo-white.png" alt="ÉLAN"></a>
<small>Hospitality CMS &amp; CRM</small>
</div>
<nav class="adm-nav" aria-label="Admin navigation">
<?php foreach ($navItems as $item): ?>
<?php if (Auth::can($item['perm'])): ?>
<a href="index.php?m=<?= e($item['mod']) ?>" class="<?= ($activeModule ?? '') === $item['mod'] ? 'on' : '' ?>"><?= e($item['label']) ?></a>
<?php endif; ?>
<?php endforeach; ?>
<a href="index.php?m=password" class="<?= ($activeModule ?? '') === 'password' ? 'on' : '' ?>">Change Password</a>
</nav>
<div class="adm-side-foot">
<div><strong><?= e($currentUser['name'] ?? '') ?></strong></div>
<div style="font-size:12px;opacity:.85"><?= e($currentUser['email'] ?? '') ?></div>
<span class="role"><?= e($currentUser['role_name'] ?? '') ?></span>
<form method="post" action="logout.php" style="margin-top:12px">
<?= Auth::csrfField() ?>
<button type="submit" class="btn sm sec" style="width:100%">Sign Out</button>
</form>
</div>
</aside>
<div class="adm-main">
<header class="adm-top">
<h1 class="serif"><?= e($pageTitle ?? 'Admin') ?></h1>
<div class="adm-top-actions">
<a href="../index.html" target="_blank" rel="noopener" class="btn sm sec">View Website ↗</a>
</div>
</header>
<main class="adm-body">
<?php if ($flashOk): ?><div class="flash ok"><?= e($flashOk) ?></div><?php endif; ?>
<?php if ($flashErr): ?><div class="flash err"><?= e($flashErr) ?></div><?php endif; ?>
<?php if (!empty($viewFile) && is_file($viewFile)) { require $viewFile; } ?>
</main>
</div>
</div>
<script src="assets/admin.js"></script>
</body>
</html>
