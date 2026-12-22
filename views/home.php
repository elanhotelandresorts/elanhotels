<?php
declare(strict_types=1);

/**
 * Home Page View (/) — Warm White, Charcoal & Restrained Burgundy Identity
 * Expects: $settings, $baseUrl, $pageMeta, $resorts, $heroSlides, $homeFaqs, $testimonial
 */
$waNum = $settings['whatsapp_number'] ?? '917737759884';
$defaultWaMsg = "Hi ÉLAN team,\n\nI'm looking at a stay with ÉLAN Hotels & Resorts.\nArriving: dates flexible\nWho's coming: 2 adults\n\nCould you share availability, room options and prices?\n\nThanks!";
$defaultWaHref = wa_url($waNum, $defaultWaMsg);
$slideCount = count($heroSlides);
$firstCap = $heroSlides[0]['caption'] ?? 'ÉLAN by DSR Hotels & Group';

// Load CMS-configured Owner's Note (renders publicly ONLY when explicitly published & approved in CMS)
$ownerPublished = (($settings['owner_note_published'] ?? '0') === '1')
    && trim((string) ($settings['owner_note_quote'] ?? '')) !== ''
    && trim((string) ($settings['owner_note_name'] ?? '')) !== '';

// Load Moments at ÉLAN video showcase items (CMS JSON overrides config/moments.php)
$momentsItems = [];
if (!empty($settings['moments_videos_json'])) {
    $decoded = json_decode((string) $settings['moments_videos_json'], true);
    if (is_array($decoded) && $decoded !== []) {
        $momentsItems = $decoded;
    }
}
if ($momentsItems === []) {
    $momentsItems = require ELAN_ROOT . '/config/moments.php';
}

// Only display guest testimonial if it contains real approved text (no bracketed placeholders)
$hasRealTestimonial = is_array($testimonial)
    && trim((string) ($testimonial['quote'] ?? '')) !== ''
    && !str_contains((string) $testimonial['quote'], '[')
    && !str_contains((string) ($testimonial['guest_name'] ?? ''), '[');

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box">

