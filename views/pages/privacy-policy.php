<?php
declare(strict_types=1);
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '91XXXXXXXXXX')) ?: '91XXXXXXXXXX';
require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#252124;background:#FFFFFF;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:360px;border-radius:18px;overflow:hidden;background:#641B32;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => 'https://wa.me/' . $waNum . '?text=Hi%20%C3%89LAN%20team%2C%0A%0AI%20have%20a%20question%20about%20your%20policies.%0A%0AThanks!'];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#F6EFF1;margin-bottom:14px"><a href="index.html" style="color:#F6EFF1">Home</a> / Privacy policy</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Privacy policy</h1>
<p style="margin:16px 0 0;font-size:17px;color:#EAE0E3;max-width:600px">Last updated: [date]</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start"><nav aria-label="On this page" style="flex:1 1 220px;position:sticky;top:20px"><div class="lbl">ON THIS PAGE</div><div style="margin-top:10px"><a href="#s0" style="display:block;padding:8px 0;color:#4A4348;font-size:15px;text-decoration:none">Who we are</a><a href="#s1" style="display:block;padding:8px 0;color:#4A4348;font-size:15px;text-decoration:none">What we collect</a><a href="#s2" style="display:block;padding:8px 0;color:#4A4348;font-size:15px;text-decoration:none">How we use it</a><a href="#s3" style="display:block;padding:8px 0;color:#4A4348;font-size:15px;text-decoration:none">WhatsApp conversations</a><a href="#s4" style="display:block;padding:8px 0;color:#4A4348;font-size:15px;text-decoration:none">Cookies &amp; analytics</a><a href="#s5" style="display:block;padding:8px 0;color:#4A4348;font-size:15px;text-decoration:none">Your rights</a><a href="#s6" style="display:block;padding:8px 0;color:#4A4348;font-size:15px;text-decoration:none">Contact</a></div></nav><div style="flex:3 1 560px;max-width:760px"><h2 id="s0" class="serif" style="margin:0px 0 0;font-size:30px;color:#641B32">1. Who we are</h2><p style="margin:10px 0 0;color:#4A4348">[Your policy text for this section. Have it reviewed before publishing.]</p><h2 id="s1" class="serif" style="margin:36px 0 0;font-size:30px;color:#641B32">2. What we collect</h2><p style="margin:10px 0 0;color:#4A4348">[Your policy text for this section. Have it reviewed before publishing.]</p><h2 id="s2" class="serif" style="margin:36px 0 0;font-size:30px;color:#641B32">3. How we use it</h2><p style="margin:10px 0 0;color:#4A4348">[Your policy text for this section. Have it reviewed before publishing.]</p><h2 id="s3" class="serif" style="margin:36px 0 0;font-size:30px;color:#641B32">4. WhatsApp conversations</h2><p style="margin:10px 0 0;color:#4A4348">[Your policy text for this section. Have it reviewed before publishing.]</p><h2 id="s4" class="serif" style="margin:36px 0 0;font-size:30px;color:#641B32">5. Cookies &amp; analytics</h2><p style="margin:10px 0 0;color:#4A4348">[Your policy text for this section. Have it reviewed before publishing.]</p><h2 id="s5" class="serif" style="margin:36px 0 0;font-size:30px;color:#641B32">6. Your rights</h2><p style="margin:10px 0 0;color:#4A4348">[Your policy text for this section. Have it reviewed before publishing.]</p><h2 id="s6" class="serif" style="margin:36px 0 0;font-size:30px;color:#641B32">7. Contact</h2><p style="margin:10px 0 0;color:#4A4348">[Your policy text for this section. Have it reviewed before publishing.]</p></div></div>
</section>
<section style="max-width:1400px;margin:20px auto 0;background:#641B32;color:#FFFFFF;border-radius:18px;padding:56px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div><h2 class="serif" style="margin:0;font-size:44px;line-height:1.05">Your Jawai escape <i>begins here</i></h2><p style="margin:10px 0 0;color:#EAE0E3">Write to us on WhatsApp — dates, rooms, safaris, a birthday to remember. Someone from our team replies personally.</p></div>
<a class="pill" href="https://wa.me/<?= e($waNum) ?>?text=Hi%20%C3%89LAN%20team%2C%0A%0AI%20have%20a%20question%20about%20your%20policies.%0A%0AThanks!" style="background:#FFFFFF;color:#641B32;min-height:54px;padding:0 32px;font-size:15px">Chat with us on WhatsApp</a>
</section>
<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
