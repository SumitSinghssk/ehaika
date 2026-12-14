<?php

/*
 * Opens every admin screen (GET route) as different users:
 *  - a super admin must never hit a server error or a "forbidden" page,
 *  - a signed-in user without permissions must be refused everywhere except
 *    their own account screens,
 *  - a user holding only one module's permissions sees that module and nothing else.
 */

use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Enquiry;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Seo;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\SystemPages;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route as RouteDef;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->withoutDefer();
    $this->seed(RolePermissionSeeder::class);
    SystemPages::install();

    $author = User::factory()->create(['name' => 'Author']);
    $this->records = [
        'blog' => Blog::create(['title' => 'Hello world', 'slug' => 'hello-world', 'content' => '<p>Hi</p>', 'status' => 'active', 'user_id' => $author->id]),
        'blog_category' => BlogCategory::create(['name' => 'News', 'slug' => 'news', 'status' => 'active']),
        'page' => Page::create(['title' => 'Privacy', 'slug' => 'privacy', 'content' => '<p>Private</p>', 'status' => 'active']),
        'enquiry' => Enquiry::factory()->create(),
        'testimonial' => Testimonial::create(['name' => 'Asha', 'quote' => 'Great.', 'status' => 'active']),
        'gallery' => Gallery::create(['title' => 'Office', 'slug' => 'office', 'status' => 'active']),
        'redirect' => Redirect::create(['source_path' => '/old', 'target_url' => '/new', 'status_code' => 301, 'status' => 'active']),
        'seo' => Seo::firstOrCreate(['slug' => 'privacy'], ['page' => 'Privacy', 'meta_title' => 'Privacy']),
        'user' => $author,
        'activityLog' => rescue(fn () => ActivityLog::query()->first(), null, false),
        'key' => 'header',
        'type' => 'blogs',
    ];
});

/** Admin GET routes we can open directly, with parameters filled from the records above. */
function crawlableRoutes(array $records): array
{
    $skip = [
        'admin.login', 'admin.password.request', 'admin.password.reset', 'admin.two-factor.challenge',
        'admin.backups.download', 'admin.settings.download-db', 'admin.gallery-media.stream',
        'admin.media-library.show', 'admin.media-library.thumb', 'admin.media-library.versions.preview',
        'admin.transfer.imports.show', 'admin.notifications.view', 'admin.settings.logs.show',
        'admin.settings.clear-cache', // changes things; covered separately
    ];

    return collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RouteDef $r) => in_array('GET', $r->methods()) && str_starts_with($r->uri(), 'admin') && $r->getName() && ! in_array($r->getName(), $skip, true))
        ->mapWithKeys(function (RouteDef $r) use ($records) {
            $params = [];
            foreach ($r->parameterNames() as $name) {
                $key = \Illuminate\Support\Str::camel($name);
                $value = $records[$name] ?? $records[$key] ?? $records[\Illuminate\Support\Str::snake($name)] ?? null;
                if ($value === null) {
                    return [];
                }
                $params[$name] = is_object($value) ? $value->getRouteKey() : $value;
            }

            return [$r->getName() => route($r->getName(), $params)];
        })
        ->all();
}

test('a super admin can open every admin screen without errors', function () {
    $admin = tap(User::factory()->create())->assignRole('super admin');
    $failures = [];

    foreach (crawlableRoutes($this->records) as $name => $url) {
        $status = $this->actingAs($admin)->get($url)->baseResponse->getStatusCode();
        if ($status >= 400 && ! ($name === 'admin.settings.logs.index' && $status === 404)) {
            $failures[] = "{$name} → {$status}";
        }
    }

    expect($failures)->toBe([]);
});

test('a signed-in user without permissions is refused everywhere but their own account', function () {
    $nobody = User::factory()->create();
    $own = ['admin.profile.edit', 'admin.two-factor.show', 'admin.session.csrf', 'admin.notifications.list', 'admin.search', 'admin.dashboard'];
    $leaks = [];

    foreach (crawlableRoutes($this->records) as $name => $url) {
        if (in_array($name, $own, true)) {
            continue;
        }
        $status = $this->actingAs($nobody)->get($url)->baseResponse->getStatusCode();
        if ($status < 300) {
            $leaks[] = "{$name} → {$status}";
        }
    }

    expect($leaks)->toBe([]);
});

test('a module permission opens only that module', function (string $module, string $index) {
    $role = Role::findOrCreate("only-{$module}", 'web');
    $role->givePermissionTo(Permission::where('name', 'like', "admin.{$module}.%")->get());
    $user = tap(User::factory()->create())->assignRole($role);

    expect($this->actingAs($user)->get(route($index))->baseResponse->getStatusCode())->toBeLessThan(400);

    $others = collect(crawlableRoutes($this->records))
        ->filter(fn ($url, $name) => str_ends_with($name, '.index') && $name !== $index && ! str_starts_with($name, "admin.{$module}"))
        ->reject(fn ($url, $name) => in_array($name, ['admin.notifications.index'], true));

    $leaks = $others->filter(fn ($url) => $this->actingAs($user)->get($url)->baseResponse->getStatusCode() < 300)->keys()->all();

    expect($leaks)->toBe([]);
})->with([
    ['blogs', 'admin.blogs.index'],
    ['blog-categories', 'admin.blog-categories.index'],
    ['pages', 'admin.pages.index'],
    ['testimonials', 'admin.testimonials.index'],
    ['enquiries', 'admin.enquiries.index'],
    ['galleries', 'admin.galleries.index'],
    ['media', 'admin.media-library.index'],
    ['redirects', 'admin.redirects.index'],
    ['seo', 'admin.seo.index'],
    ['menus', 'admin.menus.index'],
    ['users', 'admin.users.index'],
    ['roles', 'admin.roles.index'],
    ['activity-logs', 'admin.activity-logs.index'],
    ['backups', 'admin.backups.index'],
    ['trash', 'admin.trash.index'],
    ['system-health', 'admin.system-health.index'],
    ['not-found', 'admin.not-found.index'],
]);
