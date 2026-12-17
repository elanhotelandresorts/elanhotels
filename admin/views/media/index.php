<div class="card">
<h2 class="serif">Upload New Photo</h2>
<form method="post" action="index.php?m=media<?= $filterResort > 0 ? '&amp;resort_id=' . $filterResort : '' ?>" enctype="multipart/form-data">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="upload">
<div class="form-grid">
<div class="field"><label>Image File * (JPG, PNG, WEBP ≤ 5 MB)</label><input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" required></div>
<div class="field"><label>Resort Assignment</label><select name="resort_id"><option value="0">All / Unassigned</option><?php foreach ($resorts as $r): ?><option value="<?= (int) $r['id'] ?>"<?= $filterResort === (int) $r['id'] ? ' selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Resort Gallery Category</label><select name="category"><option>Resort</option><option>Rooms</option><option>Dining</option><option>Experiences</option></select></div>
<div class="field"><label>Global Gallery Category</label><select name="global_category"><option>Resorts</option><option>Rooms</option><option>Wildlife</option><option>Food</option><option>People</option><option>Jawai</option></select></div>
</div>
<div class="form-grid">
<div class="field"><label>Alt Text (SEO &amp; Accessibility) *</label><input type="text" name="alt_text" required></div>
<div class="field"><label>Caption</label><input type="text" name="caption"></div>
<div class="field"><label>Grid Span</label><select name="grid_span"><option value="normal">Normal</option><option value="wide">Wide (2 cols)</option><option value="tall">Tall (2 rows)</option><option value="big">Big (2×2)</option></select></div>
<div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="10"></div>
</div>
<div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap">
<label><input type="checkbox" name="is_global_gallery" value="1" checked> Show in Global Gallery</label>
<label><input type="checkbox" name="is_hero_slide" value="1"> Include in Home Hero Slider</label>
<button type="submit" class="btn">Upload Photo</button>
</div>
</form>
</div>

<div class="card">
<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px">
<h2 class="serif" style="margin:0">Gallery Library (<?= count($images) ?> photos)</h2>
<form method="get" action="index.php" style="display:flex;gap:8px;align-items:center">
<input type="hidden" name="m" value="media">
<select name="resort_id" style="padding:7px 10px;border:1px solid #E2DCD0;border-radius:8px">
<option value="0">All Resorts</option>
<?php foreach ($resorts as $r): ?><option value="<?= (int) $r['id'] ?>"<?= $filterResort === (int) $r['id'] ? ' selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach; ?>
</select>
<button type="submit" class="btn sm sec">Filter</button>
</form>
</div>
<div class="media-grid">
<?php foreach ($images as $im): ?>
<div class="media-card">
<img src="../<?= e($im['file_path']) ?>" alt="<?= e($im['alt_text']) ?>" loading="lazy">
<div class="mc-body">
<form method="post" action="index.php?m=media<?= $filterResort > 0 ? '&amp;resort_id=' . $filterResort : '' ?>" enctype="multipart/form-data">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="update">
<input type="hidden" name="id" value="<?= (int) $im['id'] ?>">
<input type="hidden" name="resort_id" value="<?= (int) ($im['resort_id'] ?? 0) ?>">
<input type="hidden" name="category" value="<?= e($im['category']) ?>">
<input type="hidden" name="global_category" value="<?= e($im['global_category'] ?? 'Resorts') ?>">
<input type="hidden" name="grid_span" value="<?= e($im['grid_span'] ?? 'normal') ?>">
<input type="hidden" name="sort_order" value="<?= (int) $im['sort_order'] ?>">
<div style="font-size:11px;color:#5B6670;margin-bottom:6px"><?= e($im['resort_name'] ?: 'Global') ?> · <?= e($im['category']) ?></div>
<input type="text" name="alt_text" value="<?= e($im['alt_text']) ?>" placeholder="Alt text" style="width:100%;padding:6px 8px;border:1px solid #E2DCD0;border-radius:6px;font-size:12px;margin-bottom:6px">
<input type="file" name="replace_file" accept="image/jpeg,image/png,image/webp" style="font-size:11px;margin-bottom:6px;width:100%">
<div style="display:flex;gap:8px;font-size:11px;margin-bottom:8px">
<label><input type="checkbox" name="is_global_gallery" value="1"<?= (int) $im['is_global_gallery'] ? ' checked' : '' ?>> Gallery</label>
<label><input type="checkbox" name="is_hero_slide" value="1"<?= (int) $im['is_hero_slide'] ? ' checked' : '' ?>> Hero</label>
</div>
<button type="submit" class="btn sm" style="width:100%">Save</button>
</form>
<form method="post" action="index.php?m=media<?= $filterResort > 0 ? '&amp;resort_id=' . $filterResort : '' ?>">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="delete">
<input type="hidden" name="id" value="<?= (int) $im['id'] ?>">
<button type="submit" class="btn sm danger" style="width:100%" data-confirm="Delete this photo from the gallery?">Delete</button>
</form>
</div>
</div>
<?php endforeach; ?>
</div>
</div>
