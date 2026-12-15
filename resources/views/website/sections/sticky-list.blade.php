@php
    $id = \App\Support\Sections::id('gaps-title', $n);
@endphp

<section class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap grid gap-12 md:grid-cols-12">
        <div class="md:col-span-5">
            <div class="md:sticky md:top-28">
                <h2 id="{{ $id }}" class="t-head">
                    <span class="line"><span>{{ $d['title'] }}</span></span>
                </h2>
                <p class="will-rise text-soft t-lead mt-5">{{ $d['text'] }}</p>
            </div>
        </div>
        <div class="grid gap-4 md:col-span-7">
            @foreach ($d['items'] as $item)
                <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="tile card will-rise grid gap-2 p-7 sm:grid-cols-[1fr_1.6fr] sm:gap-8">
                    <h3 class="feat-h">{{ $item['name'] }}</h3>
                    <p class="text-soft">{{ $item['text'] }}</p>
                </article>
            @endforeach

            @if ($d['after'] !== '')
                <p class="panel will-rise bg-accent mt-2 rounded-[var(--radius)] p-7 font-semibold text-white">{{ $d['after'] }}</p>
            @endif
        </div>
    </div>
</section>
