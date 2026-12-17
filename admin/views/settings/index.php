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
<button type="submit" class="btn">Save Settings</button>
</div>
</form>
