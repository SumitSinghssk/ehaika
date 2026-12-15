<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * "Designed sections": the hand-built sections of the original static pages
 * (home, platform, features, about, customer stories, contact), made editable.
 *
 * Each section keeps its original Blade markup (resources/views/website/sections)
 * and only swaps hard-coded text/images/links for data. Defaults come from
 * config/ethaika.php, so a freshly inserted section looks exactly like the old page.
 *
 * Stored inside page content as:
 *   <div class="ps-section-mount" data-section="home-why" data-props="{json}"></div>
 *
 * Field types: text, textarea, url, image, toggle, paragraphs (string[] edited as
 * blank-line separated text), lines (string[] one per line), list (repeatable items).
 */
class Sections
{
    public const ARROW = '<svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5"/></svg>';

    public const CHECK = '<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3.5 8.5 3 3 6-7"/></svg>';

    public const MARKS = [
        'yes' => ['<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3.5 8.5 3 3 6-7"/></svg>', 'Yes'],
        'part' => ['<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 8h8"/></svg>', 'Partly'],
        'no' => ['<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m4.5 4.5 7 7m0-7-7 7"/></svg>', 'No'],
    ];

    private const POSITION = '~#pos=(\d+(?:\.\d+)?),(\d+(?:\.\d+)?)$~';

    public const MOUNT = '~<div class="ps-section-mount" data-section="([a-z0-9-]+)" data-props="([^"]*)"></div>~';

