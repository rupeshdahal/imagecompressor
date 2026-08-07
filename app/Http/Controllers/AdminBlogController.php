<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    /**
     * Display a listing of blog posts.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $status = $request->get('status');

        $categories = Category::orderBy('name', 'asc')->get();

        $posts = Post::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        })
        ->when($category, function ($query, $category) {
            $query->where('category', $category);
        })
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->orderBy('is_pinned', 'desc')
        ->orderBy('created_at', 'desc')
        ->paginate(15);

        return view('admin.blogs.index', compact('posts', 'search', 'category', 'status', 'categories'));
    }

    /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $topics = Topic::orderBy('name', 'asc')->get();

        return view('admin.blogs.create', compact('categories', 'topics'));
    }

    /**
     * Store a newly created post in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        $post = Post::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Blog post created successfully!',
                'post_id' => $post->id,
                'redirect_url' => route('admin.blogs.edit', $post->id),
            ]);
        }

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully!');
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit(Post $post)
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $topics = Topic::orderBy('name', 'asc')->get();

        return view('admin.blogs.edit', compact('post', 'categories', 'topics'));
    }

    /**
     * Update the specified post in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $this->validatePost($request, $post->id);

        $post->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Blog post updated successfully!',
                'saved_at' => now()->format('H:i:s'),
                'reading_time' => $post->reading_time,
            ]);
        }

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully!');
    }

    /**
     * Background AJAX Auto-Save Draft endpoint.
     */
    public function ajaxAutoSave(Request $request)
    {
        $postId = $request->input('post_id');

        $validated = $request->validate([
            'title'                  => 'required|string|max:255',
            'subtitle'               => 'nullable|string|max:255',
            'slug'                   => 'nullable|string|max:255',
            'category'               => 'nullable|string|max:255',
            'topics'                 => 'nullable|array',
            'author_name'            => 'nullable|string|max:255',
            'author_role'            => 'nullable|string|max:255',
            'author_avatar'          => 'nullable|string',
            'author_bio'             => 'nullable|string',
            'author_twitter'         => 'nullable|string|max:255',
            'author_linkedin'        => 'nullable|string|max:255',
            'featured_image'         => 'nullable|string',
            'featured_image_alt'     => 'nullable|string|max:255',
            'featured_image_caption' => 'nullable|string|max:255',
            'video_url'              => 'nullable|string|max:255',
            'excerpt'                => 'nullable|string',
            'content'                => 'nullable|string',
            'meta_title'             => 'nullable|string|max:255',
            'meta_description'       => 'nullable|string|max:255',
            'meta_keywords'          => 'nullable|string|max:255',
            'canonical_url'          => 'nullable|string|max:255',
            'og_image'               => 'nullable|string|max:255',
            'robots_meta'            => 'nullable|string|max:255',
            'schema_type'            => 'nullable|string|max:255',
            'twitter_card_type'      => 'nullable|string|max:255',
            'status'                 => 'nullable|string|in:draft,published,scheduled',
            'is_featured'            => 'nullable|boolean',
            'is_pinned'              => 'nullable|boolean',
            'allow_comments'         => 'nullable|boolean',
            'table_of_contents'      => 'nullable|boolean',
        ]);

        $validated['status'] = $validated['status'] ?? 'draft';
        $validated['is_published'] = ($validated['status'] === 'published');

        if ($postId) {
            $post = Post::find($postId);
            if ($post) {
                $post->update($validated);
                return response()->json([
                    'success'  => true,
                    'post_id'  => $post->id,
                    'saved_at' => now()->format('H:i:s'),
                    'reading_time' => $post->reading_time,
                ]);
            }
        }

        $post = Post::create($validated);

        return response()->json([
            'success'  => true,
            'post_id'  => $post->id,
            'saved_at' => now()->format('H:i:s'),
            'reading_time' => $post->reading_time,
            'redirect_url' => route('admin.blogs.edit', $post->id),
        ]);
    }

    /**
     * Remove the specified post from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully!');
    }

    /**
     * Toggle publication status.
     */
    public function togglePublish(Post $post)
    {
        $post->is_published = !$post->is_published;
        $post->status = $post->is_published ? 'published' : 'draft';
        if ($post->is_published && empty($post->published_at)) {
            $post->published_at = now();
        }
        $post->save();

        return back()->with('success', 'Publication status updated!');
    }

    /**
     * Validate common post fields.
     */
    private function validatePost(Request $request, ?int $postId = null): array
    {
        $rules = [
            'title'                  => 'required|string|max:255',
            'subtitle'               => 'nullable|string|max:255',
            'slug'                   => 'nullable|string|max:255|unique:posts,slug' . ($postId ? ",{$postId}" : ''),
            'category'               => 'required|string|max:255',
            'topics'                 => 'nullable|array',
            'author_name'            => 'required|string|max:255',
            'author_role'            => 'required|string|max:255',
            'author_avatar'          => 'nullable|string',
            'author_bio'             => 'nullable|string',
            'author_twitter'         => 'nullable|string|max:255',
            'author_linkedin'        => 'nullable|string|max:255',
            'featured_image'         => 'nullable|string',
            'featured_image_alt'     => 'nullable|string|max:255',
            'featured_image_caption' => 'nullable|string|max:255',
            'video_url'              => 'nullable|string|max:255',
            'excerpt'                => 'nullable|string',
            'content'                => 'required|string',
            'meta_title'             => 'nullable|string|max:255',
            'meta_description'       => 'nullable|string|max:255',
            'meta_keywords'          => 'nullable|string|max:255',
            'canonical_url'          => 'nullable|string|max:255',
            'og_image'               => 'nullable|string|max:255',
            'robots_meta'            => 'nullable|string|max:255',
            'schema_type'            => 'nullable|string|max:255',
            'twitter_card_type'      => 'nullable|string|max:255',
            'status'                 => 'required|string|in:draft,published,scheduled',
            'is_featured'            => 'nullable|boolean',
            'is_pinned'              => 'nullable|boolean',
            'allow_comments'         => 'nullable|boolean',
            'table_of_contents'      => 'nullable|boolean',
        ];

        $validated = $request->validate($rules);

        $validated['is_published'] = ($validated['status'] === 'published');
        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? false);
        $validated['is_pinned'] = (bool) ($validated['is_pinned'] ?? false);
        $validated['allow_comments'] = (bool) ($validated['allow_comments'] ?? true);
        $validated['table_of_contents'] = (bool) ($validated['table_of_contents'] ?? true);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        if ($validated['is_published'] && empty($postId)) {
            $validated['published_at'] = now();
        }

        return $validated;
    }
}
