<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

Auth::startSession();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');
if (Auth::check()) {
    header('Location: index.php');
    exit;
}

$error = Auth::flash('error') ?? '';
$okMsg = Auth::flash('ok') ?? '';
$emailVal = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $emailVal = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    [$ok, $msg] = Auth::attemptLogin($emailVal, $password);
    if ($ok) {
        header('Location: index.php');
        exit;
    }
    $error = $msg;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Admin Sign In | ÉLAN Jawai</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="login-page">
<div class="login-card">
<img src="../assets/elan-logo-navy.png" alt="ÉLAN by DSR Hotels & Group">
<h1 class="serif">Admin Panel</h1>
<p class="sub">Sign in to manage ÉLAN Jawai CMS &amp; Leads CRM</p>
<?php if ($okMsg !== ''): ?>
<div class="flash ok"><?= e($okMsg) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
<div class="flash err"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="login.php" autocomplete="on">
<?= Auth::csrfField() ?>
<div class="field">
<label for="email">Email Address</label>
<input id="email" name="email" type="email" value="<?= e($emailVal) ?>" required autofocus>
</div>
<div class="field">
<label for="password">Password</label>
<input id="password" name="password" type="password" required>
</div>
<button type="submit" class="btn" style="width:100%;min-height:46px;margin-top:6px">Sign In</button>
</form>
<p style="margin:18px 0 0;text-align:center;font-size:12px;color:#5B6670"><a href="../index.html">← Return to ÉLAN Jawai website</a></p>
</div>
</body>
</html>
