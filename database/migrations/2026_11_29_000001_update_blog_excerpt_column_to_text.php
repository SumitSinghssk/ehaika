<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->text('excerpt')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('blogs')->whereNotNull('excerpt')->whereRaw('LENGTH(excerpt) > 255')->exists()) {
            throw new RuntimeException('Cannot shorten blog excerpts while values longer than 255 characters exist.');
        }

        Schema::table('blogs', function (Blueprint $table) {
            $table->string('excerpt')->nullable()->change();
        });
    }
};
