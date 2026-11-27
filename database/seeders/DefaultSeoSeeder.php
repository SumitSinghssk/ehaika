<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Page;
use App\Services\Seo\DefaultSeo;
use Illuminate\Database\Seeder;

/**
 * Gives every existing blog post and page its default SEO (meta title, description, OG image).
 * New and updated posts and pages get theirs automatically; this covers ones saved before that.
 * Safe to run again: it only fills fields that are empty, never ones an editor has set.
 */
class DefaultSeoSeeder extends Seeder
{
    public function run(): void
    {
        $count = 0;

        foreach ([Page::class, Blog::class] as $model) {
            $model::whereNotNull('slug')->each(function ($item) use (&$count) {
                DefaultSeo::sync($item);
                $count++;
            });
        }

        $this->command?->info("Default SEO checked for {$count} pages and posts.");
    }
}
