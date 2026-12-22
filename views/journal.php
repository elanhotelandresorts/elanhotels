<?php
declare(strict_types=1);

/**
 * Dynamic Journal Listing Page (journal.html)
 */
$waNum = $settings['whatsapp_number'] ?? '91XXXXXXXXXX';
$journalWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI read your journal and would like to plan a trip to Jawai.\n\nThanks!");
$categories = ['All', 'Jawai Travel Guide', 'Leopard Safari', 'Wildlife & Nature', 'Luxury Travel', 'Resort Experiences', 'Rajasthan Tourism'];

$featured = $journalPosts[0] ?? [
    'slug' => 'best-time-leopard-safari-jawai',
    'category' => 'Leopard Safari',
    'title' => 'Best time for a leopard safari in Jawai',
    'excerpt' => '[Two-line summary of the article.]',
    'featured_image' => 'assets/img/safari-jeep.jpg',
    'featured_image_alt' => 'The ÉLAN safari jeep, ready for a drive',
    'published_at' => null,
];

$cards = $journalPosts;
if (count($cards) <= 1) {
    $cards = [
        ['slug' => 'best-time-leopard-safari-jawai', 'category' => 'Leopard Safari', 'title' => 'Best time for a leopard safari in Jawai', 'excerpt' => '[One-line summary.]', 'featured_image' => 'assets/img/safari-jeep.jpg', 'featured_image_alt' => 'The ÉLAN safari jeep, ready for a drive', 'published_at' => null],
        ['slug' => 'best-time-leopard-safari-jawai', 'category' => 'Jawai Travel Guide', 'title' => 'Places to visit in Jawai', 'excerpt' => '[One-line summary.]', 'featured_image' => 'assets/img/resort-at-dusk.jpg', 'featured_image_alt' => 'ÉLAN Jawai at dusk, the cottages and pool below the hills', 'published_at' => null],
        ['slug' => 'best-time-leopard-safari-jawai', 'category' => 'Jawai Travel Guide', 'title' => 'The complete Jawai travel guide', 'excerpt' => '[One-line summary.]', 'featured_image' => 'assets/img/cottages-and-pool.jpg', 'featured_image_alt' => 'Terracotta cottages beside the pool', 'published_at' => null],
        ['slug' => 'best-time-leopard-safari-jawai', 'category' => 'Leopard Safari', 'title' => 'How to plan a leopard safari in Rajasthan', 'excerpt' => '[One-line summary.]', 'featured_image' => 'assets/img/room-balcony-view.jpg', 'featured_image_alt' => 'A room opening onto a shaded balcony', 'published_at' => null],
        ['slug' => 'best-time-leopard-safari-jawai', 'category' => 'Rajasthan Tourism', 'title' => 'Meet the Rabari of Jawai', 'excerpt' => '[One-line summary.]', 'featured_image' => 'assets/img/rabari-welcome.jpg', 'featured_image_alt' => 'A Rabari host in a red turban at the ÉLAN entrance', 'published_at' => null],
        ['slug' => 'best-time-leopard-safari-jawai', 'category' => 'Resort Experiences', 'title' => 'A weekend in Jawai: a simple itinerary', 'excerpt' => '[One-line summary.]', 'featured_image' => 'assets/img/poolside-breakfast.jpg', 'featured_image_alt' => 'Breakfast by the pool', 'published_at' => null],
    ];
}
$bgPalette = ['#EAE4E6', '#F2EFEC', '#EAE4E6', '#F2EFEC', '#F2EFEC'];

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#252124;background:#FFFFFF;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#641B32;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $journalWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px"><div style="font-size:14px;color:#F6EFF1;margin-bottom:14px"><a href="index.html" style="color:#F6EFF1">Home</a> / Journal</div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02">The Jawai <i>journal</i></h1>
<p style="margin:16px 0 0;font-size:17px;color:#EAE0E3;max-width:600px">Guides, stories and honest advice from the people who live and work here.</p>
</div>
</header>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;color:#252124;border-radius:18px;padding:64px;box-sizing:border-box">
<div role="group" aria-label="Filter" style="display:flex;flex-wrap:wrap;gap:10px">
<?php foreach ($categories as $i => $cat): ?>
<button<?= $i === 0 ? ' data-active="1"' : '' ?> data-grp="cats" data-i="<?= $i ?>" data-j-cat="<?= e($cat) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" class="pill" style="min-height:42px;border:1px solid <?= $i === 0 ? '#641B32;background:#641B32;color:#FFFFFF' : '#E9E3E5;background:#FFFFFF;color:#641B32' ?>"><?= e($cat) ?></button>
<?php endforeach; ?>
</div>
<div style="margin-top:32px">
<div style="display:flex;flex-wrap:wrap;gap:56px;align-items:center">
<div style="flex:1 1 520px;min-width:0"><div data-picture-slot style="width:100%;aspect-ratio:16 / 10;border-radius:12px;background:#F2EFEC;color:#641B32;padding:12px;font-size:12px;box-sizing:border-box;"><img width="1200" height="1800" src="<?= e($featured['featured_image'] ?: 'assets/img/safari-jeep.jpg') ?>" alt="<?= e($featured['featured_image_alt'] ?: $featured['title']) ?>" loading="lazy" decoding="async"></div></div>
<div style="flex:1 1 380px;min-width:0"><div class="lbl">FEATURED · <?= e(mb_strtoupper($featured['category'], 'UTF-8')) ?> · <?= e($featured['published_at'] ?: '[DATE]') ?></div><h2 class="serif" style="margin:10px 0 0;font-size:44px;line-height:1.08;color:#641B32"><?= e($featured['title']) ?></h2><p style="margin:14px 0 0;color:#4A4348;font-size:16px;max-width:680px"><?= e($featured['excerpt'] ?? '') ?></p><div style="margin-top:20px"><a class="pill" href="<?= e($featured['slug']) ?>.html" style="background:#641B32;color:#FFFFFF">Read the article</a></div></div>
</div>
</div>
<div id="journal-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:32px;margin-top:48px">
<?php foreach ($cards as $idx => $post):
    $bg = $bgPalette[$idx % count($bgPalette)];
