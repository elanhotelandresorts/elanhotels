<?php
declare(strict_types=1);

/**
 * Home Page View (/)
 * Expects: $settings, $baseUrl, $pageMeta, $resorts, $heroSlides, $homeFaqs, $testimonial
 */
$waNum = $settings['whatsapp_number'] ?? '91XXXXXXXXXX';
$defaultWaMsg = "Hi ÉLAN team,\n\nI'm looking at a stay with you in Jawai.\nArriving: dates flexible\nWho's coming: 2 adults\n\nCould you share availability, room options and prices?\n\nThanks!";
$defaultWaHref = wa_url($waNum, $defaultWaMsg);
$slideCount = count($heroSlides);
$firstCap = $heroSlides[0]['caption'] ?? 'The resort at dusk';

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#252124;background:#FFFFFF;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box">

<!-- HERO -->
<header class="hero-big" style="position:relative;margin:0 auto;height:calc(100vh - 40px);min-height:640px;max-height:1100px;border-radius:18px;overflow:hidden;background:#641B32;color:#FFFFFF">
<div class="hero-slides" data-hero style="position:absolute;inset:0">
<?php foreach ($heroSlides as $idx => $s): ?>
<div class="hero-slide<?= $idx === 0 ? ' on' : '' ?>" data-caption="<?= e($s['caption'] ?? '') ?>"><img width="<?= (int) ($s['width'] ?? 1800) ?>" height="<?= (int) ($s['height'] ?? 1200) ?>" src="<?= e($s['file_path']) ?>" alt="<?= e($s['alt_text'] ?? '') ?>" loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>"<?= $idx === 0 ? ' fetchpriority="high"' : '' ?> decoding="async"></div>
<?php endforeach; ?>
</div>
<div style="position:absolute;inset:0;background:rgba(66,16,32,0.44);pointer-events:none"></div><div class="hero-glow" aria-hidden="true"><i class="g1"></i><i class="g2"></i><i class="g3"></i></div>
<div class="hero-ctrl"><span class="hero-count" aria-live="polite"><b>01</b> / <?= sprintf('%02d', $slideCount) ?> · <span class="hero-cap"><?= e($firstCap) ?></span></span><div class="hero-dots" role="group" aria-label="Background photos"><?php foreach ($heroSlides as $idx => $s): ?><button type="button" class="hero-dot" aria-label="Show photo <?= $idx + 1 ?>: <?= e($s['caption'] ?? '') ?>"<?= $idx === 0 ? ' aria-current="true"' : '' ?>><i></i></button><?php endforeach; ?></div></div>
<?php
$navConfig = ['variant' => 'home', 'wa_href' => $defaultWaHref, 'wa_label' => 'WhatsApp us', 'wa_dyn' => true];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="position:absolute;left:56px;bottom:150px;max-width:640px">
<h1 class="kicker" style="margin:0 0 18px;font-size:12px;font-weight:700;letter-spacing:0.28em;text-transform:uppercase;color:#F3E6EA">Luxury resorts in Jawai, Rajasthan</h1><p class="serif display" style="margin:0;font-size:clamp(48px,6vw,82px);line-height:1;font-weight:500">Stay where the <i>leopards</i> live.</p>
<p style="margin:18px 0 0;font-size:17px;color:#F6EFF1;max-width:500px">Two resorts among the granite hills of Jawai, where leopards still walk the ridges at dusk. Choose your dates and a member of our team will write back personally.</p>
</div>
<form aria-label="Plan your stay" style="position:absolute;left:56px;right:56px;bottom:40px;max-width:900px;display:flex;flex-wrap:wrap;align-items:stretch;border-radius:10px;overflow:hidden;background:#FFFFFF;box-shadow:0 8px 30px rgba(0,0,0,0.18)">
<label class="fld">Where<select name="resort" data-field><option>Either resort</option><?php foreach ($resorts as $r): ?><option><?= e($r['name']) ?></option><?php endforeach; ?></select></label>
<label class="fld" style="border-left:1px solid #E9E3E5">Arriving<input type="date" name="checkIn" data-field></label>
<label class="fld" style="border-left:1px solid #E9E3E5">Who's coming<select name="guests" data-field><option>2 adults</option><option>Just me</option><option>Family with kids</option><option>Friends (4+)</option><option>Big group (8+)</option></select></label>
<a href="<?= e($defaultWaHref) ?>" data-wa-dyn style="flex:0 1 210px;display:flex;align-items:center;justify-content:center;background:#641B32;color:#FFFFFF;font-size:14px;font-weight:700;text-decoration:none;min-height:64px">Ask about dates</a>
</form>
</header>
<div class="marquee" aria-hidden="true"><div class="mq-track"><span>Leopard safaris</span><span>✦</span><span>Rabari culture</span><span>✦</span><span>Granite hills</span><span>✦</span><span>Sunsets at Jawai Bandh</span><span>✦</span><span>Breakfast by the pool</span><span>✦</span><span>Four-poster rooms</span><span>✦</span><span>Leopard safaris</span><span>✦</span><span>Rabari culture</span><span>✦</span><span>Granite hills</span><span>✦</span><span>Sunsets at Jawai Bandh</span><span>✦</span><span>Breakfast by the pool</span><span>✦</span><span>Four-poster rooms</span><span>✦</span></div></div>

