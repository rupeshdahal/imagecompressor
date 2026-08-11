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
    <div class="mb-8 sm:mb-10">
        <div class="flex items-center gap-2 text-xs font-semibold text-brand-600 mb-3">
            <span class="h-px w-8 bg-brand-400"></span>
            <span>BLOG & GUIDES</span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-3 text-gray-900">
            Image <span class="gradient-text">Optimisation</span> Guides
        </h1>
        <p class="text-base sm:text-lg text-gray-500 max-w-2xl leading-relaxed">
            Practical, expert advice on image compression, web performance, and getting the most out of your images.
        </p>
    </div>

    {{-- Search Bar --}}
    <div class="max-w-2xl mb-8 sm:mb-10">
        <form action="{{ route('blog') }}" method="GET" class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Search articles..."
                   class="w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm focus:ring-2 focus:ring-brand-500 focus:border-transparent shadow-sm transition-shadow focus:shadow-md">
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
            <a href="/blog/{{ $featuredPost->slug }}" class="group relative block overflow-hidden rounded-2xl mb-6 sm:mb-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-700 via-brand-800 to-indigo-900"></div>
                <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.3) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(255,255,255,0.15) 0%, transparent 40%);"></div>
                <div class="relative p-6 sm:p-10 text-white">
                    <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full mb-4 border border-white/20">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        Featured Guide
                    </span>
                    <h2 class="text-xl sm:text-3xl font-extrabold mb-3 leading-tight group-hover:translate-x-1 transition-transform duration-300">{{ $featuredPost->title }}</h2>
                    <p class="text-indigo-100/90 leading-relaxed max-w-2xl mb-5 text-sm sm:text-base">{{ $featuredPost->excerpt }}</p>
                    <div class="flex items-center gap-3 sm:gap-4 text-xs sm:text-sm text-indigo-200 flex-wrap">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $featuredPost->published_at ? $featuredPost->published_at->format('F j, Y') : $featuredPost->created_at->format('F j, Y') }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.75 6.253 9 7.5 9 9.253m3-3C13.25 6.253 15 7.5 15 9.253M12 14.253v5.5m0-5.5c-1.25 0-3 1.247-3 3m3-3c1.25 0 3 1.247 3 3"/></svg>
                            {{ $featuredPost->reading_time ?? 5 }} min read
                        </span>
                        @if($featuredPost->category)
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z"/></svg>
                            {{ $featuredPost->category }}
                        </span>
                        @endif
                    </div>
                </div>
            </a>
            @endif

            {{-- Article Grid --}}
            @if($posts->isNotEmpty())
            <div class="grid grid-cols-2 lg:grid-cols-2 gap-3 sm:gap-5 lg:gap-6">
                @foreach($posts as $i => $post)
                <a href="/blog/{{ $post->slug }}" class="group bg-white rounded-2xl border border-gray-200/60 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    @if($post->featured_image)
                    <div class="aspect-video bg-gray-100 overflow-hidden relative">
                        <img src="{{ $post->featured_image }}" alt="{{ $post->featured_image_alt ?? $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    @else
                    <div class="bg-gradient-to-br {{ $gradients[$i % count($gradients)] }} p-6 flex items-center justify-center aspect-video relative">
                        <span class="text-4xl opacity-80 group-hover:scale-110 transition-transform duration-300">{{ $icons[$i % count($icons)] }}</span>
                    </div>
                    @endif
                    <div class="p-3 sm:p-5 flex-1 flex flex-col">
                        @if($post->category)
                        <span class="inline-block {{ $badgeColors[$badgeKeys[$i % count($badgeKeys)]] }} text-[10px] sm:text-xs font-semibold px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full mb-2 self-start">{{ $post->category }}</span>
                        @endif
                        <h3 class="font-bold text-sm sm:text-base lg:text-lg mb-1.5 sm:mb-2 group-hover:text-brand-600 transition-colors leading-snug line-clamp-2">{{ $post->title }}</h3>
                        <p class="text-xs sm:text-sm text-gray-500 leading-relaxed mb-3 sm:mb-4 flex-1 line-clamp-2 sm:line-clamp-3 hidden sm:block">{{ Str::limit(strip_tags($post->excerpt ?? $post->content), 120) }}</p>
                        <div class="flex items-center justify-between text-[10px] sm:text-xs text-gray-400 mt-auto pt-2 sm:pt-3 border-t border-gray-100">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $post->published_at ? $post->published_at->format('M j, Y') : $post->created_at->format('M j, Y') }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.75 6.253 9 7.5 9 9.253m3-3C13.25 6.253 15 7.5 15 9.253"/></svg>
                                {{ $post->reading_time ?? 5 }} min
                            </span>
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
            <div class="text-center py-16 sm:py-20">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gray-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-700 mb-2">No articles found</h3>
                <p class="text-gray-400 text-sm mb-6">
                    @if($searchQuery) Try a different search term @else Check back soon for new content @endif
                </p>

                @if($searchQuery)
                <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-5 py-2.5 rounded-xl transition-colors text-sm">Clear Search</a>
                @endif
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-5 lg:sticky lg:top-20 lg:self-start">

            {{-- Newsletter Signup --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-600 to-indigo-700 p-5 sm:p-6 text-white">
                <div class="absolute -top-8 -right-8 w-24 h-24 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-12 -left-4 w-32 h-32 rounded-full bg-white/5"></div>
                <div class="relative">
                    <h3 class="font-bold text-base sm:text-lg mb-1.5">📬 Subscribe</h3>
                    <p class="text-xs sm:text-sm text-indigo-100/90 mb-4 leading-relaxed">Get the latest image optimization tips delivered to your inbox.</p>
                    <form class="space-y-2" onsubmit="event.preventDefault(); this.querySelector('input').value=''; this.querySelector('.sub-btn').textContent='✓ Subscribed!';">
                        <input type="email" required placeholder="your@email.com" class="w-full px-3.5 py-2.5 rounded-lg text-gray-900 text-sm bg-white/95 focus:outline-none focus:ring-2 focus:ring-amber-400 placeholder:text-gray-400">
                        <button type="submit" class="sub-btn w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold py-2.5 rounded-lg text-sm transition-colors">Subscribe Free</button>
                    </form>
                </div>
            </div>

            {{-- Popular Posts --}}
            @if($popularPosts->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-200/60 p-5">
                <h3 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-orange-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.588 2.5 2.5 0 11.984.054c.157-1.062.385-2.146.66-3.064.213-.702.456-1.34.706-1.797.252-.457.476-.682.62-.768.145-.086.27-.094.35-.045.08.049.16.152.214.34.055.187.078.42.078.672 0 .252-.023.504-.078.672-.055.187-.134.291-.214.34-.08.049-.205.041-.35-.045-.144-.086-.368-.311-.62-.768a3.67 3.67 0 01-.706-1.797c-.055-.168-.078-.42-.078-.672 0-.252.023-.485.078-.672.055-.188.134-.291.214-.34.08-.049.205-.041.35.045.145.086.368.311.62.768.25.457.493 1.095.706 1.797.275.918.503 2.002.66 3.064a2.5 2.5 0 11.984-.054c-.157-1.062-.385-2.146-.66-3.064a14.67 14.67 0 00-.706-1.797 4.5 4.5 0 00-.62-.768 2.5 2.5 0 00-.35-.045z" clip-rule="evenodd"/></svg>
                    Popular
                </h3>
                <div class="space-y-3">
                    @foreach($popularPosts as $idx => $post)
                    <a href="/blog/{{ $post->slug }}" class="flex items-start gap-3 group">
                        <span class="text-2xl font-extrabold text-gray-100 group-hover:text-brand-200 transition-colors leading-none">{{ $idx + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-700 group-hover:text-brand-600 transition-colors line-clamp-2 leading-snug">{{ $post->title }}</p>
                            <p class="text-xs text-gray-400 mt-1 flex items-center gap-2">
                                <span>📖 {{ $post->reading_time ?? 3 }} min</span>
                                <span>·</span>
                                <span>👁 {{ number_format($post->views_count) }}</span>
                            </p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Categories --}}
            @if($categories->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-200/60 p-5">
                <h3 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 01-2-2V5a2 2 0 012-2h3.93a2 2 0 011.664.89l.812 1.22A2 2 0 0014.93 6H17a2 2 0 012 2v0"/></svg>
                    Categories
                </h3>
                <div class="space-y-1">
                    @foreach($categories as $category)
                    <a href="/blog/category/{{ $category->slug }}" class="flex items-center justify-between text-sm text-gray-600 hover:text-brand-600 hover:bg-brand-50/50 transition-colors py-2 px-2 -mx-2 rounded-lg">
                        <span class="font-medium">{{ $category->name }}</span>
                        <span class="text-xs text-gray-400 font-mono bg-gray-100 group-hover:bg-brand-100 px-2 py-0.5 rounded-full">{{ \App\Models\Post::published()->where('category', $category->name)->count() }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Tags Cloud --}}
            @if($topics->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-200/60 p-5">
                <h3 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z"/></svg>
                    Tags
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($topics as $topic)
                    <a href="/blog/tag/{{ $topic->slug }}" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 hover:bg-brand-100 hover:text-brand-700 transition-colors">{{ $topic->name }}</a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- RSS Feed --}}
            <a href="/blog/feed.xml" class="block bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-md transition-shadow group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M6.18 15.64a2.18 2.18 0 012.18 2.18C8.36 19 7.38 20 6.18 20C5 20 4 19 4 17.82a2.18 2.18 0 012.18-2.18M4 4.44A15.56 15.56 0 0119.56 20h-2.83A12.73 12.73 0 004 7.27V4.44m0 5.66a9.9 9.9 0 019.9 9.9h-2.83A7.07 7.07 0 004 12.93V10.1z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm text-gray-700 group-hover:text-brand-600 transition-colors">RSS Feed</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Subscribe via RSS</p>
                    </div>
                </div>
            </a>

        </aside>
    </div>
</div>
@endsection
