<?php
declare(strict_types=1);

/**
 * Dynamic Contact Page (contact.html)
 */
$waNum = $settings['whatsapp_number'] ?? '91XXXXXXXXXX';
$contactWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI have a question about staying at ÉLAN.\n\nThanks!");

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#13222E;background:#F5F1EA;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#0E2A3D;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $contactWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#E4ECEF;margin-bottom:14px"><a href="index.html" style="color:#E4ECEF">Home</a> / Contact</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Write to <i>us</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#C9D6DC;max-width:600px">The quickest way to reach us is WhatsApp. A real person from our team will reply.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FCFAF6;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px">
<div style="background:#0E2A3D;color:#FFFFFF;border-radius:14px;padding:32px"><div class="lbl" style="color:#C9D6DC">FASTEST</div><h2 class="serif" style="margin:8px 0 0;font-size:38px">WhatsApp</h2><p style="margin:8px 0 0;color:#C9D6DC"><?= e($settings['whatsapp_hours'] ?? '[+91 number] · replies [during reception hours]') ?></p><a class="pill" href="<?= e($contactWaHref) ?>" style="margin-top:20px;background:#FFFFFF;color:#0E2A3D">Start a chat</a></div>
<div style="background:#FFFFFF;border:1px solid #E2DCD0;border-radius:14px;padding:32px"><div class="lbl">CALL</div><h2 class="serif" style="margin:8px 0 0;font-size:38px;color:#0E2A3D"><?= e($settings['phone_display'] ?? '[Phone]') ?></h2><p style="margin:8px 0 0;color:#3E4A53"><?= e($settings['phone_hours'] ?? '[Hours you answer calls]') ?></p></div>
<div style="background:#FFFFFF;border:1px solid #E2DCD0;border-radius:14px;padding:32px"><div class="lbl">EMAIL</div><h2 class="serif" style="margin:8px 0 0;font-size:32px;color:#0E2A3D"><?= e($settings['email_address'] ?? '[Email]') ?></h2><p style="margin:8px 0 0;color:#3E4A53">For group bookings, events and press.</p></div>
</div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FCFAF6;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 420px;min-width:0">
<div class="lbl">VISIT US</div><h2 class="serif" style="margin:10px 0 0;font-size:46px;line-height:1.08;color:#0E2A3D">Finding <i>your way</i></h2>
<?php foreach ($resorts as $r): ?>
<div style="margin-top:20px"><div style="font-weight:700"><?= e($r['name']) ?></div><div style="color:#3E4A53"><?= e($r['address'] ?? '[Full address]') ?>, <?= e($r['location_full'] ?? $r['location']) ?> <?= e($r['pin_code'] ?? '[PIN]') ?></div><a href="<?= e($r['google_maps_url'] ?: '#') ?>" style="font-size:14px;font-weight:700">Open in Google Maps</a></div>
<?php endforeach; ?>
<p style="margin:20px 0 0;color:#5B6670;font-size:15px;max-width:680px">[Check-in / check-out times]</p>
</div>
<div style="flex:1 1 420px;min-width:0"><div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:12px;background:#BCC8CC;color:#3A4A55;padding:12px;font-size:12px;box-sizing:border-box;background:#E8EEF0">Google Maps embed showing both resorts</div></div>
</div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#E8EEF0;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center"><div style="flex:1 1 420px;min-width:0"><h2 class="serif" style="margin:0px 0 0;font-size:36px;line-height:1.08;color:#0E2A3D">Questions first?</h2><p style="margin:14px 0 0;color:#3E4A53;font-size:16px;max-width:680px">Most answers are on our FAQ page — booking, safari, food, kids and getting here.</p></div><div style="flex:1 1 420px;min-width:0"><div style="display:flex;justify-content:flex-end"><a class="pill" href="faqs.html" style="border:1px solid #CFC7B8;color:#0E2A3D">Read the FAQs</a></div></div></div>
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