<!-- NOTE FROM US -->
<section id="note" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;border-radius:18px;padding:72px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;gap:64px;align-items:center">
<div data-picture-slot="" style="flex:1 1 360px;max-width:460px;aspect-ratio:4 / 5;border-radius:12px;background:#EAE4E6;color:#777177;display:flex;align-items:flex-end;padding:16px;font-size:12px;box-sizing:border-box"><img width="1200" height="1800" src="assets/img/rabari-welcome.jpg" alt="A Rabari host in a red turban at the ÉLAN entrance" loading="lazy" decoding="async"></div>
<div style="flex:1 1 420px;max-width:600px">
<div style="font-size:13px;font-weight:700;letter-spacing:0.12em;color:#777177">A NOTE FROM US</div>
<p class="serif" style="margin:16px 0 0;font-size:34px;line-height:1.25;color:#641B32">“[Two or three lines in the owner's own words — why you built ÉLAN in Jawai, what you love about the place, and how you look after guests.]”</p>
<p style="margin:22px 0 0;color:#4A4348">[One more line: something only you would say — a favourite spot, a morning ritual, the people who work with you.]</p>
<div style="margin-top:26px;font-weight:700">[Owner name]</div>
<div style="font-size:14px;color:#777177">[Role], ÉLAN by DSR Hotels &amp; Group</div>
</div>
</section>

<!-- RESORTS -->
<section id="stays" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;border-radius:18px;padding:72px 64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:20px">
<h2 class="serif" style="margin:0;font-size:50px;line-height:1.05;color:#641B32">Two homes, <i>one wilderness</i></h2>
<p style="margin:0;max-width:380px;color:#777177;font-size:15px">Not sure which one suits you? Message us your plans and we'll tell you honestly.</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:28px;margin-top:40px">
<?php foreach ($resorts as $idx => $r):
    $bg = ($idx % 2 === 0) ? '#F2EFEC' : '#EAE4E6';
    $fg = ($idx % 2 === 0) ? '#641B32' : '#777177';
    $rWa = wa_url($waNum, "Hi ÉLAN team,\n\nI'm looking at {$r['name']} in Jawai.\n\nCould you share availability, room options and prices?\n\nThanks!");
?>
<article>
<div data-picture-slot="" style="width:100%;aspect-ratio:3 / 2;border-radius:12px;background:<?= $bg ?>;color:<?= $fg ?>;padding:14px;font-size:12px;box-sizing:border-box"><?php if (!empty($r['cover_image'])): ?><img src="<?= e($r['cover_image']) ?>" alt="<?= e($r['name']) ?> in <?= e($r['location']) ?>" loading="lazy" decoding="async"><?php else: ?><?= e($r['name']) ?> — the view guests see first<?php endif; ?></div>
<div style="display:flex;justify-content:space-between;align-items:baseline;gap:12px;margin-top:18px"><h3 class="serif" style="margin:0;font-size:34px;color:#641B32"><?= e($r['name']) ?></h3><span style="font-size:14px;color:#777177"><?= e($r['location']) ?></span></div>
<p style="margin:6px 0 0;color:#4A4348"><?= e($r['short_description'] ?? '') ?></p>
<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px"><a class="pill" href="<?= e($r['slug']) ?>.html" style="background:#641B32;color:#FFFFFF">See the resort</a><a class="pill" href="<?= e($rWa) ?>" style="border:1px solid #E9E3E5;color:#641B32">Ask the price</a></div>
</article>
<?php endforeach; ?>
</div>
</section>

<!-- THINGS TO DO -->
<section id="jawai" style="max-width:1400px;margin:20px auto 0;background:#641B32;color:#FFFFFF;border-radius:18px;padding:72px 64px;box-sizing:border-box;display:flex;flex-wrap:wrap;gap:56px">
<div style="flex:1 1 460px;position:relative;min-height:520px;border-radius:12px;overflow:hidden;background:#421020">
<div data-picture-slot="" style="position:absolute;inset:0;background:#421020;color:#EAE0E3;padding:14px;font-size:12px"><img width="1200" height="1800" src="assets/img/safari-jeep.jpg" alt="The ÉLAN safari jeep, ready for a drive" loading="eager" fetchpriority="high" decoding="async"></div>
<div style="position:absolute;left:0;right:0;bottom:0;padding:26px;background:rgba(66,16,32,0.70);pointer-events:none">
<div class="serif" style="font-size:34px">Leopard safari</div>
<div style="font-size:15px;color:#F6EFF1">Early morning and late afternoon drives with local guides. [Timings, and whether it's included.]</div>
</div>
</div>
<div style="flex:1 1 380px">
<h2 class="serif" style="margin:0;font-size:50px;line-height:1.05">Days shaped by <i>the wild</i></h2>
<p style="margin:14px 0 0;color:#EAE0E3">Most guests come for the leopards and end up remembering the people. Here's what we can arrange.</p>
<div style="margin-top:28px;border-top:1px solid rgba(255,255,255,0.18)">
<a href="experiences.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.18);color:#FFFFFF;text-decoration:none"><div data-picture-slot="" style="width:76px;height:76px;flex:none;border-radius:8px;background:#521629;color:#EAE0E3;font-size:10px;padding:6px;box-sizing:border-box">Horse</div><div><div style="font-weight:700">Horse riding</div><div style="font-size:14px;color:#EAE0E3">Slow rides through fields and village tracks</div></div></a>
<a href="experiences.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.18);color:#FFFFFF;text-decoration:none"><div data-picture-slot="" style="width:76px;height:76px;flex:none;border-radius:8px;background:#521629;color:#EAE0E3;font-size:10px;padding:6px;box-sizing:border-box"><img width="1200" height="1800" src="assets/img/rabari-welcome.jpg" alt="A Rabari host in a red turban at the ÉLAN entrance" loading="lazy" decoding="async"></div><div><div style="font-weight:700">Meet the Rabari</div><div style="font-size:14px;color:#EAE0E3">The herding community who've shared these hills with leopards for generations</div></div></a>
<a href="experiences.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.18);color:#FFFFFF;text-decoration:none"><div data-picture-slot="" style="width:76px;height:76px;flex:none;border-radius:8px;background:#521629;color:#EAE0E3;font-size:10px;padding:6px;box-sizing:border-box">Pottery</div><div><div style="font-weight:700">Pottery &amp; local crafts</div><div style="font-size:14px;color:#EAE0E3">Sit at the wheel with a village potter</div></div></a>
<a href="experiences.html" style="display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.18);color:#FFFFFF;text-decoration:none"><div data-picture-slot="" style="width:76px;height:76px;flex:none;border-radius:8px;background:#521629;color:#EAE0E3;font-size:10px;padding:6px;box-sizing:border-box">Dam</div><div><div style="font-weight:700">Sunset at Jawai Bandh</div><div style="font-size:14px;color:#EAE0E3">Birds on the water in winter, and the light on the hills</div></div></a>
</div>
</div>
</section>

<!-- GETTING HERE + REVIEWS -->
<section id="getting-here" style="max-width:1400px;margin:20px auto 0;display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:20px">
<div style="background:#FAF9F7;border-radius:18px;padding:48px 56px">
<h2 class="serif" style="margin:0;font-size:40px;color:#641B32">The road to <i>Jawai</i></h2>
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin-top:22px">
<div><div style="font-size:13px;font-weight:700;color:#777177">BY AIR</div><div style="margin-top:4px">Udaipur or Jodhpur airport, then [x] hrs by road</div></div>
<div><div style="font-size:13px;font-weight:700;color:#777177">BY TRAIN</div><div style="margin-top:4px">[Nearest station], [x] min away</div></div>
<div><div style="font-size:13px;font-weight:700;color:#777177">PICK-UP</div><div style="margin-top:4px">[Do you arrange transfers? Say so here.]</div></div>
<div><div style="font-size:13px;font-weight:700;color:#777177">BEST TIME</div><div style="margin-top:4px">[Your honest advice on season]</div></div>
</div>
</div>
<div style="background:#F2EFEC;border-radius:18px;padding:48px 56px">
<h2 class="serif" style="margin:0;font-size:40px;color:#641B32">In our guests&#39; <i>words</i></h2>
<p class="serif" style="margin:18px 0 0;font-size:26px;line-height:1.3;font-style:italic;color:#641B32">“<?= e($testimonial['quote'] ?? '') ?>”</p>
<div style="margin-top:12px;font-size:14px;color:#4A4348"><?= e($testimonial['guest_name'] ?? '') ?><?= !empty($testimonial['guest_city']) ? ', ' . e($testimonial['guest_city']) : '' ?> · <?= e($testimonial['source_label'] ?? 'Google review') ?></div>
<a href="<?= e($settings['google_reviews_url'] ?? '#') ?>" style="display:inline-block;margin-top:18px;font-size:14px;font-weight:700">Read all our reviews on Google</a> · <a href="jawai-travel-guide.html" style="font-size:14px;font-weight:700">Full travel guide</a>
</div>
</section>

<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;border-radius:18px;padding:72px 64px;box-sizing:border-box">
<div style="display:flex;flex-wrap:wrap;gap:56px">
<div style="flex:1 1 460px;min-width:0">
<h2 class="serif" style="margin:0;font-size:44px;line-height:1.08;color:#641B32">Luxury stays and leopard safaris in <i>Jawai</i></h2>
<p style="margin:16px 0 0;color:#4A4348">Jawai is a quiet corner of Rajasthan’s Pali district, between Udaipur and Jodhpur, known for leopards that live among granite hills close to villages and temples. ÉLAN has two resorts here: <a href="elan-luxuria.html">Élan Luxuria</a> near Jawai Bandh and <a href="elan-vanya.html">Élan Vanya</a>.</p>
<p style="margin:14px 0 0;color:#4A4348">Guests come for the <a href="leopard-safari.html">Jawai leopard safari</a>, the Rabari herding culture and long evenings by the pool. Read our guide to the <a href="best-time-to-visit-jawai.html">best time to visit Jawai</a> or the <a href="jawai-travel-guide.html">Jawai travel guide</a> before you plan.</p>
<ul style="margin:16px 0 0;padding:0;list-style:none;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px"><li><a href="leopard-safari.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Leopard safari<span style="display:block;font-weight:400;font-size:14px;color:#777177">Dawn and dusk drives</span></a></li><li><a href="places-to-visit-near-jawai.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Places near Jawai<span style="display:block;font-weight:400;font-size:14px;color:#777177">Ranakpur, Kumbhalgarh and more</span></a></li><li><a href="resorts.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Our resorts<span style="display:block;font-weight:400;font-size:14px;color:#777177">Compare both stays</span></a></li><li><a href="journal.html" style="display:block;padding:14px 16px;border:1px solid #E9E3E5;border-radius:10px;background:#FFFFFF;text-decoration:none;color:#641B32;font-weight:600">Journal<span style="display:block;font-weight:400;font-size:14px;color:#777177">Guides and stories</span></a></li></ul>
</div>
<div style="flex:1 1 420px;min-width:0">
<h2 class="serif" style="margin:0;font-size:36px;line-height:1.1;color:#641B32">Planning a stay in Jawai</h2>
<?php foreach ($homeFaqs as $faq): ?>
<details style="border-bottom:1px solid #E9E3E5;padding:16px 0"><summary style="display:flex;justify-content:space-between;gap:16px"><h3 style="margin:0;font-size:17px;font-weight:600"><?= e($faq['question']) ?></h3><span aria-hidden="true" style="color:#777177">+</span></summary><p style="margin:10px 0 0;color:#4A4348"><?= e($faq['answer']) ?></p></details>
<?php endforeach; ?>
</div>
</div>
</section>

<!-- CTA -->
<?php
$ctaVariant = 'home';
$ctaWaHref = $defaultWaHref;
$ctaWaDyn = true;
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'home';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
