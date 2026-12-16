{{--
    The site logo. Light theme: the light logo from Settings → Branding, or the built-in one in black.
    Dark theme: the dark logo; without one, the light logo on a light plate, or the built-in one in white.
--}}
@props(['lazy' => false])

@php
    use App\Helpers\Settings;

    $light = rescue(fn () => Settings::logoLight(), null, report: false);
    $dark = rescue(fn () => Settings::logoDark(), null, report: false);
    $extra = $dark ? 'only-light' : ($light ? 'logo-plate' : '');
@endphp

<img
    src="{{ $light ?: media_url('images/site/ethaika-logo.webp', 'public') }}"
    @if ($lazy) loading="lazy" @endif
    {{ $attributes->class([$extra => $extra !== '', 'brightness-0' => ! $light]) }}
/>
@if ($dark)
    <img src="{{ $dark }}" loading="lazy" {{ $attributes->class('only-dark') }} />
@endif
