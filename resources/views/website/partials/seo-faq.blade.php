@php
    $faqs = \App\Support\PageSeo::faqs($seoKey ?? null);
    $tone ??= true;

    $faqSchema = $faqs
        ? json_encode(
            [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($faqs)
                    ->map(
                        fn ($faq) => [
                            '@type' => 'Question',
                            'name' => $faq['question'],
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
                        ],
                    )
                    ->all(),
            ],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG,
        )
        : null;
@endphp

@if ($faqs)
    @push('heads')
        <script type="application/ld+json">
            {!! $faqSchema !!}
        </script>
    @endpush

    <section id="faq" @class(['bg-tone' => $tone]) aria-labelledby="seo-faq-title">
        <div class="sec wrap grid gap-10 md:grid-cols-12">
            <div class="md:col-span-4">
                <div class="md:sticky md:top-28">
                    <h2 id="seo-faq-title" class="t-head">
                        <span class="line"><span>{{ config('ethaika.faq.title') }}</span></span>
                    </h2>
                    <p class="faq-in will-rise text-soft mt-4 max-w-[30ch]">{{ config('ethaika.faq.text') }}</p>
                </div>
            </div>
            <div class="card md:col-span-8">
                @foreach ($faqs as $i => $faq)
                    <details class="faq will-rise group border-line {{ $loop->first ? '' : 'border-t' }} px-6 md:px-8" @if ($i === 0) open @endif>
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-6 py-6 text-[1.125rem] font-semibold tracking-[-0.01em] [&::-webkit-details-marker]:hidden"
                        >
                            {{ $faq['question'] }}
                            <span
                                class="bg-tone group-open:bg-accent grid size-8 shrink-0 place-items-center rounded-full transition-[transform,background-color,color] duration-300 group-open:rotate-45 group-open:text-white"
                                aria-hidden="true"
                            >
                                <svg class="size-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M8 3v10M3 8h10" />
                                </svg>
                            </span>
                        </summary>
                        <div class="faq-body text-soft max-w-[62ch] pb-6">
                            @foreach (preg_split('/\R\s*\R/', $faq['answer']) as $p)
                                <p @class(['mt-2' => ! $loop->first])>{!! nl2br(e(trim($p))) !!}</p>
                            @endforeach
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif
