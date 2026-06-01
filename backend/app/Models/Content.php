<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Content extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'author_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'status',
        'is_featured',
        'published_at',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    // Relationships
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function topics()
    {
        return $this->belongsToMany(Topic::class, 'content_topic')
                    ->withTimestamps();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments()
    {
        return $this->hasMany(Comment::class)->where('is_approved', true);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function views()
    {
        return $this->hasMany(View::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', ContentStatus::PUBLISHED)
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeDraft($query)
    {
        return $query->where('status', ContentStatus::DRAFT);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeTrending($query, $days = 7)
    {
        return $query->published()
                     ->where('published_at', '>=', now()->subDays($days))
                     ->orderBy('view_count', 'desc');
    }

    public function scopeByAuthor($query, $userId)
    {
        return $query->where('author_id', $userId);
    }

    // Helper Methods
    public function isPublished(): bool
    {
        return $this->status === ContentStatus::PUBLISHED
            && $this->published_at
            && $this->published_at <= now();
    }

    public function isDraft(): bool
    {
        return $this->status === ContentStatus::DRAFT;
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return '/storage/' . $this->thumbnail;
        }
        return '/images/default-thumbnail.png';
    }

    public function getLikeCountAttribute(): int
    {
        return $this->likes()->count();
    }

    public function getCommentCountAttribute(): int
    {
        return $this->approvedComments()->count();
    }

    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->content));
        return max(1, ceil($words / 200));
    }

    protected static function booted(): void
    {
        static::creating(function (Content $content) {
            if (empty($content->slug)) {
                $slug = Str::slug($content->title);
                $count = self::where('slug', 'LIKE', "{$slug}%")->count();

                $content->slug = $count
                    ? "{$slug}-".($count+1)
                    : $slug;
            }
            if (empty($content->excerpt)) {
                $content->excerpt = Str::limit(strip_tags($content->content), 200);
            }
        });

        static::updating(function (Content $content) {
            if (
                $content->isDirty('status')
                && $content->status === ContentStatus::PUBLISHED
                && !$content->published_at
            ) {
                $content->published_at = now();
            }
                    });
            }
}