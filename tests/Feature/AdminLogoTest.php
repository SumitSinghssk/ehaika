<?php

use App\Helpers\Settings;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function brandLogos(?string $light, ?string $dark): void
{
    Setting::updateOrCreate(['key' => 'basic_settings'], ['value' => ['app_name' => 'Ethaika', 'logo' => ['light' => $light, 'dark' => $dark]]]);
    Settings::flush();
    Settings::forgetMemo();
}

it('shows the dark logo in dark mode and the light logo otherwise', function () {
    brandLogos('settings/logos/light.png', 'settings/logos/dark.png');

    expect($this->get(route('admin.login'))->assertOk()->getContent())
        ->toMatch('~class="contents dark:hidden">\s*<img src="[^"]*light\.png~')
        ->toMatch('~class="hidden dark:contents">\s*<img src="[^"]*dark\.png~');
});

it('uses the light logo in both modes when there is no dark logo', function () {
    brandLogos('settings/logos/light.png', null);

    $this->get(route('admin.login'))->assertOk()->assertSee('light.png')->assertDontSee('dark:contents', false);
});

it('falls back to the initial without any logo', function () {
    brandLogos(null, null);

    expect($this->get(route('admin.login'))->assertOk()->getContent())->toMatch('~bg-blue-600[^>]*>\s*E\s*</span>~');
});
