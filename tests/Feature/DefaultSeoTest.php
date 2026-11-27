<?php

use App\Enums\CommonStatusEnum;
use App\Helpers\Settings;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Seo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    Storage::disk('public')->put('blogs/cover.webp', 'cover');
    Storage::disk('public')->put('blogs/other.webp', 'other');
});

function seoPost(array $attributes = []): Blog
{
    return Blog::create([
        'user_id' => User::factory()->create()->id,
        'title' => 'LLM-as-Judge at scale',
        'slug' => 'llm-as-judge',
        'excerpt' => 'How to evaluate thousands of AI responses a day.',
        'content' => '<p>Body text.</p>',
        'featured_image' => 'blogs/cover.webp',
        'status' => CommonStatusEnum::ACTIVE->value,
        'published_at' => now()->subMinute(),
        ...$attributes,
    ]);
}

function seoFor(string $slug): ?Seo
{
    return Seo::where('slug', $slug)->first();
}

test('a new post gets SEO from its title, excerpt and featured image', function () {
    seoPost();

    $seo = seoFor('llm-as-judge');

    expect($seo->meta_title)->toBe('LLM-as-Judge at scale · '.Settings::appName())
        ->and($seo->meta_description)->toBe('How to evaluate thousands of AI responses a day.')
        ->and($seo->page)->toBe('LLM-as-Judge at scale')
        ->and($seo->index)->toBeTrue()
        ->and($seo->og_image)->toStartWith('seo/auto/blog-');

    // A copy, so editing or deleting the SEO image never touches the post's own image.
    Storage::disk('public')->assertExists($seo->og_image);
    expect($seo->og_image)->not->toBe('blogs/cover.webp');
});

test('a post without an excerpt uses the start of its text', function () {
    seoPost(['excerpt' => null, 'content' => '<h2>Heading</h2><p>Opening paragraph of the post.</p>']);

    expect(seoFor('llm-as-judge')->meta_description)->toBe('Opening paragraph of the post.');
});

test('SEO follows the post while it holds the automatic values', function () {
    $post = seoPost();
    $firstImage = seoFor('llm-as-judge')->og_image;

    $post->update(['title' => 'A better title', 'excerpt' => 'A better summary.', 'featured_image' => 'blogs/other.webp']);
    $seo = seoFor('llm-as-judge');

    expect($seo->meta_title)->toBe('A better title · '.Settings::appName())
        ->and($seo->meta_description)->toBe('A better summary.')
        ->and($seo->og_image)->not->toBe($firstImage);
    Storage::disk('public')->assertMissing($firstImage);
});

test('fields an editor changed in SEO are never overwritten', function () {
    $post = seoPost();
    seoFor('llm-as-judge')->update(['meta_title' => 'Hand-written title', 'og_image' => 'seo/uploaded.webp']);

    $post->update(['title' => 'Renamed', 'excerpt' => 'New summary.', 'featured_image' => 'blogs/other.webp']);
    $seo = seoFor('llm-as-judge');

    expect($seo->meta_title)->toBe('Hand-written title')
        ->and($seo->og_image)->toBe('seo/uploaded.webp')
        // Untouched fields still follow the post.
        ->and($seo->meta_description)->toBe('New summary.');
});

test('the SEO record moves with the slug', function () {
    $post = seoPost();
    seoFor('llm-as-judge')->update(['meta_title' => 'Kept title']);

    $post->update(['slug' => 'llm-as-judge-guide']);

    expect(seoFor('llm-as-judge'))->toBeNull()
        ->and(seoFor('llm-as-judge-guide')->meta_title)->toBe('Kept title');
});

test('removing the featured image removes the automatic share image', function () {
    $post = seoPost();
    $image = seoFor('llm-as-judge')->og_image;

    $post->update(['featured_image' => null]);

    expect(seoFor('llm-as-judge')->og_image)->toBeNull();
    Storage::disk('public')->assertMissing($image);
});

test('a page gets SEO from its title, opening text and banner image', function () {
    Page::create([
        'title' => 'Privacy Policy',
        'slug' => 'privacy-policy',
        'content' => '<p>This policy explains how Ethaika handles data.</p>',
        'featured_image' => 'blogs/cover.webp',
        'status' => CommonStatusEnum::ACTIVE->value,
    ]);

    $seo = seoFor('privacy-policy');

    expect($seo->meta_title)->toBe('Privacy Policy · '.Settings::appName())
        ->and($seo->meta_description)->toBe('This policy explains how Ethaika handles data.')
        ->and($seo->og_image)->toStartWith('seo/auto/page-');
});

test('trashing keeps the SEO; deleting for good removes it and its image', function () {
    $post = seoPost();
    $image = seoFor('llm-as-judge')->og_image;

    $post->delete();
    expect(seoFor('llm-as-judge'))->not->toBeNull();

    $post->restore();
    expect(seoFor('llm-as-judge'))->not->toBeNull();

    $post->forceDelete();
    expect(seoFor('llm-as-judge'))->toBeNull();
    Storage::disk('public')->assertMissing($image);
});

test('a blog post page uses its SEO record', function () {
    seoPost();
    seoFor('llm-as-judge')->update(['meta_description' => 'Custom description for search.']);
    Cache::forget('seo_all');

    $this->get('/blog/llm-as-judge')
        ->assertOk()
        ->assertSee('<meta name="description" content="Custom description for search." />', false)
        ->assertSee('seo/auto/blog-', false);
});
