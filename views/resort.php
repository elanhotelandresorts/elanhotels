<?php
declare(strict_types=1);

/**
 * Dynamic Resort Detail View (serves elan-luxuria.html, elan-vanya.html, and any future DB resort).
 * Expects: $settings, $baseUrl, $pageMeta, $resort, $rooms, $resortFaqs, $siblingResorts, $resortGallery
 */
$slug = (string) $resort['slug'];
$name = (string) $resort['name'];
$isLuxuria = ($slug === 'elan-luxuria');
$isVanya = ($slug === 'elan-vanya');
$isKadambagh = ($slug === 'elan-kadambagh');
$defaultPhone = $isVanya ? '+91 63774 55883' : ($isKadambagh ? '+91 90018 53884' : '+91 77377 59884');
$phoneDisplay = !empty($resort['phone']) ? (string) $resort['phone'] : $defaultPhone;
$waNum = ResortRepository::whatsappDigits($resort, preg_replace('/[^0-9]/', '', $defaultPhone));
$checkInTime = !empty($resort['check_in_time']) ? (string) $resort['check_in_time'] : '1:00 PM';
$checkOutTime = !empty($resort['check_out_time']) ? (string) $resort['check_out_time'] : '11:00 AM';
$waMsg = trim((string) ($resort['whatsapp_message'] ?? ''));
if ($waMsg === '') {
    $destLabel = $isKadambagh ? 'Sariska' : 'Jawai';
    $waMsg = "Hi {$name} team,\n\nI'm enquiring about a stay at {$name} in {$destLabel}.\n\nCheck-in (1:00 PM): [flexible]\nCheck-out (11:00 AM): [flexible]\nGuests: 2 adults\nRooms: 1 room\n\nCould you share availability, room options and tariff?\n\nThanks!";
}
$waHref = wa_url($waNum, $waMsg);
$amenities = json_decode_array($resort['amenities_json'] ?? null, []);
$emailDisplay = $isVanya ? 'elanvanya@gmail.com' : ($settings['email_address'] ?? 'contact@dsrgroup.org.in');
$policyHref = $isVanya ? 'booking-policy.html#elan-vanya-policy' : 'booking-policy.html';

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:24px;box-sizing:border-box">

<!-- HERO SLIDER (Server-side pre-rendered for instant LCP & zero CLS) -->
<?php
$heroSlides = array_slice($resortGallery ?? [], 0, 3);
$editorialFeatures = array_values(array_filter($resortGallery ?? [], static function (array $img): bool {
    return in_array($img['category'] ?? '', ['Architecture', 'Bath & Wellness', 'Pool & Dining', 'Dining', 'Experiences'], true);
}));
?>
<header style="position:relative;max-width:1392px;margin:0 auto;height:620px;border-radius:20px 20px 0 0;overflow:hidden;background:#262522;color:#FFFFFF">
<?php if ($isKadambagh): ?>
<video id="kadambagh-hero-video" autoplay muted loop playsinline preload="metadata" poster="assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg" aria-label="Wilderness leopard walking — ÉLAN Kadambagh Sariska" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;pointer-events:none">
<source src="assets/video/kadambagh-leopard-hero.mp4" type="video/mp4">
</video>
<div style="position:absolute;inset:0;background:rgba(38,37,34,0.48);pointer-events:none"></div>
<?php else: ?>
<?php for ($si = 0; $si < 3; $si++):
    $sl = $heroSlides[$si] ?? null;
