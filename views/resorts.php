<?php
declare(strict_types=1);

/**
 * Our Resorts Comparison Page (resorts.html)
 */
$waNum = $settings['whatsapp_number'] ?? '91XXXXXXXXXX';
$compareWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI'm trying to choose between Élan Luxuria and Élan Vanya. Could you help?\n\nThanks!");

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#252124;background:#FFFFFF;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#641B32;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $compareWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#F6EFF1;margin-bottom:14px"><a href="index.html" style="color:#F6EFF1">Home</a> / Our resorts</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Our resorts, <i>side by side</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#EAE0E3;max-width:600px">Two places to stay, a short drive apart. Both can arrange the leopard safari and everything else Jawai has to offer.</p>
</div>
</header>

<?php foreach ($resorts as $idx => $r):
    $highlights = json_decode_array($r['highlights_json'] ?? null, ['[Rooms: number and types]', '[What makes it different]', '[Safari: from the resort / nearby]']);
    $rWa = wa_url($waNum, "Hi ÉLAN team,\n\nI'm looking at {$r['name']}. Could you share availability and prices?\n\nThanks!");
    $isEven = ($idx % 2 === 0);
    $bg = $isEven ? '#EAE4E6' : '#F2EFEC';
    $imgBlock = '<div style="flex:1 1 480px;min-width:0"><div data-picture-slot style="width:100%;aspect-ratio:3 / 2;border-radius:12px;background:' . $bg . ';color:#641B32;padding:12px;font-size:12px;box-sizing:border-box;">' .
        (!empty($r['cover_image']) ? '<img src="' . e($r['cover_image']) . '" alt="' . e($r['name']) . ' in ' . e($r['location']) . '" loading="lazy" decoding="async">' : e($r['name']) . ' — best wide photo') .
        '</div></div>';
    $txtBlock = '<div style="flex:1 1 400px;min-width:0"><div class="lbl">' . e(mb_strtoupper($r['location'], 'UTF-8')) . '</div><h2 class="serif" style="margin:10px 0 0;font-size:48px;line-height:1.08;color:#641B32">' . e($r['name']) . '</h2><p style="margin:14px 0 0;color:#4A4348;font-size:16px;max-width:680px">' . e($r['short_description'] ?? '') . '</p><ul style="margin:14px 0 0;padding:0;list-style:none">';
    foreach ($highlights as $h) {
        $txtBlock .= '<li style="padding:10px 0;border-top:1px solid #E9E3E5;color:#4A4348">' . e((string) $h) . '</li>';
    }
    $txtBlock .= '</ul><div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:22px"><a class="pill" href="' . e($r['slug']) . '.html" style="background:#641B32;color:#FFFFFF">See the resort</a><a class="pill" href="' . e($rWa) . '" style="border:1px solid #E9E3E5;color:#641B32">Ask the price</a></div></div>';
?>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:<?= $isEven ? 'wrap' : 'wrap-reverse' ?>;gap:56px;align-items:center"><?= $isEven ? ($imgBlock . $txtBlock) : ($txtBlock . $imgBlock) ?></div>
</section>
<?php endforeach; ?>

<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#F2EFEC;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center"><div style="flex:1 1 420px;min-width:0"><h2 class="serif" style="margin:0px 0 0;font-size:46px;line-height:1.08;color:#641B32">Not sure which <i>suits you</i>?</h2><p style="margin:14px 0 0;color:#4A4348;font-size:16px;max-width:680px">Tell us who is coming and what you would like to do. We will suggest the right resort — honestly, even if it is the smaller room.</p></div><div style="flex:1 1 420px;min-width:0"><div style="display:flex;justify-content:flex-end"><a class="pill" href="<?= e($compareWaHref) ?>" style="background:#641B32;color:#FFFFFF">Help me choose</a></div></div></div>
</section>

<?php
$ctaVariant = 'inner';
$ctaWaHref = $compareWaHref;
$ctaWaDyn = false;
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
