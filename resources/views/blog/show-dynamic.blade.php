@extends('layouts.page')

@section('title', ($post->meta_title ?? $post->title) . ' | CompresslyPro')
@section('description', $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 150))
@if($post->meta_keywords)
@section('keywords', $post->meta_keywords)
@endif
@section('canonical', $post->canonical_url ?: url('/blog/' . $post->slug))
@section('og_type', 'article')
@section('og_title', $post->title)
@section('og_description', $post->meta_description ?? $post->excerpt)

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="/blog" itemprop="item" class="hover:text-brand-600 transition-colors font-medium"><span itemprop="name">Blog</span></a>
        <meta itemprop="position" content="2">
    </li>
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">{{ $post->title }}</span>
        <meta itemprop="position" content="3">
    </li>
@endsection

@section('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BlogPosting",
    "headline": {{ json_encode($post->title) }},
    "description": {{ json_encode($post->meta_description ?? $post->excerpt) }},
    "author": { "@@type": "Person", "name": {{ json_encode($post->author_name ?? 'CompresslyPro Team') }} },
    "publisher": { "@@type": "Organization", "name": "CompresslyPro", "logo": { "@@type": "ImageObject", "url": "https://compresslypro.com/logo.png" } },
    "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String() }}",
    "dateModified": "{{ $post->updated_at->toIso8601String() }}",
    "url": "{{ url('/blog/' . $post->slug) }}",
    "image": {{ json_encode($post->featured_image ?? ($post->og_image ?? 'https://compresslypro.com/og-image.png')) }},
    "mainEntityOfPage": { "@@type": "WebPage", "@@id": "{{ url('/blog/' . $post->slug) }}" },
    "wordCount": {{ str_word_count(strip_tags($post->content)) }},
    "keywords": {{ json_encode(is_array($post->topics) ? implode(', ', $post->topics) : ($post->meta_keywords ?? '')) }}
}
</script>
{{-- Prism.js for code syntax highlighting --}}
<link href="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-core.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>
@endsection

@section('content')
@php
    $tocItems = $post->table_of_contents_items;
    $shareUrl = urlencode(url('/blog/' . $post->slug));
    $shareTitle = urlencode($post->title);
@endphp

{{-- Reading Progress Bar --}}
<div x-data="{ progress: 0 }" x-init="window.addEventListener('scroll', () => { const h = document.documentElement; const st = h.scrollTop || document.body.scrollTop; const sh = h.scrollHeight - h.clientHeight; progress = (st / sh) * 100; })"
     x-cloak class="fixed top-0 left-0 right-0 z-[60] h-1 bg-transparent pointer-events-none">
    <div class="h-full bg-gradient-to-r from-brand-500 to-indigo-600 transition-all duration-150" :style="`width: ${progress}%`"></div>
</div>

