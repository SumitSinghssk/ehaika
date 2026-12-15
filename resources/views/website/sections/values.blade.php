@php
    use App\Support\Sections;

    $id = Sections::id('values-title', $n);
@endphp

<section class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap">
        <div class="max-w-[760px] sm:mx-auto sm:text-center">
            <h2 id="{{ $id }}" class="t-head">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
        </div>
        <div class="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($d['items'] as $v)
                <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="feat card will-rise p-8">
                    <span class="bg-accent block h-[3px] w-10" aria-hidden="true"></span>
                    <h3 class="feat-h mt-6">{{ $v['name'] }}</h3>
                    @foreach ($v['text'] as $p)
                        <p @class(['mt-3', 'font-semibold' => $loop->first && count($v['text']) > 1, 'text-soft' => ! ($loop->first && count($v['text']) > 1)])>
                            {{ $p }}
                        </p>
                    @endforeach

                    @if ($v['list'])
                        <ul class="text-soft mt-3 grid gap-2">
                            @foreach ($v['list'] as $li)
                                <li class="flex items-start gap-2">
                                    <span class="text-accent mt-[3px]">{!! Sections::CHECK !!}</span>
                                    {{ $li }}
                                </li>
                            @endforeach
                        </ul>
                        @if ($v['after'] !== '')
                            <p class="mt-3 font-semibold">{{ $v['after'] }}</p>
                        @endif
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
