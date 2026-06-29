<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const TYPE_NEWS = 'news';
    public const TYPE_TUTORIAL = 'tutorial';
    public const TYPE_PROMO = 'promo';
    public const TYPE_ANNOUNCEMENT = 'announcement';
    public const TYPE_UPDATE = 'update';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'blog_category_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'type',
        'status',
        'thumbnail_url',
        'is_featured',
        'is_public',
        'published_at',
        'scheduled_at',
        'views_count',
        'reading_time_minutes',
        'seo_title',
        'seo_description',
        'seo_keywords',
    ];

    protected function casts(): array
    {
        return [
            'blog_category_id' => 'integer',
            'author_id' => 'integer',
            'is_featured' => 'boolean',
            'is_public' => 'boolean',
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'views_count' => 'integer',
            'reading_time_minutes' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->where('is_public', true)
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_TUTORIAL => 'Tutorial',
            self::TYPE_PROMO => 'Promo',
            self::TYPE_ANNOUNCEMENT => 'Announcement',
            self::TYPE_UPDATE => 'Update',
            default => 'News',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'Published',
            self::STATUS_SCHEDULED => 'Scheduled',
            self::STATUS_ARCHIVED => 'Archived',
            default => 'Draft',
        };
    }

    public function statusClass(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
            self::STATUS_SCHEDULED => 'border-blue-500/20 bg-blue-500/10 text-blue-300',
            self::STATUS_ARCHIVED => 'border-slate-500/20 bg-slate-500/10 text-slate-300',
            default => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }

    public function publishedDateLabel(): string
    {
        if (! $this->published_at) {
            return '-';
        }

        return $this->published_at->translatedFormat('d M Y');
    }

    public function readingTimeLabel(): string
    {
        return max((int) $this->reading_time_minutes, 1).' menit baca';
    }

    public function publicUrl(): string
    {
        return route('news.show', $this->slug);
    }

    public function thumbnailOrFallback(): string
    {
        if (filled($this->thumbnail_url)) {
            return (string) $this->thumbnail_url;
        }

        return 'https://placehold.co/1200x675/1e1b4b/ffffff?text='.urlencode($this->title);
    }

    public function shortExcerpt(int $limit = 140): string
    {
        if (filled($this->excerpt)) {
            return Str::limit((string) $this->excerpt, $limit);
        }

        return Str::limit(strip_tags((string) $this->content), $limit);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
