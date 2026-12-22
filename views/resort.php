<?php
declare(strict_types=1);

/**
 * Dynamic Resort Detail View (serves elan-luxuria.html, elan-vanya.html, and any future DB resort).
 * Expects: $settings, $baseUrl, $pageMeta, $resort, $rooms, $resortFaqs, $siblingResorts
 */
$waNum = $settings['whatsapp_number'] ?? '91XXXXXXXXXX';
$slug = (string) $resort['slug'];
$name = (string) $resort['name'];
$waMsg = trim((string) ($resort['whatsapp_message'] ?? ''));
if ($waMsg === '') {
    $waMsg = "Hi ÉLAN team,\n\nI'm looking at {$name} in Jawai.\n\nCheck-in: [flexible]\nCheck-out: [flexible]\nGuests: 2 adults\nRooms: 1 room\n\nCould you share availability, room options and prices?\n\nThanks!";
}
$waHref = wa_url($waNum, $waMsg);
$amenities = json_decode_array($resort['amenities_json'] ?? null, ['[Amenity]', '[Amenity]', '[Amenity]', '[Amenity]', '[Amenity]', '[Amenity]']);

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#252124;background:#FFFFFF;font-size:16px;line-height:1.65;padding:24px;box-sizing:border-box">

<!-- HERO SLIDER (Server-side pre-rendered for instant LCP & zero CLS) -->
<?php
$heroSlides = array_slice($resortGallery ?? [], 0, 3);
$editorialFeatures = array_values(array_filter($resortGallery ?? [], static function (array $img): bool {
    return in_array($img['category'] ?? '', ['Architecture', 'Bath & Wellness', 'Pool & Dining', 'Dining', 'Experiences'], true);
}));
?>
<header style="position:relative;max-width:1392px;margin:0 auto;height:600px;border-radius:20px 20px 0 0;overflow:hidden;background:#641B32;color:#FFFFFF">
<?php for ($si = 0; $si < 3; $si++):
    $sl = $heroSlides[$si] ?? null;
?>
<div data-slide="<?= $si ?>" data-picture-slot style="position:absolute;inset:0;background:#421020;color:#EAE0E3;display:flex;align-items:flex-end;justify-content:flex-end;padding:20px;font-size:13px;opacity:<?= $si === 0 ? '1' : '0' ?>;transition:opacity 1s ease"><?php if ($sl): ?><img src="<?= e($sl['file_path']) ?>" alt="<?= e($sl['alt_text'] ?? $name) ?>" width="<?= (int) ($sl['width'] ?? 1920) ?>" height="<?= (int) ($sl['height'] ?? 1280) ?>" loading="<?= $si === 0 ? 'eager' : 'lazy' ?>"<?= $si === 0 ? ' fetchpriority="high"' : '' ?> decoding="async" style="object-position:center 55%"><?php else: ?>Photo <?= $si + 1 ?> — <?= e($name) ?><?php endif; ?></div>
<?php endfor; ?>
<div style="position:absolute;inset:0;background:rgba(66,16,32,0.42);pointer-events:none"></div>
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
<button aria-label="Previous photo" data-act="prev" style="position:absolute;z-index:3;left:24px;top:50%;width:44px;height:44px;border-radius:50%;border:0;background:#641B32;color:#FFFFFF;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 5l-7 7 7 7"/></svg></button>
<button aria-label="Next photo" data-act="next" style="position:absolute;z-index:3;right:24px;top:50%;width:44px;height:44px;border-radius:50%;border:0;background:#641B32;color:#FFFFFF;cursor:pointer;display:flex;align-items:center;justify-content:center"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"/></svg></button>
<div style="position:absolute;left:24px;right:24px;top:220px;text-align:center">
<nav aria-label="Breadcrumb" style="font-size:14px;color:#F6EFF1;margin-bottom:10px"><a href="index.html" style="color:#F6EFF1">Home</a> / <a href="resorts.html" style="color:#F6EFF1">Our resorts</a> / <?= e($name) ?></nav><div class="serif" style="font-style:italic;font-size:24px;color:#F6EFF1"><?= e($resort['hero_kicker'] ?? 'your Jawai retreat') ?></div>
<h1 class="serif" style="margin:4px 0 0;font-size:clamp(48px,6vw,84px);line-height:1"><?= e(mb_strtoupper($name, 'UTF-8')) ?></h1>
<div style="margin-top:10px;font-size:16px;font-weight:600"><?= e($resort['location_full'] ?? $resort['location']) ?></div>
<button type="button" class="pill" data-open-gallery="<?= e($slug) ?>" style="margin-top:22px;border:1px solid rgba(255,255,255,0.7);color:#FFFFFF;background:rgba(66,16,32,0.32);min-height:40px;font-family:inherit;cursor:pointer">View all photos</button>
</div>
<div style="position:absolute;left:0;right:0;bottom:22px;display:flex;justify-content:center"><button aria-label="Show photo 1" data-active="1" data-grp="dots" data-i="0" style="width:28px;height:44px;border:0;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center"><span style="width:8px;height:8px;border-radius:50%;background:#FFFFFF"></span></button><button aria-label="Show photo 2" data-grp="dots" data-i="1" style="width:28px;height:44px;border:0;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center"><span style="width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,0.45)"></span></button><button aria-label="Show photo 3" data-grp="dots" data-i="2" style="width:28px;height:44px;border:0;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center"><span style="width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,0.45)"></span></button></div>
</header>

