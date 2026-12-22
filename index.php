<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — Core PHP Front Controller
 * Routes all 25+ pages (both .html legacy URLs and extensionless clean URLs)
 * and dynamically renders MySQL-backed resort, room, gallery, journal, FAQ, and SEO data.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/sanitizer.php';
require_once __DIR__ . '/includes/repositories/SettingsRepository.php';
require_once __DIR__ . '/includes/repositories/ResortRepository.php';
require_once __DIR__ . '/includes/repositories/PageRepository.php';
require_once __DIR__ . '/includes/repositories/GalleryRepository.php';
require_once __DIR__ . '/includes/repositories/ReelRepository.php';
require_once __DIR__ . '/includes/repositories/JournalRepository.php';
require_once __DIR__ . '/includes/repositories/FaqRepository.php';

$settings = SettingsRepository::all();
$baseUrl = elan_base_url($settings['site_url'] ?? null);

// Resolve requested slug from query (?route=...) or REQUEST_URI
$rawRoute = (string) ($_GET['route'] ?? '');
if ($rawRoute === '') {
    $uriPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $rawRoute = trim($uriPath, '/');
}
$rawRoute = trim($rawRoute, '/');
$slug = preg_replace('/\.html$/i', '', $rawRoute) ?? '';
if ($slug === '' || $slug === 'index' || $slug === 'index.php') {
    $slug = 'index';
}
if (!preg_match('/^[a-z0-9\-]+$/i', $slug)) {
    $slug = '404';
}
$slug = strtolower($slug);
if ($slug === 'booking-policy') {
    $slug = 'cancellation-policy';
}

// Load DB page metadata (including unpublished check so unpublished pages return 404)
$anyDbPage = PageRepository::findAnyBySlug($slug);
if ($anyDbPage !== null && !(int) $anyDbPage['is_published'] && $slug !== '404') {
    $slug = '404';
    $dbPage = null;
} else {
    $dbPage = $anyDbPage;
}

