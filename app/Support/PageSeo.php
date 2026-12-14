<?php

namespace App\Support;

use App\Models\Seo;
use Illuminate\Support\Facades\Cache;

class PageSeo
{
    /** All SEO records, read once per request. */
    private static function all()
    {
        return once(fn () => rescue(fn () => Cache::remember('seo_all', now()->addHours(24), fn () => Seo::all()->keyBy('slug')), collect(), report: false));
    }

    public static function current(?string $key = null): ?Seo
    {
        $all = self::all();
        $path = trim(request()->path(), '/') ?: '/';

        return $all[$path] ?? $all['/'.$path] ?? ($key ? $all[$key] ?? null : null);
    }

    public static function fallback(): ?Seo
    {
        $all = self::all();

        return $all['default-seo'] ?? null;
    }

    public static function faqs(?string $key = null): array
    {
        return collect(self::current($key)?->faqs ?? [])
            ->map(fn ($faq) => ['question' => trim((string) ($faq['question'] ?? '')), 'answer' => trim((string) ($faq['answer'] ?? ''))])
            ->filter(fn ($faq) => $faq['question'] !== '' && $faq['answer'] !== '')
            ->values()
            ->all();
    }
}