?>
<div data-slide="<?= $si ?>" data-picture-slot style="position:absolute;inset:0;background:#262522;color:#DFD7CE;display:flex;align-items:flex-end;justify-content:flex-end;padding:20px;font-size:13px;opacity:<?= $si === 0 ? '1' : '0' ?>;transition:opacity 1s ease"><?php if ($sl): ?><img src="<?= e($sl['file_path']) ?>" alt="<?= e($sl['alt_text'] ?? $name) ?>" width="<?= (int) ($sl['width'] ?? 1920) ?>" height="<?= (int) ($sl['height'] ?? 1280) ?>" loading="<?= $si === 0 ? 'eager' : 'lazy' ?>"<?= $si === 0 ? ' fetchpriority="high"' : '' ?> decoding="async" style="object-position:center 55%"><?php else: ?>Photo <?= $si + 1 ?> — <?= e($name) ?><?php endif; ?></div>
<?php endfor; ?>
<div style="position:absolute;inset:0;background:rgba(38,37,34,0.42);pointer-events:none"></div>
<?php endif; ?>
<?php
$navConfig = [
    'variant' => 'resort',
    'logo' => $resort['logo_path'] ?: 'assets/elan-logo-white.png',
    'logo_alt' => $name . ' Jawai, by DSR Hotels & Group',
    'wa_href' => $waHref,
    'wa_label' => 'Book on WhatsApp',
    'wa_dyn' => true,
];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<?php if (!$isKadambagh): ?>
<button aria-label="Previous photo" data-act="prev" style="position:absolute;z-index:3;left:24px;top:50%;width:44px;height:44px;border-radius:50%;border:0;background:#641B32;color:#FFFFFF;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 5l-7 7 7 7"/></svg></button>
<button aria-label="Next photo" data-act="next" style="position:absolute;z-index:3;right:24px;top:50%;width:44px;height:44px;border-radius:50%;border:0;background:#641B32;color:#FFFFFF;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"/></svg></button>
<?php endif; ?>
<div style="position:absolute;left:24px;right:24px;top:<?= ($isLuxuria || $isVanya) ? '155px' : '220px' ?>;text-align:center;max-width:820px;margin:0 auto">
<nav aria-label="Breadcrumb" style="font-size:13px;color:#FAF9F6;margin-bottom:10px"><a href="index.html" style="color:#FAF9F6">Home</a> / <a href="resorts.html" style="color:#FAF9F6">Our resorts</a> / <?= e($name) ?></nav>
<div style="font-size:12px;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#DFD7CE"><?= e($resort['hero_kicker'] ?? 'your Jawai retreat') ?></div>
<?php if ($isLuxuria): ?>
<h1 class="serif" style="margin:8px 0 0;font-size:clamp(42px,5.5vw,76px);line-height:1.02">Where Wilderness Meets <i>Refined Luxury</i></h1>
<p style="margin:14px auto 0;max-width:660px;font-size:16px;color:#FAF9F6">Discover a quieter side of Rajasthan at ÉLAN Luxuria Jawai, where thoughtfully designed accommodation, dramatic granite landscapes and immersive nature experiences come together.</p>
<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:22px">
<a href="#sec-rooms" class="pill" style="background:#FFFFFF;color:#641B32;min-height:44px">Explore Our Accommodation</a>
<a href="<?= e($waHref) ?>" data-wa-dyn class="pill" style="background:#641B32;color:#FFFFFF;border:1px solid rgba(255,255,255,0.45);min-height:44px">Enquire for a Stay</a>
<button type="button" class="pill" data-open-gallery="<?= e($slug) ?>" style="border:1px solid rgba(255,255,255,0.7);color:#FFFFFF;background:rgba(38,37,34,0.40);min-height:44px;font-family:inherit;cursor:pointer">View all photos</button>
</div>
<?php elseif ($isVanya): ?>
<h1 class="serif" style="margin:8px 0 0;font-size:clamp(42px,5.5vw,76px);line-height:1.02">Where the Wild Finds <i>Its Luxury.</i></h1>
<p style="margin:14px auto 0;max-width:660px;font-size:16px;color:#FAF9F6">Discover the natural beauty of Jawai at ÉLAN Vanya, a nature-inspired resort where peaceful surroundings, thoughtful hospitality and memorable experiences come together.</p>
<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:22px">
<a href="#sec-overview" class="pill" style="background:#FFFFFF;color:#641B32;min-height:44px">Explore the Resort</a>
<a href="<?= e($waHref) ?>" data-wa-dyn class="pill" style="background:#641B32;color:#FFFFFF;border:1px solid rgba(255,255,255,0.45);min-height:44px">Plan Your Stay</a>
<button type="button" class="pill" data-open-gallery="<?= e($slug) ?>" style="border:1px solid rgba(255,255,255,0.7);color:#FFFFFF;background:rgba(38,37,34,0.40);min-height:44px;font-family:inherit;cursor:pointer">View all photos</button>
</div>
<?php else: ?>
<h1 class="serif" style="margin:4px 0 0;font-size:clamp(48px,6vw,84px);line-height:1"><?= e(mb_strtoupper($name, 'UTF-8')) ?></h1>
<div style="margin-top:10px;font-size:16px;font-weight:600"><?= e($resort['location_full'] ?? $resort['location']) ?></div>
<button type="button" class="pill" data-open-gallery="<?= e($slug) ?>" style="margin-top:22px;border:1px solid rgba(255,255,255,0.7);color:#FFFFFF;background:rgba(38,37,34,0.40);min-height:40px;font-family:inherit;cursor:pointer">View all photos</button>
<?php endif; ?>
</div>
<?php if (!$isKadambagh): ?>
<div style="position:absolute;left:0;right:0;bottom:22px;display:flex;justify-content:center"><button aria-label="Show photo 1" data-active="1" data-grp="dots" data-i="0" style="width:28px;height:44px;border:0;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center"><span style="width:8px;height:8px;border-radius:50%;background:#FFFFFF"></span></button><button aria-label="Show photo 2" data-grp="dots" data-i="1" style="width:28px;height:44px;border:0;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center"><span style="width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,0.45)"></span></button><button aria-label="Show photo 3" data-grp="dots" data-i="2" style="width:28px;height:44px;border:0;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center"><span style="width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,0.45)"></span></button></div>
<?php endif; ?>
</header>

<!-- TABS -->
<div style="max-width:1392px;margin:0 auto;background:#FAF9F6;border-bottom:1px solid #E9E4DC;display:flex;flex-wrap:wrap">
<button data-active="1" data-grp="tabs" data-i="0" data-scroll-to="#sec-overview" aria-pressed="true" style="flex:1 1 110px;min-height:60px;border:0;border-right:1px solid #E9E4DC;border-bottom:2px solid #641B32;background:none;font-family:inherit;font-size:14px;font-weight:700;color:#641B32;cursor:pointer">Overview</button><button data-grp="tabs" data-i="1" data-scroll-to="#sec-rooms" aria-pressed="false" style="flex:1 1 110px;min-height:60px;border:0;border-right:1px solid #E9E4DC;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Rooms</button><?php if ($isLuxuria || $isVanya): ?><button data-grp="tabs" data-i="2" data-scroll-to="#sec-dining" aria-pressed="false" style="flex:1 1 110px;min-height:60px;border:0;border-right:1px solid #E9E4DC;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Dining</button><?php endif; ?><button data-grp="tabs" data-i="3" data-scroll-to="#sec-experiences" aria-pressed="false" style="flex:1 1 110px;min-height:60px;border:0;border-right:1px solid #E9E4DC;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Experiences</button><button data-grp="tabs" data-i="4" data-scroll-to="#sec-location" aria-pressed="false" style="flex:1 1 110px;min-height:60px;border:0;border-right:1px solid #E9E4DC;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Location</button><button data-grp="tabs" data-i="5" data-scroll-to="#sec-gallery" aria-pressed="false" style="flex:1 1 110px;min-height:60px;border:0;border-right:1px solid #E9E4DC;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Gallery</button>
<a href="<?= e($waHref) ?>" data-wa-dyn style="flex:1 1 180px;display:flex;align-items:center;justify-content:center;gap:8px;min-height:60px;background:#641B32;color:#FFFFFF;font-size:14px;font-weight:600;text-decoration:none">Enquire on WhatsApp</a>
</div>

