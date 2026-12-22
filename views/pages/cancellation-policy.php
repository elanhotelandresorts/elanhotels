<?php
declare(strict_types=1);

/**
 * Official Booking & Cancellation Policy Page (booking-policy.html / cancellation-policy.html)
 * Warm White, Charcoal & Restrained Burgundy Identity.
 * Scopes the official ÉLAN Vanya policy strictly to ÉLAN Vanya; Luxuria & Kadambagh use their own CMS policy fields.
 */
$allResorts = ResortRepository::allActive();
$resortsBySlug = [];
foreach ($allResorts as $r) {
    $resortsBySlug[$r['slug']] = $r;
}
$luxuria = $resortsBySlug['elan-luxuria'] ?? ['name' => 'ÉLAN Luxuria', 'phone' => '+91 77377 59884', 'cancellation_policy' => null];
$vanya = $resortsBySlug['elan-vanya'] ?? ['name' => 'ÉLAN Vanya', 'phone' => '+91 63774 55883', 'cancellation_policy' => null];
$kadambagh = $resortsBySlug['elan-kadambagh'] ?? ['name' => 'ÉLAN Kadambagh', 'phone' => '+91 90018 53884', 'cancellation_policy' => null];

$luxWa = ResortRepository::whatsappDigits($luxuria, '917737759884');
$vanyaWa = ResortRepository::whatsappDigits($vanya, '916377455883');
$kadamWa = ResortRepository::whatsappDigits($kadambagh, '919001853884');

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">

<!-- HERO -->
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:380px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:144px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => wa_url($luxWa, "Hi ÉLAN team,\n\nI have a question regarding your booking and cancellation policy.\n\nThanks!")];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:780px">
<div style="font-size:13px;color:#FAF9F6;margin-bottom:12px"><a href="index.html" style="color:#FAF9F6">Home</a> / Booking Policy</div>
<h1 class="serif" style="margin:0;font-size:clamp(42px,5.5vw,68px);line-height:1.04">Booking &amp; Cancellation <i>Policy</i></h1>
<p style="margin:14px 0 0;font-size:16px;color:#DFD7CE;max-width:640px">Standard check-in and check-out timings across all ÉLAN Hotels &amp; Resorts properties, together with property-specific booking and cancellation terms.</p>
</div>
</header>

<!-- STANDARD CHECK-IN / CHECK-OUT (ALL 3 PROPERTIES) -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:56px 64px;box-sizing:border-box">
<div class="lbl">ALL ÉLAN PROPERTIES</div>
<h2 class="serif" style="margin:10px 0 0;font-size:38px;color:#262522">Standard Check-In &amp; <i>Check-Out</i></h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;margin-top:24px">
<div style="padding:24px;border:1px solid #E9E4DC;border-radius:12px;background:#FAF9F6">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;color:#641B32;text-transform:uppercase">Standard Check-In</div>
<div class="serif" style="font-size:40px;color:#262522;line-height:1.1;margin-top:6px">1:00 PM</div>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45">Applies across ÉLAN Luxuria, ÉLAN Vanya and ÉLAN Kadambagh.</p>
</div>
<div style="padding:24px;border:1px solid #E9E4DC;border-radius:12px;background:#FAF9F6">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;color:#641B32;text-transform:uppercase">Standard Check-Out</div>
<div class="serif" style="font-size:40px;color:#262522;line-height:1.1;margin-top:6px">11:00 AM</div>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45">Early check-in or late check-out is strictly subject to room availability and prior confirmation.</p>
</div>
<div style="padding:24px;border:1px solid #E9E4DC;border-radius:12px;background:#F3EFE9">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;color:#641B32;text-transform:uppercase">Reservation Confirmation</div>
<div class="serif" style="font-size:26px;color:#262522;line-height:1.2;margin-top:8px">Advance Payment Required</div>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45">Submitting an online or WhatsApp enquiry does not confirm a reservation. Bookings are confirmed only upon receipt of advance payment and written confirmation.</p>
</div>
</div>
</section>

