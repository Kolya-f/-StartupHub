<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasFactory;

    const STATUS_DRAFT = 'draft';
    const STATUS_PUBLISHED = 'published';
    const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'hero_image',
        'cover_image',
        'is_featured',
        'status',
        'category_id',
        'user_id',
        'author_name',
        'author_role',
        'author_photo',
        'reading_time',
        'published_at',
        'views_count',
        'views',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_published',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
        'views' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function slides()
    {
        return $this->hasMany(ArticleSlide::class)->orderBy('order', 'asc');
    }

    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return asset('images/default-article.jpg');
    }

    public function getHeroImageUrlAttribute()
    {
        if ($this->hero_image) {
            return asset('storage/' . $this->hero_image);
        }
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return asset('images/default-hero.jpg');
    }

    public function getAuthorPhotoUrlAttribute()
    {
        if ($this->author_photo) {
            return asset('storage/' . $this->author_photo);
        }
        return asset('images/default-avatar.png');
    }

    // Аксесор для отримання переглядів
    public function getViewsAttribute()
    {
        if ($this->attributes['views_count'] !== null) {
            return $this->attributes['views_count'];
        }
        return $this->attributes['views'] ?? 0;
    }

    // Аксесор для статусу
    public function getStatusAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Для зворотної сумісності з is_published
        if ($this->is_published) {
            return self::STATUS_PUBLISHED;
        }
        
        return self::STATUS_DRAFT;
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
                    ->where(function($q) {
                        $q->where('status', self::STATUS_PUBLISHED)
                          ->orWhere('is_published', true);
                    })
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now())
                    ->orderBy('published_at', 'desc');
    }

    public function scopePublished($query)
    {
        return $query->where(function($q) {
                $q->where('status', self::STATUS_PUBLISHED)
                  ->orWhere('is_published', true);
            })
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function ($q) use ($categorySlug) {
            $q->where('slug', $categorySlug);
        });
    }

    // Для збільшення переглядів
    public function incrementViews()
    {
        if (isset($this->attributes['views_count'])) {
            $this->views_count = ($this->views_count ?? 0) + 1;
        } else if (isset($this->attributes['views'])) {
            $this->views = ($this->views ?? 0) + 1;
        }
        $this->save();
    }
}
