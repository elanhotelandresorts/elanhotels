<form method="post" action="index.php?m=settings">
<?= Auth::csrfField() ?>
<div class="card">
<h2 class="serif">Global Contact &amp; WhatsApp Booking Settings</h2>
<div class="form-grid">
<div class="field"><label>WhatsApp Number (country code + digits, e.g. 9198XXXXXXXX)</label><input type="text" name="whatsapp_number" value="<?= e($settings['whatsapp_number'] ?? '') ?>"></div>
<div class="field"><label>WhatsApp Hours Label</label><input type="text" name="whatsapp_hours" value="<?= e($settings['whatsapp_hours'] ?? '') ?>"></div>
<div class="field"><label>Phone Display</label><input type="text" name="phone_display" value="<?= e($settings['phone_display'] ?? '') ?>"></div>
<div class="field"><label>Phone Hours</label><input type="text" name="phone_hours" value="<?= e($settings['phone_hours'] ?? '') ?>"></div>
<div class="field"><label>Email Address</label><input type="text" name="email_address" value="<?= e($settings['email_address'] ?? '') ?>"></div>
<div class="field"><label>Footer Address</label><input type="text" name="footer_address" value="<?= e($settings['footer_address'] ?? '') ?>"></div>
<div class="field"><label>Google Reviews URL</label><input type="text" name="google_reviews_url" value="<?= e($settings['google_reviews_url'] ?? '') ?>"></div>
<div class="field"><label>Copyright Year</label><input type="text" name="copyright_year" value="<?= e($settings['copyright_year'] ?? '2026') ?>"></div>
</div>
</div>

<div class="card">
<h2 class="serif">Marketing &amp; Analytics Tracking IDs</h2>
<p style="margin:0 0 14px;color:#5B6670;font-size:14px">Served dynamically to <code>assets/data/site-settings.php</code>. Leave empty to keep a tool switched off.</p>
<div class="form-grid">
<div class="field"><label>Google Tag Manager (GTM-...)</label><input type="text" name="gtm_id" value="<?= e($settings['gtm_id'] ?? '') ?>"></div>
<div class="field"><label>GA4 Measurement ID (G-...)</label><input type="text" name="ga4_id" value="<?= e($settings['ga4_id'] ?? '') ?>"></div>
<div class="field"><label>Google Ads ID (AW-...)</label><input type="text" name="google_ads_id" value="<?= e($settings['google_ads_id'] ?? '') ?>"></div>
<div class="field"><label>Google Ads Lead Label</label><input type="text" name="google_ads_lead_label" value="<?= e($settings['google_ads_lead_label'] ?? '') ?>"></div>
<div class="field"><label>Meta Pixel ID</label><input type="text" name="meta_pixel_id" value="<?= e($settings['meta_pixel_id'] ?? '') ?>"></div>
<div class="field"><label>Microsoft Clarity ID</label><input type="text" name="clarity_id" value="<?= e($settings['clarity_id'] ?? '') ?>"></div>
</div>
<label style="display:block;margin-bottom:16px"><input type="checkbox" name="consent_banner" value="1"<?= ($settings['consent_banner'] ?? '1') === '1' ? ' checked' : '' ?>> Show Google Consent Mode v2 Cookie Banner</label>
</div>

<div class="card">
<h2 class="serif">Homepage — Owner's Note / Founder's Message</h2>
<p style="margin:0 0 14px;color:#5B6670;font-size:14px">Remains hidden on the public homepage until management fills in approved text and checks <strong>Publish Owner's Note</strong>.</p>
<label style="display:block;margin-bottom:14px"><input type="checkbox" name="owner_note_published" value="1"<?= ($settings['owner_note_published'] ?? '0') === '1' ? ' checked' : '' ?>> <strong>Publish Owner's Note on Homepage</strong></label>
<div class="form-grid">
<div class="field"><label>Eyebrow Label</label><input type="text" name="owner_note_eyebrow" value="<?= e($settings['owner_note_eyebrow'] ?? 'A NOTE FROM US') ?>"></div>
<div class="field"><label>Heading</label><input type="text" name="owner_note_heading" value="<?= e($settings['owner_note_heading'] ?? 'A Message From the Heart of ÉLAN') ?>"></div>
<div class="field"><label>Owner / Founder Name</label><input type="text" name="owner_note_name" value="<?= e($settings['owner_note_name'] ?? '') ?>"></div>
<div class="field"><label>Official Designation</label><input type="text" name="owner_note_designation" value="<?= e($settings['owner_note_designation'] ?? '') ?>"></div>
<div class="field" style="grid-column:1 / -1"><label>Owner / Resort Photograph Path (e.g. uploads/... or assets/img/...)</label><input type="text" name="owner_note_photo" value="<?= e($settings['owner_note_photo'] ?? '') ?>"></div>
<div class="field" style="grid-column:1 / -1"><label>Featured Quotation (Cormorant Garamond)</label><textarea name="owner_note_quote" rows="2"><?= e($settings['owner_note_quote'] ?? '') ?></textarea></div>
<div class="field" style="grid-column:1 / -1"><label>Personal Message</label><textarea name="owner_note_message" rows="3"><?= e($settings['owner_note_message'] ?? '') ?></textarea></div>
<div class="field" style="grid-column:1 / -1"><label>Supporting Personal Detail</label><textarea name="owner_note_supporting" rows="2"><?= e($settings['owner_note_supporting'] ?? '') ?></textarea></div>
</div>
</div>

<div class="card">
<h2 class="serif">Homepage — "Moments at ÉLAN" Video Showcase</h2>
<p style="margin:0 0 14px;color:#5B6670;font-size:14px">Optional JSON array of 9:16 vertical videos. Leave empty to use the editorial preview in <code>config/moments.php</code>. Each item supports: <code>property</code>, <code>title</code>, <code>caption</code>, <code>poster</code>, <code>video_url</code> (direct MP4/WebM), and <code>external_url</code> (Instagram Reel link).</p>
<div class="field"><label>Videos JSON Array</label><textarea name="moments_videos_json" rows="6" placeholder='[{"property":"ÉLAN Luxuria · Jawai","title":"Morning by the Pool","caption":"...","poster":"assets/img/resorts/luxuria/poolside-breakfast-view.jpg","video_url":"https://.../reel.mp4","external_url":"https://www.instagram.com/reel/..."}]'><?= e($settings['moments_videos_json'] ?? '') ?></textarea></div>
<button type="submit" class="btn">Save All Settings</button>
</div>
</form>
