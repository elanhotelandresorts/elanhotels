<?php
declare(strict_types=1);

/**
 * Dedicated Experience Gallery Page (/experience-gallery.html)
 * Features verified photography from all 3 ÉLAN properties with strict property separation,
 * category + property filters, responsive editorial grid, and keyboard/swipe lightbox.
 */
$waNum = $settings['whatsapp_number'] ?? '917737759884';
$galleryWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI explored your Experience Gallery and would like to plan a stay.\n\nThanks!");

// Collect curated photographs from all three properties (DB-backed with verified fallbacks)
$allResorts = ResortRepository::allActive();
$items = [];
$catCounts = [];

$mapExpCat = static function (string $rawCat): string {
    return match (strtolower(trim($rawCat))) {
        'rooms', 'accommodation', 'suites' => 'Accommodation',
        'dining', 'pool & dining', 'food' => 'Dining',
        'architecture', 'bath & wellness', 'interiors' => 'Architecture & Interiors',
        'experiences', 'hospitality', 'wildlife' => 'Resort Experiences',
        default => 'Nature & Outdoors',
    };
};

foreach ($allResorts as $r) {
    $rId = (int) ($r['id'] ?? 0);
    $rSlug = (string) $r['slug'];
    $rName = (string) $r['name'];
    $photos = ResortRepository::galleryForResort($rId, $rSlug);
    foreach ($photos as $p) {
        $src = trim((string) ($p['file_path'] ?? ''));
        if ($src === '') continue;
        $rawCat = (string) ($p['category'] ?? 'Architecture');
        $expCat = $mapExpCat($rawCat);
        if (str_contains(strtolower($src), 'hills') || str_contains(strtolower($src), 'garden') || str_contains(strtolower($src), 'walkway')) {
            $expCat = 'Nature & Outdoors';
        }
        $items[] = [
            'src' => $src,
            'alt' => (string) ($p['alt_text'] ?? $rName),
            'caption' => (string) ($p['caption'] ?? $p['alt_text'] ?? ''),
            'property' => $rName,
            'property_slug' => $rSlug,
            'category' => $expCat,
            'width' => (int) ($p['width'] ?? 1600),
            'height' => (int) ($p['height'] ?? 1067),
        ];
        $catCounts[$rName] = ($catCounts[$rName] ?? 0) + 1;
        $catCounts[$expCat] = ($catCounts[$expCat] ?? 0) + 1;
    }
}

$filterOrder = [
    'All Experiences',
    'Élan Luxuria',
    'Élan Vanya',
    'Élan Kadambagh',
    'Accommodation',
    'Dining',
    'Nature & Outdoors',
    'Resort Experiences',
    'Architecture & Interiors',
];
$activeFilters = ['All Experiences'];
foreach ($filterOrder as $f) {
    if ($f === 'All Experiences') continue;
    if (!empty($catCounts[$f])) {
        $activeFilters[] = $f;
    }
}

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">

<!-- HERO -->
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:146px 56px 56px;box-sizing:border-box">
<div data-picture-slot style="position:absolute;inset:0;background:#262522"><img src="assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg" alt="ÉLAN Experience Gallery — Jawai and Sariska" width="1920" height="1124" loading="eager" fetchpriority="high" decoding="async"></div>
<div style="position:absolute;inset:0;background:rgba(38,37,34,0.52);pointer-events:none"></div>
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $galleryWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="position:relative;max-width:760px">
<div style="font-size:13px;color:#FAF9F6;margin-bottom:12px"><a href="index.html" style="color:#FAF9F6">Home</a> / Experience Gallery</div>
<h1 class="serif" style="margin:0;font-size:clamp(42px,5.5vw,72px);line-height:1.02">A Closer Look at <i>ÉLAN.</i></h1>
<p style="margin:14px 0 0;font-size:17px;color:#FAF9F6;max-width:620px">Every destination has a story. Explore the places, spaces and experiences that bring the ÉLAN hospitality experience to life.</p>
</div>
</header>

