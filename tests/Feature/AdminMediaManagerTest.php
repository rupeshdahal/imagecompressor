<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMediaManagerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email'    => 'admin@imagecompressor.com',
            'is_admin' => true,
        ]);
    }

    public function test_guest_cannot_access_media_routes()
    {
        $response = $this->get(route('admin.media.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_media_manager_index()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.media.index'));
        $response->assertStatus(200);
        $response->assertSee('Media Manager');
    }

    public function test_admin_can_upload_media_asset()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('banner.jpg', 1200, 630);

        $response = $this->actingAs($this->admin)->post(route('admin.media.store'), [
            'files' => [$file],
            'category' => 'covers',
            'folder' => 'category-thumbnails',
        ], ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('media_assets', [
            'original_name' => 'banner.jpg',
            'category'      => 'covers',
            'folder'        => 'category-thumbnails',
        ]);
    }

    public function test_admin_can_create_custom_folder()
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)->post(route('admin.media.folders.create'), [
            'name' => 'Promotional Banners',
        ], ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'success' => true,
            'name'    => 'promotional-banners',
        ]);
    }

    public function test_admin_can_fetch_folders_api()
    {
        MediaAsset::create([
            'filename'      => 'cat.jpg',
            'original_name' => 'cat.jpg',
            'file_path'     => 'media/category-thumbnails/cat.jpg',
            'url'           => 'http://localhost/storage/media/category-thumbnails/cat.jpg',
            'folder'        => 'category-thumbnails',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.media.folders'));
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'name' => 'category-thumbnails',
        ]);
    }

    public function test_admin_can_fetch_media_via_api()
    {
        MediaAsset::create([
            'filename'      => 'test-123.jpg',
            'original_name' => 'test.jpg',
            'file_path'     => 'media/test-123.jpg',
            'url'           => 'http://localhost/storage/media/test-123.jpg',
            'mime_type'     => 'image/jpeg',
            'extension'     => 'jpg',
            'file_size'     => 10240,
            'dimensions'    => '800x600',
            'alt_text'      => 'Test Image',
            'folder'        => 'general',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.media.api'));
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'original_name' => 'test.jpg',
        ]);
    }

    public function test_admin_can_update_media_metadata()
    {
        $asset = MediaAsset::create([
            'filename'      => 'meta-123.png',
            'original_name' => 'meta.png',
            'file_path'     => 'media/meta-123.png',
            'url'           => 'http://localhost/storage/media/meta-123.png',
            'mime_type'     => 'image/png',
            'extension'     => 'png',
            'file_size'     => 20480,
            'folder'        => 'general',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.media.update', $asset->id), [
            'alt_text' => 'Updated Alt Text',
            'caption'  => 'Photo by CompresslyPro',
            'folder'   => 'blog-media',
        ], ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $this->assertDatabaseHas('media_assets', [
            'id'       => $asset->id,
            'alt_text' => 'Updated Alt Text',
            'caption'  => 'Photo by CompresslyPro',
            'folder'   => 'blog-media',
        ]);
    }

    public function test_admin_can_delete_media_asset()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('delete-me.jpg');
        $path = $file->storeAs('media', 'delete-me.jpg', 'public');

        $asset = MediaAsset::create([
            'filename'      => 'delete-me.jpg',
            'original_name' => 'delete-me.jpg',
            'file_path'     => $path,
            'url'           => 'http://localhost/storage/media/delete-me.jpg',
            'folder'        => 'general',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.media.destroy', $asset->id), [], ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('media_assets', [
            'id' => $asset->id,
        ]);
    }

    public function test_category_and_topic_can_store_media_urls()
    {
        $catResponse = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name'      => 'Media Category',
            'slug'      => 'media-category',
            'image_url' => 'http://localhost/storage/media/cat-banner.jpg',
        ]);
        $catResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'slug'      => 'media-category',
            'image_url' => 'http://localhost/storage/media/cat-banner.jpg',
        ]);

        $topicResponse = $this->actingAs($this->admin)->post(route('admin.topics.store'), [
            'name'     => 'Media Topic',
            'slug'     => 'media-topic',
            'icon_url' => 'http://localhost/storage/media/icon.png',
        ]);
        $topicResponse->assertRedirect(route('admin.topics.index'));
        $this->assertDatabaseHas('topics', [
            'slug'     => 'media-topic',
            'icon_url' => 'http://localhost/storage/media/icon.png',
        ]);
    }
}
