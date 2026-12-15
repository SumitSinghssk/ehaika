<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="robots" content="noindex" />
        <base target="_blank" />
        @include('layouts.partials.website.fonts')
        @vite(['resources/css/website.css'])
        <style>
            /* Static preview: no scroll animations, nothing clickable. */
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .will-rise, .line > span { opacity: 1 !important; transform: none !important; }
            a, button, input, select, textarea, summary { pointer-events: none; }
            /* Cards and photos can be dragged from the page builder, which looks them up by their place on screen. */
            [data-ps-item], [data-ps-item] *, [data-ps-photo] { pointer-events: auto; }
        </style>
    </head>
    <body class="site-light">
        <main id="main">{!! $html !!}</main>
    </body>
</html>