?>
<a href="<?= e($post['slug']) ?>.html" data-post-cat="<?= e($post['category']) ?>" style="text-decoration:none;color:#252124;display:block">
<div data-picture-slot style="width:100%;aspect-ratio:3 / 2;border-radius:12px;background:<?= $bg ?>;color:#641B32;padding:12px;font-size:12px;box-sizing:border-box;"><img src="<?= e($post['featured_image'] ?: 'assets/img/safari-jeep.jpg') ?>" alt="<?= e($post['featured_image_alt'] ?: $post['title']) ?>" loading="lazy" decoding="async"></div>
<div class="lbl" style="font-size:12px;margin-top:16px"><?= e(mb_strtoupper($post['category'], 'UTF-8')) ?> · <?= e($post['published_at'] ?: '[DATE]') ?></div>
<h3 class="serif" style="margin:6px 0 0;font-size:28px;line-height:1.15;color:#641B32"><?= e($post['title']) ?></h3>
<p style="margin:6px 0 0;font-size:15px;color:#4A4348"><?= e($post['excerpt'] ?? '') ?></p>
</a>
<?php endforeach; ?>
</div>
</section>
<?php
$ctaVariant = 'inner';
$ctaWaHref = $journalWaHref;
$ctaWaDyn = false;
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<script>
(function () {
  var grid = document.getElementById('journal-grid');
  if (!grid) return;
  var items = [].slice.call(grid.querySelectorAll('[data-post-cat]'));
  document.querySelectorAll('[data-j-cat]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var cat = btn.getAttribute('data-j-cat');
      items.forEach(function (it) {
        it.style.display = (cat === 'All' || it.getAttribute('data-post-cat') === cat) ? 'block' : 'none';
      });
    });
  });
})();
</script>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
