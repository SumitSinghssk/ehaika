<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Page;
use App\Services\Seo\DefaultSeo;
use Illuminate\Database\Seeder;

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
