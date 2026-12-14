<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\Sections;
use Illuminate\Database\Seeder;

/**
 * Brings the built-in pages (Home, Platform, Features…) back to the wording on ethaika.com
 * where an earlier version of this site had reworded or added text.
 *
 * Only values that still hold the earlier seeded text are changed, so anything an admin
 * has edited in the page builder is left alone. Safe to run more than once.
 */
class EthaikaPageContentSeeder extends Seeder
{
    private const OLD_HERO_TEXT = 'Ethaika runs realistic load simulations against any AI agent’s endpoint, then automatically evaluates and scores every response for correctness, hallucination, groundedness, and security using LLM-as-a-Judge.';

    private const OLD_LOGO_GROUPS = [
        ['label' => 'Your team’s tools', 'more' => ''],
        ['label' => 'AI model providers', 'more' => 'OpenAI & Azure AI Foundry'],
    ];

    /** Tab name => the ticked points an earlier version wrote. */
    private const OLD_TAB_POINTS = [
        'Simulation Engine' => ['Load profiles: Peak Traffic, Steady State, Burst / Spike, Ramp Up, Custom', '5,000 concurrent users simulated at peak load', 'Tail latency exceeds SLA at peak load: Ethaika recommends testing a lower-latency model under this load profile before production rollout.'],
        'Eval Orchestration' => ['Azure AI Foundry: Relevance · Completeness · Safety', 'DeepEval: Hallucination · Answer Relevancy', 'RAGAS: Context Recall · Faithfulness', 'Custom Judge and Promptfoo: plug-in ready', 'All connected frameworks run in parallel on every experiment. Ethaika normalises scores across frameworks into a single pass/warn/fail signal — no custom glue code required.'],
        'Decision Dashboard' => ['High level summary and overall pass rate per platform', 'AI quality metrics, latency metrics, reliability and robustness', 'Token usage and cost, with the estimated cost of the next run', 'Platform comparison matrix with per-turn reasoning'],
    ];

    public function run(): void
    {
        $updated = 0;

        Page::withTrashed()->whereNotNull('system_key')->each(function (Page $page) use (&$updated) {
            $content = preg_replace_callback(
                '/<div class="ps-section-mount" data-section="([a-z0-9-]+)" data-props="([^"]*)"><\/div>/',
                fn (array $m) => $this->fix($m[1], Sections::decode($m[2])) ?? $m[0],
                (string) $page->content,
            );

            if ($content !== $page->content) {
                $page->content = $content;
                $page->saveQuietly();
                $updated++;
                $this->command?->info("{$page->title}: wording restored.");
            }
        });

        $this->command?->info($updated ? "Built-in pages updated: {$updated}." : 'Built-in pages already match ethaika.com.');
    }

    /** The section's new mount HTML, or null when nothing needs changing. */
    private function fix(string $section, array $data): ?string
    {
        $changed = false;

        if ($section === 'home-hero' && ($data['text'] ?? null) === self::OLD_HERO_TEXT) {
            $data['text'] = Sections::defaults('home-hero')['text'];
            $changed = true;
        }

        if (in_array($section, ['integrations', 'features-intro'], true) && ($data['groups'] ?? null) === self::OLD_LOGO_GROUPS) {
            $groups = Sections::defaults($section)['groups'];
            $label = $groups[0]['label'];
            $old = array_column(self::OLD_LOGO_GROUPS, 'label');

            $data['groups'] = $groups;
            $data['logos'] = array_map(fn ($l) => in_array($l['group'] ?? '', $old, true) ? ['group' => $label] + $l : $l, $data['logos'] ?? []);
            $changed = true;
        }

        if ($section === 'capability-tabs' && is_array($data['tabs'] ?? null)) {
            $defaults = collect(Sections::defaults('capability-tabs')['tabs'])->keyBy('name');

            foreach ($data['tabs'] as $i => $tab) {
                $name = $tab['name'] ?? '';
                if (isset(self::OLD_TAB_POINTS[$name], $defaults[$name]) && ($tab['points'] ?? null) === self::OLD_TAB_POINTS[$name]) {
                    $data['tabs'][$i]['points'] = $defaults[$name]['points'];
                    $changed = true;
                }
            }
        }

        return $changed ? Sections::mount($section, $data) : null;
    }
}
