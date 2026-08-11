@extends('layouts.page')

@section('title', 'Blog — Image Optimisation Guides & Tips | CompresslyPro')
@section('description', 'Expert guides on image compression, format comparison, SEO best practices, and web performance optimisation. Learn how to optimise images for websites, email, and social media.')
@section('keywords', 'image optimization blog, image compression guide, webp vs jpg, core web vitals images, image SEO tips, image resizing guide')
@section('canonical', url('/blog'))
@section('og_title', 'CompresslyPro Blog — Image Optimisation Guides & Tips')
@section('og_description', 'Expert guides on image compression, WebP vs JPG vs PNG, image SEO, and web performance. Free practical advice from the CompresslyPro team.')
@section('og_type', 'blog')

@section('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Blog",
    "name": "CompresslyPro Blog",
    "description": "Expert guides on image compression, web performance, and image SEO.",
    "url": "https://compresslypro.com/blog",
    "publisher": { "@@type": "Organization", "name": "CompresslyPro", "url": "https://compresslypro.com" },
    "blogPost": [
        { "@@type": "BlogPosting", "headline": "The Complete Guide to Image Compression for the Web in 2026", "url": "https://compresslypro.com/blog/how-to-compress-images-for-web", "datePublished": "2026-03-10" },
        { "@@type": "BlogPosting", "headline": "WebP vs JPG vs PNG: Which Image Format Should You Use in 2026?", "url": "https://compresslypro.com/blog/webp-vs-jpg-vs-png", "datePublished": "2026-02-20" },
        { "@@type": "BlogPosting", "headline": "Image SEO Best Practices: How to Rank Higher with Optimised Images", "url": "https://compresslypro.com/blog/image-seo-best-practices", "datePublished": "2026-02-25" },
        { "@@type": "BlogPosting", "headline": "Core Web Vitals: How Images Impact Your Google Rankings", "url": "https://compresslypro.com/blog/core-web-vitals-image-optimization", "datePublished": "2026-03-05" },
        { "@@type": "BlogPosting", "headline": "How to Reduce Image Size for Email Attachments and Newsletters", "url": "https://compresslypro.com/blog/reduce-image-size-for-email", "datePublished": "2026-03-01" },
        { "@@type": "BlogPosting", "headline": "How to Set Up a Batch Image Compression Workflow", "url": "https://compresslypro.com/blog/batch-image-compression-workflow", "datePublished": "2026-02-18" },
        { "@@type": "BlogPosting", "headline": "Best Image Formats for Social Media in 2026", "url": "https://compresslypro.com/blog/best-image-formats-for-social-media", "datePublished": "2025-03-15" },
        { "@@type": "BlogPosting", "headline": "How to Add a Watermark to Photos", "url": "https://compresslypro.com/blog/how-to-add-watermark-to-photos", "datePublished": "2025-03-18" },
        { "@@type": "BlogPosting", "headline": "How to Optimise Images for WordPress", "url": "https://compresslypro.com/blog/optimize-images-for-wordpress", "datePublished": "2025-03-20" },
        { "@@type": "BlogPosting", "headline": "How to Convert Images to PDF", "url": "https://compresslypro.com/blog/convert-images-to-pdf-guide", "datePublished": "2025-03-22" }
    ]
}
</script>
<link rel="alternate" type="application/rss+xml" title="CompresslyPro Blog RSS Feed" href="{{ url('/blog/feed.xml') }}">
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
    $gradients = ['from-purple-100 to-purple-50', 'from-green-100 to-green-50', 'from-orange-100 to-orange-50', 'from-pink-100 to-pink-50', 'from-blue-100 to-blue-50', 'from-cyan-100 to-cyan-50', 'from-rose-100 to-rose-50', 'from-indigo-100 to-indigo-50', 'from-amber-100 to-amber-50'];
    $icons = ['🖼️', '🔍', '📧', '⚡', '📦', '📱', '🖊️', '🌐', '📄'];
    $badgeColors = ['purple' => 'bg-purple-100 text-purple-700', 'green' => 'bg-green-100 text-green-700', 'orange' => 'bg-orange-100 text-orange-700', 'pink' => 'bg-pink-100 text-pink-700', 'blue' => 'bg-blue-100 text-blue-700', 'cyan' => 'bg-cyan-100 text-cyan-700', 'rose' => 'bg-rose-100 text-rose-700', 'indigo' => 'bg-indigo-100 text-indigo-700', 'amber' => 'bg-amber-100 text-amber-700'];
    $badgeKeys = array_keys($badgeColors);
    $searchQuery = request()->get('q', '');