// Complete 25-page verbatim fallback SEO map (from original ELAN-website-html.zip)
$fallbackSeo = [
    'index' => ['Luxury Resorts in Jawai, Rajasthan | Leopard Safari Stays | ÉLAN', 'Two luxury resorts in the leopard hills of Jawai, Rajasthan. Stay at Élan Luxuria or Élan Vanya, add a leopard safari, and book directly on WhatsApp.', '/', 'assets/img/resort-at-dusk.jpg', 'website', 'Home'],
    'resorts' => ['Our Resorts in Jawai: Élan Luxuria & Élan Vanya | ÉLAN', 'Compare ÉLAN’s two resorts in Jawai, Rajasthan, and choose the stay that suits you. Both can arrange leopard safaris. Ask the price on WhatsApp.', 'resorts.html', 'assets/img/cottages-and-pool.jpg', 'website', 'Organization'],
    'elan-luxuria' => ['Élan Luxuria, Jawai Bandh | Luxury Resort & Leopard Safari', 'Élan Luxuria is a luxury resort at Jawai Bandh, Rajasthan. See rooms, amenities, dining and leopard safari options, then check dates on WhatsApp.', 'elan-luxuria.html', 'assets/img/resorts/luxuria/hero-exterior-cottages.jpg', 'website', 'Hotel'],
    'elan-vanya' => ['Élan Vanya, Jawai | Resort Stay in Rajasthan’s Leopard Hills', 'Élan Vanya is an ÉLAN resort in Jawai, Rajasthan, among the granite leopard hills. See rooms, amenities, Dune & Flame dining and safaris, then check dates on WhatsApp.', 'elan-vanya.html', 'assets/img/resorts/vanya/hero-twilight-panorama.jpg', 'website', 'Hotel'],
    'elan-kadambagh' => ['Élan Kadambagh, Sariska | ÉLAN by DSR Hotels & Group', 'Élan Kadambagh in Sariska, Rajasthan, by DSR Hotels & Group. Enquire directly with our hospitality team for stays and experiences.', 'elan-kadambagh.html', 'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg', 'website', 'Hotel'],
    'experience-gallery' => ['ÉLAN Experience Gallery | Explore Our Resorts & Experiences', 'Explore the ÉLAN Hotels & Resorts experience gallery featuring Luxuria, Vanya and Kadambagh through authentic resort photography and memorable experiences.', 'experience-gallery.html', 'assets/img/resorts/kadambagh/hero-sunset-pool-courtyard.jpg', 'website', 'Organization'],
    'experiences' => ['Things to Do in Jawai | Leopard Safari & Culture | ÉLAN', 'Leopard safaris, wildlife photography, village visits and sunsets at Jawai Bandh. See the experiences ÉLAN can arrange during your stay in Jawai.', 'experiences.html', 'assets/img/safari-jeep.jpg', 'website', 'Organization'],
    'leopard-safari' => ['Jawai Leopard Safari | Timings, Tips & Booking | ÉLAN', 'Plan a leopard safari in Jawai, Rajasthan: what a drive is like, what to bring and how to book it with your ÉLAN stay on WhatsApp.', 'leopard-safari.html', 'assets/img/safari-jeep.jpg', 'website', 'BreadcrumbList'],
    'wildlife-photography' => ['Wildlife & Bird Photography in Jawai | ÉLAN', 'Hyenas, nilgai, crocodiles and winter birds at Jawai Bandh. Plan wildlife and bird photography in Jawai during your ÉLAN stay.', 'wildlife-photography.html', 'assets/img/resort-at-dusk.jpg', 'website', 'BreadcrumbList'],
    'nature-landscapes' => ['Nature & Landscapes of Jawai | Walks and Sunsets | ÉLAN', 'Granite hills, open scrub and sunsets over Jawai Bandh. Short walks and sunrise spots you can enjoy from ÉLAN in Jawai, Rajasthan.', 'nature-landscapes.html', 'assets/img/cottages-and-pool.jpg', 'website', 'BreadcrumbList'],
    'village-culture' => ['Rabari Village & Culture Experiences in Jawai | ÉLAN', 'Meet Rabari herders, visit a village potter and see how people in Jawai live alongside leopards. Cultural experiences arranged by ÉLAN.', 'village-culture.html', 'assets/img/rabari-welcome.jpg', 'website', 'BreadcrumbList'],
    'explore-jawai' => ['Explore Jawai, Rajasthan | Travel Information | ÉLAN', 'Jawai is a land of granite hills, leopards and Rabari herders in Pali district, between Udaipur and Jodhpur. Plan your visit with ÉLAN.', 'explore-jawai.html', 'assets/img/resort-at-dusk.jpg', 'website', 'Organization'],
    'best-time-to-visit-jawai' => ['Best Time to Visit Jawai | Seasons & Weather Guide | ÉLAN', 'When to visit Jawai, Rajasthan: what winter, summer and monsoon are like, and which months suit a leopard safari.', 'best-time-to-visit-jawai.html', 'assets/img/cottages-and-pool.jpg', 'website', 'BreadcrumbList'],
    'jawai-travel-guide' => ['Jawai Travel Guide | How to Reach, What to Pack | ÉLAN', 'How to reach Jawai by air, train and road, what to pack, and how to be a good guest in Jawai’s villages and leopard hills.', 'jawai-travel-guide.html', 'assets/img/safari-jeep.jpg', 'website', 'BreadcrumbList'],
    'places-to-visit-near-jawai' => ['Places to Visit near Jawai | Day Trips | ÉLAN', 'Day trips from Jawai: Ranakpur Jain Temple, Kumbhalgarh Fort, Jawai Bandh, Bera, Mount Abu and Udaipur. Let ÉLAN plan the route.', 'places-to-visit-near-jawai.html', 'assets/img/resort-at-dusk.jpg', 'website', 'BreadcrumbList'],
    'gallery' => ['Photo Gallery | ÉLAN Resorts in Jawai, Rajasthan', 'Photos of ÉLAN in Jawai: rooms, pools, food, safaris and the people who make your stay.', 'gallery.html', 'assets/img/four-poster-room.jpg', 'website', 'Organization'],
    'journal' => ['Jawai Journal | Travel Guides & Leopard Safari Tips | ÉLAN', 'Guides and honest advice on Jawai, leopard safaris and Rajasthan travel, from the team at ÉLAN.', 'journal.html', 'assets/img/safari-jeep.jpg', 'website', 'Organization'],
    'best-time-leopard-safari-jawai' => ['Best Time for a Leopard Safari in Jawai (Season Guide)', 'The best months for a leopard safari in Jawai, Rajasthan, how morning and evening drives compare, what to pack, and how to book.', 'best-time-leopard-safari-jawai.html', 'assets/img/safari-jeep.jpg', 'article', 'BlogPosting'],
    'about' => ['About ÉLAN | Resorts in Jawai by DSR Hotels & Group', 'The story of ÉLAN, a group of resorts in Jawai, Rajasthan, by DSR Hotels & Group, and the people who look after you during your stay.', 'about.html', 'assets/img/rabari-welcome.jpg', 'website', 'Organization'],
    'dsr-group' => ['DSR Hotels & Group | The Company Behind ÉLAN Resorts', 'DSR Hotels & Group builds and runs ÉLAN resorts in Jawai, Rajasthan. Our story, our hotels, leadership, associations, and how to partner with us.', 'dsr-group.html', 'assets/img/cottages-and-pool.jpg', 'website', 'DSRGroup'],
    'investors' => ['Invest in Boutique Resorts in Jawai | DSR Hotels & Group', 'Partner with DSR Hotels & Group, the company behind ÉLAN resorts in Jawai, Rajasthan. Development, joint venture and brand partnership opportunities.', 'investors.html', 'assets/img/resort-at-dusk.jpg', 'website', 'BreadcrumbList'],
    'contact' => ['Contact ÉLAN Jawai | WhatsApp, Phone & Directions', 'Reach ÉLAN on WhatsApp, phone or email, and find directions to Élan Luxuria and Élan Vanya in Jawai, Rajasthan.', 'contact.html', 'assets/img/rabari-welcome.jpg', 'website', 'Organization'],
    'faqs' => ['FAQs | Booking, Leopard Safari & Getting to Jawai | ÉLAN', 'Answers to common questions about booking ÉLAN, leopard safaris, food, children and getting to Jawai, Rajasthan.', 'faqs.html', 'assets/img/resort-at-dusk.jpg', 'website', 'Organization'],
    'privacy-policy' => ['Privacy Policy | ÉLAN Jawai', 'How ÉLAN collects, uses and protects your information.', 'privacy-policy.html', 'assets/img/resort-at-dusk.jpg', 'website', 'None'],
    'terms-and-conditions' => ['Terms & Conditions | ÉLAN Jawai', 'Terms for bookings, payments, stays and activities at ÉLAN in Jawai.', 'terms-and-conditions.html', 'assets/img/resort-at-dusk.jpg', 'website', 'None'],
    'cancellation-policy' => ['Cancellation Policy | ÉLAN Jawai', 'How cancellations, refunds and date changes work for stays at ÉLAN in Jawai.', 'cancellation-policy.html', 'assets/img/resort-at-dusk.jpg', 'website', 'None'],
    '404' => ['Page Not Found | ÉLAN Jawai', 'The page you are looking for has moved. Return to ÉLAN’s resorts in Jawai.', '404.html', 'assets/img/resort-at-dusk.jpg', 'website', 'None'],
];

