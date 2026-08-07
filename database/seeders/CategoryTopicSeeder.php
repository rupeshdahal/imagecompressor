<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class CategoryTopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'SEO & Ranking', 'slug' => 'seo-ranking', 'color' => '#6366f1', 'description' => 'Image SEO, schema markup, and search engine optimization guides.'],
            ['name' => 'Image Optimization', 'slug' => 'image-optimization', 'color' => '#10b981', 'description' => 'Compression techniques and web performance tips.'],
            ['name' => 'Format Guides', 'slug' => 'format-guides', 'color' => '#3b82f6', 'description' => 'WebP, JPG, PNG, GIF, and PDF format comparisons.'],
            ['name' => 'Design Workflow', 'slug' => 'design-workflow', 'color' => '#ec4899', 'description' => 'E-commerce, social media, and designer image workflows.'],
            ['name' => 'Web Performance', 'slug' => 'web-performance', 'color' => '#f59e0b', 'description' => 'Core Web Vitals, LCP optimization, and PageSpeed metrics.'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $topics = [
            ['name' => 'WebP', 'slug' => 'webp', 'description' => 'Modern WebP image format optimization.'],
            ['name' => 'JPG', 'slug' => 'jpg', 'description' => 'JPEG compression and sizing.'],
            ['name' => 'PNG', 'slug' => 'png', 'description' => 'Lossless PNG graphics and transparency.'],
            ['name' => 'PDF', 'slug' => 'pdf', 'description' => 'PDF document conversion and processing.'],
            ['name' => 'SEO', 'slug' => 'seo', 'description' => 'Google search engine optimization strategies.'],
            ['name' => 'Core Web Vitals', 'slug' => 'core-web-vitals', 'description' => 'LCP, CLS, and page load performance.'],
            ['name' => 'WordPress', 'slug' => 'wordpress', 'description' => 'WordPress media library image compression.'],
            ['name' => 'Email', 'slug' => 'email', 'description' => 'Email newsletter header image sizing.'],
            ['name' => 'Batch', 'slug' => 'batch', 'description' => 'Multi-file batch processing workflow.'],
            ['name' => 'Watermark', 'slug' => 'watermark', 'description' => 'Digital copyright watermark stamping.'],
        ];

        foreach ($topics as $top) {
            Topic::firstOrCreate(['slug' => $top['slug']], $top);
        }
    }
}
