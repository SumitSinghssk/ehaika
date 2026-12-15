@php
    use App\Support\Sections;

    $id = Sections::id('feat-title', $n);
@endphp

<section class="sec wrap" aria-labelledby="{{ $id }}">
    <div class="grid gap-6 md:grid-cols-12 md:items-end">
        <h2 id="{{ $id }}" class="t-head md:col-span-7">
            <span class="line"><span>{{ $d['title'] }}</span></span>
        </h2>
        @if ($d['action'] !== '')
            <div class="md:col-span-5 md:justify-self-end">
                <a href="{{ Sections::href($d['url']) }}" class="will-rise btn btn-line">{{ $d['action'] }}</a>
            </div>
        @endif
    </div>
    <div class="card mt-10 grid overflow-hidden sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($d['items'] as $item)
            <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="tile will-rise border-line border-b p-8 sm:border-r">
                <h3 class="feat-h">{{ $item['name'] }}</h3>
                <p class="text-soft mt-3">{{ $item['text'] }}</p>
            </article>
        @endforeach
    </div>
</section>
