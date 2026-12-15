@php
    $id = \App\Support\Sections::id('how-title', $n);
@endphp

<section class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap grid gap-12 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-5">
            <h2 id="{{ $id }}" class="t-head">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
            <p class="will-rise text-soft t-lead mt-5">{{ $d['text'] }}</p>
            <div class="mt-8 grid gap-3">
                @foreach ($d['pillars'] as $pl)
                    <div {!! \App\Support\Sections::card('pillars', $loop->index) !!} class="tile card will-rise p-6">
                        <h3 class="feat-h">{{ $pl['name'] }}</h3>
                        <p class="text-soft mt-2">{{ $pl['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        @if ($d['image'] !== '')
            <figure class="shot will-rise lg:col-span-7">
                <x-section-picture :src="$d['image']" :alt="$d['image_alt']" sizes="(min-width: 1024px) 56vw, 92vw" />
            </figure>
        @endif
    </div>
</section>
