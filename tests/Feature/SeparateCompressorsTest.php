<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeparateCompressorsTest extends TestCase
{
    public function test_jpg_compressor_page_renders(): void
    {
        $response = $this->get('/compress-jpg');

        $response->assertStatus(200);
        $response->assertSee('JPG Compressor');
        $response->assertSee('Compress JPG Images');
    }

    public function test_webp_compressor_page_renders(): void
    {
        $response = $this->get('/compress-webp');

        $response->assertStatus(200);
        $response->assertSee('WebP Compressor');
        $response->assertSee('Compress WebP Images');
    }

    public function test_gif_compressor_page_renders(): void
    {
        $response = $this->get('/compress-gif');

        $response->assertStatus(200);
        $response->assertSee('GIF Compressor');
        $response->assertSee('Compress GIF Images');
    }
}
