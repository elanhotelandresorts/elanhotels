<?php
declare(strict_types=1);

/**
 * DSR Hotels & Group Corporate Page (dsr-group.html)
 * Displays verified 3-property portfolio (Luxuria, Vanya, Kadambagh) with zero fabricated stats or placeholders.
 */
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '917737759884')) ?: '917737759884';
$phoneDisplay = $settings['phone_display'] ?? '+91 77377 59884';
$emailDisplay = $settings['email_address'] ?? 'contact@dsrgroup.org.in';
$groupWaHref = wa_url($waNum, "Hello DSR Hotels & Group,\n\nI would like to connect regarding DSR Hotels & Group and the ÉLAN portfolio.\n\nThanks!");
$groupResorts = ResortRepository::allActive();

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">

<!-- CORPORATE HERO -->
<header style="position:relative;max-width:1400px;margin:0 auto;height:560px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF">
<div data-picture-slot style="position:absolute;inset:0;background:#262522"><img width="1920" height="1280" src="assets/img/resorts/luxuria/hero-exterior-cottages.jpg" alt="ÉLAN hospitality architecture by DSR Hotels & Group" loading="eager" fetchpriority="high" decoding="async"></div>
<div style="position:absolute;inset:0;background:rgba(38,37,34,0.48);pointer-events:none"></div>
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $groupWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="position:absolute;left:56px;right:56px;bottom:56px;max-width:760px">
<div style="font-size:13px;color:#FAF9F6;margin-bottom:12px"><a href="index.html" style="color:#FAF9F6">Home</a> / DSR Hotels &amp; Group</div>
<h1 class="serif" style="margin:0;font-size:clamp(42px,5.5vw,72px);line-height:1.02">DSR Hotels &amp; <i>Group</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#FAF9F6;max-width:620px">Building memorable hospitality experiences through distinctive destinations, thoughtful service and a passion for discovering extraordinary places.</p>
</div>
</header>

<!-- ABOUT DSR HOTELS & GROUP -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:48px;align-items:flex-start">
<div style="flex:1 1 340px;max-width:440px">
<img src="assets/elan-logo-navy.png" alt="ÉLAN by DSR Hotels & Group" style="height:46px;width:auto;display:block;margin-bottom:18px">
<div class="lbl">ABOUT THE GROUP</div>
<h2 class="serif" style="margin:10px 0 0;font-size:42px;line-height:1.08;color:#262522">Hospitality shaped by <i>place and care</i></h2>
</div>
<div style="flex:1 1 460px;min-width:0;color:#4D4A45">
<p style="margin:0">DSR Hotels &amp; Group is the hospitality group behind <strong>ÉLAN Hotels &amp; Resorts</strong>. Our focus is on creating intimate, nature-connected resorts in remarkable destinations across Rajasthan — where architecture, warm personal service and authentic local experiences come together.</p>
<p style="margin:16px 0 0">Every ÉLAN property is designed around its natural surroundings, giving guests a calm sanctuary to unwind while connecting with the landscapes, wildlife and cultural heritage of the region.</p>
</div>
</div>
</section>

<!-- OUR HOSPITALITY PHILOSOPHY -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#F3EFE9;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div class="lbl">OUR HOSPITALITY PHILOSOPHY</div>
<h2 class="serif" style="margin:10px 0 0;font-size:44px;line-height:1.08;color:#262522">Four principles behind <i>every stay</i></h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px;margin-top:36px">
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><div class="serif" style="font-size:22px;color:#641B32">01</div><h3 style="margin:8px 0 0;font-size:18px;color:#262522">Personal Hospitality</h3><p style="margin:8px 0 0;color:#4D4A45;font-size:15px">Direct, attentive service from first enquiry to departure, shaped around each guest's pace and preferences.</p></div>
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><div class="serif" style="font-size:22px;color:#641B32">02</div><h3 style="margin:8px 0 0;font-size:18px;color:#262522">Respect for Nature</h3><p style="margin:8px 0 0;color:#4D4A45;font-size:15px">Low-density retreats designed to harmonise with granite hills, wilderness reserves and open skies.</p></div>
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><div class="serif" style="font-size:22px;color:#641B32">03</div><h3 style="margin:8px 0 0;font-size:18px;color:#262522">Authentic Local Culture</h3><p style="margin:8px 0 0;color:#4D4A45;font-size:15px">Celebrating Rajasthan's culinary heritage, traditional folk music, craftsmanship and neighbouring communities.</p></div>
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><div class="serif" style="font-size:22px;color:#641B32">04</div><h3 style="margin:8px 0 0;font-size:18px;color:#262522">Enduring Quality</h3><p style="margin:8px 0 0;color:#4D4A45;font-size:15px">Thoughtfully maintained architecture, spacious suites and timeless editorial comfort across every property.</p></div>
</div>
</section>