<!-- TABS -->
<div style="max-width:1392px;margin:0 auto;background:#FAF9F7;border-bottom:1px solid #E9E3E5;display:flex;flex-wrap:wrap">
<button data-active="1" data-grp="tabs" data-i="0" data-scroll-to="#sec-overview" aria-pressed="true" style="flex:1 1 120px;min-height:60px;border:0;border-right:1px solid #E9E3E5;border-bottom:2px solid #641B32;background:none;font-family:inherit;font-size:14px;font-weight:700;color:#641B32;cursor:pointer">Overview</button><button data-grp="tabs" data-i="1" data-scroll-to="#sec-rooms" aria-pressed="false" style="flex:1 1 120px;min-height:60px;border:0;border-right:1px solid #E9E3E5;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Rooms</button><button data-grp="tabs" data-i="2" data-scroll-to="#sec-experiences" aria-pressed="false" style="flex:1 1 120px;min-height:60px;border:0;border-right:1px solid #E9E3E5;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Experiences</button><button data-grp="tabs" data-i="3" data-scroll-to="#sec-location" aria-pressed="false" style="flex:1 1 120px;min-height:60px;border:0;border-right:1px solid #E9E3E5;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Location</button><button data-grp="tabs" data-i="4" data-scroll-to="#sec-faqs" aria-pressed="false" style="flex:1 1 120px;min-height:60px;border:0;border-right:1px solid #E9E3E5;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Reviews</button><button data-grp="tabs" data-i="5" data-scroll-to="#sec-gallery" aria-pressed="false" style="flex:1 1 120px;min-height:60px;border:0;border-right:1px solid #E9E3E5;border-bottom:2px solid transparent;background:none;font-family:inherit;font-size:14px;font-weight:500;color:#641B32;cursor:pointer">Gallery</button>
<a href="<?= e($waHref) ?>" data-wa-dyn style="flex:1 1 180px;display:flex;align-items:center;justify-content:center;gap:8px;min-height:60px;background:#641B32;color:#FFFFFF;font-size:14px;font-weight:600;text-decoration:none">Enquire on WhatsApp</a>
</div>

<!-- BODY -->
<div style="max-width:1392px;margin:0 auto;background:#FAF9F7;border-radius:0 0 20px 20px;padding:56px;box-sizing:border-box;display:flex;flex-wrap:wrap;gap:56px;align-items:flex-start">
<main style="flex:999 1 560px;min-width:0">
<h2 id="sec-overview" class="serif" style="margin:0;font-size:44px;line-height:1.1"><?= strip_tags((string) ($resort['headline'] ?? $name), '<i><em>') ?></h2>
<div style="display:flex;flex-wrap:wrap;gap:28px;margin-top:18px;font-size:15px;color:#641B32">
<span style="display:flex;align-items:center;gap:8px"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 18V8M3 14h18v4M21 18v-4a3 3 0 0 0-3-3h-7v3"/></svg><?= e($resort['room_count_label'] ?? '[n] rooms') ?></span>
<span style="display:flex;align-items:center;gap:8px"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 8a3 3 0 1 0 0-.1M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M17 11a2.5 2.5 0 1 0 0-.1M16 15c2.8 0 5 2 5 5"/></svg><?= e($resort['max_guests_label'] ?? 'Up to [n] guests') ?></span>
<span style="display:flex;align-items:center;gap:8px"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 17l5-9 4 6 3-4 6 7z"/></svg><?= e($resort['safari_badge_label'] ?? 'Leopard safari') ?></span>
</div>
<p style="margin:22px 0 0;color:#4A4348"><?= e($resort['overview'] ?? '') ?></p>