<!-- BODY -->
<div style="max-width:1392px;margin:0 auto;background:#FAF9F6;border-radius:0 0 20px 20px;padding:56px;box-sizing:border-box;display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start">
<main style="flex:999 1 560px;min-width:0">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A;margin-bottom:8px">INTRODUCTION</div>
<h2 id="sec-overview" class="serif" style="margin:0;font-size:44px;line-height:1.1;color:#262522"><?= strip_tags((string) ($resort['headline'] ?? $name), '<i><em>') ?></h2>
<div style="display:flex;flex-wrap:wrap;gap:24px;margin-top:18px;font-size:15px;color:#262522">
<span style="display:flex;align-items:center;gap:8px"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#641B32" stroke-width="1.6"><path d="M3 18V8M3 14h18v4M21 18v-4a3 3 0 0 0-3-3h-7v3"/></svg><?= e($resort['room_count_label'] ?? '') ?></span>
<span style="display:flex;align-items:center;gap:8px"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#641B32" stroke-width="1.6"><path d="M9 8a3 3 0 1 0 0-.1M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M17 11a2.5 2.5 0 1 0 0-.1M16 15c2.8 0 5 2 5 5"/></svg><?= e($resort['max_guests_label'] ?? '') ?></span>
<span style="display:flex;align-items:center;gap:8px"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#641B32" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Check-in <?= e($checkInTime) ?> · Check-out <?= e($checkOutTime) ?></span>
</div>
<p style="margin:22px 0 0;color:#4D4A45"><?= e($resort['overview'] ?? '') ?></p>

<?php if (count($editorialFeatures) >= 3):
    $picks = [];
    $seenCats = [];
    foreach ($editorialFeatures as $ef) {
        if ($ef['file_path'] === ($heroSlides[0]['file_path'] ?? '')) continue;
        $catKey = (string) ($ef['category'] ?? '');
        if (isset($seenCats[$catKey])) continue;
        $seenCats[$catKey] = true;
        $picks[] = $ef;
        if (count($picks) === 3) break;
    }
    if ($picks !== []):
?>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:28px">
<?php foreach ($picks as $pk): ?>
<figure style="margin:0">
<div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:10px;background:#F3EFE9"><img src="<?= e($pk['file_path']) ?>" alt="<?= e($pk['alt_text'] ?? '') ?>" width="<?= (int) ($pk['width'] ?? 1600) ?>" height="<?= (int) ($pk['height'] ?? 1065) ?>" loading="lazy" decoding="async"></div>
<figcaption style="margin-top:8px;font-size:13px;color:#76716A"><strong style="color:#641B32"><?= e($pk['category'] ?? '') ?></strong> · <?= e($pk['caption'] ?? '') ?></figcaption>
</figure>
<?php endforeach; ?>
</div>
<?php endif; endif; ?>

<?php if ($isVanya): ?>
<!-- RESORT HIGHLIGHTS (ÉLAN VANYA) -->
<div style="margin-top:44px;padding:28px;border:1px solid #E9E4DC;border-radius:14px;background:#FFFFFF">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">RESORT HIGHLIGHTS</div>
<h3 class="serif" style="margin:6px 0 0;font-size:32px;color:#262522">Everything You Need for a <i>Memorable Stay</i></h3>
<p style="margin:8px 0 0;font-size:14px;color:#4D4A45">Discover a resort experience designed around relaxation, recreation and togetherness.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px;margin-top:16px;font-size:14px">
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">8 thoughtfully designed accommodation units</div>
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">Infinity swimming pool</div>
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">Dedicated kids play area</div>
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">Indoor gaming zone</div>
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">Dune &amp; Flame restaurant</div>
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">Signature resort experiences</div>
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">Wildlife and nature activities</div>
<div style="padding:10px 14px;border-radius:8px;background:#FAF9F6;border:1px solid #E9E4DC">24-hour concierge</div>
</div>
</div>
<?php endif; ?>

<!-- ACCOMMODATION -->
<div style="margin-top:52px">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">ACCOMMODATION</div>
<h3 id="sec-rooms" class="serif" style="margin:6px 0 0;font-size:36px;color:#262522"><?= $isLuxuria ? 'Stay Somewhere <i>Extraordinary</i>' : ($isVanya ? 'Space to Unwind. <i>Comfort to Belong.</i>' : ('Rooms at ' . e($name))) ?></h3>
<?php if ($isLuxuria): ?>
<p style="margin:8px 0 0;color:#4D4A45">Experience thoughtfully designed accommodation inspired by the natural character of Jawai. Discover distinctive interiors, inviting comfort and beautiful surroundings across our two accommodation categories.</p>
<?php elseif ($isVanya): ?>
<p style="margin:8px 0 0;color:#4D4A45">Discover comfortable and thoughtfully designed accommodation at ÉLAN Vanya, with options for couples, families and guests travelling together.</p>
<?php endif; ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;margin-top:20px">
<?php if ($rooms === []): ?>
<?php if ($isKadambagh): ?>
<div style="grid-column:1 / -1;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px">
<figure style="margin:0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;overflow:hidden"><div data-picture-slot style="aspect-ratio:4 / 3;background:#F3EFE9"><img src="assets/img/resorts/kadambagh/arched-pool-suite-interior.jpg" alt="Arched suite interior at ÉLAN Kadambagh Sariska" width="1600" height="1067" loading="lazy" decoding="async"></div><figcaption style="padding:14px 16px;font-size:14px;color:#4D4A45"><strong style="color:#262522;display:block">Arched Suite Interiors</strong>White-brick vaulted architecture with lounge seating.</figcaption></figure>
<figure style="margin:0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;overflow:hidden"><div data-picture-slot style="aspect-ratio:4 / 3;background:#F3EFE9"><img src="assets/img/resorts/kadambagh/private-plunge-pool-cottage.jpg" alt="Private plunge-pool cottage at ÉLAN Kadambagh Sariska" width="1600" height="1060" loading="lazy" decoding="async"></div><figcaption style="padding:14px 16px;font-size:14px;color:#4D4A45"><strong style="color:#262522;display:block">Private Plunge-Pool Cottages</strong>Outdoor veranda seating opening onto a private pool.</figcaption></figure>
<figure style="margin:0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:12px;overflow:hidden"><div data-picture-slot style="aspect-ratio:4 / 3;background:#F3EFE9"><img src="assets/img/resorts/kadambagh/sage-brick-garden-suite.jpg" alt="Garden-view suite at ÉLAN Kadambagh Sariska" width="1600" height="1067" loading="lazy" decoding="async"></div><figcaption style="padding:14px 16px;font-size:14px;color:#4D4A45"><strong style="color:#262522;display:block">Garden-View Suites</strong>Spacious bedrooms opening onto Sariska hill views.</figcaption></figure>
</div>
<div style="grid-column:1 / -1;padding:18px 22px;border:1px dashed #E9E4DC;border-radius:12px;background:#FFFFFF;color:#4D4A45;font-size:14px">Official room category names, dimensions and occupancy details for ÉLAN Kadambagh are managed in the Admin CMS. Call <a href="tel:+919001853884" style="font-weight:700">+91 90018 53884</a> or <a href="<?= e($waHref) ?>" style="font-weight:700">enquire on WhatsApp</a> for current suite availability.</div>
<?php else: ?>
<div style="grid-column:1 / -1;padding:28px;border:1px dashed #E9E4DC;border-radius:14px;background:#FFFFFF;color:#4D4A45">
<strong style="color:#262522">Accommodation categories for <?= e($name) ?> are managed in the Admin CMS.</strong>
<p style="margin:8px 0 0;font-size:14px">Verified suite categories, room dimensions, occupancy and curated photography will appear here once published by management. In the meantime, enquire directly with our hospitality desk for current availability.</p>
</div>
<?php endif; ?>
<?php endif; ?>
<?php foreach ($rooms as $idx => $room):
    $rBg = ($idx % 2 === 0) ? '#F3EFE9' : '#E9E4DC';
    $metaParts = array_filter([$room['size_label'] ?? '', $room['occupancy_label'] ?? '']);
    $roomWa = wa_url($waNum, "Hi ÉLAN team,\n\nI'm interested in {$room['name']} at {$name}, Jawai.\n\nCould you share availability and tariff?\n\nThanks!");
    $roomLower = strtolower((string) $room['name']);
    if ($isVanya) {
        $roomCtaLabel = str_contains($roomLower, 'family') ? 'Explore Family Suites' : 'Explore Superior Room';
    } else {
        $roomCtaLabel = str_contains($roomLower, 'villa') ? 'Explore the Villa' : 'Explore the Suite';
    }