<!-- OUR RESORT PORTFOLIO (ALL 3 PROPERTIES) -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:20px">
<div><div class="lbl">OUR RESORT PORTFOLIO</div><h2 class="serif" style="margin:10px 0 0;font-size:44px;line-height:1.08;color:#262522">Three distinctive <i>destinations</i></h2></div>
<p style="margin:0;color:#4D4A45;max-width:420px">Each ÉLAN property carries its own setting and character while sharing the DSR Hotels &amp; Group standard of hospitality.</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr));gap:24px;margin-top:36px">
<?php foreach ($groupResorts as $r): ?>
<a href="<?= e($r['slug']) ?>.html" class="gp-card" style="background:#FAF9F6;border:1px solid #E9E4DC;border-radius:14px;overflow:hidden;display:flex;flex-direction:column">
<?php if (!empty($r['cover_image'])): ?>
<div data-picture-slot style="aspect-ratio:4 / 3;background:#F3EFE9"><img src="<?= e($r['cover_image']) ?>" alt="<?= e($r['name']) ?> — <?= e($r['location']) ?>" loading="lazy" decoding="async"></div>
<?php else: ?>
<div style="aspect-ratio:4 / 3;background:#F3EFE9;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;text-align:center;color:#76716A">
<div style="font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#641B32"><?= e($r['location_full'] ?? $r['location']) ?></div>
<div class="serif" style="font-size:28px;color:#262522;margin-top:6px"><?= e($r['name']) ?></div>
<div style="font-size:12px;margin-top:6px">Photography managed in Admin CMS</div>
</div>
<?php endif; ?>
<div style="padding:20px;flex:1;display:flex;flex-direction:column">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#76716A"><?= e($r['location']) ?>, Rajasthan</div>
<h3 class="serif" style="margin:6px 0 0;font-size:30px;color:#262522"><?= e($r['name']) ?></h3>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45;flex:1"><?= e($r['short_description'] ?? '') ?></p>
<span class="gp-more">Explore property →</span>
</div>
</a>
<?php endforeach; ?>
</div>
</section>

<!-- LEADERSHIP & MANAGEMENT -->
<section id="leadership" class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div class="lbl">LEADERSHIP &amp; MANAGEMENT</div>
<h2 class="serif" style="margin:10px 0 0;font-size:44px;line-height:1.08;color:#262522">Guided by <i>vision and stewardship</i></h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr));gap:24px;margin-top:36px;align-items:stretch">
<!-- 1. Founder (Featured with Portrait) -->
<article style="grid-column:1 / -1;background:#FAF9F6;border:1px solid #E9E4DC;border-radius:16px;padding:36px 40px;display:flex;flex-wrap:wrap;align-items:center;gap:32px">
<div style="width:156px;height:156px;flex:none;border-radius:50%;overflow:hidden;border:2px solid #E9E4DC;background:#FFFFFF;box-shadow:0 10px 26px rgba(38,37,34,0.08)">
<img src="assets/img/leadership/tarunveer-singh.jpg" alt="Tarunveer Singh — Founder, DSR Group &amp; Hotels" width="346" height="346" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;object-position:center;display:block">
</div>
<div style="flex:1 1 260px;min-width:0">
<div style="font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#641B32">Leadership</div>
<h3 class="serif" style="margin:6px 0 0;font-size:38px;line-height:1.08;color:#262522">Tarunveer Singh</h3>
<div style="margin-top:8px;font-size:15px;font-weight:600;color:#4D4A45">Founder – DSR Group &amp; Hotels</div>
</div>
</article>

