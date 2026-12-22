<?php
declare(strict_types=1);

/**
 * Shared top navigation bar inside <header>.
 * Structure: HOME | OUR RESORTS (Luxuria, Vanya, Kadambagh) | EXPERIENCES | JOURNAL | DSR HOTELS & GROUP | INVESTOR RELATIONS | CONTACT | ENQUIRE NOW
 */
$navVariant = $navConfig['variant'] ?? 'inner';
$navLogo = $navConfig['logo'] ?? 'assets/elan-logo-white.png';
$navLogoAlt = $navConfig['logo_alt'] ?? 'ÉLAN by DSR Hotels & Group';
$navHomeHref = ($navVariant === 'home') ? 'index.html' : 'index.html';
$navWaHref = $navConfig['wa_href'] ?? wa_url(
    $settings['whatsapp_number'] ?? '917737759884',
    "Hi ÉLAN team,\n\nI'm looking at a stay with ÉLAN Hotels & Resorts.\n\nCould you share availability, room options and prices?\n\nThanks!"
);
$navWaLabel = $navConfig['wa_label'] ?? 'Enquire Now';
$navWaDyn = !empty($navConfig['wa_dyn']);
$curSlug = isset($slug) ? (string) $slug : '';

$navStyle = 'position:absolute;top:18px;left:22px;right:22px;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:10px 18px;border-radius:12px;background:rgba(38,37,34,0.68);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.16);z-index:30';
$logoHeight = ($navVariant === 'resort') ? '42px' : '40px';
$linksStyle = 'display:flex;align-items:center;gap:20px;font-size:12px;font-weight:600;letter-spacing:0.08em';
$isResortActive = in_array($curSlug, ['resorts', 'elan-luxuria', 'elan-vanya', 'elan-kadambagh'], true);
?>
<nav aria-label="Main" style="<?= $navStyle ?>">
<a href="<?= e($navHomeHref) ?>" aria-label="ÉLAN home" style="display:block;flex:none"><img src="<?= e($navLogo) ?>" alt="<?= e($navLogoAlt) ?>" style="height:<?= $logoHeight ?>;width:auto;display:block"></a>
<div class="hide-sm" style="<?= $linksStyle ?>">
<a class="nav-top-link<?= $curSlug === 'index' ? ' nav-active' : '' ?>" href="index.html" style="color:#FFFFFF;text-decoration:none">HOME</a>
<div class="nav-dd">
<button type="button" class="nav-dd-btn<?= $isResortActive ? ' nav-active' : '' ?>" aria-haspopup="true" aria-expanded="false">OUR RESORTS <svg aria-hidden="true" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></button>
<div class="nav-dd-menu" role="menu">
<a role="menuitem" href="elan-luxuria.html"><strong>ÉLAN Luxuria</strong><span>Jawai Bandh, Rajasthan</span></a>
<a role="menuitem" href="elan-vanya.html"><strong>ÉLAN Vanya</strong><span>Jawai, Rajasthan</span></a>
<a role="menuitem" href="elan-kadambagh.html"><strong>ÉLAN Kadambagh</strong><span>Sariska, Rajasthan</span></a>
<div class="nav-dd-sep" aria-hidden="true"></div>
<a role="menuitem" href="resorts.html"><strong>Compare All Resorts</strong><span>Explore the full portfolio</span></a>
</div>
</div>
<a class="nav-top-link<?= in_array($curSlug, ['experiences', 'leopard-safari', 'wildlife-photography', 'nature-landscapes', 'village-culture'], true) ? ' nav-active' : '' ?>" href="experiences.html" style="color:#FFFFFF;text-decoration:none">EXPERIENCES</a>
<a class="nav-top-link<?= in_array($curSlug, ['experience-gallery', 'gallery'], true) ? ' nav-active' : '' ?>" href="experience-gallery.html" style="color:#FFFFFF;text-decoration:none">EXPERIENCE GALLERY</a>
<a class="nav-top-link<?= $curSlug === 'journal' ? ' nav-active' : '' ?>" href="journal.html" style="color:#FFFFFF;text-decoration:none">JOURNAL</a>
<a class="nav-top-link<?= $curSlug === 'dsr-group' ? ' nav-active' : '' ?>" href="dsr-group.html" style="color:#FFFFFF;text-decoration:none">DSR HOTELS &amp; GROUP</a>
<a class="nav-top-link<?= $curSlug === 'investors' ? ' nav-active' : '' ?>" href="investors.html" style="color:#FFFFFF;text-decoration:none">INVESTOR RELATIONS</a>
<a class="nav-top-link<?= $curSlug === 'contact' ? ' nav-active' : '' ?>" href="contact.html" style="color:#FFFFFF;text-decoration:none">CONTACT</a>
</div>
<a class="pill" href="<?= e($navWaHref) ?>"<?= $navWaDyn ? ' data-wa-dyn' : '' ?> style="background:#641B32;color:#FFFFFF;min-height:40px;padding:0 20px;font-size:13px;flex:none"><?= e($navWaLabel) ?></a>
</nav>
