@extends('layouts.page')

@section('title', isset($category) ? $category->name . ' Articles' : (isset($topic) ? $topic->name . ' Articles' : (isset($authorName) ? $authorName . ' Articles' : 'Blog Archive')) . ' | CompresslyPro')
@section('description', 'Browse all articles' . (isset($category) ? ' in ' . $category->name : (isset($topic) ? ' tagged ' . $topic->name : (isset($authorName) ? ' by ' . $authorName : ''))) . ' on the CompresslyPro blog.')
@section('canonical', url()->current())

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="/blog" itemprop="item" class="hover:text-brand-600 transition-colors font-medium"><span itemprop="name">Blog</span></a>
        <meta itemprop="position" content="2">
    </li>
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">{{ isset($category) ? $category->name : (isset($topic) ? '#' . $topic->name : (isset($authorName) ? $authorName : 'Archive')) }}</span>
        <meta itemprop="position" content="3">
    </li>
@endsection

@section('content')
@php
    $gradients = ['from-purple-100 to-purple-50', 'from-green-100 to-green-50', 'from-orange-100 to-orange-50', 'from-pink-100 to-pink-50', 'from-blue-100 to-blue-50', 'from-cyan-100 to-cyan-50', 'from-rose-100 to-rose-50', 'from-indigo-100 to-indigo-50', 'from-amber-100 to-amber-50'];
    $icons = ['🖼️', '🔍', '📧', '⚡', '📦', '📱', '🖊️', '🌐', '📄'];
    $badgeColors = ['purple' => 'bg-purple-100 text-purple-700', 'green' => 'bg-green-100 text-green-700', 'orange' => 'bg-orange-100 text-orange-700', 'pink' => 'bg-pink-100 text-pink-700', 'blue' => 'bg-blue-100 text-blue-700', 'cyan' => 'bg-cyan-100 text-cyan-700', 'rose' => 'bg-rose-100 text-rose-700', 'indigo' => 'bg-indigo-100 text-indigo-700', 'amber' => 'bg-amber-100 text-amber-700'];
    $badgeKeys = array_keys($badgeColors);

    $pageTitle = isset($category) ? $category->name : (isset($topic) ? $topic->name : (isset($authorName) ? $authorName : 'Archive'));
    $pageIcon = isset($category) ? '📂' : (isset($topic) ? '🏷️' : '✍️');
    $pageDesc = isset($category) ? ($category->description ?? 'All articles in this category.') : (isset($topic) ? ($topic->description ?? 'All articles with this tag.') : 'All articles by this author.');
@endphp
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    {{-- Header --}}
    <div class="mb-6 sm:mb-8">
        <a href="/blog" class="inline-flex items-center gap-1 text-sm text-brand-600 hover:text-brand-700 font-medium mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Blog
        </a>
        <div class="flex items-center gap-3 mb-2">
            <span class="text-2xl sm:text-3xl">{{ $pageIcon }}</span>
            <h1 class="text-2xl sm:text-4xl font-extrabold">{{ $pageTitle }}</h1>
        </div>
        <p class="text-sm sm:text-base text-gray-500">{{ $pageDesc }}</p>
        <p class="text-xs sm:text-sm text-gray-400 mt-2">{{ $posts->total() }} article(s)</p>
    </div>

    <div class="grid lg:grid-cols-[1fr_300px] gap-6 lg:gap-8">

        {{-- Main Content --}}
        <div>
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
                        <span class="inline-block {{ $badgeColors[$badgeKeys[$i % count($badgeKeys)]] }} text-xs font-semibold px-2.5 py-1 rounded-full mb-2 self-start">{{ $post->category }}</span>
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
                <p class="text-gray-500 mb-6">Check back soon for new content in this category.</p>
                <a href="/blog" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-5 py-2.5 rounded-xl transition-colors text-sm">Back to Blog</a>
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-6">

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
                    @foreach($categories as $cat)
                    <a href="/blog/category/{{ $cat->slug }}" class="flex items-center justify-between text-sm text-gray-600 hover:text-brand-600 transition-colors py-1 {{ isset($category) && $category->id === $cat->id ? 'font-bold text-brand-600' : '' }}">
                        <span>{{ $cat->name }}</span>
                        <span class="text-xs text-gray-400 font-mono">{{ \App\Models\Post::published()->where('category', $cat->name)->count() }}</span>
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
                    @foreach($topics as $t)
                    <a href="/blog/tag/{{ $t->slug }}" class="text-xs font-semibold px-3 py-1.5 rounded-full {{ isset($topic) && $topic->id === $t->id ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-brand-100 hover:text-brand-700' }} transition-colors">{{ $t->name }}</a>
                    @endforeach
                </div>
            </div>
            @endif

        </aside>
    </div>
</div>
@endsection
