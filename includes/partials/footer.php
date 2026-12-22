<?php
declare(strict_types=1);

/**
 * Shared footer partial — Warm White, Charcoal & Restrained Burgundy Identity.
 */
$footerVariant = $footerVariant ?? 'inner';
$footerAddress = $footerAddress ?? ($settings['footer_address'] ?? 'Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126');
$footerPhone = $footerPhone ?? '';
$footerResortName = $footerResortName ?? '';
$copyrightYear = $settings['copyright_year'] ?? date('Y');
$instagramUrl = $settings['instagram_url'] ?? '#';
$maxW = ($footerVariant === 'resort') ? '1392px' : '1400px';
$pad = ($footerVariant === 'resort') ? '36px 56px 24px' : '44px 64px 24px';
?>
<footer style="max-width:<?= $maxW ?>;margin:24px auto 0;padding:<?= $pad ?>;border-top:1px solid #E9E4DC;box-sizing:border-box;font-size:14px;color:#76716A">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:24px">
<a href="index.html" aria-label="ÉLAN home"><img src="assets/elan-logo-navy.png" alt="ÉLAN by DSR Hotels & Group" style="height:44px;width:auto;display:block"></a>
<div style="display:flex;flex-wrap:wrap;gap:20px">
<a href="resorts.html" style="color:#4D4A45;text-decoration:none">Our Resorts</a>
<a href="elan-luxuria.html" style="color:#4D4A45;text-decoration:none">ÉLAN Luxuria</a>
<a href="elan-vanya.html" style="color:#4D4A45;text-decoration:none">ÉLAN Vanya</a>
<a href="elan-kadambagh.html" style="color:#4D4A45;text-decoration:none">ÉLAN Kadambagh</a>
<a href="experiences.html" style="color:#4D4A45;text-decoration:none">Experiences</a>
<a href="journal.html" style="color:#4D4A45;text-decoration:none">Journal</a>
<a href="dsr-group.html" style="color:#4D4A45;text-decoration:none">DSR Hotels &amp; Group</a>
<a href="investors.html" style="color:#4D4A45;text-decoration:none">Investor Relations</a>
<a href="contact.html" style="color:#4D4A45;text-decoration:none">Contact</a>
</div>
</div>
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:16px;margin-top:24px;padding-top:18px;border-top:1px solid #E9E4DC">
<span><?php if ($footerResortName !== '' && $footerPhone !== ''): ?><strong><?= e($footerResortName) ?></strong> · <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $footerPhone)) ?>" style="color:#641B32;font-weight:700"><?= e($footerPhone) ?></a> · <?php endif; ?><?= e($footerAddress) ?> · © <?= e($copyrightYear) ?> ÉLAN by <a href="dsr-group.html" style="color:#641B32">DSR Hotels &amp; Group</a></span>
<div style="display:flex;flex-wrap:wrap;gap:18px">
<a href="gallery.html" style="color:#4D4A45">Gallery</a>
<a href="faqs.html" style="color:#4D4A45">FAQs</a>
<a href="booking-policy.html" style="color:#4D4A45">Booking Policy</a>
<a href="privacy-policy.html" style="color:#4D4A45">Privacy</a>
<a href="terms-and-conditions.html" style="color:#4D4A45">Terms</a>
<?php if ($instagramUrl !== '' && $instagramUrl !== '#'): ?><a href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener noreferrer" style="color:#4D4A45">Instagram</a><?php endif; ?>
</div>
</div>
</footer>
