<?php
declare(strict_types=1);

/**
 * Moments at ÉLAN — Central Video Showcase Configuration
 *
 * How to add real videos (without touching PHP templates):
 * 1. Configure `moments_videos_json` in Admin CMS -> Site Settings, OR
 * 2. Add items below with a direct MP4/WebM `video_url` (or Instagram reel `external_url`),
 *    `poster`, `title`, `property`, and `caption`.
 *
 * When no verified video URLs are configured yet, the slider displays a tasteful editorial
 * preview using genuine ÉLAN resort photography (zero fabricated Instagram links).
 */
return [
    [
        'property' => 'ÉLAN Luxuria · Jawai',
        'title' => 'Poolside Mornings',
        'caption' => 'Leisurely breakfast beside the stone-walled pool',
        'poster' => 'assets/img/resorts/luxuria/poolside-breakfast-view.jpg',
        'video_url' => '',
        'external_url' => '',
    ],
    [
        'property' => 'ÉLAN Vanya · Jawai',
        'title' => 'Lanterns at Dusk',
        'caption' => 'Evening hospitality beneath the granite hills of Jawai',
        'poster' => 'assets/img/resorts/vanya/rabari-lantern-walkway.jpg',
        'video_url' => '',
        'external_url' => '',
    ],
    [
        'property' => 'ÉLAN Luxuria · Jawai',
        'title' => 'Open-Flame Evenings',
        'caption' => 'Live culinary moments under the Jawai night sky',
        'poster' => 'assets/img/resorts/luxuria/chef-live-fire-grill.jpg',
        'video_url' => '',
        'external_url' => '',
    ],
    [
        'property' => 'ÉLAN Vanya · Jawai',
        'title' => 'Golden Hour Courtyard',
        'caption' => 'Unwinding outdoors as twilight settles over the ridges',
        'poster' => 'assets/img/resorts/vanya/sunset-courtyard-lounge.jpg',
        'video_url' => '',
        'external_url' => '',
    ],
    [
        'property' => 'ÉLAN Luxuria · Jawai',
        'title' => 'Granite Hill Pathways',
        'caption' => 'Palm-lined stone walkways across the retreat',
        'poster' => 'assets/img/resorts/luxuria/garden-walkway-hills.jpg',
        'video_url' => '',
        'external_url' => '',
    ],
    [
        'property' => 'ÉLAN Vanya · Jawai',
        'title' => 'Twilight Verandas',
        'caption' => 'Lantern-lit timber decks overlooking open wilderness',
        'poster' => 'assets/img/resorts/vanya/dusk-lantern-jawai-hills.jpg',
        'video_url' => '',
        'external_url' => '',
    ],
];
