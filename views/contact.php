<?php
declare(strict_types=1);

/**
 * Dynamic Contact Page (contact.html)
 */
$waNum = $settings['whatsapp_number'] ?? '917737759884';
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
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $contactWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#FAF9F6;margin-bottom:14px"><a href="index.html" style="color:#FAF9F6">Home</a> / Contact</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Write to <i>us</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#DFD7CE;max-width:600px">The quickest way to reach us is WhatsApp. A real person from our team will reply.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div class="lbl">DIRECT PROPERTY DESKS</div>
<h2 class="serif" style="margin:10px 0 0;font-size:40px;color:#262522">Speak directly with <i>each resort</i></h2>
<p style="margin:10px 0 0;color:#4D4A45;max-width:660px">Every ÉLAN property has its own dedicated hospitality desk. Standard Check-in: <strong>1:00 PM</strong> · Check-out: <strong>11:00 AM</strong> (early check-in / late check-out subject to availability confirmation).</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;margin-top:28px">
<?php foreach ($resorts as $r):
    $rPhone = (string) ($r['phone'] ?? '+91 77377 59884');
    $rTel = preg_replace('/[^0-9+]/', '', $rPhone);
    $rWa = ResortRepository::whatsappDigits($r);
    $rWaHref = wa_url($rWa, "Hi {$r['name']} team,\n\nI'm enquiring about a stay at {$r['name']}.\n\nThanks!");
?>
<div style="background:#FAF9F6;border:1px solid #E9E4DC;border-radius:14px;padding:28px;display:flex;flex-direction:column">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;color:#641B32;text-transform:uppercase"><?= e($r['location']) ?>, Rajasthan</div>
<h3 class="serif" style="margin:6px 0 0;font-size:30px;color:#262522"><?= e($r['name']) ?></h3>
<div style="margin-top:10px;font-size:18px;font-weight:700"><a href="tel:<?= e($rTel) ?>" style="color:#262522;text-decoration:none"><?= e($rPhone) ?></a></div>
<p style="margin:6px 0 0;font-size:14px;color:#4D4A45;flex:1"><?= e($r['location_full'] ?? $r['location']) ?></p>
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px">
<a class="pill" href="<?= e($rWaHref) ?>" style="background:#641B32;color:#FFFFFF;min-height:40px;font-size:13px">WhatsApp</a>
<a class="pill" href="tel:<?= e($rTel) ?>" style="border:1px solid #262522;color:#262522;min-height:40px;font-size:13px">Call Desk</a>
</div>
</div>
<?php endforeach; ?>
</div>
<div style="margin-top:22px;padding-top:18px;border-top:1px solid #E9E4DC;display:flex;flex-wrap:wrap;justify-content:space-between;gap:14px;font-size:14px;color:#4D4A45">
<span>Corporate &amp; Group Email: <a href="mailto:<?= e($settings['email_address'] ?? 'contact@dsrgroup.org.in') ?>" style="font-weight:700"><?= e($settings['email_address'] ?? 'contact@dsrgroup.org.in') ?></a></span>
<a href="booking-policy.html" style="font-weight:700;color:#641B32">View Official Booking &amp; Cancellation Policy →</a>
</div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="max-width:760px">
<div class="lbl">ENQUIRY FORM</div>
<h2 class="serif" style="margin:10px 0 0;font-size:44px;line-height:1.08;color:#262522">Or leave us <i>a note</i></h2>
<p style="margin:12px 0 0;color:#4D4A45">Share your dates and preferred property and our team will reply personally. Standard Check-in: 1:00 PM · Check-out: 11:00 AM. Bookings are confirmed only upon advance payment — <a href="booking-policy.html">read our Booking Policy</a>.</p>
<form id="elan-contact-form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;margin-top:24px">
<input type="hidden" name="_public_csrf" value="<?= e($publicCsrf) ?>">
<input type="text" name="website_hp" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Your Name *<input type="text" name="guest_name" required style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#262522"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Phone / WhatsApp<input type="tel" name="phone" style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#262522"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Email<input type="email" name="email" style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#262522"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Resort<select name="resort_id" style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;color:#262522"><option value="">Either resort</option><?php foreach ($resorts as $r): ?><option value="<?= (int) ($r['id'] ?? 0) ?>"><?= e($r['name']) ?></option><?php endforeach; ?></select></label>
<label style="grid-column:1 / -1;display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Dates &amp; Message<textarea name="message" rows="3" style="border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF;padding:12px;font:inherit;color:#262522"></textarea></label>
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
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 420px;min-width:0">
<div class="lbl">VISIT US</div><h2 class="serif" style="margin:10px 0 0;font-size:46px;line-height:1.08;color:#262522">Finding <i>your way</i></h2>
<?php foreach ($resorts as $r): ?>
<div style="margin-top:20px;padding-top:16px;border-top:1px solid #E9E4DC"><div style="font-weight:700;color:#262522"><?= e($r['name']) ?></div><div style="color:#4D4A45;font-size:15px"><?= e($r['location_full'] ?? $r['location']) ?></div><?php if (!empty($r['phone'])): ?><div style="color:#76716A;font-size:14px;margin-top:2px">Phone: <?= e($r['phone']) ?></div><?php endif; ?><?php if (!empty($r['google_maps_url']) && $r['google_maps_url'] !== '#'): ?><a href="<?= e($r['google_maps_url']) ?>" target="_blank" rel="noopener noreferrer" style="font-size:14px;font-weight:700">Open in Google Maps ↗</a><?php endif; ?></div>
<?php endforeach; ?>
</div>
<div style="flex:1 1 420px;min-width:0"><div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:12px;background:#F3EFE9"><img src="assets/img/resorts/luxuria/hero-exterior-cottages.jpg" alt="ÉLAN Hospitality in Jawai, Rajasthan" loading="lazy" decoding="async"></div></div>
</div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#F3EFE9;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center"><div style="flex:1 1 420px;min-width:0"><h2 class="serif" style="margin:0px 0 0;font-size:36px;line-height:1.08;color:#262522">Questions first?</h2><p style="margin:14px 0 0;color:#4D4A45;font-size:16px;max-width:680px">Most answers are on our FAQ page — booking, safari, food, kids and getting here.</p></div><div style="flex:1 1 420px;min-width:0"><div style="display:flex;justify-content:flex-end"><a class="pill" href="faqs.html" style="border:1px solid #E9E4DC;color:#641B32">Read the FAQs</a></div></div></div>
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
