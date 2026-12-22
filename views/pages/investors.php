<?php
declare(strict_types=1);

/**
 * Investor Relations Page (investors.html)
 * Corporate portfolio & verified investor enquiry channel — zero fabricated financial metrics or projections.
 */
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '917737759884')) ?: '917737759884';
$phoneDisplay = $settings['phone_display'] ?? '+91 77377 59884';
$emailDisplay = $settings['email_address'] ?? 'contact@dsrgroup.org.in';
$invWaHref = wa_url($waNum, "Hello DSR Hotels & Group,\n\nI would like to connect regarding Investor Relations and hospitality partnerships.\n\nThanks!");
$portfolioResorts = ResortRepository::allActive();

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

<!-- INVESTOR RELATIONS HERO -->
<header style="position:relative;max-width:1400px;margin:0 auto;height:560px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF">
<div data-picture-slot style="position:absolute;inset:0;background:#262522"><img width="1920" height="1277" src="assets/img/resorts/vanya/hero-twilight-panorama.jpg" alt="ÉLAN hospitality portfolio by DSR Hotels & Group" loading="eager" fetchpriority="high" decoding="async"></div>
<div style="position:absolute;inset:0;background:rgba(38,37,34,0.48);pointer-events:none"></div>
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $invWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="position:absolute;left:56px;right:56px;bottom:56px;max-width:760px">
<div style="font-size:13px;color:#FAF9F6;margin-bottom:12px"><a href="index.html" style="color:#FAF9F6">Home</a> / <a href="dsr-group.html" style="color:#FAF9F6">DSR Hotels &amp; Group</a> / Investor Relations</div>
<h1 class="serif" style="margin:0;font-size:clamp(42px,5.5vw,72px);line-height:1.02">Investor <i>Relations</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#FAF9F6;max-width:620px">Partner with DSR Hotels &amp; Group in building destination-led boutique hospitality under the ÉLAN Hotels &amp; Resorts brand.</p>
<div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:24px">
<a class="pill" href="#investor-enquiry" style="background:#641B32;color:#FFFFFF;min-height:48px;padding:0 26px">Submit Investor Enquiry</a>
<a class="pill" href="dsr-group.html" style="background:rgba(255,255,255,0.14);color:#FFFFFF;border:1px solid rgba(255,255,255,0.5);min-height:48px;padding:0 26px">About DSR Hotels &amp; Group</a>
</div>
</div>
</header>

<!-- ABOUT THE GROUP & BUSINESS VISION -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:48px">
<div>
<div class="lbl">ABOUT THE GROUP</div>
<h2 class="serif" style="margin:10px 0 0;font-size:40px;line-height:1.08;color:#262522">Destination-led <i>boutique hospitality</i></h2>
<p style="margin:14px 0 0;color:#4D4A45">DSR Hotels &amp; Group develops and operates nature-inspired luxury resorts under the <strong>ÉLAN</strong> brand across emerging leisure and wildlife circuits in Rajasthan.</p>
</div>
<div>
<div class="lbl">BUSINESS VISION</div>
<h2 class="serif" style="margin:10px 0 0;font-size:40px;line-height:1.08;color:#262522">Selective, sustainable <i>portfolio growth</i></h2>
<p style="margin:14px 0 0;color:#4D4A45">We focus on high-character destinations where experiential stays, regional dining and direct guest relationships create enduring brand value. Detailed corporate information and project packs are shared directly with qualified partners upon enquiry and NDA.</p>
</div>
</div>
</section>

<!-- HOSPITALITY PORTFOLIO -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#F3EFE9;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div class="lbl">HOSPITALITY PORTFOLIO</div>
<h2 class="serif" style="margin:10px 0 0;font-size:42px;line-height:1.08;color:#262522">Our verified <i>ÉLAN properties</i></h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;margin-top:32px">
<?php foreach ($portfolioResorts as $r): ?>
<a href="<?= e($r['slug']) ?>.html" style="display:block;text-decoration:none;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:14px;padding:24px;color:#262522">
<div style="font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#641B32"><?= e($r['location']) ?>, Rajasthan</div>
<h3 class="serif" style="margin:6px 0 0;font-size:28px;color:#262522"><?= e($r['name']) ?></h3>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45"><?= e($r['short_description'] ?? '') ?></p>
<span style="display:inline-block;margin-top:12px;font-size:13px;font-weight:700;color:#641B32">View property →</span>
</a>
<?php endforeach; ?>
</div>
</section>

<!-- GROWTH OPPORTUNITIES -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div class="lbl">GROWTH OPPORTUNITIES</div>
<h2 class="serif" style="margin:10px 0 0;font-size:42px;line-height:1.08;color:#262522">Partnership <i>pathways</i></h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;margin-top:32px">
<div style="background:#FAF9F6;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><h3 class="serif" style="margin:0;font-size:26px;color:#262522">New Resort Development</h3><p style="margin:10px 0 0;font-size:14px;color:#4D4A45">Collaborative development of new ÉLAN properties in high-potential leisure and wilderness destinations.</p></div>
<div style="background:#FAF9F6;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><h3 class="serif" style="margin:0;font-size:26px;color:#262522">Landowner Joint Ventures</h3><p style="margin:10px 0 0;font-size:14px;color:#4D4A45">Partnering with owners of scenic land parcels to conceptualize, develop and operate under the ÉLAN brand.</p></div>
<div style="background:#FAF9F6;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><h3 class="serif" style="margin:0;font-size:26px;color:#262522">Brand &amp; Management</h3><p style="margin:10px 0 0;font-size:14px;color:#4D4A45">Hospitality management, brand positioning and direct distribution support for boutique resort owners.</p></div>
<div style="background:#FAF9F6;border:1px solid #E9E4DC;border-radius:12px;padding:24px"><h3 class="serif" style="margin:0;font-size:26px;color:#262522">Property Expansion</h3><p style="margin:10px 0 0;font-size:14px;color:#4D4A45">Strategic expansion of suites, wellness and experiential facilities across existing ÉLAN destinations.</p></div>
</div>
</section>

