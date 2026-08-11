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
        'views_count',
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
        'views_count'       => 'integer',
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

    public function scopePopular($query)
    {
        return $query->orderBy('views_count', 'desc');
    }

    public function scopeRecent($query, int $limit = 5)
    {
        return $query->published()->latest('published_at')->limit($limit);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function getPrevPublishedAttribute()
    {
        return static::published()
            ->where('published_at', '<', $this->published_at)
            ->latest('published_at')
            ->first();
    }

    public function getNextPublishedAttribute()
    {
        return static::published()
            ->where('published_at', '>', $this->published_at)
            ->oldest('published_at')
            ->first();
    }

    public function getRelatedPostsAttribute()
    {
        $topics = $this->topics ?? [];
        if (is_string($topics)) {
            $topics = array_filter(array_map('trim', explode(',', $topics)));
        }

        return static::published()
            ->where('id', '!=', $this->id)
            ->where(function ($q) use ($topics) {
                $q->where('category', $this->category);
                foreach ($topics as $topic) {
                    $q->orWhere('topics', 'like', '%' . $topic . '%');
                }
            })
            ->latest('published_at')
            ->limit(3)
            ->get();
    }

    public function getTableOfContentsItemsAttribute(): array
    {
        if (!$this->table_of_contents || empty($this->content)) {
            return [];
        }

        preg_match_all('/<h([23])[^>]*>(.*?)<\/h\1>/i', $this->content, $matches, PREG_SET_ORDER);

        $items = [];
        foreach ($matches as $match) {
            $level = (int) $match[1];
            $text = trim(strip_tags($match[2]));
            $id = \Illuminate\Support\Str::slug($text);
            $items[] = ['level' => $level, 'text' => $text, 'id' => $id];
        }

        return $items;
    }

    public function getContentWithHeadingIdsAttribute(): string
    {
        if (empty($this->content)) {
            return '';
        }

        return preg_replace_callback(
            '/<(h[23])([^>]*)>(.*?)<\/\1>/i',
            function ($match) {
                $tag = $match[1];
                $attrs = $match[2];
                $inner = $match[3];
                $text = trim(strip_tags($inner));
                $id = \Illuminate\Support\Str::slug($text);

                if (preg_match('/id=["\'][^"\']*["\']/', $attrs)) {
                    return $match[0];
                }

                return '<' . $tag . $attrs . ' id="' . $id . '">' . $inner . '</' . $tag . '>';
            },
            $this->content
        );
    }
}
