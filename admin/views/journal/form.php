<?php
$kpText = implode("\n", json_decode_array($post['key_points_json'] ?? null, []));
$schedVal = !empty($post['scheduled_at']) ? str_replace(' ', 'T', substr((string) $post['scheduled_at'], 0, 16)) : '';
$cats = ['Jawai Travel Guide', 'Leopard Safari', 'Wildlife & Nature', 'Luxury Travel', 'Resort Experiences', 'Rajasthan Tourism'];
?>
<form method="post" action="index.php?m=journal" enctype="multipart/form-data">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save">
<input type="hidden" name="id" value="<?= (int) ($post['id'] ?? 0) ?>">

<div class="card">
<h2 class="serif">Article Content</h2>
<div class="form-grid">
<div class="field"><label>Article Title *</label><input id="j_title" type="text" name="title" value="<?= e($post['title'] ?? '') ?>" required></div>
<div class="field"><label>URL Slug * (e.g. best-time-leopard-safari-jawai)</label><input type="text" name="slug" data-slug-from="j_title" value="<?= e($post['slug'] ?? '') ?>" required></div>
<div class="field"><label>Category</label><select name="category"><?php foreach ($cats as $c): ?><option<?= ($post['category'] ?? '') === $c ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Status</label><select name="status"><option value="draft"<?= ($post['status'] ?? 'draft') === 'draft' ? ' selected' : '' ?>>Draft</option><option value="published"<?= ($post['status'] ?? '') === 'published' ? ' selected' : '' ?>>Published</option></select></div>
</div>
<div class="form-grid">
<div class="field"><label>Author Name</label><input type="text" name="author_name" value="<?= e($post['author_name'] ?? 'ÉLAN Team') ?>"></div>
<div class="field"><label>Author Role / Bio</label><input type="text" name="author_role" value="<?= e($post['author_role'] ?? '') ?>"></div>
<div class="field"><label>Publish Date</label><input type="date" name="published_at" value="<?= e($post['published_at'] ?? date('Y-m-d')) ?>"></div>
<div class="field"><label>Schedule Publish (optional future date/time)</label><input type="datetime-local" name="scheduled_at" value="<?= e($schedVal) ?>"></div>
</div>
<div class="form-grid">
<div class="field"><label>Featured Image Path</label><input type="text" name="featured_image" value="<?= e($post['featured_image'] ?? 'assets/img/safari-jeep.jpg') ?>"></div>
<div class="field"><label>Or Upload Featured Image (JPG/PNG/WEBP ≤ 5 MB)</label><input type="file" name="featured_upload" accept="image/jpeg,image/png,image/webp"></div>
<div class="field"><label>Featured Image Alt Text</label><input type="text" name="featured_image_alt" value="<?= e($post['featured_image_alt'] ?? '') ?>"></div>
<div class="field"><label>Read Time (mins)</label><input type="number" name="read_time_mins" value="<?= (int) ($post['read_time_mins'] ?? 5) ?>"></div>
</div>
<div class="field"><label>Short Excerpt (Journal Cards)</label><textarea name="excerpt"><?= e($post['excerpt'] ?? '') ?></textarea></div>
<div class="field"><label>Lead Paragraph (Serif Intro)</label><textarea name="lead_paragraph"><?= e($post['lead_paragraph'] ?? '') ?></textarea></div>
<div class="field"><label>Key Points Box (one bullet per line)</label><textarea name="key_points_text"><?= e($kpText) ?></textarea></div>
<div class="field">
<label>Full Article Body (HTML — use &lt;h2 id="section-slug"&gt; to auto-build the Table of Contents)</label>
<div class="rt-bar">
<button type="button" data-rt-tag="h2" data-rt-target="j_body">H2</button>
<button type="button" data-rt-tag="h3" data-rt-target="j_body">H3</button>
<button type="button" data-rt-tag="p" data-rt-target="j_body">P</button>
<button type="button" data-rt-tag="strong" data-rt-target="j_body">Bold</button>
<button type="button" data-rt-tag="em" data-rt-target="j_body">Italic</button>
<button type="button" data-rt-tag="ul" data-rt-target="j_body">List</button>
<button type="button" data-rt-tag="a" data-rt-target="j_body">Link</button>
</div>
<textarea id="j_body" name="body_html" class="tall"><?= e($post['body_html'] ?? '') ?></textarea>
</div>
<label><input type="checkbox" name="is_featured" value="1"<?= !empty($post['is_featured']) ? ' checked' : '' ?>> Feature this article at the top of the Journal page</label>
</div>

<div class="card">
<h2 class="serif">Article SEO &amp; Schema Metadata</h2>
<div class="form-grid">
<div class="field"><label>Meta Title</label><input type="text" name="meta_title" value="<?= e($post['meta_title'] ?? '') ?>"></div>
<div class="field"><label>Canonical Path</label><input type="text" name="canonical_path" value="<?= e($post['canonical_path'] ?? '') ?>"></div>
<div class="field"><label>Open Graph Image</label><input type="text" name="og_image" value="<?= e($post['og_image'] ?? '') ?>"></div>
</div>
<div class="field"><label>Meta Description</label><textarea name="meta_description"><?= e($post['meta_description'] ?? '') ?></textarea></div>
<div style="display:flex;gap:10px"><button type="submit" class="btn">Save Article</button><a href="index.php?m=journal" class="btn sec">Back to Journal</a></div>
</div>
</form>
