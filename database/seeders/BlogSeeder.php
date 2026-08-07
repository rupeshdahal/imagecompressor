<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'How to Compress Images for Web: Ultimate Guide 2026',
                'slug' => 'how-to-compress-images-for-web',
                'excerpt' => 'Learn actionable strategies to reduce image file size by up to 90% without compromising visual quality, boosting website speed and Core Web Vitals.',
                'meta_description' => 'Learn actionable strategies to reduce image file size by up to 90% without compromising visual quality, boosting website speed and Core Web Vitals.',
                'content' => '<h2>Why Web Image Optimization is Critical</h2>
<p>Large images are the single biggest cause of slow webpage loading times. Optimizing your website graphics directly improves page speed, reduces bounce rates, and boosts your search rankings.</p>
<h2>Key Compression Techniques</h2>
<ul>
<li><strong>Use Modern Formats:</strong> Convert legacy PNG and JPG files to WebP.</li>
<li><strong>Lossy vs Lossless:</strong> Choose lossy compression for photos and lossless for graphic logos.</li>
<li><strong>Dimensions Guard:</strong> Resize oversized 4K camera photos to display dimensions before uploading.</li>
</ul>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'WebP vs JPG vs PNG: Which Image Format Should You Use?',
                'slug' => 'webp-vs-jpg-vs-png',
                'excerpt' => 'Detailed comparison of WebP, JPG, and PNG image formats. Learn when to use each format for optimal web performance.',
                'meta_description' => 'Detailed comparison of WebP, JPG, and PNG image formats. Learn when to use each format for optimal web performance.',
                'content' => '<h2>Format Comparison Overview</h2>
<p>Selecting the right image format is essential for balancing visual fidelity and file size.</p>
<h2>WebP</h2>
<p>WebP provides superior lossy and lossless compression for web images. Developed by Google, it achieves 25–35% smaller file sizes than JPG.</p>
<h2>JPG (JPEG)</h2>
<p>Ideal for photographical content with millions of colors where slight lossy compression is imperceptible.</p>
<h2>PNG</h2>
<p>Lossless format designed for graphics with transparent backgrounds, crisp line art, and typography.</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Image SEO Best Practices: Ranking Images on Google',
                'slug' => 'image-seo-best-practices',
                'excerpt' => 'Master image search engine optimization with descriptive alt text, structured schemas, responsive srcsets, and fast load speeds.',
                'meta_description' => 'Master image search engine optimization with descriptive alt text, structured schemas, responsive srcsets, and fast load speeds.',
                'content' => '<h2>Key Image SEO Factors</h2>
<p>Search engines index images based on file names, alt text, surrounding text context, and load performance.</p>
<h2>Optimization Checklist</h2>
<ul>
<li>Use descriptive keyword file names (e.g. <code>compress-jpg-online.webp</code>).</li>
<li>Write meaningful alt attributes for accessibility and web crawlers.</li>
<li>Include Schema.org JSON-LD structured data.</li>
</ul>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'How to Reduce Image Size for Email Newsletters',
                'slug' => 'reduce-image-size-for-email',
                'excerpt' => 'Prevent email clipping and slow loading in Gmail and Outlook by optimizing newsletter header images and graphics.',
                'meta_description' => 'Prevent email clipping and slow loading in Gmail and Outlook by optimizing newsletter header images and graphics.',
                'content' => '<h2>Email Size Limits</h2>
<p>Email clients like Gmail clip messages larger than 102KB. Heavy images cause high spam rates and slow rendering on mobile devices.</p>
<h2>Best Practices for Email Images</h2>
<ul>
<li>Keep image width under 600px–800px.</li>
<li>Compress image weight under 100KB per graphic.</li>
<li>Use JPG or compressed PNG for broad client compatibility.</li>
</ul>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Core Web Vitals & Image Optimization Guide',
                'slug' => 'core-web-vitals-image-optimization',
                'excerpt' => 'Improve LCP (Largest Contentful Paint) and CLS (Cumulative Layout Shift) scores by optimizing image delivery.',
                'meta_description' => 'Improve LCP (Largest Contentful Paint) and CLS (Cumulative Layout Shift) scores by optimizing image delivery.',
                'content' => '<h2>Understanding Largest Contentful Paint (LCP)</h2>
<p>Hero banner images often trigger poor LCP scores. Optimizing image delivery ensures instant rendering and high Google Lighthouse performance.</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Batch Image Compression Workflow for Designers',
                'slug' => 'batch-image-compression-workflow',
                'excerpt' => 'How to compress up to 20 images simultaneously to save hours of manual design work.',
                'meta_description' => 'How to compress up to 20 images simultaneously to save hours of manual design work.',
                'content' => '<h2>Automate Your Image Workflow</h2>
<p>Batch compression allows designers and e-commerce store owners to process multiple photos in one click and download them in a single ZIP file.</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Best Image Formats for Social Media Graphics',
                'slug' => 'best-image-formats-for-social-media',
                'excerpt' => 'Recommended image dimensions and formats for Instagram, Facebook, LinkedIn, Twitter, and Pinterest.',
                'meta_description' => 'Recommended image dimensions and formats for Instagram, Facebook, LinkedIn, Twitter, and Pinterest.',
                'content' => '<h2>Social Media Graphic Specs</h2>
<p>Avoid blurry uploads by preparing your images in exact aspect ratios and optimal file weights.</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'How to Add Watermark to Photos Online Free',
                'slug' => 'how-to-add-watermark-to-photos',
                'excerpt' => 'Protect your digital photography and brand identity by adding custom text or image watermarks.',
                'meta_description' => 'Protect your digital photography and brand identity by adding custom text or image watermarks.',
                'content' => '<h2>Protect Your Content</h2>
<p>Adding subtle copyright watermarks deters unauthorized copying while maintaining professional visual appeal.</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Optimize Images for WordPress: Speed Up Your Site',
                'slug' => 'optimize-images-for-wordpress',
                'excerpt' => 'Step-by-step guide to shrinking image sizes before uploading to WordPress Media Library.',
                'meta_description' => 'Step-by-step guide to shrinking image sizes before uploading to WordPress Media Library.',
                'content' => '<h2>Speed Up WordPress</h2>
<p>Compressing images before uploading prevents WordPress media bloat and keeps your MySQL database lean and responsive.</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Convert Images to PDF: Free Step-by-Step Guide',
                'slug' => 'convert-images-to-pdf-guide',
                'excerpt' => 'How to combine multiple JPG and PNG images into a single clean PDF document online.',
                'meta_description' => 'How to combine multiple JPG and PNG images into a single clean PDF document online.',
                'content' => '<h2>Combine Photos into PDF</h2>
<p>Easily convert scanned receipts, documents, and portfolio images into standardized PDF documents.</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
        ];

        foreach ($posts as $data) {
            Post::firstOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