?>
<article style="border:1px solid #E9E4DC;border-radius:14px;overflow:hidden;background:#FFFFFF;display:flex;flex-direction:column">
<div data-picture-slot style="width:100%;aspect-ratio:4 / 3;background:<?= $rBg ?>"><img src="<?= e($room['image_path'] ?: ($isVanya ? 'assets/img/resorts/vanya/four-poster-suite-wide.jpg' : 'assets/img/resorts/luxuria/suite-balcony-wide.jpg')) ?>" alt="<?= e($room['image_alt'] ?? $room['name']) ?>" loading="lazy" decoding="async"></div>
<div style="padding:20px;flex:1;display:flex;flex-direction:column">
<div class="serif" style="font-size:28px;line-height:1.1;color:#641B32"><?= e($room['name']) ?></div>
<div style="font-size:13px;font-weight:600;color:#76716A;margin-top:6px"><?= e(implode(' · ', $metaParts)) ?></div>
<?php if (!empty($room['rate_label'])): ?><div style="margin-top:6px;font-size:14px;font-weight:700;color:#641B32"><?= e($room['rate_label']) ?></div><?php endif; ?>
<?php if (!empty($room['description'])): ?><p style="margin:10px 0 0;font-size:14px;color:#4D4A45"><?= e($room['description']) ?></p><?php endif; ?>
<div style="margin-top:auto;padding-top:16px"><a href="<?= e($roomWa) ?>" class="pill" style="border:1px solid #641B32;color:#641B32;min-height:38px;font-size:13px"><?= e($roomCtaLabel) ?></a></div>
</div>
</article>
<?php endforeach; ?>
</div>
</div>

<!-- AMENITIES -->
<div style="margin-top:52px">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">AMENITIES</div>
<h3 class="serif" style="margin:6px 0 0;font-size:34px;color:#262522"><?= $isLuxuria ? 'Thoughtful Comforts. <i>Effortless Hospitality.</i>' : ($isVanya ? 'Comfort Meets <i>Convenience</i>' : 'Amenities &amp; facilities') ?></h3>
<?php if ($isLuxuria): ?>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:18px">
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">In Your Room</div><ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:14px;line-height:1.9"><li>Television</li><li>Air Conditioning</li><li>Telephone</li><li>Hair Dryer</li></ul></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">Guest Services</div><ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:14px;line-height:1.9"><li>Room Service</li><li>24-Hour Concierge</li><li>Parking</li></ul></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">Everyday Convenience</div><ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:14px;line-height:1.9"><li>Wi-Fi</li><li>Mountain View Dining</li></ul></div>
</div>
<?php elseif ($isVanya): ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin-top:18px">
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">In Your Room</div><ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:14px;line-height:1.9"><li>Television</li><li>Air Conditioning</li><li>Telephone</li><li>Hair Dryer</li><li>Mini Fridge</li></ul></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">Guest Services</div><ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:14px;line-height:1.9"><li>Room Service</li><li>24-Hour Concierge</li><li>Parking</li></ul></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">Leisure &amp; Recreation</div><ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:14px;line-height:1.9"><li>Infinity Pool</li><li>Kids Play Area</li><li>Gaming Zone</li></ul></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">Everyday Convenience</div><ul style="margin:10px 0 0;padding-left:18px;color:#4D4A45;font-size:14px;line-height:1.9"><li>Wi-Fi</li><li>Dune &amp; Flame Dining</li></ul></div>
</div>
<?php else: ?>
<?php if ($amenities === []): ?>
<div style="margin-top:16px;padding:20px;border:1px dashed #E9E4DC;border-radius:10px;background:#FFFFFF;color:#4D4A45;font-size:14px">Verified amenities and dining details for <?= e($name) ?> are awaiting management approval in the Admin CMS.</div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:16px;font-size:15px">
<?php foreach ($amenities as $amenity): ?>
<div style="padding:14px 16px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF"><?= e((string) $amenity) ?></div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php endif; ?>
</div>

