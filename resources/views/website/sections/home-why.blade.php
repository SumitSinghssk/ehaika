@php
    use App\Support\Sections;

    $id = Sections::id('why-title', $n);
@endphp

<section @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif class="sec wrap" aria-labelledby="{{ $id }}">
    <div class="max-w-[860px] sm:mx-auto sm:text-center">
        <h2 id="{{ $id }}" class="t-head">
            <span class="line"><span>{{ $d['title'] }}</span></span>
        </h2>
    </div>
    @if ($d['stats'])
        <dl class="card why-card will-rise mt-12 grid overflow-hidden md:grid-cols-3">
            @foreach ($d['stats'] as $s)
                <div {!! \App\Support\Sections::card('stats', $loop->index) !!} @class(['stat p-8 md:p-10', 'border-line border-t md:border-t-0 md:border-l' => ! $loop->first])>
                    <dd class="flex items-baseline text-[clamp(2.25rem,5vw,4.25rem)] leading-none font-semibold tracking-[-0.045em] tabular-nums">
                        @if (ctype_digit($s['value']))
                            <span class="count" data-to="{{ $s['value'] }}">{{ $s['value'] }}</span>
                        @else
                            <span>{{ $s['value'] }}</span>
                        @endif
                        <span class="text-accent">{{ $s['suffix'] }}</span>
                    </dd>
                    <dt class="mt-5">
                        <span class="block text-[1.1875rem] font-semibold tracking-[-0.01em]">{{ $s['label'] }}</span>
                        <span class="text-soft mt-2 block leading-relaxed">{{ $s['text'] }}</span>
                    </dt>
                </div>
            @endforeach
        </dl>
    @endif

    @if ($d['action'] !== '')
        <div class="mt-10 sm:text-center">
            <a href="{{ Sections::href($d['url']) }}" class="btn why-in will-rise">{{ $d['action'] }} {!! Sections::ARROW !!}</a>
        </div>
    @endif
</section>
