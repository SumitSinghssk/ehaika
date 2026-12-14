<?php

use App\Models\Page;
use App\Models\User;
use App\Support\PageContent;
use App\Support\Sections;
use App\Support\SystemPages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function pagesAdmin(array $abilities = ['view', 'create', 'edit', 'delete']): User
{
    $role = Role::findOrCreate('pages-editor-'.implode('-', $abilities), 'web');
    foreach ($abilities as $ability) {
        $role->givePermissionTo(Permission::findOrCreate("admin.pages.{$ability}", 'web'));
    }

    return tap(User::factory()->create())->assignRole($role);
}

function systemPage(string $key): Page
{
    return Page::where('system_key', $key)->firstOrFail();
}

test('without page records the original static pages are shown', function () {
    $this->get('/')->assertOk()->assertSee('Trust, Test, and Evaluate', false);
    $this->get(route('about'))->assertOk()->assertSee(config('ethaika.about.title'));
});

test('installing creates one published record per built-in page, once', function () {
    SystemPages::install();
    SystemPages::install();

    expect(Page::whereNotNull('system_key')->pluck('slug', 'system_key')->all())->toBe([
        'home' => 'home', 'platform' => 'platform', 'features' => 'features', 'about' => 'about',
        'stories' => 'customer-stories', 'contact' => 'contact-us',
    ]);
});

test('built-in pages render from their editable sections', function (string $route, string $text) {
    SystemPages::install();

    $this->get(route($route))->assertOk()->assertSee($text, false);
})->with([
    ['home', 'Your LLM Gives Different Answers Every Time'],
    ['platform', 'The Hidden Enterprise Problem'],
    ['features', 'Multi-Framework Evaluation'],
    ['about', 'On a personal and professional note'],
    ['contact', 'Send us your message'],
]);

test('edits to a section appear on the site', function () {
    SystemPages::install();
    $page = systemPage('about');

    $page->update(['content' => str_replace(
        e(config('ethaika.about.note_title')),
        'Our promise to customers',
        $page->content,
    )]);

    $this->get(route('about'))->assertOk()->assertSee('Our promise to customers')->assertDontSee(config('ethaika.about.note_title'));
});

test('sections can be removed, reordered and mixed with builder blocks', function () {
    SystemPages::install();
    $page = systemPage('about');

    $page->update(['content' => implode("\n", [
        Sections::mount('cta', ['title' => 'Talk to us first']),
        '<div class="ps-text"><h2>Plain builder block</h2><p>Hello there.</p></div>',
        Sections::mount('page-hero', SystemPages::all()['about'] ? Sections::heroFor('about') : []),
    ])]);

    $html = $this->get(route('about'))->assertOk()->getContent();

    expect(strpos($html, 'Talk to us first'))->toBeLessThan(strpos($html, 'Plain builder block'))
        ->and(strpos($html, 'Plain builder block'))->toBeLessThan(strpos($html, config('ethaika.about.title')))
        ->and($html)->not->toContain(config('ethaika.about.note_title'));
});

test('turning a built-in page off falls back to the original page', function () {
    SystemPages::install();
    $page = systemPage('about');
    $page->update(['status' => 'inactive', 'content' => Sections::mount('cta', ['title' => 'Hidden draft'])]);

    $this->get(route('about'))->assertOk()->assertDontSee('Hidden draft')->assertSee(config('ethaika.about.note_title'));
});

test('a built-in page is not reachable at a second address', function () {
    SystemPages::install();

    $this->get('/home')->assertRedirect(route('home'));
    $this->get('/about')->assertOk();
});

test('section data is escaped and links are made safe', function () {
    $d = Sections::normalize('cta', ['title' => '<script>alert(1)</script>', 'url' => 'javascript:alert(1)']);
    $html = view('website.sections.cta', ['d' => $d, 'n' => 1, 'ctx' => []])->render();

    expect($html)->not->toContain('<script>alert(1)</script>')
        ->and($html)->toContain('&lt;script&gt;')
        ->and($html)->not->toContain('javascript:');
});

test('uploaded images survive a domain move', function () {
    expect(Sections::image('https://old-host.example/storage/uploads/2026/12/team.jpg'))->toBe(['storage', 'uploads/2026/12/team.jpg'])
        ->and(Sections::image('images/site/team-review.webp'))->toBe(['public', 'images/site/team-review.webp'])
        ->and(Sections::image('https://cdn.example.com/a.png'))->toBe([null, 'https://cdn.example.com/a.png']);
});

