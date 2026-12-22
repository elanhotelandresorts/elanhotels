<?php
declare(strict_types=1);

/**
 * Shared <head> + opening <body> partial.
 * Expects: $pageMeta (array), $settings (array), $baseUrl (string).
 */
$archetype = $pageMeta['archetype'] ?? 'inner';
$title = $pageMeta['title'] ?? 'ÉLAN Jawai';
$description = $pageMeta['description'] ?? '';
$canonical = $pageMeta['canonical'] ?? abs_url($baseUrl, '/');
$robots = $pageMeta['robots'] ?? 'index, follow, max-image-preview:large';
$ogType = $pageMeta['og_type'] ?? 'website';
$ogImage = abs_url($baseUrl, $pageMeta['og_image'] ?? 'assets/img/resort-at-dusk.jpg');
$preloadImage = $pageMeta['preload_image'] ?? '';
$dataPage = $pageMeta['data_page'] ?? '';
$jsonLdGraph = $pageMeta['json_ld'] ?? [];
$siteName = $settings['site_name'] ?? 'ÉLAN Jawai';
$themeColor = '#641B32';
$gscVerify = trim((string) ($settings['google_site_verification'] ?? ''));
$manropeWeights = ($archetype === 'resort') ? '400;500;600' : '400;500;600;700';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<meta name="theme-color" content="<?= e($themeColor) ?>">
<?php if ($gscVerify !== ''): ?>
<meta name="google-site-verification" content="<?= e($gscVerify) ?>">
<?php endif; ?>
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:title" content="<?= e(!empty($pageMeta['og_title']) ? $pageMeta['og_title'] : $title) ?>">
<meta property="og:description" content="<?= e(!empty($pageMeta['og_description']) ? $pageMeta['og_description'] : $description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php if ($preloadImage !== ''): ?>
<link rel="preload" as="image" href="<?= e($preloadImage) ?>" fetchpriority="high">
<?php endif; ?>
<?php if ($jsonLdGraph !== []): ?>
<script type="application/ld+json"><?= encode_json_ld($jsonLdGraph) ?></script>
<?php endif; ?>
<link rel="icon" href="assets/elan-logo-navy.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@<?= $manropeWeights ?>&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#FAF9F6;color:#262522}
a{color:#641B32}a:hover{color:#421020}
.serif{font-family:'Cormorant Garamond',Georgia,serif;font-weight:500}
<?php if ($archetype === 'home'): ?>
.pill{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 22px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;box-sizing:border-box;font-family:inherit;cursor:pointer}
.fld{display:flex;flex-direction:column;gap:2px;flex:1 1 160px;padding:12px 20px;font-size:12px;font-weight:600;color:#76716A}
.fld select,.fld input{background:transparent;border:0;color:#262522;font:inherit;font-size:15px;font-weight:600;min-height:30px;padding:0}
a:focus-visible,button:focus-visible,select:focus-visible,input:focus-visible{outline:3px solid #641B32;outline-offset:2px}
@media (max-width:1024px){.hide-sm{display:none !important}}
<?php elseif ($archetype === 'resort'): ?>
.pill{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 20px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;box-sizing:border-box;font-family:inherit;cursor:pointer}
.bk{display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:600;color:#76716A}
.bk input,.bk select{min-height:48px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF;padding:0 12px;font:inherit;font-size:15px;font-weight:500;color:#262522}
a:focus-visible,button:focus-visible,select:focus-visible,input:focus-visible{outline:3px solid #641B32;outline-offset:2px}
@media (max-width:1024px){.hide-sm{display:none !important}}
<?php else: ?>
.pill{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 22px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;box-sizing:border-box;font-family:inherit;cursor:pointer}
.lbl{font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A}
details summary{cursor:pointer;font-weight:600;list-style:none}details summary::-webkit-details-marker{display:none}
a:focus-visible,button:focus-visible,summary:focus-visible{outline:3px solid #641B32;outline-offset:2px}
@media (max-width:1024px){.hide-sm{display:none !important}}
@media (max-width:760px){.sec{padding:40px 24px !important}}
<?php endif; ?>
h1 i,h2 i{font-style:italic;font-weight:500}h1{letter-spacing:-0.01em}
@keyframes elanDrift{from{transform:scale(1)}to{transform:scale(1.07)}}
header [data-picture-slot]{animation:elanDrift 26s ease-in-out infinite alternate;transform-origin:60% 40%}
@keyframes elanRise{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
header h1,header p{animation:elanRise 1.1s cubic-bezier(.2,.7,.2,1) both}header p{animation-delay:.15s}
.lbl::before{content:"";display:inline-block;width:28px;height:1px;background:#641B32;vertical-align:middle;margin-right:12px}
.pill{transition:transform .35s ease,box-shadow .35s ease}.pill:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(66,16,32,.16)}
@media (prefers-reduced-motion:reduce){*{animation:none !important;transition:none !important}}
</style>
<link rel="stylesheet" href="assets/site.css?v=20261222">
<link rel="stylesheet" href="assets/mobile.css?v=20261222">
</head>
<body data-page="<?= e($dataPage) ?>"<?= !empty($pageMeta['wa_num']) ? ' data-wa-num="' . e((string) $pageMeta['wa_num']) . '"' : '' ?>>
