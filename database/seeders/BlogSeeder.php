<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    private array $routeMap = [
        "{{ route('tool.compress') }}" => '/compress',
        "{{ route('tool.convert') }}" => '/convert',
        "{{ route('tool.resize') }}" => '/resize',
        "{{ route('tool.watermark') }}" => '/watermark',
        "{{ route('tool.batch') }}" => '/batch-compress',
        "{{ route('tool.img2pdf') }}" => '/image-to-pdf',
        "{{ route('tool.pdf2img') }}" => '/pdf-to-image',
    ];

    private function extractContent(string $blade): string
    {
        $viewPath = resource_path("views/blog/{$blade}.blade.php");
        $raw = file_get_contents($viewPath);

        // Extract the prose content block
        if (preg_match('/<div class="prose max-w-none">\s*(.*?)\s*<\/div>\s*<\/div>/s', $raw, $m)) {
            $html = $m[1];
        } else {
            $html = '<p>Content unavailable.</p>';
        }

        // Replace Blade route calls with actual URLs
        foreach ($this->routeMap as $bladeRoute => $url) {
            $html = str_replace($bladeRoute, $url, $html);
        }

        return trim($html);
    }

    private function extractSection(string $blade, string $section): ?string
    {
        $viewPath = resource_path("views/blog/{$blade}.blade.php");
        $raw = file_get_contents($viewPath);

        // Match @section('name', 'value') single-line format
        if (preg_match("/@section\(['\"]{$section}['\"],\s*['\"](.+?)['\"]\)/", $raw, $m)) {
            return $m[1];
        }

        return null;
    }

    public function run(): void
    {
        $posts = [
            [
                'title' => 'The Complete Guide to Image Compression for the Web in 2026',
                'slug' => 'how-to-compress-images-for-web',
                'subtitle' => 'Everything you need to know about compressing images for websites — formats, quality settings, Core Web Vitals, and practical step-by-step techniques.',
                'category' => 'Image Optimization',
                'topics' => ['Compression', 'Web Performance', 'Core Web Vitals', 'WebP'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'How to Compress Images for the Web — Complete 2026 Guide | CompresslyPro',
                'meta_description' => 'Learn how to compress images for websites in 2026. Covers format selection, quality settings, Core Web Vitals, lazy loading, and step-by-step compression techniques for faster page loads.',
                'meta_keywords' => 'how to compress images for web, image compression guide, reduce image file size website, image optimization web performance, compress photos for website',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => true,
                'is_pinned' => true,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2026-03-10',
            ],
            [
                'title' => 'WebP vs JPG vs PNG: Which Image Format Should You Use in 2026?',
                'slug' => 'webp-vs-jpg-vs-png',
                'subtitle' => 'Choosing the right image format can make the difference between a fast, visually sharp website and a sluggish one.',
                'category' => 'Format Guides',
                'topics' => ['WebP', 'JPG', 'PNG'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'WebP vs JPG vs PNG — Format Comparison Guide 2026 | CompresslyPro',
                'meta_description' => 'Comprehensive comparison of WebP, JPG, and PNG image formats. Learn file size differences, quality trade-offs, browser support, transparency, and when to use each format.',
                'meta_keywords' => 'webp vs jpg vs png, webp vs jpeg, image format comparison, best image format for web, png vs jpg, when to use webp',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2026-02-20',
            ],
            [
                'title' => 'Image SEO Best Practices: How to Rank Higher with Optimised Images',
                'slug' => 'image-seo-best-practices',
                'subtitle' => 'Google Images is the second largest search engine in the world. Properly optimised images can drive significant organic traffic to your website.',
                'category' => 'SEO & Ranking',
                'topics' => ['SEO', 'Core Web Vitals'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'Image SEO Best Practices — Rank Higher with Optimised Images | CompresslyPro',
                'meta_description' => 'Learn image SEO best practices for 2026: alt text, file naming, structured data, lazy loading, compression, and sitemaps. Boost your search rankings with properly optimised images.',
                'meta_keywords' => 'image SEO, image alt text, image file names SEO, optimize images for search, image sitemap, image structured data',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2026-02-25',
            ],
            [
                'title' => 'How to Reduce Image Size for Email Attachments and Newsletters',
                'slug' => 'reduce-image-size-for-email',
                'subtitle' => 'Sending large images by email is one of the most common everyday challenges. Attachment size limits, slow loading newsletters, and bounced emails are all caused by oversized images.',
                'category' => 'Image Optimization',
                'topics' => ['Email', 'Compression'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'How to Reduce Image Size for Email — Practical Guide | CompresslyPro',
                'meta_description' => 'Learn how to reduce image file sizes for email attachments and newsletters. Covers size limits, compression techniques, format selection, and best practices for Outlook, Gmail, and Apple Mail.',
                'meta_keywords' => 'reduce image size for email, compress photos for email, email image size limit, compress images gmail outlook, email attachment too large',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2026-03-01',
            ],
            [
                'title' => 'Core Web Vitals: How Images Impact Your Google Rankings',
                'slug' => 'core-web-vitals-image-optimization',
                'subtitle' => 'Core Web Vitals (CWV) are Google\'s standardised metrics for measuring user experience. Images are the most common cause of poor CWV scores.',
                'category' => 'Web Performance',
                'topics' => ['Core Web Vitals', 'SEO', 'WebP'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'Core Web Vitals & Image Optimisation — SEO Performance Guide | CompresslyPro',
                'meta_description' => 'Learn how images impact Core Web Vitals (LCP, CLS, INP) and what to do about it. Practical guide to image optimisation for better Google rankings in 2026.',
                'meta_keywords' => 'core web vitals images, LCP image optimization, improve LCP, cumulative layout shift images, image optimization Google ranking',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2026-03-05',
            ],
            [
                'title' => 'How to Set Up a Batch Image Compression Workflow',
                'slug' => 'batch-image-compression-workflow',
                'subtitle' => 'Compressing images one at a time is tedious and inconsistent. Whether you\'re a web designer, photographer, or developer, you need a batch workflow.',
                'category' => 'Design Workflow',
                'topics' => ['Batch', 'Compression'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'How to Set Up a Batch Image Compression Workflow | CompresslyPro',
                'meta_description' => 'Learn how to efficiently compress multiple images at once with a batch workflow. Covers batch tools, quality settings, naming conventions, and automation tips for designers and developers.',
                'meta_keywords' => 'batch image compression workflow, compress multiple images at once, bulk image optimizer, batch photo processing, image compression workflow designers',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2026-02-18',
            ],
            [
                'title' => 'Best Image Formats for Social Media in 2025 — Complete Size Guide',
                'slug' => 'best-image-formats-for-social-media',
                'subtitle' => 'Every social media platform has different image size requirements. Using the wrong dimensions means your images get cropped, stretched, or compressed by the platform.',
                'category' => 'Design Workflow',
                'topics' => ['WebP', 'JPG', 'PNG'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'Best Image Formats for Social Media in 2026 — Complete Size Guide | CompresslyPro',
                'meta_description' => 'Learn the best image formats and exact dimensions for Facebook, Instagram, Twitter/X, LinkedIn, and Pinterest in 2026. Optimise your social media images for maximum engagement.',
                'meta_keywords' => 'social media image sizes, best image format social media, instagram image size, facebook image dimensions, twitter image size 2026',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2025-03-15',
            ],
            [
                'title' => 'How to Add a Watermark to Photos — Protect Your Images Online',
                'slug' => 'how-to-add-watermark-to-photos',
                'subtitle' => 'Image theft is rampant on the internet. Adding a watermark is one of the most effective ways to protect your work and build brand recognition.',
                'category' => 'Design Workflow',
                'topics' => ['Watermark'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'How to Add a Watermark to Photos — Protect Your Images Online | CompresslyPro',
                'meta_description' => 'Learn how to add text watermarks to your photos to protect them from theft. Step-by-step guide with best practices for watermark placement, opacity, and font settings.',
                'meta_keywords' => 'how to add watermark to photo, watermark photos online free, protect photos watermark, watermark placement guide, photo watermark text',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2025-03-18',
            ],
            [
                'title' => 'How to Optimise Images for WordPress — Speed Up Your Website',
                'slug' => 'optimize-images-for-wordpress',
                'subtitle' => 'Images are typically the heaviest assets on a WordPress site, accounting for 40–60% of total page weight. Properly optimised images can cut your page load time in half.',
                'category' => 'Web Performance',
                'topics' => ['WordPress', 'Core Web Vitals', 'WebP'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'How to Optimise Images for WordPress — Speed Up Your Website | CompresslyPro',
                'meta_description' => 'Complete guide to optimising images for WordPress. Reduce page load times, improve Core Web Vitals, and boost SEO with properly compressed and sized images.',
                'meta_keywords' => 'optimize images wordpress, wordpress image compression, wordpress image optimization, webp wordpress, wordpress page speed images',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2025-03-20',
            ],
            [
                'title' => 'How to Convert Images to PDF — Complete Step-by-Step Guide',
                'slug' => 'convert-images-to-pdf-guide',
                'subtitle' => 'Need to convert photos or screenshots into a PDF document? Whether you\'re compiling scanned pages, creating a photo album, or preparing documents for email, converting images to PDF is straightforward.',
                'category' => 'Format Guides',
                'topics' => ['PDF'],
                'author_name' => 'CompresslyPro Team',
                'author_role' => 'Editorial Team',
                'meta_title' => 'How to Convert Images to PDF — Complete Step-by-Step Guide | CompresslyPro',
                'meta_description' => 'Learn how to convert single or multiple images (JPG, PNG, WebP) to PDF documents. Choose page sizes, orientation, and merge multiple images into one professional PDF.',
                'meta_keywords' => 'convert images to pdf, jpg to pdf guide, png to pdf, merge images pdf, image to pdf online free, photos to pdf document',
                'robots_meta' => 'index, follow',
                'schema_type' => 'BlogPosting',
                'twitter_card_type' => 'summary_large_image',
                'is_featured' => false,
                'is_pinned' => false,
                'status' => 'published',
                'is_published' => true,
                'published_at' => '2025-03-22',
            ],
        ];

        foreach ($posts as $data) {
            $data['content'] = $this->extractContent($data['slug']);
            $data['excerpt'] = $data['subtitle'];

            Post::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
