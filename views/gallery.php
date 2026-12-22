<?php
declare(strict_types=1);

/**
 * Dynamic Photo Gallery View (gallery.html)
 * Renders DB gallery_images with working category filter pills and full-screen lightbox.
 */
$waNum = $settings['whatsapp_number'] ?? '917737759884';
$galleryWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI saw your gallery and would like to plan a stay.\n\nThanks!");
$categories = ['All', 'Resorts', 'Rooms', 'Wildlife', 'Food', 'People', 'Jawai'];
$bgPalette = ['#F3EFE9', '#E9E4DC', '#F3EFE9', '#E9E4DC', '#F3EFE9'];

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $galleryWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#FAF9F6;margin-bottom:14px"><a href="index.html" style="color:#FAF9F6">Home</a> / Gallery</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">Moments from <i>Jawai</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#DFD7CE;max-width:600px">Photos from both resorts and around Jawai, taken by our team and guests.</p>
</div>
</header>

<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div role="group" aria-label="Filter" style="display:flex;flex-wrap:wrap;gap:10px">
<?php foreach ($categories as $i => $cat): ?>
<button<?= $i === 0 ? ' data-active="1"' : '' ?> data-grp="cats" data-i="<?= $i ?>" data-gal-cat="<?= e($cat) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" class="pill" style="min-height:42px;border:1px solid <?= $i === 0 ? '#641B32;background:#641B32;color:#FFFFFF' : '#E9E4DC;background:#FFFFFF;color:#641B32' ?>"><?= e($cat) ?></button>
<?php endforeach; ?>
</div>
<div id="global-gallery-grid" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:240px;gap:14px;margin-top:28px">
<?php foreach ($galleryImages as $idx => $img):
    $span = $img['grid_span'] ?? 'normal';
    $spanCss = match ($span) {
        'big' => 'grid-column:span 2;grid-row:span 2;',
        'wide' => 'grid-column:span 2;',
        'tall' => 'grid-row:span 2;',
        default => ';',
    };
    $bg = $bgPalette[$idx % count($bgPalette)];
    $catName = $img['global_category'] ?? $img['category'] ?? 'Resorts';
?>
<div data-picture-slot data-item-cat="<?= e($catName) ?>" role="button" tabindex="0" aria-label="Open photo: <?= e($img['alt_text'] ?? '') ?>" style="<?= $spanCss ?>border-radius:10px;background:<?= $bg ?>;color:#641B32;padding:12px;font-size:12px;cursor:zoom-in"><img width="<?= (int) ($img['width'] ?? 1800) ?>" height="<?= (int) ($img['height'] ?? 1200) ?>" src="<?= e($img['file_path']) ?>" alt="<?= e($img['alt_text'] ?? '') ?>" loading="lazy" decoding="async"></div>
<?php endforeach; ?>
</div>
<p style="margin:18px 0 0;color:#76716A;font-size:14px;max-width:680px">Tap any photo to open it full screen.</p>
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
  var grid = document.getElementById('global-gallery-grid');
  if (!grid) return;
  var tiles = [].slice.call(grid.querySelectorAll('[data-item-cat]'));
  document.querySelectorAll('[data-gal-cat]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var cat = btn.getAttribute('data-gal-cat');
      tiles.forEach(function (t) {
        t.hidden = (cat !== 'All' && t.getAttribute('data-item-cat') !== cat);
      });
    });
  });
  function openTile(tile) {
    if (typeof window.elanLightbox !== 'function') return;
    var visible = tiles.filter(function (t) { return !t.hidden; });
    var idx = visible.indexOf(tile);
    if (idx < 0) return;
    var items = visible.map(function (t) {
      var im = t.querySelector('img');
      return {
        src: im ? im.getAttribute('src') : '',
        alt: im ? (im.getAttribute('alt') || '') : '',
        category: t.getAttribute('data-item-cat') || ''
      };
    });
    window.elanLightbox(items, idx);
  }
  tiles.forEach(function (tile) {
    tile.addEventListener('click', function () { openTile(tile); });
    tile.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openTile(tile); }
    });
  });
})();
</script>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
