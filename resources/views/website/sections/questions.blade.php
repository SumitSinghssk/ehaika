<section class="wrap pb-[var(--sec-gap)]" aria-label="{{ $d['label'] }}">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($d['items'] as $q)
            <article {!! \App\Support\Sections::card('items', $loop->index) !!} class="tile card will-rise flex flex-col p-7">
                <h2 class="text-[1.25rem] leading-tight font-semibold tracking-[-0.02em]">{{ $q['q'] }}</h2>
                <p class="text-soft mt-2">{{ $q['a'] }}</p>
                @if ($q['tags'])
                    <p class="mt-auto flex flex-wrap gap-2 pt-6">
                        @foreach ($q['tags'] as $tag)
                            <span class="bg-accent-tint text-accent-ink rounded-full px-3 py-1 text-[0.8125rem] font-semibold">{{ $tag }}</span>
                        @endforeach
                    </p>
                @endif
            </article>
        @endforeach
    </div>
</section>
