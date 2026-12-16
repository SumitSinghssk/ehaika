<?php

use App\Helpers\Settings;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

function websiteSettings(array $value): void
{
    Setting::updateOrCreate(['key' => 'basic_settings'], ['value' => ['app_name' => 'Ethaika'] + $value]);
    Settings::flush();
    Settings::forgetMemo();
}

it('starts light unless the admin picked another theme', function (?string $saved, string $expected) {
    websiteSettings($saved === null ? [] : ['website_theme' => $saved]);

    $html = $this->get('/')->assertOk()->getContent();

    expect(Settings::websiteTheme())->toBe($expected)
        ->and($html)->toContain("const fallback = '{$expected}'")
        ->and($html)->toContain('data-theme-toggle')
        // The theme is set before the stylesheet, so a dark page never flashes white.
        ->and(strpos($html, 'theme-dark'))->toBeLessThan(strpos($html, 'rel="stylesheet"') ?: PHP_INT_MAX);
})->with([[null, 'light'], ['dark', 'dark'], ['system', 'system'], ['purple', 'light']]);

it('saves the website theme from Branding', function () {
    $user = User::factory()->create();
    foreach (['view', 'edit', 'update'] as $ability) {
        $user->givePermissionTo(Permission::findOrCreate("admin.settings.basic-details.{$ability}", 'web'));
    }

    $this->actingAs($user)->post(route('admin.settings.basic.update'), ['app_name' => 'Ethaika', 'website_theme' => 'dark'])->assertSessionHasNoErrors();
    Settings::forgetMemo();
    expect(Settings::websiteTheme())->toBe('dark');

    $this->actingAs($user)->post(route('admin.settings.basic.update'), ['app_name' => 'Ethaika', 'website_theme' => 'pink'])->assertSessionHasErrors('website_theme');
});

it('shows the right logo in each theme', function (?string $light, ?string $dark, array $has, array $not) {
    websiteSettings(['logo' => ['light' => $light, 'dark' => $dark]]);
    $html = Blade::render('<x-website.logo alt="Ethaika" class="h-8" />');

    foreach ($has as $text) {
        expect($html)->toContain($text);
    }
    foreach ($not as $text) {
        expect($html)->not->toContain($text);
    }
})->with([
    'both uploaded' => ['settings/logos/l.png', 'settings/logos/d.png', ['l.png', 'd.png', 'only-light', 'only-dark'], ['logo-plate', 'brightness-0']],
    'only light uploaded' => ['settings/logos/l.png', null, ['l.png', 'logo-plate'], ['only-dark', 'brightness-0']],
    'none uploaded' => [null, null, ['ethaika-logo.webp', 'brightness-0'], ['only-dark', 'logo-plate']],
]);
