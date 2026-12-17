<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Users & Roles';
$action = (string) ($_GET['a'] ?? 'index');
$roles = UserRepository::allRoles();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $roleId = (int) ($_POST['role_id'] ?? 0);
    $isActive = !empty($_POST['is_active']) ? 1 : 0;
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $roleId <= 0) {
        Auth::flash('err', 'Name, valid email, and role are required.');
    } elseif ($id === 0 && strlen($password) < 10) {
        Auth::flash('err', 'Password must be at least 10 characters for a new user.');
    } elseif ($id > 0 && $password !== '' && strlen($password) < 10) {
        Auth::flash('err', 'New password must be at least 10 characters.');
    } elseif ($id === (int) $currentUser['id'] && $isActive === 0) {
        Auth::flash('err', 'You cannot deactivate your own account.');
    } else {
        try {
            if ($id > 0) {
                $hash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null;
                UserRepository::update($id, $roleId, $name, $email, $isActive, $hash);
                ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'user_update', 'admin_user', (string) $id, "Updated admin user {$email}");
                Auth::flash('ok', 'User updated.');
            } else {
                $newId = UserRepository::create($roleId, $name, $email, password_hash($password, PASSWORD_DEFAULT), $isActive);
                ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'user_create', 'admin_user', (string) $newId, "Created admin user {$email}");
                Auth::flash('ok', 'User created.');
            }
            header('Location: index.php?m=users');
            exit;
        } catch (Throwable $e) {
            error_log('[ÉLAN UserController] ' . $e->getMessage());
            Auth::flash('err', 'Could not save user. Email may already exist.');
        }
    }
    header('Location: index.php?m=users&a=form' . ($id > 0 ? '&id=' . $id : ''));
    exit;
}

if ($action === 'form') {
    $id = (int) ($_GET['id'] ?? 0);
    $editUser = $id > 0 ? UserRepository::findById($id) : null;
    $pageTitle = $editUser ? 'Edit Admin User' : 'New Admin User';
    $viewFile = dirname(__DIR__) . '/views/users/form.php';
} else {
    $users = UserRepository::all();
    $viewFile = dirname(__DIR__) . '/views/users/index.php';
}
require dirname(__DIR__) . '/views/layout.php';
