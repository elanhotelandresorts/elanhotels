<?php
declare(strict_types=1);

/**
 * Shared footer partial — Burgundy & White Luxury Identity (supports 'home', 'resort', 'inner').
 */
$footerVariant = $footerVariant ?? 'inner';
$footerAddress = $settings['footer_address'] ?? '[Address], Jawai, Rajasthan';
$copyrightYear = $settings['copyright_year'] ?? date('Y');
$instagramUrl = $settings['instagram_url'] ?? '#';
?>
<?php if ($footerVariant === 'home'): ?>
<footer style="max-width:1400px;margin:24px auto 0;padding:40px 64px 24px;border-top:1px solid #E9E3E5;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:24px;font-size:14px;color:#777177">
<img src="assets/elan-logo-navy.png" alt="ÉLAN by DSR Hotels & Group" style="height:46px;width:auto;display:block">
<div style="display:flex;flex-wrap:wrap;gap:22px"><a href="gallery.html" style="color:#4A4348">Gallery</a><a href="contact.html" style="color:#4A4348">Contact</a><a href="privacy-policy.html" style="color:#4A4348">Privacy</a><a href="terms-and-conditions.html" style="color:#4A4348">Terms</a><a href="cancellation-policy.html" style="color:#4A4348">Cancellation policy</a><a href="faqs.html" style="color:#4A4348">FAQs</a><a href="<?= e($instagramUrl) ?>" style="color:#4A4348">Instagram</a></div>
<span><?= e($footerAddress) ?> · © <?= e($copyrightYear) ?> ÉLAN by <a href="dsr-group.html" style="color:#641B32">DSR Hotels &amp; Group</a> · <a href="investors.html" style="color:#641B32">Investors</a></span>
</footer>
<?php elseif ($footerVariant === 'resort'): ?>
<footer style="max-width:1392px;margin:24px auto 0;padding:32px 56px;border-top:1px solid #E9E3E5;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:20px;font-size:14px;color:#777177">
<img src="assets/elan-logo-navy.png" alt="ÉLAN by DSR Hotels & Group" style="height:44px;width:auto;display:block">
<div style="display:flex;flex-wrap:wrap;gap:20px"><a href="contact.html" style="color:#4A4348">Contact</a><a href="faqs.html" style="color:#4A4348">FAQs</a><a href="cancellation-policy.html" style="color:#4A4348">Cancellation policy</a></div><span>© <?= e($copyrightYear) ?> ÉLAN by <a href="dsr-group.html" style="color:#641B32">DSR Hotels &amp; Group</a> · <a href="investors.html" style="color:#641B32">Investors</a> · Jawai, Rajasthan</span>
</footer>
<?php else: ?>
<footer style="max-width:1400px;margin:24px auto 0;padding:44px 64px 24px;border-top:1px solid #E9E3E5;box-sizing:border-box;font-size:14px;color:#777177">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:24px">
<a href="index.html" aria-label="ÉLAN home"><img src="assets/elan-logo-navy.png" alt="ÉLAN by DSR Hotels & Group" style="height:46px;width:auto;display:block"></a>
<div style="display:flex;flex-wrap:wrap;gap:22px"><a href="resorts.html" style="color:#4A4348">Our resorts</a><a href="experiences.html" style="color:#4A4348">Experiences</a><a href="explore-jawai.html" style="color:#4A4348">Explore Jawai</a><a href="gallery.html" style="color:#4A4348">Gallery</a><a href="journal.html" style="color:#4A4348">Journal</a><a href="faqs.html" style="color:#4A4348">FAQs</a><a href="contact.html" style="color:#4A4348">Contact</a></div>
</div>
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:16px;margin-top:28px;padding-top:20px;border-top:1px solid #E9E3E5">
<span><?= e($footerAddress) ?> · © <?= e($copyrightYear) ?> ÉLAN by <a href="dsr-group.html" style="color:#641B32">DSR Hotels &amp; Group</a> · <a href="investors.html" style="color:#641B32">Investors</a></span><div style="display:flex;flex-wrap:wrap;gap:20px"><a href="privacy-policy.html" style="color:#4A4348">Privacy</a><a href="terms-and-conditions.html" style="color:#4A4348">Terms</a><a href="cancellation-policy.html" style="color:#4A4348">Cancellation policy</a></div>
</div>
</footer>
<?php endif; ?>