<?php if (count($editorialFeatures) >= 3):
    // Pick 3 distinct categories (Architecture, Bath/Dining, Hospitality/Experience) skipping hero slide 0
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
<div data-picture-slot style="width:100%;aspect-ratio:4 / 3;border-radius:10px;background:#F2EFEC"><img src="<?= e($pk['file_path']) ?>" alt="<?= e($pk['alt_text'] ?? '') ?>" width="<?= (int) ($pk['width'] ?? 1600) ?>" height="<?= (int) ($pk['height'] ?? 1065) ?>" loading="lazy" decoding="async"></div>
<figcaption style="margin-top:8px;font-size:13px;color:#777177"><strong style="color:#641B32"><?= e($pk['category'] ?? '') ?></strong> · <?= e($pk['caption'] ?? '') ?></figcaption>
</figure>
<?php endforeach; ?>
</div>
<?php endif; endif; ?>

<h3 id="sec-gallery" class="serif" style="margin:48px 0 0;font-size:32px"><?= e($name) ?> photo gallery</h3>
<p style="margin:8px 0 0;color:#4A4348">Rooms, pools, food and the landscape around <?= e($name) ?>. Tap any photo to see it full screen.</p>
<div data-resort-gallery="<?= e($slug) ?>"></div>
<noscript><p>Turn on JavaScript to see the photo gallery.</p></noscript>

<h3 id="sec-rooms" class="serif" style="margin:48px 0 0;font-size:32px">Rooms at <?= e($name) ?></h3>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-top:16px">
<?php foreach ($rooms as $idx => $room):
    $rBg = ($idx % 2 === 0) ? '#F2EFEC' : '#EAE4E6';
    $rFg = ($idx % 2 === 0) ? '#641B32' : '#777177';
    $metaParts = array_filter([$room['size_label'] ?? '', $room['occupancy_label'] ?? '']);
?>
<div style="border:1px solid #E9E3E5;border-radius:12px;overflow:hidden;background:#FFFFFF">
<div data-picture-slot style="width:100%;aspect-ratio:4 / 3;background:<?= $rBg ?>;color:<?= $rFg ?>;padding:12px;font-size:12px;box-sizing:border-box"><?php if (!empty($room['image_path'])): ?><img src="<?= e($room['image_path']) ?>" alt="<?= e($room['image_alt'] ?? $room['name']) ?>" loading="lazy" decoding="async"><?php else: ?>Room photo<?php endif; ?></div>
<div style="padding:16px"><div style="font-weight:600"><?= e($room['name']) ?></div><div style="font-size:14px;color:#777177"><?= e(implode(' · ', $metaParts)) ?></div><?php if (!empty($room['rate_label'])): ?><div style="margin-top:6px;font-size:14px;font-weight:600;color:#641B32"><?= e($room['rate_label']) ?></div><?php endif; ?><?php if (!empty($room['description'])): ?><p style="margin:6px 0 0;font-size:14px;color:#4A4348"><?= e($room['description']) ?></p><?php endif; ?></div>
</div>
<?php endforeach; ?>
</div>

<h3 class="serif" style="margin:48px 0 0;font-size:32px">Amenities &amp; facilities</h3>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:16px;font-size:15px">
<?php foreach ($amenities as $amenity): ?>
<div style="padding:14px 16px;border:1px solid #E9E3E5;border-radius:8px;background:#FFFFFF"><?= e((string) $amenity) ?></div>
<?php endforeach; ?>
</div>

<div style="position:relative;margin-top:48px;height:260px;border-radius:12px;overflow:hidden;color:#FFFFFF;background:#641B32">
<div data-picture-slot style="position:absolute;inset:0;background:#421020;color:#EAE0E3;padding:12px;font-size:12px"><?php if (!empty($resort['safari_banner_image'])): ?><img src="<?= e($resort['safari_banner_image']) ?>" alt="Jawai Leopard Safari" loading="lazy" decoding="async"><?php else: ?>Leopard on granite<?php endif; ?></div>
<div style="position:absolute;inset:0;background:rgba(66,16,32,0.44);pointer-events:none"></div>
<div style="position:absolute;left:28px;bottom:24px"><div class="serif" style="font-size:36px"><?= e($resort['safari_banner_title'] ?? 'Jawai Leopard Safari') ?></div><div style="font-size:14px;color:#F6EFF1"><?= e($resort['safari_banner_subtitle'] ?? '') ?></div></div>
</div>

