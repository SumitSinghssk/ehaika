{{--
    A page built from designed sections: the editable versions of the original
    static pages (see App\Support\SystemPages), or any page that uses them.
--}}
@php
    use App\Support\PageContent;

    $system ??= null;
    $ctx ??= [];
    $sections = PageContent::sectionData($page->content);
    $url = $system ? route($system['route']) : route('page.show', $page->slug);
    $breadcrumbs = $system && ($system['breadcrumbs'] ?? true) === false ? [] : [['name' => $page->title, 'url' => $url]];
    $schema = $system && isset($system['schema']) ? ($system['schema'])($sections) : [];
@endphp

@if (collect(PageContent::segments($page->content))->contains(fn ($part) => $part[0] === 'html'))
    @push('content-styles')
        @vite('resources/css/content-blocks.css')
    @endpush
@endif

<x-website
    :title="$system['meta_title'] ?? $page->title . ' · ' . \App\Helpers\Settings::appName()"
    :description="$system['description'] ?? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $page->content))), 160)"
    :image="$page->featured_image"
    :breadcrumbs="$breadcrumbs"
    :schema="$schema"
    :seoKey="$page->slug"
    :modified="optional($page->updated_at)->toIso8601String()"
>
    {!! PageContent::renderDesigned($page->content, $page, $ctx) !!}

    @unless ($system)
        @include('website.partials.seo-faq')
    @endunless
</x-website>
