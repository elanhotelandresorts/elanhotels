<div class="card">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
<h2 class="serif" style="margin:0">Resorts Portfolio</h2>
<a href="index.php?m=resorts&amp;a=form" class="btn">+ Add Resort</a>
</div>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Resort</th><th>Location</th><th>Rooms</th><th>Photos</th><th>Brochure</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach ($resorts as $r): ?>
<tr>
<td><strong><?= e($r['name']) ?></strong><br><small style="color:#5B6670">/<?= e($r['slug']) ?>.html</small></td>
<td><?= e($r['location_full']) ?></td>
<td><?= (int) $r['rooms_total'] ?></td>
<td><?= (int) $r['photos_total'] ?></td>
<td><?= !empty($r['brochure_path']) ? '<span class="badge ok">PDF Ready</span>' : '<span class="badge warn">None</span>' ?></td>
<td><span class="badge <?= $r['status'] === 'active' ? 'ok' : 'warn' ?>"><?= e(ucfirst($r['status'])) ?></span></td>
<td style="white-space:nowrap">
<a href="index.php?m=resorts&amp;a=form&amp;id=<?= (int) $r['id'] ?>" class="btn sm">Edit</a>
<a href="index.php?m=media&amp;resort_id=<?= (int) $r['id'] ?>" class="btn sm sec">Gallery</a>
<a href="../<?= e($r['slug']) ?>.html" target="_blank" class="btn sm sec">View ↗</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