// Fallback 3-level breadcrumbs matching original ELAN-website-html.zip
$fallbackBreadcrumbs = [
    'leopard-safari' => [['name' => 'Home', 'path' => '/'], ['name' => 'Experiences', 'path' => 'experiences.html'], ['name' => 'Jawai Leopard Safari', 'path' => 'leopard-safari.html']],
    'wildlife-photography' => [['name' => 'Home', 'path' => '/'], ['name' => 'Experiences', 'path' => 'experiences.html'], ['name' => 'Wildlife & Bird Photography in Jawai', 'path' => 'wildlife-photography.html']],
    'nature-landscapes' => [['name' => 'Home', 'path' => '/'], ['name' => 'Experiences', 'path' => 'experiences.html'], ['name' => 'Nature & Landscapes of Jawai', 'path' => 'nature-landscapes.html']],
    'village-culture' => [['name' => 'Home', 'path' => '/'], ['name' => 'Experiences', 'path' => 'experiences.html'], ['name' => 'Rabari Village & Culture Experiences in Jawai', 'path' => 'village-culture.html']],
    'best-time-to-visit-jawai' => [['name' => 'Home', 'path' => '/'], ['name' => 'Explore Jawai', 'path' => 'explore-jawai.html'], ['name' => 'Best Time to Visit Jawai', 'path' => 'best-time-to-visit-jawai.html']],
    'jawai-travel-guide' => [['name' => 'Home', 'path' => '/'], ['name' => 'Explore Jawai', 'path' => 'explore-jawai.html'], ['name' => 'Jawai Travel Guide', 'path' => 'jawai-travel-guide.html']],
    'places-to-visit-near-jawai' => [['name' => 'Home', 'path' => '/'], ['name' => 'Explore Jawai', 'path' => 'explore-jawai.html'], ['name' => 'Places to Visit near Jawai', 'path' => 'places-to-visit-near-jawai.html']],
    'dsr-group' => [['name' => 'Home', 'path' => '/'], ['name' => 'About', 'path' => 'about.html'], ['name' => 'DSR Hotels & Group', 'path' => 'dsr-group.html']],
    'investors' => [['name' => 'Home', 'path' => '/'], ['name' => 'DSR Hotels & Group', 'path' => 'dsr-group.html'], ['name' => 'Investors', 'path' => 'investors.html']],
    'best-time-leopard-safari-jawai' => [['name' => 'Home', 'path' => '/'], ['name' => 'Journal', 'path' => 'journal.html'], ['name' => 'Best time for a leopard safari in Jawai', 'path' => 'best-time-leopard-safari-jawai.html']],
];

