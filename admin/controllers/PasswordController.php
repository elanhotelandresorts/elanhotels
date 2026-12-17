<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Change Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $current = (string) ($_POST['current_password'] ?? '');
    $newPw = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if (!password_verify($current, (string) $currentUser['password_hash'])) {
        Auth::flash('err', 'Current password is incorrect.');
    } elseif (strlen($newPw) < 10) {
        Auth::flash('err', 'New password must be at least 10 characters long.');
    } elseif ($newPw !== $confirm) {
        Auth::flash('err', 'New password and confirmation do not match.');
    } else {
        UserRepository::updatePassword((int) $currentUser['id'], password_hash($newPw, PASSWORD_DEFAULT));
        session_regenerate_id(true);
        ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'password_change', 'admin_user', (string) $currentUser['id'], 'Changed own admin password');
        Auth::flash('ok', 'Password updated successfully.');
    }
    header('Location: index.php?m=password');
    exit;
}

$viewFile = dirname(__DIR__) . '/views/profile/password.php';
require dirname(__DIR__) . '/views/layout.php';
