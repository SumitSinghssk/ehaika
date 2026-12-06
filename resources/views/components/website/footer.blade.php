@php
    use App\Helpers\Settings;
    use App\Support\SiteContact;
    use Illuminate\Support\Str;

    $tree = collect(rescue(fn () => app(\App\Services\Menus\MenuBuilder::class)->tree('footer'), [], report: false))->filter(fn ($item) => filled($item['label'] ?? null));

    $columns = $tree
        ->filter(fn ($item) => ! empty($item['children']))
        ->map(
            fn ($item) => [
                'heading' => $item['label'],
                'url' => $item['url'] ?? null,
                'new_tab' => (bool) ($item['new_tab'] ?? false),
                'links' => collect($item['children'])
                    ->filter(fn ($c) => filled($c['label'] ?? null))
                    ->values()
                    ->all(),
            ],
        )
        ->values();
    $loose = $tree->filter(fn ($item) => empty($item['children']))->values();
    if ($loose->isNotEmpty()) {
        $columns->push(['heading' => 'More', 'url' => null, 'new_tab' => false, 'links' => $loose->all()]);
    }

    $isLegal = fn ($l) => Str::contains(Str::lower($l['label'] ?? ''), ['privacy', 'terms', 'cookie']);
    $legal = $columns
        ->flatMap(fn ($c) => $c['links'])
        ->filter($isLegal)
        ->unique('label')
        ->values();
    $columns = $columns
        ->map(
            fn ($c) => [
                ...$c,
                'links' => collect($c['links'])
                    ->reject($isLegal)
                    ->values()
                    ->all(),
            ],
        )
        ->filter(fn ($c) => count($c['links']))
        ->values();

    $emails = SiteContact::emails();
    $phones = SiteContact::phones();
    $addresses = SiteContact::addresses();
    $socials = SiteContact::socials();
    $hasContact = $emails->isNotEmpty() || $phones->isNotEmpty() || $addresses->isNotEmpty();

    $name = Settings::appName();
    $display = $emails->first();
    $logoSetting = Settings::logoLight();
    $logo = $logoSetting ?: asset('images/site/ethaika-logo.webp');
    $logoInk = $logoSetting ? '' : 'brightness-0';
    $isCurrent = fn (?string $url) => filled($url) && rtrim($url, '/') === rtrim(url()->current(), '/');

    $icon = [
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.5" /><path d="m3.5 7 8.5 6 8.5-6" />',
        'phone' => '<path d="M5 4.5h3.2l1.6 4-2 1.3a10.5 10.5 0 0 0 6.4 6.4l1.3-2 4 1.6V19a1.5 1.5 0 0 1-1.6 1.5A15.5 15.5 0 0 1 3.5 6.1 1.5 1.5 0 0 1 5 4.5Z" />',
        'pin' => '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z" /><circle cx="12" cy="10" r="2.4" />',
    ];
@endphp

