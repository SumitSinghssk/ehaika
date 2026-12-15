@php
    $id = \App\Support\Sections::id('now-title', $n);
@endphp

<section class="sec wrap" aria-labelledby="{{ $id }}">
    <div class="max-w-[760px] sm:mx-auto sm:text-center">
        <h2 id="{{ $id }}" class="t-head">
            <span class="line"><span>{{ $d['title'] }}</span></span>
        </h2>
        <p class="will-rise text-soft t-lead mt-5">{{ $d['text'] }}</p>
    </div>
    <div class="mt-12 grid gap-4 md:grid-cols-3">
        @foreach ($d['items'] as $item)
            <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="tile card will-rise p-8">
                <span class="bg-accent block h-[3px] w-10" aria-hidden="true"></span>
                <h3 class="feat-h mt-5">{{ $item['name'] }}</h3>
                <p class="text-soft mt-3">{{ $item['text'] }}</p>
            </article>
        @endforeach
    </div>
    @if ($d['after'] !== '')
        <p class="will-rise mt-10 font-semibold sm:text-center">{{ $d['after'] }}</p>
    @endif
</section>
