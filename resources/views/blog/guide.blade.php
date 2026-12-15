@extends('layouts.page')

@php
    $base = rtrim(config('app.url'), '/');
    $url = $base . '/blog/' . $slug;
    $tool = config('seo_tools.' . $g['tool']);
    $published = $g['published'] ?? '2026-12-15';
    $legacy = [
        'how-to-compress-images-for-web' => 'How to Compress Images for the Web',
        'webp-vs-jpg-vs-png' => 'WebP vs JPG vs PNG: Format Comparison',
        'reduce-image-size-for-email' => 'How to Reduce Image Size for Email',
        'best-image-formats-for-social-media' => 'Best Image Formats for Social Media',
        'core-web-vitals-image-optimization' => 'Core Web Vitals and Image Optimisation',
    ];
    $related = collect($g['related'] ?? [])->map(fn ($s) => [$s, config("seo_guides.$s.h1") ?? ($legacy[$s] ?? null)])->filter(fn ($r) => $r[1]);
@endphp

@section('title', $g['title'])
@section('description', $g['meta'])
@section('keywords', implode(', ', $g['keywords']))
@section('canonical', $url)
@section('og_type', 'article')
@section('og_title', $g['title'])
@section('og_description', $g['meta'])

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="/blog" itemprop="item" class="hover:text-brand-600 transition-colors font-medium"><span itemprop="name">Blog</span></a>
        <meta itemprop="position" content="2">
    </li>
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium">{{ $g['category'] }}</span>
        <meta itemprop="position" content="3">
    </li>
@endsection

@section('head')
@php
    $graph = [
        [
            '@type' => 'Article', '@id' => $url . '#article', 'headline' => $g['h1'], 'description' => $g['meta'],
            'url' => $url, 'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'image' => $base . '/og-image.png', 'datePublished' => $published, 'dateModified' => $g['modified'] ?? $published,
            'author' => ['@type' => 'Organization', 'name' => 'CompresslyPro', 'url' => $base],
            'publisher' => ['@id' => $base . '/#organization'], 'inLanguage' => 'en',
            'keywords' => implode(', ', $g['keywords']), 'about' => ['@type' => 'Thing', 'name' => $tool['name']],
            'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['.cp-answer', '.cp-faq-q']],
        ],
        [
            '@type' => 'FAQPage', '@id' => $url . '#faq',
            'mainEntity' => collect($g['faqs'])->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->all(),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $base . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $base . '/blog'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $g['h1'], 'item' => $url],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endsection

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="mb-8">
        <span class="inline-block bg-brand-100 text-brand-700 text-xs font-semibold px-3 py-1 rounded-full mb-4">{{ $g['category'] }}</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mb-4 leading-tight">{{ $g['h1'] }}</h1>
        <div class="flex items-center gap-3 text-sm text-gray-400 mb-6">
            <time datetime="{{ $published }}">{{ \Illuminate\Support\Carbon::parse($published)->format('F j, Y') }}</time>
            <span>·</span><span>{{ $g['minutes'] }} min read</span><span>·</span><span>By CompresslyPro Team</span>
        </div>
        <p class="cp-answer text-lg text-gray-700 leading-relaxed border-l-4 border-brand-300 pl-4">{{ $g['answer'] }}</p>
    </div>

    <a href="{{ $tool['path'] }}" class="flex items-center justify-between gap-4 mb-8 rounded-2xl bg-gradient-to-r from-brand-600 to-purple-600 text-white px-5 py-4 shadow-lg hover:shadow-xl transition-shadow">
        <span class="font-bold">Try the free {{ $tool['name'] }}</span>
        <span class="text-sm opacity-90">No upload · No signup →</span>
    </a>

    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10">
        <div class="prose max-w-none">
            @foreach($g['sections'] as $sec)
                <h2>{{ $sec[0] }}</h2>
                {!! $sec[1] !!}
            @endforeach

            <h2>Frequently asked questions</h2>
            @foreach($g['faqs'] as $f)
                <h3 class="cp-faq-q">{{ $f[0] }}</h3>
                <p>{{ $f[1] }}</p>
            @endforeach
        </div>
    </div>

    @if($related->isNotEmpty())
    <div class="mt-12">
        <h2 class="text-2xl font-extrabold mb-6">Related articles</h2>
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach($related as $r)
                <a href="/blog/{{ $r[0] }}" class="bg-white rounded-2xl border border-gray-200/60 p-6 hover:shadow-lg transition-shadow group">
                    <h3 class="font-bold group-hover:text-brand-600 transition-colors">{{ $r[1] }}</h3>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</article>
@endsection
