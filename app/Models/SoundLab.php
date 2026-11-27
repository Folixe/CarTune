<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class SoundLab extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sound_labs';

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'status',
        'is_featured',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Relationship with Products (Sound Lab explains/references one or more audio products)
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_sound_lab')
            ->withTimestamps();
    }

    /**
     * Scope for articles that are active and published.
     * Behavior:
     * - Status must be 'active'.
     * - If published_at is NULL, the article is considered published immediately when active.
     * - If published_at is specified, it will only display once published_at <= now().
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Scope for featured articles.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for search filter by title, excerpt, or content.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('excerpt', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%");
        });
    }

    /**
     * Check if article is currently published and viewable by public.
     */
    public function isPublished(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        return $this->published_at === null || $this->published_at->isPast();
    }

    /**
     * Get thumbnail full public URL.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        return Storage::disk('public')->url($this->thumbnail);
    }

    /**
     * Render safe, XSS-sanitized HTML content for public display.
     */
    public function getFormattedContentAttribute(): HtmlString
    {
        $raw = (string) $this->content;

        // If content is plain text (no HTML tags found), preserve paragraphs and line breaks safely
        if (strip_tags($raw) === $raw) {
            return new HtmlString(nl2br(e($raw)));
        }

        return new HtmlString(self::sanitizeHtml($raw));
    }

    /**
     * Strip dangerous tags (script, iframe, style, etc.) and dangerous event attributes (onerror, onclick, javascript:).
     */
    public static function sanitizeHtml(string $html): string
    {
        // 1. Remove dangerous script/style/iframe/object/embed tags and their inner content
        $cleaned = preg_replace('/<(script|style|iframe|object|embed|applet|form|input|button|svg|base)[^>]*>.*?<\/\\1>/si', '', $html);
        $cleaned = preg_replace('/<(script|style|iframe|object|embed|applet|form|input|button|svg|base)[^>]*\/?>/si', '', $cleaned);

        // 2. Allow only safe formatting and structure tags
        $allowedTags = '<p><br><h1><h2><h3><h4><h5><h6><strong><b><em><i><u><ul><ol><li><blockquote><code><pre><a><span><div><hr><figure><img>';
        $cleaned = strip_tags($cleaned, $allowedTags);

        // 3. Strip any on* event attributes (onclick, onerror, onload, onmouseover, etc.)
        $cleaned = preg_replace('/\s+on[a-zA-Z]+\s*=\s*(["\'][^"\']*["\']|[^\s>]+)/i', '', $cleaned);

        // 4. Neutralize javascript:, vbscript:, and data: protocols in href attributes
        $cleaned = preg_replace('/href\s*=\s*(["\'])\s*(javascript|vbscript|data):.*?\1/i', 'href="#"', $cleaned);

        return $cleaned;
    }
}