    public static function all(): array
    {
        static $defs;

        return $defs ??= self::definitions();
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    /** Schema + defaults for the admin builder. */
    public static function forEditor(): array
    {
        return collect(self::all())
            ->map(fn (array $def, string $key) => [
                'key' => $key,
                'label' => $def['label'],
                'group' => $def['group'],
                'description' => $def['description'] ?? '',
                'fields' => $def['fields'],
                'defaults' => self::defaults($key),
                'summary' => $def['summary'] ?? 'title',
            ])
            ->values()
            ->all();
    }

    public static function defaults(string $key): array
    {
        $def = self::get($key);

        return $def ? ($def['defaults'])(config('ethaika')) : [];
    }

    public static function mount(string $key, ?array $data = null): string
    {
        $json = json_encode($data ?? self::defaults($key), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return '<div class="ps-section-mount" data-section="'.$key.'" data-props="'.htmlspecialchars($json, ENT_QUOTES, 'UTF-8').'"></div>';
    }

    public static function decode(string $encoded): array
    {
        $raw = json_decode(html_entity_decode($encoded, ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);

        return is_array($raw) ? $raw : [];
    }

    /** Merge stored data over defaults and coerce every field to its schema type. */
    public static function normalize(string $key, array $data): array
    {
        $def = self::get($key);
        if (! $def) {
            return [];
        }

        return self::coerce($def['fields'], $data + self::defaults($key));
    }

    private static function coerce(array $fields, array $data): array
    {
        $out = [];

        foreach ($fields as $field) {
            $value = $data[$field['key']] ?? null;

            $out[$field['key']] = match ($field['type']) {
                'toggle' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                'paragraphs' => self::strings($value, "/\R\s*\R/"),
                'lines' => self::strings($value, "/\R/"),
                'list' => array_values(array_map(
                    fn ($item) => self::coerce($field['fields'], is_array($item) ? $item : []),
                    is_array($value) ? array_filter($value, 'is_array') : [],
                )),
                default => is_scalar($value) ? trim((string) $value) : '',
            };
        }

        return $out;
    }

    private static function strings(mixed $value, string $split): array
    {
        $items = is_array($value) ? $value : preg_split($split, (string) $value);

        return array_values(array_filter(array_map(fn ($v) => is_scalar($v) ? trim((string) $v) : '', $items), fn ($v) => $v !== ''));
    }

    /** Safe href: anchors, mailto/tel, http(s) and site-relative paths (made base-aware). */
    public static function href(?string $value): string
    {
        $value = trim((string) $value);

        return match (true) {
            $value === '' => '',
            str_starts_with($value, '#'), (bool) preg_match('~^(https?:|mailto:|tel:)~i', $value) => $value,
            str_starts_with($value, '/') => url($value),
            (bool) preg_match('~^[a-z][a-z0-9+.-]*:~i', $value) => '#',
            default => url('/'.$value),
        };
    }

    /**
     * Resolve an image value to [location, path] for <x-picture>, or [null, url] for
     * anything else. Uploads are saved as absolute URLs (…/storage/…); turning them
     * back into storage paths keeps them working after a domain move and gives
     * responsive srcsets.
     */
    public static function image(?string $value): array
    {
        $value = trim(self::withoutPosition($value));

        if ($value === '') {
            return [null, ''];
        }

        if (preg_match('~^(?:https?://[^/]+)?(?:/[^?#]*)?/storage/([^?#]+)~i', $value, $m)) {
            return ['storage', rawurldecode($m[1])];
        }

        if (! preg_match('~^(https?:)?//~i', $value)) {
            return ['public', ltrim($value, '/')];
        }

        return [null, $value];
    }

    /** The image without the "#pos=30,20" the editor adds when a cropped photo is dragged into place. */
    public static function withoutPosition(?string $value): string
    {
        return (string) preg_replace(self::POSITION, '', (string) $value);
    }

    /** CSS for the part of a cropped photo the editor chose to show, or null for the design's default. */
    public static function imagePosition(?string $value): ?string
    {
        return preg_match(self::POSITION, (string) $value, $m)
            ? 'object-position:'.min(100, (float) $m[1]).'% '.min(100, (float) $m[2]).'%'
            : null;
    }

    /** Parse "yes | text" comparison cells into [mark, text]. */
    public static function cell(string $cell): array
    {
        [$mark, $text] = array_pad(array_map('trim', explode('|', $cell, 2)), 2, '');
        $mark = strtolower($mark);

        return isset(self::MARKS[$mark]) ? [$mark, $text] : ['part', trim($cell)];
    }

    /** Element id: the given base, suffixed when a section type repeats on a page. */
    public static function id(string $base, int $n): string
    {
        return $n > 1 ? "{$base}-{$n}" : $base;
    }

    /** True only while the page builder renders a section for its live preview. */
    private static bool $preview = false;

    public static function preview(callable $render): mixed
    {
        self::$preview = true;

        try {
            return $render();
        } finally {
            self::$preview = false;
        }
    }

    /** Tags a card with its list and place so it can be dragged in the page builder. Empty on the website. */
    public static function card(string $list, int $index): string
    {
        return self::$preview ? 'data-ps-item="'.$list.':'.$index.'"' : '';
    }

    /** The image field a cropped photo comes from, for dragging it in the page builder. Null on the website. */
    public static function photo(string $field): ?string
    {
        return self::$preview ? $field : null;
    }

    /** Rebuild config-shaped logo groups from a section's flat groups + logos lists. */
    public static function logoGroups(array $d): array
    {
        $logos = array_map(fn ($l, $i) => $l + ['i' => $i], $d['logos'], array_keys($d['logos']));

        return array_map(fn ($g) => array_filter([
            'label' => $g['label'],
            'logos' => array_values(array_map(
                fn ($l) => ['name' => $l['name'], 'src' => $l['image'], 'invert' => $l['invert'], 'crop' => $l['crop'], 'i' => $l['i']],
                array_filter($logos, fn ($l) => strcasecmp($l['group'], $g['label']) === 0),
            )),
            'more' => $g['more'] !== '' ? $g['more'] : null,
        ], fn ($v) => $v !== null), $d['groups']);
    }

    /** [url, width/height attributes] for small images rendered as a plain <img>. */
    public static function plainImage(?string $value): array
    {
        [$location, $path] = self::image($value);

        if (! $location) {
            return [$path, '', ''];
        }

        // Versioned URL (cached for a year) plus the small WebP copies, so a 48px logo isn't a full-size file.
        $info = app(ResponsiveImage::class)->sources($location, $path);

        return [(string) media_url($path, $location), ResponsiveImage::dimensions($path, $location), $info['sets']['webp'] ?? ''];
    }

    public static function imageUrl(?string $value): string
    {
        [$location, $path] = self::image($value);

        return $location ? (string) media_url($path, $location) : $path;
    }

    // ------------------------------------------------------------------------
    // Field helpers
    // ------------------------------------------------------------------------

    private static function f(string $key, string $label, string $type = 'text', array $extra = []): array
    {
        return ['key' => $key, 'label' => $label, 'type' => $type] + $extra;
    }

    private static function items(string $key, string $label, string $item, array $fields, string $summary = 'name'): array
    {
        return ['key' => $key, 'label' => $label, 'type' => 'list', 'item' => $item, 'fields' => $fields, 'summary' => $summary];
    }

    private static function anchor(string $default = ''): array
    {
        return self::f('anchor', 'Section ID', 'text', ['help' => 'Lets buttons link here, e.g. #'.($default ?: 'contact').'. Leave as is unless you know you need to change it.', 'advanced' => true]);
    }

    private static function compareFields(): array
    {
        return [
            self::f('show_compare', 'Show comparison table', 'toggle'),
            self::f('compare_columns', 'Table columns', 'lines', ['help' => 'One per line. The last column is highlighted.']),
            self::items('compare_rows', 'Table rows', 'Row', [
                self::f('name', 'Capability'),
                self::f('cells', 'Cells', 'lines', ['help' => 'One per column, written as  yes | text,  part | text  or  no | text.']),
            ]),
        ];
    }

    private static function compareDefaults(array $c): array
    {
        return [
            'show_compare' => true,
            'compare_columns' => $c['features']['compare']['columns'],
            'compare_rows' => array_map(fn ($row) => [
                'name' => $row[0],
                'cells' => array_map(fn ($cell) => $cell[0].' | '.$cell[1], array_slice($row, 1)),
            ], $c['features']['compare']['rows']),
        ];
    }

    private static function logoFields(): array
    {
        return [
            self::items('groups', 'Logo groups', 'Group', [
                self::f('label', 'Group name'),
                self::f('more', 'Extra note (shown as a + tile)'),
            ], 'label'),
            self::items('logos', 'Logos', 'Logo', [
                self::f('group', 'Group name', 'text', ['help' => 'Must match one of the group names above.']),
                self::f('name', 'Name'),
                self::f('image', 'Logo', 'image', ['hint' => 'Never cropped, shown 48 px tall. A transparent PNG, about 200 × 200 px.']),
                self::f('invert', 'Invert colours (for dark logos)', 'toggle'),
                self::f('crop', 'Crop to square', 'toggle'),
            ]),
        ];
    }

    private static function logoDefaults(array $c): array
    {
        return [
            'groups' => array_map(fn ($g) => ['label' => $g['label'], 'more' => $g['more'] ?? ''], $c['integrations']['groups']),
            'logos' => collect($c['integrations']['groups'])->flatMap(fn ($g) => array_map(fn ($l) => [
                'group' => $g['label'], 'name' => $l['name'], 'image' => $l['src'], 'invert' => $l['invert'], 'crop' => $l['crop'],
            ], $g['logos']))->all(),
        ];
    }

    private static function faqItems(array $items): array
    {
        return array_map(fn ($q) => [
            'q' => $q['q'],
            'a' => $q['a'],
            'list' => $q['list'] ?? [],
            'after' => $q['after'] ?? '',
        ], $items);
    }

    private static function ctaDefaults(array $c, bool $space, array $extra = []): array
    {
        return $extra + [
            'title' => $c['platform']['cta']['title'],
            'text' => $c['platform']['cta']['text'],
            'tagline' => '',
            'action' => 'Schedule Demo',
            'url' => '/contact-us',
            'facts' => array_map(fn ($f) => ['label' => $f[0], 'value' => $f[1]], $c['platform']['cta']['facts']),
            'top_space' => $space,
        ];
    }

    private static function hero(string $title, array $text, array $primary = ['', ''], array $secondary = ['', ''], string $image = '', string $alt = ''): array
    {
        return [
            'title' => $title,
            'text' => $text,
            'primary_label' => $primary[0],
            'primary_url' => $primary[1],
            'secondary_label' => $secondary[0],
            'secondary_url' => $secondary[1],
            'image' => $image,
            'image_alt' => $alt,
        ];
    }

    /** Default data for a hero by page (the page-hero section is shared). */
    public static function heroFor(string $page): array
    {
        $c = config('ethaika');

        return match ($page) {
            'platform' => self::hero($c['platform']['title'], $c['platform']['intro'], ['Schedule a Demo', '/contact-us'], ['Explore Features', '/features']),
            'features' => self::hero($c['features_page']['title'], [$c['features_page']['text']], ['Book Your Demo', '/contact-us'], ['See the Platform', '/platform'], 'images/site/simulation-engine.webp', $c['hero']['image_alt']),
            'about' => self::hero($c['about']['title'], [$c['about']['text']], ['Schedule Demo', '/contact-us'], ['Explore Features', '/features']),
            'stories' => self::hero($c['stories']['title'], [$c['stories']['text']], ['Book Your Demo', '/contact-us'], ['See the Platform', '/platform']),
            'contact' => self::hero($c['contact']['title'], [$c['contact']['text']]),
            default => self::defaults('page-hero'),
        };
    }

    /** Overrides for shared sections when a page uses them differently. */
    public static function variant(string $key, string $page): array
    {
        $c = config('ethaika');

        return match ("{$key}@{$page}") {
            'page-hero@platform', 'page-hero@features', 'page-hero@about', 'page-hero@stories', 'page-hero@contact' => self::heroFor($page),
            'faq@features' => ['tone' => true, 'text' => $c['faq']['features_text']],
            'faq@about', 'faq@contact' => ['tone' => true],
            'cta@platform' => self::ctaDefaults($c, false, [
                'title' => $c['platform']['cta']['title'],
                'text' => $c['platform']['cta']['text'],
                'tagline' => $c['platform']['cta']['tagline'],
                'action' => $c['platform']['cta']['action'],
            ]),
            'cta@stories' => ['top_space' => false],
            default => [],
        };
    }

    // ------------------------------------------------------------------------
    // Definitions
    // ------------------------------------------------------------------------

    private static function definitions(): array
    {
        $hrefHelp = ['help' => 'A page path like /contact-us, a full https:// link, or #section-id.'];

        return [
            // ---------------------------------------------------------- Shared
            'page-hero' => [
                'label' => 'Page heading',
                'group' => 'Headers',
                'description' => 'Large centred title, intro text and buttons, with an optional screenshot.',
                'view' => 'website.sections.page-hero',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Intro text', 'paragraphs'),
                    self::f('primary_label', 'Main button text'),
                    self::f('primary_url', 'Main button link', 'url', $hrefHelp),
                    self::f('secondary_label', 'Second button text'),
                    self::f('secondary_url', 'Second button link', 'url', $hrefHelp),
                    self::f('image', 'Screenshot (optional)', 'image', ['hint' => 'Not cropped. Use 2400 px wide (any height) so it stays sharp on large screens.']),
                    self::f('image_alt', 'Screenshot description'),
                ],
                'defaults' => fn ($c) => self::hero($c['about']['title'], [$c['about']['text']], ['Schedule Demo', '/contact-us'], ['Explore Features', '/features']),
            ],

            'home-hero' => [
                'label' => 'Home hero with video',
                'group' => 'Headers',
                'description' => 'The home page headline, buttons and product video.',
                'view' => 'website.sections.home-hero',
                'fields' => [
                    self::f('line1', 'Headline, first line'),
                    self::f('line2', 'Headline, second line'),
                    self::f('accent', 'Highlighted words (end of second line)'),
                    self::f('text', 'Intro text', 'textarea'),
                    self::f('primary_label', 'Main button text'),
                    self::f('primary_url', 'Main button link', 'url', $hrefHelp),
                    self::f('secondary_label', 'Second button text'),
                    self::f('secondary_url', 'Second button link', 'url', $hrefHelp),
                    self::f('image', 'Video cover image', 'image', ['hint' => 'Not cropped. Use the video\'s first frame, 2400 × 1350 px (16:9).']),
                    self::f('image_alt', 'Cover image description'),
                    self::f('video', 'Video file', 'url', ['help' => 'Path or link to an .mp4 file. Leave empty to show only the image.']),
                    self::anchor('top'),
                ],
                'summary' => 'line1',
                'defaults' => function ($c) {
                    [$l1, $l2] = array_pad(explode(' your ', $c['hero']['title'], 2), 2, '');

                    return [
                        'line1' => $l1, 'line2' => 'your', 'accent' => $l2,
                        'text' => $c['hero']['text'],
                        'primary_label' => $c['hero']['primary'], 'primary_url' => '#contact',
                        'secondary_label' => $c['hero']['secondary'], 'secondary_url' => '#platform',
                        'image' => $c['hero']['image'], 'image_alt' => $c['hero']['image_alt'],
                        'video' => 'videos/ethaika-home.mp4',
                        'anchor' => 'top',
                    ];
                },
            ],

            'cta' => [
                'label' => 'Call to action',
                'group' => 'Calls to action',
                'description' => 'Tinted panel with a title, button and a small facts table.',
                'view' => 'website.sections.cta',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::f('tagline', 'Highlighted line (optional)'),
                    self::f('action', 'Button text'),
                    self::f('url', 'Button link', 'url', $hrefHelp),
                    self::items('facts', 'Facts', 'Fact', [self::f('label', 'Label'), self::f('value', 'Value')], 'label'),
                    self::f('top_space', 'Extra space above', 'toggle'),
                ],
                'defaults' => fn ($c) => self::ctaDefaults($c, true),
            ],

            'faq' => [
                'label' => 'FAQ',
                'group' => 'Content',
                'description' => 'Questions and answers with a sticky title.',
                'view' => 'website.sections.faq',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::f('tone', 'Grey background', 'toggle'),
                    self::items('items', 'Questions', 'Question', [
                        self::f('q', 'Question'),
                        self::f('a', 'Answer', 'paragraphs'),
                        self::f('list', 'Bullet points (optional)', 'lines'),
                        self::f('after', 'Text after the bullets'),
                    ], 'q'),
                    self::anchor('faq'),
                ],
                'defaults' => fn ($c) => ['title' => $c['faq']['title'], 'text' => $c['faq']['text'], 'tone' => false, 'items' => self::faqItems($c['faq']['items']), 'anchor' => 'faq'],
            ],

            // ------------------------------------------------------------ Home
            'home-why' => [
                'label' => 'Big numbers',
                'group' => 'Content',
                'description' => 'Centred title, three counting numbers and a button.',
                'view' => 'website.sections.home-why',
                'fields' => [
                    self::f('title', 'Title'),
                    self::items('stats', 'Numbers', 'Number', [
                        self::f('value', 'Number', 'text', ['help' => 'Whole numbers count up on scroll.']),
                        self::f('suffix', 'After the number (e.g. +)'),
                        self::f('label', 'Label'),
                        self::f('text', 'Text', 'textarea'),
                    ], 'label'),
                    self::f('action', 'Button text'),
                    self::f('url', 'Button link', 'url', $hrefHelp),
                    self::anchor('why'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['why']['title'],
                    'stats' => array_map(fn ($s) => ['value' => (string) $s['value'], 'suffix' => $s['suffix'], 'label' => $s['label'], 'text' => $s['text']], $c['why']['stats']),
                    'action' => $c['why']['action'], 'url' => '#contact', 'anchor' => 'why',
                ],
            ],

            'screens' => [
                'label' => 'Screenshot tabs',
                'group' => 'Media',
                'description' => 'Title and text, then tabs that switch between screenshots.',
                'view' => 'website.sections.screens',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('screens', 'Screens', 'Screen', [
                        self::f('name', 'Tab name'),
                        self::f('image', 'Screenshot', 'image', ['hint' => 'Shown 16:9, top aligned. Use 1920 × 1080 px.', 'crop' => '16 / 9', 'cropY' => 0]),
                        self::f('alt', 'Screenshot description'),
                    ]),
                    self::f('action', 'Button text'),
                    self::f('url', 'Button link', 'url', $hrefHelp),
                    self::anchor('platform'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['realtime']['title'], 'text' => $c['realtime']['text'],
                    'screens' => array_map(fn ($s) => ['name' => $s['name'], 'image' => $s['src'], 'alt' => $s['alt']], $c['realtime']['screens']),
                    'action' => $c['realtime']['action'], 'url' => '#contact', 'anchor' => 'platform',
                ],
            ],

            'integrations' => [
                'label' => 'Integrations',
                'group' => 'Media',
                'description' => 'Text and button beside grouped logos.',
                'view' => 'website.sections.integrations',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'paragraphs'),
                    self::f('action', 'Button text'),
                    self::f('url', 'Button link', 'url', $hrefHelp),
                    ...self::logoFields(),
                    self::anchor('integrations'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['integrations']['title'], 'text' => $c['integrations']['text'],
                    'action' => $c['integrations']['action'], 'url' => '#contact',
                    ...self::logoDefaults($c), 'anchor' => 'integrations',
                ],
            ],

            'home-features' => [
                'label' => 'Feature showcase',
                'group' => 'Content',
                'description' => 'Bento grid of features (first card has a photo, last is wide) and an optional comparison table.',
                'view' => 'website.sections.home-features',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('image', 'Photo in the first card', 'image', ['hint' => 'Fills half the card, cropped to fit. Use 1200 × 900 px.', 'crop' => '4 / 3']),
                    self::f('image_alt', 'Photo description'),
                    self::items('items', 'Features', 'Feature', [self::f('name', 'Name'), self::f('body', 'Text', 'paragraphs')]),
                    ...self::compareFields(),
                    self::anchor('features'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['features']['title'],
                    'image' => $c['photos']['team']['src'], 'image_alt' => $c['photos']['team']['alt'],
                    'items' => array_map(fn ($f) => ['name' => $f['name'], 'body' => $f['body']], $c['features']['items']),
                    ...self::compareDefaults($c), 'anchor' => 'features',
                ],
            ],

            'home-contact' => [
                'label' => 'Contact form panel',
                'group' => 'Calls to action',
                'description' => 'Title, text and photo beside the contact form.',
                'view' => 'website.sections.home-contact',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::f('image', 'Photo', 'image', ['hint' => 'Shown 4:3. Use 1200 × 900 px.', 'crop' => '4 / 3']),
                    self::f('image_alt', 'Photo description'),
                    self::f('form_title', 'Form title'),
                    self::f('form_text', 'Form text', 'textarea'),
                    self::anchor('contact'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['contact']['title'], 'text' => $c['contact']['text'],
                    'image' => $c['photos']['engineers']['src'], 'image_alt' => $c['photos']['engineers']['alt'],
                    'form_title' => $c['contact']['form_title'], 'form_text' => $c['contact']['form_text'],
                    'anchor' => 'contact',
                ],
            ],

            // ----------------------------------------------------------- About
            'photo-pair' => [
                'label' => 'Two photos',
                'group' => 'Media',
                'description' => 'A wide and a narrow photo side by side.',
                'view' => 'website.sections.photo-pair',
                'fields' => [
                    self::f('label', 'Description for screen readers'),
                    self::f('image1', 'Left photo', 'image', ['hint' => 'Shown 16:11. Use 1600 × 1100 px.', 'crop' => '16 / 11']),
                    self::f('alt1', 'Left photo description'),
                    self::f('image2', 'Right photo', 'image', ['hint' => 'Matches the left photo\'s height on computers, 16:11 on phones. Use 1200 × 1100 px.', 'crop' => '16 / 11']),
                    self::f('alt2', 'Right photo description'),
                ],
                'summary' => 'label',
                'defaults' => fn ($c) => [
                    'label' => 'The Ethaika team at work',
                    'image1' => $c['photos']['team']['src'], 'alt1' => $c['photos']['team']['alt'],
                    'image2' => $c['photos']['engineers']['src'], 'alt2' => $c['photos']['engineers']['alt'],
                ],
            ],

            'values' => [
                'label' => 'Value cards',
                'group' => 'Content',
                'description' => 'Grey band with cards; each can have paragraphs and a ticked list.',
                'view' => 'website.sections.values',
                'fields' => [
                    self::f('title', 'Title'),
                    self::items('items', 'Cards', 'Card', [
                        self::f('name', 'Title'),
                        self::f('text', 'Text', 'paragraphs', ['help' => 'With two or more paragraphs, the first is shown in bold.']),
                        self::f('list', 'Ticked list (optional)', 'lines'),
                        self::f('after', 'Text after the list'),
                    ]),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['about']['note_title'],
                    'items' => array_map(fn ($v) => ['name' => $v['name'], 'text' => $v['text'], 'list' => $v['list'] ?? [], 'after' => $v['after'] ?? ''], $c['about']['values']),
                ],
            ],

            'tile-grid' => [
                'label' => 'Feature tiles with button',
                'group' => 'Content',
                'description' => 'Title and button, then a bordered grid of short features.',
                'view' => 'website.sections.tile-grid',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('action', 'Button text'),
                    self::f('url', 'Button link', 'url', $hrefHelp),
                    self::items('items', 'Tiles', 'Tile', [self::f('name', 'Title'), self::f('text', 'Text', 'textarea')]),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['features']['title'], 'action' => 'Explore Features', 'url' => '/features',
                    'items' => array_map(fn ($f) => ['name' => $f['name'], 'text' => $f['body'][0]], $c['features']['items']),
                ],
            ],

            // -------------------------------------------------------- Platform
            'questions' => [
                'label' => 'Question cards',
                'group' => 'Content',
                'description' => 'Four cards with a question, a short answer and tags.',
                'view' => 'website.sections.questions',
                'fields' => [
                    self::f('label', 'Description for screen readers'),
                    self::items('items', 'Cards', 'Card', [
                        self::f('q', 'Question'),
                        self::f('a', 'Answer'),
                        self::f('tags', 'Tags', 'lines'),
                    ], 'q'),
                ],
                'summary' => 'label',
                'defaults' => fn ($c) => [
                    'label' => 'The questions enterprises are asking',
                    'items' => array_map(fn ($q) => ['q' => $q['q'], 'a' => $q['a'], 'tags' => $q['tags']], $c['platform']['questions']),
                ],
            ],

            'check-cards' => [
                'label' => 'Ticked list cards',
                'group' => 'Content',
                'description' => 'Grey band: title beside text, cards with ticked lines, then closing text.',
                'view' => 'website.sections.check-cards',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('items', 'Cards', 'Card', [self::f('name', 'Title'), self::f('lines', 'Ticked lines', 'lines')]),
                    self::f('after', 'Closing text', 'paragraphs', ['help' => 'The first paragraph is shown larger and bold.']),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['platform']['hidden']['title'], 'text' => $c['platform']['hidden']['text'],
                    'items' => $c['platform']['hidden']['items'], 'after' => $c['platform']['hidden']['after'],
                ],
            ],

