@extends('layouts.page')

@section('title', 'Blog — Image Optimisation Guides & Tips | CompresslyPro')
@section('description', 'Expert guides on image compression, format comparison, SEO best practices, and web performance optimisation. Learn how to optimise images for websites, email, and social media.')
@section('keywords', 'image optimization blog, image compression guide, webp vs jpg, core web vitals images, image SEO tips, image resizing guide')
@section('canonical', url('/blog'))
@section('og_title', 'CompresslyPro Blog — Image Optimisation Guides & Tips')
@section('og_description', 'Expert guides on image compression, WebP vs JPG vs PNG, image SEO, and web performance. Free practical advice from the CompresslyPro team.')
@section('og_type', 'blog')

@section('head')
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Blog",
    "name": "CompresslyPro Blog",
    "description": "Expert guides on image compression, web performance, and image SEO.",
    "url": "https://compresslypro.com/blog",
    "publisher": { "@type": "Organization", "name": "CompresslyPro", "url": "https://compresslypro.com" },
    "blogPost": [
        { "@type": "BlogPosting", "headline": "The Complete Guide to Image Compression for the Web in 2026", "url": "https://compresslypro.com/blog/how-to-compress-images-for-web", "datePublished": "2026-03-10" },
        { "@type": "BlogPosting", "headline": "WebP vs JPG vs PNG: Which Image Format Should You Use in 2026?", "url": "https://compresslypro.com/blog/webp-vs-jpg-vs-png", "datePublished": "2026-02-20" },
        { "@type": "BlogPosting", "headline": "Image SEO Best Practices: How to Rank Higher with Optimised Images", "url": "https://compresslypro.com/blog/image-seo-best-practices", "datePublished": "2026-02-25" },
        { "@type": "BlogPosting", "headline": "Core Web Vitals: How Images Impact Your Google Rankings", "url": "https://compresslypro.com/blog/core-web-vitals-image-optimization", "datePublished": "2026-03-05" },
        { "@type": "BlogPosting", "headline": "How to Reduce Image Size for Email Attachments and Newsletters", "url": "https://compresslypro.com/blog/reduce-image-size-for-email", "datePublished": "2026-03-01" },
        { "@type": "BlogPosting", "headline": "How to Set Up a Batch Image Compression Workflow", "url": "https://compresslypro.com/blog/batch-image-compression-workflow", "datePublished": "2026-02-18" },
        { "@type": "BlogPosting", "headline": "Best Image Formats for Social Media in 2026", "url": "https://compresslypro.com/blog/best-image-formats-for-social-media", "datePublished": "2025-03-15" },
        { "@type": "BlogPosting", "headline": "How to Add a Watermark to Photos", "url": "https://compresslypro.com/blog/how-to-add-watermark-to-photos", "datePublished": "2025-03-18" },
        { "@type": "BlogPosting", "headline": "How to Optimise Images for WordPress", "url": "https://compresslypro.com/blog/optimize-images-for-wordpress", "datePublished": "2025-03-20" },
        { "@type": "BlogPosting", "headline": "How to Convert Images to PDF", "url": "https://compresslypro.com/blog/convert-images-to-pdf-guide", "datePublished": "2025-03-22" }
    ]
}
</script>
@endverbatim
@endsection

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium">Blog</span>
        <meta itemprop="position" content="2">
    </li>
@endsection

@section('content')
@php
    $featuredPost = \App\Models\Post::published()->featured()->latest('published_at')->first();
    $regularPosts = \App\Models\Post::published()
        ->when($featuredPost, fn($q) => $q->where('id', '!=', $featuredPost->id))
        ->orderBy('published_at', 'desc')
        ->limit(9)
        ->get();
    $gradients = ['from-purple-100 to-purple-50', 'from-green-100 to-green-50', 'from-orange-100 to-orange-50', 'from-pink-100 to-pink-50', 'from-blue-100 to-blue-50', 'from-cyan-100 to-cyan-50', 'from-rose-100 to-rose-50', 'from-indigo-100 to-indigo-50', 'from-amber-100 to-amber-50'];
    $icons = ['🖼️', '🔍', '📧', '⚡', '📦', '📱', '🖊️', '🌐', '📄'];
    $badgeColors = ['purple' => 'bg-purple-100 text-purple-700', 'green' => 'bg-green-100 text-green-700', 'orange' => 'bg-orange-100 text-orange-700', 'pink' => 'bg-pink-100 text-pink-700', 'blue' => 'bg-blue-100 text-blue-700', 'cyan' => 'bg-cyan-100 text-cyan-700', 'rose' => 'bg-rose-100 text-rose-700', 'indigo' => 'bg-indigo-100 text-indigo-700', 'amber' => 'bg-amber-100 text-amber-700'];
    $badgeKeys = array_keys($badgeColors);
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    {{-- Header --}}
    <div class="mb-12 text-center">
        <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-4">Blog & Guides</span>
        <h1 class="text-4xl sm:text-5xl font-extrabold mb-4">Image <span class="gradient-text">Optimisation</span> Guides</h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Practical, expert advice on image compression, web performance, and getting the most out of your images. Written by the CompresslyPro team.
        </p>
    </div>

    {{-- Featured Article --}}
    @if($featuredPost)
    <a href="/blog/{{ $featuredPost->slug }}" class="block bg-gradient-to-br from-brand-600 to-brand-800 rounded-2xl p-8 sm:p-10 mb-10 text-white hover:shadow-2xl transition-shadow group">
        <span class="inline-block bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full mb-4">Featured Guide</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-3 group-hover:underline decoration-2 underline-offset-4">{{ $featuredPost->title }}</h2>
        <p class="text-indigo-100 leading-relaxed max-w-2xl mb-4">
            {{ $featuredPost->excerpt }}
        </p>
        <div class="flex items-center gap-4 text-sm text-indigo-200">
            <span>📅 {{ $featuredPost->published_at ? $featuredPost->published_at->format('F j, Y') : $featuredPost->created_at->format('F j, Y') }}</span>
            <span>·</span>
            <span>📖 {{ $featuredPost->reading_time ?? 5 }} min read</span>
            <span>·</span>
            <span>🏷️ {{ $featuredPost->category }}@if(is_array($featuredPost->topics) && !empty($featuredPost->topics)), {{ implode(', ', $featuredPost->topics) }}@endif</span>
        </div>
    </a>
    @endif

    {{-- Article Grid --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($regularPosts as $i => $post)
        <a href="/blog/{{ $post->slug }}" class="bg-white rounded-2xl border border-gray-200/60 overflow-hidden hover:shadow-lg transition-shadow group">
            <div class="bg-gradient-to-br {{ $gradients[$i % count($gradients)] }} p-6">
                <span class="text-4xl">{{ $icons[$i % count($icons)] }}</span>
            </div>
            <div class="p-6">
                @if($post->category)
                <span class="inline-block {{ $badgeColors[$badgeKeys[$i % count($badgeKeys)]] }} text-xs font-semibold px-2.5 py-1 rounded-full mb-3">{{ $post->category }}</span>
                @endif
                <h3 class="font-bold text-lg mb-2 group-hover:text-brand-600 transition-colors">{{ $post->title }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed mb-3">{{ Str::limit(strip_tags($post->excerpt ?? $post->content), 100) }}</p>
                <div class="text-xs text-gray-400">📅 {{ $post->published_at ? $post->published_at->format('F j, Y') : $post->created_at->format('F j, Y') }} · {{ $post->reading_time ?? 5 }} min read</div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