<!-- ÉLAN VANYA OFFICIAL BOOKING CANCELLATION POLICY -->
<section id="elan-vanya-policy" class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px">
<div>
<div class="lbl">OFFICIAL PROPERTY POLICY · ÉLAN VANYA</div>
<h2 class="serif" style="margin:10px 0 0;font-size:42px;line-height:1.08;color:#262522">Élan Vanya by DSR Group — <i>Booking Cancellation Policy</i></h2>
</div>
<div style="font-size:14px;color:#4D4A45">Dedicated Desk: <a href="tel:+916377455883" style="font-weight:700">+91 63774 55883</a> · <a href="<?= e(wa_url($vanyaWa, "Hi ÉLAN Vanya team,\n\nI have a question regarding the ÉLAN Vanya booking cancellation policy.\n\nThanks!")) ?>" style="font-weight:700">WhatsApp Vanya</a></div>
</div>

<!-- CANCELLATION TIMELINE -->
<div style="margin-top:32px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px">
<div style="padding:24px;border-radius:12px;background:#FAF9F6;border:1px solid #E9E4DC;border-top:3px solid #641B32">
<div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#76716A;text-transform:uppercase">15 Days or More Before Check-In</div>
<div class="serif" style="font-size:32px;color:#262522;margin-top:8px">100% Refundable</div>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45">100% of the advance payment is refundable when cancelled 15 days or more prior to check-in.</p>
</div>
<div style="padding:24px;border-radius:12px;background:#FAF9F6;border:1px solid #E9E4DC;border-top:3px solid #80664E">
<div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#76716A;text-transform:uppercase">7 – 14 Days Before Check-In</div>
<div class="serif" style="font-size:32px;color:#262522;margin-top:8px">50% Refundable</div>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45">50% of the advance payment is refundable when cancelled between 7 and 14 days before check-in.</p>
</div>
<div style="padding:24px;border-radius:12px;background:#FAF9F6;border:1px solid #E9E4DC;border-top:3px solid #262522">
<div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#76716A;text-transform:uppercase">Less Than 7 Days Before Check-In</div>
<div class="serif" style="font-size:32px;color:#262522;margin-top:8px">No Refund</div>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45">No refund is applicable for cancellations made less than 7 days before the check-in date.</p>
</div>
</div>

<!-- FULL POLICY CLAUSES -->
<div style="margin-top:36px;display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px">
<div style="padding-top:16px;border-top:1px solid #E9E4DC">
<h3 class="serif" style="margin:0;font-size:26px;color:#262522">Booking &amp; Confirmation</h3>
<ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:15px">
<li>Booking is confirmed only after receiving advance payment.</li>
<li>Remaining payment must be cleared at check-in.</li>
</ul>
</div>
<div style="padding-top:16px;border-top:1px solid #E9E4DC">
<h3 class="serif" style="margin:0;font-size:26px;color:#262522">Modification</h3>
<p style="margin:10px 0 0;color:#4D4A45;font-size:15px">One-time date modification may be allowed subject to room availability, if requested at least 7 days before check-in.</p>
</div>
<div style="padding-top:16px;border-top:1px solid #E9E4DC">
<h3 class="serif" style="margin:0;font-size:26px;color:#262522">No Show</h3>
<p style="margin:10px 0 0;color:#4D4A45;font-size:15px">Without prior information, the full booking amount will be charged.</p>
</div>
<div style="padding-top:16px;border-top:1px solid #E9E4DC">
<h3 class="serif" style="margin:0;font-size:26px;color:#262522">Early Check-Out</h3>
<p style="margin:10px 0 0;color:#4D4A45;font-size:15px">No refund for early departure after check-in.</p>
</div>
<div style="padding-top:16px;border-top:1px solid #E9E4DC">
<h3 class="serif" style="margin:0;font-size:26px;color:#262522">Refund Timeline</h3>
<p style="margin:10px 0 0;color:#4D4A45;font-size:15px">Eligible refunds will be processed within 7–10 working days.</p>
</div>
<div style="padding-top:16px;border-top:1px solid #E9E4DC">
<h3 class="serif" style="margin:0;font-size:26px;color:#262522">Force Majeure</h3>
<p style="margin:10px 0 0;color:#4D4A45;font-size:15px">In cases of natural calamities, government restrictions or unavoidable circumstances, management reserves the right to reschedule bookings accordingly.</p>
</div>
<div style="grid-column:1 / -1;padding-top:16px;border-top:1px solid #E9E4DC">
<h3 class="serif" style="margin:0;font-size:26px;color:#262522">Management Rights</h3>
<p style="margin:10px 0 0;color:#4D4A45;font-size:15px;max-width:860px">Management reserves the right to refuse or cancel bookings in cases of misconduct, policy violations or unforeseen operational issues.</p>
</div>
</div>
</section>