$fb = $fallbackSeo[$slug] ?? [ucwords(str_replace('-', ' ', $slug)) . ' | ÉLAN Jawai', '', $slug . '.html', 'assets/img/resort-at-dusk.jpg', 'website', 'Organization'];

$pageMeta = [
    'title' => $dbPage['meta_title'] ?? $fb[0],
    'description' => $dbPage['meta_description'] ?? $fb[1],
    'canonical' => abs_url($baseUrl, $dbPage['canonical_path'] ?? $fb[2]),
    'robots' => $dbPage['robots_meta'] ?? ($slug === '404' ? 'noindex, follow' : 'index, follow, max-image-preview:large'),
    'og_type' => $dbPage['og_type'] ?? $fb[4],
    'og_title' => $dbPage['og_title'] ?? '',
    'og_description' => $dbPage['og_description'] ?? '',
    'og_image' => $dbPage['og_image'] ?? $fb[3],
    'preload_image' => '',
    'archetype' => 'inner',
    'data_page' => '',
    'json_ld' => [],
];

// 1. HOME PAGE
if ($slug === 'index') {
    $resorts = ResortRepository::allActive();
    $heroSlides = GalleryRepository::homeHeroSlides();
    $homeFaqs = FaqRepository::forScope('home');
    $testimonial = FaqRepository::featuredTestimonial();
    $instagramReels = ReelRepository::allPublished();

    $graph = [
        schema_organization($baseUrl, $settings),
        [
            '@type' => 'WebSite',
            '@id' => abs_url($baseUrl, '#site'),
            'url' => abs_url($baseUrl, '/'),
            'name' => $settings['site_name'] ?? 'ÉLAN Jawai',
            'publisher' => ['@id' => abs_url($baseUrl, '#org')],
            'inLanguage' => 'en-IN',
        ],
    ];
    foreach ($resorts as $r) {
        $graph[] = schema_hotel($baseUrl, $r, ResortRepository::galleryForResort((int) ($r['id'] ?? 0)));
    }

    $pageMeta['archetype'] = 'home';
    $pageMeta['data_page'] = 'home';
    $pageMeta['preload_image'] = $heroSlides[0]['file_path'] ?? 'assets/img/resort-at-dusk.jpg';
    $pageMeta['json_ld'] = $graph;

    require ELAN_ROOT . '/views/home.php';
    exit;
}

