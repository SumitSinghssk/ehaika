@php
    use App\Helpers\Settings;

    $shape = function (array $item) use (&$shape) {
        return [
            'label' => (string) ($item['label'] ?? ''),
            'url' => filled($item['url'] ?? null) ? $item['url'] : null,
            'style' => $item['style'] ?? 'dropdown',
            'image' => $item['image'] ?? null,
            'description' => $item['description'] ?? null,
            'new_tab' => (bool) ($item['new_tab'] ?? false),
            'children' => collect($item['children'] ?? [])
                ->map($shape)
                ->filter(fn ($c) => $c['label'] !== '')
                ->values()
                ->all(),
        ];
    };

    $items = collect(rescue(fn () => app(\App\Services\Menus\MenuBuilder::class)->tree('header'), [], report: false))
        ->map($shape)
        ->filter(fn ($item) => $item['label'] !== '' && ($item['url'] || $item['children']))
        ->values();

    $current = rtrim(url()->current(), '/');
    $isCurrent = fn (?string $url) => $url && ! str_contains($url, '#') && rtrim(strtok($url, '?'), '/') === $current;
    $inBranch = function (array $item) use (&$inBranch, $isCurrent) {
        return $isCurrent($item['url']) || collect($item['children'])->contains(fn ($c) => $inBranch($c));
    };
    $attrs = fn (array $item) => ($item['new_tab'] ? 'target="_blank" rel="noopener" ' : '') . ($isCurrent($item['url']) ? 'aria-current="page"' : '');
    $hasCards = fn (array $column) => collect($column['children'])->contains(fn ($l) => filled($l['image']));

    $pathOf = fn (?string $url) => $url ? rtrim((string) parse_url(strtok($url, '#?'), PHP_URL_PATH), '/') : null;
    $hasStories = rescue(fn () => \App\Models\Testimonial::active()->exists(), false, report: false);
    $tabPaths = collect(['home', 'platform', 'blog.index', 'contact'])
        ->map(fn ($r) => $pathOf(route($r)))
        ->all();
    $icons = [
        $pathOf(route('features')) => '<path d="M12 3.5 14.4 9l5.6.5-4.3 3.7 1.3 5.5L12 15.8l-5 2.9 1.3-5.5L4 9.5 9.6 9 12 3.5Z" />',
        $pathOf(route('about')) => '<circle cx="12" cy="12" r="8.5" /><path d="M12 11v5M12 8h.01" />',
        $pathOf(route('stories')) => '<path d="M5 5.5h14v10H9l-4 3.5v-13.5Z" /><path d="M9 9.5h6M9 12.5h4" />',
        $pathOf(route('gallery.index')) => '<rect x="3.5" y="4" width="17" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.2" /><path d="m4 17 4.5-4.5 3.5 3 2.5-2.5 5 5" />',
    ];
    $flatten = function (array $item) use (&$flatten) {
        return collect([$item])
            ->merge(collect($item['children'])->flatMap($flatten))
            ->all();
    };
    $sheetLinks = $items
        ->flatMap($flatten)
        ->concat([
            ['label' => 'Features', 'url' => route('features'), 'new_tab' => false, 'description' => null],
            ['label' => 'About', 'url' => route('about'), 'new_tab' => false, 'description' => null],
            ...$hasStories ? [['label' => 'Customer Stories', 'url' => route('stories'), 'new_tab' => false, 'description' => null]] : [],
        ])
        ->filter(fn ($l) => filled($l['url']) && ($hasStories || $pathOf($l['url']) !== $pathOf(route('stories'))) && ! str_starts_with($l['url'], '#') && ! in_array($pathOf($l['url']), $tabPaths, true))
        ->unique(fn ($l) => $pathOf($l['url']) . (str_contains($l['url'], '#') ? '#' . Str::after($l['url'], '#') : ''))
        ->map(fn ($l) => [...$l, 'description' => $l['description'] ?? null, 'icon' => $icons[$pathOf($l['url'])] ?? '<path d="M7 17 17 7M9 7h8v8" />'])
        ->values();

    $chevron = '<svg class="size-3 transition-transform duration-300" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 6 5 5 5-5" /></svg>';
    $side = '<svg class="size-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 3 5 5-5 5" /></svg>';
    $panel = 'bg-paper border-line border shadow-[0_24px_48px_-24px_rgb(11_18_32/0.25)]';

    $name = Settings::appName();
    $logoSetting = Settings::logoLight();
    $logo = $logoSetting ?: media_url('images/site/ethaika-logo.webp', 'public');
    $logoInk = $logoSetting ? '' : 'brightness-0';
