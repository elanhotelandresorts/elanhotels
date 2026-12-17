<div class="card" style="max-width:640px">
<h2 class="serif"><?= $editUser ? 'Edit User' : 'Create Admin User' ?></h2>
<form method="post" action="index.php?m=users">
<?= Auth::csrfField() ?>
<input type="hidden" name="id" value="<?= (int) ($editUser['id'] ?? 0) ?>">
<div class="form-grid">
<div class="field"><label>Full Name</label><input type="text" name="name" value="<?= e($editUser['name'] ?? '') ?>" required></div>
<div class="field"><label>Email Address</label><input type="email" name="email" value="<?= e($editUser['email'] ?? '') ?>" required></div>
</div>
<div class="form-grid">
<div class="field"><label>Role</label><select name="role_id" required>
<?php foreach ($roles as $r): ?>
<option value="<?= (int) $r['id'] ?>"<?= (int) ($editUser['role_id'] ?? 0) === (int) $r['id'] ? ' selected' : '' ?>><?= e($r['name']) ?> — <?= e($r['description'] ?? '') ?></option>
<?php endforeach; ?>
</select></div>
<div class="field"><label>Password <?= $editUser ? '(leave blank to keep current)' : '(min 10 chars)' ?></label><input type="password" name="password" <?= $editUser ? '' : 'required minlength="10"' ?>></div>
</div>
<div class="field"><label><input type="checkbox" name="is_active" value="1"<?= !isset($editUser) || (int) $editUser['is_active'] ? ' checked' : '' ?>> Active account</label></div>
<div style="display:flex;gap:10px;margin-top:10px"><button type="submit" class="btn">Save User</button><a href="index.php?m=users" class="btn sec">Cancel</a></div>
</form>
</div>
