<?php

namespace Database\Seeders;

use App\Enums\CommonStatusEnum;
use App\Models\Redirect;
use Illuminate\Database\Seeder;

/**
 * 301 redirects from the old WordPress URLs on ethaika.com to the pages that replace them,
 * so existing links and search rankings carry over.
 *
 * Safe to run any number of times: a redirect is only added when its old URL has none yet,
 * so redirects edited in Admin are left untouched.
 */
class LegacyRedirectSeeder extends Seeder
{
    public function redirects(): array
    {
        return [
            '/enterprise-ai-decision-intelligence' => '/platform',
            '/privacy-policy-2' => '/privacy-policy',
            '/blogs' => '/blog',
            '/demo' => '/contact-us',
            '/sign-up' => '/contact-us',
            '/sign-up-2' => '/contact-us',
            '/pricing-2' => '/contact-us',
            '/ethaika_launch_film_final_v4_1080p-mp4' => '/',
            '/2026/06/07/ai_testing-vs-ai_evaluation' => '/blog/ai-testing-vs-ai-evaluation',
            '/2026/06/07/llm-as-judge-the_smarter_way_to_evaluate_ai_at_scale' => '/blog/llm-as-judge-the-smarter-way-to-evaluate-ai-at-scale',
            '/2026/06/20/ai-adoption-is-no-longer-the-hard-part-knowing-what-works-is' => '/blog/ai-adoption-is-no-longer-the-hard-part-knowing-what-works-is',
        ];
    }

    public function run(): void
    {
        $added = 0;

        foreach ($this->redirects() as $source => $target) {
            $redirect = Redirect::firstOrCreate(
                ['source_path' => Redirect::normalizePath($source)],
                [
                    'target_url' => $target,
                    'status_code' => 301,
                    'status' => CommonStatusEnum::ACTIVE->value,
                    'note' => 'Old ethaika.com WordPress URL',
                ],
            );

            $added += (int) $redirect->wasRecentlyCreated;
        }

        $this->command?->info("Legacy redirects: added {$added}, ".(count($this->redirects()) - $added).' already present.');
    }
}