<h3 id="sec-location" class="serif" style="margin:48px 0 0;font-size:32px">How to reach <?= e($name) ?></h3>
<p style="margin:8px 0 0;color:#4A4348"><?= e($resort['directions_summary'] ?? '') ?></p>
<div data-picture-slot style="width:100%;aspect-ratio:16 / 7;margin-top:14px;border-radius:12px;background:#F2EFEC;color:#641B32;display:flex;align-items:center;justify-content:center;font-size:13px"><?php if (!empty($resort['google_maps_embed']) && str_starts_with(trim((string) $resort['google_maps_embed']), 'https://www.google.com/maps/embed')): ?><iframe src="<?= e($resort['google_maps_embed']) ?>" style="border:0;width:100%;height:100%" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?= e($name) ?> Map"></iframe><?php else: ?>Google Maps embed<?php endif; ?></div>

<h3 id="sec-experiences" class="serif" style="margin:48px 0 0;font-size:32px">Things to do from <?= e($name) ?></h3>
<ul style="margin:16px 0 0;padding:0;list-style:none;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px"><li><a href="leopard-safari.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Jawai leopard safari<span style="display:block;font-weight:400;font-size:14px;color:#777177">Dawn and dusk drives</span></a></li><li><a href="village-culture.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Village &amp; culture<span style="display:block;font-weight:400;font-size:14px;color:#777177">Rabari herders and potters</span></a></li><li><a href="nature-landscapes.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Nature &amp; landscapes<span style="display:block;font-weight:400;font-size:14px;color:#777177">Walks and sunsets</span></a></li><li><a href="places-to-visit-near-jawai.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Day trips<span style="display:block;font-weight:400;font-size:14px;color:#777177">Ranakpur, Kumbhalgarh, Udaipur</span></a></li></ul>

<h3 id="sec-faqs" class="serif" style="margin:48px 0 0;font-size:32px">Questions about <?= e($name) ?></h3>
<div style="margin-top:8px">
<?php foreach ($resortFaqs as $faq): ?>
<details style="border-bottom:1px solid #E9E3E5;padding:16px 0"><summary style="display:flex;justify-content:space-between;gap:16px"><h3 style="margin:0;font-size:17px;font-weight:600"><?= e($faq['question']) ?></h3><span aria-hidden="true" style="color:#777177">+</span></summary><p style="margin:10px 0 0;color:#4A4348"><?= e($faq['answer']) ?></p></details>
<?php endforeach; ?>
</div>

<p style="margin:28px 0 0;color:#777177;font-size:15px">Also in Jawai: <?php foreach ($siblingResorts as $sib): ?><a href="<?= e($sib['slug']) ?>.html"><?= e($sib['name']) ?></a> · <?php endforeach; ?><a href="resorts.html">Compare both resorts</a> · <a href="best-time-to-visit-jawai.html">Best time to visit Jawai</a></p>
</main>

<aside style="flex:1 1 320px;position:sticky;top:24px;background:#F2EFEC;border-radius:14px;padding:24px;box-sizing:border-box">
<div style="font-size:13px;color:#777177"><?= e($resort['location_full'] ?? $resort['location']) ?></div>
<div class="serif" style="font-size:32px;line-height:1.1"><?= e($name) ?></div>
<form aria-label="Booking enquiry" style="display:flex;flex-direction:column;gap:14px;margin-top:18px">
<label class="bk">Check-in<input type="date" name="checkIn" data-field></label>
<label class="bk">Check-out<input type="date" name="checkOut" data-field></label>
<label class="bk">Guests<select name="guests" data-field><option>2 adults</option><option>1 adult</option><option>3 adults</option><option>4 adults</option><option>Family with kids</option><option>Group (6+)</option></select></label>
<label class="bk">Rooms<select name="rooms" data-field><option>1 room</option><option>2 rooms</option><option>3 rooms</option><option>4+ rooms</option></select></label>
</form>
<div style="display:flex;justify-content:space-between;align-items:baseline;margin-top:18px;padding:14px 16px;background:#FAF9F7;border-radius:8px;font-size:14px"><span>Rates</span><span class="serif" style="font-size:22px"><?= e($resort['rate_label'] ?? 'On request') ?></span></div>
<a class="pill" href="<?= e($waHref) ?>" data-wa-dyn style="display:flex;margin-top:16px;background:#641B32;color:#FFFFFF;min-height:52px">Enquire on WhatsApp</a>
<p style="margin:10px 0 0;font-size:13px;color:#777177;text-align:center">Your dates go straight into the message. No account needed.</p><div data-resort-brochure="<?= e($slug) ?>" style="margin-top:14px"></div>
</aside>
</div>

<?php
$footerVariant = 'resort';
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
</script>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