<?php if ($isLuxuria): ?>
<!-- DINING -->
<div id="sec-dining" style="margin-top:52px;padding:32px;border:1px solid #E9E4DC;border-radius:16px;background:#FFFFFF">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">A TASTE OF JAWAI</div>
<h3 class="serif" style="margin:6px 0 0;font-size:36px;color:#262522">Mountain View <i>Dining</i></h3>
<p style="margin:12px 0 0;color:#4D4A45">Surrounded by the scenic beauty of Jawai's granite hills, Mountain View Dining offers a welcoming setting to enjoy leisurely meals and memorable culinary moments. Begin your morning with a relaxed breakfast, enjoy a satisfying lunch and end your day with a thoughtfully prepared dinner featuring Indian favourites, traditional Rajasthani specialities, and rotating chef selections.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-top:20px">
<div style="padding:16px;border-radius:10px;background:#F3EFE9"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">Dining Hours</div><div style="margin-top:8px;font-size:14px;color:#262522;line-height:1.8"><strong>Breakfast:</strong> 8:00 AM – 10:30 AM<br><strong>Lunch:</strong> 1:30 PM – 3:30 PM<br><strong>Dinner:</strong> 8:00 PM – 10:00 PM</div></div>
<div style="padding:16px;border-radius:10px;background:#FAF9F6;border:1px solid #E9E4DC"><div style="font-size:12px;font-weight:700;letter-spacing:.1em;color:#641B32;text-transform:uppercase">Dining Highlights</div><ul style="margin:8px 0 0;padding-left:18px;font-size:14px;color:#4D4A45;line-height:1.7"><li>Seasonal breakfast selections</li><li>Indian &amp; Rajasthani specialities</li><li>Fresh salads &amp; traditional accompaniments</li><li>Chef-selected starters, vegetarian mains &amp; desserts</li></ul></div>
</div>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:18px">
<div data-picture-slot style="aspect-ratio:4 / 3;border-radius:10px;background:#F3EFE9"><img src="assets/img/resorts/luxuria/poolside-breakfast-view.jpg" alt="Morning breakfast beside the swimming pool at Élan Luxuria" width="1000" height="1500" loading="lazy" decoding="async"></div>
<div data-picture-slot style="aspect-ratio:4 / 3;border-radius:10px;background:#F3EFE9"><img src="assets/img/resorts/luxuria/chef-live-fire-grill.jpg" alt="Chef grilling over open flames at Élan Luxuria" width="1000" height="1500" loading="lazy" decoding="async"></div>
</div>
</div>

<!-- EXPERIENCES & SIGNATURE MOMENTS -->
<div id="sec-experiences" style="margin-top:52px">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">EXPERIENCES</div>
<h3 class="serif" style="margin:6px 0 0;font-size:36px;color:#262522">Beyond the Stay. <i>Into the Wild.</i></h3>
<p style="margin:8px 0 0;color:#4D4A45">Jawai is a destination where rugged landscapes, wildlife and local culture create extraordinary experiences.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px;margin-top:16px">
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Leopard Safari</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Explore the rugged landscapes of Jawai through leopard safari experiences.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Jawai Bandh</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Discover the scenic beauty of Jawai Bandh and its remarkable natural surroundings.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Nature Walks</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Slow down and experience the landscape through peaceful nature walks.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Riverside Wildlife Trails</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Explore riverside surroundings with opportunities to discover local wildlife and birdlife.</p></div>
</div>
</div>

<div style="margin-top:36px;padding:32px;border-radius:16px;background:#641B32;color:#FFFFFF">
<div style="font-size:12px;font-weight:700;letter-spacing:0.16em;color:#DFD7CE">SIGNATURE RESORT MOMENTS</div>
<h3 class="serif" style="margin:6px 0 0;font-size:36px">Evenings Worth <i>Remembering</i></h3>
<p style="margin:10px 0 0;color:#FAF9F6">Some of the most memorable moments happen after the sun sets. Discover curated experiences designed to make your evenings at ÉLAN Luxuria special.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-top:18px">
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Candlelight Dinner</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">An intimate dining experience beneath the open sky, surrounded by the evening atmosphere of Jawai.</p></div>
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Folk Music</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Enjoy the warmth and character of traditional folk music in a memorable resort setting.</p></div>
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Seasonal Evening Programmes</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Subject to availability and confirmation: live Bollywood music, Sufi nights, mocktails and festive décor.</p></div>
</div>
</div>

<div style="margin-top:44px">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">DISCOVER JAWAI</div>
<h3 class="serif" style="margin:6px 0 0;font-size:34px;color:#262522">A Destination That Invites <i>Exploration</i></h3>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:14px;font-size:14px">
<div style="padding:12px 14px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF">Leopard Safari Experiences</div>
<div style="padding:12px 14px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF">Village Cultural Tours</div>
<div style="padding:12px 14px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF">Sunrise &amp; Sunset Viewpoints</div>
<div style="padding:12px 14px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF">Bird Watching Trails</div>
<div style="padding:12px 14px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF">Riverside Experiences</div>
<div style="padding:12px 14px;border:1px solid #E9E4DC;border-radius:8px;background:#FFFFFF">Stargazing Under the Jawai Sky</div>
</div>
</div>
<?php elseif ($isVanya): ?>
<!-- LEISURE EXPERIENCES -->
<div style="margin-top:52px">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">LEISURE EXPERIENCES</div>
<h3 class="serif" style="margin:6px 0 0;font-size:36px;color:#262522">More Than a Stay. <i>A World of Experiences.</i></h3>
<p style="margin:8px 0 0;color:#4D4A45">At ÉLAN Vanya, your time away is an opportunity to relax, explore and enjoy.</p>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:16px">
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Infinity Pool</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Take a refreshing break at our infinity pool, surrounded by the natural beauty and peaceful atmosphere of Jawai.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Gaming Zone</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Enjoy moments of friendly competition and entertainment in our dedicated indoor gaming space.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Kids Play Area</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">A welcoming outdoor space where younger guests can enjoy playtime during their stay.</p></div>
</div>
</div>

