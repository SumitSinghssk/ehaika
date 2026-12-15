@props([
    'src' => '',
    'alt' => '',
    'sizes' => '100vw',
    'priority' => false,
])

{{-- Images in designed sections: theme files (images/site/…), uploads (…/storage/…) or external URLs. --}}
@php
    [$location, $path] = \App\Support\Sections::image($src);
    if ($position = \App\Support\Sections::imagePosition($src)) {
        $attributes = $attributes->merge(['style' => $position]);
    }
@endphp

@if ($location)
    <x-picture :src="$path" :location="$location" :alt="$alt" :sizes="$sizes" :priority="$priority" {{ $attributes }} />
@elseif ($path !== '')
    <img
        src="{{ $path }}"
        alt="{{ $alt }}"
        @if ($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif
        {{ $attributes }}
    />
@endif
