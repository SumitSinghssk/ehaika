<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        // With a cached config, phpunit.xml's testing settings are ignored and the tests
        // would run (and wipe tables) on the real database. Refuse instead.
        if (is_file(dirname(__DIR__).'/bootstrap/cache/config.php')) {
            throw new \RuntimeException('The config is cached. Run "php artisan config:clear" before running the tests, otherwise they would use the real database.');
        }

        parent::setUp();

        \App\Helpers\Settings::forgetMemo();
    }
}
