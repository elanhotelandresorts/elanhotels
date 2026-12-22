<?php
$highlightsText = implode("\n", json_decode_array($resort['highlights_json'] ?? null, []));
$amenitiesText = implode("\n", json_decode_array($resort['amenities_json'] ?? null, []));
?>
<form method="post" action="index.php?m=resorts" enctype="multipart/form-data">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save_resort">
<input type="hidden" name="id" value="<?= (int) ($resort['id'] ?? 0) ?>">

<div class="card">
<h2 class="serif">Core Details &amp; Publishing</h2>
<div class="form-grid">
<div class="field"><label>Resort Name *</label><input id="r_name" type="text" name="name" value="<?= e($resort['name'] ?? '') ?>" required></div>
<div class="field"><label>URL Slug * (e.g. elan-luxuria)</label><input type="text" name="slug" data-slug-from="r_name" value="<?= e($resort['slug'] ?? '') ?>" required></div>
<div class="field"><label>Status</label><select name="status"><option value="active"<?= ($resort['status'] ?? 'active') === 'active' ? ' selected' : '' ?>>Published (Active)</option><option value="draft"<?= ($resort['status'] ?? '') === 'draft' ? ' selected' : '' ?>>Draft (Hidden)</option></select></div>
<div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="<?= (int) ($resort['sort_order'] ?? 1) ?>"></div>
</div>
<div class="form-grid">
<div class="field"><label>Hero Kicker</label><input type="text" name="hero_kicker" value="<?= e($resort['hero_kicker'] ?? 'your Jawai retreat') ?>"></div>
<div class="field"><label>Short Location</label><input type="text" name="location" value="<?= e($resort['location'] ?? 'Jawai') ?>"></div>
<div class="field"><label>Full Location</label><input type="text" name="location_full" value="<?= e($resort['location_full'] ?? 'Jawai, Rajasthan') ?>"></div>
<div class="field"><label>Rate Label</label><input type="text" name="rate_label" value="<?= e($resort['rate_label'] ?? 'On request') ?>"></div>
</div>
<div class="field"><label>Main Headline (italic &lt;i&gt; allowed)</label><input type="text" name="headline" value="<?= e($resort['headline'] ?? '') ?>"></div>
<div class="field"><label>Short Description (Cards &amp; Listings)</label><textarea name="short_description"><?= e($resort['short_description'] ?? '') ?></textarea></div>
<div class="field"><label>Full Overview</label><textarea name="overview"><?= e($resort['overview'] ?? '') ?></textarea></div>
<div class="form-grid">
<div class="field"><label>Room Count Badge</label><input type="text" name="room_count_label" value="<?= e($resort['room_count_label'] ?? '[n] rooms') ?>"></div>
<div class="field"><label>Max Guests Badge</label><input type="text" name="max_guests_label" value="<?= e($resort['max_guests_label'] ?? 'Up to [n] guests') ?>"></div>
<div class="field"><label>Safari Badge</label><input type="text" name="safari_badge_label" value="<?= e($resort['safari_badge_label'] ?? 'Leopard safari') ?>"></div>
</div>
<div class="form-grid">
<div class="field"><label>Highlights (one per line)</label><textarea name="highlights_text"><?= e($highlightsText) ?></textarea></div>
<div class="field"><label>Amenities (one per line)</label><textarea name="amenities_text"><?= e($amenitiesText) ?></textarea></div>
</div>
</div>

