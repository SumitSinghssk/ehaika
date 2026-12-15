{{--
    The logo from Settings → Branding: the dark-mode logo in dark mode, the light one otherwise.
    Without a dark logo the light one is used in both. The slot shows when there is no logo.
--}}
@props(['alt' => ''])

@php
    $light = \App\Helpers\Settings::logoLight();
    $dark = \App\Helpers\Settings::logoDark();
@endphp

@if ($dark)
    <span class="contents dark:hidden">
        @if ($light)
            <img src="{{ $light }}" alt="{{ $alt }}" loading="lazy" {{ $attributes }} />
        @else
            {{ $slot }}
        @endif
    </span>
    <span class="hidden dark:contents">
        <img src="{{ $dark }}" alt="{{ $alt }}" loading="lazy" {{ $attributes }} />
    </span>
@elseif ($light)
    <img src="{{ $light }}" alt="{{ $alt }}" {{ $attributes }} />
@else
    {{ $slot }}
@endif
