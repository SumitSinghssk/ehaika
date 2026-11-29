@php
    $c = config('ethaika.stories');
    $star = '<svg class="size-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 1.5l1.9 4 4.3.5-3.2 3 .9 4.3L8 11.1l-3.9 2.2.9-4.3-3.2-3 4.3-.5z"/></svg>';
    $featured = $stories->first()->is_featured ? $stories->first() : null;
    $rest = $featured ? $stories->slice(1) : $stories;
@endphp

<x-website
    title="Customer Stories · Ethaika"
    :description="$c['meta']"
    :breadcrumbs="[['name' => $c['title'], 'url' => route('stories')]]"
    :schema="[
        [
            '@type' => 'ItemList',
            'name' => $c['title'],
            'itemListElement' => $stories->values()->map(fn ($s, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => array_filter([
                    '@type' => 'Review',
                    'reviewBody' => $s->quote,
                    'author' => ['@type' => 'Person', 'name' => $s->name],
                    'itemReviewed' => ['@id' => url('/') . '#organization'],
                    'reviewRating' => $s->rating ? ['@type' => 'Rating', 'ratingValue' => $s->rating, 'bestRating' => 5] : null,
                ]),
            ])->all(),
        ],
    ]"
>
    @include(
        'website.partials.page-hero',
        [
            'title' => $c['title'],
            'text' => [$c['text']],
            'primary' => ['Book Your Demo', route('contact')],
            'secondary' => ['See the Platform', route('platform')],
        ]
    )

    <section class="wrap pb-[var(--sec-gap)]" aria-label="{{ $c['title'] }}">
        @if ($featured)
            <figure class="card will-rise bg-accent-tint mb-4 grid gap-8 p-8 md:grid-cols-12 md:items-center md:p-12">
                <blockquote class="md:col-span-8">
                    <span class="text-accent block text-[2.5rem] leading-[0.6] font-semibold md:text-[3.5rem]" aria-hidden="true">“</span>
                    <p class="mt-4 text-[clamp(1.125rem,2.2vw,1.75rem)] leading-snug font-semibold tracking-[-0.02em]">{{ $featured->quote }}</p>
                </blockquote>
                <figcaption class="md:col-span-4 md:border-l md:border-[var(--color-line)] md:pl-8">
                    @include('website.partials.story-person', ['story' => $featured, 'star' => $star, 'large' => true])
                </figcaption>
            </figure>
        @endif

        @if ($rest->isNotEmpty())
            <div class="columns-1 gap-4 md:columns-2 lg:columns-3">
                @foreach ($rest as $story)
                    <figure class="card will-rise mb-4 break-inside-avoid p-8">
                        <span class="text-accent block text-[2.5rem] leading-[0.6] font-semibold" aria-hidden="true">“</span>
                        <blockquote class="mt-3">
                            <p class="leading-relaxed">{{ $story->quote }}</p>
                        </blockquote>
                        <figcaption class="border-line mt-6 border-t pt-6">
                            @include('website.partials.story-person', ['story' => $story, 'star' => $star, 'large' => false])
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
    </section>

    @include(
        'website.partials.cta',
        [
            'title' => config('ethaika.platform.cta.title'),
            'text' => config('ethaika.platform.cta.text'),
            'facts' => config('ethaika.platform.cta.facts'),
        ]
    )
</x-website>
