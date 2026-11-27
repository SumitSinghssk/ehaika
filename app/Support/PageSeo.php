<?php

namespace App\Support;

use App\Models\Seo;
use Illuminate\Support\Facades\Cache;

/**
 * Finds the SEO record that applies to the current URL (Admin › SEO), matched by path,
 * or by an explicit key for pages whose SEO entry is not named after their path.
 */
class PageSeo
{
    public static function current(?string $key = null): ?Seo
    {
        $all = rescue(fn () => Cache::remember('seo_all', now()->addHours(24), fn () => Seo::all()->keyBy('slug')), collect(), report: false);
        $path = trim(request()->path(), '/') ?: '/';

        return $all[$path] ?? $all['/'.$path] ?? ($key ? $all[$key] ?? null : null);
    }

    public static function fallback(): ?Seo
    {
        $all = rescue(fn () => Cache::remember('seo_all', now()->addHours(24), fn () => Seo::all()->keyBy('slug')), collect(), report: false);

        return $all['default-seo'] ?? null;
    }

    /**
     * The FAQs added to this page in SEO, cleaned: each has a question and an answer.
     *
     * @return array<int, array{question: string, answer: string}>
     */
    public static function faqs(?string $key = null): array
    {
        return collect(self::current($key)?->faqs ?? [])
            ->map(fn ($faq) => ['question' => trim((string) ($faq['question'] ?? '')), 'answer' => trim((string) ($faq['answer'] ?? ''))])
            ->filter(fn ($faq) => $faq['question'] !== '' && $faq['answer'] !== '')
            ->values()
            ->all();
    }
}
