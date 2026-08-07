<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Http\UploadedFile;

class SizeFallbackTest extends TestCase
{
    public function test_compress_falls_back_to_original_if_compressed_file_is_larger(): void
    {
        // Create a 10x10 tiny dummy JPEG file
        $image = imagecreatetruecolor(10, 10);
        $tempPath = tempnam(sys_get_temp_dir(), 'test_orig_') . '.jpg';
        imagejpeg($image, $tempPath, 95);
        imagedestroy($image);

        $file = new UploadedFile($tempPath, 'test_small.jpg', 'image/jpeg', null, true);

        // Send high quality request
        $response = $this->postJson('/api/' . config('api_routes.compress'), [
            'image'   => $file,
            'quality' => 90,
        ]);

        @unlink($tempPath);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
        
        $originalSize = $response->json('original_size');
        $compressedSize = $response->json('compressed_size');

        // Compressed size must never exceed original size
        $this->assertLessThanOrEqual($originalSize, $compressedSize);
        
        $this->cleanupResult($response);
    }

    private function cleanupResult($response): void
    {
        $filename = $response->json('filename');
        if ($filename) {
            $path = storage_path("app/public/uploads/{$filename}");
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }
}
