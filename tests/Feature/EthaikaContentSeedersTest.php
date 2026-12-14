<?php

use App\Models\Page;
use App\Support\Sections;
use App\Support\SystemPages;
use Database\Seeders\EthaikaLegalPagesSeeder;
use Database\Seeders\EthaikaPageContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function homeWithHero(string $text): Page
{
    SystemPages::install();
    $page = Page::where('system_key', 'home')->firstOrFail();
    $data = Sections::defaults('home-hero');
    $data['text'] = $text;
    $page->content = Sections::mount('home-hero', $data)."\n".Sections::mount('integrations', [
        'groups' => [['label' => 'Your team’s tools', 'more' => ''], ['label' => 'AI model providers', 'more' => 'OpenAI & Azure AI Foundry']],
        'logos' => [['group' => 'Your team’s tools', 'name' => 'Jira', 'image' => 'images/site/logos/jira-icon.png', 'invert' => false, 'crop' => false]],
    ] + Sections::defaults('integrations'));
    $page->saveQuietly();

    return $page;
}

test('built-in pages get the ethaika.com wording back', function () {
    $page = homeWithHero('Ethaika runs realistic load simulations against any AI agent’s endpoint, then automatically evaluates and scores every response for correctness, hallucination, groundedness, and security using LLM-as-a-Judge.');

    $this->seed(EthaikaPageContentSeeder::class);

    $content = $page->fresh()->content;
    expect($content)->toContain('against any AI agents endpoint, then automatically evaluates/scores every response')
        ->not->toContain('AI model providers')
        ->not->toContain('OpenAI &amp; Azure AI Foundry');

    preg_match('/data-section="integrations" data-props="([^"]*)"/', $content, $m);
    $logos = Sections::decode($m[1]);
    expect($logos['groups'])->toBe([['label' => 'Integrations', 'more' => '']])
        ->and($logos['logos'][0]['group'])->toBe('Integrations')
        ->and($logos['logos'][0]['name'])->toBe('Jira');
});

test('text an admin changed is left alone', function () {
    $page = homeWithHero('Our own hero text.');
    $before = $page->content;

    $this->seed(EthaikaPageContentSeeder::class);

    expect($page->fresh()->content)->toContain('Our own hero text.')
        ->and(str_contains($before, 'Our own hero text.'))->toBeTrue();
});

test('legal pages use the ethaika.com text and keep text an admin wrote', function () {
    Page::create(['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => '<p>Our own policy.</p>', 'status' => \App\Enums\CommonStatusEnum::ACTIVE->value]);
    Page::create(['title' => 'Terms of Service', 'slug' => 'terms-of-service', 'content' => '<p>These Terms of Service govern your use of the Ethaika website at ethaika.com.</p>', 'status' => \App\Enums\CommonStatusEnum::ACTIVE->value]);

    $this->seed(EthaikaLegalPagesSeeder::class);

    expect(Page::where('slug', 'privacy-policy')->value('content'))->toBe('<p>Our own policy.</p>');
    $terms = Page::where('slug', 'terms-of-service')->first();
    expect($terms->title)->toBe('Terms and Conditions')
        ->and($terms->content)->toContain('End-User License Agreement and Commercial Terms');
});