test('repeated sections get unique element ids', function () {
    $html = PageContent::renderDesigned(Sections::mount('screens').Sections::mount('screens'));

    expect(substr_count($html, 'id="vt-0"'))->toBe(1)
        ->and(substr_count($html, 'id="s2-vt-0"'))->toBe(1)
        ->and(substr_count($html, 'id="rt-title-2"'))->toBe(1);
});

test('built-in pages cannot be deleted, one by one or in bulk, and keep their address', function () {
    SystemPages::install();
    $admin = pagesAdmin(['view', 'edit', 'delete']);
    $page = systemPage('about');

    $this->actingAs($admin)->delete(route('admin.pages.destroy', $page))->assertSessionHas('error');
    $this->actingAs($admin)->post(route('admin.bulk', 'pages'), ['action' => 'delete', 'ids' => [$page->id]]);
    expect($page->fresh()->trashed())->toBeFalse();

    $this->actingAs($admin)->put(route('admin.pages.update', $page), [
        'title' => 'About us', 'slug' => 'something-else', 'content' => $page->content, 'status' => 'active',
    ])->assertSessionHasNoErrors();

    expect($page->fresh())->slug->toBe('about')->title->toBe('About us');
});

test('the builder preview renders a section for page editors only', function () {
    $this->actingAs(pagesAdmin(['view', 'edit']))
        ->post(route('admin.pages.section-preview'), ['key' => 'cta', 'data' => ['title' => 'Preview title']])
        ->assertOk()->assertSee('Preview title');

    $this->actingAs(pagesAdmin(['view']))
        ->post(route('admin.pages.section-preview'), ['key' => 'cta', 'data' => []])
        ->assertForbidden();

    $this->actingAs(pagesAdmin(['view', 'edit']))
        ->post(route('admin.pages.section-preview'), ['key' => 'nope'])
        ->assertNotFound();
});

test('every section renders with its default content', function (string $key) {
    view()->share('errors', new \Illuminate\Support\ViewErrorBag);
    $html = view(Sections::get($key)['view'], ['d' => Sections::normalize($key, []), 'n' => 1, 'ctx' => []])->render();

    expect(trim($html))->not->toBe('');
})->with(fn () => array_values(array_diff(array_keys(Sections::all()), ['stories-list'])));

test('a built-in page can be restored to its original design', function () {
    SystemPages::install();
    $page = systemPage('about');
    $page->update(['content' => Sections::mount('cta', ['title' => 'Edited'])]);

    $this->actingAs(pagesAdmin(['view', 'edit']))
        ->post(route('admin.pages.restore-original', $page))
        ->assertSessionHas('success');

    expect($page->fresh()->content)->toBe(SystemPages::defaultContent('about'));

    $custom = Page::create(['title' => 'Custom', 'slug' => 'custom', 'content' => '<p>x</p>', 'status' => 'active']);
    $this->actingAs(pagesAdmin(['view', 'edit']))->post(route('admin.pages.restore-original', $custom))->assertNotFound();
});

test('the location & contact block shows the details and map from Settings', function () {
    \App\Models\Setting::updateOrCreate(['key' => 'basic_settings'], ['value' => [
        'emails' => ['hello@example.test'],
        'phones' => ['+64 22 637 4655'],
        'addresses' => [['label' => 'Head office', 'text' => '29 B Monowai Road, Wellington', 'map_iframe' => '<iframe src="https://www.google.com/maps?q=Wellington&output=embed"></iframe>']],
    ]]);
    \App\Helpers\Settings::flush();

    $with = PageContent::render('<div class="ps-contactinfo ps-contactinfo--cards"><div class="ps-contactinfo-mount" data-show="email,phone,address,map"></div></div>');
    expect($with)->toContain('hello@example.test')->toContain('Head office')->toContain('ps-contact-map')
        ->toContain('https://www.google.com/maps?q=Wellington&amp;output=embed')->toContain('loading="lazy"');

    $without = PageContent::render('<div class="ps-contactinfo ps-contactinfo--cards"><div class="ps-contactinfo-mount" data-show="email,phone"></div></div>');
    expect($without)->toContain('hello@example.test')->not->toContain('ps-contact-map');
});

test('links to uploads on an old domain or folder point at this site when the file exists here', function () {
    \Illuminate\Support\Facades\Storage::fake('public');
    \Illuminate\Support\Facades\Storage::disk('public')->put('uploads/team.jpg', 'x');

    $html = PageContent::localizeStorageUrls('<img src="https://temp-host.example/storage/uploads/team.jpg?v=2"><img src="https://cdn.example.com/storage/uploads/gone.jpg">');

    expect($html)->toContain('src="'.asset('storage/uploads/team.jpg').'?v=2"')
        ->toContain('https://cdn.example.com/storage/uploads/gone.jpg');
});
