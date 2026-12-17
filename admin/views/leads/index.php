<div class="card">
<h2 class="serif">Enquiries &amp; Leads CRM (<?= count($leads) ?>)</h2>
<form method="get" action="index.php" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:16px">
<input type="hidden" name="m" value="leads">
<input type="text" name="q" placeholder="Search name, email, phone..." value="<?= e($filters['q']) ?>" style="padding:8px 12px;border:1px solid #E2DCD0;border-radius:8px;min-width:210px">
<select name="status" style="padding:8px 10px;border:1px solid #E2DCD0;border-radius:8px">
<option value="">All Statuses</option>
<?php foreach (LeadRepository::STATUSES as $st): ?><option value="<?= e($st) ?>"<?= $filters['status'] === $st ? ' selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?>
</select>
<select name="source" style="padding:8px 10px;border:1px solid #E2DCD0;border-radius:8px">
<option value="">All Sources</option>
<?php foreach (LeadRepository::SOURCES as $src): ?><option value="<?= e($src) ?>"<?= $filters['source'] === $src ? ' selected' : '' ?>><?= e($src) ?></option><?php endforeach; ?>
</select>
<select name="resort_id" style="padding:8px 10px;border:1px solid #E2DCD0;border-radius:8px">
<option value="0">All Resorts</option>
<?php foreach ($resorts as $r): ?><option value="<?= (int) $r['id'] ?>"<?= $filters['resort_id'] === (int) $r['id'] ? ' selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach; ?>
</select>
<button type="submit" class="btn sm">Filter</button>
<a href="index.php?m=leads" class="btn sm sec">Reset</a>
</form>

<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>#</th><th>Guest</th><th>Contact</th><th>Resort</th><th>Source</th><th>Status</th><th>Follow-up</th><th>Assigned</th><th>Created</th><th></th></tr></thead>
<tbody>
<?php foreach ($leads as $l): ?>
<tr>
<td>#<?= (int) $l['id'] ?></td>
<td><strong><?= e($l['guest_name'] ?: 'WhatsApp Visitor') ?></strong></td>
<td><?= e($l['phone'] ?: '—') ?><br><small style="color:#5B6670"><?= e($l['email'] ?: '') ?></small></td>
<td><?= e($l['resort_name'] ?: 'General') ?></td>
<td><span class="badge"><?= e($l['source']) ?></span></td>
<td><span class="badge <?= $l['status'] === 'New' ? 'warn' : ($l['status'] === 'Converted' ? 'ok' : ($l['status'] === 'Lost' ? 'err' : '')) ?>"><?= e($l['status']) ?></span></td>
<td style="white-space:nowrap"><?= e($l['follow_up_date'] ?: '—') ?></td>
<td><?= e($l['assigned_name'] ?: 'Unassigned') ?></td>
<td style="white-space:nowrap"><?= e($l['created_at']) ?></td>
<td><a href="index.php?m=leads&amp;a=view&amp;id=<?= (int) $l['id'] ?>" class="btn sm">Manage</a></td>
</tr>
<?php endforeach; ?>
<?php if ($leads === []): ?><tr><td colspan="10" style="color:#5B6670">No leads match the current filters.</td></tr><?php endif; ?>
</tbody>
</table>
</div>
</div>
