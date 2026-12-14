<?php

namespace App\Models;

use App\Enums\CommonStatusEnum;
use App\Services\Seo\DefaultSeo;
use App\Support\ResponsiveImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'featured_image',
        'featured_image_alt',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'deleted_data' => 'array',
        'status' => CommonStatusEnum::class,
    ];

    /** Built-in page (home, about, …) — see App\Support\SystemPages. */
    public function isSystem(): bool
    {
        return filled($this->system_key);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seo()
    {
        return $this->hasOne(Seo::class, 'slug', 'slug');
    }

    public function scopePublished($query)
    {
        return $query->where('status', CommonStatusEnum::ACTIVE->value)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    protected static function booted(): void
    {
        static::saved(fn (Page $page) => ResponsiveImage::refreshFor($page));
        static::saved(fn ($model) => ResponsiveImage::refreshContent($model));

        static::saving(fn (Page $page) => DefaultSeo::remember($page));
        static::saved(fn (Page $page) => DefaultSeo::sync($page));
        static::forceDeleted(fn (Page $page) => DefaultSeo::forget($page));

        static::deleting(function (Page $page) {
            if (! $page->isForceDeleting()) {
                $page->deleted_data = [
                    'slug' => $page->slug,
                    'title' => $page->title,
                ];
                $page->slug = null;
                $page->saveQuietly();
            }
        });

        static::restoring(function (Page $page) {
            if ($page->deleted_data) {
                $page->slug = $page->deleted_data['slug'] ?? $page->slug;
                $page->deleted_data = null;
            }
        });
    }
}
