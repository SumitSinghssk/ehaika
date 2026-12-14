@php
    use App\Support\Sections;

    $id = Sections::id('hero-title', $n);
    $video = $d['video'] !== '' ? Sections::href($d['video']) : null;
@endphp

<section @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif class="relative overflow-hidden pt-[calc(72px+clamp(48px,8vh,96px))]" aria-labelledby="{{ $id }}">
    <div
        class="hero-wash pointer-events-none absolute inset-x-0 top-0 -z-10 h-[90%] bg-[radial-gradient(60%_55%_at_50%_0%,#e7eeff_0%,#ffffff_70%)]"
        aria-hidden="true"
    ></div>

    <div class="wrap sm:text-center">
        <h1 id="{{ $id }}" class="max-w-[20ch] text-[length:var(--step-display)] leading-[0.98] font-semibold tracking-[-0.045em] sm:mx-auto">
            <span class="line"><span>{{ $d['line1'] }}</span></span>
            @if ($d['line2'] !== '' || $d['accent'] !== '')
                <span class="line">
                    <span>
                        {{ $d['line2'] }}
                        <span class="text-accent">{{ $d['accent'] }}</span>
                    </span>
                </span>
            @endif
        </h1>
        @if ($d['text'] !== '')
            <p class="hero-in will-rise text-soft t-lead mt-6 max-w-[56ch] sm:mx-auto">{{ $d['text'] }}</p>
        @endif

        @if ($d['primary_label'] !== '' || $d['secondary_label'] !== '')
            <div class="hero-in will-rise mt-9 flex flex-wrap items-center gap-3 sm:justify-center">
                @if ($d['primary_label'] !== '')
                    <a href="{{ Sections::href($d['primary_url']) }}" class="btn">{{ $d['primary_label'] }} {!! Sections::ARROW !!}</a>
                @endif

                @if ($d['secondary_label'] !== '')
                    <a href="{{ Sections::href($d['secondary_url']) }}" class="btn btn-line">{{ $d['secondary_label'] }}</a>
                @endif
            </div>
        @endif
    </div>

    @if ($d['image'] !== '')
        <div class="wrap mt-[clamp(48px,7vh,80px)] pb-[clamp(16px,2vw,32px)] [perspective:1800px]">
            <figure class="hero-shot shot mx-auto max-w-[1180px] origin-[50%_0%]">
                @if ($video)
                    <div class="hero-video" data-hero-video>
                        <x-section-picture :src="$d['image']" :alt="$d['image_alt']" sizes="(min-width: 1240px) 1180px, 92vw" priority />
                        <video
                            class="hero-video__media"
                            data-video-src="{{ $video }}"
                            preload="none"
                            playsinline
                            aria-label="{{ \App\Helpers\Settings::appName() }} product video"
                        ></video>
                        <div class="hero-video__overlay">
                            <button
                                type="button"
                                class="hero-video__play"
                                data-hero-video-play
                                aria-label="Play the {{ \App\Helpers\Settings::appName() }} product video"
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
                @else
                    <x-section-picture :src="$d['image']" :alt="$d['image_alt']" sizes="(min-width: 1240px) 1180px, 92vw" priority />
                @endif
            </figure>
        </div>
    @endif
</section>
