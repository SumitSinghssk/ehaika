<?php

use Database\Seeders\EthaikaLegalPagesSeeder;
use Database\Seeders\EthaikaPageContentSeeder;
use Database\Seeders\LegacyRedirectSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Puts the original ethaika.com wording back where an earlier version of this
 * site reworded or added text, and copies over the ethaika.com Privacy Policy
 * and Terms. Runs from Admin → System health → Database updates, so the live
 * site needs no terminal. Text an admin has edited is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() || ! Schema::hasTable('pages')) {
            return;
        }

        if (Schema::hasColumn('pages', 'system_key')) {
            app(EthaikaPageContentSeeder::class)->run();
        }
        app(EthaikaLegalPagesSeeder::class)->run();

        if (Schema::hasTable('redirects')) {
            app(LegacyRedirectSeeder::class)->run();
        }

        if (Schema::hasTable('blogs')) {
            DB::table('blogs')
                ->where('slug', 'llm-as-judge-the-smarter-way-to-evaluate-ai-at-scale')
                ->where('excerpt', 'You’ve launched your AI agent. Thousands of responses are being generated every day. How many of those responses did anyone actually review? LLM-as-Judge closes the evaluation gap.')
                ->update(['excerpt' => 'You’ve launched your AI agent. Thousands of responses are being generated every day. Now ask yourself: how many of those responses did anyone actually review?']);
        }
    }

    public function down(): void
    {
        // Content only; nothing to undo.
    }
};
