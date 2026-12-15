@php
    $id = \App\Support\Sections::id('feat-title', $n);
@endphp

<section @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif class="sec wrap" aria-labelledby="{{ $id }}">
    <div class="max-w-[760px] sm:mx-auto sm:text-center">
        <h2 id="{{ $id }}" class="t-head">
            <span class="line"><span>{{ $d['title'] }}</span></span>
        </h2>
    </div>
    <div class="mt-12 grid gap-4 md:grid-cols-2">
        @foreach ($d['items'] as $item)
            <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="feat card will-rise p-8 md:p-10">
                <span class="bg-accent block h-[3px] w-10" aria-hidden="true"></span>
                <h3 class="feat-h mt-6">{{ $item['name'] }}</h3>
                @foreach ($item['body'] as $p)
                    <p class="text-soft mt-3">{{ $p }}</p>
                @endforeach
            </article>
        @endforeach
    </div>
</section>
