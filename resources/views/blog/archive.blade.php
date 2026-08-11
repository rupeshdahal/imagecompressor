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
    <div class="mb-8 sm:mb-10">
        <a href="/blog" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-brand-600 font-medium mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Blog
        </a>
        <div class="flex items-center gap-2 text-xs font-semibold text-brand-600 mb-3">
            <span class="h-px w-8 bg-brand-400"></span>
            <span>{{ isset($category) ? 'CATEGORY' : (isset($topic) ? 'TAG' : 'AUTHOR') }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight mb-2 text-gray-900">{{ $pageTitle }}</h1>
        <p class="text-sm sm:text-base text-gray-500 leading-relaxed mb-3">{{ $pageDesc }}</p>
        <p class="text-xs text-gray-400 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            {{ $posts->total() }} article(s)
        </p>
    </div>

    <div class="grid lg:grid-cols-[1fr_300px] gap-6 lg:gap-8">

        {{-- Main Content --}}
        <div>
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
                <p class="text-gray-400 text-sm mb-6">Check back soon for new content in this category.</p>
                <a href="/blog" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-5 py-2.5 rounded-xl transition-colors text-sm">Back to Blog</a>
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-5 lg:sticky lg:top-20 lg:self-start">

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
                    @foreach($categories as $cat)
                    <a href="/blog/category/{{ $cat->slug }}" class="flex items-center justify-between text-sm text-gray-600 hover:text-brand-600 hover:bg-brand-50/50 transition-colors py-2 px-2 -mx-2 rounded-lg {{ isset($category) && $category->id === $cat->id ? 'font-bold text-brand-600 bg-brand-50/50' : '' }}">
                        <span class="font-medium">{{ $cat->name }}</span>
                        <span class="text-xs text-gray-400 font-mono bg-gray-100 px-2 py-0.5 rounded-full">{{ \App\Models\Post::published()->where('category', $cat->name)->count() }}</span>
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
