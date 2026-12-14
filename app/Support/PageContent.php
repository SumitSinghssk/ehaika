<?php

namespace App\Support;

use App\Models\Gallery;
use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Model;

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

    public static function hasDesignedSections(?string $html): bool
    {
        return str_contains((string) $html, 'ps-section-mount');
    }

    /**
     * Split content into designed sections and runs of ordinary builder blocks.
     *
     * @return list<array{0: 'section', 1: string, 2: array}|array{0: 'html', 1: string}>
     */
    public static function segments(?string $html): array
    {
        $html = (string) $html;
        $parts = [];
        $offset = 0;

        preg_match_all(Sections::MOUNT, $html, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);

        foreach ($matches as $m) {
            $before = trim(substr($html, $offset, $m[0][1] - $offset));
            if ($before !== '') {
                $parts[] = ['html', $before];
            }
            if (Sections::get($m[1][0])) {
                $parts[] = ['section', $m[1][0], Sections::decode($m[2][0])];
            }
            $offset = $m[0][1] + strlen($m[0][0]);
        }

        $rest = trim(substr($html, $offset));
        if ($rest !== '') {
            $parts[] = ['html', $rest];
        }

        return $parts;
    }

    /** Normalised data of every designed section on the page, keyed by section type (first of each). */
    public static function sectionData(?string $html): array
    {
        $out = [];
        foreach (self::segments($html) as $part) {
            if ($part[0] === 'section' && ! isset($out[$part[1]])) {
                $out[$part[1]] = Sections::normalize($part[1], $part[2]);
            }
        }

        return $out;
    }

    /** Render a page made of designed sections (plus any ordinary builder blocks between them). */
    public static function renderDesigned(?string $html, ?Model $owner = null, array $ctx = []): string
    {
        $seen = [];
        $out = '';

        foreach (self::segments($html) as $part) {
            if ($part[0] === 'html') {
                $out .= '<div class="wrap pb-[var(--sec-gap)]"><div class="ps-content mx-auto max-w-[1180px]">'
                    .self::render($part[1], sizes: '(min-width: 1240px) 1180px, 92vw', owner: $owner)
                    .'</div></div>';

                continue;
            }

            [, $key, $data] = $part;
            $seen[$key] = ($seen[$key] ?? 0) + 1;

            $out .= view(Sections::get($key)['view'], [
                'd' => Sections::normalize($key, $data),
                'n' => $seen[$key],
                'ctx' => $ctx,
            ])->render();
        }

        return $out;
    }

    /**
     * Uploads are saved in content as absolute URLs (…/storage/…). When the site moves
     * (temporary domain → ethaika.com, or another folder), point them at this site again,
     * but only for files that really exist in this site's storage.
     */
    public static function localizeStorageUrls(?string $html): string
    {
        $html = (string) $html;
        if (! str_contains($html, '/storage/')) {
            return $html;
        }

        $base = rtrim(asset('storage'), '/');

        return preg_replace_callback(
            '~(?:https?:)?//[^\s"\'<>()]+?/storage/([^\s"\'<>()?#]+)(\?[^\s"\'<>()#]*)?~i',
            function (array $m) use ($base) {
                if (str_starts_with($m[0], $base.'/')) {
                    return $m[0];
                }
                $path = rawurldecode($m[1]);
                if (str_contains($path, '..') || ! \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                    return $m[0];
                }

                return $base.'/'.$m[1].($m[2] ?? '');
            },
            $html,
        );
    }

    public static function render(?string $html, bool $introAsTitle = false, string $sizes = '(min-width: 1024px) 720px, 92vw', ?Model $owner = null): string
    {
        $html = self::localizeStorageUrls((string) $html);
        $html = self::withoutPlaceholders($html);
        $html = self::withGalleries($html);

        if ($introAsTitle && self::opensWithIntro($html)) {
            $html = preg_replace('~^(\s*<div class="ps-intro[^>]*>.*?)<h2>(.*?)</h2>~s', '$1<h1 id="page-title">$2</h1>', $html, 1);
        }

        $html = ResponsiveImage::enhanceHtml($html, $sizes);
        $html = self::withContactDetails($html);

        return self::withForms($html, $owner);
    }

    private static function withForms(string $html, ?Model $owner): string
    {
        if (! str_contains($html, 'ps-form-mount')) {
            return $html;
        }

        $source = PageForms::sourceFor($owner);

        return preg_replace_callback(PageForms::MOUNT, function (array $m) use ($source) {
            $def = PageForms::decode($m[2]);

            if (! $def || ! $source) {
                return '<div class="ps-form-mount ps-form-empty"></div>';
            }

            return '<div class="ps-form-mount">'.view('website.partials.page-form', ['def' => $def, 'key' => $m[1], 'source' => $source])->render().'</div>';
        }, $html);
    }

    private static function withContactDetails(string $html): string
    {
        if (! str_contains($html, 'ps-contactinfo-mount')) {
            return $html;
        }

        return preg_replace_callback('~<div class="ps-contactinfo-mount" data-show="([a-z,]*)"></div>~', function (array $m) {
            $show = array_values(array_intersect(['email', 'phone', 'address', 'social', 'map'], explode(',', $m[1])));

            return view('website.partials.page-contact', ['show' => $show])->render();
        }, $html);
    }

    public static function splitClosingCta(?string $html): array
    {
        $html = (string) $html;

        if (preg_match('~^(.*?)\s*(<div class="ps-cta[^"]*"[^>]*>(?:(?!<div\b).)*?</div>)\s*$~s', $html, $m)) {
            return [$m[1], $m[2]];
        }

        return [$html, null];
    }

    private static function withGalleries(string $html): string
    {
        if (! str_contains($html, 'data-gallery-items=')) {
            return $html;
        }

        return preg_replace_callback(
            '~<div class="([^"]*)" data-gallery-items="(\d*)" data-limit="(\d+)" data-captions="([01])" data-lightbox="([01])"></div>~',
            function (array $m) {
                [, $class, $id, $limit, $captions, $lightbox] = $m;
                $attrs = "data-gallery-items=\"{$id}\" data-limit=\"{$limit}\" data-captions=\"{$captions}\" data-lightbox=\"{$lightbox}\"";

                $gallery = $id === '' ? null : rescue(fn () => Gallery::query()->active()->with('items')->find((int) $id), null, report: false);
                $items = $gallery?->items ?? collect();
                if ((int) $limit > 0) {
                    $items = $items->take((int) $limit);
                }

                if ($items->isEmpty()) {
                    return "<div class=\"{$class} ps-gallery-empty\" {$attrs}></div>";
                }

                $markup = $items->map(fn (GalleryItem $item) => self::galleryItem($item, $gallery, $captions === '1', $lightbox === '1'))->implode("\n");

                return "<div class=\"{$class}\" {$attrs}>\n{$markup}\n</div>";
            },
            $html,
        );
    }

    private static function galleryItem(GalleryItem $item, Gallery $gallery, bool $captions, bool $lightbox): string
    {
        $full = match ($item->type) {
            GalleryItem::YOUTUBE => $item->watch_url,
            default => $item->url,
        };
        $thumb = $item->thumbnail_url ?: $item->url;
        $title = trim((string) $item->title);
        $caption = trim((string) ($item->caption ?: $item->title));
        $alt = $title !== '' ? $title : $gallery->title;
        $play = $item->type === GalleryItem::IMAGE
            ? ''
            : '<span class="ps-gallery-play"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.8a1 1 0 0 1 1.52-.85l10.1 6.2a1 1 0 0 1 0 1.7l-10.1 6.2A1 1 0 0 1 8 18.2V5.8Z"/></svg></span>';
        $image = '<img src="'.e($thumb).'" alt="'.e($alt).'" loading="lazy" decoding="async" />'.$play;

        if ($lightbox && $full) {
            $open = '<a class="ps-gallery-open" href="'.e($full).'" data-src="'.e($full).'" data-kind="'.e($item->type).'" data-title="'.e($alt).'" data-caption="'.e($caption).'" aria-label="Open '.e($alt).'">'.$image.'</a>';
        } elseif ($item->type !== GalleryItem::IMAGE && $full) {
            $open = '<a class="ps-gallery-open" href="'.e($full).'" target="_blank" rel="noopener" aria-label="Play '.e($alt).'">'.$image.'</a>';
        } else {
            $open = '<span class="ps-gallery-open">'.$image.'</span>';
        }

        $figcaption = $captions && $caption !== '' ? '<figcaption class="ps-gallery-caption">'.e($caption).'</figcaption>' : '';

        return '<figure class="ps-gallery-item">'.$open.$figcaption.'</figure>';
    }

    private static function withoutPlaceholders(string $html): string
    {
        if (! str_contains($html, 'images/placeholder.svg')) {
            return $html;
        }

        $html = preg_replace('~<img\b[^>]*\bsrc="[^"]*/images/placeholder\.svg"[^>]*>~i', '', $html);

        $html = preg_replace(
            ['~<div class="ps-logo" data-name="([^"]*)">\s*</div>~', '~<div class="ps-logo" data-name="([^"]*)">(<a\b[^>]*>)\s*</a></div>~'],
            ['<div class="ps-logo"><span class="ps-logo-name">$1</span></div>', '<div class="ps-logo">$2<span class="ps-logo-name">$1</span></a></div>'],
            $html,
        );

        $html = preg_replace('~<div class="ps-media">\s*</div>\s*~', '', $html);

        $html = preg_replace('~<div class="ps-wide[^"]*"[^>]*>\s*</div>\s*~', '', $html);

        return preg_replace('~<div class="ps-tile">\s*(?:<p class="ps-caption">.*?</p>\s*)?</div>\s*~s', '', $html);
    }
}
