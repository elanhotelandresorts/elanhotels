<form method="post" action="index.php?m=pages" enctype="multipart/form-data">
<?= Auth::csrfField() ?>
<input type="hidden" name="id" value="<?= (int) $pageRow['id'] ?>">

<div class="card">
<h2 class="serif">Page Content &amp; Banner (<code><?= e($pageRow['canonical_path']) ?></code>)</h2>
<div class="form-grid">
<div class="field"><label>Internal Page Title *</label><input type="text" name="title" value="<?= e($pageRow['title']) ?>" required></div>
<div class="field"><label>H1 Heading (&lt;i&gt; italic allowed)</label><input type="text" name="h1" value="<?= e($pageRow['h1'] ?? '') ?>"></div>
<div class="field"><label>Hero Kicker</label><input type="text" name="hero_kicker" value="<?= e($pageRow['hero_kicker'] ?? '') ?>"></div>
</div>
<div class="field"><label>Hero Subtitle / Intro Description</label><textarea name="hero_subtitle"><?= e($pageRow['hero_subtitle'] ?? '') ?></textarea></div>
<div class="form-grid">
<div class="field"><label>Banner Image Path</label><input type="text" name="banner_image" value="<?= e($pageRow['banner_image'] ?? '') ?>"></div>
<div class="field"><label>Or Upload Banner Image (JPG/PNG/WEBP ≤ 5 MB)</label><input type="file" name="banner_upload" accept="image/jpeg,image/png,image/webp"></div>
</div>
<div class="field">
<label>Additional / Custom Page Content (HTML — sanitized on save; leave empty to keep default template sections)</label>
<div class="rt-bar">
<button type="button" data-rt-tag="h2" data-rt-target="page_body">H2</button>
<button type="button" data-rt-tag="h3" data-rt-target="page_body">H3</button>
<button type="button" data-rt-tag="p" data-rt-target="page_body">P</button>
<button type="button" data-rt-tag="strong" data-rt-target="page_body">Bold</button>
<button type="button" data-rt-tag="ul" data-rt-target="page_body">List</button>
<button type="button" data-rt-tag="a" data-rt-target="page_body">Link</button>
</div>
<textarea id="page_body" name="body_html" class="tall"><?= e($pageRow['body_html'] ?? '') ?></textarea>
</div>
<div style="display:flex;gap:24px;flex-wrap:wrap">
<label><input type="checkbox" name="is_published" value="1"<?= (int) $pageRow['is_published'] ? ' checked' : '' ?>> Published</label>
<label><input type="checkbox" name="sitemap_include" value="1"<?= (int) ($pageRow['sitemap_include'] ?? 1) ? ' checked' : '' ?>> Include in XML Sitemap</label>
</div>
</div>

<div class="card">
<h2 class="serif">SEO &amp; Open Graph Metadata</h2>
<div class="form-grid">
<div class="field"><label>Meta Title</label><input type="text" name="meta_title" value="<?= e($pageRow['meta_title']) ?>" required></div>
<div class="field"><label>Canonical Path</label><input type="text" name="canonical_path" value="<?= e($pageRow['canonical_path']) ?>" required></div>
<div class="field"><label>Robots Directive</label><input type="text" name="robots_meta" value="<?= e($pageRow['robots_meta']) ?>"></div>
<div class="field"><label>Sitemap Priority (0.0 – 1.0)</label><input type="number" step="0.1" min="0" max="1" name="sitemap_priority" value="<?= e((string) $pageRow['sitemap_priority']) ?>"></div>
</div>
<div class="field"><label>Meta Description</label><textarea name="meta_description"><?= e($pageRow['meta_description'] ?? '') ?></textarea></div>
<div class="form-grid">
<div class="field"><label>OG Title (optional override)</label><input type="text" name="og_title" value="<?= e($pageRow['og_title'] ?? '') ?>"></div>
<div class="field"><label>OG Image Path</label><input type="text" name="og_image" value="<?= e($pageRow['og_image'] ?? '') ?>"></div>
<div class="field"><label>Or Upload OG Image</label><input type="file" name="og_upload" accept="image/jpeg,image/png,image/webp"></div>
</div>
<div class="field"><label>OG Description (optional override)</label><textarea name="og_description"><?= e($pageRow['og_description'] ?? '') ?></textarea></div>
<div style="display:flex;gap:10px"><button type="submit" class="btn">Save Page</button><a href="index.php?m=pages" class="btn sec">Back to Pages</a></div>
</div>
</form>
