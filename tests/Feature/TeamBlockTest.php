<?php

use App\Enums\CommonStatusEnum;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/** The HTML the page builder saves for a Team block (see renderInner 'team' in content-blocks.js). */
function teamBlockHtml(): string
{
    return '<div class="ps-team">'
        .'<h2 class="ps-heading">Core team</h2>'
        .'<div class="ps-grid ps-cols-2 ps-team-grid">'
        .'<div class="ps-member"><h3 class="ps-member-name">Sanchit Chaudhary</h3><p class="ps-member-role">Founder</p>'
        .'<div class="ps-member-bio"><p>Builds AI evaluation tools.</p></div>'
        .'<p class="ps-member-links"><a class="ps-member-link" href="https://www.linkedin.com/in/example" target="_blank" rel="noopener" aria-label="Sanchit Chaudhary on LinkedIn">LinkedIn</a></p></div>'
        .'<div class="ps-member"><h3 class="ps-member-name">Deep Pandey</h3><p class="ps-member-role">Technical Architect</p></div>'
        .'</div></div>';
}

it('shows a team block on a page in the order it was saved', function () {
    Page::create([
        'title' => 'Our team',
        'slug' => 'our-team',
        'content' => teamBlockHtml(),
        'status' => CommonStatusEnum::ACTIVE->value,
        'published_at' => now()->subDay(),
    ]);

    $this->get('/our-team')
        ->assertOk()
        ->assertSeeInOrder(['Core team', 'Sanchit Chaudhary', 'Founder', 'Deep Pandey', 'Technical Architect'])
        ->assertSee('aria-label="Sanchit Chaudhary on LinkedIn"', false)
        ->assertDontSee('data-ps-i', false);
});
