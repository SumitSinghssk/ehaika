@php
    use App\Support\Sections;

    $cta = view('website.partials.cta', [
        'title' => $d['title'],
        'text' => $d['text'],
        'tagline' => $d['tagline'] !== '' ? $d['tagline'] : null,
        'action' => $d['action'],
        'href' => Sections::href($d['url']),
        'facts' => array_map(fn ($f) => [$f['label'], $f['value']], $d['facts']),
        'headingId' => Sections::id('cta-title', $n),
    ]);
@endphp

@if ($d['top_space'])
    <div class="pt-[var(--sec-gap)]">{!! $cta !!}</div>
@else
    {!! $cta !!}
@endif
