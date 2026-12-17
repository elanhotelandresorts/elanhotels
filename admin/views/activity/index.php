<div class="card">
<h2 class="serif">Recent Administrative Activity</h2>
<form method="get" action="index.php" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:16px">
<input type="hidden" name="m" value="activity">
<input type="text" name="action" placeholder="Filter by action (e.g. login, resort_save)" value="<?= e($filterAction) ?>" style="padding:8px 12px;border:1px solid #E2DCD0;border-radius:8px;min-width:220px">
<input type="text" name="entity" placeholder="Entity (e.g. resort, page, lead)" value="<?= e($filterEntity) ?>" style="padding:8px 12px;border:1px solid #E2DCD0;border-radius:8px;min-width:180px">
<button type="submit" class="btn sm">Filter</button>
<a href="index.php?m=activity" class="btn sm sec">Reset</a>
</form>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Timestamp</th><th>User</th><th>Action</th><th>Entity</th><th>Summary</th><th>IP</th></tr></thead>
<tbody>
<?php foreach ($logs as $l): ?>
<tr>
<td style="white-space:nowrap"><?= e($l['created_at']) ?></td>
<td><strong><?= e($l['user_name']) ?></strong></td>
<td><span class="badge"><?= e($l['action']) ?></span></td>
<td><?= e(($l['entity_type'] ?? '') . ($l['entity_id'] ? ' #' . $l['entity_id'] : '')) ?></td>
<td><?= e($l['summary']) ?></td>
<td><?= e($l['ip_address'] ?? '') ?></td>
</tr>
<?php endforeach; ?>
<?php if ($logs === []): ?><tr><td colspan="6" style="color:#5B6670">No activity recorded yet.</td></tr><?php endif; ?>
</tbody>
</table>
</div>
</div>
