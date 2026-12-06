<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['blogs', 'pages'] as $table) {
            if (! Schema::hasColumn($table, 'featured_image_alt')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('featured_image_alt', 255)->nullable()->after('featured_image');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['blogs', 'pages'] as $table) {
            if (Schema::hasColumn($table, 'featured_image_alt')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn('featured_image_alt');
                });
            }
        }
    }
};