<!-- DINING: DUNE & FLAME -->
<div id="sec-dining" style="margin-top:52px;padding:32px;border:1px solid #E9E4DC;border-radius:16px;background:#FFFFFF">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">A TASTE OF TOGETHERNESS</div>
<h3 class="serif" style="margin:6px 0 0;font-size:36px;color:#262522">Dune &amp; <i>Flame</i></h3>
<p style="margin:12px 0 0;color:#4D4A45">Experience welcoming hospitality and thoughtfully presented cuisine at Dune &amp; Flame, the signature restaurant at ÉLAN Vanya. Designed to bring people together, our dining space offers an inviting atmosphere for relaxed breakfasts, enjoyable meals and memorable moments with family and friends.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin-top:18px;font-size:14px">
<div style="padding:10px 14px;border-radius:8px;background:#F3EFE9;color:#262522">Elegant Dining Space</div>
<div style="padding:10px 14px;border-radius:8px;background:#F3EFE9;color:#262522">Buffet Dining</div>
<div style="padding:10px 14px;border-radius:8px;background:#F3EFE9;color:#262522">Spacious Seating</div>
<div style="padding:10px 14px;border-radius:8px;background:#F3EFE9;color:#262522">Air-Conditioned Comfort</div>
<div style="padding:10px 14px;border-radius:8px;background:#F3EFE9;color:#262522">Wi-Fi Connectivity</div>
</div>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:18px">
<div data-picture-slot style="aspect-ratio:4 / 3;border-radius:10px;background:#F3EFE9"><img src="assets/img/resorts/vanya/heritage-dining-hall.jpg" alt="Dune &amp; Flame dining hall at Élan Vanya" width="1600" height="1065" loading="lazy" decoding="async"></div>
<div data-picture-slot style="aspect-ratio:4 / 3;border-radius:10px;background:#F3EFE9"><img src="assets/img/resorts/vanya/sunset-courtyard-lounge.jpg" alt="Evening courtyard gathering at Élan Vanya" width="844" height="1500" loading="lazy" decoding="async"></div>
</div>
</div>

<!-- SIGNATURE RESORT MOMENTS -->
<div style="margin-top:44px;padding:32px;border-radius:16px;background:#641B32;color:#FFFFFF">
<div style="font-size:12px;font-weight:700;letter-spacing:0.16em;color:#DFD7CE">SIGNATURE RESORT MOMENTS</div>
<h3 class="serif" style="margin:6px 0 0;font-size:36px">Moments That <i>Stay With You</i></h3>
<p style="margin:10px 0 0;color:#FAF9F6">At ÉLAN Vanya, the most memorable experiences are often found in the little moments. Discover curated activities that bring together the culture, landscapes and hospitality of Rajasthan.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px;margin-top:18px">
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Folk Music</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Experience the warmth and richness of traditional Rajasthani folk music.</p></div>
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Live Kitchen</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Enjoy the atmosphere of live culinary experiences and the art of food preparation.</p></div>
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Candlelight Dinner</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Share an intimate evening over a beautifully arranged candlelight dining experience.</p></div>
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Pottery</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Discover traditional craftsmanship and enjoy a hands-on pottery experience.</p></div>
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Horse Riding</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Experience the landscape and surroundings of Jawai through horse riding.</p></div>
<div style="padding:16px;border-radius:10px;background:rgba(255,255,255,0.10)"><strong>Mountain Hi-Tea</strong><p style="margin:6px 0 0;font-size:14px;color:#FAF9F6">Take a refreshing pause with a scenic high-tea experience surrounded by Jawai's natural beauty.</p></div>
</div>
</div>

<!-- WILDLIFE & NATURE -->
<div id="sec-experiences" style="margin-top:52px">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">WILDLIFE &amp; NATURE</div>
<h3 class="serif" style="margin:6px 0 0;font-size:36px;color:#262522">Discover the Wild Side of <i>Jawai</i></h3>
<p style="margin:8px 0 0;color:#4D4A45">Jawai is a destination where dramatic granite landscapes, remarkable wildlife and serene natural surroundings come together.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px;margin-top:16px">
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Leopard Safari</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Explore the rugged wilderness of Jawai through memorable leopard safari experiences.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Jawai Bandh</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Discover the scenic beauty of Jawai Bandh and its surrounding landscapes.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Nature Walks</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Reconnect with nature while exploring the beautiful surroundings of Jawai.</p></div>
<div style="padding:18px;border:1px solid #E9E4DC;border-radius:12px;background:#FFFFFF"><strong style="color:#641B32">Riverside Wildlife Trails</strong><p style="margin:6px 0 0;font-size:14px;color:#4D4A45">Discover the region's riverside landscapes and opportunities to experience local wildlife and birdlife.</p></div>
</div>
</div>
<?php else: ?>
<div style="position:relative;margin-top:48px;height:260px;border-radius:12px;overflow:hidden;color:#FFFFFF;background:#641B32">
<div data-picture-slot style="position:absolute;inset:0;background:#262522;color:#DFD7CE;padding:12px;font-size:12px"><?php if (!empty($resort['safari_banner_image'])): ?><img src="<?= e($resort['safari_banner_image']) ?>" alt="Jawai Leopard Safari" loading="lazy" decoding="async"><?php else: ?>Leopard on granite<?php endif; ?></div>
<div style="position:absolute;inset:0;background:rgba(38,37,34,0.42);pointer-events:none"></div>
<div style="position:absolute;left:28px;bottom:24px"><div class="serif" style="font-size:36px"><?= e($resort['safari_banner_title'] ?? 'Jawai Leopard Safari') ?></div><div style="font-size:14px;color:#FAF9F6"><?= e($resort['safari_banner_subtitle'] ?? '') ?></div></div>
</div>
<h3 id="sec-experiences" class="serif" style="margin:48px 0 0;font-size:32px;color:#262522">Things to do from <?= e($name) ?></h3>
<ul style="margin:16px 0 0;padding:0;list-style:none;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px"><li><a href="leopard-safari.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Jawai leopard safari<span style="display:block;font-weight:400;font-size:14px;color:#76716A">Dawn and dusk drives</span></a></li><li><a href="village-culture.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Village &amp; culture<span style="display:block;font-weight:400;font-size:14px;color:#76716A">Rabari herders and potters</span></a></li><li><a href="nature-landscapes.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Nature &amp; landscapes<span style="display:block;font-weight:400;font-size:14px;color:#76716A">Walks and sunsets</span></a></li><li><a href="places-to-visit-near-jawai.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Day trips<span style="display:block;font-weight:400;font-size:14px;color:#76716A">Ranakpur, Kumbhalgarh, Udaipur</span></a></li></ul>
<?php endif; ?>