<!-- OTHER PROPERTIES: LUXURIA & KADAMBAGH (SEPARATE CMS-MANAGED POLICIES) -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#F3EFE9;border:1px solid #E9E4DC;border-radius:18px;padding:56px 64px;box-sizing:border-box">
<div class="lbl">PROPERTY-SPECIFIC TERMS</div>
<h2 class="serif" style="margin:10px 0 0;font-size:38px;color:#262522">ÉLAN Luxuria &amp; <i>ÉLAN Kadambagh</i></h2>
<p style="margin:10px 0 0;color:#4D4A45;max-width:740px">Each ÉLAN property maintains its own booking and cancellation terms. The policy above applies specifically to ÉLAN Vanya unless confirmed otherwise by management.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;margin-top:28px">
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:14px;padding:28px">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;color:#641B32;text-transform:uppercase">Jawai Bandh, Rajasthan</div>
<h3 class="serif" style="margin:6px 0 0;font-size:30px;color:#262522">ÉLAN Luxuria</h3>
<?php if (!empty($luxuria['cancellation_policy'])): ?>
<div style="margin-top:12px;color:#4D4A45;font-size:14px;white-space:pre-line"><?= e((string) $luxuria['cancellation_policy']) ?></div>
<?php else: ?>
<p style="margin:12px 0 0;color:#4D4A45;font-size:14px">Property-specific cancellation terms for ÉLAN Luxuria are shared in writing at the time of booking confirmation. Standard Check-in: 1:00 PM · Check-out: 11:00 AM.</p>
<?php endif; ?>
<div style="margin-top:16px;font-size:14px">Desk: <a href="tel:+917737759884" style="font-weight:700">+91 77377 59884</a> · <a href="<?= e(wa_url($luxWa, "Hi ÉLAN Luxuria team,\n\nCould you share the booking and cancellation terms for ÉLAN Luxuria?\n\nThanks!")) ?>" style="font-weight:700">WhatsApp Luxuria</a></div>
</div>
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:14px;padding:28px">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;color:#641B32;text-transform:uppercase">Sariska, Rajasthan</div>
<h3 class="serif" style="margin:6px 0 0;font-size:30px;color:#262522">ÉLAN Kadambagh</h3>
<?php if (!empty($kadambagh['cancellation_policy'])): ?>
<div style="margin-top:12px;color:#4D4A45;font-size:14px;white-space:pre-line"><?= e((string) $kadambagh['cancellation_policy']) ?></div>
<?php else: ?>
<p style="margin:12px 0 0;color:#4D4A45;font-size:14px">Property-specific cancellation terms for ÉLAN Kadambagh are shared in writing at the time of booking confirmation. Standard Check-in: 1:00 PM · Check-out: 11:00 AM.</p>
<?php endif; ?>
<div style="margin-top:16px;font-size:14px">Desk: <a href="tel:+919001853884" style="font-weight:700">+91 90018 53884</a> · <a href="<?= e(wa_url($kadamWa, "Hi ÉLAN Kadambagh team,\n\nCould you share the booking and cancellation terms for ÉLAN Kadambagh?\n\nThanks!")) ?>" style="font-weight:700">WhatsApp Kadambagh</a></div>
</div>
</div>
</section>

<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