<!-- FILTERABLE EDITORIAL EXPERIENCE GALLERY -->
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FFFFFF;border:1px solid #E9E4DC;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div role="group" aria-label="Filter experiences by property or category" style="display:flex;flex-wrap:wrap;gap:10px">
<?php foreach ($activeFilters as $i => $f): ?>
<button type="button" data-exp-filter="<?= e($f) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" class="pill" style="min-height:42px;border:1px solid <?= $i === 0 ? '#641B32;background:#641B32;color:#FFFFFF' : '#E9E4DC;background:#FAF9F6;color:#262522' ?>"><?= e($f) ?></button>
<?php endforeach; ?>
</div>

<div id="exp-gallery-grid" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:230px;gap:14px;margin-top:28px">
<?php foreach ($items as $idx => $it):
    $isPortrait = ($it['height'] > $it['width']);
    $spanCss = '';
    if ($idx % 9 === 0) {
        $spanCss = 'grid-column:span 2;grid-row:span 2;';
    } elseif ($isPortrait) {
        $spanCss = 'grid-row:span 2;';
    } elseif ($idx % 7 === 0) {
        $spanCss = 'grid-column:span 2;';
    }
?>
<figure data-exp-tile data-prop="<?= e($it['property']) ?>" data-cat="<?= e($it['category']) ?>" role="button" tabindex="0" aria-label="<?= e($it['property']) ?>: <?= e($it['caption']) ?>" style="<?= $spanCss ?>margin:0;position:relative;border-radius:12px;overflow:hidden;background:#F3EFE9;cursor:zoom-in">
<img src="<?= e($it['src']) ?>" alt="<?= e($it['alt']) ?>" width="<?= $it['width'] ?>" height="<?= $it['height'] ?>" loading="lazy" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease">
<figcaption style="position:absolute;left:0;right:0;bottom:0;padding:14px 16px;background:linear-gradient(180deg,rgba(38,37,34,0) 0%,rgba(38,37,34,0.78) 100%);color:#FFFFFF;pointer-events:none">
<div style="font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#DFD7CE"><?= e($it['property']) ?> · <?= e($it['category']) ?></div>
<div style="font-size:13px;line-height:1.35;margin-top:2px"><?= e($it['caption']) ?></div>
</figcaption>
</figure>
<?php endforeach; ?>
</div>
<p style="margin:20px 0 0;color:#76716A;font-size:14px">Click or tap any photograph to open the full-screen viewer. Use arrow keys or swipe to browse.</p>
</section>

<?php
$ctaVariant = 'inner';
$ctaWaHref = $galleryWaHref;
$ctaWaDyn = false;
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>

<script>
(function () {
  var grid = document.getElementById('exp-gallery-grid');
  if (!grid) return;
  var tiles = [].slice.call(grid.querySelectorAll('[data-exp-tile]'));
  var buttons = [].slice.call(document.querySelectorAll('[data-exp-filter]'));

  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var val = btn.getAttribute('data-exp-filter');
      buttons.forEach(function (b) {
        var on = (b === btn);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
        b.style.background = on ? '#641B32' : '#FAF9F6';
        b.style.color = on ? '#FFFFFF' : '#262522';
        b.style.borderColor = on ? '#641B32' : '#E9E4DC';
      });
      tiles.forEach(function (t) {
        var match = (val === 'All Experiences') ||
          (t.getAttribute('data-prop') === val) ||
          (t.getAttribute('data-cat') === val);
        t.hidden = !match;
      });
    });
  });

  function openLightbox(tile) {
    if (typeof window.elanLightbox !== 'function') return;
    var visible = tiles.filter(function (t) { return !t.hidden; });
    var idx = visible.indexOf(tile);
    if (idx < 0) return;
    var payload = visible.map(function (t) {
      var im = t.querySelector('img');
      return {
        src: im ? im.getAttribute('src') : '',
        alt: (t.getAttribute('data-prop') || '') + ' — ' + (im ? (im.getAttribute('alt') || '') : ''),
        category: t.getAttribute('data-cat') || ''
      };
    });
    window.elanLightbox(payload, idx);
  }

  tiles.forEach(function (t) {
    t.addEventListener('click', function () { openLightbox(t); });
    t.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openLightbox(t); }
    });
  });
})();
</script>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
