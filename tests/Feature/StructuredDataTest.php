<?php

use App\Enums\CommonStatusEnum;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Seo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

/**
 * Every JSON-LD block on a page, decoded. Fails the test if any block is not valid JSON
 * or lacks the schema.org @context (Blade once turned "@context" into PHP code).
 *
 * @return array<int, array> All nodes, with @graph blocks flattened.
 */
function structuredData(string $html): array
{
    preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $m);
    expect($m[1])->not->toBeEmpty();

    $nodes = [];
    foreach ($m[1] as $block) {
        $data = json_decode($block, true);
        expect(json_last_error())->toBe(JSON_ERROR_NONE, 'A JSON-LD block is not valid JSON')
            ->and($data['@context'] ?? null)->toBe('https://schema.org');
        array_push($nodes, ...($data['@graph'] ?? [$data]));
    }

    return $nodes;
}

function nodeOfType(array $nodes, string $type): ?array
{
    return collect($nodes)->firstWhere('@type', $type);
}

test('the home page structured data is valid and has no ineligible SoftwareApplication', function () {
    $nodes = structuredData($this->get('/')->assertOk()->getContent());

    expect(nodeOfType($nodes, 'Organization'))->not->toBeNull()
        ->and(nodeOfType($nodes, 'FAQPage')['mainEntity'])->not->toBeEmpty()
        ->and(nodeOfType($nodes, 'VideoObject'))->toHaveKeys(['name', 'description', 'thumbnailUrl', 'uploadDate', 'contentUrl'])
        ->and(nodeOfType($nodes, 'SoftwareApplication'))->toBeNull();
});

test('a blog post has a complete BlogPosting and a FAQPage from its SEO FAQs', function () {
    $post = Blog::create([
        'user_id' => User::factory()->create()->id,
        'title' => 'Schema post',
        'slug' => 'schema-post',
        'excerpt' => 'Summary.',
        'content' => '<p>One two three.</p>',
        'status' => CommonStatusEnum::ACTIVE->value,
        'published_at' => now()->subDay(),
    ]);
    Seo::where('slug', 'schema-post')->update(['faqs' => json_encode([['question' => 'Why?', 'answer' => 'Because.']])]);
    Cache::forget('seo_all');

    $nodes = structuredData($this->get('/blog/schema-post')->assertOk()->getContent());
    $article = nodeOfType($nodes, 'BlogPosting');

    expect($article)->toHaveKeys(['headline', 'datePublished', 'dateModified', 'author', 'publisher', 'mainEntityOfPage'])
        ->and($article['author']['name'])->toBe('Ethaika')
        ->and($article['mainEntityOfPage']['@id'])->toBe($post->url())
        // No featured image: the key is left out rather than sent as null.
        ->and($article)->not->toHaveKey('image')
        ->and(nodeOfType($nodes, 'FAQPage')['mainEntity'][0])->toBe([
            '@type' => 'Question',
            'name' => 'Why?',
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Because.'],
        ]);
});

test('a page with SEO FAQs has exactly one valid FAQPage', function () {
    Page::create(['title' => 'Help', 'slug' => 'help', 'content' => '<p>Help text.</p>', 'status' => CommonStatusEnum::ACTIVE->value]);
    Seo::where('slug', 'help')->update(['faqs' => json_encode([['question' => 'Where?', 'answer' => 'Here.']])]);
    Cache::forget('seo_all');

    $nodes = structuredData($this->get('/help')->assertOk()->getContent());

    expect(collect($nodes)->where('@type', 'FAQPage'))->toHaveCount(1)
        ->and(nodeOfType($nodes, 'BreadcrumbList'))->not->toBeNull();
});
