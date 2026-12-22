<?php
declare(strict_types=1);

/**
 * Our Resorts Comparison Page (resorts.html)
 */
$waNum = $settings['whatsapp_number'] ?? '917737759884';
$compareWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI'm choosing between ÉLAN Luxuria, ÉLAN Vanya and ÉLAN Kadambagh. Could you help?\n\nThanks!");

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $compareWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#FAF9F6;margin-bottom:14px"><a href="index.html" style="color:#FAF9F6">Home</a> / Our resorts</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Our resorts, <i>side by side</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#DFD7CE;max-width:640px">Three distinctive destinations across Rajasthan — ÉLAN Luxuria and ÉLAN Vanya in Jawai, and ÉLAN Kadambagh in Sariska.</p>
</div>
</header>

<?php foreach ($resorts as $idx => $r):
    $highlights = json_decode_array($r['highlights_json'] ?? null, []);
    $rPhone = preg_replace('/[^0-9]/', '', (string) ($r['phone'] ?? ''));
    if (strlen($rPhone) === 10) $rPhone = '91' . $rPhone;
    $rWaNum = (strlen($rPhone) >= 10) ? $rPhone : $waNum;
    $rWa = wa_url($rWaNum, "Hi ÉLAN team,\n\nI'm looking at {$r['name']} in {$r['location']}. Could you share availability and prices?\n\nThanks!");
    $isEven = ($idx % 2 === 0);
    $bg = $isEven ? '#E9E4DC' : '#F3EFE9';
    $imgBlock = '<div style="flex:1 1 480px;min-width:0">' .
        (!empty($r['cover_image'])
            ? '<div data-picture-slot style="width:100%;aspect-ratio:3 / 2;border-radius:12px;background:' . $bg . '"><img src="' . e($r['cover_image']) . '" alt="' . e($r['name']) . ' in ' . e($r['location']) . '" loading="lazy" decoding="async"></div>'
            : '<div style="width:100%;aspect-ratio:3 / 2;border-radius:12px;background:' . $bg . ';display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px;text-align:center;color:#76716A"><div style="font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#641B32">' . e($r['location_full'] ?? $r['location']) . '</div><div class="serif" style="font-size:34px;color:#262522;margin-top:6px">' . e($r['name']) . '</div><div style="font-size:13px;margin-top:6px">Curated photography managed in Admin CMS</div></div>') .
        '</div>';
    $txtBlock = '<div style="flex:1 1 400px;min-width:0"><div class="lbl">' . e(mb_strtoupper($r['location'], 'UTF-8')) . '</div><h2 class="serif" style="margin:10px 0 0;font-size:48px;line-height:1.08;color:#262522">' . e($r['name']) . '</h2><p style="margin:14px 0 0;color:#4D4A45;font-size:16px;max-width:680px">' . e($r['short_description'] ?? '') . '</p><ul style="margin:14px 0 0;padding:0;list-style:none">';
    foreach ($highlights as $h) {
        $txtBlock .= '<li style="padding:10px 0;border-top:1px solid #E9E4DC;color:#4D4A45">' . e((string) $h) . '</li>';
    }
    $txtBlock .= '</ul><div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:22px"><a class="pill" href="' . e($r['slug']) . '.html" style="background:#641B32;color:#FFFFFF">See the resort</a><a class="pill" href="' . e($rWa) . '" style="border:1px solid #E9E4DC;color:#641B32">Ask the price</a></div></div>';
?>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:<?= $isEven ? 'wrap' : 'wrap-reverse' ?>;gap:56px;align-items:center"><?= $isEven ? ($imgBlock . $txtBlock) : ($txtBlock . $imgBlock) ?></div>
</section>
<?php endforeach; ?>

<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#F3EFE9;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center"><div style="flex:1 1 420px;min-width:0"><h2 class="serif" style="margin:0px 0 0;font-size:46px;line-height:1.08;color:#262522">Not sure which <i>suits you</i>?</h2><p style="margin:14px 0 0;color:#4D4A45;font-size:16px;max-width:680px">Tell us who is coming and what you would like to do. We will suggest the right resort — honestly, even if it is the smaller room.</p></div><div style="flex:1 1 420px;min-width:0"><div style="display:flex;justify-content:flex-end"><a class="pill" href="<?= e($compareWaHref) ?>" style="background:#641B32;color:#FFFFFF">Help me choose</a></div></div></div>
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
