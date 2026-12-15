<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /** Slugs of every built-in guide: legacy Blade views plus data-driven guides from config/seo_guides.php. */
    public static function guideSlugs(): array
    {
        return array_merge(self::STATIC_GUIDES, array_keys(config('seo_guides', [])));
    }

    public const STATIC_GUIDES = [
        'how-to-compress-images-for-web', 'webp-vs-jpg-vs-png', 'image-seo-best-practices', 'reduce-image-size-for-email',
        'core-web-vitals-image-optimization', 'batch-image-compression-workflow', 'best-image-formats-for-social-media',
        'how-to-add-watermark-to-photos', 'optimize-images-for-wordpress', 'convert-images-to-pdf-guide',
    ];

    public function index(Request $request)
    {
        $query = Post::published()->latest('published_at');

        if ($request->filled('q')) {
            $search = $request->get('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('meta_keywords', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(9);
        $featuredPost = Post::published()->featured()->latest('published_at')->first();

        $categories = Category::orderBy('name')->get();
        $topics = Topic::orderBy('name')->get();
        $recentPosts = Post::recent(5)->get();
        $popularPosts = Post::published()->popular()->limit(5)->get();

        return view('blog.index', compact('posts', 'featuredPost', 'categories', 'topics', 'recentPosts', 'popularPosts'));
    }

    public function show(string $slug)
    {
        $post = Post::where('slug', $slug)->first();

        // Built-in guides ship as Blade views; a database post with the same slug takes precedence.
        if (!$post) {
            if ($guide = config("seo_guides.$slug")) {
                return view('blog.guide', ['g' => $guide, 'slug' => $slug]);
            }
            abort_unless(in_array($slug, self::STATIC_GUIDES, true) && view()->exists("blog.$slug"), 404);

            return view("blog.$slug");
        }

        if (!$post->is_published && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $post->incrementViews();

        $related = $post->relatedPosts;
        $prevPost = $post->prevPublished;
        $nextPost = $post->nextPublished;
        $recentPosts = Post::recent(5)->get();
        $categories = Category::orderBy('name')->get();
        $topics = Topic::orderBy('name')->get();

        return view('blog.show-dynamic', compact('post', 'related', 'prevPost', 'nextPost', 'recentPosts', 'categories', 'topics'));
    }

    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = Post::published()
            ->where('category', $category->name)
            ->latest('published_at')
            ->paginate(9);

        $categories = Category::orderBy('name')->get();
        $topics = Topic::orderBy('name')->get();
        $recentPosts = Post::recent(5)->get();
        $popularPosts = Post::published()->popular()->limit(5)->get();

        return view('blog.archive', compact('posts', 'category', 'categories', 'topics', 'recentPosts', 'popularPosts'));
    }

    public function byTag(string $slug)
    {
        $topic = Topic::where('slug', $slug)->firstOrFail();

        $posts = Post::published()
            ->where('topics', 'like', '%' . $topic->name . '%')
            ->latest('published_at')
            ->paginate(9);

        $categories = Category::orderBy('name')->get();
        $topics = Topic::orderBy('name')->get();
        $recentPosts = Post::recent(5)->get();
        $popularPosts = Post::published()->popular()->limit(5)->get();

        return view('blog.archive', compact('posts', 'topic', 'categories', 'topics', 'recentPosts', 'popularPosts'));
    }

    public function byAuthor(string $name)
    {
        $authorName = urldecode($name);

        $posts = Post::published()
            ->where('author_name', $authorName)
            ->latest('published_at')
            ->paginate(9);

        $categories = Category::orderBy('name')->get();
        $topics = Topic::orderBy('name')->get();
        $recentPosts = Post::recent(5)->get();
        $popularPosts = Post::published()->popular()->limit(5)->get();

        return view('blog.archive', compact('posts', 'authorName', 'categories', 'topics', 'recentPosts', 'popularPosts'));
    }

    public function feed()
    {
        $posts = Post::published()
            ->latest('published_at')
            ->limit(20)
            ->get();

        $siteName = settings('site_name', config('app.name', 'CompresslyPro'));
        $siteUrl = settings('site_url', config('app.url'));

        return response()->view('blog.feed', compact('posts', 'siteName', 'siteUrl'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
