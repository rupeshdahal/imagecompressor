@extends('layouts.page')

@section('title', $post->title . ' | CompresslyPro Blog')
@section('description', $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 150))
@section('canonical', url('/blog/' . $post->slug))
@section('og_type', 'article')
@section('og_title', $post->title)
@section('og_description', $post->meta_description ?? $post->excerpt)

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12" itemscope itemtype="https://schema.org/BlogPosting">
    {{-- Header --}}
    <header class="mb-10 text-center">
        <div class="inline-flex items-center gap-2 bg-brand-50 text-brand-700 text-xs sm:text-sm font-semibold px-4 py-1.5 rounded-full mb-4">
            📚 CompresslyPro Guide
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4 text-gray-900" itemprop="headline">
            {{ $post->title }}
        </h1>
        <div class="flex items-center justify-center gap-4 text-sm text-gray-500">
            <time itemprop="datePublished" datetime="{{ $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String() }}">
                Published {{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
            </time>
            <span>•</span>
            <span>CompresslyPro Team</span>
        </div>
    </header>

    {{-- Content --}}
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-xl p-8 sm:p-12 prose max-w-none mb-12" itemprop="articleBody">
        {!! $post->content !!}
    </div>

    {{-- Call to action --}}
    <div class="bg-gradient-to-r from-brand-600 to-indigo-700 rounded-3xl p-8 sm:p-10 text-white text-center shadow-xl">
        <h2 class="text-2xl font-bold mb-3 text-white">Optimize Your Web Images Today</h2>
        <p class="text-indigo-100 mb-6 max-w-lg mx-auto">Compress JPG, PNG &amp; WebP files up to 90% smaller online for free with CompresslyPro.</p>
        <a href="/#compress" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold px-8 py-3.5 rounded-2xl shadow-lg transition-all text-base">
            Compress Images Now &rarr;
        </a>
    </div>
</article>
@endsection
