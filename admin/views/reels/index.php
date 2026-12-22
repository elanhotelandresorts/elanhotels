<div class="card">
<h2 class="serif">Add Instagram Reel to Homepage Showcase</h2>
<p style="margin:0 0 14px;color:#5B6670;font-size:14px">Add any official Instagram Reel URL. Embeds are lazy-loaded on the homepage with a fallback "Open on Instagram" link. There is no limit on the number of Reels.</p>
<form method="post" action="index.php?m=reels">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save">
<div class="form-grid">
<div class="field"><label>Instagram Reel URL *</label><input type="url" name="reel_url" required placeholder="https://www.instagram.com/reel/..."></div>
<div class="field"><label>Property *</label><select name="resort_slug">
<option value="elan-vanya">ÉLAN Vanya · Jawai</option>
<option value="elan-luxuria">ÉLAN Luxuria · Jawai</option>
<option value="elan-kadambagh">ÉLAN Kadambagh · Sariska</option>
<option value="general">ÉLAN Hotels &amp; Resorts</option>
</select></div>
<div class="field"><label>Caption (optional)</label><input type="text" name="caption" placeholder="Short experience caption"></div>
<div class="field"><label>Display Order</label><input type="number" name="sort_order" value="<?= count($reels) + 1 ?>"></div>
</div>
<label style="display:block;margin-bottom:14px"><input type="checkbox" name="is_published" value="1" checked> Publish immediately on homepage</label>
<button type="submit" class="btn">Add Reel</button>
</form>
</div>

<div class="card">
<h2 class="serif">Manage Published &amp; Draft Reels (<?= count($reels) ?>)</h2>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Order</th><th>Property</th><th>Reel URL &amp; Caption</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($reels as $rl): ?>
<tr>
<form method="post" action="index.php?m=reels">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save">
<input type="hidden" name="id" value="<?= (int) $rl['id'] ?>">
<td style="width:76px"><input type="number" name="sort_order" value="<?= (int) $rl['sort_order'] ?>" style="width:64px"></td>
<td style="min-width:170px">
<select name="resort_slug">
<option value="elan-vanya"<?= $rl['resort_slug'] === 'elan-vanya' ? ' selected' : '' ?>>ÉLAN Vanya · Jawai</option>
<option value="elan-luxuria"<?= $rl['resort_slug'] === 'elan-luxuria' ? ' selected' : '' ?>>ÉLAN Luxuria · Jawai</option>
<option value="elan-kadambagh"<?= $rl['resort_slug'] === 'elan-kadambagh' ? ' selected' : '' ?>>ÉLAN Kadambagh · Sariska</option>
<option value="general"<?= $rl['resort_slug'] === 'general' ? ' selected' : '' ?>>ÉLAN Hotels &amp; Resorts</option>
</select>
</td>
<td style="min-width:280px">
<input type="url" name="reel_url" value="<?= e($rl['reel_url']) ?>" required style="margin-bottom:6px">
<input type="text" name="caption" value="<?= e($rl['caption'] ?? '') ?>" placeholder="Caption">
</td>
<td><label style="font-size:13px"><input type="checkbox" name="is_published" value="1"<?= !empty($rl['is_published']) ? ' checked' : '' ?>> Published</label></td>
<td style="white-space:nowrap">
<button type="submit" class="btn sm">Save</button>
<a href="<?= e($rl['reel_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn sm sec">Open ↗</a>
</form>
<form method="post" action="index.php?m=reels" style="display:inline" onsubmit="return confirm('Remove this Reel from the showcase?')">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="delete">
<input type="hidden" name="id" value="<?= (int) $rl['id'] ?>">
<button type="submit" class="btn sm danger">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
