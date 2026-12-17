<?php
declare(strict_types=1);

/**
 * Core escaping, URL, WhatsApp, and SEO/JSON-LD helpers.
 */

function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_placeholder(?string $value): bool
{
    $v = trim((string) ($value ?? ''));
    if ($v === '') {
        return true;
    }
    return (bool) preg_match('/^\[.+\]$/', $v) || str_contains($v, 'YOUR-DOMAIN.com');
}

/**
 * Build a WhatsApp click-to-chat URL using the global WhatsApp number.
 */
function wa_url(string $number, string $message): string
{
    $clean = preg_replace('/[^0-9]/', '', $number) ?: '91XXXXXXXXXX';
    return 'https://wa.me/' . $clean . '?text=' . rawurlencode($message);
}

/**
 * Resolve an absolute URL for canonicals, Open Graph, and JSON-LD.
 */
function abs_url(string $baseUrl, string $path = ''): string
{
    $base = rtrim($baseUrl, '/');
    if ($path === '' || $path === '/') {
        return $base . '/';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return $base . '/' . ltrim($path, '/');
}

/**
 * Safely decode a JSON string into an array.
 */
function json_decode_array(?string $json, array $fallback = []): array
{
    if ($json === null || trim($json) === '') {
        return $fallback;
    }
    $decoded = json_decode($json, true);
    return is_array($decoded) ? $decoded : $fallback;
}

/**
 * Build clean Schema.org Organization node (omitting placeholder URLs).
 */
function schema_organization(string $baseUrl, array $settings): array
{
    $org = [
        '@type' => 'Organization',
        '@id' => abs_url($baseUrl, '#org'),
        'name' => $settings['organization_name'] ?? 'ÉLAN by DSR Hotels & Group',
        'url' => abs_url($baseUrl, '/'),
        'logo' => abs_url($baseUrl, 'assets/elan-logo-navy.png'),
    ];

    $sameAs = [];
    foreach (['instagram_url', 'facebook_url'] as $k) {
        $u = trim((string) ($settings[$k] ?? ''));
        if ($u !== '' && $u !== '#' && !is_placeholder($u) && preg_match('#^https?://#i', $u)) {
            $sameAs[] = $u;
        }
    }
    if ($sameAs !== []) {
        $org['sameAs'] = $sameAs;
    }

    return $org;
}

/**
 * Build clean Schema.org Hotel node for a resort (omitting placeholder fields so Google never flags them).
 */
function schema_hotel(string $baseUrl, array $resort, array $images = []): array
{
    $url = abs_url($baseUrl, $resort['slug'] . '.html');
    $imgUrls = [];
    foreach (array_slice($images, 0, 5) as $img) {
        if (!empty($img['file_path'])) {
            $imgUrls[] = abs_url($baseUrl, $img['file_path']);
        }
    }
    if ($imgUrls === []) {
        $imgUrls = [
            abs_url($baseUrl, 'assets/img/resort-at-dusk.jpg'),
            abs_url($baseUrl, 'assets/img/four-poster-room.jpg'),
            abs_url($baseUrl, 'assets/img/private-pool.jpg'),
        ];
    }

    $address = [
        '@type' => 'PostalAddress',
        'addressLocality' => $resort['location'] ?: 'Jawai',
        'addressRegion' => 'Rajasthan',
        'addressCountry' => 'IN',
    ];
    if (!is_placeholder($resort['address'] ?? '')) {
        $address['streetAddress'] = $resort['address'];
    }
    if (!is_placeholder($resort['pin_code'] ?? '')) {
        $address['postalCode'] = $resort['pin_code'];
    }

    $hotel = [
        '@type' => 'Hotel',
        '@id' => $url . '#hotel',
        'name' => $resort['name'],
        'url' => $url,
        'description' => $resort['meta_description'] ?? $resort['short_description'] ?? '',
        'image' => $imgUrls,
        'address' => $address,
        'parentOrganization' => ['@id' => abs_url($baseUrl, '#org')],
    ];

    if (!is_placeholder($resort['phone'] ?? '')) {
        $hotel['telephone'] = $resort['phone'];
    }
    if (!is_placeholder($resort['price_range'] ?? '')) {
        $hotel['priceRange'] = $resort['price_range'];
    }

    return $hotel;
}

/**
 * Build Schema.org BreadcrumbList node.
 * @param array<int, array{name: string, path: string}> $items
 */
function schema_breadcrumbs(string $baseUrl, array $items): array
{
    $list = [];
    $pos = 1;
    foreach ($items as $item) {
        $list[] = [
            '@type' => 'ListItem',
            'position' => $pos++,
            'name' => $item['name'],
            'item' => abs_url($baseUrl, $item['path']),
        ];
    }
    return [
        '@type' => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
}

/**
 * Safely encode JSON-LD for embedding inside <script type="application/ld+json">.
 */
function encode_json_ld(array $graph): string
{
    $payload = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
    return (string) json_encode(
        $payload,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
    );
}
