<?php
declare(strict_types=1);

/**
 * Dynamic Contact Page (contact.html)
 */
$waNum = $settings['whatsapp_number'] ?? '91XXXXXXXXXX';
$contactWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI have a question about staying at ÉLAN.\n\nThanks!");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['public_csrf'])) {
    $_SESSION['public_csrf'] = bin2hex(random_bytes(32));
}
$publicCsrf = (string) $_SESSION['public_csrf'];

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#252124;background:#FFFFFF;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#641B32;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $contactWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#F6EFF1;margin-bottom:14px"><a href="index.html" style="color:#F6EFF1">Home</a> / Contact</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Write to <i>us</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#EAE0E3;max-width:600px">The quickest way to reach us is WhatsApp. A real person from our team will reply.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px">
<div style="background:#641B32;color:#FFFFFF;border-radius:14px;padding:32px"><div class="lbl" style="color:#EAE0E3">FASTEST</div><h2 class="serif" style="margin:8px 0 0;font-size:38px">WhatsApp</h2><p style="margin:8px 0 0;color:#EAE0E3"><?= e($settings['whatsapp_hours'] ?? '[+91 number] · replies [during reception hours]') ?></p><a class="pill" href="<?= e($contactWaHref) ?>" style="margin-top:20px;background:#FFFFFF;color:#641B32">Start a chat</a></div>
<div style="background:#FFFFFF;border:1px solid #E9E3E5;border-radius:14px;padding:32px"><div class="lbl">CALL</div><h2 class="serif" style="margin:8px 0 0;font-size:38px;color:#641B32"><?= e($settings['phone_display'] ?? '[Phone]') ?></h2><p style="margin:8px 0 0;color:#4A4348"><?= e($settings['phone_hours'] ?? '[Hours you answer calls]') ?></p></div>
<div style="background:#FFFFFF;border:1px solid #E9E3E5;border-radius:14px;padding:32px"><div class="lbl">EMAIL</div><h2 class="serif" style="margin:8px 0 0;font-size:32px;color:#641B32"><?= e($settings['email_address'] ?? '[Email]') ?></h2><p style="margin:8px 0 0;color:#4A4348">For group bookings, events and press.</p></div>
</div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="max-width:760px">
<div class="lbl">ENQUIRY FORM</div>
<h2 class="serif" style="margin:10px 0 0;font-size:44px;line-height:1.08;color:#641B32">Or leave us <i>a note</i></h2>
<p style="margin:12px 0 0;color:#4A4348">Prefer email or a call back? Share your dates and we will reply personally.</p>
<form id="elan-contact-form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;margin-top:24px">
<input type="hidden" name="_public_csrf" value="<?= e($publicCsrf) ?>">
<input type="text" name="website_hp" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#777177">Your Name *<input type="text" name="guest_name" required style="min-height:46px;border:1px solid #E9E3E5;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#252124"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#777177">Phone / WhatsApp<input type="tel" name="phone" style="min-height:46px;border:1px solid #E9E3E5;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#252124"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#777177">Email<input type="email" name="email" style="min-height:46px;border:1px solid #E9E3E5;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#252124"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#777177">Resort<select name="resort_id" style="min-height:46px;border:1px solid #E9E3E5;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#252124"><option value="">Either resort</option><?php foreach ($resorts as $r): ?><option value="<?= (int) ($r['id'] ?? 0) ?>"><?= e($r['name']) ?></option><?php endforeach; ?></select></label>
<label style="grid-column:1 / -1;display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#777177">Dates &amp; Message<textarea name="message" rows="3" style="border:1px solid #E9E3E5;border-radius:8px;background:#FFFFFF;padding:12px;font:inherit;color:#252124"></textarea></label>
<div style="grid-column:1 / -1;display:flex;align-items:center;gap:16px;flex-wrap:wrap">
<button type="submit" class="pill" style="background:#641B32;color:#FFFFFF;border:0">Send Enquiry</button>
<span id="elan-contact-status" aria-live="polite" style="font-size:14px;color:#641B32;font-weight:600"></span>
</div>
</form>
</div>
</section>
<script>
(function(){
  var f = document.getElementById('elan-contact-form'), st = document.getElementById('elan-contact-status');
  if (!f) return;
  f.addEventListener('submit', function(e){
    e.preventDefault(); st.textContent = 'Sending...';
    var fd = new FormData(f);
    fd.append('source', 'contact_form');
    fd.append('page_url', location.pathname);
    try { var ref = sessionStorage.getItem('elan_ref'); if (ref) fd.append('lead_source_ref', ref); } catch(err){}
    fetch('api/lead.php', { method: 'POST', body: fd })
      .then(function(r){ return r.json(); })
      .then(function(d){ if (d.ok) { st.textContent = d.message || 'Thank you! We will reply shortly.'; f.reset(); } else { st.textContent = d.error || 'Please try again.'; } })
      .catch(function(){ st.textContent = 'Could not send right now. Please message us on WhatsApp.'; });
  });
})();
</script>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 420px;min-width:0">
<div class="lbl">VISIT US</div><h2 class="serif" style="margin:10px 0 0;font-size:46px;line-height:1.08;color:#641B32">Finding <i>your way</i></h2>
<?php foreach ($resorts as $r): ?>
<div style="margin-top:20px"><div style="font-weight:700"><?= e($r['name']) ?></div><div style="color:#4A4348"><?= e($r['address'] ?? '[Full address]') ?>, <?= e($r['location_full'] ?? $r['location']) ?> <?= e($r['pin_code'] ?? '[PIN]') ?></div><a href="<?= e($r['google_maps_url'] ?: '#') ?>" style="font-size:14px;font-weight:700">Open in Google Maps</a></div>
<?php endforeach; ?>
<p style="margin:20px 0 0;color:#777177;font-size:15px;max-width:680px">[Check-in / check-out times]</p>
</div>
<div style="flex:1 1 420px;min-width:0"><div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:12px;background:#F2EFEC;color:#641B32;padding:12px;font-size:12px;box-sizing:border-box;background:#F2EFEC">Google Maps embed showing both resorts</div></div>
</div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#F2EFEC;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center"><div style="flex:1 1 420px;min-width:0"><h2 class="serif" style="margin:0px 0 0;font-size:36px;line-height:1.08;color:#641B32">Questions first?</h2><p style="margin:14px 0 0;color:#4A4348;font-size:16px;max-width:680px">Most answers are on our FAQ page — booking, safari, food, kids and getting here.</p></div><div style="flex:1 1 420px;min-width:0"><div style="display:flex;justify-content:flex-end"><a class="pill" href="faqs.html" style="border:1px solid #E9E3E5;color:#641B32">Read the FAQs</a></div></div></div>
</section>
<?php
$ctaVariant = 'inner';
$ctaWaHref = $contactWaHref;
$ctaWaDyn = false;
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
