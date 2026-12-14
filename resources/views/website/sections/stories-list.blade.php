@php
    $stories = $ctx['stories'] ?? \App\Support\SystemPages::stories();
    $star = '<svg class="size-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 1.5l1.9 4 4.3.5-3.2 3 .9 4.3L8 11.1l-3.9 2.2.9-4.3-3.2-3 4.3-.5z"/></svg>';
    $featured = $stories->first()?->is_featured ? $stories->first() : null;
    $rest = $featured ? $stories->slice(1) : $stories;
@endphp

@if ($stories->isNotEmpty())
    <section class="wrap pb-[var(--sec-gap)]" aria-label="{{ $d['label'] }}">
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
@endif
