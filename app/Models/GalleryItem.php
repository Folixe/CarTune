<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class GalleryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'gallery_items';

    protected $fillable = [
        'gallery_category_id',
        'category',
        'title',
        'slug',
        'description',
        'image_path',
        'is_active',
        'is_featured',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function galleryCategory(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    /**
     * Get display category name.
     */
    public function getCategoryNameAttribute(): string
    {
        if ($this->relationLoaded('galleryCategory') && $this->galleryCategory) {
            return $this->galleryCategory->name;
        }

        if ($this->galleryCategory) {
            return $this->galleryCategory->name;
        }

        return $this->category ?: 'Lainnya';
    }

    /**
     * Full URL of uploaded image.
     */
    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return '';
        }

        if ($this->reference_photo !== null) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function getReferencePhotoAttribute(): ?array
    {
        if (! preg_match('~^images/gallery/(\d+)\.webp$~D', (string) $this->image_path, $matches)) {
            return null;
        }

        return config('gallery_photos.'.$matches[1]);
    }

    /**
     * Safe HTML description preventing XSS with preserved line breaks.
     */
    public function getFormattedDescriptionAttribute(): HtmlString
    {
        if (! $this->description) {
            return new HtmlString('');
        }

        return new HtmlString(nl2br(e($this->description)));
    }

    /**
     * Check if item is active and published.
     */
    public function isPublished(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return $this->published_at === null || $this->published_at->isPast();
    }

    /**
     * Scope for active items.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for public gallery (active & published date passed or null).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Scope for featured items.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for keyword search across title, caption/description, or category.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
                ->orWhereHas('galleryCategory', function (Builder $cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                });
        });
    }

    /**
     * Scope by category slug or category id.
     */
    public function scopeByCategory(Builder $query, ?string $category): Builder
    {
        if (! $category || $category === 'all') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($category) {
            $q->whereHas('galleryCategory', function (Builder $cq) use ($category) {
                $cq->where('slug', $category)->orWhere('id', $category);
            })->orWhere('category', $category);
        });
    }
}