<footer id="siteFooter" class="bg-tone">
    <div class="wrap flex flex-col pt-14 pb-8 md:pt-20">
        <div class="grid gap-10 md:grid-cols-12 md:gap-8">
            <div class="foot-rise md:col-span-4 lg:col-span-3">
                <a href="{{ url('/') }}" class="inline-block" aria-label="{{ $name }} home">
                    <img src="{{ $logo }}" alt="{{ $name }}" width="69" height="44" loading="lazy" class="{{ $logoInk }} h-16 w-auto md:h-20" />
                </a>
                @if (filled(config('ethaika.tagline')))
                    <p class="text-soft mt-4 max-w-[32ch] text-[0.9375rem]">{{ config('ethaika.tagline') }}</p>
                @endif

                <x-website.social-icons :socials="$socials" class="mt-6" />
            </div>

            @if ($columns->isNotEmpty())
                <nav
                    aria-label="Footer"
                    @class(['grid grid-cols-2 gap-x-6 gap-y-8 sm:grid-cols-3', 'md:col-span-5 lg:col-span-5 lg:col-start-5' => $hasContact, 'md:col-span-8 lg:col-span-7 lg:col-start-6' => ! $hasContact])
                >
                    @foreach ($columns as $column)
                        <div class="foot-rise min-w-0">
                            <h2 class="text-soft text-[0.8125rem] font-semibold tracking-[0.06em] uppercase">
                                @if ($column['url'])
                                    <a
                                        href="{{ $column['url'] }}"
                                        target="{{ $column['new_tab'] ? '_blank' : '_self' }}"
                                        class="hover:text-ink transition-colors"
                                    >
                                        {{ $column['heading'] }}
                                    </a>
                                @else
                                    {{ $column['heading'] }}
                                @endif
                            </h2>
                            <ul class="mt-4 grid gap-2.5">
                                @foreach ($column['links'] as $link)
                                    <li>
                                        @if (filled($link['url'] ?? null))
                                            <a
                                                href="{{ $link['url'] }}"
                                                target="{{ $link['new_tab'] ?? false ? '_blank' : '_self' }}"
                                                aria-current="{{ $isCurrent($link['url']) ? 'page' : 'false' }}"
                                                class="ulink font-medium"
                                            >
                                                {{ $link['label'] }}
                                            </a>
                                        @else
                                            <span class="font-medium">{{ $link['label'] }}</span>
                                        @endif
                                        @if (! empty($link['children']))
                                            <ul class="border-line mt-2.5 grid gap-2 border-l pl-3">
                                                @foreach ($link['children'] as $sub)
                                                    @if (filled($sub['label'] ?? null) && filled($sub['url'] ?? null))
                                                        <li>
                                                            <a
                                                                href="{{ $sub['url'] }}"
                                                                target="{{ $sub['new_tab'] ?? false ? '_blank' : '_self' }}"
                                                                class="ulink text-soft text-[0.9375rem]"
                                                            >
                                                                {{ $sub['label'] }}
                                                            </a>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>
            @endif

            @if ($hasContact)
                <div class="foot-rise min-w-0 md:col-span-3 lg:col-span-3 lg:col-start-10">
                    <h2 class="text-soft text-[0.8125rem] font-semibold tracking-[0.06em] uppercase">Get in touch</h2>
                    <ul class="mt-4 grid gap-4">
                        @foreach ($emails as $email)
                            <li class="flex gap-3">
                                <span class="text-accent mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-white" aria-hidden="true">
                                    <svg
                                        class="size-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linejoin="round"
                                    >
                                        {!! $icon['mail'] !!}
                                    </svg>
                                </span>
                                <span class="min-w-0">
                                    <span class="text-soft block text-[0.8125rem]">Email</span>
                                    <a href="mailto:{{ $email }}" class="ulink font-medium break-all">{{ $email }}</a>
                                </span>
                            </li>
                        @endforeach

                        @foreach ($phones as $phone)
                            <li class="flex gap-3">
                                <span class="text-accent mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-white" aria-hidden="true">
                                    <svg
                                        class="size-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linejoin="round"
                                    >
                                        {!! $icon['phone'] !!}
                                    </svg>
                                </span>
                                <span class="min-w-0">
                                    <span class="text-soft block text-[0.8125rem]">Phone</span>
                                    <a href="{{ $phone['href'] }}" class="ulink font-medium">{{ $phone['label'] }}</a>
                                </span>
                            </li>
                        @endforeach

                        @foreach ($addresses as $address)
                            <li class="flex gap-3">
                                <span class="text-accent mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-white" aria-hidden="true">
                                    <svg
                                        class="size-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linejoin="round"
                                    >
                                        {!! $icon['pin'] !!}
                                    </svg>
                                </span>
                                <span class="min-w-0">
                                    <span class="text-soft block text-[0.8125rem]">{{ $address['label'] ?: 'Address' }}</span>
                                    <a href="{{ $address['directions'] }}" target="_blank" rel="noopener" class="ulink font-medium">
                                        {!! nl2br(e($address['text'])) !!}
                                    </a>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="pt-14 md:pt-16">
            @if ($display)
                <a
                    href="mailto:{{ $display }}"
                    class="foot-mark group hover:text-accent mx-auto block w-fit text-center text-[clamp(1.875rem,8.4vw,9rem)] leading-[0.9] font-bold tracking-[-0.045em] break-words transition-colors duration-500"
                >
                    <span class="line"><span>{{ Str::before($display, '@') }}</span></span>
                    <span class="line"><span>{{ '@' . Str::after($display, '@') }}</span></span>
                </a>
            @else
                <a
                    href="{{ route('contact') }}"
                    class="foot-mark group mx-auto block w-fit text-center"
                    aria-label="Schedule Demo with {{ $name }}"
                >
                    <span class="line">
                        <span class="fm text-[clamp(4rem,19vw,18rem)] leading-[0.82] font-bold tracking-[-0.06em]" aria-hidden="true">
                            @foreach (mb_str_split($name) as $i => $ch)
                                <span class="fm-l" style="--d: {{ $i * 45 }}ms">{{ $ch }}</span>
                            @endforeach
                        </span>
                    </span>
                    <span class="fm-cta text-accent mt-3 inline-flex items-center gap-2 text-[1.0625rem] font-semibold">
                        Schedule Demo
                        <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5" />
                        </svg>
                    </span>
                </a>
            @endif

            <div class="border-line text-soft mt-10 flex flex-col gap-4 border-t pt-6 text-[0.875rem] md:flex-row md:items-center md:justify-between">
                <p>© {{ now()->year }} {{ config('ethaika.copyright') }}</p>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    @foreach ($legal as $link)
                        <a href="{{ $link['url'] ?? '#' }}" target="{{ $link['new_tab'] ?? false ? '_blank' : '_self' }}" class="ulink">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</footer>
