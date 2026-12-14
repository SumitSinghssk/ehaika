@include(
    'website.partials.faq',
    [
        'faq' => ['title' => $d['title'], 'items' => $d['items']],
        'faqText' => $d['text'],
        'tone' => $d['tone'],
        'anchor' => $d['anchor'],
        'headingId' => \App\Support\Sections::id('faq-title', $n),
    ]
)
