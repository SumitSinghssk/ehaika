<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Services\Menus\MenuBuilder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the default header and footer links.
 *
 * Safe to run any number of times: a link is only added when it is missing,
 * so links edited, reordered or added from Admin are left untouched.
 *  - A link counts as present when the same URL already exists anywhere in that menu.
 *  - A heading (no URL) counts as present when a heading with the same label sits at the same level.
 */
class MenuSeeder extends Seeder
{
    public function menus(): array
    {
        return [
            'header' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Platform', 'url' => '/platform'],
                ['label' => 'Blog', 'url' => '/blog'],
                ['label' => 'Features', 'url' => '/features'],
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Contact Us', 'url' => '/contact-us'],
            ],
            'footer' => [
                ['label' => 'Company', 'children' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'About', 'url' => '/about'],
                    ['label' => 'Features', 'url' => '/features'],
                    ['label' => 'Contact Us', 'url' => '/contact-us'],
                ]],
                ['label' => 'Product', 'children' => [
                    ['label' => 'Platform', 'url' => '/platform'],
                    ['label' => 'Blog', 'url' => '/blog'],
                    ['label' => 'FAQ', 'url' => '/#faq'],
                ]],
                ['label' => 'Utility Pages', 'children' => [
                    ['label' => 'Terms & Condition', 'url' => '/terms-of-service'],
                    ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
                ]],
            ],
        ];
    }

    public function run(MenuBuilder $menus): void
    {
        foreach ($this->menus() as $key => $links) {
            $menu = $menus->menu($key);
            $config = $menus->config($key);

            $added = DB::transaction(fn () => $this->addMissing($menu, $links, null, 0, $config, $menus));

            $this->command?->info("{$config['name']}: ".($added ? "added {$added} link(s)." : 'all links already present.'));
        }

        $menus->flush();
    }

    private function addMissing(Menu $menu, array $links, ?int $parentId, int $depth, array $config, MenuBuilder $menus): int
    {
        $added = 0;

        foreach ($links as $link) {
            $url = $link['url'] ?? null;

            if ($depth >= $config['depth']) {
                $this->command?->warn("Skipped \"{$link['label']}\": {$menu->key} menu allows {$config['depth']} levels.");

                continue;
            }

            if ($url !== null && ! $menus->safeUrl($url)) {
                $this->command?->warn("Skipped \"{$link['label']}\": invalid URL {$url}.");

                continue;
            }

            $item = $url !== null
                ? $this->findLink($menu, $url)
                : $this->findHeading($menu, $link['label'], $parentId);

            if (! $item) {
                if ($menu->items()->count() >= $config['max_items']) {
                    $this->command?->warn("Skipped \"{$link['label']}\": {$menu->key} menu is full ({$config['max_items']} links).");

                    continue;
                }

                $item = $menu->items()->create([
                    'parent_id' => $parentId,
                    'position' => (int) $menu->items()->where('parent_id', $parentId)->max('position') + 1,
                    'label' => $link['label'],
                    'url' => $url,
                    'style' => null,
                    'image' => null,
                    'description' => null,
                    'new_tab' => (bool) ($link['new_tab'] ?? false) && $url !== null,
                    'is_active' => true,
                ]);
                $added++;
            }

            if (! empty($link['children'])) {
                $added += $this->addMissing($menu, $link['children'], $item->id, $depth + 1, $config, $menus);
            }
        }

        if ($added) {
            $menu->touch();
        }

        return $added;
    }

    private function findLink(Menu $menu, string $url): ?MenuItem
    {
        $normal = fn (?string $u) => $u === '/' ? '/' : rtrim((string) $u, '/');

        return $menu->items()->whereNotNull('url')->get()
            ->first(fn (MenuItem $item) => $normal($item->url) === $normal($url));
    }

    private function findHeading(Menu $menu, string $label, ?int $parentId): ?MenuItem
    {
        return $menu->items()->where('parent_id', $parentId)->get()
            ->first(fn (MenuItem $item) => blank($item->url) && mb_strtolower(trim($item->label)) === mb_strtolower($label));
    }
}
