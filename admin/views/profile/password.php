<div class="card" style="max-width:520px">
<h2 class="serif">Update Your Password</h2>
<form method="post" action="index.php?m=password">
<?= Auth::csrfField() ?>
<div class="field"><label>Current Password</label><input type="password" name="current_password" required></div>
<div class="field"><label>New Password (min 10 characters)</label><input type="password" name="new_password" minlength="10" required></div>
<div class="field"><label>Confirm New Password</label><input type="password" name="confirm_password" minlength="10" required></div>
<button type="submit" class="btn">Update Password</button>
</form>
</div>
