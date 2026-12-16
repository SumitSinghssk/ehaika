<x-app body-class="site-light">
    @include(
        'layouts.partials.website.seo',
        [
            'pageTitle' => $title,
            'pageDescription' => $description,
            'pageImage' => $image,
            'pageType' => $type,
            'pageSchema' => $schema,
            'pageNoindex' => $noindex,
            'breadcrumbs' => $breadcrumbs,
            'published' => $published,
            'modified' => $modified,
            'seoKey' => $seoKey,
        ]
    )

    @push('head-scripts')
        <script>
            document.documentElement.classList.add('js');
            setTimeout(() => window.__ethaikaMotion || document.documentElement.classList.remove('js'), 3000);
        </script>
        @include('layouts.partials.website.theme')
        @include('layouts.partials.website.fonts')
        {{-- Page-builder styles load only on pages with builder content, before the site styles (same order as before). --}}
        @stack('content-styles')
        @vite(['resources/css/website.css', 'resources/js/website.js'])
    @endpush

    <a href="#main" class="bg-ink sr-only fixed top-3 left-3 z-[80] px-4 py-2 text-white focus:not-sr-only">Skip to content</a>

    @if (auth('web')->check() && rescue(fn () => \App\Support\Maintenance::isOn(), false, report: false))
        <div class="bg-ink sticky top-0 z-[70] px-4 py-2 text-center text-sm font-medium text-white">
            Maintenance mode is on: visitors see the maintenance page.
            <a href="{{ route('admin.settings.index', ['tab' => 'maintenance']) }}" class="ml-1 underline underline-offset-2">Turn it off</a>
        </div>
    @endif

    <x-website.header />

    <main id="main">
        {{ $slot }}
    </main>

    <x-website.footer />

    <x-website.tabbar />

    <button type="button" class="to-top" data-to-top aria-label="Back to top" title="Back to top">
        <svg class="to-top__ring" viewBox="0 0 48 48" aria-hidden="true">
            <circle cx="24" cy="24" r="22" pathLength="100" />
        </svg>
        <svg
            class="to-top__arrow"
            viewBox="0 0 16 16"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M8 13V3m-4.5 4.5L8 3l4.5 4.5" />
        </svg>
    </button>
</x-app>
