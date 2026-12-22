<?php
declare(strict_types=1);
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '917737759884')) ?: '917737759884';
require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => 'https://wa.me/' . $waNum . '?text=Hi%20%C3%89LAN%20team%2C%0A%0AI\'m%20deciding%20when%20to%20visit%20Jawai.%20Which%20dates%20would%20you%20suggest%3F%0A%0AThanks!'];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#FAF9F6;margin-bottom:14px"><a href="index.html" style="color:#FAF9F6">Home</a> / <a href="explore-jawai.html" style="color:#FAF9F6">Explore Jawai</a> / Best time to visit</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Jawai through <i>the seasons</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#DFD7CE;max-width:600px">Jawai is open year-round. Here is what each season is like, so you can choose what suits you.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px"><div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;padding:28px"><div class="lbl">OCTOBER – FEBRUARY</div><h3 class="serif" style="margin:8px 0 0;font-size:34px;color:#262522">Winter</h3><p style="margin:14px 0 0;color:#4D4A45;font-size:15px;max-width:680px">Cool mornings and pleasant days. Migratory birds arrive at Jawai Bandh. The most popular time to visit.</p><p style="margin:14px 0 0;color:#76716A;font-size:15px;max-width:680px">[Your team&#39;s advice for this season]</p></div><div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;padding:28px"><div class="lbl">MARCH – JUNE</div><h3 class="serif" style="margin:8px 0 0;font-size:34px;color:#262522">Summer</h3><p style="margin:14px 0 0;color:#4D4A45;font-size:15px;max-width:680px">Hot days, especially from April. Early and late safaris are the most comfortable.</p><p style="margin:14px 0 0;color:#76716A;font-size:15px;max-width:680px">[Your team&#39;s advice for this season]</p></div><div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;padding:28px"><div class="lbl">JULY – SEPTEMBER</div><h3 class="serif" style="margin:8px 0 0;font-size:34px;color:#262522">Monsoon</h3><p style="margin:14px 0 0;color:#4D4A45;font-size:15px;max-width:680px">The hills turn green and the dam fills. Some days may be wet.</p><p style="margin:14px 0 0;color:#76716A;font-size:15px;max-width:680px">[Your team&#39;s advice for this season]</p></div></div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center"><div style="flex:1 1 420px;min-width:0"><h2 class="serif" style="margin:0px 0 0;font-size:40px;line-height:1.08;color:#262522">For the <i>leopard</i> safari</h2><p style="margin:14px 0 0;color:#4D4A45;font-size:16px;max-width:680px">[Your honest advice: which months your guides prefer, and why.]</p><p style="margin:14px 0 0;color:#4D4A45;font-size:16px;max-width:680px">[Any months to avoid, and why.]</p></div><div style="flex:1 1 420px;min-width:0"><div data-picture-slot style="width:100%;aspect-ratio:3 / 2;border-radius:12px;background:#F3EFE9;color:#641B32;padding:12px;font-size:12px;box-sizing:border-box;"><img width="1200" height="1800" src="assets/img/safari-jeep.jpg" alt="The ÉLAN safari jeep, ready for a drive" loading="lazy" decoding="async"></div></div></div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<h2 class="serif" style="margin:0px 0 0;font-size:40px;line-height:1.08;color:#262522">Festivals &amp; events</h2><p style="margin:14px 0 0;color:#4D4A45;font-size:16px;max-width:680px">[List any local fairs, festivals or ÉLAN events through the year — with months.]</p>
</section>
<section style="max-width:1400px;margin:20px auto 0;background:#641B32;color:#FFFFFF;border-radius:18px;padding:56px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div><h2 class="serif" style="margin:0;font-size:44px;line-height:1.05">Your Jawai escape <i>begins here</i></h2><p style="margin:10px 0 0;color:#DFD7CE">Write to us on WhatsApp — dates, rooms, safaris, a birthday to remember. Someone from our team replies personally.</p></div>
<a class="pill" href="https://wa.me/<?= e($waNum) ?>?text=Hi%20%C3%89LAN%20team%2C%0A%0AI'm%20deciding%20when%20to%20visit%20Jawai.%20Which%20dates%20would%20you%20suggest%3F%0A%0AThanks!" style="background:#FFFFFF;color:#641B32;min-height:54px;padding:0 32px;font-size:15px">Chat with us on WhatsApp</a>
</section>
<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
