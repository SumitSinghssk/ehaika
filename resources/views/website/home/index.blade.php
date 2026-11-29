@php
    $c = config('ethaika');
    $description = $c['hero']['text'];
    $arrow = '<svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5"/></svg>';
    $check = '<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3.5 8.5 3 3 6-7"/></svg>';
    $mark = [
        'yes' => ['<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3.5 8.5 3 3 6-7"/></svg>', 'Yes'],
        'part' => ['<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 8h8"/></svg>', 'Partly'],
        'no' => ['<svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m4.5 4.5 7 7m0-7-7 7"/></svg>', 'No'],
    ];
    $f = $c['features']['items'];
    [$l1, $l2] = array_pad(explode(' your ', $c['hero']['title'], 2), 2, '');
@endphp

<x-website
    title="Ethaika · Trust, Test, and Evaluate your AI Systems"
    :description="$description"
    :schema="[
        [
            '@type' => 'Service',
            'name' => 'Ethaika',
            'serviceType' => 'AI evaluation and testing platform',
            'description' => $description,
            'url' => url('/'),
            'provider' => ['@id' => url('/') . '#organization'],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => collect($c['faq']['items'])->map(fn ($q) => ['@type' => 'Question', 'name' => $q['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => implode(' ', $q['a']) . (isset($q['list']) ? ' ' . implode(', ', $q['list']) . '. ' . $q['after'] : '')]])->all(),
        ],
    ]"
>
    <section id="top" class="relative overflow-hidden pt-[calc(72px+clamp(48px,8vh,96px))]" aria-labelledby="hero-title">
        <div
            class="hero-wash pointer-events-none absolute inset-x-0 top-0 -z-10 h-[90%] bg-[radial-gradient(60%_55%_at_50%_0%,#e7eeff_0%,#ffffff_70%)]"
            aria-hidden="true"
        ></div>

        <div class="wrap sm:text-center">
            <h1 id="hero-title" class="max-w-[20ch] text-[length:var(--step-display)] leading-[0.98] font-semibold tracking-[-0.045em] sm:mx-auto">
                <span class="line"><span>{{ $l1 }}</span></span>
                @if ($l2)
                    <span class="line">
                        <span>
                            your
                            <span class="text-accent">{{ $l2 }}</span>
                        </span>
                    </span>
                @endif
            </h1>
            <p class="hero-in will-rise text-soft t-lead mt-6 max-w-[56ch] sm:mx-auto">{{ $c['hero']['text'] }}</p>
            <div class="hero-in will-rise mt-9 flex flex-wrap items-center gap-3 sm:justify-center">
                <a href="#contact" class="btn">{{ $c['hero']['primary'] }} {!! $arrow !!}</a>
                <a href="#platform" class="btn btn-line">{{ $c['hero']['secondary'] }}</a>
            </div>
        </div>

        <div class="wrap mt-[clamp(48px,7vh,80px)] pb-[clamp(16px,2vw,32px)] [perspective:1800px]">
            <figure class="hero-shot shot mx-auto max-w-[1180px] origin-[50%_0%]">
                <div class="hero-video" data-hero-video>
                    <x-picture :src="$c['hero']['image']" :alt="$c['hero']['image_alt']" sizes="(min-width: 1240px) 1180px, 92vw" priority />
                    <video
                        class="hero-video__media"
                        data-video-src="{{ asset('videos/ethaika-home.mp4') }}"
                        preload="none"
                        playsinline
                        aria-label="Ethaika product video"
                    ></video>
                    <div class="hero-video__overlay">
                        <button
                            type="button"
                            class="hero-video__play"
                            data-hero-video-play
                            aria-label="Play the Ethaika product video"
                            aria-describedby="hero-video-status"
                        >
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M8 5.8a1 1 0 0 1 1.52-.85l10.1 6.2a1 1 0 0 1 0 1.7l-10.1 6.2A1 1 0 0 1 8 18.2V5.8Z" />
                            </svg>
                        </button>
                        <span class="hero-video__label" aria-hidden="true">Watch the product video</span>
                    </div>
                    <p class="hero-video__status" id="hero-video-status" data-hero-video-status role="status" aria-live="polite"></p>
                </div>
            </figure>
        </div>
    </section>

    <section id="why" class="sec wrap" aria-labelledby="why-title">
        <div class="max-w-[860px] sm:mx-auto sm:text-center">
            <h2 id="why-title" class="t-head">
                <span class="line"><span>{{ $c['why']['title'] }}</span></span>
            </h2>
        </div>
        <dl class="card why-card will-rise mt-12 grid overflow-hidden md:grid-cols-3">
            @foreach ($c['why']['stats'] as $s)
                <div @class(['stat p-8 md:p-10', 'border-line border-t md:border-t-0 md:border-l' => ! $loop->first])>
                    <dd class="flex items-baseline text-[clamp(2.25rem,5vw,4.25rem)] leading-none font-semibold tracking-[-0.045em] tabular-nums">
                        <span class="count" data-to="{{ $s['value'] }}">{{ $s['value'] }}</span>
                        <span class="text-accent">{{ $s['suffix'] }}</span>
                    </dd>
                    <dt class="mt-5">
                        <span class="block text-[1.1875rem] font-semibold tracking-[-0.01em]">{{ $s['label'] }}</span>
                        <span class="text-soft mt-2 block leading-relaxed">{{ $s['text'] }}</span>
                    </dt>
                </div>
            @endforeach
        </dl>
        <div class="mt-10 sm:text-center">
            <a href="#contact" class="btn why-in will-rise">{{ $c['why']['action'] }} {!! $arrow !!}</a>
        </div>
    </section>

    <section id="platform" class="bg-tone" aria-labelledby="rt-title">
        <div class="sec wrap">
            <div class="grid gap-10 md:grid-cols-12 md:items-end">
                <div class="md:col-span-7">
                    <h2 id="rt-title" class="t-head max-w-[18ch]">
                        <span class="line"><span>{{ $c['realtime']['title'] }}</span></span>
                    </h2>
                </div>
                <div class="md:col-span-5">
                    <p class="rt-in will-rise text-soft">{{ $c['realtime']['text'] }}</p>
                </div>
            </div>

            <div class="viewer mt-12" data-viewer>
                <div class="v-tabs flex gap-2 sm:flex-wrap" role="tablist" aria-label="Ethaika screens">
                    @foreach ($c['realtime']['screens'] as $i => $s)
                        <button
                            type="button"
                            role="tab"
                            id="vt-{{ $i }}"
                            aria-controls="vp-{{ $i }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            data-i="{{ $i }}"
                            class="v-tab text-soft hover:text-ink aria-selected:border-ink aria-selected:text-ink relative shrink-0 overflow-hidden rounded-[12px] border border-[var(--color-line)] bg-white px-4 py-2.5 text-[0.9375rem] font-semibold whitespace-nowrap transition-colors"
                        >
                            {{ $s['name'] }}
                        </button>
                    @endforeach
                </div>
                <div class="shot mt-4">
                    <div class="grid">
                        @foreach ($c['realtime']['screens'] as $i => $s)
                            <x-picture
                                :src="$s['src']"
                                :alt="$s['alt']"
                                sizes="(min-width: 1024px) 62vw, 92vw"
                                id="vp-{{ $i }}"
                                role="tabpanel"
                                aria-labelledby="vt-{{ $i }}"
                                class="v-panel col-start-1 row-start-1 aspect-[16/9] w-full object-cover object-top transition-opacity duration-500 {{ $i > 0 ? 'opacity-0' : '' }}"
                            />
                        @endforeach
                    </div>
                </div>
                <div class="mt-8 flex sm:justify-center">
                    <a href="#contact" class="btn rt-in will-rise">{{ $c['realtime']['action'] }} {!! $arrow !!}</a>
                </div>
            </div>
        </div>
    </section>

    <section id="integrations" class="sec wrap grid gap-12 md:grid-cols-12 md:items-center" aria-labelledby="int-title">
        <div class="md:col-span-6">
            <h2 id="int-title" class="t-head">
                <span class="line"><span>{{ $c['integrations']['title'] }}</span></span>
            </h2>
            @foreach ($c['integrations']['text'] as $p)
                <p class="int-in will-rise text-soft mt-5">{{ $p }}</p>
            @endforeach

            <a href="#contact" class="int-in will-rise btn mt-8">{{ $c['integrations']['action'] }} {!! $arrow !!}</a>
        </div>
        @include('website.partials.integration-groups', ['class' => 'md:col-span-6 md:col-start-7'])
    </section>

    <section id="features" class="bg-tone" aria-labelledby="feat-title">
        <div class="sec wrap">
            <div class="max-w-[760px] sm:mx-auto sm:text-center">
                <h2 id="feat-title" class="t-head">
                    <span class="line"><span>{{ $c['features']['title'] }}</span></span>
                </h2>
            </div>

            <div class="mt-12 grid gap-4 lg:grid-cols-3">
                <article class="feat card will-rise grid overflow-hidden lg:col-span-2 lg:grid-cols-2">
                    <div class="p-8">
                        <h3 class="feat-h">{{ $f[0]['name'] }}</h3>
                        @foreach ($f[0]['body'] as $p)
                            <p class="text-soft mt-3">{{ $p }}</p>
                        @endforeach
                    </div>
                    <div class="relative min-h-[260px] overflow-hidden">
                        <x-picture
                            :src="$c['photos']['team']['src']"
                            :alt="$c['photos']['team']['alt']"
                            sizes="(min-width: 1024px) 40vw, 92vw"
                            class="feat-img absolute inset-0 size-full scale-110 object-cover"
                        />
                    </div>
                </article>
                @foreach ([1, 2, 3, 4] as $k)
                    <article class="feat card will-rise p-8">
                        <h3 class="feat-h">{{ $f[$k]['name'] }}</h3>
                        @foreach ($f[$k]['body'] as $p)
                            <p class="text-soft mt-3">{{ $p }}</p>
                        @endforeach
                    </article>
                @endforeach

                <article class="feat card will-rise grid gap-3 p-8 lg:col-span-3 lg:grid-cols-[1fr_2fr] lg:items-center">
                    <h3 class="feat-h">{{ $f[5]['name'] }}</h3>
                    @foreach ($f[5]['body'] as $p)
                        <p class="text-soft">{{ $p }}</p>
                    @endforeach
                </article>
            </div>

            <div class="cmp card will-rise mt-4 overflow-x-auto">
                <table class="w-full min-w-[860px] border-collapse text-left text-[0.9375rem]">
                    <caption class="sr-only">Ethaika compared with vendor tools, evaluation frameworks and observability tools</caption>
                    <thead>
                        <tr>
                            @foreach ($c['features']['compare']['columns'] as $col)
                                <th
                                    scope="col"
                                    @class(['px-6 py-5 font-semibold', 'bg-accent text-white' => $loop->last, 'bg-white sm:sticky sm:left-0 sm:z-10' => $loop->first, 'text-soft' => ! $loop->first && ! $loop->last])
                                >
                                    {{ $col }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($c['features']['compare']['rows'] as $row)
                            <tr class="cmp-row border-line border-t">
                                <th scope="row" class="bg-white px-6 py-4 font-semibold sm:sticky sm:left-0 sm:z-10">{{ $row[0] }}</th>
                                @foreach (array_slice($row, 1) as $cell)
                                    <td
                                        @class(['px-6 py-4 align-top', 'bg-accent-tint text-accent-ink font-semibold' => $loop->last, 'text-soft' => ! $loop->last])
                                    >
                                        <span class="flex items-start gap-2">
                                            <span @class(['mt-[3px]', 'text-accent' => $cell[0] === 'yes', 'text-fade' => $cell[0] !== 'yes'])>
                                                {!! $mark[$cell[0]][0] !!}
                                            </span>
                                            <span>
                                                <span class="sr-only">{{ $mark[$cell[0]][1] }}:</span>
                                                {{ $cell[1] }}
                                            </span>
                                        </span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    @include('website.partials.faq')

    <section id="contact" class="wrap pb-[var(--sec-gap)]" aria-labelledby="contact-title">
        <div class="panel bg-accent-tint grid gap-10 overflow-hidden rounded-[28px] p-6 md:grid-cols-12 md:p-12">
            <div class="md:col-span-5 md:py-4">
                <h2 id="contact-title" class="t-head">
                    <span class="line"><span>{{ $c['contact']['title'] }}</span></span>
                </h2>
                <p class="contact-in will-rise text-soft mt-5 max-w-[36ch]">{{ $c['contact']['text'] }}</p>
                <figure class="contact-in will-rise mt-8 hidden overflow-hidden rounded-[var(--radius)] md:block">
                    <x-picture
                        :src="$c['photos']['engineers']['src']"
                        :alt="$c['photos']['engineers']['alt']"
                        sizes="(min-width: 768px) 36vw, 92vw"
                        class="aspect-[4/3] w-full object-cover"
                    />
                </figure>
            </div>

            <div class="contact-in will-rise card p-6 md:col-span-7 md:p-10">
                @include('website.partials.contact-form', ['from' => 'home'])
            </div>
        </div>
    </section>
</x-website>
