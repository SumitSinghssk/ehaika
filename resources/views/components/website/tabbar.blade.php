@php
    $tabs = [
        ['Home', route('home'), request()->routeIs('home'), '<path d="M3.5 10.2 12 3.5l8.5 6.7V19a1.5 1.5 0 0 1-1.5 1.5h-4.25v-6h-5.5v6H5A1.5 1.5 0 0 1 3.5 19v-8.8Z" />'],
        ['Platform', route('platform'), request()->routeIs('platform', 'features'), '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5" /><rect x="13.5" y="3.5" width="7" height="7" rx="1.5" /><rect x="3.5" y="13.5" width="7" height="7" rx="1.5" /><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />'],
        ['Blog', route('blog.index'), request()->routeIs('blog.*'), '<path d="M5 4.5h10.5L19 8v11.5H5v-15Z" /><path d="M8.5 10h7M8.5 13.5h7M8.5 17h4" />'],
        ['Contact', route('contact'), request()->routeIs('contact'), '<path d="M4.5 6.5h15v11h-15v-11Z" /><path d="m4.5 7 7.5 6 7.5-6" />'],
    ];
@endphp

<nav class="tabbar md:hidden" x-data aria-label="Quick links">
    <ul class="grid grid-cols-5">
        @foreach ($tabs as [$label, $url, $active, $icon])
            <li>
                <a
                    href="{{ $url }}"
                    @class(['tab', 'is-active' => $active])
                    aria-current="{{ $active ? 'page' : 'false' }}"
                    x-on:click="$dispatch('close-menu')"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        {!! $icon !!}
                    </svg>
                    <span>{{ $label }}</span>
                </a>
            </li>
        @endforeach

        <li>
            <button type="button" class="tab tab-menu" x-on:click="$dispatch('toggle-menu')" aria-controls="siteMenu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path class="tab-menu-a" d="M4.5 7h15" />
                    <path class="tab-menu-b" d="M4.5 12h15" />
                    <path class="tab-menu-c" d="M4.5 17h15" />
                </svg>
                <span>Menu</span>
            </button>
        </li>
    </ul>
</nav>
