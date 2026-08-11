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
            'category'     => 'SEO',
            'author_name'  => 'Admin Team',
            'author_role'  => 'SEO Specialist',
            'status'       => 'published',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.blogs.index'));
        $response->assertOk();
        $response->assertSee('Test Admin Article');
    }

    public function test_admin_can_create_new_blog_post_with_taxonomy(): void
    {
        $postData = [
            'title'            => 'New Dynamic Blog Post',
            'slug'             => 'new-dynamic-blog-post',
            'category'         => 'Image Optimization',
            'topics'           => ['WebP', 'SEO'],
            'author_name'      => 'Rupesh Dahal',
            'author_role'      => 'Senior Editor',
            'excerpt'          => 'A brief summary of the new post.',
            'content'          => '<h2>Heading</h2><p>Full article content for testing.</p>',
            'meta_description' => 'SEO description for Google',
            'status'           => 'published',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.blogs.store'), $postData);
        $response->assertRedirect(route('admin.blogs.index'));

        $this->assertDatabaseHas('posts', [
            'title'       => 'New Dynamic Blog Post',
            'category'    => 'Image Optimization',
            'author_name' => 'Rupesh Dahal',
        ]);
    }

    public function test_ajax_auto_save_draft_creates_and_updates_post(): void
    {
        $draftData = [
            'title'       => 'Auto Saved Draft Title',
            'slug'        => 'auto-saved-draft-title',
            'category'    => 'SEO',
            'content'     => '<p>Drafting article content...</p>',
            'status'      => 'draft',
        ];

        $response = $this->actingAs($this->admin)->postJson(route('admin.blogs.autoSave'), $draftData);
        $response->assertOk();
        $response->assertJsonStructure(['success', 'post_id', 'saved_at']);

        $postId = $response->json('post_id');

        $updateData = [
            'post_id' => $postId,
            'title'   => 'Auto Saved Draft Title Updated',
            'content' => '<p>Updated drafting article content...</p>',
            'status'  => 'draft',
        ];

        $updateResponse = $this->actingAs($this->admin)->postJson(route('admin.blogs.autoSave'), $updateData);
        $updateResponse->assertOk();

        $this->assertDatabaseHas('posts', [
            'id'    => $postId,
            'title' => 'Auto Saved Draft Title Updated',
        ]);
    }

    public function test_admin_can_toggle_post_publication_status(): void
    {
        $post = Post::create([
            'title'        => 'Toggle Post',
            'slug'         => 'toggle-post',
            'content'      => '<p>Content</p>',
            'status'       => 'published',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.blogs.toggle', $post->id));
        $response->assertRedirect();

        $this->assertDatabaseHas('posts', [
            'id'           => $post->id,
            'is_published' => false,
            'status'       => 'draft',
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
}
