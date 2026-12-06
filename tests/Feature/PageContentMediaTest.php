<?php

use App\Enums\CommonStatusEnum;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Support\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function mediaGallery(string $status = 'active'): Gallery
{
    $gallery = Gallery::create(['title' => 'Launch day', 'slug' => 'launch-day', 'status' => $status]);
    GalleryItem::create(['gallery_id' => $gallery->id, 'type' => GalleryItem::IMAGE, 'path' => 'gallery/1/stage.webp', 'title' => 'On stage', 'caption' => 'Opening talk', 'sort_order' => 1]);
    GalleryItem::create(['gallery_id' => $gallery->id, 'type' => GalleryItem::YOUTUBE, 'youtube_id' => 'dQw4w9WgXcQ', 'title' => 'Recap <b>video</b>', 'sort_order' => 2]);

    return $gallery;
}

function galleryBlock(string $id, int $limit = 0, int $captions = 1, int $lightbox = 1): string
{
    return '<div class="ps-gallery"><h2 class="ps-heading">Photos</h2>'
        ."<div class=\"ps-gallery-grid\" data-gallery-items=\"{$id}\" data-limit=\"{$limit}\" data-captions=\"{$captions}\" data-lightbox=\"{$lightbox}\"></div></div>";
}

it('fills a gallery block with the gallery items at render time', function () {
    $gallery = mediaGallery();

    $html = PageContent::render(galleryBlock((string) $gallery->id));

    expect($html)
        ->toContain('gallery/1/stage.webp')
        ->toContain('data-kind="image"')
        ->toContain('data-kind="youtube"')
        ->toContain('https://www.youtube.com/watch?v=dQw4w9WgXcQ')
        ->toContain('<figcaption class="ps-gallery-caption">Opening talk</figcaption>')
        ->toContain('Recap &lt;b&gt;video&lt;/b&gt;')
        ->not->toContain('<b>video</b>')
        ->not->toContain('ps-gallery-empty');
});

it('respects the limit, captions and viewer settings', function () {
    $gallery = mediaGallery();

    $html = PageContent::render(galleryBlock((string) $gallery->id, limit: 1, captions: 0, lightbox: 0));

    expect($html)
        ->toContain('stage.webp')
        ->not->toContain('dQw4w9WgXcQ')
        ->not->toContain('ps-gallery-caption')
        ->not->toContain('data-src=');
});

it('hides the block when the gallery is missing, inactive or empty', function (string $status) {
    $gallery = mediaGallery($status);

    expect(PageContent::render(galleryBlock((string) $gallery->id)))->toContain('ps-gallery-empty')
        ->and(PageContent::render(galleryBlock('999999')))->toContain('ps-gallery-empty')
        ->and(PageContent::render(galleryBlock('')))->toContain('ps-gallery-empty');
})->with([CommonStatusEnum::INACTIVE->value]);

it('shows a logo name when its image is still the placeholder', function () {
    $placeholder = url('images/placeholder.svg');
    $html = PageContent::render(
        '<div class="ps-logos ps-logos--grid"><div class="ps-logo-grid">'
        ."<div class=\"ps-logo\" data-name=\"Acme\"><img src=\"{$placeholder}\" alt=\"Acme\" /></div>"
        ."<div class=\"ps-logo\" data-name=\"Globe\"><a href=\"https://globe.test\" target=\"_blank\" rel=\"noopener\"><img src=\"{$placeholder}\" alt=\"Globe\" /></a></div>"
        .'</div></div>',
    );

    expect($html)
        ->not->toContain('placeholder.svg')
        ->toContain('<span class="ps-logo-name">Acme</span>')
        ->toContain('<a href="https://globe.test" target="_blank" rel="noopener"><span class="ps-logo-name">Globe</span></a>');
});