<!-- 2. CEO (Typography Only) -->
<article style="background:#FAF9F6;border:1px solid #E9E4DC;border-top:2px solid #641B32;border-radius:14px;padding:30px 32px;display:flex;flex-direction:column;justify-content:center">
<div style="font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#76716A">Executive Leadership</div>
<h3 class="serif" style="margin:8px 0 0;font-size:32px;line-height:1.1;color:#262522">Gaurav Jha</h3>
<div style="margin-top:8px;font-size:15px;font-weight:600;color:#4D4A45">Chief Executive Officer</div>
</article>

<!-- 3. Managing Director (Typography Only) -->
<article style="background:#FAF9F6;border:1px solid #E9E4DC;border-top:2px solid #641B32;border-radius:14px;padding:30px 32px;display:flex;flex-direction:column;justify-content:center">
<div style="font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#76716A">Executive Leadership</div>
<h3 class="serif" style="margin:8px 0 0;font-size:32px;line-height:1.1;color:#262522">Karanveer Singh</h3>
<div style="margin-top:8px;font-size:15px;font-weight:600;color:#4D4A45">Managing Director</div>
</article>
</div>
</section>

<!-- APPROACH TO GUEST EXPERIENCES & GROWTH VISION -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:20px">
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:48px">
<div class="lbl">GUEST EXPERIENCES</div>
<h2 class="serif" style="margin:10px 0 0;font-size:38px;line-height:1.1;color:#262522">Curated around <i>each destination</i></h2>
<p style="margin:14px 0 0;color:#4D4A45">From wildlife safaris and nature walks to regional Rajasthani dining, folk music evenings and quiet poolside mornings, our teams curate experiences that connect guests meaningfully to the place they are visiting.</p>
<a href="experiences.html" class="pill" style="margin-top:20px;border:1px solid #262522;color:#262522">Explore Experiences</a>
</div>
<div style="background:#F3EFE9;border:1px solid #E9E4DC;border-radius:18px;padding:48px">
<div class="lbl">GROWTH &amp; FUTURE VISION</div>
<h2 class="serif" style="margin:10px 0 0;font-size:38px;line-height:1.1;color:#262522">Expanding thoughtfully <i>across India</i></h2>
<p style="margin:14px 0 0;color:#4D4A45">DSR Hotels &amp; Group continues to evaluate distinctive nature and heritage destinations for future ÉLAN properties through selective development, joint ventures and hospitality partnerships.</p>
<a href="investors.html" class="pill" style="margin-top:20px;background:#641B32;color:#FFFFFF">Investor Relations</a>
</div>
</section>

<!-- CORPORATE CONTACT -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:56px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div>
<div class="lbl">CORPORATE OFFICE &amp; ENQUIRIES</div>
<h2 class="serif" style="margin:10px 0 0;font-size:38px;line-height:1.1;color:#262522">Connect with <i>DSR Hotels &amp; Group</i></h2>
<p style="margin:10px 0 0;color:#4D4A45">Phone: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phoneDisplay)) ?>"><?= e($phoneDisplay) ?></a> · Email: <a href="mailto:<?= e($emailDisplay) ?>"><?= e($emailDisplay) ?></a></p>
</div>
<div style="display:flex;gap:12px;flex-wrap:wrap">
<a class="pill" href="<?= e($groupWaHref) ?>" style="background:#641B32;color:#FFFFFF;min-height:48px;padding:0 26px">WhatsApp Corporate Desk</a>
<a class="pill" href="contact.html" style="border:1px solid #262522;color:#262522;min-height:48px;padding:0 26px">Contact Page</a>
</div>
</section>

<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