<div class="card">
<h2 class="serif">Location, Contact, Media &amp; Brochure</h2>
<div class="form-grid">
<div class="field"><label>Street Address</label><input type="text" name="address" value="<?= e($resort['address'] ?? '') ?>"></div>
<div class="field"><label>PIN Code</label><input type="text" name="pin_code" value="<?= e($resort['pin_code'] ?? '') ?>"></div>
<div class="field"><label>Phone (Property Dedicated)</label><input type="text" name="phone" value="<?= e($resort['phone'] ?? '') ?>"></div>
<div class="field"><label>Check-in Time</label><input type="text" name="check_in_time" value="<?= e($resort['check_in_time'] ?? '1:00 PM') ?>"></div>
<div class="field"><label>Check-out Time</label><input type="text" name="check_out_time" value="<?= e($resort['check_out_time'] ?? '11:00 AM') ?>"></div>
<div class="field"><label>Price Range (Schema)</label><input type="text" name="price_range" value="<?= e($resort['price_range'] ?? '') ?>"></div>
</div>
<div class="field"><label>Directions Summary</label><input type="text" name="directions_summary" value="<?= e($resort['directions_summary'] ?? '') ?>"></div>
<div class="form-grid">
<div class="field"><label>Google Maps Link</label><input type="text" name="google_maps_url" value="<?= e($resort['google_maps_url'] ?? '') ?>"></div>
<div class="field"><label>Google Maps Embed URL</label><input type="text" name="google_maps_embed" value="<?= e($resort['google_maps_embed'] ?? '') ?>"></div>
</div>
<div class="form-grid">
<div class="field"><label>Cover Image Path</label><input type="text" name="cover_image" value="<?= e($resort['cover_image'] ?? '') ?>"></div>
<div class="field"><label>Or Upload New Cover Image (JPG/PNG/WEBP ≤ 5 MB)</label><input type="file" name="cover_upload" accept="image/jpeg,image/png,image/webp"></div>
<div class="field"><label>Header Logo Path</label><input type="text" name="logo_path" value="<?= e($resort['logo_path'] ?? 'assets/elan-logo-white.png') ?>"></div>
</div>
<div class="form-grid">
<div class="field"><label>Brochure Title</label><input type="text" name="brochure_title" value="<?= e($brochure['title'] ?? (($resort['name'] ?? 'Resort') . ' brochure')) ?>"></div>
<div class="field"><label>Upload / Replace PDF Brochure (≤ 10 MB) <?= !empty($brochure['file_path']) ? '— Current: ' . e(basename($brochure['file_path'])) : '' ?></label><input type="file" name="brochure_upload" accept="application/pdf"></div>
</div>
<div class="field"><label>Custom WhatsApp Booking Message (optional)</label><textarea name="whatsapp_message"><?= e($resort['whatsapp_message'] ?? '') ?></textarea></div>
<div class="field"><label>Property-Specific Booking &amp; Cancellation Policy (optional; leave blank if awaiting confirmation)</label><textarea name="cancellation_policy" rows="5"><?= e($resort['cancellation_policy'] ?? '') ?></textarea></div>
</div>

<div class="card">
<h2 class="serif">Resort SEO Metadata</h2>
<div class="form-grid">
<div class="field"><label>Meta Title</label><input type="text" name="meta_title" value="<?= e($resort['meta_title'] ?? '') ?>"></div>
<div class="field"><label>Open Graph Image Path</label><input type="text" name="og_image" value="<?= e($resort['og_image'] ?? '') ?>"></div>
</div>
<div class="field"><label>Meta Description</label><textarea name="meta_description"><?= e($resort['meta_description'] ?? '') ?></textarea></div>
<div style="display:flex;gap:10px"><button type="submit" class="btn">Save Resort</button><a href="index.php?m=resorts" class="btn sec">Back to Resorts</a></div>
</div>
</form>

