@extends('layouts.page')

@section('title', ($post->meta_title ?? $post->title) . ' | CompresslyPro')
@section('description', $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 150))
@if($post->meta_keywords)
@section('keywords', $post->meta_keywords)
@endif
@section('canonical', url('/blog/' . $post->slug))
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
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    "headline": {{ json_encode($post->title) }},
    "description": {{ json_encode($post->meta_description ?? $post->excerpt) }},
    "author": { "@type": "Organization", "name": "CompresslyPro", "url": "https://compresslypro.com" },
    "publisher": { "@type": "Organization", "name": "CompresslyPro", "logo": { "@type": "ImageObject", "url": "https://compresslypro.com/logo.png" } },
    "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String() }}",
    "dateModified": "{{ $post->updated_at->toIso8601String() }}",
    "url": "{{ url('/blog/' . $post->slug) }}",
    "image": "https://compresslypro.com/og-image.png",
    "mainEntityOfPage": { "@type": "WebPage", "@id": "{{ url('/blog/' . $post->slug) }}" },
    "wordCount": {{ str_word_count(strip_tags($post->content)) }},
    "isPartOf": { "@type": "Blog", "name": "CompresslyPro Blog", "url": "https://compresslypro.com/blog" },
    "keywords": {{ json_encode(is_array($post->topics) ? implode(', ', $post->topics) : ($post->meta_keywords ?? '')) }}
}
</script>
@endverbatim
@endsection

@section('content')
@php
    $related = \App\Models\Post::published()
        ->where('id', '!=', $post->id)
        ->orderBy('published_at', 'desc')
        ->limit(2)
        ->get();
@endphp
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12" itemscope itemtype="https://schema.org/BlogPosting">
    {{-- Header --}}
    <header class="mb-10">
        <div class="flex items-center gap-3 mb-4">
            @if($post->category)
            <span class="inline-block bg-brand-100 text-brand-700 text-xs font-semibold px-3 py-1 rounded-full">{{ $post->category }}</span>
            @endif
            @if(is_array($post->topics))
                @foreach(array_slice($post->topics, 0, 2) as $topic)
                <span class="inline-block bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-1 rounded-full">{{ $topic }}</span>
                @endforeach
            @endif
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4 text-gray-900" itemprop="headline">
            {{ $post->title }}
        </h1>
        @if($post->subtitle)
        <p class="text-lg text-gray-600 leading-relaxed border-l-4 border-brand-200 pl-4 mb-6">{{ $post->subtitle }}</p>
        @endif
        <div class="flex items-center gap-4 text-sm text-gray-400 mb-6">
            <time itemprop="datePublished" datetime="{{ $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String() }}">
                📅 {{ $post->published_at ? $post->published_at->format('F j, Y') : $post->created_at->format('F j, Y') }}
            </time>
            <span>·</span>
            <span>📖 {{ $post->reading_time ?? 5 }} min read</span>
            <span>·</span>
            <span>By {{ $post->author_name ?? 'CompresslyPro Team' }}</span>
        </div>
    </header>

    {{-- Content --}}
    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 prose max-w-none mb-12" itemprop="articleBody">
        {!! $post->content !!}
    </div>

    {{-- Call to action --}}
    <div class="bg-gradient-to-r from-brand-600 to-indigo-700 rounded-3xl p-8 sm:p-10 text-white text-center shadow-xl mb-12">
        <h2 class="text-2xl font-bold mb-3 text-white">Optimize Your Web Images Today</h2>
        <p class="text-indigo-100 mb-6 max-w-lg mx-auto">Compress JPG, PNG &amp; WebP files up to 90% smaller online for free with CompresslyPro.</p>
        <a href="/#compress" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold px-8 py-3.5 rounded-2xl shadow-lg transition-all text-base">
            Compress Images Now &rarr;
        </a>
    </div>

    {{-- Related Articles --}}
    @if($related->isNotEmpty())
    <div class="mt-12">
        <h2 class="text-2xl font-extrabold mb-6">Related Articles</h2>
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach($related as $relatedPost)
            <a href="/blog/{{ $relatedPost->slug }}" class="bg-white rounded-2xl border border-gray-200/60 p-6 hover:shadow-lg transition-shadow group">
                @if($relatedPost->category)
                <span class="inline-block bg-brand-100 text-brand-700 text-xs font-semibold px-2.5 py-1 rounded-full mb-3">{{ $relatedPost->category }}</span>
                @endif
                <h3 class="font-bold mb-2 group-hover:text-brand-600 transition-colors">{{ $relatedPost->title }}</h3>
                <p class="text-sm text-gray-500">{{ Str::limit(strip_tags($relatedPost->excerpt ?? $relatedPost->content), 100) }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</article>
@endsection
