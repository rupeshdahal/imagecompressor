<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTopicCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email'    => 'admin@imagecompressor.com',
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_view_create_update_and_delete_categories(): void
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('admin.categories.index'));
        $response->assertOk();

        // 2. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name'        => 'Core Web Vitals',
            'slug'        => 'core-web-vitals',
            'color'       => '#10b981',
            'description' => 'Speed & performance topics',
        ]);
        $storeResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Core Web Vitals']);

        $category = Category::where('slug', 'core-web-vitals')->firstOrFail();

        // 3. Update
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.categories.update', $category->id), [
            'name'        => 'Core Web Vitals & Speed',
            'slug'        => 'core-web-vitals-speed',
            'color'       => '#059669',
            'description' => 'Updated speed topics',
        ]);
        $updateResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Core Web Vitals & Speed']);

        // 4. Destroy
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category->id));
        $deleteResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_view_create_update_and_delete_topics(): void
    {
        // 1. Index
        $response = $this->actingAs($this->admin)->get(route('admin.topics.index'));
        $response->assertOk();

        // 2. Store
        $storeResponse = $this->actingAs($this->admin)->post(route('admin.topics.store'), [
            'name'        => 'Lossless',
            'slug'        => 'lossless',
            'description' => 'Lossless compression tag',
        ]);
        if ($storeResponse->status() !== 302) {
            dd('Status is not 302:', $storeResponse->status(), $storeResponse->getContent());
        }
        $storeResponse->assertRedirect(route('admin.topics.index'));
        $this->assertDatabaseHas('topics', ['name' => 'Lossless']);

        $topic = Topic::where('slug', 'lossless')->firstOrFail();

        // 3. Update
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.topics.update', $topic->id), [
            'name'        => 'Lossless Optimization',
            'slug'        => 'lossless-optimization',
            'description' => 'Updated tag description',
        ]);
        $updateResponse->assertRedirect(route('admin.topics.index'));
        $this->assertDatabaseHas('topics', ['name' => 'Lossless Optimization']);

        // 4. Destroy
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.topics.destroy', $topic->id));
        $deleteResponse->assertRedirect(route('admin.topics.index'));
        $this->assertDatabaseMissing('topics', ['id' => $topic->id]);
    }

    public function test_post_creation_supports_featured_media_and_advanced_seo(): void
    {
        $postData = [
            'title'            => 'Advanced SEO Article',
            'slug'             => 'advanced-seo-article',
            'category'         => 'SEO & Ranking',
            'topics'           => ['SEO', 'WebP'],
            'author_name'      => 'Admin Team',
            'author_role'      => 'SEO Specialist',
            'featured_image'   => 'https://example.com/cover.jpg',
            'content'          => '<h2>SEO Tips</h2><p>Content goes here...</p>',
            'meta_title'       => 'Custom SERP Title Override',
            'meta_description' => 'Custom meta description tag',
            'meta_keywords'    => 'seo, image optimization, webp',
            'canonical_url'    => 'https://compresslypro.com/canonical-url',
            'og_image'         => 'https://example.com/og.jpg',
            'status'           => 'published',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.blogs.store'), $postData);
        $response->assertRedirect(route('admin.blogs.index'));

        $this->assertDatabaseHas('posts', [
            'title'          => 'Advanced SEO Article',
            'featured_image' => 'https://example.com/cover.jpg',
            'meta_title'     => 'Custom SERP Title Override',
            'canonical_url'  => 'https://compresslypro.com/canonical-url',
            'og_image'       => 'https://example.com/og.jpg',
        ]);
    }
}
