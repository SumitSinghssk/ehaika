<?php

namespace Database\Seeders;

use App\Enums\CommonStatusEnum;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Privacy Policy and Terms, word for word from the pages on ethaika.com
 * (database/seeders/content/legal). Text an admin has written is kept.
 */
class EthaikaLegalPagesSeeder extends Seeder
{
    private const PLACEHOLDER_MARKERS = ['Laravel', 'example.com', 'my-business-master', 'laravel-starter-kit'];

    /** Opening lines of the stand-in text this seeder used to write before the ethaika.com text was copied over. */
    private const OLD_SEEDED_TEXT = [
        'This Privacy Policy explains how Ethaika (“we”, “us”) collects, uses and protects personal information when you visit ethaika.com',
        'These Terms of Service govern your use of the Ethaika website at ethaika.com.',
    ];

    public function run(): void
    {
        foreach ($this->pages() as $slug => [$title, $file]) {
            $page = Page::where('slug', $slug)->first();

            if ($page && ! $this->replaceable($page->content)) {
                $this->command?->info("{$title}: kept the existing text.");

                continue;
            }

            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'content' => File::get(database_path('seeders/content/legal/'.$file)),
                'status' => CommonStatusEnum::ACTIVE->value,
                'published_at' => $page?->published_at ?? now(),
            ]);

            $this->command?->info("{$title}: written.");
        }
    }

    private function replaceable(?string $content): bool
    {
        $content = (string) $content;

        return blank(strip_tags($content))
            || str_contains($content, '{{')
            || collect(self::PLACEHOLDER_MARKERS)->contains(fn ($m) => str_contains($content, $m))
            || collect(self::OLD_SEEDED_TEXT)->contains(fn ($m) => str_contains($content, $m));
    }

    /** slug => [title, file in content/legal] */
    private function pages(): array
    {
        return [
            'privacy-policy' => ['Privacy Policy', 'privacy-policy.html'],
            'terms-of-service' => ['Terms and Conditions', 'terms-and-conditions.html'],
        ];
    }
}
