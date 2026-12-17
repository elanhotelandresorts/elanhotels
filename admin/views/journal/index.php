<div class="card">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
<h2 class="serif" style="margin:0">Journal Articles</h2>
<a href="index.php?m=journal&amp;a=form" class="btn">+ New Article</a>
</div>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Publish / Schedule</th><th></th></tr></thead>
<tbody>
<?php foreach ($posts as $p): ?>
<tr>
<td><strong><?= e($p['title']) ?></strong><br><small style="color:#5B6670">/<?= e($p['slug']) ?>.html</small></td>
<td><span class="badge"><?= e($p['category']) ?></span></td>
<td><?= e($p['author_name']) ?></td>
<td><span class="badge <?= $p['status'] === 'published' ? 'ok' : 'warn' ?>"><?= e(ucfirst($p['status'])) ?></span></td>
<td style="white-space:nowrap"><?= e($p['scheduled_at'] ?: ($p['published_at'] ?: '—')) ?></td>
<td style="white-space:nowrap">
<a href="index.php?m=journal&amp;a=form&amp;id=<?= (int) $p['id'] ?>" class="btn sm">Edit</a>
<?php if ($p['status'] === 'published'): ?><a href="../<?= e($p['slug']) ?>.html" target="_blank" class="btn sm sec">View ↗</a><?php endif; ?>
<form method="post" action="index.php?m=journal" style="display:inline">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="delete">
<input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
<button type="submit" class="btn sm danger" data-confirm="Delete this article permanently?">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
