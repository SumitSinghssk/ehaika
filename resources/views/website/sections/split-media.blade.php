@php
    use App\Support\Sections;

    $id = Sections::id('multi-title', $n);
@endphp

<section class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap grid gap-12 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-5">
            <h2 id="{{ $id }}" class="t-head">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
            <p class="will-rise text-soft mt-5">{{ $d['text'] }}</p>
            @if ($d['note'] !== '')
                <p class="will-rise text-accent-ink mt-4 font-semibold">{{ $d['note'] }}</p>
            @endif

            @if ($d['action'] !== '')
                <a href="{{ Sections::href($d['url']) }}" class="will-rise btn mt-8">
                    {{ $d['action'] }}
                    <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5" />
                    </svg>
                </a>
            @endif
        </div>
        @if ($d['image'] !== '')
            <figure class="shot will-rise lg:col-span-7">
                <x-section-picture :src="$d['image']" :alt="$d['image_alt']" sizes="(min-width: 1024px) 56vw, 92vw" />
            </figure>
        @endif
    </div>
</section>
