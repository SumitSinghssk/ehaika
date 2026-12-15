@php
    $id = \App\Support\Sections::id('cost-title', $n);
@endphp

<section class="sec wrap" aria-labelledby="{{ $id }}">
    <div class="max-w-[760px] sm:mx-auto sm:text-center">
        <h2 id="{{ $id }}" class="t-head">
            <span class="line"><span>{{ $d['title'] }}</span></span>
        </h2>
        <p class="will-rise text-soft t-lead mt-5">{{ $d['text'] }}</p>
    </div>
    <div class="card mt-12 grid overflow-hidden sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($d['items'] as $item)
            <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="tile will-rise border-line border-b p-8 sm:border-r">
                <h3 class="feat-h">{{ $item['name'] }}</h3>
                <p class="text-soft mt-3">{{ $item['text'] }}</p>
            </article>
        @endforeach
    </div>
    @if ($d['after'] !== '')
        <p class="will-rise mt-10 max-w-[62ch] font-semibold sm:mx-auto sm:text-center">{{ $d['after'] }}</p>
    @endif
</section>
