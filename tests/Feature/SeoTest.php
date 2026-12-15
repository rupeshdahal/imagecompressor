<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public static function toolPaths(): array
    {
        return collect(require __DIR__ . '/../../config/seo_tools.php')
            ->mapWithKeys(fn ($t, $k) => [$k => [$t['path'], $k]])->all();
    }

    #[DataProvider('toolPaths')]
    public function test_tool_page_has_answer_box_and_valid_schema(string $path, string $key): void
    {
        $html = $this->get($path)->assertOk()->getContent();
        $this->assertStringContainsString('class="cp-answer', $html);

        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $types = [];
        foreach ($m[1] as $json) {
            $data = json_decode($json, true);
            $this->assertNotNull($data, "Invalid JSON-LD on $path: " . json_last_error_msg());
            foreach ($data['@graph'] ?? [$data] as $node) {
                $types[] = $node['@type'] ?? '';
            }
        }
        foreach (['WebApplication', 'HowTo', 'FAQPage', 'BreadcrumbList'] as $t) {
            $this->assertContains($t, $types, "$path is missing $t");
        }
        $this->assertStringNotContainsString('aggregateRating', $html, 'No made-up ratings');
    }

    #[DataProvider('toolPaths')]
    public function test_faq_schema_matches_visible_text(string $path, string $key): void
    {
        $html = $this->get($path)->getContent();
        foreach (config("seo_tools.$key.faqs") as $faq) {
            $this->assertStringContainsString(e($faq[0]), $html, "FAQ question not visible on $path");
        }
    }

    public function test_home_schema_and_faq(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertNotEmpty($m[1]);
        foreach ($m[1] as $json) {
            $this->assertNotNull(json_decode($json, true));
        }
        $this->assertStringNotContainsString('aggregateRating', $html);
        $this->assertStringNotContainsString('4,200', $html);
        foreach (config('seo_home.faqs') as $faq) {
            $this->assertStringContainsString(e($faq[0]), $html);
        }
    }

    public function test_no_stale_server_claims_on_public_pages(): void
    {
        foreach (['/', '/compress', '/convert', '/resize', '/batch-compress', '/about', '/terms', '/contact'] as $path) {
            $text = strip_tags($this->get($path)->getContent());
            $this->assertStringNotContainsString('deleted within 30 minutes', $text, $path);
            $this->assertStringNotContainsString('chunked upload', $text, $path);
            $this->assertStringNotContainsString('20MB', $text, $path);
        }
    }

    public function test_llms_files_and_robots(): void
    {
        $this->get('/llms.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# CompresslyPro')->assertSee('/compress');
        $this->get('/llms-full.txt')->assertOk()->assertSee('How do I compress an image online for free?');

        $robots = file_get_contents(public_path('robots.txt'));
        foreach (['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended'] as $bot) {
            $this->assertStringContainsString("User-agent: $bot", $robots);
        }
    }

    public function test_sitemap_lists_all_tools(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach (config('seo_tools') as $t) {
            $this->assertStringContainsString($t['path'] . '</loc>', $xml);
        }
        $this->assertStringContainsString('<lastmod>', $xml);
    }
}
