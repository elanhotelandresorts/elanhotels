<?php
declare(strict_types=1);

/**
 * Dynamic Public Journal Article View (renders any published journal_posts record from MySQL).
 * Preserves exact original article layout, TOC scroll-spy, reading bar, and luxury typography.
 * Expects: $post (array), $relatedPosts (array), $settings, $baseUrl, $pageMeta.
 */
$waNum = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '917737759884')) ?: '917737759884';
$articleWaHref = wa_url($waNum, "Hi ÉLAN team,\n\nI read your article \"" . ($post['title'] ?? 'Jawai') . "\" and would like to plan a trip.\n\nThanks!");
$tocItems = json_decode_array($post['toc_json'] ?? null, []);
$keyPoints = json_decode_array($post['key_points_json'] ?? null, []);
$dateLabel = !empty($post['published_at']) ? date('j M Y', strtotime((string) $post['published_at'])) : date('j M Y');
$readLabel = !empty($post['read_time_mins']) ? ((int) $post['read_time_mins'] . ' min read') : '5 min read';

require ELAN_ROOT . '/includes/partials/head.php';
?>
<div class="page" style="font-family:Manrope,system-ui,sans-serif;color:#262522;background:#FAF9F6;font-size:16px;line-height:1.65;padding:20px;box-sizing:border-box;position:relative">
<header style="position:relative;max-width:1400px;margin:0 auto;min-height:400px;border-radius:18px;overflow:hidden;background:#262522;color:#FFFFFF;padding:150px 56px 56px;box-sizing:border-box">
<?php
$navConfig = ['variant' => 'inner', 'wa_href' => $articleWaHref];
require ELAN_ROOT . '/includes/partials/nav.php';
?>
<div style="max-width:760px">
<div style="font-size:14px;color:#FAF9F6;margin-bottom:14px"><a href="index.html" style="color:#FAF9F6">Home</a> / <a href="journal.html" style="color:#FAF9F6">Journal</a> / <?= e($post['category'] ?? 'Journal') ?></div>
<div class="lbl" style="color:#DFD7CE;margin-bottom:10px"><?= e(mb_strtoupper((string) ($post['category'] ?? 'JOURNAL'), 'UTF-8')) ?></div>
<h1 class="serif" style="margin:0;font-size:clamp(44px,5.5vw,72px);line-height:1.02"><?= e($post['title'] ?? '') ?></h1>
<p style="margin:16px 0 0;font-size:17px;color:#DFD7CE;max-width:600px"><?= e($post['author_name'] ?? 'ÉLAN Team') ?> · <?= e($dateLabel) ?> · <?= e($readLabel) ?></p>
</div>
</header>

<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<div class="art-layout">
<?php if ($tocItems !== []): ?>
<aside class="art-toc"><details><summary>IN THIS ARTICLE</summary><nav aria-label="Table of contents"><ol><?php foreach ($tocItems as $t): ?><li><a href="#<?= e((string) ($t['id'] ?? '')) ?>"><?= e((string) ($t['label'] ?? '')) ?></a></li><?php endforeach; ?></ol></nav><div class="toc-bar" aria-hidden="true"><i></i></div></details></aside>
<?php endif; ?>
<div class="art-main" style="min-width:0">
<?php if (!empty($post['featured_image'])): ?>
<div data-picture-slot style="width:100%;aspect-ratio:16 / 9;border-radius:12px;background:#E9E4DC;color:#641B32;padding:12px;font-size:12px;box-sizing:border-box;"><img width="1200" height="1800" src="<?= e($post['featured_image']) ?>" alt="<?= e($post['featured_image_alt'] ?: $post['title']) ?>" loading="lazy" decoding="async"></div>
<?php endif; ?>
<?php if (!empty($post['lead_paragraph'])): ?>
<p class="serif" style="margin:36px 0 0;font-size:28px;line-height:1.35;color:#641B32"><?= HtmlSanitizer::clean((string) $post['lead_paragraph']) ?></p>
<?php endif; ?>
<?php if ($keyPoints !== []): ?>
<div style="margin-top:28px;padding:24px 28px;border-radius:12px;background:#F3EFE9"><div class="lbl">KEY POINTS</div><ul style="margin:10px 0 0;padding-left:20px;color:#4D4A45;line-height:1.8"><?php foreach ($keyPoints as $kp): ?><li><?= e((string) $kp) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="art-body"><?= HtmlSanitizer::clean((string) ($post['body_html'] ?? '')) ?></div>

<div style="margin-top:40px;padding:24px 28px;border:1px solid #E9E4DC;border-radius:12px;display:flex;gap:18px;align-items:center">
<div style="width:64px;height:64px;flex:none;border-radius:50%;background:#F3EFE9"></div>
<div><div style="font-weight:700"><?= e($post['author_name'] ?? 'ÉLAN Team') ?></div><div style="font-size:15px;color:#76716A"><?= e($post['author_role'] ?? '') ?></div></div>
</div>
<div style="margin-top:44px;padding:28px;border-radius:12px;background:#F3EFE9;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:18px">
<div><div style="font-weight:700">Planning a safari?</div><div style="font-size:15px;color:#4D4A45">Send us your dates and we will check availability at both resorts.</div></div>
<a class="pill" href="<?= e($articleWaHref) ?>" style="background:#641B32;color:#FFFFFF">Ask on WhatsApp</a>
</div>
</div>
</div>
</section>

<?php if ($relatedPosts !== []): ?>
<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F6;color:#262522;border-radius:18px;padding:64px;box-sizing:border-box">
<h2 class="serif" style="margin:0px 0 0;font-size:40px;line-height:1.08;color:#262522">Keep reading</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:28px;margin-top:32px">
<?php foreach (array_slice($relatedPosts, 0, 3) as $rp): ?>
<a href="<?= e($rp['slug']) ?>.html" style="text-decoration:none;color:#262522;display:block">
<div data-picture-slot style="width:100%;aspect-ratio:3 / 2;border-radius:12px;background:#E9E4DC;color:#641B32;padding:12px;font-size:12px;box-sizing:border-box;"><img src="<?= e($rp['featured_image'] ?: 'assets/img/safari-jeep.jpg') ?>" alt="<?= e($rp['featured_image_alt'] ?: $rp['title']) ?>" loading="lazy" decoding="async"></div>
<div class="lbl" style="font-size:12px;margin-top:16px"><?= e(mb_strtoupper((string) $rp['category'], 'UTF-8')) ?></div>
<h3 class="serif" style="margin:6px 0 0;font-size:28px;line-height:1.15;color:#262522"><?= e($rp['title']) ?></h3>
<p style="margin:6px 0 0;font-size:15px;color:#4D4A45"><?= e($rp['excerpt'] ?? '') ?></p>
</a>
<?php endforeach; ?>
</div>
</section>
<?php endif; ?>

<?php
$ctaVariant = 'inner';
$ctaWaHref = $articleWaHref;
$ctaWaDyn = false;
require ELAN_ROOT . '/includes/partials/cta-banner.php';

$footerVariant = 'inner';
require ELAN_ROOT . '/includes/partials/footer.php';
?>
</div>
<?php require ELAN_ROOT . '/includes/partials/scripts.php'; ?>
