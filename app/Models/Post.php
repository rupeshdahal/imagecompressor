<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'category',
        'topics',
        'author_name',
        'author_role',
        'author_avatar',
        'author_bio',
        'author_twitter',
        'author_linkedin',
        'featured_image',
        'featured_image_alt',
        'featured_image_caption',
        'video_url',
        'reading_time',
        'excerpt',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_image',
        'robots_meta',
        'schema_type',
        'twitter_card_type',
        'is_published',
        'status',
        'published_at',
        'is_featured',
        'is_pinned',
        'allow_comments',
        'table_of_contents',
    ];

    protected $casts = [
        'topics'            => 'array',
        'is_published'      => 'boolean',
        'is_featured'       => 'boolean',
        'is_pinned'         => 'boolean',
        'allow_comments'    => 'boolean',
        'table_of_contents' => 'boolean',
        'published_at'      => 'datetime',
        'reading_time'      => 'integer',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            if (empty($post->reading_time) && !empty($post->content)) {
                $wordCount = str_word_count(strip_tags($post->content));
                $post->reading_time = max(1, (int) ceil($wordCount / 200));
            }
            if ($post->status === 'published' && empty($post->published_at)) {
                $post->published_at = now();
                $post->is_published = true;
            }
        });

        static::updating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            if (!empty($post->content)) {
                $wordCount = str_word_count(strip_tags($post->content));
                $post->reading_time = max(1, (int) ceil($wordCount / 200));
            }
            if ($post->status === 'published') {
                $post->is_published = true;
                if (empty($post->published_at)) {
                    $post->published_at = now();
                }
            } elseif ($post->status === 'draft') {
                $post->is_published = false;
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function getTopicsArrayAttribute(): array
    {
        if (is_array($this->topics)) {
            return $this->topics;
        }
        if (is_string($this->topics)) {
            return array_filter(array_map('trim', explode(',', $this->topics)));
        }
        return [];
    }
}
