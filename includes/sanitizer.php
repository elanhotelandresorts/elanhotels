<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — Allowlist HTML Sanitizer for CMS & Journal Rich Content
 * Strips scripts, iframes, event handlers, and javascript: URIs to prevent stored XSS.
 */
final class HtmlSanitizer
{
    private const ALLOWED_TAGS = '<p><br><h2><h3><h4><ul><ol><li><strong><b><em><i><a><blockquote><img><span><div>';

    public static function clean(?string $html): string
    {
        $raw = trim((string) ($html ?? ''));
        if ($raw === '') {
            return '';
        }

        // Remove dangerous container blocks completely before strip_tags
        $clean = (string) preg_replace('#<(script|style|iframe|object|embed|form)[^>]*>.*?</\1>#is', '', $raw);
        $clean = strip_tags($clean, self::ALLOWED_TAGS);

        // Strip inline event handlers (onclick=, onload=, etc.)
        $clean = (string) preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);

        // Neutralize javascript: / vbscript: / data:text/html in href/src
        $clean = (string) preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data\s*:\s*text\/html)[^"\']*\2/i', '$1=$2#$2', $clean);

        return $clean;
    }

    public static function slugify(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = (string) preg_replace('/[^a-z0-9\-]+/', '-', $slug);
        $slug = trim((string) preg_replace('/-+/', '-', $slug), '-');
        return $slug;
    }
}
