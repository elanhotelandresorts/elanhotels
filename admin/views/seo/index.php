<div class="card">
<h2 class="serif">Global Domain, Search Console &amp; Schema Settings</h2>
<form method="post" action="index.php?m=seo">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save_global_seo">
<div class="form-grid">
<div class="field"><label>Canonical Site URL (e.g. https://www.elanjawai.com)</label><input type="url" name="site_url" value="<?= e($settings['site_url'] ?? '') ?>"></div>
<div class="field"><label>Site Name (og:site_name)</label><input type="text" name="site_name" value="<?= e($settings['site_name'] ?? 'ÉLAN Jawai') ?>"></div>
<div class="field"><label>Organization Name (JSON-LD)</label><input type="text" name="organization_name" value="<?= e($settings['organization_name'] ?? '') ?>"></div>
<div class="field"><label>Google Search Console Verification Code</label><input type="text" name="google_site_verification" value="<?= e($settings['google_site_verification'] ?? '') ?>"></div>
<div class="field"><label>Instagram URL (JSON-LD sameAs)</label><input type="text" name="instagram_url" value="<?= e($settings['instagram_url'] ?? '') ?>"></div>
<div class="field"><label>Facebook URL (JSON-LD sameAs)</label><input type="text" name="facebook_url" value="<?= e($settings['facebook_url'] ?? '') ?>"></div>
</div>
<button type="submit" class="btn">Save Global SEO</button>
<a href="../sitemap.xml" target="_blank" class="btn sec" style="margin-left:8px">Inspect sitemap.xml ↗</a>
<a href="../robots.txt" target="_blank" class="btn sec" style="margin-left:8px">Inspect robots.txt ↗</a>
</form>
</div>

<div class="card">
<h2 class="serif">Per-Page SEO, Open Graph &amp; Indexing Control</h2>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Page</th><th>Meta Title &amp; Description</th><th>Canonical &amp; OG Image</th><th>Robots &amp; Sitemap</th><th></th></tr></thead>
<tbody>
<?php foreach ($pages as $p): ?>
<tr>
<form method="post" action="index.php?m=seo">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save_page_seo">
<input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
<td style="min-width:140px"><strong><?= e($p['title']) ?></strong><br><code>/<?= e($p['slug']) ?></code></td>
<td style="min-width:280px">
<input type="text" name="meta_title" value="<?= e($p['meta_title']) ?>" placeholder="Meta title" style="width:100%;padding:6px 8px;border:1px solid #E2DCD0;border-radius:6px;margin-bottom:6px;font-size:13px">
<textarea name="meta_description" rows="2" placeholder="Meta description" style="width:100%;padding:6px 8px;border:1px solid #E2DCD0;border-radius:6px;font-size:12px"><?= e($p['meta_description'] ?? '') ?></textarea>
<input type="text" name="og_title" value="<?= e($p['og_title'] ?? '') ?>" placeholder="OG Title override (optional)" style="width:100%;padding:5px 8px;border:1px solid #E2DCD0;border-radius:6px;margin-top:4px;font-size:12px">
<input type="text" name="og_description" value="<?= e($p['og_description'] ?? '') ?>" placeholder="OG Description override (optional)" style="width:100%;padding:5px 8px;border:1px solid #E2DCD0;border-radius:6px;margin-top:4px;font-size:12px">
</td>
<td style="min-width:190px">
<input type="text" name="canonical_path" value="<?= e($p['canonical_path']) ?>" placeholder="Canonical path" style="width:100%;padding:6px 8px;border:1px solid #E2DCD0;border-radius:6px;margin-bottom:6px;font-size:12px">
<input type="text" name="og_image" value="<?= e($p['og_image'] ?? '') ?>" placeholder="OG image path" style="width:100%;padding:6px 8px;border:1px solid #E2DCD0;border-radius:6px;font-size:12px">
</td>
<td style="min-width:170px">
<input type="text" name="robots_meta" value="<?= e($p['robots_meta']) ?>" style="width:100%;padding:6px 8px;border:1px solid #E2DCD0;border-radius:6px;margin-bottom:6px;font-size:12px">
<div style="display:flex;gap:8px;align-items:center;font-size:12px">
<label><input type="checkbox" name="sitemap_include" value="1"<?= (int) ($p['sitemap_include'] ?? 1) ? ' checked' : '' ?>> Sitemap</label>
<input type="number" step="0.1" min="0" max="1" name="sitemap_priority" value="<?= e((string) $p['sitemap_priority']) ?>" style="width:58px;padding:4px 6px;border:1px solid #E2DCD0;border-radius:6px">
</div>
</td>
<td><button type="submit" class="btn sm">Save</button></td>
</form>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
