<?php

use App\Enums\CommonStatusEnum;
use App\Models\Page;
use App\Support\ResponsiveImage;
use App\Support\Sections;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function positionPage(string $content): void
{
    Page::create([
        'title' => 'Photos',
        'slug' => 'photos',
        'content' => $content,
        'status' => CommonStatusEnum::ACTIVE->value,
        'published_at' => now()->subDay(),
    ]);
}

it('keeps the chosen position of a card photo on the website', function () {
    $style = 'object-position:50% 12.5%;transform:scale(1.2);transform-origin:50% 12.5%';
    positionPage('<div class="ps-features"><div class="ps-grid ps-cols-2"><div class="ps-feature">'
        .'<img src="'.asset('images/site/team-review.webp').'" alt="Person" style="'.$style.'" /><p class="ps-feature-title">Person</p></div></div></div>');

    $this->get('/photos')->assertOk()->assertSee($style, false);
});

it('shows a designed section photo at the chosen position without changing its address', function () {
    positionPage(Sections::mount('photo-pair', array_replace(Sections::defaults('photo-pair'), [
        'image1' => 'images/site/team-review.webp#pos=30,12.5',
    ])));

    $html = $this->get('/photos')->assertOk()->getContent();

    expect($html)->toContain('object-position:30% 12.5%')
        ->and(substr_count($html, 'object-position:'))->toBe(1)
        ->and($html)->not->toContain('#pos=');
});

it('reads the image and its position apart', function () {
    expect(Sections::image('images/site/a.webp#pos=30,12.5'))->toBe(['public', 'images/site/a.webp'])
        ->and(Sections::image('https://old.test/storage/pages/a.webp#pos=0,100'))->toBe(['storage', 'pages/a.webp'])
        ->and(Sections::image('https://cdn.test/a.webp#pos=1,2'))->toBe([null, 'https://cdn.test/a.webp'])
        ->and(Sections::imagePosition('a.webp'))->toBeNull()
        ->and(Sections::imagePosition('a.webp#pos=300,20'))->toBe('object-position:100% 20%')
        ->and(Sections::imagePosition('a.webp#pos=1,2;color:red'))->toBeNull();
});

it('still makes phone-size copies of positioned section photos', function () {
    $html = Sections::mount('photo-pair', ['image1' => 'images/site/team-review.webp#pos=30,20']);

    expect(ResponsiveImage::imagesIn($html))->toContain(['public', 'images/site/team-review.webp']);
});

it('tags cards for dragging in the builder preview and never on the website', function (string $key) {
    view()->share('errors', new \Illuminate\Support\ViewErrorBag);
    $render = fn () => view(Sections::get($key)['view'], ['d' => Sections::normalize($key, []), 'n' => 1, 'ctx' => []])->render();

    $preview = Sections::preview($render);
    $public = $render();

    expect($public)->not->toContain('data-ps-item')->not->toContain('data-ps-photo');

    // Every list the section shows as cards is tagged once per item, in order.
    foreach (Sections::get($key)['fields'] as $field) {
        if ($field['type'] !== 'list' || $field['key'] === 'groups') {
            continue;
        }
        $count = count(Sections::defaults($key)[$field['key']] ?? []);
        preg_match_all('~data-ps-item="'.$field['key'].':(\d+)"~', $preview, $m);
        expect(collect($m[1])->map(fn ($i) => (int) $i)->sort()->values()->all())->toBe($count ? range(0, $count - 1) : []);
    }
})->with(fn () => ['cta', 'faq', 'home-why', 'screens', 'integrations', 'home-features', 'values', 'tile-grid', 'questions', 'check-cards', 'bordered-tiles', 'sticky-list', 'capability-tabs', 'split-pillars', 'accent-cards', 'stats-compare', 'vision', 'features-intro', 'feature-cards', 'photo-pair', 'contact-panel']);
