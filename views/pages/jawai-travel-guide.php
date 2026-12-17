<?php
declare(strict_types=1);
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '91XXXXXXXXXX')) ?: '91XXXXXXXXXX';
require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#13222E;background:#F5F1EA;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#0E2A3D;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => 'https://wa.me/' . $waNum . '?text=Hi%20%C3%89LAN%20team%2C%0A%0AI%20have%20a%20question%20about%20travelling%20to%20Jawai.%0A%0AThanks!'];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#E4ECEF;margin-bottom:14px"><a href="index.html" style="color:#E4ECEF">Home</a> / <a href="explore-jawai.html" style="color:#E4ECEF">Explore Jawai</a> / Travel guide</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">The Jawai <i>field guide</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#C9D6DC;max-width:600px">Practical things to know before you come.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FCFAF6;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<h2 class="serif" style="margin:0px 0 0;font-size:40px;line-height:1.08;color:#0E2A3D">Getting here</h2><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;margin-top:32px"><div><div class="lbl">BY AIR</div><p style="margin:6px 0 0;color:#3E4A53;font-size:16px;max-width:680px">Udaipur or Jodhpur airport, then about [x] hours by road.</p></div><div><div class="lbl">BY TRAIN</div><p style="margin:6px 0 0;color:#3E4A53;font-size:16px;max-width:680px">Jawai Bandh or Falna station, then [x] minutes by road. [Confirm which you recommend.]</p></div><div><div class="lbl">BY ROAD</div><p style="margin:6px 0 0;color:#3E4A53;font-size:16px;max-width:680px">[x] hours from Udaipur, [x] from Jodhpur, [x] from Ahmedabad.</p></div><div><div class="lbl">PICK-UP</div><p style="margin:6px 0 0;color:#3E4A53;font-size:16px;max-width:680px">[Do you arrange transfers? How to book them.]</p></div></div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FCFAF6;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start"><div style="flex:1 1 420px;min-width:0"><div class="lbl">WHAT TO PACK</div><ul style="margin:14px 0 0;padding:0;list-style:none"><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Light cotton for the day, warm layers for winter nights</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Comfortable shoes for rocky ground</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Hat, sunglasses and sunscreen</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">A torch, and binoculars if you have them</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">[Anything else your guests often forget]</li></ul></div><div style="flex:1 1 420px;min-width:0"><div class="lbl">GOOD TO KNOW</div><ul style="margin:14px 0 0;padding:0;list-style:none"><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Mobile network: [which networks work well]</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Cash &amp; ATMs: [nearest ATM]</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Food: [veg / non-veg, dietary needs]</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Wi-Fi: [where it works at the resort]</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Medical: [nearest clinic / hospital]</li></ul></div></div>
</section>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#E8EEF0;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<h2 class="serif" style="margin:0px 0 0;font-size:40px;line-height:1.08;color:#0E2A3D">Travelling <i>gently</i> in Jawai</h2><ul style="margin:14px 0 0;padding:0;list-style:none"><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Keep quiet on safari and follow your guide — the leopards live close to people</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Never feed or call to animals</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Ask before photographing people, especially in villages and temples</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Dress modestly when visiting temples and homes</li><li style="padding:10px 0;border-top:1px solid #E2DCD0;color:#3E4A53">Take your rubbish back with you</li></ul>
</section>
<section style="max-width:1400px;margin:20px auto 0;background:#0E2A3D;color:#FFFFFF;border-radius:18px;padding:56px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div><h2 class="serif" style="margin:0;font-size:44px;line-height:1.05">Your Jawai escape <i>begins here</i></h2><p style="margin:10px 0 0;color:#C9D6DC">Write to us on WhatsApp — dates, rooms, safaris, a birthday to remember. Someone from our team replies personally.</p></div>
<a class="pill" href="https://wa.me/<?= e($waNum) ?>?text=Hi%20%C3%89LAN%20team%2C%0A%0AI%20have%20a%20question%20about%20travelling%20to%20Jawai.%0A%0AThanks!" style="background:#FFFFFF;color:#0E2A3D;min-height:54px;padding:0 32px;font-size:15px">Chat with us on WhatsApp</a>
</section>
<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
