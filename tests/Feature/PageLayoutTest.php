<?php

use App\Enums\CommonStatusEnum;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Seo;
use App\Models\User;
use App\Support\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

const LAYOUT_HTML = '<div class="ps-intro">
<p class="ps-eyebrow">Platform</p>
<h2>Decision Intelligence</h2>
<p class="ps-lead">Choose the best AI.</p>
</div>

<div class="ps-wide">
<img src="http://localhost/images/placeholder.svg" alt="" />
</div>

<div class="ps-banner" style="background-color:#f6f7fb;">
<div class="ps-media"><img src="http://localhost/images/placeholder.svg" alt="" /></div>
<div class="ps-copy">
<h2>How it works</h2>
</div>
</div>

<div class="ps-cta" style="background-color:#eef3ff;">
<h2>Book a layout demo</h2>
<p class="ps-actions"><a class="ps-btn" href="/contact-us">Book Your Demo</a></p>
</div>';

function layoutPage(array $attributes = []): Page
{
    return Page::create([
        'title' => 'Decision Intelligence',
        'slug' => 'decision-intelligence',
        'content' => LAYOUT_HTML,
        'status' => CommonStatusEnum::ACTIVE->value,
        'published_at' => now()->subMinute(),
        ...$attributes,
    ]);
}

function seoFaqs(string $slug): void
{
    // Saving a page or post already created its default SEO record, so add the FAQs to it.
    Seo::updateOrCreate(['slug' => $slug], [
        'page' => 'Test',
        'faqs' => [
            ['question' => 'Does it need code changes?', 'answer' => 'No, it connects through config.'],
            ['question' => '', 'answer' => 'Skipped: no question.'],
        ],
    ]);
    Cache::forget('seo_all');
}

test('a layout page uses its intro headline as the only h1', function () {
    layoutPage();

    $html = $this->get('/decision-intelligence')->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<h1 id="page-title">Decision Intelligence</h1>');
});

test('placeholder images left in a layout are not published', function () {
    layoutPage();

    $html = $this->get('/decision-intelligence')->assertOk()->getContent();

    expect($html)->not->toContain('placeholder.svg')
        ->and($html)->not->toContain('class="ps-wide')
        ->and($html)->not->toContain('class="ps-media"')
        ->and($html)->toContain('How it works');
});

test('a page with no publish date is live, as the form promises', function () {
    layoutPage(['published_at' => null]);

    $this->get('/decision-intelligence')->assertOk();
});

test('a page with a future publish date stays hidden', function () {
    layoutPage(['published_at' => now()->addDay()]);

    $this->get('/decision-intelligence')->assertNotFound();
});

test('SEO FAQs are shown on a page with FAQPage data, before the layout closing call to action', function () {
    layoutPage();
    seoFaqs('decision-intelligence');

    $html = $this->get('/decision-intelligence')->assertOk()->getContent();

    expect($html)->toContain('Does it need code changes?')
        ->and($html)->toContain('"@type":"FAQPage"')
        ->and($html)->not->toContain('Skipped: no question.')
        ->and(strpos($html, 'Does it need code changes?'))->toBeLessThan(strpos($html, 'Book a layout demo'))
        // The layout has its own call to action, so the site's default one is not added as well.
        ->and($html)->not->toContain(config('ethaika.platform.cta.title'));
});

test('a page without SEO FAQs shows no FAQ section', function () {
    layoutPage();

    $html = $this->get('/decision-intelligence')->assertOk()->getContent();

    expect($html)->not->toContain('id="faq"')->and($html)->not->toContain('FAQPage');
});

test('SEO FAQs are shown on blog posts', function () {
    Blog::create([
        'user_id' => User::factory()->create()->id,
        'title' => 'Layout post',
        'slug' => 'layout-post',
        'content' => '<div class="ps-text"><p>Hello.</p></div>',
        'status' => CommonStatusEnum::ACTIVE->value,
        'published_at' => now()->subMinute(),
    ]);
    seoFaqs('layout-post');

    $html = $this->get('/blog/layout-post')->assertOk()->getContent();

    expect($html)->toContain('Does it need code changes?')->and($html)->toContain('"@type":"FAQPage"');
});

test('plain text pages keep the narrow reading layout and the site call to action', function () {
    layoutPage(['content' => '<h2>Plain</h2><p>Text only.</p>']);

    $html = $this->get('/decision-intelligence')->assertOk()->getContent();

    expect($html)->toContain('prose-eth')
        ->and($html)->toContain(config('ethaika.platform.cta.title'));
});

test('the closing call to action is split off only when it ends the content', function () {
    [$body, $cta] = PageContent::splitClosingCta(LAYOUT_HTML);
    expect($cta)->toStartWith('<div class="ps-cta')->and($body)->not->toContain('ps-cta');

    [$body, $cta] = PageContent::splitClosingCta('<div class="ps-cta"><h2>A</h2></div><div class="ps-text"><p>B</p></div>');
    expect($cta)->toBeNull();
});
