<?php
declare(strict_types=1);
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '91XXXXXXXXXX')) ?: '91XXXXXXXXXX';
require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#13222E;background:#F5F1EA;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:420px;border-radius:18px;overflow:hidden;background:#0E2A3D;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => 'https://wa.me/' . $waNum . '?text=Hi%20%C3%89LAN%20team%2C%0A%0AI%20was%20looking%20for%20a%20page%20on%20your%20website%20and%20could%20not%20find%20it.%0A%0AThanks!'];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px">
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">This trail goes nowhere.</h1>
<p style="margin:16px 0 0;font-size:17px;color:#C9D6DC;max-width:600px">The page you are looking for has moved or never existed. Try one of these instead.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FCFAF6;color:#13222E;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:12px"><a class="pill" href="index.html" style="background:#0E2A3D;color:#FFFFFF">Back to home</a><a class="pill" href="resorts.html" style="border:1px solid #CFC7B8;color:#0E2A3D">Our resorts</a><a class="pill" href="experiences.html" style="border:1px solid #CFC7B8;color:#0E2A3D">Experiences</a><a class="pill" href="https://wa.me/<?= e($waNum) ?>?text=Hi%20%C3%89LAN%20team%2C%0A%0AI%20was%20looking%20for%20a%20page%20on%20your%20website%20and%20could%20not%20find%20it.%0A%0AThanks!" style="border:1px solid #CFC7B8;color:#0E2A3D">WhatsApp us</a></div>
</section>
<section style="max-width:1400px;margin:20px auto 0;background:#0E2A3D;color:#FFFFFF;border-radius:18px;padding:56px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:28px">
<div><h2 class="serif" style="margin:0;font-size:44px;line-height:1.05">Your Jawai escape <i>begins here</i></h2><p style="margin:10px 0 0;color:#C9D6DC">Write to us on WhatsApp — dates, rooms, safaris, a birthday to remember. Someone from our team replies personally.</p></div>
<a class="pill" href="https://wa.me/<?= e($waNum) ?>?text=Hi%20%C3%89LAN%20team%2C%0A%0AI%20was%20looking%20for%20a%20page%20on%20your%20website%20and%20could%20not%20find%20it.%0A%0AThanks!" style="background:#FFFFFF;color:#0E2A3D;min-height:54px;padding:0 32px;font-size:15px">Chat with us on WhatsApp</a>
</section>
<?php
$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
