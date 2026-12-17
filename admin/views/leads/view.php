<div class="grid-2">
<div class="card">
<h2 class="serif">Lead #<?= (int) $lead['id'] ?> Details</h2>
<table class="tbl">
<tr><th>Guest Name</th><td><strong><?= e($lead['guest_name'] ?: 'WhatsApp Visitor') ?></strong></td></tr>
<tr><th>Phone</th><td><?= e($lead['phone'] ?: '—') ?></td></tr>
<tr><th>Email</th><td><?= e($lead['email'] ?: '—') ?></td></tr>
<tr><th>Resort</th><td><?= e($lead['resort_name'] ?: 'General / Either resort') ?></td></tr>
<tr><th>Source</th><td><span class="badge"><?= e($lead['source']) ?></span></td></tr>
<tr><th>Dates</th><td><?= e(($lead['check_in'] ?: 'Flexible') . ' → ' . ($lead['check_out'] ?: 'Flexible')) ?></td></tr>
<tr><th>Guests / Rooms</th><td><?= e(trim(($lead['guests_label'] ?? '') . ' · ' . ($lead['rooms_label'] ?? ''), ' ·')) ?: '—' ?></td></tr>
<tr><th>Attribution Ref</th><td><?= e($lead['lead_source_ref'] ?: 'Direct') ?></td></tr>
<tr><th>Page URL</th><td><?= e($lead['page_url'] ?: '—') ?></td></tr>
<tr><th>Message</th><td><?= nl2br(e($lead['message'] ?: '—')) ?></td></tr>
<tr><th>Created / Updated</th><td><?= e($lead['created_at']) ?> / <?= e($lead['updated_at']) ?></td></tr>
</table>
<p style="margin-top:16px"><a href="index.php?m=leads" class="btn sm sec">← Back to Leads</a></p>
</div>

<div>
<div class="card">
<h2 class="serif">Status, Assignment &amp; Follow-up</h2>
<form method="post" action="index.php?m=leads">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="update_workflow">
<input type="hidden" name="id" value="<?= (int) $lead['id'] ?>">
<div class="field"><label>Lead Status</label><select name="status">
<?php foreach (LeadRepository::STATUSES as $st): ?><option value="<?= e($st) ?>"<?= $lead['status'] === $st ? ' selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?>
</select></div>
<div class="field"><label>Assigned Team Member</label><select name="assigned_to">
<option value="0">Unassigned</option>
<?php foreach ($team as $tm): ?><option value="<?= (int) $tm['id'] ?>"<?= (int) ($lead['assigned_to'] ?? 0) === (int) $tm['id'] ? ' selected' : '' ?>><?= e($tm['name']) ?> (<?= e($tm['email']) ?>)</option><?php endforeach; ?>
</select></div>
<div class="field"><label>Next Follow-up Date</label><input type="date" name="follow_up_date" value="<?= e($lead['follow_up_date'] ?? '') ?>"></div>
<button type="submit" class="btn">Update Lead</button>
</form>
</div>

<div class="card">
<h2 class="serif">Internal Notes (<?= count($notes) ?>)</h2>
<form method="post" action="index.php?m=leads" style="margin-bottom:16px">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="add_note">
<input type="hidden" name="id" value="<?= (int) $lead['id'] ?>">
<div class="field"><label>Add Note</label><textarea name="note" rows="3" placeholder="Call summary, quote sent, special requests..." required></textarea></div>
<button type="submit" class="btn sm">Add Note</button>
</form>
<?php foreach ($notes as $n): ?>
<div style="border-top:1px solid #E2DCD0;padding:12px 0">
<div style="font-size:12px;color:#5B6670"><strong><?= e($n['user_name']) ?></strong> · <?= e($n['created_at']) ?></div>
<div style="margin-top:4px"><?= nl2br(e($n['note'])) ?></div>
</div>
<?php endforeach; ?>
</div>
</div>
</div>