            'bordered-tiles' => [
                'label' => 'Bordered tiles',
                'group' => 'Content',
                'description' => 'Centred title and text, a bordered grid of tiles and a bold closing line.',
                'view' => 'website.sections.bordered-tiles',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('items', 'Tiles', 'Tile', [self::f('name', 'Title'), self::f('text', 'Text', 'textarea')]),
                    self::f('after', 'Closing line', 'textarea'),
                ],
                'defaults' => fn ($c) => Arr::only($c['platform']['cost'], ['title', 'text', 'items', 'after']),
            ],

            'sticky-list' => [
                'label' => 'Sticky title with list',
                'group' => 'Content',
                'description' => 'Grey band: title stays put while a list of cards scrolls, ending in a blue panel.',
                'view' => 'website.sections.sticky-list',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('items', 'Cards', 'Card', [self::f('name', 'Title'), self::f('text', 'Text', 'textarea')]),
                    self::f('after', 'Blue panel text', 'textarea'),
                ],
                'defaults' => fn ($c) => Arr::only($c['platform']['gaps'], ['title', 'text', 'items', 'after']),
            ],

            'capability-tabs' => [
                'label' => 'Capability tabs',
                'group' => 'Media',
                'description' => 'Tabs, each with a title, ticked points and a screenshot.',
                'view' => 'website.sections.capability-tabs',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('tabs', 'Tabs', 'Tab', [
                        self::f('name', 'Tab name'),
                        self::f('title', 'Heading'),
                        self::f('text', 'Text', 'textarea'),
                        self::f('points', 'Ticked points', 'lines'),
                        self::f('image', 'Screenshot', 'image', ['hint' => 'Not cropped. Use 1920 px wide (any height).']),
                    ]),
                    self::f('after', 'Closing line', 'textarea'),
                    self::anchor('capabilities'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['platform']['enter']['title'], 'text' => $c['platform']['enter']['text'],
                    'tabs' => array_map(fn ($t) => Arr::only($t, ['name', 'title', 'text', 'points', 'image']), $c['platform']['enter']['tabs']),
                    'after' => $c['platform']['enter']['after'], 'anchor' => 'capabilities',
                ],
            ],

            'split-pillars' => [
                'label' => 'Pillars beside an image',
                'group' => 'Media',
                'description' => 'Grey band: title, text and small cards beside a large image.',
                'view' => 'website.sections.split-pillars',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('pillars', 'Cards', 'Card', [self::f('name', 'Title'), self::f('text', 'Text', 'textarea')]),
                    self::f('image', 'Image', 'image', ['hint' => 'Not cropped. Use 1600 px wide (any height).']),
                    self::f('image_alt', 'Image description'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['platform']['how']['title'], 'text' => $c['platform']['how']['text'],
                    'pillars' => $c['platform']['how']['pillars'], 'image' => $c['platform']['how']['image'],
                    'image_alt' => 'Ethaika platform architecture: users, scaled simulation, cross-platform evaluation and reports, connected to enterprise agents and the foundation AI layer through secured config',
                ],
            ],

            'accent-cards' => [
                'label' => 'Cards with accent bar',
                'group' => 'Content',
                'description' => 'Centred title and text, cards with a blue bar, and a bold closing line.',
                'view' => 'website.sections.accent-cards',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('items', 'Cards', 'Card', [self::f('name', 'Title'), self::f('text', 'Text', 'textarea')]),
                    self::f('after', 'Closing line', 'textarea'),
                ],
                'defaults' => fn ($c) => Arr::only($c['platform']['now'], ['title', 'text', 'items', 'after']),
            ],

            'stats-compare' => [
                'label' => 'Stats and comparison',
                'group' => 'Content',
                'description' => 'Grey band: big stats row, comparison table and a closing line.',
                'view' => 'website.sections.stats-compare',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::items('stats', 'Stats', 'Stat', [self::f('value', 'Value'), self::f('label', 'Label'), self::f('text', 'Text')], 'label'),
                    ...self::compareFields(),
                    self::f('after', 'Closing line', 'textarea'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['platform']['wins']['title'], 'text' => $c['platform']['wins']['text'],
                    'stats' => $c['platform']['wins']['stats'], ...self::compareDefaults($c),
                    'after' => $c['platform']['wins']['after'],
                ],
            ],

            'vision' => [
                'label' => 'Vision',
                'group' => 'Content',
                'description' => 'Today vs tomorrow, a large quote and numbered steps.',
                'view' => 'website.sections.vision',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('today_label', '"Today" label'),
                    self::f('today', 'Today'),
                    self::f('tomorrow_label', '"Tomorrow" label'),
                    self::f('tomorrow', 'Tomorrow'),
                    self::f('quote', 'Quote', 'textarea'),
                    self::items('steps', 'Steps', 'Step', [self::f('name', 'Step'), self::f('text', 'Text')]),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['platform']['vision']['title'],
                    'today_label' => 'Today', 'today' => $c['platform']['vision']['today'],
                    'tomorrow_label' => 'Tomorrow', 'tomorrow' => $c['platform']['vision']['tomorrow'],
                    'quote' => $c['platform']['vision']['quote'],
                    'steps' => array_map(fn ($s) => ['name' => $s[0], 'text' => $s[1]], $c['platform']['vision']['steps']),
                ],
            ],

            // -------------------------------------------------------- Features
            'features-intro' => [
                'label' => 'Statement, logos and numbers',
                'group' => 'Media',
                'description' => 'A bold centred statement, grouped logos and three counting numbers.',
                'view' => 'website.sections.features-intro',
                'fields' => [
                    self::f('note', 'Statement', 'textarea'),
                    self::f('label', 'Hidden heading (for screen readers)'),
                    ...self::logoFields(),
                    self::items('stats', 'Numbers', 'Number', [self::f('value', 'Number'), self::f('suffix', 'After the number'), self::f('label', 'Label')], 'label'),
                ],
                'summary' => 'note',
                'defaults' => fn ($c) => [
                    'note' => $c['features_page']['note'], 'label' => $c['integrations']['label'],
                    ...self::logoDefaults($c),
                    'stats' => array_map(fn ($s) => ['value' => (string) $s['value'], 'suffix' => $s['suffix'], 'label' => $s['label']], $c['realtime']['stats']),
                ],
            ],

            'split-media' => [
                'label' => 'Text beside an image',
                'group' => 'Media',
                'description' => 'Grey band: title, text, highlighted note and button beside a screenshot.',
                'view' => 'website.sections.split-media',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::f('note', 'Highlighted note', 'textarea'),
                    self::f('action', 'Button text'),
                    self::f('url', 'Button link', 'url', $hrefHelp),
                    self::f('image', 'Image', 'image', ['hint' => 'Not cropped. Use 1600 px wide (any height).']),
                    self::f('image_alt', 'Image description'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['features_page']['multi']['title'], 'text' => $c['features_page']['multi']['text'],
                    'note' => $c['features_page']['multi']['note'], 'action' => 'Book Your Demo', 'url' => '/contact-us',
                    'image' => $c['features_page']['multi']['image'],
                    'image_alt' => 'Ethaika trends dashboard comparing evaluation runs across frameworks',
                ],
            ],

            'feature-cards' => [
                'label' => 'Feature cards',
                'group' => 'Content',
                'description' => 'Centred title and two columns of feature cards.',
                'view' => 'website.sections.feature-cards',
                'fields' => [
                    self::f('title', 'Title'),
                    self::items('items', 'Features', 'Feature', [self::f('name', 'Name'), self::f('body', 'Text', 'paragraphs')]),
                    self::anchor('features'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['features']['title'],
                    'items' => array_map(fn ($f) => ['name' => $f['name'], 'body' => $f['body']], $c['features']['items']),
                    'anchor' => 'features',
                ],
            ],

            // ------------------------------------------------- Stories, contact
            'stories-list' => [
                'label' => 'Customer stories',
                'group' => 'Dynamic',
                'description' => 'Testimonials from Admin → Testimonials (the featured one is shown large).',
                'view' => 'website.sections.stories-list',
                'fields' => [self::f('label', 'Description for screen readers')],
                'summary' => 'label',
                'defaults' => fn ($c) => ['label' => $c['stories']['title']],
            ],

            'contact-panel' => [
                'label' => 'Contact details and form',
                'group' => 'Dynamic',
                'description' => 'Contact methods, social links and map from Settings → Business profile, beside the contact form.',
                'view' => 'website.sections.contact-panel',
                'fields' => [
                    self::f('title', 'Title'),
                    self::f('text', 'Text', 'textarea'),
                    self::f('image', 'Photo (shown when no map is set)', 'image', ['hint' => 'Shown 4:3. Use 1200 × 900 px.', 'crop' => '4 / 3']),
                    self::f('image_alt', 'Photo description'),
                    self::f('form_title', 'Form title'),
                    self::f('form_text', 'Form text', 'textarea'),
                    self::anchor('contact'),
                ],
                'defaults' => fn ($c) => [
                    'title' => $c['contact']['label'], 'text' => $c['contact']['form_text'],
                    'image' => $c['photos']['engineers']['src'], 'image_alt' => $c['photos']['engineers']['alt'],
                    'form_title' => $c['contact']['form_title'], 'form_text' => $c['contact']['form_text'],
                    'anchor' => 'contact',
                ],
            ],
        ];
    }
}