// 2. RESORTS COMPARISON PAGE
if ($slug === 'resorts') {
    $resorts = ResortRepository::allActive();
    $pageMeta['json_ld'] = [schema_organization($baseUrl, $settings)];
    require ELAN_ROOT . '/views/resorts.php';
    exit;
}

// 3. DYNAMIC RESORT DETAIL PAGE (elan-luxuria, elan-vanya, or any future DB resort)
$resort = ResortRepository::findBySlug($slug);
if ($resort !== null) {
    $resortId = (int) ($resort['id'] ?? 0);
    $rooms = ResortRepository::roomsForResort($resortId, $slug);
    $resortFaqs = FaqRepository::forScope('resort', $resortId);
    $resortGallery = ResortRepository::galleryForResort($resortId, $slug);
    $allResorts = ResortRepository::allActive();
    $siblingResorts = array_values(array_filter($allResorts, static fn(array $r): bool => $r['slug'] !== $slug));

    $pageMeta['archetype'] = 'resort';
    $pageMeta['data_page'] = $resort['name'];
    $resortPhoneDigits = preg_replace('/[^0-9]/', '', (string) ($resort['phone'] ?? ''));
    if (strlen($resortPhoneDigits) === 10) {
        $resortPhoneDigits = '91' . $resortPhoneDigits;
    }
    if (strlen($resortPhoneDigits) >= 10) {
        $pageMeta['wa_num'] = $resortPhoneDigits;
    }
    $pageMeta['preload_image'] = $resortGallery[0]['file_path'] ?? ($resort['cover_image'] ?? '');
    if (!empty($resort['meta_title'])) {
        $pageMeta['title'] = $resort['meta_title'];
    }
    if (!empty($resort['meta_description'])) {
        $pageMeta['description'] = $resort['meta_description'];
    }
    if (!empty($resort['og_image'])) {
        $pageMeta['og_image'] = $resort['og_image'];
    }
    $pageMeta['json_ld'] = [
        schema_hotel($baseUrl, $resort, $resortGallery),
        schema_breadcrumbs($baseUrl, [
            ['name' => 'Home', 'path' => '/'],
            ['name' => 'Our resorts', 'path' => 'resorts.html'],
            ['name' => $resort['name'], 'path' => $slug . '.html'],
        ]),
    ];

    require ELAN_ROOT . '/views/resort.php';
    exit;
}

// 4. GALLERY & EXPERIENCE GALLERY PAGES
if ($slug === 'experience-gallery') {
    $pageMeta['json_ld'] = [
        schema_organization($baseUrl, $settings),
        schema_breadcrumbs($baseUrl, [
            ['name' => 'Home', 'path' => '/'],
            ['name' => 'Experience Gallery', 'path' => 'experience-gallery.html'],
        ]),
    ];
    require ELAN_ROOT . '/views/experience-gallery.php';
    exit;
}

if ($slug === 'gallery') {
    $galleryImages = GalleryRepository::globalGallery();
    $pageMeta['json_ld'] = [schema_organization($baseUrl, $settings)];
    require ELAN_ROOT . '/views/gallery.php';
    exit;
}

// 5. JOURNAL LISTING PAGE
if ($slug === 'journal') {
    $journalPosts = JournalRepository::allPublished();
    $pageMeta['json_ld'] = [schema_organization($baseUrl, $settings)];
    require ELAN_ROOT . '/views/journal.php';
    exit;
}

