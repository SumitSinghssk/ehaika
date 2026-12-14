<?php

use App\Support\SystemPages;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Built-in pages (home, platform, features, about, customer stories, contact)
 * become editable Page records made of designed sections. Each is created with
 * the exact content the hard-coded page had, so the site looks the same.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pages', 'system_key')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->string('system_key', 40)->nullable()->unique()->after('slug');
            });
        }

        if (! app()->runningUnitTests()) {
            SystemPages::install();
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pages', 'system_key')) {
            DB::table('pages')->whereNotNull('system_key')->delete();

            Schema::table('pages', function (Blueprint $table) {
                $table->dropUnique(['system_key']);
                $table->dropColumn('system_key');
            });
        }
    }
};
