<?php

namespace App\Support;

class PageContent
{
    public static function hasSections(?string $html): bool
    {
        return (bool) preg_match('/<div class="ps-[a-z]/', (string) $html);
    }

    public static function opensWithIntro(?string $html): bool
    {
        return (bool) preg_match('/^\s*<div class="ps-intro[\s"]/', (string) $html);
    }

    public static function render(?string $html, bool $introAsTitle = false, string $sizes = '(min-width: 1024px) 720px, 92vw'): string
    {
        $html = self::withoutPlaceholders((string) $html);

        if ($introAsTitle && self::opensWithIntro($html)) {
            $html = preg_replace('~^(\s*<div class="ps-intro[^>]*>.*?)<h2>(.*?)</h2>~s', '$1<h1 id="page-title">$2</h1>', $html, 1);
        }

        return ResponsiveImage::enhanceHtml($html, $sizes);
    }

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

        $html = preg_replace('~<div class="ps-media">\s*</div>\s*~', '', $html);

        $html = preg_replace('~<div class="ps-wide[^"]*"[^>]*>\s*</div>\s*~', '', $html);

        return preg_replace('~<div class="ps-tile">\s*(?:<p class="ps-caption">.*?</p>\s*)?</div>\s*~s', '', $html);
    }
}