<!-- GALLERY -->
<h3 id="sec-gallery" class="serif" style="margin:52px 0 0;font-size:34px;color:#262522"><?= e($name) ?> photo gallery</h3>
<p style="margin:8px 0 0;color:#4D4A45">Rooms, pools, dining and the architecture of <?= e($name) ?>. Tap any photo to see it full screen.</p>
<div data-resort-gallery="<?= e($slug) ?>"></div>
<noscript><p>Turn on JavaScript to see the photo gallery.</p></noscript>

<!-- LOCATION -->
<h3 id="sec-location" class="serif" style="margin:52px 0 0;font-size:34px;color:#262522"><?= $isVanya ? "Your Gateway to Jawai's Wilderness" : ('Find Your Way to ' . e($name)) ?></h3>
<?php if ($isLuxuria): ?>
<p style="margin:8px 0 0;color:#4D4A45"><strong>Address:</strong> Mantri Mod, Jawai Bandh, Jivda, Rajasthan 306126.</p>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:16px">
<div style="padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF"><div style="font-size:11px;font-weight:700;letter-spacing:.1em;color:#641B32">NEAREST AIRPORT</div><div style="margin-top:4px;font-size:14px;color:#262522">Maharana Pratap Airport (~168 km)</div></div>
<div style="padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF"><div style="font-size:11px;font-weight:700;letter-spacing:.1em;color:#641B32">NEAREST RAILWAY</div><div style="margin-top:4px;font-size:14px;color:#262522">Sumerpur Jawai Bandh (~17 km)</div></div>
<div style="padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF"><div style="font-size:11px;font-weight:700;letter-spacing:.1em;color:#641B32">NEAREST BUS STAND</div><div style="margin-top:4px;font-size:14px;color:#262522">Sumerpur Bus Stand (~25 km)</div></div>
</div>
<?php elseif ($isVanya): ?>
<p style="margin:8px 0 0;color:#4D4A45"><strong>Address:</strong> Jawai Bandh, Near Pola Hill, Kothar, Sumerpur, Rajasthan 306126.</p>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:16px">
<div style="padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF"><div style="font-size:11px;font-weight:700;letter-spacing:.1em;color:#641B32">NEAREST AIRPORT</div><div style="margin-top:4px;font-size:14px;color:#262522">Maharana Pratap Airport (~147 km)</div></div>
<div style="padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF"><div style="font-size:11px;font-weight:700;letter-spacing:.1em;color:#641B32">NEAREST RAILWAY</div><div style="margin-top:4px;font-size:14px;color:#262522">Sumerpur Jawai Bandh (~21 km)</div></div>
<div style="padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FFFFFF"><div style="font-size:11px;font-weight:700;letter-spacing:.1em;color:#641B32">NEAREST BUS STAND</div><div style="margin-top:4px;font-size:14px;color:#262522">Sumerpur Bus Stand (~25 km)</div></div>
</div>
<?php else: ?>
<p style="margin:8px 0 0;color:#4D4A45"><?= e($resort['directions_summary'] ?? '') ?></p>
<?php endif; ?>
<?php if (!empty($resort['google_maps_embed']) && str_starts_with(trim((string) $resort['google_maps_embed']), 'https://www.google.com/maps/embed')): ?>
<div data-picture-slot style="width:100%;aspect-ratio:16 / 7;margin-top:14px;border-radius:12px;background:#F3EFE9"><iframe src="<?= e($resort['google_maps_embed']) ?>" style="border:0;width:100%;height:100%" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?= e($name) ?> Map"></iframe></div>
<?php endif; ?>

<h3 id="sec-faqs" class="serif" style="margin:48px 0 0;font-size:32px;color:#262522">Questions about <?= e($name) ?></h3>
<div style="margin-top:8px">
<?php foreach ($resortFaqs as $faq): ?>
<details style="border-bottom:1px solid #E9E4DC;padding:16px 0"><summary style="display:flex;justify-content:space-between;gap:16px"><h3 style="margin:0;font-size:17px;font-weight:600"><?= e($faq['question']) ?></h3><span aria-hidden="true" style="color:#76716A">+</span></summary><p style="margin:10px 0 0;color:#4D4A45"><?= e($faq['answer']) ?></p></details>
<?php endforeach; ?>
</div>

<!-- GUEST INFORMATION & BOOKING POLICY -->
<div style="margin-top:44px;padding:26px;border-radius:14px;background:#FFFFFF;border:1px solid #E9E4DC">
<div class="lbl" style="font-size:12px;font-weight:700;letter-spacing:0.14em;color:#76716A">GUEST INFORMATION</div>
<h3 class="serif" style="margin:6px 0 0;font-size:30px;color:#262522">Check-In, Check-Out &amp; <i>Booking Policy</i></h3>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-top:16px;font-size:14px;color:#4D4A45">
<div style="padding:14px 16px;border-radius:10px;background:#FAF9F6;border:1px solid #E9E4DC"><strong style="color:#262522;display:block">Check-In / Check-Out</strong>Check-in: <?= e($checkInTime) ?> · Check-out: <?= e($checkOutTime) ?><div style="font-size:12px;color:#76716A;margin-top:4px">Early check-in or late check-out is subject to availability and prior confirmation.</div></div>
<?php if ($isVanya): ?>
<div style="padding:14px 16px;border-radius:10px;background:#FAF9F6;border:1px solid #E9E4DC"><strong style="color:#262522;display:block">ÉLAN Vanya Cancellation Terms</strong>15+ days: 100% refundable · 7–14 days: 50% refundable · &lt;7 days: No refund.<div style="margin-top:6px"><a href="<?= e($policyHref) ?>" style="font-weight:700;color:#641B32">Read full Booking Policy →</a></div></div>
<?php elseif (!empty($resort['cancellation_policy'])): ?>
<div style="padding:14px 16px;border-radius:10px;background:#FAF9F6;border:1px solid #E9E4DC"><strong style="color:#262522;display:block">Property Cancellation Terms</strong><?= e(mb_substr((string) $resort['cancellation_policy'], 0, 140, 'UTF-8')) ?>...<div style="margin-top:6px"><a href="<?= e($policyHref) ?>" style="font-weight:700;color:#641B32">Read full Booking Policy →</a></div></div>
<?php else: ?>
<div style="padding:14px 16px;border-radius:10px;background:#FAF9F6;border:1px solid #E9E4DC"><strong style="color:#262522;display:block">Reservation &amp; Policy</strong>Bookings are confirmed only upon advance payment and written confirmation.<div style="margin-top:6px"><a href="<?= e($policyHref) ?>" style="font-weight:700;color:#641B32">View Booking Policy →</a></div></div>
<?php endif; ?>
</div>
</div>

