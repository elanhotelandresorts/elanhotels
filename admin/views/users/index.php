<div class="card">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
<h2 class="serif" style="margin:0">Admin Team &amp; Roles</h2>
<a href="index.php?m=users&amp;a=form" class="btn">+ Add User</a>
</div>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th></th></tr></thead>
<tbody>
<?php foreach ($users as $u): ?>
<tr>
<td><strong><?= e($u['name']) ?></strong></td>
<td><?= e($u['email']) ?></td>
<td><span class="badge"><?= e($u['role_name']) ?></span></td>
<td><span class="badge <?= (int) $u['is_active'] ? 'ok' : 'err' ?>"><?= (int) $u['is_active'] ? 'Active' : 'Disabled' ?></span></td>
<td><?= e($u['last_login_at'] ?: 'Never') ?></td>
<td><a href="index.php?m=users&amp;a=form&amp;id=<?= (int) $u['id'] ?>" class="btn sm sec">Edit</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