<!-- HERO — FULL-SCREEN CINEMATIC YOUTUBE BACKGROUND VIDEO (https://youtu.be/DpGWqfhAWcQ) -->
<header class="hero-big" style="position:relative;margin:0 auto;height:calc(100vh - 40px);min-height:640px;max-height:1060px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF">
<div class="hero-yt-wrap" data-picture-slot aria-hidden="true" style="position:absolute;inset:0;z-index:0;overflow:hidden;animation:none;background:#262522 url('assets/img/resorts/luxuria/hero-exterior-cottages.jpg') center/cover no-repeat;pointer-events:none">
<iframe id="home-hero-yt" src="https://www.youtube-nocookie.com/embed/DpGWqfhAWcQ?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist=DpGWqfhAWcQ&amp;controls=0&amp;showinfo=0&amp;rel=0&amp;modestbranding=1&amp;playsinline=1&amp;iv_load_policy=3&amp;disablekb=1&amp;fs=0" title="ÉLAN Hotels &amp; Resorts Hero Video" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1" style="position:absolute;top:50%;left:50%;width:100vw;height:56.25vw;min-height:100vh;min-width:177.78vh;border:0;transform:translate(-50%,-50%) scale(1.12);pointer-events:none"></iframe>
</div>
<div style="position:absolute;inset:0;z-index:1;background:linear-gradient(180deg,rgba(24,23,21,0.16) 0%,rgba(24,23,21,0) 22%,rgba(24,23,21,0) 64%,rgba(24,23,21,0.46) 100%);pointer-events:none"></div>
<?php
$navConfig = ['variant' => 'home', 'wa_href' => $defaultWaHref, 'wa_label' => 'Enquire Now', 'wa_dyn' => true];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="position:absolute;left:56px;bottom:146px;max-width:700px">
<h1 class="kicker" style="margin:0 0 16px;font-size:12px;font-weight:700;letter-spacing:0.26em;text-transform:uppercase;color:#FAF9F6">ÉLAN HOTELS &amp; RESORTS</h1>
<p class="serif display" style="margin:0;font-size:clamp(48px,6.2vw,86px);line-height:1.02;font-weight:500">Discover <i>Extraordinary.</i></p>
<p style="margin:16px 0 0;font-size:18px;color:#FAF9F6;max-width:560px">Three distinctive destinations. One unforgettable hospitality experience.</p>
<div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:24px">
<a href="#stays" class="pill" style="background:#641B32;color:#FFFFFF;min-height:46px;padding:0 26px;font-size:13px;letter-spacing:0.08em">EXPLORE OUR RESORTS</a>
<a href="dsr-group.html" class="pill" style="background:rgba(255,255,255,0.14);color:#FFFFFF;border:1px solid rgba(255,255,255,0.55);min-height:46px;padding:0 26px;font-size:13px;letter-spacing:0.08em">DISCOVER ÉLAN</a>
</div>
</div>
<form aria-label="Plan your stay" style="position:absolute;left:56px;right:56px;bottom:40px;max-width:920px;display:flex;flex-wrap:wrap;align-items:stretch;border-radius:10px;overflow:hidden;background:#FFFFFF;box-shadow:0 12px 34px rgba(24,23,21,0.22)">
<label class="fld">Where<select name="resort" data-field><option>Any ÉLAN resort</option><?php foreach ($resorts as $r): ?><option><?= e($r['name']) ?></option><?php endforeach; ?></select></label>
<label class="fld" style="border-left:1px solid #E9E4DC">Arriving<input type="date" name="checkIn" data-field></label>
<label class="fld" style="border-left:1px solid #E9E4DC">Who's coming<select name="guests" data-field><option>2 adults</option><option>Just me</option><option>Family with kids</option><option>Friends (4+)</option><option>Group (6+)</option></select></label>
<a href="<?= e($defaultWaHref) ?>" data-wa-dyn style="flex:0 1 210px;display:flex;align-items:center;justify-content:center;background:#641B32;color:#FFFFFF;font-size:14px;font-weight:700;text-decoration:none;min-height:64px">Enquire Now</a>
</form>
</header>

<div class="marquee" aria-hidden="true"><div class="mq-track"><span>Leopard safaris</span><span>✦</span><span>Jawai Bandh</span><span>✦</span><span>Granite hills</span><span>✦</span><span>Sariska wilderness</span><span>✦</span><span>Mountain View Dining</span><span>✦</span><span>Dune &amp; Flame</span><span>✦</span><span>Leopard safaris</span><span>✦</span><span>Jawai Bandh</span><span>✦</span><span>Granite hills</span><span>✦</span><span>Sariska wilderness</span><span>✦</span><span>Mountain View Dining</span><span>✦</span><span>Dune &amp; Flame</span><span>✦</span></div></div>

<!-- RESORTS PORTFOLIO (LUXURIA, VANYA, KADAMBAGH) -->
<section id="stays" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:72px 64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:20px">
<div>
<div class="lbl">OUR RESORTS</div>
<h2 class="serif" style="margin:10px 0 0;font-size:50px;line-height:1.05;color:#262522">Distinctive homes, <i>untamed landscapes</i></h2>
</div>
<p style="margin:0;max-width:400px;color:#76716A;font-size:15px">Not sure which property suits your plans? Write to our hospitality desk and we will recommend the right stay.</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:26px;margin-top:40px">
<?php foreach ($resorts as $idx => $r):
    $rPhone = preg_replace('/[^0-9]/', '', (string) ($r['phone'] ?? ''));
    if (strlen($rPhone) === 10) $rPhone = '91' . $rPhone;
    $rWaNum = (strlen($rPhone) >= 10) ? $rPhone : $waNum;
    $rWa = wa_url($rWaNum, "Hi ÉLAN team,\n\nI'm looking at {$r['name']} in {$r['location']}.\n\nCould you share availability, room options and prices?\n\nThanks!");
?>
<article style="display:flex;flex-direction:column;background:#FAF9F6;border:1px solid #E9E4DC;border-radius:14px;overflow:hidden">
<?php if (!empty($r['cover_image'])): ?>
<div data-picture-slot style="width:100%;aspect-ratio:3 / 2;background:#F3EFE9"><img src="<?= e($r['cover_image']) ?>" alt="<?= e($r['name']) ?> in <?= e($r['location']) ?>" loading="lazy" decoding="async"></div>
<?php else: ?>
<div style="width:100%;aspect-ratio:3 / 2;background:#F3EFE9;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;text-align:center;color:#76716A">
<div style="font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#641B32"><?= e($r['location_full'] ?? $r['location']) ?></div>
<div class="serif" style="font-size:30px;color:#262522;margin-top:6px"><?= e($r['name']) ?></div>
<div style="font-size:12px;margin-top:6px">Curated photography managed in CMS</div>
</div>
<?php endif; ?>
<div style="padding:22px;flex:1;display:flex;flex-direction:column">
<div style="display:flex;justify-content:space-between;align-items:baseline;gap:12px"><h3 class="serif" style="margin:0;font-size:32px;color:#262522"><?= e($r['name']) ?></h3><span style="font-size:13px;font-weight:600;color:#80664E"><?= e($r['location']) ?></span></div>
<p style="margin:8px 0 0;color:#4D4A45;font-size:15px;flex:1"><?= e($r['short_description'] ?? '') ?></p>
<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:18px"><a class="pill" href="<?= e($r['slug']) ?>.html" style="background:#641B32;color:#FFFFFF;min-height:42px">Explore Resort</a><a class="pill" href="<?= e($rWa) ?>" style="border:1px solid #262522;color:#262522;min-height:42px">Enquire</a></div>
</div>
</article>
<?php endforeach; ?>
</div>
</section>

<!-- EXPERIENCE ÉLAN — OFFICIAL INSTAGRAM REELS CAROUSEL -->
<section id="moments" class="moments-sec" style="max-width:1400px;margin:20px auto 0;background:#F3EFE9;border:1px solid #E9E4DC;border-radius:18px;padding:72px 64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:20px">
<div>
<div class="lbl">EXPERIENCE ÉLAN</div>
<h2 class="serif" style="margin:10px 0 0;font-size:48px;line-height:1.05;color:#262522">Moments That <i>Stay With You.</i></h2>
<p style="margin:10px 0 0;max-width:560px;color:#4D4A45;font-size:15px">Discover the destinations, experiences and unforgettable moments that make every ÉLAN stay special.</p>
</div>
<div class="moments-nav">
<button type="button" data-moments-prev aria-label="Previous reel"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 5l-7 7 7 7"/></svg></button>
<button type="button" data-moments-next aria-label="Next reel"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5l7 7-7 7"/></svg></button>
</div>
</div>
<div class="moments-viewport" data-moments-viewport tabindex="0" aria-label="ÉLAN Instagram Reels carousel">
<div class="moments-track" data-moments-track>
<?php
$reelList = $instagramReels ?? ReelRepository::allPublished();
foreach ($reelList as $rl):
    $code = (string) ($rl['shortcode'] ?? ReelRepository::extractShortcode((string) ($rl['reel_url'] ?? '')));
    $reelUrl = (string) ($rl['reel_url'] ?? '');
    $propLabel = (string) ($rl['property_label'] ?? 'ÉLAN Hotels & Resorts');
    $cap = (string) ($rl['caption'] ?? '');
?>
<article class="moment-card" data-reel-code="<?= e($code) ?>" data-reel-title="<?= e($propLabel . ($cap !== '' ? ' — ' . $cap : '')) ?>">
<div class="moment-media" data-reel-slot>
<div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;text-align:center;background:#262522;color:#FAF9F6">
<div style="font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#DFD7CE"><?= e($propLabel) ?></div>
<div class="serif" style="font-size:24px;line-height:1.2;margin-top:8px"><?= e($cap !== '' ? $cap : 'Watch on Instagram') ?></div>
<button type="button" data-load-reel class="pill" style="margin-top:18px;background:#641B32;color:#FFFFFF;border:0;min-height:40px;font-size:13px">Load Instagram Reel</button>
<a href="<?= e($reelUrl) ?>" target="_blank" rel="noopener noreferrer" style="margin-top:10px;font-size:12px;color:#DFD7CE">Open on Instagram ↗</a>
</div>
</div>
<div class="moment-meta">
<div>
<div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#641B32"><?= e($propLabel) ?></div>
<?php if ($cap !== ''): ?><div style="font-size:13px;color:#4D4A45;margin-top:2px"><?= e($cap) ?></div><?php endif; ?>
</div>
<a href="<?= e($reelUrl) ?>" target="_blank" rel="noopener noreferrer" style="white-space:nowrap">Open ↗</a>
</div>
</article>
<?php endforeach; ?>
</div>
</div>
</section>

<!-- EXPLORE ÉLAN — EDITORIAL EXPERIENCE GALLERY PREVIEW (ALL 3 PROPERTIES) -->
<section id="explore-gallery" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:72px 64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:20px">
<div>
<div class="lbl">EXPLORE ÉLAN</div>
<h2 class="serif" style="margin:10px 0 0;font-size:48px;line-height:1.05;color:#262522">Experiences <i>Beyond the Stay.</i></h2>
<p style="margin:10px 0 0;max-width:580px;color:#4D4A45;font-size:15px">From the beauty of Jawai to the landscapes of Sariska, explore the places, moments and experiences that make every ÉLAN destination memorable.</p>
</div>
<a href="experience-gallery.html" class="pill" style="background:#641B32;color:#FFFFFF;min-height:46px;padding:0 26px">EXPLORE ALL EXPERIENCES</a>
</div>
<div class="exp-preview-grid" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:220px;gap:14px;margin-top:34px">
<a href="experience-gallery.html" style="grid-column:span 2;grid-row:span 2;position:relative;border-radius:12px;overflow:hidden;background:#F3EFE9;display:block">
<img src="assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg" alt="Sunset pool courtyard at ÉLAN Kadambagh, Sariska" width="1920" height="1124" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease">
<span style="position:absolute;left:14px;bottom:14px;padding:6px 12px;border-radius:999px;background:rgba(38,37,34,0.74);color:#FAF9F6;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase">ÉLAN Kadambagh · Sariska</span>
</a>
<a href="experience-gallery.html" style="grid-row:span 2;position:relative;border-radius:12px;overflow:hidden;background:#F3EFE9;display:block">
<img src="assets/img/resorts/luxuria/poolside-breakfast-view.jpg" alt="Poolside breakfast at ÉLAN Luxuria, Jawai" width="1000" height="1500" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease">
<span style="position:absolute;left:14px;bottom:14px;padding:6px 12px;border-radius:999px;background:rgba(38,37,34,0.74);color:#FAF9F6;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase">ÉLAN Luxuria · Jawai</span>
</a>
<a href="experience-gallery.html" style="position:relative;border-radius:12px;overflow:hidden;background:#F3EFE9;display:block">
<img src="assets/img/resorts/vanya/golden-hour-cottages-hills.jpg" alt="Golden hour across terracotta cottages at ÉLAN Vanya, Jawai" width="1800" height="1198" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease">
<span style="position:absolute;left:12px;bottom:12px;padding:5px 10px;border-radius:999px;background:rgba(38,37,34,0.74);color:#FAF9F6;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase">ÉLAN Vanya · Jawai</span>
</a>
<a href="experience-gallery.html" style="position:relative;border-radius:12px;overflow:hidden;background:#F3EFE9;display:block">
<img src="assets/img/resorts/kadambagh/private-pool-veranda-villa.jpg" alt="Private plunge-pool veranda at ÉLAN Kadambagh, Sariska" width="1800" height="1200" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease">
<span style="position:absolute;left:12px;bottom:12px;padding:5px 10px;border-radius:999px;background:rgba(38,37,34,0.74);color:#FAF9F6;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase">ÉLAN Kadambagh · Sariska</span>
</a>
<a href="experience-gallery.html" style="grid-column:span 2;position:relative;border-radius:12px;overflow:hidden;background:#F3EFE9;display:block">
<img src="assets/img/resorts/luxuria/four-poster-stone-suite.jpg" alt="Stone suite interior at ÉLAN Luxuria, Jawai" width="1800" height="1198" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease">
<span style="position:absolute;left:14px;bottom:14px;padding:6px 12px;border-radius:999px;background:rgba(38,37,34,0.74);color:#FAF9F6;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase">ÉLAN Luxuria · Jawai</span>
</a>
<a href="experience-gallery.html" style="grid-column:span 2;position:relative;border-radius:12px;overflow:hidden;background:#F3EFE9;display:block">
<img src="assets/img/resorts/vanya/heritage-dining-hall.jpg" alt="Dune &amp; Flame dining hall at ÉLAN Vanya, Jawai" width="1600" height="1065" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease">
<span style="position:absolute;left:14px;bottom:14px;padding:6px 12px;border-radius:999px;background:rgba(38,37,34,0.74);color:#FAF9F6;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase">ÉLAN Vanya · Jawai</span>
</a>
</div>
</section>

<?php if ($ownerPublished): ?>
<!-- OWNER'S NOTE / FOUNDER'S MESSAGE (CMS-controlled; published only upon management approval) -->
<section id="note" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:72px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;gap:64px;align-items:center">
<div data-picture-slot style="flex:1 1 360px;max-width:460px;aspect-ratio:4 / 5;border-radius:12px;background:#F3EFE9"><img src="<?= e((string) ($settings['owner_note_photo'] ?? 'assets/img/rabari-welcome.jpg')) ?>" alt="<?= e((string) ($settings['owner_note_name'] ?? 'Founder, ÉLAN by DSR Hotels & Group')) ?>" loading="lazy" decoding="async"></div>
<div style="flex:1 1 420px;max-width:620px">
<div class="lbl"><?= e((string) ($settings['owner_note_eyebrow'] ?? 'A NOTE FROM US')) ?></div>
<?php if (!empty($settings['owner_note_heading'])): ?><h2 class="serif" style="margin:10px 0 0;font-size:38px;line-height:1.12;color:#262522"><?= e((string) $settings['owner_note_heading']) ?></h2><?php endif; ?>
<p class="serif" style="margin:18px 0 0;font-size:32px;line-height:1.28;color:#641B32">“<?= e((string) $settings['owner_note_quote']) ?>”</p>
<?php if (!empty($settings['owner_note_message'])): ?><p style="margin:18px 0 0;color:#4D4A45"><?= e((string) $settings['owner_note_message']) ?></p><?php endif; ?>
<?php if (!empty($settings['owner_note_supporting'])): ?><p style="margin:12px 0 0;color:#76716A;font-size:15px"><?= e((string) $settings['owner_note_supporting']) ?></p><?php endif; ?>
<div style="margin-top:26px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;padding-top:20px;border-top:1px solid #E9E4DC">
<div>
<div style="font-weight:700;color:#262522"><?= e((string) $settings['owner_note_name']) ?></div>
<div style="font-size:14px;color:#76716A"><?= e((string) ($settings['owner_note_designation'] ?? 'ÉLAN by DSR Hotels & Group')) ?></div>
</div>
<img src="assets/elan-logo-navy.png" alt="ÉLAN by DSR Hotels & Group" style="height:34px;width:auto;display:block">
</div>
</div>
</section>
<?php endif; ?>

<!-- EXPERIENCES IN JAWAI -->
<section id="jawai" style="max-width:1400px;margin:20px auto 0;background:#262522;color:#FAF9F6;border-radius:18px;padding:72px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;gap:56px">
<div style="flex:1 1 460px;position:relative;min-height:500px;border-radius:12px;overflow:hidden;background:#1C1B19">
<div data-picture-slot style="position:absolute;inset:0"><img width="1200" height="1800" src="assets/img/safari-jeep.jpg" alt="The ÉLAN safari jeep in Jawai" loading="lazy" decoding="async"></div>
<div style="position:absolute;left:0;right:0;bottom:0;padding:26px;background:rgba(38,37,34,0.72);pointer-events:none">
<div class="serif" style="font-size:34px;color:#FFFFFF">Leopard Safari</div>
<div style="font-size:15px;color:#DFD7CE">Morning and evening wildlife drives across Jawai's granite ridges with experienced local trackers.</div>
</div>
</div>
<div style="flex:1 1 380px">
<div style="font-size:12px;font-weight:700;letter-spacing:0.16em;color:#DFD7CE">EXPERIENCES</div>
<h2 class="serif" style="margin:10px 0 0;font-size:48px;line-height:1.05;color:#FFFFFF">Days shaped by <i>the wild</i></h2>
<p style="margin:14px 0 0;color:#DFD7CE">Beyond the stay, discover wildlife trails, cultural encounters and evenings beneath open skies.</p>
<div style="margin-top:28px;border-top:1px solid rgba(255,255,255,0.16)">
<a href="leopard-safari.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.16);color:#FFFFFF;text-decoration:none"><div style="flex:1"><div style="font-weight:700">Jawai Leopard Safari</div><div style="font-size:14px;color:#DFD7CE">Explore granite hills and rugged wilderness with local guides</div></div><span>→</span></a>
<a href="village-culture.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.16);color:#FFFFFF;text-decoration:none"><div style="flex:1"><div style="font-weight:700">Rabari Village &amp; Pottery</div><div style="font-size:14px;color:#DFD7CE">Cultural walks, local craftsmanship and traditional folk evenings</div></div><span>→</span></a>
<a href="nature-landscapes.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.16);color:#FFFFFF;text-decoration:none"><div style="flex:1"><div style="font-weight:700">Jawai Bandh &amp; Nature Walks</div><div style="font-size:14px;color:#DFD7CE">Riverside wildlife trails, birding and sunrise viewpoints</div></div><span>→</span></a>
<a href="experiences.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.16);color:#FFFFFF;text-decoration:none"><div style="flex:1"><div style="font-weight:700">Signature Resort Evenings</div><div style="font-size:14px;color:#DFD7CE">Candlelight dinners, mountain hi-tea, folk music and live culinary sessions</div></div><span>→</span></a>
</div>
</div>
</section>

<!-- GETTING TO JAWAI + PLANNING -->
<section id="getting-here" style="max-width:1400px;margin:20px auto 0;display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));gap:20px">
<div style="background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:48px 56px">
<div class="lbl">GETTING TO JAWAI</div>
<h2 class="serif" style="margin:10px 0 0;font-size:40px;color:#262522">The road to <i>Jawai</i></h2>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin-top:22px;font-size:15px">
<div><div style="font-size:12px;font-weight:700;letter-spacing:.08em;color:#80664E">BY AIR</div><div style="margin-top:4px;color:#4D4A45">Maharana Pratap Airport, Udaipur (~147–168 km)</div></div>
<div><div style="font-size:12px;font-weight:700;letter-spacing:.08em;color:#80664E">BY TRAIN</div><div style="margin-top:4px;color:#4D4A45">Sumerpur Jawai Bandh Railway Station (~17–21 km)</div></div>
<div><div style="font-size:12px;font-weight:700;letter-spacing:.08em;color:#80664E">BY ROAD</div><div style="margin-top:4px;color:#4D4A45">Sumerpur Bus Stand (~25 km) · Easy highway access</div></div>
<div><div style="font-size:12px;font-weight:700;letter-spacing:.08em;color:#80664E">HOSPITALITY DESK</div><div style="margin-top:4px;color:#4D4A45">24-Hour Concierge · Direct route assistance</div></div>
</div>
</div>
<div style="background:#F3EFE9;border:1px solid #E9E4DC;border-radius:18px;padding:48px 56px">
<?php if ($hasRealTestimonial): ?>
<div class="lbl">GUEST IMPRESSIONS</div>
<h2 class="serif" style="margin:10px 0 0;font-size:40px;color:#262522">In our guests' <i>words</i></h2>
<p class="serif" style="margin:18px 0 0;font-size:26px;line-height:1.3;font-style:italic;color:#262522">“<?= e((string) $testimonial['quote']) ?>”</p>
<div style="margin-top:12px;font-size:14px;color:#4D4A45"><?= e((string) $testimonial['guest_name']) ?><?= !empty($testimonial['guest_city']) ? ', ' . e((string) $testimonial['guest_city']) : '' ?> · <?= e((string) ($testimonial['source_label'] ?? 'Verified Guest')) ?></div>
<?php else: ?>
<div class="lbl">DSR HOTELS &amp; GROUP</div>
<h2 class="serif" style="margin:10px 0 0;font-size:40px;color:#262522">Crafted for <i>quiet luxury</i></h2>
<p style="margin:16px 0 0;color:#4D4A45">ÉLAN brings together intimate stone-and-terracotta architecture, regional Rajasthani dining and curated wilderness experiences across Jawai and Sariska.</p>
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px">
<a href="dsr-group.html" class="pill" style="background:#641B32;color:#FFFFFF;min-height:42px">About DSR Group</a>
<a href="jawai-travel-guide.html" class="pill" style="border:1px solid #262522;color:#262522;min-height:42px">Jawai Travel Guide</a>
</div>
<?php endif; ?>
</div>
</section>

<!-- PLANNING & FAQS -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;border-radius:18px;padding:72px 64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px">
<div style="flex:1 1 460px;min-width:0">
<div class="lbl">EXPLORE RAJASTHAN</div>
<h2 class="serif" style="margin:10px 0 0;font-size:42px;line-height:1.08;color:#262522">Luxury stays and wilderness escapes in <i>Jawai &amp; Sariska</i></h2>
<p style="margin:16px 0 0;color:#4D4A45">Discover Jawai's granite leopard hills at <a href="elan-luxuria.html">ÉLAN Luxuria</a> and <a href="elan-vanya.html">ÉLAN Vanya</a>, or explore our third destination, <a href="elan-kadambagh.html">ÉLAN Kadambagh</a> in Sariska.</p>
<ul style="margin:18px 0 0;padding:0;list-style:none;display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px">
<li><a href="leopard-safari.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FAF9F6;text-decoration:none;color:#262522;font-weight:600">Leopard safari<span style="display:block;font-weight:400;font-size:13px;color:#76716A">Morning and evening drives</span></a></li>
<li><a href="places-to-visit-near-jawai.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FAF9F6;text-decoration:none;color:#262522;font-weight:600">Places near Jawai<span style="display:block;font-weight:400;font-size:13px;color:#76716A">Ranakpur, Kumbhalgarh &amp; more</span></a></li>
<li><a href="resorts.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FAF9F6;text-decoration:none;color:#262522;font-weight:600">Our resorts<span style="display:block;font-weight:400;font-size:13px;color:#76716A">Compare all properties</span></a></li>
<li><a href="journal.html" style="display:block;padding:14px 16px;border:1px solid #E9E4DC;border-radius:10px;background:#FAF9F6;text-decoration:none;color:#262522;font-weight:600">Journal<span style="display:block;font-weight:400;font-size:13px;color:#76716A">Guides and travel stories</span></a></li>
</ul>
</div>
<div style="flex:1 1 420px;min-width:0">
<div class="lbl">FREQUENTLY ASKED</div>
<h2 class="serif" style="margin:10px 0 0;font-size:36px;line-height:1.1;color:#262522">Planning your stay</h2>
<?php foreach ($homeFaqs as $faq):
    if (str_contains((string) ($faq['answer'] ?? ''), '[') || str_contains((string) ($faq['question'] ?? ''), '[')) continue;
?>
<details style="border-bottom:1px solid #E9E4DC;padding:16px 0"><summary style="display:flex;justify-content:space-between;gap:16px"><h3 style="margin:0;font-size:17px;font-weight:600;color:#262522"><?= e($faq['question']) ?></h3><span aria-hidden="true" style="color:#641B32">+</span></summary><p style="margin:10px 0 0;color:#4D4A45"><?= e($faq['answer']) ?></p></details>
<?php endforeach; ?>
</div>
</div>
</section>

<?php
$ctaVariant = 'home';
$ctaWaHref = $defaultWaHref;
$ctaWaDyn = true;
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'home';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<script>
(function () {
  var yt = document.getElementById('home-hero-yt');
  if (!yt) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) {
    yt.remove();
  }
})();
</script>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
