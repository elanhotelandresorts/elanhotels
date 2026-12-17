<?php
declare(strict_types=1);
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '91XXXXXXXXXX')) ?: '91XXXXXXXXXX';
require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#13222E;background:#F5F1EA;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;height:560px;border-radius:18px;overflow:hidden;background:#0E2A3D;color:#FFFFFF">
<div data-picture-slot style="position:absolute;inset:0;background:#2E4656;color:#C9D6DC;display:flex;align-items:flex-start;justify-content:flex-end;padding:110px 28px;font-size:13px"><img width="1800" height="1013" src="assets/img/resort-at-dusk.jpg" alt="ÉLAN Jawai at dusk, the cottages and pool below the hills" loading="eager" fetchpriority="high" decoding="async"></div>
<div style="position:absolute;inset:0;background:rgba(8,22,33,0.42);pointer-events:none"></div>
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => 'https://wa.me/' . $waNum . '?text=Hi%20%C3%89LAN%20team%2C%0A%0AI\'m%20planning%20a%20trip%20to%20Jawai%20and%20would%20like%20some%20advice.%0A%0AThanks!'];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="position:absolute;left:56px;right:56px;bottom:56px;max-width:720px"><div style="font-size:14px;color:#E4ECEF;margin-bottom:14px"><a href="index.html" style="color:#E4ECEF">Home</a> / Explore Jawai</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,76px);line-height:1.02">Jawai, <i>Rajasthan</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#E4ECEF;max-width:560px">A land of granite hills, leopards and Rabari herders, in Pali district, between Udaipur and Jodhpur.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FCFAF6;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center"><div style="flex:1 1 420px;min-width:0"><div class="lbl">ABOUT JAWAI</div><h2 class="serif" style="margin:10px 0 0;font-size:46px;line-height:1.08;color:#0E2A3D">Where leopards and people <i>share the hills</i></h2><p style="margin:14px 0 0;color:#3E4A53;font-size:16px;max-width:680px">Jawai is known for its leopards, which live among granite outcrops close to villages and temples. The Rabari, a herding community, have lived alongside them for generations.</p><p style="margin:14px 0 0;color:#3E4A53;font-size:16px;max-width:680px">At the centre is Jawai Bandh, a large dam whose water draws crocodiles and, in winter, many migratory birds.</p><p style="margin:14px 0 0;color:#3E4A53;font-size:16px;max-width:680px">[Add a line in your own words about what Jawai means to you.]</p></div><div style="flex:1 1 420px;min-width:0"><div data-picture-slot style="width:100%;aspect-ratio:1 / 1;border-radius:12px;background:#C9D3D6;color:#3A4A55;padding:12px;font-size:12px;box-sizing:border-box;background:#E8EEF0">Map — where Jawai is in Rajasthan</div></div></div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FCFAF6;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<h2 class="serif" style="margin:0px 0 0;font-size:46px;line-height:1.08;color:#0E2A3D">Before you <i>arrive</i></h2><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;margin-top:32px"><a href="best-time-to-visit-jawai.html" style="text-decoration:none;color:#13222E;display:block"><div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:12px;background:#D8D2C4;color:#3A4A55;padding:12px;font-size:12px;box-sizing:border-box;"><img width="1198" height="1800" src="assets/img/cottages-and-pool.jpg" alt="Terracotta cottages beside the pool" loading="lazy" decoding="async"></div><h3 class="serif" style="margin:16px 0 0;font-size:28px;line-height:1.15;color:#0E2A3D">Best time to visit</h3><p style="margin:6px 0 0;font-size:15px;color:#3E4A53">Seasons, weather and what changes through the year</p></a><a href="jawai-travel-guide.html" style="text-decoration:none;color:#13222E;display:block"><div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:12px;background:#BCC8CC;color:#3A4A55;padding:12px;font-size:12px;box-sizing:border-box;"><img width="1200" height="1800" src="assets/img/safari-jeep.jpg" alt="The ÉLAN safari jeep, ready for a drive" loading="lazy" decoding="async"></div><h3 class="serif" style="margin:16px 0 0;font-size:28px;line-height:1.15;color:#0E2A3D">Travel guide</h3><p style="margin:6px 0 0;font-size:15px;color:#3E4A53">Getting here, what to pack, food and local etiquette</p></a><a href="places-to-visit-near-jawai.html" style="text-decoration:none;color:#13222E;display:block"><div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:12px;background:#CFC8B8;color:#3A4A55;padding:12px;font-size:12px;box-sizing:border-box;">Ranakpur temple pillars</div><h3 class="serif" style="margin:16px 0 0;font-size:28px;line-height:1.15;color:#0E2A3D">Places to explore</h3><p style="margin:6px 0 0;font-size:15px;color:#3E4A53">Temples, forts and villages within a day trip</p></a></div>
</section>
<section style="max-width:1400px;margin:20px auto 0;background:#0E2A3D;color:#FFFFFF;border-radius:18px;padding:56px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div><h2 class="serif" style="margin:0;font-size:44px;line-height:1.05">Your Jawai escape <i>begins here</i></h2><p style="margin:10px 0 0;color:#C9D6DC">Write to us on WhatsApp — dates, rooms, safaris, a birthday to remember. Someone from our team replies personally.</p></div>
<a class="pill" href="https://wa.me/<?= e($waNum) ?>?text=Hi%20%C3%89LAN%20team%2C%0A%0AI'm%20planning%20a%20trip%20to%20Jawai%20and%20would%20like%20some%20advice.%0A%0AThanks!" style="background:#FFFFFF;color:#0E2A3D;min-height:54px;padding:0 32px;font-size:15px">Chat with us on WhatsApp</a>
</section>
<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
