<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBlogManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $normalUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email'    => 'admin@imagecompressor.com',
            'is_admin' => true,
        ]);

        $this->normalUser = User::factory()->create([
            'email'    => 'user@example.com',
            'is_admin' => false,
        ]);
    }

    public function test_guest_cannot_access_admin_blog_routes(): void
    {
        $response = $this->get(route('admin.blogs.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_cannot_access_admin_blog_routes(): void
    {
        $response = $this->actingAs($this->normalUser)->get(route('admin.blogs.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_blog_posts_index(): void
    {
        Post::create([
            'title'        => 'Test Admin Article',
            'slug'         => 'test-admin-article',
            'content'      => '<p>Test content</p>',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.blogs.index'));
        $response->assertOk();
        $response->assertSee('Test Admin Article');
    }

    public function test_admin_can_create_new_blog_post(): void
    {
        $postData = [
            'title'            => 'New Dynamic Blog Post',
            'slug'             => 'new-dynamic-blog-post',
            'excerpt'          => 'A brief summary of the new post.',
            'content'          => '<h2>Heading</h2><p>Full article content.</p>',
            'meta_description' => 'SEO description for Google',
            'is_published'     => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.blogs.store'), $postData);
        $response->assertRedirect(route('admin.blogs.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'New Dynamic Blog Post',
            'slug'  => 'new-dynamic-blog-post',
        ]);
    }

    public function test_admin_can_edit_existing_blog_post(): void
    {
        $post = Post::create([
            'title'        => 'Original Title',
            'slug'         => 'original-title',
            'content'      => '<p>Original content</p>',
            'is_published' => true,
        ]);

        $updateData = [
            'title'        => 'Updated Title',
            'slug'         => 'updated-title',
            'content'      => '<p>Updated content</p>',
            'is_published' => '1',
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.blogs.update', $post->id), $updateData);
        $response->assertRedirect(route('admin.blogs.index'));

        $this->assertDatabaseHas('posts', [
            'id'    => $post->id,
            'title' => 'Updated Title',
            'slug'  => 'updated-title',
        ]);
    }

    public function test_admin_can_toggle_post_publication_status(): void
    {
        $post = Post::create([
            'title'        => 'Toggle Post',
            'slug'         => 'toggle-post',
            'content'      => '<p>Content</p>',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.blogs.toggle', $post->id));
        $response->assertRedirect();

        $this->assertDatabaseHas('posts', [
            'id'           => $post->id,
            'is_published' => false,
        ]);
    }

    public function test_admin_can_delete_blog_post(): void
    {
        $post = Post::create([
            'title'        => 'Post To Delete',
            'slug'         => 'post-to-delete',
            'content'      => '<p>Content</p>',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.blogs.destroy', $post->id));
        $response->assertRedirect(route('admin.blogs.index'));

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_published_post_renders_on_public_blog_route(): void
    {
        $post = Post::create([
            'title'        => 'Public Dynamic Article',
            'slug'         => 'public-dynamic-article',
            'content'      => '<h2>Special Feature</h2><p>This is dynamic content.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get('/blog/public-dynamic-article');
        $response->assertOk();
        $response->assertSee('Public Dynamic Article');
        $response->assertSee('This is dynamic content.');
    }
}