@endphp
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Header --}}
    <div class="mb-6 sm:mb-8 text-center">
        <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-3 sm:mb-4">Blog & Guides</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold mb-3 sm:mb-4">Image <span class="gradient-text">Optimisation</span> Guides</h1>
        <p class="text-base sm:text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed px-2">
            Practical, expert advice on image compression, web performance, and getting the most out of your images.
        </p>
    </div>

    {{-- Search Bar --}}
    <div class="max-w-2xl mx-auto mb-8 sm:mb-10">
        <form action="{{ route('blog') }}" method="GET" class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Search articles..."
                   class="w-full pl-12 pr-4 py-3.5 rounded-2xl border border-gray-200 bg-white text-gray-900 text-sm focus:ring-2 focus:ring-brand-500 focus:border-transparent shadow-sm">
            @if($searchQuery)
            <a href="{{ route('blog') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
            @endif
        </form>
    </div>

    <div class="grid lg:grid-cols-[1fr_300px] gap-6 lg:gap-8">

        {{-- Main Content --}}
        <div>
            @if($searchQuery)
            <p class="text-sm text-gray-500 mb-6">Search results for "<strong>{{ $searchQuery }}</strong>" — {{ $posts->total() }} article(s) found</p>
            @endif

            {{-- Featured Article (only on first page, no search) --}}
            @if($featuredPost && $posts->currentPage() === 1 && !$searchQuery)
            <a href="/blog/{{ $featuredPost->slug }}" class="block bg-gradient-to-br from-brand-600 to-brand-800 rounded-2xl p-6 sm:p-10 mb-6 sm:mb-8 text-white hover:shadow-2xl transition-shadow group">
                <span class="inline-block bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full mb-3 sm:mb-4">Featured Guide</span>
                <h2 class="text-xl sm:text-3xl font-extrabold mb-3 group-hover:underline decoration-2 underline-offset-4">{{ $featuredPost->title }}</h2>
                <p class="text-indigo-100 leading-relaxed max-w-2xl mb-4 text-sm sm:text-base">{{ $featuredPost->excerpt }}</p>
                <div class="flex items-center gap-2 sm:gap-4 text-xs sm:text-sm text-indigo-200 flex-wrap">
                    <span>📅 {{ $featuredPost->published_at ? $featuredPost->published_at->format('F j, Y') : $featuredPost->created_at->format('F j, Y') }}</span>
                    <span>·</span>
                    <span>📖 {{ $featuredPost->reading_time ?? 5 }} min read</span>
                    <span>·</span>
                    <span>🏷️ {{ $featuredPost->category }}</span>
                </div>
            </a>
            @endif

            {{-- Article Grid --}}
            @if($posts->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                @foreach($posts as $i => $post)
                <a href="/blog/{{ $post->slug }}" class="bg-white rounded-2xl border border-gray-200/60 overflow-hidden hover:shadow-lg transition-shadow group flex flex-col">
                    @if($post->featured_image)
                    <div class="aspect-video bg-gray-100 overflow-hidden">
                        <img src="{{ $post->featured_image }}" alt="{{ $post->featured_image_alt ?? $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                    </div>
                    @else
                    <div class="bg-gradient-to-br {{ $gradients[$i % count($gradients)] }} p-6 flex items-center justify-center aspect-video">
                        <span class="text-4xl">{{ $icons[$i % count($icons)] }}</span>
                    </div>
                    @endif
                    <div class="p-4 sm:p-5 flex-1 flex flex-col">
                        @if($post->category)
                        <a href="/blog/category/{{ \Illuminate\Support\Str::slug($post->category) }}" class="inline-block {{ $badgeColors[$badgeKeys[$i % count($badgeKeys)]] }} text-xs font-semibold px-2.5 py-1 rounded-full mb-2 self-start hover:opacity-80 transition-opacity">{{ $post->category }}</a>
                        @endif
                        <h3 class="font-bold text-base sm:text-lg mb-2 group-hover:text-brand-600 transition-colors">{{ $post->title }}</h3>
                        <p class="text-sm text-gray-500 leading-relaxed mb-3 flex-1 line-clamp-3">{{ Str::limit(strip_tags($post->excerpt ?? $post->content), 120) }}</p>
                        <div class="flex items-center justify-between text-xs text-gray-400 mt-auto">
                            <span>📅 {{ $post->published_at ? $post->published_at->format('M j, Y') : $post->created_at->format('M j, Y') }}</span>
                            <span>📖 {{ $post->reading_time ?? 5 }} min</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8 sm:mt-10">
                {{ $posts->withQueryString()->links('pagination::tailwind') }}
            </div>
            @else
            <div class="text-center py-20">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">No articles found</h3>
                <p class="text-gray-500 mb-6">
                    @if($searchQuery) Try a different search term @else Check back soon for new content @endif
                </p>

                @if($searchQuery)
                <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-5 py-2.5 rounded-xl transition-colors text-sm">Clear Search</a>
                @endif
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-6">

            {{-- Newsletter Signup --}}
            <div class="bg-gradient-to-br from-brand-600 to-indigo-700 rounded-2xl p-5 sm:p-6 text-white">
                <h3 class="font-bold text-base sm:text-lg mb-2">📬 Subscribe</h3>
                <p class="text-xs sm:text-sm text-indigo-100 mb-4">Get the latest image optimization tips delivered to your inbox.</p>
                <form class="space-y-2" onsubmit="event.preventDefault(); this.querySelector('input').value=''; this.querySelector('.sub-btn').textContent='✓ Subscribed!';">
                    <input type="email" required placeholder="your@email.com" class="w-full px-3 py-2.5 rounded-lg text-gray-900 text-sm bg-white/95 focus:outline-none focus:ring-2 focus:ring-amber-400">
                    <button type="submit" class="sub-btn w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold py-2.5 rounded-lg text-sm transition-colors">Subscribe Free</button>
                </form>
            </div>

            {{-- Popular Posts --}}
            @if($popularPosts->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-200/60 p-5">
                <h3 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-4">🔥 Popular</h3>
                <div class="space-y-3">
                    @foreach($popularPosts as $idx => $post)
                    <a href="/blog/{{ $post->slug }}" class="flex items-start gap-3 group">
                        <span class="text-lg font-extrabold text-gray-200 group-hover:text-brand-300 transition-colors">{{ $idx + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-700 group-hover:text-brand-600 transition-colors line-clamp-2">{{ $post->title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">📖 {{ $post->reading_time ?? 3 }} min · 👁 {{ number_format($post->views_count) }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Categories --}}
            @if($categories->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-200/60 p-5">
                <h3 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-4">📂 Categories</h3>
                <div class="space-y-1.5">
                    @foreach($categories as $category)
                    <a href="/blog/category/{{ $category->slug }}" class="flex items-center justify-between text-sm text-gray-600 hover:text-brand-600 transition-colors py-1">
                        <span>{{ $category->name }}</span>
                        <span class="text-xs text-gray-400 font-mono">{{ \App\Models\Post::published()->where('category', $category->name)->count() }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Tags Cloud --}}
            @if($topics->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-200/60 p-5">
                <h3 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-4">🏷️ Tags</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($topics as $topic)
                    <a href="/blog/tag/{{ $topic->slug }}" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 hover:bg-brand-100 hover:text-brand-700 transition-colors">{{ $topic->name }}</a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- RSS Feed --}}
            <div class="bg-white rounded-2xl border border-gray-200/60 p-5">
                <h3 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-3">📡 RSS Feed</h3>
                <a href="/blog/feed.xml" class="inline-flex items-center gap-2 text-sm text-brand-600 hover:text-brand-700 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6.18 15.64a2.18 2.18 0 012.18 2.18C8.36 19 7.38 20 6.18 20C5 20 4 19 4 17.82a2.18 2.18 0 012.18-2.18M4 4.44A15.56 15.56 0 0119.56 20h-2.83A12.73 12.73 0 004 7.27V4.44m0 5.66a9.9 9.9 0 019.9 9.9h-2.83A7.07 7.07 0 004 12.93V10.1z"/></svg>
                    Subscribe via RSS
                </a>
            </div>

        </aside>
    </div>
</div>
@endsection
