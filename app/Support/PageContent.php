<?php

namespace App\Support;

/**
 * Prepares page and blog content saved by the content builder for the website.
 */
class PageContent
{
    /** True when the content was built from layout sections rather than plain text. */
    public static function hasSections(?string $html): bool
    {
        return (bool) preg_match('/<div class="ps-[a-z]/', (string) $html);
    }

    /** True when the content opens with an Intro section, which then acts as the page's heading. */
    public static function opensWithIntro(?string $html): bool
    {
        return (bool) preg_match('/^\s*<div class="ps-intro[\s"]/', (string) $html);
    }

    /**
     * Content ready to print: "Add an image" placeholders left in a layout are dropped, an opening
     * Intro headline can become the page's <h1>, and images get responsive sources.
     */
    public static function render(?string $html, bool $introAsTitle = false, string $sizes = '(min-width: 1024px) 720px, 92vw'): string
    {
        $html = self::withoutPlaceholders((string) $html);

        if ($introAsTitle && self::opensWithIntro($html)) {
            $html = preg_replace('~^(\s*<div class="ps-intro[^>]*>.*?)<h2>(.*?)</h2>~s', '$1<h1 id="page-title">$2</h1>', $html, 1);
        }

        return ResponsiveImage::enhanceHtml($html, $sizes);
    }

    /**
     * Splits off a call-to-action section that closes the content, so other sections
     * (such as the page's FAQs) can sit before it.
     *
     * @return array{0: string, 1: ?string} The content without the closing CTA, and the CTA.
     */
    public static function splitClosingCta(?string $html): array
    {
        $html = (string) $html;

        if (preg_match('~^(.*?)\s*(<div class="ps-cta[^"]*"[^>]*>(?:(?!<div\b).)*?</div>)\s*$~s', $html, $m)) {
            return [$m[1], $m[2]];
        }

        return [$html, null];
    }

    private static function withoutPlaceholders(string $html): string
    {
        if (! str_contains($html, 'images/placeholder.svg')) {
            return $html;
        }

        $html = preg_replace('~<img\b[^>]*\bsrc="[^"]*/images/placeholder\.svg"[^>]*>~i', '', $html);

        // A banner whose only image was a placeholder becomes a text-only banner.
        $html = preg_replace('~<div class="ps-media">\s*</div>\s*~', '', $html);

        // Wide images and photo tiles with no real image are left out.
        $html = preg_replace('~<div class="ps-wide[^"]*"[^>]*>\s*</div>\s*~', '', $html);

        return preg_replace('~<div class="ps-tile">\s*(?:<p class="ps-caption">.*?</p>\s*)?</div>\s*~s', '', $html);
    }
}
