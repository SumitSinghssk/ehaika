<?php

namespace App\Services\Seo;

use App\Helpers\Settings;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Page;
use App\Models\Seo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Keeps a default SEO record (Admin › SEO) for every blog post and page, so editors never
 * have to fill it in by hand:
 *
 *  - meta title       ← "Title · Site name"
 *  - meta description ← the post excerpt, or the start of the content
 *  - OG image         ← a copy of the featured / banner image
 *
 * Each field keeps following the post or page while it still holds the automatic value.
 * As soon as an editor changes a field in SEO, that field is theirs and is never overwritten.
 * The record is keyed by the slug, and moves with it when the slug changes.
 */
class DefaultSeo
{
    /** OG images this class manages live here; anything else was uploaded by an editor. */
    public const AUTO_IMAGE_DIR = 'seo/auto';

    private const DESCRIPTION_LENGTH = 155;

    /** Attributes of models as they were before the current save, keyed by the model object. */
    private static ?\WeakMap $originals = null;

    /**
     * Remembers a model's attributes just before it is saved. Called on "saving", because other
     * "saved" listeners may save the model again quietly, which resets what getOriginal() returns.
     */
    public static function remember(Blog|Page $model): void
    {
        self::$originals ??= new \WeakMap;
        self::$originals[$model] = $model->exists ? $model->getRawOriginal() : null;
    }

    public static function sync(Blog|Page $model): void
    {
        if (blank($model->slug)) {
            return; // In the trash: its SEO waits for it to be restored.
        }

        $original = self::$originals[$model] ?? ($model->wasRecentlyCreated ? null : $model->getOriginal());
        unset(self::$originals[$model]);

        $seo = Seo::where('slug', $model->slug)->first() ?? self::movedFromOldSlug($model, $original['slug'] ?? null);
        $now = self::defaults($model, $model->getAttributes());

        if (! $seo) {
            $seo = new Seo(['slug' => $model->slug, 'index' => true]);
            $before = null;
        } else {
            // The automatic values before this save: a field still holding one of them was never customised.
            $before = $original ? self::defaults($model, $original) : null;
        }

        foreach (['page', 'meta_title', 'meta_description'] as $field) {
            if (blank($seo->{$field}) || ($before && $seo->{$field} === $before[$field])) {
                $seo->{$field} = $now[$field];
            }
        }

        self::syncImage($seo, $model);

        if (! $seo->exists || $seo->isDirty()) {
            $seo->save();
        }
    }

    /** Removes the SEO record of a post or page deleted for good, unless something else still uses that slug. */
    public static function forget(Blog|Page $model): void
    {
        $slug = $model->slug ?: ($model->deleted_data['slug'] ?? null);

        if (! $slug || self::slugInUse($slug, $model)) {
            return;
        }

        if ($seo = Seo::where('slug', $slug)->first()) {
            self::deleteAutoImage($seo->og_image);
            $seo->delete();
        }
    }

    /**
     * The automatic values for a post or page, from a set of its attributes (current or original).
     *
     * @return array{page: string, meta_title: string, meta_description: ?string, image: ?string}
     */
    public static function defaults(Blog|Page $model, array $attributes): array
    {
        $title = trim((string) ($attributes['title'] ?? ''));
        $excerpt = $model instanceof Blog ? trim((string) ($attributes['excerpt'] ?? '')) : '';
        $text = $excerpt !== '' ? $excerpt : self::plainText((string) ($attributes['content'] ?? ''));

        return [
            'page' => $title,
            'meta_title' => Str::limit($title.' · '.Settings::appName(), 255, ''),
            'meta_description' => $text !== '' ? Str::limit($text, self::DESCRIPTION_LENGTH) : null,
            'image' => $attributes['featured_image'] ?? null,
        ];
    }

    private static function syncImage(Seo $seo, Blog|Page $model): void
    {
        $custom = filled($seo->og_image) && ! self::isAuto($seo->og_image);
        if ($custom) {
            return;
        }

        $source = $model->featured_image;
        $disk = Storage::disk('public');

        if (! $source || ! $disk->exists($source)) {
            self::deleteAutoImage($seo->og_image);
            $seo->og_image = null;

            return;
        }

        // The name records which image it was copied from, so an unchanged image is not copied again.
        $target = self::AUTO_IMAGE_DIR.'/'.Str::lower(class_basename($model)).'-'.$model->getKey().'-'.substr(md5($source), 0, 10).'.'.pathinfo($source, PATHINFO_EXTENSION);

        if ($seo->og_image === $target && $disk->exists($target)) {
            return;
        }

        self::deleteAutoImage($seo->og_image);
        $disk->copy($source, $target);
        $seo->og_image = $target;
    }

    private static function movedFromOldSlug(Blog|Page $model, ?string $old): ?Seo
    {
        $old = $old !== $model->slug ? $old : null;
        $seo = $old ? Seo::where('slug', $old)->first() : null;

        if ($seo && ! self::slugInUse($old, $model)) {
            $seo->slug = $model->slug;

            return $seo;
        }

        return null;
    }

    private static function slugInUse(string $slug, Model $except): bool
    {
        return Page::where('slug', $slug)->when($except instanceof Page, fn ($q) => $q->whereKeyNot($except->getKey()))->exists()
            || Blog::where('slug', $slug)->when($except instanceof Blog, fn ($q) => $q->whereKeyNot($except->getKey()))->exists()
            || BlogCategory::where('slug', $slug)->exists();
    }

    private static function isAuto(?string $path): bool
    {
        return filled($path) && str_starts_with($path, self::AUTO_IMAGE_DIR.'/');
    }

    private static function deleteAutoImage(?string $path): void
    {
        if (self::isAuto($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private static function plainText(string $html): string
    {
        $html = preg_replace('~<(h[1-6])\b[^>]*>.*?</\1>~is', ' ', $html); // headings repeat the title
        $text = html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
