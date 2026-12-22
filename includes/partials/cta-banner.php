<?php
declare(strict_types=1);

/**
 * Shared restrained Warm-Stone CTA banner (replaces excessive solid burgundy block).
 * Optional: $ctaWaHref, $ctaWaDyn, $ctaVariant ('home'|'inner')
 */
$ctaVariant = $ctaVariant ?? 'inner';
$ctaPadding = ($ctaVariant === 'home') ? 'padding:64px' : 'padding:56px 64px';
$ctaH2Size = ($ctaVariant === 'home') ? '48px' : '44px';
$ctaHref = $ctaWaHref ?? wa_url(
    $settings['whatsapp_number'] ?? '917737759884',
    "Hi ÉLAN team,\n\nI'm looking at a stay with ÉLAN Hotels & Resorts.\nArriving: dates flexible\nWho's coming: 2 adults\n\nCould you share availability, room options and prices?\n\nThanks!"
);
$ctaDyn = !empty($ctaWaDyn);
?>
<section style="max-width:1400px;margin:20px auto 0;background:#F3EFE9;color:#262522;border:1px solid #E9E4DC;border-radius:14px;<?= $ctaPadding ?>;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div>
<div class="lbl" style="margin-bottom:8px">DIRECT HOSPITALITY DESK</div>
<h2 class="serif" style="margin:0;font-size:<?= $ctaH2Size ?>;line-height:1.05;color:#262522">Your ÉLAN escape <i>begins here</i></h2>
<p style="margin:10px 0 0;color:#4D4A45;max-width:600px">Write to us on WhatsApp or call our hospitality team — dates, suites, safaris, or private gatherings. A member of our team replies personally.</p>
</div>
<div style="display:flex;gap:10px;flex-wrap:wrap">
<a class="pill" href="<?= e($ctaHref) ?>"<?= $ctaDyn ? ' data-wa-dyn' : '' ?> style="background:#641B32;color:#FFFFFF;min-height:52px;padding:0 30px;font-size:15px">Enquire on WhatsApp</a>
<a class="pill" href="contact.html" style="border:1px solid #262522;color:#262522;background:#FFFFFF;min-height:52px;padding:0 26px;font-size:15px">Contact Us</a>
</div>
</section>
