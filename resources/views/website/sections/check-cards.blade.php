@php
    use App\Support\Sections;

    $id = Sections::id('hidden-title', $n);
@endphp

<section class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap">
        <div class="grid gap-6 md:grid-cols-12 md:items-end">
            <h2 id="{{ $id }}" class="t-head md:col-span-6">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
            <p class="will-rise text-soft t-lead md:col-span-6">{{ $d['text'] }}</p>
        </div>
        <div class="mt-12 grid gap-4 md:grid-cols-3">
            @foreach ($d['items'] as $item)
                <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="tile card will-rise p-8">
                    <h3 class="feat-h">{{ $item['name'] }}</h3>
                    <ul class="text-soft mt-4 grid gap-2">
                        @foreach ($item['lines'] as $line)
                            <li class="flex items-start gap-2">
                                <span class="text-accent mt-[3px]">{!! Sections::CHECK !!}</span>
                                {{ $line }}
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
        @if ($d['after'])
            <div class="will-rise mt-10 max-w-[68ch]">
                @foreach ($d['after'] as $line)
                    <p @class(['t-lead font-semibold' => $loop->first, 'text-soft mt-3' => ! $loop->first])>{{ $line }}</p>
                @endforeach
            </div>
        @endif
    </div>
</section>
