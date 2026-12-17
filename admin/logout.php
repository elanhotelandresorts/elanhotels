<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    Auth::logout();
    Auth::flash('ok', 'You have been signed out.');
}
header('Location: login.php');
exit;
