<?php
declare(strict_types=1);
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '917737759884')) ?: '917737759884';
require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:380px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:144px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => wa_url($waNum, "Hi ÉLAN team,\n\nI have a question that is not on your FAQ page.\n\nThanks!")];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:13px;color:#FAF9F6;margin-bottom:12px"><a href="index.html" style="color:#FAF9F6">Home</a> / FAQs</div>
<h1 class="serif" style="margin:0;font-size:clamp(42px,5.5vw,68px);line-height:1.02">Questions, <i>answered</i></h1>
<p style="margin:14px 0 0;font-size:16px;color:#DFD7CE;max-width:600px">Essential information on booking, check-in timings, cancellation terms and reaching our resorts.</p>
</div>
</header>

<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:40px;padding:24px 0;border-top:1px solid #E9E4DC">
<h2 class="serif" style="flex:1 1 220px;margin:0;font-size:32px;color:#262522">Booking &amp; Timings</h2>
<div style="flex:3 1 520px">
<details open style="border-bottom:1px solid #E9E4DC;padding:18px 0"><summary style="display:flex;justify-content:space-between;gap:16px">What are the standard check-in and check-out timings?<span aria-hidden="true" style="color:#641B32">+</span></summary><p style="margin:10px 0 0;color:#4D4A45">Standard check-in is <strong>1:00 PM</strong> and check-out is <strong>11:00 AM</strong> across ÉLAN Luxuria, ÉLAN Vanya and ÉLAN Kadambagh. Early check-in or late check-out is subject to room availability and prior confirmation.</p></details>
<details style="border-bottom:1px solid #E9E4DC;padding:18px 0"><summary style="display:flex;justify-content:space-between;gap:16px">How is a booking confirmed?<span aria-hidden="true" style="color:#641B32">+</span></summary><p style="margin:10px 0 0;color:#4D4A45">Connect with the dedicated property desk via phone, WhatsApp or our enquiry form. A reservation is confirmed only after receipt of advance payment and written confirmation; remaining payment is cleared at check-in.</p></details>
<details style="border-bottom:1px solid #E9E4DC;padding:18px 0"><summary style="display:flex;justify-content:space-between;gap:16px">What is the cancellation and date modification policy?<span aria-hidden="true" style="color:#641B32">+</span></summary><p style="margin:10px 0 0;color:#4D4A45">Cancellation terms are property-specific. For <strong>ÉLAN Vanya</strong>: 15+ days before check-in is 100% advance refundable, 7–14 days is 50% refundable, and less than 7 days is non-refundable; one-time date modification may be allowed subject to availability if requested at least 7 days prior. <a href="booking-policy.html">Read the full Booking &amp; Cancellation Policy →</a></p></details>
<details style="border-bottom:1px solid #E9E4DC;padding:18px 0"><summary style="display:flex;justify-content:space-between;gap:16px">How do I contact each resort directly?<span aria-hidden="true" style="color:#641B32">+</span></summary><p style="margin:10px 0 0;color:#4D4A45"><strong>ÉLAN Luxuria (Jawai):</strong> <a href="tel:+917737759884">+91 77377 59884</a> · <strong>ÉLAN Vanya (Jawai):</strong> <a href="tel:+916377455883">+91 63774 55883</a> · <strong>ÉLAN Kadambagh (Sariska):</strong> <a href="tel:+919001853884">+91 90018 53884</a>.</p></details>
</div>
</div>

<div style="display:flex;flex-wrap:wrap;gap:40px;padding:24px 0;border-top:1px solid #E9E4DC">
<h2 class="serif" style="flex:1 1 220px;margin:0;font-size:32px;color:#262522">Getting to Jawai</h2>
<div style="flex:3 1 520px">
<details style="border-bottom:1px solid #E9E4DC;padding:18px 0"><summary style="display:flex;justify-content:space-between;gap:16px">Which is the nearest airport and railway station?<span aria-hidden="true" style="color:#641B32">+</span></summary><p style="margin:10px 0 0;color:#4D4A45">Maharana Pratap Airport, Udaipur is approximately 147 km from ÉLAN Vanya and 168 km from ÉLAN Luxuria. Sumerpur Jawai Bandh Railway Station is approximately 17 km from ÉLAN Luxuria and 21 km from ÉLAN Vanya, and Sumerpur Bus Stand is approximately 25 km away.</p></details>
<details style="border-bottom:1px solid #E9E4DC;padding:18px 0"><summary style="display:flex;justify-content:space-between;gap:16px">Is Wi-Fi and parking available at the Jawai resorts?<span aria-hidden="true" style="color:#641B32">+</span></summary><p style="margin:10px 0 0;color:#4D4A45">Yes, both ÉLAN Luxuria and ÉLAN Vanya offer Wi-Fi, on-site parking, room service and a 24-hour concierge desk.</p></details>
</div>
</div>
</section>

<?php
$ctaVariant = 'inner';
$ctaWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI have a question about staying at ÉLAN.\n\nThanks!");
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
