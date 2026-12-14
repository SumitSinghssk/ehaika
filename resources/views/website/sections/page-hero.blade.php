{{-- Shared page heading (was website.partials.page-hero). --}}
@php
    use App\Support\Sections;

    $primary = $d['primary_label'] !== '' ? [$d['primary_label'], Sections::href($d['primary_url'])] : null;
    $secondary = $d['secondary_label'] !== '' ? [$d['secondary_label'], Sections::href($d['secondary_url'])] : null;
@endphp

@include(
    'website.partials.page-hero',
    [
        'title' => $d['title'],
        'text' => $d['text'],
        'primary' => $primary,
        'secondary' => $secondary,
        'image' => $d['image'] !== '' ? $d['image'] : null,
        'imageAlt' => $d['image_alt'],
        'headingId' => Sections::id('page-title', $n),
    ]
)
