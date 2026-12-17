<div class="card">
<h2 class="serif">All Website Pages (25+ Routes)</h2>
<p style="margin:0 0 16px;color:#5B6670;font-size:14px">Original URLs and luxury frontend layouts are preserved automatically. Edit headings, descriptions, banners, CMS content blocks, or SEO metadata below.</p>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Page</th><th>URL</th><th>Type</th><th>Sitemap</th><th>Status</th><th>Updated</th><th></th></tr></thead>
<tbody>
<?php foreach ($pages as $p): ?>
<tr>
<td><strong><?= e($p['title']) ?></strong></td>
<td><code><?= e($p['canonical_path']) ?></code></td>
<td><span class="badge"><?= e($p['template_type']) ?></span></td>
<td><?= (int) ($p['sitemap_include'] ?? 1) ? '<span class="badge ok">Included</span>' : '<span class="badge">Excluded</span>' ?></td>
<td><span class="badge <?= (int) $p['is_published'] ? 'ok' : 'warn' ?>"><?= (int) $p['is_published'] ? 'Published' : 'Unpublished' ?></span></td>
<td style="white-space:nowrap"><?= e($p['updated_at']) ?></td>
<td style="white-space:nowrap">
<a href="index.php?m=pages&amp;a=form&amp;id=<?= (int) $p['id'] ?>" class="btn sm">Edit</a>
<a href="../<?= e(ltrim($p['canonical_path'], '/')) ?>" target="_blank" class="btn sm sec">View ↗</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
