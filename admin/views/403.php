<?php
declare(strict_types=1);
$currentUser = Auth::user();
$activeModule = '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>403 Access Denied | ÉLAN Admin</title>
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="login-page">
<div class="login-card" style="text-align:center">
<h1 class="serif">Access Denied</h1>
<p class="sub"><?= e($errorMsg ?? 'You do not have permission to view this page.') ?></p>
<a href="index.php" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
