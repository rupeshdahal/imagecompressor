<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Every tool runs client-side: pages must render, load the browser runtime,
 * and the old server-side processing endpoints must be gone.
 */
class ToolPagesTest extends TestCase
{
    #[DataProvider('toolPages')]
    public function test_tool_page_renders_with_client_runtime(string $path, string $script): void
    {
        $this->get($path)->assertOk()->assertSee($script, false);
    }

    public static function toolPages(): array
    {
        return [
            'home'          => ['/', 'js/studio.js'],
            'compress'      => ['/compress', 'js/studio.js'],
            'convert'       => ['/convert', 'js/studio.js'],
            'resize'        => ['/resize', 'js/studio.js'],
            'batch'         => ['/batch-compress', 'js/studio.js'],
            'watermark'     => ['/watermark', 'js/studio.js'],
            'from url'      => ['/compress-from-url', 'js/studio.js'],
            'image to pdf'  => ['/image-to-pdf', 'js/pdf-tools.js'],
            'pdf to image'  => ['/pdf-to-image', 'js/pdf-tools.js'],
        ];
    }

    public function test_no_server_side_upload_endpoints_remain(): void
    {
        $this->post('/api/8f3879ade1c2e843', [])->assertClientError();   // 404/405, never a handler
        $this->get('/dl/anything.jpg')->assertNotFound();
        $this->get('/pdf/anything.pdf')->assertNotFound();
    }
}
