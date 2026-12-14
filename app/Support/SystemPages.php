<?php

namespace App\Support;

use App\Enums\CommonStatusEnum;
use App\Helpers\Settings;
use App\Models\Page;
use App\Models\Testimonial;
use Illuminate\Support\Collection;

/**
 * The site's built-in pages (home, platform, …). Each one is a normal Page record
 * (pages.system_key) built from designed sections, so admins can edit, add, remove
 * and reorder sections in the page builder. When the record is missing or not
 * published, the route falls back to the original hard-coded Blade view.
 */
class SystemPages
{
    public static function all(): array
    {
        $c = config('ethaika');
        $faqSchema = fn (array $faq) => [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($q) => [
                '@type' => 'Question',
                'name' => $q['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => implode(' ', $q['a']).($q['list'] ? ' '.implode(', ', $q['list']).'. '.$q['after'] : '')],
            ], $faq['items']),
        ];

        return [
            'home' => [
                'route' => 'home',
                'slug' => 'home',
                'title' => 'Home',
                'meta_title' => 'Ethaika · Trust, Test, and Evaluate your AI Systems',
                'description' => $c['hero']['text'],
                'breadcrumbs' => false,
                'fallback' => 'website.home.index',
                'sections' => ['home-hero', 'home-why', 'screens', 'integrations', 'home-features', 'faq', 'home-contact'],
                'schema' => fn (array $sections) => array_values(array_filter([
                    [
                        '@type' => 'Service',
                        'name' => Settings::appName(),
                        'serviceType' => 'AI evaluation and testing platform',
                        'description' => $c['hero']['text'],
                        'url' => url('/'),
                        'provider' => ['@id' => url('/').'#organization'],
                    ],
                    isset($sections['faq']) ? $faqSchema($sections['faq']) : null,
                ])),
            ],
            'platform' => [
                'route' => 'platform',
                'slug' => 'platform',
                'title' => 'Platform',
                'meta_title' => 'Platform · Enterprise AI Decision Intelligence · Ethaika',
                'description' => $c['platform']['meta'],
                'fallback' => 'website.platform',
                'sections' => ['page-hero', 'questions', 'check-cards', 'bordered-tiles', 'sticky-list', 'capability-tabs', 'split-pillars', 'accent-cards', 'stats-compare', 'vision', 'cta'],
            ],
            'features' => [
                'route' => 'features',
                'slug' => 'features',
                'title' => 'Features',
                'meta_title' => 'Features · Ethaika',
                'description' => $c['features_page']['meta'],
                'fallback' => 'website.features',
                'sections' => ['page-hero', 'features-intro', 'split-media', 'feature-cards', 'faq', 'cta'],
            ],
            'about' => [
                'route' => 'about',
                'slug' => 'about',
                'title' => 'About',
                'meta_title' => 'About · Ethaika',
                'description' => $c['about']['meta'],
                'fallback' => 'website.about',
                'sections' => ['page-hero', 'photo-pair', 'values', 'tile-grid', 'faq', 'cta'],
            ],
            'stories' => [
                'route' => 'stories',
                'slug' => 'customer-stories',
                'title' => $c['stories']['title'],
                'meta_title' => 'Customer Stories · Ethaika',
                'description' => $c['stories']['meta'],
                'fallback' => 'website.stories',
                'sections' => ['page-hero', 'stories-list', 'cta'],
                'schema' => fn (array $sections) => [[
                    '@type' => 'ItemList',
                    'name' => $c['stories']['title'],
                    'itemListElement' => self::stories()->values()->map(fn ($s, $i) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'item' => array_filter([
                            '@type' => 'Review',
                            'reviewBody' => $s->quote,
                            'author' => ['@type' => 'Person', 'name' => $s->name],
                            'itemReviewed' => ['@id' => url('/').'#organization'],
                            'reviewRating' => $s->rating ? ['@type' => 'Rating', 'ratingValue' => $s->rating, 'bestRating' => 5] : null,
                        ]),
                    ])->all(),
                ]],
            ],
            'contact' => [
                'route' => 'contact',
                'slug' => 'contact-us',
                'title' => 'Contact Us',
                'meta_title' => 'Contact Us · Ethaika',
                'description' => $c['contact']['text'].' '.$c['contact']['form_text'],
                'fallback' => 'website.contact',
                'sections' => ['page-hero', 'contact-panel', 'faq'],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function keyForSlug(?string $slug): ?string
    {
        foreach (self::all() as $key => $def) {
            if ($def['slug'] === $slug) {
                return $key;
            }
        }

        return null;
    }

    /** The published page record for a system page, if the admin has one. */
    public static function page(string $key): ?Page
    {
        return rescue(
            fn () => Page::published()->where('system_key', $key)->first(),
            null,
            report: false,
        );
    }

    /** Default builder content: the original page, section by section. */
    public static function defaultContent(string $key): string
    {
        return collect(self::get($key)['sections'] ?? [])
            ->map(fn (string $section) => Sections::mount($section, array_replace(Sections::defaults($section), Sections::variant($section, $key))))
            ->implode("\n");
    }

    /** Create any missing system page records (published, with the original content). */
    public static function install(): void
    {
        foreach (self::all() as $key => $def) {
            if (Page::withTrashed()->where('system_key', $key)->exists()) {
                continue;
            }

            $slug = $def['slug'];
            if (Page::where('slug', $slug)->exists()) {
                $slug = null; // never take over a page the admin already made with this slug
            }

            $page = new Page([
                'title' => $def['title'],
                'slug' => $slug,
                'content' => self::defaultContent($key),
                'status' => CommonStatusEnum::ACTIVE->value,
            ]);
            $page->system_key = $key;
            $page->saveQuietly();

            if ($slug) {
                $seo = \App\Models\Seo::firstOrNew(['slug' => $slug]);
                $seo->page ??= $def['title'];
                // Keeps today's <title>; without it, saving the page would default it to "{title} · {site}".
                $seo->meta_title ??= $def['meta_title'];
                $seo->index ??= true;
                $seo->save();
            }
        }
    }

    /** Public URL of a system page. */
    public static function url(string $key): string
    {
        return route(self::get($key)['route']);
    }

    public static function stories(): Collection
    {
        return once(fn () => rescue(fn () => Testimonial::active()->ordered()->get(), collect(), report: false));
    }
}