// 6. CONTACT PAGE
if ($slug === 'contact') {
    $resorts = ResortRepository::allActive();
    $pageMeta['json_ld'] = [schema_organization($baseUrl, $settings)];
    require ELAN_ROOT . '/views/contact.php';
    exit;
}

// 6.5 DYNAMIC JOURNAL ARTICLE PAGE (renders any published journal_posts record from MySQL)
$journalPost = JournalRepository::findBySlug($slug);
if ($journalPost !== null && !empty($journalPost['body_html'])) {
    $post = $journalPost;
    $allPosts = JournalRepository::allPublished();
    $relatedPosts = array_values(array_filter($allPosts, static fn(array $p): bool => $p['slug'] !== $slug));

    $pageMeta['title'] = $post['meta_title'] ?: ($post['title'] . ' | ÉLAN Jawai');
    $pageMeta['description'] = $post['meta_description'] ?: ($post['excerpt'] ?? '');
    $pageMeta['canonical'] = abs_url($baseUrl, $post['canonical_path'] ?: ($slug . '.html'));
    $pageMeta['og_type'] = 'article';
    $pageMeta['og_image'] = $post['og_image'] ?: ($post['featured_image'] ?: 'assets/img/safari-jeep.jpg');

    $blogNode = [
        '@type' => 'BlogPosting',
        'headline' => $post['title'],
        'description' => $pageMeta['description'],
        'image' => [abs_url($baseUrl, $pageMeta['og_image'])],
        'publisher' => ['@id' => abs_url($baseUrl, '#org')],
        'mainEntityOfPage' => $pageMeta['canonical'],
        'inLanguage' => 'en-IN',
    ];
    if (!empty($post['author_name']) && !is_placeholder($post['author_name'])) {
        $blogNode['author'] = ['@type' => 'Person', 'name' => $post['author_name']];
    }
    if (!empty($post['published_at'])) {
        $blogNode['datePublished'] = $post['published_at'];
        $blogNode['dateModified'] = substr((string) ($post['updated_at'] ?? $post['published_at']), 0, 10);
    }
    $pageMeta['json_ld'] = [
        $blogNode,
        schema_organization($baseUrl, $settings),
        schema_breadcrumbs($baseUrl, [
            ['name' => 'Home', 'path' => '/'],
            ['name' => 'Journal', 'path' => 'journal.html'],
            ['name' => $post['title'], 'path' => $slug . '.html'],
        ]),
    ];

    require ELAN_ROOT . '/views/article.php';
    exit;
}

