@php
    use App\Support\PageContent;

    $sections = PageContent::hasSections($page->content);
    $ownHeading = $sections && PageContent::opensWithIntro($page->content);
    [$body, $closingCta] = $sections ? PageContent::splitClosingCta($page->content) : [$page->content, null];
@endphp

@push('content-styles')
    @vite('resources/css/content-blocks.css')
@endpush

<x-website
    :title="$page->title . ' · Ethaika'"
    :description="\Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $page->content))), 160)"
    :image="$page->featured_image"
    :breadcrumbs="[['name' => $page->title, 'url' => route('page.show', $page->slug)]]"
    :modified="optional($page->updated_at)->toIso8601String()"
>
    <div @class(['relative overflow-hidden pt-[calc(72px+clamp(24px,4vh,48px))]' => $ownHeading])>
        @if ($ownHeading)
            <div
                class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[520px] bg-[radial-gradient(60%_60%_at_50%_0%,#e7eeff_0%,#ffffff_70%)]"
                aria-hidden="true"
            ></div>
        @else
            <header class="relative overflow-hidden pt-[calc(72px+clamp(48px,8vh,88px))] pb-[clamp(40px,5vw,64px)]">
                <div
                    class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-full bg-[radial-gradient(60%_60%_at_50%_0%,#e7eeff_0%,#ffffff_70%)]"
                    aria-hidden="true"
                ></div>
                <div class="wrap sm:text-center">
                    <h1
                        id="page-title"
                        class="max-w-[22ch] text-[clamp(1.875rem,5vw,4.5rem)] leading-[1] font-semibold tracking-[-0.045em] sm:mx-auto"
                    >
                        <span class="line"><span>{{ $page->title }}</span></span>
                    </h1>
                    @if ($page->updated_at && ! $sections)
                        <p class="hero-in will-rise text-soft mt-5">
                            Last updated
                            <time class="text-ink font-semibold" datetime="{{ $page->updated_at->toDateString() }}">
                                {{ $page->updated_at->format('F j, Y') }}
                            </time>
                        </p>
                    @endif
                </div>
            </header>
        @endif

        @if ($page->featured_image && ! $ownHeading)
            <div class="wrap pb-10">
                <figure class="shot mx-auto max-w-[1080px]">
                    <x-picture
                        :src="$page->featured_image"
                        :alt="$page->featured_image_alt ?: $page->title"
                        location="storage"
                        sizes="(min-width: 1120px) 1080px, 92vw"
                        priority
                    />
                </figure>
            </div>
        @endif

        <div class="wrap pb-[var(--sec-gap)]">
            @if ($sections)
                <div class="ps-content mx-auto max-w-[1180px]">
                    {!! PageContent::render($body, introAsTitle: true, sizes: '(min-width: 1240px) 1180px, 92vw', owner: $page) !!}
                </div>
            @else
                <div class="ps-content prose-eth mx-auto max-w-[760px]">
                    {!! PageContent::render($page->content, owner: $page) !!}
                </div>
            @endif
        </div>
    </div>

    @include('website.partials.seo-faq')

    <div @class(['pt-[var(--sec-gap)]' => filled(\App\Support\PageSeo::faqs())])>
        @if ($closingCta)
            <div class="wrap pb-[var(--sec-gap)]">
                <div class="ps-content mx-auto max-w-[1180px]">{!! PageContent::render($closingCta, owner: $page) !!}</div>
            </div>
        @elseif (! ($sections && str_contains((string) $page->content, 'class="ps-cta')))
            @include(
                'website.partials.cta',
                [
                    'title' => config('ethaika.platform.cta.title'),
                    'text' => config('ethaika.platform.cta.text'),
                ]
            )
        @endif
    </div>
</x-website>
