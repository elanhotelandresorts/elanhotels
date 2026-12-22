<?php
declare(strict_types=1);

/**
 * Shared top navigation bar inside <header>.
 * Optional overrides: $navConfig = ['variant' => 'home'|'resort'|'inner', 'logo' => '...', 'logo_alt' => '...', 'wa_href' => '...', 'wa_label' => '...', 'wa_dyn' => bool]
 */
$navVariant = $navConfig['variant'] ?? 'inner';
$navLogo = $navConfig['logo'] ?? 'assets/elan-logo-white.png';
$navLogoAlt = $navConfig['logo_alt'] ?? 'ÉLAN by DSR Hotels & Group';
$navHomeHref = ($navVariant === 'home') ? '#' : 'index.html';
$navWaHref = $navConfig['wa_href'] ?? wa_url(
    $settings['whatsapp_number'] ?? '91XXXXXXXXXX',
    "Hi ÉLAN team,\n\nI'm looking at a stay with you in Jawai.\n\nCould you share availability, room options and prices?\n\nThanks!"
);
$navWaLabel = $navConfig['wa_label'] ?? ($navVariant === 'resort' ? 'Book on WhatsApp' : 'WhatsApp us');
$navWaDyn = !empty($navConfig['wa_dyn']);

if ($navVariant === 'resort') {
    $navStyle = 'position:absolute;top:20px;left:24px;right:24px;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:10px 20px;border-radius:12px;background:rgba(255,255,255,0.12);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.18)';
    $logoHeight = '48px';
    $linksStyle = 'display:flex;gap:32px;font-size:13px;font-weight:600;letter-spacing:0.1em';
} else {
    $navStyle = 'position:absolute;top:18px;left:22px;right:22px;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:10px 18px;border-radius:12px;background:rgba(66,16,32,0.62);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.16)' . ($navVariant === 'inner' ? ';z-index:2' : '');
    $logoHeight = '44px';
    $linksStyle = $navVariant === 'home'
        ? 'display:flex;gap:30px;font-size:13px;font-weight:600;letter-spacing:0.08em'
        : 'display:flex;gap:28px;font-size:13px;font-weight:600;letter-spacing:0.08em';
}
?>
<nav aria-label="Main" style="<?= $navStyle ?>">
<a href="<?= e($navHomeHref) ?>" aria-label="ÉLAN home" style="display:block"><img src="<?= e($navLogo) ?>" alt="<?= e($navLogoAlt) ?>" style="height:<?= $logoHeight ?>;width:auto;display:block"></a>
<div class="hide-sm" style="<?= $linksStyle ?>">
<a href="resorts.html" style="color:#FFFFFF;text-decoration:none">OUR RESORTS</a>
<a href="experiences.html" style="color:#FFFFFF;text-decoration:none">EXPERIENCES</a>
<a href="explore-jawai.html" style="color:#FFFFFF;text-decoration:none">EXPLORE JAWAI</a>
<a href="journal.html" style="color:#FFFFFF;text-decoration:none">JOURNAL</a>
<a href="about.html" style="color:#FFFFFF;text-decoration:none">ABOUT</a>
</div>
<a class="pill" href="<?= e($navWaHref) ?>"<?= $navWaDyn ? ' data-wa-dyn' : '' ?> style="background:#FFFFFF;color:#641B32;min-height:40px"><?= e($navWaLabel) ?></a>
</nav>