<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10" itemscope itemtype="https://schema.org/BlogPosting">

    {{-- Back to blog link --}}
    <a href="/blog" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-brand-600 font-medium mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Back to Blog
    </a>

    {{-- Header --}}
    <header class="mb-8">
        <div class="flex items-center gap-2 mb-4 flex-wrap">
            @if($post->category)
            <a href="/blog/category/{{ \Illuminate\Support\Str::slug($post->category) }}" class="inline-flex items-center gap-1.5 bg-brand-50 text-brand-700 text-xs font-semibold px-3 py-1.5 rounded-full hover:bg-brand-100 transition-colors border border-brand-100">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                {{ $post->category }}
            </a>
            @endif
            @if(is_array($post->topics))
                @foreach(array_slice($post->topics, 0, 3) as $topic)
                <a href="/blog/tag/{{ \Illuminate\Support\Str::slug($topic) }}" class="inline-block bg-gray-50 text-gray-500 text-xs font-medium px-2.5 py-1.5 rounded-full hover:bg-gray-100 transition-colors">{{ $topic }}</a>
                @endforeach
            @endif
        </div>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight mb-4 text-gray-900" itemprop="headline">
            {{ $post->title }}
        </h1>
        @if($post->subtitle)
        <p class="text-base sm:text-lg text-gray-500 leading-relaxed mb-6">{{ $post->subtitle }}</p>
        @endif

        {{-- Meta Info Bar --}}
        <div class="flex items-center justify-between gap-4 flex-wrap mb-6 pb-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                @if($post->author_name)
                <a href="/blog/author/{{ urlencode($post->author_name) }}" class="flex items-center gap-2.5 group">
                    @if($post->author_avatar)
                    <img src="{{ $post->author_avatar }}" alt="{{ $post->author_name }}" class="w-9 h-9 rounded-full object-cover">
                    @else
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-500 to-indigo-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0">{{ strtoupper(substr($post->author_name, 0, 1)) }}</div>
                    @endif
                    <div class="text-sm">
                        <p class="font-semibold text-gray-700 group-hover:text-brand-600 transition-colors leading-tight">{{ $post->author_name }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $post->published_at ? $post->published_at->format('M j, Y') : $post->created_at->format('M j, Y') }} · {{ $post->reading_time ?? 5 }} min read
                        </p>
                    </div>
                </a>
                @else
                <div class="text-sm text-gray-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $post->published_at ? $post->published_at->format('F j, Y') : $post->created_at->format('F j, Y') }} · {{ $post->reading_time ?? 5 }} min read
                </div>
                @endif
            </div>

            {{-- Share Buttons --}}
            <div class="flex items-center gap-1.5" x-data="{ copied: false }">
                <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-[#1DA1F2] hover:text-white text-gray-500 flex items-center justify-center transition-colors" title="Share on Twitter">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-[#1877F2] hover:text-white text-gray-500 flex items-center justify-center transition-colors" title="Share on Facebook">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-[#0A66C2] hover:text-white text-gray-500 flex items-center justify-center transition-colors" title="Share on LinkedIn">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
                <button x-on:click="navigator.clipboard.writeText('{{ url('/blog/' . $post->slug) }}'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="w-8 h-8 rounded-lg bg-gray-50 hover:bg-brand-600 hover:text-white text-gray-500 flex items-center justify-center transition-colors" title="Copy link">
                    <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    <svg x-show="copied" class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </div>
    </header>

            {{-- Featured Image --}}
            @if($post->featured_image)
            <figure class="mb-8 rounded-2xl overflow-hidden shadow-lg">
                <img src="{{ $post->featured_image }}" alt="{{ $post->featured_image_alt ?? $post->title }}" class="w-full h-auto" itemprop="image">
                @if($post->featured_image_caption)
                <figcaption class="text-center text-sm text-gray-400 mt-3 italic">{{ $post->featured_image_caption }}</figcaption>
                @endif
            </figure>
            @endif

            {{-- Video Embed --}}
            @if($post->video_url)
            <div class="mb-8 aspect-video rounded-2xl overflow-hidden shadow-lg">
                @if(str_contains($post->video_url, 'youtube') || str_contains($post->video_url, 'youtu.be'))
                @php($videoId = preg_replace('/.*(?:v=|youtu\.be\/)([^&\?]+).*/', '$1', $post->video_url))
                <iframe src="https://www.youtube.com/embed/{{ $videoId }}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                @else
                <iframe src="{{ $post->video_url }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                @endif
            </div>
            @endif

            {{-- Mobile TOC Toggle --}}
            @if(!empty($tocItems))
            <div class="mb-6" x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between bg-white rounded-xl border border-gray-200/60 px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Table of Contents
                    </span>
                    <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-transition class="overflow-hidden mt-2" style="display: none;">
                    <nav class="bg-white rounded-xl border border-gray-200/60 p-4 space-y-1 text-sm">
                        @foreach($tocItems as $item)
                        <a href="#{{ $item['id'] }}" @click="open = false" class="block text-gray-600 hover:text-brand-600 hover:bg-brand-50/50 rounded-lg px-2 py-1.5 transition-colors {{ $item['level'] === 3 ? 'pl-5 text-xs' : '' }}">{{ $item['text'] }}</a>
                        @endforeach
                    </nav>
                </div>
            </div>
            @endif

            {{-- Content --}}
            <div class="prose max-w-none mb-8 sm:mb-10" itemprop="articleBody">
                {!! $post->content_with_heading_ids !!}
            </div>

            {{-- Tags --}}
            @if(is_array($post->topics) && !empty($post->topics))
            <div class="flex flex-wrap items-center gap-2 mb-8 pb-8 border-b border-gray-100">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mr-1">Tags</span>
                @foreach($post->topics as $topic)
                <a href="/blog/tag/{{ \Illuminate\Support\Str::slug($topic) }}" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 hover:bg-brand-100 hover:text-brand-700 transition-colors">{{ $topic }}</a>
                @endforeach
            </div>
            @endif

            {{-- Author Box --}}
            @if($post->author_name)
            <div class="bg-gradient-to-br from-gray-50 to-brand-50/40 rounded-2xl p-5 sm:p-6 border border-gray-200/60 mb-6 sm:mb-8">
                <div class="flex items-start gap-4">
                    @if($post->author_avatar)
                    <img src="{{ $post->author_avatar }}" alt="{{ $post->author_name }}" class="w-14 h-14 rounded-full object-cover flex-shrink-0 ring-2 ring-white shadow-sm">
                    @else
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-brand-500 to-indigo-600 text-white flex items-center justify-center text-lg font-bold flex-shrink-0 shadow-sm">{{ strtoupper(substr($post->author_name, 0, 1)) }}</div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <a href="/blog/author/{{ urlencode($post->author_name) }}" class="font-bold text-gray-900 hover:text-brand-600 transition-colors">{{ $post->author_name }}</a>
                            @if($post->author_role)
                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">{{ $post->author_role }}</span>
                            @endif
                        </div>
                        @if($post->author_bio)
                        <p class="text-sm text-gray-600 leading-relaxed mb-3">{{ $post->author_bio }}</p>
                        @endif
                        <div class="flex items-center gap-3">
                            @if($post->author_twitter)
                            <a href="{{ $post->author_twitter }}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-lg bg-white border border-gray-200/60 flex items-center justify-center text-gray-400 hover:text-blue-500 hover:border-blue-200 transition-colors" title="Twitter">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            @endif
                            @if($post->author_linkedin)
                            <a href="{{ $post->author_linkedin }}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-lg bg-white border border-gray-200/60 flex items-center justify-center text-gray-400 hover:text-blue-700 hover:border-blue-200 transition-colors" title="LinkedIn">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Prev/Next Navigation --}}
            @if($prevPost || $nextPost)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-6 sm:mb-8">
                @if($prevPost)
                <a href="/blog/{{ $prevPost->slug }}" class="group bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                    <span class="text-xs text-gray-400 font-semibold flex items-center gap-1.5 mb-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Previous
                    </span>
                    <h4 class="font-bold text-gray-900 group-hover:text-brand-600 transition-colors line-clamp-2 leading-snug">{{ $prevPost->title }}</h4>
                </a>
                @else
                <div></div>
                @endif
                @if($nextPost)
                <a href="/blog/{{ $nextPost->slug }}" class="group bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all text-right">
                    <span class="text-xs text-gray-400 font-semibold flex items-center justify-end gap-1.5 mb-1.5">
                        Next
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </span>
                    <h4 class="font-bold text-gray-900 group-hover:text-brand-600 transition-colors line-clamp-2 leading-snug">{{ $nextPost->title }}</h4>
                </a>
                @endif
            </div>
            @endif

            {{-- CTA --}}
            <div class="relative overflow-hidden bg-gradient-to-br from-brand-600 to-indigo-700 rounded-2xl sm:rounded-3xl p-6 sm:p-10 text-white text-center shadow-xl mb-8 sm:mb-12">
                <div class="absolute -top-12 -right-12 w-40 h-40 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-16 -left-8 w-48 h-48 rounded-full bg-white/5"></div>
                <div class="relative">
                    <h2 class="text-xl sm:text-2xl font-bold mb-3 text-white">Optimize Your Web Images Today</h2>
                    <p class="text-indigo-100/90 mb-6 max-w-lg mx-auto text-sm sm:text-base">Compress JPG, PNG &amp; WebP files up to 90% smaller online for free with CompresslyPro.</p>
                    <a href="/#compress" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl sm:rounded-2xl shadow-lg transition-all text-sm sm:text-base hover:scale-105">
                        Compress Images Now
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            </div>

            {{-- Related Articles --}}
            @if($related->isNotEmpty())
            <div class="mt-8 sm:mt-12">
                <div class="flex items-center gap-2 mb-4 sm:mb-6">
                    <span class="h-px flex-1 bg-gray-200"></span>
                    <h2 class="text-lg sm:text-xl font-extrabold text-gray-900 px-2">Related Articles</h2>
                    <span class="h-px flex-1 bg-gray-200"></span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                    @foreach($related as $relatedPost)
                    <a href="/blog/{{ $relatedPost->slug }}" class="group bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        @if($relatedPost->category)
                        <span class="inline-block bg-brand-50 text-brand-700 text-xs font-semibold px-2.5 py-1 rounded-full mb-2 border border-brand-100">{{ $relatedPost->category }}</span>
                        @endif
                        <h3 class="font-bold text-sm mb-2 group-hover:text-brand-600 transition-colors line-clamp-2 leading-snug">{{ $relatedPost->title }}</h3>
                        <div class="text-xs text-gray-400 mt-3 flex items-center gap-2">
                            <span>📖 {{ $relatedPost->reading_time ?? 3 }} min</span>
                            <span>·</span>
                            <span>👁 {{ number_format($relatedPost->views_count) }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
</article>

{{-- Copy code button script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('article pre').forEach(function(pre) {
        if (pre.querySelector('.copy-btn')) return;
        pre.style.position = 'relative';
        pre.style.overflowX = 'auto';
        var btn = document.createElement('button');
        btn.className = 'copy-btn absolute top-2 right-2 px-2 py-1 rounded-lg bg-slate-700/80 text-white text-xs font-bold transition-opacity';
        btn.textContent = 'Copy';
        btn.addEventListener('click', function() {
            var code = pre.querySelector('code');
            if (code) {
                navigator.clipboard.writeText(code.textContent);
                btn.textContent = '✓ Copied!';
                setTimeout(function() { btn.textContent = 'Copy'; }, 2000);
            }
        });
        pre.appendChild(btn);
        if (window.matchMedia('(hover: hover)').matches) {
            btn.style.opacity = '0';
            pre.addEventListener('mouseenter', function() { btn.style.opacity = '1'; });
            pre.addEventListener('mouseleave', function() { btn.style.opacity = '0'; });
        } else {
            btn.style.opacity = '1';
        }
    });
});
</script>
@endsection
