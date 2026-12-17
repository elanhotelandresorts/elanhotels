<div class="kpi-grid">
<div class="kpi"><small>Total Enquiries</small><strong><?= (int) $leadStats['total'] ?></strong></div>
<div class="kpi"><small>New Enquiries</small><strong><?= (int) $leadStats['new'] ?></strong></div>
<div class="kpi"><small>Contact Requests</small><strong><?= (int) $leadStats['contact_requests'] ?></strong></div>
<div class="kpi"><small>Published Articles</small><strong><?= (int) $journalCounts['published'] ?></strong></div>
<div class="kpi"><small>Draft Articles</small><strong><?= (int) $journalCounts['draft'] ?></strong></div>
</div>

<div class="grid-2">
<div class="card">
<h2 class="serif">Resort-wise Leads</h2>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Resort</th><th>Leads</th></tr></thead>
<tbody>
<?php foreach ($leadStats['by_resort'] as $row): ?>
<tr><td><?= e($row['resort_name']) ?></td><td><strong><?= (int) $row['lead_count'] ?></strong></td></tr>
<?php endforeach; ?>
<?php if ($leadStats['by_resort'] === []): ?><tr><td colspan="2" style="color:#5B6670">No enquiries recorded yet.</td></tr><?php endif; ?>
</tbody>
</table>
</div>
</div>

<div class="card">
<h2 class="serif">Recent Content Updates</h2>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Page</th><th>Status</th><th>Updated</th></tr></thead>
<tbody>
<?php foreach ($recentPages as $p): ?>
<tr>
<td><strong><?= e($p['title']) ?></strong> <span style="color:#5B6670;font-size:12px">/<?= e($p['slug']) ?></span></td>
<td><span class="badge <?= (int) $p['is_published'] ? 'ok' : 'warn' ?>"><?= (int) $p['is_published'] ? 'Published' : 'Draft' ?></span></td>
<td style="white-space:nowrap"><?= e($p['updated_at']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div>

<div class="grid-2">
<div class="card">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
<h2 class="serif" style="margin:0">Recent Enquiries</h2>
<?php if (Auth::can('leads.manage')): ?><a href="index.php?m=leads" class="btn sm sec">Open CRM</a><?php endif; ?>
</div>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>Guest / Ref</th><th>Resort</th><th>Source</th><th>Status</th><th>Date</th></tr></thead>
<tbody>
<?php foreach ($leadStats['recent'] as $l): ?>
<tr>
<td><strong><?= e($l['guest_name'] ?: ($l['phone'] ?: 'WhatsApp Visitor')) ?></strong></td>
<td><?= e($l['resort_name'] ?: 'General') ?></td>
<td><span class="badge"><?= e($l['source']) ?></span></td>
<td><span class="badge <?= $l['status'] === 'New' ? 'warn' : ($l['status'] === 'Converted' ? 'ok' : '') ?>"><?= e($l['status']) ?></span></td>
<td style="white-space:nowrap"><?= e($l['created_at']) ?></td>
</tr>
<?php endforeach; ?>
<?php if ($leadStats['recent'] === []): ?><tr><td colspan="5" style="color:#5B6670">No enquiries yet.</td></tr><?php endif; ?>
</tbody>
</table>
</div>
</div>

<div class="card">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
<h2 class="serif" style="margin:0">Recent Admin Activity</h2>
<?php if (Auth::can('audit.view')): ?><a href="index.php?m=activity" class="btn sm sec">Full Log</a><?php endif; ?>
</div>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th>User</th><th>Action</th><th>Summary</th><th>Time</th></tr></thead>
<tbody>
<?php foreach ($recentActivity as $a): ?>
<tr>
<td><strong><?= e($a['user_name']) ?></strong></td>
<td><span class="badge"><?= e($a['action']) ?></span></td>
<td><?= e($a['summary']) ?></td>
<td style="white-space:nowrap"><?= e($a['created_at']) ?></td>
</tr>
<?php endforeach; ?>
<?php if ($recentActivity === []): ?><tr><td colspan="4" style="color:#5B6670">No admin activity logged yet.</td></tr><?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
