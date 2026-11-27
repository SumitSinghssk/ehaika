<?php

namespace App\Models;

use App\Enums\CommonStatusEnum;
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
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'deleted_data' => 'array',
        'status' => CommonStatusEnum::class,
    ];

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
        // An empty publish date means "publish now", as the admin form promises (same as blog posts).
        return $query->where('status', CommonStatusEnum::ACTIVE->value)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    protected static function booted(): void
    {
        static::saved(fn (Page $page) => \App\Support\ResponsiveImage::refreshFor($page));

        // A default SEO record (title, description, OG image) that follows the page until an editor customises it.
        static::saving(fn (Page $page) => \App\Services\Seo\DefaultSeo::remember($page));
        static::saved(fn (Page $page) => \App\Services\Seo\DefaultSeo::sync($page));
        static::forceDeleted(fn (Page $page) => \App\Services\Seo\DefaultSeo::forget($page));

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
