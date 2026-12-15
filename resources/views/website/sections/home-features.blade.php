@php
    use App\Support\Sections;

    $id = Sections::id('feat-title', $n);
    $items = $d['items'];
    $first = array_shift($items);
    $wide = count($items) > 1 ? array_pop($items) : null;
@endphp

<section @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap">
        <div class="max-w-[760px] sm:mx-auto sm:text-center">
            <h2 id="{{ $id }}" class="t-head">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
        </div>

        @if ($first)
            <div class="mt-12 grid gap-4 lg:grid-cols-3">
                <article {!! \App\Support\Sections::card('items', 0) !!} class="feat card will-rise grid overflow-hidden lg:col-span-2 lg:grid-cols-2">
                    <div class="p-8">
                        <h3 class="feat-h">{{ $first['name'] }}</h3>
                        @foreach ($first['body'] as $p)
                            <p class="text-soft mt-3">{{ $p }}</p>
                        @endforeach
                    </div>
                    @if ($d['image'] !== '')
                        <div class="relative min-h-[260px] overflow-hidden">
                            <x-section-picture
                                :src="$d['image']"
                    :data-ps-photo="\App\Support\Sections::photo('image')"
                                :alt="$d['image_alt']"
                                sizes="(min-width: 1024px) 40vw, 92vw"
                                class="feat-img absolute inset-0 size-full scale-110 object-cover"
                            />
                        </div>
                    @endif
                </article>
                @foreach ($items as $item)
                    <article {!! \App\Support\Sections::card('items', $loop->iteration) !!} class="feat card will-rise p-8">
                        <h3 class="feat-h">{{ $item['name'] }}</h3>
                        @foreach ($item['body'] as $p)
                            <p class="text-soft mt-3">{{ $p }}</p>
                        @endforeach
                    </article>
                @endforeach

                @if ($wide)
                    <article {!! \App\Support\Sections::card('items', count($d['items']) - 1) !!} class="feat card will-rise grid gap-3 p-8 lg:col-span-3 lg:grid-cols-[1fr_2fr] lg:items-center">
                        <h3 class="feat-h">{{ $wide['name'] }}</h3>
                        @foreach ($wide['body'] as $p)
                            <p class="text-soft">{{ $p }}</p>
                        @endforeach
                    </article>
                @endif
            </div>
        @endif

        @include('website.sections._compare', ['d' => $d, 'srLabels' => true])
    </div>
</section>
