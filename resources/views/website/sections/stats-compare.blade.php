@php
    $id = \App\Support\Sections::id('wins-title', $n);
@endphp

<section class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap">
        <div class="max-w-[760px] sm:mx-auto sm:text-center">
            <h2 id="{{ $id }}" class="t-head">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
            <p class="will-rise text-soft t-lead mt-5">{{ $d['text'] }}</p>
        </div>
        @if ($d['stats'])
            <dl class="card will-rise mt-12 grid overflow-hidden sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($d['stats'] as $s)
                    <div {!! \App\Support\Sections::card('stats', $loop->index) !!} @class(['p-8', 'border-line border-t sm:border-t-0 sm:border-l' => ! $loop->first])>
                        <dd class="text-accent text-[clamp(2.25rem,4.5vw,4rem)] leading-none font-semibold tracking-[-0.045em]">
                            {{ $s['value'] }}
                        </dd>
                        <dt class="mt-4">
                            <span class="block font-semibold">{{ $s['label'] }}</span>
                            <span class="text-soft mt-1 block">{{ $s['text'] }}</span>
                        </dt>
                    </div>
                @endforeach
            </dl>
        @endif

        @include('website.sections._compare', ['d' => $d, 'srLabels' => false])
        @if ($d['after'] !== '')
            <p class="will-rise mt-10 font-semibold sm:text-center">{{ $d['after'] }}</p>
        @endif
    </div>
</section>