<!-- CORPORATE INFORMATION & INVESTOR ENQUIRY FORM -->
<section id="investor-enquiry" class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start">
<div style="flex:1 1 320px;max-width:420px">
<div class="lbl">INVESTOR ENQUIRIES</div>
<h2 class="serif" style="margin:10px 0 0;font-size:42px;line-height:1.08;color:#262522">Request corporate <i>information</i></h2>
<p style="margin:14px 0 0;color:#4D4A45">Verified corporate disclosures, project briefs and partnership documentation are shared directly by DSR Hotels &amp; Group management upon enquiry.</p>
<div style="margin-top:24px;padding:20px;border-radius:12px;background:#FAF9F6;border:1px solid #E9E4DC;font-size:14px;color:#4D4A45">
<strong style="color:#262522;display:block;margin-bottom:6px">Direct Corporate Desk</strong>
<div>Phone: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phoneDisplay)) ?>"><?= e($phoneDisplay) ?></a></div>
<div style="margin-top:4px">Email: <a href="mailto:<?= e($emailDisplay) ?>"><?= e($emailDisplay) ?></a></div>
</div>
<p style="margin:18px 0 0;font-size:12px;color:#76716A">Information on this page is for general corporate communication only and does not constitute an offer or solicitation to buy or sell securities. All partnerships are subject to due diligence, written agreements and applicable law.</p>
</div>
<div style="flex:1 1 460px;min-width:0">
<form id="elan-investor-form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px">
<input type="hidden" name="_public_csrf" value="<?= e($publicCsrf) ?>">
<input type="text" name="website_hp" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Full Name *<input type="text" name="guest_name" required style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FAF9F6;padding:0 12px;font:inherit;color:#262522"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Company / Organisation<input type="text" name="company" style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FAF9F6;padding:0 12px;font:inherit;color:#262522"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Email Address *<input type="email" name="email" required style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FAF9F6;padding:0 12px;font:inherit;color:#262522"></label>
<label style="display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Phone Number *<input type="tel" name="phone" required style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FAF9F6;padding:0 12px;font:inherit;color:#262522"></label>
<label style="grid-column:1 / -1;display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Investor Enquiry Type *
<select name="enquiry_type" required style="min-height:46px;border:1px solid #E9E4DC;border-radius:8px;background:#FAF9F6;padding:0 12px;font:inherit;color:#262522">
<option value="New Resort Development">New Resort Development</option>
<option value="Landowner Joint Venture">Landowner Joint Venture</option>
<option value="Brand & Management Partnership">Brand &amp; Management Partnership</option>
<option value="Corporate Information / General Investor Enquiry">Corporate Information / General Investor Enquiry</option>
</select>
</label>
<label style="grid-column:1 / -1;display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A">Message *<textarea name="raw_message" rows="4" required style="border:1px solid #E9E4DC;border-radius:8px;background:#FAF9F6;padding:12px;font:inherit;color:#262522"></textarea></label>
<div style="grid-column:1 / -1;display:flex;align-items:center;gap:16px;flex-wrap:wrap">
<button type="submit" class="pill" style="background:#641B32;color:#FFFFFF;border:0;min-height:48px;padding:0 28px">Submit Investor Enquiry</button>
<span id="elan-investor-status" aria-live="polite" style="font-size:14px;color:#641B32;font-weight:600"></span>
</div>
</form>
</div>
</div>
</section>
<script>
(function(){
  var f = document.getElementById('elan-investor-form'), st = document.getElementById('elan-investor-status');
  if (!f) return;
  f.addEventListener('submit', function(e){
    e.preventDefault();
    st.textContent = 'Submitting enquiry...';
    var fd = new FormData(f);
    var comp = (fd.get('company') || '').toString().trim();
    var kind = (fd.get('enquiry_type') || '').toString().trim();
    var body = (fd.get('raw_message') || '').toString().trim();
    var fullMsg = '[Investor Relations — ' + kind + ']' + (comp ? '\nCompany: ' + comp : '') + '\n\n' + body;
    fd.set('message', fullMsg);
    fd.append('source', 'investor_enquiry');
    fd.append('page_url', location.pathname);
    fetch('api/lead.php', { method: 'POST', body: fd })
      .then(function(r){ return r.json().then(function(d){ return { status: r.status, data: d }; }); })
      .then(function(res){
        if (res.status >= 200 && res.status < 300 && res.data && res.data.ok) {
          st.textContent = res.data.message || 'Thank you. Your investor enquiry has been recorded.';
          f.reset();
        } else {
          st.textContent = (res.data && res.data.error) || 'Could not submit enquiry. Please try again.';
        }
      })
      .catch(function(){
        st.textContent = 'Unable to reach server right now. Please contact our corporate desk directly.';
      });
  });
})();
</script>

<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
