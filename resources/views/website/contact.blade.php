@php
    use App\Helpers\Settings;

    $c = config('ethaika');
    $k = $c['contact'];
    $emails = \App\Support\SiteContact::emails();
    $phones = \App\Support\SiteContact::phones();
    $addresses = \App\Support\SiteContact::addresses();
    $socials = \App\Support\SiteContact::socials();
    $map = $addresses->firstWhere('map');
    $icon = [
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.5" /><path d="m3.5 7 8.5 6 8.5-6" />',
        'phone' => '<path d="M5 4.5h3.2l1.6 4-2 1.3a10.5 10.5 0 0 0 6.4 6.4l1.3-2 4 1.6V19a1.5 1.5 0 0 1-1.6 1.5A15.5 15.5 0 0 1 3.5 6.1 1.5 1.5 0 0 1 5 4.5Z" />',
        'pin' => '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z" /><circle cx="12" cy="10" r="2.4" />',
    ];
    $methods = collect()
        ->concat($emails->map(fn ($e) => ['icon' => 'mail', 'label' => 'Email us', 'value' => $e, 'href' => 'mailto:' . $e, 'action' => 'Send email', 'external' => false]))
        ->concat($phones->map(fn ($p) => ['icon' => 'phone', 'label' => 'Call us', 'value' => $p['label'], 'href' => $p['href'], 'action' => 'Call now', 'external' => false]))
        ->concat($addresses->map(fn ($a) => ['icon' => 'pin', 'label' => $a['label'] ?: 'Visit us', 'value' => $a['text'], 'href' => $a['directions'], 'action' => 'Get directions', 'external' => true]));
@endphp

<x-website
    title="Contact Us · Ethaika"
    :description="$k['text'] . ' ' . $k['form_text']"
    :breadcrumbs="[['name' => 'Contact Us', 'url' => route('contact')]]"
>
    @include(
        'website.partials.page-hero',
        [
            'title' => $k['title'],
            'text' => [$k['text']],
        ]
    )

    <section id="contact" class="wrap pb-[var(--sec-gap)]" aria-label="Send us your message">
        <div class="panel bg-accent-tint grid gap-10 overflow-hidden rounded-[28px] p-6 md:grid-cols-12 md:p-12">
            <div class="md:col-span-5 md:py-4">
                <h2 class="t-head">
                    <span class="line"><span>{{ $k['label'] }}</span></span>
                </h2>
                <p class="hero-in will-rise text-soft mt-5 max-w-[40ch]">{{ $k['form_text'] }}</p>

                @if ($methods->isNotEmpty())
                    <ul class="hero-in will-rise mt-8 grid gap-3" aria-label="Ways to reach us">
                        @foreach ($methods as $m)
                            <li>
                                <a
                                    href="{{ $m['href'] }}"
                                    target="{{ $m['external'] ? '_blank' : '_self' }}"
                                    class="contact-method group border-line hover:border-accent flex items-start gap-4 rounded-[16px] border bg-white p-4 transition-colors"
                                >
                                    <span
                                        class="bg-accent-tint text-accent group-hover:bg-accent grid size-11 shrink-0 place-items-center rounded-[12px] transition-colors group-hover:text-white"
                                        aria-hidden="true"
                                    >
                                        <svg
                                            class="size-5"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linejoin="round"
                                        >
                                            {!! $icon[$m['icon']] !!}
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="text-soft block text-[0.8125rem] font-medium">{{ $m['label'] }}</span>
                                        <span class="mt-0.5 block font-semibold break-words">{!! nl2br(e($m['value'])) !!}</span>
                                        <span class="text-accent mt-1.5 inline-flex items-center gap-1 text-[0.875rem] font-semibold">
                                            {{ $m['action'] }}
                                            <svg
                                                class="size-3.5 transition-transform group-hover:translate-x-0.5"
                                                viewBox="0 0 16 16"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                aria-hidden="true"
                                            >
                                                <path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5" />
                                            </svg>
                                        </span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($socials->isNotEmpty())
                    <div class="hero-in will-rise mt-6">
                        <p class="text-soft text-[0.8125rem] font-semibold tracking-[0.06em] uppercase">Follow us</p>
                        <x-website.social-icons :socials="$socials" class="mt-3" />
                    </div>
                @endif

                @if ($map)
                    <figure class="hero-in will-rise border-line mt-8 overflow-hidden rounded-[var(--radius)] border bg-white">
                        <iframe
                            src="{{ $map['map'] }}"
                            title="Map: {{ $map['label'] ?: $map['text'] }}"
                            class="block aspect-[4/3] w-full"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </figure>
                @else
                    <figure class="hero-in will-rise mt-8 hidden overflow-hidden rounded-[var(--radius)] md:block">
                        <x-picture
                            :src="$c['photos']['engineers']['src']"
                            :alt="$c['photos']['engineers']['alt']"
                            sizes="(min-width: 768px) 36vw, 92vw"
                            class="aspect-[4/3] w-full object-cover"
                        />
                    </figure>
                @endif
            </div>

            <div class="hero-in will-rise card p-6 md:col-span-7 md:p-10">
                @include('website.partials.contact-form', ['from' => 'contact', 'subject' => $subject ?? 'demo'])
            </div>
        </div>
    </section>

    @include('website.partials.faq', ['tone' => true])
</x-website>