@endphp

<header
    id="siteHeader"
    class="bg-paper fixed inset-x-0 top-0 z-50 transition-[translate] duration-500 ease-[cubic-bezier(.2,.8,.2,1)] [&.is-hidden]:-translate-y-full"
    x-data="{ open: false }"
    x-on:keydown.escape.window="open = false"
    x-on:toggle-menu.window="open = !open"
    x-on:close-menu.window="open = false"
    x-effect="document.documentElement.classList.toggle('menu-open', open)"
>
    <div class="wrap relative flex h-[var(--header-h)] items-center justify-between lg:gap-4">
        <a href="{{ url('/') }}" class="relative z-10 shrink-0" aria-label="{{ $name }} home">
            <img src="{{ $logo }}" alt="{{ $name }}" width="69" height="44" class="{{ $logoInk }} h-8 w-auto md:h-9" />
        </a>

        @if ($items->isNotEmpty())
            <nav class="hidden flex-1 items-center gap-8 pl-6 md:flex" aria-label="Main">
                @foreach ($items as $item)
                    @php($active = $inBranch($item))
                    @if (! $item['children'])
                        <a
                            href="{{ $item['url'] }}"
                            {!! $attrs($item) !!}
                            @class(['ulink text-[0.9375rem] font-medium', 'text-accent' => $active])
                        >
                            {{ $item['label'] }}
                        </a>
                        @continue
                    @endif

                    @php($mega = $item['style'] === 'mega')
                    <div
                        @class(['relative' => ! $mega])
                        x-data="{ sub: false }"
                        x-on:mouseenter="sub = true"
                        x-on:mouseleave="sub = false"
                        x-on:focusout="$el.contains($event.relatedTarget) || (sub = false)"
                    >
                        @if ($item['url'])
                            <span class="inline-flex items-center gap-1">
                                <a
                                    href="{{ $item['url'] }}"
                                    {!! $attrs($item) !!}
                                    @class(['ulink text-[0.9375rem] font-medium', 'text-accent' => $active])
                                >
                                    {{ $item['label'] }}
                                </a>
                                <button
                                    type="button"
                                    class="grid size-6 place-items-center"
                                    x-on:click="sub = !sub"
                                    :aria-expanded="sub.toString()"
                                    aria-label="Show links under {{ $item['label'] }}"
                                >
                                    <span class="inline-grid transition-transform duration-300" :class="sub && 'rotate-180'">{!! $chevron !!}</span>
                                </button>
                            </span>
                        @else
                            <button
                                type="button"
                                @class(['ulink inline-flex items-center gap-1.5 text-[0.9375rem] font-medium', 'text-accent' => $active])
                                x-on:click="sub = !sub"
                                :aria-expanded="sub.toString()"
                            >
                                {{ $item['label'] }}
                                <span class="inline-grid transition-transform duration-300" :class="sub && 'rotate-180'">{!! $chevron !!}</span>
                            </button>
                        @endif

                        @if ($mega)
                            <div
                                x-show="sub"
                                x-cloak
                                x-transition.opacity.duration.200ms
                                class="absolute inset-x-0 top-full px-[var(--margin)] pt-1"
                            >
                                <div class="{{ $panel }} flex max-h-[calc(100dvh-7rem)] gap-10 overflow-y-auto rounded-[var(--radius)] p-8">
                                    @foreach ($item['children'] as $column)
                                        @php($cards = $hasCards($column))
                                        <section @class(['min-w-0', 'w-56 shrink-0' => ! $cards, 'flex-1' => $cards])>
                                            @if ($column['url'])
                                                <a
                                                    href="{{ $column['url'] }}"
                                                    {!! $attrs($column) !!}
                                                    class="hover:text-accent text-[1.0625rem] font-semibold transition-colors"
                                                >
                                                    {{ $column['label'] }}
                                                </a>
                                            @else
                                                <p class="text-[1.0625rem] font-semibold">{{ $column['label'] }}</p>
                                            @endif
                                            @if ($column['children'] && $cards)
                                                <ul class="mt-4 grid grid-cols-[repeat(auto-fill,minmax(9.5rem,1fr))] gap-4">
                                                    @foreach ($column['children'] as $link)
                                                        <li>
                                                            <a href="{{ $link['url'] ?? url('/') }}" {!! $attrs($link) !!} class="group block">
                                                                @if ($link['image'])
                                                                    <span class="bg-tone block aspect-square overflow-hidden rounded-[14px]">
                                                                        <img
                                                                            src="{{ $link['image'] }}"
                                                                            alt=""
                                                                            loading="lazy"
                                                                            class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                                                                        />
                                                                    </span>
                                                                @endif

                                                                <span
                                                                    class="group-hover:text-accent mt-2.5 block text-[0.9375rem] font-medium transition-colors"
                                                                >
                                                                    {{ $link['label'] }}
                                                                </span>
                                                                @if ($link['description'])
                                                                    <span class="text-soft block text-[0.875rem]">{{ $link['description'] }}</span>
                                                                @endif
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @elseif ($column['children'])
                                                <ul class="mt-3 grid gap-1">
                                                    @foreach ($column['children'] as $link)
                                                        <li>
                                                            @if ($link['url'])
                                                                <a
                                                                    href="{{ $link['url'] }}"
                                                                    {!! $attrs($link) !!}
                                                                    class="text-soft hover:text-ink block py-1 text-[0.9375rem] transition-colors"
                                                                >
                                                                    {{ $link['label'] }}
                                                                </a>
                                                            @else
                                                                <span class="text-fade block py-1 text-[0.875rem] font-medium">
                                                                    {{ $link['label'] }}
                                                                </span>
                                                            @endif
                                                            @if ($link['description'])
                                                                <span class="text-fade block text-[0.8125rem]">{{ $link['description'] }}</span>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </section>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div x-show="sub" x-cloak x-transition.opacity.duration.200ms class="absolute top-full left-0 pt-5">
                                <ul class="{{ $panel }} grid min-w-60 rounded-[14px] p-2">
                                    @foreach ($item['children'] as $child)
                                        <li
                                            class="relative"
                                            x-data="{ deep: false }"
                                            x-on:mouseenter="deep = true"
                                            x-on:mouseleave="deep = false"
                                            x-on:focusout="$el.contains($event.relatedTarget) || (deep = false)"
                                        >
                                            @if (! $child['children'])
                                                @if ($child['url'])
                                                    <a
                                                        href="{{ $child['url'] }}"
                                                        {!! $attrs($child) !!}
                                                        @class(['hover:bg-tone block rounded-[10px] px-3 py-2.5 text-[0.9375rem] transition-colors', 'text-accent' => $isCurrent($child['url'])])
                                                    >
                                                        {{ $child['label'] }}
                                                    </a>
                                                @else
                                                    <span class="text-fade block px-3 py-2.5 text-[0.875rem] font-medium">
                                                        {{ $child['label'] }}
                                                    </span>
                                                @endif
                                            @else
                                                <div class="hover:bg-tone flex items-center justify-between rounded-[10px] transition-colors">
                                                    @if ($child['url'])
                                                        <a
                                                            href="{{ $child['url'] }}"
                                                            {!! $attrs($child) !!}
                                                            @class(['flex-1 px-3 py-2.5 text-[0.9375rem]', 'text-accent' => $inBranch($child)])
                                                        >
                                                            {{ $child['label'] }}
                                                        </a>
                                                        <button
                                                            type="button"
                                                            class="text-soft grid size-9 place-items-center"
                                                            x-on:click="deep = !deep"
                                                            :aria-expanded="deep.toString()"
                                                            aria-label="Show links under {{ $child['label'] }}"
                                                        >
                                                            {!! $side !!}
                                                        </button>
                                                    @else
                                                        <button
                                                            type="button"
                                                            @class(['flex flex-1 items-center justify-between gap-3 px-3 py-2.5 text-left text-[0.9375rem]', 'text-accent' => $inBranch($child)])
                                                            x-on:click="deep = !deep"
                                                            :aria-expanded="deep.toString()"
                                                        >
                                                            {{ $child['label'] }}
                                                            <span class="text-soft">{!! $side !!}</span>
                                                        </button>
                                                    @endif
                                                </div>
                                                <div
                                                    x-show="deep"
                                                    x-cloak
                                                    x-transition.opacity.duration.150ms
                                                    class="absolute top-0 left-full pl-2"
                                                >
                                                    <ul class="{{ $panel }} grid min-w-56 rounded-[14px] p-2">
                                                        @foreach ($child['children'] as $leaf)
                                                            <li>
                                                                @if ($leaf['url'])
                                                                    <a
                                                                        href="{{ $leaf['url'] }}"
                                                                        {!! $attrs($leaf) !!}
                                                                        @class(['hover:bg-tone block rounded-[10px] px-3 py-2.5 text-[0.9375rem] transition-colors', 'text-accent' => $isCurrent($leaf['url'])])
                                                                    >
                                                                        {{ $leaf['label'] }}
                                                                    </a>
                                                                @else
                                                                    <span class="text-fade block px-3 py-2.5 text-[0.875rem] font-medium">
                                                                        {{ $leaf['label'] }}
                                                                    </span>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>
        @endif

        <div class="relative z-10 flex items-center gap-3">
            <a href="{{ url('/#contact') }}" class="btn !min-h-[44px] !px-5 max-md:!hidden">Schedule Demo</a>
            <a href="{{ route('contact') }}" class="btn !min-h-[38px] !gap-0 !rounded-full !px-4 !text-[0.875rem] md:!hidden">Book demo</a>
        </div>
    </div>

    <div id="siteMenu" x-show="open" x-cloak class="fixed inset-0 md:hidden" role="dialog" aria-modal="true" aria-label="Site menu">
        <div
            x-show="open"
            x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:leave="transition-opacity duration-200"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-[rgb(11_18_32/0.45)]"
            x-on:click="open = false"
            aria-hidden="true"
        ></div>
        <div
            x-show="open"
            x-transition:enter="transition-transform duration-[380ms] ease-[cubic-bezier(.2,.8,.2,1)]"
            x-transition:enter-start="translate-y-full"
            x-transition:leave="transition-transform duration-[250ms] ease-in"
            x-transition:leave-end="translate-y-full"
            class="menu-sheet bg-tone absolute inset-x-0 bottom-0 flex max-h-[85dvh] flex-col overflow-y-auto overscroll-contain rounded-t-[24px] px-[var(--margin)] pt-2 pb-[calc(var(--tabbar-h)+env(safe-area-inset-bottom)+1rem)] shadow-[0_-12px_40px_-12px_rgb(11_18_32/0.35)]"
            data-lenis-prevent
            x-on:touchstart.passive="$el._y = $event.touches[0].clientY"
            x-on:touchend.passive="
                $el.scrollTop <= 0 &&
                    $event.changedTouches[0].clientY - ($el._y ?? 0) > 80 &&
                    (open = false)
            "
        >
            <div class="flex shrink-0 justify-center pt-1 pb-3">
                <span class="mx-auto block h-1.5 w-10 rounded-full bg-[var(--color-fade)] opacity-60" aria-hidden="true"></span>
            </div>
            <div class="mb-3 flex items-center justify-between">
                <p class="text-[1.125rem] font-semibold tracking-[-0.02em]">Menu</p>
                <button
                    type="button"
                    class="bg-paper border-line text-soft grid size-9 place-items-center rounded-full border"
                    x-on:click="open = false"
                    aria-label="Close menu"
                >
                    <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m4 4 8 8M12 4l-8 8" />
                    </svg>
                </button>
            </div>
            @if ($sheetLinks->isNotEmpty())
                <p class="text-fade mb-2 px-1 text-[0.75rem] font-semibold tracking-[0.06em] uppercase">Explore</p>
                <nav class="bg-paper border-line divide-line divide-y overflow-hidden rounded-[18px] border" aria-label="More pages">
                    @foreach ($sheetLinks as $link)
                        <a
                            href="{{ $link['url'] }}"
                            {!! $attrs($link) !!}
                            x-on:click="open = false"
                            class="active:bg-tone flex items-center gap-3 px-4 py-3 transition-colors"
                        >
                            <span
                                @class(['grid size-9 shrink-0 place-items-center rounded-[10px]', 'bg-accent text-white' => $isCurrent($link['url']), 'bg-accent-tint text-accent' => ! $isCurrent($link['url'])])
                                aria-hidden="true"
                            >
                                <svg
                                    class="size-[18px]"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    {!! $link['icon'] !!}
                                </svg>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span @class(['block truncate text-[1rem] font-semibold', 'text-accent' => $isCurrent($link['url'])])>
                                    {{ $link['label'] }}
                                </span>
                                @if ($link['description'])
                                    <span class="text-soft block truncate text-[0.8125rem]">{{ $link['description'] }}</span>
                                @endif
                            </span>
                            <span class="text-fade">{!! $side !!}</span>
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="bg-accent-tint mt-4 shrink-0 rounded-[18px] p-4">
                <p class="text-[1rem] font-semibold">Talk to our team</p>
                <p class="text-soft mt-1 text-[0.875rem]">See how Ethaika fits your AI evaluation workflow.</p>
                <a href="{{ route('contact') }}" x-on:click="open = false" class="btn mt-3 w-full !rounded-[12px]">Schedule Demo</a>
            </div>
        </div>
    </div>
</header>

@once
    @push('heads')
        <style>
            html.menu-open {
                overflow: hidden;
            }
            html.menu-open #siteHeader {
                translate: none !important;
            }
        </style>
    @endpush
@endonce