<?php if ($resort): ?>
<div class="card" id="rooms">
<h2 class="serif">Rooms &amp; Accommodation at <?= e($resort['name']) ?></h2>
<div class="tbl-wrap" style="margin-bottom:20px">
<table class="tbl">
<thead><tr><th>Room Name &amp; Description</th><th>Size / Occupancy / Pricing</th><th>Availability</th><th>Image</th><th></th></tr></thead>
<tbody>
<?php foreach ($rooms as $rm): ?>
<tr>
<form method="post" action="index.php?m=resorts" enctype="multipart/form-data">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save_room">
<input type="hidden" name="resort_id" value="<?= (int) $resort['id'] ?>">
<input type="hidden" name="room_id" value="<?= (int) ($rm['id'] ?? 0) ?>">
<input type="hidden" name="image_path" value="<?= e($rm['image_path'] ?? '') ?>">
<input type="hidden" name="sort_order" value="<?= (int) ($rm['sort_order'] ?? 1) ?>">
<td style="min-width:200px">
<input type="text" name="name" value="<?= e($rm['name']) ?>" required style="width:100%;padding:6px 8px;border:1px solid #E9E3E5;border-radius:6px;margin-bottom:4px;font-weight:600">
<input type="text" name="description" value="<?= e($rm['description'] ?? '') ?>" placeholder="Short description" style="width:100%;padding:5px 8px;border:1px solid #E9E3E5;border-radius:6px;font-size:12px">
</td>
<td style="min-width:200px">
<input type="text" name="size_label" value="<?= e($rm['size_label'] ?? '') ?>" placeholder="Size (e.g. 520 sq ft)" style="width:100%;padding:5px 8px;border:1px solid #E9E3E5;border-radius:6px;margin-bottom:4px;font-size:12px">
<input type="text" name="occupancy_label" value="<?= e($rm['occupancy_label'] ?? '') ?>" placeholder="Occupancy (e.g. Sleeps 2)" style="width:100%;padding:5px 8px;border:1px solid #E9E3E5;border-radius:6px;margin-bottom:4px;font-size:12px">
<input type="text" name="rate_label" value="<?= e($rm['rate_label'] ?? '') ?>" placeholder="Pricing (e.g. From ₹18,000/night)" style="width:100%;padding:5px 8px;border:1px solid #E9E3E5;border-radius:6px;font-size:12px">
</td>
<td><label style="font-size:12px"><input type="checkbox" name="is_active" value="1"<?= (int) ($rm['is_active'] ?? 1) ? ' checked' : '' ?>> Available</label></td>
<td>
<?= !empty($rm['image_path']) ? '<img src="../' . e($rm['image_path']) . '" style="height:44px;border-radius:6px;display:block;margin-bottom:4px">' : '' ?>
<input type="file" name="room_image" accept="image/jpeg,image/png,image/webp" style="font-size:11px;width:130px">
</td>
<td style="white-space:nowrap">
<button type="submit" class="btn sm">Save</button>
</form>
<form method="post" action="index.php?m=resorts" style="display:inline">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="delete_room">
<input type="hidden" name="resort_id" value="<?= (int) $resort['id'] ?>">
<input type="hidden" name="room_id" value="<?= (int) ($rm['id'] ?? 0) ?>">
<button type="submit" class="btn sm danger" data-confirm="Remove this room category?">Remove</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<h3 style="margin:0 0 10px;font-size:16px">Add Room Category</h3>
<form method="post" action="index.php?m=resorts" enctype="multipart/form-data">
<?= Auth::csrfField() ?>
<input type="hidden" name="op" value="save_room">
<input type="hidden" name="resort_id" value="<?= (int) $resort['id'] ?>">
<input type="hidden" name="is_active" value="1">
<div class="form-grid">
<div class="field"><label>Room Category Name *</label><input type="text" name="name" required></div>
<div class="field"><label>Size Label (e.g. 520 sq ft)</label><input type="text" name="size_label"></div>
<div class="field"><label>Occupancy (e.g. Sleeps 2–3)</label><input type="text" name="occupancy_label"></div>
<div class="field"><label>Pricing Label (e.g. From ₹18,000 / night)</label><input type="text" name="rate_label"></div>
<div class="field"><label>Short Description</label><input type="text" name="description"></div>
<div class="field"><label>Room Photo (JPG/PNG/WEBP)</label><input type="file" name="room_image" accept="image/jpeg,image/png,image/webp"></div>
</div>
<button type="submit" class="btn sm">+ Add Room</button>
</form>
</div>
<?php endif; ?>
