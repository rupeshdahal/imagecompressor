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

    #[DataProvider('toolPaths')]
    public function test_title_and_description_lengths(string $path, string $key): void
    {
        $t = config("seo_tools.$key");
        $this->assertLessThanOrEqual(62, mb_strlen($t['title']), "$key title too long");
        $this->assertLessThanOrEqual(160, mb_strlen($t['meta']), "$key description too long");
        $html = $this->get($path)->getContent();
        $this->assertStringContainsString('<title>' . e($t['title']) . '</title>', $html);
    }

    public function test_titles_and_descriptions_are_unique(): void
    {
        $tools = collect(config('seo_tools'));
        $this->assertSame($tools->count(), $tools->pluck('title')->unique()->count());
        $this->assertSame($tools->count(), $tools->pluck('meta')->unique()->count());
    }

    public function test_built_in_guides_are_reachable_and_listed_links_resolve(): void
    {
        foreach (\App\Http\Controllers\BlogController::STATIC_GUIDES as $slug) {
            $this->get('/blog/' . $slug)->assertOk();
        }
        $this->get('/blog/not-a-real-guide')->assertNotFound();
        foreach (['/llms.txt', '/llms-full.txt'] as $file) {
            preg_match_all('#\((http[^)]+)\)#', $this->get($file)->getContent(), $m);
            foreach (array_unique($m[1]) as $url) {
                $path = parse_url($url, PHP_URL_PATH);
                if ($path && !str_ends_with($path, '.txt') && !str_ends_with($path, '.xml')) {
                    $this->get($path)->assertOk();
                }
            }
        }
    }

    public function test_blog_guides_have_no_stale_limits(): void
    {
        foreach (\App\Http\Controllers\BlogController::STATIC_GUIDES as $slug) {
            $text = strip_tags($this->get('/blog/' . $slug)->getContent());
            $this->assertStringNotContainsString('up to 20 images', $text, $slug);
            $this->assertStringNotContainsString('not re-compressed', $text, $slug);
        }
    }

    public static function guideSlugs(): array
    {
        return collect(require __DIR__ . '/../../config/seo_guides.php')->mapWithKeys(fn ($g, $k) => [$k => [$k]])->all();
    }

    #[DataProvider('guideSlugs')]
    public function test_new_guides_render_with_schema_and_limits(string $slug): void
    {
        $g = config("seo_guides.$slug");
        $this->assertLessThanOrEqual(62, mb_strlen($g['title']), "$slug title");
        $this->assertLessThanOrEqual(160, mb_strlen($g['meta']), "$slug meta");

        $html = $this->get('/blog/' . $slug)->assertOk()->getContent();
        $this->assertStringContainsString('class="cp-answer', $html);
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $types = [];
        foreach ($m[1] as $json) {
            $d = json_decode($json, true);
            $this->assertNotNull($d, $slug);
            foreach ($d['@graph'] ?? [$d] as $n) {
                $types[] = $n['@type'] ?? '';
            }
        }
        foreach (['Article', 'FAQPage', 'BreadcrumbList'] as $t) {
            $this->assertContains($t, $types, "$slug lacks $t");
        }
        foreach ($g['faqs'] as $f) {
            $this->assertStringContainsString(e($f[0]), $html);
        }
        $this->assertStringContainsString('/blog/' . $slug, $this->get('/sitemap.xml')->getContent());
        $this->assertStringContainsString('/blog/' . $slug, $this->get('/llms.txt')->getContent());
    }

    public function test_brand_variants_are_present(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        foreach (['Compressly Pro', 'compresslypro', 'Compress Free'] as $v) {
            $this->assertStringContainsStringIgnoringCase($v, $home);
        }
        $this->assertStringContainsString('Compressly Pro', $this->get('/llms.txt')->getContent());
        $this->assertStringContainsString('Compressly Pro', $this->get('/about')->getContent());
        $this->assertStringContainsString('"alternateName"', $this->get('/compress')->getContent());
    }

    public function test_no_stale_static_sitemap_file_shadows_the_dynamic_one(): void
    {
        $this->assertFileDoesNotExist(public_path('sitemap.xml'));
    }

    public function test_every_sitemap_url_resolves_and_lastmod_is_real(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertNotFalse(simplexml_load_string($xml), 'sitemap is not valid XML');
        preg_match_all('#<loc>(.*?)</loc>#', $xml, $m);
        $this->assertGreaterThan(25, count($m[1]));
        foreach ($m[1] as $loc) {
            $this->get(parse_url(html_entity_decode($loc), PHP_URL_PATH))->assertOk();
        }
        preg_match_all('#<lastmod>(.*?)</lastmod>#', $xml, $d);
        foreach ($d[1] as $date) {
            $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $date);
        }
        $this->assertStringContainsString('compress-from-url</loc>', $xml);
        $this->assertStringContainsString('/blog/compress-image-to-100kb</loc>', $xml);
    }

    public function test_html_sitemap_lists_every_tool_and_guide(): void
    {
        $html = $this->get('/sitemap')->assertOk()->getContent();
        foreach (config('seo_tools') as $t) {
            $this->assertStringContainsString('href="' . url($t['path']) . '"', $html);
        }
        foreach (\App\Http\Controllers\BlogController::guideIndex() as $slug => $title) {
            $this->assertStringContainsString('/blog/' . $slug, $html);
        }
    }
}
