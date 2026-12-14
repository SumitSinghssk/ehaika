<?php

use Database\Seeders\EthaikaPageContentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/*
 * Runs the ethaika.com wording fix again. On a server whose config was cached
 * before config/ethaika.php changed, the first run read the old text from the
 * cache and changed nothing, so the file is read directly here.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() || ! Schema::hasColumn('pages', 'system_key')) {
            return;
        }

        config(['ethaika' => require config_path('ethaika.php')]);

        app(EthaikaPageContentSeeder::class)->run();
    }

    public function down(): void
    {
        // Content only; nothing to undo.
    }
};