<?php if ($isLuxuria || $isVanya || $isKadambagh): ?>
<div style="margin-top:28px;padding:28px;border-radius:14px;background:#F3EFE9;border:1px solid #E9E4DC;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:20px">
<div>
<div style="font-size:12px;font-weight:700;letter-spacing:.14em;color:#641B32"><?= $isVanya ? 'ÉLAN BY DSR GROUP · WHERE THE WILD FINDS ITS LUXURY.' : ($isKadambagh ? 'ÉLAN BY DSR GROUP · SARISKA, RAJASTHAN' : 'ÉLAN BY DSR GROUP · WILD SERENITY. REFINED LUXURY.') ?></div>
<div class="serif" style="font-size:32px;color:#262522;margin-top:4px"><?= $isVanya ? 'Make Room for Extraordinary Moments.' : ($isKadambagh ? 'Enquire About ÉLAN Kadambagh.' : 'Your Jawai Escape Begins Here.') ?></div>
<div style="font-size:14px;color:#4D4A45;margin-top:6px">Direct Desk: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phoneDisplay)) ?>" style="font-weight:700"><?= e($phoneDisplay) ?></a><?php if (!$isKadambagh): ?> · Email: <a href="mailto:<?= e($emailDisplay) ?>"><?= e($emailDisplay) ?></a><?php endif; ?></div>
</div>
<div style="display:flex;gap:10px;flex-wrap:wrap">
<a href="<?= e($waHref) ?>" data-wa-dyn class="pill" style="background:#641B32;color:#FFFFFF"><?= $isVanya ? 'Enquire for Your Stay' : 'Enquire Now' ?></a>
<a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phoneDisplay)) ?>" class="pill" style="border:1px solid #262522;color:#262522;background:#FFFFFF">Call <?= e($phoneDisplay) ?></a>
</div>
</div>
<?php endif; ?>

<p style="margin:28px 0 0;color:#76716A;font-size:15px">Also in Jawai: <?php foreach ($siblingResorts as $sib): ?><a href="<?= e($sib['slug']) ?>.html"><?= e($sib['name']) ?></a> · <?php endforeach; ?><a href="resorts.html">Compare both resorts</a> · <a href="best-time-to-visit-jawai.html">Best time to visit Jawai</a></p>
</main>

<aside style="flex:1 1 320px;position:sticky;top:24px;background:#F3EFE9;border:1px solid #E9E4DC;border-radius:14px;padding:24px;box-sizing:border-box">
<div style="font-size:13px;color:#76716A"><?= e($resort['location_full'] ?? $resort['location']) ?></div>
<div class="serif" style="font-size:32px;line-height:1.1;color:#641B32"><?= e($name) ?></div>
<form aria-label="Booking enquiry" style="display:flex;flex-direction:column;gap:14px;margin-top:18px">
<label class="bk">Check-in<input type="date" name="checkIn" data-field></label>
<label class="bk">Check-out<input type="date" name="checkOut" data-field></label>
<label class="bk">Guests<select name="guests" data-field><option>2 adults</option><option>1 adult</option><option>3 adults</option><option>4 adults</option><option>Family with kids</option><option>Group (6+)</option></select></label>
<label class="bk">Rooms<select name="rooms" data-field><option>1 room</option><option>2 rooms</option><option>3 rooms</option><option>4+ rooms</option></select></label>
</form>
<div style="margin-top:14px;padding:12px 14px;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:8px;font-size:13px;color:#4D4A45">
<div style="display:flex;justify-content:space-between"><span>Check-in</span><strong style="color:#262522"><?= e($checkInTime) ?></strong></div>
<div style="display:flex;justify-content:space-between;margin-top:4px"><span>Check-out</span><strong style="color:#262522"><?= e($checkOutTime) ?></strong></div>
<div style="margin-top:6px;font-size:12px;color:#76716A">Early check-in / late check-out subject to availability confirmation.</div>
</div>
<div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:12px;padding:14px 16px;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:8px;font-size:14px"><span>Rates</span><span class="serif" style="font-size:22px;color:#262522"><?= e($resort['rate_label'] ?? 'On request') ?></span></div>
<a class="pill" href="<?= e($waHref) ?>" data-wa-dyn style="display:flex;margin-top:16px;background:#641B32;color:#FFFFFF;min-height:52px">Enquire on WhatsApp</a>
<p style="margin:10px 0 0;font-size:13px;color:#4D4A45;text-align:center">Call <?= e($name) ?>: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phoneDisplay)) ?>" style="font-weight:700"><?= e($phoneDisplay) ?></a></p>
<p style="margin:6px 0 0;font-size:12px;color:#76716A;text-align:center">Bookings confirmed only upon advance payment · <a href="<?= e($policyHref) ?>">Booking Policy</a></p>
<div data-resort-brochure="<?= e($slug) ?>" style="margin-top:14px"></div>
</aside>
</div>

<?php
$footerVariant = 'resort';
$footerResortName = $name;
$footerPhone = $phoneDisplay;
$footerAddress = (string) ($resort['location_full'] ?? $resort['location']);
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<script>
document.querySelectorAll('[data-grp="tabs"][data-scroll-to]').forEach(function (b) {
  b.addEventListener('click', function () {
    var t = document.querySelector(b.getAttribute('data-scroll-to'));
    if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});
(function () {
  var hv = document.getElementById('kadambagh-hero-video');
  if (!hv) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) {
    hv.pause();
    hv.removeAttribute('autoplay');
  }
})();
</script>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
