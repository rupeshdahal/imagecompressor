<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnterpriseBlogStudioTest extends TestCase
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

    public function test_admin_can_create_article_with_enterprise_fields(): void
    {
        $payload = [
            'title'                  => 'Ultimate Guide to Image SEO 2026',
            'subtitle'               => 'Everything you need to rank #1 on Google Images',
            'slug'                   => 'ultimate-guide-to-image-seo-2026',
            'category'               => 'SEO & Ranking',
            'topics'                 => ['SEO', 'WebP'],
            'author_name'            => 'Rupesh Dahal',
            'author_role'            => 'Senior Technical Lead',
            'author_avatar'          => 'https://example.com/avatar.jpg',
            'author_bio'             => 'Full-stack software engineer & SEO expert.',
            'author_twitter'         => '@rupesh',
            'author_linkedin'        => 'https://linkedin.com/in/rupesh',
            'featured_image'         => 'https://example.com/cover.webp',
            'featured_image_alt'     => 'SEO Cover Image',
            'featured_image_caption' => 'Photo by CompresslyPro',
            'video_url'              => 'https://youtube.com/watch?v=12345',
            'excerpt'                => 'Comprehensive image SEO tutorial.',
            'content'                => '<h1>Heading 1</h1><p>Full Quill editor content here...</p>',
            'meta_title'             => 'Image SEO Guide 2026',
            'meta_description'       => 'Master image SEO with WebP and compression.',
            'meta_keywords'          => 'image seo, webp, search ranking',
            'canonical_url'          => 'https://compresslypro.com/blog/ultimate-guide-to-image-seo-2026',
            'og_image'               => 'https://example.com/og-cover.png',
            'robots_meta'            => 'index, follow',
            'schema_type'            => 'TechArticle',
            'twitter_card_type'      => 'summary_large_image',
            'status'                 => 'published',
            'is_featured'            => true,
            'is_pinned'              => true,
            'allow_comments'         => true,
            'table_of_contents'      => true,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.blogs.store'), $payload);
        $response->assertRedirect(route('admin.blogs.index'));

        $this->assertDatabaseHas('posts', [
            'title'        => 'Ultimate Guide to Image SEO 2026',
            'subtitle'     => 'Everything you need to rank #1 on Google Images',
            'schema_type'  => 'TechArticle',
            'is_featured'  => true,
            'is_pinned'    => true,
            'robots_meta'  => 'index, follow',
        ]);
    }

    public function test_ajax_auto_save_persists_enterprise_fields(): void
    {
        $payload = [
            'title'       => 'Drafting Enterprise Post',
            'slug'        => 'drafting-enterprise-post',
            'category'    => 'Format Guides',
            'content'     => '<p>Quill live draft...</p>',
            'status'      => 'draft',
            'is_featured' => false,
        ];

        $response = $this->actingAs($this->admin)->postJson(route('admin.blogs.autoSave'), $payload);
        $response->assertOk();
        $response->assertJsonStructure(['success', 'post_id', 'saved_at']);

        $postId = $response->json('post_id');

        $updatePayload = [
            'post_id'          => $postId,
            'title'            => 'Drafting Enterprise Post Updated',
            'subtitle'         => 'Updated Subtitle',
            'content'          => '<p>Updated Quill live draft...</p>',
            'schema_type'      => 'HowTo',
            'status'           => 'draft',
        ];

        $updateResponse = $this->actingAs($this->admin)->postJson(route('admin.blogs.autoSave'), $updatePayload);
        $updateResponse->assertOk();

        $this->assertDatabaseHas('posts', [
            'id'          => $postId,
            'title'       => 'Drafting Enterprise Post Updated',
            'subtitle'    => 'Updated Subtitle',
            'schema_type' => 'HowTo',
        ]);
    }
}
