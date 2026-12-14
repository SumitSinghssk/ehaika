@php
    use App\Models\GalleryItem;

@endphp

@push('content-styles')
    @vite('resources/css/content-blocks.css')
@endpush

<x-website
    title="Gallery · Ethaika"
    description="Explore moments, people and milestones from the Ethaika community."
    :breadcrumbs="[['name' => 'Gallery', 'url' => route('gallery.index')]]"
>
    <header class="relative overflow-hidden pt-[calc(72px+clamp(48px,8vh,88px))] pb-[clamp(40px,6vw,72px)]">
        <div
            class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-full bg-[radial-gradient(60%_60%_at_50%_0%,#e7eeff_0%,#ffffff_72%)]"
            aria-hidden="true"
        ></div>
        <div class="wrap sm:text-center">
            <p class="text-accent mb-4 text-[0.75rem] font-bold tracking-[0.16em] uppercase">Visual archive</p>
            <h1 class="max-w-[16ch] text-[clamp(2.5rem,7vw,6rem)] leading-[0.94] font-semibold tracking-[-0.055em] sm:mx-auto">
                Moments worth remembering.
            </h1>
            <p class="text-soft mt-6 max-w-[44rem] text-[clamp(1rem,1.7vw,1.25rem)] leading-7 sm:mx-auto">
                A collection of the people, ideas and milestones that make the Ethaika story.
            </p>
        </div>
    </header>

    <div class="wrap pb-[var(--sec-gap)]">
        @if ($galleries->isEmpty())
            <div class="card p-12 text-center sm:p-20">
                <p class="t-lead font-semibold">The gallery is taking shape.</p>
                <p class="text-soft mt-2">New moments will appear here soon.</p>
            </div>
        @else
            <div class="space-y-[var(--sec-gap)]">
                @foreach ($galleries as $gallery)
                    <section id="gallery-{{ $gallery->id }}" class="scroll-mt-24" aria-labelledby="gallery-title-{{ $gallery->id }}">
                        <h2 id="gallery-title-{{ $gallery->id }}" class="mb-3 text-[clamp(1.75rem,3vw,3rem)] leading-none font-semibold tracking-[-0.045em]">{{ $gallery->title }}</h2>

                        <div class="ps-content">
                            <div class="ps-gallery">
                                <div class="ps-gallery-grid ps-gallery-layout !mt-0 grid-cols-2! sm:grid-cols-3! lg:grid-cols-4!" data-lightbox="1">
                                    @foreach ($gallery->items as $item)
                                        @php
                                            $thumb = $item->thumbnail_url ?: $item->url;
                                            $full = $item->type === GalleryItem::YOUTUBE ? $item->watch_url : $item->url;
                                            $caption = trim((string) ($item->caption ?: $item->title));
                                            $alt = trim((string) ($item->title ?: $gallery->title));
                                        @endphp
                                        @if ($thumb && $full)
                                            <figure class="ps-gallery-item">
                                                <a
                                                    class="ps-gallery-open"
                                                    href="{{ $full }}"
                                                    data-src="{{ $full }}"
                                                    data-kind="{{ $item->type }}"
                                                    data-title="{{ $alt }}"
                                                    data-caption="{{ $caption }}"
                                                    aria-label="Open {{ $alt }}"
                                                >
                                                    <img src="{{ $thumb }}" alt="{{ $alt }}" loading="lazy" decoding="async" />
                                                    @if ($item->type !== GalleryItem::IMAGE)
                                                        <span class="ps-gallery-play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.8a1 1 0 0 1 1.52-.85l10.1 6.2a1 1 0 0 1 0 1.7l-10.1 6.2A1 1 0 0 1 8 18.2V5.8Z" /></svg></span>
                                                    @endif
                                                </a>
                                            </figure>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-website>
