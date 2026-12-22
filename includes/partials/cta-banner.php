<?php
declare(strict_types=1);

/**
 * Shared dark navy WhatsApp CTA banner.
 * Optional: $ctaWaHref, $ctaWaDyn, $ctaVariant ('home'|'inner')
 */
$ctaVariant = $ctaVariant ?? 'inner';
$ctaPadding = ($ctaVariant === 'home') ? 'padding:64px' : 'padding:56px 64px';
$ctaH2Size = ($ctaVariant === 'home') ? '48px' : '44px';
$ctaHref = $ctaWaHref ?? wa_url(
    $settings['whatsapp_number'] ?? '91XXXXXXXXXX',
    "Hi ÉLAN team,\n\nI'm looking at a stay with you in Jawai.\nArriving: dates flexible\nWho's coming: 2 adults\n\nCould you share availability, room options and prices?\n\nThanks!"
);
$ctaDyn = !empty($ctaWaDyn);
?>
<section style="max-width:1400px;margin:20px auto 0;background:#641B32;color:#FFFFFF;border-radius:14px;<?= $ctaPadding ?>;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div><h2 class="serif" style="margin:0;font-size:<?= $ctaH2Size ?>;line-height:1.05">Your Jawai escape <i>begins here</i></h2>
<p style="margin:10px 0 0;color:#F6EFF1">Write to us on WhatsApp — dates, rooms, safaris, a birthday to remember. Someone from our team replies personally.</p></div>
<a class="pill" href="<?= e($ctaHref) ?>"<?= $ctaDyn ? ' data-wa-dyn' : '' ?> style="background:#FFFFFF;color:#641B32;min-height:54px;padding:0 32px;font-size:15px">Chat with us on WhatsApp</a>
</section>