// 7. STANDARD INNER / ARTICLE / POLICY PAGES
$innerView = ELAN_ROOT . '/views/pages/' . $slug . '.php';
if ($slug !== '404' && is_file($innerView)) {
    $schemaType = $dbPage['schema_type'] ?? $fb[5];
    $bcItems = json_decode_array($dbPage['breadcrumb_json'] ?? null, $fallbackBreadcrumbs[$slug] ?? []);

    if ($slug === 'dsr-group' || $schemaType === 'DSRGroup') {
        $resorts = ResortRepository::allActive();
        $orgNode = schema_organization($baseUrl, $settings);
        $orgNode['description'] = $pageMeta['description'];
        $orgNode['brand'] = [['@type' => 'Brand', 'name' => 'ÉLAN']];
        $orgNode['subOrganization'] = [];
        $hotelNodes = [];
        foreach ($resorts as $r) {
            $hotelId = abs_url($baseUrl, $r['slug'] . '.html#hotel');
            $orgNode['subOrganization'][] = ['@id' => $hotelId];
            $hotelNodes[] = schema_hotel($baseUrl, $r, ResortRepository::galleryForResort((int) ($r['id'] ?? 0)));
        }
        $graph = array_merge([$orgNode], $hotelNodes);
        if ($bcItems !== []) {
            $graph[] = schema_breadcrumbs($baseUrl, $bcItems);
        }
        $pageMeta['preload_image'] = 'assets/img/cottages-and-pool.jpg';
        $pageMeta['json_ld'] = $graph;
    } elseif ($schemaType === 'BlogPosting') {
        $post = JournalRepository::findBySlug($slug);
        $blogNode = [
            '@type' => 'BlogPosting',
            'headline' => $post['title'] ?? $pageMeta['title'],
            'description' => $pageMeta['description'],
            'image' => [abs_url($baseUrl, $pageMeta['og_image'])],
            'publisher' => ['@id' => abs_url($baseUrl, '#org')],
            'mainEntityOfPage' => $pageMeta['canonical'],
            'inLanguage' => 'en-IN',
        ];
        if (!empty($post['author_name']) && !is_placeholder($post['author_name'])) {
            $blogNode['author'] = ['@type' => 'Person', 'name' => $post['author_name']];
        }
        if (!empty($post['published_at'])) {
            $blogNode['datePublished'] = $post['published_at'];
            $blogNode['dateModified'] = substr((string) ($post['updated_at'] ?? $post['published_at']), 0, 10);
        }
        $graph = [$blogNode, schema_organization($baseUrl, $settings)];
        if ($bcItems !== []) {
            $graph[] = schema_breadcrumbs($baseUrl, $bcItems);
        }
        $pageMeta['json_ld'] = $graph;
    } elseif ($schemaType === 'BreadcrumbList') {
        $graph = [schema_organization($baseUrl, $settings)];
        if ($bcItems !== []) {
            $graph[] = schema_breadcrumbs($baseUrl, $bcItems);
        } else {
            $graph[] = schema_breadcrumbs($baseUrl, [
                ['name' => 'Home', 'path' => '/'],
                ['name' => $dbPage['title'] ?? ucwords(str_replace('-', ' ', $slug)), 'path' => $slug . '.html'],
            ]);
        }
        $pageMeta['json_ld'] = $graph;
    } elseif ($schemaType !== 'None') {
        $pageMeta['json_ld'] = [schema_organization($baseUrl, $settings)];
    }

    ob_start();
    require $innerView;
    $rendered = (string) ob_get_clean();

    // Apply live CMS overrides (h1, hero_subtitle, body_html) if edited in Admin Page CMS
    if ($dbPage !== null) {
        if (!empty($dbPage['h1'])) {
            $safeH1 = strip_tags((string) $dbPage['h1'], '<i><em>');
            $rendered = (string) preg_replace('/(<h1\b[^>]*>).*?(<\/h1>)/is', '$1' . $safeH1 . '$2', $rendered, 1);
        }
        if (!empty($dbPage['hero_subtitle'])) {
            $safeSub = e((string) $dbPage['hero_subtitle']);
            $rendered = (string) preg_replace('/(<\/h1>\s*<p\b[^>]*>).*?(<\/p>)/is', '$1' . $safeSub . '$2', $rendered, 1);
        }
        if (!empty($dbPage['body_html'])) {
            $cmsBlock = '<section class="sec" style="max-width:1400px;margin:20px auto 0;background:#FAF9F7;color:#252124;border:1px solid #E9E3E5;border-radius:14px;padding:64px;box-sizing:border-box">' . HtmlSanitizer::clean((string) $dbPage['body_html']) . '</section>';
            $rendered = (string) preg_replace('/(<footer\b)/i', $cmsBlock . "\n$1", $rendered, 1);
        }
    }

    echo $rendered;
    exit;
}

// 8. 404 NOT FOUND
http_response_code(404);
$pageMeta['title'] = $fallbackSeo['404'][0];
$pageMeta['description'] = $fallbackSeo['404'][1];
$pageMeta['canonical'] = abs_url($baseUrl, '404.html');
$pageMeta['robots'] = 'noindex, follow';
$pageMeta['json_ld'] = [];
require ELAN_ROOT . '/views/pages/404.php';
